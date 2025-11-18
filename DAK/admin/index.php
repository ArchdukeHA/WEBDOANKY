<?php
session_start();
include('head.php');

if (!isset($_SESSION['username'])) {
    echo "<script>alert('Bạn cần đăng nhập trước!'); window.location='login.php';</script>";
    exit();
}
include('access_check.php');
?>
<body>
    <div id="wrapper">
        <?php include('top_head.php'); ?>
        <?php include('nav.php'); ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">DANH SÁCH SẢN PHẨM</h1>
                        <h1 class="page-subhead-line">NHẬP SẢN PHẨM CỦA BẠN Ở BÊN DƯỚI</h1>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                SẢN PHẨM
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Tên sản phẩm</th>
                                                <th>Số lượng sản phẩm</th>
                                                <th>Hình ảnh</th>
                                                <th>Thể loại</th>
                                                <th>Size</th>
                                                <th>Ngày nhập</th>
                                                <th>Giá</th>
                                                <th>Mô tả</th>
                                                <th colspan="2">Tùy chọn</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        include('model.php');
                                        $get_data = new sanpham();
                                        $select = $get_data->select_all();
                                        foreach ($select as $row) {
                                        ?>
                                            <tr>
                                                <td><?php echo $row['id_sp'] ?></td>
                                                <td><?php echo $row['tensp'] ?></td>
                                                <td><?php echo $row['soluong'] ?></td>
                                                <!-- <td><img src='http://localhost/dak/footwear-master/images/<?php echo ($row['anh']); ?>' alt='img' width='100' height='100'></td> -->
                                                 <td>
                                                    <?php 
                                                    $image_path = $row['anh'];
                                                    
                                                    // Kiểm tra và sửa đường dẫn ảnh
                                                    if (!empty($image_path)) {
                                                        // Nếu đường dẫn đã là URL đầy đủ
                                                        if (strpos($image_path, 'http') === 0) {
                                                            $final_image_path = $image_path;
                                                        }
                                                        // Nếu đường dẫn bắt đầu bằng 'uploads/'
                                                        else if (strpos($image_path, 'uploads/') === 0) {
                                                            $final_image_path = $image_path; // Giữ nguyên vì đã đúng
                                                        }
                                                        // Nếu chỉ có tên file
                                                        else {
                                                            $final_image_path = 'uploads/' . $image_path;
                                                        }
                                                        
                                                        echo '<img src="' . $final_image_path . '" alt="img" width="100" height="100" 
                                                                onerror="this.src=\'https://via.placeholder.com/100x100?text=No+Image\';">';
                                                    } else {
                                                        echo '<img src="https://via.placeholder.com/100x100?text=No+Image" alt="No Image" width="100" height="100">';
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo $row['theloai'] ?></td>
                                                <td>
                                                <?php
                                                $sizes = $get_data->get_sizes($row['id_sp']);
                                                $size_list = [];
                                                while($size_row = mysqli_fetch_assoc($sizes)) {
                                                    $size_list[] = $size_row['size'] . ' (' . $size_row['quantity'] . ')';
                                                }
                                                echo implode(', ', $size_list);
                                                ?>
                                            </td>
                                                <td><?php echo $row['ngay'] ?></td>
                                                <td><?php echo $row['gia'] ?></td>
                                                <td><?php echo $row['mota'] ?></td>
                                                <td>
                                                    <a href="controller.php?action=delete&id=<?php echo $row['id_sp']; ?>" 
                                                    onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');"
                                                    style="border: 2px solid red; color: red; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-weight:300;">
                                                    Xóa
                                                    </a>
                                                </td>
                                                <td><a href="update.php?del=<?php echo $row['id_sp']; ?>" onclick="return confirm('Bạn có chắc chắn muốn sửa sản phẩm này không?');">Sửa</a></td>
                                            </tr>
                                        <?php } ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- End  Kitchen Sink -->
                    </div>
                </div>
                <!-- /. ROW  -->
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER  -->
    <?php include('footer.php'); ?>
</body>
</html>