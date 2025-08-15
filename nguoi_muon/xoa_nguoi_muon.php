<?php
include "../ket_noi.php";
if (isset($_GET['ma_nguoi_muon'])) {
    $ma = $_GET['ma_nguoi_muon'];
    $sql = "DELETE FROM nguoi_muon WHERE ma_nguoi_muon='$ma'";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Đã xóa người mượn.";
    } else {
        echo "❌ Lỗi: " . $conn->error;
    }
} else {
    echo "❌ Thiếu mã người mượn.";
}
?>
