<?php
// admin/thong_bao.php

// Kết nối CSDL và khởi động session
require_once 'includes/DB_connect.php'; 

// 1. Lấy thông báo và URL trả về từ session
$message = isset($_SESSION['message']) ? $_SESSION['message'] : 'Không có thông báo.';
$message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info'; // success, danger, warning, info
$return_url = isset($_SESSION['return_url']) ? $_SESSION['return_url'] : 'index.php';

// 2. Xóa session đi ngay để không hiển thị lại khi F5
unset($_SESSION['message']);
unset($_SESSION['message_type']);
unset($_SESSION['return_url']);

// 3. Cài đặt tự động chuyển hướng
$redirect_delay = 3; // Số giây
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Thông báo - Quản lý Khách sạn</title>
  
  <meta http-equiv="refresh" content="<?php echo $redirect_delay; ?>;url=<?php echo htmlspecialchars($return_url); ?>">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
  <main>
    <div class="container">

      <section class="section min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0">
              <div class="card-body p-5">
                
                <?php
                // Chọn icon và màu sắc dựa trên loại thông báo
                $icon_class = 'bi-info-circle-fill';
                $text_color = 'info';
                
                if ($message_type == 'success') {
                    $icon_class = 'bi-check-circle-fill';
                    $text_color = 'success';
                } elseif ($message_type == 'danger') {
                    $icon_class = 'bi-exclamation-triangle-fill';
                    $text_color = 'danger';
                } elseif ($message_type == 'warning') {
                    $icon_class = 'bi-exclamation-triangle-fill';
                    $text_color = 'warning';
                }
                ?>
                
                <div class="text-center">
                  <i class="bi <?php echo $icon_class; ?> text-<?php echo $text_color; ?>" style="font-size: 5rem;"></i>
                  
                  <h3 class="card-title pt-3 pb-0 fs-2 text-dark">Thông báo</h3>
                  
                  <p class="fs-5 text-dark"><?php echo htmlspecialchars($message); ?></p>
                  
                  <hr>
                  
                  <p class="text-muted small">
                    Bạn sẽ được tự động chuyển về trang trước sau <strong><?php echo $redirect_delay; ?></strong> giây.
                  </p>
                  
                  <a href="<?php echo htmlspecialchars($return_url); ?>" class="btn btn-primary btn-lg">
                    Quay về ngay
                  </a>
                </div>

              </div>
            </div>
          </div>
        </div>
      </section>

    </div>
  </main>
</body>
</html>