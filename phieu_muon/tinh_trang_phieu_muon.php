<?php
include "../ket_noi.php"; // Cập nhật đúng đường dẫn

$ma_phieu = $_GET['ma_phieu'];
$sql = "SELECT * FROM phieu_muon WHERE ma_phieu='$ma_phieu'";
$result = $conn->query($sql);
$phieu_muon = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tình trạng phiếu mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css"> <!-- Cập nhật đường dẫn CSS -->
</head>
<body>

    <!-- Tiêu đề căn giữa -->
    <h2 class="tieu-de-sua">Tình trạng phiếu mượn</h2>

    <!-- Hiển thị trạng thái -->
    <h3 style="text-align: center; color: #1e3a8a;">Trạng thái: <?php echo $phieu_muon['trang_thai']; ?></h3>

    <!-- Nội dung chi tiết -->
    <div style="max-width: 600px; margin: auto;">
        <p><strong>Mã phiếu mượn:</strong> <?php echo $phieu_muon['ma_phieu']; ?></p>
        <p><strong>Ngày mượn:</strong> <?php echo $phieu_muon['ngay_muon']; ?></p>
        <p><strong>Ngày trả dự kiến:</strong> <?php echo $phieu_muon['ngay_tra_du_kien']; ?></p>
        <p><strong>Ngày trả thực tế:</strong> <?php echo $phieu_muon['ngay_tra_thuc_te']; ?></p>
    </div>

    <!-- Nút quay lại -->
    <div style="text-align:center; margin-top: 20px;">
        <a href="danh_sach_phieu_muon.php" class="btn">← Quay lại</a>
    </div>

</body>
</html>
