<?php
session_start();
include "connection.php";
if (!isset($_SESSION['doctor_id'])) header("Location: login.php");

$doctor_id = $_SESSION['doctor_id'];
$user_id = $_SESSION['user_id'];
$msg = "";

// Xử lý cập nhật
if (isset($_POST['btn_update'])) {
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $bio = mysqli_real_escape_string($con, $_POST['bio']);
    $exp = (int)$_POST['experience_years'];
    $fee = (float)$_POST['consultation_fee'];

    // Cập nhật bảng users (phone)
    mysqli_query($con, "UPDATE users SET phone='$phone' WHERE user_id='$user_id'");
    // Cập nhật bảng doctors (bio, exp, fee)
    mysqli_query($con, "UPDATE doctors SET bio='$bio', experience_years='$exp', consultation_fee='$fee' WHERE doctor_id='$doctor_id'");
    
    $msg = "Cập nhật hồ sơ thành công!";
}

// Lấy thông tin hiện tại
$query = "SELECT u.username, u.email, u.phone, d.*, s.specialty_name 
          FROM doctors d 
          JOIN users u ON d.user_id = u.user_id 
          JOIN specialties s ON d.specialty_id = s.specialty_id
          WHERE d.doctor_id = '$doctor_id'";
$row = mysqli_fetch_assoc(mysqli_query($con, $query));
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Quản lý Hồ sơ Bác sĩ</h2>
    <a href="doctor_home.php">Quay lại trang chủ</a>
    <hr>
    <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>

    <form method="POST">
        <p><b>Tên:</b> <?php echo $row['username']; ?></p>
        <p><b>Chuyên khoa:</b> <?php echo $row['specialty_name']; ?></p>
        <p><b>Số giấy phép:</b> <?php echo $row['license_number']; ?> (Không thể sửa)</p>

        <label>Số điện thoại:</label><br>
        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br>

        <label>Số năm kinh nghiệm:</label><br>
        <input type="number" name="experience_years" value="<?php echo $row['experience_years']; ?>"><br>
        
        <label>Phí khám ($):</label><br>
        <input type="number" step="0.01" name="consultation_fee" value="<?php echo $row['consultation_fee']; ?>"><br>

        <label>Giới thiệu (Bio):</label><br>
        <textarea name="bio" rows="5" cols="50"><?php echo $row['bio']; ?></textarea><br><br>

        <button type="submit" name="btn_update">Lưu thay đổi</button>
    </form>
</body>
</html>