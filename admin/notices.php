<?php
include "../db.php";
include "activity_logger.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    audience VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_notice') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
    $audience = trim($_POST['audience'] ?? 'All Clients');
    $content = mysqli_real_escape_string($conn, trim($_POST['content'] ?? ''));

    if (!in_array($audience, ['All Clients', 'Case-wise Client', 'Internal Team'], true)) {
        $audience = 'All Clients';
    }

    if ($title !== '' && $content !== '') {
        $audienceEsc = mysqli_real_escape_string($conn, $audience);
        mysqli_query($conn, "INSERT INTO notices (title, audience, content, created_at) VALUES ('$title', '$audienceEsc', '$content', NOW())");
        if (mysqli_affected_rows($conn) > 0) {
            logActivity($conn, 'Notices', 'Notice created: ' . $title, 'Success');
        }
    }
    header("Location: notices.php");
    exit;
}

$noticesQ = mysqli_query($conn, "SELECT id, title, audience, created_at FROM notices ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Notices</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f4f6f9;}
        .content{margin:24px;background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 10px 30px rgba(15,23,42,.08);}
        .grid{display:grid;grid-template-columns:1.2fr 1fr;gap:14px;}
        .panel{border:1px solid #e2e8f0;border-radius:10px;padding:14px;}
        .panel h3{margin:0 0 10px;}
        input,textarea,select{width:100%;border:1px solid #cbd5e1;border-radius:8px;padding:9px;}
        textarea{min-height:120px;resize:vertical;}
        .btnx{margin-top:10px;border:0;border-radius:8px;padding:10px 14px;background:#2563eb;color:#fff;font-weight:700;}
        ul{padding-left:18px;margin:0;}
        li{margin-bottom:8px;}
        .meta{color:#64748b;font-size:12px;}
        @media (max-width:992px){.grid{grid-template-columns:1fr}.content{margin:12px;}}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">
<div class="content">
    <h2>Notice Center</h2>
    <div class="grid">
        <div class="panel">
            <h3>Create Notice</h3>
            <form method="post" action="">
                <input type="hidden" name="action" value="save_notice">
                <label>Notice Title</label>
                <input type="text" name="title" placeholder="Court hearing reminder" required>
                <label style="margin-top:8px;">Audience</label>
                <select name="audience" required>
                    <option value="All Clients">All Clients</option>
                    <option value="Case-wise Client">Case-wise Client</option>
                    <option value="Internal Team">Internal Team</option>
                </select>
                <label style="margin-top:8px;">Notice Content</label>
                <textarea name="content" placeholder="Write formal notice here..." required></textarea>
                <button class="btnx" type="submit">Save Notice</button>
            </form>
        </div>
        <div class="panel">
            <h3>Recent Notices</h3>
            <ul>
                <?php if ($noticesQ && mysqli_num_rows($noticesQ) > 0) { ?>
                    <?php while ($n = mysqli_fetch_assoc($noticesQ)) { ?>
                        <li>
                            <strong><?= htmlspecialchars($n['title']); ?></strong>
                            <div class="meta"><?= htmlspecialchars($n['audience']); ?> | <?= htmlspecialchars($n['created_at']); ?></div>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li>No notices found.</li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
