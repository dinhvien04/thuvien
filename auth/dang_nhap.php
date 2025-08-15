<?php
session_start();
$thong_bao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tai_khoan = $_POST['tai_khoan'];
    $mat_khau = $_POST['mat_khau'];

    if ($tai_khoan == "admin" && $mat_khau == "123456") {
        $_SESSION['dang_nhap'] = true;
        header("Location: ../trang_chu.php"); // Điều hướng đúng cấu trúc
        exit();
    } else {
        $thong_bao = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập - Thư viện</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
  <style> body { font-family: 'Roboto', sans-serif; } </style>
</head>
<body class="min-h-screen bg-gradient-to-tr from-green-100 via-blue-100 to-white flex items-center justify-center px-4 py-12">
  <div class="max-w-6xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
    <!-- Hình ảnh bên trái -->
    <div class="hidden md:block relative">
      <img alt="Thư viện" class="object-cover w-full h-full" src="/thu_vien/images/thu_vien.jpg">
      <div class="absolute bottom-6 left-6 bg-indigo-900 bg-opacity-70 rounded-lg p-4 max-w-xs">
        <h3 class="text-white text-xl font-semibold">Chào mừng đến với Thư viện</h3>
      </div>
    </div>

    <!-- Form đăng nhập -->
    <div class="p-10 sm:p-14 flex flex-col justify-center">
      <h2 class="text-4xl font-extrabold text-center text-gray-900 mb-8">Đăng nhập Thư viện</h2>
      <?php if (!empty($thong_bao)): ?>
        <div class="mb-6 text-center text-red-600 font-medium"><?= $thong_bao ?></div>
      <?php endif; ?>
      <form method="POST" class="space-y-7">
        <div>
          <label class="block text-sm font-medium text-gray-700" for="tai_khoan">Tài khoản</label>
          <input type="text" name="tai_khoan" id="tai_khoan" required
            class="block w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-indigo-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700" for="mat_khau">Mật khẩu</label>
          <div class="relative">
            <input type="password" name="mat_khau" id="mat_khau" required
              class="block w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-indigo-500">
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer" onclick="togglePassword()">
              <i class="fas fa-eye text-gray-400" id="eyeIcon"></i>
            </div>
          </div>
        </div>
        <button type="submit"
          class="w-full py-4 px-6 rounded-xl shadow-lg text-white bg-indigo-600 hover:bg-indigo-700 font-semibold transition">
          Đăng nhập
        </button>
      </form>
    </div>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('mat_khau');
      const icon = document.getElementById('eyeIcon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }
  </script>
</body>
</html>
