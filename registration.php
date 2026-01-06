<?php
// registration.php
session_start();
include "connection.php";

// Lấy danh sách chuyên khoa để đổ vào dropdown cho Bác sĩ chọn
$specialties = mysqli_query($con, "SELECT * FROM specialties");

$error = "";
$success = "";

if (isset($_POST['btn_register'])) {
    // 1. Lấy dữ liệu chung (Bảng users)
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $role = $_POST['role']; // 'patient' hoặc 'doctor'

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Kiểm tra user tồn tại
    $check = mysqli_query($con, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username hoặc Email đã tồn tại!";
    } else {
        // BẮT ĐẦU TRANSACTION (Để đảm bảo thêm User + Role cùng lúc, nếu lỗi thì hủy hết)
        mysqli_begin_transaction($con);
        
        try {
            // Bước 1: Insert vào bảng USERS
            $sql_user = "INSERT INTO users (username, email, password, phone, created_at) 
                         VALUES ('$username', '$email', '$hashed_password', '$phone', NOW())";
            
            if (!mysqli_query($con, $sql_user)) {
                throw new Exception("Lỗi tạo User: " . mysqli_error($con));
            }
            
            // Lấy ID vừa tạo
            $user_id = mysqli_insert_id($con);

            // Bước 2: Insert vào bảng role tương ứng (PATIENTS hoặc DOCTORS)
            if ($role == 'patient') {
                // Lấy dữ liệu riêng của Patient
                $dob = $_POST['dob'];
                $gender = $_POST['gender'];
                $address = mysqli_real_escape_string($con, $_POST['address']);

                $sql_role = "INSERT INTO patients (user_id, dob, gender, address) 
                             VALUES ('$user_id', '$dob', '$gender', '$address')";

            } elseif ($role == 'doctor') {
                // Lấy dữ liệu riêng của Doctor
                $specialty_id = $_POST['specialty_id'];
                $license = mysqli_real_escape_string($con, $_POST['license_number']);
                $bio = mysqli_real_escape_string($con, $_POST['bio']);

                $sql_role = "INSERT INTO doctors (user_id, specialty_id, license_number, bio) 
                             VALUES ('$user_id', '$specialty_id', '$license', '$bio')";
            }

            if (!mysqli_query($con, $sql_role)) {
                throw new Exception("Lỗi tạo hồ sơ chi tiết: " . mysqli_error($con));
            }

            // Nếu mọi thứ ổn, Commit (Lưu chính thức)
            mysqli_commit($con);
            echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập.'); window.location='login.php';</script>";

        } catch (Exception $e) {
            // Nếu có lỗi, Rollback (Hoàn tác, xóa user vừa tạo)
            mysqli_rollback($con);
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký Tài Khoản</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .container { border: 1px solid #ccc; padding: 30px; border-radius: 8px; width: 400px; }
        input, select, textarea { width: 100%; margin-bottom: 10px; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; margin-bottom: 10px; }
        .role-section { display: none; border-top: 1px dashed #ccc; padding-top: 15px; margin-top: 10px; }
        h3 { margin-top: 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center;">Đăng Ký Tài Khoản</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>

        <form action="registration.php" method="POST">
            <label>Bạn là:</label>
            <select name="role" id="roleSelect" onchange="toggleForm()" required>
                <option value="">-- Chọn vai trò --</option>
                <option value="patient">Bệnh Nhân (Patient)</option>
                <option value="doctor">Bác Sĩ (Doctor)</option>
            </select>

            <label>Tên đăng nhập:</label>
            <input type="text" name="username" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Mật khẩu:</label>
            <input type="password" name="password" required>

            <label>Số điện thoại:</label>
            <input type="text" name="phone" required>

            <div id="patientFields" class="role-section">
                <h3>Thông tin Bệnh nhân</h3>
                <label>Ngày sinh:</label>
                <input type="date" name="dob">

                <label>Giới tính:</label>
                <select name="gender">
                    <option value="M">Nam</option>
                    <option value="F">Nữ</option>
                    <option value="O">Khác</option>
                </select>

                <label>Địa chỉ:</label>
                <input type="text" name="address">
            </div>

            <div id="doctorFields" class="role-section">
                <h3>Thông tin Bác sĩ</h3>
                <label>Chuyên khoa:</label>
                <select name="specialty_id">
                    <?php 
                    if (mysqli_num_rows($specialties) > 0) {
                        while ($row = mysqli_fetch_assoc($specialties)) {
                            echo "<option value='".$row['specialty_id']."'>".$row['specialty_name']."</option>";
                        }
                    } else {
                        echo "<option value=''>Chưa có chuyên khoa (Liên hệ Admin)</option>";
                    }
                    ?>
                </select>

                <label>Số giấy phép hành nghề:</label>
                <input type="text" name="license_number">

                <label>Tiểu sử / Giới thiệu:</label>
                <textarea name="bio" rows="3"></textarea>
            </div>

            <button type="submit" name="btn_register" style="margin-top: 20px;">Đăng Ký Ngay</button>
        </form>
        
        <p style="text-align: center;">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </div>

    <script>
        // Hàm JS để ẩn hiện form theo vai trò đã chọn
        function toggleForm() {
            var role = document.getElementById("roleSelect").value;
            var patientDiv = document.getElementById("patientFields");
            var doctorDiv = document.getElementById("doctorFields");

            // Reset hiển thị
            patientDiv.style.display = "none";
            doctorDiv.style.display = "none";

            // Reset thuộc tính required để không bị lỗi khi submit form ẩn
            setRequired(patientDiv, false);
            setRequired(doctorDiv, false);

            if (role === 'patient') {
                patientDiv.style.display = "block";
                setRequired(patientDiv, true);
            } else if (role === 'doctor') {
                doctorDiv.style.display = "block";
                setRequired(doctorDiv, true);
            }
        }

        // Hàm phụ để bật tắt 'required' cho các input bên trong div
        function setRequired(div, isRequired) {
            var inputs = div.querySelectorAll("input, select, textarea");
            inputs.forEach(function(input) {
                if (isRequired) {
                    input.setAttribute("required", "");
                } else {
                    input.removeAttribute("required");
                }
            });
        }
    </script>
</body>
</html>