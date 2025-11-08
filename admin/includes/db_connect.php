<?php
// admin/includes/DB_connect.php

$servername = "localhost";
$username = "root";
$password = ""; // Mật khẩu XAMPP mặc định là rỗng
$dbname = "quanlydatphong";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
  die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF-8 để hiển thị tiếng Việt
$conn->set_charset("utf8mb4");

// Bắt đầu session ở đây để mọi file include nó đều có session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>