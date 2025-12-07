-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 30, 2025 lúc 06:42 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `webcattoc`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `fullname`, `email`) VALUES
(1, 'admin', '123', 'Đinh Sỹ Vinh', '2324801030109@student.tdmu.edu.vn'),
(2, 'admin1', '123', 'Lê Võ Thanh Uy', '2324801030075@student.tdmu.edu.vn'),
(3, 'admin', '123', 'Đinh Sỹ Vinh', '2324801030109@student.tdmu.edu.vn'),
(4, 'admin1', '123', 'Lê Võ Thanh Uy', '2324801030075@student.tdmu.edu.vn');

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `baocaodoanhthu`
-- (See below for the actual view)
--
CREATE TABLE `baocaodoanhthu` (
`Ngay` date
,`DoanhThu` decimal(34,2)
,`Loai` varchar(7)
);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `MaChiTiet` int(11) NOT NULL,
  `MaDonHang` int(11) DEFAULT NULL,
  `MaSanPham` int(11) DEFAULT NULL,
  `SoLuong` int(11) DEFAULT NULL,
  `DonGia` decimal(12,2) DEFAULT NULL,
  `ThanhTien` decimal(12,2) GENERATED ALWAYS AS (`SoLuong` * `DonGia`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`MaChiTiet`, `MaDonHang`, `MaSanPham`, `SoLuong`, `DonGia`) VALUES
(1, 1, 25, 2, 135000.00),
(2, 2, 25, 5, 135000.00),
(3, 2, 24, 1, 205000.00),
(4, 2, 23, 1, 145000.00),
(5, 2, 22, 1, 95000.00),
(6, 3, 24, 1, 205000.00),
(7, 4, 25, 1, 135000.00),
(8, 5, 25, 1, 135000.00),
(9, 6, 25, 1, 135000.00),
(10, 7, 25, 1, 135000.00),
(11, 8, 25, 2, 135000.00),
(12, 9, 23, 1, 145000.00),
(13, 10, 25, 1, 135000.00),
(14, 11, 3, 1, 120000.00),
(15, 12, 1, 3, 150000.00),
(16, 13, 25, 1, 135000.00),
(17, 14, 3, 5, 120000.00),
(18, 15, 24, 1, 205000.00),
(19, 16, 25, 1, 135000.00),
(20, 17, 24, 1, 205000.00),
(21, 18, 25, 6, 135000.00),
(22, 19, 25, 1, 135000.00),
(23, 20, 25, 1, 135000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dichvu`
--

CREATE TABLE `dichvu` (
  `MaDichVu` int(11) NOT NULL,
  `TenDichVu` varchar(100) DEFAULT NULL,
  `Slug` varchar(100) DEFAULT NULL,
  `MoTa` varchar(500) DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `Gia` decimal(12,2) DEFAULT NULL,
  `ThoiLuong` int(11) DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT 1,
  `MaLoai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dichvu`
--

INSERT INTO `dichvu` (`MaDichVu`, `TenDichVu`, `Slug`, `MoTa`, `HinhAnh`, `Gia`, `ThoiLuong`, `TrangThai`, `MaLoai`) VALUES
(1, 'Cắt xả tạo kiểu', 'cat-xa', 'Cắt tạo kiểu, xả sạch tóc con, cạo mặt khai sáng ngũ quan.', 'CT1.jpg', 94000.00, 30, 1, 1),
(2, 'Cắt gội Combo 1', 'cat-goi-1', 'Combo cắt kỹ và gội dưỡng sinh thư giãn.', 'CM1.png', 122000.00, 45, 1, 1),
(3, 'Cắt gội Combo 2', 'cat-goi-2', 'Combo cắt kỹ và gội thư giãn cổ vai gáy.', 'CM2.png', 142000.00, 50, 1, 1),
(4, 'Cắt gội Combo 3', 'cat-goi-3', 'Combo cắt kỹ và gội dưỡng sinh chăm sóc da.', 'CM3.png', 162000.00, 55, 1, 1),
(5, 'Uốn Tiêu Chuẩn', 'uon-tieu', 'Định hình tóc phồng đẹp tự nhiên, vào nếp bền đẹp mỗi ngày', 'UonTC.png', 386000.00, 60, 1, 2),
(6, 'Uốn Cao Cấp', 'uon-cao-cap', 'Công nghệ Uốn định hình chuyên nam sử dụng thuốc uốn cao cấp', 'UonCC.png', 478000.00, 75, 1, 2),
(7, 'Nhuộm Phủ bạc Tiêu Chuẩn', 'nhuom-tieu-chuan', 'Dịch vụ thay đổi màu tóc giúp anh tự tin, trẻ trung và phong cách', 'NhuomTC.png', 199000.00, 30, 1, 3),
(8, 'Nhuộm Thời trang Milano', 'nhuom-milano', 'Dịch vụ nhuộm Davines cao cấp, lên màu chuẩn salon quốc tế', 'NhuomTT.png', 332000.00, 45, 1, 3),
(9, 'Dưỡng Keratin', 'duong-keratin', 'Dưỡng phục hồi tinh chất Oliu phục hồi tóc hư tổn, khô xơ', 'Duong1.png', 119000.00, 45, 1, 4),
(10, 'Dưỡng Phục Hồi Robo Nano', 'duong-robo-nano', 'Dịch vụ bổ sung dưỡng chất nuôi dưỡng và bảo vệ tóc chắc khỏe, bền đẹp', 'Duong2.png', 199000.00, 65, 1, 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `MaDonHang` int(11) NOT NULL,
  `MaNguoiDung` int(11) DEFAULT NULL,
  `HoTen` varchar(100) DEFAULT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `NgayDat` datetime DEFAULT current_timestamp(),
  `TongTien` decimal(12,2) DEFAULT NULL,
  `TrangThai` enum('ChoXacNhan','DaThanhToan','DaHuy') DEFAULT 'ChoXacNhan',
  `PhuongThucThanhToan` varchar(50) DEFAULT 'TienMat',
  `DiaChiGiaoHang` varchar(255) DEFAULT NULL,
  `GhiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`MaDonHang`, `MaNguoiDung`, `HoTen`, `SoDienThoai`, `NgayDat`, `TongTien`, `TrangThai`, `PhuongThucThanhToan`, `DiaChiGiaoHang`, `GhiChu`) VALUES
(1, 1, NULL, NULL, '2025-11-18 19:58:27', 297000.00, 'DaHuy', 'COD', '', ''),
(2, 1, NULL, NULL, '2025-11-18 19:59:18', 1232000.00, 'DaHuy', 'COD', '', ''),
(3, 1, NULL, NULL, '2025-11-18 19:59:58', 225500.00, 'DaHuy', 'COD', '', ''),
(4, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 20:39:11', 148500.00, 'DaHuy', 'COD', '65/7 Dĩ an', 'Heloo'),
(5, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 20:52:31', 148500.00, 'DaHuy', 'COD', '65/7 Dĩ an', ''),
(6, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 21:02:08', 148500.00, 'DaHuy', 'MOMO', '65/7 Dĩ an', ''),
(7, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 21:03:54', 148500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(8, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 21:14:01', 297000.00, 'DaThanhToan', 'VNPAY', '65/7 Dĩ an', ''),
(9, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 21:15:23', 159500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(10, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-18 21:24:17', 148500.00, 'DaHuy', 'COD', '65/7 Dĩ an, Binh Dương', '+1111'),
(11, 2, 'Vinh Đinh Sỹ', '0366849454', '2025-11-19 18:56:27', 132000.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(12, 2, 'Vinh Đinh Sỹ', '0366849454', '2025-11-19 19:00:02', 495000.00, 'DaHuy', 'COD', '65/7 Dĩ an', ''),
(13, 2, 'Vinh Đinh Sỹ', '0366849454', '2025-11-19 19:04:46', 148500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(14, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-21 19:49:58', 660000.00, 'DaHuy', 'COD', '65/7 Dĩ an', ''),
(15, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-23 13:08:18', 225500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(16, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-23 16:03:20', 148500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(17, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-23 16:03:36', 225500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(18, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-23 16:22:43', 891000.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(19, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-23 16:35:43', 148500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', ''),
(20, 1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-27 23:30:12', 148500.00, 'DaThanhToan', 'MOMO', '65/7 Dĩ an', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichhen`
--

CREATE TABLE `lichhen` (
  `MaLichHen` int(11) NOT NULL,
  `MaNguoiDung` int(11) DEFAULT NULL,
  `MaNhanVien` int(11) DEFAULT NULL,
  `HoTen` varchar(100) DEFAULT NULL,
  `SoDienThoai` varchar(15) DEFAULT NULL,
  `MaDichVu` int(11) DEFAULT NULL,
  `NgayGioHen` datetime DEFAULT NULL,
  `TrangThai` enum('ChoXacNhan','DaXacNhan','HoanThanh','DaHuy') DEFAULT 'ChoXacNhan',
  `TongTien` decimal(12,2) DEFAULT NULL,
  `GhiChu` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lichhen`
--

INSERT INTO `lichhen` (`MaLichHen`, `MaNguoiDung`, `MaNhanVien`, `HoTen`, `SoDienThoai`, `MaDichVu`, `NgayGioHen`, `TrangThai`, `TongTien`, `GhiChu`) VALUES
(19, 2, 6, 'Đinh Sỹ Vinh', '0366849454', NULL, '2025-11-19 22:09:00', 'DaXacNhan', 355000.00, ''),
(24, 1, 2, 'đinh sỹ vinh', '0366849454', NULL, '2025-11-25 22:14:00', 'DaXacNhan', 119000.00, ''),
(25, 2, 3, 'Đinh Sỹ Vinh', '0366849454', NULL, '2025-11-25 12:55:00', 'DaXacNhan', 261000.00, ''),
(26, 1, 1, 'Đinh Sỹ Vinh', '0366849454', NULL, '2025-11-25 22:45:00', 'DaXacNhan', 460000.00, ''),
(27, 1, NULL, 'đinh sỹ vinh', '0921782602', NULL, '2025-11-25 22:52:00', 'DaHuy', 460000.00, ''),
(28, 1, 1, 'Đinh Sỹ Vinh', '0366849454', NULL, '2025-11-26 09:14:00', 'DaXacNhan', 261000.00, ''),
(29, 1, 1, 'Đinh Sỹ Vinh', '0921782602', NULL, '2025-11-26 20:46:00', 'DaXacNhan', 261000.00, ''),
(30, 1, 1, 'Đinh Sỹ Vinh', '0366849454', NULL, '2025-11-28 20:37:00', 'HoanThanh', 261000.00, ''),
(31, 1, 1, 'đinh sỹ vinh', '0366849454', NULL, '2025-11-29 04:56:00', 'HoanThanh', 460000.00, '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichhen_chitiet`
--

CREATE TABLE `lichhen_chitiet` (
  `MaCT` int(11) NOT NULL,
  `MaLichHen` int(11) NOT NULL,
  `MaDichVu` int(11) NOT NULL,
  `DonGia` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lichhen_chitiet`
--

INSERT INTO `lichhen_chitiet` (`MaCT`, `MaLichHen`, `MaDichVu`, `DonGia`) VALUES
(91, 19, 1, 94000.00),
(92, 19, 9, 119000.00),
(93, 19, 3, 142000.00),
(119, 24, 9, 119000.00),
(120, 25, 9, 119000.00),
(121, 25, 3, 142000.00),
(122, 26, 9, 119000.00),
(123, 26, 3, 142000.00),
(124, 26, 7, 199000.00),
(125, 27, 9, 119000.00),
(126, 27, 3, 142000.00),
(127, 27, 7, 199000.00),
(128, 28, 9, 119000.00),
(129, 28, 3, 142000.00),
(130, 29, 9, 119000.00),
(131, 29, 3, 142000.00),
(132, 30, 9, 119000.00),
(133, 30, 3, 142000.00),
(134, 31, 9, 119000.00),
(135, 31, 3, 142000.00),
(136, 31, 7, 199000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichlamviec`
--

CREATE TABLE `lichlamviec` (
  `MaLichLam` int(11) NOT NULL,
  `MaNhanVien` int(11) NOT NULL,
  `MaLichHen` int(11) DEFAULT NULL,
  `NgayLam` date NOT NULL,
  `CaLam` enum('Sáng','Chiều','Tối') NOT NULL,
  `TrangThai` enum('Đang làm','Nghỉ phép','Vắng mặt') DEFAULT 'Đang làm',
  `GhiChu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lichlamviec`
--

INSERT INTO `lichlamviec` (`MaLichLam`, `MaNhanVien`, `MaLichHen`, `NgayLam`, `CaLam`, `TrangThai`, `GhiChu`) VALUES
(1, 1, 29, '2025-11-26', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #29'),
(2, 2, 29, '2025-11-26', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #29'),
(3, 2, 29, '2025-11-26', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #29'),
(4, 2, 28, '2025-11-26', 'Sáng', 'Đang làm', 'Phân công từ lịch hẹn #28'),
(5, 2, 28, '2025-11-26', 'Sáng', 'Đang làm', 'Phân công từ lịch hẹn #28'),
(6, 1, 26, '2025-11-25', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #26'),
(7, 2, 26, '2025-11-25', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #26'),
(8, 1, 26, '2025-11-25', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #26'),
(9, 1, 29, '2025-11-26', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #29'),
(10, 1, 28, '2025-11-26', 'Sáng', 'Đang làm', 'Phân công từ lịch hẹn #28'),
(11, 2, 24, '2025-11-25', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #24'),
(12, 3, 25, '2025-11-25', 'Chiều', 'Đang làm', 'Phân công từ lịch hẹn #25'),
(13, 6, 19, '2025-11-19', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #19'),
(14, 1, 30, '2025-11-28', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #30'),
(15, 1, 31, '2025-11-29', 'Tối', 'Đang làm', 'Phân công từ lịch hẹn #31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaidichvu`
--

CREATE TABLE `loaidichvu` (
  `MaLoai` int(11) NOT NULL,
  `TenLoai` varchar(100) NOT NULL,
  `MoTa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loaidichvu`
--

INSERT INTO `loaidichvu` (`MaLoai`, `TenLoai`, `MoTa`) VALUES
(1, 'Cắt tóc', 'Các dịch vụ cắt, tỉa, tạo kiểu tóc nam.'),
(2, 'Uốn - Nhuộm - Định hình', 'Dịch vụ uốn, nhuộm, định hình tóc nam.'),
(3, 'Thay đổi màu tóc', 'Nhuộm màu thời trang cho nam giới.'),
(4, 'Dưỡng Tóc', 'Dưỡng phục hồi và bảo vệ tóc chắc khỏe');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `MaNguoiDung` int(11) NOT NULL,
  `TenDangNhap` varchar(50) DEFAULT NULL,
  `MatKhau` varchar(255) DEFAULT NULL,
  `HoTen` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `VaiTro` enum('Admin','NhanVien','KhachHang') DEFAULT NULL,
  `NgayTao` datetime DEFAULT current_timestamp(),
  `TrangThai` enum('HoatDong','BiChan') DEFAULT 'HoatDong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`MaNguoiDung`, `TenDangNhap`, `MatKhau`, `HoTen`, `Email`, `VaiTro`, `NgayTao`, `TrangThai`) VALUES
(1, 'vinh12345', '12345', 'Đinh Sỹ Vinh', 'dinhsyvinh1334@gmail.com', 'KhachHang', '2025-10-24 20:55:36', 'HoatDong'),
(2, 'pubgtv1032005@gmail.com', '1', 'Vinh Đinh Sỹ', 'pubgtv1032005@gmail.com', 'KhachHang', '2025-10-24 23:04:48', 'HoatDong'),
(6, 'vouy1234', '1', 'Lê Võ Thanh Uy', '1@gmail.com', 'KhachHang', '2025-10-29 20:53:49', 'HoatDong'),
(7, 'test', '1', 'Đinh Sỹ Vinh', '11@gmail.com', 'KhachHang', '2025-10-30 19:46:07', 'HoatDong'),
(8, 'admin1', '1', 'Đinh Sỹ Vinh', '111@gmail.com', 'KhachHang', '2025-10-30 21:17:26', 'HoatDong'),
(9, 'test123', '1', 'Vinhhhh', 'ddfsfse@gmail.com', 'KhachHang', '2025-11-17 20:07:58', 'HoatDong'),
(10, 'uy', '123', 'le uy', 'vouy4468@gmail.com', 'KhachHang', '2025-11-23 13:15:07', 'HoatDong'),
(11, 'hieu1', '123', 'Nguyễn Trọng Hiếu', 'tronghieu160618@gmail.com', 'KhachHang', '2025-11-23 14:37:00', 'HoatDong');

--
-- Bẫy `nguoidung`
--
DELIMITER $$
CREATE TRIGGER `trg_after_insert_nguoidung` AFTER INSERT ON `nguoidung` FOR EACH ROW BEGIN
    IF NEW.VaiTro = 'KhachHang' AND NEW.MaNguoiDung IS NOT NULL THEN
        INSERT IGNORE INTO thongtinkhachhang(MaNguoiDung, HoTen, Email, NgayTao)
        VALUES (NEW.MaNguoiDung, NEW.HoTen, NEW.Email, NEW.NgayTao);
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_after_update_nguoidung` AFTER UPDATE ON `nguoidung` FOR EACH ROW BEGIN
    DECLARE cnt INT DEFAULT 0;

    -- Kiểm tra nếu VaiTro mới là KhachHang, còn VaiTro cũ không phải
    IF NEW.VaiTro = 'KhachHang' AND OLD.VaiTro <> 'KhachHang' THEN

        -- Đảm bảo dữ liệu không rỗng trước khi chèn
        IF NEW.MaNguoiDung IS NOT NULL AND NEW.HoTen IS NOT NULL AND NEW.Email IS NOT NULL THEN

            -- Kiểm tra xem khách hàng đã tồn tại trong bảng thongtinkhachhang hay chưa
            SELECT COUNT(*) INTO cnt 
            FROM thongtinkhachhang 
            WHERE MaNguoiDung = NEW.MaNguoiDung;

            -- Nếu chưa có thì thêm mới
            IF cnt = 0 THEN
                INSERT IGNORE INTO thongtinkhachhang (MaNguoiDung, HoTen, Email, NgayTao)
                VALUES (NEW.MaNguoiDung, NEW.HoTen, NEW.Email, NEW.NgayTao);
            END IF;
        END IF;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `MaSanPham` int(11) NOT NULL,
  `TenSanPham` varchar(100) DEFAULT NULL,
  `MoTa` varchar(500) DEFAULT NULL,
  `Gia` decimal(12,2) DEFAULT NULL,
  `SoLuong` int(11) DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `TrangThai` tinyint(1) DEFAULT 1,
  `SanPhamHot` tinyint(1) NOT NULL COMMENT 'Đánh dấu sản phẩm nổi bật',
  `DanhMuc` varchar(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`MaSanPham`, `TenSanPham`, `MoTa`, `Gia`, `SoLuong`, `HinhAnh`, `TrangThai`, `SanPhamHot`, `DanhMuc`) VALUES
(1, 'Sáp vuốt tóc VUA Hold Maximum', 'Sáp vuốt tóc tạo kiểu siêu cứng, hương thơm nam tính.', 150000.00, 27, 'sanpham1.jpg', 1, 1, 'Sáp vuốt tóc'),
(2, 'Dầu gội dưỡng tóc Fresh', 'Dầu gội dưỡng tóc dành cho nam, hương bạc hà mát lạnh.', 180000.00, 25, 'sanpham2.jpg', 1, 1, 'Dưỡng tóc'),
(3, 'Gôm xịt tóc Barber Spray', 'Gôm xịt giữ nếp tóc bền lâu, phù hợp cho mọi kiểu tóc.', 120000.00, 34, 'sanpham3.jpg', 1, 1, 'Xịt tóc'),
(4, 'Tinh dầu dưỡng tóc Cocoon', 'Tinh dầu giúp tóc mềm mượt và phục hồi hư tổn.', 210000.00, 20, 'sanpham4.jpg', 1, 1, 'Dưỡng tóc'),
(5, 'Lược tạo kiểu SUAVecito', 'Lược chuyên dụng giúp tạo kiểu tóc dễ dàng hơn.', 90000.00, 50, 'sanpham5.jpg', 1, 1, 'Lược & phụ kiện'),
(6, 'Dưỡng tóc phục hồi SACHI', 'Kem dưỡng tóc cao cấp phục hồi tóc khô xơ, gãy rụng.', 250000.00, 15, 'sanpham6.jpg', 1, 1, 'Dưỡng tóc'),
(7, 'Sáp vuốt tóc Styling Clay', 'Sáp tạo kiểu dạng clay, giữ nếp mạnh, không bóng.', 170000.00, 35, 'sanpham7.jpg', 1, 0, 'Sáp vuốt tóc'),
(8, 'Dầu xả mềm tóc Men Smooth', 'Dầu xả giúp tóc mềm mại và dễ chải, dành riêng cho nam.', 160000.00, 30, 'sanpham8.jpg', 1, 0, 'Dưỡng tóc'),
(9, 'Gôm xịt giữ nếp UltraFix', 'Gôm xịt tóc siêu cứng, bảo vệ tóc khỏi khô xơ.', 130000.00, 40, 'sanpham9.jpg', 1, 0, 'Xịt tóc'),
(10, 'Serum dưỡng tóc ShineUp', 'Serum nhẹ giúp phục hồi tóc hư tổn và tăng độ bóng.', 195000.00, 25, 'sanpham10.jpg', 1, 0, 'Serum'),
(11, 'Sáp tạo phồng ROUG', 'Sáp tạo độ phồng tự nhiên, phù hợp tóc mỏng.', 155000.00, 28, 'sanpham11.jpg', 1, 0, 'Sáp vuốt tóc'),
(12, 'Dầu gội bạc hà CoolMint', 'Làm sạch da đầu, mang lại cảm giác mát lạnh suốt ngày.', 185000.00, 32, 'sanpham12.jpg', 1, 0, 'Dưỡng tóc'),
(13, 'Xịt dưỡng tóc Heat Protect', 'Bảo vệ tóc trước nhiệt độ cao khi sấy và tạo kiểu.', 200000.00, 18, 'sanpham13.jpg', 1, 0, 'Xịt tóc'),
(14, 'Lược gỗ chống tĩnh điện Vacosi', 'Lược gỗ cao cấp giúp chải tóc suôn mượt, không xơ rối.', 110000.00, 45, 'sanpham14.jpg', 1, 0, 'Lược & phụ kiện'),
(15, 'Kem dưỡng ẩm tóc SmoothCare', 'Dưỡng tóc hằng ngày giúp tóc mềm mại, dễ kiểm soát.', 175000.00, 27, 'sanpham15.jpg', 1, 0, 'Dưỡng tóc'),
(16, 'Dầu gội phục hồi Tsubaki', 'Phục hồi tóc yếu và hư tổn do hóa chất tạo kiểu.', 190000.00, 20, 'sanpham16.jpg', 1, 0, 'Dưỡng tóc'),
(17, 'Sáp tạo kiểu Volcanic Clay', 'Sáp tạo kiểu không bóng, giữ nếp tự nhiên cả ngày.', 160000.00, 33, 'sanpham17.jpg', 1, 0, 'Sáp vuốt tóc'),
(18, 'Gel vuốt tóc X-MEN Super Strong Hold', 'Giữ nếp cực mạnh, phù hợp tóc dày và khó vào nếp.', 140000.00, 37, 'sanpham18.jpg', 1, 0, 'Sáp vuốt tóc'),
(19, 'Tinh dầu dưỡng tóc MOROCCANOIL TREATMENT', 'Chiết xuất argan giúp tóc mềm mượt và chắc khỏe.', 220000.00, 15, 'sanpham19.jpg', 1, 0, 'Dưỡng tóc'),
(20, 'Gôm xịt tạo bóng ShineMist', 'Tạo độ bóng nhẹ và giữ nếp vừa phải cho tóc nam.', 125000.00, 40, 'sanpham20.jpg', 1, 0, 'Xịt tóc'),
(21, 'Sữa dưỡng tóc DailyCare', 'Dưỡng tóc mỗi ngày, chống khô xơ, dễ hấp thụ.', 160000.00, 25, 'sanpham21.jpg', 1, 0, 'Dưỡng tóc'),
(22, 'Lược tạo kiểu Classic Men', 'Lược nhỏ gọn, tiện lợi mang theo bên người.', 95000.00, 59, 'sanpham22.jpg', 1, 0, 'Lược & phụ kiện'),
(23, 'Sáp vuốt tóc Urban Primate Styling Clay', 'Sáp tạo kiểu gốc nước, dễ rửa trôi, bóng nhẹ.', 145000.00, 36, 'sanpham23.jpg', 1, 0, 'Sáp vuốt tóc'),
(24, 'Serum phục hồi tóc Misen Scène Perfect Repair', 'Serum phục hồi tóc yếu, giúp chắc khỏe và suôn mượt.', 205000.00, 18, 'sanpham24.jpg', 1, 0, 'Dưỡng tóc'),
(25, 'Gôm xịt tạo phồng Ginbi', 'Giúp tóc dựng phồng tự nhiên, dễ tạo kiểu layer.', 135000.00, 6, 'sanpham25.jpg', 1, 0, 'Xịt tóc');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thongtinkhachhang`
--

CREATE TABLE `thongtinkhachhang` (
  `MaNguoiDung` int(11) DEFAULT NULL,
  `HoTen` varchar(100) NOT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `NgayCapNhat` datetime DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `GioiTinh` enum('Nam','Nữ','Khác') DEFAULT NULL,
  `NgaySinh` date DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `NgayTao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thongtinkhachhang`
--

INSERT INTO `thongtinkhachhang` (`MaNguoiDung`, `HoTen`, `SoDienThoai`, `NgayCapNhat`, `Email`, `GioiTinh`, `NgaySinh`, `DiaChi`, `NgayTao`) VALUES
(6, 'Lê Võ Thanh Uy', NULL, NULL, '1@gmail.com', NULL, NULL, NULL, '2025-10-29 20:53:49'),
(1, 'Đinh Sỹ Vinh', '0366849454', '2025-11-23 16:24:57', 'dinhsyvinh1334@gmail.com', 'Nữ', '2025-10-09', '65/7 Dĩ an', '2025-10-24 20:55:36'),
(2, 'Vinh Đinh Sỹ', '0366849454', '2025-10-31 14:03:26', 'pubgtv1032005@gmail.com', 'Nam', '2025-10-15', '65/7 Dĩ an', '2025-10-24 23:04:48'),
(7, 'Đinh Sỹ Vinh', NULL, NULL, '11@gmail.com', NULL, NULL, NULL, '2025-10-30 19:46:07'),
(8, 'Đinh Sỹ Vinh', NULL, NULL, '111@gmail.com', NULL, NULL, NULL, '2025-10-30 21:17:26'),
(9, 'Vinhhhh', NULL, NULL, 'ddfsfse@gmail.com', NULL, NULL, NULL, '2025-11-17 20:07:58'),
(10, 'le uy', '0921782602', '2025-11-23 13:20:56', 'vouy4468@gmail.com', 'Nam', '2025-11-07', 'uyt', '2025-11-23 13:15:07'),
(11, 'Nguyễn Trọng Hiếu', NULL, NULL, 'tronghieu160618@gmail.com', NULL, NULL, NULL, '2025-11-23 14:37:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thongtinnhanvien`
--

CREATE TABLE `thongtinnhanvien` (
  `MaNhanVien` int(11) NOT NULL,
  `HoTen` varchar(100) DEFAULT NULL,
  `NgaySinh` date DEFAULT NULL,
  `GioiTinh` enum('Nam','Nữ','Khác') DEFAULT 'Nam',
  `SoDienThoai` varchar(15) DEFAULT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `ChucVu` varchar(100) DEFAULT NULL,
  `Luong` decimal(12,2) DEFAULT NULL,
  `NgayVaoLam` date DEFAULT NULL,
  `TrangThai` enum('DangLam','NghiLam','TamNghi') DEFAULT 'DangLam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thongtinnhanvien`
--

INSERT INTO `thongtinnhanvien` (`MaNhanVien`, `HoTen`, `NgaySinh`, `GioiTinh`, `SoDienThoai`, `MatKhau`, `Email`, `DiaChi`, `ChucVu`, `Luong`, `NgayVaoLam`, `TrangThai`) VALUES
(1, 'Đinh Sỹ Vinh', '1998-07-12', 'Nam', '0901234567', '1', 'dinhsyvinh1032005@gmail.com', '123 Lê Lợi, Q1, TP.HCM', 'NhanVien', 8500000.00, '2023-02-15', 'DangLam'),
(2, 'Lê Võ Thanh Uy', '1999-11-03', 'Nữ', '0912345678', '1', 'vouy@gmail.com', '45 Phan Đình Phùng, Q.Phú Nhuận', 'NhanVien', 9000000.00, '2022-09-20', 'DangLam'),
(3, 'Lê Hoàng Anh', '1997-04-25', 'Nam', '0938765432', '', 'tuanpm@example.com', '67 Nguyễn Văn Cừ, Q5, TP.HCM', 'NhanVien', 7500000.00, '2023-06-01', 'DangLam'),
(6, 'Mai Đình Trung', '2025-11-11', 'Nam', '0921782602', '', 'dinhtrungm@Example.com', '124 Nguyễn Văn Cừ Q.1 Tp.HCM', 'NhanVien', 10000000.00, '2025-11-27', 'DangLam');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tintuc`
--

CREATE TABLE `tintuc` (
  `MaTinTuc` int(11) NOT NULL,
  `TieuDe` varchar(200) DEFAULT NULL,
  `NoiDung` text DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `NgayDang` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tintuc`
--

INSERT INTO `tintuc` (`MaTinTuc`, `TieuDe`, `NoiDung`, `HinhAnh`, `NgayDang`) VALUES
(2, 'Bí quyết chăm sóc tóc khỏe đẹp ngay tại nhà – Chuyên gia bật mí!', '<p>&lt;h2 style=&quot;color:#2a5298;&quot;&gt;🌿 B&iacute; quyết chăm s&oacute;c t&oacute;c khỏe đẹp ngay tại nh&agrave;&lt;/h2&gt;</p>\r\n\r\n<p>&lt;p&gt;T&oacute;c l&agrave; &ldquo;vương miện tự nhi&ecirc;n&rdquo; của mỗi người &ndash; v&igrave; thế, việc chăm s&oacute;c t&oacute;c đ&uacute;ng c&aacute;ch l&agrave; yếu tố cực kỳ quan trọng để giữ vẻ ngo&agrave;i lu&ocirc;n rạng rỡ. Dưới đ&acirc;y l&agrave; những b&iacute; quyết đơn giản gi&uacute;p bạn sở hữu m&aacute;i t&oacute;c mềm mượt, &oacute;ng ả như được chăm s&oacute;c tại salon.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#007bff;&quot;&gt;1️⃣ Gội đầu đ&uacute;ng c&aacute;ch&lt;/h3&gt;</p>\r\n\r\n<p><img alt=\"\" src=\"/WebCatToc/App/admin/public/images/images/goi-dau-1(1).jpg\" style=\"height:600px; width:900px\" /><br />\r\n&lt;ul&gt;<br />\r\n&nbsp; &lt;li&gt;Kh&ocirc;ng n&ecirc;n gội đầu mỗi ng&agrave;y, chỉ n&ecirc;n từ &lt;strong&gt;2&ndash;3 lần/tuần&lt;/strong&gt; để t&oacute;c c&oacute; thời gian phục hồi.&lt;/li&gt;<br />\r\n&nbsp; &lt;li&gt;D&ugrave;ng dầu gội ph&ugrave; hợp với loại t&oacute;c: t&oacute;c dầu, t&oacute;c kh&ocirc; hay t&oacute;c nhuộm.&lt;/li&gt;<br />\r\n&nbsp; &lt;li&gt;Tr&aacute;nh sử dụng nước qu&aacute; n&oacute;ng &ndash; nước ấm nhẹ l&agrave; lựa chọn tốt nhất.&lt;/li&gt;<br />\r\n&lt;/ul&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#007bff;&quot;&gt;2️⃣ Dưỡng t&oacute;c đều đặn&lt;/h3&gt;<br />\r\n&lt;p&gt;Sau khi gội, h&atilde;y d&ugrave;ng &lt;strong&gt;dầu xả&lt;/strong&gt; hoặc &lt;strong&gt;kem ủ t&oacute;c&lt;/strong&gt; để cung cấp độ ẩm cho t&oacute;c. Nếu t&oacute;c bị kh&ocirc; hoặc xơ, bạn n&ecirc;n ủ t&oacute;c 1&ndash;2 lần/tuần với dầu dừa, dầu argan hoặc c&aacute;c sản phẩm c&oacute; chiết xuất tự nhi&ecirc;n.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#007bff;&quot;&gt;3️⃣ Bảo vệ t&oacute;c khỏi nhiệt v&agrave; &aacute;nh nắng&lt;/h3&gt;<br />\r\n&lt;p&gt;Khi sử dụng m&aacute;y sấy, m&aacute;y uốn hay m&aacute;y duỗi, h&atilde;y nhớ d&ugrave;ng &lt;strong&gt;xịt chống nhiệt&lt;/strong&gt; để giảm t&aacute;c hại. Ra ngo&agrave;i nắng, đội n&oacute;n hoặc che chắn để tr&aacute;nh tia UV g&acirc;y kh&ocirc; v&agrave; g&atilde;y t&oacute;c.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#007bff;&quot;&gt;4️⃣ Cắt tỉa định kỳ&lt;/h3&gt;<br />\r\n&lt;p&gt;Một trong những c&aacute;ch đơn giản nhất để giữ m&aacute;i t&oacute;c khỏe mạnh l&agrave; &lt;strong&gt;cắt tỉa đu&ocirc;i t&oacute;c 6&ndash;8 tuần/lần&lt;/strong&gt;. Việc n&agrave;y gi&uacute;p loại bỏ phần t&oacute;c chẻ ngọn v&agrave; k&iacute;ch th&iacute;ch t&oacute;c mọc nhanh hơn.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#007bff;&quot;&gt;5️⃣ Chế độ ăn uống c&acirc;n bằng&lt;/h3&gt;<br />\r\n&lt;p&gt;T&oacute;c cũng cần được nu&ocirc;i dưỡng từ b&ecirc;n trong. H&atilde;y bổ sung thực phẩm gi&agrave;u &lt;strong&gt;protein, vitamin B, sắt v&agrave; kẽm&lt;/strong&gt; như trứng, c&aacute;, rau xanh, hạt &oacute;c ch&oacute; v&agrave; tr&aacute;i c&acirc;y tươi.&lt;/p&gt;</p>\r\n\r\n<p>&lt;blockquote style=&quot;border-left:4px solid #007bff; padding-left:12px; font-style:italic; color:#555;&quot;&gt;<br />\r\n💬 &ldquo;Một m&aacute;i t&oacute;c khỏe đẹp bắt đầu từ những th&oacute;i quen nhỏ mỗi ng&agrave;y.&rdquo;<br />\r\n&lt;/blockquote&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#2a5298;&quot;&gt;🎯 Kết luận&lt;/h3&gt;<br />\r\n&lt;p&gt;Chăm s&oacute;c t&oacute;c kh&ocirc;ng chỉ l&agrave; c&ocirc;ng việc của c&aacute;c salon chuy&ecirc;n nghiệp. Với những bước cơ bản tr&ecirc;n, bạn ho&agrave;n to&agrave;n c&oacute; thể tự chăm s&oacute;c để m&aacute;i t&oacute;c lu&ocirc;n mềm mượt, chắc khỏe v&agrave; tự tin tỏa s&aacute;ng mỗi ng&agrave;y.&lt;/p&gt;</p>\r\n\r\n<p>&lt;p style=&quot;text-align:right; color:#888;&quot;&gt;<br />\r\n&lt;strong&gt;&mdash; VUABarber Blog &mdash;&lt;/strong&gt;<br />\r\n&lt;/p&gt;<br />\r\n&nbsp;</p>\r\n', 'duong_nano_quy_trinh_3.jpg', '2025-11-27 16:08:24'),
(3, 'Những kiểu tóc nam thịnh hành năm 2025', '<p>&lt;h2 style=&quot;color:#0077cc;&quot;&gt;Top 5 kiểu t&oacute;c nam &ldquo;cực chất&rdquo; dẫn đầu xu hướng 2025 💇&zwj;♂️&lt;/h2&gt;<br />\r\n&lt;p&gt;Năm 2025 mang đến nhiều xu hướng t&oacute;c nam độc đ&aacute;o, thể hiện sự nam t&iacute;nh, mạnh mẽ nhưng vẫn tinh tế. Dưới đ&acirc;y l&agrave; 5 kiểu t&oacute;c nổi bật nhất m&agrave; c&aacute;c qu&yacute; &ocirc;ng n&ecirc;n thử &iacute;t nhất một lần!&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;1. Kiểu Undercut cổ điển&lt;/h3&gt;</p>\r\n\r\n<p><img alt=\"\" src=\"/WebCatToc/App/admin/public/images/images/undercut.jpg\" style=\"height:1000px; width:750px\" /><br />\r\n&lt;p&gt;Kh&ocirc;ng bao giờ lỗi mốt, Undercut vẫn l&agrave; &ldquo;&ocirc;ng ho&agrave;ng&rdquo; của l&agrave;ng t&oacute;c nam. Với phần t&oacute;c hai b&ecirc;n được cạo gọn g&agrave;ng v&agrave; phần đỉnh để d&agrave;i tạo kiểu, kiểu t&oacute;c n&agrave;y vừa mạnh mẽ vừa dễ phối đồ. Bạn c&oacute; thể d&ugrave;ng s&aacute;p giữ nếp hoặc pomade để tăng độ b&oacute;ng mượt.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;2. Fade Layer &ndash; phong c&aacute;ch hiện đại&lt;/h3&gt;</p>\r\n\r\n<p><img alt=\"\" src=\"/WebCatToc/App/admin/public/images/images/fade.jpg\" style=\"height:1080px; width:1080px\" /><br />\r\n&lt;p&gt;Fade Layer l&agrave; sự kết hợp ho&agrave;n hảo giữa fade mờ v&agrave; layer tự nhi&ecirc;n. T&oacute;c được tỉa theo tầng gi&uacute;p m&aacute;i t&oacute;c nhẹ, bồng bềnh m&agrave; vẫn giữ n&eacute;t nam t&iacute;nh. Kiểu n&agrave;y ph&ugrave; hợp với khu&ocirc;n mặt tr&ograve;n hoặc vu&ocirc;ng.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;3. Textured Crop &ndash; trẻ trung v&agrave; năng động&lt;/h3&gt;</p>\r\n\r\n<p><img alt=\"\" src=\"/WebCatToc/App/admin/public/images/images/1764251967_1764251662_1764251636_anhcam.jpg\" style=\"height:209px; width:209px\" /><br />\r\n&lt;p&gt;Textured Crop mang phong c&aacute;ch ch&acirc;u &Acirc;u hiện đại. Phần m&aacute;i cắt ngắn, tạo khối tr&ecirc;n đỉnh đầu bằng s&aacute;p kh&ocirc;, rất hợp với anh em y&ecirc;u th&iacute;ch phong c&aacute;ch &ldquo;bad boy&rdquo; nhưng vẫn tinh tế.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;4. Side Part &ndash; qu&yacute; &ocirc;ng lịch l&atilde;m&lt;/h3&gt;</p>\r\n\r\n<p><img alt=\"\" src=\"/WebCatToc/App/admin/public/images/images/nhuom_den_2.jpg\" style=\"height:209px; width:209px\" /><br />\r\n&lt;p&gt;Kiểu t&oacute;c rẽ ng&ocirc;i cổ điển, được vuốt sang một b&ecirc;n mang đến vẻ ngo&agrave;i trưởng th&agrave;nh, lịch sự. Đ&acirc;y l&agrave; lựa chọn h&agrave;ng đầu cho d&acirc;n văn ph&ograve;ng hoặc những dịp quan trọng như phỏng vấn, họp, dự tiệc.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;5. Pompadour &ndash; sang trọng v&agrave; quyến rũ&lt;/h3&gt;<br />\r\n&lt;p&gt;Pompadour l&agrave; kiểu t&oacute;c đỉnh đầu phồng cao, mang hơi hướng retro. Với ch&uacute;t pomade b&oacute;ng, kiểu t&oacute;c n&agrave;y gi&uacute;p bạn tr&ocirc;ng nổi bật v&agrave; thu h&uacute;t trong mọi &aacute;nh nh&igrave;n.&lt;/p&gt;</p>\r\n\r\n<p>&lt;p style=&quot;background:#f0f9ff;padding:10px;border-left:4px solid #0077cc;&quot;&gt;<br />\r\n💡 &lt;strong&gt;Mẹo chăm s&oacute;c:&lt;/strong&gt; D&ugrave; bạn chọn kiểu t&oacute;c n&agrave;o, h&atilde;y dưỡng t&oacute;c định kỳ v&agrave; gội đầu bằng nước m&aacute;t sau khi tạo kiểu để bảo vệ m&aacute;i t&oacute;c khỏi s&aacute;p hoặc gel dư thừa.<br />\r\n&lt;/p&gt;<br />\r\n&nbsp;</p>\r\n', 'comma-perm.jpg', '2025-11-27 16:36:26'),
(4, 'Dưỡng tóc bằng nguyên liệu thiên nhiên', '<p>&lt;h2 style=&quot;color:#0077cc;&quot;&gt;3 c&ocirc;ng thức dưỡng t&oacute;c tự nhi&ecirc;n hiệu quả ngay tại nh&agrave; 🌿&lt;/h2&gt;<br />\r\n&lt;p&gt;Bạn c&oacute; biết rằng những nguy&ecirc;n liệu quen thuộc trong bếp lại c&oacute; thể gi&uacute;p t&oacute;c mềm mượt, chắc khỏe hơn cả mỹ phẩm cao cấp? Nếu bạn đang t&igrave;m giải ph&aacute;p tự nhi&ecirc;n, an to&agrave;n v&agrave; tiết kiệm, h&atilde;y thử ngay 3 c&ocirc;ng thức dưới đ&acirc;y.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;1. Dầu dừa &ndash; &ldquo;thần dược&rdquo; cho m&aacute;i t&oacute;c&lt;/h3&gt;<br />\r\n&lt;p&gt;Dầu dừa chứa nhiều vitamin E v&agrave; axit b&eacute;o gi&uacute;p phục hồi t&oacute;c kh&ocirc; xơ, chẻ ngọn. C&aacute;ch l&agrave;m rất đơn giản: l&agrave;m ấm 2 th&igrave;a dầu dừa, thoa đều l&ecirc;n t&oacute;c v&agrave; da đầu, massage nhẹ nh&agrave;ng 5 ph&uacute;t rồi ủ trong 30 ph&uacute;t trước khi gội sạch. Ki&ecirc;n tr&igrave; 2 lần/tuần, t&oacute;c bạn sẽ b&oacute;ng mượt như vừa hấp dầu tại salon.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;2. Mặt nạ mật ong &ndash; trứng g&agrave;&lt;/h3&gt;<br />\r\n&lt;p&gt;Mật ong gi&uacute;p cấp ẩm, c&ograve;n l&ograve;ng đỏ trứng chứa protein tự nhi&ecirc;n nu&ocirc;i dưỡng t&oacute;c chắc khỏe. Trộn 1 th&igrave;a mật ong + 1 l&ograve;ng đỏ trứng + 1 th&igrave;a dầu oliu. Thoa hỗn hợp l&ecirc;n t&oacute;c, ủ 20 ph&uacute;t rồi xả sạch bằng nước lạnh. Sau v&agrave;i lần, t&oacute;c sẽ mềm v&agrave; su&ocirc;n thẳng tự nhi&ecirc;n.&lt;/p&gt;</p>\r\n\r\n<p>&lt;h3 style=&quot;color:#0077cc;&quot;&gt;3. Gel nha đam &ndash; giảm g&agrave;u, k&iacute;ch mọc t&oacute;c&lt;/h3&gt;<br />\r\n&lt;p&gt;Nha đam kh&ocirc;ng chỉ tốt cho da m&agrave; c&ograve;n l&agrave; &ldquo;cứu tinh&rdquo; cho t&oacute;c yếu. Lấy phần gel trong suốt, xoa l&ecirc;n da đầu, để 20 ph&uacute;t rồi gội sạch. Gel nha đam gi&uacute;p l&agrave;m dịu da đầu, giảm ngứa, giảm g&agrave;u v&agrave; k&iacute;ch th&iacute;ch mọc t&oacute;c mới.&lt;/p&gt;</p>\r\n\r\n<p>&lt;p&gt;🌸 &lt;em&gt;Mẹo nhỏ:&lt;/em&gt; Bạn c&oacute; thể th&ecirc;m v&agrave;i giọt tinh dầu bưởi hoặc hương thảo để tăng hiệu quả mọc t&oacute;c v&agrave; lưu hương dễ chịu cả ng&agrave;y.&lt;/p&gt;<br />\r\n&nbsp;</p>\r\n', 'duong_nano_quy_trinh_2.jpg', '2025-11-27 16:37:08');

-- --------------------------------------------------------

--
-- Cấu trúc cho view `baocaodoanhthu`
--
DROP TABLE IF EXISTS `baocaodoanhthu`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `baocaodoanhthu`  AS SELECT cast(`donhang`.`NgayDat` as date) AS `Ngay`, sum(`donhang`.`TongTien`) AS `DoanhThu`, 'SanPham' AS `Loai` FROM `donhang` WHERE `donhang`.`TrangThai` = 'DaThanhToan' GROUP BY cast(`donhang`.`NgayDat` as date)union all select cast(`lichhen`.`NgayGioHen` as date) AS `DATE(NgayGioHen)`,sum(`lichhen`.`TongTien`) AS `SUM(TongTien)`,'DichVu' AS `Loai` from `lichhen` where `lichhen`.`TrangThai` = 'HoanThanh' group by cast(`lichhen`.`NgayGioHen` as date)  ;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD KEY `fk_ctdh_donhang` (`MaDonHang`),
  ADD KEY `fk_ctdh_sanpham` (`MaSanPham`);

--
-- Chỉ mục cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  ADD PRIMARY KEY (`MaDichVu`),
  ADD KEY `fk_dichvu_loaidv` (`MaLoai`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `fk_donhang_user` (`MaNguoiDung`);

--
-- Chỉ mục cho bảng `lichhen`
--
ALTER TABLE `lichhen`
  ADD PRIMARY KEY (`MaLichHen`),
  ADD KEY `MaNhanVien` (`MaNhanVien`),
  ADD KEY `MaDichVu` (`MaDichVu`),
  ADD KEY `fk_lichhen_user` (`MaNguoiDung`);

--
-- Chỉ mục cho bảng `lichhen_chitiet`
--
ALTER TABLE `lichhen_chitiet`
  ADD PRIMARY KEY (`MaCT`),
  ADD KEY `MaLichHen` (`MaLichHen`),
  ADD KEY `MaDichVu` (`MaDichVu`);

--
-- Chỉ mục cho bảng `lichlamviec`
--
ALTER TABLE `lichlamviec`
  ADD PRIMARY KEY (`MaLichLam`),
  ADD KEY `MaNhanVien` (`MaNhanVien`),
  ADD KEY `fk_lichlamviec_lichhen` (`MaLichHen`);

--
-- Chỉ mục cho bảng `loaidichvu`
--
ALTER TABLE `loaidichvu`
  ADD PRIMARY KEY (`MaLoai`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`MaNguoiDung`),
  ADD UNIQUE KEY `TenDangNhap` (`TenDangNhap`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`MaSanPham`);
ALTER TABLE `sanpham` ADD FULLTEXT KEY `idx_sanpham` (`TenSanPham`,`MoTa`);

--
-- Chỉ mục cho bảng `thongtinkhachhang`
--
ALTER TABLE `thongtinkhachhang`
  ADD UNIQUE KEY `MaNguoiDung` (`MaNguoiDung`);

--
-- Chỉ mục cho bảng `thongtinnhanvien`
--
ALTER TABLE `thongtinnhanvien`
  ADD PRIMARY KEY (`MaNhanVien`);

--
-- Chỉ mục cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  ADD PRIMARY KEY (`MaTinTuc`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `MaChiTiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  MODIFY `MaDichVu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `MaDonHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `lichhen`
--
ALTER TABLE `lichhen`
  MODIFY `MaLichHen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT cho bảng `lichhen_chitiet`
--
ALTER TABLE `lichhen_chitiet`
  MODIFY `MaCT` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT cho bảng `lichlamviec`
--
ALTER TABLE `lichlamviec`
  MODIFY `MaLichLam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `loaidichvu`
--
ALTER TABLE `loaidichvu`
  MODIFY `MaLoai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `MaNguoiDung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `MaSanPham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `thongtinnhanvien`
--
ALTER TABLE `thongtinnhanvien`
  MODIFY `MaNhanVien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  MODIFY `MaTinTuc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `chitietdonhang_ibfk_1` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`),
  ADD CONSTRAINT `chitietdonhang_ibfk_2` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`),
  ADD CONSTRAINT `fk_ctdh_donhang` FOREIGN KEY (`MaDonHang`) REFERENCES `donhang` (`MaDonHang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctdh_sanpham` FOREIGN KEY (`MaSanPham`) REFERENCES `sanpham` (`MaSanPham`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  ADD CONSTRAINT `fk_dichvu_loaidv` FOREIGN KEY (`MaLoai`) REFERENCES `loaidichvu` (`MaLoai`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `fk_donhang_user` FOREIGN KEY (`MaNguoiDung`) REFERENCES `nguoidung` (`MaNguoiDung`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `lichhen`
--
ALTER TABLE `lichhen`
  ADD CONSTRAINT `fk_lichhen_user` FOREIGN KEY (`MaNguoiDung`) REFERENCES `nguoidung` (`MaNguoiDung`) ON DELETE CASCADE,
  ADD CONSTRAINT `lichhen_ibfk_2` FOREIGN KEY (`MaNhanVien`) REFERENCES `thongtinnhanvien` (`MaNhanVien`),
  ADD CONSTRAINT `lichhen_ibfk_3` FOREIGN KEY (`MaDichVu`) REFERENCES `dichvu` (`MaDichVu`);

--
-- Các ràng buộc cho bảng `lichhen_chitiet`
--
ALTER TABLE `lichhen_chitiet`
  ADD CONSTRAINT `lichhen_chitiet_ibfk_1` FOREIGN KEY (`MaLichHen`) REFERENCES `lichhen` (`MaLichHen`) ON DELETE CASCADE,
  ADD CONSTRAINT `lichhen_chitiet_ibfk_2` FOREIGN KEY (`MaDichVu`) REFERENCES `dichvu` (`MaDichVu`);

--
-- Các ràng buộc cho bảng `lichlamviec`
--
ALTER TABLE `lichlamviec`
  ADD CONSTRAINT `fk_lichlamviec_lichhen` FOREIGN KEY (`MaLichHen`) REFERENCES `lichhen` (`MaLichHen`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `lichlamviec_ibfk_1` FOREIGN KEY (`MaNhanVien`) REFERENCES `thongtinnhanvien` (`MaNhanVien`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `thongtinkhachhang`
--
ALTER TABLE `thongtinkhachhang`
  ADD CONSTRAINT `fk_ttkh_user` FOREIGN KEY (`MaNguoiDung`) REFERENCES `nguoidung` (`MaNguoiDung`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
