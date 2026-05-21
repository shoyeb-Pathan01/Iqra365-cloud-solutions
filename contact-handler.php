<?php
// ============================================================
// contact-handler.php — Contact Form Handler
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// CSRF
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Security validation failed. Please refresh and try again.']);
    exit;
}

// Sanitize inputs
$name    = sanitize($_POST['name'] ?? '');
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone   = sanitize($_POST['phone'] ?? '');
$company = sanitize($_POST['company'] ?? '');
$service = sanitize($_POST['service'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validate
$errors = [];
if (empty($name) || strlen($name) < 2)     $errors[] = 'Please enter your full name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (empty($message) || strlen($message) < 10) $errors[] = 'Please enter a message (at least 10 characters).';

if ($errors) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$userId = isLoggedIn() ? (int)$_SESSION['user_id'] : null;

try {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO contact_messages (user_id, name, email, phone, service, message)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $name, $email, $phone, $service, $message]);
    echo json_encode(['success' => true, 'message' => '✅ Thank you! We\'ve received your message and will get back to you within 4 business hours.']);
} catch (Exception $e) {
    error_log('Contact form error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Something went wrong on our end. Please email us directly at info@iqra365.com']);
}
