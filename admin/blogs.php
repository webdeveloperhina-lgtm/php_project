<?php
include '../db.php';
// include 'sidebar.php';

// Fetch all blogs
$q = mysqli_query($conn, "SELECT * FROM blog_posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>All Blogs</title>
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

<div class="content">
<div class="content-header">
    <h2>All Blogs</h2>
    <a href="add_blog.php" class="add-blog-btn"><span class="plus">+</span> Add Blog</a>
</div>

<!-- Blogs Table -->
<table class="blogs-table">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Title</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><img src="uploads/<?= $row['image'] ?>" class="blog-img" onerror="this.style.display='none';"></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['created_at'] ?></td>
    <td>
        <a href="view_blog.php?id=<?= $row['id'] ?>" class="view">View</a>
        <a href="edit_blog.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
        <a href="delete-blog.php?id=<?= $row['id'] ?>" class="del" onclick="return confirm('Delete this blog?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
</div>

<!-- ================== PREMIUM CSS START ================== -->
<style>
.content {
    padding: 24px;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    margin: 18px 24px 24px;
}

.content-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}

/* Heading */
.content h2 {
    font-size: 28px;
    color: #0d1b2a;
    margin: 0;
    display: inline-block;
    padding-bottom: 0;
}

/* Add Blog Button */
.add-blog-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #1f2f5f 0%, #0f1b3d 100%);
    color: #fff;
    padding: 10px 16px;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 0.3px;
    box-shadow: 0 8px 18px rgba(13, 110, 253, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.25);
    transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.25s ease;
}

.add-blog-btn .plus {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.22);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    line-height: 1;
}

.add-blog-btn:hover {
    transform: translateY(-2px);
    filter: brightness(1.03);
    box-shadow: 0 12px 22px rgba(15, 27, 61, 0.35);
}

/* Table */
.blogs-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    table-layout: fixed;
}

/* Table Header */
.blogs-table th {
    background: #0f172a;
    color: #fff;
    padding: 12px 14px;
    text-align: left;
    font-weight: 700;
    letter-spacing: 0.5px;
    font-size: 16px;
}

/* Table Cells */
.blogs-table td {
    padding: 10px 14px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
    font-size: 14px;
    color: #333;
    vertical-align: middle;
    word-wrap: break-word;
}

.blogs-table th:nth-child(1), .blogs-table td:nth-child(1){width:7%;}
.blogs-table th:nth-child(2), .blogs-table td:nth-child(2){width:12%;}
.blogs-table th:nth-child(3), .blogs-table td:nth-child(3){width:41%;}
.blogs-table th:nth-child(4), .blogs-table td:nth-child(4){width:20%;}
.blogs-table th:nth-child(5), .blogs-table td:nth-child(5){width:20%;}

.blogs-table td:last-child{white-space:nowrap;}

/* Table Images */
.blog-img {
    border-radius: 6px;
    transition: transform 0.3s ease;
    width: 56px;
    height: 56px;
    object-fit: cover;
}
.blog-img:hover {
    transform: scale(1.2);
}

/* Action Buttons */
.blogs-table td a {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    margin: 2px;
    transition: all 0.3s ease;
}

.blogs-table td:nth-child(5){
    white-space: nowrap;
}

/* Specific Colors */
.blogs-table td a.view {
    background: #e8edf7;
    color: #1f2f5f;
    border: 1px solid #cfd8ee;
}
.blogs-table td a.view:hover { background: #dfe7f7; }

.blogs-table td a.edit {
    background: #fff4e1;
    color: #8a5a00;
    border: 1px solid #f0d3a2;
}
.blogs-table td a.edit:hover { background: #fdeac8; }

.blogs-table td a.del {
    background: #fdeaea;
    color: #9b1c1c;
    border: 1px solid #f5c0c0;
}
.blogs-table td a.del:hover { background: #fbd5d5; }

/* Responsive */
@media (max-width: 768px) {
    .content {
        margin: 10px 14px 14px;
        padding: 16px;
    }

    .content-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .blogs-table {
        table-layout: auto;
    }

    .blogs-table th, .blogs-table td {
        padding: 10px;
        font-size: 14px;
    }
    .add-blog-btn {
        padding: 10px 14px;
        font-size: 14px;
    }

    .blog-img {
        width: 64px;
        height: 64px;
    }
}
</style>
<!-- ================== PREMIUM CSS END ================== -->

</div>
</div>
</div>


<?php include 'footer.php'; ?>

</body>
</html>

