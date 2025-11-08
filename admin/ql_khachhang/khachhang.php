<?php
// admin/ql_khachhang/khachhang.php
// Biến $conn đã có sẵn từ file index.php

// --- 1. XỬ LÝ THÔNG BÁO NỔI ---
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
$message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : '';
if ($message) {
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// --- 2. XỬ LÝ TÌM KIẾM, LỌC & PHÂN TRANG ---

// 2a. Cài đặt bộ lọc (Filter)
$view_filter = isset($_GET['view_filter']) ? $_GET['view_filter'] : 'active'; // 'active' hoặc 'locked'

// 2b. Cài đặt phân trang
$default_limit = 5; 
$limit_options = [5, 10, 15, 999999]; 
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : $default_limit;
if (!in_array($limit, $limit_options)) {
    $limit = $default_limit;
}
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$offset = ($page - 1) * $limit;

// 2c. Cài đặt tìm kiếm
$search_query = isset($_GET['search_query']) ? $_GET['search_query'] : '';
$search_term = "%" . $search_query . "%";
$params = [];
$types = "";

// 2d. Xây dựng SQL
$sql_select = "FROM khachhang";

// Xử lý WHERE theo Bộ lọc (Filter)
if ($view_filter == 'locked') {
    $sql_where = " WHERE TrangThai = 'Đã khóa'";
} else {
    // Mặc định là 'active'
    $sql_where = " WHERE TrangThai = 'Hoạt động'"; 
}

// Xử lý WHERE theo Tìm kiếm (Search)
if (!empty($search_query)) {
    $sql_where .= " AND (HoTen LIKE ? OR Email LIKE ? OR SoDienThoai LIKE ?)";
    $params = [$search_term, $search_term, $search_term];
    $types = "sss"; 
}

// 2e. Lấy TỔNG SỐ khách
$sql_count = "SELECT COUNT(KhachHangID) as total " . $sql_select . $sql_where;
$stmt_count = $conn->prepare($sql_count);
if (!empty($params)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_rows = $stmt_count->get_result()->fetch_assoc()['total'];

$total_pages = 1; 
if ($limit != 999999) {
    $total_pages = ceil($total_rows / $limit);
}
$stmt_count->close();

// 2f. Lấy DỮ LIỆU
$sql_data = "SELECT * " . $sql_select . $sql_where . " 
             ORDER BY KhachHangID DESC";

if ($limit != 999999) { 
    $sql_data .= " LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii"; 
}

$stmt_data = $conn->prepare($sql_data);
if (!empty($params)) { 
    $stmt_data->bind_param($types, ...$params);
}
$stmt_data->execute();
$result = $stmt_data->get_result();

// URL cơ sở cho các link, giữ nguyên bộ lọc
$base_link_params = "page=ql_khachhang&view_filter=$view_filter";
?>

<div class="pagetitle">
  <h1>Quản lý Khách hàng</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item active">Quản lý Khách hàng</li>
    </ol>
  </nav>
</div><?php if ($message): ?>
<div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
    <i class="bi <?php echo ($message_type == 'success') ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title">Danh sách Khách hàng (<?php echo $total_rows; ?>)</h5>
            <ul class="nav nav-tabs nav-tabs-bordered" role="tablist">
              <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo ($view_filter == 'active') ? 'active' : ''; ?>" 
                   href="index.php?page=ql_khachhang&view_filter=active">
                   Hoạt động
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo ($view_filter == 'locked') ? 'active' : ''; ?>" 
                   href="index.php?page=ql_khachhang&view_filter=locked">
                   Đã khóa
                </a>
              </li>
            </ul>
          </div>
          
          <div class="row mb-3 mt-3 align-items-center">
            
            <div class="col-md-3">
              <a href="index.php?page=ql_khachhang_them" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Thêm Khách hàng
              </a>
            </div>

            <div class="col-md-3">
              <form method="GET" action="index.php" class="d-flex align-items-center">
                <input type="hidden" name="page" value="ql_khachhang">
                <input type="hidden" name="view_filter" value="<?php echo $view_filter; ?>">
                <?php if (!empty($search_query)): ?>
                  <input type="hidden" name="search_query" value="<?php echo htmlspecialchars($search_query); ?>">
                <?php endif; ?>
                
                <label for="limit" class="form-label me-2 mb-0" style="white-space: nowrap;">Hiển thị:</label>
                <select class="form-select" name="limit" id="limit" onchange="this.form.submit()">
                  <option value="5" <?php echo ($limit == 5) ? 'selected' : ''; ?>>5</option>
                  <option value="10" <?php echo ($limit == 10) ? 'selected' : ''; ?>>10</option>
                  <option value="15" <?php echo ($limit == 15) ? 'selected' : ''; ?>>15</option>
                  <option value="999999" <?php echo ($limit == 999999) ? 'selected' : ''; ?>>Tất cả</option>
                </select>
              </form>
            </div>

            <div class="col-md-6">
              <form class="d-flex" method="GET" action="index.php">
                <input type="hidden" name="page" value="ql_khachhang">
                <input type="hidden" name="view_filter" value="<?php echo $view_filter; ?>">
                <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                
                <input class="form-control me-2" type="search" 
                       placeholder="Tìm theo tên, email, SĐT..." 
                       name="search_query" 
                       value="<?php echo htmlspecialchars($search_query); ?>">
                <button class="btn btn-outline-success" type="submit">Tìm</button>
                <a href="index.php?page=ql_khachhang&view_filter=<?php echo $view_filter; ?>&limit=<?php echo $limit; ?>" class="btn btn-outline-secondary ms-1">Reset</a>
              </form>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-bordered" style="min-width: 1000px;">
              <thead>
                <tr>
                  <th scope="col" class="text-center">ID</th>
                  <th scope="col">Họ Tên</th>
                  <th scope="col">Thông tin liên hệ</th>
                  <th scope="col">Địa chỉ</th>
                  <th scope="col" class="text-center">Giới tính</th>
                  <th scope="col" class="text-center">Ngày sinh</th>
                  <th scope="col" class="text-center">Trạng Thái</th>
                  <th scope="col" class="text-center">Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if ($result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    
                    $trang_thai_badge = ($row["TrangThai"] == 'Hoạt động') ? 'bg-success' : 'bg-danger';
                  
                    echo "<tr>";
                    echo "<th scope='row' class='text-center'>" . $row["KhachHangID"] . "</th>";
                    echo "<td><strong>" . htmlspecialchars($row["HoTen"]) . "</strong></td>";
                    echo "<td>
                            <i class='bi bi-envelope'></i> " . htmlspecialchars($row["Email"]) . "
                            <br><i class='bi bi-phone'></i> " . htmlspecialchars($row["SoDienThoai"]) . "
                          </td>";
                    echo "<td>" . htmlspecialchars($row["DiaChi"]) . "</td>";
                    echo "<td class='text-center'>" . htmlspecialchars($row["GioiTinh"]) . "</td>";
                    echo "<td class='text-center'>" . ($row["NgaySinh"] ? date('d/m/Y', strtotime($row["NgaySinh"])) : '') . "</td>";
                    echo "<td class='text-center'><span class='badge " . $trang_thai_badge . "'>" . $row["TrangThai"] . "</span></td>";
                    
                    // Nút hành động
                    echo "<td class='text-center'>";
                    $confirm_js = "return confirm('Bạn có chắc chắn?');";
                    $base_action_url = "index.php?$base_link_params&action=update_status&id=" . $row["KhachHangID"];
                    
                    echo "<a href='index.php?page=ql_khachhang_sua&id=" . $row["KhachHangID"] . "' class='btn btn-warning btn-sm me-1' title='Sửa'><i class='bi bi-pencil-square'></i></a>";

                    if ($row["TrangThai"] == 'Hoạt động') {
                        echo "<a href='$base_action_url&status=Đã khóa' 
                               class='btn btn-danger btn-sm' title='Khóa' onclick=\"$confirm_js\"><i class='bi bi-lock-fill'></i></a>";
                    } else {
                         echo "<a href='$base_action_url&status=Hoạt động' 
                               class='btn btn-success btn-sm' title='Mở khóa' onclick=\"$confirm_js\"><i class='bi bi-unlock-fill'></i></a>";
                    }
                    echo "</td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='8' class='text-center'>Không tìm thấy khách hàng nào.</td></tr>";
                }
                $stmt_data->close();
                ?>
              </tbody>
            </table>
          </div>
          <?php if ($total_pages > 1 && $limit != 999999): ?>
          <nav aria-label="Page navigation" class="mt-3">
            <ul class="pagination justify-content-center">
              <?php
              $base_url = "index.php?$base_link_params&limit=" . $limit; 
              if (!empty($search_query)) {
                  $base_url .= "&search_query=" . urlencode($search_query);
              }
              
              if ($page > 1) {
                  echo '<li class="page-item"><a class="page-link" href="' . $base_url . '&p=' . ($page - 1) . '">Previous</a></li>';
              } else {
                  echo '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
              }
              for ($i = 1; $i <= $total_pages; $i++) {
                  $active = ($i == $page) ? 'active' : '';
                  echo '<li class="page-item ' . $active . '"><a class="page-link" href="' . $base_url . '&p=' . $i . '">' . $i . '</a></li>';
              }
              if ($page < $total_pages) {
                  echo '<li class="page-item"><a class="page-link" href="' . $base_url . '&p=' . ($page + 1) . '">Next</a></li>';
              } else {
                  echo '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
              }
              ?>
            </ul>
          </nav>
          <?php endif; ?>
          </div>
      </div>
    </div>
  </div>
</section>