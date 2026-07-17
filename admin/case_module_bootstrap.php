<?php
function ensureCaseModuleTables($conn)
{
    $hearingSql = "CREATE TABLE IF NOT EXISTS case_hearings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        case_id INT NOT NULL,
        hearing_date DATE NOT NULL,
        remarks TEXT,
        next_date DATE NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (case_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $documentSql = "CREATE TABLE IF NOT EXISTS case_documents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        case_id INT NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        file_path VARCHAR(255) NOT NULL,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (case_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    mysqli_query($conn, $hearingSql);
    mysqli_query($conn, $documentSql);
}
?>
