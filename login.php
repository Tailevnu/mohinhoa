<?php
// login.php
session_start();
include "connection.php";

// Nếu đã đăng nhập thì chuyển hướng luôn
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin_home.php");
    elseif ($_SESSION['role'] == 'doctor') header("Location: doctor_home.php");
    else header("Location: patient_home.php");
    exit;
}

if (isset($_POST['btn_login'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];

    // 1. Tìm user trong bảng users
    $query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // 2. Kiểm tra mật khẩu
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $uid = $user['user_id'];

            // 3. XÁC ĐỊNH VAI TRÒ (ROLE)
            
            // Kiểm tra xem có phải Bác sĩ không?
            $doc_check = mysqli_query($con, "SELECT * FROM doctors WHERE user_id = '$uid'");
            
            // Kiểm tra xem có phải Bệnh nhân không?
            $pat_check = mysqli_query($con, "SELECT * FROM patients WHERE user_id = '$uid'");

            if (mysqli_num_rows($doc_check) > 0) {
                // ---> LÀ BÁC SĨ
                $doc = mysqli_fetch_assoc($doc_check);
                $_SESSION['role'] = 'doctor';
                $_SESSION['doctor_id'] = $doc['doctor_id'];
                header("Location: doctor_home.php");
                
            } elseif (mysqli_num_rows($pat_check) > 0) {
                // ---> LÀ BỆNH NHÂN
                $pat = mysqli_fetch_assoc($pat_check);
                $_SESSION['role'] = 'patient';
                $_SESSION['patient_id'] = $pat['patient_id'];
                header("Location: patient_home.php");
                
            } else {
                // ---> KHÔNG PHẢI BÁC SĨ, KHÔNG PHẢI BỆNH NHÂN => LÀ ADMIN
                $_SESSION['role'] = 'admin';
                header("Location: admin_home.php");
            }
            exit;

        } else {
            $error = "Mật khẩu không đúng!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; margin-top: 50px; }
        .container { border: 1px solid #ccc; padding: 20px; border-radius: 5px; width: 300px; }
        input { width: 100%; margin-bottom: 10px; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align:center;">Đăng Nhập</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form action="login.php" method="POST">
            <label>Username / Email:</label>
            <input type="text" name="username" required>
            
            <label>Mật khẩu:</label>
            <input type="password" name="password" required>
            
            <button type="submit" name="btn_login">Đăng Nhập</button>
        </form>
        <p style="text-align: center;"><a href="registration.php">Chưa có tài khoản? Đăng ký</a></p>
    </div>
</body>
</html>