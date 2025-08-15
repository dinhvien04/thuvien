<?php
include "../ket_noi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
    <link rel='stylesheet' href='../css/giao_dien.css'> 
</head>
<body>

<?php include "../include/menu.php"; ?> <!-- Chèn menu đúng đường dẫn -->

<h2>Danh sách Sách</h2>
<div class="action-bar">
    <a href='them_sach.php' class='btn'>+ Thêm Sách Mới</a>
</div>

<table class='table'>
    <tr>
        <th>ID</th>
        <th>Tên sách</th>
        <th>Tác giả</th>
        <th>Nhà xuất bản</th>
        <th>Năm xuất bản</th>
        <th>Thể loại</th>
        <th>Thao tác</th>
    </tr>

<?php
$sql = "SELECT * FROM sach";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['ma_sach']) . "</td>
                <td>" . htmlspecialchars($row['ten_sach']) . "</td>
                <td>" . htmlspecialchars($row['tac_gia']) . "</td>
                <td>" . htmlspecialchars($row['nha_xuat_ban']) . "</td>
                <td>" . htmlspecialchars($row['nam_xuat_ban']) . "</td>
                <td>" . htmlspecialchars($row['the_loai']) . "</td>
                <td>
                    <a href='sua_sach.php?ma_sach=" . urlencode($row['ma_sach']) . "' class='btn'>Sửa</a> 
                    <a href='xoa_sach.php?ma_sach=" . urlencode($row['ma_sach']) . "' class='btn xoa' onclick='return confirm(\"Bạn có chắc chắn muốn xóa sách này?\")'>Xóa</a>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='7'>Không có sách nào.</td></tr>";
}
$conn->close();
?>

</table>
</body>
</html>
