<?php
/**
 * SIMBADA - Security Helper
 * CSRF, XSS Protection, Session Management, Autentikasi
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

// ─── Inisialisasi Session Aman ────────────────────────────────────────────────

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME * 60,
            'path'     => '/',
            'domain'   => '',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }

    // Regenerasi session ID setiap 30 menit untuk cegah session fixation
    if (!isset($_SESSION['_last_regenerated'])) {
        session_regenerate_id(true);
        $_SESSION['_last_regenerated'] = time();
    } elseif (time() - $_SESSION['_last_regenerated'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['_last_regenerated'] = time();
    }
}

// ─── CSRF Protection ──────────────────────────────────────────────────────────

/**
 * Generate CSRF token dan simpan di session
 */
function csrfToken(): string
{
    if (empty($_SESSION[CSRF_SESSION_KEY])) {
        $_SESSION[CSRF_SESSION_KEY] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
    }
    return $_SESSION[CSRF_SESSION_KEY];
}

/**
 * Render hidden input CSRF untuk form
 */
function csrfField(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . csrfToken() . '">';
}

/**
 * Verifikasi CSRF token
 * @throws RuntimeException jika token tidak valid
 */
function verifyCsrf(): void
{
    $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!hash_equals($_SESSION[CSRF_SESSION_KEY] ?? '', $token)) {
        http_response_code(403);
        if (isAjax()) {
            jsonResponse(false, 'Token CSRF tidak valid. Muat ulang halaman dan coba lagi.', null, 403);
        }
        die('<div style="font-family:sans-serif;padding:40px;text-align:center;color:#dc2626;">
            <h2>⛔ Permintaan Ditolak</h2>
            <p>Token keamanan tidak valid. Silakan muat ulang halaman.</p>
            <a href="javascript:history.back()">Kembali</a>
        </div>');
    }

    // Regenerasi token setelah digunakan (Double Submit Pattern)
    $_SESSION[CSRF_SESSION_KEY] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
}

// ─── XSS Protection ───────────────────────────────────────────────────────────

/**
 * Sanitasi output untuk tampilan HTML (escape semua karakter berbahaya)
 */
function e(mixed $value): string
{
    if ($value === null || $value === '') return '';
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Sanitasi input teks untuk database (hapus tag HTML, trim)
 */
function sanitize(string $input): string
{
    return trim(strip_tags($input));
}

/**
 * Sanitasi input integer
 */
function sanitizeInt(mixed $value): int
{
    return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Sanitasi input float/decimal
 */
function sanitizeFloat(mixed $value): float
{
    return (float) filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
}

/**
 * Validasi dan sanitasi email
 */
function sanitizeEmail(string $email): string|false
{
    $clean = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    return filter_var($clean, FILTER_VALIDATE_EMAIL) ? $clean : false;
}

// ─── Autentikasi & Otorisasi ──────────────────────────────────────────────────

/**
 * Cek apakah pengguna sudah login
 */
function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_role']);
}

/**
 * Wajibkan login, redirect ke halaman login jika belum
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        $redirect = urlencode(currentUrl());
        redirect(BASE_URL . 'login?redirect=' . $redirect);
    }

    // Cek session timeout
    if (isset($_SESSION['_last_activity'])) {
        $idle = time() - $_SESSION['_last_activity'];
        if ($idle > SESSION_LIFETIME * 60) {
            logoutUser();
            redirect(BASE_URL . 'login?reason=timeout');
        }
    }
    $_SESSION['_last_activity'] = time();
}

/**
 * Wajibkan permission tertentu
 * @param string|array $permissions Satu atau lebih permission slug
 */
function requirePermission(string|array $permissions): void
{
    requireLogin();
    $permissions = (array)$permissions;

    foreach ($permissions as $perm) {
        if (hasPermission($perm)) return; // cukup punya satu
    }

    if (isAjax()) {
        jsonResponse(false, 'Anda tidak memiliki hak akses untuk tindakan ini.', null, 403);
    }

    http_response_code(403);
    view('errors.403');
    exit;
}

/**
 * Cek apakah pengguna memiliki permission tertentu
 */
function hasPermission(string $permission): bool
{
    if (!isLoggedIn()) return false;

    // Super Admin memiliki semua permission
    if ($_SESSION['user_role'] === 'super-admin') return true;

    $permissions = $_SESSION['permissions'] ?? [];
    return in_array($permission, $permissions, true);
}

/**
 * Cek role pengguna
 */
function hasRole(string|array $roles): bool
{
    if (!isLoggedIn()) return false;
    $roles = (array)$roles;
    return in_array($_SESSION['user_role'], $roles, true);
}

/**
 * Proses login pengguna - validasi kredensial dan buat session
 * @return array ['success', 'message', 'user']
 */
function loginUser(string $username, string $password, bool $remember = false): array
{
    $user = db()->fetchOne(
        "SELECT u.*, r.slug AS role_slug, r.name AS role_name, r.level AS role_level
         FROM users u
         JOIN roles r ON u.role_id = r.id
         WHERE (u.username = ? OR u.email = ?) AND u.is_deleted = 0",
        [$username, $username]
    );

    // Cek user tidak ditemukan
    if (!$user) {
        return ['success' => false, 'message' => 'Username atau password salah.'];
    }

    // Cek akun aktif
    if (!$user['is_active']) {
        return ['success' => false, 'message' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.'];
    }

    // Cek apakah akun dikunci
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $sisa = ceil((strtotime($user['locked_until']) - time()) / 60);
        return ['success' => false, 'message' => "Akun dikunci sementara. Coba lagi dalam {$sisa} menit."];
    }

    // Verifikasi password bcrypt
    if (!password_verify($password, $user['password'])) {
        $failCount = $user['failed_login_count'] + 1;
        $lockUntil = null;

        if ($failCount >= MAX_FAILED_LOGIN) {
            $lockUntil = date('Y-m-d H:i:s', time() + LOCKOUT_DURATION * 60);
            $failCount = 0;
        }

        db()->update('users',
            ['failed_login_count' => $failCount, 'locked_until' => $lockUntil],
            'id = ?', [$user['id']]
        );

        $remaining = MAX_FAILED_LOGIN - $failCount;
        return [
            'success' => false,
            'message' => $lockUntil
                ? "Terlalu banyak percobaan. Akun dikunci selama " . LOCKOUT_DURATION . " menit."
                : "Password salah. Tersisa {$remaining} percobaan."
        ];
    }

    // Perlu re-hash jika cost factor berubah
    if (password_needs_rehash($user['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST])) {
        db()->update('users',
            ['password' => password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST])],
            'id = ?', [$user['id']]
        );
    }

    // Ambil permissions
    $permissions = db()->fetchAll(
        "SELECT p.slug FROM permissions p
         JOIN role_permissions rp ON p.id = rp.permission_id
         WHERE rp.role_id = ?",
        [$user['role_id']]
    );
    $permSlugs = array_column($permissions, 'slug');

    // Set session
    session_regenerate_id(true);
    $_SESSION = []; // bersihkan session lama
    $_SESSION['user_id']        = $user['id'];
    $_SESSION['user_nama']      = $user['nama'];
    $_SESSION['user_email']     = $user['email'];
    $_SESSION['user_username']  = $user['username'];
    $_SESSION['user_role']      = $user['role_slug'];
    $_SESSION['user_role_name'] = $user['role_name'];
    $_SESSION['user_role_level']= $user['role_level'];
    $_SESSION['user_foto']      = $user['foto'];
    $_SESSION['opd_id']         = $user['opd_id'];
    $_SESSION['permissions']    = $permSlugs;
    $_SESSION['_last_activity'] = time();
    $_SESSION['_last_regenerated'] = time();
    $_SESSION[CSRF_SESSION_KEY] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));

    // Update last login
    db()->update('users', [
        'last_login'          => date('Y-m-d H:i:s'),
        'last_login_ip'       => getClientIP(),
        'failed_login_count'  => 0,
        'locked_until'        => null,
    ], 'id = ?', [$user['id']]);

    logActivity('login', 'auth', "Login berhasil dari IP " . getClientIP());

    return ['success' => true, 'message' => 'Login berhasil.', 'user' => $user];
}

/**
 * Logout pengguna dan hapus session
 */
function logoutUser(): void
{
    if (isLoggedIn()) {
        logActivity('logout', 'auth', 'Pengguna logout');
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Mendapatkan data pengguna yang sedang login dari session
 */
function currentUser(): array
{
    return [
        'id'         => $_SESSION['user_id']        ?? null,
        'nama'       => $_SESSION['user_nama']       ?? '',
        'email'      => $_SESSION['user_email']      ?? '',
        'username'   => $_SESSION['user_username']   ?? '',
        'role'       => $_SESSION['user_role']       ?? '',
        'role_name'  => $_SESSION['user_role_name']  ?? '',
        'role_level' => $_SESSION['user_role_level'] ?? 99,
        'foto'       => $_SESSION['user_foto']       ?? null,
        'opd_id'     => $_SESSION['opd_id']          ?? null,
    ];
}

/**
 * Set header keamanan HTTP
 */
function setSecurityHeaders(): void
{
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; "
         . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; "
         . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; "
         . "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; "
         . "img-src 'self' data: blob:; "
         . "connect-src 'self';");
}
