<?php
include_once('model.php');
include_once('controller.php');
?>

<?php include('head.php'); ?>
<body>
    <div id="wrapper">
        <?php include('top_head.php'); ?>
        <!-- /. NAV TOP  -->
        <?php include('nav.php'); ?>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">CẬP NHẬT SẢN PHẨM</h1>
                        <h1 class="page-subhead-line">CHỈNH SỬA THÔNG TIN SẢN PHẨM</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                CẬP NHẬT SẢN PHẨM
                            </div>
                            <div class="panel-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id_sp" value="<?php echo htmlspecialchars($sanpham_data['id_sp']); ?>">

                                    <div class="form-group">
                                        <label for="tensp">Tên sản phẩm</label>
                                        <input type="text" class="form-control" name="tensp" value="<?php echo htmlspecialchars($sanpham_data['tensp']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="soluong">Số lượng tổng</label>
                                        <input type="text" class="form-control" name="soluong" value="<?php echo htmlspecialchars($sanpham_data['soluong']); ?>" required>
                                        <small class="form-text text-muted">Số lượng tổng sẽ tự động tính từ tổng các size bên dưới</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="anh">Hình ảnh</label>
                                        <input type="file" class="form-control" name="anh">
                                        <small class="form-text text-muted">Ảnh hiện tại: <?php echo htmlspecialchars($sanpham_data['anh']); ?></small>
                                        <?php if (!empty($sanpham_data['anh'])): ?>
                                            <img src='img/<?php echo htmlspecialchars($sanpham_data['anh']); ?>' alt='Ảnh sản phẩm' width='100' height='100' style="margin-top: 10px;">
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group">
                                        <label for="theloai">Thể loại</label>
                                        <input type="text" class="form-control" name="theloai" value="<?php echo htmlspecialchars($sanpham_data['theloai']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="ngay">Ngày nhập</label>
                                        <input type="date" class="form-control" name="ngay" value="<?php echo htmlspecialchars($sanpham_data['ngay']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="gia">Giá</label>
                                        <input type="text" class="form-control" name="gia" value="<?php echo htmlspecialchars($sanpham_data['gia']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="mota">Mô tả</label>
                                        <textarea class="form-control" name="mota" required><?php echo htmlspecialchars($sanpham_data['mota']); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="gender">Giới tính</label>
                                        <select class="form-control" name="gender" required>
                                            <option value="Nam" <?php echo ($sanpham_data['gender'] == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                                            <option value="Nữ" <?php echo ($sanpham_data['gender'] == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                                            <option value="Unisex" <?php echo ($sanpham_data['gender'] == 'Unisex') ? 'selected' : ''; ?>>Unisex</option>
                                        </select>
                                    </div>
                                    <!-- Phần quản lý size -->
                                    <div class="form-group">
                                        <label>Quản lý Size</label>
                                        <div id="size-container">
                                            <?php
                                            $get_data = new sanpham();
                                            $sizes = $get_data->get_sizes($sanpham_data['id_sp']);
                                            $size_index = 0;
                                            
                                            if (mysqli_num_rows($sizes) > 0) {
                                                while($size_row = mysqli_fetch_assoc($sizes)) {
                                                    echo '
                                                    <div class="size-row row" style="margin-bottom: 10px;">
                                                        <div class="col-md-5">
                                                            <input type="text" class="form-control" name="sizes['.$size_index.'][size]" value="'.htmlspecialchars($size_row['size']).'" placeholder="Size (VD: 38, 39, 40)" required>
                                                        </div>
                                                        <div class="col-md-5">
                                                            <input type="number" class="form-control" name="sizes['.$size_index.'][quantity]" value="'.htmlspecialchars($size_row['quantity']).'" placeholder="Số lượng" min="0" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-danger remove-size">-</button>
                                                        </div>
                                                    </div>';
                                                    $size_index++;
                                                }
                                            } else {
                                                echo '
                                                <div class="size-row row" style="margin-bottom: 10px;">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control" name="sizes[0][size]" placeholder="Size (VD: 38, 39, 40)" required>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="number" class="form-control" name="sizes[0][quantity]" placeholder="Số lượng" min="0" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-success add-size">+</button>
                                                    </div>
                                                </div>';
                                            }
                                            ?>
                                        </div>
                                        <p class="help-block">Thêm các size và số lượng tương ứng cho sản phẩm</p>
                                    </div>

                                    <input type="submit" name="txtsubmit" value="Cập nhật" class="btn btn-primary">
                                    <a href="index.php" class="btn btn-default">Quay lại</a>
                                </form>
                            </div>
                        </div>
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

    <!-- JavaScript để xử lý thêm/xóa size -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let sizeIndex = <?php echo $size_index + 1; ?>;
        const sizeContainer = document.getElementById('size-container');
        
        // Thêm size mới
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('add-size')) {
                const newRow = document.createElement('div');
                newRow.className = 'size-row row';
                newRow.style.marginBottom = '10px';
                newRow.innerHTML = `
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sizes[${sizeIndex}][size]" placeholder="Size" required>
                    </div>
                    <div class="col-md-5">
                        <input type="number" class="form-control" name="sizes[${sizeIndex}][quantity]" placeholder="Số lượng" min="0" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-size">-</button>
                    </div>
                `;
                sizeContainer.appendChild(newRow);
                sizeIndex++;
            }
            
            // Xóa size
            if (e.target.classList.contains('remove-size')) {
                if (document.querySelectorAll('.size-row').length > 1) {
                    e.target.closest('.size-row').remove();
                } else {
                    alert('Phải có ít nhất một size!');
                }
            }
        });
    });
    </script>
</body>
</html>