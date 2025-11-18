<!DOCTYPE HTML>
<html>
<head>
<title>Order Tracking - Footwear</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php 
include 'header.php';
session_start();
include_once 'connect.php';
include_once 'model.php';

// Khởi tạo đối tượng UserModel
$userModel = new UserModel($conn);

// Xử lý clear tracking
if (isset($_GET['clear_tracking'])) {
    unset($_SESSION['tracking_order']);
    unset($_SESSION['tracking_order_details']);
    unset($_SESSION['tracking_success']);
    header("Location: order-tracking.php");
    exit();
}

// Kiểm tra xem đã thực hiện tìm kiếm chưa
$has_searched = isset($_SESSION['tracking_success']);
?>
<style>
    .tracking-container {
        padding: 50px 0;
        background: #f8f9fa;
        min-height: 100vh;
    }
    .tracking-form {
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        margin: 0 auto;
        max-width: 600px;
    }
    .tracking-form h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
        font-weight: 600;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }
    .form-control:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
    }
    .btn-track {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .btn-track:hover {
        background: #0056b3;
    }
    .order-details {
        margin-top: 30px;
        display: none;
    }
    .order-details h3 {
        margin-bottom: 20px;
        color: #333;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
    .order-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
    .order-info p {
        margin-bottom: 8px;
    }
    .order-info strong {
        display: inline-block;
        width: 150px;
    }
    .order-items {
        margin-bottom: 20px;
    }
    .order-item {
        display: flex;
        border-bottom: 1px solid #eee;
        padding: 15px 0;
    }
    .order-item-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        margin-right: 15px;
    }
    .order-item-details {
        flex: 1;
    }
    .order-item-name {
        font-weight: 600;
        margin-bottom: 5px;
    }
    .order-item-price {
        color: #007bff;
    }
    .status-timeline {
        margin-top: 30px;
    }
    .status-step {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        position: relative;
    }
    .status-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        z-index: 2;
    }
    .status-icon.active {
        background: #007bff;
        color: white;
    }
    .status-icon.completed {
        background: #28a745;
        color: white;
    }
    .status-text {
        flex: 1;
    }
    .status-step:not(:last-child):after {
        content: '';
        position: absolute;
        left: 15px;
        top: 30px;
        bottom: -15px;
        width: 2px;
        background: #ddd;
        z-index: 1;
    }
    .status-step.completed:after {
        background: #28a745;
    }
    .alert {
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }
    .alert-success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }
</style>
</head>
<body>

<div class="colorlib-loader"></div>

<div id="page">
    <nav class="colorlib-nav" role="navigation">
        <div class="top-menu">
            <div class="container">
                <div class="row">
                    <div class="col-sm-7 col-md-9">
                        <div id="colorlib-logo"><a href="index.php">Footwear</a></div>
                    </div>
                    <div class="col-sm-5 col-md-3">
                        <form action="#" class="search-wrap">
                            <div class="form-group">
                                <input type="search" class="form-control search" placeholder="Search">
                                <button class="btn btn-primary submit-search text-center" type="submit"><i class="icon-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 text-left menu-1">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li class="has-dropdown">
                                <a href="men.php">Men</a>
                                <ul class="dropdown">
                                    <li><a href="product-detail.php">Product Detail</a></li>
                                    <li><a href="cart.php">Shopping Cart</a></li>
                                    <li><a href="checkout.php">Checkout</a></li>
                                    <li><a href="order-complete.php">Order Complete</a></li>
                                    <li><a href="add-to-wishlist.php">Wishlist</a></li>
                                </ul>
                            </li>
                            <li><a href="women.php">Women</a></li>
                            <li><a href="about.php">About</a></li>
                            <li><a href="contact.php">Contact</a></li>
                            <li class="cart"><a href="cart.php"><i class="icon-shopping-cart"></i> Cart [0]</a></li>
                            <?php if (isset($_SESSION['username'])): ?>
                                <li><a href="order-history.php">Order History</a></li>
                            <?php else: ?>
                                <li><a href="login.php">Login</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="sale">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8 offset-sm-2 text-center">
                        <div class="row">
                            <div class="owl-carousel2">
                                <div class="item">
                                    <div class="col">
                                        <h3><a href="#">25% off (Almost) Everything! Use Code: Summer Sale</a></h3>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="col">
                                        <h3><a href="#">Our biggest sale yet 50% off all summer shoes</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="breadcrumbs">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p class="bread"><span><a href="index.php">Home</a></span> / <span>Order Tracking</span></p>
                </div>
            </div>
        </div>
    </div>

    <div class="tracking-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="tracking-form">
                    <h2>Track Your Order</h2>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="GET" action="controller.php">
                        <input type="hidden" name="action" value="track_order">
                        <div class="form-group">
                            <label for="order_id">Order ID</label>
                            <input type="text" id="order_id" name="order_id" class="form-control" 
                                   placeholder="Enter your order ID (e.g. 53)" required 
                                   value="<?php echo isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   placeholder="Enter the email address used for ordering" required 
                                   value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">
                        </div>
                        
                        <button type="submit" class="btn-track">Track Order</button>
                    </form>

                    <?php
                    // Chỉ hiển thị kết quả tracking nếu đã thực hiện tìm kiếm và có dữ liệu hợp lệ
                    if ($has_searched) {
                        if ($_SESSION['tracking_success'] === true && 
                            isset($_SESSION['tracking_order']) && 
                            isset($_SESSION['tracking_order_details'])) {
                            
                            $order = $_SESSION['tracking_order'];
                            $order_details = $_SESSION['tracking_order_details'];
                            $order_id = $order['id_hoadon'];
                            
                            // Xác định trạng thái đơn hàng
                            $status = $order['trangthai'];
                            ?>
                            
                            <div class="order-details" id="order-details" style="display: block;">
                                <h3>Order #<?php echo $order_id; ?> Details</h3>
                                
                                <div class="order-info">
                                    <p><strong>Order Date:</strong> <?php echo date('d/m/Y H:i', strtotime($order['ngaydat'])); ?></p>
                                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['ten_nguoi_nhan']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                    <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['dia_chi'] . ', ' . $order['thanh_pho'] . ', ' . $order['zip_code']); ?></p>
                                    <p><strong>Total Amount:</strong> <?php echo number_format($order['tongtien'], 0, ',', '.'); ?> VND</p>
                                    <p><strong>Payment Method:</strong> 
                                        <?php 
                                        if ($order['payment_method'] == 'bank_transfer') echo 'Bank Transfer';
                                        elseif ($order['payment_method'] == 'cash') echo 'Cash on Delivery';
                                        elseif ($order['payment_method'] == 'paypal') echo 'PayPal';
                                        else echo htmlspecialchars($order['payment_method']);
                                        ?>
                                    </p>
                                    <p><strong>Order Status:</strong> <span class="badge badge-<?php 
                                        if ($status == 'Đã giao') echo 'success';
                                        elseif ($status == 'Đang giao') echo 'warning';
                                        elseif ($status == 'Đã hủy') echo 'danger';
                                        else echo 'info';
                                    ?>"><?php echo $status; ?></span></p>
                                </div>
                                
                                <h4>Order Items</h4>
                                <div class="order-items">
                                    <?php foreach ($order_details as $item): 
                                        $product = $userModel->getProductById($item['id_sp']);
                                    ?>
                                        <div class="order-item">
                                            <img src="http://localhost/dak/footwear-master/images/<?php echo htmlspecialchars($product['anh']); ?>" 
                                              alt="<?php echo htmlspecialchars($product['tensp']); ?>" 
                                              class="order-item-img">
                                            <div class="order-item-details">
                                                <div class="order-item-name"><?php echo htmlspecialchars($product['tensp']); ?></div>
                                                <div class="order-item-price"><?php echo number_format($item['gia'], 0, ',', '.'); ?> VND x <?php echo $item['soluong']; ?></div>
                                                <div>Subtotal: <?php echo number_format($item['gia'] * $item['soluong'], 0, ',', '.'); ?> VND</div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <a href="order-tracking.php?clear_tracking=1" class="btn btn-primary">Track Another Order</a>
                            </div>
                            <?php
                        } else {
                            // Hiển thị thông báo lỗi nếu không tìm thấy đơn hàng
                            echo '<div class="alert alert-danger" style="margin-top: 20px;">Order not found. Please check your Order ID and Email.</div>';
                        }
                        
                        // Xóa dữ liệu tracking sau khi hiển thị để tránh hiển thị lại khi refresh
                        unset($_SESSION['tracking_success']);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
    
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</div>

<div class="gototop js-top">
    <a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
</div>

<!-- jQuery -->
<script src="js/jquery.min.js"></script>
<!-- popper -->
<script src="js/popper.min.js"></script>
<!-- bootstrap 4.1 -->
<script src="js/bootstrap.min.js"></script>
<!-- jQuery easing -->
<script src="js/jquery.easing.1.3.js"></script>
<!-- Waypoints -->
<script src="js/jquery.waypoints.min.js"></script>
<!-- Flexslider -->
<script src="js/jquery.flexslider-min.js"></script>
<!-- Owl carousel -->
<script src="js/owl.carousel.min.js"></script>
<!-- Magnific Popup -->
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/magnific-popup-options.js"></script>
<!-- Date Picker -->
<script src="js/bootstrap-datepicker.js"></script>
<!-- Stellar Parallax -->
<script src="js/jquery.stellar.min.js"></script>
<!-- Main -->
<script src="js/main.js"></script>

</body>
</html>