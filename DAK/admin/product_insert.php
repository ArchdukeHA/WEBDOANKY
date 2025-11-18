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
        <?php include('top_head.php');?>
        <!-- /. NAV TOP  -->
        <?php include('nav.php');?>
        <!-- /. NAV SIDE  -->
       
<div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">DANH SÁCH SẢN PHẨM</h1>
                        <h1 class="page-subhead-line">Hãy nhập sản phẩm của bạn </h1>

                    </div>
                </div>
                <!-- /. ROW  -->
                <div class="row">
            <div class="col-md-12 col-sm-6 col-xs-12">
               <div class="panel panel-info">
                        <div class="panel-heading">
                           BASIC FORM
                        </div>
                        <div class="panel-body">
                        <form role="form" method="POST" action="controller.php" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Tên sản phẩm</label>
                                            <input class="form-control" type="text" name="tensp">
                                            <p class="help-block">Help text here.</p>
                                        </div>
                                 <div class="form-group">
                                            <label>Số lượng sản phẩm</label>
                                            <input class="form-control" type="text" name="soluong">
                                     <p class="help-block">Help text here.</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Hình ảnh sản phẩm</label>
                                            <input class="form-control" type="file" name="txtfile">
                                     <p class="help-block">Help text here.</p>
                                        </div>

                                        <div class="form-group">
                                            <label>Thể loại sản phẩm</label>
                                            <input class="form-control" type="text" name="theloai">
                                     <p class="help-block">Help text here.</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Ngày nhập sản phẩm </label>
                                            <input class="form-control" type="date" name="ngay">
                                     <p class="help-block">Help text here.</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Giá sản phẩm</label>
                                            <input class="form-control" type="text" name="gia">
                                     <p class="help-block">Help text here.</p>
                                        </div>
                                            <div class="form-group">
                                            <label> Mô tả sản phẩm</label>
                                            <textarea class="form-control" rows="3" name="mota"></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Giới tính</label>
                                            <select class="form-control" name="gender">
                                                <option value="Nam">Nam</option>
                                                <option value="Nữ">Nữ</option>
                                                <option value="Unisex">Unisex</option>
                                            </select>
                                            <p class="help-block">Chọn giới tính phù hợp cho sản phẩm</p>
                                        </div>
                                    
                                    <div class="form-group">
                                        <label>Size sản phẩm</label>
                                        <div id="size-container">
                                            <div class="size-row row" style="margin-bottom: 10px;">
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="sizes[0][size]" placeholder="Size (VD: 38, 39, 40)">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="number" class="form-control" name="sizes[0][quantity]" placeholder="Số lượng" min="0">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-success add-size">+</button>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="help-block">Thêm các size và số lượng tương ứng cho sản phẩm</p>
                                    </div>
                                 
                                        <button type="submit" name="add_sanpham" class="btn btn-info">Send  </button>

                                    </form>
                                    </div>
                        </div>
                    </div>
                     <!-- End  Kitchen Sink -->
                </div>
                <div class="col-md-6">
                     <!--   Basic Table  -->
                </div>
            </div>
                <!-- /. ROW  -->

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER  -->
    <?php include('footer.php');?>

    <!-- Thêm JavaScript để xử lý thêm/xóa size -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let sizeIndex = 1;
    const sizeContainer = document.getElementById('size-container');
    
    // Thêm size mới
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-size')) {
            const newRow = document.createElement('div');
            newRow.className = 'size-row row';
            newRow.style.marginBottom = '10px';
            newRow.innerHTML = `
                <div class="col-md-5">
                    <input type="text" class="form-control" name="sizes[${sizeIndex}][size]" placeholder="Size">
                </div>
                <div class="col-md-5">
                    <input type="number" class="form-control" name="sizes[${sizeIndex}][quantity]" placeholder="Số lượng" min="0">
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
