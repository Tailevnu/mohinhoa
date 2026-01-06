<?php
session_start();
echo "<h1>Kiểm tra Session hiện tại</h1>";

if (isset($_SESSION['user_id'])) {
    echo "<p style='color:green'>✅ Đã đăng nhập</p>";
    echo "<p><b>User ID:</b> " . $_SESSION['user_id'] . "</p>";
    echo "<p><b>Username:</b> " . $_SESSION['username'] . "</p>";
    echo "<p><b>Role (Quyền):</b> " . $_SESSION['role'] . "</p>";
    
    echo "<hr>";
    echo "<h3>Thử kiểm tra quyền Admin:</h3>";
    if ($_SESSION['role'] == 'admin') {
        echo "<p style='color:blue'>Bạn LÀ Admin -> Vào được các trang Admin.</p>";
    } else {
        echo "<p style='color:red'>Bạn KHÔNG PHẢI Admin (Role hiện tại là: '".$_SESSION['role']."') -> Sẽ bị đẩy về trang chủ nếu vào trang Admin.</p>";
    }
} else {
    echo "<p style='color:red'>❌ Chưa đăng nhập hoặc Session bị mất!</p>";
}

echo "<br><a href='logout.php'>Đăng xuất để thử lại</a>";
?>