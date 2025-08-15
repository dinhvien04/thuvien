<?php
include "../ket_noi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách người mượn</title>
    <link rel='stylesheet' href='../css/giao_dien.css'> <!-- CSS giao diện dùng chung -->
</head>
<body>

<?php include "../include/menu.php"; ?> <!-- Chèn thanh menu chuẩn -->

<h2>Danh sách người mượn</h2>

<!-- Thanh tìm kiếm -->
<div class="form-wrapper">
  <form method="GET" class="form-tim-kiem">
      <input type="text" name="tu_khoa" class="input-tim-kiem" placeholder="Tìm kiếm..."
             value="<?php echo isset($_GET['tu_khoa']) ? htmlspecialchars($_GET['tu_khoa']) : ''; ?>">
      <button type="submit" class="btn-tim">Tìm</button>
  </form>
</div>

<div class="action-bar">
    <a href='them_nguoi_muon.php' class='btn'>+ Thêm Người Mượn</a>
</div>

<table class='table'>
    <tr>
        <th>ID</th>
        <th>Họ tên</th>
        <th>Mã người mượn</th>
        <th>Email</th>
        <th>Số điện thoại</th>
        <th>Thao tác</th>
    </tr>

<?php
// Nếu có từ khóa tìm kiếm, lọc theo điều kiện
if (isset($_GET['tu_khoa']) && $_GET['tu_khoa'] != '') {
    $tu_khoa = $conn->real_escape_string($_GET['tu_khoa']);
    $sql = "SELECT * FROM nguoi_muon 
            WHERE ho_ten LIKE '%$tu_khoa%' 
               OR ma_nguoi_muon LIKE '%$tu_khoa%' 
               OR email LIKE '%$tu_khoa%'";
} else {
    $sql = "SELECT * FROM nguoi_muon";
}

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['ma_nguoi_muon'] . "</td>
                <td>" . $row['ho_ten'] . "</td>
                <td>" . $row['ma_nguoi_muon'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['sdt'] . "</td>
                <td>
                    <a href='tinh_trang_nguoi_muon.php?ma_nguoi_muon=" . $row['ma_nguoi_muon'] . "' class='btn'>Xem</a>  
                    <a href='sua_nguoi_muon.php?ma_nguoi_muon=" . $row['ma_nguoi_muon'] . "' class='btn'>Sửa</a> 
                    <a href='xoa_nguoi_muon.php?ma_nguoi_muon=" . $row['ma_nguoi_muon'] . "' class='btn xoa' onclick='return confirm(\"Bạn có chắc chắn muốn xóa người mượn này?\")'>Xóa</a>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='6'>Không tìm thấy người mượn nào.</td></tr>";
}
$conn->close();
?>

</table>
</body>
</html>
