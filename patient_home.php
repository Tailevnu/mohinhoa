<?php
// patient_home.php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$username = $_SESSION['username'];

// -- CHỨC NĂNG: RECEIVE NOTIFICATIONS --
// Tìm các cuộc hẹn sắp diễn ra trong 24h tới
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
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .alert { background-color: #fff3cd; color: #856404; padding: 10px; margin-bottom: 20px; border: 1px solid #ffeeba; border-radius: 5px;}
        .menu-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; max-width: 800px; }
        .menu-item { border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 8px; background: #f9f9f9; }
        .menu-item a { text-decoration: none; color: #007bff; font-weight: bold; font-size: 18px; }
        .menu-item:hover { background: #e9ecef; }
    </style>
</head>
<body>
    <h1>Xin chào, <?php echo $username; ?></h1>
    
    <?php if (mysqli_num_rows($notifications) > 0): ?>
        <div class="alert">
            <strong>🔔 Thông báo:</strong> Bạn có cuộc hẹn sắp tới!
            <ul>
                <?php while ($notif = mysqli_fetch_assoc($notifications)): ?>
                    <li>
                        Bác sĩ: <b><?php echo $notif['doctor_name']; ?></b> vào lúc 
                        <?php echo $notif['start_time'] . " ngày " . $notif['work_date']; ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    <?php else: ?>
        <p><i>Không có thông báo mới.</i></p>
    <?php endif; ?>

    <hr>
    
    <h3>Menu Chức năng:</h3>
    <div class="menu-grid">
        <div class="menu-item">
            <a href="patient_profile.php">👤 Quản lý Hồ sơ<br><small>(Manage Profile)</small></a>
        </div>
        <div class="menu-item">
            <a href="search_doctor.php">🔍 Tìm Bác sĩ & Đặt lịch<br><small>(Search & Book)</small></a>
        </div>
        <div class="menu-item">
            <a href="appointment_history.php">📅 Lịch sử Cuộc hẹn<br><small>(View History)</small></a>
        </div>
        <div class="menu-item">
            <a href="view_medical_records.php">📂 Hồ sơ Y tế<br><small>(View Medical Records)</small></a>
        </div>
    </div>

    <br><hr>
    <a href="logout.php" style="color: red; font-weight: bold;">Đăng xuất</a>
</body>
</html>