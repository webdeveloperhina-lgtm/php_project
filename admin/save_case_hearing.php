<?php
include "../db.php";
include "case_module_bootstrap.php";
ensureCaseModuleTables($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cases.php");
    exit;
}

$case_id = isset($_POST['case_id']) ? (int) $_POST['case_id'] : 0;
$hearing_date = mysqli_real_escape_string($conn, trim($_POST['hearing_date'] ?? ''));
$remarks = mysqli_real_escape_string($conn, trim($_POST['remarks'] ?? ''));
$next_date = mysqli_real_escape_string($conn, trim($_POST['next_date'] ?? ''));

if ($case_id <= 0 || $hearing_date === '') {
    header("Location: view_case.php?id=" . $case_id);
    exit;
}

$today = date('Y-m-d');
$hearingTs = strtotime($hearing_date);
if ($hearingTs === false || $hearing_date < $today || date('w', $hearingTs) == 0) {
    header("Location: view_case.php?id=" . $case_id . "&error=invalid_hearing_date");
    exit;
}

if ($next_date !== '') {
    $nextTs = strtotime($next_date);
    if ($nextTs === false || $next_date < $today || date('w', $nextTs) == 0) {
        header("Location: view_case.php?id=" . $case_id . "&error=invalid_next_date");
        exit;
    }
}

$nextDateValue = $next_date !== '' ? "'$next_date'" : "NULL";

$sql = "INSERT INTO case_hearings (case_id, hearing_date, remarks, next_date)
        VALUES ($case_id, '$hearing_date', '$remarks', $nextDateValue)";
mysqli_query($conn, $sql);

if ($next_date !== '') {
    mysqli_query($conn, "UPDATE cases SET next_hearing='$next_date' WHERE id=$case_id");
}

header("Location: view_case.php?id=" . $case_id);
exit;
?>
