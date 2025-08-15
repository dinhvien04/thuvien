<?php
include "../ket_noi.php";

// Xử lý khi nhấn nút "Cập nhật sách"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ma_sach = $_POST['ma_sach'];
    $ten_sach = $_POST['ten_sach'];
    $tac_gia = $_POST['tac_gia'];
    $nha_xuat_ban = $_POST['nha_xuat_ban'];
    $nam_xuat_ban = $_POST['nam_xuat_ban'];
    $the_loai = $_POST['the_loai'];

    $sql = "UPDATE sach SET 
            ten_sach=?, 
            tac_gia=?, 
            nha_xuat_ban=?, 
            nam_xuat_ban=?, 
            the_loai=? 
            WHERE ma_sach=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $ten_sach, $tac_gia, $nha_xuat_ban, $nam_xuat_ban, $the_loai, $ma_sach);

    if ($stmt->execute()) {
        echo "<div class='thongbao'>✅ Sách đã được cập nhật!</div>";
    } else {
        echo "<div class='thongbao' style='color:red;'>❌ Lỗi: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// Lấy thông tin sách để hiển thị
$ma_sach = $_GET['ma_sach'];
$sql = "SELECT * FROM sach WHERE ma_sach=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ma_sach);
$stmt->execute();
$result = $stmt->get_result();
$sach = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sách</title>
    <link rel="stylesheet" href="../css/giao_dien.css">
</head>
<body>
    <div class="wrapper-page">
        <div class="form-center-box">
            <div class="form-content">
                <h2 class="tieu-de-sua">Sửa thông tin sách</h2>
                <form method="POST">
                    <input type="hidden" name="ma_sach" value="<?php echo htmlspecialchars($sach['ma_sach']); ?>">
                    <input type="text" name="ten_sach" value="<?php echo htmlspecialchars($sach['ten_sach']); ?>" required>
                    <input type="text" name="tac_gia" value="<?php echo htmlspecialchars($sach['tac_gia']); ?>" required>
                    <input type="text" name="nha_xuat_ban" value="<?php echo htmlspecialchars($sach['nha_xuat_ban']); ?>" required>
                    <input type="number" name="nam_xuat_ban" value="<?php echo htmlspecialchars($sach['nam_xuat_ban']); ?>" required>
                    <input type="text" name="the_loai" value="<?php echo htmlspecialchars($sach['the_loai']); ?>" required>
                    <button type="submit">Cập nhật sách</button>
                </form>

                <div style="text-align: center; margin-top: 20px;">
                    <a class="back-btn" href="danh_sach_sach.php">Quay lại danh sách sách</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
