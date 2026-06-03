<?php
/**
 * SIMBADA - BorrowingController
 * Peminjaman aset: pengajuan, approval, pengembalian, keterlambatan
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class BorrowingController
{
    private Database $db;

    public function __construct()
    {
        requireLogin();
        $this->db = db();
    }

    // ── Daftar Peminjaman ────────────────────────────────────────
    public function index(): void
    {
        requirePermission('borrowing.view');
        $user  = currentUser();
        $filter= getParam('filter', '');

        $where  = ['1=1'];
        $params = [];

        // Pegawai biasa hanya bisa lihat peminjamannya sendiri
        if (hasRole('pegawai')) {
            $where[] = 'b.peminjam_id = ?';
            $params[] = $user['id'];
        } elseif ($user['opd_id']) {
            $where[] = 'a.opd_id = ?';
            $params[] = $user['opd_id'];
        }

        if ($filter) {
            $where[] = 'b.status = ?';
            $params[] = $filter;
        }

        $whereStr = 'WHERE ' . implode(' AND ', $where);

        $borrowings = $this->db->fetchAll(
            "SELECT b.*, a.nama_barang, a.nomor_register, a.foto_utama,
                    c.nama_kategori, u.nama AS peminjam_nama, u.nip AS peminjam_nip, u.jabatan,
                    o.nama_opd,
                    ac.nama_kondisi AS kondisi_pinjam_nama,
                    DATEDIFF(CURDATE(), b.tanggal_rencana_kembali) AS hari_keterlambatan
             FROM borrowings b
             JOIN assets a        ON b.asset_id    = a.id
             JOIN users u         ON b.peminjam_id = u.id
             JOIN opd o           ON a.opd_id      = o.id
             LEFT JOIN categories c  ON a.category_id = c.id
             LEFT JOIN asset_conditions ac ON b.kondisi_saat_dipinjam = ac.id
             $whereStr
             ORDER BY b.created_at DESC",
            $params
        );

        $stats = [
            'semua'       => count($borrowings),
            'pending'     => count(array_filter($borrowings, fn($b) => $b['status'] === 'pending')),
            'dipinjam'    => count(array_filter($borrowings, fn($b) => $b['status'] === 'dipinjam')),
            'terlambat'   => count(array_filter($borrowings, fn($b) => $b['status'] === 'terlambat')),
            'dikembalikan'=> count(array_filter($borrowings, fn($b) => $b['status'] === 'dikembalikan')),
        ];

        $pageTitle   = 'Peminjaman Aset';
        $breadcrumbs = [['label' => 'Peminjaman']];
        view('borrowings.index', compact('borrowings', 'stats', 'filter', 'pageTitle', 'breadcrumbs'));
    }

    // ── Form Pengajuan Peminjaman ────────────────────────────────
    public function create(): void
    {
        requirePermission('borrowing.create');
        $assetId = getParam('asset_id');
        $asset   = $assetId
            ? $this->db->fetchOne("SELECT * FROM assets WHERE id=? AND is_deleted=0 AND status_aset='aktif'", [$assetId])
            : null;

        $conditions = $this->db->fetchAll("SELECT * FROM asset_conditions ORDER BY urutan");
        $pageTitle  = 'Ajukan Peminjaman';
        $breadcrumbs= [['label'=>'Peminjaman','url'=>BASE_URL.'borrowings'],['label'=>'Ajukan']];
        view('borrowings.form', compact('asset', 'conditions', 'pageTitle', 'breadcrumbs'));
    }

    // ── Simpan Pengajuan ─────────────────────────────────────────
    public function store(): void
    {
        requirePermission('borrowing.create');
        if (!isMethod('POST')) redirect(BASE_URL . 'borrowings');
        verifyCsrf();

        $assetId      = sanitizeInt(postParam('asset_id'));
        $tglPinjam    = postParam('tanggal_pinjam');
        $tglKembali   = postParam('tanggal_rencana_kembali');
        $keperluan    = sanitize(postParam('keperluan', ''));
        $kondisiId    = sanitizeInt(postParam('kondisi_saat_dipinjam', 1));

        if (!$assetId || empty($keperluan) || empty($tglPinjam) || empty($tglKembali)) {
            redirect(BASE_URL . 'borrowings/create', 'Semua field wajib diisi.', 'error');
        }

        // Validasi tanggal
        if (strtotime($tglKembali) <= strtotime($tglPinjam)) {
            redirect(BASE_URL . 'borrowings/create?asset_id='.$assetId,
                     'Tanggal kembali harus setelah tanggal pinjam.', 'error');
        }

        // Cek aset tersedia
        $asset = $this->db->fetchOne(
            "SELECT * FROM assets WHERE id=? AND is_deleted=0 AND status_aset='aktif'", [$assetId]
        );
        if (!$asset) {
            redirect(BASE_URL . 'borrowings/create', 'Aset tidak tersedia untuk dipinjam.', 'error');
        }

        $user   = currentUser();
        $nomor  = generateNomorDokumen('PJMN', 'borrowings', 'nomor_peminjaman');

        $id = $this->db->insert('borrowings', [
            'nomor_peminjaman'        => $nomor,
            'asset_id'                => $assetId,
            'peminjam_id'             => $user['id'],
            'keperluan'               => $keperluan,
            'tanggal_pinjam'          => $tglPinjam,
            'tanggal_rencana_kembali' => $tglKembali,
            'kondisi_saat_dipinjam'   => $kondisiId,
            'catatan_peminjam'        => sanitize(postParam('catatan_peminjam', '')),
            'status'                  => 'pending',
            'created_by'              => $user['id'],
        ]);

        // Notifikasi ke admin/pimpinan
        createNotification(null, 'info',
            'Pengajuan Peminjaman Baru',
            "Peminjaman aset \"{$asset['nama_barang']}\" diajukan oleh {$user['nama']}.",
            BASE_URL . 'borrowings/detail/' . $id,
            $asset['opd_id']
        );

        logActivity('created', 'borrowing', "Peminjaman diajukan: $nomor");
        redirect(BASE_URL . 'borrowings/detail/' . $id, 'Peminjaman berhasil diajukan. Menunggu persetujuan.', 'success');
    }

    // ── Detail Peminjaman ────────────────────────────────────────
    public function detail(int $id): void
    {
        requirePermission('borrowing.view');

        $borrowing = $this->db->fetchOne(
            "SELECT b.*, a.nama_barang, a.nomor_register, a.foto_utama, a.status_aset,
                    c.nama_kategori, o.nama_opd,
                    u.nama AS peminjam_nama, u.nip, u.jabatan, u.no_hp,
                    ac1.nama_kondisi AS kondisi_pinjam_nama,
                    ac2.nama_kondisi AS kondisi_kembali_nama,
                    approver.nama AS approver_nama,
                    returner.nama AS returner_nama
             FROM borrowings b
             JOIN assets a             ON b.asset_id          = a.id
             JOIN users u              ON b.peminjam_id       = u.id
             LEFT JOIN opd o           ON a.opd_id            = o.id
             LEFT JOIN categories c    ON a.category_id       = c.id
             LEFT JOIN asset_conditions ac1 ON b.kondisi_saat_dipinjam  = ac1.id
             LEFT JOIN asset_conditions ac2 ON b.kondisi_saat_kembali   = ac2.id
             LEFT JOIN users approver  ON b.approved_by       = approver.id
             LEFT JOIN users returner  ON b.returned_by       = returner.id
             WHERE b.id = ?",
            [$id]
        );

        if (!$borrowing) { http_response_code(404); view('errors.404'); exit; }

        $conditions  = $this->db->fetchAll("SELECT * FROM asset_conditions ORDER BY urutan");
        $pageTitle   = 'Detail Peminjaman';
        $breadcrumbs = [['label'=>'Peminjaman','url'=>BASE_URL.'borrowings'],['label'=>'Detail']];
        view('borrowings.detail', compact('borrowing', 'conditions', 'pageTitle', 'breadcrumbs'));
    }

    // ── Approve / Tolak Peminjaman ───────────────────────────────
    public function approve(int $id): void
    {
        requirePermission('borrowing.approve');
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        $aksi    = postParam('aksi'); // 'setujui' atau 'tolak'
        $catatan = sanitize(postParam('catatan_admin', ''));
        $user    = currentUser();

        $borrowing = $this->db->fetchOne(
            "SELECT b.*, a.nama_barang FROM borrowings b JOIN assets a ON b.asset_id=a.id WHERE b.id=?",
            [$id]
        );
        if (!$borrowing) jsonResponse(false, 'Data tidak ditemukan.', null, 404);
        if (!in_array($borrowing['status'], ['pending'], true)) {
            jsonResponse(false, 'Peminjaman sudah diproses sebelumnya.', null, 422);
        }

        $newStatus = ($aksi === 'setujui') ? 'disetujui' : 'ditolak';

        $this->db->update('borrowings', [
            'status'        => $newStatus,
            'approved_by'   => $user['id'],
            'approved_at'   => date('Y-m-d H:i:s'),
            'catatan_admin' => $catatan,
        ], 'id = ?', [$id]);

        // Update status aset jika disetujui
        if ($newStatus === 'disetujui') {
            $this->db->update('assets', ['status_aset' => 'dipinjam'], 'id = ?', [$borrowing['asset_id']]);
        }

        // Notifikasi ke peminjam
        createNotification(
            $borrowing['peminjam_id'],
            $newStatus === 'disetujui' ? 'success' : 'warning',
            'Peminjaman ' . ($newStatus === 'disetujui' ? 'Disetujui' : 'Ditolak'),
            "Peminjaman \"{$borrowing['nama_barang']}\" Anda telah " .
                ($newStatus === 'disetujui' ? 'disetujui.' : 'ditolak. Alasan: ' . ($catatan ?: '-')),
            BASE_URL . 'borrowings/detail/' . $id
        );

        // Update status menjadi 'dipinjam' saat aset diserahkan
        if ($newStatus === 'disetujui') {
            $this->db->update('borrowings', ['status' => 'dipinjam'], 'id = ?', [$id]);
        }

        logActivity($aksi, 'borrowing', "Peminjaman #$id $aksi oleh {$user['nama']}");
        jsonResponse(true, "Peminjaman berhasil " . ($newStatus === 'disetujui' ? 'disetujui' : 'ditolak') . '.');
    }

    // ── Proses Pengembalian ──────────────────────────────────────
    public function returning(int $id): void
    {
        requirePermission('borrowing.return');
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        $kondisiKembali = sanitizeInt(postParam('kondisi_saat_kembali'));
        $catatan        = sanitize(postParam('catatan_admin', ''));
        $user           = currentUser();

        $borrowing = $this->db->fetchOne(
            "SELECT b.*, a.nama_barang FROM borrowings b JOIN assets a ON b.asset_id=a.id WHERE b.id=?",
            [$id]
        );

        if (!$borrowing || !in_array($borrowing['status'], ['dipinjam','terlambat'])) {
            jsonResponse(false, 'Peminjaman tidak dapat diproses untuk pengembalian.', null, 422);
        }

        $this->db->update('borrowings', [
            'status'                => 'dikembalikan',
            'tanggal_kembali_aktual'=> date('Y-m-d'),
            'kondisi_saat_kembali'  => $kondisiKembali,
            'catatan_admin'         => $catatan,
            'returned_by'           => $user['id'],
        ], 'id = ?', [$id]);

        // Kembalikan status aset dan update kondisi jika berbeda
        $updateAset = ['status_aset' => 'aktif', 'updated_by' => $user['id']];
        if ($kondisiKembali && $kondisiKembali != $borrowing['kondisi_saat_dipinjam']) {
            $updateAset['condition_id'] = $kondisiKembali;
            // Catat perubahan kondisi di history
            $this->db->insert('asset_history', [
                'asset_id'       => $borrowing['asset_id'],
                'tipe_perubahan' => 'kembali',
                'data_lama'      => json_encode(['condition_id' => $borrowing['kondisi_saat_dipinjam']]),
                'data_baru'      => json_encode(['condition_id' => $kondisiKembali]),
                'keterangan'     => "Kondisi berubah setelah pengembalian dari peminjaman #{$id}",
                'user_id'        => $user['id'],
            ]);
        }
        $this->db->update('assets', $updateAset, 'id = ?', [$borrowing['asset_id']]);

        // Notifikasi peminjam
        createNotification(
            $borrowing['peminjam_id'], 'success',
            'Pengembalian Dicatat',
            "Pengembalian aset \"{$borrowing['nama_barang']}\" telah dicatat pada " . formatTanggal(date('Y-m-d')) . '.',
            BASE_URL . 'borrowings/detail/' . $id
        );

        logActivity('returned', 'borrowing', "Aset dikembalikan: peminjaman #$id");
        jsonResponse(true, 'Pengembalian aset berhasil dicatat.');
    }

    // ── AJAX: Cancel Peminjaman ──────────────────────────────────
    public function cancel(int $id): void
    {
        verifyCsrf();
        $user = currentUser();

        $b = $this->db->fetchOne("SELECT * FROM borrowings WHERE id=?", [$id]);
        if (!$b || !in_array($b['status'], ['pending'], true)) {
            jsonResponse(false, 'Peminjaman tidak dapat dibatalkan.', null, 422);
        }

        // Hanya peminjam sendiri atau admin yang bisa batalkan
        if ($b['peminjam_id'] !== $user['id'] && !hasPermission('borrowing.approve')) {
            jsonResponse(false, 'Tidak memiliki izin membatalkan peminjaman ini.', null, 403);
        }

        $this->db->update('borrowings', ['status' => 'dibatalkan'], 'id = ?', [$id]);
        logActivity('cancelled', 'borrowing', "Peminjaman #$id dibatalkan");
        jsonResponse(true, 'Peminjaman berhasil dibatalkan.');
    }
}
