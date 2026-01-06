<?php
// create_admin.php
include "connection.php";

$username = "admin";     // Tên đăng nhập
$password = "123";      // Mật khẩu
$email = "admin1231321231231213@hospital.com";

// Mã hóa mật khẩu
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Chỉ insert vào bảng USERS, không insert vào doctors hay patients
$sql = "INSERT INTO users (username, email, password, phone, created_at) 
        VALUES ('$username', '$email', '$hashed_password', '0999888777', NOW())";

if (mysqli_query($con, $sql)) {
    echo "<h1>Tạo Admin thành công!</h1>";
    echo "User: $username <br> Pass: $password";
    echo "<br><a href='login.php'>Đăng nhập ngay</a>";
} else {
    echo "Lỗi: " . mysqli_error($con);
}
?>