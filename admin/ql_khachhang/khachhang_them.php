<?php
// admin/ql_khachhang/khachhang_them.php
// Biến $conn, $error_message, $ho_ten, $email... đã có từ index.php
?>

<div class="pagetitle">
  <h1>Thêm Khách hàng mới</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="index.php?page=ql_khachhang">Quản lý Khách hàng</a></li>
      <li class="breadcrumb-item active">Thêm mới</li>
    </ol>
  </nav>
</div><section class="section">
  <div class="row">
    <div class="col-lg-10">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Nhập thông tin khách hàng</h5>
          
          <?php if (!empty($error_message)): ?>
          <div class="alert alert-danger" role="alert">
            <?php echo $error_message; ?>
          </div>
          <?php endif; ?>

          <form method="POST" action="index.php?page=ql_khachhang_them">
            
            <div class="row mb-3">
              <label for="ho_ten" class="col-sm-3 col-form-label">Họ và Tên (*)</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="ho_ten" name="ho_ten" 
                       value="<?php echo htmlspecialchars($ho_ten); ?>" required>
              </div>
            </div>

            <div class="row mb-3">
              <label for="email" class="col-sm-3 col-form-label">Email (*)</label>
              <div class="col-sm-9">
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?php echo htmlspecialchars($email); ?>" required>
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="sdt" class="col-sm-3 col-form-label">Số Điện thoại</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="sdt" name="sdt" 
                       value="<?php echo htmlspecialchars($sdt); ?>">
              </div>
            </div>

            <div class="row mb-3">
              <label for="gioi_tinh" class="col-sm-3 col-form-label">Giới tính</label>
              <div class="col-sm-9">
                <select class="form-select" id="gioi_tinh" name="gioi_tinh">
                  <option value="">-- Chọn giới tính --</option>
                  <option value="Nam" <?php echo ($gioi_tinh == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                  <option value="Nữ" <?php echo ($gioi_tinh == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                  <option value="Khác" <?php echo ($gioi_tinh == 'Khác') ? 'selected' : ''; ?>>Khác</option>
                </select>
              </div>
            </div>

            <div class="row mb-3">
              <label for="ngay_sinh" class="col-sm-3 col-form-label">Ngày sinh</label>
              <div class="col-sm-9">
                <input type="date" class="form-control" id="ngay_sinh" name="ngay_sinh" 
                       value="<?php echo htmlspecialchars($ngay_sinh); ?>">
              </div>
            </div>

            <div class="row mb-3">
              <label for="dia_chi" class="col-sm-3 col-form-label">Địa chỉ</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" id="dia_chi" name="dia_chi" 
                       value="<?php echo htmlspecialchars($dia_chi); ?>">
              </div>
            </div>
            
            <div class="row mb-3">
              <label for="trang_thai" class="col-sm-3 col-form-label">Trạng Thái</label>
              <div class="col-sm-9">
                <select class="form-select" id="trang_thai" name="trang_thai">
                  <option value="Hoạt động" <?php echo ($trang_thai_kh == 'Hoạt động') ? 'selected' : ''; ?>>Hoạt động</option>
                  <option value="Đã khóa" <?php echo ($trang_thai_kh == 'Đã khóa') ? 'selected' : ''; ?>>Đã khóa</option>
                </select>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-sm-9 offset-sm-3">
                <button type="submit" class="btn btn-primary">Lưu lại</button>
                <a href="index.php?page=ql_khachhang" class="btn btn-secondary">Quay lại</a>
              </div>
            </div>
          </form></div>
      </div>
    </div>
  </div>
</section>