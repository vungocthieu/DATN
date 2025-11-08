<?php
// admin/ql_phong/phong_sua.php
$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($pid <= 0) { echo '<div class="alert alert-danger">Thiếu ID phòng.</div>'; return; }

$stmt = $conn->prepare("SELECT * FROM phong WHERE PhongID = ?");
$stmt->bind_param("i",$pid); $stmt->execute();
$phong = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$phong) { echo '<div class="alert alert-danger">Không tìm thấy phòng.</div>'; return; }
?>
<div class="pagetitle"><h1>Sửa phòng #<?= (int)$phong['PhongID'] ?></h1></div>

<section class="section">
  <div class="card"><div class="card-body">
    <h5 class="card-title">Thông tin phòng</h5>

    <?php if (!empty($error_message)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?page=ql_phong_sua&id=<?= (int)$phong['PhongID'] ?>" enctype="multipart/form-data">
      <input type="hidden" name="hinh_anh_cu" value="<?= htmlspecialchars($phong['HinhAnh']) ?>">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Loại phòng <span class="text-danger">*</span></label>
          <input type="text" name="loai_phong" class="form-control" value="<?= htmlspecialchars($phong['LoaiPhong']) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Tên phòng <span class="text-danger">*</span></label>
          <input type="text" name="ten_phong" class="form-control" value="<?= htmlspecialchars($phong['TenPhong']) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Giá tiền <span class="text-danger">*</span></label>
          <input type="number" name="gia_tien" class="form-control" min="0" step="0.01" value="<?= htmlspecialchars($phong['GiaTien']) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
          <select name="trang_thai" class="form-select" required>
            <?php
              $opts = ['Trống','Đã đặt','Bảo trì'];
              foreach ($opts as $op) {
                $sel = ($phong['TrangThai']===$op) ? 'selected' : '';
                echo "<option value=\"$op\" $sel>$op</option>";
              }
            ?>
          </select>
        </div>

        <div class="col-md-8">
          <label class="form-label">Mô tả</label>
          <input type="text" name="mo_ta" class="form-control" value="<?= htmlspecialchars($phong['MoTa']) ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">Hình ảnh mới (nếu thay)</label>
          <input type="file" name="hinh_anh" class="form-control" accept=".jpg,.jpeg,.png,.gif">
          <?php if (!empty($phong['HinhAnh'])): ?>
            <div class="form-text">Ảnh hiện tại: <?= htmlspecialchars($phong['HinhAnh']) ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=ql_phong" class="btn btn-secondary">Hủy</a>
      </div>
    </form>
  </div></div>
</section>
