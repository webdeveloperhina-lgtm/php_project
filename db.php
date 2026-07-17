
<?php
// Keep runtime errors out of UI for production/demo stability.
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

 $servername = "localhost";
 $username   = "root";
 $password   = "";
 $dbname     = "advocate_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
 }

?>
