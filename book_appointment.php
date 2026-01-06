<?php
session_start();
include "connection.php";

if (!isset($_SESSION['patient_id'])) header("Location: login.php");
$patient_id = $_SESSION['patient_id'];

$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : 0;
$msg = "";
$error = "";

// --- XỬ LÝ ĐẶT LỊCH ---
if (isset($_POST['btn_book'])) {
    $schedule_id = $_POST['schedule_id'];
    $notes = "";
    if (isset($_POST['notes'])) {
        $notes = mysqli_real_escape_string($con, $_POST['notes']);
    }

    mysqli_begin_transaction($con);
    try {
        // Kiểm tra slot còn trống không (khóa dòng để tránh tranh chấp)
        $check_sql = "SELECT is_available FROM schedules WHERE schedule_id = '$schedule_id' FOR UPDATE";
        $check_res = mysqli_query($con, $check_sql);
        $slot = mysqli_fetch_assoc($check_res);
        
        if ($slot['is_available'] == 1) {
            // Insert
            $insert_appt = "INSERT INTO appointments (patient_id, doctor_id, schedule_id, status, notes) 
                            VALUES ('$patient_id', '$doctor_id', '$schedule_id', 'Pending', '$notes')";
            if (!mysqli_query($con, $insert_appt)) throw new Exception("Lỗi tạo cuộc hẹn: " . mysqli_error($con));
            
            // Update lịch
            $update_sched = "UPDATE schedules SET is_available = 0 WHERE schedule_id = '$schedule_id'";
            if (!mysqli_query($con, $update_sched)) throw new Exception("Lỗi cập nhật lịch.");
            
            mysqli_commit($con);
            echo "<script>alert('Đặt lịch thành công! Vui lòng chờ bác sĩ xác nhận.'); window.location='appointment_history.php';</script>";
        } else {
            throw new Exception("Tiếc quá! Slot này vừa có người khác đặt mất rồi.");
        }
        
    } catch (Exception $e) {
        mysqli_rollback($con);
        $error = $e->getMessage();
    }
}

// Lấy danh sách lịch TRỐNG
$sql_slots = "SELECT * FROM schedules 
              WHERE doctor_id = '$doctor_id' 
              AND is_available = 1 
              AND work_date >= CURDATE()
              ORDER BY work_date, start_time";
$slots = mysqli_query($con, $sql_slots);

// Lấy tên bác sĩ
$doc_info = mysqli_fetch_assoc(mysqli_query($con, "SELECT u.username FROM doctors d JOIN users u ON d.user_id = u.user_id WHERE d.doctor_id = '$doctor_id'"));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lịch hẹn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">HOSPITAL SYSTEM</div>
        <div class="nav-links">
            <a href="patient_home.php">🏠 Trang chủ</a>
            <a href="search_doctor.php">🔍 Tìm Bác sĩ</a>
        </div>
    </nav>

    <h2>Đặt lịch hẹn với BS. <?php echo $doc_info['username']; ?></h2>
    <hr>
    
    <?php if($error) echo "<div class='alert' style='background:#f8d7da; color:#721c24;'>$error</div>"; ?>
    
    <?php if (mysqli_num_rows($slots) > 0): ?>
        <form method="POST">
            <h3>1. Chọn thời gian khám:</h3>
            <select name="schedule_id" required size="5" style="height: 150px;">
                <?php while ($row = mysqli_fetch_assoc($slots)): ?>
                    <option value="<?php echo $row['schedule_id']; ?>" style="padding:5px;">
                        📅 Ngày <?php echo date("d/m/Y", strtotime($row['work_date'])); ?> 
                        ⏰ <?php echo $row['start_time']; ?> - <?php echo $row['end_time']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <h3>2. Mô tả triệu chứng (nếu có):</h3>
            <textarea name="notes" rows="4" placeholder="Ví dụ: Tôi bị đau đầu, ho nhẹ 3 ngày nay..."></textarea>
            
            <button type="submit" name="btn_book" style="margin-top:20px; width:100%;">Xác nhận Đặt lịch</button>
        </form>
    <?php else: ?>
        <div class="alert alert-warning">
            Bác sĩ này hiện chưa có lịch trống nào. Vui lòng quay lại sau hoặc tìm bác sĩ khác.
            <br><a href="search_doctor.php">Quay lại tìm kiếm</a>
        </div>
    <?php endif; ?>
</body>
</html>