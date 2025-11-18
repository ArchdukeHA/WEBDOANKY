<?php include('head.php'); ?>
<body>
    <div id="wrapper">
        <?php include('top_head.php'); ?>
        <?php include('nav.php'); ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">CHI TIẾT NGƯỜI DÙNG</h1>
                        <h1 class="page-subhead-line">Thông tin chi tiết của người dùng</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                THÔNG TIN NGƯỜI DÙNG
                            </div>
                            <div class="panel-body">
                                <?php
                                include('model.php');
                                $get_data = new user();
                                $id_user = isset($_GET['id_user']) ? intval($_GET['id_user']) : 0;
                                $select = $get_data->select_user($id_user);
                                $row = mysqli_fetch_assoc($select);
                                if ($row) {
                                ?>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Mã người dùng:</strong> <?php echo $row['id_user']; ?></p>
                                            <p><strong>Tên đăng nhập:</strong> <?php echo $row['username']; ?></p>
                                            <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
                                            <p><strong>Địa chỉ:</strong> <?php echo $row['address']; ?></p>
                                            <p><strong>Giới tính:</strong> <?php echo $row['gender']; ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Ảnh đại diện:</strong></p>
                                            <?php if (!empty($row['avatar'])): ?>
                                                <img src="http://localhost/dak/admin/img/<?php echo $row['avatar']; ?>" alt="Avatar" width="150" height="150">
                                            <?php else: ?>
                                                <p>Không có ảnh</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php } else { ?>
                                    <p>Không tìm thấy người dùng!</p>
                                <?php } ?>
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