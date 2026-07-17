<?php
include "../db.php";
include "case_module_bootstrap.php";
ensureCaseModuleTables($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cases.php");
    exit;
}

$case_id = isset($_POST['case_id']) ? (int) $_POST['case_id'] : 0;
if ($case_id <= 0) {
    header("Location: cases.php");
    exit;
}

if (!isset($_FILES['document']) || empty($_FILES['document']['name'])) {
    header("Location: view_case.php?id=" . $case_id . "&msg=nodoc");
    exit;
}

$uploadDir = __DIR__ . "/case_docs/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$original = basename($_FILES['document']['name']);
$ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
$allowed = ['pdf', 'jpg', 'jpeg', 'png'];
$maxSize = 5 * 1024 * 1024;

if (!in_array($ext, $allowed, true)) {
    header("Location: view_case.php?id=" . $case_id . "&msg=invalid_type");
    exit;
}

if ((int)($_FILES['document']['size'] ?? 0) > $maxSize) {
    header("Location: view_case.php?id=" . $case_id . "&msg=file_large");
    exit;
}

$safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
$newName = time() . "_" . $safe;
$target = $uploadDir . $newName;

if (move_uploaded_file($_FILES['document']['tmp_name'], $target)) {
    $file_name = mysqli_real_escape_string($conn, $original);
    $file_path = mysqli_real_escape_string($conn, "case_docs/" . $newName);
    mysqli_query($conn, "INSERT INTO case_documents (case_id, file_name, file_path) VALUES ($case_id, '$file_name', '$file_path')");
    header("Location: view_case.php?id=" . $case_id . "&msg=doc_uploaded");
    exit;
}

header("Location: view_case.php?id=" . $case_id . "&msg=upload_fail");
exit;
?>
