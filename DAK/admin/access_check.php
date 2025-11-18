<?php

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        echo "<script>alert('Bạn không có quyền truy cập!'); window.location='login.php';</script>";
        exit();
    }
}
?>