<?php
// setup_admin.php
include "connection.php";

$username = "admin";     
$password = "123";      
$email = "admin@hospital.com";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Thêm cột role = 'admin'
$sql = "INSERT INTO users (username, email, password, phone, role, created_at) 
        VALUES ('$username', '$email', '$hashed_password', '0999888777', 'admin', NOW())";

if (mysqli_query($con, $sql)) {
    echo "<h1>Tạo Admin thành công!</h1>";
    echo "User: $username <br> Pass: $password <br> Role: admin";
    echo "<br><a href='login.php'>Đăng nhập ngay</a>";
} else {
    echo "Lỗi: " . mysqli_error($con);
}
?>