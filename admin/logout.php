<?php
session_start();
require 'connection.php';

//$_SESSION['name'] = $user_name;
if (session_destroy()) {
    
        echo "<script>alert('Your Session Expire... Please Login Again....');document.location='../index.php'</script>";
   
}
 header("Location: index.php");
 exit;
?>
