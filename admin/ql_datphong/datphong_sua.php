<?php
// admin/ql_datphong/datphong_sua.php
$datphong_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($datphong_id <= 0) { echo '<div class="alert alert-danger">Thiếu ID đơn đặt phòng.</div>'; return; }

$stmt = $conn->prepare("
  SELECT dp.DatPhongID, dp.KhachHangID, dp.PhongID, dp.NgayNhanPhong, dp.NgayTraPhong, dp.SoLuongKhach,
         kh.HoTen AS TenKH, kh.Email AS EmailKH, p.LoaiPhong, p.TenPhong, p.GiaTien
  FROM datphong dp
  LEFT JOIN khachhang kh ON kh.KhachHangID = dp.KhachHangID
  LEFT JOIN phong p ON p.PhongID = dp.PhongID
  WHERE dp.DatPhongID = ?
");
$stmt->bind_param("i", $datphong_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$booking) { echo '<div class="alert alert-danger">Không tìm thấy đơn đặt phòng.</div>'; return; }

$curPhongId = (int)$booking['PhongID'];
$curPhongText = $booking['TenPhong'].' (#'.$booking['PhongID'].') - '.$booking['LoaiPhong'].' - '.number_format((float)$booking['GiaTien']).'đ';
?>
<div class="pagetitle"><h1>Sửa đơn đặt phòng #<?= (int)$booking['DatPhongID'] ?></h1></div>

<section class="section">
  <div class="card"><div class="card-body">
    <h5 class="card-title">Thông tin đặt phòng</h5>

    <?php if (!empty($error_message)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?page=ql_datphong_sua&id=<?= (int)$booking['DatPhongID'] ?>">
      <input type="hidden" name="khachhang_id" value="<?= (int)$booking['KhachHangID'] ?>">
      <input type="hidden" name="original_phong_id" value="<?= (int)$booking['PhongID'] ?>">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Khách hàng</label>
          <input type="text" class="form-control" value="<?= htmlspecialchars($booking['TenKH']) ?> (<?= htmlspecialchars($booking['EmailKH']) ?>)" disabled>
          <div class="form-text">Không thể thay đổi khách hàng tại màn hình này.</div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Ngày nhận <span class="text-danger">*</span></label>
          <input type="date" id="ngay_nhan" name="ngay_nhan" class="form-control" value="<?= htmlspecialchars($booking['NgayNhanPhong']) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Ngày trả <span class="text-danger">*</span></label>
          <input type="date" id="ngay_tra" name="ngay_tra" class="form-control" value="<?= htmlspecialchars($booking['NgayTraPhong']) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phòng (lọc theo ngày) <span class="text-danger">*</span></label>
          <select name="phong_id" class="form-select" required>
            <option value="<?= $curPhongId ?>"><?= htmlspecialchars($curPhongText) ?> (đang chọn)</option>
          </select>
          <div class="form-text">Đổi ngày để tải danh sách phòng trống (loại trừ đơn này).</div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Số lượng khách <span class="text-danger">*</span></label>
          <input type="number" name="so_luong_khach" class="form-control" min="1" value="<?= (int)$booking['SoLuongKhach'] ?>" required>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=ql_datphong" class="btn btn-secondary">Hủy</a>
      </div>
    </form>
  </div></div>
</section>

<script>
(function(){
  const todayStr = new Date().toISOString().slice(0,10);
  const nhan = document.getElementById('ngay_nhan');
  const tra  = document.getElementById('ngay_tra');
  function setMins(){
    if (nhan){ nhan.min = todayStr; if (nhan.value < nhan.min) nhan.value = nhan.min; }
    if (tra){
      const base = nhan && nhan.value ? new Date(nhan.value) : new Date();
      const minTra = new Date(base.getTime()+24*60*60*1000);
      tra.min = minTra.toISOString().slice(0,10);
      if (tra.value && tra.value < tra.min) tra.value = tra.min;
    }
  }
  const selectPhong = document.querySelector('select[name="phong_id"]');
  const datphongId = <?= (int)$booking['DatPhongID'] ?>;
  const currentVal = "<?= (int)$booking['PhongID'] ?>";

  async function loadRooms(){
    if (!nhan.value || !tra.value) return;
    const url = `ajax_check_rooms.php?ngay_nhan=${encodeURIComponent(nhan.value)}&ngay_tra=${encodeURIComponent(tra.value)}&datphong_id_edit=${datphongId}`;
    try{
      const res = await fetch(url, { headers:{'Accept':'application/json'}});
      const text = await res.text(); let data;
      try{ data = JSON.parse(text); }catch{ throw new Error('Phản hồi không phải JSON:\n'+text); }
      if (!Array.isArray(data)) throw new Error(data.error || 'Không tải được danh sách phòng');

      const keep = selectPhong.querySelector(`option[value="${currentVal}"]`);
      selectPhong.innerHTML = ''; if (keep) selectPhong.appendChild(keep);

      const exists = new Set(Array.from(selectPhong.options).map(o => String(o.value)));
      for (const r of data){
        const pid = String(r.PhongID);
        if (exists.has(pid)) continue;
        const opt = document.createElement('option');
        opt.value = r.PhongID;
        const gia = Number(r.GiaTien);
        opt.textContent = `${r.TenPhong} (#${r.PhongID}) - ${r.LoaiPhong} - ${Number.isFinite(gia)?gia.toLocaleString():r.GiaTien}đ`;
        selectPhong.appendChild(opt);
      }
    }catch(e){ console.error(e); alert(e.message); }
  }

  if (nhan && tra && selectPhong){
    setMins();
    nhan.addEventListener('change', ()=>{ setMins(); loadRooms(); });
    tra.addEventListener('change', ()=>{ setMins(); loadRooms(); });
    window.addEventListener('load', ()=>{ setMins(); loadRooms(); });
  }
})();
</script>
