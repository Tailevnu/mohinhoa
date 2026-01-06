<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: login.php");

$msg = "";

// Thêm chuyên khoa mới
if (isset($_POST['btn_add'])) {
    $name = mysqli_real_escape_string($con, $_POST['specialty_name']);
    $desc = mysqli_real_escape_string($con, $_POST['description']);
    
    $check = mysqli_query($con, "SELECT * FROM specialties WHERE specialty_name = '$name'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Lỗi: Chuyên khoa này đã tồn tại!";
    } else {
        mysqli_query($con, "INSERT INTO specialties (specialty_name, description) VALUES ('$name', '$desc')");
        $msg = "Thêm thành công!";
    }
}

// Xóa chuyên khoa
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $sql_del = "DELETE FROM specialties WHERE specialty_id='$id'";
    if (mysqli_query($con, $sql_del)) {
        echo "<script>alert('Đã xóa chuyên khoa!'); window.location='admin_specialties.php';</script>";
    } else {
        echo "<script>alert('Không thể xóa! Có thể đang có Bác sĩ thuộc chuyên khoa này.'); window.location='admin_specialties.php';</script>";
    }
}

$list = mysqli_query($con, "SELECT * FROM specialties");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Chuyên khoa</title>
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

    <div style="display: flex; gap: 40px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <h3>Thêm Chuyên khoa Mới</h3>
            <?php if($msg) echo "<p class='alert alert-warning'>$msg</p>"; ?>
            
            <form method="POST">
                <label>Tên Chuyên khoa:</label>
                <input type="text" name="specialty_name" required placeholder="Ví dụ: Nội khoa, Nhi khoa...">
                
                <label>Mô tả ngắn:</label>
                <textarea name="description" rows="3"></textarea>
                
                <button type="submit" name="btn_add" style="width:100%">+ Thêm mới</button>
            </form>
        </div>

        <div style="flex: 2; min-width: 300px;">
            <h3>Danh sách hiện có</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên Chuyên khoa</th>
                        <th>Mô tả</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($list)): ?>
                    <tr>
                        <td><?php echo $row['specialty_id']; ?></td>
                        <td><b><?php echo $row['specialty_name']; ?></b></td>
                        <td><?php echo $row['description']; ?></td>
                        <td>
                            <a href="?del=<?php echo $row['specialty_id']; ?>" onclick="return confirm('Xóa chuyên khoa này?')" style="color:red">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>