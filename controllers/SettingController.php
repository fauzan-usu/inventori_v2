<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class SettingController
{
    private Database $db;
    public function __construct() { requireLogin(); $this->db = db(); }
    public function index(): void
    {
        requirePermission('setting.manage');
        $settings=$this->db->fetchAll("SELECT * FROM system_settings WHERE opd_id IS NULL ORDER BY group_name, setting_key");
        $grouped=[];
        foreach ($settings as $s) $grouped[$s['group_name']][]=$s;
        $pageTitle='Pengaturan Sistem'; $breadcrumbs=[['label'=>'Pengaturan']];
        view('settings.index', compact('grouped','pageTitle','breadcrumbs'));
    }
    public function save(): void
    {
        requirePermission('setting.manage');
        if (!isMethod('POST')) redirect(BASE_URL.'settings');
        verifyCsrf();
        foreach ($_POST as $key=>$val) {
            if (str_starts_with($key,'_')) continue;
            $this->db->update('system_settings',['setting_value'=>sanitize((string)$val)],'setting_key=? AND opd_id IS NULL',[$key]);
        }
        redirect(BASE_URL.'settings','Pengaturan berhasil disimpan.','success');
    }
    public function toggleDarkMode(): void
    {
        if (!isMethod('POST')) jsonResponse(false,'Invalid.',null,405);
        $mode = json_decode(file_get_contents('php://input'), true)['mode'] ?? 'light';
        $_SESSION['dark_mode'] = ($mode === 'dark') ? 'dark' : 'light';
        jsonResponse(true,'OK');
    }
}
