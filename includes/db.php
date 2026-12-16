<?php
/**
 * Koneksi Database SQLite & Auto-Migration / Seeder
 * Portofolio Yulia Nuritnasari — Ilmu Komputer FMIPA Universitas Lampung
 */

declare(strict_types=1);

const DB_DIR = __DIR__ . '/../database';
const DB_PATH = DB_DIR . '/portfolio.sqlite';
const UPLOAD_DIR = __DIR__ . '/../uploads';

/**
 * Mengembalikan instance PDO tunggal untuk SQLite.
 */
function get_db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!is_dir(DB_DIR)) {
        mkdir(DB_DIR, 0775, true);
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }

    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('PRAGMA foreign_keys = ON;');
    $pdo->exec('PRAGMA journal_mode = WAL;');

    initialize_schema($pdo);
    seed_initial_data($pdo);

    return $pdo;
}

/**
 * Membuat seluruh tabel jika belum ada.
 */
function initialize_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL,
            password_hash TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS profile (
            id INTEGER PRIMARY KEY CHECK (id = 1),
            full_name TEXT NOT NULL,
            nickname TEXT NOT NULL,
            availability_text TEXT NOT NULL,
            hero_title TEXT NOT NULL,
            hero_subtitle TEXT NOT NULL,
            about_lead TEXT NOT NULL,
            about_p1 TEXT NOT NULL,
            about_p2 TEXT NOT NULL,
            university TEXT NOT NULL,
            faculty TEXT NOT NULL,
            major TEXT NOT NULL,
            location TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            status_text TEXT NOT NULL,
            photo_path TEXT NOT NULL DEFAULT 'lia.jpg',
            stat1_num TEXT NOT NULL DEFAULT 'S1',
            stat1_label TEXT NOT NULL DEFAULT 'Ilmu Komputer Unila',
            stat2_num TEXT NOT NULL DEFAULT '10+',
            stat2_label TEXT NOT NULL DEFAULT 'Proyek & Praktikum',
            stat3_num TEXT NOT NULL DEFAULT '100%',
            stat3_label TEXT NOT NULL DEFAULT 'Semangat Belajar',
            linkedin_url TEXT NOT NULL DEFAULT 'https://linkedin.com',
            instagram_url TEXT NOT NULL DEFAULT 'https://instagram.com',
            github_url TEXT NOT NULL DEFAULT 'https://github.com',
            tools_csv TEXT NOT NULL DEFAULT 'HTML5, CSS3, JavaScript, PHP, C++, Python, MySQL, Git & GitHub, Figma, VS Code',
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS skills (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            percentage INTEGER NOT NULL DEFAULT 80,
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS projects (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            category_label TEXT NOT NULL,
            year TEXT NOT NULL,
            role_meta TEXT NOT NULL,
            short_desc TEXT NOT NULL,
            challenge TEXT NOT NULL,
            solution TEXT NOT NULL,
            tags TEXT NOT NULL,
            theme_color TEXT NOT NULL DEFAULT 'thumb-terracotta',
            image_path TEXT NOT NULL DEFAULT '',
            demo_url TEXT NOT NULL DEFAULT '',
            sort_order INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS experiences (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            type TEXT NOT NULL CHECK (type IN ('experience', 'education')),
            period TEXT NOT NULL,
            title TEXT NOT NULL,
            organization TEXT NOT NULL,
            description TEXT NOT NULL,
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS testimonials (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            quote TEXT NOT NULL,
            author_name TEXT NOT NULL,
            author_role TEXT NOT NULL,
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            is_read INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");
}

/**
 * Mengisi data awal secara otomatis saat database masih kosong.
 */
function seed_initial_data(PDO $pdo): void
{
    // 1. Akun Admin Default
    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO users (username, full_name, email, password_hash) VALUES (:username, :full_name, :email, :password_hash)'
        );
        $stmt->execute([
            ':username' => 'admin',
            ':full_name' => 'Yulia Nuritnasari',
            ':email' => 'yuliailuy6@email.com',
            ':password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
        ]);
    }

    // 2. Data Profil Utama
    $profileCount = (int) $pdo->query('SELECT COUNT(*) FROM profile')->fetchColumn();
    if ($profileCount === 0) {
        $stmt = $pdo->prepare("
            INSERT INTO profile (
                id, full_name, nickname, availability_text, hero_title, hero_subtitle,
                about_lead, about_p1, about_p2, university, faculty, major, location,
                email, phone, status_text, photo_path,
                stat1_num, stat1_label, stat2_num, stat2_label, stat3_num, stat3_label,
                linkedin_url, instagram_url, github_url, tools_csv
            ) VALUES (
                1, :full_name, :nickname, :availability_text, :hero_title, :hero_subtitle,
                :about_lead, :about_p1, :about_p2, :university, :faculty, :major, :location,
                :email, :phone, :status_text, :photo_path,
                :stat1_num, :stat1_label, :stat2_num, :stat2_label, :stat3_num, :stat3_label,
                :linkedin_url, :instagram_url, :github_url, :tools_csv
            )
        ");
        $stmt->execute([
            ':full_name' => 'Yulia Nuritnasari',
            ':nickname' => 'Lia',
            ':availability_text' => 'Mahasiswa Ilmu Komputer Unila • Terbuka untuk magang & kolaborasi',
            ':hero_title' => 'mahasiswa Ilmu Komputer yang membangun solusi digital.',
            ':hero_subtitle' => 'Mahasiswa Jurusan Ilmu Komputer, Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA), Universitas Lampung (Unila). Berfokus pada pengembangan web, rekayasa perangkat lunak, serta desain antarmuka (UI/UX) yang rapi, responsif, dan bermanfaat.',
            ':about_lead' => 'Sebagai mahasiswa Ilmu Komputer, saya percaya teknologi terbaik lahir dari perpaduan logika pemrograman yang kuat dan desain yang ramah bagi penggunanya.',
            ':about_p1' => 'Halo! Nama saya Yulia Nuritnasari, biasa dipanggil Lia. Saat ini saya menempuh pendidikan S1 di Jurusan Ilmu Komputer, Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA), Universitas Lampung (Unila). Saya memiliki minat besar pada pengembangan web, perancangan sistem, basis data, dan desain antarmuka (UI/UX).',
            ':about_p2' => 'Melalui perkuliahan, praktikum, dan berbagai proyek mandiri maupun tim, saya terus mengasah kemampuan problem solving, menulis kode yang terstruktur, serta membangun solusi digital yang mudah digunakan oleh masyarakat maupun lingkungan kampus.',
            ':university' => 'Universitas Lampung (Unila)',
            ':faculty' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)',
            ':major' => 'Ilmu Komputer (S1)',
            ':location' => 'Bandar Lampung, Indonesia',
            ':email' => 'yuliailuy6@email.com',
            ':phone' => '+62 857-8870-7681',
            ':status_text' => 'Terbuka untuk Magang & Kolaborasi',
            ':photo_path' => 'lia.jpg',
            ':stat1_num' => 'S1',
            ':stat1_label' => 'Ilmu Komputer Unila',
            ':stat2_num' => '10+',
            ':stat2_label' => 'Proyek & Praktikum',
            ':stat3_num' => '100%',
            ':stat3_label' => 'Semangat Belajar',
            ':linkedin_url' => 'https://linkedin.com',
            ':instagram_url' => 'https://instagram.com',
            ':github_url' => 'https://github.com',
            ':tools_csv' => 'HTML5, CSS3, JavaScript, PHP, C++, Python, MySQL, SQLite, Git & GitHub, Figma, VS Code',
        ]);
    }

    // 3. Keahlian
    $skillCount = (int) $pdo->query('SELECT COUNT(*) FROM skills')->fetchColumn();
    if ($skillCount === 0) {
        $skills = [
            ['HTML5, CSS3 & Responsive Web', 90, 1],
            ['Pemrograman (C++ / Python / JavaScript)', 84, 2],
            ['Basis Data (MySQL / SQLite) & PHP', 82, 3],
            ['UI/UX Design & Wireframing (Figma)', 86, 4],
        ];
        $stmt = $pdo->prepare('INSERT INTO skills (name, percentage, sort_order) VALUES (?, ?, ?)');
        foreach ($skills as $row) {
            $stmt->execute($row);
        }
    }

    // 4. Proyek Portofolio
    $projectCount = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    if ($projectCount === 0) {
        $projects = [
            [
                'Web Manajemen Jadwal Kuliah & Tugas',
                'web',
                'Web Development',
                '2026',
                '2026 • Proyek Mandiri / Praktikum Web',
                'Aplikasi web ringan untuk membantu mahasiswa mencatat jadwal mata kuliah, praktikum, dan tenggat tugas.',
                'Mahasiswa sering kesulitan memantau jadwal kelas, praktikum laboratorium, serta tenggat pengumpulan tugas dari beberapa mata kuliah sekaligus.',
                'Membangun aplikasi web ringan berbasis HTML5, CSS3, dan JavaScript dengan fitur daftar jadwal mingguan, penanda prioritas tugas, serta penyimpanan lokal agar praktis diakses dari laptop maupun ponsel.',
                'HTML5, CSS3, JavaScript, Responsive Web',
                'thumb-terracotta',
                '',
                '',
                1,
            ],
            [
                'Prototipe Aplikasi Informasi Kampus',
                'uiux',
                'UI/UX Design',
                '2026',
                '2026 • UI/UX Designer (Proyek IMK)',
                'Desain antarmuka mobile untuk mengakses pengumuman akademik, lokasi gedung fakultas, dan info kegiatan.',
                'Mahasiswa baru kerap bingung mencari informasi ruang kuliah, pengumuman fakultas, serta jadwal kegiatan UKM yang tersebar di berbagai kanal.',
                'Merancang prototipe aplikasi mobile yang bersih dengan navigasi berbasis kartu, pencarian cepat gedung kampus, serta notifikasi pengumuman akademik yang terstruktur.',
                'Figma, Wireframing, Mobile UI, User Flow',
                'thumb-sage',
                '',
                '',
                2,
            ],
            [
                'Sistem Inventaris Laboratorium Komputer',
                'sistem',
                'Sistem & Basis Data',
                '2025',
                '2025 • Pengembang Sistem & Database',
                'Sistem pencatatan perangkat keras, riwayat peminjaman alat praktikum, dan laporan kondisi berbasis database.',
                'Pencatatan peminjaman perangkat dan kondisi komputer laboratorium yang masih manual rentan menyebabkan data tidak sinkron dan sulit ditelusuri.',
                'Merancang skema relasional database serta antarmuka web CRUD berbasis PHP untuk mendata perangkat, status peminjaman, hingga riwayat perawatan laboratorium secara terpusat.',
                'PHP, MySQL, SQLite, CRUD, Basis Data',
                'thumb-sand',
                '',
                '',
                3,
            ],
            [
                'Portal Pendaftaran Seminar Teknologi Kampus',
                'web',
                'Web Development',
                '2025',
                '2025 • Front-End Developer',
                'Landing page responsif untuk informasi acara, daftar pembicara, dan formulir registrasi peserta daring.',
                'Informasi jadwal acara, profil narasumber, dan formulir pendaftaran seminar sebelumnya tersebar di berbagai pesan singkat sehingga menyulitkan peserta.',
                'Membangun satu halaman portal informasi terpusat dengan tampilan jadwal interaktif, profil pembicara, bagian FAQ, dan formulir registrasi yang ramah seluler.',
                'HTML5, CSS3, JavaScript, Aksesibilitas Web',
                'thumb-slate',
                '',
                '',
                4,
            ],
            [
                'Redesign Dashboard E-Learning Mahasiswa',
                'uiux',
                'UI/UX Design',
                '2025',
                '2025 • UI/UX Designer',
                'Penyederhanaan tampilan kelas daring agar progres materi, absensi, dan pengumpulan tugas mudah dipantau.',
                'Mahasiswa sering melewatkan tenggat kuis dan tugas karena hierarki informasi pada dashboard kelas daring kurang menonjolkan prioritas mingguan.',
                'Menata ulang struktur tata letak dengan fokus pada progres mata kuliah, kartu tugas mendekati tenggat, serta ringkasan absensi yang langsung terlihat saat masuk.',
                'UI Redesign, Figma, IMK, Prototyping',
                'thumb-rose',
                '',
                '',
                5,
            ],
            [
                'Aplikasi Pencatatan Penjualan UMKM',
                'sistem',
                'Sistem & Pemrograman',
                '2024',
                '2024 • Proyek Pemrograman Terstruktur',
                'Proyek pemrograman terstruktur untuk mengelola stok produk, transaksi harian, dan rekap laporan penjualan.',
                'Pelaku usaha kecil membutuhkan alat sederhana untuk mencatat transaksi harian, menghitung total otomatis, dan memantau sisa stok barang.',
                'Mengembangkan aplikasi pencatatan transaksi dengan penerapan struktur data dan logika pemrograman terstruktur yang menghasilkan rekap laporan penjualan harian secara cepat.',
                'C++, Python, Algoritma, Struktur Data',
                'thumb-olive',
                '',
                '',
                6,
            ],
        ];
        $stmt = $pdo->prepare("
            INSERT INTO projects (
                title, category, category_label, year, role_meta, short_desc,
                challenge, solution, tags, theme_color, image_path, demo_url, sort_order
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($projects as $row) {
            $stmt->execute($row);
        }
    }

    // 5. Pengalaman & Pendidikan
    $expCount = (int) $pdo->query('SELECT COUNT(*) FROM experiences')->fetchColumn();
    if ($expCount === 0) {
        $items = [
            [
                'experience',
                'Aktif — Sekarang',
                'Pengembang Proyek Web & Tugas Tim',
                'Jurusan Ilmu Komputer — Universitas Lampung',
                'Merancang dan mengembangkan berbagai proyek praktikum maupun mandiri, mulai dari landing page responsif, sistem informasi berbasis basis data, hingga prototipe UI/UX.',
                1,
            ],
            [
                'experience',
                'Kegiatan Kampus',
                'Aktif dalam Kepanitiaan & Organisasi Mahasiswa',
                'Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA) — Unila',
                'Berkolaborasi dalam penyelenggaraan acara kemahasiswaan, pengelolaan informasi publikasi digital, dan kerja sama lintas divisi.',
                2,
            ],
            [
                'experience',
                'Pengembangan Diri',
                'Peserta Seminar & Workshop Teknologi',
                'Komunitas & Acara IT',
                'Rutin mengikuti pelatihan pemrograman web, pengenalan pengembangan perangkat lunak modern, dan diskusi karier di bidang teknologi informasi.',
                3,
            ],
            [
                'education',
                'Sekarang',
                'S1 Ilmu Komputer',
                'Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA), Universitas Lampung (Unila)',
                'Mempelajari dasar-dasar ilmu komputer meliputi Algoritma & Pemrograman, Struktur Data, Basis Data, Rekayasa Perangkat Lunak, Pemrograman Web, serta Interaksi Manusia dan Komputer.',
                1,
            ],
            [
                'education',
                'Pelatihan',
                'Pemrograman Web Modern (Front-End & Dasar Back-End)',
                'Pembelajaran Mandiri & Praktikum',
                'Mendalami HTML5 semantik, CSS Grid & Flexbox, interaktivitas JavaScript, PHP & SQLite/MySQL, serta version control dengan Git & GitHub.',
                2,
            ],
            [
                'education',
                'Workshop',
                'Fundamental UI/UX Design',
                'Workshop & Eksplorasi Desain',
                'Mempelajari analisis kebutuhan pengguna, penyusunan user flow, wireframing, dan prototyping antarmuka menggunakan Figma.',
                3,
            ],
        ];
        $stmt = $pdo->prepare(
            'INSERT INTO experiences (type, period, title, organization, description, sort_order) VALUES (?, ?, ?, ?, ?, ?)'
        );
        foreach ($items as $row) {
            $stmt->execute($row);
        }
    }

    // 6. Testimoni
    $testiCount = (int) $pdo->query('SELECT COUNT(*) FROM testimonials')->fetchColumn();
    if ($testiCount === 0) {
        $testimonials = [
            [
                'Lia sangat teliti saat mengerjakan tugas proyek kelompok. Tampilan web yang dibuat selalu rapi, responsif, dan selesai tepat waktu sebelum tenggat.',
                'Rina Kartika',
                'Rekan Tim Proyek Kuliah',
                1,
            ],
            [
                'Mudah diajak berdiskusi dan cepat memahami alur sistem. Lia selalu siap membantu memecahkan masalah saat tim menghadapi kendala teknis maupun desain.',
                'Dimas Pratama',
                'Koordinator Acara Kampus',
                2,
            ],
            [
                'Kerja sama yang menyenangkan! Lia mampu menerjemahkan konsep proyek sederhana menjadi tampilan antarmuka yang profesional dan mudah dipahami pengguna.',
                'Nadia Putri',
                'Rekan Organisasi Mahasiswa',
                3,
            ],
        ];
        $stmt = $pdo->prepare('INSERT INTO testimonials (quote, author_name, author_role, sort_order) VALUES (?, ?, ?, ?)');
        foreach ($testimonials as $row) {
            $stmt->execute($row);
        }
    }

    // 7. Pesan Contoh di Kotak Masuk
    $msgCount = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
    if ($msgCount === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO messages (name, email, subject, message, is_read) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            'Tim Akademik & Portofolio',
            'halo@contoh-kampus.ac.id',
            'Selamat datang di Halaman Admin Portofolio!',
            'Halo Lia! Pesan yang dikirim pengunjung melalui formulir kontak di halaman utama portofolio akan otomatis masuk dan tersimpan di database SQLite ini.',
            0,
        ]);
    }
}
