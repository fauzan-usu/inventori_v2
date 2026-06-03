<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class RoomController
{
    private Database $db;
    public function __construct() { requireLogin(); requirePermission('room.manage'); $this->db = db(); }
    public function index(): void
    {
        $rooms = $this->db->fetchAll(
            "SELECT r.*, l.nama_lokasi, l.kode_lokasi,
             (SELECT COUNT(*) FROM assets a WHERE a.room_id=r.id AND a.is_deleted=0) AS jumlah_aset
             FROM rooms r JOIN locations l ON r.location_id=l.id ORDER BY l.nama_lokasi, r.nama_ruangan");
        $locations = $this->db->fetchAll("SELECT id,nama_lokasi,kode_lokasi FROM locations WHERE is_active=1 ORDER BY nama_lokasi");
        $pageTitle='Ruangan'; $breadcrumbs=[['label'=>'Ruangan']];
        view('rooms.index', compact('rooms','locations','pageTitle','breadcrumbs'));
    }
    public function save(): void
    {
        if (!isMethod('POST')) jsonResponse(false,'Metode tidak valid.',null,405);
        verifyCsrf();
        $id=$_POST['id']??0; $kode=strtoupper(sanitize($_POST['kode_ruangan']??'')); $nama=sanitize($_POST['nama_ruangan']??'');
        $locId=sanitizeInt($_POST['location_id']??0); $lantai=sanitize($_POST['lantai']??''); $fungsi=sanitize($_POST['fungsi']??''); $pj=sanitize($_POST['penanggung_jawab']??'');
        if (!$kode||!$nama||!$locId) jsonResponse(false,'Kode, nama, dan lokasi wajib diisi.',null,422);
        $dup=$this->db->fetchOne("SELECT id FROM rooms WHERE kode_ruangan=? AND id!=?",[$kode,$id]);
        if ($dup) jsonResponse(false,'Kode ruangan sudah digunakan.',null,422);
        $data=['kode_ruangan'=>$kode,'nama_ruangan'=>$nama,'location_id'=>$locId,'lantai'=>$lantai,'fungsi'=>$fungsi,'penanggung_jawab'=>$pj];
        if ($id) { $this->db->update('rooms',$data,'id=?',[$id]); jsonResponse(true,'Ruangan diperbarui.',['id'=>$id]); }
        else { $nid=$this->db->insert('rooms',$data); jsonResponse(true,'Ruangan disimpan.',['id'=>$nid]); }
    }
    public function delete(int $id): void
    {
        verifyCsrf();
        $jml=$this->db->fetchColumn("SELECT COUNT(*) FROM assets WHERE room_id=? AND is_deleted=0",[$id]);
        if ($jml>0) jsonResponse(false,"Masih ada $jml aset di ruangan ini.",null,422);
        $r=$this->db->fetchOne("SELECT nama_ruangan FROM rooms WHERE id=?",[$id]);
        $this->db->delete('rooms','id=?',[$id]);
        jsonResponse(true,"Ruangan '{$r['nama_ruangan']}' berhasil dihapus.");
    }
}
