-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 08:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `microfinance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:23:52'),
(2, NULL, 'USER_REGISTER', 'New user registered: joseph', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:24:40'),
(3, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:24:54'),
(4, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:27:20'),
(5, NULL, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:27:59'),
(6, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:55:58'),
(7, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:08:44'),
(9, NULL, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:16:10'),
(10, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:25:55'),
(12, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:28:13'),
(14, NULL, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:29:38'),
(15, NULL, 'USER_REGISTER', 'New user registered: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:31:04'),
(16, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:31:33'),
(18, NULL, 'USER_REGISTER', 'New user registered: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:36:53'),
(19, NULL, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:37:10'),
(21, 5, 'USER_REGISTER', 'New user registered: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:38:59'),
(22, 5, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:39:46'),
(24, 5, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:40:43'),
(25, 5, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:04:03'),
(27, 5, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:08:52'),
(29, 5, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:18:36'),
(31, 5, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:21:10'),
(32, 5, 'LOGIN_SUCCESS', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:21:22'),
(34, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 11:58:02'),
(36, 5, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 12:00:47'),
(37, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 12:01:08'),
(39, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 12:23:38'),
(41, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 12:33:23'),
(43, 5, 'LOGOUT', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:00:34'),
(44, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:00:53'),
(46, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:06:55'),
(48, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:17:01'),
(50, 5, 'LOGIN_SUCCESS', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 13:18:24'),
(52, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 17:18:58'),
(53, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 17:19:01'),
(54, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 17:19:04'),
(58, 5, 'LOGIN_SUCCESS', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 17:22:31'),
(60, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 17:31:41'),
(62, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 17:47:02'),
(64, 6, 'USER_REGISTER', 'New user: admin2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 17:48:10'),
(65, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 17:48:43'),
(67, 5, 'LOGOUT', 'User logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 17:49:53'),
(68, 5, 'LOGIN_SUCCESS', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 17:51:52'),
(70, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 18:03:25'),
(72, 5, 'LOGOUT', 'User logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 18:21:04'),
(73, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 18:25:07'),
(74, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 18:25:15'),
(77, 5, 'LOGOUT', 'User logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 18:44:29'),
(78, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 18:44:32'),
(80, 5, 'LOGIN_SUCCESS', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 18:45:35'),
(82, 5, 'LOGOUT', 'User logged out successfully', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 18:48:31'),
(83, 5, 'LOGOUT', 'User logged out successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 19:36:01'),
(84, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 19:36:08'),
(86, 5, 'LOGIN_SUCCESS', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 19:59:37');

-- --------------------------------------------------------

--
-- Table structure for table `email_otps`
--

CREATE TABLE `email_otps` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `otp_code` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_otps`
--

INSERT INTO `email_otps` (`id`, `user_id`, `otp_code`, `expires_at`, `used`, `created_at`) VALUES
(10, 5, '711695', '2025-10-28 17:49:47', 1, '2025-10-28 14:39:47'),
(11, 5, '869827', '2025-11-03 14:14:03', 1, '2025-11-03 11:04:03'),
(12, 5, '926775', '2025-11-03 14:18:52', 1, '2025-11-03 11:08:52'),
(13, 5, '851278', '2025-11-03 14:28:36', 1, '2025-11-03 11:18:36'),
(14, 5, '826599', '2025-11-03 14:31:22', 1, '2025-11-03 11:21:22'),
(15, 5, '689285', '2025-11-03 15:08:03', 1, '2025-11-03 11:58:03'),
(16, 5, '421131', '2025-11-03 15:11:08', 1, '2025-11-03 12:01:08'),
(17, 5, '670579', '2025-11-03 15:33:38', 1, '2025-11-03 12:23:38'),
(18, 5, '197793', '2025-11-03 15:43:23', 1, '2025-11-03 12:33:23'),
(19, 5, '364189', '2025-11-03 16:10:53', 1, '2025-11-03 13:00:53'),
(20, 5, '762069', '2025-11-03 16:16:55', 1, '2025-11-03 13:06:55'),
(21, 5, '466434', '2025-11-03 16:27:01', 1, '2025-11-03 13:17:01'),
(22, 5, '797003', '2025-11-03 16:28:24', 1, '2025-11-03 13:18:24'),
(23, 5, '825259', '2025-11-03 20:28:58', 1, '2025-11-03 17:18:58'),
(24, 5, '778381', '2025-11-03 20:29:01', 0, '2025-11-03 17:19:01'),
(25, 5, '000497', '2025-11-03 20:29:04', 0, '2025-11-03 17:19:04'),
(26, 5, '027783', '2025-11-03 20:32:31', 1, '2025-11-03 17:22:31'),
(27, 5, '157989', '2025-11-03 20:41:41', 1, '2025-11-03 17:31:41'),
(28, 5, '288505', '2025-11-03 20:53:42', 1, '2025-11-03 17:43:42'),
(29, 5, '316100', '2025-11-03 20:57:02', 0, '2025-11-03 17:47:02'),
(30, 5, '734496', '2025-11-03 20:58:43', 1, '2025-11-03 17:48:43'),
(31, 5, '634393', '2025-11-03 21:01:52', 1, '2025-11-03 17:51:52'),
(32, 5, '071362', '2025-11-03 21:13:25', 1, '2025-11-03 18:03:25'),
(33, 5, '520807', '2025-11-03 21:35:07', 0, '2025-11-03 18:25:07'),
(34, 5, '931955', '2025-11-03 21:35:15', 1, '2025-11-03 18:25:15'),
(35, 5, '425790', '2025-11-03 21:54:32', 1, '2025-11-03 18:44:32'),
(36, 5, '992199', '2025-11-03 21:55:35', 1, '2025-11-03 18:45:35'),
(37, 5, '709084', '2025-11-03 22:46:08', 1, '2025-11-03 19:36:08'),
(38, 5, '737924', '2025-11-03 23:09:37', 0, '2025-11-03 19:59:37');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `success` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `username`, `ip_address`, `attempted_at`, `success`) VALUES
(1, 'admin', '::1', '2025-11-03 11:03:51', 0);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `session_token`, `ip_address`, `user_agent`, `expires_at`, `created_at`) VALUES
(4, 5, 'fb5158686ef6b171e0c4f77898358688d1aa4388a713d7e217cbe8d0b88e7951ac2eb093b3c2bced30fbe7763856c4412751dc424873bb078db154ac0c868a04', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 17:02:10', '2025-11-03 12:02:10'),
(5, 5, 'e370d4edd651b74897aebf0e29f1902dcd4cb89caa78efdc8f922479532b611116749857c8024c81d606e9dc0d0f66bdfbc25246777ab5a3d9a75cdb7194fb02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 17:24:13', '2025-11-03 12:24:13'),
(7, 5, 'db1d14168896573874124aaae3543c2fae72d4220191194fffb302b5f243e21892721ac53077222cebeb1991e8873471d9e174644b1da98300cf6a77e7d4b18e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 18:01:25', '2025-11-03 13:01:25'),
(8, 5, '6f8b03c1b23cec601ab5b7d912e5ad8ee011a0b83617705a6ea4b50d73f7dffbaf524e7d15df5e17fd56cd463e56f0516b073dce7d8e60accbebccc9ff29bdb0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 18:07:26', '2025-11-03 13:07:26'),
(9, 5, 'bbed44385e28460a54e3255cbf631e3dd46a3b021e47a86059697f01a3d33a28528f996b2c020327fc5d9e1f7270c43dfe08bc6b66351e8ac83623d01d287af9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 18:17:40', '2025-11-03 13:17:40'),
(10, 5, 'b19967120520e045e859131d0397c85cbd7b50c4cb21b535ab7cdeb77a765d03f9e87bcde81baa6fd4cc953f02281559f9eb5e2c84f2c6595fc109de2f55ee5f', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 18:18:53', '2025-11-03 13:18:53'),
(11, 5, 'b71a4a6ca32ed49c3364a55141af5dbd0a027f23443d79f0c92fd51af25e46b2d9b3c6e1195e0a093d1c98ad35abbd091c4cc1c2142eef3c0101c806e442c740', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 22:19:29', '2025-11-03 17:19:29'),
(12, 5, '36ef9cd3d0b1c5c654c95ef97021100c259875cbd7a48f4a5e1e46ebcc2c4c19b3c43be75f67566890bea2701258eb6de23d8c8b0649837fdfa18767058aacc9', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 22:23:46', '2025-11-03 17:23:46'),
(13, 5, '2268b4ffd74c2d00a2b716ae7c0f8c6513c25936f7541a89e05b8ecdbb8ba54f5da45dbb13712ff8915f8046ddf81b8d87fd3c24be1852ed39fa452515349636', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-03 22:32:26', '2025-11-03 17:32:26'),
(15, 5, '4864bd4ec89cdc84e80b6a83ef90976e07576716d9172ad13013ec8230a613439f0b87b8b7616fad3b3c78ccb76d7b080ba94f21d8f70bde76058b53c8eced4e', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0', '2025-11-03 22:52:32', '2025-11-03 17:52:32'),
(20, 5, '84694a8a15077b4658ceb051660f93efa6b8cdf355ecdae3550d5084eedd509eec34a5a36268927cf2ce297fac2d62e62d641dd56c03fc8a75642cbd43e39d79', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', '2025-11-04 00:36:53', '2025-11-03 19:36:53');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'organization_name', 'MicroFinance Organization', 'Name of the microfinance institution', NULL, '2025-10-28 13:23:08'),
(2, 'currency', 'USD', 'Default currency', NULL, '2025-10-28 13:23:08'),
(3, 'max_login_attempts', '5', 'Maximum failed login attempts before lock', NULL, '2025-10-28 13:23:08'),
(4, 'lockout_duration_minutes', '30', 'Account lockout duration in minutes', NULL, '2025-10-28 13:23:08'),
(5, 'session_timeout_minutes', '30', 'Session timeout in minutes', NULL, '2025-10-28 13:23:08'),
(6, 'otp_expiry_minutes', '10', 'OTP expiration time in minutes', NULL, '2025-10-28 13:23:08'),
(7, 'late_fee_percentage', '2.00', 'Late fee percentage', NULL, '2025-10-28 13:23:08'),
(8, 'minimum_savings_balance', '10.00', 'Minimum savings account balance', NULL, '2025-10-28 13:23:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `totp_secret` varchar(32) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','loan_officer','client','collection_agent') DEFAULT 'client',
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `national_id` varchar(50) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `employment_status` enum('employed','self_employed','unemployed','student') DEFAULT NULL,
  `monthly_income` decimal(12,2) DEFAULT 0.00,
  `credit_score` int(11) DEFAULT 0,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `failed_login_attempts` int(11) DEFAULT 0,
  `account_locked_until` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `totp_secret`, `phone`, `role`, `first_name`, `last_name`, `national_id`, `date_of_birth`, `gender`, `address`, `city`, `country`, `postal_code`, `employment_status`, `monthly_income`, `credit_score`, `is_verified`, `is_active`, `failed_login_attempts`, `account_locked_until`, `created_by`, `created_at`, `updated_at`) VALUES
(5, 'admin', 'josephsimako1@gmail.com', '$2y$10$Y/e0e2u3AijcNWsSBkBkFuFNqV2eI.DOkD7csPyT0Ip0muSVaL70S', NULL, '+254111534802', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, 1, 0, NULL, NULL, '2025-10-28 14:38:59', '2025-11-03 12:01:08'),
(6, 'admin2', 'kisiilegalaid@gmail.com', '$2y$10$jzB5weiXzepsCRU1MKCih.2dfTjnINbFKXuEcpGNKzad7M8K2bfVi', NULL, '+254111534802', 'client', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, 1, 0, NULL, NULL, '2025-11-03 17:48:10', '2025-11-03 17:48:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_logs_user_id` (`user_id`),
  ADD KEY `idx_audit_logs_created_at` (`created_at`);

--
-- Indexes for table `email_otps`
--
ALTER TABLE `email_otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_token` (`session_token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `national_id` (`national_id`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `email_otps`
--
ALTER TABLE `email_otps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `email_otps`
--
ALTER TABLE `email_otps`
  ADD CONSTRAINT `email_otps_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
