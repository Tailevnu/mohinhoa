<?php
session_start();
include "connection.php";
if (!isset($_SESSION['doctor_id'])) header("Location: login.php");

$appt_id = $_GET['appt_id'];
$msg = "";

// Kiểm tra xem đã có bệnh án chưa
$check_sql = "SELECT * FROM medical_records WHERE appointment_id = '$appt_id'";
$check_res = mysqli_query($con, $check_sql);
$record = mysqli_fetch_assoc($check_res);
$is_update = ($record) ? true : false;

// Xử lý lưu bệnh án
if (isset($_POST['btn_save'])) {
    $diagnosis = mysqli_real_escape_string($con, $_POST['diagnosis']);
    $treatment = mysqli_real_escape_string($con, $_POST['treatment_plan']);
    $prescription = mysqli_real_escape_string($con, $_POST['prescription']);

    if ($is_update) {
        // Update
        $sql = "UPDATE medical_records SET diagnosis='$diagnosis', treatment_plan='$treatment', prescription='$prescription' 
                WHERE appointment_id='$appt_id'";
        mysqli_query($con, $sql);
        $msg = "Đã cập nhật bệnh án!";
    } else {
        // Insert mới
        $sql = "INSERT INTO medical_records (appointment_id, diagnosis, treatment_plan, prescription) 
                VALUES ('$appt_id', '$diagnosis', '$treatment', '$prescription')";
        mysqli_query($con, $sql);
        
        // Sau khi tạo bệnh án, update trạng thái cuộc hẹn thành 'Completed'
        mysqli_query($con, "UPDATE appointments SET status='Completed' WHERE appointment_id='$appt_id'");
        
        $msg = "Đã lưu bệnh án và Hoàn thành cuộc hẹn!";
        $is_update = true; // Chuyển sang chế độ xem/sửa
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Hồ sơ Bệnh án (Appointment ID: <?php echo $appt_id; ?>)</h2>
    <a href="doctor_appointments.php">Quay lại danh sách</a>
    <hr>
    <?php if($msg) echo "<h3 style='color:green'>$msg</h3>"; ?>

    <form method="POST">
        <label><b>Chẩn đoán (Diagnosis):</b></label><br>
        <textarea name="diagnosis" rows="3" cols="60" required><?php echo $is_update ? $record['diagnosis'] : ''; ?></textarea><br><br>
        
        <label><b>Kế hoạch điều trị (Treatment Plan):</b></label><br>
        <textarea name="treatment_plan" rows="3" cols="60"><?php echo $is_update ? $record['treatment_plan'] : ''; ?></textarea><br><br>
        
        <label><b>Đơn thuốc (Prescription):</b></label><br>
        <textarea name="prescription" rows="3" cols="60"><?php echo $is_update ? $record['prescription'] : ''; ?></textarea><br><br>
        
        <button type="submit" name="btn_save" style="background:blue; color:white; padding:10px;">
            <?php echo $is_update ? "Cập nhật Bệnh án" : "Lưu & Hoàn thành Khám"; ?>
        </button>
    </form>
</body>
</html>