<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class ApiController
{
    private Database $db;
    public function __construct() { $this->db = db(); }

    public function index(): void { jsonResponse(true,'SIMBADA API v1.0',['version'=>'1.0','status'=>'active']); }

    public function publicStats(): void
    {
        $data = [
            'total_aset'  => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM assets WHERE is_deleted=0"),
            'total_opd'   => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM opd WHERE is_active=1"),
            'total_users' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE is_active=1 AND is_deleted=0"),
        ];
        jsonResponse(true,'OK',$data);
    }

    public function assets(): void
    {
        requireLogin();
        $user  = currentUser();
        $limit = min(100, max(1, (int)getParam('limit',25)));
        $page  = max(1,(int)getParam('page',1));
        $off   = ($page-1)*$limit;
        $cond  = $user['opd_id'] ? "AND a.opd_id={$user['opd_id']}" : '';
        $total = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM assets a WHERE a.is_deleted=0 $cond");
        $rows  = $this->db->fetchAll(
            "SELECT a.id,a.nomor_register,a.kode_barang,a.nama_barang,a.merk,a.tipe,
                    a.tahun_perolehan,a.harga_perolehan,a.nilai_buku,a.status_aset,
                    c.nama_kategori,ac.nama_kondisi,r.nama_ruangan,o.nama_opd
             FROM assets a
             LEFT JOIN categories c ON a.category_id=c.id
             LEFT JOIN asset_conditions ac ON a.condition_id=ac.id
             LEFT JOIN rooms r ON a.room_id=r.id
             LEFT JOIN opd o ON a.opd_id=o.id
             WHERE a.is_deleted=0 $cond
             ORDER BY a.created_at DESC LIMIT ? OFFSET ?",[$limit,$off]);
        jsonResponse(true,'OK',['total'=>$total,'page'=>$page,'limit'=>$limit,'data'=>$rows]);
    }

    public function assetDetail(int $id): void
    {
        requireLogin();
        $a = $this->db->fetchOne("SELECT * FROM v_assets_detail WHERE id=?",[$id]);
        if (!$a) jsonResponse(false,'Aset tidak ditemukan.',null,404);
        jsonResponse(true,'OK',$a);
    }
}
