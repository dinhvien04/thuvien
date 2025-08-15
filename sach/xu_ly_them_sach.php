<?php
include "../auth/kiem_tra_dang_nhap.php";
include "../ket_noi.php";

// Lấy dữ liệu từ form
$ten = $_POST['ten_sach'];
$tac_gia = $_POST['tac_gia'];
$nxb = $_POST['nha_xuat_ban'];
$nam = $_POST['nam_xuat_ban'];
$the_loai = $_POST['the_loai'];

// Thư mục lưu ảnh (so với gốc dự án)
$thu_muc = "../images/";
$ten_file = basename($_FILES["anh"]["name"]);
$ten_anh_luu = time() . "_" . $ten_file; // Tránh trùng tên
$duong_dan_anh = $thu_muc . $ten_anh_luu;
$db_path = "images/" . $ten_anh_luu; // Đường dẫn lưu trong CSDL

// Kiểm tra xem có đúng là ảnh không
$kiem_tra = getimagesize($_FILES["anh"]["tmp_name"]);
if ($kiem_tra !== false) {
    // Di chuyển file ảnh vào thư mục images/
    if (move_uploaded_file($_FILES["anh"]["tmp_name"], $duong_dan_anh)) {
        // Chuẩn bị câu lệnh SQL với prepared statement
        $stmt = $conn->prepare("INSERT INTO sach (ten_sach, tac_gia, nha_xuat_ban, nam_xuat_ban, the_loai, anh) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $ten, $tac_gia, $nxb, $nam, $the_loai, $db_path);

        if ($stmt->execute()) {
            header("Location: ../trang_chu.php"); // Điều hướng về trang chủ sau khi thêm thành công
            exit();
        } else {
            echo "❌ Lỗi khi lưu vào CSDL: " . htmlspecialchars($stmt->error);
        }

        $stmt->close();
    } else {
        echo "❌ Lỗi khi tải ảnh lên thư mục máy chủ.";
    }
} else {
    echo "❌ File không phải là ảnh hợp lệ.";
}
?>
