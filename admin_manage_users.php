<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: login.php");

// Xử lý xóa user
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    mysqli_query($con, "DELETE FROM users WHERE user_id='$del_id'");
    echo "<script>alert('Đã xóa người dùng!'); window.location='admin_manage_users.php';</script>";
}

// Lấy danh sách user
$sql = "SELECT * FROM users ORDER BY user_id DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng</title>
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

    <h2>Quản lý Tài khoản Người dùng</h2>
    <hr>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên hiển thị</th>
                <th>Email (Đăng nhập)</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['user_id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td>
                    <?php 
                        $r = $row['role'];
                        if($r == 'doctor') echo "<span style='color:blue; font-weight:bold'>Bác sĩ</span>";
                        elseif($r == 'patient') echo "<span style='color:green; font-weight:bold'>Bệnh nhân</span>";
                        else echo "<span style='color:red; font-weight:bold'>Admin</span>";
                    ?>
                </td>
                <td>
                    <?php if($row['role'] != 'admin'): ?>
                        <a href="?delete_id=<?php echo $row['user_id']; ?>" onclick="return confirm('Xóa user này sẽ mất hết dữ liệu liên quan! Bạn chắc chứ?')" style="color:red; font-weight:bold;">🗑 Xóa</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>