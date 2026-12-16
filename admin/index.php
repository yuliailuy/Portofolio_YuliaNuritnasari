<?php
/**
 * Halaman Admin Dashboard — Portofolio Yulia Nuritnasari
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$admin = require_admin_page();
$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard — Portofolio Yulia Nuritnasari</title>
  <meta name="csrf-token" content="<?= e($csrfToken) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/admin.css" />
</head>
<body>
  <div class="admin-layout">
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <span class="brand-mark">YN</span>
        <div>
          <strong>Admin Panel</strong>
          <span>Portofolio • SQLite</span>
        </div>
      </div>

      <nav class="sidebar-nav" aria-label="Menu Admin">
        <button type="button" class="nav-item active" data-panel="overview">
          <span>Ringkasan</span>
        </button>
        <button type="button" class="nav-item" data-panel="messages">
          <span>Kotak Masuk</span>
          <span class="nav-badge empty" id="unreadBadge">0</span>
        </button>
        <button type="button" class="nav-item" data-panel="profile">
          <span>Profil &amp; Biodata</span>
        </button>
        <button type="button" class="nav-item" data-panel="projects">
          <span>Proyek Portofolio</span>
        </button>
        <button type="button" class="nav-item" data-panel="skills">
          <span>Keahlian (Skills)</span>
        </button>
        <button type="button" class="nav-item" data-panel="experiences">
          <span>Pengalaman &amp; Pendidikan</span>
        </button>
        <button type="button" class="nav-item" data-panel="testimonials">
          <span>Testimoni</span>
        </button>
        <button type="button" class="nav-item" data-panel="account">
          <span>Akun Admin</span>
        </button>
      </nav>

      <div class="sidebar-footer">
        <a href="../index.html" target="_blank" class="btn btn-outline btn-sm btn-full">Lihat Website ↗</a>
        <a href="logout.php" class="btn btn-danger btn-sm btn-full">Keluar (Logout)</a>
      </div>
    </aside>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <div class="admin-main">
      <header class="topbar">
        <div class="topbar-left">
          <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu">☰</button>
          <h1 class="topbar-title" id="topbarTitle">Ringkasan Dashboard</h1>
        </div>

        <div class="topbar-actions">
          <button type="button" class="btn btn-outline btn-sm" id="adminThemeToggle">Ubah Tema</button>
          <span class="admin-user-pill">Halo, <?= e($admin['username']) ?></span>
        </div>
      </header>

      <main class="content-area">
        <!-- 1. PANEL RINGKASAN -->
        <section class="panel active" id="panel-overview">
          <div class="stats-grid">
            <div class="stat-card highlight">
              <span>Pesan Belum Dibaca</span>
              <strong id="statUnread">0</strong>
            </div>
            <div class="stat-card">
              <span>Total Proyek</span>
              <strong id="statProjects">0</strong>
            </div>
            <div class="stat-card">
              <span>Total Keahlian</span>
              <strong id="statSkills">0</strong>
            </div>
            <div class="stat-card">
              <span>Pengalaman &amp; Studi</span>
              <strong id="statExperiences">0</strong>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h2>Pesan Masuk Terbaru</h2>
              <button type="button" class="btn btn-outline btn-sm" data-goto="messages">Lihat Semua Pesan</button>
            </div>
            <div id="overviewMessages" class="message-list"></div>
          </div>
        </section>

        <!-- 2. PANEL KOTAK MASUK -->
        <section class="panel" id="panel-messages">
          <div class="card">
            <div class="card-header">
              <h2>Kotak Masuk Formulir Kontak</h2>
              <span class="tag" id="totalMessagesTag">0 pesan</span>
            </div>
            <div id="messagesContainer" class="message-list"></div>
          </div>
        </section>

        <!-- 3. PANEL PROFIL & BIODATA -->
        <section class="panel" id="panel-profile">
          <div class="card">
            <div class="card-header">
              <h2>Edit Profil &amp; Biodata Utama</h2>
            </div>

            <form id="profileForm" enctype="multipart/form-data">
              <div class="photo-preview-row">
                <img src="../lia.jpg" alt="Foto Profil" id="profilePhotoPreview" class="photo-preview-img" />
                <div>
                  <label for="profilePhotoInput" style="display:block;font-weight:700;margin-bottom:6px;">Ganti Foto Profil (JPG/PNG/WEBP, maks 3 MB)</label>
                  <input type="file" id="profilePhotoInput" name="photo" accept="image/jpeg,image/png,image/webp" />
                  <span class="field-hint">Kosongkan jika tetap ingin memakai foto saat ini.</span>
                </div>
              </div>

              <div class="form-grid-2">
                <div class="field">
                  <label for="prof_full_name">Nama Lengkap</label>
                  <input type="text" id="prof_full_name" name="full_name" required />
                </div>
                <div class="field">
                  <label for="prof_nickname">Nama Panggilan</label>
                  <input type="text" id="prof_nickname" name="nickname" required />
                </div>
              </div>

              <div class="field">
                <label for="prof_availability_text">Badge Status Hero (Paling Atas)</label>
                <input type="text" id="prof_availability_text" name="availability_text" />
              </div>

              <div class="field">
                <label for="prof_hero_title">Kalimat Lanjutan Judul Hero (setelah nama)</label>
                <input type="text" id="prof_hero_title" name="hero_title" />
              </div>

              <div class="field">
                <label for="prof_hero_subtitle">Deskripsi Singkat Hero</label>
                <textarea id="prof_hero_subtitle" name="hero_subtitle" rows="3"></textarea>
              </div>

              <div class="form-grid-3">
                <div class="field">
                  <label for="prof_university">Universitas</label>
                  <input type="text" id="prof_university" name="university" />
                </div>
                <div class="field">
                  <label for="prof_faculty">Fakultas</label>
                  <input type="text" id="prof_faculty" name="faculty" />
                </div>
                <div class="field">
                  <label for="prof_major">Jurusan / Prodi</label>
                  <input type="text" id="prof_major" name="major" />
                </div>
              </div>

              <div class="form-grid-3">
                <div class="field">
                  <label for="prof_location">Domisili</label>
                  <input type="text" id="prof_location" name="location" />
                </div>
                <div class="field">
                  <label for="prof_email">Email</label>
                  <input type="email" id="prof_email" name="email" />
                </div>
                <div class="field">
                  <label for="prof_phone">WhatsApp / Telepon</label>
                  <input type="text" id="prof_phone" name="phone" />
                </div>
              </div>

              <div class="field">
                <label for="prof_status_text">Status Ketersediaan</label>
                <input type="text" id="prof_status_text" name="status_text" />
              </div>

              <div class="field">
                <label for="prof_about_lead">Kutipan Pembuka (Tentang Saya)</label>
                <textarea id="prof_about_lead" name="about_lead" rows="2"></textarea>
              </div>

              <div class="field">
                <label for="prof_about_p1">Paragraf Tentang Saya 1</label>
                <textarea id="prof_about_p1" name="about_p1" rows="3"></textarea>
              </div>

              <div class="field">
                <label for="prof_about_p2">Paragraf Tentang Saya 2</label>
                <textarea id="prof_about_p2" name="about_p2" rows="3"></textarea>
              </div>

              <div class="field">
                <label for="prof_tools_csv">Daftar Bahasa &amp; Teknologi (pisahkan dengan koma)</label>
                <input type="text" id="prof_tools_csv" name="tools_csv" />
              </div>

              <div class="form-grid-3">
                <div class="field">
                  <label for="prof_linkedin_url">Link LinkedIn</label>
                  <input type="url" id="prof_linkedin_url" name="linkedin_url" />
                </div>
                <div class="field">
                  <label for="prof_instagram_url">Link Instagram</label>
                  <input type="url" id="prof_instagram_url" name="instagram_url" />
                </div>
                <div class="field">
                  <label for="prof_github_url">Link GitHub</label>
                  <input type="url" id="prof_github_url" name="github_url" />
                </div>
              </div>

              <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
            </form>
          </div>
        </section>

        <!-- 4. PANEL PROYEK PORTOFOLIO -->
        <section class="panel" id="panel-projects">
          <div class="card">
            <div class="card-header">
              <h2>Daftar Proyek Portofolio</h2>
              <button type="button" class="btn btn-primary btn-sm" id="addProjectBtn">+ Tambah Proyek</button>
            </div>
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Judul Proyek</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="projectsTableBody"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 5. PANEL KEAHLIAN -->
        <section class="panel" id="panel-skills">
          <div class="card">
            <div class="card-header">
              <h2>Daftar Keahlian (Skills)</h2>
              <button type="button" class="btn btn-primary btn-sm" id="addSkillBtn">+ Tambah Keahlian</button>
            </div>
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Nama Keahlian</th>
                    <th>Penguasaan (%)</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="skillsTableBody"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 6. PANEL PENGALAMAN & PENDIDIKAN -->
        <section class="panel" id="panel-experiences">
          <div class="card">
            <div class="card-header">
              <h2>Pengalaman &amp; Pendidikan</h2>
              <button type="button" class="btn btn-primary btn-sm" id="addExpBtn">+ Tambah Riwayat</button>
            </div>
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Jenis</th>
                    <th>Periode</th>
                    <th>Judul &amp; Instansi</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="experiencesTableBody"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 7. PANEL TESTIMONI -->
        <section class="panel" id="panel-testimonials">
          <div class="card">
            <div class="card-header">
              <h2>Daftar Testimoni</h2>
              <button type="button" class="btn btn-primary btn-sm" id="addTestiBtn">+ Tambah Testimoni</button>
            </div>
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Pemberi Testimoni</th>
                    <th>Isi Kutipan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="testimonialsTableBody"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- 8. PANEL AKUN ADMIN -->
        <section class="panel" id="panel-account">
          <div class="card" style="max-width:560px;">
            <div class="card-header">
              <h2>Pengaturan Akun &amp; Password Admin</h2>
            </div>
            <form id="accountForm">
              <div class="field">
                <label for="acc_username">Username Login</label>
                <input type="text" id="acc_username" name="username" value="<?= e($admin['username']) ?>" required />
              </div>
              <div class="field">
                <label for="acc_current_password">Password Saat Ini (Wajib diisi untuk verifikasi)</label>
                <input type="password" id="acc_current_password" name="current_password" required />
              </div>
              <div class="field">
                <label for="acc_new_password">Password Baru (Opsional, minimal 6 karakter)</label>
                <input type="password" id="acc_new_password" name="new_password" />
              </div>
              <div class="field">
                <label for="acc_confirm_password">Konfirmasi Password Baru</label>
                <input type="password" id="acc_confirm_password" name="confirm_password" />
              </div>
              <button type="submit" class="btn btn-primary">Simpan Pengaturan Akun</button>
            </form>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- ==================== MODAL FORM CRUD ==================== -->
  <div class="modal-backdrop" id="crudModal" aria-hidden="true">
    <div class="modal-box">
      <div class="modal-header">
        <h3 id="crudModalTitle">Tambah Data</h3>
        <button type="button" class="modal-close" id="crudModalClose" aria-label="Tutup">✕</button>
      </div>
      <form id="crudModalForm" enctype="multipart/form-data">
        <div id="crudModalBody"></div>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;">
          <button type="button" class="btn btn-outline" id="crudModalCancel">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="../js/admin.js"></script>
</body>
</html>
