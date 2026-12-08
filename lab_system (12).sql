-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 11, 2026 at 05:58 PM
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
-- Database: `lab_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `analysts`
--

CREATE TABLE `analysts` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `first_name` varchar(80) DEFAULT NULL,
  `father_name` varchar(80) DEFAULT NULL,
  `mother_name` varchar(80) DEFAULT NULL,
  `last_name` varchar(80) DEFAULT NULL,
  `username` varchar(60) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `commission_percent` int(11) NOT NULL DEFAULT 0,
  `can_visit_outside` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'هل يمكنه الذهاب خارج العيادة',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_on_leave` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `qualification` enum('دبلوم','بكلوريوس','ماجستير','دكتوراه') DEFAULT 'بكلوريوس',
  `university` varchar(255) DEFAULT NULL,
  `birth_day` int(11) DEFAULT NULL,
  `birth_month` int(11) DEFAULT NULL,
  `birth_year` int(11) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `has_experience` enum('نعم','لا') DEFAULT 'لا',
  `experience_years` int(11) DEFAULT 0,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `analysts`
--

INSERT INTO `analysts` (`id`, `name`, `first_name`, `father_name`, `mother_name`, `last_name`, `username`, `password_hash`, `commission_percent`, `can_visit_outside`, `is_active`, `is_on_leave`, `created_at`, `updated_at`, `qualification`, `university`, `birth_day`, `birth_month`, `birth_year`, `address`, `has_experience`, `experience_years`, `is_deleted`) VALUES
(1, 'د. أحمد خالد العلي', 'أحمد', 'خالد', 'فاطمة', 'العلي', 'ahmad', '$2y$12$abcdefghijklmnopqrstuv', 10, 1, 0, 1, '2026-03-17 05:58:58', '2026-04-11 18:33:37', 'دكتوراه', 'جامعة بغداد', 15, 3, 1980, 'المنصور, بغداد', 'نعم', 15, 0),
(2, 'سارة جاسم ليلى الربيعي', 'سارة', 'جاسم', 'ليلى', 'الربيعي', 'sss', '$2y$12$YTAU9lQKaaKp0yJrZLNSyOeuSLG9icQehMvoPYaObxwtUyT53wEuq', 8, 1, 0, 1, '2026-03-17 05:58:58', '2026-04-11 18:37:55', 'ماجستير', 'جامعة المستنصرية', 22, 7, 1985, 'الكرادة, بغداد', 'نعم', 10, 0),
(3, 'علي حسين زينب البياتي', 'علي', 'حسين', 'زينب', 'البياتي', 'ali', '$2y$12$X6haRGKmYDyBTbZB5Dc9E.DQII6EBunmuf5p4gCrPwNy5YuoZzJLy', 5, 0, 1, 0, '2026-03-17 05:58:58', '2026-04-10 16:18:27', 'بكلوريوس', 'جامعة النهرين', 10, 11, 1990, 'الاعظمية, بغداد', 'لا', 0, 0),
(4, 'أ. ميساء عادل الجبوري', 'ميساء', 'عادل', 'نوال', 'الجبوري', 'maysa', '$2y$12$abcdefghijklmnopqrstuv', 7, 1, 0, 0, '2026-03-17 05:58:58', '2026-04-11 13:44:29', 'ماجستير', 'جامعة تكريت', 5, 2, 1988, 'الموصل', 'نعم', 8, 0),
(5, 'سلمان حيدر ناجي الانباري', 'سلمان', 'حيدر', 'ناجي', 'الانباري', 'salman', '$2y$12$.5oxDtU32XtGjntRsti9w..i3lpFdz07dQkUwZ2rkL8cnLXwz3SGe', 5, 0, 1, 0, '2026-03-17 05:58:58', '2026-04-11 18:53:02', 'دبلوم', 'جامعة التقنية الوسطى', 1, 7, 2006, 'بغداد', 'نعم', 10, 0),
(6, 'د.حسن حيدر ناجي الانباري', 'د.حسن', 'حيدر', 'ناجي', 'الانباري', 'hassan', '$2y$12$aBYxboJaJtGQg2x9hA3BLO5A4SDnF/7L/V6rdYwFz6SpcYWuNedDu', 0, 1, 1, 0, '2026-04-10 16:15:23', '2026-04-11 18:49:19', 'دبلوم', 'جامعة بغداد', 1, 7, 2006, 'حي اور', 'نعم', 7, 0),
(7, 'منار علي شيال الجبوري', 'منار', 'علي', 'شيال', 'الجبوري', 'manar', '$2y$12$lWrR0lDDui1pUI9UzGluDeaH/RU9Kuc4CIZLcbODTzVvr3rctdGp.', 0, 0, 1, 0, '2026-04-10 19:52:15', '2026-04-11 16:31:29', 'ماجستير', 'معهد الاداره', 4, 10, 2005, 'بغداد حي اور', 'نعم', 10, 0),
(8, 'كرار حيدر ناجي الانباري', 'كرار', 'حيدر', 'ناجي', 'الانباري', 'kk', '$2y$12$mGbTrb1inMoGM80QxcETNehv.xB9Sc3nqExeXL6sx01e4LFr8pyIe', 0, 0, 0, 0, '2026-04-11 13:29:40', '2026-04-11 16:31:15', 'بكلوريوس', 'المستنصريه', 1, 7, 2006, 'بغداد حي اور', 'لا', 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `analyst_monthly_incentives`
--

CREATE TABLE `analyst_monthly_incentives` (
  `id` int(10) UNSIGNED NOT NULL,
  `month_key` char(7) NOT NULL,
  `analyst_id` int(10) UNSIGNED NOT NULL,
  `analyst_name` varchar(255) NOT NULL,
  `income_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `materials_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `operation_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `net_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `incentive_percent` decimal(8,2) NOT NULL DEFAULT 0.00,
  `incentive_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `analyst_monthly_incentives`
--

INSERT INTO `analyst_monthly_incentives` (`id`, `month_key`, `analyst_id`, `analyst_name`, `income_total`, `materials_total`, `operation_total`, `net_total`, `incentive_percent`, `incentive_amount`, `is_locked`, `created_at`, `updated_at`) VALUES
(1, '2026-03', 1, 'د. أحمد خالد العلي', 180000.00, 29.98, 634.00, 179970.02, 10.00, 17997.00, 0, '2026-03-19 19:57:28', '2026-03-19 19:57:28'),
(2, '2026-03', 2, 'د. سارة جاسم الربيعي', 140000.00, 44.97, 951.00, 139955.03, 8.00, 11196.40, 0, '2026-03-19 19:57:28', '2026-03-19 19:57:28'),
(3, '2026-03', 3, 'م. علي حسين البياتي', 66000.00, 0.00, 0.00, 66000.00, 5.00, 3300.00, 0, '2026-03-19 19:57:28', '2026-03-19 19:57:28'),
(4, '2026-03', 4, 'أ. ميساء عادل الجبوري', 108000.00, 14.99, 317.00, 107985.01, 7.00, 7558.95, 0, '2026-03-19 19:57:28', '2026-03-19 19:57:28'),
(5, '2026-03', 5, 'حسام كريم نادية النجار', 200000.00, 14.99, 317.00, 199985.01, 5.00, 9999.25, 0, '2026-03-19 19:57:28', '2026-03-19 19:57:28');

-- --------------------------------------------------------

--
-- Table structure for table `analyst_targets`
--

CREATE TABLE `analyst_targets` (
  `id` int(11) NOT NULL,
  `analyst_id` int(11) NOT NULL,
  `target_month` varchar(7) NOT NULL COMMENT 'بصيغة YYYY-MM',
  `base_salary` decimal(10,2) NOT NULL DEFAULT 0.00,
  `target_tests` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `analyst_targets`
--

INSERT INTO `analyst_targets` (`id`, `analyst_id`, `target_month`, `base_salary`, `target_tests`, `updated_at`) VALUES
(1, 2, '2026-03', 100.00, 10, '2026-03-28 20:56:03'),
(2, 4, '2026-03', 100.00, 10, '2026-03-28 20:56:03'),
(3, 5, '2026-03', 10.00, 10, '2026-03-28 20:56:03'),
(13, 6, '2026-03', 0.00, 0, '2026-03-14 22:22:05'),
(14, 1, '2026-03', 100.00, 10, '2026-03-28 20:56:03'),
(16, 3, '2026-03', 100.00, 10, '2026-03-28 20:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_tracking`
--

CREATE TABLE `attendance_tracking` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `expected_date` date NOT NULL,
  `actual_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'booked' COMMENT 'booked/attended/no_show',
  `marked_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_tracking`
--

INSERT INTO `attendance_tracking` (`id`, `booking_id`, `expected_date`, `actual_date`, `status`, `marked_at`, `created_at`, `updated_at`) VALUES
(1, 18, '2026-03-16', '2026-03-20', 'attended', '2026-03-20 12:31:34', '2026-03-20 14:26:26', '2026-03-20 14:31:34'),
(4, 8, '2026-03-06', '2026-03-20', 'attended', '2026-03-20 12:26:51', '2026-03-20 14:26:51', '2026-03-20 14:26:51'),
(7, 33, '2026-03-26', '2026-03-26', 'attended', '2026-03-26 22:13:46', '2026-03-27 00:07:22', '2026-03-27 00:13:46'),
(13, 32, '2026-03-26', NULL, 'no_show', '2026-03-26 22:15:27', '2026-03-27 00:11:46', '2026-03-27 00:15:27'),
(16, 34, '2026-03-26', NULL, 'booked', NULL, '2026-03-27 00:31:26', '2026-03-27 00:31:26'),
(17, 35, '2026-03-28', '2026-03-28', 'attended', '2026-03-28 22:02:51', '2026-03-29 00:02:23', '2026-03-29 00:02:51'),
(19, 36, '2026-04-08', NULL, 'booked', NULL, '2026-04-08 01:27:51', '2026-04-08 01:27:51'),
(20, 37, '2026-04-08', NULL, 'booked', NULL, '2026-04-08 02:35:36', '2026-04-08 02:35:36'),
(21, 38, '2026-04-08', NULL, 'booked', NULL, '2026-04-08 02:38:40', '2026-04-08 02:38:40'),
(22, 39, '2026-04-08', NULL, 'booked', NULL, '2026-04-08 02:47:18', '2026-04-08 02:47:18'),
(23, 40, '2026-04-10', NULL, 'booked', NULL, '2026-04-10 16:38:15', '2026-04-10 16:38:15'),
(24, 41, '2026-04-10', '2026-04-10', 'attended', '2026-04-10 19:21:39', '2026-04-10 16:41:09', '2026-04-10 20:21:39'),
(25, 42, '2026-04-10', '2026-04-10', 'attended', '2026-04-10 19:20:17', '2026-04-10 20:15:50', '2026-04-10 20:20:17'),
(29, 43, '2026-04-10', NULL, 'booked', NULL, '2026-04-10 22:34:31', '2026-04-10 22:34:31'),
(30, 44, '2026-04-10', NULL, 'booked', NULL, '2026-04-10 22:51:23', '2026-04-10 22:51:23'),
(31, 45, '2026-04-11', '2026-04-11', 'attended', '2026-04-11 11:29:05', '2026-04-11 12:15:53', '2026-04-11 12:29:05'),
(33, 46, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 12:27:39', '2026-04-11 12:27:39'),
(36, 47, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 12:37:50', '2026-04-11 12:37:50'),
(37, 48, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 12:47:18', '2026-04-11 12:47:18'),
(38, 49, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 12:56:46', '2026-04-11 12:56:46'),
(39, 50, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 13:04:59', '2026-04-11 13:04:59'),
(40, 51, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 13:17:28', '2026-04-11 13:17:28'),
(41, 52, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 13:33:28', '2026-04-11 13:33:28'),
(42, 53, '2026-04-11', '2026-04-11', 'attended', '2026-04-11 12:53:03', '2026-04-11 13:34:11', '2026-04-11 13:53:03'),
(44, 54, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 16:14:08', '2026-04-11 16:14:08'),
(45, 55, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 16:30:32', '2026-04-11 16:30:32'),
(46, 56, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 17:54:55', '2026-04-11 17:54:55'),
(47, 57, '2026-04-11', NULL, 'no_show', '2026-04-11 17:25:51', '2026-04-11 18:13:52', '2026-04-11 18:25:51'),
(50, 58, '2026-04-11', NULL, 'booked', NULL, '2026-04-11 18:50:15', '2026-04-11 18:50:15');

-- --------------------------------------------------------

--
-- Table structure for table `barcodes`
--

CREATE TABLE `barcodes` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `barcode_text` varchar(60) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barcodes`
--

INSERT INTO `barcodes` (`id`, `booking_id`, `barcode_text`, `created_at`) VALUES
(1, 1, 'BC-100001', '2026-03-17 05:59:39'),
(2, 2, 'BC-100002', '2026-03-17 05:59:39'),
(3, 3, 'BC-100003', '2026-03-17 05:59:39'),
(4, 4, 'BC-100004', '2026-03-17 05:59:39'),
(5, 5, 'BC-100005', '2026-03-17 05:59:39'),
(6, 6, 'BC-100006', '2026-03-17 05:59:39'),
(7, 7, 'BC-100007', '2026-03-17 05:59:39'),
(8, 8, 'BC-100008', '2026-03-17 05:59:39'),
(9, 9, 'BC-100009', '2026-03-17 05:59:39'),
(10, 10, 'BC-100010', '2026-03-17 05:59:39'),
(11, 11, 'BC-100011', '2026-03-17 05:59:39'),
(12, 12, 'BC-100012', '2026-03-17 05:59:39'),
(13, 13, 'BC-100013', '2026-03-17 05:59:39'),
(14, 14, 'BC-100014', '2026-03-17 05:59:39'),
(15, 15, 'BC-100015', '2026-03-17 05:59:39'),
(16, 16, 'BC-100016', '2026-03-17 05:59:39'),
(17, 17, 'BC-100017', '2026-03-17 05:59:39'),
(18, 18, 'BC-100018', '2026-03-17 05:59:39'),
(19, 19, 'BC-100019', '2026-03-17 05:59:39'),
(20, 20, 'BC-100020', '2026-03-17 05:59:39'),
(21, 21, 'BC-705129', '2026-03-17 06:24:41'),
(22, 22, 'BC-932800', '2026-03-20 14:55:24'),
(23, 23, 'BC-672442', '2026-03-20 15:03:24'),
(24, 24, 'BC-521418', '2026-03-20 16:27:00'),
(25, 25, 'BC-944451', '2026-03-20 16:58:14'),
(26, 26, 'BC-382124', '2026-03-20 17:15:41'),
(27, 27, 'BC-912786', '2026-03-20 17:37:26'),
(28, 28, 'BC-678306', '2026-03-20 20:12:22'),
(29, 29, 'BC-305039', '2026-03-26 23:50:10'),
(30, 30, 'BC-731522', '2026-03-26 23:51:39'),
(31, 31, 'BC-531986', '2026-03-26 23:55:35'),
(32, 32, 'BC-078788', '2026-03-27 00:00:22'),
(33, 33, 'BC-471671', '2026-03-27 00:05:22'),
(34, 34, 'BC-948659', '2026-03-27 00:31:26'),
(35, 35, 'BC-329460', '2026-03-29 00:02:23'),
(36, 36, 'BC-335732', '2026-04-08 01:27:51'),
(37, 37, 'BC-832792', '2026-04-08 02:35:36'),
(38, 38, 'BC-361155', '2026-04-08 02:38:40'),
(39, 39, 'BC-085963', '2026-04-08 02:47:18'),
(40, 40, 'BC-205706', '2026-04-10 16:38:15'),
(41, 41, 'BC-934642', '2026-04-10 16:41:09'),
(42, 42, 'BC-082105', '2026-04-10 20:15:50'),
(43, 43, 'BC-194081', '2026-04-10 22:34:31'),
(44, 44, 'BC-587821', '2026-04-10 22:51:23'),
(45, 45, 'BC-399895', '2026-04-11 12:15:53'),
(46, 46, 'BC-952594', '2026-04-11 12:27:39'),
(47, 47, 'BC-351772', '2026-04-11 12:37:50'),
(48, 48, 'BC-234912', '2026-04-11 12:47:18'),
(49, 49, 'BC-244516', '2026-04-11 12:56:46'),
(50, 50, 'BC-404086', '2026-04-11 13:04:59'),
(51, 51, 'BC-331442', '2026-04-11 13:17:28'),
(52, 52, 'BC-207643', '2026-04-11 13:33:28'),
(53, 53, 'BC-132308', '2026-04-11 13:34:11'),
(54, 54, 'BC-154194', '2026-04-11 16:14:08'),
(55, 55, 'BC-277319', '2026-04-11 16:30:32'),
(56, 56, 'BC-151102', '2026-04-11 17:54:55'),
(57, 57, 'BC-450674', '2026-04-11 18:13:52'),
(58, 58, 'BC-339632', '2026-04-11 18:50:15');

-- --------------------------------------------------------

--
-- Table structure for table `barcode_print_logs`
--

CREATE TABLE `barcode_print_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `analyst_id` int(10) UNSIGNED DEFAULT NULL,
  `printed_by_role` varchar(20) NOT NULL DEFAULT 'analyst',
  `printed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barcode_print_logs`
--

INSERT INTO `barcode_print_logs` (`id`, `booking_id`, `analyst_id`, `printed_by_role`, `printed_at`) VALUES
(24, 1, 1, 'analyst', '2026-03-01 14:05:00'),
(25, 2, 2, 'analyst', '2026-03-01 15:10:00'),
(26, 3, 3, 'analyst', '2026-03-02 16:05:00'),
(27, 5, 5, 'analyst', '2026-03-03 14:35:00'),
(28, 7, 2, 'analyst', '2026-03-05 13:05:00'),
(29, 9, 4, 'analyst', '2026-03-07 15:50:00'),
(30, 27, 3, 'analyst', '2026-03-20 19:11:50'),
(31, 26, 3, 'analyst', '2026-03-20 19:33:15'),
(32, 33, 3, 'analyst', '2026-03-27 00:05:58'),
(33, 35, 3, 'analyst', '2026-03-29 00:03:06'),
(34, 36, 3, 'analyst', '2026-04-08 01:29:40'),
(35, 45, 3, 'analyst', '2026-04-11 12:25:23'),
(36, 46, 3, 'analyst', '2026-04-11 12:28:36'),
(37, 47, 3, 'analyst', '2026-04-11 12:38:41'),
(38, 47, 3, 'analyst', '2026-04-11 12:38:47'),
(39, 47, 3, 'analyst', '2026-04-11 12:38:52'),
(40, 48, 3, 'analyst', '2026-04-11 12:48:15'),
(41, 49, 3, 'analyst', '2026-04-11 12:57:25'),
(42, 49, 3, 'analyst', '2026-04-11 12:57:42'),
(43, 49, 3, 'analyst', '2026-04-11 13:03:18'),
(44, 50, 3, 'analyst', '2026-04-11 13:06:06'),
(45, 50, 3, 'analyst', '2026-04-11 13:07:25'),
(46, 50, 3, 'analyst', '2026-04-11 13:09:13'),
(47, 51, 3, 'analyst', '2026-04-11 13:18:56'),
(48, 53, 3, 'analyst', '2026-04-11 13:54:18'),
(49, 55, 3, 'analyst', '2026-04-11 16:32:28'),
(50, 56, 3, 'analyst', '2026-04-11 17:55:41'),
(51, 56, 3, 'analyst', '2026-04-11 18:00:54'),
(52, 56, 3, 'analyst', '2026-04-11 18:01:05'),
(53, 56, 3, 'analyst', '2026-04-11 18:01:42'),
(54, 57, 2, 'analyst', '2026-04-11 18:15:02'),
(55, 57, 2, 'analyst', '2026-04-11 18:21:12'),
(56, 57, 2, 'analyst', '2026-04-11 18:25:15'),
(57, 57, 2, 'analyst', '2026-04-11 18:25:28'),
(58, 58, 3, 'analyst', '2026-04-11 18:55:38'),
(59, 58, 3, 'analyst', '2026-04-11 18:55:56'),
(60, 58, 3, 'analyst', '2026-04-11 18:56:06'),
(61, 58, 3, 'analyst', '2026-04-11 18:56:47');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `uf_code` varchar(60) DEFAULT NULL,
  `barcode_text` varchar(60) DEFAULT NULL,
  `report_key` varchar(64) DEFAULT NULL,
  `barcode_url` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT 'male',
  `analyst_id` int(10) UNSIGNED NOT NULL COMMENT 'المحلل الداخلي',
  `analyst_outside_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'المحلل الخارجي إن وجد',
  `outside_analyst_name` varchar(255) DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `visit_day` int(11) NOT NULL,
  `visit_time` varchar(10) NOT NULL,
  `draw_place` varchar(20) DEFAULT 'inside' COMMENT 'inside/outside',
  `prev_patient` tinyint(1) NOT NULL DEFAULT 0,
  `subtotal` int(11) NOT NULL DEFAULT 0 COMMENT 'مجموع الفحوصات',
  `outside_draw_price` int(11) NOT NULL DEFAULT 0,
  `total_before_discount` int(11) NOT NULL DEFAULT 0,
  `outside_fee` int(11) NOT NULL DEFAULT 0 COMMENT 'رسم السحب الخارجي',
  `discount_percent` int(11) NOT NULL DEFAULT 0 COMMENT 'خصم الصور 0-100',
  `total` int(11) NOT NULL DEFAULT 0 COMMENT 'السعر النهائي',
  `status` varchar(20) DEFAULT 'draft' COMMENT 'draft/finalized/printed/cancelled',
  `has_previous_record` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'هل للمريض سجل سابق',
  `previous_visits_count` int(11) NOT NULL DEFAULT 0,
  `images_count` int(11) NOT NULL DEFAULT 0,
  `images_discount_percent` int(11) NOT NULL DEFAULT 0,
  `attendance_status` varchar(20) DEFAULT 'booked' COMMENT 'booked/attended/no_show',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `finalized_at` datetime DEFAULT NULL,
  `printed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `barcode_value` varchar(100) DEFAULT NULL,
  `barcode_token` varchar(100) DEFAULT NULL,
  `final_report_token` varchar(100) DEFAULT NULL,
  `visit_month` tinyint(3) UNSIGNED DEFAULT NULL,
  `visit_year` smallint(5) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `uf_code`, `barcode_text`, `report_key`, `barcode_url`, `full_name`, `phone`, `birth_date`, `gender`, `analyst_id`, `analyst_outside_id`, `outside_analyst_name`, `visit_date`, `visit_day`, `visit_time`, `draw_place`, `prev_patient`, `subtotal`, `outside_draw_price`, `total_before_discount`, `outside_fee`, `discount_percent`, `total`, `status`, `has_previous_record`, `previous_visits_count`, `images_count`, `images_discount_percent`, `attendance_status`, `created_at`, `finalized_at`, `printed_at`, `cancelled_at`, `cancel_reason`, `updated_at`, `barcode_value`, `barcode_token`, `final_report_token`, `visit_month`, `visit_year`) VALUES
(1, 'UF-260301-1234', 'BC-100001', NULL, NULL, 'محمد جاسم العاني', '07701234567', '1985-05-15', 'male', 1, NULL, NULL, '2026-03-01', 0, '09:30', 'inside', 0, 15000, 0, 0, 0, 0, 15000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-01 08:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(2, 'UF-260301-2345', 'BC-100002', NULL, NULL, 'فاطمة علي الحمداني', '07802345678', '1990-10-22', 'female', 2, NULL, NULL, '2026-03-01', 0, '10:15', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'finalized', 0, 0, 0, 0, 'booked', '2026-03-01 09:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(3, 'UF-260302-3456', 'BC-100003', NULL, NULL, 'أحمد سعيد الجبوري', '07703456789', '1982-03-10', 'male', 3, NULL, NULL, '2026-03-02', 0, '11:00', 'outside', 0, 33000, 0, 0, 0, 0, 33000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-02 10:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(4, 'UF-260302-4567', 'BC-100004', NULL, NULL, 'نور هادي الربيعي', '07904567890', '1995-07-18', 'female', 4, NULL, NULL, '2026-03-02', 0, '12:30', 'inside', 0, 18000, 0, 0, 0, 0, 18000, 'cancelled', 0, 0, 0, 0, 'booked', '2026-03-02 11:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(5, 'UF-260303-5678', 'BC-100005', NULL, NULL, 'حسين كريم الأسدي', '07805678901', '1988-12-01', 'male', 5, NULL, NULL, '2026-03-03', 0, '09:45', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-03 08:45:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(6, 'UF-260304-6789', 'BC-100006', NULL, NULL, 'زينب عباس العبيدي', '07706789012', '1992-09-14', 'female', 1, NULL, NULL, '2026-03-04', 0, '14:00', 'outside', 0, 30000, 0, 0, 0, 0, 30000, 'finalized', 0, 0, 0, 0, 'booked', '2026-03-04 13:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(7, 'UF-260305-7890', 'BC-100007', NULL, NULL, 'علي ناصر التميمي', '07807890123', '1980-11-23', 'male', 2, NULL, NULL, '2026-03-05', 0, '08:15', 'inside', 0, 15000, 0, 0, 0, 0, 15000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-05 07:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(8, 'UF-260306-8901', 'BC-100008', NULL, NULL, 'منار صباح البياتي', '07908901234', '1998-04-09', 'female', 3, NULL, NULL, '2026-03-06', 0, '13:30', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-06 12:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(9, 'UF-260307-9012', 'BC-100009', NULL, NULL, 'محمود إبراهيم الحسني', '07709012345', '1975-08-30', 'male', 4, NULL, NULL, '2026-03-07', 0, '10:00', 'outside', 0, 18000, 0, 0, 0, 0, 18000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-07 09:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(10, 'UF-260308-0123', 'BC-100010', NULL, NULL, 'أسماء خالد النقاش', '07810123456', '1987-06-05', 'female', 5, NULL, NULL, '2026-03-08', 0, '11:45', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'finalized', 0, 0, 0, 0, 'booked', '2026-03-08 10:45:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(11, 'UF-260309-1235', 'BC-100011', NULL, NULL, 'رعد جمال الجبوري', '07911234567', '1983-02-17', 'male', 1, NULL, NULL, '2026-03-09', 0, '09:00', 'inside', 0, 15000, 0, 0, 0, 0, 15000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-09 08:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(12, 'UF-260310-2346', 'BC-100012', NULL, NULL, 'هبة عادل الحمداني', '07712345678', '1996-12-25', 'female', 2, NULL, NULL, '2026-03-10', 0, '12:15', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-10 11:15:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(13, 'UF-260311-3457', 'BC-100013', NULL, NULL, 'قصي منذر السامرائي', '07813456789', '1981-01-09', 'male', 3, NULL, NULL, '2026-03-11', 0, '08:30', 'outside', 0, 33000, 0, 0, 0, 0, 33000, 'cancelled', 0, 0, 0, 0, 'booked', '2026-03-11 07:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(14, 'UF-260312-4568', 'BC-100014', NULL, NULL, 'رنا فيصل العاني', '07914567890', '1993-04-12', 'female', 4, NULL, NULL, '2026-03-12', 0, '13:45', 'inside', 0, 18000, 0, 0, 0, 0, 18000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-12 12:45:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(15, 'UF-260313-5679', 'BC-100015', NULL, NULL, 'مازن صالح العلي', '07715678901', '1986-07-19', 'male', 5, NULL, NULL, '2026-03-13', 0, '10:30', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'finalized', 0, 0, 0, 0, 'booked', '2026-03-13 09:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(16, 'UF-260314-6780', 'BC-100016', NULL, NULL, 'سارة نوري القزاز', '07816789012', '1990-11-03', 'female', 1, NULL, NULL, '2026-03-14', 0, '14:30', 'outside', 0, 30000, 0, 0, 0, 0, 30000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-14 13:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(17, 'UF-260315-7891', 'BC-100017', NULL, NULL, 'حيدر رشيد الموسوي', '07917890123', '1984-09-21', 'male', 2, NULL, NULL, '2026-03-15', 0, '09:15', 'inside', 0, 15000, 0, 0, 0, 0, 15000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-15 08:15:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(18, 'UF-260316-8902', 'BC-100018', NULL, NULL, 'أمل جبار الزبيدي', '07718901234', '1997-02-28', 'female', 3, NULL, NULL, '2026-03-16', 0, '11:30', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-16 10:30:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(19, 'UF-260317-9013', 'BC-100019', NULL, NULL, 'عمار فوزي البصري', '07819012345', '1978-05-07', 'male', 4, NULL, NULL, '2026-03-17', 0, '08:45', 'outside', 0, 18000, 0, 0, 0, 0, 18000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-17 07:45:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(20, 'UF-260318-0124', 'BC-100020', NULL, NULL, 'ابتسام كاظم الجابري', '07920123456', '1989-10-16', 'female', 5, NULL, NULL, '2026-03-18', 0, '12:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'finalized', 0, 0, 0, 0, 'booked', '2026-03-18 11:00:00', NULL, NULL, NULL, NULL, '2026-03-17 05:59:24', NULL, NULL, NULL, NULL, NULL),
(21, 'UF-260317-8443', 'BC-705129', NULL, NULL, 'سلمان حيدر ناجي سلمان', '07738473208', '2006-07-01', 'male', 5, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 35000, 0, 0, 0, 0, 35000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-17 06:24:41', NULL, NULL, NULL, NULL, '2026-03-17 06:24:41', NULL, NULL, NULL, NULL, NULL),
(22, 'UF-260320-8795', 'BC-932800', NULL, NULL, 'salman haider naji alnbary', '07738473208', '2006-07-01', 'male', 5, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-20 14:55:24', NULL, NULL, NULL, NULL, '2026-03-20 14:55:24', NULL, NULL, NULL, NULL, NULL),
(23, 'UF-260320-2117', 'BC-672442', NULL, NULL, 'حسن حيدر ناجي الانباري', '07111111111', '2006-07-01', 'male', 5, NULL, NULL, NULL, 1, '12:15', 'inside', 0, 35000, 0, 0, 0, 0, 35000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-20 15:03:24', NULL, NULL, NULL, NULL, '2026-03-20 15:03:24', NULL, NULL, NULL, NULL, NULL),
(24, 'UF-260320-4371', 'BC-521418', NULL, NULL, 'حسين حيدر ناجي الانباري', '07738473208', '2012-08-01', 'male', 5, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-20 16:27:00', NULL, NULL, NULL, NULL, '2026-03-20 16:27:00', NULL, NULL, NULL, NULL, NULL),
(25, 'UF-260320-4094', 'BC-944451', NULL, NULL, 'حيدر ناجي سلمان الانباري', '07738473208', '1970-08-08', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-20 16:58:14', NULL, NULL, NULL, NULL, '2026-03-20 16:58:14', NULL, NULL, NULL, NULL, NULL),
(26, 'UF-260320-9298', 'BC-382124', NULL, NULL, 'علي ثامر محمد العكيلي', '07738473208', '2011-08-16', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 35000, 0, 0, 0, 0, 35000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-20 17:15:41', NULL, '2026-03-20 19:33:15', NULL, NULL, '2026-03-20 19:33:15', NULL, NULL, NULL, NULL, NULL),
(27, 'UF-260320-2828', 'BC-912786', NULL, NULL, 'علي ماهر ثامر الانباري', '07516200199', '2008-03-08', 'male', 3, NULL, NULL, NULL, 1, '11:30', 'inside', 0, 25000, 0, 0, 0, 10, 22500, 'printed', 0, 0, 0, 0, 'booked', '2026-03-20 17:37:26', NULL, '2026-03-20 19:11:50', NULL, NULL, '2026-03-20 19:11:50', NULL, NULL, NULL, NULL, NULL),
(28, 'UF-260320-8885', 'BC-678306', NULL, NULL, 'هبه امجد محمد العكيلي', '07738473208', '1956-01-01', 'male', 3, NULL, NULL, NULL, 1, '11:45', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-20 20:12:22', NULL, NULL, NULL, NULL, '2026-03-20 20:12:22', NULL, NULL, NULL, NULL, NULL),
(29, 'UF-260326-8216', 'BC-305039', NULL, NULL, 'سلمان حيدر ناجي الانباري', '07738473208', '2011-11-06', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 10000, 0, 0, 0, 0, 10000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-26 23:50:10', NULL, NULL, NULL, NULL, '2026-03-26 23:50:10', NULL, NULL, NULL, NULL, NULL),
(30, 'UF-260326-8046', 'BC-731522', NULL, NULL, 'سلمان حيدر ناجي الانباري', '07738473208', '2012-11-15', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 10000, 0, 0, 0, 0, 10000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-26 23:51:39', NULL, NULL, NULL, NULL, '2026-03-26 23:51:39', NULL, NULL, NULL, NULL, NULL),
(31, 'UF-260326-7867', 'BC-531986', NULL, NULL, 'ss ss ss ss', '07738473208', '2012-11-14', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-26 23:55:35', NULL, NULL, NULL, NULL, '2026-03-26 23:55:35', NULL, NULL, NULL, NULL, NULL),
(32, 'UF-260326-7503', 'BC-078788', NULL, NULL, 'حيدر ناجي سلمان الانباري', '07738473208', '2009-09-12', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'cancelled', 0, 0, 0, 0, 'booked', '2026-03-27 00:00:22', NULL, NULL, NULL, 'الاسباب خاصه', '2026-03-27 00:15:45', NULL, NULL, NULL, NULL, NULL),
(33, 'UF-260326-6985', 'BC-471671', NULL, NULL, 'salman haider naji alnbary', '07738473208', '2009-07-13', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 100, 0, 'printed', 0, 0, 0, 0, 'booked', '2026-03-27 00:05:22', NULL, '2026-03-27 00:05:58', NULL, NULL, '2026-03-27 00:05:58', NULL, NULL, NULL, NULL, NULL),
(34, 'UF-260326-2553', 'BC-948659', NULL, NULL, 'شهد احمد محمد المدري شنو', '07738473208', '2015-08-11', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'draft', 0, 0, 0, 0, 'booked', '2026-03-27 00:31:26', NULL, NULL, NULL, NULL, '2026-03-27 00:31:26', NULL, NULL, NULL, NULL, NULL),
(35, 'UF-260328-2211', 'BC-329460', NULL, NULL, 'بنين ماهر ثامر الانباري', '07738473208', '2009-01-01', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 15000, 0, 0, 0, 0, 15000, 'printed', 0, 0, 0, 0, 'booked', '2026-03-29 00:02:23', NULL, '2026-03-29 00:03:06', NULL, NULL, '2026-03-29 00:03:06', NULL, NULL, NULL, NULL, NULL),
(36, 'UF-260408-4298', 'BC-335732', NULL, NULL, 'ali haider naji a;nbary', '07738473208', '2008-05-12', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 35000, 0, 0, 0, 0, 35000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-08 01:27:51', NULL, '2026-04-08 01:29:40', NULL, NULL, '2026-04-08 01:29:40', NULL, NULL, NULL, NULL, NULL),
(37, 'UF-260408-6370', 'BC-832792', NULL, NULL, 'hassam haider naji alnbary', '07738473208', '2010-03-14', 'male', 3, NULL, NULL, NULL, 1, '09:00', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-08 02:35:36', NULL, NULL, NULL, NULL, '2026-04-08 02:35:36', NULL, NULL, NULL, NULL, NULL),
(38, 'UF-260408-1937', 'BC-361155', NULL, NULL, 'علي احمد ثامر الانباري', '07738473208', '2013-09-04', 'male', 3, NULL, NULL, NULL, 1, '09:15', 'inside', 0, 60000, 0, 0, 0, 0, 54000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-08 02:38:40', NULL, NULL, NULL, NULL, '2026-04-08 02:38:40', NULL, NULL, NULL, NULL, NULL),
(39, 'UF-260408-3204', 'BC-085963', NULL, NULL, 'منار احمد مطشر العكيلي', '07738473208', '2014-05-02', 'male', 3, NULL, NULL, NULL, 1, '09:30', 'inside', 0, 18000, 0, 0, 0, 0, 18000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-08 02:47:18', NULL, NULL, NULL, NULL, '2026-04-08 02:47:18', NULL, NULL, NULL, NULL, NULL),
(40, 'UF-260410-2245', 'BC-205706', NULL, NULL, 'سلمان حيدر ناجي الانباري', '07738473208', '2010-10-11', 'male', 3, NULL, NULL, NULL, 1, '12:15', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-10 16:38:15', NULL, NULL, NULL, NULL, '2026-04-10 16:38:15', NULL, NULL, NULL, NULL, NULL),
(41, 'UF-260410-5599', 'BC-934642', NULL, NULL, 'علي كريم نايف الانباري', '07738473208', '2022-07-02', 'male', 3, NULL, NULL, NULL, 1, '12:30', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'finalized', 0, 0, 0, 0, 'booked', '2026-04-10 16:41:09', '2026-04-10 22:32:38', NULL, NULL, NULL, '2026-04-10 22:32:38', NULL, NULL, NULL, NULL, NULL),
(42, 'UF-260410-7383', 'BC-082105', NULL, NULL, 'محمد علي احمد العكيلي', '07738473208', '2009-11-12', 'male', 3, NULL, NULL, NULL, 1, '10:45', 'inside', 0, 25000, 0, 0, 0, 0, 25000, 'cancelled', 0, 0, 0, 0, 'booked', '2026-04-10 20:15:50', NULL, NULL, NULL, 'عدم الاحترام', '2026-04-10 20:20:40', NULL, NULL, NULL, NULL, NULL),
(43, 'UF-260410-7889', 'BC-194081', NULL, NULL, 'حسين ماهر ثامر الانباري', '07738473208', '2012-12-01', 'male', 6, NULL, NULL, NULL, 1, '12:00', 'inside', 0, 35000, 0, 0, 0, 0, 35000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-10 22:34:31', NULL, NULL, NULL, NULL, '2026-04-10 22:34:31', NULL, NULL, NULL, NULL, NULL),
(44, 'UF-260410-1721', 'BC-587821', NULL, NULL, 'كرار حيدر محمد العكيلي', '07738473208', '2009-09-15', 'male', 3, NULL, NULL, NULL, 1, '13:15', 'inside', 0, 10000, 0, 0, 0, 0, 10000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-10 22:51:23', NULL, NULL, NULL, NULL, '2026-04-10 22:51:23', NULL, NULL, NULL, NULL, NULL),
(45, 'UF-260411-5174', 'BC-399895', NULL, NULL, 'سلمان حيدر ناجي سلمان', '07738473208', '2009-10-16', 'male', 3, NULL, NULL, NULL, 1, '10:15', 'inside', 0, 25000, 0, 0, 0, 0, 45000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 12:15:53', '2026-04-11 12:21:00', '2026-04-11 12:25:23', NULL, NULL, '2026-04-11 12:25:23', NULL, NULL, NULL, NULL, NULL),
(46, 'UF-260411-3186', 'BC-952594', NULL, NULL, 'محمد علي ابراهيم الشويلي', '07738473208', '2009-12-15', 'male', 3, NULL, NULL, NULL, 1, '18:45', 'inside', 0, 18000, 0, 0, 0, 0, 30000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 12:27:39', '2026-04-11 12:28:34', '2026-04-11 12:28:36', NULL, NULL, '2026-04-11 12:28:36', NULL, NULL, NULL, NULL, NULL),
(47, 'UF-260411-3986', 'BC-351772', NULL, NULL, 'ام البنين عبد الحسين جاسم الشويلاوي', '07738473208', '2010-11-16', 'male', 3, NULL, NULL, NULL, 1, '09:45', 'inside', 0, 10000, 0, 0, 0, 0, 25000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 12:37:50', '2026-04-11 12:38:39', '2026-04-11 12:38:52', NULL, NULL, '2026-04-11 12:38:52', NULL, NULL, NULL, NULL, NULL),
(48, 'UF-260411-9843', 'BC-234912', NULL, NULL, 'شهد احمد محمد البهادلي', '07738473209', '2009-11-18', 'male', 3, NULL, NULL, NULL, 1, '12:00', 'inside', 0, 43000, 0, 0, 0, 0, 58000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 12:47:18', '2026-04-11 12:48:14', '2026-04-11 12:48:15', NULL, NULL, '2026-04-11 12:48:15', NULL, NULL, NULL, NULL, NULL),
(49, 'UF-260411-2679', 'BC-244516', NULL, NULL, 'يوسف عبد الزهره ناصر العكيلي', '07738473208', '2009-11-17', 'male', 3, NULL, NULL, NULL, 1, '19:15', 'inside', 0, 12000, 0, 0, 0, 0, 12000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 12:56:46', '2026-04-11 12:57:24', '2026-04-11 13:03:18', NULL, NULL, '2026-04-11 13:03:18', NULL, NULL, NULL, NULL, NULL),
(50, 'UF-260411-9030', 'BC-404086', NULL, NULL, 'عبد كريم محمد الزيرجاوي', '07738473208', '2010-10-16', 'male', 3, NULL, NULL, NULL, 1, '19:30', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 13:04:59', '2026-04-11 13:08:24', '2026-04-11 13:09:13', NULL, NULL, '2026-04-11 13:09:13', NULL, NULL, NULL, NULL, NULL),
(51, 'UF-260411-4799', 'BC-331442', NULL, NULL, 'علي جاسم مطشر العبادي', '07738473208', '2009-12-16', 'male', 3, NULL, NULL, NULL, 11, '15:15', 'inside', 0, 20000, 0, 0, 0, 0, 20000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 13:17:28', '2026-04-11 13:18:55', '2026-04-11 13:18:56', NULL, NULL, '2026-04-11 13:55:54', NULL, NULL, NULL, 4, 2026),
(52, 'UF-260411-6968', 'BC-207643', NULL, NULL, 'حسن حيدر ناجي الانباري', '07738473208', '2022-07-02', 'male', 3, NULL, NULL, NULL, 11, '09:15', 'inside', 0, 43000, 0, 0, 0, 0, 43000, 'cancelled', 0, 0, 0, 0, 'booked', '2026-04-11 13:33:28', NULL, NULL, NULL, 'بسبب التائخير', '2026-04-11 13:53:33', NULL, NULL, NULL, 4, 2026),
(53, 'UF-260411-5467', 'BC-132308', NULL, NULL, 'حسين حيدر ناجي الانباري', '07738473208', '2016-08-13', 'male', 3, NULL, NULL, NULL, 11, '09:00', 'inside', 0, 15000, 0, 0, 0, 0, 35000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 13:34:11', '2026-04-11 13:54:14', '2026-04-11 13:54:18', NULL, NULL, '2026-04-11 13:54:18', NULL, NULL, NULL, 4, 2026),
(54, 'UF-260411-2065', 'BC-154194', NULL, NULL, 'علي حسن مشطر الزبردي', '07738473208', '2024-05-05', 'male', 3, NULL, NULL, NULL, 11, '21:00', 'inside', 0, 43000, 0, 0, 0, 0, 43000, 'draft', 0, 0, 0, 0, 'booked', '2026-04-11 16:14:08', NULL, NULL, NULL, NULL, '2026-04-11 16:14:08', NULL, NULL, NULL, 4, 2026),
(55, 'UF-260411-8330', 'BC-277319', NULL, NULL, 'بنين ماهر ثامر الانباري', '07738473208', '2014-09-12', 'male', 3, NULL, NULL, NULL, 11, '09:15', 'inside', 0, 25000, 0, 0, 0, 0, 43000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 16:30:32', '2026-04-11 16:32:26', '2026-04-11 16:32:28', NULL, NULL, '2026-04-11 16:32:28', NULL, NULL, NULL, 4, 2026),
(56, 'UF-260411-2279', 'BC-151102', NULL, NULL, 'حسن احمد حميد النعومي', '07738473208', '2013-09-16', 'male', 3, NULL, NULL, NULL, 11, '09:30', 'inside', 0, 10000, 0, 0, 0, 0, 10000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 17:54:55', '2026-04-11 17:55:40', '2026-04-11 18:01:42', NULL, NULL, '2026-04-11 18:01:42', NULL, NULL, NULL, 4, 2026),
(57, 'UF-260411-9305', 'BC-450674', NULL, NULL, 'حسن احمد حميد العكيلي', '07738473288', '2016-11-07', 'male', 2, NULL, NULL, NULL, 11, '09:00', 'outside', 0, 10000, 0, 0, 10000, 25, 28500, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 18:13:52', '2026-04-11 18:25:27', '2026-04-11 18:25:28', NULL, NULL, '2026-04-11 18:25:28', NULL, NULL, NULL, 4, 2026),
(58, 'UF-260411-2559', 'BC-339632', NULL, NULL, 'سلمان حيدر ناجي سلمان', '07738479999', '2009-11-15', 'male', 3, NULL, NULL, NULL, 11, '09:45', 'inside', 0, 25000, 0, 0, 0, 40, 15000, 'printed', 0, 0, 0, 0, 'booked', '2026-04-11 18:50:15', '2026-04-11 18:55:37', '2026-04-11 18:56:47', NULL, NULL, '2026-04-11 18:56:47', NULL, NULL, NULL, 4, 2026);

-- --------------------------------------------------------

--
-- Table structure for table `booking_previous_docs`
--

CREATE TABLE `booking_previous_docs` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `doc_day` tinyint(3) UNSIGNED DEFAULT NULL,
  `doc_month` tinyint(3) UNSIGNED DEFAULT NULL,
  `doc_year` smallint(5) UNSIGNED DEFAULT NULL,
  `doc_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_previous_docs`
--

INSERT INTO `booking_previous_docs` (`id`, `booking_id`, `file_name`, `file_path`, `doc_day`, `doc_month`, `doc_year`, `doc_date`, `created_at`) VALUES
(1, 24, 'b24_20260320_142700_1_f76577cc.png', 'uploads/prev_docs/b24_20260320_142700_1_f76577cc.png', 7, 10, 2017, '2017-10-07', '2026-03-20 16:27:00'),
(2, 27, 'b27_20260320_153726_1_80c5ab29.png', 'uploads/prev_docs/b27_20260320_153726_1_80c5ab29.png', 9, 8, 2016, '2016-08-09', '2026-03-20 17:37:26'),
(3, 32, 'b32_20260326_220022_1_36cf919b.png', 'uploads/prev_docs/b32_20260326_220022_1_36cf919b.png', 1, 2, 2022, '2022-02-01', '2026-03-27 00:00:22'),
(4, 33, 'b33_20260326_220522_1_d00e3d1f.png', 'uploads/prev_docs/b33_20260326_220522_1_d00e3d1f.png', 2, 3, 2025, '2025-03-02', '2026-03-27 00:05:22'),
(5, 33, 'b33_20260326_220522_2_53f3aa0e.png', 'uploads/prev_docs/b33_20260326_220522_2_53f3aa0e.png', 2, 3, 2023, '2023-03-02', '2026-03-27 00:05:22'),
(6, 33, 'b33_20260326_220522_3_c6746e7b.png', 'uploads/prev_docs/b33_20260326_220522_3_c6746e7b.png', 3, 3, 2025, '2025-03-03', '2026-03-27 00:05:22'),
(7, 33, 'b33_20260326_220522_4_46d0257d.png', 'uploads/prev_docs/b33_20260326_220522_4_46d0257d.png', 15, 9, 2012, '2012-09-15', '2026-03-27 00:05:22'),
(8, 33, 'b33_20260326_220522_5_a25f07f6.png', 'uploads/prev_docs/b33_20260326_220522_5_a25f07f6.png', 15, 10, 2012, '2012-10-15', '2026-03-27 00:05:22'),
(9, 33, 'b33_20260326_220522_6_640df265.png', 'uploads/prev_docs/b33_20260326_220522_6_640df265.png', 15, 10, 2012, '2012-10-15', '2026-03-27 00:05:22'),
(10, 33, 'b33_20260326_220522_7_a2b3f9d1.png', 'uploads/prev_docs/b33_20260326_220522_7_a2b3f9d1.png', 14, 10, 2012, '2012-10-14', '2026-03-27 00:05:22'),
(11, 33, 'b33_20260326_220522_8_dc0a8399.png', 'uploads/prev_docs/b33_20260326_220522_8_dc0a8399.png', 14, 9, 2012, '2012-09-14', '2026-03-27 00:05:22'),
(12, 33, 'b33_20260326_220522_9_d151262d.png', 'uploads/prev_docs/b33_20260326_220522_9_d151262d.png', 14, 9, 2012, '2012-09-14', '2026-03-27 00:05:22'),
(13, 33, 'b33_20260326_220522_10_6da03e1f.png', 'uploads/prev_docs/b33_20260326_220522_10_6da03e1f.png', 29, 10, 2010, '2010-10-29', '2026-03-27 00:05:22'),
(14, 34, 'b34_20260326_223126_1_0e6e11c9.png', 'uploads/prev_docs/b34_20260326_223126_1_0e6e11c9.png', 1, 2, 2024, '2024-02-01', '2026-03-27 00:31:26'),
(15, 34, 'b34_20260326_223126_2_cc809dc1.png', 'uploads/prev_docs/b34_20260326_223126_2_cc809dc1.png', 3, 3, 2025, '2025-03-03', '2026-03-27 00:31:26'),
(16, 34, 'b34_20260326_223126_3_d7d6f530.png', 'uploads/prev_docs/b34_20260326_223126_3_d7d6f530.png', 3, 6, 2019, '2019-06-03', '2026-03-27 00:31:26'),
(17, 34, 'b34_20260326_223126_4_01089722.png', 'uploads/prev_docs/b34_20260326_223126_4_01089722.png', 15, 10, 2012, '2012-10-15', '2026-03-27 00:31:26'),
(18, 34, 'b34_20260326_223126_5_d0b45d05.png', 'uploads/prev_docs/b34_20260326_223126_5_d0b45d05.png', 15, 9, 2012, '2012-09-15', '2026-03-27 00:31:26'),
(19, 34, 'b34_20260326_223126_6_9a2c0f97.png', 'uploads/prev_docs/b34_20260326_223126_6_9a2c0f97.png', 13, 6, 2017, '2017-06-13', '2026-03-27 00:31:26'),
(20, 34, 'b34_20260326_223127_7_be0ffa34.png', 'uploads/prev_docs/b34_20260326_223127_7_be0ffa34.png', 9, 3, 2022, '2022-03-09', '2026-03-27 00:31:27'),
(21, 34, 'b34_20260326_223127_8_d77bc253.png', 'uploads/prev_docs/b34_20260326_223127_8_d77bc253.png', 5, 5, 2023, '2023-05-05', '2026-03-27 00:31:27'),
(22, 34, 'b34_20260326_223127_9_bd5c2406.png', 'uploads/prev_docs/b34_20260326_223127_9_bd5c2406.png', 6, 4, 2023, '2023-04-06', '2026-03-27 00:31:27'),
(23, 34, 'b34_20260326_223127_10_198f040c.png', 'uploads/prev_docs/b34_20260326_223127_10_198f040c.png', 30, 10, 2012, '2012-10-30', '2026-03-27 00:31:27'),
(24, 35, 'b35_20260328_220223_1_af959750.png', 'uploads/prev_docs/b35_20260328_220223_1_af959750.png', 1, 2, 2019, '2019-02-01', '2026-03-29 00:02:23'),
(25, 42, 'b42_20260410_191550_1_02ff43ac.png', 'uploads/prev_docs/b42_20260410_191550_1_02ff43ac.png', 15, 9, 2011, '2011-09-15', '2026-04-10 20:15:50'),
(26, 42, 'b42_20260410_191550_2_e0c95728.png', 'uploads/prev_docs/b42_20260410_191550_2_e0c95728.png', 13, 11, 2009, '2009-11-13', '2026-04-10 20:15:50'),
(27, 43, 'b43_20260410_213431_1_1e0a5ca6.png', 'uploads/prev_docs/b43_20260410_213431_1_1e0a5ca6.png', 16, 10, 2010, '2010-10-16', '2026-04-10 22:34:31'),
(28, 45, 'b45_20260411_111553_1_7ec352b7.png', 'uploads/prev_docs/b45_20260411_111553_1_7ec352b7.png', 3, 3, 2023, '2023-03-03', '2026-04-11 12:15:53'),
(29, 46, 'b46_20260411_112739_1_e40c051a.png', 'uploads/prev_docs/b46_20260411_112739_1_e40c051a.png', 14, 10, 2014, '2014-10-14', '2026-04-11 12:27:39'),
(30, 47, 'b47_20260411_113750_1_b4c96e35.png', 'uploads/prev_docs/b47_20260411_113750_1_b4c96e35.png', 16, 10, 2009, '2009-10-16', '2026-04-11 12:37:50'),
(31, 48, 'b48_20260411_114718_1_987474b9.png', 'uploads/prev_docs/b48_20260411_114718_1_987474b9.png', 15, 11, 2010, '2010-11-15', '2026-04-11 12:47:18'),
(32, 49, 'b49_20260411_115646_1_713b3057.png', 'uploads/prev_docs/b49_20260411_115646_1_713b3057.png', 14, 12, 2014, '2014-12-14', '2026-04-11 12:56:46'),
(33, 50, 'b50_20260411_120459_1_f6e75334.png', 'uploads/prev_docs/b50_20260411_120459_1_f6e75334.png', 18, 11, 2012, '2012-11-18', '2026-04-11 13:04:59'),
(34, 51, 'b51_20260411_121728_1_058424dc.png', 'uploads/prev_docs/b51_20260411_121728_1_058424dc.png', 10, 11, 2015, '2015-11-10', '2026-04-11 13:17:28'),
(35, 52, 'b52_20260411_123328_1_01e427e0.png', 'uploads/prev_docs/b52_20260411_123328_1_01e427e0.png', 19, 9, 2010, '2010-09-19', '2026-04-11 13:33:28'),
(36, 54, 'b54_20260411_151408_1_b8ed441e.png', 'uploads/prev_docs/b54_20260411_151408_1_b8ed441e.png', 3, 2, 2024, '2024-02-03', '2026-04-11 16:14:08'),
(37, 54, 'b54_20260411_151408_2_78406928.png', 'uploads/prev_docs/b54_20260411_151408_2_78406928.png', 5, 3, 2024, '2024-03-05', '2026-04-11 16:14:08'),
(38, 54, 'b54_20260411_151408_3_0ca07bbe.png', 'uploads/prev_docs/b54_20260411_151408_3_0ca07bbe.png', 4, 2, 2023, '2023-02-04', '2026-04-11 16:14:08'),
(39, 55, 'b55_20260411_153032_1_266fa139.png', 'uploads/prev_docs/b55_20260411_153032_1_266fa139.png', 11, 10, 2016, '2016-10-11', '2026-04-11 16:30:32'),
(40, 55, 'b55_20260411_153032_2_de4c5b9f.png', 'uploads/prev_docs/b55_20260411_153032_2_de4c5b9f.png', 9, 11, 2017, '2017-11-09', '2026-04-11 16:30:32'),
(41, 55, 'b55_20260411_153032_3_b37cca70.png', 'uploads/prev_docs/b55_20260411_153032_3_b37cca70.png', 10, 9, 2017, '2017-09-10', '2026-04-11 16:30:32'),
(42, 56, 'b56_20260411_165456_1_437551d3.png', 'uploads/prev_docs/b56_20260411_165456_1_437551d3.png', 1, 6, 2022, '2022-06-01', '2026-04-11 17:54:56'),
(43, 56, 'b56_20260411_165456_2_c4edae18.png', 'uploads/prev_docs/b56_20260411_165456_2_c4edae18.png', 7, 5, 2019, '2019-05-07', '2026-04-11 17:54:56'),
(44, 56, 'b56_20260411_165456_3_75496057.png', 'uploads/prev_docs/b56_20260411_165456_3_75496057.png', 4, 5, 2023, '2023-05-04', '2026-04-11 17:54:56'),
(45, 56, 'b56_20260411_165456_4_6b8f63af.png', 'uploads/prev_docs/b56_20260411_165456_4_6b8f63af.png', 14, 5, 2015, '2015-05-14', '2026-04-11 17:54:56'),
(46, 57, 'b57_20260411_171352_1_d80f7de6.png', 'uploads/prev_docs/b57_20260411_171352_1_d80f7de6.png', 15, 10, 2013, '2013-10-15', '2026-04-11 18:13:52'),
(47, 57, 'b57_20260411_171352_2_73211606.png', 'uploads/prev_docs/b57_20260411_171352_2_73211606.png', 15, 11, 2011, '2011-11-15', '2026-04-11 18:13:52'),
(48, 57, 'b57_20260411_171352_3_a4121d62.png', 'uploads/prev_docs/b57_20260411_171352_3_a4121d62.png', 12, 10, 2012, '2012-10-12', '2026-04-11 18:13:52'),
(49, 58, 'b58_20260411_175015_1_ef21e0fd.png', 'uploads/prev_docs/b58_20260411_175015_1_ef21e0fd.png', 15, 9, 2012, '2012-09-15', '2026-04-11 18:50:15'),
(50, 58, 'b58_20260411_175015_2_48d21e19.png', 'uploads/prev_docs/b58_20260411_175015_2_48d21e19.png', 13, 10, 2012, '2012-10-13', '2026-04-11 18:50:15'),
(51, 58, 'b58_20260411_175015_3_c78783c0.png', 'uploads/prev_docs/b58_20260411_175015_3_c78783c0.png', 14, 12, 2013, '2013-12-14', '2026-04-11 18:50:15');

-- --------------------------------------------------------

--
-- Table structure for table `booking_prev_docs`
--

CREATE TABLE `booking_prev_docs` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `img_path` varchar(255) NOT NULL,
  `doc_date` date DEFAULT NULL,
  `doc_year` int(11) DEFAULT NULL,
  `doc_month` int(11) DEFAULT NULL,
  `doc_day` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_prev_docs`
--

INSERT INTO `booking_prev_docs` (`id`, `booking_id`, `img_path`, `doc_date`, `doc_year`, `doc_month`, `doc_day`, `created_at`) VALUES
(1, 22, 'uploads/prev_docs/b22_20260320_125524_1_36216eab.png', '2015-01-01', 2015, 1, 1, '2026-03-20 14:55:24');

-- --------------------------------------------------------

--
-- Table structure for table `booking_tests`
--

CREATE TABLE `booking_tests` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `test_id` int(10) UNSIGNED NOT NULL,
  `test_name` varchar(255) DEFAULT NULL,
  `base_price` int(11) NOT NULL DEFAULT 0,
  `material_cost` int(11) NOT NULL DEFAULT 0,
  `operation_cost` int(11) NOT NULL DEFAULT 0,
  `final_price` int(11) NOT NULL DEFAULT 0,
  `result_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_tests`
--

INSERT INTO `booking_tests` (`id`, `booking_id`, `test_id`, `test_name`, `base_price`, `material_cost`, `operation_cost`, `final_price`, `result_value`) VALUES
(1, 1, 1, NULL, 0, 0, 0, 0, NULL),
(2, 1, 2, NULL, 0, 0, 0, 0, NULL),
(3, 2, 2, NULL, 0, 0, 0, 0, NULL),
(4, 2, 3, NULL, 0, 0, 0, 0, NULL),
(5, 3, 3, NULL, 0, 0, 0, 0, NULL),
(6, 3, 4, NULL, 0, 0, 0, 0, NULL),
(7, 4, 4, NULL, 0, 0, 0, 0, NULL),
(8, 4, 5, NULL, 0, 0, 0, 0, NULL),
(9, 5, 5, NULL, 0, 0, 0, 0, NULL),
(10, 5, 6, NULL, 0, 0, 0, 0, NULL),
(11, 6, 1, NULL, 0, 0, 0, 0, NULL),
(12, 6, 6, NULL, 0, 0, 0, 0, NULL),
(13, 7, 2, NULL, 0, 0, 0, 0, NULL),
(14, 7, 4, NULL, 0, 0, 0, 0, NULL),
(15, 8, 3, NULL, 0, 0, 0, 0, NULL),
(16, 8, 5, NULL, 0, 0, 0, 0, NULL),
(17, 9, 4, NULL, 0, 0, 0, 0, NULL),
(18, 9, 6, NULL, 0, 0, 0, 0, NULL),
(19, 10, 1, NULL, 0, 0, 0, 0, NULL),
(20, 10, 3, NULL, 0, 0, 0, 0, NULL),
(21, 11, 2, NULL, 0, 0, 0, 0, NULL),
(22, 11, 5, NULL, 0, 0, 0, 0, NULL),
(23, 12, 3, NULL, 0, 0, 0, 0, NULL),
(24, 12, 6, NULL, 0, 0, 0, 0, NULL),
(25, 13, 4, NULL, 0, 0, 0, 0, NULL),
(26, 13, 1, NULL, 0, 0, 0, 0, NULL),
(27, 14, 5, NULL, 0, 0, 0, 0, NULL),
(28, 14, 2, NULL, 0, 0, 0, 0, NULL),
(29, 15, 6, NULL, 0, 0, 0, 0, NULL),
(30, 15, 3, NULL, 0, 0, 0, 0, NULL),
(31, 16, 1, NULL, 0, 0, 0, 0, NULL),
(32, 16, 4, NULL, 0, 0, 0, 0, NULL),
(33, 17, 2, NULL, 0, 0, 0, 0, NULL),
(34, 17, 5, NULL, 0, 0, 0, 0, NULL),
(35, 18, 3, NULL, 0, 0, 0, 0, NULL),
(36, 18, 6, NULL, 0, 0, 0, 0, NULL),
(37, 19, 4, NULL, 0, 0, 0, 0, NULL),
(38, 19, 1, NULL, 0, 0, 0, 0, NULL),
(39, 20, 5, NULL, 0, 0, 0, 0, NULL),
(40, 20, 2, NULL, 0, 0, 0, 0, NULL),
(41, 21, 5, NULL, 0, 0, 0, 0, NULL),
(42, 21, 6, NULL, 0, 0, 0, 0, NULL),
(43, 22, 6, NULL, 0, 0, 0, 0, NULL),
(44, 23, 5, NULL, 0, 0, 0, 0, NULL),
(45, 23, 6, NULL, 0, 0, 0, 0, NULL),
(46, 24, 6, NULL, 0, 0, 0, 0, NULL),
(47, 25, 6, NULL, 0, 0, 0, 0, NULL),
(48, 26, 5, NULL, 0, 0, 0, 0, NULL),
(49, 26, 6, NULL, 0, 0, 0, 0, NULL),
(50, 27, 6, NULL, 0, 0, 0, 0, NULL),
(51, 28, 6, NULL, 0, 0, 0, 0, NULL),
(52, 29, 5, NULL, 0, 0, 0, 0, NULL),
(53, 30, 5, NULL, 0, 0, 0, 0, NULL),
(54, 31, 6, NULL, 0, 0, 0, 0, NULL),
(55, 32, 6, NULL, 0, 0, 0, 0, NULL),
(56, 33, 6, NULL, 0, 0, 0, 0, NULL),
(57, 34, 2, NULL, 0, 0, 0, 0, NULL),
(58, 35, 1, NULL, 0, 0, 0, 0, NULL),
(59, 36, 5, NULL, 0, 0, 0, 0, NULL),
(60, 36, 6, NULL, 0, 0, 0, 0, NULL),
(61, 37, 6, NULL, 0, 0, 0, 0, NULL),
(62, 38, 1, NULL, 0, 0, 0, 0, NULL),
(63, 38, 2, NULL, 0, 0, 0, 0, NULL),
(64, 38, 6, NULL, 0, 0, 0, 0, NULL),
(65, 39, 3, NULL, 0, 0, 0, 0, NULL),
(66, 40, 6, NULL, 0, 0, 0, 0, NULL),
(67, 41, 6, NULL, 0, 0, 0, 0, NULL),
(68, 42, 6, NULL, 0, 0, 0, 0, NULL),
(69, 43, 5, NULL, 0, 0, 0, 0, NULL),
(70, 43, 6, NULL, 0, 0, 0, 0, NULL),
(71, 44, 5, NULL, 0, 0, 0, 0, NULL),
(72, 45, 6, NULL, 0, 0, 0, 0, NULL),
(73, 46, 3, NULL, 0, 0, 0, 0, NULL),
(74, 47, 5, NULL, 0, 0, 0, 0, NULL),
(75, 47, 1, NULL, 0, 0, 0, 0, NULL),
(76, 48, 3, NULL, 0, 0, 0, 0, NULL),
(77, 48, 6, NULL, 0, 0, 0, 0, NULL),
(78, 48, 1, NULL, 0, 0, 0, 0, NULL),
(79, 49, 4, NULL, 0, 0, 0, 0, NULL),
(80, 50, 2, NULL, 0, 0, 0, 0, NULL),
(81, 51, 2, NULL, 0, 0, 0, 0, NULL),
(82, 51, 1, NULL, 0, 0, 0, 0, NULL),
(83, 52, 3, NULL, 0, 0, 0, 0, NULL),
(84, 52, 6, NULL, 0, 0, 0, 0, NULL),
(85, 53, 1, NULL, 0, 0, 0, 0, NULL),
(86, 53, 2, NULL, 0, 0, 0, 0, NULL),
(87, 54, 3, NULL, 0, 0, 0, 0, NULL),
(88, 54, 6, NULL, 0, 0, 0, 0, NULL),
(89, 55, 6, NULL, 0, 0, 0, 0, NULL),
(90, 55, 3, NULL, 0, 0, 0, 0, NULL),
(91, 56, 5, NULL, 0, 0, 0, 0, NULL),
(92, 57, 5, NULL, 0, 0, 0, 0, NULL),
(93, 57, 3, NULL, 0, 0, 0, 0, NULL),
(94, 58, 6, NULL, 0, 0, 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `incentive_settings`
--

CREATE TABLE `incentive_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incentive_settings`
--

INSERT INTO `incentive_settings` (`setting_key`, `setting_value`) VALUES
('analyst_bonus_percent', '20'),
('clinic_share_percent', '50'),
('deduct_labor_costs', '0'),
('deduct_material_costs', '1'),
('deduct_overhead_costs', '0'),
('minimum_bonus_threshold', '0');

-- --------------------------------------------------------

--
-- Table structure for table `materials_costs`
--

CREATE TABLE `materials_costs` (
  `id` int(11) NOT NULL,
  `analysis_id` int(11) NOT NULL,
  `materials_cost` decimal(10,2) DEFAULT 0.00,
  `labor_cost` decimal(10,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materials_costs`
--

INSERT INTO `materials_costs` (`id`, `analysis_id`, `materials_cost`, `labor_cost`, `is_active`) VALUES
(1, 1, 10.00, 10.00, 1),
(2, 2, 14.99, 230.01, 1),
(3, 3, 40.00, 10.00, 1),
(4, 4, 0.00, 0.00, 1),
(5, 5, 0.00, 0.00, 1),
(6, 6, 0.00, 0.00, 1),
(7, 1, 10.00, 10.00, 1),
(8, 2, 14.99, 230.01, 1),
(9, 3, 40.00, 10.00, 1),
(10, 4, 10.00, 40.00, 1),
(11, 5, 10.00, 20.00, 1),
(12, 6, 40.00, 20.00, 1),
(13, 1, 10.00, 10.00, 1),
(14, 1, 10.00, 10.00, 1),
(15, 2, 14.99, 230.01, 1),
(16, 2, 14.99, 230.01, 1),
(17, 3, 40.00, 10.00, 1),
(18, 3, 40.00, 10.00, 1),
(19, 4, 0.00, 0.00, 1),
(20, 4, 10.00, 40.00, 1),
(21, 5, 10.00, 20.00, 1),
(22, 5, 0.00, 0.00, 1),
(23, 6, 40.00, 20.00, 1),
(24, 6, 0.00, 0.00, 1),
(25, 1, 10.00, 10.00, 1),
(26, 1, 10.00, 10.00, 1),
(27, 1, 10.00, 10.00, 1),
(28, 1, 10.00, 10.00, 1),
(29, 2, 14.99, 230.01, 1),
(30, 2, 14.99, 230.01, 1),
(31, 2, 14.99, 230.01, 1),
(32, 2, 14.99, 230.01, 1),
(33, 3, 40.00, 10.00, 1),
(34, 3, 40.00, 10.00, 1),
(35, 3, 40.00, 10.00, 1),
(36, 3, 40.00, 10.00, 1),
(37, 4, 0.00, 0.00, 1),
(38, 4, 0.00, 0.00, 1),
(39, 4, 10.00, 40.00, 1),
(40, 4, 10.00, 40.00, 1),
(41, 5, 0.00, 0.00, 1),
(42, 5, 10.00, 20.00, 1),
(43, 5, 10.00, 20.00, 1),
(44, 5, 0.00, 0.00, 1),
(45, 6, 0.00, 0.00, 1),
(46, 6, 40.00, 20.00, 1),
(47, 6, 40.00, 20.00, 1),
(48, 6, 0.00, 0.00, 1),
(49, 1, 10.00, 10.00, 1),
(50, 1, 10.00, 10.00, 1),
(51, 1, 10.00, 10.00, 1),
(52, 1, 10.00, 10.00, 1),
(53, 2, 14.99, 230.01, 1),
(54, 2, 14.99, 230.01, 1),
(55, 2, 14.99, 230.01, 1),
(56, 2, 14.99, 230.01, 1),
(57, 3, 40.00, 10.00, 1),
(58, 3, 40.00, 10.00, 1),
(59, 3, 40.00, 10.00, 1),
(60, 3, 40.00, 10.00, 1),
(61, 4, 0.00, 0.00, 1),
(62, 4, 0.00, 0.00, 1),
(63, 4, 10.00, 40.00, 1),
(64, 4, 10.00, 40.00, 1),
(65, 5, 0.00, 0.00, 1),
(66, 5, 10.00, 20.00, 1),
(67, 5, 10.00, 20.00, 1),
(68, 5, 0.00, 0.00, 1),
(69, 6, 0.00, 0.00, 1),
(70, 6, 40.00, 20.00, 1),
(71, 6, 40.00, 20.00, 1),
(72, 6, 0.00, 0.00, 1),
(73, 1, 10.00, 10.00, 1),
(74, 2, 14.99, 230.01, 1),
(75, 3, 40.00, 10.00, 1),
(76, 4, 10.00, 40.00, 1),
(77, 5, 10.00, 20.00, 1),
(78, 6, 40.00, 20.00, 1),
(79, 1, 10.00, 10.00, 1),
(80, 2, 14.99, 230.01, 1),
(81, 3, 40.00, 10.00, 1),
(82, 4, 10.00, 40.00, 1),
(83, 5, 10.00, 20.00, 1),
(84, 6, 40.00, 20.00, 1),
(85, 1, 10.00, 10.00, 1),
(86, 2, 14.99, 230.01, 1),
(87, 3, 40.00, 10.00, 1),
(88, 4, 10.00, 40.00, 1),
(89, 5, 10.00, 20.00, 1),
(90, 6, 40.00, 20.00, 1),
(91, 1, 10.00, 10.00, 1),
(92, 2, 14.99, 230.01, 1),
(93, 3, 40.00, 10.00, 1),
(94, 4, 10.00, 40.00, 1),
(95, 5, 10.00, 20.00, 1),
(96, 6, 40.00, 20.00, 1),
(97, 1, 10.00, 10.00, 1),
(98, 2, 14.99, 230.01, 1),
(99, 3, 40.00, 10.00, 1),
(100, 4, 10.00, 40.00, 1),
(101, 5, 10.00, 20.00, 1),
(102, 6, 40.00, 20.00, 1),
(103, 1, 10.00, 10.00, 1),
(104, 2, 14.99, 230.01, 1),
(105, 3, 40.00, 10.00, 1),
(106, 4, 10.00, 40.00, 1),
(107, 5, 10.00, 20.00, 1),
(108, 6, 40.00, 20.00, 1),
(109, 1, 10.00, 10.00, 1),
(110, 2, 14.99, 230.01, 1),
(111, 3, 40.00, 10.00, 1),
(112, 4, 10.00, 40.00, 1),
(113, 5, 10.00, 20.00, 1),
(114, 6, 40.00, 20.00, 1),
(115, 1, 10.00, 10.00, 1),
(116, 2, 14.99, 230.01, 1),
(117, 3, 40.00, 10.00, 1),
(118, 4, 10.00, 40.00, 1),
(119, 5, 10.00, 20.00, 1),
(120, 6, 40.00, 20.00, 1),
(121, 1, 10.00, 10.00, 1),
(122, 2, 14.99, 230.01, 1),
(123, 3, 40.00, 10.00, 1),
(124, 4, 10.00, 40.00, 1),
(125, 5, 10.00, 20.00, 1),
(126, 6, 40.00, 20.00, 1),
(127, 1, 10.00, 10.00, 1),
(128, 2, 14.99, 230.01, 1),
(129, 3, 40.00, 10.00, 1),
(130, 4, 10.00, 40.00, 1),
(131, 5, 10.00, 20.00, 1),
(132, 6, 40.00, 20.00, 1),
(133, 1, 10.00, 10.00, 1),
(134, 2, 14.99, 230.01, 1),
(135, 3, 40.00, 10.00, 1),
(136, 4, 10.00, 40.00, 1),
(137, 5, 10.00, 20.00, 1),
(138, 6, 40.00, 20.00, 1),
(139, 1, 10.00, 10.00, 1),
(140, 2, 14.99, 230.01, 1),
(141, 3, 40.00, 10.00, 1),
(142, 4, 10.00, 40.00, 1),
(143, 5, 10.00, 20.00, 1),
(144, 6, 40.00, 20.00, 1),
(145, 1, 10.00, 10.00, 1),
(146, 2, 14.99, 230.01, 1),
(147, 3, 40.00, 10.00, 1),
(148, 4, 10.00, 40.00, 1),
(149, 5, 10.00, 20.00, 1),
(150, 6, 40.00, 20.00, 1),
(151, 1, 10.00, 10.00, 1),
(152, 2, 14.99, 230.01, 1),
(153, 3, 40.00, 10.00, 1),
(154, 4, 10.00, 40.00, 1),
(155, 5, 10.00, 20.00, 1),
(156, 6, 40.00, 20.00, 1),
(157, 1, 10.00, 10.00, 1),
(158, 2, 14.99, 230.01, 1),
(159, 3, 40.00, 10.00, 1),
(160, 4, 10.00, 40.00, 1),
(161, 5, 10.00, 20.00, 1),
(162, 6, 40.00, 20.00, 1),
(163, 1, 10.00, 10.00, 1),
(164, 2, 14.99, 230.01, 1),
(165, 3, 40.00, 10.00, 1),
(166, 4, 10.00, 40.00, 1),
(167, 5, 10.00, 20.00, 1),
(168, 6, 40.00, 20.00, 1),
(169, 1, 10.00, 10.00, 1),
(170, 2, 14.99, 230.01, 1),
(171, 3, 40.00, 10.00, 1),
(172, 4, 10.00, 40.00, 1),
(173, 5, 10.00, 20.00, 1),
(174, 6, 40.00, 20.00, 1),
(175, 1, 10.00, 10.00, 1),
(176, 2, 14.99, 230.01, 1),
(177, 3, 40.00, 10.00, 1),
(178, 4, 10.00, 40.00, 1),
(179, 5, 10.00, 20.00, 1),
(180, 6, 40.00, 20.00, 1),
(181, 1, 10.00, 10.00, 1),
(182, 2, 14.99, 230.01, 1),
(183, 3, 40.00, 10.00, 1),
(184, 4, 10.00, 40.00, 1),
(185, 5, 10.00, 20.00, 1),
(186, 6, 40.00, 20.00, 1),
(187, 1, 10.00, 10.00, 1),
(188, 2, 14.99, 230.01, 1),
(189, 3, 40.00, 10.00, 1),
(190, 4, 10.00, 40.00, 1),
(191, 5, 10.00, 20.00, 1),
(192, 6, 40.00, 20.00, 1),
(193, 1, 10.00, 10.00, 1),
(194, 2, 14.99, 230.01, 1),
(195, 3, 40.00, 10.00, 1),
(196, 4, 10.00, 40.00, 1),
(197, 5, 10.00, 20.00, 1),
(198, 6, 40.00, 20.00, 1),
(199, 1, 10.00, 10.00, 1),
(200, 2, 14.99, 230.01, 1),
(201, 3, 40.00, 10.00, 1),
(202, 4, 10.00, 40.00, 1),
(203, 5, 10.00, 20.00, 1),
(204, 6, 40.00, 20.00, 1),
(205, 1, 10.00, 10.00, 1),
(206, 2, 14.99, 230.01, 1),
(207, 3, 40.00, 10.00, 1),
(208, 4, 10.00, 40.00, 1),
(209, 5, 10.00, 20.00, 1),
(210, 6, 40.00, 20.00, 1),
(211, 1, 10.00, 10.00, 1),
(212, 2, 14.99, 230.01, 1),
(213, 3, 40.00, 10.00, 1),
(214, 4, 10.00, 40.00, 1),
(215, 5, 10.00, 20.00, 1),
(216, 6, 40.00, 20.00, 1),
(217, 1, 10.00, 10.00, 1),
(218, 2, 14.99, 230.01, 1),
(219, 3, 40.00, 10.00, 1),
(220, 4, 10.00, 40.00, 1),
(221, 5, 10.00, 20.00, 1),
(222, 6, 40.00, 20.00, 1),
(223, 1, 10.00, 10.00, 1),
(224, 2, 14.99, 230.01, 1),
(225, 3, 40.00, 10.00, 1),
(226, 4, 10.00, 40.00, 1),
(227, 5, 10.00, 20.00, 1),
(228, 6, 40.00, 20.00, 1),
(229, 1, 10.00, 10.00, 1),
(230, 2, 14.99, 230.01, 1),
(231, 3, 40.00, 10.00, 1),
(232, 4, 10.00, 40.00, 1),
(233, 5, 10.00, 20.00, 1),
(234, 6, 40.00, 20.00, 1),
(235, 1, 10.00, 10.00, 1),
(236, 2, 14.99, 230.01, 1),
(237, 3, 40.00, 10.00, 1),
(238, 4, 10.00, 40.00, 1),
(239, 5, 10.00, 20.00, 1),
(240, 6, 40.00, 20.00, 1),
(241, 1, 10.00, 10.00, 1),
(242, 2, 14.99, 230.01, 1),
(243, 3, 40.00, 10.00, 1),
(244, 4, 10.00, 40.00, 1),
(245, 5, 10.00, 20.00, 1),
(246, 6, 40.00, 20.00, 1),
(247, 1, 10.00, 10.00, 1),
(248, 2, 14.99, 230.01, 1),
(249, 3, 40.00, 10.00, 1),
(250, 4, 10.00, 40.00, 1),
(251, 5, 10.00, 20.00, 1),
(252, 6, 40.00, 20.00, 1),
(253, 1, 10.00, 10.00, 1),
(254, 2, 14.99, 230.01, 1),
(255, 3, 40.00, 10.00, 1),
(256, 4, 10.00, 40.00, 1),
(257, 5, 10.00, 20.00, 1),
(258, 6, 40.00, 20.00, 1),
(259, 1, 10.00, 10.00, 1),
(260, 2, 14.99, 230.01, 1),
(261, 3, 40.00, 10.00, 1),
(262, 4, 10.00, 40.00, 1),
(263, 5, 10.00, 20.00, 1),
(264, 6, 40.00, 20.00, 1),
(265, 1, 10.00, 10.00, 1),
(266, 2, 14.99, 230.01, 1),
(267, 3, 40.00, 10.00, 1),
(268, 4, 10.00, 40.00, 1),
(269, 5, 10.00, 20.00, 1),
(270, 6, 40.00, 20.00, 1),
(271, 1, 10.00, 10.00, 1),
(272, 2, 14.99, 230.01, 1),
(273, 3, 40.00, 10.00, 1),
(274, 4, 10.00, 40.00, 1),
(275, 5, 10.00, 20.00, 1),
(276, 6, 40.00, 20.00, 1),
(277, 1, 10.00, 10.00, 1),
(278, 2, 14.99, 230.01, 1),
(279, 3, 40.00, 10.00, 1),
(280, 4, 10.00, 40.00, 1),
(281, 5, 10.00, 20.00, 1),
(282, 6, 40.00, 20.00, 1),
(283, 1, 10.00, 10.00, 1),
(284, 2, 14.99, 230.01, 1),
(285, 3, 40.00, 10.00, 1),
(286, 4, 10.00, 40.00, 1),
(287, 5, 10.00, 20.00, 1),
(288, 6, 40.00, 20.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_incentives`
--

CREATE TABLE `monthly_incentives` (
  `id` int(10) UNSIGNED NOT NULL,
  `analyst_id` int(10) UNSIGNED NOT NULL,
  `month_year` varchar(10) NOT NULL,
  `income_total` decimal(12,2) DEFAULT 0.00,
  `materials_total` decimal(12,2) DEFAULT 0.00,
  `operation_total` decimal(12,2) DEFAULT 0.00,
  `actual_barcodes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `net_total` decimal(12,2) DEFAULT 0.00,
  `incentive_percent` decimal(5,2) DEFAULT 0.00,
  `incentive_amount` decimal(12,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monthly_incentives`
--

INSERT INTO `monthly_incentives` (`id`, `analyst_id`, `month_year`, `income_total`, `materials_total`, `operation_total`, `actual_barcodes`, `net_total`, `incentive_percent`, `incentive_amount`) VALUES
(16, 1, '2026-03', 180000.00, 59.98, 694.00, 4, 179940.02, 10.00, 17994.00),
(17, 2, '2026-03', 140000.00, 44.97, 951.00, 4, 139955.03, 8.00, 11196.40),
(18, 3, '2026-03', 158500.00, 0.00, 0.00, 3, 158500.00, 5.00, 7925.00),
(19, 4, '2026-03', 108000.00, 24.99, 337.00, 3, 107975.01, 7.00, 7558.25),
(20, 5, '2026-03', 200000.00, 24.99, 337.00, 4, 199975.01, 5.00, 9998.75);

-- --------------------------------------------------------

--
-- Table structure for table `results_final`
--

CREATE TABLE `results_final` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `barcode_text` varchar(60) DEFAULT NULL,
  `analyst_id` int(10) UNSIGNED DEFAULT NULL,
  `results_json` longtext DEFAULT NULL COMMENT 'النتائج بصيغة JSON',
  `notes` text DEFAULT NULL COMMENT 'ملاحظات المحلل',
  `sent_to_tech` tinyint(1) DEFAULT 0,
  `finalized_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `results_final`
--

INSERT INTO `results_final` (`id`, `booking_id`, `barcode_text`, `analyst_id`, `results_json`, `notes`, `sent_to_tech`, `finalized_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 1, '{\"1\":\"5.2\",\"2\":\"35\"}', NULL, 0, '2026-03-01 14:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(2, 2, NULL, 2, '{\"2\":\"40\",\"3\":\"0.9\"}', NULL, 0, '2026-03-01 15:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(3, 3, NULL, 3, '{\"3\":\"1.1\",\"4\":\"150\"}', NULL, 0, '2026-03-02 16:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(4, 4, NULL, 4, '{\"4\":\"180\",\"5\":\"5.5\"}', NULL, 0, '2026-03-02 17:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(5, 5, NULL, 5, '{\"5\":\"6.0\",\"6\":\"2.5\"}', NULL, 0, '2026-03-03 14:30:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(6, 6, NULL, 1, '{\"1\":\"4.8\",\"6\":\"2.8\"}', NULL, 0, '2026-03-04 18:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(7, 7, NULL, 2, '{\"2\":\"38\",\"4\":\"160\"}', NULL, 0, '2026-03-05 13:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(8, 8, NULL, 3, '{\"3\":\"1.2\",\"5\":\"5.2\"}', NULL, 0, '2026-03-06 17:30:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(9, 9, NULL, 4, '{\"4\":\"190\",\"6\":\"3.0\"}', NULL, 0, '2026-03-07 15:45:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(10, 10, NULL, 5, '{\"1\":\"5.0\",\"3\":\"1.0\"}', NULL, 0, '2026-03-08 16:15:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(11, 11, NULL, 1, '{\"2\":\"41\",\"5\":\"5.8\"}', NULL, 0, '2026-03-09 14:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(12, 12, NULL, 2, '{\"3\":\"0.8\",\"6\":\"2.2\"}', NULL, 0, '2026-03-10 17:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(13, 13, NULL, 3, '{\"4\":\"170\",\"1\":\"5.1\"}', NULL, 0, '2026-03-11 15:30:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(14, 14, NULL, 4, '{\"5\":\"5.9\",\"2\":\"37\"}', NULL, 0, '2026-03-12 16:45:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(15, 15, NULL, 5, '{\"6\":\"2.4\",\"3\":\"1.3\"}', NULL, 0, '2026-03-13 17:30:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(16, 16, NULL, 1, '{\"1\":\"5.3\",\"4\":\"185\"}', NULL, 0, '2026-03-14 18:15:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(17, 17, NULL, 2, '{\"2\":\"42\",\"5\":\"5.4\"}', NULL, 0, '2026-03-15 14:45:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(18, 18, NULL, 3, '{\"3\":\"1.4\",\"6\":\"2.9\"}', NULL, 0, '2026-03-16 17:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(19, 19, NULL, 4, '{\"4\":\"175\",\"1\":\"4.9\"}', NULL, 0, '2026-03-17 15:00:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(20, 20, NULL, 5, '{\"5\":\"6.2\",\"2\":\"39\"}', NULL, 0, '2026-03-18 16:30:00', '2026-03-17 05:59:45', '2026-03-17 05:59:45'),
(21, 21, NULL, 5, NULL, NULL, 0, NULL, '2026-03-17 06:24:41', '2026-03-17 06:24:41'),
(22, 22, NULL, 5, NULL, NULL, 0, NULL, '2026-03-20 14:55:24', '2026-03-20 14:55:24'),
(23, 23, NULL, 5, NULL, NULL, 0, NULL, '2026-03-20 15:03:24', '2026-03-20 15:03:24'),
(24, 24, NULL, 5, NULL, NULL, 0, NULL, '2026-03-20 16:27:00', '2026-03-20 16:27:00'),
(25, 25, NULL, 3, NULL, NULL, 0, NULL, '2026-03-20 16:58:14', '2026-03-20 16:58:14'),
(26, 26, NULL, 3, '{\"5\":\"44\",\"6\":\"33\"}', '', 0, NULL, '2026-03-20 17:15:41', '2026-03-20 19:33:15'),
(27, 27, NULL, 3, '{\"6\":\"20\"}', '', 0, NULL, '2026-03-20 17:37:26', '2026-03-20 19:11:50'),
(28, 28, NULL, 3, NULL, NULL, 0, NULL, '2026-03-20 20:12:22', '2026-03-20 20:12:22'),
(29, 29, NULL, 3, NULL, NULL, 0, NULL, '2026-03-26 23:50:10', '2026-03-26 23:50:10'),
(30, 30, NULL, 3, NULL, NULL, 0, NULL, '2026-03-26 23:51:39', '2026-03-26 23:51:39'),
(31, 31, NULL, 3, NULL, NULL, 0, NULL, '2026-03-26 23:55:35', '2026-03-26 23:55:35'),
(32, 32, NULL, 3, NULL, NULL, 0, NULL, '2026-03-27 00:00:22', '2026-03-27 00:00:22'),
(33, 33, NULL, 3, '{\"6\":\"55\"}', '', 0, NULL, '2026-03-27 00:05:22', '2026-03-27 00:05:58'),
(34, 34, NULL, 3, NULL, NULL, 0, NULL, '2026-03-27 00:31:26', '2026-03-27 00:31:26'),
(35, 35, NULL, 3, '{\"1\":\"8\"}', '', 0, NULL, '2026-03-29 00:02:23', '2026-03-29 00:03:06'),
(36, 36, NULL, 3, '{\"5\":\"33\",\"6\":\"44\"}', '', 0, NULL, '2026-04-08 01:27:51', '2026-04-08 01:29:40'),
(37, 37, NULL, 3, NULL, NULL, 0, NULL, '2026-04-08 02:35:36', '2026-04-08 02:35:36'),
(38, 38, NULL, 3, NULL, NULL, 0, NULL, '2026-04-08 02:38:40', '2026-04-08 02:38:40'),
(39, 39, NULL, 3, NULL, NULL, 0, NULL, '2026-04-08 02:47:18', '2026-04-08 02:47:18'),
(40, 40, NULL, 3, NULL, NULL, 0, NULL, '2026-04-10 16:38:15', '2026-04-10 16:38:15'),
(41, 41, NULL, 3, '{\"6\":\"20\"}', '', 1, '2026-04-10 22:32:38', '2026-04-10 16:41:09', '2026-04-10 22:32:38'),
(42, 42, NULL, 3, NULL, NULL, 0, NULL, '2026-04-10 20:15:50', '2026-04-10 20:15:50'),
(43, 43, NULL, 6, NULL, NULL, 0, NULL, '2026-04-10 22:34:31', '2026-04-10 22:34:31'),
(44, 44, NULL, 3, NULL, NULL, 0, NULL, '2026-04-10 22:51:23', '2026-04-10 22:51:23'),
(45, 45, NULL, 3, '{\"6\":\"55\"}', 'love you', 1, '2026-04-11 12:21:00', '2026-04-11 12:15:53', '2026-04-11 12:21:00'),
(46, 46, NULL, 3, '{\"3\":\"3\",\"4\":\"5.8\"}', '', 1, '2026-04-11 12:28:34', '2026-04-11 12:27:39', '2026-04-11 12:28:34'),
(47, 47, NULL, 3, '{\"1\":\"20\",\"5\":\"10\"}', '', 1, '2026-04-11 12:38:39', '2026-04-11 12:37:50', '2026-04-11 12:38:39'),
(48, 48, NULL, 3, '{\"1\":\"30.9\",\"3\":\"44\",\"6\":\"44.9\"}', '', 1, '2026-04-11 12:48:14', '2026-04-11 12:47:18', '2026-04-11 12:48:14'),
(49, 49, NULL, 3, '{\"4\":\"55\"}', '', 1, '2026-04-11 12:57:24', '2026-04-11 12:56:46', '2026-04-11 12:57:24'),
(50, 50, NULL, 3, '{\"2\":\"30\"}', '', 1, '2026-04-11 13:08:24', '2026-04-11 13:04:59', '2026-04-11 13:08:24'),
(51, 51, NULL, 3, '{\"1\":\"10.5\",\"2\":\"66.8\"}', '', 1, '2026-04-11 13:18:55', '2026-04-11 13:17:28', '2026-04-11 13:18:55'),
(52, 52, NULL, 3, NULL, NULL, 0, NULL, '2026-04-11 13:33:28', '2026-04-11 13:33:28'),
(53, 53, NULL, 3, '{\"1\":\"33.3\",\"2\":\"50.10\"}', '', 1, '2026-04-11 13:54:14', '2026-04-11 13:34:11', '2026-04-11 13:54:14'),
(54, 54, NULL, 3, NULL, NULL, 0, NULL, '2026-04-11 16:14:08', '2026-04-11 16:14:08'),
(55, 55, NULL, 3, '{\"3\":\"10.9\",\"6\":\"4.5\"}', '', 1, '2026-04-11 16:32:26', '2026-04-11 16:30:32', '2026-04-11 16:32:26'),
(56, 56, NULL, 3, '{\"5\":\"3.1\"}', '', 1, '2026-04-11 17:55:40', '2026-04-11 17:54:55', '2026-04-11 17:55:40'),
(57, 57, NULL, 2, '{\"3\":\"4.7\",\"5\":\"2.3\"}', '', 1, '2026-04-11 18:25:27', '2026-04-11 18:13:52', '2026-04-11 18:25:27'),
(58, 58, NULL, 3, '{\"6\":\"12.2\"}', '', 1, '2026-04-11 18:55:37', '2026-04-11 18:50:15', '2026-04-11 18:55:37');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `k` varchar(60) NOT NULL,
  `v` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`k`, `v`, `created_at`, `updated_at`) VALUES
('max_discount', '100', '2026-03-12 01:50:44', '2026-03-12 01:50:44'),
('outside_draw_price', '0', '2026-04-11 16:01:47', '2026-04-11 16:01:47'),
('outside_fee', '20000', '2026-03-12 01:50:44', '2026-04-11 18:51:11'),
('photo_discount_10', '100', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_3_or_less', '0', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_4', '25', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_5', '40', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_6', '60', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_7', '75', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_8', '85', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_9', '95', '2026-03-11 02:21:01', '2026-03-11 02:21:01'),
('photo_discount_max_images', '11', '2026-03-12 02:30:22', '2026-03-12 02:53:03'),
('photo_discount_max_percent', '100', '2026-03-12 02:30:22', '2026-04-11 15:57:04'),
('photo_discount_start', '1', '2026-03-12 02:30:22', '2026-04-11 18:51:17'),
('prev_patient_percent', '5', '2026-03-12 01:50:44', '2026-03-12 01:51:48'),
('promo_percent', '10', '2026-03-12 01:50:44', '2026-03-12 01:50:44'),
('promo_threshold', '50000', '2026-03-12 01:50:44', '2026-03-12 01:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `name`, `description`, `price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CBC (صورة دم كاملة)', 'تعداد خلايا الدم الحمراء والبيضاء والصفائح', 15000, 1, '2026-03-17 05:59:17', '2026-03-17 05:59:17'),
(2, 'وظائف الكبد (ALT, AST)', 'اختبار إنزيمات الكبد', 20000, 1, '2026-03-17 05:59:17', '2026-03-17 05:59:17'),
(3, 'وظائف الكلى (يوريا, كرياتينين)', 'تقييم وظائف الكلى', 18000, 1, '2026-03-17 05:59:17', '2026-03-17 05:59:17'),
(4, 'دهون ثلاثية', 'نسبة الدهون الثلاثية في الدم', 12000, 1, '2026-03-17 05:59:17', '2026-03-17 05:59:17'),
(5, 'سكر صائم', 'مستوى الجلوكوز في الدم', 10000, 1, '2026-03-17 05:59:17', '2026-03-17 05:59:17'),
(6, 'هرمونات الغدة الدرقية (TSH)', 'فحص هرمون الغدة الدرقية', 25000, 1, '2026-03-17 05:59:17', '2026-03-17 05:59:17');

-- --------------------------------------------------------

--
-- Table structure for table `test_costs`
--

CREATE TABLE `test_costs` (
  `test_id` int(10) UNSIGNED NOT NULL,
  `material_cost` decimal(12,2) DEFAULT 0.00,
  `labor_cost` decimal(12,2) DEFAULT 0.00,
  `overhead_cost` decimal(12,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_costs`
--

INSERT INTO `test_costs` (`test_id`, `material_cost`, `labor_cost`, `overhead_cost`, `is_active`) VALUES
(1, 10.00, 10.00, 10.00, 1),
(2, 14.99, 230.01, 86.99, 1),
(3, 0.00, 0.00, 0.00, 1),
(4, 0.00, 0.00, 0.00, 1),
(5, 0.00, 0.00, 0.00, 1),
(6, 0.00, 0.00, 0.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'analyst',
  `analyst_id` int(10) UNSIGNED DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `role`, `analyst_id`, `password_hash`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', NULL, 'damin123', 1, '2026-03-17 05:59:06', '2026-03-17 06:17:52'),
(2, 'ahmad', 'analyst', 1, '$2y$12$abcdefghijklmnopqrstuv', 0, '2026-03-17 05:59:06', '2026-04-11 18:33:37'),
(3, 'sss', 'analyst', 2, '$2y$12$YTAU9lQKaaKp0yJrZLNSyOeuSLG9icQehMvoPYaObxwtUyT53wEuq', 0, '2026-03-17 05:59:06', '2026-04-11 18:37:55'),
(4, 'ali', 'analyst', 3, '$2y$12$X6haRGKmYDyBTbZB5Dc9E.DQII6EBunmuf5p4gCrPwNy5YuoZzJLy', 1, '2026-03-17 05:59:06', '2026-03-20 14:26:08'),
(5, 'maysa', 'analyst', 4, '$2y$12$abcdefghijklmnopqrstuv', 0, '2026-03-17 05:59:06', '2026-04-11 13:44:27'),
(6, 'salman', 'admin', 5, '$2y$12$.5oxDtU32XtGjntRsti9w..i3lpFdz07dQkUwZ2rkL8cnLXwz3SGe', 1, '2026-03-17 05:59:06', '2026-03-18 08:24:32'),
(8, 'hassan', 'analyst', 6, '$2y$12$aBYxboJaJtGQg2x9hA3BLO5A4SDnF/7L/V6rdYwFz6SpcYWuNedDu', 1, '2026-04-10 16:15:23', '2026-04-10 16:15:23'),
(9, 'manar', 'admin', 7, '$2y$12$lWrR0lDDui1pUI9UzGluDeaH/RU9Kuc4CIZLcbODTzVvr3rctdGp.', 1, '2026-04-10 19:52:15', '2026-04-10 19:54:07'),
(10, 'kk', 'analyst', 8, '$2y$12$mGbTrb1inMoGM80QxcETNehv.xB9Sc3nqExeXL6sx01e4LFr8pyIe', 0, '2026-04-11 13:29:40', '2026-04-11 13:31:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `analysts`
--
ALTER TABLE `analysts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_external` (`can_visit_outside`);

--
-- Indexes for table `analyst_monthly_incentives`
--
ALTER TABLE `analyst_monthly_incentives`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_month_analyst` (`month_key`,`analyst_id`);

--
-- Indexes for table `analyst_targets`
--
ALTER TABLE `analyst_targets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_analyst_month` (`analyst_id`,`target_month`);

--
-- Indexes for table `attendance_tracking`
--
ALTER TABLE `attendance_tracking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_expected_date` (`expected_date`),
  ADD KEY `idx_actual_date` (`actual_date`);

--
-- Indexes for table `barcodes`
--
ALTER TABLE `barcodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode_text` (`barcode_text`),
  ADD KEY `idx_booking` (`booking_id`),
  ADD KEY `idx_barcode` (`barcode_text`);

--
-- Indexes for table `barcode_print_logs`
--
ALTER TABLE `barcode_print_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_analyst_date` (`analyst_id`,`printed_at`),
  ADD KEY `idx_booking` (`booking_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uf_code` (`uf_code`),
  ADD UNIQUE KEY `barcode_text` (`barcode_text`),
  ADD KEY `fk_bookings_outside_analyst` (`analyst_outside_id`),
  ADD KEY `idx_analyst_date` (`analyst_id`,`created_at`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_uf` (`uf_code`),
  ADD KEY `idx_barcode` (`barcode_text`),
  ADD KEY `idx_attendance` (`attendance_status`);

--
-- Indexes for table `booking_previous_docs`
--
ALTER TABLE `booking_previous_docs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_booking_prev_docs_booking` (`booking_id`);

--
-- Indexes for table `booking_prev_docs`
--
ALTER TABLE `booking_prev_docs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_booking` (`booking_id`),
  ADD KEY `idx_date` (`doc_date`);

--
-- Indexes for table `booking_tests`
--
ALTER TABLE `booking_tests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_booking_test` (`booking_id`,`test_id`),
  ADD KEY `idx_test` (`test_id`);

--
-- Indexes for table `incentive_settings`
--
ALTER TABLE `incentive_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `materials_costs`
--
ALTER TABLE `materials_costs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monthly_incentives`
--
ALTER TABLE `monthly_incentives`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_analyst_month` (`analyst_id`,`month_year`),
  ADD UNIQUE KEY `unique_analyst_month` (`analyst_id`,`month_year`);

--
-- Indexes for table `results_final`
--
ALTER TABLE `results_final`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD UNIQUE KEY `barcode_text` (`barcode_text`),
  ADD KEY `fk_rf_analyst` (`analyst_id`),
  ADD KEY `idx_finalized` (`finalized_at`),
  ADD KEY `idx_barcode` (`barcode_text`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`k`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `test_costs`
--
ALTER TABLE `test_costs`
  ADD PRIMARY KEY (`test_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_analyst` (`analyst_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `analysts`
--
ALTER TABLE `analysts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `analyst_monthly_incentives`
--
ALTER TABLE `analyst_monthly_incentives`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `analyst_targets`
--
ALTER TABLE `analyst_targets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `attendance_tracking`
--
ALTER TABLE `attendance_tracking`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `barcodes`
--
ALTER TABLE `barcodes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `barcode_print_logs`
--
ALTER TABLE `barcode_print_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `booking_previous_docs`
--
ALTER TABLE `booking_previous_docs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `booking_prev_docs`
--
ALTER TABLE `booking_prev_docs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_tests`
--
ALTER TABLE `booking_tests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `materials_costs`
--
ALTER TABLE `materials_costs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=289;

--
-- AUTO_INCREMENT for table `monthly_incentives`
--
ALTER TABLE `monthly_incentives`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `results_final`
--
ALTER TABLE `results_final`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_tracking`
--
ALTER TABLE `attendance_tracking`
  ADD CONSTRAINT `fk_att_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barcodes`
--
ALTER TABLE `barcodes`
  ADD CONSTRAINT `fk_barcodes_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barcode_print_logs`
--
ALTER TABLE `barcode_print_logs`
  ADD CONSTRAINT `fk_printlogs_analyst` FOREIGN KEY (`analyst_id`) REFERENCES `analysts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_printlogs_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_analyst` FOREIGN KEY (`analyst_id`) REFERENCES `analysts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bookings_outside_analyst` FOREIGN KEY (`analyst_outside_id`) REFERENCES `analysts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `booking_prev_docs`
--
ALTER TABLE `booking_prev_docs`
  ADD CONSTRAINT `fk_prevdocs_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_tests`
--
ALTER TABLE `booking_tests`
  ADD CONSTRAINT `fk_bt_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bt_test` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `results_final`
--
ALTER TABLE `results_final`
  ADD CONSTRAINT `fk_rf_analyst` FOREIGN KEY (`analyst_id`) REFERENCES `analysts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_rf_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_analyst` FOREIGN KEY (`analyst_id`) REFERENCES `analysts` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
