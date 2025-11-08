<?php
// admin/index.php

require_once 'includes/auth_check.php';
require_once 'includes/DB_connect.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$loai_phong = $ten_phong = $gia_tien = $trang_thai = $mo_ta = "";
$hinh_anh_cu = "";
$error_message = "";

$khachhang_id = $phong_id = $ngay_nhan = $ngay_tra = "";
$so_luong_khach = 1;
$original_phong_id = 0;

$ho_ten = $gioi_tinh = $ngay_sinh = $dia_chi = $email = $sdt = "";
$trang_thai_kh = "Hoạt động";

$ten_dich_vu = $gia_tien_dv = $mo_ta_dv = "";
$trang_thai_dv = "Đang cung cấp";

/* ==================== QL_PHONG ==================== */
if ($page == 'ql_phong' && isset($_GET['action']) && $_GET['action'] == 'delete' && $id) {
    $sql_get_img = "SELECT HinhAnh FROM phong WHERE PhongID = ?";
    $stmt_img = $conn->prepare($sql_get_img);
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $img_row = $stmt_img->get_result()->fetch_assoc();
    $img_path = $img_row['HinhAnh'] ?? null;
    $stmt_img->close();

    if ($img_path && file_exists($img_path)) @unlink($img_path);

    $sql_delete = "DELETE FROM phong WHERE PhongID = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    if ($stmt_delete->execute()) {
        $_SESSION['message'] = "Xóa phòng (ID: $id) thành công!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Lỗi khi xóa phòng: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
    $stmt_delete->close();
    header("Location: index.php?page=ql_phong");
    exit();
}
elseif ($page == 'ql_phong_them' && $_SERVER["REQUEST_METHOD"] == "POST") {
    // CHÚ Ý: form dùng name="loai_phong_id" (select), không còn nhập text
    $loai_phong_id = (int)($_POST['loai_phong_id'] ?? 0);
    $ten_phong  = trim($_POST['ten_phong'] ?? '');
    $gia_tien   = $_POST['gia_tien'] ?? '';
    $trang_thai = trim($_POST['trang_thai'] ?? '');
    $mo_ta      = trim($_POST['mo_ta'] ?? '');
    $hinh_anh_path = NULL;

    if ($loai_phong_id <= 0 || $ten_phong === '' || $gia_tien === '' || $trang_thai === '') {
        $error_message = "Vui lòng chọn Loại phòng và nhập Tên phòng, Giá, Trạng thái.";
    } else {
        // Lấy TenLoai để đổ vào cột text LoaiPhong (không phá phần cũ)
        $stmt = $conn->prepare("SELECT TenLoai FROM loaiphong WHERE LoaiPhongID=? AND TrangThai='Đang dùng'");
        $stmt->bind_param("i", $loai_phong_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $ten_loai_text = $row['TenLoai'] ?? '';
        $stmt->close();
        if ($ten_loai_text === '') {
            $error_message = "Loại phòng không hợp lệ hoặc đã ngừng dùng.";
        }
    }

    if (empty($error_message) && isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
        $upload_dir = 'uploads/rooms/';
        if (!is_dir($upload_dir)) @mkdir($upload_dir, 0755, true);
        $file_name = time() . '_' . basename($_FILES['hinh_anh']['name']);
        $target_file = $upload_dir . $file_name;
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $check = @getimagesize($_FILES['hinh_anh']['tmp_name']);
        if ($check === false)           $error_message = "File không phải ảnh.";
        elseif ($_FILES['hinh_anh']['size'] > 2097152) $error_message = "Ảnh > 2MB.";
        elseif (!in_array($ext, ["jpg","jpeg","png","gif"])) $error_message = "Chỉ JPG, JPEG, PNG, GIF.";
        if (empty($error_message)) {
            if (!move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_file)) {
                $error_message = "Lỗi tải ảnh.";
            } else {
                $hinh_anh_path = $target_file;
            }
        }
    }

    if (empty($error_message)) {
        $sql = "INSERT INTO phong (LoaiPhong, LoaiPhongID, TenPhong, GiaTien, TrangThai, MoTa, HinhAnh)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisdsss", $ten_loai_text, $loai_phong_id, $ten_phong, $gia_tien, $trang_thai, $mo_ta, $hinh_anh_path);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Thêm phòng mới thành công!";
            $_SESSION['message_type'] = "success";
            header("Location: index.php?page=ql_phong");
            exit();
        } else {
            $error_message = "Lỗi khi thêm phòng: " . $conn->error;
        }
        $stmt->close();
    }
}
elseif ($page == 'ql_phong_sua' && $_SERVER["REQUEST_METHOD"] == "POST" && $id) {
    // CHÚ Ý: form dùng name="loai_phong_id"
    $loai_phong_id = (int)($_POST['loai_phong_id'] ?? 0);
    $ten_phong  = trim($_POST['ten_phong'] ?? '');
    $gia_tien   = $_POST['gia_tien'] ?? '';
    $trang_thai = trim($_POST['trang_thai'] ?? '');
    $mo_ta      = trim($_POST['mo_ta'] ?? '');
    $hinh_anh_cu = $_POST['hinh_anh_cu'] ?? '';
    $hinh_anh_path = $hinh_anh_cu;

    if ($loai_phong_id <= 0 || $ten_phong === '' || $gia_tien === '' || $trang_thai === '') {
        $error_message = "Vui lòng chọn Loại phòng và nhập Tên phòng, Giá, Trạng thái.";
    } else {
        $stmt = $conn->prepare("SELECT TenLoai FROM loaiphong WHERE LoaiPhongID=?");
        $stmt->bind_param("i", $loai_phong_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $ten_loai_text = $row['TenLoai'] ?? '';
        $stmt->close();
        if ($ten_loai_text === '') {
            $error_message = "Loại phòng không hợp lệ.";
        }
    }

    if (empty($error_message) && isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['size'] > 0) {
        $upload_dir = 'uploads/rooms/';
        if (!is_dir($upload_dir)) @mkdir($upload_dir, 0755, true);
        $file_name = time() . '_' . basename($_FILES['hinh_anh']['name']);
        $target_file = $upload_dir . $file_name;
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $check = @getimagesize($_FILES['hinh_anh']['tmp_name']);
        if ($check === false)           $error_message = "File không phải ảnh.";
        elseif ($_FILES['hinh_anh']['size'] > 2097152) $error_message = "Ảnh > 2MB.";
        elseif (!in_array($ext, ["jpg","jpeg","png","gif"])) $error_message = "Chỉ JPG, JPEG, PNG, GIF.";
        if (empty($error_message)) {
            if (!move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_file)) {
                $error_message = "Lỗi tải ảnh.";
            } else {
                $hinh_anh_path = $target_file;
                if ($hinh_anh_cu && file_exists($hinh_anh_cu)) @unlink($hinh_anh_cu);
            }
        }
    }

    if (empty($error_message)) {
        $sql = "UPDATE phong
                SET LoaiPhong = ?, LoaiPhongID = ?, TenPhong = ?, GiaTien = ?, TrangThai = ?, MoTa = ?, HinhAnh = ?
                WHERE PhongID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisdsssi", $ten_loai_text, $loai_phong_id, $ten_phong, $gia_tien, $trang_thai, $mo_ta, $hinh_anh_path, $id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Cập nhật phòng (ID: $id) thành công!";
            $_SESSION['message_type'] = "success";
            header("Location: index.php?page=ql_phong");
            exit();
        } else {
            $error_message = "Lỗi khi cập nhật phòng: " . $conn->error;
        }
        $stmt->close();
    }
}

/* ==================== QL_LOAIPHONG (danh mục loại phòng) ==================== */
elseif ($page == 'ql_loaiphong' && isset($_GET['action']) && $_GET['action'] == 'update_status' && $id) {
    $new_status = $_GET['status'] ?? 'Đang dùng';
    if (!in_array($new_status, ['Đang dùng','Ngừng dùng'], true)) $new_status = 'Đang dùng';
    $u = $conn->prepare("UPDATE loaiphong SET TrangThai=? WHERE LoaiPhongID=?");
    $u->bind_param("si", $new_status, $id);
    if ($u->execute()) {
        $_SESSION['message'] = "Cập nhật trạng thái loại phòng thành công!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Lỗi cập nhật trạng thái loại phòng.";
        $_SESSION['message_type'] = "danger";
    }
    $u->close();
    header("Location: index.php?page=ql_loaiphong"); exit();
}
elseif ($page == 'ql_loaiphong_them' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $ten_loai = trim($_POST['ten_loai'] ?? '');
    $mo_ta_lp = trim($_POST['mo_ta'] ?? '');
    $trang_thai_lp = $_POST['trang_thai'] ?? 'Đang dùng';
    if ($ten_loai === '') {
        $error_message = "Vui lòng nhập Tên loại.";
    } else {
        $ins = $conn->prepare("INSERT INTO loaiphong (TenLoai, MoTa, TrangThai) VALUES (?,?,?)");
        $ins->bind_param("sss", $ten_loai, $mo_ta_lp, $trang_thai_lp);
        if ($ins->execute()) {
            $_SESSION['message'] = "Thêm loại phòng thành công!";
            $_SESSION['message_type'] = "success";
            header("Location: index.php?page=ql_loaiphong"); exit();
        } else {
            $error_message = "Lỗi thêm loại phòng: " . $conn->error;
        }
        $ins->close();
    }
}
elseif ($page == 'ql_loaiphong_sua' && $_SERVER["REQUEST_METHOD"] == "POST" && $id) {
    $ten_loai = trim($_POST['ten_loai'] ?? '');
    $mo_ta_lp = trim($_POST['mo_ta'] ?? '');
    $trang_thai_lp = $_POST['trang_thai'] ?? 'Đang dùng';
    if ($ten_loai === '') {
        $error_message = "Vui lòng nhập Tên loại.";
    } else {
        $u = $conn->prepare("UPDATE loaiphong SET TenLoai=?, MoTa=?, TrangThai=? WHERE LoaiPhongID=?");
        $u->bind_param("sssi", $ten_loai, $mo_ta_lp, $trang_thai_lp, $id);
        if ($u->execute()) {
            $_SESSION['message'] = "Cập nhật loại phòng thành công!";
            $_SESSION['message_type'] = "success";
            header("Location: index.php?page=ql_loaiphong"); exit();
        } else {
            $error_message = "Lỗi cập nhật loại phòng: " . $conn->error;
        }
        $u->close();
    }
}

/* ==================== QL_DATPHONG (giữ như bản bạn đang dùng) ==================== */
elseif ($page == 'ql_datphong' && isset($_GET['action']) && $_GET['action'] == 'update_status' && $id) {
    $new_status = $_GET['status'] ?? '';
    $allowed_statuses = ['Đang chờ', 'Hoàn thành', 'Đã hủy'];
    if (in_array($new_status, $allowed_statuses, true)) {
        $stmtPid = $conn->prepare("SELECT PhongID FROM datphong WHERE DatPhongID = ?");
        $stmtPid->bind_param("i", $id); $stmtPid->execute();
        $rsPid = $stmtPid->get_result()->fetch_assoc();
        $phong_id = $rsPid['PhongID'] ?? 0; $stmtPid->close();

        if ($phong_id) {
            if ($new_status === 'Đã hủy') {
                $stmt = $conn->prepare("UPDATE datphong SET TrangThai=?, NgayHuy=NOW() WHERE DatPhongID=?");
                $stmt->bind_param("si",$new_status,$id); $ok=$stmt->execute(); $stmt->close();

                $stmtCount=$conn->prepare("SELECT COUNT(*) total FROM datphong WHERE PhongID=? AND TrangThai<>'Đã hủy'");
                $stmtCount->bind_param("i",$phong_id); $stmtCount->execute();
                $total=$stmtCount->get_result()->fetch_assoc()['total']??0; $stmtCount->close();
                if ((int)$total===0) { $r=$conn->prepare("UPDATE phong SET TrangThai='Trống' WHERE PhongID=?");
                    $r->bind_param("i",$phong_id); $r->execute(); $r->close(); }
            } elseif ($new_status === 'Đang chờ') {
                $stmt=$conn->prepare("UPDATE datphong SET TrangThai=?, NgayHuy=NULL WHERE DatPhongID=?");
                $stmt->bind_param("si",$new_status,$id); $ok=$stmt->execute(); $stmt->close();
                $r=$conn->prepare("UPDATE phong SET TrangThai='Đã đặt' WHERE PhongID=?");
                $r->bind_param("i",$phong_id); $r->execute(); $r->close();
            } else {
                $stmt=$conn->prepare("UPDATE datphong SET TrangThai=? WHERE DatPhongID=?");
                $stmt->bind_param("si",$new_status,$id); $ok=$stmt->execute(); $stmt->close();
                $r=$conn->prepare("UPDATE phong SET TrangThai='Đã đặt' WHERE PhongID=?");
                $r->bind_param("i",$phong_id); $r->execute(); $r->close();
            }
            $_SESSION['message'] = !empty($ok) ? "Cập nhật trạng thái thành công!" : ("Lỗi: ".$conn->error);
            $_SESSION['message_type'] = !empty($ok) ? "success" : "danger";
        } else {
            $_SESSION['message']="Không tìm thấy phòng."; $_SESSION['message_type']="danger";
        }
    } else { $_SESSION['message']="Trạng thái không hợp lệ!"; $_SESSION['message_type']="danger"; }
    $view_filter = $_GET['view_filter'] ?? 'active';
    header("Location: index.php?page=ql_datphong&view_filter=$view_filter"); exit();
}
elseif ($page == 'ql_datphong_them' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $khachhang_id = $_POST['khachhang_id']; $phong_id = $_POST['phong_id'];
    $ngay_nhan = $_POST['ngay_nhan']; $ngay_tra = $_POST['ngay_tra'];
    $so_luong_khach = $_POST['so_luong_khach']; $ngay_dat = date('Y-m-d');
    $trang_thai = 'Đang chờ';

    if (empty($khachhang_id)||empty($phong_id)||empty($ngay_nhan)||empty($ngay_tra)||empty($so_luong_khach)) {
        $error_message = "Vui lòng điền đủ thông tin.";
    } elseif ($ngay_tra <= $ngay_nhan) {
        $error_message = "Ngày trả phải sau ngày nhận.";
    } else {
        $today = date('Y-m-d');
        if ($ngay_nhan < $today) $error_message = "Ngày nhận không được trước hôm nay.";
    }

    if (empty($error_message)) {
        $conn->begin_transaction();
        try {
            $sql_lock = "SELECT DatPhongID FROM datphong
                         WHERE PhongID = ?
                           AND TrangThai <> 'Đã hủy'
                           AND NOT (NgayTraPhong <= ? OR NgayNhanPhong >= ?)
                         FOR UPDATE";
            $stmt_lock = $conn->prepare($sql_lock);
            $stmt_lock->bind_param("iss",$phong_id,$ngay_nhan,$ngay_tra);
            $stmt_lock->execute(); $stmt_lock->store_result();
            if ($stmt_lock->num_rows>0) throw new Exception("Phòng đã bận trong khoảng này.");
            $stmt_lock->close();

            $sql_insert="INSERT INTO datphong (KhachHangID,PhongID,NgayDat,NgayNhanPhong,NgayTraPhong,TrangThai,SoLuongKhach)
                         VALUES (?,?,?,?,?,?,?)";
            $stmt_insert=$conn->prepare($sql_insert);
            $stmt_insert->bind_param("iissssi",$khachhang_id,$phong_id,$ngay_dat,$ngay_nhan,$ngay_tra,$trang_thai,$so_luong_khach);
            if(!$stmt_insert->execute()) throw new Exception("Lỗi tạo đơn: ".$conn->error);
            $stmt_insert->close();

            $r=$conn->prepare("UPDATE phong SET TrangThai='Đã đặt' WHERE PhongID=?");
            $r->bind_param("i",$phong_id); $r->execute(); $r->close();

            $conn->commit();
            $_SESSION['message']="Thêm đơn đặt phòng thành công!"; $_SESSION['message_type']="success";
            header("Location: index.php?page=ql_datphong"); exit();
        } catch (Exception $e) { $conn->rollback(); $error_message = $e->getMessage(); }
    }
}
elseif ($page == 'ql_datphong_sua' && $_SERVER["REQUEST_METHOD"] == "POST" && $id) {
    $khachhang_id = $_POST['khachhang_id'];
    $phong_id = $_POST['phong_id']; $original_phong_id = $_POST['original_phong_id'];
    $ngay_nhan = $_POST['ngay_nhan']; $ngay_tra = $_POST['ngay_tra']; $so_luong_khach = $_POST['so_luong_khach'];

    if (empty($khachhang_id)||empty($phong_id)||empty($ngay_nhan)||empty($ngay_tra)||empty($so_luong_khach)) {
        $error_message="Vui lòng điền đủ thông tin.";
    } elseif ($ngay_tra <= $ngay_nhan) {
        $error_message="Ngày trả phải sau ngày nhận.";
    } else {
        $today=date('Y-m-d'); if ($ngay_nhan < $today) $error_message="Ngày nhận không được trước hôm nay.";
    }

    if (empty($error_message)) {
        $conn->begin_transaction();
        try {
            $sql_lock="SELECT DatPhongID FROM datphong
                      WHERE PhongID=? AND DatPhongID<>?
                        AND TrangThai<>'Đã hủy'
                        AND NOT (NgayTraPhong <= ? OR NgayNhanPhong >= ?)
                      FOR UPDATE";
            $stmt_lock=$conn->prepare($sql_lock);
            $stmt_lock->bind_param("iiss",$phong_id,$id,$ngay_nhan,$ngay_tra);
            $stmt_lock->execute(); $stmt_lock->store_result();
            if ($stmt_lock->num_rows>0) throw new Exception("Phòng đã bận trong khoảng này.");
            $stmt_lock->close();

            $sql_update="UPDATE datphong
                        SET KhachHangID=?, PhongID=?, NgayNhanPhong=?, NgayTraPhong=?, SoLuongKhach=?
                        WHERE DatPhongID=?";
            $stmt_update=$conn->prepare($sql_update);
            $stmt_update->bind_param("iissii",$khachhang_id,$phong_id,$ngay_nhan,$ngay_tra,$so_luong_khach,$id);
            if(!$stmt_update->execute()) throw new Exception("Lỗi cập nhật đơn: ".$conn->error);
            $stmt_update->close();

            if ($phong_id != $original_phong_id) {
                $r=$conn->prepare("UPDATE phong SET TrangThai='Đã đặt' WHERE PhongID=?");
                $r->bind_param("i",$phong_id); $r->execute(); $r->close();
                $c=$conn->prepare("SELECT COUNT(*) total FROM datphong WHERE PhongID=? AND TrangThai<>'Đã hủy'");
                $c->bind_param("i",$original_phong_id); $c->execute();
                $total=$c->get_result()->fetch_assoc()['total']??0; $c->close();
                if ((int)$total===0) { $r2=$conn->prepare("UPDATE phong SET TrangThai='Trống' WHERE PhongID=?");
                    $r2->bind_param("i",$original_phong_id); $r2->execute(); $r2->close(); }
            }

            $conn->commit();
            $_SESSION['message']="Cập nhật đơn đặt phòng thành công!"; $_SESSION['message_type']="success";
            header("Location: index.php?page=ql_datphong"); exit();
        } catch (Exception $e) { $conn->rollback(); $error_message=$e->getMessage(); }
    }
}

/* ==================== QL_CHITIETDICHVU / QL_KHACHHANG / QL_DICHVU giữ nguyên như trước ==================== */
elseif ($page == 'ql_datphong_chitiet' && isset($_GET['action']) && $_GET['action'] == 'add_service' && $id && $_SERVER["REQUEST_METHOD"] == "POST") {
    $datphong_id = $id; $dichvu_id = $_POST['dichvu_id']; $so_luong = $_POST['so_luong'];
    if (empty($dichvu_id) || empty($so_luong) || $so_luong <= 0) {
        $_SESSION['message']="Vui lòng chọn dịch vụ & số lượng hợp lệ."; $_SESSION['message_type']="danger";
    } else {
        $stmt=$conn->prepare("SELECT GiaTien FROM dichvu WHERE DichVuID=?");
        $stmt->bind_param("i",$dichvu_id); $stmt->execute();
        $gia=($stmt->get_result()->fetch_assoc()['GiaTien']??0); $stmt->close();
        $thanh_tien = ((float)$gia) * (int)$so_luong;
        $ins=$conn->prepare("INSERT INTO chitietdichvu (DatPhongID,DichVuID,SoLuong,ThanhTien) VALUES (?,?,?,?)");
        $ins->bind_param("iiid",$datphong_id,$dichvu_id,$so_luong,$thanh_tien);
        if ($ins->execute()) { $_SESSION['message']="Thêm dịch vụ thành công!"; $_SESSION['message_type']="success"; }
        else { $_SESSION['message']="Lỗi thêm dịch vụ: ".$conn->error; $_SESSION['message_type']="danger"; }
        $ins->close();
    }
    header("Location: index.php?page=ql_datphong_chitiet&id=$datphong_id"); exit();
}
elseif ($page == 'ql_datphong_chitiet' && isset($_GET['action']) && $_GET['action'] == 'remove_service' && $id) {
    $datphong_id = $id; $chitiet_id = $_GET['chitiet_id'];
    $del=$conn->prepare("DELETE FROM chitietdichvu WHERE ChiTietDichVuID=?");
    $del->bind_param("i",$chitiet_id);
    if ($del->execute()) { $_SESSION['message']="Xóa dịch vụ thành công!"; $_SESSION['message_type']="success"; }
    else { $_SESSION['message']="Lỗi xóa dịch vụ: ".$conn->error; $_SESSION['message_type']="danger"; }
    $del->close();
    header("Location: index.php?page=ql_datphong_chitiet&id=$datphong_id"); exit();
}
elseif ($page == 'ql_khachhang' && isset($_GET['action']) && $_GET['action'] == 'update_status' && $id) {
    $new_status = $_GET['status'] ?? '';
    if ($new_status == 'Hoạt động' || $new_status == 'Đã khóa') {
        $u=$conn->prepare("UPDATE khachhang SET TrangThai=? WHERE KhachHangID=?");
        $u->bind_param("si",$new_status,$id);
        if ($u->execute()) { $_SESSION['message']="Cập nhật trạng thái khách hàng thành công!"; $_SESSION['message_type']="success"; }
        else { $_SESSION['message']="Lỗi cập nhật trạng thái KH."; $_SESSION['message_type']="danger"; }
        $u->close();
    }
    $view_filter = $_GET['view_filter'] ?? 'active';
    header("Location: index.php?page=ql_khachhang&view_filter=$view_filter"); exit();
}
elseif ($page == 'ql_khachhang_them' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $ho_ten=$_POST['ho_ten']; $gioi_tinh=$_POST['gioi_tinh']; $ngay_sinh=$_POST['ngay_sinh'];
    $dia_chi=$_POST['dia_chi']; $email=$_POST['email']; $sdt=$_POST['sdt']; $trang_thai_kh=$_POST['trang_thai'];
    if (empty($ho_ten)||empty($email)) $error_message="Họ tên & Email là bắt buộc.";
    else {
        $c=$conn->prepare("SELECT 1 FROM khachhang WHERE Email=? LIMIT 1");
        $c->bind_param("s",$email); $c->execute(); $ex=$c->get_result()->fetch_row(); $c->close();
        if ($ex) $error_message="Email đã tồn tại.";
        else {
            $ins=$conn->prepare("INSERT INTO khachhang (HoTen,GioiTinh,NgaySinh,DiaChi,Email,SoDienThoai,TrangThai)
                                VALUES (?,?,?,?,?,?,?)");
            $ins->bind_param("sssssss",$ho_ten,$gioi_tinh,$ngay_sinh,$dia_chi,$email,$sdt,$trang_thai_kh);
            if ($ins->execute()) { $_SESSION['message']="Thêm khách hàng thành công!"; $_SESSION['message_type']="success";
                header("Location: index.php?page=ql_khachhang"); exit();
            } else $error_message="Lỗi thêm KH: ".$conn->error;
            $ins->close();
        }
    }
}
elseif ($page == 'ql_khachhang_sua' && $_SERVER["REQUEST_METHOD"] == "POST" && $id) {
    $ho_ten=$_POST['ho_ten']; $gioi_tinh=$_POST['gioi_tinh']; $ngay_sinh=$_POST['ngay_sinh'];
    $dia_chi=$_POST['dia_chi']; $email=$_POST['email']; $sdt=$_POST['sdt']; $trang_thai_kh=$_POST['trang_thai'];
    if (empty($ho_ten)||empty($email)) $error_message="Họ tên & Email là bắt buộc.";
    else {
        $c=$conn->prepare("SELECT 1 FROM khachhang WHERE Email=? AND KhachHangID<>? LIMIT 1");
        $c->bind_param("si",$email,$id); $c->execute(); $ex=$c->get_result()->fetch_row(); $c->close();
        if ($ex) $error_message="Email này thuộc khách hàng khác.";
        else {
            $u=$conn->prepare("UPDATE khachhang
                              SET HoTen=?, GioiTinh=?, NgaySinh=?, DiaChi=?, Email=?, SoDienThoai=?, TrangThai=?
                              WHERE KhachHangID=?");
            $u->bind_param("sssssssi",$ho_ten,$gioi_tinh,$ngay_sinh,$dia_chi,$email,$sdt,$trang_thai_kh,$id);
            if ($u->execute()) { $_SESSION['message']="Cập nhật khách hàng thành công!"; $_SESSION['message_type']="success";
                header("Location: index.php?page=ql_khachhang"); exit();
            } else $error_message="Lỗi cập nhật KH: ".$conn->error;
            $u->close();
        }
    }
}
elseif ($page == 'ql_dichvu' && isset($_GET['action']) && $_GET['action'] == 'update_status' && $id) {
    $new_status = $_GET['status'] ?? '';
    if ($new_status == 'Đang cung cấp' || $new_status == 'Ngừng cung cấp') {
        $u=$conn->prepare("UPDATE dichvu SET TrangThai=? WHERE DichVuID=?");
        $u->bind_param("si",$new_status,$id);
        if ($u->execute()) { $_SESSION['message']="Cập nhật trạng thái dịch vụ thành công!"; $_SESSION['message_type']="success"; }
        else { $_SESSION['message']="Lỗi cập nhật trạng thái dịch vụ."; $_SESSION['message_type']="danger"; }
        $u->close();
    }
    $view_filter = $_GET['view_filter'] ?? 'active';
    header("Location: index.php?page=ql_dichvu&view_filter=$view_filter"); exit();
}

// ============== Render ==============
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
<main id="main" class="main">
<?php
$page_file = '';
switch ($page) {
    case 'dashboard': $page_file='dashboard.php'; break;

    // Phòng
    case 'ql_phong': $page_file='ql_phong/phong.php'; break;
    case 'ql_phong_them': $page_file='ql_phong/phong_them.php'; break;
    case 'ql_phong_sua': $page_file='ql_phong/phong_sua.php'; break;

    // Đặt phòng
    case 'ql_datphong': $page_file='ql_datphong/datphong.php'; break;
    case 'ql_datphong_them': $page_file='ql_datphong/datphong_them.php'; break;
    case 'ql_datphong_sua': $page_file='ql_datphong/datphong_sua.php'; break;
    case 'ql_datphong_chitiet': $page_file='ql_datphong/datphong_chitiet.php'; break;

    // Khách hàng
    case 'ql_khachhang': $page_file='ql_khachhang/khachhang.php'; break;
    case 'ql_khachhang_them': $page_file='ql_khachhang/khachhang_them.php'; break;
    case 'ql_khachhang_sua': $page_file='ql_khachhang/khachhang_sua.php'; break;

    // Dịch vụ
    case 'ql_dichvu': $page_file='ql_dichvu/dichvu.php'; break;
    case 'ql_dichvu_them': $page_file='ql_dichvu/dichvu_them.php'; break;
    case 'ql_dichvu_sua': $page_file='ql_dichvu/dichvu_sua.php'; break;

    // Danh mục loại phòng (MỚI)
    case 'ql_loaiphong': $page_file='ql_loaiphong/loaiphong.php'; break;
    case 'ql_loaiphong_them': $page_file='ql_loaiphong/loaiphong_them.php'; break;
    case 'ql_loaiphong_sua': $page_file='ql_loaiphong/loaiphong_sua.php'; break;

    // Khác
    case 'ql_khuyenmai': $page_file='ql_khuyenmai/khuyenmai.php'; break;
    case 'ql_nhanvien': $page_file='ql_nhanvien/nhanvien.php'; break;
    case 'ql_thanhtoan': $page_file='ql_thanhtoan/thanhtoan.php'; break;
    case 'chatbox': $page_file='chatbox.php'; break;

    default: $page_file='dashboard.php'; break;
}
if (file_exists($page_file)) include $page_file;
else {
    echo '<div class="pagetitle"><h1>Lỗi 404</h1></div>';
    echo '<section class="section"><p>Trang bạn yêu cầu không tồn tại.</p></section>';
}
?>
</main>
<?php
require_once 'includes/footer.php';
$conn->close();
