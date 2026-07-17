<?php
include "../db.php";
include "activity_logger.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    $info = mysqli_query($conn, "SELECT case_number FROM cases WHERE id = $id LIMIT 1");
    $caseNumber = '';
    if ($info && $row = mysqli_fetch_assoc($info)) {
        $caseNumber = $row['case_number'];
    }
    mysqli_query($conn, "DELETE FROM cases WHERE id = $id");
    if (mysqli_affected_rows($conn) > 0) {
        logActivity($conn, 'Cases', 'Case deleted: ' . ($caseNumber !== '' ? $caseNumber : ('ID ' . $id)), 'Deleted');
    }
}

header("Location: cases.php");
exit;
?>
