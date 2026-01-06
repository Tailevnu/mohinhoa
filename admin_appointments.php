<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: login.php");

// Lấy tất cả cuộc hẹn kèm thông tin chi tiết
$sql = "SELECT a.*, 
               u_pat.username as patient_name, 
               u_doc.username as doctor_name, 
               s.work_date, s.start_time
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u_pat ON p.user_id = u_pat.user_id
        JOIN doctors d ON a.doctor_id = d.doctor_id
        JOIN users u_doc ON d.user_id = u_doc.user_id
        JOIN schedules s ON a.schedule_id = s.schedule_id
        ORDER BY s.work_date DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giám sát Lịch hẹn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">ADMIN PORTAL</div>
        <div class="nav-links">
            <a href="admin_home.php">🏠 Dashboard</a>
            <a href="admin_manage_users.php">👥 Người dùng</a>
            <a href="admin_specialties.php">🏥 Chuyên khoa</a>
            <a href="admin_appointments.php">📅 Lịch hẹn</a>
            <a href="admin_reports.php">📊 Báo cáo</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Giám sát Hoạt động Đặt lịch (Toàn hệ thống)</h2>
    <hr>
    
    <table>
        <thead>
            <tr>
                <th>Mã</th>
                <th>Thời gian khám</th>
                <th>Bệnh nhân</th>
                <th>Bác sĩ</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>#<?php echo $row['appointment_id']; ?></td>
                <td>
                    <b><?php echo $row['start_time']; ?></b><br>
                    <?php echo date("d/m/Y", strtotime($row['work_date'])); ?>
                </td>
                <td><?php echo $row['patient_name']; ?></td>
                <td><?php echo $row['doctor_name']; ?></td>
                <td><?php echo $row['booking_date']; ?></td>
                <td>
                    <?php 
                       $st = $row['status'];
                       $color = ($st=='Confirmed') ? 'green' : (($st=='Cancelled') ? 'red' : 'orange');
                       echo "<span style='color:$color; font-weight:bold'>$st</span>";
                    ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>