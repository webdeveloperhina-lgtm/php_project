<?php
include "../db.php";
include "payment_module_bootstrap.php";
include "activity_logger.php";
ensurePaymentsTable($conn);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    $info = mysqli_query($conn, "SELECT payment_id FROM payments WHERE id = $id LIMIT 1");
    $paymentId = '';
    if ($info && $row = mysqli_fetch_assoc($info)) {
        $paymentId = $row['payment_id'];
    }
    mysqli_query($conn, "DELETE FROM payments WHERE id = $id");
    if (mysqli_affected_rows($conn) > 0) {
        logActivity($conn, 'Payments', 'Payment deleted: ' . ($paymentId !== '' ? $paymentId : ('ID ' . $id)), 'Deleted');
    }
}

header("Location: payments.php");
exit;
