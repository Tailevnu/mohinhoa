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
<html>
<body>
    <h2>Giám sát Hoạt động Đặt lịch (Toàn hệ thống)</h2>
    <a href="admin_home.php">Quay lại Dashboard</a>
    <hr>
    
    <table border="1" cellpadding="10" width="100%">
        <tr style="background: #e9ecef;">
            <th>Mã hẹn</th>
            <th>Ngày giờ</th>
            <th>Bệnh nhân</th>
            <th>Bác sĩ</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>#<?php echo $row['appointment_id']; ?></td>
            <td><?php echo $row['start_time'] . " - " . $row['work_date']; ?></td>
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
    </table>
</body>
</html>