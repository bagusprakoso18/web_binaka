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
-- Table structure for table `pegawai_roles`
--
CREATE TABLE `pegawai_roles` (
  `pegawai_id` int UNSIGNED NOT NULL,
  `role_id` int UNSIGNED NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pegawai_roles`
--

INSERT INTO `pegawai_roles` (`pegawai_id`, `role_id`, `assigned_at`) VALUES
(1, 1, '2026-12-25 04:34:46'),
(1, 3, '2026-12-25 04:34:28'),
(1, 5, '2026-12-25 04:33:35'),
(2, 1, '2026-12-25 08:04:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pegawai_roles`
--
ALTER TABLE `pegawai_roles`
  ADD PRIMARY KEY (`pegawai_id`,`role_id`),
  ADD KEY `fk_pr_role` (`role_id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pegawai_roles`
--
ALTER TABLE `pegawai_roles`
  ADD CONSTRAINT `fk_pr_pegawai` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pr_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
