-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 01:25 PM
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
-- Database: `tanodtipline`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `username_typed` varchar(100) DEFAULT NULL,
  `user_id` char(9) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `event_type`, `username_typed`, `user_id`, `ip_address`, `user_agent`, `details`, `created_at`) VALUES
(1, 'REGISTERED', 'matyoboi', '2410-1040', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-12 11:07:27'),
(2, 'CAPTCHA_FAILED', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'page=register', '2026-11-18 05:41:11'),
(3, 'CAPTCHA_FAILED', 'boknoyni', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'page=register', '2026-11-18 05:44:14'),
(4, 'REGISTERED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:27:42'),
(5, 'OTP_SENT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'purpose=register', '2026-11-18 11:27:42'),
(6, 'ACCOUNT_VERIFIED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:27:58'),
(7, 'OTP_SENT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'purpose=login', '2026-11-18 11:28:15'),
(8, 'LOGIN_SUCCESS', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:28:27'),
(9, 'LOGOUT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:28:45'),
(10, 'LOGIN_FAILED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:28:59'),
(11, 'LOGIN_FAILED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:29:07'),
(12, 'LOGIN_FAILED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:29:13'),
(13, 'LOCKOUT_TIER_1', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'failures=3', '2026-11-18 11:29:13'),
(14, 'ALERT_EMAIL_SENT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'type=lockout; failures=3', '2026-11-18 11:29:13'),
(15, 'RESET_REQUESTED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:30:04'),
(16, 'OTP_SENT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'purpose=reset', '2026-11-18 11:30:16'),
(17, 'PASSWORD_CHANGED', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:30:56'),
(18, 'ALERT_EMAIL_SENT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'type=password_changed', '2026-11-18 11:30:56'),
(19, 'OTP_SENT', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'purpose=login', '2026-11-18 11:31:23'),
(20, 'LOGIN_SUCCESS', 'Matyoboiss', '1111-1111', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', NULL, '2026-11-18 11:31:31'),
(21, 'REGISTERED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-21 20:27:35'),
(22, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=register', '2026-11-21 20:27:39'),
(23, 'ACCOUNT_VERIFIED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-21 20:28:12'),
(24, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-21 20:28:37'),
(25, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-21 20:29:04'),
(26, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-21 20:33:18'),
(27, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-21 20:33:38'),
(28, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-21 20:33:57'),
(29, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-21 20:33:57'),
(30, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 11:28:04'),
(31, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:28:35'),
(32, 'ADMIN_ACCESS_DENIED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=dashboard.php', '2026-11-22 11:29:05'),
(33, 'ADMIN_ACCESS_DENIED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=dashboard-data', '2026-11-22 11:35:05'),
(34, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:36:07'),
(35, 'CAPTCHA_FAILED', 'floquismy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-22 11:36:19'),
(36, 'CAPTCHA_FAILED', 'floquismy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-22 11:36:24'),
(37, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:36:32'),
(38, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:36:42'),
(39, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:36:50'),
(40, 'LOCKOUT_TIER_1', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=3', '2026-11-22 11:36:50'),
(41, 'ALERT_EMAIL_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=3', '2026-11-22 11:36:54'),
(42, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:37:16'),
(43, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:37:25'),
(44, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 11:37:34'),
(45, 'LOCKOUT_TIER_2', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=6', '2026-11-22 11:37:34'),
(46, 'ALERT_EMAIL_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=6', '2026-11-22 11:37:38'),
(47, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 15:18:26'),
(48, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:19:04'),
(49, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:19:04'),
(50, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:20:27'),
(51, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:20:37'),
(52, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:25:12'),
(53, 'LOGIN_FAILED', ',ajsfms', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:25:22'),
(54, 'LOGIN_FAILED', ',ajsfmasdass', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:25:30'),
(55, 'LOGIN_FAILED', 'amlsjfhab', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:25:41'),
(56, 'LOGIN_FAILED', 'amlsjfhab', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:25:57'),
(57, 'LOGIN_FAILED', 'amlsjfhab', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:26:05'),
(58, 'LOGIN_FAILED', 'asdrar', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:26:55'),
(59, 'LOGIN_FAILED', 'asdrar', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:27:04'),
(60, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 15:28:41'),
(61, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:29:28'),
(62, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:29:28'),
(63, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:30:46'),
(64, 'LOGIN_FAILED', 'asda.mh', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:30:54'),
(65, 'LOGIN_FAILED', 'asda.mhar', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:31:02'),
(66, 'LOGIN_FAILED', 'asda.mhardd', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 15:31:10'),
(67, 'IP_BLOCKED', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=10 in 10 min', '2026-11-22 15:31:10'),
(68, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:17:05'),
(69, 'CSRF_REJECTED', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-22 16:17:20'),
(70, 'CSRF_REJECTED', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-22 16:17:25'),
(71, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 16:17:53'),
(72, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:18:10'),
(73, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:18:10'),
(74, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:07'),
(75, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:11'),
(76, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:12'),
(77, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:12'),
(78, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:13'),
(79, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:15'),
(80, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:22:16'),
(81, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 16:41:20'),
(82, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:41:36'),
(83, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:41:36'),
(84, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:41:43'),
(85, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:41:53'),
(86, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:48:17'),
(87, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:48:53'),
(88, 'LOGIN_FAILED', '<b>hello</b>', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:49:02'),
(89, 'CAPTCHA_FAILED', '<b>hello</b>', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-22 16:49:11'),
(90, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 16:49:32'),
(91, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:49:45'),
(92, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:49:45'),
(93, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:49:52'),
(94, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:54:45'),
(95, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:54:49'),
(96, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:56:02'),
(97, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 16:56:52'),
(98, 'REGISTERED', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:00:44'),
(99, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=register', '2026-11-22 17:00:48'),
(100, 'ACCOUNT_VERIFIED', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:01:10'),
(101, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 17:01:36'),
(102, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:01:48'),
(103, 'TIP_SUBMITTED', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8; category=Drugs', '2026-11-22 17:23:31'),
(104, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 17:56:52'),
(105, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:57:27'),
(106, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:57:27'),
(107, 'TIP_ACCESS_DENIED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-22 17:58:15'),
(108, 'TIP_ACCESS_DENIED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-22 17:58:30'),
(109, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:58:38'),
(110, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 17:59:01'),
(111, 'TIP_ACCESS_DENIED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-22 18:00:27'),
(112, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:00:50'),
(113, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:01:00'),
(114, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:02:32'),
(115, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:04:47'),
(116, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:04:51'),
(117, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 18:05:24'),
(118, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-22 18:27:06'),
(119, 'OTP_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login; reason=wrong', '2026-11-22 18:27:12'),
(120, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:27:27'),
(121, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:27:27'),
(122, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-22 18:27:36'),
(123, 'TIP_REVIEWED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-22 18:27:47'),
(124, 'TIP_REVIEWED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-22 18:28:15'),
(125, 'TIP_STATUS_CHANGED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8; from=received; to=under_review', '2026-11-22 18:28:18'),
(126, 'TIP_REVIEWED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-22 18:40:19'),
(127, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-23 03:06:45'),
(128, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:07:34'),
(129, 'TIP_SUBMITTED', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-2ED39D71; category=Suspicious activity', '2026-11-23 03:09:12'),
(130, 'LOGOUT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:20:42'),
(131, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-23 03:21:11'),
(132, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:21:28'),
(133, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:21:28'),
(134, 'TIP_REVIEWED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-2ED39D71', '2026-11-23 03:26:20'),
(135, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:27:00'),
(136, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:27:21'),
(137, 'TIP_REVIEWED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8', '2026-11-23 03:27:27'),
(138, 'TIP_STATUS_CHANGED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-683DEEC8; from=under_review; to=dismissed', '2026-11-23 03:27:34'),
(139, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:27:36'),
(140, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-23 03:27:46'),
(141, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-24 21:40:33'),
(142, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 21:41:41'),
(143, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 21:41:41'),
(144, 'LOGOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 21:50:32'),
(145, 'REGISTERED', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 21:57:25'),
(146, 'OTP_SENT', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=register', '2026-11-24 21:57:28'),
(147, 'ACCOUNT_VERIFIED', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 21:57:45'),
(148, 'OTP_SENT', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-24 21:59:08'),
(149, 'LOGIN_FAILED', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 22:00:38'),
(150, 'LOGIN_FAILED', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 22:00:47'),
(151, 'LOGIN_FAILED', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-24 22:01:16'),
(152, 'LOCKOUT_TIER_1', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=3', '2026-11-24 22:01:16'),
(153, 'ALERT_EMAIL_SENT', 'boknoyni', '1204-1292', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=3', '2026-11-24 22:01:20'),
(154, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 06:13:03'),
(155, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 06:16:38'),
(156, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 06:16:38'),
(157, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 06:28:11'),
(158, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 06:28:46'),
(159, 'CAPTCHA_FAILED', 'matyoni', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-25 06:29:37'),
(160, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 06:30:15'),
(161, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 06:30:33'),
(162, 'CAPTCHA_FAILED', 'floquismy', NULL, '192.168.137.213', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'page=login', '2026-11-25 07:18:54'),
(163, 'CAPTCHA_FAILED', 'floquismy', NULL, '192.168.137.213', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'page=login', '2026-11-25 07:19:15'),
(164, 'CAPTCHA_FAILED', 'floquismy', NULL, '192.168.137.213', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'page=login', '2026-11-25 07:19:18'),
(165, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login; delivery=failed', '2026-11-25 07:35:53'),
(166, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 07:38:53'),
(167, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 07:39:08'),
(168, 'CAPTCHA_FAILED', 'matyoni', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-25 07:45:54'),
(169, 'LOGIN_FAILED', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 07:46:30'),
(170, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login; delivery=failed', '2026-11-25 07:47:09'),
(171, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 07:48:20'),
(172, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 07:48:49'),
(173, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 08:32:07'),
(174, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 08:32:33'),
(175, 'SESSION_TIMEOUT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-25 08:32:54'),
(176, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 08:50:16'),
(177, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 08:50:32'),
(178, 'SESSION_TIMEOUT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-25 08:51:06'),
(179, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'purpose=login', '2026-11-25 08:52:43'),
(180, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, '2026-11-25 08:53:20'),
(181, 'SESSION_TIMEOUT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'reason=idle', '2026-11-25 08:53:30'),
(182, 'OTP_SENT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-25 17:22:19'),
(183, 'LOGIN_SUCCESS', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-25 17:22:43'),
(184, 'SESSION_TIMEOUT', 'matyoni', '0112-9213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-25 17:23:04'),
(185, 'CAPTCHA_FAILED', 'floquismy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-26 03:42:16'),
(186, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:42:23'),
(187, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:42:45'),
(188, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:42:53'),
(189, 'LOCKOUT_TIER_1', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=3', '2026-11-26 03:42:53'),
(190, 'ALERT_EMAIL_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=3', '2026-11-26 03:42:58'),
(191, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:54:27'),
(192, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:54:37'),
(193, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:54:49'),
(194, 'LOCKOUT_TIER_2', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=6', '2026-11-26 03:54:49'),
(195, 'ALERT_EMAIL_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=6', '2026-11-26 03:54:53'),
(196, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:59:45'),
(197, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 03:59:54'),
(198, 'LOGIN_FAILED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 04:00:05'),
(199, 'LOCKOUT_TIER_3', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=9', '2026-11-26 04:00:05'),
(200, 'ALERT_EMAIL_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=9', '2026-11-26 04:00:11'),
(201, 'CAPTCHA_FAILED', 'floquismy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-26 04:00:11'),
(202, 'CAPTCHA_FAILED', 'floquismy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-26 08:49:45'),
(203, 'CAPTCHA_FAILED', 'floquismy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-11-26 08:49:51'),
(204, 'REGISTERED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 08:55:33'),
(205, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=register', '2026-11-26 08:55:38'),
(206, 'ACCOUNT_VERIFIED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 08:56:52'),
(207, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-26 08:57:30'),
(208, 'LOGIN_SUCCESS', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 08:57:46'),
(209, 'SESSION_TIMEOUT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-26 08:58:09'),
(210, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 08:58:32'),
(211, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-26 08:58:56'),
(212, 'LOGIN_SUCCESS', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 08:59:30'),
(213, 'SESSION_TIMEOUT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-26 08:59:40'),
(214, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 09:14:15'),
(215, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 09:14:28'),
(216, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 09:14:36'),
(217, 'LOCKOUT_TIER_1', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failures=3', '2026-11-26 09:14:36'),
(218, 'ALERT_EMAIL_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=lockout; failures=3', '2026-11-26 09:14:40'),
(219, 'RESET_REQUESTED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 09:14:56'),
(220, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=reset', '2026-11-26 09:15:17'),
(221, 'PASSWORD_CHANGED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 09:16:16'),
(222, 'ALERT_EMAIL_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=password_changed', '2026-11-26 09:16:20'),
(223, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-26 09:16:42'),
(224, 'LOGIN_SUCCESS', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 09:16:55'),
(225, 'SESSION_TIMEOUT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-26 09:17:05'),
(226, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-26 14:42:40'),
(227, 'LOGIN_SUCCESS', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 14:42:53'),
(228, 'SESSION_TIMEOUT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-26 14:43:09'),
(229, 'OTP_SENT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=login', '2026-11-26 14:44:28');
INSERT INTO `activity_log` (`id`, `event_type`, `username_typed`, `user_id`, `ip_address`, `user_agent`, `details`, `created_at`) VALUES
(230, 'LOGIN_SUCCESS', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 14:44:44'),
(231, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 14:44:44'),
(232, 'ADMIN_VIEWED_DASHBOARD', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-11-26 14:44:52'),
(233, 'TIP_REVIEWED', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'ref=TIP-2ED39D71', '2026-11-26 14:45:02'),
(234, 'SESSION_TIMEOUT', 'floquismy', '0101-0101', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'reason=idle', '2026-11-26 14:45:12'),
(235, 'CAPTCHA_FAILED', 'matyoni', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-12-01 07:51:37'),
(236, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 07:51:45'),
(237, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 07:51:56'),
(238, 'RESET_REQUESTED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 07:52:06'),
(239, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=reset', '2026-12-01 07:52:24'),
(240, 'PASSWORD_CHANGED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 07:53:45'),
(241, 'ALERT_EMAIL_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'type=password_changed', '2026-12-01 07:53:49'),
(242, 'CAPTCHA_FAILED', 'matyoni', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-12-01 08:50:19'),
(243, 'CAPTCHA_FAILED', 'matyoni', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'page=login', '2026-12-01 08:50:21'),
(244, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 08:50:29'),
(245, 'LOGIN_FAILED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 08:50:39'),
(246, 'RESET_REQUESTED', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, '2026-12-01 08:50:51'),
(247, 'OTP_SENT', 'matyoni', '2222-1221', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'purpose=reset', '2026-12-01 08:51:10');

-- --------------------------------------------------------

--
-- Table structure for table `ip_blocks`
--

CREATE TABLE `ip_blocks` (
  `id` int(10) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `blocked_until` datetime NOT NULL,
  `reason` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ip_blocks`
--

INSERT INTO `ip_blocks` (`id`, `ip_address`, `blocked_until`, `reason`, `created_at`) VALUES
(1, '::1', '2026-11-22 15:41:10', 'failures=10', '2026-11-22 15:31:10');

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` char(9) NOT NULL,
  `purpose` enum('register','login','reset') NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `attempt_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `is_cancelled` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otps`
--

INSERT INTO `otps` (`id`, `user_id`, `purpose`, `otp_hash`, `expires_at`, `attempt_count`, `is_used`, `is_cancelled`, `created_at`) VALUES
(1, '1111-1111', 'register', '$2y$10$PgfSdlQFw6cKCZkxMKstReWStmdWNL5fves3.UzKgpKuWt6xCplDe', '2026-11-18 11:32:42', 1, 1, 0, '2026-11-18 11:27:42'),
(2, '1111-1111', 'login', '$2y$10$F5f3SBdQQwSTBsnSxrHeFOUVs6bG5BN0eIMw488NwpwiB0dR8qtga', '2026-11-18 11:33:15', 1, 1, 0, '2026-11-18 11:28:15'),
(3, '1111-1111', 'reset', '$2y$10$MW5Rfctdkj1CztuhZT4lOOTajHHdn6jysXJRzBrQ5DOryploT8gFK', '2026-11-18 11:35:16', 1, 1, 0, '2026-11-18 11:30:16'),
(4, '1111-1111', 'login', '$2y$10$EPS0y7yGaRrTJUYAxtU4PuDbHnaDO8thiV3qDnsHxhdna53m4ms1G', '2026-11-18 11:36:22', 1, 1, 0, '2026-11-18 11:31:22'),
(5, '0101-0101', 'register', '$2y$10$Zj6KLn4sVNpDP0KrxjJZDu8n0GommpQK9/TWwHu8mlpwX.gLsrkUi', '2026-11-21 20:32:35', 1, 1, 0, '2026-11-21 20:27:35'),
(6, '0101-0101', 'login', '$2y$10$Ekd9L5A1BKJG8SJmVDW0AeBBuFPdoTWYX.BmWx/FyHlrNzjJMLJpe', '2026-11-21 20:33:32', 1, 1, 0, '2026-11-21 20:28:32'),
(7, '0101-0101', 'login', '$2y$10$UzRreMCzuv.NuUSW8RtnUuxzl1VlgEPDv7O6dH9NBQv3v/YEPzpMa', '2026-11-21 20:38:34', 1, 1, 0, '2026-11-21 20:33:34'),
(8, '0101-0101', 'login', '$2y$10$lV7mnGa8IOJcw010tGHn5O1uo1ZOCoeg6WRPl18ndw/sOBAfkVlGG', '2026-11-22 11:32:59', 1, 1, 0, '2026-11-22 11:27:59'),
(9, '0101-0101', 'login', '$2y$10$WrV9sVQYAvP0pn8c6STPjuSw2y0eY1ZLc6VK0tI4Q846ezbReH/U6', '2026-11-22 15:23:22', 1, 1, 0, '2026-11-22 15:18:22'),
(10, '0101-0101', 'login', '$2y$10$EF80ZUP/N3c62DxaaB6q2e4SbIWsVvXsJs.5Uq3SnLRhguH/b7KDK', '2026-11-22 15:33:36', 1, 1, 0, '2026-11-22 15:28:36'),
(11, '0101-0101', 'login', '$2y$10$xfbuNDpix.F9UQz4O1cqHeuGzeZfcXIvQG./t3.vZ8lss1/pp3Foe', '2026-11-22 16:22:49', 1, 1, 0, '2026-11-22 16:17:49'),
(12, '0101-0101', 'login', '$2y$10$amcgjElmHgJzValuMAfMgOT0lsRyzkyUjvZ4/9uMqWni9Ay68D6Oe', '2026-11-22 16:46:16', 1, 1, 0, '2026-11-22 16:41:16'),
(13, '0101-0101', 'login', '$2y$10$hZ9VekxSkJLn/.6G/fOczegkOw7Xxoo50tNeCx57NbncPJhEb7brO', '2026-11-22 16:54:28', 1, 1, 0, '2026-11-22 16:49:28'),
(16, '0101-0101', 'login', '$2y$10$DFQnGAN1GGD4xzn2hn4Sm.aDpEGw.CxCKAXYxUjnOxZ6nHgKssaKC', '2026-11-22 18:01:48', 1, 1, 0, '2026-11-22 17:56:48'),
(17, '0101-0101', 'login', '$2y$10$JAiRkzFKngm.MQcn2A9h0u0DcGGUWE7zhivKbrj/ueaxweBDlpnCu', '2026-11-22 18:10:19', 0, 0, 1, '2026-11-22 18:05:19'),
(18, '0101-0101', 'login', '$2y$10$0RpcVrDrLWmhZUyZ8X5EZO.WoLofX0YljBH8OuT6PR7hocqlv9Epe', '2026-11-22 18:32:02', 2, 1, 0, '2026-11-22 18:27:02'),
(20, '0101-0101', 'login', '$2y$10$pPOkLIqqghqkS0Ud.6FCFO75FQ6rvLQ.U./1iVFHH2Pd.QqBgnj3.', '2026-11-23 03:26:01', 1, 1, 0, '2026-11-23 03:21:01'),
(21, '0101-0101', 'login', '$2y$10$tY79caBUpehBQjyJxaIogOSYLl5s1W5yigIyo/m/SJxRECqmiOw5q', '2026-11-24 21:45:28', 1, 1, 0, '2026-11-24 21:40:28'),
(22, '1204-1292', 'register', '$2y$10$A/z/5bDhcabBLjX4J4nJjeeLCRtBkM5OuD8oQ55ZqmIuyUpjPyACe', '2026-11-24 22:02:25', 1, 1, 0, '2026-11-24 21:57:25'),
(23, '1204-1292', 'login', '$2y$10$MW5mUKKAII3OU38bnR5uBuC7bkQEa9OfGjKI2f8fsLkao0TLFbjZK', '2026-11-24 22:04:03', 0, 0, 0, '2026-11-24 21:59:03'),
(24, '0101-0101', 'login', '$2y$10$WFdC0BS8XYDOWxdb/z5NzOsa/.yA3FnJamAUIa0FXGPB28hPkjc1.', '2026-11-25 06:17:59', 1, 1, 0, '2026-11-25 06:12:59'),
(35, '2222-1221', 'register', '$2y$10$xyXi4E1yOKVFOah7XNCGC.hFu4EM2dMxRao9m3.4y07UndB8Gfum2', '2026-11-26 09:00:33', 1, 1, 0, '2026-11-26 08:55:33'),
(36, '2222-1221', 'login', '$2y$10$uKIW/vcR2qKUglgYY0G3m.IlO7AckzlcW3xj1DcOykIm6IGIBjmTK', '2026-11-26 09:02:26', 1, 1, 0, '2026-11-26 08:57:26'),
(37, '2222-1221', 'login', '$2y$10$FOYSNAnukugd.RTkmv.aa.nvMkliHnuwogXHwnNAksUmqjJKSsp/y', '2026-11-26 09:03:52', 1, 1, 0, '2026-11-26 08:58:52'),
(38, '2222-1221', 'reset', '$2y$10$bjOchwdTF9ehO8W08LM4n.BSgr83CyWxfWQ27F7CY5duOu22GCXIu', '2026-11-26 09:20:11', 1, 1, 0, '2026-11-26 09:15:11'),
(39, '2222-1221', 'login', '$2y$10$lVaHE4IjBv5LFk1qQkeRNeoDxzGSzeDsgJ4xAkJn87wrE.IG2qnZ2', '2026-11-26 09:21:38', 1, 1, 0, '2026-11-26 09:16:38'),
(40, '2222-1221', 'login', '$2y$10$EnPJGwAASi703V5v2nV/UukWU5GEyVgKStOZty2ebMMZ0Vc3ouorG', '2026-11-26 14:47:36', 1, 1, 0, '2026-11-26 14:42:36'),
(41, '0101-0101', 'login', '$2y$10$qvOsL7tQDWuetF21BwONDOWcIohk63uYkRPbNyo9FFa9bBIYNe3Gu', '2026-11-26 14:49:24', 1, 1, 0, '2026-11-26 14:44:24'),
(42, '2222-1221', 'reset', '$2y$10$c7NCNZumg2OraWViFOj6u.aEkC.N0CNtI49U3ZHF3JWnMO3GKSTGm', '2026-12-01 07:57:20', 1, 1, 0, '2026-12-01 07:52:20'),
(43, '2222-1221', 'reset', '$2y$10$dY0SSXDjDVIr2zzzOytHbegTceGFv9gbiSOZPeVa52Nh6TlTClz0G', '2026-12-01 08:56:06', 1, 1, 0, '2026-12-01 08:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `password_history`
--

CREATE TABLE `password_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` char(9) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_history`
--

INSERT INTO `password_history` (`id`, `user_id`, `password_hash`, `created_at`) VALUES
(1, '1111-1111', '$2y$10$cELZv6aPQgtrPZY9FBxePOwQSFbuGxQqMkt8iEKwoxEK3.GZsme3a', '2026-11-18 11:27:42'),
(2, '1111-1111', '$2y$10$9jHui4Gdfwjvn/vYPy9yIOr3tSOne28WEZOK/0H37A3NrNQLZRU9m', '2026-11-18 11:30:56'),
(3, '0101-0101', '$2y$10$y9UlP4XGfrE6ZX46JyTWdu7Xq8kbM1t0qrdRUI9AQiUigD2xmW14C', '2026-11-21 20:27:35'),
(5, '1204-1292', '$2y$10$Ng9vVBFN0Hm32Q9ntSB.wO8wIKibMfYqnS/F4nrBFE/3MfZxCQUza', '2026-11-24 21:57:24'),
(6, '2222-1221', '$2y$10$qm8KBjHHo62EHsBD3w590u1D60hxH1hK49xVyumYzlqspOB5iPZdW', '2026-11-26 08:55:33'),
(7, '2222-1221', '$2y$10$uu7vsCHyaFOBEF5iii2kQ.JRiF1w6GJathb42q35JasdqjnFXUvgi', '2026-11-26 09:16:16'),
(8, '2222-1221', '$2y$10$8the6ppriPrTTE5/Eut6ROi3.BXcjE2SyAFOQesee7GiZZCQCNBP.', '2026-12-01 07:53:45');

-- --------------------------------------------------------

--
-- Table structure for table `security_answers`
--

CREATE TABLE `security_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` char(9) NOT NULL,
  `question_id` tinyint(3) UNSIGNED NOT NULL,
  `answer_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_answers`
--

INSERT INTO `security_answers` (`id`, `user_id`, `question_id`, `answer_hash`, `created_at`) VALUES
(4, '1111-1111', 3, '$2y$10$L2bX3G2ASz.sGp5Txnflj.nhwm4WAAozyfr12a292VIDsPFImrH1q', '2026-11-18 11:27:42'),
(5, '1111-1111', 2, '$2y$10$OA1wCp.soV7TyGqKyjH/BuX9UV1DLn1QJlfUoggUQ3LuO.s/INMEq', '2026-11-18 11:27:42'),
(6, '1111-1111', 6, '$2y$10$.M5GW.6a0Y0635Gq34vS/OjkhvTIXbt9wNArS5KURnNEIhu2ydHvK', '2026-11-18 11:27:42'),
(7, '0101-0101', 1, '$2y$10$gg3KBZjnjVdos5dgbxoB9.xRP4u28LfrfjsSp10wn8RfVFrcd5n2m', '2026-11-21 20:27:35'),
(8, '0101-0101', 2, '$2y$10$NvzvxPE4N2EM9WZhWsZeAOnK5w2DNhr5Rj9bwAJKG0vQ.EwgDAlWS', '2026-11-21 20:27:35'),
(9, '0101-0101', 3, '$2y$10$.k/Nd1naU0XHt2ydaUY0tuNGzS.N1zfqU3raQKih/V5cnzp9x1OV2', '2026-11-21 20:27:35'),
(13, '1204-1292', 4, '$2y$10$CxdmDySoIGCF7BCchqUy6eBqi1nRiQUtrvQdRObDpCqMz/XMmxxGe', '2026-11-24 21:57:24'),
(14, '1204-1292', 5, '$2y$10$.wOT30nBtVPCOrpMvojzIeiw1NFpcdxZCOua/Xxdd8zYsqIwq4Y7G', '2026-11-24 21:57:24'),
(15, '1204-1292', 8, '$2y$10$OK/GLunyntYTZgFhabPAlOCr1KeG.a9/WaA7SVk3M4QrHMC41FEiy', '2026-11-24 21:57:25'),
(16, '2222-1221', 2, '$2y$10$rtA7l.8t1HelqLVwOXWdUOhtHmXL5UjojqqwjpY19sAiU5jZYU4li', '2026-11-26 08:55:33'),
(17, '2222-1221', 1, '$2y$10$TQes8QmYc8Ab8GaasAbMxOqstZ/3EcfWuHBO0sTnNvRtgtoQRgoX2', '2026-11-26 08:55:33'),
(18, '2222-1221', 4, '$2y$10$UqrYJ7GJ/XWtjBVCsWlLvegDJ3TPvUGrin8khNxZcfdrqX5hosesm', '2026-11-26 08:55:33');

-- --------------------------------------------------------

--
-- Table structure for table `security_flags`
--

CREATE TABLE `security_flags` (
  `id` int(10) UNSIGNED NOT NULL,
  `pattern_type` enum('ip_over_threshold','account_targeted','otp_guessing','off_hours_login') NOT NULL,
  `target` varchar(100) NOT NULL,
  `severity` enum('HIGH','MED','LOW') NOT NULL,
  `details` text DEFAULT NULL,
  `flagged_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_flags`
--

INSERT INTO `security_flags` (`id`, `pattern_type`, `target`, `severity`, `details`, `flagged_date`, `created_at`) VALUES
(1, 'off_hours_login', 'floquismy', 'LOW', 'log-in at 4:29 AM PHT from ::1 (+1 more)', '2026-11-22', '2026-11-22 11:38:59'),
(2, 'ip_over_threshold', '::1', 'HIGH', '11 failures, 4 usernames', '2026-11-22', '2026-11-22 15:26:29');

-- --------------------------------------------------------

--
-- Table structure for table `tips`
--

CREATE TABLE `tips` (
  `id` int(10) UNSIGNED NOT NULL,
  `reference_code` varchar(12) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `category` varchar(30) NOT NULL,
  `barangay` varchar(50) NOT NULL,
  `incident_date` date NOT NULL,
  `location_enc` text NOT NULL,
  `description_enc` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'received',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tips`
--

INSERT INTO `tips` (`id`, `reference_code`, `user_id`, `category`, `barangay`, `incident_date`, `location_enc`, `description_enc`, `status`, `created_at`) VALUES
(1, 'TIP-683DEEC8', '0112-9213', 'Drugs', 'Caloc-an', '2026-10-20', '20+PFHsH3qY4y5leMPDI4o/rUShlK/tjO74V9y6zxYH3HSZ/H/9CuuDsXobcAAR5Y/l9+lY=', 'yBxS2A26RDYLlTxbkFQzRTc8ezyuKUfbADg9Yi6wLdA6H+CEPyEDJsoVowQ62M1VS3CWvhVjT5XolZsyJbDvu+XBKoL/d5iXvRpbfg+B', 'dismissed', '2026-11-22 17:23:31'),
(2, 'TIP-2ED39D71', '0112-9213', 'Suspicious activity', 'Caloc-an', '2026-09-10', 'p/nGV0iXUfw6QiEsA3vyNxp3MJFUiZowvjvhI50TvCfWkSE=', '8nS5kJiG8lq6Vub4G5pJ6bpNmWai9cjWC2I/6vRyoN/MeWx29q0f/debigndVTnIOBDw2A==', 'received', '2026-11-23 03:09:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_number` char(9) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `family_name` varchar(50) NOT NULL,
  `name_extension` varchar(20) DEFAULT NULL,
  `birthdate` date NOT NULL,
  `purok_street` varchar(50) NOT NULL,
  `barangay` varchar(50) NOT NULL,
  `municipality_city` varchar(50) NOT NULL,
  `province` varchar(50) NOT NULL,
  `country` varchar(50) NOT NULL,
  `zip_code` char(4) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `resident_certificate_no` char(11) NOT NULL,
  `service_barangay` varchar(30) NOT NULL,
  `resident_since` date DEFAULT NULL,
  `relationship_to_incidents` text DEFAULT NULL,
  `role` enum('resident','admin') NOT NULL DEFAULT 'resident',
  `privacy_consent_at` datetime NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `failed_login_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_number`, `first_name`, `middle_name`, `family_name`, `name_extension`, `birthdate`, `purok_street`, `barangay`, `municipality_city`, `province`, `country`, `zip_code`, `email`, `username`, `password_hash`, `resident_certificate_no`, `service_barangay`, `resident_since`, `relationship_to_incidents`, `role`, `privacy_consent_at`, `is_verified`, `failed_login_count`, `locked_until`, `created_at`) VALUES
('0000-0001', 'Admin', NULL, 'Account', NULL, '1990-01-01', 'Barangay Hall', 'Poblacion', 'Magallanes', 'Agusan del Norte', 'Philippines', '8611', 'admin@example.com', 'tanodadmin', '$2y$10$TfH9Xjhj1Lf1qH1D.B0tEu6Xl4.i2zV7mWLnOR2l/2xFYHapuvAJ', '0000-000001', 'Poblacion', NULL, NULL, 'admin', '2026-11-08 18:31:33', 1, 0, NULL, '2026-11-08 10:31:33'),
('0101-0101', 'Matyo', 'Maraya', 'Maraya', NULL, '2006-07-09', 'Purok 4', 'Santo Niño', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', 'ralphmatthew.ambray@csucc.edu.ph', 'floquismy', '$2y$10$y9UlP4XGfrE6ZX46JyTWdu7Xq8kbM1t0qrdRUI9AQiUigD2xmW14C', '1234-123422', 'Santo Niño', NULL, 'yMGGaCgkLDWOHJPP3veBVkCMQOcfIx7i11R59we3m4ZKsiJ0u24oEhANGgSfryNK/x6fMdo=', 'admin', '2026-11-21 20:27:35', 1, 0, NULL, '2026-11-21 20:27:35'),
('1111-1111', 'Ralph', NULL, 'Artss', NULL, '2006-07-03', 'Purok 3', 'Marcos', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', 'matyo@gmail.com', 'Matyoboiss', '$2y$10$9jHui4Gdfwjvn/vYPy9yIOr3tSOne28WEZOK/0H37A3NrNQLZRU9m', '1111-111223', 'Marcos', NULL, NULL, 'resident', '2026-11-18 11:27:42', 1, 0, NULL, '2026-11-18 11:27:42'),
('1204-1292', 'Boknoy', NULL, 'Taloytoy', NULL, '2005-01-06', 'Purok 2', 'Marcos', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', 'hallrush355@gmail.com', 'boknoyni', '$2y$10$Ng9vVBFN0Hm32Q9ntSB.wO8wIKibMfYqnS/F4nrBFE/3MfZxCQUza', '2020-241244', 'Marcos', NULL, NULL, 'resident', '2026-11-24 21:57:24', 1, 3, '2026-11-24 22:01:31', '2026-11-24 21:57:24'),
('2222-1221', 'Matyo', NULL, 'Boi', NULL, '2003-11-11', 'Purok 2', 'Marcos', 'Magallanes', 'Agusan Del Norte', 'Philippines', '8604', 'matyoboi67@gmail.com', 'matyoni', '$2y$10$8the6ppriPrTTE5/Eut6ROi3.BXcjE2SyAFOQesee7GiZZCQCNBP.', '2222-222322', 'Marcos', NULL, NULL, 'resident', '2026-11-26 08:55:33', 1, 2, NULL, '2026-11-26 08:55:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_event_time` (`event_type`,`created_at`),
  ADD KEY `idx_activity_ip_time` (`ip_address`,`created_at`),
  ADD KEY `idx_activity_user_time` (`user_id`,`created_at`);

--
-- Indexes for table `ip_blocks`
--
ALTER TABLE `ip_blocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ip_blocks_ip` (`ip_address`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_history`
--
ALTER TABLE `password_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pwdhist_user_time` (`user_id`,`created_at`);

--
-- Indexes for table `security_answers`
--
ALTER TABLE `security_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_security_answers_q` (`user_id`,`question_id`);

--
-- Indexes for table `security_flags`
--
ALTER TABLE `security_flags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_flag_per_day` (`pattern_type`,`target`,`flagged_date`);

--
-- Indexes for table `tips`
--
ALTER TABLE `tips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tips_reference` (`reference_code`),
  ADD KEY `idx_tips_user` (`user_id`,`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_number`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_resident_cert` (`resident_certificate_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=248;

--
-- AUTO_INCREMENT for table `ip_blocks`
--
ALTER TABLE `ip_blocks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `password_history`
--
ALTER TABLE `password_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `security_answers`
--
ALTER TABLE `security_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `security_flags`
--
ALTER TABLE `security_flags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tips`
--
ALTER TABLE `tips`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `otps`
--
ALTER TABLE `otps`
  ADD CONSTRAINT `otps_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_number`) ON DELETE CASCADE;

--
-- Constraints for table `password_history`
--
ALTER TABLE `password_history`
  ADD CONSTRAINT `password_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_number`) ON DELETE CASCADE;

--
-- Constraints for table `security_answers`
--
ALTER TABLE `security_answers`
  ADD CONSTRAINT `security_answers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_number`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
