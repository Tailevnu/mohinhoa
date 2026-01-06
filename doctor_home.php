<?php
// doctor_home.php
session_start();
include "connection.php";

// Bảo mật: Chỉ Doctor được vào
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$username = $_SESSION['username'];

// --- USE CASE: RECEIVE NOTIFICATIONS ---
// Đếm số cuộc hẹn đang chờ xác nhận (Pending)
$sql_notify = "SELECT COUNT(*) as count FROM appointments WHERE doctor_id = '$doctor_id' AND status = 'Pending'";
$notify_row = mysqli_fetch_assoc(mysqli_query($con, $sql_notify));
$pending_count = $notify_row['count'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .alert { background-color: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px; }
        .alert-warning { background-color: #fff3cd; color: #856404; border-color: #ffeeba; }
        .grid-menu { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; max-width: 800px; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; text-align: center; background: #f8f9fa; }
        .card a { text-decoration: none; font-size: 18px; font-weight: bold; color: #007bff; }
        .card:hover { background: #e2e6ea; }
    </style>
</head>
<body>
    <h1>Cổng thông tin Bác sĩ</h1>
    <p>Xin chào, Bác sĩ <b><?php echo $username; ?></b></p>
    
    <?php if ($pending_count > 0): ?>
        <div class="alert alert-warning">
            <strong>🔔 Thông báo mới:</strong> Bạn có <b><?php echo $pending_count; ?></b> cuộc hẹn mới đang chờ xác nhận! 
            <a href="doctor_appointments.php">Xem ngay</a>
        </div>
    <?php else: ?>
        <div class="alert">Hiện tại không có yêu cầu đặt lịch mới nào.</div>
    <?php endif; ?>

    <hr>
    <h3>Menu Chức năng:</h3>
    <div class="grid-menu">
        <div class="card">
            <a href="doctor_profile.php">👤 Quản lý Hồ sơ<br><small>(Manage Profile)</small></a>
        </div>
        <div class="card">
            <a href="doctor_schedule.php">📅 Quản lý Lịch làm việc<br><small>(Manage Schedule)</small></a>
        </div>
        <div class="card">
            <a href="doctor_appointments.php">✅ Quản lý Cuộc hẹn<br><small>(Manage Appointments)</small></a>
        </div>
        <div class="card">
            <a href="doctor_appointments.php?view=confirmed">📝 Ghi Bệnh Án<br><small>(Medical Records)</small></a>
        </div>
    </div>

    <br><hr>
    <a href="logout.php" style="color: red; font-weight: bold;">Đăng xuất</a>
</body>
</html>