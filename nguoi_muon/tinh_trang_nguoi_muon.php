<?php
include "../ket_noi.php";
include "../include/menu.php";

$nguoi = null;
$phieu_result = null;

if (isset($_GET['ma_nguoi_muon'])) {
    $ma = $conn->real_escape_string($_GET['ma_nguoi_muon']);

    // Lấy thông tin người mượn
    $nguoi_sql = "SELECT * FROM nguoi_muon WHERE ma_nguoi_muon = '$ma'";
    $nguoi_result = $conn->query($nguoi_sql);
    if ($nguoi_result && $nguoi_result->num_rows > 0) {
        $nguoi = $nguoi_result->fetch_assoc();

        // Lấy danh sách phiếu mượn
        $phieu_sql = "SELECT * FROM phieu_muon WHERE ma_nguoi_muon = '$ma'";
        $phieu_result = $conn->query($phieu_sql);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tình trạng người mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css">
</head>
<body>

<h2 style="text-align:center;">Tình trạng người mượn</h2>

<?php if ($nguoi): ?>
    <div style="max-width: 600px; margin: auto;">
        <p><strong>Họ tên:</strong> <?= htmlspecialchars($nguoi['ho_ten']) ?></p>
        <p><strong>Mã người mượn:</strong> <?= htmlspecialchars($nguoi['ma_nguoi_muon']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($nguoi['email']) ?></p>
        <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($nguoi['sdt']) ?></p>
    </div>

    <h3 style="text-align:center; margin-top: 30px;">Danh sách phiếu mượn</h3>
    <table class="table">
        <tr>
            <th>Mã phiếu</th>
            <th>Ngày mượn</th>
            <th>Ngày trả dự kiến</th>
            <th>Ngày trả thực tế</th>
            <th>Trạng thái</th>
        </tr>
        <?php if ($phieu_result && $phieu_result->num_rows > 0): ?>
            <?php while ($row = $phieu_result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['ma_phieu']) ?></td>
                    <td><?= htmlspecialchars($row['ngay_muon']) ?></td>
                    <td><?= htmlspecialchars($row['ngay_tra_du_kien']) ?></td>
                    <td><?= htmlspecialchars($row['ngay_tra_thuc_te']) ?></td>
                    <td><?= htmlspecialchars($row['trang_thai']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">Không có phiếu mượn nào.</td></tr>
        <?php endif; ?>
    </table>

    <div style="text-align:center; margin-top:20px;">
        <a href="danh_sach_nguoi_muon.php" class="btn">← Quay lại danh sách</a>
    </div>

<?php else: ?>
    <p style="text-align:center; color:red;">❌ Không tìm thấy người mượn.</p>
<?php endif; ?>

</body>
</html>
