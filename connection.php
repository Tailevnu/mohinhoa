<?php
// connection.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medical_appointment_system";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');
?>