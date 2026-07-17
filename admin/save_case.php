<?php
include "../db.php";
include "activity_logger.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cases.php");
    exit;
}

$case_number  = mysqli_real_escape_string($conn, trim($_POST['case_number'] ?? ''));
$client_name  = mysqli_real_escape_string($conn, trim($_POST['client_name'] ?? ''));
$client_email = mysqli_real_escape_string($conn, trim($_POST['client_email'] ?? ''));
$case_title   = mysqli_real_escape_string($conn, trim($_POST['case_title'] ?? ''));
$court_name   = mysqli_real_escape_string($conn, trim($_POST['court_name'] ?? ''));
$next_hearing = mysqli_real_escape_string($conn, trim($_POST['next_hearing'] ?? ''));
$status       = mysqli_real_escape_string($conn, trim($_POST['status'] ?? 'Running'));

if ($case_number === '' || $client_name === '' || $client_email === '' || $case_title === '' || $court_name === '' || $next_hearing === '') {
    header("Location: add_case.php");
    exit;
}

$today = date('Y-m-d');
$nextHearingTs = strtotime($next_hearing);
if ($nextHearingTs === false || $next_hearing < $today || date('w', $nextHearingTs) == 0) {
    header("Location: add_case.php?error=invalid_date");
    exit;
}

$sql = "INSERT INTO cases (client_name, client_email, case_title, court_name, case_number, next_hearing, status, created_at)
        VALUES ('$client_name', '$client_email', '$case_title', '$court_name', '$case_number', '$next_hearing', '$status', NOW())";

mysqli_query($conn, $sql);
if (mysqli_affected_rows($conn) > 0) {
    logActivity($conn, 'Cases', 'New case added: ' . $case_number, 'Success');
}

header("Location: cases.php");
exit;
?>
