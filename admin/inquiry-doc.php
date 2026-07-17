<?php
include "../db.php";

$id = (int)($_GET['id'] ?? 0);
$docPath = '';
$name = '';

if ($id > 0) {
    $stmt = $conn->prepare("SELECT name, document_path FROM inquiries WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($name, $docPath);
        $stmt->fetch();
        $stmt->close();
    }
}

$docPath = trim((string)$docPath);
$baseDir = realpath(__DIR__ . '/../uploads/inquiries');
$filePath = $docPath !== '' ? realpath(__DIR__ . '/../' . $docPath) : false;
$isSafe = $filePath && $baseDir && strpos($filePath, $baseDir) === 0 && is_file($filePath);

$ext = $isSafe ? strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) : '';
$isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
$isPdf = $ext === 'pdf';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Inquiry Document</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body{margin:0;background:#eef1f6;color:#111827;font-size:18px;}
        .wrap{max-width:1100px;margin:24px auto;padding:0 16px;}
        .topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
        .back-link{
            text-decoration:none;
            color:#1d4ed8;
            font-weight:600;
        }
        .card{
            background:#fff;border:1px solid #d6dbe5;border-radius:16px;
            box-shadow:0 18px 40px rgba(17,24,39,0.08);overflow:hidden;
        }
        .doc-title{padding:14px 16px;border-bottom:1px solid #e5e7eb;font-weight:600;}
        .doc-frame{width:100%;height:80vh;border:0;}
        .doc-img{max-width:100%;height:auto;display:block;margin:0 auto;padding:16px;}
        .empty{padding:24px;text-align:center;color:#6b7280;}
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <a class="back-link" href="inquiries.php">&larr; Back to Inquiries</a>
        <span><?= htmlspecialchars($name ?: 'Inquiry'); ?></span>
    </div>

    <div class="card">
        <div class="doc-title">Document</div>
        <?php if ($isSafe && $isPdf) { ?>
            <iframe class="doc-frame" src="<?= htmlspecialchars('../' . $docPath); ?>"></iframe>
        <?php } elseif ($isSafe && $isImage) { ?>
            <img class="doc-img" src="<?= htmlspecialchars('../' . $docPath); ?>" alt="Document">
        <?php } else { ?>
            <div class="empty">Document not found.</div>
        <?php } ?>
    </div>
</div>
</body>
</html>
