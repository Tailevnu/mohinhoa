<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$search = "";
if (isset($_GET['keyword'])) {
    $search = mysqli_real_escape_string($con, $_GET['keyword']);
}

// Query tìm bác sĩ kết hợp chuyên khoa
$sql = "SELECT d.doctor_id, u.username, s.specialty_name, d.experience_years, d.consultation_fee
        FROM doctors d
        JOIN users u ON d.user_id = u.user_id
        JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE u.username LIKE '%$search%' OR s.specialty_name LIKE '%$search%'";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm Bác sĩ</title>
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

    <h2>Tìm kiếm Bác sĩ & Đặt lịch</h2>
    <hr>
    
    <form method="GET" style="display:flex; gap:10px; align-items:center; background:none; padding:0; box-shadow:none;">
        <input type="text" name="keyword" placeholder="Nhập tên bác sĩ hoặc chuyên khoa..." value="<?php echo $search; ?>" style="margin-bottom:0; flex:1;">
        <button type="submit" style="margin-bottom:0;">🔍 Tìm kiếm</button>
    </form>
    
    <table border="1" cellpadding="10" style="margin-top: 20px;">
        <tr>
            <th style="width: 20%;">Bác sĩ</th>
            <th style="width: 20%;">Chuyên khoa</th>
            <th style="width: 20%;">Kinh nghiệm</th>
            <th style="width: 25%;">Phí khám</th>
            <th style="width: 30%;">Hành động</th>

        </tr>
        <?php while ($doc = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>BS. <?php echo $doc['username']; ?></td>
            <td><?php echo $doc['specialty_name']; ?></td>
            <td><?php echo $doc['experience_years']; ?> năm</td>
            <td><?php echo number_format($doc['consultation_fee']); ?> VNĐ</td>
            <td>
                <a href="book_appointment.php?doctor_id=<?php echo $doc['doctor_id']; ?>" class="btn">Đặt lịch ngay</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>