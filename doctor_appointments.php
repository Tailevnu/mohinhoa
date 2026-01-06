<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') header("Location: login.php");

$doctor_id = isset($_SESSION['doctor_id']) ? $_SESSION['doctor_id'] : 0;

// Xử lý Duyệt/Hủy
if (isset($_GET['action']) && isset($_GET['id'])) {
    $appt_id = $_GET['id'];
    $action = $_GET['action']; 
    if ($action == 'confirm') {
        mysqli_query($con, "UPDATE appointments SET status='Confirmed' WHERE appointment_id='$appt_id'");
        echo "<script>window.location='doctor_appointments.php';</script>";
    } elseif ($action == 'cancel') {
        $get_sch = mysqli_fetch_assoc(mysqli_query($con, "SELECT schedule_id FROM appointments WHERE appointment_id='$appt_id'"));
        $sch_id = $get_sch['schedule_id'];
        mysqli_query($con, "UPDATE appointments SET status='Cancelled' WHERE appointment_id='$appt_id'");
        mysqli_query($con, "UPDATE schedules SET is_available=1 WHERE schedule_id='$sch_id'");
        echo "<script>window.location='doctor_appointments.php';</script>";
    }
}

$sql = "SELECT a.*, u.username as patient_name, u.phone, p.gender, p.dob, s.work_date, s.start_time
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.doctor_id = '$doctor_id'
        ORDER BY FIELD(a.status, 'Pending', 'Confirmed', 'Completed', 'Cancelled'), s.work_date DESC"; 
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Cuộc hẹn</title>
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
    <h2>Quản lý Danh sách Cuộc hẹn</h2>
    <hr>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Lịch khám</th>
                <th style="width: 20%;">Bệnh nhân</th>
                <th style="width: 25%;">Thông tin liên hệ</th>
                <th style="width: 25%;">Trạng thái</th>
                <th style="width: 20%;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><b style="color:#007bff"><?php echo $row['start_time']; ?></b><br><?php echo date("d/m/Y", strtotime($row['work_date'])); ?></td>
                <td><b><?php echo $row['patient_name']; ?></b><br><small>NS: <?php echo $row['dob']; ?></small></td>
                <td>Phone: <?php echo $row['phone']; ?><br>Giới tính: <?php echo $row['gender']; ?></td>
                <td>
                    <?php 
                        $st = $row['status'];
                        if($st=='Pending') echo "<span style='color:orange; font-weight:bold'>Chờ duyệt</span>";
                        elseif($st=='Confirmed') echo "<span style='color:green; font-weight:bold'>Đã xác nhận</span>";
                        elseif($st=='Completed') echo "<span style='color:blue; font-weight:bold'>Đã khám</span>";
                        else echo "<span style='color:red; font-weight:bold'>$st</span>";
                    ?>
                </td>
                <td>
                    <?php if ($st == 'Pending'): ?>
                        <a href="?action=confirm&id=<?php echo $row['appointment_id']; ?>" class="btn" style="padding:5px 10px; background:green;">✅ Duyệt</a> 
                        <a href="?action=cancel&id=<?php echo $row['appointment_id']; ?>" class="btn" style="padding:5px 10px; background:red;">❌ Hủy</a>
                    <?php elseif ($st == 'Confirmed'): ?>
                        <a href="doctor_write_record.php?appt_id=<?php echo $row['appointment_id']; ?>" class="btn">📝 Khám bệnh</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>