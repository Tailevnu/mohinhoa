<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$msg = "";

// Xử lý cập nhật
if (isset($_POST['btn_update'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    
    // Cập nhật bảng users
    mysqli_query($con, "UPDATE users SET email='$email', phone='$phone' WHERE user_id='$user_id'");
    // Cập nhật bảng patients
    mysqli_query($con, "UPDATE patients SET address='$address' WHERE user_id='$user_id'");
    
    $msg = "Cập nhật thành công!";
}

// Lấy thông tin hiện tại
$query = "SELECT u.username, u.email, u.phone, p.dob, p.gender, p.address 
          FROM users u JOIN patients p ON u.user_id = p.user_id 
          WHERE u.user_id = '$user_id'";
$row = mysqli_fetch_assoc(mysqli_query($con, $query));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ cá nhân</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">HOSPITAL SYSTEM</div>
        <div class="nav-links">
            <a href="patient_home.php">🏠 Trang chủ</a>
            <a href="patient_profile.php">👤 Hồ sơ cá nhân</a>
            <a href="search_doctor.php">🔍 Tìm Bác sĩ</a>
            <a href="appointment_history.php">📅 Lịch sử khám</a>
            <a href="view_medical_records.php">📂 Hồ sơ bệnh án</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Quản lý Hồ sơ Cá nhân</h2>
    <hr>
    <?php if($msg) echo "<p class='alert alert-warning' style='color:green; background:#d4edda; border-color:#c3e6cb;'>$msg</p>"; ?>
    
    <form method="POST" style="max-width: 600px;">
        <p><b>Tên đăng nhập:</b> <?php echo $row['username']; ?> (Không thể đổi)</p>
        <p><b>Ngày sinh:</b> <?php echo $row['dob']; ?></p>
        <p><b>Giới tính:</b> <?php echo $row['gender']; ?></p>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
        
        <label>Số điện thoại:</label>
        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
        
        <label>Địa chỉ:</label>
        <input type="text" name="address" value="<?php echo $row['address']; ?>">
        
        <button type="submit" name="btn_update">Lưu thay đổi</button>
    </form>
</body>
</html>