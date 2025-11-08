<?php

require_once 'includes/DB_connect.php';

// Khởi tạo biến lỗi
$error_message = '';

// 1. Nếu đã đăng nhập, chuyển hướng đến index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// 2. Xử lý khi form được gửi đi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $matkhau = $_POST['matkhau'];

    if (empty($email) || empty($matkhau)) {
        $error_message = "Vui lòng nhập cả email và mật khẩu!";
    } else {
        // 3. Chuẩn bị truy vấn (dùng prepared statement để chống SQL Injection)
        $sql = "SELECT NguoiDungID, HoTen, Email, MatKhau, VaiTroID FROM nguoidung WHERE Email = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // 4. Xác thực mật khẩu
            // Dữ liệu mẫu của bạn dùng mật khẩu 'password123' (văn bản thuần).
            // Thực tế: nên dùng password_verify($matkhau, $user['MatKhau'])
            
            if ($matkhau == $user['MatKhau']) {
                // Đăng nhập thành công! Lưu vào session
                $_SESSION['user_id'] = $user['NguoiDungID'];
                $_SESSION['ho_ten'] = $user['HoTen'];
                $_SESSION['vai_tro_id'] = $user['VaiTroID'];
                
                // Chuyển hướng đến trang dashboard
                header("Location: index.php");
                exit();
            } else {
                $error_message = "Sai mật khẩu!";
            }
        } else {
            $error_message = "Email không tồn tại!";
        }
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Đăng nhập - Quản lý Khách sạn</title>
  
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="#" class="logo d-flex align-items-center w-auto">
                  <span class="d-none d-lg-block">Quản lý Khách sạn</span>
                </a>
              </div><div class="card mb-3">
                <div class="card-body">
                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Đăng nhập tài khoản</h5>
                  </div>

                  <form class="row g-3 needs-validation" method="POST" action="login.php" novalidate>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Email</label>
                      <input type="email" name="email" class="form-control" id="yourEmail" required>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Mật khẩu</label>
                      <input type="password" name="matkhau" class="form-control" id="yourPassword" required>
                    </div>

                    <?php if (!empty($error_message)): ?>
                    <div class="col-12">
                      <div class="alert alert-danger" role="alert">
                        <?php echo $error_message; ?>
                      </div>
                    </div>
                    <?php endif; ?>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>