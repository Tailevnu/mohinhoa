<?php
session_start();
include "connection.php";
if (!isset($_SESSION['doctor_id'])) header("Location: login.php");

$doctor_id = $_SESSION['doctor_id'];

// --- XỬ LÝ HÀNH ĐỘNG ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $appt_id = $_GET['id'];
    $action = $_GET['action']; // confirm hoặc cancel

    if ($action == 'confirm') {
        mysqli_query($con, "UPDATE appointments SET status='Confirmed' WHERE appointment_id='$appt_id'");
        echo "<script>alert('Đã xác nhận cuộc hẹn!'); window.location='doctor_appointments.php';</script>";
    } 
    elseif ($action == 'cancel') {
        // Nếu hủy, phải trả lại slot trống cho bảng schedules
        // 1. Lấy schedule_id
        $get_sch = mysqli_fetch_assoc(mysqli_query($con, "SELECT schedule_id FROM appointments WHERE appointment_id='$appt_id'"));
        $sch_id = $get_sch['schedule_id'];
        
        // 2. Cập nhật appointment -> Cancelled
        mysqli_query($con, "UPDATE appointments SET status='Cancelled' WHERE appointment_id='$appt_id'");
        
        // 3. Cập nhật schedule -> is_available = 1
        mysqli_query($con, "UPDATE schedules SET is_available=1 WHERE schedule_id='$sch_id'");
        
        echo "<script>alert('Đã hủy cuộc hẹn và mở lại slot!'); window.location='doctor_appointments.php';</script>";
    }
}

// Lấy danh sách cuộc hẹn
$sql = "SELECT a.*, u.username as patient_name, u.phone, p.gender, p.dob, s.work_date, s.start_time
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.doctor_id = '$doctor_id'
        ORDER BY a.status ASC, s.work_date DESC"; // Pending lên đầu
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Quản lý Cuộc hẹn</h2>
    <a href="doctor_home.php">Quay lại trang chủ</a>
    <hr>
    
    <table border="1" cellpadding="10" width="100%">
        <tr>
            <th>Ngày giờ khám</th>
            <th>Bệnh nhân</th>
            <th>Thông tin</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>
                <?php echo $row['start_time']; ?><br>
                <b><?php echo $row['work_date']; ?></b>
            </td>
            <td><?php echo $row['patient_name']; ?></td>
            <td>
                SĐT: <?php echo $row['phone']; ?><br>
                Giới tính: <?php echo $row['gender']; ?>
            </td>
            <td>
                <?php 
                    $st = $row['status'];
                    if($st=='Pending') echo "<span style='color:orange; font-weight:bold'>Chờ xác nhận</span>";
                    elseif($st=='Confirmed') echo "<span style='color:green; font-weight:bold'>Đã xác nhận</span>";
                    elseif($st=='Completed') echo "<span style='color:blue; font-weight:bold'>Đã khám xong</span>";
                    else echo "<span style='color:red'>$st</span>";
                ?>
            </td>
            <td>
                <?php if ($st == 'Pending'): ?>
                    <a href="?action=confirm&id=<?php echo $row['appointment_id']; ?>">✅ Xác nhận</a> | 
                    <a href="?action=cancel&id=<?php echo $row['appointment_id']; ?>" onclick="return confirm('Bạn chắc chắn muốn hủy?')">❌ Hủy</a>
                <?php elseif ($st == 'Confirmed'): ?>
                    <a href="doctor_write_record.php?appt_id=<?php echo $row['appointment_id']; ?>">📝 Ghi Bệnh Án (Khám)</a>
                <?php elseif ($st == 'Completed'): ?>
                    <a href="doctor_write_record.php?appt_id=<?php echo $row['appointment_id']; ?>">Xem lại bệnh án</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>