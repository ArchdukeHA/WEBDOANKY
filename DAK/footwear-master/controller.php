<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
include_once 'connect.php';
include_once 'model.php';

$userModel = new UserModel($conn);
$action = $_GET['action'] ?? '';

// Xử lý yêu cầu POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_GET['action'] ?? '';

    // --------------------------------------
    //đăng nhập

if ($action === 'login') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username hoặc password không được để trống!";
        header("Location: login.php");
        exit();
    }

    $user = $userModel->getUserByUsername($username);
    if ($user && $password === $user['password']) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['role'] = $user['role']; // Lưu role vào session

        // Kiểm tra role để chuyển hướng
        if ($user['role'] == 'admin') {
            header("Location: ../admin/index.php"); // Chuyển đến trang admin
        } else {
            header("Location: index.php"); // Chuyển đến trang chủ user
        }
        exit();
    } else {
        $_SESSION['error'] = "Sai username hoặc mật khẩu!";
        header("Location: login.php");
        exit();
    }
}
    // if ($action === 'login') {
    //     $username = trim($_POST['username']);
    //     $password = trim($_POST['password']);

    //     if (empty($username) || empty($password)) {
    //         $_SESSION['error'] = "Username hoặc password không được để trống!";
    //         header("Location: login.php");
    //         exit();
    //     }

    //     $user = $userModel->getUserByUsername($username);
    //     if ($user && $password === $user['password']) {
    //         $_SESSION['username'] = $user['username'];
    //         $_SESSION['id_user'] = $user['id_user'];
    //         header("Location: index.php");
    //         exit();
    //     } else {
    //         $_SESSION['error'] = "Sai username hoặc mật khẩu!";
    //         header("Location: login.php");
    //         exit();
    //     }
    // }

// --------------------------------------
// đăng ký
elseif ($action === 'register') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $address = $_POST['address'] ?? 'Not specified';
    $gender = $_POST['gender'] ?? 'Not specified';
    $avatar = $_POST['avatar'] ?? null;

    if (empty($username) || empty($password) || empty($email)) {
        echo "<script>alert('Username, password và email không được để trống!'); window.location='register.php';</script>";
        exit();
    }

    if ($userModel->getUserByUsername($username)) {
        echo "<script>alert('Username đã tồn tại!'); window.location='register.php';</script>";
        exit();
    }

    // Xử lý upload ảnh
    if (!empty($_FILES['avatar_file']['name'])) {
        $uploadDir = 'uploads/avatars/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['avatar_file']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], $targetPath)) {
            $avatar = $targetPath;
        }
    }

    if ($userModel->registerUser($username, $password, $email, $address, $gender, $avatar)) {
        echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập.'); window.location='login.php';</script>";
        exit();
    } else {
        echo "<script>alert('Đăng ký thất bại!'); window.location='register.php';</script>";
        exit();
    }
}

    // --------------------------------------
    // Xử lý thêm vào giỏ hàng
elseif ($action === 'add_to_cart') {
    if (!isset($_SESSION['username'])) {
        $_SESSION['error'] = "Vui lòng đăng nhập để thêm vào giỏ hàng!";
        header("Location: login.php");
        exit();
    }

    $user = $userModel->getUserByUsername($_SESSION['username']);
    $id_user = $user['id_user'];
    $id_sp = $_GET['id'] ?? 0;
    $mua = $_POST['quantity'] ?? 1;
    $size = $_POST['size'] ?? ''; // Lấy size từ form

    // chon size
    if (empty($size)) {
        $_SESSION['error'] = "Vui lòng chọn size!";
        header("Location: product-detail.php?id=$id_sp");
        exit();
    }

    // Kiểm tra số lượng size có đủ không
    $size_quantity = $userModel->checkSizeQuantity($id_sp, $size);
    if ($mua > $size_quantity) {
        $_SESSION['error'] = "Size $size không đủ số lượng tồn kho!";
        header("Location: product-detail.php?id=$id_sp");
        exit();
    }

    $product = $userModel->getProductById($id_sp);
    if (!$product) {
        $_SESSION['error'] = "Sản phẩm không tồn tại!";
        header("Location: product-detail.php?id=$id_sp");
        exit();
    }

    // Thêm vào giỏ hàng với size
    if ($userModel->insert_giohang($id_user, $id_sp, $mua, $size)) {
        $_SESSION['success'] = "Thêm vào giỏ hàng thành công!";
        header("Location: cart.php");
        exit();
    } else {
        $_SESSION['error'] = "Thêm vào giỏ hàng thất bại!";
        header("Location: product-detail.php?id=$id_sp");
        exit();
    }
}

    // --------------------------------------
    // Xử lý cập nhật giỏ hàng
    elseif ($action === 'update_cart') {
        if (!isset($_SESSION['id_user'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để cập nhật giỏ hàng!";
            header("Location: login.php");
            exit();
        }

        $id_user = $_SESSION['id_user'];
        $id_sp = (int)($_GET['id'] ?? 0);
        $mua = (int)($_POST['quantity'] ?? 1);

        if ($id_sp <= 0 || $mua <= 0) {
            $_SESSION['error'] = "Dữ liệu sản phẩm hoặc số lượng không hợp lệ!";
            header("Location: cart.php");
            exit();
        }

        $product = $userModel->getProductById($id_sp);
        if (!$product) {
            $_SESSION['error'] = "Sản phẩm không tồn tại!";
            header("Location: cart.php");
            exit();
        }

        if ($mua > $product['soluong']) {
            $_SESSION['error'] = "Số lượng yêu cầu vượt quá tồn kho!";
            header("Location: cart.php");
            exit();
        }

        if ($userModel->updateCart($id_user, $id_sp, $mua)) {
            header("Location: cart.php");
            exit();
        } else {
            $_SESSION['error'] = "Cập nhật giỏ hàng thất bại!";
            header("Location: cart.php");
            exit();
        }
    }
    
    // --------------------------------------
    // XỬ LÝ ĐẶT HÀNG
    elseif ($action === 'place_order') {
        if (!isset($_SESSION['id_user'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để thanh toán!";
            header("Location: login.php");
            exit();
        }

        // Lấy giỏ hàng từ db
        $id_user = $_SESSION['id_user'];
        $giohang = $userModel->getCartByUser($id_user);
        
        if (empty($giohang)) {
            $_SESSION['error'] = "Giỏ hàng trống, không thể thanh toán!";
            header("Location: cart.php");
            exit();
        }

        // Lấy thông tin từ form
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $zip = trim($_POST['zip'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        $payment_method = $_POST['payment_method'] ?? 'bank_transfer';

     
        if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || 
            empty($address) || empty($city) || empty($zip)) {
            $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin!";
            header("Location: checkout.php");
            exit();
        }

        // Tính tổng tiền từ giỏ hàng
        $tongtien = 0;
        foreach ($giohang as $item) {
            // Kiểm tra tồn kho
            $product = $userModel->getProductById($item['id_sp']);
            if (!$product || $item['mua'] > $product['soluong']) {
                $_SESSION['error'] = "Sản phẩm '{$item['tensp']}' không đủ số lượng tồn kho!";
                header("Location: cart.php");
                exit();
            }
            $tongtien += (float)$item['gia'] * (int)$item['mua'];
        }

        // Tạo hóa đơn
        $ten_nguoi_nhan = $first_name . ' ' . $last_name;

        $id_hoadon = $userModel->createOrder($id_user, $tongtien, $ten_nguoi_nhan, $address, $phone, 
                                    $email, $city, $zip, $notes, $payment_method);

        if (!$id_hoadon) {
            error_log("Lỗi tạo hóa đơn: " . $conn->error);
            $_SESSION['error'] = "Có lỗi xảy ra khi tạo hóa đơn!";
            header("Location: checkout.php");
            exit();
        }

        
        $success = true;
        $error_message = "";
        
        foreach ($giohang as $item) {
            // Thêm chi tiết hóa đơn
            if (!$userModel->addOrderDetail($id_hoadon, $item['id_sp'], $item['mua'], $item['gia'])) {
                $success = false;
                $error_message = "Có lỗi khi thêm chi tiết đơn hàng!";
                break;
            }
            
            // Cập nhật số lượng sản phẩm
            if (!$userModel->updateProductQuantity($item['id_sp'], $item['mua'])) {
                $success = false;
                $error_message = "Có lỗi khi cập nhật số lượng sản phẩm!";
                break;
            }
        }

        if ($success) {
            if (isset($_SESSION['applied_coupon'])) {
            $coupon = $_SESSION['applied_coupon'];
            
            // Lưu mã giảm giá vào hóa đơn
            $userModel->saveCouponToOrder($id_hoadon, $coupon['code'], $coupon['discount_amount']);
            
            // Cập nhật số lần sử dụng mã giảm giá
            $userModel->updateCouponUsage($coupon['code']);
            
            // Xóa mã giảm giá khỏi session
            unset($_SESSION['applied_coupon']);
        }



            // Xóa giỏ hàng
            $userModel->clearCart($id_user);
            
            $_SESSION['success'] = "Đặt hàng thành công! Mã đơn hàng: #" . $id_hoadon;
            header("Location: order-complete.php?id=" . $id_hoadon);
            exit();
        } else {
            // Xóa hóa đơn 
            $userModel->deleteOrder($id_hoadon);
            
            $_SESSION['error'] = $error_message;
            header("Location: checkout.php");
            exit();
        }


// elseif ($action === 'remove_coupon') {
//     if (isset($_SESSION['applied_coupon'])) {
//         unset($_SESSION['applied_coupon']);
//         $_SESSION['success'] = "Đã xóa mã giảm giá!";
//     }
//     header("Location: cart.php");
//     exit();
// }
    }

    // --------------------------------------
// --------------------------------------
// XỬ LÝ MÃ GIẢM GIÁ
elseif ($action === 'apply_coupon') {
    if (!isset($_SESSION['id_user'])) {
        $_SESSION['error'] = "Vui lòng đăng nhập để sử dụng mã giảm giá!";
        header("Location: login.php");
        exit();
    }

    $coupon_code = trim($_POST['coupon'] ?? '');
    
    if (empty($coupon_code)) {
        $_SESSION['coupon_error'] = "Vui lòng nhập mã giảm giá!";
        header("Location: cart.php");
        exit();
    }

    // Lấy thông tin mã giảm giá
    $coupon = $userModel->getCouponByCode($coupon_code);
    
    if (!$coupon) {
        $_SESSION['coupon_error'] = "Mã giảm giá không hợp lệ hoặc đã hết hạn!";
        header("Location: cart.php");
        exit();
    }

    // Lấy giỏ hàng để tính tổng tiền
    $id_user = $_SESSION['id_user'];
    $giohang = $userModel->getCartByUser($id_user);
    
    if (empty($giohang)) {
        $_SESSION['coupon_error'] = "Giỏ hàng trống, không thể áp dụng mã giảm giá!";
        header("Location: cart.php");
        exit();
    }

    // Tính tổng tiền
    $subtotal = 0;
    foreach ($giohang as $item) {
        $subtotal += (float)$item['gia'] * (int)$item['mua'];
    }

    // Kiểm tra điều kiện đơn hàng tối thiểu
    if ($subtotal < $coupon['don_hang_toi_thieu']) {
        $_SESSION['coupon_error'] = "Mã giảm giá yêu cầu đơn hàng tối thiểu " . number_format($coupon['don_hang_toi_thieu'], 0) . " VND";
        header("Location: cart.php");
        exit();
    }

    // Tính số tiền giảm giá
    $discount_amount = 0;
    
    if ($coupon['loai_giam_gia'] == 'phantram') {
        $discount_amount = $subtotal * ($coupon['gia_tri_giam'] / 100);
        
        // Áp dụng giới hạn giảm tối đa 
        if ($coupon['giam_toi_da'] && $discount_amount > $coupon['giam_toi_da']) {
            $discount_amount = $coupon['giam_toi_da'];
        }
    } else {
        $discount_amount = $coupon['gia_tri_giam'];
    }

 
    $_SESSION['applied_coupon'] = [
        'code' => $coupon_code,
        'discount_amount' => $discount_amount,
        'coupon_info' => $coupon
    ];

    $_SESSION['success'] = "Áp dụng mã giảm giá thành công!";
    header("Location: cart.php");
    exit();
}


}

// XỬ LÝ YÊU CẦU GET
else {
    $action = $_GET['action'] ?? '';
    
    // Hiển thị giỏ hàng
    if ($action === 'cart') {
        if (!isset($_SESSION['id_user'])) {
            header("Location: login.php");
            exit();
        }

        $id_user = $_SESSION['id_user'];
        $giohang = $userModel->getCartByUser($id_user);
        
        // Cập nhật session checkout
        $_SESSION['checkout_cart'] = $giohang;
        
        include "cart.php";
        exit();
    }

    // Chuyển đến trang thanh toán
    elseif ($action === 'checkout') {
        if (!isset($_SESSION['id_user'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để thanh toán!";
            header("Location: login.php");
            exit();
        }

        $id_user = $_SESSION['id_user'];
        $giohang = $userModel->getCartByUser($id_user);
        
        if (empty($giohang)) {
            $_SESSION['error'] = "Giỏ hàng trống, không thể thanh toán!";
            header("Location: cart.php");
            exit();
        }
        
       
        $_SESSION['checkout_cart'] = $giohang;
        header("Location: checkout.php");
        exit();
    }

    // Xóa sản phẩm khỏi giỏ hàng
elseif ($action === 'remove_from_cart') {
    if (!isset($_SESSION['id_user'])) {
        $_SESSION['error'] = "Vui lòng đăng nhập để xóa sản phẩm!";
        header("Location: login.php");
        exit();
    }
    
    $id_user = $_SESSION['id_user'];
    $id_sp   = (int)($_GET['id'] ?? 0);
    $size    = $_GET['size'] ?? ''; // Thêm tham số size
    
    if ($userModel->removeFromCart($id_user, $id_sp, $size)) {
        // Cập nhật session checkout
        if (isset($_SESSION['checkout_cart'])) {
            foreach ($_SESSION['checkout_cart'] as $key => $item) {
                if ($item['id_sp'] == $id_sp && $item['size'] == $size) {
                    unset($_SESSION['checkout_cart'][$key]);
                    break;
                }
            }
        }
        
        $_SESSION['success'] = "Đã xóa sản phẩm khỏi giỏ hàng!";
    } else {
        $_SESSION['error'] = "Xóa sản phẩm thất bại!";
    }
    
    header("Location: cart.php");
    exit();
}

// Xóa mã giảm giá
    elseif ($action === 'remove_coupon') {
        if (isset($_SESSION['applied_coupon'])) {
            unset($_SESSION['applied_coupon']);
            $_SESSION['success'] = "Đã xóa mã giảm giá!";
        }
        header("Location: cart.php");
        exit();
    }

elseif ($action === 'track_order') {
    $order_id = trim($_GET['order_id'] ?? '');
    $email = trim($_GET['email'] ?? '');
    
    // Loại bỏ ký tự # nếu có
    $order_id = str_replace('#', '', $order_id);
    
    if (empty($order_id) || empty($email)) {
        $_SESSION['error'] = "Vui lòng nhập đầy đủ Order ID và Email!";
        header("Location: order-tracking.php");
        exit();
    }
    
    // Tìm đơn hàng
    $order = $userModel->getOrderForTracking($order_id, $email);
    
    if ($order) {
        // Lấy chi tiết đơn hàng
        $order_details = $userModel->getOrderDetails($order_id);
        
        // Lưu thông tin vào session để hiển thị trên view
        $_SESSION['tracking_order'] = $order;
        $_SESSION['tracking_order_details'] = $order_details;
        $_SESSION['tracking_success'] = true;
    } else {
        $_SESSION['error'] = "Order not found. Please check your Order ID and Email.";
        unset($_SESSION['tracking_order']);
        unset($_SESSION['tracking_order_details']);
    }
    
    header("Location: order-tracking.php");
    exit();
}
    
}





?>