<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class AuditController
{
    private Database $db;
    public function __construct() { requireLogin(); $this->db = db(); }
    public function index(): void
    {
        requirePermission('audit.view');
        $audits=$this->db->fetchAll(
            "SELECT al.*, o.nama_opd, u.nama AS auditor_nama
             FROM audit_logs al LEFT JOIN opd o ON al.opd_id=o.id LEFT JOIN users u ON al.auditor_id=u.id
             ORDER BY al.created_at DESC LIMIT 100");
        $pageTitle='Audit Aset'; $breadcrumbs=[['label'=>'Audit']];
        view('audit.index', compact('audits','pageTitle','breadcrumbs'));
    }
    public function activityLog(): void
    {
        requirePermission('audit.view');
        $logs=$this->db->fetchAll(
            "SELECT al.*, u.nama AS user_nama FROM activity_logs al
             LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 200");
        $pageTitle='Log Aktivitas'; $breadcrumbs=[['label'=>'Audit','url'=>BASE_URL.'audit'],['label'=>'Log Aktivitas']];
        view('audit.activity-log', compact('logs','pageTitle','breadcrumbs'));
    }
}
