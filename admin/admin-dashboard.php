<?php
// ============================================================
// admin/admin-dashboard.php — Admin Panel
// ============================================================
$pageTitle = 'Admin Dashboard — Iqra365';
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin('/iqra365/admin/admin-login.php');

$activeTab = $_GET['tab'] ?? 'overview';

// Handle delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCSRFToken($_POST['csrf_token'] ?? '')) {
    try {
        $db = getDB();
        if (isset($_POST['delete_user'])) {
            $uid = (int)$_POST['delete_user'];
            $db->prepare("DELETE FROM users WHERE id=?")->execute([$uid]);
            header('Location: /iqra365/admin/admin-dashboard.php?tab=users&msg=User+deleted');
            exit;
        }
        if (isset($_POST['delete_message'])) {
            $mid = (int)$_POST['delete_message'];
            $db->prepare("DELETE FROM contact_messages WHERE id=?")->execute([$mid]);
            header('Location: /iqra365/admin/admin-dashboard.php?tab=messages&msg=Message+deleted');
            exit;
        }
        if (isset($_POST['mark_read'])) {
            $mid = (int)$_POST['mark_read'];
            $db->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([$mid]);
            header('Location: /iqra365/admin/admin-dashboard.php?tab=messages');
            exit;
        }
    } catch (Exception $e) { error_log($e->getMessage()); }
}

// Fetch stats
$stats = ['users'=>0,'messages'=>0,'unread'=>0,'posts'=>0];
$users = $messages = $posts = [];
try {
    $db = getDB();
    $stats['users']    = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['messages'] = $db->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
    $stats['unread']   = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();
    $stats['posts']    = $db->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
    $users    = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
    $messages = $db->query("SELECT cm.*, u.company FROM contact_messages cm LEFT JOIN users u ON cm.user_id=u.id ORDER BY cm.created_at DESC")->fetchAll();
    $posts    = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) { error_log($e->getMessage()); }

// CSV Export
if (isset($_GET['export'])) {
    if ($_GET['export'] === 'users') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename=iqra365-users-'.date('Y-m-d').'.csv');
        echo "ID,Name,Email,Phone,Company,Country,Joined\n";
        foreach ($users as $u) echo implode(',', [
            $u['id'], '"'.$u['full_name'].'"', $u['email'],
            $u['phone'], '"'.($u['company']??'').'"', $u['country'],
            $u['created_at']
        ])."\n";
        exit;
    }
    if ($_GET['export'] === 'messages') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename=iqra365-messages-'.date('Y-m-d').'.csv');
        echo "ID,Name,Email,Phone,Service,Message,Status,Date\n";
        foreach ($messages as $m) echo implode(',', [
            $m['id'], '"'.$m['name'].'"', $m['email'],
            $m['phone'], '"'.($m['service']??'').'"',
            '"'.str_replace('"','""',$m['message']).'"',
            $m['is_read'] ? 'Read' : 'Unread',
            $m['created_at']
        ])."\n";
        exit;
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

<div class="admin-layout">
  <!-- Admin Sidebar -->
  <aside class="admin-sidebar">
    <div class="logo">
      <img id="site-logo" class="auth-logo-img" src="/iqra365/assets/images/logo-dark.png" data-dark="/iqra365/assets/images/logo-dark.png" data-light="/iqra365/assets/images/logo-light.png" alt="Iqra365" style="height:36px;">
      <div style="font-size:0.7rem;color:#3d5373;margin-top:4px;font-weight:600;text-transform:uppercase;letter-spacing:0.08em;">Admin Panel</div>
    </div>
    <nav class="admin-nav">
      <a href="?tab=overview" class="<?= $activeTab==='overview'?'active':'' ?>">📊 Overview</a>
      <a href="?tab=users" class="<?= $activeTab==='users'?'active':'' ?>">
        👥 Users
        <span style="margin-left:auto;background:rgba(0,120,212,0.2);color:#60b8ff;padding:1px 8px;border-radius:100px;font-size:0.72rem;"><?= $stats['users'] ?></span>
      </a>
      <a href="?tab=messages" class="<?= $activeTab==='messages'?'active':'' ?>">
        📬 Messages
        <?php if ($stats['unread'] > 0): ?>
          <span style="margin-left:auto;background:rgba(239,68,68,0.2);color:#ef4444;padding:1px 8px;border-radius:100px;font-size:0.72rem;"><?= $stats['unread'] ?></span>
        <?php endif; ?>
      </a>
      <a href="?tab=posts" class="<?= $activeTab==='posts'?'active':'' ?>">📝 Blog Posts</a>
      <hr style="border-color:#1a2a40;margin:12px 0;">
      <a href="/iqra365/" target="_blank">🌐 View Website</a>
      <a href="/iqra365/admin/admin-logout.php" style="color:#ef4444!important;margin-top:8px;">🚪 Logout</a>
    </nav>
  </aside>

  <!-- Admin Main -->
  <main class="admin-main">
    <?php if (isset($_GET['msg'])): ?>
      <div class="flash flash-success" style="margin-bottom:24px;"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <!-- ── OVERVIEW ── -->
    <?php if ($activeTab === 'overview'): ?>
    <div class="admin-header">
      <div>
        <h1 style="font-size:1.8rem;font-weight:800;">Dashboard Overview</h1>
        <p style="color:var(--text-secondary);">Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>.</p>
      </div>
      <div style="font-size:0.875rem;color:var(--text-muted);"><?= date('l, F j, Y') ?></div>
    </div>
    <div class="dashboard-cards" style="grid-template-columns:repeat(4,1fr);">
      <div class="dash-card">
        <div style="font-size:1.6rem;margin-bottom:8px;">👥</div>
        <div class="dash-card-num"><?= $stats['users'] ?></div>
        <div class="dash-card-label">Registered Users</div>
      </div>
      <div class="dash-card">
        <div style="font-size:1.6rem;margin-bottom:8px;">📬</div>
        <div class="dash-card-num"><?= $stats['messages'] ?></div>
        <div class="dash-card-label">Total Messages</div>
      </div>
      <div class="dash-card">
        <div style="font-size:1.6rem;margin-bottom:8px;">🔴</div>
        <div class="dash-card-num" style="color:#ef4444;"><?= $stats['unread'] ?></div>
        <div class="dash-card-label">Unread Messages</div>
      </div>
      <div class="dash-card">
        <div style="font-size:1.6rem;margin-bottom:8px;">📝</div>
        <div class="dash-card-num"><?= $stats['posts'] ?></div>
        <div class="dash-card-label">Blog Posts</div>
      </div>
    </div>

    <!-- Recent Messages -->
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;overflow:hidden;">
      <div style="padding:20px 24px;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;">
        <h3 style="font-weight:700;">Latest Messages</h3>
        <a href="?tab=messages" class="service-link">View All →</a>
      </div>
      <div class="table-wrap" style="border:none;border-radius:0;">
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Service</th><th>Status</th><th>Date</th></tr></thead>
          <tbody>
          <?php foreach (array_slice($messages, 0, 6) as $msg): ?>
            <tr>
              <td style="font-weight:600;"><?= htmlspecialchars($msg['name']) ?></td>
              <td><?= htmlspecialchars($msg['email']) ?></td>
              <td><?= htmlspecialchars($msg['service'] ?: '—') ?></td>
              <td><span class="badge <?= $msg['is_read'] ? 'badge-green' : 'badge-orange' ?>"><?= $msg['is_read'] ? 'Read' : 'Unread' ?></span></td>
              <td><?= date('M j', strtotime($msg['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ── USERS ── -->
    <?php elseif ($activeTab === 'users'): ?>
    <div class="admin-header">
      <div>
        <h1 style="font-size:1.8rem;font-weight:800;">Registered Users</h1>
        <p style="color:var(--text-secondary);"><?= $stats['users'] ?> total users</p>
      </div>
      <a href="?tab=users&export=users" class="btn btn-secondary btn-sm">⬇️ Export CSV</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Country</th><th>Joined</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td style="font-weight:600;"><?= htmlspecialchars($u['full_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['phone'] ?: '—') ?></td>
            <td><?= htmlspecialchars($u['company'] ?: '—') ?></td>
            <td><?= htmlspecialchars($u['country'] ?: '—') ?></td>
            <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            <td>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?')">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="delete_user" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.3);padding:6px 12px;">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- ── MESSAGES ── -->
    <?php elseif ($activeTab === 'messages'): ?>
    <div class="admin-header">
      <div>
        <h1 style="font-size:1.8rem;font-weight:800;">Contact Messages</h1>
        <p style="color:var(--text-secondary);"><?= $stats['unread'] ?> unread · <?= $stats['messages'] ?> total</p>
      </div>
      <a href="?tab=messages&export=messages" class="btn btn-secondary btn-sm">⬇️ Export CSV</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Service</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($messages as $msg): ?>
          <tr style="<?= !$msg['is_read'] ? 'font-weight:600;' : '' ?>">
            <td><?= $msg['id'] ?></td>
            <td><?= htmlspecialchars($msg['name']) ?></td>
            <td><?= htmlspecialchars($msg['email']) ?></td>
            <td><?= htmlspecialchars($msg['service'] ?: '—') ?></td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($msg['message']) ?>"><?= htmlspecialchars(substr($msg['message'], 0, 50)) ?>...</td>
            <td><span class="badge <?= $msg['is_read'] ? 'badge-green' : 'badge-orange' ?>"><?= $msg['is_read'] ? 'Read' : 'Unread' ?></span></td>
            <td><?= date('M j, Y', strtotime($msg['created_at'])) ?></td>
            <td style="display:flex;gap:6px;flex-wrap:nowrap;">
              <?php if (!$msg['is_read']): ?>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="mark_read" value="<?= $msg['id'] ?>">
                <button type="submit" class="btn btn-sm badge-blue" style="border:none;cursor:pointer;padding:5px 10px;">✓ Read</button>
              </form>
              <?php endif; ?>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this message?')">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="delete_message" value="<?= $msg['id'] ?>">
                <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.3);padding:5px 10px;">Del</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- ── BLOG POSTS ── -->
    <?php elseif ($activeTab === 'posts'): ?>
    <div class="admin-header">
      <div>
        <h1 style="font-size:1.8rem;font-weight:800;">Blog Posts</h1>
        <p style="color:var(--text-secondary);"><?= $stats['posts'] ?> posts</p>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td style="font-weight:600;max-width:280px;"><?= htmlspecialchars($p['title']) ?></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td><?= htmlspecialchars($p['author']) ?></td>
            <td><span class="badge <?= $p['is_published'] ? 'badge-green' : 'badge-orange' ?>"><?= $p['is_published'] ? 'Published' : 'Draft' ?></span></td>
            <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </main>
</div>

<script src="/iqra365/assets/js/main.js"></script>
</body>
</html>
