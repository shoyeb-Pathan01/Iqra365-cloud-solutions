<?php
$pageTitle = 'Forgot Password — Iqra365 Cloud Solutions';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$message = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.'; $msgType = 'error';
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare("SELECT id, full_name FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if ($user) {
                $token = bin2hex(random_bytes(32));
                error_log("Password reset token for $email: $token");
            }
            $message = "✅ If an account with that email exists, we've sent a reset link. Check your inbox and spam folder.";
            $msgType = 'success';
        } catch (Exception $e) {
            $message = 'Something went wrong. Please try again.'; $msgType = 'error';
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
<div class="auth-page">
  <div style="width:100%;max-width:440px;">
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
        <div style="width:52px;height:52px;background:rgba(0,120,212,0.1);border:1px solid rgba(0,120,212,0.2);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:12px;">🔑</div>
        <h1 class="auth-title" style="font-size:1.4rem;">Reset Password</h1>
        <p class="auth-subtitle">Enter your email and we'll send you a reset link.</p>
      </div>
      <?php if ($message): ?><div class="flash flash-<?= $msgType ?>"><?= $message ?></div><?php endif; ?>
      <?php if ($msgType !== 'success'): ?>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="john@company.com" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Send Reset Link</button>
      </form>
      <?php endif; ?>
      <div class="auth-footer" style="margin-top:20px;"><a href="/iqra365/login.php">← Back to Sign In</a></div>
    </div>
  </div>
</div>
<script src="/iqra365/assets/js/main.js"></script>
</body>
</html>
