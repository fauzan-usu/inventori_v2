<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');

class MutationController
{
    private Database $db;

    public function __construct()
    {
        requireLogin();
        $this->db = db();
    }

    public function index(): void
    {
        requirePermission('mutation.view');
        $user  = currentUser();
        $filter = getParam('filter', '');

        $where  = ['1=1'];
        $params = [];

        if ($user['opd_id']) {
            $where[] = '(m.opd_asal_id = ? OR m.opd_tujuan_id = ?)';
            array_push($params, $user['opd_id'], $user['opd_id']);
        }
        if ($filter) { $where[] = 'm.status = ?'; $params[] = $filter; }

        $whereStr = 'WHERE ' . implode(' AND ', $where);

        $mutations = $this->db->fetchAll(
            "SELECT m.*, a.nama_barang, a.nomor_register, a.foto_utama,
                    oa.nama_opd AS opd_asal, ot.nama_opd AS opd_tujuan,
                    ra.nama_ruangan AS ruangan_asal, rt.nama_ruangan AS ruangan_tujuan,
                    u.nama AS created_by_name
             FROM mutations m
             JOIN assets a      ON m.asset_id = a.id
             JOIN opd oa        ON m.opd_asal_id = oa.id
             JOIN opd ot        ON m.opd_tujuan_id = ot.id
             LEFT JOIN rooms ra ON m.room_asal_id = ra.id
             LEFT JOIN rooms rt ON m.room_tujuan_id = rt.id
             LEFT JOIN users u  ON m.created_by = u.id
             $whereStr ORDER BY m.created_at DESC",
            $params
        );

        $stats = [
            'semua'    => count($mutations),
            'pending'  => count(array_filter($mutations, fn($m) => $m['status'] === 'pending')),
            'disetujui'=> count(array_filter($mutations, fn($m) => $m['status'] === 'disetujui')),
            'selesai'  => count(array_filter($mutations, fn($m) => $m['status'] === 'selesai')),
        ];

        $pageTitle = 'Mutasi Aset';
        $breadcrumbs = [['label' => 'Mutasi Aset']];
        view('mutations.index', compact('mutations', 'stats', 'filter', 'pageTitle', 'breadcrumbs'));
    }

    public function create(): void
    {
        requirePermission('mutation.create');
        $assetId = getParam('asset_id');
        $asset   = $assetId ? $this->db->fetchOne(
            "SELECT * FROM assets WHERE id=? AND is_deleted=0 AND status_aset='aktif'", [$assetId]
        ) : null;
        $opds  = $this->db->fetchAll("SELECT id, nama_opd FROM opd WHERE is_active=1 ORDER BY nama_opd");
        $rooms = $this->db->fetchAll(
            "SELECT r.id, r.nama_ruangan, l.nama_lokasi FROM rooms r
             JOIN locations l ON r.location_id=l.id WHERE r.is_active=1 ORDER BY l.nama_lokasi, r.nama_ruangan"
        );
        $pageTitle = 'Ajukan Mutasi';
        $breadcrumbs = [['label'=>'Mutasi','url'=>BASE_URL.'mutations'],['label'=>'Ajukan']];
        view('mutations.form', compact('asset','opds','rooms','pageTitle','breadcrumbs'));
    }

    public function store(): void
    {
        requirePermission('mutation.create');
        if (!isMethod('POST')) redirect(BASE_URL.'mutations');
        verifyCsrf();

        $assetId    = sanitizeInt(postParam('asset_id'));
        $opdTujuan  = sanitizeInt(postParam('opd_tujuan_id'));
        $roomTujuan = postParam('room_tujuan_id') ?: null;
        $jenis      = sanitize(postParam('jenis_mutasi','antar_ruangan'));
        $alasan     = sanitize(postParam('alasan_mutasi',''));
        $tgl        = postParam('tanggal_mutasi', date('Y-m-d'));

        if (!$assetId || !$opdTujuan || empty($alasan)) {
            redirect(BASE_URL.'mutations/create', 'Semua field wajib diisi.', 'error');
        }

        $asset = $this->db->fetchOne("SELECT * FROM assets WHERE id=? AND is_deleted=0", [$assetId]);
        if (!$asset) redirect(BASE_URL.'mutations/create', 'Aset tidak ditemukan.', 'error');

        $user  = currentUser();
        $nomor = generateNomorDokumen('MUT', 'mutations', 'nomor_mutasi');

        $id = $this->db->insert('mutations', [
            'nomor_mutasi'    => $nomor,
            'asset_id'        => $assetId,
            'opd_asal_id'     => $asset['opd_id'],
            'opd_tujuan_id'   => $opdTujuan,
            'room_asal_id'    => $asset['room_id'],
            'room_tujuan_id'  => $roomTujuan,
            'jenis_mutasi'    => $jenis,
            'alasan_mutasi'   => $alasan,
            'tanggal_mutasi'  => $tgl,
            'status'          => 'pending',
            'created_by'      => $user['id'],
        ]);

        logActivity('created','mutation',"Mutasi diajukan: $nomor");
        redirect(BASE_URL.'mutations', "Pengajuan mutasi $nomor berhasil diajukan.", 'success');
    }

    public function approve(int $id): void
    {
        requirePermission('mutation.approve');
        verifyCsrf();

        $aksi = postParam('aksi');
        $user = currentUser();

        $mut = $this->db->fetchOne("SELECT * FROM mutations WHERE id=?", [$id]);
        if (!$mut) jsonResponse(false, 'Tidak ditemukan.', null, 404);

        $newStatus = ($aksi === 'setujui') ? 'selesai' : 'ditolak';
        $this->db->update('mutations', [
            'status'      => $newStatus,
            'approved_by' => $user['id'],
            'approved_at' => date('Y-m-d H:i:s'),
            'catatan'     => sanitize(postParam('catatan','')),
        ], 'id = ?', [$id]);

        if ($newStatus === 'selesai') {
            $this->db->update('assets', [
                'opd_id'  => $mut['opd_tujuan_id'],
                'room_id' => $mut['room_tujuan_id'],
                'status_aset' => 'aktif',
            ], 'id = ?', [$mut['asset_id']]);
        }

        logActivity($aksi,'mutation',"Mutasi #$id $aksi");
        jsonResponse(true, "Mutasi berhasil " . ($newStatus === 'selesai' ? 'disetujui' : 'ditolak') . '.');
    }
}
