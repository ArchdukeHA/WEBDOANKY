<?php
include('connect.php');

class sanpham
{
    // Thêm sản phẩm mới
    public function insert_sp($tensp, $soluong, $anh, $theloai, $ngay, $gia, $mota, $gender)
    {
        global $conn;
        $sql = "INSERT INTO sanpham (id_sp, tensp, soluong, anh, theloai, ngay, gia, mota, trangthai, gender)
                VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, 'Còn hàng', ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sisssdss", $tensp, $soluong, $anh, $theloai, $ngay, $gia, $mota, $gender);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    // Lấy toàn bộ sản phẩm
    public function select_all()
    {
        global $conn;
        $sql = "SELECT * FROM sanpham";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Lấy thông tin sản phẩm theo ID
    public function select_sp($id_sp)
    {
        global $conn;
        $sql = "SELECT * FROM sanpham WHERE id_sp = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_sp);
        mysqli_stmt_execute($stmt);
        $run = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    public function update_sanpham($tensp, $soluong, $anh, $theloai, $ngay, $gia, $mota, $trangthai, $gender, $id_sp)
{
    global $conn;
    $sql = "UPDATE sanpham SET tensp = ?, soluong = ?, anh = ?, theloai = ?, ngay = ?, gia = ?, mota = ?, trangthai = ?, gender = ? WHERE id_sp = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    // Sửa đổi thứ tự và kiểu dữ liệu của parameters
    mysqli_stmt_bind_param($stmt, "sisssdsssi", $tensp, $soluong, $anh, $theloai, $ngay, $gia, $mota, $trangthai, $gender, $id_sp);
    
    $run = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $run;
}

    // Xóa sản phẩm theo ID
    public function Delete($id_sp)
    {
        global $conn;
        $sql = "DELETE FROM sanpham WHERE id_sp = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt === false) {
            return false; 
        }
        mysqli_stmt_bind_param($stmt, "i", $id_sp);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    // Cập nhật trạng thái sản phẩm (VD: còn hàng, hết hàng)
    public function update_trangthai($id_sp, $trangthai)
    {
        global $conn;
        $sql = "UPDATE sanpham SET trangthai = ? WHERE id_sp = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $trangthai, $id_sp);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    //----------------------------
    // Thêm size cho sản phẩm
public function insert_size($id_sp, $size, $quantity)
{
    global $conn;
    $sql = "INSERT INTO product_sizes (id_sp, size, quantity) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isi", $id_sp, $size, $quantity);
    $run = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $run;
}

// Lấy size của sản phẩm theo ID
public function get_sizes($id_sp)
{
    global $conn;
    $sql = "SELECT * FROM product_sizes WHERE id_sp = ? ORDER BY size";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_sp);
    mysqli_stmt_execute($stmt);
    $run = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $run;
}

// Xóa tất cả size của sản phẩm
public function delete_sizes($id_sp)
{
    global $conn;
    $sql = "DELETE FROM product_sizes WHERE id_sp = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_sp);
    $run = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $run;
}

//----------------------------

}

class user
{
    // Đăng ký tài khoản mới
    public function insert_DKTT($username, $password, $address, $avatar, $gender, $hobby, $email)
    {
        global $conn;
        $sql = "INSERT INTO user (id_user, username, password, type, address, avatar, gender, hobby, email)
                VALUES (NULL, ?, ?, 'Null', ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $password, $address, $avatar, $gender, $hobby, $email);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    // Lấy danh sách tất cả user
    public function select_all()
    {
        global $conn;
        $sql = "SELECT * FROM user";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Lấy thông tin 1 user theo ID
    public function select_user($id_user)
    {
        global $conn;
        $sql = "SELECT * FROM user WHERE id_user = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_user);
        mysqli_stmt_execute($stmt);
        $run = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    // Cập nhật thông tin user
    public function update_contact_id($username, $password, $address, $gender, $hobby, $id_user)
    {
        global $conn;
        $sql = "UPDATE user SET username = ?, password = ?, address = ?, gender = ?, hobby = ? WHERE id_user = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssi", $username, $password, $address, $gender, $hobby, $id_user);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    // Xóa user theo ID
    public function delete($id)
    {
        global $conn;
        $sql = "DELETE FROM user WHERE id_user = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }

    // Đăng nhập user
    public function login($username, $password)
{
    global $conn;
    $sql = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $run = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $run;
}
}


class hoadon {
    // Lấy tất cả hóa đơn kèm thông tin user,sản phẩm
    public function select_all_with_user() {
        global $conn;
        $sql = "SELECT h.id_hoadon, u.username, s.tensp, c.soluong, c.gia, h.trangthai 
                FROM hoadon h 
                JOIN user u ON h.id_user = u.id_user 
                JOIN chitiethoadon c ON h.id_hoadon = c.id_hoadon 
                JOIN sanpham s ON c.id_sp = s.id_sp";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Cập nhật trạng thái hóa đơn
    public function update_trangthai($id_hoadon, $trangthai) {
        global $conn;
        $sql = "UPDATE hoadon SET trangthai = ? WHERE id_hoadon = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $trangthai, $id_hoadon);
        $run = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $run;
    }
}
?>
