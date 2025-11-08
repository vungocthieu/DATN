<?php
// admin/includes/auth_check.php

// Nếu session chưa được bắt đầu (ví dụ: DB_connect.php chưa được gọi)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    // Nếu chưa, chuyển hướng họ đến trang đăng nhập
    header("Location: login.php");
    exit();
}

// (Tùy chọn) Bạn có thể thêm kiểm tra vai trò ở đây
// Ví dụ:
// if ($_SESSION['vai_tro_id'] != 1) { // 1 là Quản lý
//    echo "Bạn không có quyền truy cập trang này.";
//    exit();
// }
?>