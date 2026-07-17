<?php
session_start();

if (empty($_SESSION['valid']) || $_SESSION['valid'] !== true) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/settings-utils.php';

$displayName = getSettingValue($conn, 'admin_display_name', 'Admin');
$adminAvatar = getSettingValue($conn, 'admin_avatar', '../images/dhaval patel.jpg');
$success = '';
$error = '';
$passwordSuccess = '';
$passwordError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? 'profile';

    if ($formType === 'profile') {
        $newName = trim($_POST['display_name'] ?? '');
        if ($newName === '') {
            $newName = 'Admin';
        }

        saveSettingValue($conn, 'admin_display_name', $newName);
        $_SESSION['admin_username'] = $newName;
        $displayName = $newName;
        $success = 'Profile updated successfully.';

        if (!empty($_FILES['avatar']['name'])) {
            if ($_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExt, true)) {
                    $uploadDir = __DIR__ . '/../uploads';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    foreach (glob($uploadDir . '/admin-avatar.*') as $oldFile) {
                        if (is_file($oldFile)) {
                            @unlink($oldFile);
                        }
                    }

                    $targetName = 'admin-avatar.' . $ext;
                    $targetPath = $uploadDir . '/' . $targetName;

                    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
                        $adminAvatar = '../uploads/' . $targetName;
                        saveSettingValue($conn, 'admin_avatar', $adminAvatar);
                        $success = 'Profile and avatar updated successfully.';
                    } else {
                        $error = 'Unable to save the avatar. Please try again.';
                    }
                } else {
                    $error = 'Please upload a JPG, JPEG, PNG, or WEBP image only.';
                }
            } else {
                $error = 'The avatar upload failed. Please try again.';
            }
        }
    } elseif ($formType === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $storedHash = getAdminPasswordHash($conn);

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $passwordError = 'Fill in all password fields.';
        } elseif (!password_verify($currentPassword, $storedHash)) {
            $passwordError = 'Current password is incorrect.';
        } elseif (strlen($newPassword) < 8) {
            $passwordError = 'New password should be at least 8 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $passwordError = 'New password and confirm password do not match.';
        } else {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            updateAdminPasswordHash($conn, $newHash);
            $passwordSuccess = 'Password updated successfully.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(180deg, #121a2b 0%, #1f2936 90%); color: #0f172a; }
        .sb2-2 { background: transparent !important; }
        .content { background: transparent; box-shadow: none; }
        .profile-wrapper {
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .profile-title {
            font-size: 34px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #234b81;
            text-shadow: 0 8px 18px rgba(15, 23, 42, 0.6);
            display: inline-block;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            margin-top: 8px;
            color: #0ea5e9;
            font-size: 14px;
            text-decoration: none;
            opacity: 0.9;
            transition: opacity 0.2s ease, transform 0.2s ease;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(14, 165, 233, 0.15);
        }
        .back-link i {
            margin-right: 6px;
        }
        .back-link:hover {
            opacity: 1;
            transform: translateY(-1px);
        }
        .profile-card {
            display: flex;
            gap: 32px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }
        .profile-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.35), transparent 60%);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }
        .password-panel {
            margin-top: 28px;
            background: #fff;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .password-panel:hover {
            transform: translateY(-4px);
            box-shadow: 0 40px 70px rgba(15, 23, 42, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        .password-panel h3 {
            margin: 0 0 16px;
            font-size: 18px;
            color: #0f172a;
        }
        .password-panel input[type="password"] {
            width: 100%;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 12px 14px;
            margin-bottom: 14px;
            transition: border-color 0.2s ease;
        }
        @keyframes glow {
            0%, 100% { box-shadow: 0 20px 60px rgba(14, 165, 233, 0.2); }
            50% { box-shadow: 0 20px 60px rgba(14, 165, 233, 0.6); }
        }
        .profile-preview {
            min-width: 160px;
            text-align: center;
        }
        .profile-preview img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid rgba(37, 99, 235, 0.35);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.3);
        }
        .profile-preview strong {
            display: block;
            margin-top: 14px;
            font-size: 22px;
            color: #0f172a;
        }
        .profile-form {
            flex: 1;
        }
        .profile-form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #0f172a;
        }
        .profile-form input[type="text"], .profile-form input[type="file"] {
            width: 100%;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 12px 14px;
            background: #fff;
            margin-bottom: 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .profile-form input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            outline: none;
        }
        .profile-form button {
            border: 0;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #fff;
            padding: 12px 22px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.4);
        }
        .profile-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 35px rgba(59, 130, 246, 0.4);
        }
        .profile-feedback {
            margin-top: 14px;
            font-weight: 600;
        }
        .profile-feedback.success { color: #15803d; }
        .profile-feedback.error { color: #b91c1c; }
        @media (max-width: 768px) {
            .profile-card { flex-direction: column; }
            .profile-preview { margin: 0 auto; }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="content">
    <div class="profile-wrapper">
        <h2 class="profile-title">My Profile</h2>
        <a class="back-link" href="dashboard.php"><i class="fa fa-arrow-left"></i> Back to dashboard</a>
    </div>
    <div class="profile-card">
        <div class="profile-preview">
            <img src="<?= htmlspecialchars($adminAvatar); ?>" alt="Admin avatar">
            <strong><?= htmlspecialchars($displayName); ?></strong>
            <span style="color:#64748b;font-size:13px;">Signed-in administrator</span>
        </div>
        <div class="profile-form">
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="form_type" value="profile">
                <label for="display_name">Display Name</label>
                <input type="text" id="display_name" name="display_name" value="<?= htmlspecialchars($displayName); ?>" required>
                <label for="avatar">Change Profile Picture</label>
                <input type="file" id="avatar" name="avatar" accept="image/*">
                <button type="submit">Save Profile</button>
            </form>
            <?php if ($success !== ''): ?>
                <p class="profile-feedback success"><?= htmlspecialchars($success); ?></p>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <p class="profile-feedback error"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <div id="change-password" class="password-panel">
        <h3>Change password</h3>
        <form method="post" action="">
            <input type="hidden" name="form_type" value="change_password">
            <input type="password" name="current_password" placeholder="Current password" required>
            <input type="password" name="new_password" placeholder="New password (min 8 characters)" minlength="8" required>
            <input type="password" name="confirm_password" placeholder="Confirm new password" required>
            <button type="submit">Update password</button>
        </form>
        <?php if ($passwordSuccess !== ''): ?>
            <p class="profile-feedback success"><?= htmlspecialchars($passwordSuccess); ?></p>
        <?php endif; ?>
        <?php if ($passwordError !== ''): ?>
            <p class="profile-feedback error"><?= htmlspecialchars($passwordError); ?></p>
        <?php endif; ?>
    </div>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
