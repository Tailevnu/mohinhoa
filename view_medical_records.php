<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$patient_id = $_SESSION['patient_id'];

// Lấy hồ sơ bệnh án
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
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ Y tế</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">HOSPITAL SYSTEM</div>
        <div class="nav-links">
            <a href="patient_home.php">🏠 Trang chủ</a>
            <a href="patient_profile.php">👤 Hồ sơ cá nhân</a>
            <a href="search_doctor.php">🔍 Tìm Bác sĩ</a>
            <a href="appointment_history.php">📅 Lịch sử khám</a>
            <a href="view_medical_records.php">📂 Hồ sơ bệnh án</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Hồ sơ Y tế / Bệnh án</h2>
    <hr>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="grid-menu" style="grid-template-columns: 1fr;"> <?php while ($rec = mysqli_fetch_assoc($result)): ?>
            <div class="card" style="text-align: left; align-items: flex-start;">
                <h3 style="color: #007bff; margin-top: 0;">📅 Ngày khám: <?php echo date("d/m/Y", strtotime($rec['work_date'])); ?></h3>
                <p><b>👨‍⚕️ Bác sĩ phụ trách:</b> <?php echo $rec['doctor_name']; ?></p>
                <hr style="width:100%; margin:10px 0;">
                <p><b>🔍 Chẩn đoán:</b> <?php echo $rec['diagnosis']; ?></p>
                <p><b>💊 Kế hoạch điều trị:</b> <?php echo $rec['treatment_plan']; ?></p>
                <p><b>📝 Đơn thuốc:</b> <pre style="font-family:inherit; background:#f8f9fa; padding:10px; border-radius:5px;"><?php echo $rec['prescription']; ?></pre></p>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Bạn chưa có hồ sơ bệnh án nào. Hồ sơ sẽ xuất hiện sau khi bạn hoàn thành cuộc khám với bác sĩ.
        </div>
    <?php endif; ?>
</body>
</html>