<?php
session_start();
include('head.php');
include('model.php');

$user = new user();


if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $user->login($username, $password);
    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        
        // Kiểm tra role
        if ($user_data['role'] == 'admin') {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'admin';
            header("Location: index.php");
            exit();
        } else {
            $error = "Bạn không có quyền truy cập trang admin!";
        }
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}


if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<body>
    <div id="wrapper">
        <?php include('top_head.php'); ?>
       <?php include('nav.php'); ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">ĐĂNG NHẬP HỆ THỐNG</h1>
                        <h1 class="page-subhead-line">
                            <?php echo isset($_SESSION['username']) ? "Chào mừng, " . htmlspecialchars($_SESSION['username']) . "!" : "Vui lòng nhập thông tin đăng nhập để tiếp tục"; ?>
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <?php echo isset($_SESSION['username']) ? "ĐĂNG XUẤT" : "FORM ĐĂNG NHẬP"; ?>
                            </div>
                            <div class="panel-body">
                                <?php if (isset($_SESSION['username'])): ?>
                                    <form role="form" method="POST" action="login.php">
                                        <p>Bạn đã đăng nhập với tài khoản <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>. Nhấn nút bên dưới để đăng xuất.</p>
                                        <button type="submit" name="logout" class="btn btn-danger"><i class="fa fa-sign-out"></i> Đăng xuất</button>
                                    </form>
                                <?php else: ?>
                                    <form role="form" method="POST" action="login.php">
                                        <?php if (isset($error)): ?>
                                            <div class="alert alert-danger">
                                                <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="form-group">
                                            <label><i class="fa fa-user"></i> Tên đăng nhập</label>
                                            <input class="form-control" type=" 있다는, username" name="username" placeholder="Nhập tên đăng nhập" required>
                                        </div>
                                        <div class="form-group">
                                            <label><i class="fa fa-lock"></i> Mật khẩu</label>
                                            <input class="form-control" type="password" name="password" placeholder="Nhập mật khẩu" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                                            </label>
                                            <span class="pull-right">
                                                <a href="#">Quên mật khẩu?</a>
                                            </span>
                                        </div>
                                        <button type="submit" name="login" class="btn btn-info"><i class="fa fa-sign-in"></i> Đăng nhập</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('footer.php'); ?>
</body>
</html>