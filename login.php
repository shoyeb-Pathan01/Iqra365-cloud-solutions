<?php
// ============================================================
// login.php — User Login
// ============================================================
$pageTitle = 'Sign In — Iqra365 Cloud Solutions';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) { header('Location: /iqra365/dashboard.php'); exit; }

$flash   = getFlashMessage();
$errors  = [];
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security validation failed. Please refresh.';
    } else {
        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $oldEmail = htmlspecialchars($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
            $errors[] = 'Please enter a valid email and password.';
        } else {
            try {
                $db   = getDB();
                $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                if ($user && verifyPassword($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['user_name']  = $user['full_name'];
                    $_SESSION['user_email'] = $user['email'];
                    redirectWithMessage('/iqra365/dashboard.php', 'success', 'Welcome back, ' . $user['full_name'] . '!');
                } else {
                    $errors[] = 'Invalid email or password. Please try again.';
                }
            } catch (Exception $e) {
                error_log('Login error: ' . $e->getMessage());
                $errors[] = 'Login failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="icon" type="image/png" href="/iqra365/assets/images/logo-dark.png">
  <link rel="stylesheet" href="/iqra365/assets/css/style.css">
  <script>
    (function(){
      var t = localStorage.getItem('iqra365-theme') || 'dark';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
</head>
<body>
<div id="page-loader"><div class="loader-ring"></div></div>

<div class="auth-page">
  <div style="width:100%;max-width:440px;">

    <!-- Logo — swaps with theme -->
    <div style="text-align:center;margin-bottom:32px;">
      <a href="/iqra365/">
        <img id="site-logo"
             class="auth-logo-img"
             src="/iqra365/assets/images/logo-dark.png"
             data-dark="/iqra365/assets/images/logo-dark.png"
             data-light="/iqra365/assets/images/logo-light.png"
             alt="Iqra365 Cloud Solutions">
      </a>
    </div>

    <div class="auth-card">
      <h1 class="auth-title">Welcome Back</h1>
      <p class="auth-subtitle">Sign in to your Iqra365 client portal.</p>

      <?php if ($flash): ?>
        <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="flash flash-error">
          <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="/iqra365/login.php">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control"
                 placeholder="john@company.com"
                 value="<?= $oldEmail ?>" required autofocus>
        </div>
        <div class="form-group">
          <label class="form-label" style="display:flex;justify-content:space-between;">
            Password
            <a href="/iqra365/forgot-password.php" style="color:var(--brand-blue);font-weight:400;font-size:0.82rem;">Forgot password?</a>
          </label>
          <div style="position:relative;">
            <input type="password" name="password" id="pw-field" class="form-control"
                   placeholder="Your password" required style="padding-right:48px;">
            <button type="button" onclick="togglePw()"
                    style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1rem;color:var(--text-muted);"
                    id="pw-eye">👁</button>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;">
          <input type="checkbox" name="remember" id="remember" style="cursor:pointer;">
          <label for="remember" style="cursor:pointer;font-size:0.875rem;color:var(--text-secondary);">Remember me for 30 days</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Sign In →</button>
      </form>

      <div class="auth-footer">
        Don't have an account? <a href="/iqra365/signup.php">Create one free</a>
      </div>
    </div>

    <div style="text-align:center;margin-top:20px;">
      <a href="/iqra365/admin/admin-login.php" style="font-size:0.8rem;color:var(--text-muted);">Admin Portal →</a>
    </div>
  </div>
</div>

<script>
function togglePw() {
  const f = document.getElementById('pw-field');
  const e = document.getElementById('pw-eye');
  f.type = f.type === 'password' ? 'text' : 'password';
  e.textContent = f.type === 'password' ? '👁' : '🙈';
}
</script>
<script src="/iqra365/assets/js/main.js"></script>
</body>
</html>
