<?php
include "../db.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS app_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function getSettingValue($conn, $key, $default = '')
{
    $keyEsc = mysqli_real_escape_string($conn, $key);
    $q = mysqli_query($conn, "SELECT setting_value FROM app_settings WHERE setting_key='$keyEsc' LIMIT 1");
    if ($q && $row = mysqli_fetch_assoc($q)) {
        return (string)$row['setting_value'];
    }
    return $default;
}

function saveSettingValue($conn, $key, $value)
{
    $keyEsc = mysqli_real_escape_string($conn, $key);
    $valEsc = mysqli_real_escape_string($conn, $value);
    mysqli_query(
        $conn,
        "INSERT INTO app_settings (setting_key, setting_value)
         VALUES ('$keyEsc', '$valEsc')
         ON DUPLICATE KEY UPDATE setting_value='$valEsc'"
    );
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    saveSettingValue($conn, 'firm_name', trim($_POST['firm_name'] ?? ''));
    saveSettingValue($conn, 'support_email', trim($_POST['support_email'] ?? ''));
    saveSettingValue($conn, 'contact_number', trim($_POST['contact_number'] ?? ''));
    saveSettingValue($conn, 'date_format', trim($_POST['date_format'] ?? 'YYYY-MM-DD'));
    saveSettingValue($conn, 'default_currency', trim($_POST['default_currency'] ?? 'INR (Rs.)'));
    saveSettingValue($conn, 'timezone', trim($_POST['timezone'] ?? 'Asia/Kolkata'));
    $success = 'Settings saved successfully.';
}

$firmName = getSettingValue($conn, 'firm_name', 'Dhaval Patel Associates');
$supportEmail = getSettingValue($conn, 'support_email', 'support@example.com');
$contactNumber = getSettingValue($conn, 'contact_number', '+91 98250 64643');
$dateFormat = getSettingValue($conn, 'date_format', 'YYYY-MM-DD');
$defaultCurrency = getSettingValue($conn, 'default_currency', 'INR (Rs.)');
$timezone = getSettingValue($conn, 'timezone', 'Asia/Kolkata');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Settings</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f4f6f9;}
        .content{margin:24px;background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 10px 30px rgba(15,23,42,.08);}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
        .box{border:1px solid #e2e8f0;border-radius:10px;padding:14px;}
        .box h3{margin:0 0 10px;}
        label{display:block;font-size:13px;font-weight:700;margin-bottom:4px;color:#334155;}
        input,select{width:100%;border:1px solid #cbd5e1;border-radius:8px;padding:9px;margin-bottom:8px;}
        .btnx{border:0;background:#2563eb;color:#fff;padding:10px 14px;border-radius:8px;font-weight:700;}
        .success{margin:10px 0 0;color:#15803d;font-weight:700;}
        @media (max-width:992px){.content{margin:12px}.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="content">
    <h2>Settings</h2>
    <form method="post" action="">
    <div class="grid">
        <div class="box">
            <h3>Firm Profile</h3>
            <label>Firm Name</label>
            <input type="text" name="firm_name" value="<?= htmlspecialchars($firmName); ?>" required>
            <label>Support Email</label>
            <input type="email" name="support_email" value="<?= htmlspecialchars($supportEmail); ?>" required>
            <label>Contact Number</label>
            <input type="text" name="contact_number" value="<?= htmlspecialchars($contactNumber); ?>" required>
        </div>
        <div class="box">
            <h3>System Preferences</h3>
            <label>Date Format</label>
            <select name="date_format">
                <option value="YYYY-MM-DD" <?= $dateFormat === 'YYYY-MM-DD' ? 'selected' : ''; ?>>YYYY-MM-DD</option>
                <option value="DD-MM-YYYY" <?= $dateFormat === 'DD-MM-YYYY' ? 'selected' : ''; ?>>DD-MM-YYYY</option>
            </select>
            <label>Default Currency</label>
            <select name="default_currency">
                <option value="INR (Rs.)" <?= $defaultCurrency === 'INR (Rs.)' ? 'selected' : ''; ?>>INR (Rs.)</option>
                <option value="USD ($)" <?= $defaultCurrency === 'USD ($)' ? 'selected' : ''; ?>>USD ($)</option>
            </select>
            <label>Timezone</label>
            <select name="timezone">
                <option value="Asia/Kolkata" <?= $timezone === 'Asia/Kolkata' ? 'selected' : ''; ?>>Asia/Kolkata</option>
                <option value="UTC" <?= $timezone === 'UTC' ? 'selected' : ''; ?>>UTC</option>
            </select>
        </div>
    </div>
    <p style="margin-top:12px;"><button class="btnx" type="submit">Save Settings</button></p>
    <?php if ($success !== '') { ?>
        <p class="success"><?= htmlspecialchars($success); ?></p>
    <?php } ?>
    </form>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
