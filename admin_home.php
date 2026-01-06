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
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .grid-menu { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; max-width: 800px; margin-top: 20px; }
        .card { border: 1px solid #ddd; padding: 30px; border-radius: 8px; text-align: center; background: #f8f9fa; box-shadow: 2px 2px 5px rgba(0,0,0,0.1); }
        .card a { text-decoration: none; font-size: 20px; font-weight: bold; color: #dc3545; display: block; }
        .card:hover { background: #e2e6ea; }
        .welcome { background-color: #e9ecef; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="welcome">
        <h1>Xin chào Quản Trị Viên (<?php echo $username; ?>)</h1>
        <p>Hệ thống quản lý đặt lịch khám bệnh.</p>
    </div>

    <div class="grid-menu">
        <div class="card">
            <a href="admin_manage_users.php">👥 Quản lý Người dùng<br><small>(Manage Users)</small></a>
        </div>
        <div class="card">
            <a href="admin_specialties.php">🏥 Quản lý Chuyên khoa<br><small>(Manage Specialties)</small></a>
        </div>
        <div class="card">
            <a href="admin_appointments.php">📅 Giám sát Lịch hẹn<br><small>(Monitor Appointments)</small></a>
        </div>
        <div class="card">
            <a href="admin_reports.php">📊 Báo cáo & Thống kê<br><small>(System Reports)</small></a>
        </div>
    </div>

    <br><hr>
    <a href="logout.php" style="color: red; font-weight: bold;">Đăng xuất</a>
</body>
</html>