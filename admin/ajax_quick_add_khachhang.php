<?php
// admin/ajax_quick_add_khachhang.php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once __DIR__ . '/includes/DB_connect.php';

    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $sdt    = trim($_POST['sdt'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $dia_chi= trim($_POST['dia_chi'] ?? '');
    $trang_thai = 'Hoạt động';

    if ($ho_ten === '') throw new RuntimeException('Vui lòng nhập họ tên khách hàng.');

    if ($email !== '') {
        $stmt = $conn->prepare("SELECT 1 FROM khachhang WHERE Email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_row();
        $stmt->close();
        if ($exists) throw new RuntimeException('Email đã tồn tại trong hệ thống.');
    }

    $sql = "INSERT INTO khachhang (HoTen, GioiTinh, NgaySinh, DiaChi, Email, SoDienThoai, TrangThai)
            VALUES (?, NULL, NULL, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssss', $ho_ten, $dia_chi, $email, $sdt, $trang_thai);
    $stmt->execute();
    $newId = (int)$conn->insert_id;
    $stmt->close();

    $text = $ho_ten . ($email ? ' ('.$email.')' : '');
    echo json_encode(['id' => $newId, 'text' => $text], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['error'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
}
