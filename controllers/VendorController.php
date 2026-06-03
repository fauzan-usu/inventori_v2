<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class VendorController
{
    private Database $db;
    public function __construct() { requireLogin(); requirePermission('vendor.manage'); $this->db = db(); }
    public function index(): void
    {
        $vendors=$this->db->fetchAll("SELECT v.*,(SELECT COUNT(*) FROM assets a WHERE a.vendor_id=v.id AND a.is_deleted=0) AS jumlah_aset FROM vendors v ORDER BY v.nama_vendor");
        $pageTitle='Vendor/Pemasok'; $breadcrumbs=[['label'=>'Vendor']];
        view('vendors.index', compact('vendors','pageTitle','breadcrumbs'));
    }
    public function save(): void
    {
        if (!isMethod('POST')) jsonResponse(false,'Metode tidak valid.',null,405);
        verifyCsrf();
        $id=$_POST['id']??0; $kode=strtoupper(sanitize($_POST['kode_vendor']??'')); $nama=sanitize($_POST['nama_vendor']??'');
        if (!$kode||!$nama) jsonResponse(false,'Kode dan nama wajib diisi.',null,422);
        $dup=$this->db->fetchOne("SELECT id FROM vendors WHERE kode_vendor=? AND id!=?",[$kode,$id]);
        if ($dup) jsonResponse(false,'Kode vendor sudah digunakan.',null,422);
        $data=['kode_vendor'=>$kode,'nama_vendor'=>$nama,'jenis'=>($_POST['jenis']??'supplier'),'alamat'=>sanitize($_POST['alamat']??''),'telepon'=>sanitize($_POST['telepon']??''),'email'=>sanitize($_POST['email']??''),'npwp'=>sanitize($_POST['npwp']??''),'kontak_person'=>sanitize($_POST['kontak_person']??''),'is_active'=>(int)!empty($_POST['is_active'])];
        if ($id) { $this->db->update('vendors',$data,'id=?',[$id]); jsonResponse(true,'Vendor diperbarui.',['id'=>$id]); }
        else { $nid=$this->db->insert('vendors',$data); jsonResponse(true,'Vendor disimpan.',['id'=>$nid]); }
    }
    public function delete(int $id): void
    {
        verifyCsrf();
        $jml=$this->db->fetchColumn("SELECT COUNT(*) FROM assets WHERE vendor_id=? AND is_deleted=0",[$id]);
        if ($jml>0) jsonResponse(false,"Masih ada $jml aset dari vendor ini.",null,422);
        $v=$this->db->fetchOne("SELECT nama_vendor FROM vendors WHERE id=?",[$id]);
        $this->db->delete('vendors','id=?',[$id]);
        jsonResponse(true,"Vendor '{$v['nama_vendor']}' berhasil dihapus.");
    }
}
