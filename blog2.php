<?php
include "db.php";  
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8">
    <title>Blog - Advocate</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/off-canvas.css">
    <link rel="stylesheet" href="fonts/linea-fonts.css">
    <link rel="stylesheet" href="fonts/flaticon.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/rsmenu-main.css">
    <link rel="stylesheet" href="css/rsmenu-transitions.css">
    <link rel="stylesheet" href="css/rs-spacing.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">

    <!-- ===== PREMIUM ADVOCATE BLOG CSS ===== -->
    <style>

    .blog-section {
        background: #f8f9fa;
    }

    .blog-card {
        background: #ffffff;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.4s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        position: relative;
    }

    .blog-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .blog-img {
    width: 100%;
    height: 220px;          /* Fix height */
    object-fit: contain;    /* Image crop  */
    border-radius: 8px;
    background-color: #f5f5f5; /* Empty space me light bg */
}
    .blog-card:hover img {
        transform: scale(1.05);
    }

    .blog-card-body {
        padding: 25px;
    }

    .blog-card-body h4 {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 12px;
        color: #111;
    }

    .blog-card-body p {
        font-size: 15px;
        line-height: 1.6;
        color: #666;
        margin-bottom: 20px;
    }

    .read-more-btn {
        display: inline-block;
        padding: 8px 18px;
        background: #c29d59;   /* Premium Gold */
        color: #fff !important;
        font-size: 14px;
        font-weight: 500;
        border-radius: 4px;
        transition: 0.3s;
        text-decoration: none;
    }

    .read-more-btn:hover {
        background: #111;
        color: #fff !important;
    }

    @media(max-width:768px) {
        .col-lg-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    </style>
</head>

<body>

<?php include "header.php"; ?>

<!-- Breadcrumb Section -->
<div class="rs-breadcrumbs innerbg10 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="breadcrumbs-inner text-center">
            <h1 class="breadcrumbs-title white-color">Our Blog</h1>
            <ul class="breadcrumbs-meta">
                <li><a href="index.php">Home</a></li>
                <li>Blog</li>
            </ul>
        </div>
    </div>
</div>

<?php
$query = "SELECT * FROM blog_posts ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!-- ===== BLOG SECTION ===== -->
<div class="container blog-section pt-100 pb-100">
    <div class="row">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

              <div class="col-lg-6 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="blog-card">
<img src="admin/uploads/<?php echo $row['image']; ?>">
                    <div class="blog-card-body">
                        <h4><?php echo $row['title']; ?></h4>

                        <p>
                            <?php echo substr(strip_tags($row['content']),0,200); ?>...
                        </p>

                        <a href="blog-details.php?id=<?php echo $row['id']; ?>" class="read-more-btn">
                            Read More →
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "footer.php"; ?>

<!-- JS Files -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/rsmenu-main.js"></script>
<script src="js/wow.min.js"></script>
<script>
  if (typeof WOW === 'function') { new WOW().init(); }
</script>
<script src="js/main.js"></script>

</body>
</html>
