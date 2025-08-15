<?php include "../ket_noi.php"; ?> <!-- Đường dẫn chuẩn -->

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Trả sách</title>
    <link rel="stylesheet" href="../css/giao_dien.css"> <!-- Cập nhật đúng đường dẫn CSS -->
</head>
<body>
<div class="tra-container">
    <h3>Chọn phiếu mượn cần trả sách</h3>
    <form method="post" action="">
        <select name="ma_phieu" required>
            <option value="">-- Chọn phiếu mượn --</option>
            <?php
            $sql = "SELECT ma_phieu, ma_nguoi_muon, ngay_muon FROM phieu_muon 
                    WHERE trang_thai = 'Đang mượn' OR trang_thai = 'Chưa trả'";
            $result = $conn->query($sql);

            if (!$result) {
                echo "<option disabled>Lỗi truy vấn: " . htmlspecialchars($conn->error) . "</option>";
            } elseif ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $ma_phieu = htmlspecialchars($row['ma_phieu']);
                    $ma_nguoi_muon = htmlspecialchars($row['ma_nguoi_muon']);
                    $ngay_muon = htmlspecialchars($row['ngay_muon']);
                    echo "<option value='$ma_phieu'>Phiếu #$ma_phieu - Người mượn: $ma_nguoi_muon - Ngày mượn: $ngay_muon</option>";
                }
            } else {
                echo "<option disabled>Không có phiếu mượn cần trả</option>";
            }
            ?>
        </select>
        <input type="submit" name="tra_sach" value="Trả sách">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tra_sach'])) {
        $ma_phieu = $_POST['ma_phieu'] ?? '';

        if (empty($ma_phieu)) {
            echo '<p class="message error">Vui lòng chọn phiếu mượn để trả sách.</p>';
        } else {
            $stmt_check = $conn->prepare("SELECT trang_thai FROM phieu_muon WHERE ma_phieu = ?");
            $stmt_check->bind_param("i", $ma_phieu);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows === 0) {
                echo '<p class="message error">Phiếu mượn không tồn tại.</p>';
            } else {
                $row = $result_check->fetch_assoc();
                if ($row['trang_thai'] === 'Đã trả') {
                    echo '<p class="message error">Phiếu mượn này đã được trả sách rồi.</p>';
                } else {
                    $ngay_tra_thuc_te = date('Y-m-d');
                    $stmt_update = $conn->prepare("UPDATE phieu_muon 
                        SET trang_thai = 'Đã trả', ngay_tra_thuc_te = ? 
                        WHERE ma_phieu = ?");
                    $stmt_update->bind_param("si", $ngay_tra_thuc_te, $ma_phieu);

                    if ($stmt_update->execute()) {
                        echo '<p class="message success">✅ Trả sách thành công!</p>';
                    } else {
                        echo '<p class="message error">❌ Lỗi khi cập nhật: ' . htmlspecialchars($stmt_update->error) . '</p>';
                    }
                    $stmt_update->close();
                }
            }
            $stmt_check->close();
        }
    }
    ?>

    <!-- Nút quay lại danh sách -->
    <div style="margin-top: 20px;">
        <a class="back-btn" href="danh_sach_phieu_muon.php">Quay lại danh sách phiếu mượn</a>
    </div>
</div>
</body>
</html>
