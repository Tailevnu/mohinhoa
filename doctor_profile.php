<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') header("Location: login.php");

$doctor_id = isset($_SESSION['doctor_id']) ? $_SESSION['doctor_id'] : 0;
$user_id = $_SESSION['user_id'];
$msg = "";

// Xử lý cập nhật
if (isset($_POST['btn_update'])) {
    if ($doctor_id == 0) {
        $msg = "Lỗi: Không tìm thấy hồ sơ bác sĩ trong hệ thống.";
    } else {
        $phone = mysqli_real_escape_string($con, $_POST['phone']);
        $bio = mysqli_real_escape_string($con, $_POST['bio']);
        $exp = (int)$_POST['experience_years'];
        $fee = (float)$_POST['consultation_fee'];

        mysqli_query($con, "UPDATE users SET phone='$phone' WHERE user_id='$user_id'");
        mysqli_query($con, "UPDATE doctors SET bio='$bio', experience_years='$exp', consultation_fee='$fee' WHERE doctor_id='$doctor_id'");
        
        $msg = "Đã lưu thay đổi hồ sơ!";
    }
}

// Lấy thông tin
$query = "SELECT u.username, u.email, u.phone, d.*, s.specialty_name 
          FROM doctors d 
          JOIN users u ON d.user_id = u.user_id 
          LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
          WHERE d.doctor_id = '$doctor_id'";
$res = mysqli_query($con, $query);

if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
} else {
    // Trường hợp data lỗi
    $row = ['username'=>'', 'email'=>'', 'phone'=>'', 'specialty_name'=>'Chưa cập nhật', 'license_number'=>'', 'experience_years'=>0, 'consultation_fee'=>0, 'bio'=>''];
    $msg = "Cảnh báo: Tài khoản của bạn chưa được liên kết dữ liệu Bác sĩ.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ Bác sĩ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">DOCTOR PORTAL</div>
        <div class="nav-links">
            <a href="doctor_home.php">🏠 Dashboard</a>
            <a href="doctor_schedule.php">📅 Lịch làm việc</a>
            <a href="doctor_appointments.php">✅ Quản lý Hẹn</a>
            <a href="doctor_profile.php">👤 Hồ sơ</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Hồ sơ Chuyên môn</h2>
    <hr>
    <?php if($msg) echo "<p class='alert alert-warning' style='color:green; border-color:green; background:#e8f5e9'>$msg</p>"; ?>

    <form method="POST" style="max-width:700px;">
        <div style="display:flex; gap:20px;">
            <div style="flex:1">
                <p><b>Họ và tên:</b> <?php echo $row['username']; ?></p>
                <p><b>Email:</b> <?php echo $row['email']; ?></p>
            </div>
            <div style="flex:1">
                <p><b>Chuyên khoa:</b> <?php echo $row['specialty_name']; ?></p>
                <p><b>Giấy phép:</b> <?php echo $row['license_number']; ?></p>
            </div>
        </div>
        <hr style="margin: 15px 0;">

        <label>Số điện thoại liên hệ:</label>
        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

        <div style="display:flex; gap:20px;">
            <div style="flex:1">
                <label>Năm kinh nghiệm:</label>
                <input type="number" name="experience_years" value="<?php echo $row['experience_years']; ?>">
            </div>
            <div style="flex:1">
                <label>Phí khám ($):</label>
                <input type="number" step="0.01" name="consultation_fee" value="<?php echo $row['consultation_fee']; ?>">
            </div>
        </div>

        <label>Giới thiệu bản thân (Bio):</label>
        <textarea name="bio" rows="5"><?php echo $row['bio']; ?></textarea>

        <button type="submit" name="btn_update">Lưu thay đổi</button>
    </form>
</body>
</html>