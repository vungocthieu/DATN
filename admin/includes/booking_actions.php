<?php
// booking_actions.php
declare(strict_types=1);

function validate_dates(string $nhan, string $tra): void {
    $d1 = DateTime::createFromFormat('Y-m-d', $nhan);
    $d2 = DateTime::createFromFormat('Y-m-d', $tra);
    if (!$d1 || !$d2 || $d1->format('Y-m-d') !== $nhan || $d2->format('Y-m-d') !== $tra) {
        throw new Exception('Ngày nhận/trả không hợp lệ (Y-m-d).');
    }
    if ($nhan >= $tra) {
        throw new Exception('Ngày trả phải sau ngày nhận.');
    }
}

/**
 * Tạo đặt phòng an toàn (có transaction + FOR UPDATE)
 * Trả về DatPhongID mới.
 */
function create_booking(mysqli $conn, int $khach_id, int $phong_id, string $nhan, string $tra, int $so_khach, string $trang_thai = 'Đang chờ'): int {
    validate_dates($nhan, $tra);

    if ($khach_id <= 0 || $phong_id <= 0 || $so_khach <= 0) {
        throw new Exception('Thiếu thông tin bắt buộc.');
    }

    $conn->begin_transaction();
    try {
        // Khóa các bản ghi có khả năng chồng chéo của phòng này
        $lockSql = "
            SELECT DatPhongID FROM datphong
            WHERE PhongID = ?
              AND TrangThai <> 'Đã hủy'
              AND NOT (NgayTraPhong <= ? OR NgayNhanPhong >= ?)
            FOR UPDATE
        ";
        $stmtLock = $conn->prepare($lockSql);
        $stmtLock->bind_param('iss', $phong_id, $nhan, $tra);
        $stmtLock->execute();
        $stmtLock->store_result();
        if ($stmtLock->num_rows > 0) {
            throw new Exception('Phòng đã bị đặt trong khoảng thời gian này.');
        }

        // Insert đặt phòng
        $sql = "INSERT INTO datphong (KhachHangID, PhongID, NgayDat, NgayNhanPhong, NgayTraPhong, TrangThai, SoLuongKhach)
                VALUES (?, ?, CURDATE(), ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iisssi', $khach_id, $phong_id, $nhan, $tra, $trang_thai, $so_khach);
        $stmt->execute();

        $newId = $conn->insert_id;
        $conn->commit();
        return (int)$newId;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

/**
 * Cập nhật đặt phòng an toàn (có transaction + FOR UPDATE)
 */
function update_booking(mysqli $conn, int $datphong_id, int $khach_id, int $phong_id, string $nhan, string $tra, int $so_khach, string $trang_thai): void {
    validate_dates($nhan, $tra);

    if ($datphong_id <= 0 || $khach_id <= 0 || $phong_id <= 0 || $so_khach <= 0) {
        throw new Exception('Thiếu thông tin bắt buộc.');
    }

    $conn->begin_transaction();
    try {
        // Khóa bản ghi hiện tại
        $stmtCur = $conn->prepare("SELECT DatPhongID FROM datphong WHERE DatPhongID = ? FOR UPDATE");
        $stmtCur->bind_param('i', $datphong_id);
        $stmtCur->execute();

        // Khóa & kiểm tra chồng chéo (loại trừ chính đơn đang sửa)
        $lockSql = "
            SELECT DatPhongID FROM datphong
            WHERE PhongID = ?
              AND TrangThai <> 'Đã hủy'
              AND NOT (NgayTraPhong <= ? OR NgayNhanPhong >= ?)
              AND DatPhongID <> ?
            FOR UPDATE
        ";
        $stmtLock = $conn->prepare($lockSql);
        $stmtLock->bind_param('issi', $phong_id, $nhan, $tra, $datphong_id);
        $stmtLock->execute();
        $stmtLock->store_result();
        if ($stmtLock->num_rows > 0) {
            throw new Exception('Phòng đã bị đặt trong khoảng thời gian này.');
        }

        // Update
        $sql = "UPDATE datphong
                SET KhachHangID=?, PhongID=?, NgayNhanPhong=?, NgayTraPhong=?, TrangThai=?, SoLuongKhach=?
                WHERE DatPhongID=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iisssii', $khach_id, $phong_id, $nhan, $tra, $trang_thai, $so_khach, $datphong_id);
        $stmt->execute();

        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}
