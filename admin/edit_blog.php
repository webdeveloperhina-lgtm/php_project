<?php
include '../db.php';
include 'activity_logger.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: blogs.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM blog_posts WHERE id=$id"));
        $image = $current['image'] ?? '';

        if (!empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $newImage = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newImage)) {
                if ($image !== '' && file_exists($uploadDir . $image)) {
                    @unlink($uploadDir . $image);
                }
                $image = $newImage;
            }
        }

        $titleEsc = mysqli_real_escape_string($conn, $title);
        $contentEsc = mysqli_real_escape_string($conn, $content);
        $imageEsc = mysqli_real_escape_string($conn, $image);

        $ok = mysqli_query(
            $conn,
            "UPDATE blog_posts SET title='$titleEsc', content='$contentEsc', image='$imageEsc' WHERE id=$id"
        );
        if ($ok) {
            logActivity($conn, 'Blogs', 'Blog updated: ' . $title, 'Updated');
            header('Location: blogs.php');
            exit;
        }
        $error = 'Failed to update blog.';
    }
}

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM blog_posts WHERE id=$id"));
if (!$row) {
    header('Location: blogs.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Blog</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <style>
        .content {
            max-width: 820px;
            margin: 24px auto;
            padding: 24px;
            background: #fff;
            border-radius: 14px;
            border: 1px solid #d9e1ef;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
        }
        .form-control {
            width: 100%;
            border: 1px solid #cfd8e6;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 14px;
        }
        textarea.form-control {
            min-height: 180px;
            resize: vertical;
        }
        .btn-save, .btn-cancel {
            display: inline-block;
            text-decoration: none;
            border: 0;
            padding: 10px 14px;
            border-radius: 8px;
            font-weight: 700;
            margin-right: 8px;
        }
        .btn-save { background: #0d6efd; color: #fff; }
        .btn-cancel { background: #e9edf5; color: #0f172a; }
        .blog-img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #d4dbe8;
            margin-bottom: 12px;
        }
        .err {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 12px;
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
    <h2>Edit Blog</h2>

    <?php if ($error !== '') { ?>
        <div class="err"><?= htmlspecialchars($error); ?></div>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
        <input class="form-control" type="text" name="title" value="<?= htmlspecialchars($row['title'] ?? ''); ?>" required>
        <textarea class="form-control" name="content" required><?= htmlspecialchars($row['content'] ?? ''); ?></textarea>

        <?php if (!empty($row['image'])) { ?>
            <img class="blog-img" src="uploads/<?= htmlspecialchars($row['image']); ?>" alt="Current image" onerror="this.style.display='none';">
        <?php } ?>
        <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">

        <button class="btn-save" type="submit">Update Blog</button>
        <a class="btn-cancel" href="blogs.php">Cancel</a>
    </form>
</div>
</div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
