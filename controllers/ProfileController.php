<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class ProfileController
{
    private Database $db;
    public function __construct() { requireLogin(); $this->db = db(); }
    public function index(): void
    {
        $user = currentUser();
        $data = $this->db->fetchOne("SELECT u.*, r.name AS role_name, o.nama_opd FROM users u JOIN roles r ON u.role_id=r.id LEFT JOIN opd o ON u.opd_id=o.id WHERE u.id=?", [$user['id']]);
        $pageTitle='Profil Saya'; $breadcrumbs=[['label'=>'Profil']];
        view('profile.index', compact('data','pageTitle','breadcrumbs'));
    }
    public function update(): void
    {
        if (!isMethod('POST')) redirect(BASE_URL.'profile');
        verifyCsrf();
        $user = currentUser();
        $nama = sanitize(postParam('nama',''));
        $noHp = sanitize(postParam('no_hp',''));
        $jabatan = sanitize(postParam('jabatan',''));
        if (empty($nama)) redirect(BASE_URL.'profile','Nama tidak boleh kosong.','error');
        $upd = ['nama'=>$nama,'no_hp'=>$noHp,'jabatan'=>$jabatan];
        if (!empty($_FILES['foto']['name'])) {
            $up = uploadFile($_FILES['foto'],'profiles',ALLOWED_IMG_TYPES);
            if ($up['success']) { $upd['foto']=$up['path']; $_SESSION['user_foto']=$up['path']; }
        }
        $this->db->update('users',$upd,'id=?',[$user['id']]);
        $_SESSION['user_nama'] = $nama;
        redirect(BASE_URL.'profile','Profil berhasil diperbarui.','success');
    }
    public function changePassword(): void
    {
        if (!isMethod('POST')) redirect(BASE_URL.'profile');
        verifyCsrf();
        $user  = currentUser();
        $old   = postParam('old_password','');
        $new   = postParam('new_password','');
        $conf  = postParam('confirm_password','');
        $dbUser= $this->db->fetchOne("SELECT password FROM users WHERE id=?",[$user['id']]);
        if (!password_verify($old,$dbUser['password'])) redirect(BASE_URL.'profile','Password lama salah.','error');
        if (strlen($new)<8) redirect(BASE_URL.'profile','Password baru minimal 8 karakter.','error');
        if ($new!==$conf) redirect(BASE_URL.'profile','Konfirmasi password tidak cocok.','error');
        $this->db->update('users',['password'=>password_hash($new,PASSWORD_BCRYPT,['cost'=>BCRYPT_COST]),'password_changed_at'=>date('Y-m-d H:i:s')],'id=?',[$user['id']]);
        redirect(BASE_URL.'profile','Password berhasil diubah.','success');
    }
}
