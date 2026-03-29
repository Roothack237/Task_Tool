<?php
$host = "localhost";
$dbname   = "task_manager";
$username = "root";
$password = "manu237";

//mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect("localhost", "root", "manu237", "task_manager");

if(!$conn){
    die("Database connection failed:" . mysqli_connect_error());
}
/*try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch(Exception $e) {
    error_log($e->getMessage());
    exit("Database connection failed. Please check config.php");
}*/
?>
