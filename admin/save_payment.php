<?php
include "../db.php";
include "payment_module_bootstrap.php";
include "activity_logger.php";
ensurePaymentsTable($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: payments.php");
    exit;
}

$payment_id   = mysqli_real_escape_string($conn, trim($_POST['payment_id'] ?? ''));
$case_number  = mysqli_real_escape_string($conn, trim($_POST['case_number'] ?? ''));
$client_name  = mysqli_real_escape_string($conn, trim($_POST['client_name'] ?? ''));
$payment_date = mysqli_real_escape_string($conn, trim($_POST['payment_date'] ?? ''));
$amount       = (float) ($_POST['amount'] ?? 0);
$paid_amount  = (float) ($_POST['paid_amount'] ?? 0);
$method       = mysqli_real_escape_string($conn, trim($_POST['method'] ?? 'Cash'));
$notes        = mysqli_real_escape_string($conn, trim($_POST['notes'] ?? ''));

if ($payment_id === '' || $case_number === '' || $client_name === '' || $payment_date === '') {
    header("Location: add_payment.php");
    exit;
}

if ($amount < 0) {
    $amount = 0;
}
if ($paid_amount < 0) {
    $paid_amount = 0;
}
if ($paid_amount > $amount) {
    $paid_amount = $amount;
}

$today = date('Y-m-d');
$dateTs = strtotime($payment_date);
if ($dateTs === false || $payment_date < $today || date('w', $dateTs) == 0) {
    header("Location: add_payment.php?error=invalid_date");
    exit;
}

$due_amount = max($amount - $paid_amount, 0);
$status = 'Pending';
if ($paid_amount >= $amount && $amount > 0) {
    $status = 'Paid';
} elseif ($paid_amount > 0 && $paid_amount < $amount) {
    $status = 'Partial';
}

$exists = mysqli_query($conn, "SELECT id FROM payments WHERE payment_id='$payment_id' LIMIT 1");
if ($exists && mysqli_num_rows($exists) > 0) {
    header("Location: add_payment.php?error=duplicate_payment_id");
    exit;
}

$sql = "INSERT INTO payments (payment_id, case_number, client_name, amount, paid_amount, due_amount, payment_date, method, status, notes, created_at)
        VALUES ('$payment_id', '$case_number', '$client_name', '$amount', '$paid_amount', '$due_amount', '$payment_date', '$method', '$status', '$notes', NOW())";

mysqli_query($conn, $sql);
if (mysqli_affected_rows($conn) > 0) {
    logActivity($conn, 'Payments', 'Payment entry created: ' . $payment_id, 'Success');
}

header("Location: payments.php");
exit;
