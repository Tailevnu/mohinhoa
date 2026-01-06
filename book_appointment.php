<?php
session_start();
include "connection.php";

if (!isset($_SESSION['patient_id'])) header("Location: login.php");
$patient_id = $_SESSION['patient_id'];

$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : 0;
$msg = "";
$error = "";

// --- XỬ LÝ ĐẶT LỊCH (TRANSACTION) ---
if (isset($_POST['btn_book'])) {
    $schedule_id = $_POST['schedule_id'];
    
    // 1. Lấy nội dung ghi chú và làm sạch dữ liệu (tránh lỗi SQL Injection) -- THÊM MỚI
    $notes = "";
    if (isset($_POST['notes'])) {
        $notes = mysqli_real_escape_string($con, $_POST['notes']);
    }

    // Bắt đầu Transaction
    mysqli_begin_transaction($con);
    
    try {
        // 2. Kiểm tra lại trạng thái is_available của slot này
        $check_sql = "SELECT is_available FROM schedules WHERE schedule_id = '$schedule_id' FOR UPDATE";
        $check_res = mysqli_query($con, $check_sql);
        $slot = mysqli_fetch_assoc($check_res);
        
        if ($slot['is_available'] == 1) {
            
            // 3. Chèn vào bảng Appointments (CÓ THÊM CỘT notes) -- CẬP NHẬT
            $insert_appt = "INSERT INTO appointments (patient_id, doctor_id, schedule_id, status, notes) 
                            VALUES ('$patient_id', '$doctor_id', '$schedule_id', 'Pending', '$notes')";
            
            if (!mysqli_query($con, $insert_appt)) {
                throw new Exception("Lỗi tạo cuộc hẹn: " . mysqli_error($con));
            }
            
            // 4. Cập nhật Schedule thành 'hết chỗ'
            $update_sched = "UPDATE schedules SET is_available = 0 WHERE schedule_id = '$schedule_id'";
            if (!mysqli_query($con, $update_sched)) {
                throw new Exception("Lỗi cập nhật lịch.");
            }
            
            // Nếu mọi thứ ổn, Commit
            mysqli_commit($con);
            $msg = "Đặt lịch thành công! Vui lòng chờ xác nhận.";
        } else {
            // Nếu vừa có người khác đặt mất
            throw new Exception("Slot này vừa có người đặt. Vui lòng chọn giờ khác!");
        }
        
    } catch (Exception $e) {
        mysqli_rollback($con); // Hoàn tác nếu lỗi
        $error = $e->getMessage();
    }
}

// Lấy danh sách lịch TRỐNG (Available) của bác sĩ này
$sql_slots = "SELECT * FROM schedules 
              WHERE doctor_id = '$doctor_id' 
              AND is_available = 1 
              AND work_date >= CURDATE()
              ORDER BY work_date, start_time";
$slots = mysqli_query($con, $sql_slots);

// Lấy tên bác sĩ để hiển thị
$doc_info = mysqli_fetch_assoc(mysqli_query($con, "SELECT u.username FROM doctors d JOIN users u ON d.user_id = u.user_id WHERE d.doctor_id = '$doctor_id'"));
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Đặt lịch hẹn với BS. <?php echo $doc_info['username']; ?></h2>
    <a href="search_doctor.php">Quay lại tìm kiếm</a>
    <hr>
    
    <?php if($msg) echo "<h3 style='color:green'>$msg</h3>"; ?>
    <?php if($error) echo "<h3 style='color:red'>$error</h3>"; ?>
    
    <h3>Điền thông tin đặt khám:</h3>
    
    <?php if (mysqli_num_rows($slots) > 0): ?>
        <form method="POST">
            <label><b>Chọn khung giờ:</b></label><br>
            <select name="schedule_id" required size="5" style="width: 100%; max-width: 400px; padding: 5px; margin-bottom: 15px;">
                <?php while ($row = mysqli_fetch_assoc($slots)): ?>
                    <option value="<?php echo $row['schedule_id']; ?>">
                        Ngày <?php echo $row['work_date']; ?> | 
                        <?php echo $row['start_time']; ?> - <?php echo $row['end_time']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <br>

            <label><b>Lý do khám / Triệu chứng (Gửi cho bác sĩ):</b></label><br>
            <textarea name="notes" rows="4" style="width: 100%; max-width: 400px; padding: 10px;" placeholder="Ví dụ: Tôi bị đau đầu, ho nhẹ 3 ngày nay..."></textarea>
            <br><br>

            <button type="submit" name="btn_book" style="padding: 10px 20px; background: blue; color: white; cursor: pointer;">Xác nhận Đặt lịch</button>
        </form>
    <?php else: ?>
        <p>Bác sĩ này hiện không có lịch trống.</p>
    <?php endif; ?>
</body>
</html>