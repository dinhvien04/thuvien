<?php
include "../ket_noi.php"; // Đường dẫn cập nhật theo đúng cấu trúc

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ngay_muon = $_POST['ngay_muon'];
    $ngay_tra_du_kien = $_POST['ngay_tra_du_kien'];
    $ma_nguoi_muon = $_POST['ma_nguoi_muon'];
    $ma_sach = $_POST['ma_sach'];

    $sql = "INSERT INTO phieu_muon (ngay_muon, ngay_tra_du_kien, ma_nguoi_muon, ma_sach, trang_thai) 
            VALUES ('$ngay_muon', '$ngay_tra_du_kien', '$ma_nguoi_muon', '$ma_sach', 'Đang mượn')";

    if ($conn->query($sql) === TRUE) {
        // Chuyển về danh sách sau khi tạo xong
        header("Location: danh_sach_phieu_muon.php");
        exit();
    } else {
        echo "<div style='color:red; text-align:center;'>❌ Lỗi: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tạo phiếu mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css"> <!-- Đường dẫn CSS -->
</head>
<body>
    <h2 style="text-align:center;">Tạo phiếu mượn mới</h2>
    <div class="form-center-box">
        <form method="POST" class="form-content">
            <label for="ngay_muon">Ngày mượn:</label>
            <input type="date" name="ngay_muon" required><br>

            <label for="ngay_tra_du_kien">Ngày trả dự kiến:</label>
            <input type="date" name="ngay_tra_du_kien" required><br>

            <label for="ma_nguoi_muon">Chọn người mượn:</label>
            <select name="ma_nguoi_muon" required>
                <?php
                $result = $conn->query("SELECT * FROM nguoi_muon");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['ma_nguoi_muon'] . "'>" . $row['ho_ten'] . "</option>";
                }
                ?>
            </select><br>

            <label for="ma_sach">Chọn sách mượn:</label>
            <select name="ma_sach" required>
                <?php
                $result = $conn->query("SELECT * FROM sach");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['ma_sach'] . "'>" . $row['ten_sach'] . "</option>";
                }
                ?>
            </select><br>

            <button type="submit">Tạo phiếu mượn</button>
        </form>

        <div style="text-align:center; margin-top: 20px;">
            <a class="back-btn" href="danh_sach_phieu_muon.php">← Quay lại danh sách</a>
        </div>
    </div>
</body>
</html>
