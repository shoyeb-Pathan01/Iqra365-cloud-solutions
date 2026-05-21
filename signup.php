<?php
// ============================================================
// signup.php — User Registration
// ============================================================
$pageTitle = 'Create Account — Iqra365 Cloud Solutions';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) { header('Location: /iqra365/dashboard.php'); exit; }

$errors = [];
$success = '';
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security validation failed. Please refresh and try again.';
    } else {
        $fullName  = sanitize($_POST['full_name'] ?? '');
        $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['confirm_password'] ?? '';
        $phone     = sanitize($_POST['phone'] ?? '');
        $company   = sanitize($_POST['company'] ?? '');
        $country   = sanitize($_POST['country'] ?? '');

        $old = compact('fullName','email','phone','company','country');

        // Validate
        if (strlen($fullName) < 2)                              $errors[] = 'Full name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))         $errors[] = 'Please enter a valid email address.';
        if (strlen($password) < 8)                              $errors[] = 'Password must be at least 8 characters.';
        if (!preg_match('/[A-Z]/', $password))                  $errors[] = 'Password must contain at least one uppercase letter.';
        if (!preg_match('/[0-9]/', $password))                  $errors[] = 'Password must contain at least one number.';
        if ($password !== $confirm)                             $errors[] = 'Passwords do not match.';
        if (empty($country))                                    $errors[] = 'Please select your country.';

        if (empty($errors)) {
            try {
                $db = getDB();
                // Check email uniqueness
                $check = $db->prepare("SELECT id FROM users WHERE email = ?");
                $check->execute([$email]);
                if ($check->fetch()) {
                    $errors[] = 'An account with this email already exists. <a href="/iqra365/login.php" style="color:var(--brand-blue);">Sign in instead?</a>';
                } else {
                    $hash = hashPassword($password);
                    $stmt = $db->prepare("
                        INSERT INTO users (full_name, email, password_hash, phone, company, country)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$fullName, $email, $hash, $phone, $company, $country]);
                    $userId = $db->lastInsertId();
                    $_SESSION['user_id']   = $userId;
                    $_SESSION['user_name'] = $fullName;
                    $_SESSION['user_email']= $email;
                    redirectWithMessage('/iqra365/dashboard.php', 'success', "Welcome to Iqra365, $fullName! Your account has been created.");
                }
            } catch (Exception $e) {
                error_log('Signup error: ' . $e->getMessage());
                $errors[] = 'Registration failed. Please try again or contact support.';
            }
        }
    }
}

$countries = ['United States','United Kingdom','Australia','Canada','United Arab Emirates','Germany','France','Netherlands','Singapore','India','Pakistan','Other'];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="icon" type="image/png" href="/iqra365/assets/images/logo-dark.png">
  <link rel="stylesheet" href="/iqra365/assets/css/style.css">
  <script>(function(){ var t=localStorage.getItem('iqra365-theme')||'dark'; document.documentElement.setAttribute('data-theme',t); })();</script>
</head>
<body>
<div id="page-loader"><div class="loader-ring"></div></div>

<div class="auth-page">
  <div style="width:100%;max-width:580px;">
    <!-- Logo -->
    <div style="text-align:center;margin-bottom:32px;">
      <a href="/iqra365/"><img id="site-logo" class="auth-logo-img" src="/iqra365/assets/images/logo-dark.png" data-dark="/iqra365/assets/images/logo-dark.png" data-light="/iqra365/assets/images/logo-light.png" alt="Iqra365 Cloud Solutions"></a>
    </div>

    <div class="auth-card" style="max-width:100%;">
      <h1 class="auth-title">Create Your Account</h1>
      <p class="auth-subtitle">Join Iqra365 to manage your cloud services and support requests.</p>

      <?php if ($errors): ?>
        <div class="flash flash-error">
          <?php foreach ($errors as $e): ?><div><?= $e ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="/iqra365/signup.php">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" name="full_name" class="form-control" placeholder="John Smith" value="<?= htmlspecialchars($old['fullName'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email Address *</label>
          <input type="email" name="email" class="form-control" placeholder="john@company.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Company Name</label>
            <input type="text" name="company" class="form-control" placeholder="Acme Corp" value="<?= htmlspecialchars($old['company'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Country *</label>
            <select name="country" class="form-control" required>
              <option value="">Select country...</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?= $c ?>" <?= ($old['country'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password *</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Min 8 characters" required>
            <div style="margin-top:8px;">
              <div style="height:4px;background:var(--bg-tertiary);border-radius:2px;overflow:hidden;">
                <div id="pw-strength-bar" style="height:100%;width:0;border-radius:2px;transition:all 0.3s ease;"></div>
              </div>
              <span id="pw-strength-label" style="font-size:0.75rem;margin-top:4px;display:block;"></span>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm Password *</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
          </div>
        </div>

        <div style="margin-bottom:20px;">
          <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:0.875rem;color:var(--text-secondary);">
            <input type="checkbox" required style="margin-top:3px;flex-shrink:0;">
            <span>I agree to the <a href="#" style="color:var(--brand-blue);">Terms of Service</a> and <a href="#" style="color:var(--brand-blue);">Privacy Policy</a>.</span>
          </label>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
          🚀 Create Account
        </button>
      </form>

      <div class="auth-footer">
        Already have an account? <a href="/iqra365/login.php">Sign in here</a>
      </div>
    </div>
  </div>
</div>

<script src="/iqra365/assets/js/main.js"></script>
</body>
</html>
