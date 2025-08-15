<?php
include "../ket_noi.php";
include "../auth/kiem_tra_dang_nhap.php";

$thong_bao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_ma = $_POST['old_ma_nguoi_muon'];
    $ma_nguoi_muon = trim($_POST['ma_nguoi_muon']);
    $ho_ten = trim($_POST['ho_ten']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);

    // Kiểm tra trùng mã người mượn
    $check_sql = "SELECT * FROM nguoi_muon 
                  WHERE ma_nguoi_muon = '$ma_nguoi_muon' 
                  AND ma_nguoi_muon != '$old_ma'";
    $check_result = $conn->query($check_sql);

    if ($check_result && $check_result->num_rows > 0) {
        $thong_bao = "❌ Mã người mượn đã tồn tại.";
    } else {
        $sql = "UPDATE nguoi_muon SET 
                    ho_ten='$ho_ten', 
                    ma_nguoi_muon='$ma_nguoi_muon', 
                    email='$email', 
                    sdt='$sdt' 
                WHERE ma_nguoi_muon='$old_ma'";

        if ($conn->query($sql) === TRUE) {
            $thong_bao = "✅ Cập nhật thành công!";
        } else {
            $thong_bao = "❌ Lỗi: " . $conn->error;
        }
    }
}

$nguoi_muon = null;
if (isset($_GET['ma_nguoi_muon'])) {
    $ma_nguoi_muon = $_GET['ma_nguoi_muon'];
    $sql = "SELECT * FROM nguoi_muon WHERE ma_nguoi_muon='$ma_nguoi_muon'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $nguoi_muon = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa người mượn</title>
    <link rel="stylesheet" href="../css/giao_dien.css">
</head>
<body>
    <h2 class="tieu-de-sua">Sửa thông tin người mượn</h2>

    <?php if (!empty($thong_bao)): ?>
        <div class="thongbao"><?php echo $thong_bao; ?></div>
    <?php endif; ?>

    <div class="form-center-box">
        <div class="form-content">
            <?php if ($nguoi_muon) { ?>
                <form method="POST">
                    <input type="hidden" name="old_ma_nguoi_muon" value="<?php echo $nguoi_muon['ma_nguoi_muon']; ?>">
                    <input type="text" name="ho_ten" value="<?php echo $nguoi_muon['ho_ten']; ?>" required>
                    <input type="text" name="ma_nguoi_muon" value="<?php echo $nguoi_muon['ma_nguoi_muon']; ?>" required>
                    <input type="email" name="email" value="<?php echo $nguoi_muon['email']; ?>" required>
                    <input type="text" name="sdt" value="<?php echo $nguoi_muon['sdt']; ?>" required>
                    <button type="submit">Cập nhật người mượn</button>
                </form>
                <div style="text-align: center; margin-top: 20px;">
                    <a class="back-btn" href="danh_sach_nguoi_muon.php">Quay lại danh sách người mượn</a>
                </div>
            <?php } else { ?>
                <p class="text-center">❌ Không tìm thấy người mượn.</p>
            <?php } ?>
        </div>
    </div>
</body>
</html>
