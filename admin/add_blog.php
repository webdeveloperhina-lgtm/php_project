<?php
include '../db.php';
include 'activity_logger.php';

if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $uploadDir = __DIR__ . "/uploads/";
    if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $image = null;
    if(!empty($_FILES['image']['name'])) {
        $image = time().'_'.str_replace(" ","_",$_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$image);
    }

    mysqli_query($conn,"INSERT INTO blog_posts (title, content, image, created_at) VALUES ('$title','$content','$image', NOW())");
    if (mysqli_affected_rows($conn) > 0) {
        logActivity($conn, 'Blogs', 'New blog added: ' . $title, 'Success');
    }
    header("Location: blogs.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Blog</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
</head>
<body>

<?php include 'header.php'; ?>
<div class="sb2">
<div class="row">
<?php include 'sidebar.php'; ?>
<div class="sb2-2">

<div class="content add-blog-container">
    <h2>Add Blog</h2>
    <form method="post" enctype="multipart/form-data" class="add-blog-form">
        <input type="text" name="title" placeholder="Blog Title" required>
        <textarea name="content" placeholder="Blog Content" rows="6" required></textarea>
        <input type="file" name="image" required>
        <button type="submit" name="submit">Add Blog</button>
    </form>
</div>

<!-- ================== CSS START ================== -->
<style>
/* Container */
.add-blog-container {
    max-width: 700px;
    margin: 40px auto;
    padding: 25px 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    font-family: 'Arial', sans-serif;
}

/* Heading */
.add-blog-container h2 {
    font-size: 1.8rem;
    color: #0d1b2a;
    margin-bottom: 25px;
    border-bottom: 2px solid #0d6efd;
    display: inline-block;
    padding-bottom: 5px;
}

/* Form */
.add-blog-form input[type="text"],
.add-blog-form textarea,
.add-blog-form input[type="file"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    transition: all 0.3s ease;
}
.add-blog-form input[type="text"]:focus,
.add-blog-form textarea:focus,
.add-blog-form input[type="file"]:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 6px rgba(13,110,253,0.3);
    outline: none;
}

/* Textarea */
.add-blog-form textarea {
    resize: vertical;
    min-height: 120px;
}

/* Submit Button */
.add-blog-form button {
    padding: 12px 25px;
    background: #0d6efd;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}
.add-blog-form button:hover {
    background: #0b5ed7;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width:768px) {
    .add-blog-container {
        padding: 20px;
        margin: 20px;
    }
    .add-blog-form button {
        width: 100%;
    }
}
</style>
<!-- ================== CSS END ================== -->

</div>
</div>
</div>


<?php include 'footer.php'; ?>

</body>
</html>

