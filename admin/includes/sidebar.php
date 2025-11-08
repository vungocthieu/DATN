<?php
// admin/includes/sidebar.php

// Lấy trang hiện tại để active menu
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link <?php echo ($current_page == 'dashboard') ? '' : 'collapsed'; ?>" href="index.php?page=dashboard">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li><li class="nav-heading">Quản lý</li>

    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_phong') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_phong">
        <i class="bi bi-door-open"></i><span>Quản lý Phòng</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_datphong') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_datphong">
        <i class="bi bi-calendar-check"></i><span>Quản lý Đặt phòng</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_khachhang') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_khachhang">
        <i class="bi bi-people"></i><span>Quản lý Khách hàng</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_dichvu') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_dichvu">
        <i class="bi bi-cup-straw"></i><span>Quản lý Dịch vụ</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_khuyenmai') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_khuyenmai">
        <i class="bi bi-tags"></i><span>Quản lý Khuyến mãi</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_nhanvien') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_nhanvien">
        <i class="bi bi-person-badge"></i><span>Quản lý Nhân viên</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link <?php echo (strpos($current_page, 'ql_thanhtoan') !== false) ? '' : 'collapsed'; ?>" href="index.php?page=ql_thanhtoan">
        <i class="bi bi-cash-coin"></i><span>Quản lý Thanh toán</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link <?php echo ($current_page == 'chatbox') ? '' : 'collapsed'; ?>" href="index.php?page=chatbox">
        <i class="bi bi-chat-dots"></i><span>Chatbox</span>
      </a>
    </li>

  </ul>
</aside>```