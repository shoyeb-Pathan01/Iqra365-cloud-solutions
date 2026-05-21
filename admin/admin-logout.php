<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /iqra365/admin/admin-login.php');
exit;
