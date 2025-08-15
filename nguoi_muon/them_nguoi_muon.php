<?php
include "../ket_noi.php";
include "../include/menu.php";

$thong_bao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ho_ten = trim($_POST['ho_ten']);
    $ma_nguoi_muon = trim($_POST['ma_nguoi_muon']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);

    // Kiểm tra mã người mượn đã tồn tại chưa
    $stmt_check = $conn->prepare("SELECT * FROM nguoi_muon WHERE ma_nguoi_muon = ?");
    $stmt_check->bind_param("s", $ma_nguoi_muon);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $thong_bao = "❌ Mã người mượn đã tồn tại. Vui lòng nhập mã khác!";
    } else {
        $stmt = $conn->prepare("INSERT INTO nguoi_muon (ho_ten, ma_nguoi_muon, email, sdt) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $ho_ten, $ma_nguoi_muon, $email, $sdt);

        if ($stmt->execute()) {
            $thong_bao = "✅ Người mượn đã được thêm thành công!";
        } else {
            $thong_bao = "❌ Lỗi khi thêm: " . $stmt->error;
        }
        $stmt->close();
    }
    $stmt_check->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm người mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css">
</head>
<body>

<?php if (!empty($thong_bao)): ?>
    <div class="thongbao"><?php echo $thong_bao; ?></div>
<?php endif; ?>

<div class="wrapper-page">
    <form method="POST">
        <input type="text" name="ho_ten" placeholder="Họ tên" required><br>
        <input type="text" name="ma_nguoi_muon" placeholder="Mã người mượn" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="sdt" placeholder="Số điện thoại" required><br>

        <div class="form-buttons">
            <button type="submit">Thêm người mượn</button>
            <a href="danh_sach_nguoi_muon.php" class="back-btn">← Quay về danh sách</a>
        </div>
    </form>
</div>

</body>
</html>
