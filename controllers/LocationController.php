<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class LocationController
{
    private Database $db;
    public function __construct() { requireLogin(); requirePermission('location.manage'); $this->db = db(); }
    public function index(): void
    {
        $user = currentUser();
        $cond = $user['opd_id'] ? 'WHERE l.opd_id = ?' : '';
        $p    = $user['opd_id'] ? [$user['opd_id']] : [];
        $locations = $this->db->fetchAll(
            "SELECT l.*, o.nama_opd,
             (SELECT COUNT(*) FROM rooms r WHERE r.location_id=l.id) AS jumlah_ruangan,
             (SELECT COUNT(*) FROM assets a JOIN rooms r ON a.room_id=r.id WHERE r.location_id=l.id AND a.is_deleted=0) AS jumlah_aset
             FROM locations l LEFT JOIN opd o ON l.opd_id=o.id $cond ORDER BY l.nama_lokasi", $p);
        $opds = $this->db->fetchAll("SELECT id,nama_opd FROM opd WHERE is_active=1 ORDER BY nama_opd");
        $pageTitle='Lokasi/Gedung'; $breadcrumbs=[['label'=>'Lokasi']];
        view('locations.index', compact('locations','opds','pageTitle','breadcrumbs'));
    }
    public function save(): void
    {
        if (!isMethod('POST')) jsonResponse(false,'Metode tidak valid.',null,405);
        verifyCsrf();
        $id=$_POST['id']??0; $kode=strtoupper(sanitize($_POST['kode_lokasi']??'')); $nama=sanitize($_POST['nama_lokasi']??'');
        $opdId=$_POST['opd_id']??null; $alamat=sanitize($_POST['alamat']??'');
        if (!$kode||!$nama) jsonResponse(false,'Kode dan nama wajib diisi.',null,422);
        $dup=$this->db->fetchOne("SELECT id FROM locations WHERE kode_lokasi=? AND id!=?",[$kode,$id]);
        if ($dup) jsonResponse(false,'Kode lokasi sudah digunakan.',null,422);
        $data=['kode_lokasi'=>$kode,'nama_lokasi'=>$nama,'opd_id'=>$opdId,'alamat'=>$alamat];
        if ($id) { $this->db->update('locations',$data,'id=?',[$id]); jsonResponse(true,'Lokasi diperbarui.',['id'=>$id]); }
        else { $nid=$this->db->insert('locations',$data); jsonResponse(true,'Lokasi disimpan.',['id'=>$nid]); }
    }
    public function delete(int $id): void
    {
        verifyCsrf();
        $jml=$this->db->fetchColumn("SELECT COUNT(*) FROM rooms WHERE location_id=?",[$id]);
        if ($jml>0) jsonResponse(false,"Hapus $jml ruangan terlebih dahulu.",null,422);
        $loc=$this->db->fetchOne("SELECT nama_lokasi FROM locations WHERE id=?",[$id]);
        $this->db->delete('locations','id=?',[$id]);
        jsonResponse(true,"Lokasi '{$loc['nama_lokasi']}' berhasil dihapus.");
    }
}
