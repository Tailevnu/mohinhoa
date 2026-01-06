<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header("Location: login.php");

// 1. Tổng số liệu
$total_patients = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as c FROM patients"))['c'];
$total_doctors = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as c FROM doctors"))['c'];
$total_appts = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as c FROM appointments"))['c'];

// 2. Thống kê trạng thái cuộc hẹn
$stats_sql = "SELECT status, COUNT(*) as count FROM appointments GROUP BY status";
$stats_res = mysqli_query($con, $stats_sql);

// 3. Thống kê Bác sĩ theo Chuyên khoa
$spec_sql = "SELECT s.specialty_name, COUNT(d.doctor_id) as count 
             FROM specialties s 
             LEFT JOIN doctors d ON s.specialty_id = d.specialty_id 
             GROUP BY s.specialty_name";
$spec_res = mysqli_query($con, $spec_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        .box { display: inline-block; width: 200px; padding: 20px; margin: 10px; color: white; text-align: center; border-radius: 5px;}
        .bg-blue { background: #007bff; }
        .bg-green { background: #28a745; }
        .bg-orange { background: #fd7e14; }
        table { width: 45%; float: left; margin-right: 5%; }
    </style>
</head>
<body>
    <h2>Báo cáo Hệ thống & Thống kê</h2>
    <a href="admin_home.php">Quay lại Dashboard</a>
    <hr>
    
    <div>
        <div class="box bg-green">
            <h3>Bệnh Nhân</h3>
            <h1><?php echo $total_patients; ?></h1>
        </div>
        <div class="box bg-blue">
            <h3>Bác Sĩ</h3>
            <h1><?php echo $total_doctors; ?></h1>
        </div>
        <div class="box bg-orange">
            <h3>Tổng Cuộc Hẹn</h3>
            <h1><?php echo $total_appts; ?></h1>
        </div>
    </div>
    <div style="clear:both; height:20px;"></div>

    <table border="1" cellpadding="10">
        <caption style="font-weight:bold; margin-bottom:5px;">Thống kê theo Trạng thái Cuộc hẹn</caption>
        <tr>
            <th>Trạng thái</th>
            <th>Số lượng</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($stats_res)): ?>
        <tr>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['count']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <table border="1" cellpadding="10">
        <caption style="font-weight:bold; margin-bottom:5px;">Phân bố Bác sĩ theo Chuyên khoa</caption>
        <tr>
            <th>Chuyên khoa</th>
            <th>Số lượng Bác sĩ</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($spec_res)): ?>
        <tr>
            <td><?php echo $row['specialty_name']; ?></td>
            <td><?php echo $row['count']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>