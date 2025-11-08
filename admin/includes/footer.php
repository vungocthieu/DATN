<?php
// admin/includes/footer.php
?>
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
    </div>
  </footer><a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assetsS/vendor/tinymce/tinymce.min.js"></script>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script src="assets/js/main.js"></script>

  <script>
    $(document).ready(function() {
        // Kích hoạt Select2
        $('.select2-searchable').select2({
            theme: 'bootstrap-5' 
        });

        // ======================================================
        // LOGIC AJAX CHO KIỂM TRA PHÒNG
        // ======================================================

        var $ngayNhanInput = $('#datphong_ngay_nhan');
        var $ngayTraInput = $('#datphong_ngay_tra');
        var $phongSelect = $('#datphong_phong_id');
        var $datphongIdEdit = $('#datphong_id_edit'); 
        var $originalPhongId = $('#original_phong_id_hidden'); 

        function updateAvailableRooms() {
            var ngay_nhan = $ngayNhanInput.val();
            var ngay_tra = $ngayTraInput.val();
            var datphong_id_edit = $datphongIdEdit.val() || 0;
            var original_phong_id = $originalPhongId.val() || 0;

            if (ngay_nhan && ngay_tra && ngay_tra > ngay_nhan) {
                
                $phongSelect.prop('disabled', true).html('<option value="">Đang tải danh sách phòng...</option>');

                $.getJSON(
                    'ajax_check_rooms.php', 
                    {
                        ngay_nhan: ngay_nhan,
                        ngay_tra: ngay_tra,
                        datphong_id_edit: datphong_id_edit,
                        original_phong_id: original_phong_id
                    }, 
                    function(data) { // HÀM SUCCESS
                        $phongSelect.prop('disabled', false).empty(); 

                        if (data && data.length > 0) {
                            $phongSelect.append('<option value="">-- Đã tìm thấy ' + data.length + ' phòng trống --</option>');
                            
                            $.each(data, function(index, phong) {
                                var gia = parseFloat(phong.GiaTien).toLocaleString('vi-VN');
                                var text = phong.LoaiPhong + ' - ' + gia + ' VNĐ';
                                
                                var isSelected = (phong.PhongID == original_phong_id);
                                if (phong.PhongID == original_phong_id) {
                                     text += ' (Phòng hiện tại)';
                                }

                                $phongSelect.append(
                                    $('<option>', {
                                        value: phong.PhongID,
                                        text: text,
                                        selected: isSelected
                                    })
                                );
                            });
                        } else {
                            $phongSelect.append('<option value="" disabled>Không tìm thấy phòng nào trống!</option>');
                        }
                    }
                ).fail(function(jqXHR, textStatus, errorThrown) { // HÀM FAIL
                    var errorMsg = "Lỗi khi tải danh sách phòng.";
                    if (jqXHR.responseJSON && jqXHR.responseJSON.error) {
                        errorMsg = "Lỗi: " + jqXHR.responseJSON.error;
                    } else if (jqXHR.status == 404) {
                        errorMsg = "Lỗi 404: Không tìm thấy file ajax_check_rooms.php";
                    } else if (jqXHR.status == 500) {
                         errorMsg = "Lỗi 500: Lỗi máy chủ (kiểm tra file PHP).";
                    }
                    
                    $phongSelect.prop('disabled', true).html('<option value="">' + errorMsg + '</option>');
                });

            } else {
                $phongSelect.prop('disabled', true).html('<option value="">Vui lòng chọn ngày nhận/trả hợp lệ</option>');
            }
        }

        $ngayNhanInput.on('change', updateAvailableRooms);
        $ngayTraInput.on('change', updateAvailableRooms);

        if ($datphongIdEdit.length > 0) {
            updateAvailableRooms();
        }
    });
  </script>
  </body>
</html>