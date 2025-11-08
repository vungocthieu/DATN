<?php
// admin/ql_phong/phong.php
// Biến $conn đã có sẵn từ file index.php

// --- 1. XỬ LÝ THÔNG BÁO NỔI ---
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
$message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : '';
if ($message) {
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// --- 2. XỬ LÝ TÌM KIẾM & PHÂN TRANG ---
$default_limit = 5; 
$limit_options = [5, 10, 15, 999999]; 
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : $default_limit;
if (!in_array($limit, $limit_options)) {
    $limit = $default_limit;
}
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$offset = ($page - 1) * $limit;

$search_query = isset($_GET['search_query']) ? $_GET['search_query'] : '';
$search_term = "%" . $search_query . "%";
$params = [];
$types = "";

$sql_select = "FROM phong";
$sql_where = ""; 

if (!empty($search_query)) {
    $sql_where = " WHERE LoaiPhong LIKE ? OR MoTa LIKE ?";
    $params[] = $search_term;
    $params[] = $search_term;
    $types = "ss"; 
}

$sql_count = "SELECT COUNT(PhongID) as total " . $sql_select . $sql_where;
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

$sql_data = "SELECT * " . $sql_select . $sql_where . " ORDER BY PhongID DESC";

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

$base_link_params = "page=ql_phong";
?>

<div class="pagetitle">
  <h1>Quản lý Phòng</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
      <li class="breadcrumb-item active">Quản lý Phòng</li>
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
          <h5 class="card-title">Danh sách Phòng (<?php echo $total_rows; ?> phòng)</h5>
          
          <div class="row mb-3 align-items-center">
            
            <div class="col-md-3">
              <a href="index.php?page=ql_phong_them" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Thêm phòng
              </a>
            </div>

            <div class="col-md-3">
              <form method="GET" action="index.php" class="d-flex align-items-center">
                <input type="hidden" name="page" value="ql_phong">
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
                <input type="hidden" name="page" value="ql_phong">
                <input type="hidden" name="limit" value="<?php echo $limit; ?>">
                
                <input class="form-control me-2" type="search" 
                       placeholder="Tìm theo loại phòng, mô tả..." 
                       name="search_query" 
                       value="<?php echo htmlspecialchars($search_query); ?>">
                <button class="btn btn-outline-success" type="submit">Tìm</button>
                <a href="index.php?page=ql_phong&limit=<?php echo $limit; ?>" class="btn btn-outline-secondary ms-1">Reset</a>
              </form>
            </div>
          </div>

          <table class="table table-hover table-bordered">
            <thead>
              <tr>
                <th scope="col" class="text-center">ID</th>
                <th scope="col" class="text-center">Hình ảnh</th>
                <th scope="col">Loại Phòng</th>
                <th scope="col">Giá Tiền (VNĐ)</th>
                <th scope="col" class="text-center">Trạng Thái</th>
                <th scope="col" class="text-center">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $trang_thai_badge = 'bg-success'; // Trống
                    if ($row["TrangThai"] == 'Đã đặt') {
                        $trang_thai_badge = 'bg-warning text-dark';
                    } elseif ($row["TrangThai"] == 'Đang sửa chữa') {
                        $trang_thai_badge = 'bg-danger';
                    }
                  
                    echo "<tr>";
                    echo "<th scope='row' class='text-center'>" . $row["PhongID"] . "</th>";
                    
                    // [THAY ĐỔI] Thêm style CSS để fix kích thước
                    echo "<td class='text-center'>";
                    $img_src = 'assets/img/no-image.png'; // Ảnh placeholder mặc định
                    if (!empty($row["HinhAnh"]) && file_exists($row["HinhAnh"])) {
                        $img_src = htmlspecialchars($row["HinhAnh"]);
                    }
                    echo "<img src='$img_src' class='img-thumbnail' 
                               style='width: 100px; height: 60px; object-fit: cover;'>";
                    echo "</td>";

                    echo "<td>" . htmlspecialchars($row["LoaiPhong"]) . "</td>";
                    echo "<td>" . number_format($row["GiaTien"], 0, ',', '.') . "</td>"; 
                    echo "<td class='text-center'><span class='badge " . $trang_thai_badge . "'>" . $row["TrangThai"] . "</span></td>";
                    
                    echo "<td class='text-center'>";
                    echo "<a href='index.php?page=ql_phong_sua&id=" . $row["PhongID"] . "' class='btn btn-warning btn-sm me-1' title='Sửa'><i class='bi bi-pencil-square'></i></a>";
                    echo "<a href='index.php?page=ql_phong&action=delete&id=" . $row["PhongID"] . "' class='btn btn-danger btn-sm' 
                           title='Xóa' onclick='return confirm(\"Bạn có chắc chắn muốn xóa phòng này? Dữ liệu liên quan (ảnh) cũng sẽ bị xóa!\");'>
                           <i class='bi bi-trash'></i>
                         </a>";
                    echo "</td>";
                    echo "</tr>";
                }
              } else {
                echo "<tr><td colspan='7' class='text-center'>Không tìm thấy phòng nào.</td></tr>";
              }
              $stmt_data->close();
              ?>
            </tbody>
          </table>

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