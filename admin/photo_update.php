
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
                            <li><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
                            </li>
                            <li class="active-bre"><a href="#">Photos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="sb2-2-3">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="box-inn-sp">
                                    <div class="inn-title">
                                        <h4>Photos</h4>
                                        <i class="waves-effect waves-light btn-danger btn-lg waves-input-wrapper flo" style="">

                                            <button type="button" class="btn-danger waves-input-wrap btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">
                                                Add photos
                                            </button>  
                                        </i>                                       
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLongTitle">Add Photos</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="bor">
                                                        <form id="submitForm">
                                                            <div class="col-md-12">
                                                                <div class="alert alert-success alert-dismissible text-center" id="success" style="display: none;">
                                                                    File uploaded successfully
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <?php
                                                                $eadd_query = "select * from `product` where id = '" . $_GET["photo_id"] . "'";
                                                                //echo $eadd_query;
                                                                $add_result = mysqli_query($conn, $eadd_query);
                                                                while ($addrow = mysqli_fetch_assoc($add_result)) {
                                                                    $addpname = $addrow['id'];
                                                                }
                                                                ?>
                                                                <div class="row gutters">
                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                                        <div class="file-field">
                                                                            <div class="col-md-3">
                                                                                <label for="list-title" class="">Upload Product Photos</label>

                                                                            </div>
                                                                            <div class="file-path-wrapper photo-btn">
                                                                                <span>Upload Product Photos</span>
                                                                                
                                                                                <input type="hidden" name="inserid" value="<?php echo $_GET['photo_id'] ?>">
                                                                                <input type="file" class="" name="multipleFile[]" id="multipleFile" required="" multiple>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="input-field col s12">
                                                                    <input type="submit" class="btn btn-success waves-button-input" value="Submit">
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
                                                        <th>Photo</th>

                                                        <th>Product Name</th>
                                                        <th>Delete</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $results_per_page = 5;
                                                    if (isset($_GET["page"])) {
                                                        $page = $_GET["page"];
                                                    } else {
                                                        $page = 1;
                                                    };
                                                    $start_from = ($page - 1) * $results_per_page;
                                                    $listing_query = "select * from `product_img` WHERE pro_id='" . $_GET["photo_id"] . "' ORDER BY id ASC LIMIT $start_from, " . $results_per_page;
                                                    $listing_result = mysqli_query($conn, $listing_query);
                                                    $listingcount = mysqli_num_rows($listing_result);
                                                    if ($listingcount > 0) {
                                                        while ($listingrow = mysqli_fetch_array($listing_result)) {
                                                            $listingid = $listingrow["id"];

                                                            $listing_img__query = "select * from `product` WHERE id= '" . $_GET["photo_id"] . "'";
                                                            $listing_img_result = mysqli_query($conn, $listing_img__query);
                                                            $listing_img_count = mysqli_num_rows($listing_img_result);
                                                            if ($listing_img_count > 0) {
                                                                while ($listing_img_row = mysqli_fetch_array($listing_img_result)) {
                                                                    $listing_img_id = $listing_img_row["id"];
                                                                    $listing_img_pname = $listing_img_row["product_name"];
                                                                }
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $listingid; ?></td>
                                                                <td class="pro-img"><img src="products/<?php echo $listingrow["img"]; ?>" class="pro-img1"/></td>

                                                                <td><?php echo $listing_img_pname; ?></td>
                                                                <td>
                                                                    <button type="button" data-id="<?php echo $listingrow['id'] ?>" class="btn btn-danger delete-btn" data-bs-placement="top" title="" data-bs-original-title="Delete data">
                                                                        Delete 
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    }else{ ?>
                                                        <tr>
                                                            <td class="text-center">Photos Not Available</td>
                                                        </tr>
                                                    <?php }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <nav aria-label="Page navigation example" style="margin-top: 20px;">
                                                <?php
                                                $sql = "SELECT COUNT(id) AS total FROM `product_img` WHERE pro_id='" . $_GET["photo_id"] . "' ORDER BY id ASC";
                                                $result = $conn->query($sql);
                                                $row = $result->fetch_assoc();
                                                $total_pages = ceil($row["total"] / $results_per_page);
                                                $totalpage = $total_pages;
                                                $adjacents = 3;
                                                $currentpage = (isset($_GET['page']) ? $_GET['page'] : 1);
                                                $firstpage = 1;
                                                $lastpage = $totalpage;
                                                $lpm1 = $lastpage - 1;
                                                $loopcounter = ( ( ( $currentpage + 2 ) <= $lastpage ) ? ( $currentpage + 2 ) : $lastpage );
                                                $startCounter = ( ( ( $currentpage - 2 ) >= 3 ) ? ( $currentpage - 2 ) : 1 );
                                                $pagination = "";
                                                $paginationurl = 'photo_update.php';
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
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Update Category</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="editForm">
                        </div>
                        <div class="col-md-12">
                            <div id="productsupdatemsg" class="text-center">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {

                $("#submitForm").on("submit", function (e) {
                    e.preventDefault();
                    $("#productsinsertmsg").empty();
                    $.ajax({
                        url: "ajax.php?action=product_img_insert",
                        type: "POST",
                        cache: false,
                        contentType: false, // you can also use multipart/form-data replace of false
                        processData: false,
                        data: new FormData(this),
                        success: function (response) {
                            $("#success").show();
                            $("#basicExample").load(location.href + " #basicExample > *");
                            fetchData();
                        }
                    });
                });



                $(document).on('click', '.delete-btn', function () {
                    var product_img__delete_id = $(this).data('id');
                    if (confirm("Are you sure want to delete this Data")) {
                        $.ajax({
                            url: "ajax.php?action=product_img_delete",
                            type: "POST",
                            cache: false,
                            data: {product_img__delete_id: product_img__delete_id},
                            success: function (data) {
                                alert(data);
                                alert("Product deleted successfully");
                                $("#basicExample").load(location.href + " #basicExample > *");
                            }
                        });
                    }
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
