<!DOCTYPE HTML>
<html>
<head>
    <title>Order Complete - Footwear</title>
    <?php include 'header.php'; ?>
</head>
<body>
    <?php
    session_start();
    include_once 'connect.php';
    include_once 'model.php';
    
    // Kiểm tra đăng nhập
    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit();
    }
    
    // Lấy ID đơn hàng từ URL
    $order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($order_id === 0) {
        // Nếu không có ID đơn hàng, chuyển hướng về trang chủ
        header("Location: index.php");
        exit();
    }
    
    $userModel = new UserModel($conn);
    ?>
    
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
                                    <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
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
                        <p class="bread"><span><a href="index.php">Home</a></span> / <span>Order Complete</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="colorlib-product">
            <div class="container">
                <div class="row">
                    <div class="col-sm-10 offset-sm-1 text-center">
                        <!-- Hiển thị thông báo -->
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <div class="process-wrap">
                            <div class="process text-center">
                                <p><span>01</span></p>
                                <h3>Shopping Cart</h3>
                            </div>
                            <div class="process text-center">
                                <p><span>02</span></p>
                                <h3>Checkout</h3>
                            </div>
                            <div class="process text-center active">
                                <p><span>03</span></p>
                                <h3>Order Complete</h3>
                            </div>
                        </div>

                        <div class="order-complete-message">
                            <i class="icon-check-circle" style="font-size: 60px; color: #28a745;"></i>
                            <h2>Thank you for your order!</h2>
                            <p>Your order has been received and is now being processed. Your order details are shown below for your reference.</p>
                            <p><strong>Order Number:</strong> #<?php echo $order_id; ?></p>
                        </div>

                        <div class="mt-5">
                            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                            <a href="contact.php" class="btn btn-secondary ml-3">Contact Us</a>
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