<?php
include '../db.php';
include 'activity_logger.php';

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id <= 0) {
        header("Location: blogs.php");
        exit;
    }

    // image delete (optional but best)
    $q = mysqli_query($conn,"SELECT image FROM blog_posts WHERE id=$id");
    $row = mysqli_fetch_assoc($q);
    $titleRes = mysqli_query($conn,"SELECT title FROM blog_posts WHERE id=$id LIMIT 1");
    $blogTitle = '';
    if ($titleRes && $t = mysqli_fetch_assoc($titleRes)) {
        $blogTitle = $t['title'];
    }

    if(($row['image'] ?? '') != "" && file_exists("uploads/".$row['image'])) {
        unlink("uploads/".$row['image']);
    }

    mysqli_query($conn,"DELETE FROM blog_posts WHERE id=$id");
    if (mysqli_affected_rows($conn) > 0) {
        logActivity($conn, 'Blogs', 'Blog deleted: ' . ($blogTitle !== '' ? $blogTitle : ('ID ' . $id)), 'Deleted');
    }

    header("Location: blogs.php");
    exit;
}
?>
