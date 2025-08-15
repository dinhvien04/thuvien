<?php
include "../ket_noi.php"; // ← đúng đường dẫn tới file kết nối
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách phiếu mượn</title>
    <link rel='stylesheet' href='../css/giao_dien.css'> <!-- CSS nằm ở thư mục gốc hoặc css/ -->
</head>
<body>

<?php include "../include/menu.php"; ?> <!-- Chèn thanh menu đúng đường dẫn -->

<h2>Danh sách phiếu mượn</h2>

<!-- Thanh tìm kiếm -->
<div class="form-wrapper">
  <form method="GET" class="form-tim-kiem">
      <input type="text" name="tu_khoa" class="input-tim-kiem" placeholder="Tìm kiếm..."
             value="<?php echo isset($_GET['tu_khoa']) ? htmlspecialchars($_GET['tu_khoa']) : ''; ?>">
      <button type="submit" class="btn-tim">Tìm</button>
  </form>
</div>

<div class="action-bar">
    <a href='them_phieu_muon.php' class='btn'>+ Thêm Phiếu Mượn</a> 
    <a href='tra_sach.php' class='btn'>📘 Trả Sách</a>
</div>

<table class='table'>
    <tr>
        <th>Mã phiếu</th>
        <th>Mã người mượn</th>
        <th>Ngày mượn</th>
        <th>Ngày trả dự kiến</th>
        <th>Ngày trả thực tế</th>
        <th>Trạng thái</th>
        <th>Thao tác</th>
    </tr>

<?php
$tu_khoa = isset($_GET['tu_khoa']) ? trim($_GET['tu_khoa']) : "";

$sql = !empty($tu_khoa)
    ? "SELECT * FROM phieu_muon WHERE ma_phieu LIKE '%$tu_khoa%' OR ma_nguoi_muon LIKE '%$tu_khoa%'"
    : "SELECT * FROM phieu_muon";

$result = $conn->query($sql);
$today = date('Y-m-d');

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trang_thai = $row['trang_thai'];
        $ngay_tra_du_kien = $row['ngay_tra_du_kien'];
        $ngay_tra_thuc_te = $row['ngay_tra_thuc_te'];

        // Cập nhật trạng thái nếu quá hạn
        if ($trang_thai == 'Đang mượn' && empty($ngay_tra_thuc_te) && $ngay_tra_du_kien < $today) {
            $trang_thai = 'Trễ hẹn';
        }

        echo "<tr>
                <td>{$row['ma_phieu']}</td>
                <td>{$row['ma_nguoi_muon']}</td>
                <td>{$row['ngay_muon']}</td>
                <td>{$row['ngay_tra_du_kien']}</td>
                <td>{$row['ngay_tra_thuc_te']}</td>
                <td>{$trang_thai}</td>
                <td>
                    <a href='tinh_trang_phieu_muon.php?ma_phieu={$row['ma_phieu']}' class='btn'>Xem</a> 
                    <a href='sua_phieu_muon.php?ma_phieu={$row['ma_phieu']}' class='btn'>Sửa</a> 
                    <a href='xoa_phieu_muon.php?ma_phieu={$row['ma_phieu']}' class='btn xoa' onclick='return confirm(\"Bạn có chắc chắn muốn xóa phiếu mượn này?\")'>Xóa</a>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='7'>Không có phiếu mượn nào.</td></tr>";
}

$conn->close();
?>

</table>
</body>
</html>
