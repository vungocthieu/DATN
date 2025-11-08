<?php // admin/ql_datphong/datphong_them.php ?>
<div class="pagetitle"><h1>Thêm đơn đặt phòng</h1></div>

<section class="section">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Thông tin đặt phòng</h5>

      <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
      <?php endif; ?>

      <form method="post" action="index.php?page=ql_datphong_them" id="form-datphong">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label">Khách hàng <span class="text-danger">*</span></label>
            <div class="d-flex gap-2">
              <select id="sel-khachhang" name="khachhang_id" class="form-select flex-grow-1" required></select>
              <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalQuickKH">Thêm nhanh</button>
            </div>
            <div class="form-text">Gõ tên, email hoặc SĐT để tìm nhanh.</div>
          </div>

          <div class="col-md-2">
            <label class="form-label">Ngày nhận <span class="text-danger">*</span></label>
            <input type="date" id="ngay_nhan" name="ngay_nhan" class="form-control" required>
          </div>

          <div class="col-md-2">
            <label class="form-label">Ngày trả <span class="text-danger">*</span></label>
            <input type="date" id="ngay_tra" name="ngay_tra" class="form-control" required>
          </div>

          <div class="col-md-8">
            <label class="form-label">Phòng (lọc theo ngày) <span class="text-danger">*</span></label>
            <select name="phong_id" class="form-select" required>
              <option value="">-- Chọn phòng trống --</option>
            </select>
            <div class="form-text">Chọn ngày để tải danh sách phòng trống.</div>
          </div>

          <div class="col-md-4">
            <label class="form-label">Số lượng khách <span class="text-danger">*</span></label>
            <input type="number" name="so_luong_khach" class="form-control" min="1" value="1" required>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-primary">Lưu</button>
          <a href="index.php?page=ql_datphong" class="btn btn-secondary">Hủy</a>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- Modal Thêm nhanh KH -->
<div class="modal fade" id="modalQuickKH" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="form-quick-kh" onsubmit="return false;">
      <div class="modal-header">
        <h5 class="modal-title">Thêm nhanh khách hàng</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Họ tên <span class="text-danger">*</span></label>
          <input type="text" name="ho_ten" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Số điện thoại</label>
          <input type="text" name="sdt" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Địa chỉ</label>
          <input type="text" name="dia_chi" class="form-control"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-primary">Lưu & chọn</button>
      </div>
    </form>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
(function(){
  // Ràng buộc ngày
  const todayStr = new Date().toISOString().slice(0,10);
  const nhan = document.getElementById('ngay_nhan');
  const tra  = document.getElementById('ngay_tra');
  function setMins(){
    if (nhan) nhan.min = todayStr;
    if (tra){
      const base = nhan && nhan.value ? new Date(nhan.value) : new Date();
      const minTra = new Date(base.getTime()+24*60*60*1000);
      tra.min = minTra.toISOString().slice(0,10);
      if (tra.value && tra.value < tra.min) tra.value = tra.min;
    }
  }
  if (nhan && tra){ setMins(); nhan.addEventListener('change', setMins); window.addEventListener('load', setMins); }

  // Load phòng trống
  const selectPhong = document.querySelector('select[name="phong_id"]');
  async function loadRooms(){
    if (!nhan.value || !tra.value) return;
    const url = `ajax_check_rooms.php?ngay_nhan=${encodeURIComponent(nhan.value)}&ngay_tra=${encodeURIComponent(tra.value)}`;
    try{
      const res = await fetch(url, { headers:{'Accept':'application/json'}});
      const text = await res.text();
      let data; try{ data = JSON.parse(text); }catch{ throw new Error('Phản hồi không phải JSON:\n'+text); }
      if (!Array.isArray(data)) throw new Error(data.error || 'Không tải được danh sách phòng');

      selectPhong.innerHTML = '<option value="">-- Chọn phòng trống --</option>';
      for (const r of data){
        const opt = document.createElement('option');
        opt.value = r.PhongID;
        const gia = Number(r.GiaTien);
        opt.textContent = `${r.TenPhong} (#${r.PhongID}) - ${r.LoaiPhong} - ${Number.isFinite(gia)?gia.toLocaleString():r.GiaTien}đ`;
        selectPhong.appendChild(opt);
      }
    }catch(e){ console.error(e); alert(e.message); selectPhong.innerHTML='<option value="">(Không tải được danh sách phòng)</option>'; }
  }
  if (nhan && tra){ nhan.addEventListener('change', loadRooms); tra.addEventListener('change', loadRooms); }

  // Select2 khách hàng
  const $sel = $('#sel-khachhang');
  $sel.select2({
    placeholder:'-- Chọn khách hàng --', width:'100%',
    ajax:{ url:'ajax_search_khachhang.php', dataType:'json', delay:250,
      data: p => ({ q: p.term||'', page: p.page||1 }),
      processResults: (data, p)=>{ p.page=p.page||1; return { results:data.results||[], pagination:{more:!!data.more} }; },
      cache:true
    },
    minimumInputLength:0,
    language:{ inputTooShort:()=> 'Nhập để tìm...', searching:()=> 'Đang tìm...', noResults:()=> 'Không tìm thấy' },
    templateResult:i=> i.loading? i.text : $(`<div>${i.text}${i.email?` • ${i.email}`:''}${i.sdt?` • ${i.sdt}`:''}</div>`),
    templateSelection:i=> i.text || i.id
  });

  // Thêm nhanh KH
  const formQuick = document.getElementById('form-quick-kh');
  formQuick.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(formQuick);
    try{
      const res = await fetch('ajax_quick_add_khachhang.php', { method:'POST', body: fd });
      const text = await res.text(); let data;
      try{ data = JSON.parse(text); }catch{ throw new Error('Phản hồi không phải JSON:\n'+text); }
      if (!data || !data.id) throw new Error(data.error || 'Không lưu được khách.');

      const option = new Option(data.text, data.id, true, true);
      $sel.append(option).trigger('change');

      const modalEl = document.getElementById('modalQuickKH');
      bootstrap.Modal.getInstance(modalEl).hide();
      formQuick.reset();
    }catch(err){ console.error(err); alert(err.message); }
  });
})();
</script>
