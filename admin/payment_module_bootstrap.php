<?php
function ensurePaymentsTable($conn)
{
    $sql = "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        payment_id VARCHAR(30) NOT NULL,
        case_number VARCHAR(50) NOT NULL,
        client_name VARCHAR(120) NOT NULL,
        amount DECIMAL(12,2) NOT NULL DEFAULT 0,
        paid_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
        due_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
        payment_date DATE NOT NULL,
        method VARCHAR(30) NOT NULL DEFAULT 'Cash',
        status VARCHAR(20) NOT NULL DEFAULT 'Pending',
        notes TEXT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_payment_id (payment_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    mysqli_query($conn, $sql);
}

