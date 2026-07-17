<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/send-error.log');
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin/notification_module_bootstrap.php';

if (!isset($conn) || !$conn) {
    error_log('DB connection failed: ' . (function_exists('mysqli_connect_error') ? mysqli_connect_error() : 'unknown'));
    header('Location: contact.php?error=db');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$mobile  = preg_replace('/\D+/', '', $_POST['mobile'] ?? '');
$message = trim($_POST['message'] ?? '');
$uploadedFile = $_FILES['document'] ?? null;

if ($name === '' || $email === '' || $mobile === '' || $message === '') {
    header('Location: contact.php?error=missing_fields');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: contact.php?error=invalid_email');
    exit;
}

if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
    header('Location: contact.php?error=invalid_mobile');
    exit;
}

$attachmentPath = '';
$attachmentName = '';
$savedDocumentPath = '';
$allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];
if ($uploadedFile && ($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if (($uploadedFile['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        error_log('Upload error code: ' . ($uploadedFile['error'] ?? 'unknown'));
        $uploadedFile = null;
    }

    $attachmentName = basename($uploadedFile['name']);
    $attachmentPath = $uploadedFile['tmp_name'];
    $ext = strtolower(pathinfo($attachmentName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt, true)) {
        $uploadedFile = null;
    }

    if ((int)($uploadedFile['size'] ?? 0) > 5 * 1024 * 1024) {
        $uploadedFile = null;
    }

    $uploadDir = __DIR__ . '/uploads/inquiries';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }
    $safeBase = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($attachmentName, PATHINFO_FILENAME));
    $randBytes = '';
    if (function_exists('random_bytes')) {
        $randBytes = bin2hex(random_bytes(4));
    } elseif (function_exists('openssl_random_pseudo_bytes')) {
        $randBytes = bin2hex(openssl_random_pseudo_bytes(4));
    } else {
        $randBytes = (string)mt_rand(100000, 999999);
    }
    $uniqueName = $safeBase . '_' . date('Ymd_His') . '_' . $randBytes . '.' . $ext;
    $savedDocumentPath = 'uploads/inquiries/' . $uniqueName;
    $targetPath = __DIR__ . '/' . $savedDocumentPath;

    if (!move_uploaded_file($attachmentPath, $targetPath)) {
        error_log('move_uploaded_file failed to ' . $targetPath);
        $savedDocumentPath = '';
    }
}

// Insert inquiry into database
$stmt = $conn->prepare("INSERT INTO inquiries (name, email, mobile, message, document_path) VALUES (?, ?, ?, ?, ?)");
if ($stmt) {
    $stmt->bind_param("sssss", $name, $email, $mobile, $message, $savedDocumentPath);
    if (!$stmt->execute()) {
        error_log('DB insert failed: ' . $stmt->error);
        header('Location: contact.php?error=db_insert');
        exit;
    }
    $stmt->close();
} else {
    error_log('DB prepare failed: ' . $conn->error);
    header('Location: contact.php?error=db_prepare');
    exit;
}

createAdminNotification(
    $conn,
    'inquiry',
    'New inquiry from: ' . $name,
    'Mobile: ' . $mobile,
    'inquiries.php'
);

header('Location: thank-you.php');
exit;
?>
