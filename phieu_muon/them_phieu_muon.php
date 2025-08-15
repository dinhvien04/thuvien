<?php
include "../ket_noi.php"; // Đường dẫn cập nhật theo cấu trúc

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ngay_muon = $_POST['ngay_muon'];
    $ngay_tra_du_kien = $_POST['ngay_tra_du_kien'];
    $ma_nguoi_muon = $_POST['ma_nguoi_muon'];
    $ma_sach = $_POST['ma_sach'];

    $sql = "INSERT INTO phieu_muon (ngay_muon, ngay_tra_du_kien, ma_nguoi_muon, ma_sach, trang_thai) 
            VALUES ('$ngay_muon', '$ngay_tra_du_kien', '$ma_nguoi_muon', '$ma_sach', 'Đang mượn')";

    echo $conn->query($sql) ? "Phiếu mượn đã được tạo thành công!" : "Lỗi: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thêm Phiếu Mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css"> <!-- Cập nhật đúng đường dẫn CSS -->
</head>
<body>
    <nav>
        <a href="../trang_chu.php">Trang chủ</a>
        <a href="../sach/danh_sach_sach.php">Quản lý Sách</a>
        <a href="../nguoi_muon/danh_sach_nguoi_muon.php">Quản lý Người mượn</a>
        <a href="danh_sach_phieu_muon.php">Quản lý Phiếu mượn</a>
        <a href="../auth/dang_xuat.php">Đăng xuất</a>
    </nav>

    <div class="wrapper-page">
        <form method="POST">
            <label>Ngày mượn:</label>
            <input type="date" name="ngay_muon" required><br>

            <label>Ngày trả dự kiến:</label>
            <input type="date" name="ngay_tra_du_kien" required><br>

            <label>Người mượn:</label>
            <select name="ma_nguoi_muon" required>
                <?php
                $result = $conn->query("SELECT * FROM nguoi_muon");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['ma_nguoi_muon']}'>{$row['ho_ten']}</option>";
                }
                ?>
            </select><br>

            <label>Sách:</label>
            <select name="ma_sach" required>
                <?php
                $result = $conn->query("SELECT * FROM sach");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['ma_sach']}'>{$row['ten_sach']}</option>";
                }
                ?>
            </select><br>

            <div class="form-buttons">
                <button type="submit">Tạo Phiếu Mượn</button>
                <a href="danh_sach_phieu_muon.php" class="back-btn">Quay về danh sách phiếu mượn</a>
            </div>
        </form>
    </div>
</body>
</html>
