-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261224.a7cd2a8d25
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 25, 2026 at 02:58 PM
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
-- Table structure for table `logbook_obs_header`
--
CREATE TABLE `logbook_obs_header` (
  `id` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `shift` enum('PAGI','SIANG','MALAM') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nota_dinas` text COLLATE utf8mb4_unicode_ci,
  `status` enum('DRAFT','SELESAI','TERVERIFIKASI') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `petugas_id` int UNSIGNED DEFAULT NULL,
  `verifikator_id` int UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logbook_obs_header`
--

INSERT INTO `logbook_obs_header` (`id`, `tanggal`, `shift`, `nota_dinas`, `status`, `petugas_id`, `verifikator_id`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, '2026-12-25', 'PAGI', NULL, 'TERVERIFIKASI', 1, 1, '2026-12-25 09:45:48', '2026-12-25 08:01:49', '2026-12-25 09:45:48'),
(2, '2026-12-25', 'SIANG', NULL, 'TERVERIFIKASI', 2, 1, '2026-12-25 09:11:09', '2026-12-25 08:03:49', '2026-12-25 09:11:09'),
(8, '2026-12-26', 'SIANG', NULL, 'DRAFT', 2, 2, NULL, '2026-12-25 09:11:57', '2026-12-25 09:11:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logbook_obs_header`
--
ALTER TABLE `logbook_obs_header`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_tanggal_shift` (`tanggal`,`shift`),
  ADD KEY `fk_header_petugas` (`petugas_id`),
  ADD KEY `fk_header_verifikator` (`verifikator_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logbook_obs_header`
--
ALTER TABLE `logbook_obs_header`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logbook_obs_header`
--
ALTER TABLE `logbook_obs_header`
  ADD CONSTRAINT `fk_header_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_header_verifikator` FOREIGN KEY (`verifikator_id`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
