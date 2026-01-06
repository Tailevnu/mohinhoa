<?php
// admin_home.php
session_start();
include "connection.php";

// Bảo mật: Chỉ Admin được vào
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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

    <div class="alert" style="background-color: #e9ecef; border-left: 5px solid #007bff;">
        <h2>Xin chào, Quản Trị Viên <?php echo $username; ?></h2>
        <p>Chào mừng trở lại hệ thống quản lý bệnh viện.</p>
    </div>

    <h3>Truy cập nhanh:</h3>
    <div class="grid-menu">
        <div class="card">
            <a href="admin_manage_users.php">
                👥 Quản lý Người dùng<br>
                <small>Thêm, xóa tài khoản Bác sĩ/Bệnh nhân</small>
            </a>
        </div>
        <div class="card">
            <a href="admin_specialties.php">
                🏥 Quản lý Chuyên khoa<br>
                <small>Thêm sửa xóa danh mục khám</small>
            </a>
        </div>
        <div class="card">
            <a href="admin_appointments.php">
                📅 Giám sát Lịch hẹn<br>
                <small>Xem tất cả cuộc hẹn trong hệ thống</small>
            </a>
        </div>
        <div class="card">
            <a href="admin_reports.php">
                📊 Báo cáo & Thống kê<br>
                <small>Xem số liệu tổng quan</small>
            </a>
        </div>
    </div>

</body>
</html>