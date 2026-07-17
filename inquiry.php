<?php
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/mail_helper.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$mobile  = trim($_POST['mobile'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $mobile === '' || $message === '') {
    header('Location: index.php?error=missing_fields');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?error=invalid_email');
    exit;
}

// Ensure inquiries table exists
$createTableSql = "CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    document_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $createTableSql);

// Insert inquiry into database
$stmt = $conn->prepare("INSERT INTO inquiries (name, email, mobile, message, document_path) VALUES (?, ?, ?, ?, ?)");
if ($stmt) {
    $emptyPath = '';
    $stmt->bind_param("sssss", $name, $email, $mobile, $message, $emptyPath);
    $stmt->execute();
    $stmt->close();
}

// Log to admin activity log
logActivity($conn, 'Consultation', 'Get consultation submitted', 'Success');

$fromEmail = app_mail_default_from();
$adminEmail = 'webdeveloperhina@gmail.com';

$adminSubject = 'New Appointment Enquiry';
$adminBody = "
NEW APPOINTMENT DETAILS
-----------------------
Name: $name
Email: $email
Mobile: +91$mobile

Message:
$message
";
$adminHeaders  = "From: Advocate Website <{$fromEmail}>\r\n";
$adminHeaders .= "Reply-To: $email\r\n";
$adminHeaders .= "Cc: $email\r\n";
$adminHeaders .= "Bcc: heerv16@gmail.com\r\n";
$adminHeaders .= "Content-Type: text/plain; charset=UTF-8";

$userSubject = 'Thank you for contacting Advocate Office';
$userBody = "
Hello $name,

Thank you for contacting our Advocate Office.
We have received your appointment enquiry.

Our team will contact you shortly.

Regards,
Advocate Office
";
$userHeaders  = "From: Advocate Office <{$fromEmail}>\r\n";
$userHeaders .= "Reply-To: {$fromEmail}\r\n";
$userHeaders .= "Content-Type: text/plain; charset=UTF-8";

$adminSent = mail($adminEmail, $adminSubject, $adminBody, $adminHeaders, "-f{$fromEmail}");
$userSent = mail($email, $userSubject, $userBody, $userHeaders, "-f{$fromEmail}");

if (!$adminSent || !$userSent) {
    app_mail_log_failure(
        'inquiry.php',
        'mail failed user=' . (int)$userSent . ' admin=' . (int)$adminSent . ' from=' . $fromEmail
    );
}

header('Location: thank-you.php');
exit;
?>
