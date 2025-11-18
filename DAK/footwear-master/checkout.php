<!DOCTYPE HTML>
<html>
<?php
include 'header.php';
include_once 'connect.php';
include_once 'model.php';
include_once 'controller.php';

$userModel = new UserModel($conn);

// Kiểm tra đăng nhập
if (!isset($_SESSION['id_user'])) {
    $_SESSION['error'] = "Vui lòng đăng nhập để thanh toán!";
    header("Location: login.php");
    exit();
}

//--------------------------------------
// Luôn lấy giỏ hàng từ database để đảm bảo đồng bộ
$id_user = $_SESSION['id_user'];
$giohang = $userModel->getCartByUser($id_user);

// Cập nhật session checkout
$_SESSION['checkout_cart'] = $giohang;

// Tính tổng tiền
$subtotal = 0;
foreach ($giohang as $item) {
    $subtotal += (float)$item['gia'] * (int)$item['mua'];
}

// Nếu giỏ hàng trống, chuyển hướng về trang giỏ hàng
if (empty($giohang)) {
    $_SESSION['error'] = "Giỏ hàng trống, không thể thanh toán!";
    header("Location: cart.php");
    exit();
}
?>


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
								<li class="cart"><a href="cart.php"><i class="icon-shopping-cart"></i> Cart [<?php echo count($_SESSION['checkout_cart']); ?>]</a></li>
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
						<p class="bread"><span><a href="index.php">Home</a></span> / <span><a href="cart.php">Cart</a></span> / <span>Checkout</span></p>
					</div>
				</div>
			</div>
		</div>

		<div class="colorlib-product">
			<div class="container">
				<!-- Hiển thị thông báo -->
				<?php if (isset($_SESSION['error'])): ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php endif; ?>

				<?php if (isset($_SESSION['success'])): ?>
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php endif; ?>

				<div class="row row-pb-lg">
					<div class="col-sm-10 offset-md-1">
						<div class="process-wrap">
							<div class="process text-center">
								<p><span>01</span></p>
								<h3><a href="cart.php" style="color: inherit;">Shopping Cart</a></h3>
							</div>
							<div class="process text-center active">
								<p><span>02</span></p>
								<h3>Checkout</h3>
							</div>
							<div class="process text-center">
								<p><span>03</span></p>
								<h3>Order Complete</h3>
							</div>
						</div>
					</div>
				</div>

				<form id="checkout-form" method="post" action="controller.php?action=place_order" class="colorlib-form">
					<div class="row">
						<div class="col-lg-8">
							<h2>Billing Details</h2>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="fname">First Name *</label>
										<input type="text" name="first_name" class="form-control" placeholder="Your firstname" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="lname">Last Name *</label>
										<input type="text" name="last_name" class="form-control" placeholder="Your lastname" required>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label for="email">E-mail Address *</label>
										<input type="email" name="email" class="form-control" placeholder="Email address" required>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label for="phone">Phone Number *</label>
										<input type="tel" name="phone" class="form-control" placeholder="Phone number" required>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label for="address">Address *</label>
										<input type="text" name="address" class="form-control" placeholder="Enter Your Address" required>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group">
										<label for="city">City *</label>
										<input type="text" name="city" class="form-control" placeholder="City" required>
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label for="zip">Zip Code *</label>
										<input type="text" name="zip" class="form-control" placeholder="Zip Code" required>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label for="notes">Order Notes (Optional)</label>
										<textarea name="notes" class="form-control" placeholder="Notes about your order, e.g. special notes for delivery." rows="4"></textarea>
									</div>
								</div>
							</div>
						</div>

						<div class="col-lg-4">
							<div class="row">
								<div class="col-md-12">
									<!-- Trong phần hiển thị cart total -->
<div class="cart-detail">
    <h2>Cart Total</h2>
    <ul>
        <li>
            <span>Subtotal</span> 
            <span><?php echo number_format($subtotal, 2); ?> VND</span>
            <ul>
                <?php foreach ($_SESSION['checkout_cart'] as $item): ?>
                    <li>
                        <span><?php echo $item['mua'] . ' x ' . htmlspecialchars($item['tensp']); ?></span> 
                        <span><?php echo number_format($item['gia'] * $item['mua'], 2); ?> VND</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </li>
        
        <?php 
        $discount = 0;
        $shipping = 30000;
        
        // Kiểm tra mã giảm giá
        if (isset($_SESSION['applied_coupon'])) {
            $discount = $_SESSION['applied_coupon']['discount_amount'];
        }
        
        // Miễn phí ship nếu tổng tiền sau giảm > 500000
        if (($subtotal - $discount) >= 500000) {
            $shipping = 0;
        }
        ?>
        
        <?php if ($discount > 0): ?>
        <li>
            <span>Discount (<?php echo $_SESSION['applied_coupon']['code']; ?>):</span> 
            <span>-<?php echo number_format($discount, 2); ?> VND</span>
        </li>
        <?php endif; ?>
        
        <li>
            <span>Shipping:</span> 
            <span><?php echo number_format($shipping, 2); ?> VND</span>
        </li>
        
        <li class="grand-total">
            <span>Total:</span> 
            <span><?php echo number_format($subtotal - $discount + $shipping, 2); ?> VND</span>
        </li>
    </ul>
</div>
								</div>

								<div class="col-md-12">
									<div class="cart-detail">
										<h2>Payment Method</h2>
										<div class="form-group">
											<div class="col-md-12">
												<div class="radio">
													<label><input type="radio" name="payment_method" value="bank_transfer" checked> Direct Bank Transfer</label>
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="col-md-12">
												<div class="radio">
													<label><input type="radio" name="payment_method" value="cash"> Cash on Delivery</label>
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="col-md-12">
												<div class="radio">
													<label><input type="radio" name="payment_method" value="paypal"> Paypal</label>
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="col-md-12">
												<div class="checkbox">
													<label>
														<input type="checkbox" name="terms" required> 
														I have read and accept the <a href="#" data-toggle="modal" data-target="#termsModal">terms and conditions</a> *
													</label>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="row mt-4">
								<div class="col-md-12 text-center">
									<a href="cart.php" class="btn btn-secondary mr-3">Back to Cart</a>
									<button type="submit" class="btn btn-primary">Place Order</button>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>

		<!-- Terms Modal -->
		<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<h6>1. Order Acceptance</h6>
						<p>Your receipt of an electronic or other form of order confirmation does not signify our acceptance of your order, nor does it constitute confirmation of our offer to sell.</p>
						
						<h6>2. Pricing</h6>
						<p>Prices are subject to change without notice. We reserve the right at any time to modify or discontinue the Service without notice at any time.</p>
						
						<h6>3. Shipping</h6>
						<p>Shipping costs are additional and will be displayed during the checkout process.</p>
						
						<h6>4. Returns</h6>
						<p>We accept returns within 30 days of purchase for unused items in original packaging.</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

	<script>
		// Validate form before submission
		$(document).ready(function() {
			$('#checkout-form').on('submit', function(e) {
				// Basic validation
				let isValid = true;
				$('input[required]').each(function() {
					if ($(this).val() === '') {
						isValid = false;
						$(this).addClass('is-invalid');
					} else {
						$(this).removeClass('is-invalid');
					}
				});

				$(document).ready(function() {
    $('#checkout-form').on('submit', function(e) {
        let isValid = true;
        $('input[required]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!$('input[name="terms"]').is(':checked')) {
            isValid = false;
            e.preventDefault(); // Ngăn submit
            alert('Please accept the terms and conditions');
        }

        if (!isValid) {
            e.preventDefault(); // Ngăn submit nếu bất kỳ lỗi nào
            alert('Please fill in all required fields');
        }
    });
});

				if (!isValid) {
					e.preventDefault();
					alert('Please fill in all required fields');
				}
			});
		});
	</script>

	</body>
</html>