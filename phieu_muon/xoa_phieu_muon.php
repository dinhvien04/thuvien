<?php
include "../ket_noi.php"; // Cập nhật đường dẫn chính xác

if (isset($_GET['ma_phieu'])) {
    $ma_phieu = $_GET['ma_phieu'];

    // Sử dụng prepared statement để tránh SQL Injection
    $stmt = $conn->prepare("DELETE FROM phieu_muon WHERE ma_phieu = ?");
    $stmt->bind_param("i", $ma_phieu); // "i" là kiểu số nguyên

    if ($stmt->execute()) {
        // Chuyển hướng về danh sách sau khi xóa thành công
        header("Location: danh_sach_phieu_muon.php");
        exit();
    } else {
        echo "❌ Lỗi khi xóa phiếu mượn: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
} else {
    echo "⚠️ Không tìm thấy mã phiếu mượn để xóa.";
}

$conn->close();
?>
