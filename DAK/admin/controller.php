<?php
include_once('model.php');
$sanpham = new sanpham(); 
session_start();
global $conn;


// Xử lý CẬP NHẬT TRẠNG THÁI HÓA ĐƠN 
if (isset($_POST['add_sanpham'])) {
    // Lấy dữ liệu từ form
    $tensp = $_POST['tensp'];
    $soluong = $_POST['soluong'];
    $theloai = $_POST['theloai'];
    $ngay = $_POST['ngay'];
    $gia = $_POST['gia'];
    $mota = $_POST['mota'];
    $gender = $_POST['gender'];

    // Xử lý upload ảnh
    $anh = '';
    if (isset($_FILES['txtfile']) && $_FILES['txtfile']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["txtfile"]["name"]);
        if (move_uploaded_file($_FILES["txtfile"]["tmp_name"], $target_file)) {
            $anh = $target_file;
        }
    }

    // Thêm sản phẩm vào database
    $run = $sanpham->insert_sp($tensp, $soluong, $anh, $theloai, $ngay, $gia, $mota, $gender);
    
    if ($run) {
        // Lấy ID sản phẩm vừa thêm
        $id_sp = mysqli_insert_id($conn);

        // Thêm size cho sản phẩm
        if (!empty($_POST['sizes'])) {
            foreach ($_POST['sizes'] as $sizeData) {
                $size = $sizeData['size'];
                $quantity = $sizeData['quantity'];
                if (!empty($size) && $quantity >= 0) {
                    $sanpham->insert_size($id_sp, $size, $quantity);
                }
            }
        }

        echo "<script>alert('Thêm sản phẩm thành công!'); window.location='product_insert.php';</script>";
    } else {
        echo "<script>alert('Lỗi thêm sản phẩm!'); history.back();</script>";
    }
}


//Update sản phẩm
if (isset($_GET['del']) && !isset($_POST['update_trangthai'])) {
    $id_sp = $_GET['del'];

    $get_data = new sanpham();
    $select_sp = $get_data->select_sp($id_sp);

    $sanpham_data = mysqli_fetch_assoc($select_sp);

    if (!$sanpham_data) {
        echo "<script>alert('❌ Không tìm thấy sản phẩm!'); window.location='index.php';</script>";
        exit();
    }
    
    // Lưu vào session để sử dụng khi submit form
    $_SESSION['sanpham_data'] = $sanpham_data;
} else if (isset($_GET['del'])) {
    exit();
}

// (cập nhật sản phẩm)
if (isset($_POST['txtsubmit'])) {
    $id_sp = $_POST['id_sp'];
    
    // Lấy dữ liệu sản phẩm từ session hoặc query lại
    if (isset($_SESSION['sanpham_data']) && $_SESSION['sanpham_data']['id_sp'] == $id_sp) {
        $sanpham_data = $_SESSION['sanpham_data'];
    } else {
        $get_data = new sanpham();
        $select_sp = $get_data->select_sp($id_sp);
        $sanpham_data = mysqli_fetch_assoc($select_sp);
    }
    
    $tensp = $_POST['tensp'];
    $soluong = $_POST['soluong'];
    $anh = $_FILES['anh']['name'];
    $tmp_name = $_FILES['anh']['tmp_name'];
    $upload_dir = "uploads/";
    $theloai = $_POST['theloai'];
    $ngay = $_POST['ngay'];
    $gia = $_POST['gia'];
    $mota = $_POST['mota'];
    $trangthai = $sanpham_data['trangthai'];
    $gender = $_POST['gender']; 


    // Nếu không có file ảnh mới, giữ ảnh cũ
    if (empty($anh)) {
        $anh = $sanpham_data['anh'];
    } else {
        move_uploaded_file($tmp_name, $upload_dir . $anh);
    }

    $update = $get_data->update_sanpham($tensp, $soluong, $anh, $theloai, $ngay, $gia, $mota, $trangthai, $gender, $id_sp);

    if ($update) {
        // Xóa tất cả size cũ
        $get_data->delete_sizes($id_sp);
        
        // Thêm các size mới
        if(isset($_POST['sizes']) && is_array($_POST['sizes'])) {
            $total_quantity = 0;
            foreach($_POST['sizes'] as $size_data) {
                if(!empty($size_data['size']) && !empty($size_data['quantity'])) {
                    $size = $size_data['size'];
                    $quantity = $size_data['quantity'];
                    $get_data->insert_size($id_sp, $size, $quantity);
                    $total_quantity += $quantity;
                }
            }
            
            // Cập nhật số lượng tổng 
            if ($soluong != $total_quantity) {
                $get_data->update_sanpham($tensp, $total_quantity, $anh, $theloai, $ngay, $gia, $mota, $trangthai, $gender, $id_sp);
            }
        }
        
        echo "<script>alert('✅ Cập nhật thành công!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('❌ Không thể cập nhật!'); window.location='update.php?del=$id_sp';</script>";
    }
    exit(); 
}

// Cập nhật trạng thái kho
if (isset($_POST['submit']) && isset($_POST['id_sp']) && isset($_POST['trangthai'])) {
    $id_sp = $_POST['id_sp'];
    $trangthai = $_POST['trangthai'];

    $sanpham = new sanpham();
    $update = $sanpham->update_trangthai($id_sp, $trangthai);

    if ($update) {
        echo "<script>alert('Cập nhật trạng thái sản phẩm thành công'); window.location='trangthaikho.php';</script>";
    } else {
        echo "<script>alert('Cập nhật trạng thái sản phẩm thất bại'); window.location='trangthaikho.php';</script>";
    }
    exit();
}
// Cập nhật trạng thái ĐƠN HÀNG (hóa đơn)
if (isset($_POST['submit'])) {
    $id_hoadon = $_POST['id_hoadon']; // Sửa thành id_hoadon
    $trangthai = $_POST['trangthai'];

    $get_data = new hoadon(); // Sử dụng class hoadon thay vì sanpham
    $update = $get_data->update_trangthai($id_hoadon, $trangthai);

    if ($update) {
        echo "<script>alert('Cập nhật trạng thái thành công'); window.location='quanlytrangthai.php';</script>";
    } else {
        echo "<script>alert('Cập nhật trạng thái thất bại: ' + '<?php echo mysqli_error($conn); ?>'); window.location='quanlytrangthai.php';</script>";
    }
    exit(); 
}
// Cập nhật trạng thái HÓA ĐƠN
if (isset($_POST['submit']) && isset($_POST['id_hoadon'])) {
    $id_hoadon = $_POST['id_hoadon'];
    $trangthai = $_POST['trangthai'];

    $hoadon = new hoadon();
    $update = $hoadon->update_trangthai($id_hoadon, $trangthai);

    if ($update) {
        echo "<script>alert('Cập nhật trạng thái thành công'); window.location='quanlytrangthai.php';</script>";
    } else {
        echo "<script>alert('Cập nhật trạng thái thất bại'); window.location='quanlytrangthai.php';</script>";
    }
    exit(); 
}
// Xử lý XÓA SẢN PHẨM
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Kiểm tra quyền truy cập
    if (!isset($_SESSION['username'])) {
        echo "<script>alert('Bạn cần đăng nhập trước!'); window.location='login.php';</script>";
        exit();
    }

    $get_data = new sanpham();
    
    // 1. Xóa các dòng liên quan trong bảng chitiethoadon
    global $conn;
    $sql1 = "DELETE FROM chitiethoadon WHERE id_sp = ?";
    $stmt1 = mysqli_prepare($conn, $sql1);
    
    if ($stmt1) {
        mysqli_stmt_bind_param($stmt1, "i", $id);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);
    } else {
        echo "<script>alert('Lỗi khi xoá chi tiết hoá đơn'); window.location='index.php';</script>";
        exit();
    }

    // 2. Xóa các size của sản phẩm
    $get_data->delete_sizes($id);

    // 3. Xóa sản phẩm
    $delete = $get_data->Delete($id);

    if ($delete) {
        echo "<script>alert('Xóa sản phẩm thành công!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi xoá sản phẩm'); window.location='index.php';</script>";
    }
    exit();
    
    
}
?>