<?php
/**
 * Helper Autentikasi, Session, CSRF, dan JSON Response
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

/**
 * Memulai session dengan konfigurasi cookie yang aman.
 */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // Pastikan direktori session lokal selalu ada & bisa ditulis (tidak bergantung php.ini)
    $sessionDir = DB_DIR . '/sessions';
    if (!is_dir($sessionDir)) {
        mkdir($sessionDir, 0775, true);
    }
    session_save_path($sessionDir);

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Mendapatkan atau membuat CSRF token.
 */
function get_csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

/**
 * Memvalidasi CSRF token dari form atau header X-CSRF-Token.
 */
function verify_csrf_token(?string $token): bool
{
    start_secure_session();
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

/**
 * Mengecek apakah admin sedang login.
 */
function is_logged_in(): bool
{
    start_secure_session();
    return !empty($_SESSION['admin_user_id']);
}

/**
 * Mengambil data user admin yang sedang login.
 */
function current_admin(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT id, username, full_name, email, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) $_SESSION['admin_user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/**
 * Memaksa redirect ke halaman login jika belum login (untuk halaman HTML/PHP).
 */
function require_admin_page(): array
{
    $admin = current_admin();
    if ($admin === null) {
        header('Location: login.php');
        exit;
    }
    return $admin;
}

/**
 * Memaksa response JSON 401 jika belum login (untuk API).
 */
function require_admin_api(): array
{
    $admin = current_admin();
    if ($admin === null) {
        json_response(['ok' => false, 'message' => 'Sesi login telah berakhir. Silakan login kembali.'], 401);
    }
    return $admin;
}

/**
 * Mengirim JSON response dan menghentikan eksekusi.
 */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Escape HTML untuk mencegah XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Validasi dan simpan file gambar unggahan (JPG, PNG, WEBP, maksimal 3MB).
 */
function save_uploaded_image(array $file, string $prefix = 'img'): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'message' => 'Gagal mengunggah file gambar.'];
    }

    $maxBytes = 3 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'message' => 'Ukuran gambar maksimal 3 MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'message' => 'Format gambar harus JPG, PNG, atau WEBP.'];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }

    $filename = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $destination = UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'message' => 'Tidak dapat menyimpan gambar ke server.'];
    }

    return ['ok' => true, 'path' => 'uploads/' . $filename];
}
