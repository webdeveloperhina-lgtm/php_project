<?php
ob_start();
session_start();
include "../db.php";
include "activity_logger.php";
require_once __DIR__ . '/settings-utils.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title> admin panel</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <link rel="shortcut icon" href="assets/images/favicons/favicon-16x16.png">
       <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="css/font-awesome.min.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/mob.css">
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="stylesheet" href="css/materialize.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js"></script>
    </head>

    <body>
        <?php
        $msg = '';

if (isset($_POST['login']) && !empty($_POST['username']) && !empty($_POST['password'])) {

    $storedHash = getAdminPasswordHash($conn);
    if ($_POST['username'] == 'admin' && password_verify($_POST['password'], $storedHash)) {
        $_SESSION['valid'] = true;
        $_SESSION['timeout'] = time();
        $_SESSION['username'] = 'admin';
        $_SESSION['admin_username'] = getSettingValue($conn, 'admin_display_name', 'Admin');
        logActivity($conn, 'Auth', 'Admin login success', 'Success');

         header("Location: dashboard.php");
        exit;
    } else {
        $msg = 'Wrong username or password';
        logActivity($conn, 'Auth', 'Admin login failed', 'Failed');
    }
}

        ?>
        <div class="blog-login">
            <div class="blog-login-in">
                <form action = "<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                    <h4 class = "form-signin-heading"><?php echo $msg; ?></h4>
                    <img src="../assets/images/logo.png" alt="" style="width: 50%" />
                    <div class="row">
                        <div class="input-field col s12">
                            <input id="first_name1" type="text" name="username" class="validate">
                            <label for="first_name1">User Name</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="input-field col s12">
                            <input id="last_name" type="password" name="password" class="validate">
                            <label for="last_name">Password</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="input-field col s12">
                            <button  class="waves-effect waves-light btn-large btn-log-in" name="login" type="submit">Login</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!--======== SCRIPT FILES =========-->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/materialize.min.js"></script>
        <script src="js/custom.js"></script>
    
<?php include 'footer.php'; ?>

</body>
</html>
