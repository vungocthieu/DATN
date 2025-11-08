<?php
// admin/ql_dichvu/dichvu_them.php
// Biến $conn, $error_message, $ten_dich_vu, $gia_tien_dv... đã có từ index.php
?>

<div class="pagetitle">
  <h1>Thêm Dịch vụ mới</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="index.php?page=ql_dichvu">Quản lý Dịch vụ</a></li>
      <li class="breadcrumb-item active">Thêm mới</li>
    </ol>
  </nav>
</div><section class="section">
  <div class="row">
    <div class="col-lg-10">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Nhập thông tin dịch vụ</h5>
          
          <?php if (!empty($error_message)): ?>
          <div class="alert alert-danger" role="alert">
            <?php echo $error_message; ?>
          </div>
          <?php endif; ?>

          <form method="POST" action="index.php?page=ql_dichvu_them">
            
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
                <button type="submit" class="btn btn-primary">Lưu lại</button>
                <a href="index.php?page=ql_dichvu" class="btn btn-secondary">Quay lại</a>
              </div>
            </div>
          </form></div>
      </div>
    </div>
  </div>
</section>