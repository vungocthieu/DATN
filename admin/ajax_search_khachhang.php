<?php
// admin/ajax_search_khachhang.php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once __DIR__ . '/includes/DB_connect.php';

    $q    = isset($_GET['q']) ? trim($_GET['q']) : '';
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = 20;
    $offset = ($page - 1) * $limit;

    if ($q === '') {
        $sql = "SELECT KhachHangID, HoTen, Email, SoDienThoai
                FROM khachhang
                ORDER BY KhachHangID DESC
                LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $limit, $offset);
    } else {
        $like = '%' . $q . '%';
        $sql = "SELECT KhachHangID, HoTen, Email, SoDienThoai
                FROM khachhang
                WHERE HoTen LIKE ? OR Email LIKE ? OR SoDienThoai LIKE ?
                ORDER BY HoTen ASC
                LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssii', $like, $like, $like, $limit, $offset);
    }

    $stmt->execute();
    $rs = $stmt->get_result();
    $results = [];
    while ($row = $rs->fetch_assoc()) {
        $text = $row['HoTen'];
        if (!empty($row['Email'])) $text .= ' (' . $row['Email'] . ')';
        $results[] = [
            'id'   => (int)$row['KhachHangID'],
            'text' => $text,
            'email'=> $row['Email'] ?? '',
            'sdt'  => $row['SoDienThoai'] ?? '',
        ];
    }
    $stmt->close();

    $more = count($results) === $limit;
    echo json_encode(['results' => $results, 'more' => $more], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['results'=>[], 'more'=>false, 'error'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
}
