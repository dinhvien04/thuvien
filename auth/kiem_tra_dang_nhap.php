<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['dang_nhap']) || $_SESSION['dang_nhap'] !== true) {
    header("Location: auth/dang_nhap.php"); // Đường dẫn đúng theo cấu trúc thư mục
    exit();
}
