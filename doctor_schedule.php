<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') header("Location: login.php");

$doctor_id = isset($_SESSION['doctor_id']) ? $_SESSION['doctor_id'] : 0;
$msg = "";

// Lấy danh sách phòng
$rooms = mysqli_query($con, "SELECT * FROM clinic_rooms");

// Xử lý thêm lịch
if (isset($_POST['btn_add_schedule'])) {
    if ($doctor_id == 0) {
        $msg = "Lỗi: Tài khoản chưa cập nhật hồ sơ bác sĩ!";
    } else {
        $room_id = $_POST['room_id'];
        $date = $_POST['work_date'];
        $start = $_POST['start_time'];
        $end = $_POST['end_time'];

        $sql = "INSERT INTO schedules (doctor_id, room_id, work_date, start_time, end_time, status, is_available) 
                VALUES ('$doctor_id', '$room_id', '$date', '$start', '$end', 'Active', 1)";
        if (mysqli_query($con, $sql)) {
            $msg = "Đã thêm lịch làm việc mới!";
        } else {
            $msg = "Lỗi: " . mysqli_error($con);
        }
    }
}

// Lấy danh sách lịch đã tạo
$my_schedules = mysqli_query($con, "SELECT s.*, r.room_name FROM schedules s 
                                    JOIN clinic_rooms r ON s.room_id = r.room_id 
                                    WHERE s.doctor_id = '$doctor_id' ORDER BY s.work_date DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Lịch làm việc</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">DOCTOR PORTAL</div>
        <div class="nav-links">
            <a href="doctor_home.php">🏠 Dashboard</a>
            <a href="doctor_schedule.php">📅 Lịch làm việc</a>
            <a href="doctor_appointments.php">✅ Quản lý Hẹn</a>
            <a href="doctor_profile.php">👤 Hồ sơ</a>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </nav>

    <h2>Đăng ký Lịch làm việc</h2>
    <hr>
    
    <div style="display:flex; gap:40px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <h3>Thêm Khung Giờ Mới</h3>
            <?php if($msg) echo "<p class='alert alert-warning'>$msg</p>"; ?>
            
            <form method="POST">
                <label>Ngày làm việc:</label>
                <input type="date" name="work_date" required min="<?php echo date('Y-m-d'); ?>">
                
                <label>Bắt đầu:</label>
                <input type="time" name="start_time" required>
                
                <label>Kết thúc:</label>
                <input type="time" name="end_time" required>
                
                <label>Phòng khám:</label>
                <select name="room_id" required>
                    <?php while($r = mysqli_fetch_assoc($rooms)): ?>
                        <option value="<?php echo $r['room_id']; ?>"><?php echo $r['room_name']; ?></option>
                    <?php endwhile; ?>
                </select>
                
                <button type="submit" name="btn_add_schedule" style="width:100%; margin-top:10px;">+ Thêm lịch</button>
            </form>
        </div>

        <div style="flex: 2; min-width: 300px;">
            <h3>Danh sách lịch đã đăng ký</h3>
            <table>
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Giờ</th>
                        <th>Phòng</th>
                        <th>Tình trạng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($my_schedules)): ?>
                    <tr>
                        <td><?php echo date("d/m/Y", strtotime($row['work_date'])); ?></td>
                        <td><?php echo $row['start_time'] . ' - ' . $row['end_time']; ?></td>
                        <td><?php echo $row['room_name']; ?></td>
                        <td>
                            <?php echo ($row['is_available'] == 1) 
                                ? "<span style='color:green; font-weight:bold'>Còn trống</span>" 
                                : "<span style='color:red; font-weight:bold'>Đã có khách</span>"; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>