<?php
session_start();
include "connection.php";
if (!isset($_SESSION['patient_id'])) header("Location: login.php");

$search = "";
if (isset($_GET['keyword'])) {
    $search = mysqli_real_escape_string($con, $_GET['keyword']);
}

// Query tìm bác sĩ kết hợp chuyên khoa
$sql = "SELECT d.doctor_id, u.username, s.specialty_name, d.experience_years 
        FROM doctors d
        JOIN users u ON d.user_id = u.user_id
        JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE u.username LIKE '%$search%' OR s.specialty_name LIKE '%$search%'";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Tìm kiếm Bác sĩ</h2>
    <a href="patient_home.php">Quay lại trang chủ</a>
    <hr>
    
    <form method="GET">
        <input type="text" name="keyword" placeholder="Tên bác sĩ hoặc chuyên khoa..." value="<?php echo $search; ?>">
        <button type="submit">Tìm kiếm</button>
    </form>
    
    <table border="1" cellpadding="10" style="margin-top: 20px; width: 100%;">
        <tr>
            <th>Bác sĩ</th>
            <th>Chuyên khoa</th>
            <th>Kinh nghiệm</th>
            <th>Hành động</th>
        </tr>
        <?php while ($doc = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $doc['username']; ?></td>
            <td><?php echo $doc['specialty_name']; ?></td>
            <td><?php echo $doc['experience_years']; ?> năm</td>
            <td>
                <a href="book_appointment.php?doctor_id=<?php echo $doc['doctor_id']; ?>">Đặt lịch ngay</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>