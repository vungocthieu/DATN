


<?php
// admin/ql_datphong/datphong.php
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
$view_filter = isset($_GET['view_filter']) ? $_GET['view_filter'] : 'active'; // 'active' hoặc 'cancelled'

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
$sql_select = "FROM datphong dp 
               JOIN khachhang kh ON dp.KhachHangID = kh.KhachHangID 
               JOIN phong p ON dp.PhongID = p.PhongID";

// Xử lý WHERE theo Bộ lọc (Filter)
if ($view_filter == 'cancelled') {
    $sql_where = " WHERE dp.TrangThai = 'Đã hủy'";
} else {
    $sql_where = " WHERE dp.TrangThai != 'Đã hủy'"; 
}

// Xử lý WHERE theo Tìm kiếm (Search)
if (!empty($search_query)) {
    $sql_where .= " AND (kh.HoTen LIKE ? OR kh.Email LIKE ? OR p.LoaiPhong LIKE ? OR dp.TrangThai LIKE ?)";
    $params = [$search_term, $search_term, $search_term, $search_term];
    $types = "ssss"; 
}

// 2e. Lấy TỔNG SỐ đơn
$sql_count = "SELECT COUNT(dp.DatPhongID) as total " . $sql_select . $sql_where;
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
$sql_data = "SELECT dp.*, kh.HoTen as TenKhachHang, kh.Email, p.LoaiPhong, dp.NgayHuy 
             " . $sql_select . $sql_where . " 
             ORDER BY dp.NgayDat DESC";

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
$base_link_params = "page=ql_datphong&view_filter=$view_filter";
?>

<div class="pagetitle">
  <h1>Quản lý Đặt phòng</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item active">Quản lý Đặt phòng</li>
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
            <h5 class="card-title">Danh sách Đặt phòng (<?php echo $total_rows; ?> đơn)</h5>
            
            <ul class="nav nav-tabs nav-tabs-bordered" role="tablist">
              <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo ($view_filter == 'active') ? 'active' : ''; ?>" 
                   href="index.php?page=ql_datphong&view_filter=active">
                   Đang hoạt động
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo ($view_filter == 'cancelled') ? 'active' : ''; ?>" 
                   href="index.php?page=ql_datphong&view_filter=cancelled">
                   Đã hủy
                </a>
              </li>
            </ul>
          </div>
          
          <div class="row mb-3 mt-3 align-items-center">
            
            <div class="col-md-3">
              <a href="index.php?page=ql_datphong_them" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Thêm Đặt phòng
              </a>
            </div>

            <div class="col-md-3">
              <form method="GET" action="index.php" class="d-flex align-items-center">
                <input type="hidden" name="page" value="ql_datphong">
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
                <input type="hidden" name="page" value="ql_datphong">
                <input type="hidden" name="view_filter" value="<?php echo $view_filter; ?>">
                <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                
                <input class="form-control me-2" type="search" 
                       placeholder="Tìm theo tên khách, email, phòng, trạng thái..." 
                       name="search_query" 
                       value="<?php echo htmlspecialchars($search_query); ?>">
                <button class="btn btn-outline-success" type="submit">Tìm</button>
                <a href="index.php?page=ql_datphong&view_filter=<?php echo $view_filter; ?>&limit=<?php echo $limit; ?>" class="btn btn-outline-secondary ms-1">Reset</a>
              </form>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-bordered" style="min-width: 1200px;">
              <thead>
                <tr>
                  <th scope="col" class="text-center">ID</th>
                  <th scope="col">Khách hàng</th>
                  <th scope="col">Phòng</th>
                  <th scope="col" class="text-center">Ngày Đặt</th>
                  <th scope="col" class="text-center">Nhận phòng</th>
                  <th scope="col" class="text-center">Trả phòng</th>
                  <th scope="col" class="text-center">Trạng Thái</th>
                  <th scope="col" class="text-center">Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if ($result->num_rows > 0) {
                  $restore_time_limit = 24 * 3600; 
                  $current_time = time();

                  while($row = $result->fetch_assoc()) {
                    $trang_thai_badge = 'bg-secondary'; 
                    if ($row["TrangThai"] == 'Đang chờ') {
                        $trang_thai_badge = 'bg-warning text-dark';
                    } elseif ($row["TrangThai"] == 'Hoàn thành') {
                        $trang_thai_badge = 'bg-success';
                    } elseif ($row["TrangThai"] == 'Đã hủy') {
                        $trang_thai_badge = 'bg-danger';
                    }
                  
                    echo "<tr>";
                    echo "<th scope='row' class='text-center'>" . $row["DatPhongID"] . "</th>";
                    echo "<td>
                            <strong>" . htmlspecialchars($row["TenKhachHang"]) . "</strong>
                            <br><small>" . htmlspecialchars($row["Email"]) . "</small>
                          </td>";
                    echo "<td>" . htmlspecialchars($row["LoaiPhong"]) . "</td>";
                    echo "<td class='text-center'>" . date('d/m/Y', strtotime($row["NgayDat"])) . "</td>";
                    echo "<td class='text-center'>" . date('d/m/Y', strtotime($row["NgayNhanPhong"])) . "</td>";
                    echo "<td class='text-center'>" . date('d/m/Y', strtotime($row["NgayTraPhong"])) . "</td>";
                    echo "<td class='text-center'><span class='badge " . $trang_thai_badge . "'>" . $row["TrangThai"] . "</span></td>";
                    
                    echo "<td class='text-center'>";
                    $confirm_js = "return confirm('Bạn có chắc chắn?');";
                    $base_action_url = "index.php?$base_link_params&action=update_status&id=" . $row["DatPhongID"];
                    
                    echo "<a href='index.php?page=ql_datphong_chitiet&id=" . $row["DatPhongID"] . "' class='btn btn-info btn-sm me-1' title='Chi tiết Dịch vụ'><i class='bi bi-card-list'></i></a>";

                    if ($row["TrangThai"] != 'Đã hủy') {
                        echo "<a href='index.php?page=ql_datphong_sua&id=" . $row["DatPhongID"] . "' class='btn btn-warning btn-sm me-1' title='Sửa chi tiết'><i class='bi bi-pencil-square'></i></a>";
                    }

                    if ($row["TrangThai"] == 'Đang chờ') {
                        echo "<a href='$base_action_url&status=Hoàn thành' 
                               class='btn btn-success btn-sm me-1' title='Xác nhận' onclick=\"$confirm_js\"><i class='bi bi-check-lg'></i></a>";
                        echo "<a href='$base_action_url&status=Đã hủy' 
                               class='btn btn-danger btn-sm' title='Hủy đơn' onclick=\"$confirm_js\"><i class='bi bi-x-lg'></i></a>";
                    } elseif ($row["TrangThai"] == 'Hoàn thành') {
                        echo "<a href='$base_action_url&status=Đã hủy' 
                               class='btn btn-danger btn-sm' title='Hủy đơn' onclick=\"$confirm_js\"><i class='bi bi-x-lg'></i></a>";
                    
                    } elseif ($row["TrangThai"] == 'Đã hủy') {
                        if ($row['NgayHuy'] != NULL) {
                            $time_cancelled = strtotime($row['NgayHuy']);
                            $time_diff = $current_time - $time_cancelled;

                            if ($time_diff < $restore_time_limit) {
                                echo "<a href='$base_action_url&status=Đang chờ' 
                                       class='btn btn-primary btn-sm' title='Khôi phục' onclick=\"$confirm_js\"><i class='bi bi-arrow-counterclockwise'></i></a>";
                            } else {
                                echo "<span class='badge bg-dark'>Đã khóa</span>";
                            }
                        }
                    }
                    echo "</td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='8' class='text-center'>Không tìm thấy đơn đặt phòng nào.</td></tr>";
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