
<?php

require './connection.php';
if ($_GET['action'] == 'category_insert') {

    $category = $_POST['category'];

// print_r($all_selected);
    $vsql = "INSERT INTO `category`(`category`,`date`) VALUES "
            . "('$category',now())";

    if ($conn->query($vsql) == true) {
        echo "<span id='success'style='color:white;padding:5px;text-align:center;'><b>Your Category Added Successfully...!!</b></span><br/>";
    } else {
        echo "<span id='success' style='color:red;padding:5px;'><b>There was problem to add your Category Please try again....!!</b></span><br/>";
        echo "Error: " . $vsql . "<br>" . $conn->error;
    }
}


if ($_GET['action'] == 'category_edit') {
    if (isset($_POST['editId'])) {
        $editId = $_POST['editId'];
    }
    if (!empty($editId)) {

        $piquery = "SELECT * FROM category WHERE id = $editId";
        $piresult = mysqli_query($conn, $piquery);

        if (mysqli_num_rows($piresult) > 0) {



            $output = "";

            while ($pirow = mysqli_fetch_assoc($piresult)) {
                $id = $pirow['id'];
                $category = $pirow['category'];

                $output .= "<form id='editimgForm'>
                            	<div class='modal-body'>
                <div class='row'>
                                                                <div class='col-md-12'>
                                                                    <div class='alert alert-success alert-dismissible' id='success' style='display: none;'>
                                                                        Category Add successfully
                                                                    </div>
                                                                </div>
                                                                <div class='input-field col s12'>
                                                                <label for='list-title' class=''>Category</label>
                                                                    <input id='list-title' type='text' name='category' value='$category' class='validate'>
                                                                    <input id='list-title' type='hidden' name='cat_id' value='$id' class='validate'>
                                                                    
                                                                </div>
                                                            </div>
                                    
	                        </div>
			 <div class='modal-footer'>
                         
			   <button type='submit' class='btn btn-success'>Update</button>
			 </div>
		    </form>";
            }
            echo $output;
        }
    }
}

if ($_GET['action'] == 'category_update') {

    $cat_id = $_POST['cat_id'];
    $u_category = $_POST['category'];

    $query = "SELECT * FROM category WHERE id = '$cat_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $update = "UPDATE category SET category = '$u_category' WHERE id = '$cat_id'";
    //echo $update;
    mysqli_query($conn, $update);
    echo "<span id='success'><b>Category Updated Successfully...!!</b></span><br/>";
}

if ($_GET['action'] == 'category_delete') {
    $query = "DELETE FROM category WHERE id = '" . $_POST['delete_category_id'] . "' ";
    if (mysqli_query($conn, $query)) {
        echo 'data Deleted';
    }
}


/* --------------------- Product ------------------------------- */

if ($_GET['action'] == 'product_insert') {

    $images = array();
    $type = array();
    $size = array();

    function getExtension($str) {
        $ext = pathinfo($str, PATHINFO_EXTENSION);
        return $ext;
    }

    function compress_image($source_url, $destination_url, $quality) {
        $info = getimagesize($source_url);
        if ($info['mime'] == 'image/jpeg') {
            $image = imagecreatefromjpeg($source_url);
        } else if ($info['mime'] == 'image/jpg') {
            $image = imagecreatefromgif($source_url);
        } else if ($info['mime'] == 'image/png') {
            $image = imagecreatefrompng($source_url);
        }
        imagejpeg($image, $destination_url, $quality);
        return $destination_url;
    }

    $productname = $_POST['pname'];
    $category = $_POST['category'];
    $ptitle = $_POST['ptitle'];
    $editor = $_POST['c_services'];

    $n_array = $_FILES['pimg']['name'];
    $tmp_name_array = $_FILES['pimg']['tmp_name'];
    $type_array = $_FILES['pimg']['type'];
    $size_array = $_FILES['pimg']['size'];
    $error_array = $_FILES['pimg']['error'];

    if (!empty($editor)) {


        $lsql = "INSERT INTO `product` ( `category`, `product_name`, `product_subtitle`, `img`, `description`, `date`) 
                        VALUES ('$category','$productname','$ptitle','$productname','$editor',now())";

        if ($conn->query($lsql) == true) {
            $i_id = mysqli_insert_id($conn);

            if (!empty($_FILES['pimg']['name'])) {
                $rel_temp_logo = $_FILES["logo"]["tmp_name"];
                $rel_name_logo = $_FILES["logo"]["name"];
                $rel_extension_logo = strtolower(pathinfo($rel_name_logo, PATHINFO_EXTENSION));
                $rel_valid_ext_logo = array('png', 'jpeg', 'jpg');
                $location = 'products/';

                $multiplefile = $_FILES['pimg']['name'];
                foreach ($multiplefile as $name => $value) {
                    $allowImg = array('png', 'jpeg', 'jpg', 'gif');
                    $fileExnt = explode('.', $multiplefile[$name]);
                    $fileTmp = $_FILES['pimg']['tmp_name'][$name];
                    $newFile = rand() . '.' . $fileExnt[1];
                    $target_dir = $location . "/" . $newFile;
                    if (in_array($fileExnt[1], $allowImg)) {
                        if ($_FILES['pimg']['size'][$name] > 0 && $_FILES['pimg']['error'][$name] == 0) {
                            if (move_uploaded_file($fileTmp, $target_dir)) {
                                $productimgquery = "INSERT INTO `product_img`(`pro_id`,`img`, `date`) VALUES ('$i_id','$newFile',now())";
                                //echo $productimgquery;
                                if ($conn->query($productimgquery) == true) {
                                    //echo "<span id='success' style='color:red;'>Product Add Sucessfully....<b></b></span><br/>";
                                } else {
                                    echo "<span id='success' style='color:red;'><b>There was problem to add your post Please try again....!!</b></span><br/>";
                                    echo "Error: " . $productimgquery . "<br>" . $conn->error;
                                }
                            }
                        }
                    }
                }
            }
            echo "<span id='success'><b>Your Product Added Successfully!</b></span><br/>";
        } else {
            echo "<span id='success' style='color:red;'><b>Error adding product. Please try again.</b></span><br/>";
            echo "Error: " . $lsql . "<br>" . $conn->error;
        }
    } else {
        echo 'Empty Value in text area.';
    }
}

if ($_GET['action'] == 'product_edit') {
    if (isset($_POST['editId'])) {
        $editId = $_POST['editId'];
    }
    if (!empty($editId)) {

        $piquery = "SELECT * FROM product WHERE id = $editId";
        $piresult = mysqli_query($conn, $piquery);

        if (mysqli_num_rows($piresult) > 0) {



            $output = "";

            while ($pirow = mysqli_fetch_assoc($piresult)) {
                $id = $pirow['id'];
                $category = $pirow['category'];

                $output .= '<form id="editimgForm">
                            	<div class="modal-body">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="col-md-3">
                                                <label for="list-title" class="">Product Name</label>
                                            </div>
                                            <div class="col-md-9">
                                            
                                                <input type="hidden" class="form-control" id="id" name="id" value="' . $pirow["id"] . '">
                                                <input type="text" name="pname" value="' . $pirow['product_name'] . '" class="validate"> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-md-3">
                                                <label for="list-title" class="">Product Sub Title</label>
                                            </div>
                                            <div class="col-md-9">
                                                <input type="text" name="ptitle" value="' . $pirow['product_subtitle'] . '" class="validate"> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-md-3">
                                                <label for="list-title" class="">Product Category</label>
                                            </div>
                                            <div class="col-md-9">
                                                <input type="text" class="form-control" name="category1" value="' . $pirow["category"] . ' " readonly>
                                            </div>
                                        </div>
                                            
                                        <div class="col-md-6">
                                            <div class="col-md-3">
                                                <label for="list-title" class="">Change Category</label>
                                            </div>
                                            <div class="col-md-9">';

                $coquery = "SELECT DISTINCT category FROM category ORDER BY category ASC";
                //echo $coquery;
                $coresult = mysqli_query($conn, $coquery);
                $cocount = mysqli_num_rows($coresult);

                $output .= '<select name="category" required="">';
                if ($cocount > 0) {
                    while ($corow = mysqli_fetch_array($coresult)) {
                        $output .= '<option value="' . $corow['category'] . '">' . $corow['category'] . '</option>';
                    }
                } else {
                    echo '<option value="">Category not available</option>';
                }

                $output .= '</select> 
                                            </div>
                                            </div>
                                            <div class="col-md-12 pdesc">
                                                <div class="col-md-12 mt-30">
                                                    <label for="list-title" class="">Product Description</label>
                                                </div>
                                                <div class="col-md-12 mt-30">
                                                    <textarea type="text" class="form-control" id="editor2" name="editor2">' . $pirow["description"] . ' </textarea>
                                                    <input type="hidden" id="c_services1"  name="c_services1"/>
                                                </div>
                                                <script src="https://cdn.ckeditor.com/4.11.3/standard/ckeditor.js"></script>                                        <script>
                                                    CKEDITOR.replace("editor2", {
                                                        filebrowserBrowseUrl: "uploader/browse.php",
                                                        filebrowserUploadUrl: "uploader/upload.php"

                                                    });
                                                    </script>
                                            </div>
                                        </div>
                                    </div>
	                        </div>
                            <div class="modal-footer">
                              <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </form>';
            }
            echo $output;
        }
    }
}



if ($_GET['action'] == 'product_update') {

    $u_id = $_POST['id'];
    $productname = $_POST['pname'];
    $ptitle = $_POST['ptitle'];
    $editor1 = $_POST['c_services1'];

    if (!empty($editor1)) {

        if (!empty($_POST['category'])) {

            $category1 = $_POST['category'];

            $usql = "UPDATE `product` SET `category`='$category1',`product_name`='$productname',`product_subtitle`='$ptitle',`description`='$editor1',`date`=now() WHERE id = $u_id";
            //}
            if ($conn->query($usql) == true) {
                echo "<span id='success' style='text-align:center'><b>Your Product UPDATE Successfully...!!</b></span><br/>";
            } else {
                echo "<span id='success' style='color:red;'><b>There was problem to Update your post Please try again....!!</b></span><br/>";
                echo "Error: " . $usql . "<br>" . $conn->error;
            }
        } else {

            $category2 = $_POST['category1'];

            $usql = "UPDATE `product` SET `category`='$category2',`product_name`='$productname',`product_subtitle`='$ptitle',`description`='$editor1',`date`=now() WHERE id = $u_id";
            if ($conn->query($usql) == true) {
                echo "<span id='success' style='text-align:center'><b>Your Product UPDATE Successfully...!!</b></span><br/>";
            } else {
                echo "<span id='success' style='color:red;'><b>There was problem to Update your post Please try again....!!</b></span><br/>";
                echo "Error: " . $usql . "<br>" . $conn->error;
            }
        }
    } else {
        echo 'Empty Value in text area.';
    }
}

if ($_GET['action'] == 'product_delete') {
    $product_delete_query = "DELETE FROM product WHERE id = '" . $_POST['delete_product_id'] . "' ";
    if (mysqli_query($conn, $product_delete_query)) {
        echo 'data Deleted';
    }
}

if ($_GET['action'] == 'listing_publish') {
    $pu_id = $_POST['publish_listing_id'];
    //$otpDisplay = 1;
    $pusql = "UPDATE `product` SET `hot_product`='1',`date`=now() WHERE id = '$pu_id'";
    echo $pu_id;
    if ($conn->query($pusql) == true) {
        echo "<span id='success' style='color:green;'><b>Your Listing Publish Successfully...!!</b></span><br/>";
    } else {
        echo "<span id='success' style='color:red;'><b>There was problem to add your Listing Please try again....!!</b></span><br/>";
        echo "Error: " . $pusql . "<br>" . $conn->error;
    }
}

if ($_GET['action'] == 'listing_unpublish') {
    $unpu_id = $_POST['unpublish_listing_id'];

    $punusql = "UPDATE `product` SET `hot_product`='0',`date`=now() WHERE id = '$unpu_id'";
    echo $punusql;
    if ($conn->query($punusql) == true) {
        echo "<span id='success' style='color:green;'><b>Your Listing Publish Successfully...!!</b></span><br/>";
    } else {
        echo "<span id='success' style='color:red;'><b>There was problem to add your Listing Please try again....!!</b></span><br/>";
        echo "Error: " . $punusql . "<br>" . $conn->error;
    }
}

/* -------------------- photo insert --------------------------- */
if ($_GET['action'] == 'product_img_insert') {
    if (!empty($_FILES['multipleFile']['name'])) {
        $pinserid = $_POST['inserid'];
        $multiplefile = $_FILES['multipleFile']['name'];
        $location = 'products';

        foreach ($multiplefile as $name => $value) {

            $allowImg = array('png', 'jpeg', 'jpg', 'gif');

            $fileExnt = explode('.', $multiplefile[$name]);

            $fileTmp = $_FILES['multipleFile']['tmp_name'][$name];

            $newFile = rand() . '.' . $fileExnt[1];

            $target_dir = $location . '/' . $newFile;
// echo $target_dir;exit;              
            if (in_array($fileExnt[1], $allowImg)) {
                if ($_FILES['multipleFile']['size'][$name] > 0 && $_FILES['multipleFile']['error'][$name] == 0) {
// compress_image($fileTmp, $target_dir, 60);
                    if (move_uploaded_file($fileTmp, $target_dir)) {
                        $product_img_query = "INSERT INTO product_img (`pro_id`, `img`, `date`) VALUES('$pinserid','$newFile',now())";
                    }
                }
            }
            if ($conn->query($product_img_query) == true) {
                echo "<span id='success' style=''><b>Your Products Photos Upload Sucessfully</b></span>";
            } else {
                echo "<span id='success' style='color:red;'><b>There was problem to add your post Please try again....!!</b></span><br/>";
                echo "Error: " . $product_img_query . "<br>" . $conn->error;
            }
        }
    }
}
if ($_GET['action'] == 'product_img_delete') {
    $product_delete_img_query = "DELETE FROM product_img WHERE id = '" . $_POST['product_img__delete_id'] . "' ";
    if (mysqli_query($conn, $product_delete_img_query)) {
        echo 'data Deleted';
    }
}

/*------------------------ Gallery --------------------*/

if ($_GET['action'] == 'gallery_img_insert') {
    if (!empty($_FILES['gallery']['name'])) {
        $gallery = $_FILES['gallery']['name'];
        $gallery_location = 'gallery';

        foreach ($gallery as $name => $value) {

            $allowImg = array('png', 'jpeg', 'jpg', 'gif');

            $fileExnt = explode('.', $gallery[$name]);

            $fileTmp = $_FILES['gallery']['tmp_name'][$name];

            $newFile = rand() . '.' . $fileExnt[1];

            $target_dir = $gallery_location . '/' . $newFile;
// echo $target_dir;exit;              
            if (in_array($fileExnt[1], $allowImg)) {
                if ($_FILES['gallery']['size'][$name] > 0 && $_FILES['gallery']['error'][$name] == 0) {
// compress_image($fileTmp, $target_dir, 60);
                    if (move_uploaded_file($fileTmp, $target_dir)) {
                        $product_img_query = "INSERT INTO gallery ( `gallery`, `date`) VALUES('$newFile',now())";
                    }
                }
            }
            if ($conn->query($product_img_query) == true) {
                echo "<span id='success' style=''><b>Your Gallery Photos Upload Sucessfully</b></span>";
            } else {
                echo "<span id='success' style='color:red;'><b>There was problem to add your post Please try again....!!</b></span><br/>";
                echo "Error: " . $product_img_query . "<br>" . $conn->error;
            }
        }
    }
}
if ($_GET['action'] == 'gallery_img_delete') {
    $gallery_delete_img_query = "DELETE FROM gallery WHERE id = '" . $_POST['gallery_img__delete_id'] . "' ";
    if (mysqli_query($conn, $gallery_delete_img_query)) {
        echo 'Gallery photos Deleted';
    }
}