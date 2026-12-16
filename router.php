<?php
/**
 * Router untuk PHP built-in server:
 * Jalankan: php -S localhost:8000 router.php
 * Memblokir akses langsung browser ke folder database/ dan includes/.
 */

declare(strict_types=1);

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$normalized = ltrim($uriPath, '/');

// Blokir akses langsung ke file sensitif
if (
    preg_match('#^(database|includes)(/|$)#i', $normalized) ||
    preg_match('#\.sqlite(-wal|-shm)?$#i', $normalized)
) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo '403 Forbidden';
    exit;
}

// Arahkan /admin atau /admin/ ke admin/index.php
if ($normalized === 'admin' || $normalized === 'admin/') {
    require __DIR__ . '/admin/index.php';
    exit;
}

// Jika file statis/PHP ada, biarkan server PHP menanganinya
$fullPath = __DIR__ . '/' . $normalized;
if ($normalized !== '' && is_file($fullPath)) {
    return false;
}

// Default ke index.html
if ($normalized === '' || $normalized === 'index.html') {
    readfile(__DIR__ . '/index.html');
    exit;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo '404 Not Found';
