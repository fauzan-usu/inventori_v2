<?php
/**
 * SIMBADA - Helper Functions Umum
 * Kumpulan fungsi utilitas yang digunakan di seluruh sistem
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

// ─── Format & Konversi ─────────────────────────────────────────────────────────

/**
 * Format angka ke format mata uang Rupiah
 * Contoh: 1500000 → "Rp 1.500.000"
 */
function formatRupiah(float $amount, bool $withPrefix = true): string
{
    $formatted = number_format($amount, 0, ',', '.');
    return $withPrefix ? 'Rp ' . $formatted : $formatted;
}

/**
 * Format tanggal dari Y-m-d ke format Indonesia
 * Contoh: "2026-06-02" → "02 Juni 2026"
 */
function formatTanggal(?string $date, string $format = 'd F Y'): string
{
    if (empty($date) || $date === '0000-00-00') return '-';

    $bulan = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    $ts = strtotime($date);
    if ($ts === false) return '-';

    $result = date($format, $ts);
    foreach ($bulan as $num => $name) {
        $result = str_replace(date('F', mktime(0,0,0,$num,1)), $name, $result);
    }
    return $result;
}

/**
 * Format datetime ke format Indonesia lengkap
 * Contoh: "02 Juni 2026, 14:30 WIB"
 */
function formatDatetime(?string $datetime): string
{
    if (empty($datetime)) return '-';
    return formatTanggal(substr($datetime, 0, 10)) . ', ' . substr($datetime, 11, 5) . ' WIB';
}

/**
 * Potong string panjang dengan ellipsis
 */
function truncate(string $text, int $length = 50, string $suffix = '...'): string
{
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Format ukuran file bytes ke readable
 * Contoh: 1048576 → "1 MB"
 */
function formatFileSize(int $bytes): string
{
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

/**
 * Konversi nilai negatif atau nol ke tanda strip
 */
function nilaiAtauStrip(mixed $value): string
{
    return ($value === null || $value === '' || $value == 0) ? '-' : (string)$value;
}

// ─── Redirect & Response ───────────────────────────────────────────────────────

/**
 * Redirect ke URL dengan pesan flash
 */
function redirect(string $url, ?string $message = null, string $type = 'success'): never
{
    if ($message !== null) {
        setFlash($type, $message);
    }
    header("Location: $url");
    exit;
}

/**
 * Response JSON untuk AJAX/API
 */
function jsonResponse(bool $success, string $message, mixed $data = null, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'   => $success,
        'message'   => $message,
        'data'      => $data,
        'timestamp' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Cek apakah request adalah AJAX
 */
function isAjax(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Cek metode HTTP request
 */
function isMethod(string $method): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD']) === strtoupper($method);
}

// ─── Flash Message ─────────────────────────────────────────────────────────────

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][$type][] = $message;
}

function getFlash(): array
{
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

function hasFlash(): bool
{
    return !empty($_SESSION['flash']);
}

// ─── Pagination ────────────────────────────────────────────────────────────────

/**
 * Hitung data pagination
 * @return array ['total','page','per_page','total_pages','offset','has_prev','has_next']
 */
function paginate(int $total, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
{
    $totalPages = (int)ceil($total / $perPage);
    $page       = max(1, min($page, max(1, $totalPages)));
    $offset     = ($page - 1) * $perPage;

    return [
        'total'       => $total,
        'page'        => $page,
        'per_page'    => $perPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
        'has_prev'    => $page > 1,
        'has_next'    => $page < $totalPages,
        'from'        => $total === 0 ? 0 : $offset + 1,
        'to'          => min($offset + $perPage, $total),
    ];
}

// ─── URL & Input ───────────────────────────────────────────────────────────────

/**
 * Mendapatkan URL saat ini
 */
function currentUrl(): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Mengambil query string parameter dengan sanitasi
 */
function getParam(string $key, mixed $default = null): mixed
{
    $value = $_GET[$key] ?? $default;
    if (is_string($value)) {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }
    return $value;
}

/**
 * Mengambil POST parameter dengan sanitasi
 */
function postParam(string $key, mixed $default = null): mixed
{
    $value = $_POST[$key] ?? $default;
    if (is_string($value)) {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }
    return $value;
}

// ─── Upload File ───────────────────────────────────────────────────────────────

/**
 * Upload file dengan validasi keamanan lengkap
 * @return array ['success','path','filename','message']
 */
function uploadFile(
    array  $file,
    string $subDir   = 'general',
    array  $allowed  = [],
    int    $maxSize  = MAX_FILE_SIZE
): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Gagal upload file: kode error ' . $file['error']];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file melebihi batas ' . formatFileSize($maxSize)];
    }

    // Validasi MIME type menggunakan finfo (lebih aman dari extension)
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!empty($allowed) && !in_array($mimeType, $allowed, true)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan: ' . $mimeType];
    }

    // Generate nama file aman (UUID-like)
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destDir  = UPLOAD_PATH . $subDir . DIRECTORY_SEPARATOR;

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    $destPath = $destDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['success' => false, 'message' => 'Gagal menyimpan file ke server.'];
    }

    return [
        'success'  => true,
        'path'     => 'uploads/' . $subDir . '/' . $filename,
        'filename' => $filename,
        'message'  => 'File berhasil diupload.',
    ];
}

// ─── Logging & Audit ───────────────────────────────────────────────────────────

/**
 * Catat aktivitas pengguna ke database
 */
function logActivity(
    string  $aksi,
    string  $modul,
    ?string $deskripsi  = null,
    ?array  $dataBefore = null,
    ?array  $dataAfter  = null
): void {
    try {
        db()->insert('activity_logs', [
            'user_id'       => $_SESSION['user_id'] ?? null,
            'opd_id'        => $_SESSION['opd_id']  ?? null,
            'aksi'          => $aksi,
            'modul'         => $modul,
            'deskripsi'     => $deskripsi,
            'data_sebelum'  => $dataBefore ? json_encode($dataBefore) : null,
            'data_sesudah'  => $dataAfter  ? json_encode($dataAfter)  : null,
            'ip_address'    => getClientIP(),
            'user_agent'    => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'url'           => currentUrl(),
            'metode'        => $_SERVER['REQUEST_METHOD'] ?? null,
            'status_code'   => http_response_code(),
        ]);
    } catch (\Throwable $e) {
        error_log("[SIMBADA] Activity log error: " . $e->getMessage());
    }
}

/**
 * Mendapatkan IP address klien
 */
function getClientIP(): string
{
    $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return '0.0.0.0';
}

// ─── Notifikasi ────────────────────────────────────────────────────────────────

/**
 * Kirim notifikasi ke pengguna tertentu
 */
function createNotification(
    ?int    $userId,
    string  $jenis,
    string  $judul,
    string  $pesan,
    ?string $url    = null,
    ?int    $opdId  = null
): void {
    try {
        db()->insert('notifications', [
            'user_id'  => $userId,
            'opd_id'   => $opdId,
            'jenis'    => $jenis,
            'judul'    => $judul,
            'pesan'    => $pesan,
            'url'      => $url,
        ]);
    } catch (\Throwable $e) {
        error_log("[SIMBADA] Notification error: " . $e->getMessage());
    }
}

// ─── Generasi Nomor Dokumen ────────────────────────────────────────────────────

/**
 * Generate nomor dokumen dengan format: PREFIX-YYYY-NNNNN
 * Contoh: PJMN-2026-00042
 */
function generateNomorDokumen(string $prefix, string $table, string $column): string
{
    $year  = date('Y');
    $count = (int) db()->fetchColumn(
        "SELECT COUNT(*) FROM `$table` WHERE `$column` LIKE ?",
        ["$prefix-$year-%"]
    );

    return sprintf('%s-%s-%05d', $prefix, $year, $count + 1);
}

// ─── View Renderer ─────────────────────────────────────────────────────────────

/**
 * Render view dengan data yang di-extract ke scope lokal
 */
function view(string $template, array $data = []): void
{
    $file = VIEW_PATH . str_replace('.', '/', $template) . '.php';
    if (!file_exists($file)) {
        throw new \RuntimeException("View tidak ditemukan: $file");
    }
    extract($data, EXTR_SKIP);
    require $file;
}

/**
 * Render partial view (komponen kecil)
 */
function partial(string $template, array $data = []): void
{
    view('partials.' . $template, $data);
}

// ─── Helpers UI ────────────────────────────────────────────────────────────────

/**
 * Render badge kondisi aset
 */
function badgeKondisi(string $kode, string $nama): string
{
    $map = ['B'=>'success','RR'=>'warning','RB'=>'danger','H'=>'dark','NF'=>'secondary'];
    $cls = $map[$kode] ?? 'secondary';
    return "<span class=\"badge bg-{$cls}\">{$nama}</span>";
}

/**
 * Render badge status aset
 */
function badgeStatus(string $status): string
{
    $map = [
        'aktif'       => ['success',  'Aktif'],
        'tidak_aktif' => ['secondary','Tidak Aktif'],
        'dipinjam'    => ['info',     'Dipinjam'],
        'mutasi'      => ['primary',  'Mutasi'],
        'dihapus'     => ['danger',   'Dihapus'],
        'hilang'      => ['dark',     'Hilang'],
    ];
    [$cls, $label] = $map[$status] ?? ['secondary', ucfirst($status)];
    return "<span class=\"badge bg-{$cls}\">{$label}</span>";
}

/**
 * Render ikon Font Awesome berdasarkan kode kondisi
 */
function iconKondisi(string $kode): string
{
    $map = ['B'=>'fa-check-circle text-success','RR'=>'fa-exclamation-circle text-warning',
            'RB'=>'fa-times-circle text-danger','H'=>'fa-question-circle text-dark'];
    $cls = $map[$kode] ?? 'fa-circle text-secondary';
    return "<i class=\"fas {$cls}\"></i>";
}

// ─── Hitung Penyusutan ─────────────────────────────────────────────────────────

/**
 * Hitung penyusutan dengan metode garis lurus
 * Diasumsikan umur ekonomis berdasarkan kategori (simplified)
 */
function hitungPenyusutan(float $harga, int $tahunPerolehan, int $umurEkonomis = 8): float
{
    $tahunBerjalan = date('Y') - $tahunPerolehan;
    $tarifPerTahun = $harga / max(1, $umurEkonomis);
    $penyusutan    = $tarifPerTahun * min($tahunBerjalan, $umurEkonomis);
    return min($penyusutan, $harga); // tidak boleh melebihi harga perolehan
}
