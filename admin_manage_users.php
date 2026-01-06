<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: login.php");

// Xử lý xóa user
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    // Xóa user sẽ tự động xóa trong doctors/patients nhờ ON DELETE CASCADE (nếu đã config DB đúng)
    // Nếu không, cần xóa thủ công bảng con trước. Ở đây giả định DB đã có FK CASCADE.
    mysqli_query($con, "DELETE FROM users WHERE user_id='$del_id'");
    echo "<script>alert('Đã xóa người dùng!'); window.location='admin_manage_users.php';</script>";
}

// Lấy danh sách user và xác định vai trò
$sql = "SELECT u.user_id, u.username, u.email, u.phone, 
        CASE 
            WHEN d.doctor_id IS NOT NULL THEN 'Doctor'
            WHEN p.patient_id IS NOT NULL THEN 'Patient'
            ELSE 'Admin' 
        END as role_name
        FROM users u
        LEFT JOIN doctors d ON u.user_id = d.user_id
        LEFT JOIN patients p ON u.user_id = p.user_id
        ORDER BY u.user_id DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Quản lý Tài khoản Người dùng</h2>
    <a href="admin_home.php">Quay lại Dashboard</a>
    <hr>
    
    <table border="1" cellpadding="10" width="100%">
        <tr style="background: #eee;">
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Vai trò</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td>
                <?php 
                    if($row['role_name'] == 'Doctor') echo "<b style='color:blue'>Bác sĩ</b>";
                    elseif($row['role_name'] == 'Patient') echo "<b style='color:green'>Bệnh nhân</b>";
                    else echo "<b style='color:red'>Admin</b>";
                ?>
            </td>
            <td>
                <?php if($row['role_name'] != 'Admin'): // Không cho xóa Admin chính mình ?>
                    <a href="?delete_id=<?php echo $row['user_id']; ?>" onclick="return confirm('Bạn chắc chắn muốn xóa user này? Dữ liệu liên quan sẽ mất hết!')" style="color:red;">Xóa</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>