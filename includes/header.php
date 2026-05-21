<?php
// ============================================================
// includes/header.php
// ============================================================
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$siteRoot = '/iqra365/'; // Adjust as needed
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Iqra365 Cloud Solutions — Microsoft Azure, Microsoft 365, Cloud Security & Identity Management for growing businesses.') ?>">
  <meta name="keywords" content="Microsoft Azure, Microsoft 365, Cloud Security, Azure AD, Entra ID, Cloud Services, IT Services, Cybersecurity">
  <meta name="author" content="Iqra365 Cloud Solutions">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? 'Iqra365 Cloud Solutions') ?>">
  <meta property="og:description" content="Secure Cloud. Smarter Business.">
  <meta property="og:type" content="website">
  <title><?= htmlspecialchars($pageTitle ?? 'Iqra365 Cloud Solutions — Secure Cloud. Smarter Business.') ?></title>
  <link rel="icon" type="image/png" href="<?= $siteRoot ?>assets/images/logo-dark.png">
  <link rel="stylesheet" href="<?= $siteRoot ?>assets/css/style.css">

  <!-- ✦ Anti-flash: runs before CSS paint — sets theme & favicon instantly ✦ -->
  <script>
    (function () {
      var t = localStorage.getItem('iqra365-theme') || 'dark';
      document.documentElement.setAttribute('data-theme', t);
      // Swap favicon to match theme
      var favicon = document.querySelector('link[rel="icon"]');
      if (favicon) {
        favicon.href = favicon.href.replace(
          t === 'light' ? 'logo-dark.png' : 'logo-light.png',
          t === 'light' ? 'logo-light.png' : 'logo-dark.png'
        );
      }
    })();
  </script>
</head>
<body>

<!-- Page Loader -->
<div id="page-loader"><div class="loader-ring"></div></div>

<!-- Navbar -->
<nav class="navbar">
  <div class="nav-container">

    <a href="<?= $siteRoot ?>index.php" class="nav-logo">
      <img id="site-logo"
           class="nav-logo-img"
           src="<?= $siteRoot ?>assets/images/logo-dark.png"
           data-dark="<?= $siteRoot ?>assets/images/logo-dark.png"
           data-light="<?= $siteRoot ?>assets/images/logo-light.png"
           alt="Iqra365 Cloud Solutions">
    </a>

    <div class="nav-links">
      <a href="<?= $siteRoot ?>index.php"           class="<?= $currentPage==='index.php'    ?'active':''?>">Home</a>
      <a href="<?= $siteRoot ?>pages/about.php"     class="<?= $currentPage==='about.php'    ?'active':''?>">About</a>
      <a href="<?= $siteRoot ?>pages/services.php"  class="<?= $currentPage==='services.php' ?'active':''?>">Services</a>
      <a href="<?= $siteRoot ?>pages/portfolio.php" class="<?= $currentPage==='portfolio.php'?'active':''?>">Portfolio</a>
      <a href="<?= $siteRoot ?>pages/blog.php"      class="<?= $currentPage==='blog.php'     ?'active':''?>">Blog</a>
      <a href="<?= $siteRoot ?>pages/contact.php"   class="<?= $currentPage==='contact.php'  ?'active':''?>">Contact</a>
    </div>

    <div class="nav-actions">
      <button class="theme-toggle" aria-label="Toggle theme" title="Switch theme">🌙</button>
      <?php if (isLoggedIn()): ?>
        <a href="<?= $siteRoot ?>dashboard.php" class="btn-nav-login">Dashboard</a>
        <a href="<?= $siteRoot ?>logout.php"    class="btn-nav-cta">Logout</a>
      <?php else: ?>
        <a href="<?= $siteRoot ?>login.php"          class="btn-nav-login">Login</a>
        <a href="<?= $siteRoot ?>pages/contact.php"  class="btn-nav-cta">Get Quote</a>
      <?php endif; ?>
    </div>

    <button class="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- Mobile Nav -->
<div class="mobile-nav">
  <a href="<?= $siteRoot ?>index.php">Home</a>
  <a href="<?= $siteRoot ?>pages/about.php">About</a>
  <a href="<?= $siteRoot ?>pages/services.php">Services</a>
  <a href="<?= $siteRoot ?>pages/portfolio.php">Portfolio</a>
  <a href="<?= $siteRoot ?>pages/blog.php">Blog</a>
  <a href="<?= $siteRoot ?>pages/contact.php">Contact</a>
  <div class="mobile-actions">
    <?php if (isLoggedIn()): ?>
      <a href="<?= $siteRoot ?>dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
      <a href="<?= $siteRoot ?>logout.php"    class="btn btn-primary btn-sm">Logout</a>
    <?php else: ?>
      <a href="<?= $siteRoot ?>login.php"    class="btn btn-secondary btn-sm">Login</a>
      <a href="<?= $siteRoot ?>signup.php"   class="btn btn-primary btn-sm">Sign Up</a>
    <?php endif; ?>
  </div>
</div>
