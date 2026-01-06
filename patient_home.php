<?php
// patient_home.php
session_start();
include "connection.php";

// 1. Kiểm tra đăng nhập và quyền hạn
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$username = $_SESSION['username'];

// 2. Lấy thông báo: Các cuộc hẹn đã duyệt (Confirmed) sắp diễn ra trong 24h tới
$sql_notify = "SELECT a.*, u.username as doctor_name, s.work_date, s.start_time 
               FROM appointments a
               JOIN doctors d ON a.doctor_id = d.doctor_id
               JOIN users u ON d.user_id = u.user_id
               JOIN schedules s ON a.schedule_id = s.schedule_id
               WHERE a.patient_id = '$patient_id' 
               AND a.status = 'Confirmed'
               AND CONCAT(s.work_date, ' ', s.start_time) BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 1 DAY)";
$notifications = mysqli_query($con, $sql_notify);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Patient Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">HOSPITAL SYSTEM</div>
        
        <div class="nav-links">
            <a href="patient_home.php">🏠 Trang chủ</a>
            <a href="patient_profile.php">👤 Hồ sơ</a>
            <a href="search_doctor.php">🔍 Tìm Bác sĩ</a>
            <a href="appointment_history.php">📅 Lịch sử khám</a>
            <a href="view_medical_records.php">📂 Hồ sơ bệnh án</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <div style="margin-bottom: 20px;">
        <h2 style="color: #007bff;">Xin chào, <?php echo $username; ?> 👋</h2>
        <p style="color: #666;">Chào mừng bạn quay trở lại. Hãy theo dõi sức khỏe của mình nhé.</p>
    </div>
    
    <?php if (mysqli_num_rows($notifications) > 0): ?>
        <div class="notification-box">
            <div class="notification-header">
                <span style="font-size: 24px;">🔔</span>
                <h3>Lịch hẹn sắp tới (24h)</h3>
            </div>
            
            <ul class="notif-list">
                <?php while ($notif = mysqli_fetch_assoc($notifications)): ?>
                    <li class="notif-item">
                        <div style="flex: 1;">
                            <span style="color: #555;">Bạn có lịch khám với:</span><br>
                            <span class="notif-doctor">Bác sĩ <?php echo $notif['doctor_name']; ?></span>
                        </div>
                        <div style="text-align: right;">
                            <div class="notif-time">
                                ⏰ <?php echo date("H:i", strtotime($notif['start_time'])); ?>
                            </div>
                            <small style="display:block; margin-top:5px; font-weight:bold; color:#e65100;">
                                <?php echo date("d/m/Y", strtotime($notif['work_date'])); ?>
                            </small>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert" style="background-color: #f8f9fa; border: 1px dashed #ccc; color: #6c757d; text-align: center; margin-bottom: 30px;">
            🎉 Bạn không có lịch hẹn nào cần chú ý trong hôm nay.
        </div>
    <?php endif; ?>

    <hr>
    
    <h3>Dịch vụ của bạn:</h3>
    <div class="grid-menu">
        <div class="card">
            <a href="search_doctor.php">
                🔍 Tìm Bác sĩ & Đặt lịch<br>
                <small>Xem danh sách bác sĩ giỏi</small>
            </a>
        </div>
        <div class="card">
            <a href="appointment_history.php">
                📅 Lịch sử khám bệnh<br>
                <small>Theo dõi trạng thái cuộc hẹn</small>
            </a>
        </div>
        <div class="card">
            <a href="view_medical_records.php">
                📂 Hồ sơ Bệnh án<br>
                <small>Xem đơn thuốc và chẩn đoán</small>
            </a>
        </div>
        <div class="card">
            <a href="patient_profile.php">
                👤 Hồ sơ Cá nhân<br>
                <small>Cập nhật thông tin liên hệ</small>
            </a>
        </div>
    </div>

</body>
</html>