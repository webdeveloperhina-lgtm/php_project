<?php
function ensureActivityLogsTable($conn)
{
    $sql = "CREATE TABLE IF NOT EXISTS activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        module_name VARCHAR(80) NOT NULL,
        action_text VARCHAR(255) NOT NULL,
        status_text VARCHAR(40) NOT NULL DEFAULT 'Success',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $sql);
}

function logActivity($conn, $moduleName, $actionText, $statusText = 'Success')
{
    ensureActivityLogsTable($conn);

    $module = mysqli_real_escape_string($conn, trim((string)$moduleName));
    $action = mysqli_real_escape_string($conn, trim((string)$actionText));
    $status = mysqli_real_escape_string($conn, trim((string)$statusText));

    if ($module === '' || $action === '') {
        return;
    }

    mysqli_query(
        $conn,
        "INSERT INTO activity_logs (module_name, action_text, status_text, created_at)
         VALUES ('$module', '$action', '$status', NOW())"
    );
}

