<?php
include '../db.php';
$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM blog_posts WHERE id='$id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Blog</title>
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

<div class="content view-blog-container">
    <h2><?= htmlspecialchars($row['title']) ?></h2>
    <p class="blog-date">Published on: <?= $row['created_at'] ?></p>
    
    <img src="uploads/<?= $row['image'] ?>" class="blog-image" 
         onerror="this.style.display='none';">
    
    <p class="blog-content"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
    
    <a href="blogs.php" class="back-btn">back to blogs</a>
</div>

<!-- ================== CSS START ================== -->
<style>
.view-blog-container {
    max-width: 750px;
    margin: 40px auto;
    padding: 25px 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    font-family: 'Arial', sans-serif;
}

/* Heading */
.view-blog-container h2 {
    font-size: 1.8rem;
    color: #0d1b2a;
    margin-bottom: 10px;
    border-bottom: 2px solid #0d6efd;
    display: inline-block;
    padding-bottom: 5px;
}

/* Blog Date */
.blog-date {
    font-size: 0.9rem;
    color: #555;
    margin-bottom: 20px;
}

/* Image */
.blog-image {
    width: 100%;
    max-height: 400px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.blog-image:hover {
    transform: scale(1.02);
}

/* Blog Content */
.blog-content {
    font-size: 1rem;
    line-height: 1.6;
    color: #333;
    margin-bottom: 25px;
}

/* Back Button */
.back-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #0d1b2a;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.back-btn:hover {
    background: #0b1622;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width:768px) {
    .view-blog-container {
        padding: 20px;
        margin: 20px;
    }
    .back-btn {
        width: 100%;
        text-align: center;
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

