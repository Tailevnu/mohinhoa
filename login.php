<?php
// login.php
session_start();
include "connection.php";

// Chuyển hướng nếu đã đăng nhập
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin_home.php");
    elseif ($_SESSION['role'] == 'doctor') header("Location: doctor_home.php");
    else header("Location: patient_home.php");
    exit;
}

if (isset($_POST['btn_login'])) {
    // Lấy email từ form
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    // 1. Tìm user CHỈ BẰNG EMAIL
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // 2. Kiểm tra mật khẩu
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username']; // Lúc này username là Họ Tên
            $uid = $user['user_id'];

            // 3. XÁC ĐỊNH VAI TRÒ (Dựa vào cột role mới)
            $role = $user['role']; 
            $_SESSION['role'] = $role;

            if ($role == 'doctor') {
                $doc = mysqli_fetch_assoc(mysqli_query($con, "SELECT doctor_id FROM doctors WHERE user_id = '$uid'"));
                $_SESSION['doctor_id'] = $doc['doctor_id'];
                header("Location: doctor_home.php");
            } elseif ($role == 'patient') {
                $pat = mysqli_fetch_assoc(mysqli_query($con, "SELECT patient_id FROM patients WHERE user_id = '$uid'"));
                $_SESSION['patient_id'] = $pat['patient_id'];
                header("Location: patient_home.php");
            } elseif ($role == 'admin') {
                header("Location: admin_home.php");
            } else {
                $error = "Lỗi quyền hạn!";
            }
            exit;

        } else {
            $error = "Mật khẩu không đúng!";
        }
    } else {
        $error = "Email này chưa được đăng ký!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 style="text-align:center;">Đăng Nhập</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form action="login.php" method="POST">
            <label>Email đăng nhập:</label>
            <input type="email" name="email" >
            
            <label>Mật khẩu:</label>
            <input type="password" name="password" required>
            
            <button type="submit" name="btn_login">Đăng Nhập</button>
        </form>
        <p style="text-align: center;"><a href="registration.php">Chưa có tài khoản? Đăng ký</a></p>
    </div>
</body>
</html>