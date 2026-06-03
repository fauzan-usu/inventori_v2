<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class UnitController
{
    private Database $db;
    public function __construct() { requireLogin(); requirePermission('unit.manage'); $this->db = db(); }
    public function index(): void
    {
        $units=$this->db->fetchAll("SELECT u.*,(SELECT COUNT(*) FROM assets a WHERE a.unit_id=u.id AND a.is_deleted=0) AS jumlah_aset FROM units u ORDER BY u.nama_satuan");
        $pageTitle='Satuan Barang'; $breadcrumbs=[['label'=>'Satuan']];
        view('units.index', compact('units','pageTitle','breadcrumbs'));
    }
    public function save(): void
    {
        if (!isMethod('POST')) jsonResponse(false,'Metode tidak valid.',null,405);
        verifyCsrf();
        $id=$_POST['id']??0; $kode=strtoupper(sanitize($_POST['kode_satuan']??'')); $nama=sanitize($_POST['nama_satuan']??'');
        if (!$kode||!$nama) jsonResponse(false,'Kode dan nama wajib diisi.',null,422);
        $dup=$this->db->fetchOne("SELECT id FROM units WHERE kode_satuan=? AND id!=?",[$kode,$id]);
        if ($dup) jsonResponse(false,'Kode satuan sudah digunakan.',null,422);
        $data=['kode_satuan'=>$kode,'nama_satuan'=>$nama,'keterangan'=>sanitize($_POST['keterangan']??''),'is_active'=>(int)!empty($_POST['is_active'])];
        if ($id) { $this->db->update('units',$data,'id=?',[$id]); jsonResponse(true,'Satuan diperbarui.',['id'=>$id]); }
        else { $nid=$this->db->insert('units',$data); jsonResponse(true,'Satuan disimpan.',['id'=>$nid]); }
    }
    public function delete(int $id): void
    {
        verifyCsrf();
        $jml=$this->db->fetchColumn("SELECT COUNT(*) FROM assets WHERE unit_id=? AND is_deleted=0",[$id]);
        if ($jml>0) jsonResponse(false,"Masih ada $jml aset dengan satuan ini.",null,422);
        $u=$this->db->fetchOne("SELECT nama_satuan FROM units WHERE id=?",[$id]);
        $this->db->delete('units','id=?',[$id]);
        jsonResponse(true,"Satuan '{$u['nama_satuan']}' berhasil dihapus.");
    }
}
