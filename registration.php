<?php
// registration.php
session_start();
include "connection.php";

$specialties = mysqli_query($con, "SELECT * FROM specialties");
$error = "";

if (isset($_POST['btn_register'])) {
    // Lấy dữ liệu
    $username = mysqli_real_escape_string($con, $_POST['username']); // Đây là Họ Tên
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $role = $_POST['role']; 

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // CHỈ KIỂM TRA TRÙNG EMAIL (Cho phép trùng tên)
    $check = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($check) > 0) {
        $error = "Email này đã được sử dụng! Vui lòng chọn email khác.";
    } else {
        mysqli_begin_transaction($con);
        try {
            // Insert User
            $sql_user = "INSERT INTO users (username, email, password, phone, role, created_at) 
                         VALUES ('$username', '$email', '$hashed_password', '$phone', '$role', NOW())";
            
            if (!mysqli_query($con, $sql_user)) {
                throw new Exception("Lỗi tạo User: " . mysqli_error($con));
            }
            
            $user_id = mysqli_insert_id($con);

            // Insert Role
            if ($role == 'patient') {
                $dob = $_POST['dob'];
                $gender = $_POST['gender'];
                $address = mysqli_real_escape_string($con, $_POST['address']);
                $sql_role = "INSERT INTO patients (user_id, dob, gender, address) 
                             VALUES ('$user_id', '$dob', '$gender', '$address')";
            } elseif ($role == 'doctor') {
                $specialty_id = $_POST['specialty_id'];
                $license = mysqli_real_escape_string($con, $_POST['license_number']);
                $bio = mysqli_real_escape_string($con, $_POST['bio']);
                $sql_role = "INSERT INTO doctors (user_id, specialty_id, license_number, bio, experience_years, consultation_fee) 
                             VALUES ('$user_id', '$specialty_id', '$license', '$bio', 0, 0)";
            }

            if (!mysqli_query($con, $sql_role)) {
                throw new Exception("Lỗi tạo hồ sơ chi tiết: " . mysqli_error($con));
            }

            mysqli_commit($con);
            echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập bằng Email.'); window.location='login.php';</script>";

        } catch (Exception $e) {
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
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 style="text-align: center;">Đăng Ký Tài Khoản</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>

        <form action="registration.php" method="POST">
            <label>Bạn là:</label>
            <select name="role" id="roleSelect" onchange="toggleForm()" required>
                <option value="">-- Chọn vai trò --</option>
                <option value="patient">Bệnh Nhân</option>
                <option value="doctor">Bác Sĩ</option>
            </select>

            <label>Họ và tên :</label>
            <input type="text" name="username" required placeholder="Ví dụ: Nguyễn Văn A">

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
                        echo "<option value=''>Chưa có chuyên khoa</option>";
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
        function toggleForm() {
            var role = document.getElementById("roleSelect").value;
            var patientDiv = document.getElementById("patientFields");
            var doctorDiv = document.getElementById("doctorFields");
            patientDiv.style.display = "none";
            doctorDiv.style.display = "none";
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
        function setRequired(div, isRequired) {
            var inputs = div.querySelectorAll("input, select, textarea");
            inputs.forEach(function(input) {
                if (isRequired) input.setAttribute("required", "");
                else input.removeAttribute("required");
            });
        }
    </script>
</body>
</html>