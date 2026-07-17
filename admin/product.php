<?php
ob_start();
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");

}
require 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Neo</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="shortcut icon" href="assets/images/favicons/favicon-16x16.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600|Quicksand:300,400,500" rel="stylesheet">
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mob.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/materialize.css" />
    <style>
        select {
            display: none;
        }
    </style>
</head>

<body>
    <!--== MAIN CONTRAINER ==-->
    <?php include './header.php'; ?>

    <!--== BODY CONTNAINER ==-->
    <div class="container-fluid sb2">
        <div class="row">
            <?php include './sidebar.php'; ?>

            <!--== BODY INNER CONTAINER ==-->
            <div class="sb2-2">
                <!--== breadcrumbs ==-->

                <!--== DASHBOARD INFO ==-->
                <div class="sb2-2-2">
                    <ul>
                        <li><a href="dashboard.php"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
                        </li>
                        <li class="active-bre"><a href="#">Products</a>
                        </li>
                    </ul>
                </div>
                <div class="sb2-2-3">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box-inn-sp">
                                <div class="inn-title">
                                    <h4>Products</h4>
                                    <i class="waves-effect waves-light btn-danger btn-lg waves-input-wrapper flo"
                                        style="">

                                        <button type="button" class="btn-danger waves-input-wrap btn btn-primary"
                                            data-toggle="modal" data-target="#exampleModalCenter">
                                            Add Products
                                        </button>
                                    </i>
                                </div>
                                <!-- Modal -->
                                <div class="modal fade bd-example-modal-lg" id="exampleModalCenter" tabindex="-1"
                                    role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLongTitle">Add Product</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="bor">
                                                    <form id="submitForm" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="alert alert-success alert-dismissible text-center"
                                                                    id="success" style="display: none;">
                                                                    Product Add successfully
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="col-md-3">
                                                                    <label for="list-title" class="">Product
                                                                        Name</label>
                                                                </div>
                                                                <div class="col-md-9">
                                                                    <input type="text" name="pname" class="validate">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="col-md-3">
                                                                    <label for="list-title" class="">Product
                                                                        Category</label>
                                                                </div>
                                                                <div class="col-md-9">
                                                                    <?php
                                                                    require 'connection.php';
                                                                    $coquery = "SELECT DISTINCT category FROM category ORDER BY category ASC";
                                                                    // echo $coquery;
                                                                    $coresult = mysqli_query($conn, $coquery);
                                                                    $cocount = mysqli_num_rows($coresult);
                                                                    //print_r($cocount);
                                                                    ?>
                                                                    <select name="category" required="">
                                                                        <?php
                                                                        if ($cocount > 0) {
                                                                            while ($corow = mysqli_fetch_array($coresult)) {
                                                                                echo '<option value="' . $corow['category'] . '">' . $corow['category'] . '</option>';
                                                                            }
                                                                        } else {
                                                                            echo '<option value="">Category not available</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="col-md-3">
                                                                    <label for="list-title" class="">Product Sub
                                                                        Title</label>
                                                                </div>
                                                                <div class="col-md-9">
                                                                    <input type="text" name="ptitle" class="validate">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="file-field">
                                                                    <div class="col-md-3">
                                                                        <label for="list-title" class="">Upload Product
                                                                            Photos</label>
                                                                        <label style="color : red;">(500*500px Photo
                                                                            Size)</label>
                                                                    </div>
                                                                    <div class="file-path-wrapper photo-btn">
                                                                        <span>Upload Product Photos</span>
                                                                        <input type="file" name="pimg[]" multiple="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 pdesc">
                                                                <div class="col-md-12 mt-30">
                                                                    <label for="list-title" class="">Product
                                                                        Description</label>
                                                                </div>
                                                                <div class="col-md-12 mt-30">
                                                                    <textarea name="editor1" id="editor1"
                                                                        class="form-control"></textarea>
                                                                    <input type="hidden" id="c_services"
                                                                        name="c_services" required="" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="input-field col s12">
                                                                <input type="submit"
                                                                    class="btn btn-success waves-button-input fl-right"
                                                                    value="Submit">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-inn">
                                    <div class="table-responsive table-desi">
                                        <table class="table table-hover" id="basicExample">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>photo</th>
                                                    <th>Product Name</th>
                                                    <th>Category</th>
                                                    <th>Action</th>

                                                    <th>Hot Products</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $results_per_page = 5;
                                                if (isset($_GET["page"])) {
                                                    $page = $_GET["page"];
                                                } else {
                                                    $page = 1;
                                                }
                                                ;
                                                $start_from = ($page - 1) * $results_per_page;
                                                $listing_query = "select * from `product` ORDER BY id ASC LIMIT $start_from, " . $results_per_page;
                                                $listing_result = mysqli_query($conn, $listing_query);
                                                $listingcount = mysqli_num_rows($listing_result);
                                                if ($listingcount > 0) {
                                                    while ($listingrow = mysqli_fetch_array($listing_result)) {
                                                        $listingid = $listingrow["id"];
                                                        ?>
                                                        <tr>

                                                            <td><?php echo $listingid; ?></td>
                                                            <?php
                                                            $listing_img_query = "select * from `product_img` WHERE pro_id = $listingid  LIMIT 0,1;";
                                                            $listing_img_result = mysqli_query($conn, $listing_img_query);
                                                            $listing_img_count = mysqli_num_rows($listing_img_result);
                                                            if ($listing_img_count > 0) {
                                                                while ($listing_img_row = mysqli_fetch_array($listing_img_result)) {
                                                                    $listing_img_id = $listing_img_row["id"];
                                                                    $listing_img_img = $listing_img_row["img"];
                                                                    ?>
                                                                    <td class="pro-img"><img
                                                                            src="products/<?php echo $listing_img_img; ?>"
                                                                            class="pro-img1" /></td>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                            <td><?php echo $listingrow["product_name"]; ?></td>
                                                            <td><?php echo $listingrow["category"]; ?></td>
                                                            <td>
                                                                <a
                                                                    href="photo_update.php?photo_id=<?php echo $listingrow["id"]; ?>"><button
                                                                        class="btn btn-success mb-2 btn-xs"
                                                                        data-title="Change Photos"> Upload Photos</button></a>

                                                                <button type="button" data-toggle="modal"
                                                                    data-target="#exampleModal"
                                                                    data-id="<?php echo $listingid ?>" class="btn btn-success">
                                                                    Update
                                                                </button>

                                                                <button type="button" data-id="<?php echo $listingrow['id'] ?>"
                                                                    class="btn btn-danger delete-btn" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Delete data">
                                                                    Delete
                                                                </button>
                                                            </td>
                                                            <td>
                                                                <?php if ($listingrow['hot_product'] == 0) { ?>

                                                                    <button type="button" data-id="<?php echo $listingrow['id'] ?>"
                                                                        class="btn btn-danger mb-2 icon green btn_publish"
                                                                        data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                                        data-bs-original-title="Active">
                                                                        Active
                                                                    </button>
                                                                <?php } else { ?>
                                                                    <button type="button" data-id="<?php echo $listingrow['id'] ?>"
                                                                        class="btn mb-2 icon red btn_unpublish"
                                                                        data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                                        data-bs-original-title="InActive">
                                                                        InActive
                                                                    </button>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td class="text-center">Product Not Available</td>
                                                    </tr>
                                                <?php }
                                                ?>

                                            </tbody>
                                        </table>
                                        <nav aria-label="Page navigation example" style="margin-top: 20px;">
                                            <?php
                                            $sql = "SELECT COUNT(id) AS total FROM `product` ORDER BY id ASC";
                                            $result = $conn->query($sql);
                                            $row = $result->fetch_assoc();
                                            $total_pages = ceil($row["total"] / $results_per_page);
                                            $totalpage = $total_pages;
                                            $adjacents = 3;
                                            $currentpage = (isset($_GET['page']) ? $_GET['page'] : 1);
                                            $firstpage = 1;
                                            $lastpage = $totalpage;
                                            $lpm1 = $lastpage - 1;
                                            $loopcounter = ((($currentpage + 2) <= $lastpage) ? ($currentpage + 2) : $lastpage);
                                            $startCounter = ((($currentpage - 2) >= 3) ? ($currentpage - 2) : 1);
                                            $pagination = "";
                                            $paginationurl = 'product.php';
                                            if ($lastpage > 1) {
                                                if ($totalpage > 1) {
                                                    $pagination .= '<ul class="pagination" id="paginate">';
                                                    $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=1" id="1-page"><span class="fa fa-angle-left"></span></a></li>';
                                                    if ($lastpage < 7 + ($adjacents * 2)) {   //not enough pages to bother breaking it up
                                                        for ($counter = 1; $counter <= $lastpage; $counter++) {
                                                            if ($counter == $page) {
                                                                $pagination .= '<li class="active page-item"><a class="page-link">' . $counter . '</a></li>';
                                                            } else {
                                                                $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $counter . '">' . $counter . '</a></li>';
                                                            }
                                                        }
                                                    } elseif ($lastpage > 5 + ($adjacents * 2)) {    //enough pages to hide some
                                                        //close to beginning; only hide later pages
                                                        if ($page < 1 + ($adjacents * 2)) {
                                                            for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) {
                                                                if ($counter == $page) {
                                                                    $pagination .= '<li class="active page-item"><a class="page-link">' . $counter . '</a></li>';
                                                                } else {
                                                                    $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $counter . '">' . $counter . '</a></li>';
                                                                }
                                                            }
                                                            $pagination .= '<li class="page-item"><a>...</a></li>';
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $lpm1 . '">' . $lpm1 . '</a></li>';
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $lastpage . '">' . $lastpage . '</a></li>';
                                                        }
                                                        //in middle; hide some front and some back
                                                        elseif ($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) {
                                                            $pagination .= '<li class="page-item"><a class="page-link" vhref="' . $paginationurl . '?page=1">1</a></li>';
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=2">2</a></li>';
                                                            $pagination .= '<li class="page-item"><a>...</a></li>';
                                                            for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) {
                                                                if ($counter == $page) {
                                                                    $pagination .= '<li class="active page-item"><a class="page-link">' . $counter . '</a></li>';
                                                                } else {
                                                                    $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $counter . '">' . $counter . '</a></li>';
                                                                }
                                                            }
                                                            $pagination .= "<li class='page-item'><a class='page-link'>...</a></li>";
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $lpm1 . '">' . $lpm1 . '</a></li>';
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $lastpage . '">' . $lastpage . '</a></li>';
                                                        }
                                                        //close to end; only hide early pages
                                                        else {
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=1">1</a></li>';
                                                            $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=2">2</a></li>';
                                                            $pagination .= "<li class='page-item'><a class='page-link'>...</a></li>";
                                                            for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) {
                                                                if ($counter == $page) {
                                                                    $pagination .= '<li class="active page-item"><a class="page-link">' . $counter . '</a></li>';
                                                                } else {
                                                                    $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $counter . '">' . $counter . '</a></li>';
                                                                }
                                                            }
                                                        }
                                                    }
                                                    $pagination .= '<li class="page-item"><a class="page-link" href="' . $paginationurl . '?page=' . $totalpage . '" id="' . $totalpage . '-page"><span class="fa fa-angle-right"></span></a></li>';
                                                    $pagination .= '</ul>';
                                                }
                                            }
                                            echo $pagination;
                                            ?>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- AddModal start -->

            </div>

        </div>
    </div>

    <!-- Modal Structure -->
    <div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <div id="productsupdatemsg" class="text-center">
                        </div>
                    </div>
                    <div id="editForm">
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>

        CKEDITOR.replace("editor2", {
            filebrowserBrowseUrl: "uploader/browse.php",
            filebrowserUploadUrl: "uploader/upload.php"

        });
        CKEDITOR.replace('editor1', {
            filebrowserBrowseUrl: 'uploader/browse.php',
            filebrowserUploadUrl: 'uploader/upload.php'
        });
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {

            $("#submitForm").on("submit", function (e) {
                e.preventDefault();

                document.getElementById('c_services').value = CKEDITOR.instances.editor1.getData();
                $("#productsinsertmsg").empty();
                $.ajax({
                    url: "ajax.php?action=product_insert",
                    type: "POST",
                    cache: false,
                    contentType: false, // you can also use multipart/form-data replace of false
                    processData: false,
                    data: new FormData(this),
                    success: function (response) {
                        //alert(response);
                        $("#success").show();
                        $("#basicExample").load(location.href + " #basicExample > *");
                        fetchData();
                    }
                });
            });


            $("#basicExample").on("click", ".btn-success", function (e) {
                var editId = $(this).data('id');
                $.ajax({
                    url: "ajax.php?action=product_edit",
                    method: "POST", data: { editId: editId },
                    success: function (data) {
                        $('#editForm').html(data);
                        $('#exampleModal').modal("show");
                    }
                });
            });


            $(document).on("submit", "#editimgForm", function (e) {
                e.preventDefault();

                document.getElementById('c_services1').value = CKEDITOR.instances.editor2.getData();
                $("#productsupdatemsg").empty();
                var formData = new FormData(this);
                $.ajax({
                    url: "ajax.php?action=product_update",
                    type: "POST",
                    cache: false,
                    contentType: false, // you can also use multipart/form-data replace of false
                    processData: false,
                    data: formData,
                    success: function (response) {
                        $("#productsupdatemsg").html(response);
                        $("#productsupdatemsg").addClass("alert alert-success");
                        $("#basicExample").load(location.href + " #basicExample > *");
                    }
                });
            });

            $(document).on('click', '.delete-btn', function () {
                var delete_product_id = $(this).data('id');
                if (confirm("Are you sure want to delete this Data")) {
                    $.ajax({
                        url: "ajax.php?action=product_delete",
                        type: "POST",
                        cache: false,
                        data: { delete_product_id: delete_product_id },
                        success: function (data) {
                            alert("Product Details deleted successfully");
                            $("#basicExample").load(location.href + " #basicExample > *");
                        }
                    });
                }
            });

            $(document).on('click', '.btn_publish', function () {
                var publish_listing_id = $(this).data("id");
                $.ajax({
                    url: "ajax.php?action=listing_publish",
                    method: "POST",
                    data: { publish_listing_id: publish_listing_id },
                    success: function (data) {
                        alert("Hot Product Selected successfully");
                        $("#basicExample").load(location.href + " #basicExample > *");
                    }
                });
            });
            $(document).on('click', '.btn_unpublish', function () {
                var unpublish_listing_id = $(this).data("id");
                $.ajax({
                    url: "ajax.php?action=listing_unpublish",
                    method: "POST",
                    data: { unpublish_listing_id: unpublish_listing_id },
                    success: function (data) {
                        alert("Hot Product Inactive successfully");
                        $("#basicExample").load(location.href + " #basicExample > *");
                    }
                });
            });
        });
    </script>
    <!--======== SCRIPT FILES =========-->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/materialize.min.js"></script>
    <script src="js/custom.js"></script>

    <?php include 'footer.php'; ?>

</body>

</html>