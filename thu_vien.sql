-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th6 25, 2025 lúc 06:10 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `thu_vien`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_phieu_muon`
--

CREATE TABLE `chi_tiet_phieu_muon` (
  `ma_chi_tiet` int(11) NOT NULL,
  `ma_phieu` int(11) DEFAULT NULL,
  `ma_sach` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_muon`
--

CREATE TABLE `nguoi_muon` (
  `ma_nguoi_muon` int(11) NOT NULL,
  `ho_ten` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_muon`
--

INSERT INTO `nguoi_muon` (`ma_nguoi_muon`, `ho_ten`, `email`, `sdt`) VALUES
(3, 'Tuyết', 'rikissschannel@gmail.com', '12332'),
(5, 'Khang', 'banh.bao9681@gmail.com', '12332'),
(86, 'Phúc', 'rikissschannel@gmail.com', '13254346457');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_muon`
--

CREATE TABLE `phieu_muon` (
  `ma_phieu` int(11) NOT NULL,
  `ma_nguoi_muon` int(11) DEFAULT NULL,
  `ngay_muon` date DEFAULT NULL,
  `ngay_tra_du_kien` date DEFAULT NULL,
  `ngay_tra_thuc_te` date DEFAULT NULL,
  `trang_thai` varchar(50) DEFAULT 'Dang muon',
  `ma_sach` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_muon`
--

INSERT INTO `phieu_muon` (`ma_phieu`, `ma_nguoi_muon`, `ngay_muon`, `ngay_tra_du_kien`, `ngay_tra_thuc_te`, `trang_thai`, `ma_sach`) VALUES
(11, 5, '2023-04-03', '2015-03-04', '2025-06-25', 'Đã trả', 12),
(13, 5, '2025-03-23', '2025-06-24', NULL, 'Đang mượn', 14),
(14, 86, '2025-04-05', '2025-04-07', NULL, 'Đang mượn', 12);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quan_tri_vien`
--

CREATE TABLE `quan_tri_vien` (
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `quan_tri_vien`
--

INSERT INTO `quan_tri_vien` (`ten_dang_nhap`, `mat_khau`) VALUES
('admin', '123456');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sach`
--

CREATE TABLE `sach` (
  `ma_sach` int(11) NOT NULL,
  `ten_sach` varchar(255) NOT NULL,
  `tac_gia` varchar(255) DEFAULT NULL,
  `nha_xuat_ban` varchar(255) DEFAULT NULL,
  `nam_xuat_ban` int(11) DEFAULT NULL,
  `the_loai` varchar(255) DEFAULT NULL,
  `anh` varchar(255) DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sach`
--

INSERT INTO `sach` (`ma_sach`, `ten_sach`, `tac_gia`, `nha_xuat_ban`, `nam_xuat_ban`, `the_loai`, `anh`, `hinh_anh`) VALUES
(12, 'Doraemon', ' Fujiko F. Fujio', 'Nhật', 1980, 'Hoạt hình', 'download.jpg', NULL),
(13, 'Dịch Vụ Giao Hàng Của Phù Thủy Kiki', 'Kadono Eiko', 'Nhật', 1985, 'Hoạt hình', 'meo-den-anime-1024x576.jpg', NULL),
(16, 'Shin', 'Usui Yoshito', 'Nhật', 1990, 'Hoạt hình', 'shin.jpg', NULL),
(19, ' The Borrowers', 'Mary Norton', 'Anh', 1952, 'Phiêu lưu - Hành động', 'Arriettyy.png', NULL),
(20, 'Harry Potter và hội phượng hoàng ', 'J. K. Rowling', 'Anh', 2003, 'Kỳ ảo', 'S2c83da481c4744a4863c78e8bafac949p.jpg', NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chi_tiet_phieu_muon`
--
ALTER TABLE `chi_tiet_phieu_muon`
  ADD PRIMARY KEY (`ma_chi_tiet`),
  ADD KEY `ma_phieu` (`ma_phieu`),
  ADD KEY `ma_sach` (`ma_sach`);

--
-- Chỉ mục cho bảng `nguoi_muon`
--
ALTER TABLE `nguoi_muon`
  ADD PRIMARY KEY (`ma_nguoi_muon`);

--
-- Chỉ mục cho bảng `phieu_muon`
--
ALTER TABLE `phieu_muon`
  ADD PRIMARY KEY (`ma_phieu`),
  ADD KEY `phieu_muon_ibfk_1` (`ma_nguoi_muon`);

--
-- Chỉ mục cho bảng `quan_tri_vien`
--
ALTER TABLE `quan_tri_vien`
  ADD PRIMARY KEY (`ten_dang_nhap`);

--
-- Chỉ mục cho bảng `sach`
--
ALTER TABLE `sach`
  ADD PRIMARY KEY (`ma_sach`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chi_tiet_phieu_muon`
--
ALTER TABLE `chi_tiet_phieu_muon`
  MODIFY `ma_chi_tiet` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nguoi_muon`
--
ALTER TABLE `nguoi_muon`
  MODIFY `ma_nguoi_muon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT cho bảng `phieu_muon`
--
ALTER TABLE `phieu_muon`
  MODIFY `ma_phieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `sach`
--
ALTER TABLE `sach`
  MODIFY `ma_sach` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chi_tiet_phieu_muon`
--
ALTER TABLE `chi_tiet_phieu_muon`
  ADD CONSTRAINT `chi_tiet_phieu_muon_ibfk_1` FOREIGN KEY (`ma_phieu`) REFERENCES `phieu_muon` (`ma_phieu`),
  ADD CONSTRAINT `chi_tiet_phieu_muon_ibfk_2` FOREIGN KEY (`ma_sach`) REFERENCES `sach` (`ma_sach`);

--
-- Các ràng buộc cho bảng `phieu_muon`
--
ALTER TABLE `phieu_muon`
  ADD CONSTRAINT `phieu_muon_ibfk_1` FOREIGN KEY (`ma_nguoi_muon`) REFERENCES `nguoi_muon` (`ma_nguoi_muon`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
