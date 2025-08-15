<?php
include "../ket_noi.php";
include "../auth/kiem_tra_dang_nhap.php";

$thong_bao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten_sach = $_POST['ten_sach'];
    $tac_gia = $_POST['tac_gia'];
    $nha_xuat_ban = $_POST['nha_xuat_ban'];
    $nam_xuat_ban = $_POST['nam_xuat_ban'];
    $the_loai = $_POST['the_loai'];

    $anh = "";
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $folder_anh = "images/";
        $ten_file = time() . "_" . basename($_FILES["anh"]["name"]);
        $duong_dan_day_du = "../" . $folder_anh . $ten_file; // Đường dẫn server để di chuyển file

        // Kiểm tra và di chuyển file ảnh
        if (move_uploaded_file($_FILES["anh"]["tmp_name"], $duong_dan_day_du)) {
            $anh = $folder_anh . $ten_file; // Lưu đường dẫn tương đối web vào CSDL
        }
    }

    $stmt = $conn->prepare("INSERT INTO sach (ten_sach, tac_gia, nha_xuat_ban, nam_xuat_ban, the_loai, anh) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $ten_sach, $tac_gia, $nha_xuat_ban, $nam_xuat_ban, $the_loai, $anh);

    $thong_bao = $stmt->execute() ? "✅ Sách đã được thêm thành công!" : "❌ Lỗi: " . $stmt->error;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sách mới</title>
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

    <?php if (!empty($thong_bao)): ?>
        <div class="thongbao"><?php echo $thong_bao; ?></div>
    <?php endif; ?>

    <div class="wrapper-page">
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="ten_sach" placeholder="Tên sách" required><br>
            <input type="text" name="tac_gia" placeholder="Tác giả" required><br>
            <input type="text" name="nha_xuat_ban" placeholder="Nhà xuất bản" required><br>
            <input type="number" name="nam_xuat_ban" placeholder="Năm xuất bản" required><br>
            <input type="text" name="the_loai" placeholder="Thể loại" required><br>
            <input type="file" name="anh" accept="image/*" required><br>

            <div class="form-buttons">
                <button type="submit">Thêm sách</button>
                <a href="danh_sach_sach.php" class="back-btn">Quay về danh sách sách</a>
            </div>
        </form>
    </div>
</body>
</html>
