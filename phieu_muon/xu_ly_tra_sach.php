<?php
include "../ket_noi.php"; // Đường dẫn cập nhật theo đúng cấu trúc

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ma_phieu = $_POST['ma_phieu'] ?? '';

    if (empty($ma_phieu)) {
        echo "<script>alert('⚠️ Vui lòng chọn phiếu mượn.'); window.history.back();</script>";
        exit;
    }

    $ngay_tra_thuc_te = date('Y-m-d');

    // Sử dụng prepared statement để tránh SQL injection
    $stmt = $conn->prepare("UPDATE phieu_muon SET trang_thai = 'Đã trả', ngay_tra_thuc_te = ? WHERE ma_phieu = ?");
    $stmt->bind_param("si", $ngay_tra_thuc_te, $ma_phieu);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Trả sách thành công!'); window.location.href = 'danh_sach_phieu_muon.php';</script>";
    } else {
        echo "<script>alert('❌ Lỗi khi cập nhật: " . htmlspecialchars($stmt->error) . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
