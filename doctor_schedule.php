<?php
session_start();
include "connection.php";
if (!isset($_SESSION['doctor_id'])) header("Location: login.php");

$doctor_id = $_SESSION['doctor_id'];
$msg = "";

// Lấy danh sách phòng để chọn
$rooms = mysqli_query($con, "SELECT * FROM clinic_rooms");

// Xử lý thêm lịch
if (isset($_POST['btn_add_schedule'])) {
    $room_id = $_POST['room_id'];
    $date = $_POST['work_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    // Insert vào schedules (is_available = 1)
    $sql = "INSERT INTO schedules (doctor_id, room_id, work_date, start_time, end_time, status, is_available) 
            VALUES ('$doctor_id', '$room_id', '$date', '$start', '$end', 'Active', 1)";
    if (mysqli_query($con, $sql)) {
        $msg = "Đã thêm lịch làm việc mới!";
    } else {
        $msg = "Lỗi: " . mysqli_error($con);
    }
}

// Lấy danh sách lịch đã tạo
$my_schedules = mysqli_query($con, "SELECT s.*, r.room_name FROM schedules s 
                                    JOIN clinic_rooms r ON s.room_id = r.room_id 
                                    WHERE s.doctor_id = '$doctor_id' ORDER BY s.work_date DESC");
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Quản lý Lịch làm việc</h2>
    <a href="doctor_home.php">Quay lại trang chủ</a>
    <hr>
    
    <h3>Thêm lịch mới</h3>
    <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
    <form method="POST">
        <label>Ngày làm việc:</label>
        <input type="date" name="work_date" required>
        
        <label>Bắt đầu:</label>
        <input type="time" name="start_time" required>
        
        <label>Kết thúc:</label>
        <input type="time" name="end_time" required>
        
        <label>Phòng khám:</label>
        <select name="room_id">
            <?php while($r = mysqli_fetch_assoc($rooms)): ?>
                <option value="<?php echo $r['room_id']; ?>"><?php echo $r['room_name']; ?></option>
            <?php endwhile; ?>
        </select>
        
        <button type="submit" name="btn_add_schedule">Thêm lịch</button>
    </form>

    <h3>Danh sách lịch đã tạo</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Ngày</th>
            <th>Giờ</th>
            <th>Phòng</th>
            <th>Trạng thái</th>
            <th>Tình trạng</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($my_schedules)): ?>
        <tr>
            <td><?php echo $row['work_date']; ?></td>
            <td><?php echo $row['start_time'] . ' - ' . $row['end_time']; ?></td>
            <td><?php echo $row['room_name']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php echo ($row['is_available'] == 1) ? "<span style='color:green'>Còn trống</span>" : "<span style='color:red'>Đã có khách</span>"; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>