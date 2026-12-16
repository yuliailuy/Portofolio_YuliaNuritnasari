# Portofolio_YuliaNuritnasari

Landing page portofolio pribadi dan panel admin berbasis **HTML5, CSS3, JavaScript, PHP 8, dan SQLite** untuk **Yulia Nuritnasari (Lia)** — Mahasiswa Jurusan Ilmu Komputer, Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA), Universitas Lampung (Unila).

## Fitur Utama
- **Halaman Portofolio Responsif (`index.html`):** Hero, Tentang Saya, Keahlian & Teknologi, Portofolio Pilihan (dengan filter kategori & modal studi kasus), Pengalaman & Pendidikan, Testimoni, Formulir Kontak (tersimpan ke SQLite), Mode Terang/Gelap, serta tombol Cetak/Simpan PDF.
- **Backend PHP + SQLite (`includes/`, `api/`):** Auto-migrasi & seeding database SQLite (`database/portfolio.sqlite`) secara otomatis pada akses pertama.
- **Autentikasi & Halaman Admin (`admin/`):** Login aman (`password_hash` + CSRF token), Ringkasan Statistik, Kotak Masuk Pesan, Edit Profil & Upload Foto, serta CRUD Proyek, Keahlian, Pengalaman/Pendidikan, Testimoni, dan Pengaturan Akun Admin.

## Cara Menjalankan Secara Lokal
1. Pastikan **PHP 8+** dengan ekstensi `pdo_sqlite` sudah terpasang (tersedia otomatis di Laravel Herd / Laragon / XAMPP).
2. Jalankan perintah berikut di terminal pada folder proyek:
   ```powershell
   php -S localhost:8000 router.php
   ```
3. Buka di browser:
   - **Portofolio:** http://localhost:8000
   - **Login Admin:** http://localhost:8000/admin/login.php
4. **Akun Admin Awal:** `admin` / `admin123` *(disarankan segera diganti melalui menu Akun Admin setelah login)*.
