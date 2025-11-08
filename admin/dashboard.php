<?php
// admin/dashboard.php
// Biến $conn đã có từ index.php

// Truy vấn thống kê
$phong_count = $conn->query("SELECT COUNT(PhongID) as total FROM phong")->fetch_assoc()['total'];
$khach_count = $conn->query("SELECT COUNT(KhachHangID) as total FROM khachhang")->fetch_assoc()['total'];
$datphong_cho_count = $conn->query("SELECT COUNT(DatPhongID) as total FROM datphong WHERE TrangThai = 'Đang chờ'")->fetch_assoc()['total'];
$doanh_thu_homnay = $conn->query("SELECT SUM(SoTien) as total FROM thanhtoan WHERE NgayThanhToan = CURDATE()")->fetch_assoc()['total'];
$doanh_thu_homnay = $doanh_thu_homnay ? $doanh_thu_homnay : 0; // Tránh lỗi null
?>

<div class="pagetitle">
  <h1>Dashboard</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item active">Dashboard</li>
    </ol>
  </nav>
</div><section class="section dashboard">
  <div class="row">
    <div class="col-lg-12">
      <div class="row">

        <div class="col-xxl-3 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
              <h5 class="card-title">Doanh thu <span>| Hôm nay</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="ps-3">
                  <h6><?php echo number_format($doanh_thu_homnay, 0, ',', '.'); ?></h6>
                  <span class="text-muted small pt-2 ps-1">VNĐ</span>
                </div>
              </div>
            </div>
          </div>
        </div><div class="col-xxl-3 col-md-6">
          <div class="card info-card revenue-card">
            <div class="card-body">
              <h5 class="card-title">Đặt phòng <span>| Đang chờ</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-calendar-check"></i>
                </div>
                <div class="ps-3">
                  <h6><?php echo $datphong_cho_count; ?></h6>
                </div>
              </div>
            </div>
          </div>
        </div><div class="col-xxl-3 col-xl-6">
          <div class="card info-card customers-card">
            <div class="card-body">
              <h5 class="card-title">Tổng Khách hàng</h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-people"></i>
                </div>
                <div class="ps-3">
                  <h6><?php echo $khach_count; ?></h6>
                </div>
              </div>
            </div>
          </div>
        </div><div class="col-xxl-3 col-xl-6">
          <div class="card info-card rooms-card"> <div class="card-body">
              <h5 class="card-title">Tổng số phòng</h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-door-open"></i>
                </div>
                <div class="ps-3">
                  <h6><?php echo $phong_count; ?></h6>
                </div>
              </div>
            </div>
          </div>
        </div></div>
    </div>
  </div>
</section>