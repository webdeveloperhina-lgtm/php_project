<?php
if (!defined('ADMIN_SETTINGS_UTILS')) {
    define('ADMIN_SETTINGS_UTILS', true);

    if (!isset($conn)) {
        require_once __DIR__ . '/../db.php';
    }

    /**
     * Ensure the app_settings table exists for storing simple key-value preferences.
     */
    function ensureAppSettingsTable(mysqli $connection)
    {
        mysqli_query(
            $connection,
            "CREATE TABLE IF NOT EXISTS app_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                setting_value TEXT NULL,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    /**
     * Fetch a setting value or return the default.
     */
    function getSettingValue(mysqli $connection, string $key, string $default = '')
    {
        ensureAppSettingsTable($connection);
        $keyEsc = mysqli_real_escape_string($connection, $key);
        $result = mysqli_query($connection, "SELECT setting_value FROM app_settings WHERE setting_key='$keyEsc' LIMIT 1");
        if ($result && $row = mysqli_fetch_assoc($result)) {
            return (string)$row['setting_value'];
        }
        return $default;
    }

    /**
     * Save or update a setting entry.
     */
    function saveSettingValue(mysqli $connection, string $key, string $value)
    {
        ensureAppSettingsTable($connection);
        $keyEsc = mysqli_real_escape_string($connection, $key);
        $valEsc = mysqli_real_escape_string($connection, $value);
        mysqli_query(
            $connection,
            "INSERT INTO app_settings (setting_key, setting_value)
             VALUES ('$keyEsc', '$valEsc')
             ON DUPLICATE KEY UPDATE setting_value='$valEsc'"
        );
    }

    /**
     * Ensure a password hash exists and return it.
     */
    function getAdminPasswordHash(mysqli $connection): string
    {
        $hash = getSettingValue($connection, 'admin_password_hash');
        if ($hash === '') {
            $defaultHash = password_hash('12345', PASSWORD_DEFAULT);
            saveSettingValue($connection, 'admin_password_hash', $defaultHash);
            return $defaultHash;
        }
        return $hash;
    }

    /**
     * Replace stored admin password hash.
     */
    function updateAdminPasswordHash(mysqli $connection, string $newHash): void
    {
        saveSettingValue($connection, 'admin_password_hash', $newHash);
    }
}
