<?php
/**
 * API Publik: Mengambil seluruh data portofolio dari SQLite
 * GET /api/portfolio.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    json_response(['ok' => false, 'message' => 'Method not allowed'], 405);
}

try {
    $pdo = get_db();

    $profile = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
    $skills = $pdo->query('SELECT id, name, percentage, sort_order FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll();
    $projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id DESC')->fetchAll();
    $experiences = $pdo->query("SELECT * FROM experiences WHERE type = 'experience' ORDER BY sort_order ASC, id ASC")->fetchAll();
    $educations = $pdo->query("SELECT * FROM experiences WHERE type = 'education' ORDER BY sort_order ASC, id ASC")->fetchAll();
    $testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC')->fetchAll();

    json_response([
        'ok' => true,
        'data' => [
            'profile' => $profile ?: [],
            'skills' => $skills,
            'projects' => $projects,
            'experiences' => $experiences,
            'educations' => $educations,
            'testimonials' => $testimonials,
        ],
    ]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Gagal memuat data portofolio.'], 500);
}
