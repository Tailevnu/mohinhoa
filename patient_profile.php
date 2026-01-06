<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$msg = "";

// Xử lý cập nhật
if (isset($_POST['btn_update'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    
    // Cập nhật bảng users
    mysqli_query($con, "UPDATE users SET email='$email', phone='$phone' WHERE user_id='$user_id'");
    // Cập nhật bảng patients
    mysqli_query($con, "UPDATE patients SET address='$address' WHERE user_id='$user_id'");
    
    $msg = "Cập nhật thành công!";
}

// Lấy thông tin hiện tại
$query = "SELECT u.username, u.email, u.phone, p.dob, p.gender, p.address 
          FROM users u JOIN patients p ON u.user_id = p.user_id 
          WHERE u.user_id = '$user_id'";
$row = mysqli_fetch_assoc(mysqli_query($con, $query));
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Quản lý Hồ sơ Cá nhân</h2>
    <a href="patient_home.php">Quay lại trang chủ</a>
    <hr>
    <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
    
    <form method="POST">
        <p><b>Tên đăng nhập:</b> <?php echo $row['username']; ?> (Không thể đổi)</p>
        <p><b>Ngày sinh:</b> <?php echo $row['dob']; ?></p>
        <p><b>Giới tính:</b> <?php echo $row['gender']; ?></p>
        
        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
        
        <label>Số điện thoại:</label><br>
        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br>
        
        <label>Địa chỉ:</label><br>
        <input type="text" name="address" value="<?php echo $row['address']; ?>"><br><br>
        
        <button type="submit" name="btn_update">Lưu thay đổi</button>
    </form>
</body>
</html>