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
                        <h1 class="page-head-line">THEO DÕI TRẠNG THÁI SẢN PHẨM</h1>
                        <h1 class="page-subhead-line">Quản lý trạng thái sản phẩm của bạn</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                DANH SÁCH SẢN PHẨM
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Tên sản phẩm</th>
                                                <th>Số lượng</th>
                                                <th>Hình ảnh</th>
                                                <th>Thể loại</th>
                                                <th>Ngày nhập</th>
                                                <th>Giá</th>
                                                <th>Mô tả</th>
                                                <th>Trạng thái</th>
                                                <th>Thay đổi trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include('model.php');
                                            $get_data = new sanpham();
                                            $select = $get_data->select_all();
                                            while ($row = mysqli_fetch_assoc($select)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $row['id_sp']; ?></td>
                                                    <td><?php echo $row['tensp']; ?></td>
                                                    <td><?php echo $row['soluong']; ?></td>
                                                    <td><img src='http://localhost/dak/footwear-master/images/<?php echo $row['anh']; ?>' alt='img' width='100' height='100'></td>
                                                    <td><?php echo $row['theloai']; ?></td>
                                                    <td><?php echo $row['ngay']; ?></td>
                                                    <td><?php echo number_format($row['gia'], 0, ',', '.'); ?> đ</td>
                                                    <td><?php echo $row['mota']; ?></td>
                                                    <td><?php echo $row['trangthai']; ?></td>
                                                    <td>
                                                        <form method="POST" action="controller.php">
                                                            <input type="hidden" name="id_sp" value="<?php echo $row['id_sp']; ?>">
                                                            <select name="trangthai" class="form-control" style="width: 150px; display: inline-block;">
                                                                <option value="Còn hàng" <?php if ($row['trangthai'] == 'Còn hàng') echo 'selected'; ?>>Còn hàng</option>
                                                                <option value="Hết hàng" <?php if ($row['trangthai'] == 'Hết hàng') echo 'selected'; ?>>Hết hàng</option>
                                                                <option value="Đang xử lý" <?php if ($row['trangthai'] == 'Đang xử lý') echo 'selected'; ?>>Đang xử lý</option>
                                                            </select>
                                                            <button type="submit" name="submit" class="btn btn-primary btn-sm">Cập nhật</button>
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