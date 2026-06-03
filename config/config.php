<?php
/**
 * SIMBADA - Sistem Informasi Manajemen Barang Daerah
 * File Konfigurasi Utama
 * 
 * @version 1.0.0
 * @author  Tim Pengembang SIMBADA
 */

// ─── Keamanan: Cegah akses langsung ───────────────────────────────────────────
defined('SIMBADA_APP') or define('SIMBADA_APP', true);

// ─── Konstanta Path ───────────────────────────────────────────────────────────
define('ROOT_PATH',     dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('CONFIG_PATH',   ROOT_PATH . 'config'      . DIRECTORY_SEPARATOR);
define('CTRL_PATH',     ROOT_PATH . 'controllers' . DIRECTORY_SEPARATOR);
define('MODEL_PATH',    ROOT_PATH . 'models'      . DIRECTORY_SEPARATOR);
define('VIEW_PATH',     ROOT_PATH . 'views'       . DIRECTORY_SEPARATOR);
define('HELPER_PATH',   ROOT_PATH . 'helpers'     . DIRECTORY_SEPARATOR);
define('UPLOAD_PATH',   ROOT_PATH . 'uploads'     . DIRECTORY_SEPARATOR);
define('LOG_PATH',      ROOT_PATH . 'logs'        . DIRECTORY_SEPARATOR);

// ─── Konstanta URL ────────────────────────────────────────────────────────────
define('BASE_URL',      'http://localhost/simbada/');
define('ASSET_URL',     BASE_URL  . 'assets/');
define('UPLOAD_URL',    BASE_URL  . 'uploads/');

// ─── Konfigurasi Aplikasi ─────────────────────────────────────────────────────
define('APP_NAME',      'SIMBADA');
define('APP_FULL_NAME', 'Sistem Informasi Manajemen Barang Daerah');
define('APP_VERSION',   '1.0.0');
define('APP_INSTANSI',  'Pemerintah Kota Medan');
define('APP_TIMEZONE',  'Asia/Jakarta');
define('APP_LOCALE',    'id_ID');

// ─── Konfigurasi Database ─────────────────────────────────────────────────────
define('DB_HOST',       getenv('DB_HOST')     ?: 'localhost');
define('DB_PORT',       getenv('DB_PORT')     ?: '3306');
define('DB_NAME',       getenv('DB_NAME')     ?: 'simbada_db');
define('DB_USER',       getenv('DB_USER')     ?: 'root');
define('DB_PASS',       getenv('DB_PASS')     ?: '');
define('DB_CHARSET',    'utf8mb4');

// ─── Konfigurasi Session ──────────────────────────────────────────────────────
define('SESSION_LIFETIME',  120);   // menit
define('SESSION_NAME',      'SIMBADA_SESS');
define('MAX_FAILED_LOGIN',  5);
define('LOCKOUT_DURATION',  30);    // menit

// ─── Konfigurasi Upload ───────────────────────────────────────────────────────
define('MAX_FILE_SIZE',     5242880);  // 5 MB dalam bytes
define('ALLOWED_IMG_TYPES', ['image/jpeg','image/png','image/webp','image/gif']);
define('ALLOWED_DOC_TYPES', ['application/pdf','application/msword',
                              'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                              'application/vnd.ms-excel',
                              'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);

// ─── Konfigurasi Keamanan ─────────────────────────────────────────────────────
define('BCRYPT_COST',       12);
define('CSRF_TOKEN_LENGTH', 32);
define('CSRF_SESSION_KEY',  '_csrf_token');

// ─── Konfigurasi Pagination ───────────────────────────────────────────────────
define('ITEMS_PER_PAGE',    25);

// ─── Mode Debug (nonaktifkan di production) ───────────────────────────────────
define('DEBUG_MODE',        getenv('APP_DEBUG') === 'true');

// ─── Inisialisasi Zona Waktu & Error Handling ─────────────────────────────────
date_default_timezone_set(APP_TIMEZONE);
setlocale(LC_ALL, APP_LOCALE . '.UTF-8');

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', LOG_PATH . 'php_error.log');
}

// ─── Autoloader Sederhana ─────────────────────────────────────────────────────
spl_autoload_register(function (string $className): void {
    $paths = [MODEL_PATH, CTRL_PATH, HELPER_PATH];
    foreach ($paths as $path) {
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ─── Load Helper Inti ─────────────────────────────────────────────────────────
require_once HELPER_PATH . 'functions.php';
require_once HELPER_PATH . 'security.php';
