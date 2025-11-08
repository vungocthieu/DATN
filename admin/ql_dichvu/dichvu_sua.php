<?php
// admin/ql_dichvu/dichvu_sua.php
// Biến $conn, $id, $error_message, $ten_dich_vu... đã có từ index.php

// 1. KIỂM TRA ID HỢP LỆ TỪ URL
if (!$id) {
    $_SESSION['message'] = "ID Dịch vụ không hợp lệ!";
    $_SESSION['message_type'] = "danger";
    header("Location: index.php?page=ql_dichvu");
    exit();
}

// 2. LẤY DỮ LIỆU CŨ ĐỂ HIỂN THỊ RA FORM (READ)
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $sql_get = "SELECT * FROM dichvu WHERE DichVuID = ?";
    $stmt_get = $conn->prepare($sql_get);
    $stmt_get->bind_param("i", $id);
    $stmt_get->execute();
    $result_get = $stmt_get->get_result();

    if ($result_get->num_rows == 1) {
        $row_data = $result_get->fetch_assoc();
        $ten_dich_vu = $row_data['TenDichVu'];
        $gia_tien_dv = $row_data['GiaTien'];
        $mo_ta_dv = $row_data['MoTa'];
        $trang_thai_dv = $row_data['TrangThai'];
    } else {
        $_SESSION['message'] = "Không tìm thấy dịch vụ này!";
        $_SESSION['message_type'] = "danger";
        header("Location: index.php?page=ql_dichvu");
        exit();
    }
    $stmt_get->close();
}
// Nếu là POST request thất bại, các biến đã được set trong index.php
?>

<div class="pagetitle">
  <h1>Cập nhật Dịch vụ</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="index.php?page=ql_dichvu">Quản lý Dịch vụ</a></li>
      <li class="breadcrumb-item active">Cập nhật (ID: <?php echo $id; ?>)</li>
    </ol>
  </nav>
</div><section class="section">
  <div class="row">
    <div class="col-lg-10">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Cập nhật thông tin dịch vụ</h5>
          
          <?php if (!empty($error_message)): ?>
          <div class="alert alert-danger" role="alert">
            <?php echo $error_message; ?>
          </div>
          <?php endif; ?>

          <form method="POST" action="index.php?page=ql_dichvu_sua&id=<?php echo $id; ?>">
            
            <div class="row mb-3">
              <label for="ten_dich_vu" class="col-sm-3 col-form-label">Tên Dịch vụ (*)</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="ten_dich_vu" name="ten_dich_vu" 
                       value="<?php echo htmlspecialchars($ten_dich_vu); ?>" required>
              </div>
            </div>

            <div class="row mb-3">
              <label for="gia_tien_dv" class="col-sm-3 col-form-label">Giá Tiền (VNĐ) (*)</label>
              <div class="col-sm-9">
                <input type="number" class="form-control" id="gia_tien_dv" name="gia_tien_dv" 
                       value="<?php echo htmlspecialchars($gia_tien_dv); ?>" required>
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="mo_ta_dv" class="col-sm-3 col-form-label">Mô tả</label>
              <div class="col-sm-9">
                <textarea class="form-control" style="height: 100px" id="mo_ta_dv" name="mo_ta_dv"><?php echo htmlspecialchars($mo_ta_dv); ?></textarea>
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="trang_thai_dv" class="col-sm-3 col-form-label">Trạng Thái</label>
              <div class="col-sm-9">
                <select class="form-select" id="trang_thai_dv" name="trang_thai_dv">
                  <option value="Đang cung cấp" <?php echo ($trang_thai_dv == 'Đang cung cấp') ? 'selected' : ''; ?>>Đang cung cấp</option>
                  <option value="Ngừng cung cấp" <?php echo ($trang_thai_dv == 'Ngừng cung cấp') ? 'selected' : ''; ?>>Ngừng cung cấp</option>
                </select>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-sm-9 offset-sm-3">
                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="index.php?page=ql_dichvu" class="btn btn-secondary">Hủy</a>
              </div>
            </div>
          </form></div>
      </div>
    </div>
  </div>
</section>