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
                        <h1 class="page-head-line">QUẢN LÝ TRẠNG THÁI ĐẶT HÀNG</h1>
                        <h1 class="page-subhead-line">Theo dõi và cập nhật trạng thái đơn hàng</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                DANH SÁCH ĐƠN HÀNG
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Mã đơn hàng</th>
                                                <th>Khách hàng</th>
                                                <th>Sản phẩm</th>
                                                <th>Số lượng</th>
                                                <th>Giá (Tổng)</th>
                                                <th>Trạng thái</th>
                                                <th>Thay đổi trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include('model.php');
                                            $get_data = new hoadon();
                                            $select = $get_data->select_all_with_user();
                                            while ($row = mysqli_fetch_assoc($select)) {
                                                // Tính tổng giá = gia * soluong
                                                $tong_gia = $row['gia'] * $row['soluong'];
                                            ?>
                                                <tr>
                                                    <td><?php echo $row['id_hoadon']; ?></td>
                                                    <td><?php echo $row['username']; ?></td>
                                                    <td><?php echo $row['tensp']; ?></td>
                                                    <td><?php echo $row['soluong']; ?></td>
                                                    <td><?php echo number_format($tong_gia, 0, ',', '.'); ?> đ</td>
                                                    <td><?php echo $row['trangthai']; ?></td>
                                                    <td>
                                                        <form method="POST" action="controller.php">
                                                        <input type="hidden" name="id_hoadon" value="<?php echo $row['id_hoadon']; ?>">
                                                        <select name="trangthai">
                                                            <option value="Đã giao" <?php if ($row['trangthai'] == 'Đã giao') echo 'selected'; ?>>Đã giao</option>
                                                            <option value="Đang giao" <?php if ($row['trangthai'] == 'Đang giao') echo 'selected'; ?>>Đang giao</option>
                                                            <option value="Đang xử lý" <?php if ($row['trangthai'] == 'Đang xử lý') echo 'selected'; ?>>Đang xử lý</option>
                                                        </select>
                                                        <button type="submit" name="submit" class="btn btn-primary">Cập nhật</button>
                                                    </form>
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