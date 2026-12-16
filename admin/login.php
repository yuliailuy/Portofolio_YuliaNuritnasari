<?php
/**
 * Halaman Login Admin Portofolio Yulia Nuritnasari
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

start_secure_session();

// Jika sudah login, langsung arahkan ke dashboard
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$usernameValue = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $csrf = $_POST['csrf_token'] ?? null;
    $usernameValue = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } elseif ($usernameValue === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1');
        $stmt->execute([':username' => $usernameValue, ':email' => $usernameValue]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, (string) $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_user_id'] = (int) $user['id'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: index.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}

$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — Portofolio Yulia Nuritnasari</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/admin.css" />
</head>
<body class="login-page">
  <main class="login-card">
    <div class="login-brand">
      <span class="brand-mark">YN</span>
      <div>
        <h1>Yulia Nuritnasari</h1>
        <p>Panel Admin Portofolio • SQLite</p>
      </div>
    </div>

    <h2 class="login-heading">Masuk ke Dashboard</h2>
    <p class="login-sub">Kelola profil, proyek, keahlian, pengalaman, dan kotak masuk pesan Anda.</p>

    <?php if ($error !== ''): ?>
      <div class="alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />

      <div class="field">
        <label for="username">Username atau Email</label>
        <input
          type="text"
          id="username"
          name="username"
          value="<?= e($usernameValue) ?>"
          placeholder="admin"
          autocomplete="username"
          required
          autofocus
        />
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Masukkan password"
          autocomplete="current-password"
          required
        />
      </div>

      <button type="submit" class="btn btn-primary btn-full">Masuk ke Halaman Admin</button>
    </form>

    <div class="alert-info">
      <strong>Akun bawaan (awal):</strong><br />
      Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>admin123</code><br />
      Anda dapat mengubah password kapan saja di menu <em>Akun Admin</em>.
    </div>

    <a href="../index.html" class="login-footer-link">← Kembali ke Halaman Portofolio</a>
  </main>

  <script>
    const savedTheme = localStorage.getItem('yn-portfolio-theme');
    if (savedTheme === 'dark' || savedTheme === 'light') {
      document.documentElement.setAttribute('data-theme', savedTheme);
    }
  </script>
</body>
</html>
