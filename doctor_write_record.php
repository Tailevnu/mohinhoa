<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') header("Location: login.php");

$appt_id = $_GET['appt_id'];
$msg = "";

// Kiểm tra bệnh án
$check_sql = "SELECT * FROM medical_records WHERE appointment_id = '$appt_id'";
$check_res = mysqli_query($con, $check_sql);
$record = mysqli_fetch_assoc($check_res);
$is_update = ($record) ? true : false;

// Lưu
if (isset($_POST['btn_save'])) {
    $diagnosis = mysqli_real_escape_string($con, $_POST['diagnosis']);
    $treatment = mysqli_real_escape_string($con, $_POST['treatment_plan']);
    $prescription = mysqli_real_escape_string($con, $_POST['prescription']);

    if ($is_update) {
        $sql = "UPDATE medical_records SET diagnosis='$diagnosis', treatment_plan='$treatment', prescription='$prescription' 
                WHERE appointment_id='$appt_id'";
        mysqli_query($con, $sql);
        $msg = "Đã cập nhật hồ sơ bệnh án!";
    } else {
        $sql = "INSERT INTO medical_records (appointment_id, diagnosis, treatment_plan, prescription, created_at) 
                VALUES ('$appt_id', '$diagnosis', '$treatment', '$prescription', NOW())";
        mysqli_query($con, $sql);
        
        // Hoàn thành cuộc hẹn
        mysqli_query($con, "UPDATE appointments SET status='Completed' WHERE appointment_id='$appt_id'");
        
        echo "<script>alert('Đã lưu bệnh án và Hoàn thành cuộc hẹn!'); window.location.href='doctor_appointments.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Ghi Bệnh Án</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">DOCTOR PORTAL</div>
        <div class="nav-links">
            <a href="doctor_home.php">🏠 Dashboard</a>
            <a href="doctor_appointments.php">⬅️ Quay lại DS</a>
        </div>
    </nav>

    <h2>Hồ sơ Bệnh án (Mã: #<?php echo $appt_id; ?>)</h2>
    <hr>
    <?php if($msg) echo "<p class='alert alert-warning' style='color:green; border-color:green; background:#e8f5e9'>$msg</p>"; ?>

    <form method="POST">
        <label><b>Chẩn đoán (Diagnosis):</b></label>
        <textarea name="diagnosis" rows="3" required placeholder="Nhập kết quả chẩn đoán..."><?php echo $is_update ? $record['diagnosis'] : ''; ?></textarea>
        
        <label><b>Kế hoạch điều trị (Treatment Plan):</b></label>
        <textarea name="treatment_plan" rows="3" placeholder="Lời dặn, tái khám..."><?php echo $is_update ? $record['treatment_plan'] : ''; ?></textarea>
        
        <label><b>Đơn thuốc (Prescription):</b></label>
        <textarea name="prescription" rows="5" placeholder="Tên thuốc, liều lượng..."><?php echo $is_update ? $record['prescription'] : ''; ?></textarea>
        
        <button type="submit" name="btn_save" style="margin-top:15px;">
            <?php echo $is_update ? "Cập nhật Bệnh án" : "💾 Lưu & Hoàn thành Khám"; ?>
        </button>
    </form>
</body>
</html>