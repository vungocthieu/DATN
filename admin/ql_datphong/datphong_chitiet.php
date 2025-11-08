<?php
// admin/ql_datphong/datphong_chitiet.php
// Biến $conn, $id (là DatPhongID) đã có từ index.php

$datphong_id = $id;

// --- 1. XỬ LÝ THÔNG BÁO NỔI ---
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
$message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : '';
if ($message) {
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// --- 2. LẤY THÔNG TIN ĐƠN ĐẶT PHÒNG ---
$sql_booking = "SELECT dp.*, kh.HoTen, kh.Email, p.LoaiPhong, p.GiaTien as GiaPhong
                FROM datphong dp
                JOIN khachhang kh ON dp.KhachHangID = kh.KhachHangID
                JOIN phong p ON dp.PhongID = p.PhongID
                WHERE dp.DatPhongID = ?";
$stmt_booking = $conn->prepare($sql_booking);
$stmt_booking->bind_param("i", $datphong_id);
$stmt_booking->execute();
$booking = $stmt_booking->get_result()->fetch_assoc();

if (!$booking) {
    echo "<h1>Đơn đặt phòng không tồn tại.</h1>";
    exit;
}

// --- 3. LẤY DANH SÁCH DỊCH VỤ ĐÃ THÊM ---
$added_services = [];
$total_service_cost = 0;
$sql_added = "SELECT ctdv.ChiTietDichVuID, dv.TenDichVu, dv.GiaTien, ctdv.SoLuong, ctdv.ThanhTien
              FROM chitietdichvu ctdv
              JOIN dichvu dv ON ctdv.DichVuID = dv.DichVuID
              WHERE ctdv.DatPhongID = ?
              ORDER BY dv.TenDichVu";
$stmt_added = $conn->prepare($sql_added);
$stmt_added->bind_param("i", $datphong_id);
$stmt_added->execute();
$result_added = $stmt_added->get_result();
if ($result_added->num_rows > 0) {
    while($row = $result_added->fetch_assoc()) {
        $added_services[] = $row;
        $total_service_cost += $row['ThanhTien'];
    }
}

// --- 4. LẤY DANH SÁCH DỊCH VỤ CÓ SẴN (ĐỂ THÊM) ---
$available_services = [];
$sql_avail = "SELECT DichVuID, TenDichVu, GiaTien FROM dichvu WHERE TrangThai = 'Đang cung cấp' ORDER BY TenDichVu";
$result_avail = $conn->query($sql_avail);
if ($result_avail->num_rows > 0) {
    while($row = $result_avail->fetch_assoc()) {
        $available_services[] = $row;
    }
}

?>

<div class="pagetitle">
  <h1>Chi tiết Đơn đặt phòng (ID: <?php echo $datphong_id; ?>)</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="index.php?page=ql_datphong">Quản lý Đặt phòng</a></li>
      <li class="breadcrumb-item active">Chi tiết Dịch vụ</li>
    </ol>
  </nav>
</div><?php if ($message): ?>
<div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
    <i class="bi <?php echo ($message_type == 'success') ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<section class="section">
  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Thông tin Đơn</h5>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Khách hàng:</strong> <?php echo htmlspecialchars($booking['HoTen']); ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($booking['Email']); ?></li>
            <li class="list-group-item"><strong>Phòng:</strong> <?php echo htmlspecialchars($booking['LoaiPhong']); ?></li>
            <li class="list-group-item"><strong>Giá phòng / đêm:</strong> <?php echo number_format($booking['GiaPhong'], 0, ',', '.'); ?> VNĐ</li>
            <li class="list-group-item"><strong>Ngày nhận:</strong> <?php echo date('d/m/Y', strtotime($booking['NgayNhanPhong'])); ?></li>
            <li class="list-group-item"><strong>Ngày trả:</strong> <?php echo date('d/m/Y', strtotime($booking['NgayTraPhong'])); ?></li>
            <li class="list-group-item"><strong>Trạng thái:</strong> <?php echo htmlspecialchars($booking['TrangThai']); ?></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Dịch vụ đã sử dụng</h5>

          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th scope="col">Dịch vụ</th>
                <th scope="col">Đơn giá</th>
                <th scope="col" class="text-center">Số lượng</th>
                <th scope="col" class="text-end">Thành tiền</th>
                <th scope="col" class="text-center">Xóa</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($added_services)): ?>
                <tr>
                  <td colspan="5" class="text-center fst-italic">Chưa có dịch vụ nào được thêm.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($added_services as $service): ?>
                <tr>
                  <td><?php echo htmlspecialchars($service['TenDichVu']); ?></td>
                  <td><?php echo number_format($service['GiaTien'], 0, ',', '.'); ?></td>
                  <td class="text-center"><?php echo $service['SoLuong']; ?></td>
                  <td class="text-end"><?php echo number_format($service['ThanhTien'], 0, ',', '.'); ?></td>
                  <td class="text-center">
                    <a href="index.php?page=ql_datphong_chitiet&action=remove_service&id=<?php echo $datphong_id; ?>&chitiet_id=<?php echo $service['ChiTietDichVuID']; ?>" 
                       class="btn btn-danger btn-sm" title="Xóa"
                       onclick="return confirm('Bạn có chắc chắn muốn xóa dịch vụ này?');">
                       <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <td colspan="3" class="text-end"><strong>TỔNG TIỀN DỊCH VỤ:</strong></td>
                    <td class="text-end"><strong><?php echo number_format($total_service_cost, 0, ',', '.'); ?> VNĐ</strong></td>
                    <td></td>
                </tr>
            </tfoot>
          </table>
          <hr>
          
          <h5 class="card-title mt-4">Thêm Dịch vụ</h5>
          <form class_alias="row g-3" method="POST" 
                action="index.php?page=ql_datphong_chitiet&action=add_service&id=<?php echo $datphong_id; ?>">
            <div class="row">
              <div class="col-md-7">
                <label for="dichvu_id" class="form-label">Chọn dịch vụ</label>
                <select id="dichvu_id" name="dichvu_id" class="form-select" required>
                  <option value="">-- Chọn --</option>
                  <?php foreach ($available_services as $service): ?>
                    <option value="<?php echo $service['DichVuID']; ?>">
                      <?php echo htmlspecialchars($service['TenDichVu']) . " (" . number_format($service['GiaTien'], 0, ',', '.') . " VNĐ)"; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="so_luong" class="form-label">Số lượng</label>
                <input type="number" class="form-control" id="so_luong" name="so_luong" value="1" min="1" required>
              </div>
              <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Thêm</button>
              </div>
            </div>
          </form>
          </div>
      </div>
    </div>
  </div>
</section>