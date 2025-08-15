<?php
session_start();
ob_start();
include "auth/kiem_tra_dang_nhap.php";
include "ket_noi.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Trang chủ Thư viện</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <link rel="stylesheet" href="css/giao_dien_trang_chu.css">
  <style>
    img.book-cover {
      width: 100%;
      max-height: 220px;
      object-fit: cover;
      border-radius: 6px;
      margin-bottom: 0.5rem;
    }
  </style>
  <script>
    function hienChiTiet(ten, tac_gia, nxb, nam, the_loai, anh) {
      const detail = document.getElementById("chiTietSach");
      detail.innerHTML = `
        <h3>Thông tin chi tiết sách</h3>
        <img src="${anh}" alt="Ảnh bìa sách ${ten}" class="book-cover">
        <p><strong>Tên sách:</strong> ${ten}</p>
        <p><strong>Tác giả:</strong> ${tac_gia}</p>
        <p><strong>Nhà xuất bản:</strong> ${nxb}</p>
        <p><strong>Năm xuất bản:</strong> ${nam}</p>
        <p><strong>Thể loại:</strong> ${the_loai}</p>
      `;
    }
  </script>
</head>
<body>
  <header>Hệ thống Thư viện</header>

  <nav style="background-color: #4682B4; padding: 10px;">
    <a href="trang_chu.php">Trang chủ</a>
    <a href="sach/danh_sach_sach.php">Quản lý Sách</a>
    <a href="nguoi_muon/danh_sach_nguoi_muon.php">Quản lý Người mượn</a>
    <a href="phieu_muon/danh_sach_phieu_muon.php">Quản lý Phiếu mượn</a>
    <a href="auth/dang_xuat.php">Đăng xuất</a>
  </nav>

  <div class="main-container">
    <div class="left-panel">
      <form method="GET" action="trang_chu.php" class="search-bar">
        <input type="text" name="keyword" placeholder="Tìm sách..."
          value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>" />
        <button type="submit"><i class="fas fa-search"></i> Tìm</button>
      </form>

      <a href="sach/them_sach.php" class="inline-block mb-4 px-4 py-2 rounded bg-green-600 text-white font-semibold hover:bg-green-700 transition">Thêm sách</a>

      <div class="book-grid">
        <?php
        $keyword = "";
        if (isset($_GET['keyword']) && trim($_GET['keyword']) !== "") {
          $keyword = $conn->real_escape_string(trim($_GET['keyword']));
          $sql = "SELECT * FROM sach WHERE 
                    ten_sach LIKE '%$keyword%' OR 
                    tac_gia LIKE '%$keyword%' OR 
                    nha_xuat_ban LIKE '%$keyword%' OR 
                    the_loai LIKE '%$keyword%'
                  ORDER BY ma_sach DESC";
        } else {
          $sql = "SELECT * FROM sach ORDER BY ma_sach DESC LIMIT 30";
        }

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          while ($r = $result->fetch_assoc()) {
            foreach ($r as $k => $v) $r[$k] = htmlspecialchars($v);

            $anh_file = $r['anh'];
            $duong_dan_file = __DIR__ . '/' . $anh_file; // chính xác đường vật lý
            $duong_dan_anh = $anh_file;

            if (!$anh_file || !file_exists($duong_dan_file)) {
              $duong_dan_anh = "https://placehold.co/160x220/png?text=No+Image";
            }

            echo "<div class='book-card' onclick=\"hienChiTiet('{$r['ten_sach']}', '{$r['tac_gia']}', '{$r['nha_xuat_ban']}', '{$r['nam_xuat_ban']}', '{$r['the_loai']}', '{$duong_dan_anh}')\">";
            echo "<img src='{$duong_dan_anh}' alt='Ảnh bìa sách {$r['ten_sach']}' class='book-cover'>";
            echo "<h4 title='{$r['ten_sach']}'>{$r['ten_sach']}</h4></div>";
          }
        } else {
          echo '<p class="text-gray-600 col-span-full text-center mt-8">Không tìm thấy sách phù hợp.</p>';
        }
        ?>
      </div>
    </div>

    <div class="right-panel">
      <div class="book-detail" id="chiTietSach">
        <h3>Thông tin chi tiết sách</h3>
        <p>Nhấn vào một cuốn sách để xem chi tiết...</p>
      </div>
    </div>
  </div>

  <footer>© 2025 Hệ thống Thư viện</footer>
<?php ob_end_flush(); ?>
</body>
</html>
