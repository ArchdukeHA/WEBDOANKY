<!DOCTYPE HTML>
<html>
<?php 
include 'header.php'; ?>
<?php
session_start();
include_once 'connect.php';
include_once 'model.php';

$userModel = new UserModel($conn);
$giohang = [];

if (isset($_SESSION['id_user'])) {
    $giohang = $userModel->getCartByUser($_SESSION['id_user']);
}

if (!isset($_SESSION['id_user'])) {
    $_SESSION['error'] = "Vui lòng đăng nhập để xem giỏ hàng!";
    header("Location: login.php");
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
								<li class="active"><a href="index.php">Home</a></li>
								<li class="has-dropdown">
									<a href="men.php">Men</a>
									<ul class="dropdown">
										<li><a href="cart.php">Shopping Cart</a></li>
										<li><a href="checkout.php">Checkout</a></li>
										<li><a href="order-complete.php">Order Complete</a></li>
									</ul>
								</li>
								<li><a href="women.php">Women</a></li>
								<li><a href="about.php">About</a></li>
								<li><a href="contact.php">Contact</a></li>
								<li class="cart"><a href="cart.php"><i class="icon-shopping-cart"></i> Cart [0]</a></li>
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
						<p class="bread"><span><a href="index.php">Home</a></span> / <span>Shopping Cart</span></p>
					</div>
				</div>
			</div>
		</div>


		<div class="colorlib-product">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-8">
						<?php if (isset($_SESSION['error'])): ?>
							<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
								<?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
						<?php endif; ?>
						
						<?php if (isset($_SESSION['success'])): ?>
							<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
								<?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="row row-pb-lg">
					<div class="col-md-10 offset-md-1">
						<div class="process-wrap">
							<div class="process text-center active">
								<p><span>01</span></p>
								<h3>Shopping Cart</h3>
							</div>
							<div class="process text-center">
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

				<div class="row row-pb-lg">
					<div class="col-md-12">
						<div class="product-name d-flex">
							<div class="one-forth text-left px-4">
								<span>Product Details</span>
							</div>
							<!-- cột Size -->
							<div class="one-eight text-center">
								<span>Size</span>
							</div>
							<div class="one-eight text-center">
								<span>Price</span>
							</div>
							<div class="one-eight text-center">
								<span>Quantity</span>
							</div>
							<div class="one-eight text-center">
								<span>Total</span>
							</div>
							<div class="one-eight text-center px-4">
								<span>Remove</span>
							</div>
						</div>

						<?php if (empty($giohang)): ?>
							<p class="text-center py-5">Giỏ hàng trống.</p>
						<?php else: ?>
							<?php foreach ($giohang as $item): ?>
								<div class="product-cart d-flex">
									<div class="one-forth">
										<div class="product-img" style="background-image: url(images/<?php echo htmlspecialchars($item['anh']); ?>);"></div>
										<div class="display-tc">
											<h3><?php echo htmlspecialchars($item['tensp']); ?></h3>
										</div>
									</div>
									
									<!--cột hiển thị size -->
									<div class="one-eight text-center">
										<div class="display-tc">
											<span class="size"><?php echo isset($item['size']) ? htmlspecialchars($item['size']) : 'N/A'; ?></span>
										</div>
									</div>
									
									<div class="one-eight text-center">
										<div class="display-tc">
											<span class="price"><?php echo number_format($item['gia'], 2); ?> VND</span>
										</div>
									</div>
									<div class="one-eight text-center">
										<div class="display-tc">
											<form action="controller.php?action=update_cart&id=<?php echo $item['id_sp']; ?>" method="POST">
												<input type="number" name="quantity" class="form-control input-number text-center" value="<?php echo $item['mua']; ?>" min="1" max="100">
												<button type="submit" class="btn btn-primary btn-sm mt-1">Update</button>
											</form>
										</div>
									</div>
									<div class="one-eight text-center">
										<div class="display-tc">
											<span class="price"><?php echo number_format($item['gia'] * $item['mua'], 2); ?> VND</span>
										</div>
									</div>
									<div class="one-eight text-center">
										<div class="display-tc">
											<a href="controller.php?action=remove_from_cart&id=<?php echo $item['id_sp']; ?>&size=<?php echo urlencode($item['size']); ?>" class="closed" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">X</a>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</div>

				<div class="row row-pb-lg">
					<div class="col-md-12">
						<div class="total-wrap">
							<div class="row">
								<div class="col-sm-8">
									<form action="controller.php?action=apply_coupon" method="POST">
										<div class="row form-group">
											<div class="col-sm-9">
												<input type="text" name="coupon" class="form-control input-number" placeholder="Nhập mã giảm giá..." value="<?php echo isset($_SESSION['applied_coupon']) ? $_SESSION['applied_coupon']['code'] : ''; ?>" <?php echo isset($_SESSION['applied_coupon']) ? 'readonly' : ''; ?>>
												
												<?php if (isset($_SESSION['coupon_error'])): ?>
                                    <small class="text-danger"><?php echo $_SESSION['coupon_error']; unset($_SESSION['coupon_error']); ?></small>
                                <?php endif; ?>
											</div>
											<div class="col-sm-3">
												<?php if (isset($_SESSION['applied_coupon'])): ?>
													<a href="controller.php?action=remove_coupon" class="btn btn-danger">Hủy mã</a>
												<?php else: ?>
													<input type="submit" value="Áp dụng mã" class="btn btn-primary">
												<?php endif; ?>
											</div>
										</div>
									</form>
								</div>
								<div class="col-sm-4 text-center">
									<div class="total">
										<div class="sub">
											<?php
											$subtotal = 0;
											foreach ($giohang as $item) {
												$subtotal += $item['gia'] * $item['mua'];
											}
											
											$discount = 0;
											$shipping = 0;
											$total = $subtotal;
											
											// Tính toán giảm giá nếu có mã giảm giá hợp lệ
											if (isset($_SESSION['applied_coupon'])) {
												$discount = $_SESSION['applied_coupon']['discount_amount'];
												$total = $subtotal - $discount;
											}
											
											// Tính phí ship
											if ($total < 500000) {
												$shipping = 30000;
												$total += $shipping;
											}
											?>
											<p><span>Subtotal:</span> <span><?php echo number_format($subtotal, 2); ?> VND</span></p>
											
											<?php if (isset($_SESSION['applied_coupon'])): ?>
											<p><span>Discount (<?php echo $_SESSION['applied_coupon']['code']; ?>):</span> <span>-<?php echo number_format($discount, 2); ?> VND</span></p>
											<?php endif; ?>
											
											<p><span>Shipping:</span> <span><?php echo number_format($shipping, 2); ?> VND</span></p>
										</div>
										<div class="grand-total">
											<p><span><strong>Total:</strong></span> <span><?php echo number_format($total, 2); ?> VND</span></p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Nút chuyển sang trang thanh toán -->
				<div class="row">
					<div class="col-sm-12 text-right">
						<p><a href="controller.php?action=checkout" class="btn btn-primary">Proceed to Checkout</a></p>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12 text-right">
						<p><a href="index.php" class="btn btn-secondary">Back to Product</a></p>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-8 offset-sm-2 text-center colorlib-heading colorlib-heading-sm">
						<h2>Related Products</h2>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3 col-lg-3 mb-4 text-center">
						<div class="product-entry border">
							<a href="#" class="prod-img">
								<img src="images/item-1.jpg" class="img-fluid" alt="Free html5 bootstrap 4 template">
							</a>
							<div class="desc">
								<h2><a href="#">Women's Boots Shoes Maca</a></h2>
								<span class="price">$139.00</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-lg-3 mb-4 text-center">
						<div class="product-entry border">
							<a href="#" class="prod-img">
								<img src="images/item-2.jpg" class="img-fluid" alt="Free html5 bootstrap 4 template">
							</a>
							<div class="desc">
								<h2><a href="#">Women's Minam Meaghan</a></h2>
								<span class="price">$139.00</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-lg-3 mb-4 text-center">
						<div class="product-entry border">
							<a href="#" class="prod-img">
								<img src="images/item-3.jpg" class="img-fluid" alt="Free html5 bootstrap 4 template">
							</a>
							<div class="desc">
								<h2><a href="#">Men's Taja Commissioner</a></h2>
								<span class="price">$139.00</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-lg-3 mb-4 text-center">
						<div class="product-entry border">
							<a href="#" class="prod-img">
								<img src="images/item-4.jpg" class="img-fluid" alt="Free html5 bootstrap 4 template">
							</a>
							<div class="desc">
								<h2><a href="#">Russ Men's Sneakers</a></h2>
								<span class="price">$139.00</span>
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
	<style>

.text-danger {
    font-size: 15px;
    margin-top: 5px;
		margin-bottom: 5px;
    display: block;
}

.form-group {
    position: relative;
    margin-bottom: 15px;
}


.alert {
    margin-bottom: 15px;
    border-radius: 5px;
    padding: 10px 15px;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}

.close {
    float: right;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1;
    color: #000;
    text-shadow: 0 1px 0 #fff;
    opacity: .5;
}

</style>
	
	<script>

	$(document).ready(function() {
		setTimeout(function() {
			$('.alert').fadeOut('slow');
		}, 5000);
	});
	</script>
	</body>
</html>