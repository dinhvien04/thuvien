<?php
include "../ket_noi.php"; // Cập nhật đúng đường dẫn

if (isset($_GET['ma_phieu'])) {
    $ma_phieu = $_GET['ma_phieu'];

    $sql = "SELECT * FROM phieu_muon WHERE ma_phieu = '$ma_phieu'";
    $result = $conn->query($sql);
    $phieu_muon = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $ngay_muon = $_POST['ngay_muon'];
        $ngay_tra_du_kien = $_POST['ngay_tra_du_kien'];
        $ma_nguoi_muon = $_POST['ma_nguoi_muon'];
        $ma_sach = $_POST['ma_sach'];

        $sql_update = "UPDATE phieu_muon SET 
            ngay_muon = '$ngay_muon', 
            ngay_tra_du_kien = '$ngay_tra_du_kien', 
            ma_nguoi_muon = '$ma_nguoi_muon', 
            ma_sach = '$ma_sach' 
            WHERE ma_phieu = '$ma_phieu'";

        if ($conn->query($sql_update) === TRUE) {
            header("Location: danh_sach_phieu_muon.php");
            exit();
        } else {
            echo "<div class='thongbao' style='color:red;'>❌ Lỗi: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sửa Phiếu Mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css"> <!-- Cập nhật nếu file CSS nằm ngoài -->
</head>
<body>
<div class="form-center-box">
    <div class="form-content">
        <h2 class="tieu-de-sua">Sửa Phiếu Mượn</h2>
        <form method="POST">
            <label for="ngay_muon">Ngày mượn:</label>
            <input type="date" name="ngay_muon" value="<?php echo $phieu_muon['ngay_muon']; ?>" required>

            <label for="ngay_tra_du_kien">Ngày trả dự kiến:</label>
            <input type="date" name="ngay_tra_du_kien" value="<?php echo $phieu_muon['ngay_tra_du_kien']; ?>" required>

            <label for="ma_nguoi_muon">Người mượn:</label>
            <select name="ma_nguoi_muon" required>
                <?php
                $result = $conn->query("SELECT * FROM nguoi_muon");
                while ($row = $result->fetch_assoc()) {
                    $selected = ($phieu_muon['ma_nguoi_muon'] == $row['ma_nguoi_muon']) ? "selected" : "";
                    echo "<option value='{$row['ma_nguoi_muon']}' $selected>{$row['ho_ten']}</option>";
                }
                ?>
            </select>

            <label for="ma_sach">Sách:</label>
            <select name="ma_sach" required>
                <?php
                $result = $conn->query("SELECT * FROM sach");
                while ($row = $result->fetch_assoc()) {
                    $selected = ($phieu_muon['ma_sach'] == $row['ma_sach']) ? "selected" : "";
                    echo "<option value='{$row['ma_sach']}' $selected>{$row['ten_sach']}</option>";
                }
                ?>
            </select>

            <button type="submit">Cập nhật Phiếu Mượn</button>
        </form>

        <div style="text-align:center; margin-top: 20px;">
            <a class="back-btn" href="danh_sach_phieu_muon.php">Quay lại danh sách phiếu mượn</a>
        </div>
    </div>
</div>
</body>
</html>
