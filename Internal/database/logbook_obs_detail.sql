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
-- Table structure for table `logbook_obs_detail`
--
CREATE TABLE `logbook_obs_detail` (
  `id` int UNSIGNED NOT NULL,
  `logbook_id` int UNSIGNED NOT NULL,
  `item_id` int UNSIGNED NOT NULL,
  `nilai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_checked` tinyint(1) NOT NULL DEFAULT '0',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logbook_obs_detail`
--

INSERT INTO `logbook_obs_detail` (`id`, `logbook_id`, `item_id`, `nilai`, `is_checked`, `updated_at`) VALUES
(3, 1, 6, 'Terkirim', 1, '2026-12-25 09:08:19'),
(5, 1, 1, 'Bagus Janu Prakoso', 1, '2026-12-25 09:08:19'),
(6, 1, 3, '16', 1, '2026-12-25 09:45:32'),
(7, 1, 4, '16', 1, '2026-12-25 09:45:48'),
(8, 1, 5, '0', 1, '2026-12-25 09:09:11'),
(10, 1, 7, '12', 1, '2026-12-25 09:09:11'),
(11, 1, 8, '0', 1, '2026-12-25 09:09:11'),
(12, 1, 9, '12', 1, '2026-12-25 09:09:11'),
(13, 1, 10, '1', 1, '2026-12-25 09:09:11'),
(14, 1, 11, '1', 1, '2026-12-25 09:09:11'),
(15, 1, 12, '1', 1, '2026-12-25 09:09:11'),
(16, 1, 13, 'Sudah Lengkap', 1, '2026-12-25 09:09:11'),
(17, 1, 14, 'Diamati', 1, '2026-12-25 09:09:11'),
(18, 1, 15, 'gaktau', 1, '2026-12-25 09:09:11'),
(47, 2, 16, 'admin', 1, '2026-12-25 09:10:08'),
(48, 2, 17, '0', 1, '2026-12-25 09:11:09'),
(49, 2, 18, '0', 0, '2026-12-25 09:11:09'),
(50, 2, 19, '0', 1, '2026-12-25 09:11:09'),
(51, 2, 20, '0', 1, '2026-12-25 09:11:09'),
(52, 2, 21, 'Terkirim', 1, '2026-12-25 09:11:09'),
(53, 2, 22, '0', 1, '2026-12-25 09:11:09'),
(54, 2, 23, '00', 1, '2026-12-25 09:11:09'),
(55, 2, 24, '0', 1, '2026-12-25 09:11:09'),
(56, 2, 25, '0', 1, '2026-12-25 09:11:09'),
(57, 2, 26, 'Sudah Lengkap', 1, '2026-12-25 09:11:09'),
(58, 2, 27, 'Diamati', 1, '2026-12-25 09:11:09'),
(59, 2, 28, '-', 1, '2026-12-25 09:11:09'),
(73, 8, 16, 'admin', 1, '2026-12-25 09:11:57'),
(74, 8, 17, '', 0, '2026-12-25 09:11:57'),
(75, 8, 18, '', 0, '2026-12-25 09:11:57'),
(76, 8, 19, '', 0, '2026-12-25 09:11:57'),
(77, 8, 20, '', 0, '2026-12-25 09:11:57'),
(78, 8, 21, 'Terkirim', 0, '2026-12-25 09:11:57'),
(79, 8, 22, '', 0, '2026-12-25 09:11:57'),
(80, 8, 23, '', 0, '2026-12-25 09:11:57'),
(81, 8, 24, '', 0, '2026-12-25 09:11:57'),
(82, 8, 25, '', 0, '2026-12-25 09:11:57'),
(83, 8, 26, 'Sudah Lengkap', 0, '2026-12-25 09:11:57'),
(84, 8, 27, 'Diamati', 0, '2026-12-25 09:11:57'),
(85, 8, 28, '', 0, '2026-12-25 09:11:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logbook_obs_detail`
--
ALTER TABLE `logbook_obs_detail`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_logbook_item` (`logbook_id`,`item_id`),
  ADD KEY `fk_detail_item` (`item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logbook_obs_detail`
--
ALTER TABLE `logbook_obs_detail`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logbook_obs_detail`
--
ALTER TABLE `logbook_obs_detail`
  ADD CONSTRAINT `fk_detail_header` FOREIGN KEY (`logbook_id`) REFERENCES `logbook_obs_header` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_item` FOREIGN KEY (`item_id`) REFERENCES `logbook_obs_master_item` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
