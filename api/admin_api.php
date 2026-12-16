<?php
/**
 * API Admin Terproteksi (Session + CSRF) untuk CRUD semua data portofolio
 * Endpoint: /api/admin_api.php?action=...
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$admin = require_admin_api();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = (string) ($_GET['action'] ?? $_POST['action'] ?? '');

// Untuk request selain GET, wajib validasi CSRF token
if ($method !== 'GET') {
    $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    $postToken = $_POST['csrf_token'] ?? null;
    $rawBody = file_get_contents('php://input');
    $jsonBody = [];

    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false && $rawBody !== false && $rawBody !== '') {
        $decoded = json_decode($rawBody, true);
        if (is_array($decoded)) {
            $jsonBody = $decoded;
        }
    }

    $token = $headerToken ?? $postToken ?? ($jsonBody['csrf_token'] ?? null);
    if (!verify_csrf_token(is_string($token) ? $token : null)) {
        json_response(['ok' => false, 'message' => 'Token keamanan (CSRF) tidak valid. Muat ulang halaman.'], 403);
    }
} else {
    $jsonBody = [];
}

$input = !empty($jsonBody) ? $jsonBody : $_POST;
$pdo = get_db();

try {
    switch ($action) {
        // ------------------------------------------------------------------
        // Dashboard Overview (Semua Data + Statistik)
        // ------------------------------------------------------------------
        case 'dashboard':
            $profile = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
            $skills = $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll();
            $projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id DESC')->fetchAll();
            $experiences = $pdo->query('SELECT * FROM experiences ORDER BY type ASC, sort_order ASC, id ASC')->fetchAll();
            $testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC')->fetchAll();
            $messages = $pdo->query('SELECT * FROM messages ORDER BY is_read ASC, created_at DESC, id DESC')->fetchAll();

            $unreadCount = (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();

            json_response([
                'ok' => true,
                'data' => [
                    'admin' => $admin,
                    'stats' => [
                        'projects' => count($projects),
                        'skills' => count($skills),
                        'experiences' => count($experiences),
                        'testimonials' => count($testimonials),
                        'messages_total' => count($messages),
                        'messages_unread' => $unreadCount,
                    ],
                    'profile' => $profile ?: [],
                    'skills' => $skills,
                    'projects' => $projects,
                    'experiences' => $experiences,
                    'testimonials' => $testimonials,
                    'messages' => $messages,
                ],
            ]);

        // ------------------------------------------------------------------
        // Update Profil & Upload Foto Profil
        // ------------------------------------------------------------------
        case 'update_profile':
            $current = $pdo->query('SELECT photo_path FROM profile WHERE id = 1')->fetch();
            $photoPath = (string) ($current['photo_path'] ?? 'lia.jpg');

            if (!empty($_FILES['photo']) && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $uploaded = save_uploaded_image($_FILES['photo'], 'profile');
                if (!$uploaded['ok']) {
                    json_response(['ok' => false, 'message' => $uploaded['message']], 422);
                }
                $photoPath = $uploaded['path'];
            }

            $fields = [
                'full_name', 'nickname', 'availability_text', 'hero_title', 'hero_subtitle',
                'about_lead', 'about_p1', 'about_p2', 'university', 'faculty', 'major',
                'location', 'email', 'phone', 'status_text',
                'stat1_num', 'stat1_label', 'stat2_num', 'stat2_label', 'stat3_num', 'stat3_label',
                'linkedin_url', 'instagram_url', 'github_url', 'tools_csv',
            ];

            $params = [':photo_path' => $photoPath];
            $sets = ['photo_path = :photo_path', 'updated_at = CURRENT_TIMESTAMP'];

            foreach ($fields as $f) {
                if (isset($input[$f])) {
                    $sets[] = "{$f} = :{$f}";
                    $params[":{$f}"] = trim((string) $input[$f]);
                }
            }

            $sql = 'UPDATE profile SET ' . implode(', ', $sets) . ' WHERE id = 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            $updated = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
            json_response(['ok' => true, 'message' => 'Profil berhasil diperbarui.', 'data' => $updated]);

        // ------------------------------------------------------------------
        // CRUD Proyek Portofolio
        // ------------------------------------------------------------------
        case 'save_project':
            $id = (int) ($input['id'] ?? 0);
            $title = trim((string) ($input['title'] ?? ''));
            $category = trim((string) ($input['category'] ?? 'web'));
            $year = trim((string) ($input['year'] ?? date('Y')));
            $roleMeta = trim((string) ($input['role_meta'] ?? ''));
            $shortDesc = trim((string) ($input['short_desc'] ?? ''));
            $challenge = trim((string) ($input['challenge'] ?? ''));
            $solution = trim((string) ($input['solution'] ?? ''));
            $tags = trim((string) ($input['tags'] ?? ''));
            $themeColor = trim((string) ($input['theme_color'] ?? 'thumb-terracotta'));
            $demoUrl = trim((string) ($input['demo_url'] ?? ''));

            $categoryLabels = [
                'web' => 'Web Development',
                'sistem' => 'Sistem & Basis Data',
                'uiux' => 'UI/UX Design',
            ];
            if (!isset($categoryLabels[$category])) {
                $category = 'web';
            }
            $categoryLabel = trim((string) ($input['category_label'] ?? '')) ?: $categoryLabels[$category];

            if ($title === '' || $shortDesc === '') {
                json_response(['ok' => false, 'message' => 'Judul proyek dan deskripsi singkat wajib diisi.'], 422);
            }

            if ($roleMeta === '') {
                $roleMeta = "{$year} • {$categoryLabel}";
            }
            if ($challenge === '') {
                $challenge = $shortDesc;
            }
            if ($solution === '') {
                $solution = $shortDesc;
            }

            $imagePath = trim((string) ($input['existing_image'] ?? ''));
            if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $uploaded = save_uploaded_image($_FILES['image'], 'project');
                if (!$uploaded['ok']) {
                    json_response(['ok' => false, 'message' => $uploaded['message']], 422);
                }
                $imagePath = $uploaded['path'];
            }

            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE projects
                    SET title = :title, category = :category, category_label = :category_label,
                        year = :year, role_meta = :role_meta, short_desc = :short_desc,
                        challenge = :challenge, solution = :solution, tags = :tags,
                        theme_color = :theme_color, image_path = :image_path, demo_url = :demo_url
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':title' => $title,
                    ':category' => $category,
                    ':category_label' => $categoryLabel,
                    ':year' => $year,
                    ':role_meta' => $roleMeta,
                    ':short_desc' => $shortDesc,
                    ':challenge' => $challenge,
                    ':solution' => $solution,
                    ':tags' => $tags,
                    ':theme_color' => $themeColor,
                    ':image_path' => $imagePath,
                    ':demo_url' => $demoUrl,
                    ':id' => $id,
                ]);
                json_response(['ok' => true, 'message' => 'Proyek berhasil diperbarui.']);
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO projects (
                        title, category, category_label, year, role_meta, short_desc,
                        challenge, solution, tags, theme_color, image_path, demo_url, sort_order
                    ) VALUES (
                        :title, :category, :category_label, :year, :role_meta, :short_desc,
                        :challenge, :solution, :tags, :theme_color, :image_path, :demo_url, 0
                    )
                ");
                $stmt->execute([
                    ':title' => $title,
                    ':category' => $category,
                    ':category_label' => $categoryLabel,
                    ':year' => $year,
                    ':role_meta' => $roleMeta,
                    ':short_desc' => $shortDesc,
                    ':challenge' => $challenge,
                    ':solution' => $solution,
                    ':tags' => $tags,
                    ':theme_color' => $themeColor,
                    ':image_path' => $imagePath,
                    ':demo_url' => $demoUrl,
                ]);
                json_response(['ok' => true, 'message' => 'Proyek baru berhasil ditambahkan.', 'id' => (int) $pdo->lastInsertId()], 201);
            }

        case 'delete_project':
            $id = (int) ($input['id'] ?? 0);
            if ($id <= 0) {
                json_response(['ok' => false, 'message' => 'ID proyek tidak valid.'], 422);
            }
            $stmt = $pdo->prepare('DELETE FROM projects WHERE id = :id');
            $stmt->execute([':id' => $id]);
            json_response(['ok' => true, 'message' => 'Proyek berhasil dihapus.']);

        // ------------------------------------------------------------------
        // CRUD Keahlian (Skills)
        // ------------------------------------------------------------------
        case 'save_skill':
            $id = (int) ($input['id'] ?? 0);
            $name = trim((string) ($input['name'] ?? ''));
            $percentage = max(1, min(100, (int) ($input['percentage'] ?? 80)));

            if ($name === '') {
                json_response(['ok' => false, 'message' => 'Nama keahlian wajib diisi.'], 422);
            }

            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE skills SET name = :name, percentage = :percentage WHERE id = :id');
                $stmt->execute([':name' => $name, ':percentage' => $percentage, ':id' => $id]);
                json_response(['ok' => true, 'message' => 'Keahlian berhasil diperbarui.']);
            } else {
                $stmt = $pdo->prepare('INSERT INTO skills (name, percentage, sort_order) VALUES (:name, :percentage, 99)');
                $stmt->execute([':name' => $name, ':percentage' => $percentage]);
                json_response(['ok' => true, 'message' => 'Keahlian baru berhasil ditambahkan.', 'id' => (int) $pdo->lastInsertId()], 201);
            }

        case 'delete_skill':
            $id = (int) ($input['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM skills WHERE id = :id');
            $stmt->execute([':id' => $id]);
            json_response(['ok' => true, 'message' => 'Keahlian berhasil dihapus.']);

        // ------------------------------------------------------------------
        // CRUD Pengalaman & Pendidikan
        // ------------------------------------------------------------------
        case 'save_experience':
            $id = (int) ($input['id'] ?? 0);
            $type = ($input['type'] ?? 'experience') === 'education' ? 'education' : 'experience';
            $period = trim((string) ($input['period'] ?? ''));
            $title = trim((string) ($input['title'] ?? ''));
            $organization = trim((string) ($input['organization'] ?? ''));
            $description = trim((string) ($input['description'] ?? ''));

            if ($title === '' || $organization === '' || $period === '') {
                json_response(['ok' => false, 'message' => 'Periode, judul, dan instansi wajib diisi.'], 422);
            }

            if ($id > 0) {
                $stmt = $pdo->prepare('
                    UPDATE experiences
                    SET type = :type, period = :period, title = :title, organization = :org, description = :desc
                    WHERE id = :id
                ');
                $stmt->execute([
                    ':type' => $type,
                    ':period' => $period,
                    ':title' => $title,
                    ':org' => $organization,
                    ':desc' => $description,
                    ':id' => $id,
                ]);
                json_response(['ok' => true, 'message' => 'Data perjalanan berhasil diperbarui.']);
            } else {
                $stmt = $pdo->prepare('
                    INSERT INTO experiences (type, period, title, organization, description, sort_order)
                    VALUES (:type, :period, :title, :org, :desc, 99)
                ');
                $stmt->execute([
                    ':type' => $type,
                    ':period' => $period,
                    ':title' => $title,
                    ':org' => $organization,
                    ':desc' => $description,
                ]);
                json_response(['ok' => true, 'message' => 'Data perjalanan berhasil ditambahkan.', 'id' => (int) $pdo->lastInsertId()], 201);
            }

        case 'delete_experience':
            $id = (int) ($input['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM experiences WHERE id = :id');
            $stmt->execute([':id' => $id]);
            json_response(['ok' => true, 'message' => 'Data perjalanan berhasil dihapus.']);

        // ------------------------------------------------------------------
        // CRUD Testimoni
        // ------------------------------------------------------------------
        case 'save_testimonial':
            $id = (int) ($input['id'] ?? 0);
            $quote = trim((string) ($input['quote'] ?? ''));
            $authorName = trim((string) ($input['author_name'] ?? ''));
            $authorRole = trim((string) ($input['author_role'] ?? ''));

            if ($quote === '' || $authorName === '') {
                json_response(['ok' => false, 'message' => 'Isi testimoni dan nama pemberi wajib diisi.'], 422);
            }

            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE testimonials SET quote = :q, author_name = :n, author_role = :r WHERE id = :id');
                $stmt->execute([':q' => $quote, ':n' => $authorName, ':r' => $authorRole, ':id' => $id]);
                json_response(['ok' => true, 'message' => 'Testimoni berhasil diperbarui.']);
            } else {
                $stmt = $pdo->prepare('INSERT INTO testimonials (quote, author_name, author_role, sort_order) VALUES (:q, :n, :r, 99)');
                $stmt->execute([':q' => $quote, ':n' => $authorName, ':r' => $authorRole]);
                json_response(['ok' => true, 'message' => 'Testimoni berhasil ditambahkan.', 'id' => (int) $pdo->lastInsertId()], 201);
            }

        case 'delete_testimonial':
            $id = (int) ($input['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id = :id');
            $stmt->execute([':id' => $id]);
            json_response(['ok' => true, 'message' => 'Testimoni berhasil dihapus.']);

        // ------------------------------------------------------------------
        // Kotak Masuk Pesan (Tandai Dibaca / Hapus)
        // ------------------------------------------------------------------
        case 'toggle_message_read':
            $id = (int) ($input['id'] ?? 0);
            $isRead = (int) ($input['is_read'] ?? 1) ? 1 : 0;
            $stmt = $pdo->prepare('UPDATE messages SET is_read = :r WHERE id = :id');
            $stmt->execute([':r' => $isRead, ':id' => $id]);
            json_response(['ok' => true, 'message' => $isRead ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.']);

        case 'delete_message':
            $id = (int) ($input['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM messages WHERE id = :id');
            $stmt->execute([':id' => $id]);
            json_response(['ok' => true, 'message' => 'Pesan berhasil dihapus.']);

        // ------------------------------------------------------------------
        // Pengaturan Akun Admin (Ubah Username/Nama & Password)
        // ------------------------------------------------------------------
        case 'change_password':
            $currentPassword = (string) ($input['current_password'] ?? '');
            $newPassword = (string) ($input['new_password'] ?? '');
            $confirmPassword = (string) ($input['confirm_password'] ?? '');
            $newUsername = trim((string) ($input['username'] ?? $admin['username']));

            if ($newUsername === '') {
                json_response(['ok' => false, 'message' => 'Username tidak boleh kosong.'], 422);
            }

            $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->execute([':id' => (int) $admin['id']]);
            $userRow = $stmt->fetch();

            if (!$userRow || !password_verify($currentPassword, (string) $userRow['password_hash'])) {
                json_response(['ok' => false, 'message' => 'Password saat ini salah.'], 422);
            }

            if ($newPassword !== '') {
                if (strlen($newPassword) < 6) {
                    json_response(['ok' => false, 'message' => 'Password baru minimal 6 karakter.'], 422);
                }
                if ($newPassword !== $confirmPassword) {
                    json_response(['ok' => false, 'message' => 'Konfirmasi password baru tidak cocok.'], 422);
                }
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $upd = $pdo->prepare('UPDATE users SET username = :u, password_hash = :h WHERE id = :id');
                $upd->execute([':u' => $newUsername, ':h' => $hash, ':id' => (int) $admin['id']]);
            } else {
                $upd = $pdo->prepare('UPDATE users SET username = :u WHERE id = :id');
                $upd->execute([':u' => $newUsername, ':id' => (int) $admin['id']]);
            }

            json_response(['ok' => true, 'message' => 'Pengaturan akun admin berhasil diperbarui.']);

        default:
            json_response(['ok' => false, 'message' => 'Aksi tidak dikenal.'], 400);
    }
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()], 500);
}
