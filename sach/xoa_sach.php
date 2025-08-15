<?php
include "../ket_noi.php";
include "../auth/kiem_tra_dang_nhap.php";

// Kiểm tra có tham số mã sách không
if (isset($_GET['ma_sach'])) {
    $ma_sach = intval($_GET['ma_sach']); // chống SQL injection

    // Truy vấn xóa
    $sql = "DELETE FROM sach WHERE ma_sach = $ma_sach";

    if ($conn->query($sql) === TRUE) {
        $thong_bao = "✅ Sách đã được xóa thành công!";
    } else {
        $thong_bao = "❌ Lỗi: " . $conn->error;
    }
} else {
    $thong_bao = "⚠️ Không tìm thấy mã sách để xóa.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xóa sách</title>
    <link rel="stylesheet" href="../css/giao_dien.css">
</head>
<body>
    <nav>
        <a href="../trang_chu.php">Trang chủ</a>
        <a href="danh_sach_sach.php">Quản lý Sách</a>
        <a href="../nguoi_muon/danh_sach_nguoi_muon.php">Quản lý Người mượn</a>
        <a href="../phieu_muon/danh_sach_phieu_muon.php">Quản lý Phiếu mượn</a>
        <a href="../auth/dang_xuat.php">Đăng xuất</a>
    </nav>

    <div class="wrapper-page">
        <div class="thongbao"><?php echo $thong_bao; ?></div>
        <div style="text-align:center; margin-top: 20px;">
            <a href="danh_sach_sach.php" class="back-btn">Quay lại danh sách sách</a>
        </div>
    </div>
</body>
</html>
