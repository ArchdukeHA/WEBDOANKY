<?php
class UserModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy user bằng username
    public function getUserByUsername($username) {
        $sql = "SELECT * FROM user WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            die("Lỗi prepare: " . $this->conn->error);
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Đăng ký user mới
    public function registerUser($username, $password, $email, $address, $gender, $avatar = null) {
        $sql = "INSERT INTO user (username, password, email, address, gender, avatar) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            die("Lỗi prepare: " . $this->conn->error);
        }
        $stmt->bind_param("ssssss", $username, $password, $email, $address, $gender, $avatar);
        return $stmt->execute();
    }

    // Lấy sản phẩm theo ID
    public function getProductById($id) {
        $sql = "SELECT * FROM sanpham WHERE id_sp = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


 // Thêm vào giỏ hàng với size
public function insert_giohang($id_user, $id_sp, $mua, $size) {
    $check_sql = "SELECT * FROM giohang WHERE id_user = ? AND id_sp = ? AND size = ?";
    $check_stmt = $this->conn->prepare($check_sql);
    $check_stmt->bind_param("iis", $id_user, $id_sp, $size);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Nếu sản phẩm với size đã có, cập nhật số lượng
        $sql = "UPDATE giohang SET mua = mua + ? WHERE id_user = ? AND id_sp = ? AND size = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiis", $mua, $id_user, $id_sp, $size);
    } else {
        // Nếu chưa có, thêm mới với size
        $sql = "INSERT INTO giohang (id_user, id_sp, mua, size) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiis", $id_user, $id_sp, $mua, $size);
    }

    return $stmt->execute();
}

    // Lấy tất cả sản phẩm
    public function getAllProducts() {
        $sql = "SELECT * FROM sanpham";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            die("Lỗi prepare trong getAllProducts: " . $this->conn->error);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        return $products;
    }

 //Lấy giỏ hàng, thêm xóa..
 // Lấy giỏ hàng với thông tin size
public function getCartByUser($id_user) {
    $sql = "SELECT g.id_sp, g.mua, g.size, s.tensp, s.gia, s.anh
            FROM giohang g
            JOIN sanpham s ON g.id_sp = s.id_sp
            WHERE g.id_user = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    return $items;
}

    //update giỏ  hàng
    // Trong class UserModel { ... }
public function updateCart($id_user, $id_sp, $mua) {
    $sql = "UPDATE giohang SET mua = ? WHERE id_user = ? AND id_sp = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("iii", $mua, $id_user, $id_sp);
    return $stmt->execute();
}

    // Xóa sản phẩm khỏi giỏ hàng
public function removeFromCart($id_user, $id_sp, $size) {
    $sql = "DELETE FROM giohang WHERE id_user = ? AND id_sp = ? AND size = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        error_log("Prepare failed: " . $this->conn->error);
        return false;
    }
    $stmt->bind_param("iis", $id_user, $id_sp, $size);
    $result = $stmt->execute();
    
    if (!$result) {
        error_log("Execute failed: " . $stmt->error);
    }
    
    return $result;
}

//--------------------------------------
// Xử lý thanh toán
// Phương thức tạo hóa đơn mới
public function createOrder($id_user, $tongtien, $ten_nguoi_nhan, $dia_chi, $phone, $email, $thanh_pho, $zip_code, $notes, $payment_method) {
    $sql = "INSERT INTO hoadon (id_user, tongtien, ten_nguoi_nhan, dia_chi, phone, email, thanh_pho, zip_code, notes, payment_method) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        error_log("Lỗi prepare: " . $this->conn->error);
        return false;
    }
    
    // Kiểm tra và gán giá trị mặc định nếu null
    $notes = $notes ?? '';
    $payment_method = $payment_method ?? 'bank_transfer';
    
    $stmt->bind_param("idssssssss", $id_user, $tongtien, $ten_nguoi_nhan, $dia_chi, $phone, $email, $thanh_pho, $zip_code, $notes, $payment_method);
    
    if ($stmt->execute()) {
        return $stmt->insert_id;
    } else {
        error_log("Lỗi execute: " . $stmt->error);
        return false;
    }
}

// Phương thức thêm chi tiết hóa đơn
public function addOrderDetail($id_hoadon, $id_sp, $soluong, $gia) {
    $sql = "INSERT INTO chitiethoadon (id_hoadon, id_sp, soluong, gia) VALUES (?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("iiid", $id_hoadon, $id_sp, $soluong, $gia);
    return $stmt->execute();
}

// Phương thức cập nhật số lượng sản phẩm sau khi đặt hàng
public function updateProductQuantity($id_sp, $soluong) {
    $sql = "UPDATE sanpham SET soluong = soluong - ? WHERE id_sp = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("ii", $soluong, $id_sp);
    return $stmt->execute();
}

// Phương thức xóa giỏ hàng sau khi đặt hàng thành công
public function clearCart($id_user) {
    $sql = "DELETE FROM giohang WHERE id_user = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("i", $id_user);
    return $stmt->execute();
}

// Trong class UserModel { ... }

// Phương thức xóa hóa đơn
public function deleteOrder($id_hoadon) {
    // Xóa chi tiết hóa đơn trước
    $sql = "DELETE FROM chitiethoadon WHERE id_hoadon = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("i", $id_hoadon);
    $stmt->execute();
    
    // Xóa hóa đơn
    $sql = "DELETE FROM hoadon WHERE id_hoadon = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("i", $id_hoadon);
    return $stmt->execute();
}

// --------------------------------
// Lấy thông tin hóa đơn theo ID và user
public function getOrderById($id_hoadon, $id_user) {
    $sql = "SELECT * FROM hoadon WHERE id_hoadon = ? AND id_user = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("ii", $id_hoadon, $id_user);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Lấy chi tiết hóa đơn
public function getOrderDetails($id_hoadon) {
    $sql = "SELECT * FROM chitiethoadon WHERE id_hoadon = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("i", $id_hoadon);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $details = [];
    while ($row = $result->fetch_assoc()) {
        $details[] = $row;
    }
    return $details;
}

// Lấy lịch sử đơn hàng của user
public function getOrderHistory($id_user) {
    $sql = "SELECT * FROM hoadon WHERE id_user = ? ORDER BY ngaydat DESC";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

// --------------------------------
// Xử lý size sản phẩm
// Lấy danh sách size của sản phẩm
public function getProductSizes($id_sp) {
    $sql = "SELECT * FROM product_sizes WHERE id_sp = ? AND quantity > 0 ORDER BY size";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("i", $id_sp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $sizes = [];
    while ($row = $result->fetch_assoc()) {
        $sizes[] = $row;
    }
    return $sizes;
}

// Kiểm tra số lượng size 
public function checkSizeQuantity($id_sp, $size) {
    $sql = "SELECT quantity FROM product_sizes WHERE id_sp = ? AND size = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("is", $id_sp, $size);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row ? $row['quantity'] : 0;
}
//---------------------------------
// Xử lý mã giảm giá
// Lấy thông tin mã giảm giá
public function getCouponByCode($coupon_code) {
    $sql = "SELECT * FROM magiamgia WHERE ma_giam_gia = ? AND trang_thai = 'hoatdong' AND ngay_bat_dau <= CURDATE() AND ngay_ket_thuc >= CURDATE() AND (gioi_han_su_dung IS NULL OR so_lan_da_su_dung < gioi_han_su_dung)";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("s", $coupon_code);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Cập nhật số lần sử dụng mã giảm giá
public function updateCouponUsage($coupon_code) {
    $sql = "UPDATE magiamgia SET so_lan_da_su_dung = so_lan_da_su_dung + 1 WHERE ma_giam_gia = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("s", $coupon_code);
    return $stmt->execute();
}

// Lưu mã giảm giá đã sử dụng vào hóa đơn
public function saveCouponToOrder($id_hoadon, $coupon_code, $discount_amount) {
    $sql = "UPDATE hoadon SET ma_giam_gia = ?, giam_gia = ? WHERE id_hoadon = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("sdi", $coupon_code, $discount_amount, $id_hoadon);
    return $stmt->execute();
}

//Lấy sản phẩm theo giới tính
public function getProductsByGender($gender) {
    $sql = "SELECT * FROM sanpham WHERE gender = ? AND soluong > 0";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("s", $gender);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// Lấy thông tin đơn hàng theo ID và email (cho tracking order)
public function getOrderForTracking($order_id, $email) {
    $sql = "SELECT h.*, u.username 
            FROM hoadon h 
            JOIN user u ON h.id_user = u.id_user 
            WHERE h.id_hoadon = ? AND h.email = ?";
    $stmt = $this->conn->prepare($sql);
    if ($stmt === false) {
        die("Lỗi prepare: " . $this->conn->error);
    }
    $stmt->bind_param("is", $order_id, $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

}
?>