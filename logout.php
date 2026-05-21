<?php
// ============================================================
// logout.php
// ============================================================
require_once __DIR__ . '/includes/auth.php';
session_destroy();
session_start();
redirectWithMessage('/iqra365/login.php', 'info', 'You have been signed out successfully.');
