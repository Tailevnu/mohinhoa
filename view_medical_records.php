<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$patient_id = $_SESSION['patient_id'];

// Join Medical Records -> Appointments (để check patient_id) -> Doctors
$sql = "SELECT m.*, u.username as doctor_name, s.work_date
        FROM medical_records m
        JOIN appointments a ON m.appointment_id = a.appointment_id
        JOIN doctors d ON a.doctor_id = d.doctor_id
        JOIN users u ON d.user_id = u.user_id
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.patient_id = '$patient_id'
        ORDER BY s.work_date DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Hồ sơ Y tế Cá nhân</h2>
    <a href="patient_home.php">Quay lại trang chủ</a>
    <hr>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($rec = mysqli_fetch_assoc($result)): ?>
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <h3>Ngày khám: <?php echo $rec['work_date']; ?></h3>
                <p><b>Bác sĩ phụ trách:</b> <?php echo $rec['doctor_name']; ?></p>
                <p><b>Chẩn đoán (Diagnosis):</b> <?php echo $rec['diagnosis']; ?></p>
                <p><b>Kế hoạch điều trị (Treatment):</b> <?php echo $rec['treatment_plan']; ?></p>
                <p><b>Đơn thuốc (Prescription):</b> <?php echo $rec['prescription']; ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Bạn chưa có hồ sơ bệnh án nào.</p>
    <?php endif; ?>
</body>
</html>