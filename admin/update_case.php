<?php
include "../db.php";
include "activity_logger.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cases.php");
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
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
    header("Location: edit_case.php?id=" . $id);
    exit;
}

$today = date('Y-m-d');
$nextHearingTs = strtotime($next_hearing);
if ($nextHearingTs === false || $next_hearing < $today || date('w', $nextHearingTs) == 0) {
    header("Location: edit_case.php?id=" . $id . "&error=invalid_date");
    exit;
}

$sql = "UPDATE cases
        SET case_number='$case_number',
            client_name='$client_name',
            client_email='$client_email',
            case_title='$case_title',
            court_name='$court_name',
            next_hearing='$next_hearing',
            status='$status'
        WHERE id=$id";

mysqli_query($conn, $sql);
if (mysqli_affected_rows($conn) >= 0) {
    logActivity($conn, 'Cases', 'Case updated: ' . $case_number, 'Updated');
}

header("Location: cases.php");
exit;
?>
