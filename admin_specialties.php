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
    // Cần cẩn thận: Nếu đã có bác sĩ thuộc chuyên khoa này thì không nên xóa ngay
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
<html>
<body>
    <h2>Quản lý Chuyên khoa Y tế</h2>
    <a href="admin_home.php">Quay lại Dashboard</a>
    <hr>

    <h3>Thêm Chuyên khoa Mới</h3>
    <?php if($msg) echo "<p style='color:red'>$msg</p>"; ?>
    <form method="POST">
        <label>Tên Chuyên khoa:</label>
        <input type="text" name="specialty_name" required>
        <label>Mô tả:</label>
        <input type="text" name="description" size="50">
        <button type="submit" name="btn_add">Thêm mới</button>
    </form>

    <h3>Danh sách Chuyên khoa</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Tên Chuyên khoa</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($list)): ?>
        <tr>
            <td><?php echo $row['specialty_id']; ?></td>
            <td><?php echo $row['specialty_name']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td>
                <a href="?del=<?php echo $row['specialty_id']; ?>" onclick="return confirm('Xóa chuyên khoa này?')">Xóa</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>