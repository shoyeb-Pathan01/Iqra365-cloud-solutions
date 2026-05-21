<?php
$pageTitle = 'Admin Login — Iqra365';
session_start();
if (isset($_SESSION['admin_id'])) { header('Location: /iqra365/admin/admin-dashboard.php'); exit; }
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security validation failed.';
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (empty($username) || empty($password)) {
            $errors[] = 'Username and password are required.';
        } else {
            try {
                $db   = getDB();
                $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $admin = $stmt->fetch();
                if ($admin && verifyPassword($password, $admin['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id']       = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: /iqra365/admin/admin-dashboard.php'); exit;
                } else {
                    $errors[] = 'Invalid credentials.'; sleep(1);
                }
            } catch (Exception $e) { $errors[] = 'Login failed. Please try again.'; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="icon" type="image/png" href="/iqra365/assets/images/logo-dark.png">
  <link rel="stylesheet" href="/iqra365/assets/css/style.css">
  <script>(function(){ var t=localStorage.getItem('iqra365-theme')||'dark'; document.documentElement.setAttribute('data-theme',t); })();</script>
</head>
<body>
<div id="page-loader"><div class="loader-ring"></div></div>
<div class="auth-page" style="background:linear-gradient(135deg,#020810,#050f1e);">
  <div style="width:100%;max-width:400px;">
    <div style="text-align:center;margin-bottom:32px;">
      <a href="/iqra365/">
        <img id="site-logo" class="auth-logo-img"
             src="/iqra365/assets/images/logo-dark.png"
             data-dark="/iqra365/assets/images/logo-dark.png"
             data-light="/iqra365/assets/images/logo-light.png"
             alt="Iqra365 Cloud Solutions">
      </a>
    </div>
    <div class="auth-card">
      <div style="text-align:center;margin-bottom:24px;">
        <div style="width:52px;height:52px;background:linear-gradient(135deg,#7c3aed,#a855f7);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:12px;">🔐</div>
        <h1 class="auth-title" style="font-size:1.4rem;">Admin Portal</h1>
        <p class="auth-subtitle">Authorized personnel only.</p>
      </div>
      <?php if ($errors): ?>
        <div class="flash flash-error"><?php foreach($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?></div>
      <?php endif; ?>
      <form method="POST" action="/iqra365/admin/admin-login.php">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <div class="form-group">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="admin" required autofocus autocomplete="off">
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary"
          style="width:100%;justify-content:center;background:linear-gradient(135deg,#7c3aed,#a855f7);box-shadow:0 4px 16px rgba(124,58,237,0.4);">
          Access Admin Panel
        </button>
      </form>
      <div style="text-align:center;margin-top:20px;">
        <a href="/iqra365/login.php" style="font-size:0.8rem;color:var(--text-muted);">← Back to Client Login</a>
      </div>
    </div>
  </div>
</div>
<script src="/iqra365/assets/js/main.js"></script>
</body>
</html>
