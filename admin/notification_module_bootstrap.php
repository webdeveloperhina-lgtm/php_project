<?php
function ensureNotificationsTable($conn)
{
    $sql = "CREATE TABLE IF NOT EXISTS admin_notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(30) NOT NULL,
        title VARCHAR(180) NOT NULL,
        message TEXT NULL,
        target_url VARCHAR(255) NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_is_read (is_read),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    mysqli_query($conn, $sql);
}

function createAdminNotification($conn, $type, $title, $message = '', $targetUrl = '')
{
    ensureNotificationsTable($conn);

    $type = (string)$type;
    $title = (string)$title;
    $message = (string)$message;
    $targetUrl = (string)$targetUrl;

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO admin_notifications (type, title, message, target_url, is_read, created_at)
         VALUES (?, ?, ?, ?, 0, NOW())"
    );
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ssss", $type, $title, $message, $targetUrl);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function fetchAdminNotifications($conn, $limit = 8)
{
    ensureNotificationsTable($conn);
    $limit = max(1, (int)$limit);

    $rows = [];
    $sql = "SELECT id, type, title, message, target_url, is_read, created_at
            FROM admin_notifications
            ORDER BY id DESC
            LIMIT " . $limit;
    $q = mysqli_query($conn, $sql);
    if ($q) {
        while ($row = mysqli_fetch_assoc($q)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function countUnreadAdminNotifications($conn)
{
    ensureNotificationsTable($conn);
    $q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admin_notifications WHERE is_read = 0");
    if ($q && ($row = mysqli_fetch_assoc($q))) {
        return (int)$row['total'];
    }
    return 0;
}

function markAdminNotificationRead($conn, $id)
{
    ensureNotificationsTable($conn);
    $id = (int)$id;
    if ($id <= 0) {
        return false;
    }
    return mysqli_query($conn, "UPDATE admin_notifications SET is_read = 1 WHERE id = " . $id) ? true : false;
}

function markAllAdminNotificationsRead($conn)
{
    ensureNotificationsTable($conn);
    return mysqli_query($conn, "UPDATE admin_notifications SET is_read = 1 WHERE is_read = 0") ? true : false;
}
