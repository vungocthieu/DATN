<?php
// admin/includes/live_search.php
// Drop-in Live Search cho bảng ngay trong trang (client-side, không reload).

?>
<div class="row mb-3 live-search-wrap">
  <div class="col-sm-6">
    <div class="input-group">
      <span class="input-group-text">Tìm kiếm</span>
      <input type="text"
             class="form-control live-search-input"
             placeholder="Nhập để tìm nhanh trong bảng này...">
      <button type="button" class="btn btn-outline-secondary" data-live-clear title="Xóa tìm kiếm">✕</button>
    </div>
    <div class="form-text">Gõ là lọc ngay. Xóa ô tìm để hiện lại toàn bộ.</div>
    <div class="small text-muted live-search-status" style="margin-top:4px"></div>
  </div>
</div>

<script>
(function(){
  // Tránh nạp script nhiều lần nếu include Live Search nhiều trang
  if (window.__LIVE_SEARCH_BOUND__) return;
  window.__LIVE_SEARCH_BOUND__ = true;

  const DEBOUNCE_MS = 120;

  function normalize(str){
    // Bỏ dấu tiếng Việt + lowercase
    return (str || '')
      .toString()
      .toLowerCase()
      .normalize('NFD')
      .replace(/\p{Diacritic}/gu,'')
      .trim();
  }

  function debounce(fn, ms) {
    let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), ms); };
  }

  function findTargetTable(input) {
    // Tìm bảng gần nhất trong cùng "card-body" (hoặc container gần nhất)
    let el = input;
    while (el && !el.classList?.contains('card-body')) el = el.parentElement;
    let scope = el || document;
    const table = scope.querySelector('table');
    return table || document.querySelector('table');
  }

  function filterTable(table, q, statusEl){
    const tbody = table?.querySelector('tbody');
    if (!tbody) return;
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const needle = normalize(q);

    let showCount = 0;
    rows.forEach(tr => {
      const hay = normalize(tr.textContent);
      const matched = !needle || hay.includes(needle);
      tr.style.display = matched ? '' : 'none';
      if (matched) showCount++;
    });

    if (statusEl) {
      const total = rows.length;
      statusEl.textContent = needle
        ? `Hiển thị ${showCount}/${total} dòng (lọc theo: "${q}")`
        : `Hiển thị ${total}/${total} dòng`;
    }
  }

  function bindLiveSearch(input){
    const wrap = input.closest('.live-search-wrap') || document;
    const statusEl = wrap.querySelector('.live-search-status');
    const table = findTargetTable(input);
    if (!table) return;

    const run = debounce(() => filterTable(table, input.value, statusEl), DEBOUNCE_MS);
    input.addEventListener('input', run);

    const clearBtn = wrap.querySelector('[data-live-clear]');
    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        input.value = '';
        filterTable(table, '', statusEl);
        input.focus();
      });
    }

    // Init lần đầu
    filterTable(table, input.value, statusEl);
  }

  // Tự động gắn cho tất cả input live-search trên trang
  document.querySelectorAll('.live-search-input').forEach(bindLiveSearch);
})();
</script>
