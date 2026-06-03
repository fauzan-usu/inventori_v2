<?php
/**
 * SIMBADA - UserController
 * Manajemen pengguna: CRUD, reset password, toggle status, role management
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class UserController
{
    private Database $db;

    public function __construct()
    {
        requireLogin();
        requirePermission('user.manage');
        $this->db = db();
    }

    // ── Daftar Pengguna ──────────────────────────────────────────
    public function index(): void
    {
        $users = $this->db->fetchAll(
            "SELECT u.id, u.nip, u.nama, u.username, u.email, u.jabatan,
                    u.is_active, u.last_login, u.last_login_ip, u.created_at,
                    r.name AS role_name, r.slug AS role_slug, r.level AS role_level,
                    o.nama_opd, o.singkatan AS opd_singkatan
             FROM users u
             JOIN roles r ON u.role_id = r.id
             LEFT JOIN opd o ON u.opd_id = o.id
             WHERE u.is_deleted = 0
             ORDER BY r.level ASC, u.nama ASC"
        );

        $roles = $this->db->fetchAll("SELECT * FROM roles WHERE is_active=1 ORDER BY level");
        $opds  = $this->db->fetchAll("SELECT id, nama_opd FROM opd WHERE is_active=1 ORDER BY nama_opd");

        $pageTitle   = 'Manajemen Pengguna';
        $breadcrumbs = [['label' => 'Pengguna']];
        view('users.index', compact('users', 'roles', 'opds', 'pageTitle', 'breadcrumbs'));
    }

    // ── AJAX: Simpan Pengguna (Create / Update) ──────────────────
    public function save(): void
    {
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        $id       = sanitizeInt(postParam('id'));
        $nama     = sanitize(postParam('nama', ''));
        $username = sanitize(postParam('username', ''));
        $email    = sanitizeEmail(postParam('email', '')) ?: '';
        $nip      = sanitize(postParam('nip', ''));
        $jabatan  = sanitize(postParam('jabatan', ''));
        $noHp     = sanitize(postParam('no_hp', ''));
        $roleId   = sanitizeInt(postParam('role_id'));
        $opdId    = postParam('opd_id') ?: null;
        $password = postParam('password', '');
        $isActive = (int)!empty($_POST['is_active']);

        // Validasi dasar
        if (empty($nama) || empty($username) || empty($email) || !$roleId) {
            jsonResponse(false, 'Nama, username, email, dan role wajib diisi.', null, 422);
        }

        // Cek duplikat username/email
        $dupCheck = $this->db->fetchOne(
            "SELECT id FROM users WHERE (username=? OR email=?) AND id != ? AND is_deleted=0",
            [$username, $email, $id]
        );
        if ($dupCheck) {
            jsonResponse(false, 'Username atau email sudah digunakan.', null, 422);
        }

        $data = [
            'nip'      => $nip ?: null,
            'nama'     => $nama,
            'username' => $username,
            'email'    => $email,
            'jabatan'  => $jabatan ?: null,
            'no_hp'    => $noHp ?: null,
            'role_id'  => $roleId,
            'opd_id'   => $opdId,
            'is_active'=> $isActive,
        ];

        if ($id) {
            // Update: hash password baru jika diisi
            if (!empty($password)) {
                if (strlen($password) < 8) {
                    jsonResponse(false, 'Password minimal 8 karakter.', null, 422);
                }
                $data['password']           = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
                $data['password_changed_at']= date('Y-m-d H:i:s');
            }
            $this->db->update('users', $data, 'id = ?', [$id]);
            logActivity('updated', 'user', "Pengguna diperbarui: $nama");
            jsonResponse(true, 'Pengguna berhasil diperbarui.', ['id' => $id]);
        } else {
            // Create: password wajib ada
            if (empty($password) || strlen($password) < 8) {
                jsonResponse(false, 'Password wajib diisi minimal 8 karakter.', null, 422);
            }
            $data['password'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
            $newId = $this->db->insert('users', $data);
            logActivity('created', 'user', "Pengguna baru dibuat: $nama ($username)");
            jsonResponse(true, 'Pengguna berhasil ditambahkan.', ['id' => $newId]);
        }
    }

    // ── AJAX: Reset Password ─────────────────────────────────────
    public function resetPassword(int $id): void
    {
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        $newPass = postParam('new_password', '');
        if (strlen($newPass) < 8) {
            jsonResponse(false, 'Password minimal 8 karakter.', null, 422);
        }

        $this->db->update('users', [
            'password'           => password_hash($newPass, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]),
            'password_changed_at'=> date('Y-m-d H:i:s'),
            'failed_login_count' => 0,
            'locked_until'       => null,
        ], 'id = ?', [$id]);

        $user = $this->db->fetchOne("SELECT nama FROM users WHERE id=?", [$id]);
        logActivity('reset_password', 'user', "Password direset untuk: " . ($user['nama'] ?? "ID $id"));
        jsonResponse(true, 'Password berhasil direset.');
    }

    // ── AJAX: Toggle Status Aktif/Nonaktif ───────────────────────
    public function toggleStatus(int $id): void
    {
        verifyCsrf();

        // Cegah nonaktifkan diri sendiri
        if ($id === (int)currentUser()['id']) {
            jsonResponse(false, 'Anda tidak dapat menonaktifkan akun Anda sendiri.', null, 422);
        }

        $user = $this->db->fetchOne("SELECT id, is_active, nama FROM users WHERE id=? AND is_deleted=0", [$id]);
        if (!$user) jsonResponse(false, 'Pengguna tidak ditemukan.', null, 404);

        $newStatus = (int)!$user['is_active'];
        $this->db->update('users', ['is_active' => $newStatus], 'id = ?', [$id]);
        logActivity('toggle_status', 'user', "Status {$user['nama']} diubah ke " . ($newStatus ? 'aktif' : 'nonaktif'));
        jsonResponse(true, 'Status pengguna berhasil diubah.', ['is_active' => $newStatus]);
    }

    // ── AJAX: Hapus Pengguna (Soft Delete) ───────────────────────
    public function delete(int $id): void
    {
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        if ($id === (int)currentUser()['id']) {
            jsonResponse(false, 'Anda tidak dapat menghapus akun Anda sendiri.', null, 422);
        }

        $user = $this->db->fetchOne("SELECT nama FROM users WHERE id=? AND is_deleted=0", [$id]);
        if (!$user) jsonResponse(false, 'Pengguna tidak ditemukan.', null, 404);

        $this->db->update('users', ['is_deleted' => 1, 'is_active' => 0], 'id = ?', [$id]);
        logActivity('deleted', 'user', "Pengguna dihapus: {$user['nama']}");
        jsonResponse(true, "Pengguna \"{$user['nama']}\" berhasil dihapus.");
    }
}
