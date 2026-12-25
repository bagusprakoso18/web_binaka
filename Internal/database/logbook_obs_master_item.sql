-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261224.a7cd2a8d25
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 25, 2026 at 02:57 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_ops`
--

-- --------------------------------------------------------

--
-- Table structure for table `logbook_obs_master_item`
--
CREATE TABLE `logbook_obs_master_item` (
  `id` int UNSIGNED NOT NULL,
  `shift` enum('PAGI','SIANG','MALAM') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_item` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_input` enum('text','number','select') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `opsi_select` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logbook_obs_master_item`
--

INSERT INTO `logbook_obs_master_item` (`id`, `shift`, `nama_item`, `tipe_input`, `opsi_select`, `urutan`, `is_active`) VALUES
(1, 'PAGI', 'Petugas Dinas Pagi', 'text', NULL, 1, 1),
(3, 'PAGI', 'Sinop AAXX 00 UTC', 'number', NULL, 2, 1),
(4, 'PAGI', 'Sinop AAXX 03 UTC', 'number', NULL, 3, 1),
(5, 'PAGI', 'Kirim Sandi Pibal 00 UTC', 'number', NULL, 4, 1),
(6, 'PAGI', 'Form FDIH 07.00 LT', 'select', 'Terkirim,Belum Terkirim', 5, 1),
(7, 'PAGI', 'Jumlah Metar', 'number', NULL, 6, 1),
(8, 'PAGI', 'Jumlah Speci', 'number', NULL, 7, 1),
(9, 'PAGI', 'Jumlah Met Report', 'number', NULL, 8, 1),
(10, 'PAGI', 'Jumlah Special Report', 'number', NULL, 9, 1),
(11, 'PAGI', 'Kirim WXREV', 'number', NULL, 10, 1),
(12, 'PAGI', 'Kirim Evaluasi Harian', 'number', NULL, 11, 1),
(13, 'PAGI', 'Input BMKGSOFT V2', 'select', 'Sudah Lengkap,Belum Lengkap', 12, 1),
(14, 'PAGI', 'Pengamatan Pibal 06 UTC', 'select', 'Diamati,Tidak Diamati', 13, 1),
(15, 'PAGI', 'Petugas Keamanan', 'text', NULL, 14, 1),
(16, 'SIANG', 'Petugas Dinas Siang', 'text', NULL, 1, 1),
(17, 'SIANG', 'Sinop AAXX 06 UTC', 'number', NULL, 2, 1),
(18, 'SIANG', 'Sinop AAXX 09 UTC', 'number', NULL, 3, 1),
(19, 'SIANG', 'Kirim TAF 11 UTC', 'number', NULL, 4, 1),
(20, 'SIANG', 'Kirim Sandi Pibal 06 UTC', 'number', NULL, 5, 1),
(21, 'SIANG', 'Form FDIH 13.00 LT', 'select', 'Terkirim,Belum Terkirim', 6, 1),
(22, 'SIANG', 'Jumlah Metar', 'number', NULL, 7, 1),
(23, 'SIANG', 'Jumlah Speci', 'number', NULL, 8, 1),
(24, 'SIANG', 'Jumlah Met Report', 'number', NULL, 9, 1),
(25, 'SIANG', 'Jumlah Special Report', 'number', NULL, 10, 1),
(26, 'SIANG', 'Input BMKGSOFT V2', 'select', 'Sudah Lengkap,Belum Lengkap', 11, 1),
(27, 'SIANG', 'Pengamatan Pibal 12 UTC', 'select', 'Diamati,Tidak Diamati', 12, 1),
(28, 'SIANG', 'Petugas Keamanan', 'text', NULL, 13, 1),
(29, 'MALAM', 'Petugas Dinas Malam', 'text', NULL, 1, 1),
(30, 'MALAM', 'Sinop AAXX 12 UTC', 'number', NULL, 2, 1),
(31, 'MALAM', 'Sinop AAXX 15 UTC', 'number', NULL, 3, 1),
(32, 'MALAM', 'Sinop AAXX 18 UTC', 'number', NULL, 4, 1),
(33, 'MALAM', 'Sinop AAXX 21 UTC', 'number', NULL, 5, 1),
(34, 'MALAM', 'Kirim TAF 18 UTC', 'number', NULL, 6, 1),
(35, 'MALAM', 'Kirim TAF 23 UTC', 'number', NULL, 7, 1),
(36, 'MALAM', 'Kirim Sandi Pibal 12 UTC', 'number', NULL, 8, 1),
(37, 'MALAM', 'Form FDIH 18.00 LT', 'select', 'Terkirim,Belum Terkirim', 9, 1),
(38, 'MALAM', 'Check FDIH 07,13,18 LT', 'select', 'Sudah Dicek,Belum Dicek', 10, 1),
(39, 'MALAM', 'Hitung dan Input pias matahari', 'text', NULL, 11, 1),
(40, 'MALAM', 'Jumlah Metar', 'number', NULL, 12, 1),
(41, 'MALAM', 'Jumlah Speci', 'number', NULL, 13, 1),
(42, 'MALAM', 'Jumlah Met Report', 'number', NULL, 14, 1),
(43, 'MALAM', 'Jumlah Special Report', 'number', NULL, 15, 1),
(44, 'MALAM', 'Data WXREV dan Ev. Harian', 'text', NULL, 16, 1),
(45, 'MALAM', 'Input BMKGSOFT V2', 'select', 'Sudah Lengkap,Belum Lengkap', 17, 1),
(46, 'MALAM', 'Pengamatan Pibal 00 UTC', 'select', 'Diamati,Tidak Diamati', 18, 1),
(47, 'MALAM', 'Pasang Pias Matahari', 'select', 'Sudah Dipasang,Belum Dipasang', 19, 1),
(48, 'MALAM', 'Petugas Keamanan', 'text', NULL, 20, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logbook_obs_master_item`
--
ALTER TABLE `logbook_obs_master_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_shift_urutan` (`shift`,`urutan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logbook_obs_master_item`
--
ALTER TABLE `logbook_obs_master_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
