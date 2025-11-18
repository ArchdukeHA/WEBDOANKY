<?php
session_start();
include('head.php');
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Bạn cần đăng nhập trước!'); window.location='login.php';</script>";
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
                        <h1 class="page-head-line">THÔNG TIN NGƯỜI DÙNG</h1>
                        <h1 class="page-subhead-line">Quản lý thông tin người dùng</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                DANH SÁCH NGƯỜI DÙNG
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Mã người dùng</th>
                                                <th>Tên đăng nhập</th>
                                                <th>Email</th>
                                                <th>Địa chỉ</th>
                                                <th>Giới tính</th>
                                              
                                                <th>Ảnh đại diện</th>
                                                <th>Chi tiết</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include('model.php');
                                            $get_data = new user();
                                            $select = $get_data->select_all();
                                            while ($row = mysqli_fetch_assoc($select)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $row['id_user']; ?></td>
                                                    <td><?php echo $row['username']; ?></td>
                                                    <td><?php echo $row['email']; ?></td>
                                                    <td><?php echo $row['address']; ?></td>
                                                    <td><?php echo $row['gender']; ?></td>
                                                    <td>
                                                        <?php if (!empty($row['avatar'])): ?>
                                                            <img src="http://localhost/dak/admin/img/<?php echo $row['avatar']; ?>" alt="Avatar" width="50" height="50">
                                                        <?php else: ?>
                                                            Không có ảnh
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <a href="chitietnguoidung.php?id_user=<?php echo $row['id_user']; ?>" class="btn btn-info">Xem chi tiết</a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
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