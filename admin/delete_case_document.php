<?php
include "../db.php";
include "case_module_bootstrap.php";
ensureCaseModuleTables($conn);

$doc_id = isset($_GET['doc_id']) ? (int) $_GET['doc_id'] : 0;
$case_id = isset($_GET['case_id']) ? (int) $_GET['case_id'] : 0;

if ($doc_id <= 0 || $case_id <= 0) {
    header("Location: cases.php");
    exit;
}

$q = mysqli_query($conn, "SELECT file_path FROM case_documents WHERE id=$doc_id AND case_id=$case_id LIMIT 1");
$row = $q ? mysqli_fetch_assoc($q) : null;

if ($row) {
    $fullPath = __DIR__ . "/" . $row['file_path'];
    if (is_file($fullPath)) {
        unlink($fullPath);
    }
    mysqli_query($conn, "DELETE FROM case_documents WHERE id=$doc_id AND case_id=$case_id");
}

header("Location: view_case.php?id=" . $case_id . "&msg=doc_deleted");
exit;
?>
