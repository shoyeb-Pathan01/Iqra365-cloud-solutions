<?php
// ============================================================
// dashboard.php — User Dashboard
// ============================================================
$pageTitle = 'Dashboard — Iqra365 Cloud Solutions';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$flash = getFlashMessage();
$userId = (int)$_SESSION['user_id'];

// Fetch user data
$user = null;
$messages = [];
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    $mStmt = $db->prepare("SELECT * FROM contact_messages WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
    $mStmt->execute([$userId]);
    $messages = $mStmt->fetchAll();
} catch (Exception $e) {
    // fallback to session data
    $user = ['full_name' => $_SESSION['user_name'] ?? 'User', 'email' => $_SESSION['user_email'] ?? ''];
}

// Handle profile update
$updateMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $fullName = sanitize($_POST['full_name'] ?? '');
        $phone    = sanitize($_POST['phone'] ?? '');
        $company  = sanitize($_POST['company'] ?? '');
        $country  = sanitize($_POST['country'] ?? '');
        try {
            $db = getDB();
            $stmt = $db->prepare("UPDATE users SET full_name=?, phone=?, company=?, country=?, updated_at=NOW() WHERE id=?");
            $stmt->execute([$fullName, $phone, $company, $country, $userId]);
            $_SESSION['user_name'] = $fullName;
            redirectWithMessage('/iqra365/dashboard.php', 'success', 'Profile updated successfully.');
        } catch (Exception $e) {
            $updateMsg = 'Update failed. Please try again.';
        }
    }
}

$countries = ['United States','United Kingdom','Australia','Canada','United Arab Emirates','Germany','France','Netherlands','Singapore','India','Pakistan','Other'];
$activeTab = $_GET['tab'] ?? 'overview';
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

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="dashboard-layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div style="padding:16px;margin-bottom:8px;">
      <div style="width:48px;height:48px;background:linear-gradient(135deg,var(--brand-blue),var(--brand-cyan));border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;font-size:1.1rem;margin-bottom:12px;">
        <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 1)) ?>
      </div>
      <div style="font-weight:700;font-size:0.9rem;"><?= htmlspecialchars($user['full_name'] ?? '') ?></div>
      <div style="font-size:0.78rem;color:var(--text-muted);"><?= htmlspecialchars($user['email'] ?? '') ?></div>
    </div>
    <nav class="sidebar-nav">
      <a href="?tab=overview" class="<?= $activeTab==='overview'?'active':'' ?>">📊 Overview</a>
      <a href="?tab=messages" class="<?= $activeTab==='messages'?'active':'' ?>">📬 My Requests</a>
      <a href="?tab=profile" class="<?= $activeTab==='profile'?'active':'' ?>">👤 Edit Profile</a>
      <a href="/iqra365/pages/services.php">⚡ Services</a>
      <a href="/iqra365/pages/contact.php">📞 New Request</a>
      <hr style="border-color:var(--border-color);margin:12px 0;">
      <a href="/iqra365/logout.php" style="color:#ef4444!important;">🚪 Sign Out</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="dashboard-content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>" style="margin-bottom:24px;"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>

    <!-- ── OVERVIEW TAB ── -->
    <?php if ($activeTab === 'overview'): ?>
    <div class="dashboard-header">
      <h1>Welcome back, <?= htmlspecialchars(explode(' ', $user['full_name'] ?? 'User')[0]) ?>! 👋</h1>
      <p>Here's your Iqra365 client portal overview.</p>
    </div>

    <div class="dashboard-cards">
      <div class="dash-card">
        <div class="dash-card-num"><?= count($messages) ?></div>
        <div class="dash-card-label">Total Requests</div>
      </div>
      <div class="dash-card">
        <div class="dash-card-num" style="color:var(--brand-green);">
          <?= count(array_filter($messages, fn($m) => $m['is_read'])) ?>
        </div>
        <div class="dash-card-label">Replied</div>
      </div>
      <div class="dash-card">
        <div class="dash-card-num" style="color:var(--brand-orange);">
          <?= count(array_filter($messages, fn($m) => !$m['is_read'])) ?>
        </div>
        <div class="dash-card-label">Pending Reply</div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:32px;margin-bottom:32px;">
      <h3 style="font-weight:700;margin-bottom:20px;">Quick Actions</h3>
      <div style="display:flex;flex-wrap:wrap;gap:12px;">
        <a href="/iqra365/pages/contact.php" class="btn btn-primary btn-sm">📝 New Service Request</a>
        <a href="/iqra365/pages/services.php" class="btn btn-secondary btn-sm">⚡ View Services</a>
        <a href="?tab=profile" class="btn btn-secondary btn-sm">👤 Edit Profile</a>
        <a href="https://wa.me/+447700900000" class="btn btn-secondary btn-sm" target="_blank">💬 WhatsApp Chat</a>
      </div>
    </div>

    <!-- Recent Requests -->
    <?php if ($messages): ?>
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;overflow:hidden;">
      <div style="padding:20px 24px;border-bottom:1px solid var(--border-color);">
        <h3 style="font-weight:700;">Recent Requests</h3>
      </div>
      <div class="table-wrap" style="border:none;border-radius:0;">
        <table>
          <thead><tr><th>Service</th><th>Message</th><th>Status</th><th>Date</th></tr></thead>
          <tbody>
          <?php foreach (array_slice($messages, 0, 5) as $msg): ?>
            <tr>
              <td><?= htmlspecialchars($msg['service'] ?: 'General Inquiry') ?></td>
              <td><?= htmlspecialchars(substr($msg['message'], 0, 60)) ?>...</td>
              <td><span class="badge <?= $msg['is_read'] ? 'badge-green' : 'badge-orange' ?>"><?= $msg['is_read'] ? 'Replied' : 'Pending' ?></span></td>
              <td><?= date('M j, Y', strtotime($msg['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php else: ?>
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:48px;text-align:center;">
      <div style="font-size:3rem;margin-bottom:16px;">📬</div>
      <h3 style="font-weight:700;margin-bottom:8px;">No requests yet</h3>
      <p style="color:var(--text-secondary);margin-bottom:24px;">Submit a service request and our team will get back to you.</p>
      <a href="/iqra365/pages/contact.php" class="btn btn-primary">Submit a Request</a>
    </div>
    <?php endif; ?>

    <!-- ── MESSAGES TAB ── -->
    <?php elseif ($activeTab === 'messages'): ?>
    <div class="dashboard-header">
      <h1>My Service Requests</h1>
      <p>Track all your submitted requests and their status.</p>
    </div>
    <?php if ($messages): ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Service</th><th>Message</th><th>Status</th><th>Submitted</th></tr></thead>
        <tbody>
        <?php foreach ($messages as $i => $msg): ?>
          <tr>
            <td style="color:var(--text-muted);"><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($msg['service'] ?: 'General Inquiry') ?></td>
            <td style="max-width:300px;"><?= htmlspecialchars(substr($msg['message'], 0, 80)) ?>...</td>
            <td><span class="badge <?= $msg['is_read'] ? 'badge-green' : 'badge-orange' ?>"><?= $msg['is_read'] ? 'Replied' : 'Under Review' ?></span></td>
            <td><?= date('M j, Y', strtotime($msg['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:48px;text-align:center;">
      <div style="font-size:3rem;margin-bottom:16px;">📬</div>
      <p style="color:var(--text-secondary);margin-bottom:24px;">No requests submitted yet.</p>
      <a href="/iqra365/pages/contact.php" class="btn btn-primary">Submit a Request</a>
    </div>
    <?php endif; ?>

    <!-- ── PROFILE TAB ── -->
    <?php elseif ($activeTab === 'profile'): ?>
    <div class="dashboard-header">
      <h1>Edit Profile</h1>
      <p>Update your account information.</p>
    </div>
    <?php if ($updateMsg): ?>
      <div class="flash flash-error" style="margin-bottom:20px;"><?= $updateMsg ?></div>
    <?php endif; ?>
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:40px;max-width:600px;">
      <form method="POST" action="/iqra365/dashboard.php?tab=profile">
        <input type="hidden" name="action" value="update_profile">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled style="opacity:0.6;cursor:not-allowed;">
          <div class="form-hint">Email cannot be changed. Contact support if needed.</div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Company</label>
            <input type="text" name="company" class="form-control" value="<?= htmlspecialchars($user['company'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Country</label>
            <select name="country" class="form-control">
              <?php foreach ($countries as $c): ?>
                <option value="<?= $c ?>" <?= ($user['country'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
    <?php endif; ?>
  </main>
</div>

<script src="/iqra365/assets/js/main.js"></script>
</body>
</html>
