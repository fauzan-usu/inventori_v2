<?php
/**
 * SIMBADA - AssetController
 * CRUD Aset: list, create, edit, detail, delete, QR code, import/export
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class AssetController
{
    private Database $db;

    public function __construct()
    {
        requireLogin();
        $this->db = db();
    }

    // ── Daftar Aset (dengan filter & pagination) ─────────────────
    public function index(): void
    {
        requirePermission('asset.view');

        $user  = currentUser();
        $opdId = $user['opd_id'];

        // ── Filter Parameter ──────────────────────────────────────
        $search    = getParam('q', '');
        $catId     = getParam('category_id');
        $condId    = getParam('condition_id');
        $statusAset= getParam('status');
        $tahun     = getParam('tahun');
        $ruangId   = getParam('room_id');
        $page      = max(1, (int)getParam('page', 1));

        // ── Build WHERE clause ────────────────────────────────────
        $where  = ['a.is_deleted = 0'];
        $params = [];

        if ($opdId) {
            $where[] = 'a.opd_id = ?';
            $params[] = $opdId;
        }
        if ($search) {
            $where[] = '(a.nama_barang LIKE ? OR a.nomor_register LIKE ? OR a.kode_barang LIKE ? OR a.merk LIKE ?)';
            $like     = "%$search%";
            array_push($params, $like, $like, $like, $like);
        }
        if ($catId) {
            $where[] = 'a.category_id = ?'; $params[] = $catId;
        }
        if ($condId) {
            $where[] = 'a.condition_id = ?'; $params[] = $condId;
        }
        if ($statusAset) {
            $where[] = 'a.status_aset = ?'; $params[] = $statusAset;
        }
        if ($tahun) {
            $where[] = 'a.tahun_perolehan = ?'; $params[] = $tahun;
        }
        if ($ruangId) {
            $where[] = 'a.room_id = ?'; $params[] = $ruangId;
        }

        $whereStr = 'WHERE ' . implode(' AND ', $where);

        // ── Hitung Total ──────────────────────────────────────────
        $total = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets a $whereStr", $params
        );

        $pagination = paginate($total, $page, ITEMS_PER_PAGE);

        // ── Ambil Data ────────────────────────────────────────────
        $assets = $this->db->fetchAll(
            "SELECT a.id, a.nomor_register, a.kode_barang, a.nama_barang, a.merk, a.tipe,
                    a.tahun_perolehan, a.harga_perolehan, a.nilai_buku, a.status_aset,
                    a.jumlah, a.foto_utama, a.approval_status, a.created_at,
                    c.nama_kategori, c.kode_kategori, c.icon AS cat_icon, c.warna AS cat_warna,
                    ac.nama_kondisi, ac.kode_kondisi, ac.warna_badge,
                    r.nama_ruangan, l.nama_lokasi,
                    u.nama_satuan, o.nama_opd, o.singkatan AS opd_singkatan
             FROM assets a
             LEFT JOIN categories c  ON a.category_id  = c.id
             LEFT JOIN asset_conditions ac ON a.condition_id = ac.id
             LEFT JOIN rooms r        ON a.room_id       = r.id
             LEFT JOIN locations l    ON r.location_id   = l.id
             LEFT JOIN units u        ON a.unit_id       = u.id
             LEFT JOIN opd o          ON a.opd_id        = o.id
             $whereStr
             ORDER BY a.created_at DESC
             LIMIT ? OFFSET ?",
            [...$params, $pagination['per_page'], $pagination['offset']]
        );

        // ── Data untuk Filter Dropdown ────────────────────────────
        $categories = $this->db->fetchAll(
            "SELECT id, nama_kategori FROM categories WHERE parent_id IS NOT NULL AND is_active=1 ORDER BY nama_kategori"
        );
        $conditions = $this->db->fetchAll(
            "SELECT id, nama_kondisi FROM asset_conditions ORDER BY urutan"
        );
        $tahunList = $this->db->fetchAll(
            "SELECT DISTINCT tahun_perolehan FROM assets WHERE is_deleted=0 ORDER BY tahun_perolehan DESC"
        );

        // ── Statistik Ringkas untuk Header ────────────────────────
        $stats = [
            'total'    => $total,
            'aktif'    => (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM assets a $whereStr AND a.status_aset='aktif'", $params
            ),
            'dipinjam' => (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM assets a $whereStr AND a.status_aset='dipinjam'", $params
            ),
            'rusak'    => (int)$this->db->fetchColumn(
                "SELECT COUNT(*) FROM assets a
                 JOIN asset_conditions ac ON a.condition_id=ac.id
                 $whereStr AND ac.kode_kondisi IN ('RR','RB')", $params
            ),
        ];

        $pageTitle   = 'Daftar Aset';
        $breadcrumbs = [['label' => 'Daftar Aset', 'url' => BASE_URL . 'assets']];

        view('assets.index', compact(
            'assets', 'pagination', 'stats',
            'categories', 'conditions', 'tahunList',
            'search', 'catId', 'condId', 'statusAset', 'tahun',
            'pageTitle', 'breadcrumbs', 'user'
        ));
    }

    // ── Form Tambah Aset ─────────────────────────────────────────
    public function create(): void
    {
        requirePermission('asset.create');

        $masterData = $this->getMasterData();
        $pageTitle  = 'Tambah Aset Baru';
        $breadcrumbs= [
            ['label'=>'Daftar Aset','url'=>BASE_URL.'assets'],
            ['label'=>'Tambah Aset'],
        ];

        view('assets.form', array_merge($masterData, compact('pageTitle','breadcrumbs')));
    }

    // ── Simpan Aset Baru ─────────────────────────────────────────
    public function store(): void
    {
        requirePermission('asset.create');
        if (!isMethod('POST')) redirect(BASE_URL . 'assets');
        verifyCsrf();

        $errors = $this->validateAssetInput($_POST);
        if (!empty($errors)) {
            if (isAjax()) jsonResponse(false, 'Validasi gagal', ['errors' => $errors], 422);
            redirect(BASE_URL . 'assets/create', implode(' | ', $errors), 'error');
        }

        $user  = currentUser();
        $opdId = $user['opd_id'] ?? (int)postParam('opd_id');

        // ── Upload Foto ───────────────────────────────────────────
        $fotoPath = null;
        if (!empty($_FILES['foto_utama']['name'])) {
            $upload = uploadFile($_FILES['foto_utama'], 'assets/photos', ALLOWED_IMG_TYPES);
            if (!$upload['success']) {
                redirect(BASE_URL . 'assets/create', $upload['message'], 'error');
            }
            $fotoPath = $upload['path'];
        }

        $harga     = sanitizeFloat(str_replace(['.', ','], ['', '.'], postParam('harga_perolehan', '0')));
        $tahun     = (int)postParam('tahun_perolehan');
        $penyusutan= hitungPenyusutan($harga, $tahun);

        $this->db->beginTransaction();
        try {
            $assetId = $this->db->insert('assets', [
                'opd_id'           => $opdId,
                'category_id'      => sanitizeInt(postParam('category_id')),
                'unit_id'          => sanitizeInt(postParam('unit_id')),
                'room_id'          => postParam('room_id') ?: null,
                'condition_id'     => sanitizeInt(postParam('condition_id', 1)),
                'fund_source_id'   => postParam('fund_source_id') ?: null,
                'vendor_id'        => postParam('vendor_id') ?: null,
                'kode_barang'      => sanitize(postParam('kode_barang', '')),
                'nomor_register'   => $this->generateNomorRegister($opdId, (int)postParam('category_id'), $tahun),
                'nomor_inventaris' => sanitize(postParam('nomor_inventaris', '')),
                'nama_barang'      => sanitize(postParam('nama_barang', '')),
                'merk'             => sanitize(postParam('merk', '')),
                'tipe'             => sanitize(postParam('tipe', '')),
                'nomor_seri'       => sanitize(postParam('nomor_seri', '')),
                'spesifikasi'      => sanitize(postParam('spesifikasi', '')),
                'tahun_perolehan'  => $tahun,
                'tanggal_perolehan'=> postParam('tanggal_perolehan') ?: null,
                'nomor_dokumen'    => sanitize(postParam('nomor_dokumen', '')),
                'harga_perolehan'  => $harga,
                'nilai_penyusutan' => $penyusutan,
                'status_aset'      => 'aktif',
                'jumlah'           => max(1, sanitizeInt(postParam('jumlah', 1))),
                'keterangan'       => sanitize(postParam('keterangan', '')),
                'foto_utama'       => $fotoPath,
                'approval_status'  => hasPermission('asset.approve') ? 'approved' : 'pending',
                'approved_by'      => hasPermission('asset.approve') ? $user['id'] : null,
                'approved_at'      => hasPermission('asset.approve') ? date('Y-m-d H:i:s') : null,
                'created_by'       => $user['id'],
            ]);

            // ── Upload dokumen pendukung ──────────────────────────
            if (!empty($_FILES['dokumen_pendukung']['name'])) {
                $docUpload = uploadFile($_FILES['dokumen_pendukung'], 'assets/documents',
                    array_merge(ALLOWED_IMG_TYPES, ALLOWED_DOC_TYPES));
                if ($docUpload['success']) {
                    $this->db->insert('asset_documents', [
                        'asset_id'        => $assetId,
                        'jenis_dokumen'   => postParam('jenis_dokumen', 'lainnya'),
                        'nomor_dokumen'   => sanitize(postParam('nomor_dokumen', '')),
                        'tanggal_dokumen' => postParam('tanggal_perolehan') ?: null,
                        'file_path'       => $docUpload['path'],
                        'uploaded_by'     => $user['id'],
                    ]);
                }
            }

            logActivity('created', 'asset', "Aset baru ditambahkan: " . postParam('nama_barang'));
            $this->db->commit();

            // Notifikasi ke pimpinan jika perlu approval
            if (!hasPermission('asset.approve')) {
                createNotification(null, 'info',
                    'Aset Baru Menunggu Persetujuan',
                    'Aset "' . postParam('nama_barang') . '" menunggu persetujuan pimpinan.',
                    BASE_URL . 'assets/detail/' . $assetId
                );
            }

        } catch (\Throwable $e) {
            $this->db->rollback();
            error_log('[SIMBADA Asset Store] ' . $e->getMessage());
            redirect(BASE_URL . 'assets/create', 'Gagal menyimpan aset: ' . $e->getMessage(), 'error');
        }

        redirect(BASE_URL . 'assets/detail/' . $assetId, 'Aset berhasil disimpan.', 'success');
    }

    // ── Detail Aset ──────────────────────────────────────────────
    public function detail(int $id): void
    {
        requirePermission('asset.view');

        $asset = $this->db->fetchOne(
            "SELECT a.*, c.nama_kategori, c.kode_kategori, c.icon AS cat_icon,
                    u.nama_satuan, ac.nama_kondisi, ac.kode_kondisi, ac.warna_badge,
                    r.nama_ruangan, r.lantai, l.nama_lokasi, l.alamat AS alamat_lokasi,
                    fs.nama_sumber, v.nama_vendor,
                    o.nama_opd, o.singkatan AS opd_singkatan,
                    creator.nama AS created_by_name
             FROM assets a
             LEFT JOIN categories c ON a.category_id=c.id
             LEFT JOIN units u ON a.unit_id=u.id
             LEFT JOIN asset_conditions ac ON a.condition_id=ac.id
             LEFT JOIN rooms r ON a.room_id=r.id
             LEFT JOIN locations l ON r.location_id=l.id
             LEFT JOIN fund_sources fs ON a.fund_source_id=fs.id
             LEFT JOIN vendors v ON a.vendor_id=v.id
             LEFT JOIN opd o ON a.opd_id=o.id
             LEFT JOIN users creator ON a.created_by=creator.id
             WHERE a.id=? AND a.is_deleted=0",
            [$id]
        );

        if (!$asset) {
            http_response_code(404);
            view('errors.404'); exit;
        }

        $this->checkOpdAccess($asset['opd_id']);

        // Dokumen & foto tambahan
        $photos    = $this->db->fetchAll("SELECT * FROM asset_photos WHERE asset_id=?", [$id]);
        $documents = $this->db->fetchAll("SELECT * FROM asset_documents WHERE asset_id=?", [$id]);

        // Riwayat aset (timeline)
        $history = $this->db->fetchAll(
            "SELECT ah.*, u.nama AS user_nama FROM asset_history ah
             LEFT JOIN users u ON ah.user_id=u.id
             WHERE ah.asset_id=? ORDER BY ah.created_at DESC LIMIT 20",
            [$id]
        );

        // Riwayat peminjaman
        $borrowings = $this->db->fetchAll(
            "SELECT b.*, u.nama AS peminjam_nama, u.nip AS peminjam_nip,
                    ac.nama_kondisi AS kondisi_pinjam
             FROM borrowings b
             LEFT JOIN users u ON b.peminjam_id=u.id
             LEFT JOIN asset_conditions ac ON b.kondisi_saat_dipinjam=ac.id
             WHERE b.asset_id=? ORDER BY b.created_at DESC LIMIT 10",
            [$id]
        );

        $pageTitle   = $asset['nama_barang'];
        $breadcrumbs = [
            ['label'=>'Daftar Aset','url'=>BASE_URL.'assets'],
            ['label'=>'Detail Aset'],
        ];

        view('assets.detail', compact(
            'asset', 'photos', 'documents', 'history', 'borrowings',
            'pageTitle', 'breadcrumbs'
        ));
    }

    // ── Form Edit Aset ───────────────────────────────────────────
    public function edit(int $id): void
    {
        requirePermission('asset.update');

        $asset = $this->db->fetchOne("SELECT * FROM assets WHERE id=? AND is_deleted=0", [$id]);
        if (!$asset) { http_response_code(404); view('errors.404'); exit; }

        $this->checkOpdAccess($asset['opd_id']);

        $masterData  = $this->getMasterData();
        $pageTitle   = 'Edit Aset: ' . $asset['nama_barang'];
        $breadcrumbs = [
            ['label'=>'Daftar Aset','url'=>BASE_URL.'assets'],
            ['label'=>'Edit Aset'],
        ];

        view('assets.form', array_merge($masterData, compact('asset', 'pageTitle', 'breadcrumbs')));
    }

    // ── Update Aset ──────────────────────────────────────────────
    public function update(int $id): void
    {
        requirePermission('asset.update');
        if (!isMethod('POST')) redirect(BASE_URL . 'assets');
        verifyCsrf();

        $asset = $this->db->fetchOne("SELECT * FROM assets WHERE id=? AND is_deleted=0", [$id]);
        if (!$asset) jsonResponse(false, 'Aset tidak ditemukan.', null, 404);

        $this->checkOpdAccess($asset['opd_id']);

        $user     = currentUser();
        $oldData  = $asset;
        $harga    = sanitizeFloat(str_replace(['.', ','], ['', '.'], postParam('harga_perolehan', '0')));
        $tahun    = (int)postParam('tahun_perolehan');

        $updateData = [
            'category_id'      => sanitizeInt(postParam('category_id')),
            'unit_id'          => sanitizeInt(postParam('unit_id')),
            'room_id'          => postParam('room_id') ?: null,
            'condition_id'     => sanitizeInt(postParam('condition_id', 1)),
            'fund_source_id'   => postParam('fund_source_id') ?: null,
            'vendor_id'        => postParam('vendor_id') ?: null,
            'nama_barang'      => sanitize(postParam('nama_barang', '')),
            'merk'             => sanitize(postParam('merk', '')),
            'tipe'             => sanitize(postParam('tipe', '')),
            'nomor_seri'       => sanitize(postParam('nomor_seri', '')),
            'spesifikasi'      => sanitize(postParam('spesifikasi', '')),
            'tahun_perolehan'  => $tahun,
            'tanggal_perolehan'=> postParam('tanggal_perolehan') ?: null,
            'harga_perolehan'  => $harga,
            'nilai_penyusutan' => hitungPenyusutan($harga, $tahun),
            'jumlah'           => max(1, sanitizeInt(postParam('jumlah', 1))),
            'keterangan'       => sanitize(postParam('keterangan', '')),
            'updated_by'       => $user['id'],
        ];

        // Upload foto baru jika ada
        if (!empty($_FILES['foto_utama']['name'])) {
            $upload = uploadFile($_FILES['foto_utama'], 'assets/photos', ALLOWED_IMG_TYPES);
            if ($upload['success']) {
                $updateData['foto_utama'] = $upload['path'];
            }
        }

        $this->db->update('assets', $updateData, 'id = ?', [$id]);
        logActivity('updated', 'asset', "Aset diperbarui: " . $updateData['nama_barang']);

        redirect(BASE_URL . 'assets/detail/' . $id, 'Aset berhasil diperbarui.', 'success');
    }

    // ── Hapus Aset (Soft Delete) ─────────────────────────────────
    public function delete(int $id): void
    {
        requirePermission('asset.delete');
        verifyCsrf();

        $asset = $this->db->fetchOne("SELECT * FROM assets WHERE id=? AND is_deleted=0", [$id]);
        if (!$asset) {
            jsonResponse(false, 'Aset tidak ditemukan.', null, 404);
        }

        $this->checkOpdAccess($asset['opd_id']);

        // Cek apakah sedang dipinjam
        if ($asset['status_aset'] === 'dipinjam') {
            jsonResponse(false, 'Aset tidak dapat dihapus karena sedang dalam status dipinjam.', null, 422);
        }

        $user = currentUser();
        $this->db->update('assets', [
            'is_deleted' => 1,
            'deleted_at' => date('Y-m-d H:i:s'),
            'deleted_by' => $user['id'],
            'status_aset'=> 'dihapus',
        ], 'id = ?', [$id]);

        logActivity('deleted', 'asset', "Aset dihapus: " . $asset['nama_barang']);
        jsonResponse(true, 'Aset "' . $asset['nama_barang'] . '" berhasil dihapus.');
    }

    // ── Approve Aset ─────────────────────────────────────────────
    public function approve(int $id): void
    {
        requirePermission('asset.approve');
        verifyCsrf();

        $user = currentUser();
        $this->db->update('assets', [
            'approval_status' => 'approved',
            'approved_by'     => $user['id'],
            'approved_at'     => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);

        logActivity('approved', 'asset', "Aset ID $id disetujui");
        jsonResponse(true, 'Aset berhasil disetujui.');
    }

    // ── Cetak QR Code ────────────────────────────────────────────
    public function printQr(int $id): void
    {
        requirePermission('asset.print_qr');

        $asset = $this->db->fetchOne(
            "SELECT a.*, c.nama_kategori, r.nama_ruangan, l.nama_lokasi, o.nama_opd
             FROM assets a
             LEFT JOIN categories c ON a.category_id=c.id
             LEFT JOIN rooms r ON a.room_id=r.id
             LEFT JOIN locations l ON r.location_id=l.id
             LEFT JOIN opd o ON a.opd_id=o.id
             WHERE a.id=? AND a.is_deleted=0",
            [$id]
        );

        if (!$asset) { http_response_code(404); view('errors.404'); exit; }

        view('assets.print-qr', compact('asset'));
    }

    // ── Export Data Aset ke Excel/CSV ─────────────────────────────
    public function export(): void
    {
        requirePermission('asset.export');

        $user  = currentUser();
        $opdId = $user['opd_id'];
        $where = $opdId ? 'WHERE a.opd_id = ? AND a.is_deleted = 0' : 'WHERE a.is_deleted = 0';
        $params= $opdId ? [$opdId] : [];

        $assets = $this->db->fetchAll(
            "SELECT a.nomor_register, a.kode_barang, a.nama_barang, a.merk, a.tipe,
                    a.nomor_seri, a.tahun_perolehan, a.harga_perolehan, a.nilai_penyusutan, a.nilai_buku,
                    a.jumlah, a.status_aset, a.keterangan,
                    c.nama_kategori, u.nama_satuan, ac.nama_kondisi,
                    r.nama_ruangan, l.nama_lokasi, fs.nama_sumber, v.nama_vendor, o.nama_opd
             FROM assets a
             LEFT JOIN categories c ON a.category_id=c.id
             LEFT JOIN units u ON a.unit_id=u.id
             LEFT JOIN asset_conditions ac ON a.condition_id=ac.id
             LEFT JOIN rooms r ON a.room_id=r.id
             LEFT JOIN locations l ON r.location_id=l.id
             LEFT JOIN fund_sources fs ON a.fund_source_id=fs.id
             LEFT JOIN vendors v ON a.vendor_id=v.id
             LEFT JOIN opd o ON a.opd_id=o.id
             $where ORDER BY a.created_at DESC",
            $params
        );

        // Output CSV
        $filename = 'SIMBADA_Aset_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 untuk Excel

        fputcsv($out, [
            'No. Register','Kode Barang','Nama Barang','Merk','Tipe','No. Seri',
            'Tahun Perolehan','Harga Perolehan','Nilai Penyusutan','Nilai Buku',
            'Jumlah','Status','Kategori','Satuan','Kondisi',
            'Ruangan','Lokasi','Sumber Dana','Vendor','OPD','Keterangan'
        ], ',');

        foreach ($assets as $a) {
            fputcsv($out, [
                $a['nomor_register'], $a['kode_barang'], $a['nama_barang'],
                $a['merk'], $a['tipe'], $a['nomor_seri'],
                $a['tahun_perolehan'], $a['harga_perolehan'], $a['nilai_penyusutan'], $a['nilai_buku'],
                $a['jumlah'], $a['status_aset'], $a['nama_kategori'], $a['nama_satuan'], $a['nama_kondisi'],
                $a['nama_ruangan'], $a['nama_lokasi'], $a['nama_sumber'], $a['nama_vendor'],
                $a['nama_opd'], $a['keterangan'],
            ], ',');
        }

        fclose($out);
        logActivity('exported', 'asset', 'Export data aset ' . count($assets) . ' record');
        exit;
    }

    // ── AJAX: Autocomplete nama barang ───────────────────────────
    public function search(): void
    {
        requirePermission('asset.view');

        $q     = getParam('q', '');
        $limit = min(20, (int)getParam('limit', 10));

        $assets = $this->db->fetchAll(
            "SELECT id, nomor_register, nama_barang, merk, status_aset
             FROM assets
             WHERE (nama_barang LIKE ? OR nomor_register LIKE ?) AND is_deleted=0
             LIMIT ?",
            ["%$q%", "%$q%", $limit]
        );

        jsonResponse(true, 'OK', $assets);
    }

    // ── Private Helpers ──────────────────────────────────────────

    private function getMasterData(): array
    {
        $user = currentUser();
        return [
            'categories'  => $this->db->fetchAll("SELECT id, nama_kategori, kode_kategori, parent_id FROM categories WHERE is_active=1 ORDER BY nama_kategori"),
            'units'       => $this->db->fetchAll("SELECT id, nama_satuan, kode_satuan FROM units WHERE is_active=1 ORDER BY nama_satuan"),
            'locations'   => $this->db->fetchAll("SELECT id, nama_lokasi, kode_lokasi FROM locations" . ($user['opd_id'] ? " WHERE opd_id=?" : "") . " AND is_active=1 ORDER BY nama_lokasi", $user['opd_id'] ? [$user['opd_id']] : []),
            'rooms'       => $this->db->fetchAll("SELECT r.id, r.nama_ruangan, r.kode_ruangan, l.nama_lokasi FROM rooms r JOIN locations l ON r.location_id=l.id WHERE r.is_active=1 ORDER BY l.nama_lokasi, r.nama_ruangan"),
            'conditions'  => $this->db->fetchAll("SELECT id, nama_kondisi, kode_kondisi FROM asset_conditions ORDER BY urutan"),
            'fundSources' => $this->db->fetchAll("SELECT id, nama_sumber, kode_sumber FROM fund_sources WHERE is_active=1 ORDER BY nama_sumber"),
            'vendors'     => $this->db->fetchAll("SELECT id, nama_vendor, kode_vendor FROM vendors WHERE is_active=1 ORDER BY nama_vendor"),
            'opds'        => hasRole('super-admin') ? $this->db->fetchAll("SELECT id, nama_opd FROM opd WHERE is_active=1 ORDER BY nama_opd") : [],
            'user'        => $user,
        ];
    }

    private function validateAssetInput(array $data): array
    {
        $errors = [];
        if (empty(trim($data['nama_barang'] ?? ''))) $errors[] = 'Nama barang wajib diisi.';
        if (empty($data['category_id']))    $errors[] = 'Kategori wajib dipilih.';
        if (empty($data['unit_id']))        $errors[] = 'Satuan wajib dipilih.';
        if (empty($data['condition_id']))   $errors[] = 'Kondisi wajib dipilih.';
        if (empty($data['tahun_perolehan']))$errors[] = 'Tahun perolehan wajib diisi.';
        $tahun = (int)($data['tahun_perolehan'] ?? 0);
        if ($tahun < 1945 || $tahun > (int)date('Y')) $errors[] = 'Tahun perolehan tidak valid.';
        return $errors;
    }

    private function generateNomorRegister(int $opdId, int $catId, int $tahun): string
    {
        $kodeOpd = $this->db->fetchColumn("SELECT SUBSTRING(kode_opd,1,4) FROM opd WHERE id=?", [$opdId]) ?? 'OPD';
        $kodeCat = $this->db->fetchColumn("SELECT SUBSTRING(kode_kategori,1,4) FROM categories WHERE id=?", [$catId]) ?? 'CAT';
        $count   = (int)$this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets WHERE opd_id=? AND category_id=? AND tahun_perolehan=?",
            [$opdId, $catId, $tahun]
        ) + 1;
        return sprintf('%s-%s-%d-%05d', strtoupper($kodeOpd), strtoupper($kodeCat), $tahun, $count);
    }

    private function checkOpdAccess(int $assetOpdId): void
    {
        $user = currentUser();
        if (!hasRole('super-admin') && $user['opd_id'] && $user['opd_id'] !== $assetOpdId) {
            if (isAjax()) jsonResponse(false, 'Anda tidak memiliki akses ke aset OPD lain.', null, 403);
            http_response_code(403); view('errors.403'); exit;
        }
    }
}
