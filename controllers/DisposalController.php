<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');

class DisposalController
{
    private Database $db;

    public function __construct()
    {
        requireLogin();
        $this->db = db();
    }

    public function index(): void
    {
        requirePermission('disposal.view');
        $user  = currentUser();
        $cond  = $user['opd_id'] ? 'WHERE a.opd_id = ?' : '';
        $params = $user['opd_id'] ? [$user['opd_id']] : [];

        $disposals = $this->db->fetchAll(
            "SELECT d.*, a.nama_barang, a.nomor_register, a.harga_perolehan, o.singkatan AS opd
             FROM disposals d
             JOIN assets a ON d.asset_id = a.id
             JOIN opd o    ON a.opd_id   = o.id
             $cond ORDER BY d.created_at DESC",
            $params
        );

        $pageTitle = 'Penghapusan Aset';
        $breadcrumbs = [['label' => 'Penghapusan']];
        view('disposals.index', compact('disposals','pageTitle','breadcrumbs'));
    }

    public function create(): void
    {
        requirePermission('disposal.create');
        $assetId = getParam('asset_id');
        $asset   = $assetId ? $this->db->fetchOne(
            "SELECT a.*, c.nama_kategori FROM assets a
             LEFT JOIN categories c ON a.category_id=c.id
             WHERE a.id=? AND a.is_deleted=0", [$assetId]
        ) : null;
        $pageTitle = 'Ajukan Penghapusan';
        $breadcrumbs = [['label'=>'Penghapusan','url'=>BASE_URL.'disposals'],['label'=>'Ajukan']];
        view('disposals.form', compact('asset','pageTitle','breadcrumbs'));
    }

    public function store(): void
    {
        requirePermission('disposal.create');
        if (!isMethod('POST')) redirect(BASE_URL.'disposals');
        verifyCsrf();

        $assetId = sanitizeInt(postParam('asset_id'));
        $alasan  = sanitize(postParam('alasan_penghapusan','lainnya'));
        $uraian  = sanitize(postParam('uraian_alasan',''));
        $nilai   = sanitizeFloat(str_replace(['.', ','], ['', '.'], postParam('nilai_sisa','0')));
        $cara    = postParam('cara_penghapusan') ?: null;

        if (!$assetId || empty($uraian)) {
            redirect(BASE_URL.'disposals/create', 'Field wajib tidak boleh kosong.', 'error');
        }

        $user  = currentUser();
        $nomor = generateNomorDokumen('HPS', 'disposals', 'nomor_penghapusan');

        $dokPath = null;
        if (!empty($_FILES['dokumen_sk']['name'])) {
            $up = uploadFile($_FILES['dokumen_sk'], 'disposals', ALLOWED_DOC_TYPES);
            if ($up['success']) $dokPath = $up['path'];
        }

        $this->db->insert('disposals', [
            'nomor_penghapusan'  => $nomor,
            'asset_id'           => $assetId,
            'alasan_penghapusan' => $alasan,
            'uraian_alasan'      => $uraian,
            'nomor_sk_penghapusan'=> sanitize(postParam('nomor_sk','')),
            'tanggal_sk'         => postParam('tanggal_sk') ?: null,
            'nilai_sisa'         => $nilai,
            'cara_penghapusan'   => $cara,
            'dokumen_sk'         => $dokPath,
            'status'             => 'diajukan',
            'created_by'         => $user['id'],
        ]);

        logActivity('created','disposal',"Penghapusan diajukan: $nomor");
        redirect(BASE_URL.'disposals', "Pengajuan penghapusan $nomor berhasil diajukan.", 'success');
    }

    public function approve(int $id): void
    {
        requirePermission('disposal.approve');
        verifyCsrf();

        $aksi = postParam('aksi');
        $user = currentUser();
        $disp = $this->db->fetchOne("SELECT * FROM disposals WHERE id=?", [$id]);
        if (!$disp) jsonResponse(false, 'Tidak ditemukan.', null, 404);

        $newStatus = ($aksi === 'setujui') ? 'selesai' : 'ditolak';
        $this->db->update('disposals', [
            'status'      => $newStatus,
            'approved_by' => $user['id'],
            'approved_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);

        if ($newStatus === 'selesai') {
            $this->db->update('assets', [
                'status_aset' => 'dihapus',
                'is_deleted'  => 1,
                'deleted_at'  => date('Y-m-d H:i:s'),
                'deleted_by'  => $user['id'],
            ], 'id = ?', [$disp['asset_id']]);
        }

        logActivity($aksi,'disposal',"Penghapusan #$id $aksi");
        jsonResponse(true, "Penghapusan berhasil " . ($newStatus === 'selesai' ? 'disetujui' : 'ditolak') . '.');
    }
}
