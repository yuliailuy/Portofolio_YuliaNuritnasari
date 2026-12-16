<?php
/**
 * API Publik: Menyimpan pesan dari formulir kontak ke SQLite
 * POST /api/contact.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
}

// Mendukung JSON body maupun form-urlencoded
$raw = file_get_contents('php://input');
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') !== false && $raw !== false) {
    $input = json_decode($raw, true);
    if (!is_array($input)) {
        $input = [];
    }
} else {
    $input = $_POST;
}

$name = trim((string) ($input['name'] ?? ''));
$email = trim((string) ($input['email'] ?? ''));
$subject = trim((string) ($input['subject'] ?? ''));
$message = trim((string) ($input['message'] ?? ''));

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    json_response(['ok' => false, 'message' => 'Mohon lengkapi semua kolom sebelum mengirim pesan.'], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['ok' => false, 'message' => 'Mohon masukkan alamat email yang valid.'], 422);
}

if (mb_strlen($name) > 120 || mb_strlen($subject) > 180 || mb_strlen($message) > 3000) {
    json_response(['ok' => false, 'message' => 'Panjang teks melebihi batas yang diizinkan.'], 422);
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare(
        'INSERT INTO messages (name, email, subject, message, is_read) VALUES (:name, :email, :subject, :message, 0)'
    );
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    json_response([
        'ok' => true,
        'message' => "Terima kasih, {$name}! Pesan Anda berhasil tersimpan. Yulia Nuritnasari akan segera menghubungi Anda kembali.",
        'id' => (int) $pdo->lastInsertId(),
    ], 201);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Terjadi kesalahan saat menyimpan pesan.'], 500);
}
