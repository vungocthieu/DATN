<?php
// admin/ajax_check_rooms.php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once __DIR__ . '/includes/DB_connect.php';

    $ngay_nhan = trim($_GET['ngay_nhan'] ?? '');
    $ngay_tra  = trim($_GET['ngay_tra'] ?? '');
    $edit_id   = isset($_GET['datphong_id_edit']) ? (int)$_GET['datphong_id_edit'] : 0;

    $d1 = DateTime::createFromFormat('Y-m-d', $ngay_nhan);
    $d2 = DateTime::createFromFormat('Y-m-d', $ngay_tra);
    if (!$d1 || !$d2 || $ngay_nhan >= $ngay_tra) {
        throw new RuntimeException('Khoảng ngày không hợp lệ.');
    }
    $today = (new DateTime('today'))->format('Y-m-d');
    if ($ngay_nhan < $today) {
        throw new RuntimeException('Ngày nhận không được trước hôm nay.');
    }

    $sql = "
      SELECT p.PhongID, p.TenPhong, p.LoaiPhong, p.GiaTien, p.MoTa
      FROM phong p
      WHERE p.PhongID NOT IN (
        SELECT dp.PhongID
        FROM datphong dp
        WHERE dp.TrangThai <> 'Đã hủy'
          AND NOT (dp.NgayTraPhong <= ? OR dp.NgayNhanPhong >= ?)
          " . ($edit_id ? "AND dp.DatPhongID <> ?" : "") . "
      )
      ORDER BY p.TenPhong, p.PhongID
    ";
    if ($edit_id) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $ngay_nhan, $ngay_tra, $edit_id);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $ngay_nhan, $ngay_tra);
    }
    $stmt->execute();
    $rs = $stmt->get_result();

    $out = [];
    while ($r = $rs->fetch_assoc()) {
        $out[] = [
            'PhongID'   => (int)$r['PhongID'],
            'TenPhong'  => (string)$r['TenPhong'],
            'LoaiPhong' => (string)$r['LoaiPhong'],
            'GiaTien'   => (float)$r['GiaTien'],
            'MoTa'      => (string)($r['MoTa'] ?? ''),
        ];
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
