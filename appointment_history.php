<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$patient_id = $_SESSION['patient_id'];

// Lấy lịch sử, join để lấy tên bác sĩ và giờ
$sql = "SELECT a.status as appt_status, a.booking_date, 
               u.username as doctor_name, 
               s.work_date, s.start_time, s.end_time
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        JOIN users u ON d.user_id = u.user_id
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.patient_id = '$patient_id'
        ORDER BY a.booking_date DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử cuộc hẹn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">HOSPITAL SYSTEM</div>
        <div class="nav-links">
            <a href="patient_home.php">🏠 Trang chủ</a>
            <a href="patient_profile.php">👤 Hồ sơ</a>
            <a href="search_doctor.php">🔍 Tìm Bác sĩ</a>
            <a href="appointment_history.php">📅 Lịch sử</a>
            <a href="view_medical_records.php">📂 Bệnh án</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Lịch sử Cuộc hẹn của bạn</h2>
    <hr>
    
    <table>
        <thead>
            <tr>
                <th style="width: 30%;">Ngày đặt</th>
                <th style="width: 25%;">Bác sĩ phụ trách</th>
                <th style="width: 35%;">Thời gian khám</th>
                <th style="width: 30%;">Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo date("H:i - d/m/Y", strtotime($row['booking_date'])); ?></td>
                    <td><b>BS. <?php echo $row['doctor_name']; ?></b></td>
                    <td>
                        <span style="color:#007bff; font-weight:bold;"><?php echo $row['start_time']; ?></span> <br> 
                        Ngày <?php echo date("d/m/Y", strtotime($row['work_date'])); ?>
                    </td>
                    <td>
                        <?php 
                            $st = $row['appt_status'];
                            if($st == 'Pending') echo "<span style='color:orange; font-weight:bold'>Chờ xác nhận</span>";
                            elseif($st == 'Confirmed') echo "<span style='color:green; font-weight:bold'>Đã xác nhận</span>";
                            elseif($st == 'Completed') echo "<span style='color:blue; font-weight:bold'>Đã khám xong</span>";
                            elseif($st == 'Cancelled') echo "<span style='color:red; font-weight:bold'>Đã hủy</span>";
                            else echo $st;
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Bạn chưa có cuộc hẹn nào. <a href="search_doctor.php">Đặt lịch ngay</a></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>