<?php
// doctor_home.php
session_start();
include "connection.php";

// 1. Kiểm tra Role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit;
}

// 2. Lấy doctor_id (Xử lý trường hợp chưa có profile để tránh lỗi vòng lặp)
if (!isset($_SESSION['doctor_id'])) {
    // Thử lấy lại từ DB
    $uid = $_SESSION['user_id'];
    $q = mysqli_query($con, "SELECT doctor_id FROM doctors WHERE user_id='$uid'");
    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['doctor_id'] = $d['doctor_id'];
    } else {
        $_SESSION['doctor_id'] = 0; // Gán tạm để không lỗi
    }
}

$doctor_id = $_SESSION['doctor_id'];
$username = $_SESSION['username']; 

// Đếm số cuộc hẹn chờ duyệt
$pending_count = 0;
if ($doctor_id > 0) {
    $sql_notify = "SELECT COUNT(*) as count FROM appointments WHERE doctor_id = '$doctor_id' AND status = 'Pending'";
    $notify_row = mysqli_fetch_assoc(mysqli_query($con, $sql_notify));
    $pending_count = $notify_row['count'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>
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

    <div class="alert" style="background-color: #e3f2fd; border-left: 5px solid #2196f3; color: #0d47a1;">
        <h2>Xin chào, Bác sĩ <?php echo $username; ?></h2>
        <p>Chúc bạn một ngày làm việc hiệu quả.</p>
    </div>
    
    <?php if ($pending_count > 0): ?>
        <div class="alert alert-warning">
            <strong>🔔 Cần xử lý gấp:</strong> Bạn có <b><?php echo $pending_count; ?></b> cuộc hẹn mới đang chờ xác nhận! 
            <a href="doctor_appointments.php" style="margin-left:10px; text-decoration:underline; font-weight: bold;">Xem ngay</a>
        </div>
    <?php else: ?>
        <div class="alert" style="background:#d4edda; color:#155724; border-color:#c3e6cb;">
            Hiện tại không có yêu cầu đặt lịch mới nào.
        </div>
    <?php endif; ?>

    <hr>
    
    <h3>Menu Chức năng:</h3>
    <div class="grid-menu">
        <div class="card">
            <a href="doctor_schedule.php">
                📅 Quản lý Lịch làm việc<br>
                <small>Đăng ký giờ khám bệnh</small>
            </a>
        </div>
        <div class="card">
            <a href="doctor_appointments.php">
                ✅ Quản lý Cuộc hẹn<br>
                <small>Xác nhận hoặc hủy lịch</small>
            </a>
        </div>
        <div class="card">
            <a href="doctor_appointments.php?view=confirmed">
                📝 Ghi Bệnh Án<br>
                <small>Chẩn đoán & Kê đơn thuốc</small>
            </a>
        </div>
        <div class="card">
            <a href="doctor_profile.php">
                👤 Quản lý Hồ sơ<br>
                <small>Cập nhật thông tin chuyên môn</small>
            </a>
        </div>
    </div>

</body>
</html>