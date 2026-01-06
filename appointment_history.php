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
<html>
<body>
    <h2>Lịch sử Cuộc hẹn</h2>
    <a href="patient_home.php">Quay lại trang chủ</a>
    <hr>
    
    <table border="1" cellpadding="10" width="100%">
        <tr>
            <th>Ngày đặt</th>
            <th>Bác sĩ</th>
            <th>Lịch khám</th>
            <th>Trạng thái</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['doctor_name']; ?></td>
            <td>
                <?php echo $row['start_time'] . ' - ' . $row['work_date']; ?>
            </td>
            <td>
                <?php 
                    if($row['appt_status'] == 'Pending') echo "<span style='color:orange'>Chờ xác nhận</span>";
                    elseif($row['appt_status'] == 'Confirmed') echo "<span style='color:green'>Đã xác nhận</span>";
                    elseif($row['appt_status'] == 'Cancelled') echo "<span style='color:red'>Đã hủy</span>";
                    else echo $row['appt_status'];
                ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>