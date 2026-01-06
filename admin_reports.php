<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: login.php");

// 1. Tổng số liệu
$total_patients = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as c FROM patients"))['c'];
$total_doctors = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as c FROM doctors"))['c'];
$total_appts = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as c FROM appointments"))['c'];

// 2. Thống kê trạng thái cuộc hẹn
$stats_sql = "SELECT status, COUNT(*) as count FROM appointments GROUP BY status";
$stats_res = mysqli_query($con, $stats_sql);

// 3. Thống kê Bác sĩ theo Chuyên khoa
$spec_sql = "SELECT s.specialty_name, COUNT(d.doctor_id) as count 
             FROM specialties s 
             LEFT JOIN doctors d ON s.specialty_id = d.specialty_id 
             GROUP BY s.specialty_name";
$spec_res = mysqli_query($con, $spec_sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo hệ thống</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">ADMIN PORTAL</div>
        <div class="nav-links">
            <a href="admin_home.php">🏠 Dashboard</a>
            <a href="admin_manage_users.php">👥 Người dùng</a>
            <a href="admin_specialties.php">🏥 Chuyên khoa</a>
            <a href="admin_appointments.php">📅 Lịch hẹn</a>
            <a href="admin_reports.php">📊 Báo cáo</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Báo cáo Hệ thống & Thống kê</h2>
    <hr>
    
    <div class="grid-menu" style="margin-bottom: 40px;">
        <div class="card" style="background: #e3f2fd; border-color: #90caf9;">
            <h3 style="color: #0d47a1;">Bệnh Nhân</h3>
            <h1 style="font-size: 3em; margin: 10px 0; color: #1565c0;"><?php echo $total_patients; ?></h1>
        </div>
        <div class="card" style="background: #e8f5e9; border-color: #a5d6a7;">
            <h3 style="color: #1b5e20;">Bác Sĩ</h3>
            <h1 style="font-size: 3em; margin: 10px 0; color: #2e7d32;"><?php echo $total_doctors; ?></h1>
        </div>
        <div class="card" style="background: #fff3e0; border-color: #ffcc80;">
            <h3 style="color: #e65100;">Tổng Cuộc Hẹn</h3>
            <h1 style="font-size: 3em; margin: 10px 0; color: #ef6c00;"><?php echo $total_appts; ?></h1>
        </div>
    </div>
    
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 300px;">
            <h3>Trạng thái Cuộc hẹn</h3>
            <table>
                <thead>
                    <tr>
                        <th>Trạng thái</th>
                        <th>Số lượng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($stats_res)): ?>
                    <tr>
                        <td><?php echo $row['status']; ?></td>
                        <td style="font-weight:bold;"><?php echo $row['count']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <h3>Bác sĩ theo Chuyên khoa</h3>
            <table>
                <thead>
                    <tr>
                        <th>Chuyên khoa</th>
                        <th>Số lượng Bác sĩ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($spec_res)): ?>
                    <tr>
                        <td><?php echo $row['specialty_name']; ?></td>
                        <td style="font-weight:bold;"><?php echo $row['count']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>