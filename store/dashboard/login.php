<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: ' . SITE_URL . '/dashboard/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if ($user === ADMIN_USER && $pass === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $user;
        header('Location: ' . SITE_URL . '/dashboard/');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Seven&amp;co</title>
<link rel="stylesheet" href="/store/assets/dashboard.css">
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-badge-lg">S&C</div>
      <h1 class="login-title">Seven&amp;co Admin</h1>
      <p class="login-sub">Masuk ke panel manajemen toko</p>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger">
      <i data-lucide="alert-circle" width="15" height="15"></i>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="login-form">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="admin"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div style="position:relative">
          <input type="password" name="password" class="form-control" placeholder="••••••••"
                 id="pwdInput" required style="padding-right:44px">
          <button type="button" onclick="togglePwd()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted)" aria-label="Toggle password">
            <i data-lucide="eye" width="16" height="16" id="eyeIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:15px;margin-top:4px">
        <i data-lucide="log-in" width="16" height="16"></i> Masuk
      </button>
    </form>

    <div style="text-align:center;margin-top:20px">
      <a href="/store/" style="font-size:13px;color:var(--muted);text-decoration:none;display:inline-flex;align-items:center;gap:5px">
        <i data-lucide="arrow-left" width="13" height="13"></i> Kembali ke Toko
      </a>
    </div>
  </div>
</div>

<script>
function togglePwd() {
  const inp = document.getElementById('pwdInput');
  const ico = document.getElementById('eyeIcon');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.setAttribute('data-lucide','eye-off');
  } else {
    inp.type = 'password';
    ico.setAttribute('data-lucide','eye');
  }
  lucide.createIcons();
}
lucide.createIcons();
</script>
</body>
</html>
