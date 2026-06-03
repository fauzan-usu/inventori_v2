<?php
defined('SIMBADA_APP') or die('Direct access not permitted.');
class NotificationController
{
    private Database $db;
    public function __construct() { requireLogin(); $this->db = db(); }
    public function index(): void
    {
        $user  = currentUser();
        $notifs=$this->db->fetchAll(
            "SELECT * FROM notifications WHERE (user_id=? OR user_id IS NULL) AND (expires_at IS NULL OR expires_at>NOW())
             ORDER BY created_at DESC LIMIT 50", [$user['id']]);
        $pageTitle='Notifikasi'; $breadcrumbs=[['label'=>'Notifikasi']];
        view('notifications.index', compact('notifs','pageTitle','breadcrumbs'));
    }
    public function markRead(int $id): void
    {
        $user = currentUser();
        $this->db->update('notifications',['is_read'=>1,'read_at'=>date('Y-m-d H:i:s')],'id=? AND (user_id=? OR user_id IS NULL)',[$id,$user['id']]);
        jsonResponse(true,'OK');
    }
    public function markAllRead(): void
    {
        verifyCsrf();
        $user = currentUser();
        $this->db->update('notifications',['is_read'=>1,'read_at'=>date('Y-m-d H:i:s')],'(user_id=? OR user_id IS NULL) AND is_read=0',[$user['id']]);
        jsonResponse(true,'Semua notifikasi ditandai dibaca.');
    }
}
