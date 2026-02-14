-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2025 at 03:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vision_academy`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `author_id` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `priority` enum('normal','important','urgent') DEFAULT 'normal',
  `target_role` varchar(50) DEFAULT 'all',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `author_id`, `image_path`, `priority`, `target_role`, `start_date`, `end_date`, `created_at`) VALUES
(20, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', 2, NULL, 'urgent', 'all', '2025-12-22', NULL, '2025-12-22 13:29:17');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','late','excused') NOT NULL,
  `recorded_by` int(11) NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `class_id`, `subject_id`, `date`, `status`, `recorded_by`, `recorded_at`) VALUES
(2, 57, 12, 14, '2025-08-31', 'absent', 1, '2025-08-31 14:31:15'),
(3, 49, 12, 14, '2025-08-31', 'absent', 1, '2025-08-31 14:31:15'),
(5, 45, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(8, 60, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(9, 56, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(10, 51, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(11, 63, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(12, 38, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(13, 61, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(15, 55, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(16, 46, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(17, 42, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(18, 54, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(19, 62, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(20, 37, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(21, 40, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(22, 41, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(23, 44, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(24, 36, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(25, 34, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(26, 50, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(27, 39, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(28, 52, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(29, 47, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(30, 53, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(31, 59, 12, 14, '2025-08-31', 'present', 1, '2025-08-31 14:31:15'),
(32, 64, 13, 3, '2025-09-05', 'present', 7, '2025-09-05 17:26:12'),
(33, 57, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:33'),
(34, 49, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:33'),
(36, 45, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:33'),
(39, 60, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(40, 56, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(41, 51, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(42, 63, 12, 14, '2025-10-30', 'absent', 1, '2025-10-30 13:02:34'),
(43, 38, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(44, 61, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(46, 55, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(47, 46, 12, 14, '2025-10-30', 'absent', 1, '2025-10-30 18:53:02'),
(48, 42, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(49, 54, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(50, 62, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(51, 37, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(52, 40, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(53, 41, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(54, 44, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(55, 36, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(56, 47, 12, 14, '2025-10-30', 'absent', 1, '2025-10-30 18:53:02'),
(57, 53, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(58, 34, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(59, 50, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 18:53:02'),
(60, 59, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(61, 39, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(62, 52, 12, 14, '2025-10-30', 'present', 1, '2025-10-30 13:02:34'),
(63, 57, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(64, 49, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(66, 45, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(69, 60, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(70, 56, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(71, 51, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(72, 63, 12, 14, '2025-10-29', 'absent', 1, '2025-10-30 13:03:22'),
(73, 38, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(74, 61, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(76, 55, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(77, 46, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(78, 42, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(79, 54, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(80, 62, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(81, 37, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(82, 40, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(83, 41, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(84, 44, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(85, 36, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(86, 47, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(87, 53, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(88, 34, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(89, 50, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(90, 59, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(91, 39, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(92, 52, 12, 14, '2025-10-29', 'present', 1, '2025-10-30 13:03:22'),
(94, 46, 12, 14, '2025-10-31', 'present', 1, '2025-10-31 08:47:49'),
(95, 47, 12, 14, '2025-10-31', 'present', 1, '2025-10-31 08:47:49'),
(96, 50, 12, 14, '2025-10-31', 'present', 1, '2025-10-31 08:47:49'),
(97, 63, 12, 14, '2025-12-08', 'absent', 1, '2025-12-08 12:37:33'),
(98, 38, 12, 14, '2025-12-08', 'present', 1, '2025-12-08 12:37:33'),
(99, 74, 12, 14, '2025-12-08', 'present', 1, '2025-12-08 12:37:33'),
(100, 37, 12, 14, '2025-12-08', 'present', 1, '2025-12-08 12:37:33'),
(101, 36, 12, 14, '2025-12-08', 'present', 1, '2025-12-08 12:37:33'),
(102, 34, 12, 14, '2025-12-08', 'present', 1, '2025-12-08 12:37:33'),
(103, 71, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(104, 57, 12, 14, '2025-07-16', 'absent', 1, '2025-12-19 08:12:50'),
(105, 49, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(107, 45, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(108, 56, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(109, 51, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(110, 63, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(111, 38, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(112, 61, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(113, 74, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(114, 55, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(115, 46, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(116, 42, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(117, 54, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(118, 62, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(119, 37, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(120, 40, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(121, 41, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(122, 44, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(123, 36, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(124, 47, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(125, 53, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(126, 34, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(127, 50, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(128, 59, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(129, 39, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(130, 52, 12, 14, '2025-07-16', 'present', 1, '2025-12-19 08:12:50'),
(131, 71, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(132, 57, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(133, 49, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(135, 45, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(136, 56, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(137, 51, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(138, 63, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(139, 38, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(140, 61, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(141, 74, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(142, 55, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(143, 46, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(144, 42, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(145, 54, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(146, 62, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(147, 37, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(148, 40, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(149, 41, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(150, 44, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(151, 36, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(152, 47, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(153, 53, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(154, 34, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(155, 50, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(156, 59, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(157, 39, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(158, 52, 12, 14, '2025-12-18', 'present', 1, '2025-12-19 08:14:37'),
(159, 63, 12, 14, '2025-12-19', 'present', 1, '2025-12-19 13:28:49'),
(160, 38, 12, 14, '2025-12-19', 'present', 1, '2025-12-19 13:28:49'),
(161, 74, 12, 14, '2025-12-19', 'present', 1, '2025-12-19 13:28:49'),
(162, 37, 12, 14, '2025-12-19', 'present', 1, '2025-12-19 13:28:49'),
(163, 36, 12, 14, '2025-12-19', 'present', 1, '2025-12-19 13:28:49'),
(164, 34, 12, 14, '2025-12-19', 'present', 1, '2025-12-19 13:28:49');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-21 20:16:51'),
(2, 1, 'create_user', 'users', 2, NULL, '\"{\\\"username\\\":\\\"direct\\\",\\\"email\\\":\\\"dr@gm.com\\\",\\\"first_name\\\":\\\"belay\\\",\\\"last_name\\\":\\\"bell\\\",\\\"role\\\":\\\"director\\\",\\\"student_id\\\":\\\"\\\",\\\"teacher_id\\\":\\\"\\\",\\\"date_of_birth\\\":\\\"\\\",\\\"gender\\\":\\\"\\\",\\\"address\\\":\\\"\\\",\\\"phone\\\":\\\"\\\",\\\"class_id\\\":\\\"\\\",\\\"section_id\\\":\\\"\\\",\\\"enrollment_date\\\":\\\"2025-08-22\\\",\\\"qualifications\\\":\\\"\\\",\\\"date_of_hire\\\":\\\"2025-08-22\\\",\\\"guardian_name\\\":\\\"\\\",\\\"guardian_phone\\\":\\\"\\\",\\\"guardian_relation\\\":\\\"\\\"}\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 19:57:07'),
(3, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 19:58:17'),
(4, 2, 'add_class', 'classes', 1, NULL, '{\"class_name\":\"A\",\"class_numeric\":\"9\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:29:29'),
(5, 2, 'add_class', 'classes', 2, NULL, '{\"class_name\":\"A\",\"class_numeric\":\"9\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:29:59'),
(6, 2, 'delete_class', 'classes', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:30:32'),
(7, 2, 'delete_class', 'classes', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:30:37'),
(8, 1, 'create_user', 'users', 3, NULL, '\"{\\\"username\\\":\\\"teacher\\\",\\\"email\\\":\\\"tr@gm.com\\\",\\\"first_name\\\":\\\"hana\\\",\\\"last_name\\\":\\\"hh\\\",\\\"role\\\":\\\"teacher\\\",\\\"student_id\\\":\\\"\\\",\\\"teacher_id\\\":\\\"1\\\",\\\"date_of_birth\\\":\\\"2025-08-01\\\",\\\"gender\\\":\\\"female\\\",\\\"address\\\":\\\"hossana\\\",\\\"phone\\\":\\\"09999888884\\\",\\\"class_id\\\":\\\"\\\",\\\"section_id\\\":\\\"\\\",\\\"enrollment_date\\\":\\\"\\\",\\\"qualifications\\\":\\\"diploma\\\",\\\"date_of_hire\\\":\\\"2025-08-02\\\",\\\"guardian_name\\\":\\\"\\\",\\\"guardian_phone\\\":\\\"\\\",\\\"guardian_relation\\\":\\\"\\\"}\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:33:07'),
(9, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-22 20:34:15'),
(10, 2, 'delete_class', 'classes', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:58:21'),
(11, 2, 'add_class', 'classes', 3, NULL, '{\"class_name\":\"9\",\"class_numeric\":\"9\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 20:58:36'),
(12, 2, 'add_section', 'sections', 1, NULL, '{\"section_name\":\"A\",\"class_id\":\"3\",\"room_number\":\"001\",\"capacity\":\"40\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:09:28'),
(13, 1, 'create_user', 'users', 4, NULL, '{\"username\":\"stude\",\"email\":\"st@gm.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:47:18'),
(14, 1, 'update_user_status', 'users', 4, NULL, '\"{\\\"status\\\":\\\"inactive\\\"}\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:52:28'),
(15, 1, 'update_user_status', 'users', 4, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:52:34'),
(16, 1, 'delete_user', 'users', 4, '\"{\\\"id\\\":4,\\\"username\\\":\\\"stude\\\",\\\"email\\\":\\\"st@gm.com\\\",\\\"password\\\":\\\"$2y$10$HApjwVk\\\\\\/Xir978HNs2C5POCQ2QhZWYuaXjhDzdLXmNk1ypUYOH18i\\\",\\\"role\\\":\\\"student\\\",\\\"first_name\\\":\\\"abenezerr\\\",\\\"last_name\\\":\\\"bellw\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":null,\\\"created_at\\\":\\\"2025-08-23 00:47:18\\\",\\\"updated_at\\\":\\\"2025-08-23 00:52:34\\\"}\"', NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:55:21'),
(17, 1, 'create_user', 'users', 5, NULL, '{\"username\":\"stude\",\"email\":\"st@gm.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:56:14'),
(18, 5, 'login', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 21:56:27'),
(19, 5, 'update_profile', 'students', 2, NULL, '{\"phone\":\"2323232323\",\"address\":\"hossana\\r\\ngimbichu\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 22:47:46'),
(20, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 22:56:23'),
(21, 5, 'login', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-22 22:56:56'),
(22, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-23 16:23:02'),
(23, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 17:08:42'),
(24, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 17:41:16'),
(25, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 17:53:17'),
(26, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 17:54:52'),
(27, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 17:26:30'),
(28, 2, 'update_class', 'classes', 12, '{\"id\":12,\"class_name\":\"Grade 9\",\"class_numeric\":9,\"class_teacher_id\":null,\"academic_year\":\"2025\",\"created_at\":\"2025-08-23 21:07:10\",\"teacher_id\":null,\"first_name\":null,\"last_name\":null}', '{\"class_name\":\"Grade 9\",\"class_numeric\":\"9\",\"class_teacher_id\":\"1\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 17:34:11'),
(29, 2, 'update_class', 'classes', 12, '{\"id\":12,\"class_name\":\"Grade 9\",\"class_numeric\":9,\"class_teacher_id\":1,\"academic_year\":\"2025\",\"created_at\":\"2025-08-23 21:07:10\",\"teacher_id\":1,\"first_name\":\"hana\",\"last_name\":\"hh\"}', '{\"class_name\":\"Grade 9\",\"class_numeric\":\"9\",\"class_teacher_id\":\"1\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 17:34:32'),
(30, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 17:35:19'),
(31, 1, 'create_user', 'users', 96, NULL, '{\"username\":\"studnew\",\"email\":\"sst@gm.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 21:27:20'),
(32, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 21:27:45'),
(33, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-28 09:45:31'),
(34, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 10:25:40'),
(35, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 10:26:58'),
(36, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 10:58:42'),
(37, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 11:11:16'),
(38, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 11:11:37'),
(39, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 11:11:44'),
(40, 2, 'update_class', 'classes', 13, '{\"id\":13,\"class_name\":\"Grade 10\",\"class_numeric\":10,\"class_teacher_id\":null,\"academic_year\":\"2025\",\"created_at\":\"2025-08-23 21:07:10\",\"teacher_id\":null,\"first_name\":null,\"last_name\":null}', '{\"class_name\":\"Grade 10\",\"class_numeric\":\"10\",\"class_teacher_id\":\"7\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 11:16:03'),
(41, 1, 'add_subject', 'subjects', 1, NULL, '{\"subject_name\":\"maths\",\"subject_code\":\"math1\",\"description\":\"deplommm\",\"class_id\":\"12\",\"teacher_id\":\"1\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 11:20:16'),
(42, 1, 'add_subject', 'subjects', 2, NULL, '{\"subject_name\":\"english\",\"subject_code\":\"eng001\",\"description\":\"grade9\",\"class_id\":\"12\",\"teacher_id\":\"7\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 11:22:23'),
(43, 1, 'add_subject', 'subjects', 13, NULL, '{\"subject_name\":\"english\",\"subject_code\":\"eng001\",\"description\":\"grade9\",\"class_id\":\"12\",\"teacher_id\":\"7\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:23:05'),
(44, 1, 'update_subject', 'subjects', 7, NULL, '{\"subject_name\":\"Amharic\",\"subject_code\":\"AMH\",\"description\":\"Amharic language\",\"class_id\":\"\",\"teacher_id\":\"1\",\"subject_id\":\"7\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:23:24'),
(45, 1, 'update_subject', 'subjects', 10, NULL, '{\"subject_name\":\"Biology\",\"subject_code\":\"BIO\",\"description\":\"Biology\",\"class_id\":\"\",\"teacher_id\":\"7\",\"subject_id\":\"10\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:23:44'),
(46, 1, 'update_subject', 'subjects', 7, NULL, '{\"subject_name\":\"Amharic\",\"subject_code\":\"AMH\",\"description\":\"Amharic language\",\"class_id\":\"12\",\"teacher_id\":\"1\",\"subject_id\":\"7\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:24:16'),
(47, 1, 'delete_subject', 'subjects', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:26:47'),
(48, 1, 'add_subject', 'subjects', 14, NULL, '{\"subject_name\":\"Amharic\",\"subject_code\":\"AMH\",\"description\":\"amharic language\",\"class_id\":\"12\",\"teacher_id\":\"1\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:27:25'),
(49, 1, 'update_subject', 'subjects', 10, NULL, '{\"subject_name\":\"Biology\",\"subject_code\":\"BIO\",\"description\":\"Biology\",\"class_id\":\"12\",\"teacher_id\":\"7\",\"subject_id\":\"10\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 12:27:52'),
(50, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,40,63,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(51, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(52, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(53, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(54, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(55, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,34,57,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(56, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(57, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(58, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(59, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(60, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(61, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(62, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(63, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(64, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(65, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(66, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(67, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(68, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(69, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(70, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(71, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(72, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(73, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(74, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(75, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(76, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(77, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(78, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(79, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(80, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:03:11'),
(81, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,40,63,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(82, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(83, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(84, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(85, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(86, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,34,57,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(87, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(88, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(89, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(90, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(91, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(92, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(93, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(94, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(95, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(96, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(97, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(98, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(99, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(100, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(101, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(102, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(103, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(104, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(105, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(106, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(107, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(108, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(109, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(110, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(111, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:11:27'),
(112, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-08-31\",\"records_count\":28}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:12:28'),
(113, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-08-31\",\"records_count\":26}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:13:07'),
(114, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-08-31\",\"records_count\":28}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:14:19'),
(115, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-08-31\",\"records_count\":29}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:30:48'),
(116, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-08-31\",\"records_count\":29}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:30:58'),
(117, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-08-31\",\"records_count\":31}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 14:31:15'),
(118, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,40,63,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(119, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(120, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(121, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(122, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(123, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,34,57,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(124, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(125, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(126, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(127, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(128, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(129, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(130, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(131, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(132, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(133, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(134, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(135, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(136, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(137, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(138, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(139, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(140, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(141, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(142, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(143, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(144, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(145, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(146, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(147, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(148, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 15:12:05'),
(149, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,40,63,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(150, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(151, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(152, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(153, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(154, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,34,57,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(155, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(156, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(157, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(158, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(159, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(160, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(161, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(162, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(163, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(164, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(165, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(166, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(167, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(168, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(169, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(170, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(171, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(172, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(173, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(174, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(175, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(176, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(177, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(178, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(179, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 16:12:28'),
(180, 3, 'add_comment', 'teacher_comments', NULL, NULL, '{\"student_id\":\"33\",\"term\":\"term2\",\"teacher_id\":1}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 19:37:35'),
(181, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:19:06'),
(182, 2, 'update_subject', 'subjects', 10, NULL, '{\"subject_name\":\"Biology\",\"subject_code\":\"BIO\",\"description\":\"Biology\",\"class_id\":\"12\",\"teacher_id\":\"11\",\"subject_id\":\"10\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:24:02'),
(183, 1, 'update_user', 'users', 66, NULL, '{\"first_name\":\"Abebe\",\"last_name\":\"Kebede\",\"email\":\"student1A@ambicho.edu\",\"username\":\"student1_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S001A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-01-15\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111101\",\"guardian_name\":\"Kebede Guardian\",\"guardian_relation\":\"Father\",\"guardian_phone\":\"+251922222201\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:29:12'),
(184, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 20:29:39'),
(185, 2, 'update_subject', 'subjects', 10, NULL, '{\"subject_name\":\"Biology\",\"subject_code\":\"BIO\",\"description\":\"Biology\",\"class_id\":\"12\",\"teacher_id\":\"11\",\"subject_id\":\"10\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:33:50'),
(186, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"10\",\"teacher_id\":\"7\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:34:39'),
(187, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"9\",\"teacher_id\":\"15\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:35:06'),
(188, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"4\",\"teacher_id\":\"13\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:35:20'),
(189, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"12\",\"teacher_id\":\"16\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:35:37'),
(190, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"11\",\"teacher_id\":\"12\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:35:58'),
(191, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"3\",\"teacher_id\":\"8\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:36:11'),
(192, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"8\",\"teacher_id\":\"11\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:36:32'),
(193, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"5\",\"teacher_id\":\"14\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:36:45'),
(194, 1, 'update_user', 'users', 16, NULL, '{\"first_name\":\"Record\",\"last_name\":\"Officer1\",\"email\":\"officer1@ambicho.edu\",\"username\":\"officer1\",\"role\":\"record_officer\",\"status\":\"active\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:40:22'),
(195, 1, 'update_user', 'users', 16, NULL, '{\"first_name\":\"Record\",\"last_name\":\"Officer1\",\"email\":\"officer1@ambicho.edu\",\"username\":\"officer1\",\"role\":\"record_officer\",\"status\":\"active\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:41:27'),
(196, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 20:41:49'),
(197, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 20:54:17'),
(198, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-08-31 20:54:31'),
(199, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-31 21:25:22'),
(200, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 12:58:48'),
(201, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 13:00:00'),
(202, 5, 'login', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 13:14:48'),
(203, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 13:16:00'),
(204, 1, 'updated_system_settings', 'settings', NULL, NULL, '{\"setting_school_name\":\"Ambicho High School\",\"setting_school_address\":\"hossana ambicho, Ethiopia\",\"setting_school_phone\":\"+251 11 123 4567\",\"setting_school_email\":\"info@ambichohigh.edu.et\",\"setting_academic_year\":\"2025\",\"setting_grade_scale\":\"A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49\",\"setting_email_enabled\":\"1\",\"setting_email_from\":\"noreply@ambichohigh.edu.et\",\"setting_security_session_timeout\":\"30\",\"setting_theme_primary_color\":\"#0d6efd\",\"setting_theme_secondary_color\":\"#6c757d\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 13:54:21'),
(205, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-41.sql\",\"file_size\":\"112.13 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:41'),
(206, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-44.sql\",\"file_size\":\"112.42 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:44'),
(207, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-46.sql\",\"file_size\":\"112.70 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:46'),
(208, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-48.sql\",\"file_size\":\"112.98 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:48'),
(209, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-50.sql\",\"file_size\":\"113.26 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:50'),
(210, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-52.sql\",\"file_size\":\"113.54 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:52'),
(211, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-54.sql\",\"file_size\":\"113.82 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:54'),
(212, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-56.sql\",\"file_size\":\"114.10 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:56'),
(213, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-58.sql\",\"file_size\":\"114.38 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:08:58'),
(214, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-41.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:09:18'),
(215, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-44.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:09:27'),
(216, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-58.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:09:37'),
(217, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-56.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:09:44'),
(218, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-54.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:00'),
(219, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-46.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:16'),
(220, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-50.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:25'),
(221, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-48.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:32'),
(222, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-08-52.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:42'),
(223, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-52.sql\",\"file_size\":\"116.95 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:52'),
(224, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-54.sql\",\"file_size\":\"117.23 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:54'),
(225, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-57.sql\",\"file_size\":\"117.51 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:57'),
(226, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-59.sql\",\"file_size\":\"117.79 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:10:59'),
(227, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-01.sql\",\"file_size\":\"118.08 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:01'),
(228, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-03.sql\",\"file_size\":\"118.36 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:03'),
(229, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-05.sql\",\"file_size\":\"118.64 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:05'),
(230, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-07.sql\",\"file_size\":\"118.92 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:07'),
(231, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-09.sql\",\"file_size\":\"119.20 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:09'),
(232, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-11.sql\",\"file_size\":\"119.48 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:11'),
(233, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-13.sql\",\"file_size\":\"119.76 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:13'),
(234, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-15.sql\",\"file_size\":\"120.04 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:15'),
(235, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-52.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:31'),
(236, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-15.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:37'),
(237, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-13.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:43'),
(238, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-07.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:49'),
(239, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-03.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:54'),
(240, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-11.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:11:59'),
(241, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-01.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:12:42'),
(242, 5, 'login', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:13:28'),
(243, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-01 14:15:37'),
(244, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 14:17:12'),
(245, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[23,69,92,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(246, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(247, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(248, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(249, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(250, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(251, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(252, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(253, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(254, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(255, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(256, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(257, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(258, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(259, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(260, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(261, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(262, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(263, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(264, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(265, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(266, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(267, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(268, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(269, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(270, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(271, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(272, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(273, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(274, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(275, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 17:54:39'),
(276, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[23,69,92,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(277, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,60,80,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(278, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(279, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(280, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(281, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(282, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(283, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(284, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(285, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(286, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(287, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(288, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(289, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(290, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(291, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(292, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(293, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(294, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(295, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(296, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(297, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(298, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(299, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(300, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(301, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(302, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(303, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(304, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(305, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(306, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:02:23'),
(307, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20.699999999999999289457264239899814128875732421875,69,89.7000000000000028421709430404007434844970703125,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(308, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,60,80,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(309, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(310, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(311, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(312, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(313, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(314, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(315, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(316, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(317, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(318, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(319, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(320, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(321, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(322, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(323, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(324, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(325, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(326, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(327, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(328, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(329, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(330, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(331, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(332, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(333, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(334, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(335, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(336, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(337, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-01 18:22:28'),
(338, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:37:47'),
(339, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-02 13:38:11'),
(340, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20.699999999999999289457264239899814128875732421875,69,89.7000000000000028421709430404007434844970703125,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:11'),
(341, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:11'),
(342, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:11'),
(343, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:11'),
(344, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(345, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(346, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(347, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(348, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(349, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(350, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(351, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(352, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(353, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(354, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(355, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(356, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(357, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(358, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(359, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(360, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(361, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(362, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(363, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(364, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(365, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(366, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(367, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(368, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(369, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(370, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 13:55:12'),
(371, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[26,69,95,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(372, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(373, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(374, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(375, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(376, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(377, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(378, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(379, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(380, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(381, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(382, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(383, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(384, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(385, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(386, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(387, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(388, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(389, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(390, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(391, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(392, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(393, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(394, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(395, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(396, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(397, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(398, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(399, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(400, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(401, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:13:58'),
(402, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,69,89,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(403, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(404, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(405, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(406, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(407, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(408, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(409, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(410, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(411, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(412, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(413, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(414, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(415, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(416, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(417, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(418, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(419, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(420, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(421, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(422, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(423, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(424, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(425, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(426, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(427, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(428, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(429, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(430, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(431, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(432, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:15:29'),
(433, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,69.7000000000000028421709430404007434844970703125,89.7000000000000028421709430404007434844970703125,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(434, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(435, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(436, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(437, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(438, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(439, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(440, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(441, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(442, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(443, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(444, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(445, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(446, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(447, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(448, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(449, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(450, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(451, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(452, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(453, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(454, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(455, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(456, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(457, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(458, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(459, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(460, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(461, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(462, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(463, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:16:19'),
(464, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,69.900000000000005684341886080801486968994140625,89.900000000000005684341886080801486968994140625,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(465, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(466, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(467, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(468, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(469, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(470, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(471, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(472, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(473, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(474, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(475, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(476, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(477, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(478, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(479, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(480, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(481, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(482, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(483, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(484, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(485, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(486, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(487, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(488, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(489, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(490, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(491, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(492, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(493, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48'),
(494, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:24:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(495, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,69.900000000000005684341886080801486968994140625,89.900000000000005684341886080801486968994140625,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(496, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(497, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(498, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(499, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(500, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(501, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(502, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(503, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(504, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(505, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(506, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(507, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(508, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(509, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(510, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(511, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(512, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(513, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(514, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(515, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(516, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(517, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(518, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(519, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(520, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(521, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(522, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(523, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(524, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(525, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:22'),
(526, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,69.599999999999994315658113919198513031005859375,89.599999999999994315658113919198513031005859375,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(527, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(528, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(529, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(530, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(531, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(532, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(533, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(534, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(535, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(536, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(537, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(538, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(539, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(540, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(541, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(542, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(543, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(544, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(545, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(546, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(547, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(548, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(549, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(550, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(551, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(552, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(553, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(554, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(555, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(556, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:25:39'),
(557, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,65.599999999999994315658113919198513031005859375,85.599999999999994315658113919198513031005859375,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(558, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(559, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(560, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(561, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(562, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(563, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(564, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(565, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(566, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(567, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(568, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(569, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(570, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(571, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(572, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(573, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(574, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(575, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(576, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(577, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(578, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(579, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(580, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(581, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(582, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(583, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(584, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(585, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(586, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(587, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:27:44'),
(588, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,65.5,85.5,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(589, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(590, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(591, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(592, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(593, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(594, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(595, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(596, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(597, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(598, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(599, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(600, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(601, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(602, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(603, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(604, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(605, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(606, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(607, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(608, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(609, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(610, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(611, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(612, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(613, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(614, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(615, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(616, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(617, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(618, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:02'),
(619, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,65.400000000000005684341886080801486968994140625,85.400000000000005684341886080801486968994140625,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(620, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(621, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(622, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(623, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(624, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(625, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(626, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(627, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(628, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(629, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(630, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(631, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(632, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(633, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(634, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(635, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(636, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(637, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(638, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(639, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(640, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(641, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(642, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(643, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(644, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(645, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(646, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(647, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(648, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(649, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 14:41:23'),
(650, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-02 15:02:47'),
(651, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-02 15:24:23'),
(652, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":33,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,65.2000000000000028421709430404007434844970703125,85.2000000000000028421709430404007434844970703125,\"A\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(653, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(654, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(655, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(656, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(657, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(658, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(659, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(660, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(661, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(662, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(663, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(664, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(665, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(666, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(667, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(668, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(669, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(670, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(671, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(672, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(673, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(674, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(675, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(676, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(677, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(678, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(679, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(680, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(681, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(682, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-02 15:29:12'),
(683, 1, 'create_user', 'users', 97, NULL, '{\"username\":\"yabets\",\"email\":\"yb@gm.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:48:08'),
(684, 97, 'login', 'users', 97, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:48:35'),
(685, 1, 'assign_class', 'classes', 14, NULL, '{\"teacher_id\":\"8\",\"class_id\":\"14\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:53:03'),
(686, 1, 'assign_class', 'classes', 15, NULL, '{\"teacher_id\":\"16\",\"class_id\":\"15\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:53:23'),
(687, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"subject_id\":\"14\",\"teacher_id\":\"13\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:55:37'),
(688, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"subject_id\":\"10\",\"teacher_id\":\"3\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:56:17'),
(689, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"14\",\"subject_id\":\"10\",\"teacher_id\":\"10\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:56:34'),
(690, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"subject_id\":\"10\",\"teacher_id\":\"16\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:56:54'),
(691, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"14\",\"subject_id\":\"10\",\"teacher_id\":\"9\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:57:18'),
(692, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"15\",\"subject_id\":\"10\",\"teacher_id\":\"10\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 16:57:30'),
(693, 1, 'update_user', 'users', 27, NULL, '{\"first_name\":\"Teacher\",\"last_name\":\"Seven\",\"email\":\"teacher7@ambicho.edu\",\"username\":\"teacher7\",\"role\":\"teacher\",\"status\":\"active\",\"teacher_id\":\"T012\",\"date_of_hire\":\"2020-12-15\",\"teacher_dob\":\"1984-12-15\",\"teacher_gender\":\"female\",\"teacher_address\":\"Hossana, Ethiopia\",\"teacher_phone\":\"+251911111122\",\"qualifications\":\"BEd in Civics\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:01:59'),
(758, 1, 'create_user', 'users', 98, NULL, '{\"username\":\"drr\",\"email\":\"drr@gm.com\",\"role\":\"director\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:13:11'),
(759, 1, 'create_user', 'users', 99, NULL, '{\"username\":\"ttrr\",\"email\":\"trrr@gm.com\",\"role\":\"teacher\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:15:19'),
(760, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-05 17:16:06'),
(761, 1, 'update_user', 'users', 97, NULL, '{\"first_name\":\"yabets\",\"last_name\":\"gedion\",\"email\":\"yb@gm.com\",\"username\":\"yabets\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"SSD1718\",\"enrollment_date\":\"2025-09-05\",\"date_of_birth\":\"2007-01-19\",\"gender\":\"male\",\"class_id\":\"13\",\"section_id\":\"8\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"789898937837893\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"333667263762\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:20:25'),
(763, 1, 'update_user', 'users', 21, NULL, '{\"first_name\":\"Teacher\",\"last_name\":\"One\",\"email\":\"teacher1@ambicho.edu\",\"username\":\"teacher1\",\"role\":\"teacher\",\"status\":\"active\",\"teacher_id\":\"T006\",\"date_of_hire\":\"2020-06-15\",\"teacher_dob\":\"1984-11-15\",\"teacher_gender\":\"female\",\"teacher_address\":\"Hossana, Ethiopia\",\"teacher_phone\":\"+251911111116\",\"qualifications\":\"BEd in History\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:24:52'),
(764, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-05 17:24:58'),
(765, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"subject_id\":\"3\",\"teacher_id\":\"7\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:25:57'),
(766, 21, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"13\",\"subject_id\":\"3\",\"date\":\"2025-09-05\",\"records_count\":1}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-09-05 17:26:12'),
(767, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:35:18'),
(768, 97, 'login', 'users', 97, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-05 17:42:53'),
(769, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-14 07:07:58'),
(770, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 07:14:49'),
(771, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-14 07:15:08'),
(772, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 07:17:28'),
(773, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 07:18:16'),
(774, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:03:08'),
(775, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:04:35'),
(776, 1, 'view_contact_message', 'contact_messages', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:16:01'),
(777, 1, 'send_contact_reply', 'contact_messages', 1, NULL, '{\"subject\":\"Re: Registration\",\"message_length\":259}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:24:52'),
(778, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-17 19:40:20'),
(779, 1, 'update_contact_status', 'contact_messages', 1, '\"replied\"', '\"replied\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:45:45'),
(780, 1, 'update_contact_status', 'contact_messages', 1, '\"replied\"', '\"resolved\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:45:49'),
(781, 1, 'update_contact_status', 'contact_messages', 1, '\"resolved\"', '\"replied\"', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:45:51'),
(782, 1, 'view_contact_message', 'contact_messages', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 19:49:34'),
(783, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-17 20:09:54'),
(784, 1, 'send_contact_reply', 'contact_messages', 2, NULL, '{\"subject\":\"Re: Registration\",\"message_length\":368,\"reply_id\":\"2\",\"recipient\":\"ephremeriso8@gmail.com\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 20:28:45'),
(785, 1, 'send_contact_reply', 'contact_messages', 1, NULL, '{\"subject\":\"Re: Registration\",\"message_length\":375,\"reply_id\":\"3\",\"recipient\":\"bi@gm.com\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 20:30:20'),
(786, 1, 'create_user', 'users', 100, NULL, '{\"username\":\"teshe\",\"email\":\"ephremeriso8@gmail.com\",\"role\":\"admin\",\"email_sent\":true}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 21:34:33'),
(787, 1, 'add_parent', 'parents', 1, NULL, '{\"first_name\":\"Abenezer\",\"last_name\":\"Bell\",\"phone\":\"912311211\",\"email\":\"ab@gmail.com\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 22:17:29'),
(788, 1, 'add_parent', 'parents', 2, NULL, '{\"first_name\":\"Biruk\",\"last_name\":\"Manager\",\"phone\":\"922222201\",\"email\":\"rt@gm.com\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 22:20:18'),
(789, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"2\",\"student_id\":\"33\",\"relationship\":\"Father\",\"is_primary\":1}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 22:35:10'),
(790, 1, 'add_parent', 'parents', 3, NULL, '{\"first_name\":\"Kassa\",\"last_name\":\"Guardian\",\"phone\":\"+251922222214\",\"email\":\"ka@gm.com\",\"username\":\"kassa.guardian\",\"occupation\":\"sdfasdfasdfasdfa\",\"address\":\"hossana\\r\\ngimbichu\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 22:43:54'),
(791, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"3\",\"student_id\":\"46\",\"relationship\":\"Father\",\"is_primary\":0}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 22:50:44'),
(792, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"3\",\"student_id\":\"46\",\"relationship\":\"Mother\",\"is_primary\":1}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 22:59:00'),
(793, 1, 'update_parent_status', 'users', 101, '{\"status\":\"active\"}', '{\"status\":\"inactive\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:19:46'),
(794, 1, 'update_parent_status', 'users', 101, '{\"status\":\"inactive\"}', '{\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:19:51'),
(795, 1, 'update_parent_status', 'users', 101, '{\"status\":\"active\"}', '{\"status\":\"inactive\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:19:53'),
(796, 1, 'update_parent_status', 'users', 101, '{\"status\":\"inactive\"}', '{\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:19:55'),
(797, 1, 'update_parent_status', 'users', 101, '{\"status\":\"active\"}', '{\"status\":\"inactive\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:19:59'),
(798, 1, 'update_parent_status', 'users', 101, '{\"status\":\"inactive\"}', '{\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:20:06'),
(799, 1, 'update_parent_status', 'users', 101, '{\"status\":\"active\"}', '{\"status\":\"inactive\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:21:16'),
(800, 1, 'update_parent_status', 'users', 101, '{\"status\":\"inactive\"}', '{\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:21:26'),
(801, 1, 'delete_parent', 'parents', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:24:04'),
(802, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(803, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(804, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(805, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(806, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(807, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(808, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(809, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(810, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(811, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(812, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(813, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(814, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(815, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(816, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(817, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(818, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(819, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(820, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(821, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:21'),
(822, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:22'),
(823, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:22'),
(824, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:22'),
(825, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(826, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(827, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(828, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(829, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(830, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(831, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(832, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(833, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(834, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(835, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(836, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(837, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(838, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(839, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(840, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(841, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:30:23'),
(842, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(843, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(844, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(845, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(846, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(847, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(848, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(849, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(850, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(851, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(852, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(853, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(854, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(855, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(856, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(857, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(858, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(859, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(860, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(861, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:41'),
(862, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:42'),
(863, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(864, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(865, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(866, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(867, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(868, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(869, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(870, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(871, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(872, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(873, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(874, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(875, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(876, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(877, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(878, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(879, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(880, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(881, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:43'),
(882, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(883, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(884, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(885, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(886, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(887, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(888, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(889, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(890, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(891, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(892, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(893, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(894, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(895, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(896, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(897, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(898, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(899, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(900, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(901, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:31:48'),
(902, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(903, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(904, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(905, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(906, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(907, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(908, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(909, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(910, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(911, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(912, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(913, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(914, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(915, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(916, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(917, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(918, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(919, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(920, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(921, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:06'),
(922, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(923, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(924, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(925, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(926, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(927, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(928, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(929, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(930, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(931, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(932, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(933, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(934, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(935, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(936, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(937, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(938, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(939, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(940, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(941, 1, 'generate_pdf_report', 'reports', NULL, NULL, '{\"report_type\":\"summary\",\"status_filter\":\"\",\"search\":\"\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-17 23:33:07'),
(942, 1, 'update_parent', 'parents', 3, NULL, '{\"first_name\":\"Kassa\",\"last_name\":\"Guardian\",\"phone\":\"+251922222214\",\"email\":\"ka@gm.com\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 19:05:38'),
(944, 1, 'add_parent', 'parents', 4, NULL, '{\"first_name\":\"abebe\",\"last_name\":\"bell\",\"phone\":\"+251922222203\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"occupation\":\"asdfasdfas\",\"address\":\"hossana\\r\\ngimbichu\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 19:35:22'),
(945, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"4\",\"student_id\":\"35\",\"relationship\":\"Father\",\"is_primary\":0}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 19:36:01'),
(947, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-18 20:19:16'),
(949, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:13'),
(950, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-28.sql\",\"file_size\":\"384.91 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:28'),
(951, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-30.sql\",\"file_size\":\"385.19 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:31'),
(952, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-33.sql\",\"file_size\":\"385.48 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:33'),
(953, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-35.sql\",\"file_size\":\"385.76 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:35'),
(954, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-37.sql\",\"file_size\":\"386.04 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:37'),
(955, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-39.sql\",\"file_size\":\"386.32 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:39'),
(956, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-41.sql\",\"file_size\":\"386.60 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:41'),
(957, 1, 'create_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-44.sql\",\"file_size\":\"386.88 KB\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:44'),
(958, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-37.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:06:56'),
(959, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-44.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:07:08'),
(960, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-41.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:07:14'),
(961, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-33.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:07:24'),
(962, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-12-02.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:15'),
(963, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-39.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:17'),
(964, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-35.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:22'),
(965, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-30.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:25'),
(966, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-06-28.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:28'),
(967, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-09.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:31'),
(968, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-11-05.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:34'),
(969, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-59.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:12:36'),
(970, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-13-21.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:13:31'),
(971, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-12-40.sql\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:13:34'),
(972, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-18 21:28:30'),
(973, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 19:15:07'),
(975, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 19:39:33'),
(976, 16, 'mark_all_notifications_read', 'notifications', NULL, NULL, '{\"user_id\":16,\"count\":0}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 20:35:40'),
(977, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 20:36:23'),
(978, 1, 'updated_system_settings', 'settings', NULL, NULL, '{\"setting_school_name\":\"Ambicho High School\",\"setting_school_address\":\"hossana ambicho, Ethiopia\",\"setting_school_phone\":\"+251 11 123 4567\",\"setting_school_email\":\"info@ambichohigh.edu.et\",\"setting_academic_year\":\"2025\",\"setting_grade_scale\":\"A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49\",\"setting_email_enabled\":\"1\",\"setting_email_from\":\"noreply@ambichohigh.edu.et\",\"setting_security_session_timeout\":\"30\",\"setting_theme_primary_color\":\"#0d6efd\",\"setting_theme_secondary_color\":\"#6c757d\"}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 20:45:57'),
(979, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 20:47:09'),
(980, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15', '2025-10-19 20:50:07'),
(981, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-19 20:50:17'),
(982, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 21:15:21'),
(983, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 21:17:02'),
(984, 2, 'generate_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":\"12\",\"entries_processed\":1,\"errors\":0}', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-10-19 21:18:08'),
(985, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-24 16:29:43'),
(991, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-25 10:08:39'),
(992, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-25 10:14:15'),
(993, 1, 'updated_system_settings', 'settings', NULL, NULL, '{\"setting_school_name\":\"vision academy\",\"setting_school_address\":\"hossana adebabay, Ethiopia\",\"setting_school_phone\":\"+251 11 123 4567\",\"setting_school_email\":\"info@visionacdemy.edu.et\",\"setting_academic_year\":\"2025\",\"setting_grade_scale\":\"A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49\",\"setting_email_enabled\":\"1\",\"setting_email_from\":\"noreply@ambichohigh.edu.et\",\"setting_security_session_timeout\":\"30\",\"setting_theme_primary_color\":\"#0d6efd\",\"setting_theme_secondary_color\":\"#6c757d\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-25 11:48:21'),
(994, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 07:09:39'),
(995, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 07:58:57'),
(996, 1, 'update_user', 'users', 3, NULL, '{\"first_name\":\"hana\",\"last_name\":\"hh\",\"email\":\"tr@gm.com\",\"username\":\"teacher\",\"role\":\"teacher\",\"status\":\"active\",\"teacher_id\":\"1\",\"date_of_hire\":\"2025-08-02\",\"teacher_dob\":\"2025-08-01\",\"teacher_gender\":\"female\",\"teacher_address\":\"hossana\",\"teacher_phone\":\"09999888884\",\"qualifications\":\"diploma\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:00:59'),
(997, 1, 'update_user', 'users', 3, NULL, '{\"first_name\":\"hana\",\"last_name\":\"getachew\",\"email\":\"tr@gm.com\",\"username\":\"teacher\",\"role\":\"teacher\",\"status\":\"active\",\"teacher_id\":\"1\",\"date_of_hire\":\"2025-08-02\",\"teacher_dob\":\"2025-08-01\",\"teacher_gender\":\"female\",\"teacher_address\":\"hossana\",\"teacher_phone\":\"09999888884\",\"qualifications\":\"diploma\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:01:30'),
(998, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:02:08'),
(999, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:06:55'),
(1000, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:07:52'),
(1001, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:08:43'),
(1002, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:11:33'),
(1003, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:12:51'),
(1004, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:13:42'),
(1006, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:16:58'),
(1007, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belay\",\"last_name\":\"bell\",\"email\":\"dr@gm.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:17:45'),
(1008, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:18:11'),
(1009, 17, 'login', 'users', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 08:20:27'),
(1010, 17, 'login', 'users', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 10:59:13'),
(1013, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 11:11:50'),
(1014, 17, 'login', 'users', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 11:19:55'),
(1015, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 11:20:50'),
(1016, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 11:35:17'),
(1017, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 12:13:09'),
(1018, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 12:13:23'),
(1019, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 12:26:11'),
(1020, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 12:33:11'),
(1021, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 12:33:31'),
(1022, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:17:14'),
(1023, 1, 'view_contact_message', 'contact_messages', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:17:40'),
(1024, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:24:04'),
(1025, 17, 'login', 'users', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:26:39'),
(1026, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:27:36'),
(1027, 2, 'added_announcement', 'announcements', 1, NULL, '{\"title\":\"reg\",\"priority\":\"important\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:29:22'),
(1028, 17, 'login', 'users', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:30:22'),
(1029, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:31:04'),
(1030, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:31:36'),
(1031, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:32:49'),
(1033, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:40:06'),
(1034, 1, 'update_user', 'users', 16, NULL, '{\"first_name\":\"Record\",\"last_name\":\"Officer1\",\"email\":\"officer1@ambicho.edu\",\"username\":\"officer1\",\"role\":\"record_officer\",\"status\":\"active\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:41:37'),
(1035, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:42:38'),
(1036, 16, 'update_profile_picture', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:51:00'),
(1037, 16, 'update_profile_picture', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:51:35'),
(1038, 16, 'update_profile_picture', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 13:51:52'),
(1039, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:00:46'),
(1040, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:43:34'),
(1041, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 14:45:41'),
(1042, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 17:12:15'),
(1043, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 17:15:50'),
(1044, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 17:18:07'),
(1045, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 17:22:17'),
(1046, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 17:34:08'),
(1047, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 17:42:30'),
(1048, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:02:54'),
(1049, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:06:24'),
(1050, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:08:38'),
(1051, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:09:17'),
(1052, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:19:12'),
(1053, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:21:26'),
(1054, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:36:01'),
(1055, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:39:10'),
(1056, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:41:32'),
(1057, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:57:47'),
(1058, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-28 18:58:48'),
(1059, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 03:48:16'),
(1060, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 03:50:06'),
(1061, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 03:53:09'),
(1062, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 03:53:56'),
(1063, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:03:08'),
(1064, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:03:57'),
(1065, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:07:43'),
(1066, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:17:25'),
(1067, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:19:19'),
(1068, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:21:01'),
(1069, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:22:45'),
(1070, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:23:09'),
(1071, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:29:37'),
(1072, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:30:15'),
(1073, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:31:48'),
(1074, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:32:47'),
(1075, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:33:32'),
(1076, 1, 'update_user', 'users', 66, NULL, '{\"first_name\":\"Abebe\",\"last_name\":\"Kebede\",\"email\":\"student1A@ambicho.edu\",\"username\":\"student1_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S001A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-01-15\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"3\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111101\",\"guardian_name\":\"Kebede Guardian\",\"guardian_relation\":\"Father\",\"guardian_phone\":\"+251922222201\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:35:55'),
(1077, 1, 'update_user', 'users', 66, NULL, '{\"first_name\":\"Abebe\",\"last_name\":\"Kebede\",\"email\":\"student1A@ambicho.edu\",\"username\":\"student1_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S001A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-01-15\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"3\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111101\",\"guardian_name\":\"Kebede Guardian\",\"guardian_relation\":\"Father\",\"guardian_phone\":\"+251922222201\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:36:18'),
(1078, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:36:37'),
(1079, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:41:28'),
(1080, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:43:55'),
(1081, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 04:51:37'),
(1082, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 06:50:45'),
(1083, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 06:54:29'),
(1084, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:00:29'),
(1085, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:01:09'),
(1086, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:01:27'),
(1087, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:03:27'),
(1088, 2, 'assign_section', 'students', 35, NULL, '{\"section_id\":\"2\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:05:33'),
(1089, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:06:39'),
(1090, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:10:02'),
(1091, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:11:23'),
(1092, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:13:13'),
(1093, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:16:21'),
(1094, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:16:37'),
(1095, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:16:48'),
(1096, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:18:38'),
(1097, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:19:59'),
(1098, 1, 'create_user', 'users', 103, NULL, '{\"username\":\"amnuu\",\"email\":\"amu@gmail.com\",\"role\":\"record_officer\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:44:31'),
(1099, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:45:36'),
(1101, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 07:49:59'),
(1102, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:09:54'),
(1103, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:10:13'),
(1104, 1, 'updated_system_settings', 'settings', NULL, NULL, '{\"setting_school_name\":\"vision academy\",\"setting_school_address\":\"hossana adebabay, Ethiopia\",\"setting_school_phone\":\"+251 11 123 4567\",\"setting_school_email\":\"info@visionacdemy.edu.et\",\"setting_academic_year\":\"2025\",\"setting_grade_scale\":\"A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49\",\"setting_email_enabled\":\"1\",\"setting_email_from\":\"noreply@ambichohigh.edu.et\",\"setting_security_session_timeout\":\"30\",\"setting_theme_primary_color\":\"#4f5d72\",\"setting_theme_secondary_color\":\"#6c757d\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:14:00'),
(1105, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:14:40'),
(1106, 1, 'updated_system_settings', 'settings', NULL, NULL, '{\"setting_school_name\":\"adiss High School\",\"setting_school_address\":\"Addis Ababa, Ethiopia\",\"setting_school_phone\":\"+251 11 123 4567\",\"setting_school_email\":\"info@ambichohigh.edu.et\",\"setting_academic_year\":\"2025\",\"setting_grade_scale\":\"A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49\",\"setting_email_enabled\":\"1\",\"setting_email_from\":\"noreply@ambichohigh.edu.et\",\"setting_security_session_timeout\":\"30\",\"setting_theme_primary_color\":\"#1f2123\",\"setting_theme_secondary_color\":\"#6c757d\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:19:00'),
(1107, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:19:38'),
(1108, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:27:09'),
(1109, 1, 'view_contact_message', 'contact_messages', 4, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:27:25'),
(1110, 1, 'update_contact_status', 'contact_messages', 4, '\"read\"', '\"resolved\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:42:19'),
(1111, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:54:42'),
(1112, 1, 'view_contact_message', 'contact_messages', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:55:15'),
(1113, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:56:21'),
(1114, 1, 'view_contact_message', 'contact_messages', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:56:35'),
(1115, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 08:58:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1116, 1, 'update_contact_status', 'contact_messages', 6, '\"read\"', '\"replied\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:02:56'),
(1117, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-54.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:04:28'),
(1118, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-09-01_16-10-57.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:05:59'),
(1119, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-18_23-13-37.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:06:09'),
(1120, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-03-53.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:06:13'),
(1121, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-04-13.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:06:17'),
(1122, 1, 'download_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-06-22.sql\",\"file_size\":\"718.01 KB\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:06:28'),
(1123, 1, 'update_profile_picture', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:20:34'),
(1124, 1, 'update_profile_picture', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:24:57'),
(1125, 1, 'update_profile_picture', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:25:20'),
(1126, 1, 'update_profile_picture', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:27:48'),
(1127, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:28:57'),
(1128, 1, 'assign_section', 'students', 53, NULL, '{\"section_id\":\"5\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 09:29:20'),
(1129, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:26:46'),
(1130, 1, 'update_user', 'users', 66, NULL, '{\"first_name\":\"Abebebbb\",\"last_name\":\"Kebedevghjkl;\",\"email\":\"student1A@ambicho.edu\",\"username\":\"student1_sectionA\",\"role\":\"record_officer\",\"status\":\"active\",\"student_id\":\"S001A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-01-15\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"3\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111101\",\"guardian_name\":\"Kebede Guardian\",\"guardian_relation\":\"Father\",\"guardian_phone\":\"+251922222201\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:41:01'),
(1131, 1, 'update_user', 'users', 66, NULL, '{\"first_name\":\"Abebebbblll\",\"last_name\":\"Kebedevghjkl;\",\"email\":\"student1A@ambicho.edu\",\"username\":\"student1_sectionA\",\"role\":\"student\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:41:34'),
(1132, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abebe\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:44:27'),
(1133, 1, 'update_user', 'users', 6, NULL, '{\"first_name\":\"Adminghj\",\"last_name\":\"One\",\"email\":\"admin1@ambicho.edu\",\"username\":\"admin1\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:45:18'),
(1134, 1, 'update_user', 'users', 6, NULL, '{\"first_name\":\"Admin\",\"last_name\":\"One\",\"email\":\"admin1@ambicho.edu\",\"username\":\"admin1\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:45:25'),
(1135, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abeber\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:49:29'),
(1136, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abebe\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 11:49:36'),
(1137, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:22:21'),
(1138, 16, 'update_profile_picture', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:27:55'),
(1139, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:29:58'),
(1140, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abebehhjhjh\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:30:18'),
(1141, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abebe\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:30:31'),
(1142, 1, 'update_user', 'users', 101, NULL, '{\"first_name\":\"Kassaaas\",\"last_name\":\"Guardian\",\"email\":\"ka@gm.com\",\"username\":\"kassa.guardian\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:31:26'),
(1143, 1, 'update_user', 'users', 28, NULL, '{\"first_name\":\"Teacherrrr\",\"last_name\":\"Eight\",\"email\":\"teacher8@ambicho.edu\",\"username\":\"teacher8\",\"role\":\"teacher\",\"status\":\"active\",\"teacher_id\":\"T013\",\"date_of_hire\":\"2021-01-20\",\"teacher_dob\":\"1989-01-20\",\"teacher_gender\":\"male\",\"teacher_address\":\"Hossana, Ethiopia\",\"teacher_phone\":\"+251911111123\",\"qualifications\":\"MSc in Business\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:31:46'),
(1144, 1, 'update_user', 'users', 16, NULL, '{\"first_name\":\"Recordojkjkmmmm\",\"last_name\":\"Officer1\",\"email\":\"officer1@ambicho.edu\",\"username\":\"officer1\",\"role\":\"record_officer\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:32:17'),
(1145, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belayyy\",\"last_name\":\"bell\",\"email\":\"dr@gm.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:32:38'),
(1146, 1, 'update_user', 'users', 69, NULL, '{\"first_name\":\"Selammm\",\"last_name\":\"Girma\",\"email\":\"student4A@ambicho.edu\",\"username\":\"student4_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S004A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-04-30\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111104\",\"guardian_name\":\"Girma Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222204\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:36:07'),
(1147, 1, 'update_user', 'users', 69, NULL, '{\"first_name\":\"Selam\",\"last_name\":\"Girma\",\"email\":\"student4A@ambicho.edu\",\"username\":\"student4_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S004A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-04-30\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111104\",\"guardian_name\":\"Girma Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222204\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:36:14'),
(1148, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:38:05'),
(1149, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:45:07'),
(1150, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:45:59'),
(1151, 2, 'added_announcement', 'announcements', 2, NULL, '{\"title\":\"ghjk\",\"priority\":\"normal\",\"target_role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:49:35'),
(1152, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:50:17'),
(1153, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:57:58'),
(1154, 2, 'deleted_announcement', 'announcements', 2, '{\"id\":\"2\",\"title\":\"ghjk\",\"content\":\"ghjk\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"student\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 03:49:35\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:58:10'),
(1155, 2, 'added_announcement', 'announcements', 3, NULL, '{\"title\":\"hjkl\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":86}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:58:32'),
(1156, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:59:12'),
(1157, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:59:38'),
(1158, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 12:59:52'),
(1159, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:01:01'),
(1160, 2, 'added_announcement', 'announcements', 4, NULL, '{\"title\":\"fghjk\",\"priority\":\"normal\",\"target_role\":\"student\",\"notifications_sent\":63}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:01:21'),
(1161, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:01:42'),
(1162, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:01:53'),
(1163, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:10:07'),
(1164, 2, 'deleted_announcement', 'announcements', 4, '{\"id\":\"4\",\"title\":\"fghjk\",\"content\":\"121212\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"student\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:01:21\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:10:20'),
(1165, 2, 'deleted_announcement', 'announcements', 3, '{\"id\":\"3\",\"title\":\"hjkl\",\"content\":\"ghj\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 03:58:32\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:10:27'),
(1166, 2, 'added_announcement', 'announcements', 5, NULL, '{\"title\":\"jamo\",\"priority\":\"normal\",\"target_role\":\"record_officer\",\"notifications_sent\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:11:07'),
(1167, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:11:30'),
(1168, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:12:00'),
(1169, 2, 'added_announcement', 'announcements', 6, NULL, '{\"title\":\"ramo\",\"priority\":\"urgent\",\"target_role\":\"public\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:12:36'),
(1170, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:13:18'),
(1171, 2, 'deleted_announcement', 'announcements', 6, '{\"id\":\"6\",\"title\":\"ramo\",\"content\":\"ko,\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"urgent\",\"target_role\":\"public\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:12:35\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:13:26'),
(1172, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:13:33'),
(1173, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:16:15'),
(1174, 2, 'added_announcement', 'announcements', 7, NULL, '{\"title\":\"sdfgh\",\"priority\":\"normal\",\"target_role\":\"public\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:16:33'),
(1175, 2, 'added_announcement', 'announcements', 8, NULL, '{\"title\":\"4\",\"priority\":\"normal\",\"target_role\":\"public\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:16:43'),
(1176, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:20:59'),
(1177, 2, 'deleted_announcement', 'announcements', 8, '{\"id\":\"8\",\"title\":\"4\",\"content\":\"7898989\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"public\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:16:43\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:21:06'),
(1178, 2, 'deleted_announcement', 'announcements', 7, '{\"id\":\"7\",\"title\":\"sdfgh\",\"content\":\"tyghjk\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"public\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:16:33\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:21:11'),
(1179, 2, 'deleted_announcement', 'announcements', 5, '{\"id\":\"5\",\"title\":\"jamo\",\"content\":\"raow\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"record_officer\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:11:07\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:21:15'),
(1180, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:21:36'),
(1181, 2, 'create_event', 'events', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:22:05'),
(1182, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:22:34'),
(1183, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:22:57'),
(1184, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:23:55'),
(1185, 2, 'added_announcement', 'announcements', 9, NULL, '{\"title\":\"rghjk\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:30:03'),
(1186, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:30:16'),
(1187, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:31:24'),
(1188, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:35:13'),
(1189, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:35:26'),
(1190, 2, 'added_announcement', 'announcements', 10, NULL, '{\"title\":\"mvbmn\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:35:52'),
(1192, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:36:16'),
(1193, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:37:32'),
(1194, 2, 'added_announcement', 'announcements', 11, NULL, '{\"title\":\"mn,.,,\\/.\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:37:50'),
(1195, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:37:58'),
(1196, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:38:20'),
(1197, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:39:11'),
(1198, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:39:44'),
(1199, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:39:54'),
(1200, 2, 'added_announcement', 'announcements', 12, NULL, '{\"title\":\"bnm\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:40:13'),
(1201, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:40:21'),
(1202, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:43:10'),
(1203, 2, 'added_announcement', 'announcements', 13, NULL, '{\"title\":\"fghjk\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:43:31'),
(1204, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:43:40'),
(1205, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:45:52'),
(1206, 2, 'added_announcement', 'announcements', 14, NULL, '{\"title\":\"454\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":101}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:46:08'),
(1207, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:46:19'),
(1208, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:46:29'),
(1209, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:46:43'),
(1210, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:47:35'),
(1211, 2, 'updated_announcement', 'announcements', 14, '{\"id\":\"14\",\"title\":\"454\",\"content\":\"6564\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:46:08\"}', '{\"title\":\"454\",\"priority\":\"normal\",\"target_role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:47:51'),
(1212, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:48:10'),
(1213, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:48:51'),
(1214, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:49:27'),
(1215, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:49:40'),
(1217, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:50:39'),
(1218, 1, 'create_user', 'users', 104, NULL, '{\"username\":\"pruna\",\"email\":\"pr@gm.com\",\"role\":\"parent\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:52:57'),
(1220, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:55:45'),
(1221, 2, 'assign_section', 'students', 57, NULL, '{\"section_id\":\"6\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:57:57'),
(1222, 2, 'assign_section', 'students', 64, NULL, '{\"section_id\":\"8\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:59:30'),
(1223, 2, 'assign_section', 'students', 57, NULL, '{\"section_id\":\"6\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 13:59:45'),
(1224, 2, 'assign_section', 'students', 57, NULL, '{\"section_id\":\"7\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:04:30'),
(1225, 2, 'assign_section', 'students', 58, NULL, '{\"section_id\":\"7\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:04:51'),
(1226, 2, 'assign_section', 'students', 45, NULL, '{\"section_id\":\"7\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:05:10'),
(1227, 2, 'assign_section', 'students', 49, NULL, '{\"section_id\":\"7\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:09:17'),
(1228, 2, 'assign_section', 'students', 56, NULL, '{\"section_id\":\"7\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:09:36'),
(1229, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:31:31'),
(1230, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:32:24'),
(1231, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 14:42:09'),
(1232, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 19:30:09'),
(1233, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 19:31:13'),
(1234, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 19:32:16'),
(1235, 2, 'update_profile_picture', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 19:58:56'),
(1236, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:00:28'),
(1237, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:34:18'),
(1238, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:34:51'),
(1239, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:35:21'),
(1240, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:38:23'),
(1241, 16, 'add_student', 'students', 70, NULL, '\"{\\\"student_id\\\":\\\"sw111\\\",\\\"username\\\":\\\"mihretu\\\",\\\"email\\\":\\\"mire@gmail.com\\\",\\\"first_name\\\":\\\"mihretu\\\",\\\"last_name\\\":\\\"feleke\\\",\\\"date_of_birth\\\":\\\"2025-10-29\\\",\\\"gender\\\":\\\"male\\\",\\\"address\\\":\\\"ghjnk\\\",\\\"phone\\\":\\\"096789\\\",\\\"guardian_name\\\":\\\"vbnm\\\",\\\"guardian_phone\\\":\\\"09667\\\",\\\"guardian_relation\\\":\\\"pp\\\",\\\"class_id\\\":\\\"14\\\",\\\"section_id\\\":\\\"15\\\",\\\"enrollment_date\\\":\\\"2025-10-29\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:41:12'),
(1242, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:44:40'),
(1243, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:45:23'),
(1244, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:49:36'),
(1245, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:51:59'),
(1246, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,70,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1247, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1248, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1249, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1250, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":35,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1251, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":43,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1252, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1253, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1254, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:29'),
(1255, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1256, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1257, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1258, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":48,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1259, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1260, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1261, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1262, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1263, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1264, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1265, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1266, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1267, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1268, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1269, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1270, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1271, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1272, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1273, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1274, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1275, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-29 20:53:30'),
(1276, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:09:37'),
(1277, 16, 'update_teacher', 'teachers', 1, NULL, '{\"teacher_id\":\"\",\"first_name\":\"hana\",\"last_name\":\"getachew\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:12:35'),
(1278, 16, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"5\",\"student_id\":\"57\",\"relationship\":\"Father\",\"is_primary\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:15:11'),
(1279, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:17:41'),
(1280, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:18:29'),
(1281, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:18:54'),
(1282, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:20:48'),
(1283, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:21:36'),
(1284, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:31:09'),
(1285, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:34:28'),
(1286, 16, 'update_user', 'users', 69, NULL, '{\"first_name\":\"Selam\",\"last_name\":\"Girma\",\"email\":\"student4A@ambicho.edu\",\"username\":\"student4_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S004A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-04-30\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111104\",\"guardian_name\":\"Girma Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222204\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:34:51'),
(1287, 16, 'update_user', 'users', 69, NULL, '{\"first_name\":\"Selam\",\"last_name\":\"Girma\",\"email\":\"student4A@ambicho.edu\",\"username\":\"student4_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S004A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-04-30\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111104\",\"guardian_name\":\"Girma Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222204\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:35:30'),
(1288, 16, 'update_user', 'users', 69, NULL, '{\"first_name\":\"Selam\",\"last_name\":\"Girma\",\"email\":\"student4A@ambicho.edu\",\"username\":\"student4_sectionA\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S004A\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-04-30\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111104\",\"guardian_name\":\"Girma Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222204\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:38:59'),
(1289, 16, 'delete_student', 'students', 25, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:39:36'),
(1290, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:47:04'),
(1291, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 06:52:06'),
(1292, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 07:02:31'),
(1293, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 07:11:04'),
(1294, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 07:12:09'),
(1295, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 07:36:44'),
(1296, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 07:38:45'),
(1297, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:10:35'),
(1298, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:16:38'),
(1299, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:23:59'),
(1300, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:27:13'),
(1301, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:29:47'),
(1302, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:32:35'),
(1303, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:33:00'),
(1304, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:39:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1305, 1, 'update_user', 'users', 97, NULL, '{\"first_name\":\"yabets\",\"last_name\":\"gedion\",\"email\":\"yb@gm.com\",\"username\":\"yabets\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"SSD1718\",\"enrollment_date\":\"2025-09-05\",\"date_of_birth\":\"2007-01-19\",\"gender\":\"male\",\"class_id\":\"13\",\"section_id\":\"8\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"789898937837893\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"333667263762\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:55:35'),
(1306, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:57:03'),
(1307, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 08:58:51'),
(1308, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:00:24'),
(1309, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:03:42'),
(1310, 1, 'update_user', 'users', 97, NULL, '{\"first_name\":\"yabets\",\"last_name\":\"gedion\",\"email\":\"yb@gm.com\",\"username\":\"yabets\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"SSD1718\",\"enrollment_date\":\"2025-09-05\",\"date_of_birth\":\"2007-01-19\",\"gender\":\"male\",\"class_id\":\"13\",\"section_id\":\"8\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"789898937837893\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"333667263762\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:05:12'),
(1311, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:05:43'),
(1312, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:09:59'),
(1313, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:11:17'),
(1314, 1, 'update_user', 'users', 105, NULL, '{\"first_name\":\"mihretu\",\"last_name\":\"feleke\",\"email\":\"mire@gmail.com\",\"username\":\"mihretu\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"sw111\",\"enrollment_date\":\"2025-10-29\",\"date_of_birth\":\"2025-10-29\",\"gender\":\"male\",\"class_id\":\"14\",\"section_id\":\"15\",\"address\":\"ghjnk\",\"phone\":\"096789\",\"guardian_name\":\"vbnm\",\"guardian_relation\":\"pp\",\"guardian_phone\":\"09667\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:17:27'),
(1315, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:17:41'),
(1316, 16, 'update_user', 'users', 97, NULL, '{\"first_name\":\"yabets\",\"last_name\":\"gedion\",\"email\":\"yb@gm.com\",\"username\":\"yabets\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"SSD1718\",\"enrollment_date\":\"2025-09-05\",\"date_of_birth\":\"2007-01-19\",\"gender\":\"male\",\"class_id\":\"13\",\"section_id\":\"8\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"789898937837893\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"333667263762\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:18:17'),
(1317, 16, 'update_user', 'users', 97, NULL, '{\"first_name\":\"yabets\",\"last_name\":\"gedion\",\"email\":\"yb@gm.com\",\"username\":\"yabets\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"SSD1718\",\"enrollment_date\":\"2025-09-05\",\"date_of_birth\":\"2007-01-19\",\"gender\":\"male\",\"class_id\":\"13\",\"section_id\":\"8\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"789898937837893\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"333667263762\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 09:23:13'),
(1318, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 11:44:53'),
(1319, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 11:46:46'),
(1320, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 11:47:34'),
(1321, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 11:48:22'),
(1322, 2, 'added_announcement', 'announcements', 15, NULL, '{\"title\":\"fghj\",\"priority\":\"normal\",\"target_role\":\"public\",\"notifications_sent\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:01:10'),
(1323, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:02:07'),
(1324, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:02:27'),
(1325, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:04:07'),
(1326, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:13:21'),
(1327, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:14:17'),
(1328, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:14:36'),
(1329, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:14:47'),
(1330, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:16:02'),
(1332, 38, 'login', 'users', 38, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:16:47'),
(1333, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:17:33'),
(1334, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:17:44'),
(1335, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:21:30'),
(1336, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abebej\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:30:15'),
(1337, 1, 'update_user', 'users', 102, NULL, '{\"first_name\":\"abebej\",\"last_name\":\"bell\",\"email\":\"aap@gm.com\",\"username\":\"abebe.bell\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:30:32'),
(1338, 1, 'update_user', 'users', 104, NULL, '{\"first_name\":\"paru\",\"last_name\":\"paru\",\"email\":\"pr@gm.com\",\"username\":\"pruna\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:31:01'),
(1339, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belayyy\",\"last_name\":\"bell\",\"email\":\"dr@gm.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:32:20'),
(1340, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:38:13'),
(1341, 16, 'update_user', 'users', 97, NULL, '{\"first_name\":\"yabets\",\"last_name\":\"gedion\",\"email\":\"yb@gm.com\",\"username\":\"yabets\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"SSD1718\",\"enrollment_date\":\"2025-09-05\",\"date_of_birth\":\"2007-01-19\",\"gender\":\"male\",\"class_id\":\"13\",\"section_id\":\"8\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"789898937837893\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"333667263762\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:38:36'),
(1342, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:38:57'),
(1343, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:39:42'),
(1344, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sst@gm.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"22\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"232323232322\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"68777799997722\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:40:57'),
(1345, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:41:44'),
(1346, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 12:42:20'),
(1347, 96, 'update_profile_picture', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:00:43'),
(1348, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:01:44'),
(1349, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-10-30\",\"records_count\":30}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:02:34'),
(1350, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-10-29\",\"records_count\":30}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:03:22'),
(1351, 3, 'add_comment', 'teacher_comments', NULL, NULL, '{\"student_id\":\"63\",\"term\":\"term3\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:05:09'),
(1352, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:10:45'),
(1353, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:12:24'),
(1354, 2, 'generate_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":\"12\",\"entries_processed\":1,\"errors\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:16:05'),
(1355, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:16:20'),
(1356, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:19:26'),
(1357, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:20:13'),
(1358, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:21:51'),
(1359, 2, 'update_subject', 'subjects', 14, NULL, '{\"subject_name\":\"Amharic\",\"subject_code\":\"AMH\",\"description\":\"amharic language\",\"subject_id\":\"14\",\"update_subject\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:23:21'),
(1360, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:26:15'),
(1361, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 13:26:25'),
(1362, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 14:29:11'),
(1363, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:26:35'),
(1367, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:36:56'),
(1368, 1, 'update_parent', 'parents', 5, NULL, '{\"first_name\":\"paru\",\"last_name\":\"paru\",\"phone\":\"+251926345974\",\"email\":\"pr@gm.com\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:38:46'),
(1371, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:40:26'),
(1372, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"3\",\"student_id\":\"57\",\"relationship\":\"Father\",\"is_primary\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:41:40'),
(1373, 1, 'delete_user', 'users', 104, '\"{\\\"id\\\":\\\"104\\\",\\\"username\\\":\\\"pruna\\\",\\\"email\\\":\\\"pr@gm.com\\\",\\\"password\\\":\\\"$2y$10$jd\\\\\\/d2CJkYCc2.aP0gbZ5AeMP3iAu.JwW\\\\\\/NqVP9BKnUKwUOlTxeyRC\\\",\\\"role\\\":\\\"admin\\\",\\\"first_name\\\":\\\"paru\\\",\\\"last_name\\\":\\\"paru\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":\\\"2025-10-30 08:39:32\\\",\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-10-29 04:52:57\\\",\\\"updated_at\\\":\\\"2025-10-30 08:39:32\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:42:21'),
(1374, 1, 'update_parent', 'parents', 3, NULL, '{\"first_name\":\"Kassa\",\"last_name\":\"Guardian\",\"phone\":\"+251922222214\",\"email\":\"ka@gm.com\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:43:21'),
(1377, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:46:42'),
(1378, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:46:51'),
(1379, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:47:08'),
(1380, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:51:28'),
(1382, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 17:53:03'),
(1386, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:00:22'),
(1387, 1, 'add_parent', 'parents', 7, NULL, '{\"first_name\":\"Meseret\",\"last_name\":\"Handebo\",\"phone\":\"+251926345975\",\"email\":\"mm@gmail.com\",\"username\":\"meseret.handebo\",\"occupation\":\"\",\"address\":\"09\\/14\\/2002\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:02:49'),
(1388, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:03:26'),
(1389, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:04:05'),
(1390, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"7\",\"student_id\":\"57\",\"relationship\":\"Father\",\"is_primary\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:05:38'),
(1391, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:08:06'),
(1392, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:09:39'),
(1393, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:22:18'),
(1394, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:25:38'),
(1395, 2, 'added_announcement', 'announcements', 16, NULL, '{\"title\":\",.m,.\",\"priority\":\"normal\",\"target_role\":\"parent\",\"notifications_sent\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:26:03'),
(1396, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:26:17'),
(1397, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:31:39'),
(1398, 1, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"7\",\"student_id\":\"60\",\"relationship\":\"Father\",\"is_primary\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:32:10'),
(1399, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:32:23'),
(1400, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:37:04'),
(1401, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:38:52'),
(1402, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:39:46'),
(1403, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:46:44'),
(1404, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:47:04'),
(1405, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:47:11'),
(1406, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:47:23'),
(1407, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:47:33'),
(1408, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:47:52'),
(1409, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-10-30\",\"records_count\":4}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:53:02'),
(1410, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-30 18:53:58'),
(1411, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 06:19:06'),
(1412, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 06:19:35'),
(1413, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 06:28:50'),
(1414, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 06:41:52'),
(1415, 2, 'delete_schedule', 'class_schedules', 28, '{\"id\":\"28\",\"class_id\":\"12\",\"day_of_week\":\"monday\",\"period_number\":\"1\",\"subject_id\":\"14\",\"teacher_id\":\"1\",\"start_time\":\"08:00:00\",\"end_time\":\"08:45:00\",\"room_number\":\"\",\"created_by\":\"2\",\"created_at\":\"2025-10-19 12:18:08\",\"updated_at\":\"2025-10-19 12:18:08\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 06:51:09'),
(1416, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 07:25:33'),
(1417, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 07:26:48'),
(1418, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 07:32:58'),
(1419, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 07:47:32'),
(1420, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:02:05'),
(1421, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:12:54'),
(1422, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:16:59'),
(1423, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:17:28'),
(1424, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:18:08'),
(1425, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:20:36'),
(1426, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:25:47'),
(1427, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:33:48'),
(1428, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:35:02'),
(1429, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-10-31\",\"records_count\":4}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:47:36'),
(1430, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-10-31\",\"records_count\":4}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:47:41'),
(1431, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-10-31\",\"records_count\":4}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:47:49'),
(1432, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:53:07'),
(1433, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:54:14'),
(1434, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:55:09'),
(1435, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:55:30'),
(1436, 16, 'update_user', 'users', 93, NULL, '{\"first_name\":\"Elsa\",\"last_name\":\"Tadesse\",\"email\":\"student4E@ambicho.edu\",\"username\":\"student4_sectionE\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S004E\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2010-04-05\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"3\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111128\",\"guardian_name\":\"Tadesse Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222228\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:56:18'),
(1437, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:56:31'),
(1438, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 08:59:07'),
(1439, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:12:12'),
(1440, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:13:45'),
(1441, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:18:43'),
(1442, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:19:20'),
(1443, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:20:18'),
(1444, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:20:36'),
(1445, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:21:09'),
(1446, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:23:17'),
(1447, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 11:24:50'),
(1448, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:03:51'),
(1449, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:08:47'),
(1450, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:08:54'),
(1451, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:09:32'),
(1452, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:13:59'),
(1453, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:18:25'),
(1454, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:21:44'),
(1455, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:24:46'),
(1456, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:30:34'),
(1457, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:32:32'),
(1458, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-31 12:36:12'),
(1459, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 09:20:49'),
(1460, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 09:24:25'),
(1461, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 09:28:28'),
(1462, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 09:34:04'),
(1463, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 09:57:44'),
(1464, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:03:50'),
(1465, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:20:00'),
(1466, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-01 10:24:29'),
(1467, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 06:27:21'),
(1468, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 06:43:18'),
(1469, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 06:50:35'),
(1470, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 06:53:38'),
(1471, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:05:47'),
(1472, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:07:02'),
(1473, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:07:29'),
(1474, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:08:36'),
(1475, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:17:22'),
(1476, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:34:51'),
(1477, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 07:42:57'),
(1478, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 08:28:24'),
(1479, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 08:28:38'),
(1480, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 08:29:14'),
(1481, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 08:29:55'),
(1482, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 08:31:26'),
(1483, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 08:46:52'),
(1484, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:17:20'),
(1485, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:18:08'),
(1486, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:18:53'),
(1487, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:19:07'),
(1488, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:24:58'),
(1489, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:25:16'),
(1490, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:26:01'),
(1491, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:26:25'),
(1492, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:40:07'),
(1493, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:42:28'),
(1494, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 09:57:58'),
(1495, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:02:07'),
(1496, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:02:22'),
(1497, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:02:47'),
(1498, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:14:10'),
(1499, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:17:22'),
(1500, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:23:56'),
(1501, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:37:14'),
(1502, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:38:15'),
(1503, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:44:17'),
(1504, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:49:25'),
(1505, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 10:50:20'),
(1506, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:00:23'),
(1507, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 13:03:09'),
(1508, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:41:31'),
(1509, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:44:24'),
(1510, 1, 'add_class', 'classes', 16, NULL, '{\"class_name\":\"grade\",\"class_numeric\":\"10\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:49:24'),
(1511, 1, 'update_class', 'classes', 16, '{\"id\":\"16\",\"class_name\":\"grade\",\"class_numeric\":\"10\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\",\"created_at\":\"2025-11-03 05:49:24\",\"teacher_id\":\"15\",\"first_name\":\"Teacher\",\"last_name\":\"Nine\"}', '{\"class_name\":\"Grade\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:50:26'),
(1512, 1, 'update_class', 'classes', 16, '{\"id\":\"16\",\"class_name\":\"Grade\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\",\"created_at\":\"2025-11-03 05:49:24\",\"teacher_id\":\"15\",\"first_name\":\"Teacher\",\"last_name\":\"Nine\"}', '{\"class_name\":\"Grade10\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:50:53'),
(1513, 1, 'update_class', 'classes', 16, '{\"id\":\"16\",\"class_name\":\"Grade10\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\",\"created_at\":\"2025-11-03 05:49:24\",\"teacher_id\":\"15\",\"first_name\":\"Teacher\",\"last_name\":\"Nine\"}', '{\"class_name\":\"Grade1\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:54:15'),
(1514, 1, 'update_class', 'classes', 16, '{\"id\":\"16\",\"class_name\":\"Grade1\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\",\"created_at\":\"2025-11-03 05:49:24\",\"teacher_id\":\"15\",\"first_name\":\"Teacher\",\"last_name\":\"Nine\"}', '{\"class_name\":\"Grade1\",\"class_numeric\":\"1\",\"class_teacher_id\":\"15\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:54:18'),
(1515, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"10\",\"teacher_id\":\"15\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-03 14:55:52'),
(1516, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 07:47:14'),
(1517, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 07:49:36'),
(1518, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 07:50:31'),
(1519, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-04 07:51:40'),
(1520, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-24 17:58:29'),
(1521, 1, 'delete_user', 'users', 68, '\"{\\\"id\\\":\\\"68\\\",\\\"username\\\":\\\"student3_sectionA\\\",\\\"email\\\":\\\"student3A@ambicho.edu\\\",\\\"password\\\":\\\"$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC\\\\\\/.og\\\\\\/at2.uheWG\\\\\\/igi\\\",\\\"role\\\":\\\"student\\\",\\\"first_name\\\":\\\"Dawit\\\",\\\"last_name\\\":\\\"Hailu\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":null,\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-08-24 08:53:10\\\",\\\"updated_at\\\":\\\"2025-08-24 08:53:10\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-24 18:00:36'),
(1522, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 04:50:12'),
(1523, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 04:58:14'),
(1524, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 04:59:57'),
(1525, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:02:13'),
(1526, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:10:52');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1527, 16, 'update_teacher', 'teachers', 1, NULL, '{\"teacher_id\":\"\",\"first_name\":\"hana\",\"last_name\":\"getachew\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:15:40'),
(1528, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:48:48'),
(1529, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:50:06'),
(1530, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:50:36'),
(1531, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:52:19'),
(1532, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:54:57'),
(1533, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:55:58'),
(1534, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:57:00'),
(1535, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:57:37'),
(1536, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:58:45'),
(1537, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 05:59:26'),
(1538, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 06:09:21'),
(1539, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:31:23'),
(1540, 16, 'update_user', 'users', 105, NULL, '{\"first_name\":\"mihretu\",\"last_name\":\"feleke\",\"email\":\"mire@gmail.com\",\"username\":\"mihretu\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"sw111\",\"enrollment_date\":\"2025-10-29\",\"date_of_birth\":\"2025-10-29\",\"gender\":\"male\",\"class_id\":\"14\",\"section_id\":\"15\",\"address\":\"ghjnk\",\"phone\":\"096789\",\"guardian_name\":\"vbnm\",\"guardian_relation\":\"pp\",\"guardian_phone\":\"09667\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:31:45'),
(1541, 16, 'update_user', 'users', 105, NULL, '{\"first_name\":\"mihretuu\",\"last_name\":\"feleke\",\"email\":\"mire@gmail.com\",\"username\":\"mihretu\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"sw111\",\"enrollment_date\":\"2025-10-29\",\"date_of_birth\":\"2025-10-29\",\"gender\":\"male\",\"class_id\":\"14\",\"section_id\":\"15\",\"address\":\"ghjnk\",\"phone\":\"096789\",\"guardian_name\":\"vbnm\",\"guardian_relation\":\"pp\",\"guardian_phone\":\"09667\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:31:55'),
(1542, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:36:58'),
(1543, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:37:50'),
(1544, 16, 'delete_teacher', 'teachers', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:43:03'),
(1545, 16, 'delete_teacher', 'teachers', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:43:52'),
(1546, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:51:10'),
(1547, 1, 'update_teacher', 'teachers', 1, NULL, '{\"teacher_id\":\"\",\"first_name\":\"hana\",\"last_name\":\"getachew\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:51:56'),
(1548, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:54:26'),
(1549, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 07:55:23'),
(1550, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 08:00:09'),
(1551, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 10:35:51'),
(1552, 1, 'delete_user', 'users', 81, '\"{\\\"id\\\":\\\"81\\\",\\\"username\\\":\\\"student4_sectionC\\\",\\\"email\\\":\\\"student4C@gmail.com\\\",\\\"password\\\":\\\"$2y$10$nphAoeQhyQmj1E0fzlDiR.9MvEoZNUu0xRuM89y9j783vWCJLG.XO\\\",\\\"role\\\":\\\"student\\\",\\\"first_name\\\":\\\"Hirut\\\",\\\"last_name\\\":\\\"Demissie\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":\\\"2025-10-24 20:43:35\\\",\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-08-24 08:53:10\\\",\\\"updated_at\\\":\\\"2025-11-25 20:43:55\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 10:49:48'),
(1553, 1, 'create_user', 'users', 108, NULL, '{\"username\":\"studeB\",\"email\":\"Bst@gmail.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-26 10:59:35'),
(1554, 1, 'update_user', 'users', 72, NULL, '{\"first_name\":\"Yohannes\",\"last_name\":\"Alemu\",\"email\":\"student1B@gmail.com\",\"username\":\"student1_sectionB\",\"role\":\"student\",\"status\":\"active\",\"student_id\":\"S001B\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2008-07-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"3\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111107\",\"guardian_name\":\"Alemu Guardian\",\"guardian_relation\":\"Father\",\"guardian_phone\":\"+251922222207\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:34'),
(1555, 1, 'delete_user', 'users', 76, '\"{\\\"id\\\":\\\"76\\\",\\\"username\\\":\\\"student5_sectionB\\\",\\\"email\\\":\\\"student5B@gmail.com\\\",\\\"password\\\":\\\"$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC\\\\\\/.og\\\\\\/at2.uheWG\\\\\\/igi\\\",\\\"role\\\":\\\"student\\\",\\\"first_name\\\":\\\"Elias\\\",\\\"last_name\\\":\\\"Gebre\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":null,\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-08-24 08:53:10\\\",\\\"updated_at\\\":\\\"2025-11-25 20:42:27\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:21:49'),
(1556, 1, 'add_subject', 'subjects', 15, NULL, '{\"subject_name\":\"chh\",\"subject_code\":\"ch0101\",\"description\":\"zxcvb\",\"class_id\":\"\",\"teacher_id\":\"\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:27:28'),
(1557, 1, 'delete_subject', 'subjects', 15, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:27:58'),
(1558, 1, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"10\",\"teacher_id\":\"17\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:30:15'),
(1559, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:33:53'),
(1560, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:36:53'),
(1561, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-27 07:37:53'),
(1562, 1, 'create_user', 'users', 110, NULL, '{\"username\":\"fikir\",\"email\":\"arega@gmail.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 04:46:28'),
(1563, 1, 'delete_parent', 'parents', 4, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 05:15:18'),
(1564, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:19:06'),
(1565, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 07:22:05'),
(1566, 16, 'add_student', 'students', 74, NULL, '\"{\\\"username\\\":\\\"kak\\\",\\\"email\\\":\\\"kali@gmail.com\\\",\\\"first_name\\\":\\\"kaluar\\\",\\\"last_name\\\":\\\"ar\\\",\\\"date_of_birth\\\":\\\"2025-11-27\\\",\\\"gender\\\":\\\"male\\\",\\\"address\\\":\\\"sdd\\\",\\\"phone\\\":\\\"0926345974\\\",\\\"guardian_name\\\":\\\"sd\\\",\\\"guardian_phone\\\":\\\"0926345974\\\",\\\"guardian_relation\\\":\\\"s\\\",\\\"class_id\\\":\\\"12\\\",\\\"section_id\\\":\\\"2\\\",\\\"enrollment_date\\\":\\\"2025-11-28\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:02:49'),
(1567, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:07:59'),
(1568, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:12:20'),
(1569, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:19:21'),
(1570, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:20:10'),
(1571, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:22:03'),
(1572, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 08:30:53'),
(1573, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belayyy\",\"last_name\":\"bell\",\"email\":\"dr@gmail.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 09:45:08'),
(1574, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belay\",\"last_name\":\"bell\",\"email\":\"dr@gmail.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 09:47:37'),
(1575, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:06:12'),
(1576, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:06:36'),
(1577, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:07:08'),
(1578, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:09:58'),
(1579, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:11:18'),
(1580, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:41:34'),
(1581, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:46:43'),
(1582, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:51:00'),
(1583, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:53:19'),
(1584, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:55:14'),
(1585, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 10:57:13'),
(1586, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:00:32'),
(1587, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:03:07'),
(1588, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:18:44'),
(1589, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:19:14'),
(1590, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 11:30:50'),
(1591, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-28 12:07:56'),
(1592, 1, 'update_user', 'users', 3, NULL, '{\"first_name\":\"hana\",\"last_name\":\"getachew\",\"email\":\"tr@gmail.com\",\"username\":\"teacher\",\"role\":\"teacher\",\"status\":\"active\",\"date_of_hire\":\"2025-08-02\",\"teacher_dob\":\"2025-08-01\",\"teacher_gender\":\"female\",\"teacher_address\":\"hossanan\",\"teacher_phone\":\"09999888884\",\"qualifications\":\"diploma\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 18:38:54'),
(1593, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belay\",\"last_name\":\"bell\",\"email\":\"dr@gmail.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 18:39:05'),
(1594, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 19:08:20'),
(1595, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 19:10:38'),
(1596, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 19:17:17'),
(1597, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 19:57:08'),
(1598, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 19:59:12'),
(1599, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 19:59:46'),
(1600, 2, 'update_section', 'sections', 2, '{\"section_name\":\"A\",\"class_id\":\"12\",\"room_number\":\"G9-101\",\"capacity\":\"40\"}', '{\"section_name\":\"A\",\"class_id\":\"12\",\"room_number\":\"G9-101\",\"capacity\":\"40\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:06:16'),
(1601, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:14:20'),
(1602, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:21'),
(1603, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:23'),
(1604, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:25'),
(1605, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:27'),
(1606, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:29'),
(1607, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:31'),
(1608, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:32'),
(1609, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:34'),
(1610, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:38'),
(1611, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:40'),
(1612, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:42'),
(1613, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:43'),
(1614, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:45'),
(1615, 2, 'remove_teacher_assignment', 'class_subjects', 32, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:22:47'),
(1616, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:16'),
(1617, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:17'),
(1618, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:19'),
(1619, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:21'),
(1620, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:23'),
(1621, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:25'),
(1622, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:26'),
(1623, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:28'),
(1624, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:30'),
(1625, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:32'),
(1626, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:34'),
(1627, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:36'),
(1628, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:38'),
(1629, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:39'),
(1630, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:41'),
(1631, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:43'),
(1632, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:45'),
(1633, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:23:47'),
(1634, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:11'),
(1635, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:13'),
(1636, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:15'),
(1637, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:18'),
(1638, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:21'),
(1639, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:23'),
(1640, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:25'),
(1641, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:27'),
(1642, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:29'),
(1643, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:31'),
(1644, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:33'),
(1645, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:35'),
(1646, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:37'),
(1647, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:39'),
(1648, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:41'),
(1649, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:43'),
(1650, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:46'),
(1651, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:48'),
(1652, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:50'),
(1653, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:52'),
(1654, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:54'),
(1655, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:56'),
(1656, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:58'),
(1657, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:26:59'),
(1658, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:27:01'),
(1659, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:27:03'),
(1660, 2, 'remove_teacher_assignment', 'class_subjects', 33, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:27:05'),
(1661, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:32:29'),
(1662, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:39:16'),
(1663, 2, 'remove_teacher_assignment', 'class_subjects', 34, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:39:24'),
(1664, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"16\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:39:36'),
(1665, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 20:40:00'),
(1666, 2, 'assign_section', 'students', 71, NULL, '{\"section_id\":\"3\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:08:58'),
(1667, 2, 'assign_section', 'students', 71, NULL, '{\"section_id\":\"2\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:09:13'),
(1668, 2, 'assign_section', 'students', 71, NULL, '{\"section_id\":\"3\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:10:11'),
(1669, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:15:30'),
(1670, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:15:52'),
(1671, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:23:58'),
(1672, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:25:52'),
(1673, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:26:08'),
(1674, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:28:12'),
(1675, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:54:33'),
(1676, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:54:54'),
(1677, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:56:06'),
(1678, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 21:56:24'),
(1679, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 22:08:33'),
(1680, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-30 22:09:52'),
(1681, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 07:25:30'),
(1682, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 08:04:57'),
(1683, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:02:34'),
(1684, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:04:41'),
(1685, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:05:28'),
(1686, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:06:08'),
(1687, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:07:15'),
(1688, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:07:31'),
(1689, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1690, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1691, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1692, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1693, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1694, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1695, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1696, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1697, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1698, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1699, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1700, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1701, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1702, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:31'),
(1703, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1704, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1705, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1706, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1707, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1708, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1709, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1710, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1711, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1712, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1713, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1714, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1715, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1716, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1717, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:40:32'),
(1718, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:41:55'),
(1719, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:42:39'),
(1720, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:49:30'),
(1721, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 18:49:42'),
(1722, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 19:18:37'),
(1723, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 19:59:43'),
(1724, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:04:17'),
(1725, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:05:05'),
(1726, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:10:32'),
(1727, 2, 'remove_teacher_assignment', 'class_subjects', 30, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:19:45');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1728, 2, 'remove_teacher_assignment', 'class_subjects', 18, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:19:56'),
(1729, 2, 'remove_teacher_assignment', 'class_subjects', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:20:03'),
(1730, 2, 'remove_teacher_assignment', 'class_subjects', 35, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:20:14'),
(1731, 2, 'remove_teacher_assignment', 'class_subjects', 36, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:20:23'),
(1732, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"section_id\":\"6\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:28:33'),
(1733, 2, 'remove_teacher_assignment', 'class_subjects', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:28:47'),
(1734, 2, 'remove_teacher_assignment', 'class_subjects', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:29:24'),
(1735, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:29:28'),
(1736, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:07'),
(1737, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:09'),
(1738, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:11'),
(1739, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:13'),
(1740, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:16'),
(1741, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:19'),
(1742, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:22'),
(1743, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:25'),
(1744, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:27'),
(1745, 2, 'remove_teacher_assignment', 'class_subjects', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:32'),
(1746, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"section_id\":\"2\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:30:51'),
(1747, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"section_id\":\"8\",\"subject_id\":\"14\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:31:23'),
(1748, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:31:40'),
(1749, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-01 20:31:53'),
(1750, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 17:53:29'),
(1751, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-03 18:04:14'),
(1752, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:22:01'),
(1753, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:24:55'),
(1754, 2, 'add_subject', 'subjects', 16, NULL, '{\"subject_name\":\"chabo\",\"subject_code\":\"cabb\",\"description\":\"sdfg\",\"class_id\":\"\",\"section_id\":\"\",\"teacher_id\":\"\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:31:02'),
(1755, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:31:45'),
(1756, 1, 'create_user', 'users', 112, NULL, '{\"username\":\"xcvbncvbn\",\"email\":\"xcvb@gmail.com\",\"role\":\"teacher\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:32:53'),
(1757, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:33:09'),
(1758, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"12\",\"section_id\":\"2\",\"subject_id\":\"16\",\"teacher_id\":\"18\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:34:35'),
(1759, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:38:55'),
(1760, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:42:01'),
(1761, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:48:42'),
(1762, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:50:15'),
(1763, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:51:44'),
(1764, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 16:51:57'),
(1765, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 17:00:10'),
(1766, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 17:02:11'),
(1767, 1, 'update_user', 'users', 21, NULL, '{\"first_name\":\"Teacher\",\"last_name\":\"One\",\"email\":\"teacher1@gmail.com\",\"username\":\"teacher1\",\"role\":\"teacher\",\"status\":\"active\",\"date_of_hire\":\"2020-06-15\",\"teacher_dob\":\"1984-11-15\",\"teacher_gender\":\"female\",\"teacher_address\":\"Hossana, Ethiopia\",\"teacher_phone\":\"+251911111116\",\"qualifications\":\"BEd in History\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 17:22:05'),
(1768, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 17:22:36'),
(1769, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 17:59:06'),
(1770, 2, 'assign_teacher_subject', 'class_subjects', NULL, NULL, '{\"class_id\":\"13\",\"section_id\":\"8\",\"subject_id\":\"10\",\"teacher_id\":\"7\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 17:59:46'),
(1771, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 18:00:01'),
(1772, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 18:02:50'),
(1773, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 18:03:24'),
(1774, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 18:03:37'),
(1775, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-05 18:45:24'),
(1776, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 05:53:04'),
(1777, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 06:54:33'),
(1778, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 06:57:47'),
(1779, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:18:22'),
(1780, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:31:47'),
(1781, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:32:12'),
(1782, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:32:49'),
(1783, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:33:13'),
(1784, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:33:35'),
(1785, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:43:56'),
(1786, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:45:05'),
(1787, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:46:08'),
(1788, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 07:49:26'),
(1789, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:00:35'),
(1790, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:10'),
(1791, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:10'),
(1792, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:10'),
(1793, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,60,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:10'),
(1794, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:10'),
(1795, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1796, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1797, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1798, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1799, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1800, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1801, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1802, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1803, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1804, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1805, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1806, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1807, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1808, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1809, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1810, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1811, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1812, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1813, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,55,78,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1814, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1815, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1816, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1817, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1818, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,66,89,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:25:11'),
(1819, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:26:01'),
(1820, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":12,\"section_id\":3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:26:31'),
(1821, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:26:54'),
(1822, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:28:31'),
(1823, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 08:31:15'),
(1824, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[25,0,0,7.5,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1825, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,20,50,35,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1826, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1827, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1828, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1829, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1830, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1831, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1832, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1833, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1834, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1835, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1836, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1837, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1838, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1839, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1840, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1841, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1842, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1843, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1844, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1845, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1846, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1847, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1848, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1849, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1850, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1851, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1852, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:44:49'),
(1853, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[25,2,50,32.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1854, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,20,50,35,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1855, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1856, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1857, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1858, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1859, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1860, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1861, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1862, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1863, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1864, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1865, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1866, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1867, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1868, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1869, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1870, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1871, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1872, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1873, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1874, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1875, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1876, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1877, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1878, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1879, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1880, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1881, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 09:45:34'),
(1882, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[30,20,46.8,36.4,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1883, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,39,26.4,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1884, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1885, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,20,50,35.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1886, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,45,32.4,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1887, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,50,34.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1888, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1889, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1890, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,23.4,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1891, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23.2,15,33.5,26.71,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1892, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,28.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1893, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1894, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,28.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1895, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1896, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1897, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,23.4,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1898, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1899, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1900, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1901, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,43.9,28.849999999999998,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1902, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1903, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1904, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1905, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,47.4,30.599999999999998,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1906, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,28.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1907, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1908, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,28.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1909, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,45,29.4,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1910, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,31.9,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:12:11'),
(1911, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[30,20,46.8,96.8,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1912, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1913, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1914, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,20,50,93,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1915, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,45,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1916, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,50,88,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1917, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1918, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1919, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1920, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23.2,15,33.5,71.7,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1921, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1922, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[20,40,45,105,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1923, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1924, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1925, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1926, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1927, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1928, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1929, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1930, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,43.9,66.9,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1931, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1932, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1933, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1934, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,47.4,70.4,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1935, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1936, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1937, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1938, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1939, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:28:39'),
(1940, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:35:40'),
(1941, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:39:15'),
(1942, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:40:06'),
(1943, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[30,20,46.8,96.8,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1944, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1945, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1946, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,20,50,93,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1947, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,45,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1948, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,50,88,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1949, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1950, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1951, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1952, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23.2,15,33.5,71.7,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1953, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1954, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[20,40,45,105,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1955, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1956, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1957, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1958, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1959, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1960, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1961, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1962, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,43.9,66.9,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1963, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1964, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1965, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1966, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,47.4,70.4,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1967, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1968, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1969, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1970, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1971, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:49:45'),
(1972, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[30,20,46.8,96.8,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1973, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,39,62,\"C\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1974, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1975, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,20,50,93,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1976, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,45,83,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1977, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,15,50,88,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1978, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1979, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1980, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1981, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23.2,15,33.5,71.7,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1982, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1983, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[20,20,45,85,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1984, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1985, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1986, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1987, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,33,56,\"D\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1988, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1989, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1990, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1991, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,43.9,66.9,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1992, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1993, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1994, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1995, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,47.4,70.4,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1996, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1997, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1998, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,44,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(1999, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,45,68,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(2000, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term2\",\"scores\":[23,0,50,73,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 10:55:41'),
(2001, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[25,2,50,77,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2002, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,20,50,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2003, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[30,20,50,100,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2004, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2005, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2006, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2007, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2008, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2009, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2010, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2011, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2012, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2013, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2014, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2015, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2016, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2017, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2018, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2019, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2020, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2021, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2022, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2023, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2024, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2025, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2026, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2027, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2028, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2029, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:04:42'),
(2030, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[25,2,50,77,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2031, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,20,50,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2032, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[30,20,50,100,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2033, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2034, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2035, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2036, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2037, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2038, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2039, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2040, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2041, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2042, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2043, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2044, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2045, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2046, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2047, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2048, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2049, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2050, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2051, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2052, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2053, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2054, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2055, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2056, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2057, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2058, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:13'),
(2059, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[25,2,50.1,77.1,\"B+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2060, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[20,20,50,90,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2061, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[30,20,50,100,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2062, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2063, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2064, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2065, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2066, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2067, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2068, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2069, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2070, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2071, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2072, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2073, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(2074, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2075, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2076, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2077, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2078, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2079, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2080, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2081, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2082, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2083, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2084, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2085, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2086, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2087, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term3\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:06:23'),
(2088, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:07:41'),
(2089, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:31:03'),
(2090, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:37:58'),
(2091, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:38:22'),
(2092, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:39:34'),
(2093, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-12-08\",\"records_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 11:58:18'),
(2094, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:00:39'),
(2095, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:06:30'),
(2096, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:08:43'),
(2097, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:09:35'),
(2098, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:37:01'),
(2099, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-12-08\",\"records_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:37:27'),
(2100, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-12-08\",\"records_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:37:33'),
(2101, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:37:42'),
(2102, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-08 12:37:56'),
(2103, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 13:48:08'),
(2104, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 13:50:33'),
(2105, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:04:07'),
(2106, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:08:37'),
(2107, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:17:26'),
(2108, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:27:53'),
(2109, 2, 'delete_user', 'users', 47, '\"{\\\"id\\\":\\\"47\\\",\\\"username\\\":\\\"student12\\\",\\\"email\\\":\\\"student12@gmail.com\\\",\\\"password\\\":\\\"$2y$10$kSNJqelN\\\\\\/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a\\\",\\\"role\\\":\\\"student\\\",\\\"first_name\\\":\\\"Student\\\",\\\"last_name\\\":\\\"Twelve\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":null,\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-08-23 08:52:30\\\",\\\"updated_at\\\":\\\"2025-11-25 20:35:14\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:37:18'),
(2110, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:48:17'),
(2111, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-04-55.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:48:57'),
(2112, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-05-46.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:49:06'),
(2113, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-06-22.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:49:11'),
(2114, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-13-42.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:49:16'),
(2115, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-15-45.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:49:21'),
(2116, 1, 'delete_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-10-29_10-13-58.sql\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:49:28'),
(2117, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:52:50'),
(2118, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 14:57:54'),
(2119, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:13:21'),
(2120, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:13:45'),
(2121, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:14:14'),
(2122, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:20:48'),
(2123, 96, 'update_profile', 'students', 63, NULL, '{\"phone\":\"+251945900094\",\"address\":\"hossana\\r\\ngimbichu\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:22:59'),
(2124, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:37:45'),
(2125, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:39:31'),
(2126, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 15:40:09'),
(2127, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 16:01:04'),
(2128, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 18:16:19'),
(2129, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 18:17:20'),
(2130, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 18:19:29'),
(2131, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 18:36:50'),
(2132, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 18:40:12'),
(2133, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 18:40:27'),
(2134, 16, 'add_parent', 'parents', 8, NULL, '{\"first_name\":\"arega\",\"last_name\":\"ma\",\"phone\":\"+25192625122\",\"email\":\"aregab@gmail.com\",\"username\":\"arega.ma\",\"occupation\":\"hgh\",\"address\":\"ghhg\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 19:13:13'),
(2135, 16, 'delete_parent', 'parents', 8, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 19:13:31'),
(2136, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 19:54:26'),
(2137, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 19:55:34'),
(2138, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 19:55:50'),
(2139, 2, 'added_announcement', 'announcements', 17, NULL, '{\"title\":\"hjk\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":70}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 19:57:54'),
(2140, 2, 'added_announcement', 'announcements', 18, NULL, '{\"title\":\"hjk\",\"priority\":\"normal\",\"target_role\":\"all\",\"notifications_sent\":70}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:00:36'),
(2141, 2, 'deleted_announcement', 'announcements', 18, '{\"id\":\"18\",\"title\":\"hjk\",\"content\":\"hj\",\"author_id\":\"2\",\"image_path\":\"assets\\/img\\/uploads\\/announcements\\/69387fe3f298f.png\",\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-12-09\",\"end_date\":null,\"created_at\":\"2025-12-09 11:00:35\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:00:53'),
(2142, 2, 'deleted_announcement', 'announcements', 17, '{\"id\":\"17\",\"title\":\"hjk\",\"content\":\"hj\",\"author_id\":\"2\",\"image_path\":\"assets\\/img\\/uploads\\/announcements\\/69387f41d13f8.png\",\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-12-09\",\"end_date\":null,\"created_at\":\"2025-12-09 10:57:53\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:00:57'),
(2143, 2, 'deleted_announcement', 'announcements', 16, '{\"id\":\"16\",\"title\":\",.m,.\",\"content\":\"kl;\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"parent\",\"start_date\":\"2025-10-30\",\"end_date\":null,\"created_at\":\"2025-10-30 09:26:03\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:01'),
(2144, 2, 'deleted_announcement', 'announcements', 15, '{\"id\":\"15\",\"title\":\"fghj\",\"content\":\"hjhjhjhyuytyutyu\",\"author_id\":\"2\",\"image_path\":\"assets\\/img\\/uploads\\/announcements\\/69035386d9573.jpg\",\"priority\":\"normal\",\"target_role\":\"public\",\"start_date\":\"2025-10-30\",\"end_date\":null,\"created_at\":\"2025-10-30 03:01:10\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:04'),
(2145, 2, 'deleted_announcement', 'announcements', 14, '{\"id\":\"14\",\"title\":\"454\",\"content\":\"6564\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"student\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:46:08\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:10'),
(2146, 2, 'deleted_announcement', 'announcements', 11, '{\"id\":\"11\",\"title\":\"mn,.,,\\/.\",\"content\":\"bbvbnnm\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:37:50\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:14'),
(2147, 2, 'deleted_announcement', 'announcements', 12, '{\"id\":\"12\",\"title\":\"bnm\",\"content\":\"vbnm\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:40:13\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:19'),
(2148, 2, 'deleted_announcement', 'announcements', 9, '{\"id\":\"9\",\"title\":\"rghjk\",\"content\":\"ghj\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:30:03\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:24'),
(2149, 2, 'deleted_announcement', 'announcements', 13, '{\"id\":\"13\",\"title\":\"fghjk\",\"content\":\"cghj,\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:43:31\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:28'),
(2150, 2, 'deleted_announcement', 'announcements', 1, '{\"id\":\"1\",\"title\":\"reg\",\"content\":\"dead line for regiestration\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"important\",\"target_role\":\"all\",\"start_date\":\"2025-10-28\",\"end_date\":\"2025-10-28\",\"created_at\":\"2025-10-28 04:29:22\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:01:41'),
(2151, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:16:14'),
(2152, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:18:03'),
(2153, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:24:15'),
(2154, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:25:23'),
(2155, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:32:45'),
(2156, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:37:18'),
(2157, 107, 'contact_admin', 'contact_messages', 7, NULL, '{\"name\":\"jn\",\"email\":\"ad@gmail.com\",\"subject\":\"General Inquiry\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 20:56:29'),
(2158, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 21:14:22'),
(2159, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 21:16:30'),
(2160, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 21:31:40'),
(2161, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 21:42:06'),
(2162, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 21:47:33'),
(2163, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-09 21:48:35'),
(2164, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 05:33:51'),
(2165, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 05:34:18'),
(2166, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 18:26:44'),
(2167, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 18:49:58'),
(2168, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 18:52:58'),
(2169, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 19:17:31'),
(2170, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 19:21:56'),
(2171, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-10 19:28:35'),
(2172, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:21:54'),
(2173, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:27:38'),
(2174, 2, 'add_class', 'classes', 17, NULL, '{\"class_name\":\"grade\",\"class_numeric\":\"3\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:29:21'),
(2175, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:34:10'),
(2176, 3, 'add_comment', 'teacher_comments', NULL, NULL, '{\"student_id\":\"63\",\"term\":\"term1\",\"teacher_id\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:39:15'),
(2177, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:39:34'),
(2178, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:42:21'),
(2179, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:51:43'),
(2180, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-11 07:57:02'),
(2181, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-16 17:54:07'),
(2182, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 06:04:06'),
(2183, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 06:34:55'),
(2184, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 06:35:20'),
(2185, 1, 'download_backup', 'system', NULL, NULL, '{\"backup_file\":\"backup_2025-12-17_07-44-34.sql\",\"file_size\":\"1.01 MB\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 06:45:13'),
(2186, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:01:46'),
(2187, 1, 'view_contact_message', 'contact_messages', 8, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:04:04'),
(2188, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:06:26'),
(2189, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:08:36'),
(2190, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:22:47'),
(2191, 2, 'create_event', 'events', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:28:37'),
(2192, 2, 'delete_class', 'classes', 17, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:30:03'),
(2193, 2, 'add_class', 'classes', 18, NULL, '{\"class_name\":\"Grade 2\",\"class_numeric\":\"2\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:30:42'),
(2194, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:33:12'),
(2195, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:34:17'),
(2196, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:38:34'),
(2197, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:46:20'),
(2198, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:48:44'),
(2199, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:56:16'),
(2200, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 07:56:33'),
(2201, 2, 'added_announcement', 'announcements', 19, NULL, '{\"title\":\"panity\",\"priority\":\"urgent\",\"target_role\":\"all\",\"notifications_sent\":70}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 08:04:02'),
(2202, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 08:04:46'),
(2203, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 08:05:26'),
(2204, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-17 08:05:45'),
(2205, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:36:33'),
(2206, 1, 'update_user_status', 'users', 16, NULL, '\"{\\\"status\\\":\\\"inactive\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:36:52'),
(2207, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:37:38'),
(2208, 1, 'update_user_status', 'users', 16, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:37:50'),
(2209, 1, 'update_user_status', 'users', 17, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:37:55'),
(2210, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:43:36'),
(2211, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:49:49'),
(2212, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:51:43'),
(2213, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 06:52:18'),
(2214, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:13:05'),
(2215, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:30:35'),
(2216, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:34:47'),
(2217, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:37:03'),
(2218, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:38:12'),
(2219, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:39:41'),
(2220, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:40:41'),
(2221, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:45:22'),
(2222, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:49:41'),
(2223, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:52:02'),
(2224, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:54:03'),
(2225, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 07:54:42'),
(2226, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:10:28'),
(2227, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-07-16\",\"records_count\":28}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:12:50'),
(2228, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:12:59'),
(2229, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:13:48'),
(2230, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-12-18\",\"records_count\":28}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:14:37'),
(2231, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:15:18'),
(2232, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:16:03'),
(2233, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[10,19,45,74,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:19:19'),
(2234, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:19:19'),
(2235, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:19:19'),
(2236, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:19:33'),
(2237, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:21:29'),
(2238, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:25:11'),
(2239, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:30:46'),
(2240, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:32:09'),
(2241, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:35:01'),
(2242, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:37:29'),
(2243, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:37:59'),
(2244, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:45:27'),
(2245, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:45:59'),
(2246, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 08:47:14'),
(2247, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:35:02'),
(2248, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:42:21'),
(2249, 1, 'update_user', 'users', 16, NULL, '{\"first_name\":\"Recordojkjkmmmm\",\"last_name\":\"Officer1\",\"email\":\"officer1@gmail.com\",\"username\":\"officer1\",\"role\":\"record_officer\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:42:36'),
(2250, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sst@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"68777799997722\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:43:03'),
(2251, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:44:04'),
(2252, 16, 'update_user', 'users', 95, NULL, '{\"first_name\":\"Mihret\",\"last_name\":\"Abate\",\"email\":\"student6E@gmail.com\",\"username\":\"student6_sectionE\",\"role\":\"student\",\"enrollment_date\":\"2023-09-01\",\"date_of_birth\":\"2010-06-15\",\"gender\":\"female\",\"class_id\":\"12\",\"section_id\":\"6\",\"address\":\"Hossana, Ethiopia\",\"phone\":\"+251911111130\",\"guardian_name\":\"Abate Guardian\",\"guardian_relation\":\"Mother\",\"guardian_phone\":\"+251922222230\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:44:40'),
(2253, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sst@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"68777799997722\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:45:08'),
(2254, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sst@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"68777799997722\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:50:06'),
(2255, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sst@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"68777799997722\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:51:07'),
(2256, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:54:59'),
(2257, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 11:56:04'),
(2258, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:02:56'),
(2259, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:03:34'),
(2260, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:06:05'),
(2261, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:08:57'),
(2262, 1, 'update_user_status', 'users', 2, NULL, '\"{\\\"status\\\":\\\"inactive\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:11:22'),
(2263, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:12:04'),
(2264, 1, 'update_user_status', 'users', 2, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:12:11'),
(2265, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:13:26'),
(2266, 1, 'view_contact_message', 'contact_messages', 9, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:13:41'),
(2267, 1, 'update_parent_status', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:28:58'),
(2268, 1, 'update_parent_status', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:29:00'),
(2269, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:38:45'),
(2270, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:41:36'),
(2271, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:43:51'),
(2272, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:45:32'),
(2273, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:45:42'),
(2274, 2, 'deleted_announcement', 'announcements', 19, '{\"id\":\"19\",\"title\":\"panity\",\"content\":\"dagmawit\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"urgent\",\"target_role\":\"all\",\"start_date\":\"2025-12-17\",\"end_date\":null,\"created_at\":\"2025-12-16 23:04:02\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:46:34'),
(2275, 2, 'deleted_announcement', 'announcements', 10, '{\"id\":\"10\",\"title\":\"mvbmn\",\"content\":\"vbnm,\",\"author_id\":\"2\",\"image_path\":null,\"priority\":\"normal\",\"target_role\":\"all\",\"start_date\":\"2025-10-29\",\"end_date\":null,\"created_at\":\"2025-10-29 04:35:52\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 12:46:38'),
(2276, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:21:18'),
(2277, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:21:58'),
(2278, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:27:47'),
(2279, 3, 'record_attendance', 'attendance', NULL, NULL, '{\"class_id\":\"12\",\"subject_id\":\"14\",\"date\":\"2025-12-19\",\"records_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:28:49');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(2280, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":71,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[35,0,0,35,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2281, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":49,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2282, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":58,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2283, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":45,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2284, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":56,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2285, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":51,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2286, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":63,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2287, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":38,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2288, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":61,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2289, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":74,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2290, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":55,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2291, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":46,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2292, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":42,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2293, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":54,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2294, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":62,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2295, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":37,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2296, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":40,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2297, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":41,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2298, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":44,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2299, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":36,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2300, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":47,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2301, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":53,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2302, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":34,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2303, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":50,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2304, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":59,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2305, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":39,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2306, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":52,\"subject_id\":\"14\",\"class_id\":\"12\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:29:57'),
(2307, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:32:16'),
(2308, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:32:40'),
(2309, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:36:38'),
(2310, 1, 'update_user_status', 'users', 96, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:36:55'),
(2311, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 13:37:07'),
(2312, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:00:46'),
(2313, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:02:27'),
(2314, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:02:49'),
(2315, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:07:22'),
(2316, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:07:33'),
(2317, 1, 'update_user_status', 'users', 36, NULL, '\"{\\\"status\\\":\\\"inactive\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:12:57'),
(2318, 1, 'update_user_status', 'users', 36, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:13:03'),
(2319, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:20:15'),
(2320, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:22:56'),
(2321, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:24:37'),
(2322, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:25:50'),
(2323, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:26:57'),
(2324, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[10,19,45,74,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:26:57'),
(2325, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:26:57'),
(2326, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:26:57'),
(2327, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:27:09'),
(2328, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:28:00'),
(2329, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:32:30'),
(2330, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[10,12,45,67,\"C+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:32:30'),
(2331, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:32:30'),
(2332, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:32:30'),
(2333, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:32:40'),
(2334, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 14:47:24'),
(2335, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:18:33'),
(2336, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:18:47'),
(2337, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:23:22'),
(2338, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:28:03'),
(2339, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:28:44'),
(2340, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[30.2,15,45,90.2,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:28:44'),
(2341, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:28:44'),
(2342, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term1\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:28:44'),
(2343, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:17'),
(2344, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[10,25,50,85,\"A\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:17'),
(2345, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:17'),
(2346, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:17'),
(2347, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:42'),
(2348, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[32,12,50,94,\"A+\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:42'),
(2349, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:42'),
(2350, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:42'),
(2351, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:29:53'),
(2352, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:30:43'),
(2353, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":57,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:31:19'),
(2354, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":60,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[12,12,50,74,\"B\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:31:19'),
(2355, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":22,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:31:19'),
(2356, 3, 'update_grade', 'grades', NULL, NULL, '{\"student_id\":64,\"subject_id\":\"14\",\"class_id\":\"13\",\"term\":\"term2\",\"scores\":[0,0,0,0,\"F\"]}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:31:19'),
(2357, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:31:29'),
(2358, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:43:16'),
(2359, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:44:01'),
(2360, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:44:13'),
(2361, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:51:22'),
(2362, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:53:38'),
(2363, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:57:40'),
(2364, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:58:11'),
(2365, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":13,\"section_id\":8}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:58:30'),
(2366, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 17:58:49'),
(2367, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:18:53'),
(2368, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:28:31'),
(2369, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:34:05'),
(2370, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:35:43'),
(2371, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:40:58'),
(2372, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:46:45'),
(2373, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:48:58'),
(2374, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 18:59:53'),
(2375, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 19:02:12'),
(2376, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 19:12:30'),
(2377, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-19 19:16:01'),
(2378, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:12:32'),
(2379, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:13:20'),
(2380, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:17:22'),
(2381, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:17:38'),
(2382, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:18:18'),
(2383, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:23:11'),
(2384, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:27:17'),
(2385, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:31:30'),
(2386, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:47:24'),
(2387, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:52:57'),
(2388, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:55:34'),
(2389, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 02:56:29'),
(2390, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:01:36'),
(2391, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:03:38'),
(2392, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:04:58'),
(2393, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:15:47'),
(2394, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:20:52'),
(2395, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:21:38'),
(2396, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:35:33'),
(2397, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:38:00'),
(2398, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:45:27'),
(2399, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:46:58'),
(2400, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:49:17'),
(2401, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:54:12'),
(2402, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:54:34'),
(2403, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:55:32'),
(2404, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:57:25'),
(2405, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 03:58:27'),
(2406, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 04:08:32'),
(2407, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 04:09:17'),
(2408, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 04:09:32'),
(2409, 16, 'add_teacher', 'teachers', NULL, NULL, '{\"first_name\":\"\",\"last_name\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 04:33:51'),
(2410, 16, 'delete_teacher', 'teachers', 19, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 04:55:27'),
(2411, 16, 'delete_teacher', 'teachers', 19, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 04:55:35'),
(2412, 16, 'delete_teacher', 'teachers', 19, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 07:32:54'),
(2413, 16, 'add_teacher', 'teachers', NULL, NULL, '{\"first_name\":\"dagi\",\"last_name\":\"w\\/m\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 07:33:54'),
(2414, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 07:35:00'),
(2415, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 07:36:05'),
(2416, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 07:39:07'),
(2417, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 07:40:29'),
(2418, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:27:12'),
(2419, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:36:45'),
(2420, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":15,\"section_id\":20}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:37:11'),
(2421, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:37:23'),
(2422, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:43:12'),
(2423, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:54:59'),
(2424, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:56:38'),
(2425, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:56:55'),
(2426, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:57:39'),
(2427, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 08:59:52'),
(2428, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:06:27'),
(2429, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:16:26'),
(2430, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:17:50'),
(2431, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:31:58'),
(2432, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:33:51'),
(2433, 16, 'add_student', 'students', 75, NULL, '\"{\\\"username\\\":\\\"jhhhjhj\\\",\\\"email\\\":\\\"jhjghgh@gmail.com\\\",\\\"first_name\\\":\\\"Meserethjhjh\\\",\\\"last_name\\\":\\\"Handebonbnb\\\",\\\"date_of_birth\\\":\\\"2025-12-20\\\",\\\"gender\\\":\\\"female\\\",\\\"address\\\":\\\"hghggh\\\",\\\"phone\\\":\\\"0926345974\\\",\\\"guardian_name\\\":\\\"nbnvbn\\\",\\\"guardian_phone\\\":\\\"nbnvbvb\\\",\\\"guardian_relation\\\":\\\"nbnbn\\\",\\\"class_id\\\":\\\"18\\\",\\\"section_id\\\":\\\"\\\",\\\"enrollment_date\\\":\\\"2025-12-20\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:42:26'),
(2434, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:54:01'),
(2435, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:54:46'),
(2436, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 09:55:30'),
(2437, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:08:20'),
(2438, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:09:42'),
(2439, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:25:29'),
(2440, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:29:57'),
(2441, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:30:40'),
(2442, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:33:07'),
(2443, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:37:42'),
(2444, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:38:07'),
(2445, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 10:57:14'),
(2446, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:03:16'),
(2447, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:04:01'),
(2448, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:06:31'),
(2449, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:09:59'),
(2450, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:10:22'),
(2451, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:10:37'),
(2452, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:23:03'),
(2453, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:24:42'),
(2454, 1, 'create_user', 'users', 117, NULL, '{\"username\":\"hhghghgh\",\"email\":\"dfdfgd@gmail.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 11:56:44'),
(2455, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:35:24'),
(2456, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:39:05'),
(2457, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:40:51'),
(2458, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:41:17'),
(2459, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"k\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:43:52'),
(2460, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2000-03-02\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:44:07'),
(2461, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:45:42'),
(2462, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:47:12'),
(2463, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:47:45'),
(2464, 1, 'update_user_status', 'users', 96, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:48:03'),
(2465, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:48:18'),
(2466, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 12:48:33'),
(2467, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 13:15:38'),
(2468, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-20 13:22:07'),
(2469, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:12:31'),
(2470, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:31:21'),
(2471, 1, 'update_user_status', 'users', 96, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:31:50'),
(2472, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:32:24'),
(2473, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@mail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"12345678aA\",\"confirm_password\":\"12345678aA\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:36:33'),
(2474, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:37:32'),
(2475, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:38:05'),
(2476, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:39:02'),
(2477, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"12345678Aa\",\"confirm_password\":\"12345678Aa\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:40:50'),
(2478, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:43:22'),
(2479, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:43:26'),
(2480, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:43:27'),
(2481, 66, 'login', 'users', 66, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:43:28'),
(2482, 37, 'login', 'users', 37, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:43:34');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(2483, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:43:54'),
(2484, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:45:30'),
(2485, 16, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:46:12'),
(2486, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:47:08'),
(2487, 1, 'update_user_status', 'users', 96, NULL, '\"{\\\"status\\\":\\\"active\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:47:44'),
(2488, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"12345678\",\"confirm_password\":\"12345678\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:52:32'),
(2489, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:57:47'),
(2490, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 06:59:28'),
(2491, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:00:09'),
(2492, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:04:17'),
(2493, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:05:54'),
(2494, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:06:49'),
(2495, 1, 'update_user', 'users', 96, NULL, '{\"first_name\":\"habtam\",\"last_name\":\"gebure\",\"email\":\"sstg@gmail.com\",\"username\":\"studnew\",\"role\":\"student\",\"status\":\"active\",\"enrollment_date\":\"2025-08-24\",\"date_of_birth\":\"2020-02-20\",\"gender\":\"male\",\"class_id\":\"12\",\"section_id\":\"2\",\"address\":\"hossana\\r\\ngimbichu\",\"phone\":\"+251945900094\",\"guardian_name\":\"tseee\",\"guardian_relation\":\"father\",\"guardian_phone\":\"+251945900094\",\"password\":\"12345678mM\",\"confirm_password\":\"12345678mM\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:08:03'),
(2496, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:08:57'),
(2497, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:10:49'),
(2498, 96, 'login', 'users', 96, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:21:25'),
(2499, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:22:09'),
(2500, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-21 07:32:05'),
(2501, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:07:27'),
(2502, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:07:46'),
(2503, 1, 'update_user', 'users', 1, NULL, '{\"first_name\":\"System\",\"last_name\":\"Administrator\",\"email\":\"admin@gmail.com\",\"username\":\"admin\",\"role\":\"admin\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:08:10'),
(2504, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"belay\",\"last_name\":\"bell\",\"email\":\"director@gmail.com\",\"username\":\"direct\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:08:31'),
(2505, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:08:45'),
(2506, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:08:54'),
(2507, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:09:46'),
(2508, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:11:27'),
(2509, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:12:43'),
(2510, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:13:10'),
(2511, 16, 'add_student', 'students', 77, NULL, '\"{\\\"username\\\":\\\"lerabo\\\",\\\"email\\\":\\\"arega1@gmail.com\\\",\\\"first_name\\\":\\\"amanuel\\\",\\\"last_name\\\":\\\"arega\\\",\\\"date_of_birth\\\":\\\"2000-12-12\\\",\\\"gender\\\":\\\"male\\\",\\\"address\\\":\\\"xvbxcbnxnn\\\",\\\"phone\\\":\\\"0926345974\\\",\\\"guardian_name\\\":\\\"arega lerebo\\\",\\\"guardian_phone\\\":\\\"0926345926\\\",\\\"guardian_relation\\\":\\\"father\\\",\\\"class_id\\\":\\\"15\\\",\\\"section_id\\\":\\\"20\\\",\\\"enrollment_date\\\":\\\"2025-12-22\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:14:44'),
(2512, 118, 'login', 'users', 118, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:15:16'),
(2513, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:15:33'),
(2514, 16, 'update_user', 'users', 118, NULL, '{\"first_name\":\"amanuel\",\"last_name\":\"arega\",\"email\":\"amanuel@gmail.com\",\"username\":\"lerabo\",\"role\":\"student\",\"enrollment_date\":\"2025-12-22\",\"date_of_birth\":\"2000-12-12\",\"gender\":\"male\",\"class_id\":\"15\",\"section_id\":\"20\",\"address\":\"xvbxcbnxnn\",\"phone\":\"0926345974\",\"guardian_name\":\"arega lerebo\",\"guardian_relation\":\"father\",\"guardian_phone\":\"0926345926\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:15:59'),
(2515, 118, 'login', 'users', 118, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:16:13'),
(2516, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:16:25'),
(2517, 16, 'add_parent', 'parents', 9, NULL, '{\"first_name\":\"arega\",\"last_name\":\"lerebo\",\"phone\":\"+251926345900\",\"email\":\"arega1@gmail.com\",\"username\":\"aregaa\",\"occupation\":\"vdfx,siy\",\"address\":\"09\\/14\\/2002\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:17:31'),
(2518, 119, 'login', 'users', 119, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:18:05'),
(2519, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:18:16'),
(2520, 16, 'link_parent_student', 'parent_students', NULL, NULL, '{\"parent_id\":\"9\",\"student_id\":\"77\",\"relationship\":\"Father\",\"is_primary\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:19:16'),
(2521, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:20:37'),
(2522, 119, 'login', 'users', 119, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:20:45'),
(2523, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:22:24'),
(2524, 118, 'login', 'users', 118, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:22:51'),
(2525, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:23:02'),
(2526, 118, 'login', 'users', 118, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:23:23'),
(2527, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:23:41'),
(2528, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":15,\"section_id\":20}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:24:08'),
(2529, 118, 'login', 'users', 118, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:24:25'),
(2530, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:24:42'),
(2531, 2, 'add_schedule', 'class_schedules', NULL, NULL, '{\"class_id\":15,\"section_id\":20}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:25:53'),
(2532, 118, 'login', 'users', 118, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:26:01'),
(2533, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:26:19'),
(2534, 2, 'added_announcement', 'announcements', 20, NULL, '{\"title\":\"payemnt\",\"priority\":\"urgent\",\"target_role\":\"all\",\"notifications_sent\":75}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:29:17'),
(2535, 2, 'create_event', 'events', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:30:03'),
(2536, 1, 'login', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:42:39'),
(2537, 1, 'update_user', 'users', 2, NULL, '{\"first_name\":\"Mr Chalachew\",\"last_name\":\" Atinafu\",\"email\":\"director@gmail.com\",\"username\":\"Chalachew\",\"role\":\"director\",\"status\":\"active\",\"password\":\"\",\"confirm_password\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:43:17'),
(2538, 1, 'delete_user', 'users', 98, '\"{\\\"id\\\":\\\"98\\\",\\\"username\\\":\\\"drr\\\",\\\"email\\\":\\\"drr@gmail.com\\\",\\\"password\\\":\\\"$2y$10$Y\\\\\\/xElyV7nfVXbKzNVQ\\\\\\/vDOOK.b9nV\\\\\\/qtBxdyUG1O9Y.3freuw17iK\\\",\\\"role\\\":\\\"director\\\",\\\"first_name\\\":\\\"ddrr\\\",\\\"last_name\\\":\\\"ddeer\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":null,\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-09-05 08:13:11\\\",\\\"updated_at\\\":\\\"2025-11-25 20:47:42\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:45:14'),
(2539, 1, 'delete_user', 'users', 91, '\"{\\\"id\\\":\\\"91\\\",\\\"username\\\":\\\"student2_sectionE\\\",\\\"email\\\":\\\"student2E@gmail.com\\\",\\\"password\\\":\\\"$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC\\\\\\/.og\\\\\\/at2.uheWG\\\\\\/igi\\\",\\\"role\\\":\\\"student\\\",\\\"first_name\\\":\\\"Birtukan\\\",\\\"last_name\\\":\\\"Gebremedhin\\\",\\\"profile_picture\\\":null,\\\"status\\\":\\\"active\\\",\\\"last_login\\\":null,\\\"notification_preferences\\\":null,\\\"email_notifications\\\":\\\"1\\\",\\\"created_at\\\":\\\"2025-08-24 08:53:10\\\",\\\"updated_at\\\":\\\"2025-11-25 20:46:12\\\",\\\"reset_token\\\":null,\\\"reset_token_expiry\\\":null}\"', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:45:31'),
(2540, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:45:47'),
(2541, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:46:59'),
(2542, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:47:47'),
(2543, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:48:47'),
(2544, 107, 'login', 'users', 107, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:49:10'),
(2545, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:49:36'),
(2546, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:50:12'),
(2547, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:50:59'),
(2548, 16, 'add_teacher', 'teachers', NULL, NULL, '{\"first_name\":\"dani\",\"last_name\":\"mengistu\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:52:12'),
(2549, 120, 'login', 'users', 120, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:52:36'),
(2550, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:52:52'),
(2551, 2, 'add_class', 'classes', 19, NULL, '{\"class_name\":\"Grade\",\"class_numeric\":\"3\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:53:53'),
(2552, 2, 'update_class', 'classes', 19, '{\"id\":\"19\",\"class_name\":\"Grade\",\"class_numeric\":\"3\",\"class_teacher_id\":null,\"academic_year\":\"2025\",\"created_at\":\"2025-12-22 04:53:53\",\"teacher_id\":null,\"first_name\":null,\"last_name\":null}', '{\"class_name\":\"Grade 3\",\"class_numeric\":\"3\",\"class_teacher_id\":null,\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:54:04'),
(2553, 2, 'add_section', 'sections', 26, NULL, '{\"section_name\":\"A\",\"class_id\":\"19\",\"room_number\":\"\",\"capacity\":\"28\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:55:04'),
(2554, 2, 'update_class', 'classes', 19, '{\"id\":\"19\",\"class_name\":\"Grade 3\",\"class_numeric\":\"3\",\"class_teacher_id\":null,\"academic_year\":\"2025\",\"created_at\":\"2025-12-22 04:53:53\",\"teacher_id\":null,\"first_name\":null,\"last_name\":null}', '{\"class_name\":\"Grade 3\",\"class_numeric\":\"3\",\"class_teacher_id\":\"21\",\"academic_year\":\"2025\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:56:22'),
(2555, 2, 'add_section', 'sections', 27, NULL, '{\"section_name\":\"B\",\"class_id\":\"19\",\"room_number\":\"\",\"capacity\":\"40\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:57:45'),
(2556, 2, 'add_subject', 'subjects', 17, NULL, '{\"subject_name\":\"eng\",\"subject_code\":\"eng00\",\"description\":\"dgsgd\",\"class_id\":\"19\",\"section_id\":\"2\",\"teacher_id\":\"21\",\"add_subject\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 13:58:47'),
(2557, 120, 'login', 'users', 120, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:00:37'),
(2558, 2, 'login', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:01:00'),
(2559, 2, 'update_section', 'sections', 26, '{\"section_name\":\"A\",\"class_id\":\"19\",\"room_number\":\"\",\"capacity\":\"28\"}', '{\"section_name\":\"A\",\"class_id\":\"19\",\"room_number\":\"102\",\"capacity\":\"28\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:01:40'),
(2560, 2, 'update_section', 'sections', 27, '{\"section_name\":\"B\",\"class_id\":\"19\",\"room_number\":\"\",\"capacity\":\"40\"}', '{\"section_name\":\"B\",\"class_id\":\"19\",\"room_number\":\"103\",\"capacity\":\"40\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:01:52'),
(2561, 120, 'login', 'users', 120, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:03:08'),
(2562, 21, 'login', 'users', 21, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:03:54'),
(2563, 3, 'login', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:04:04'),
(2564, 16, 'login', 'users', 16, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:15:12'),
(2565, 16, 'add_student', 'students', 78, NULL, '\"{\\\"username\\\":\\\"kaliyo\\\",\\\"email\\\":\\\"kaliyo@gmail.com\\\",\\\"first_name\\\":\\\"kali\\\",\\\"last_name\\\":\\\"yosef\\\",\\\"date_of_birth\\\":\\\"2000-01-12\\\",\\\"gender\\\":\\\"female\\\",\\\"address\\\":\\\"09\\\\\\/14\\\\\\/2002\\\",\\\"phone\\\":\\\"0926345974\\\",\\\"guardian_name\\\":\\\"yosef kassa\\\",\\\"guardian_phone\\\":\\\"0954644597\\\",\\\"guardian_relation\\\":\\\"father\\\",\\\"class_id\\\":\\\"19\\\",\\\"section_id\\\":\\\"26\\\",\\\"enrollment_date\\\":\\\"2025-12-22\\\"}\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:17:15'),
(2566, 16, 'add_parent', 'parents', 11, NULL, '{\"first_name\":\"yosef\",\"last_name\":\"kassa\",\"phone\":\"+251925345900\",\"email\":\"yosef@gmail.com\",\"username\":\"yoyo\",\"occupation\":\"private\",\"address\":\"09\\/14\\/2002\",\"status\":\"active\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-12-22 14:20:16');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `class_numeric` tinyint(4) NOT NULL,
  `class_teacher_id` int(11) DEFAULT NULL,
  `academic_year` year(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `class_numeric`, `class_teacher_id`, `academic_year`, `created_at`) VALUES
(12, 'Grade 9', 9, 1, '2025', '2025-08-23 18:07:10'),
(13, 'Grade 10', 10, 7, '2025', '2025-08-23 18:07:10'),
(14, 'Grade 11', 11, NULL, '2025', '2025-08-23 18:07:10'),
(15, 'Grade 12', 12, NULL, '2025', '2025-08-23 18:07:10'),
(16, 'Grade1', 1, NULL, '2025', '2025-11-03 14:49:24'),
(18, 'Grade 2', 2, 17, '2025', '2025-12-17 07:30:42'),
(19, 'Grade 3', 3, 21, '2025', '2025-12-22 13:53:53');

-- --------------------------------------------------------

--
-- Table structure for table `class_schedules`
--

CREATE TABLE `class_schedules` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) DEFAULT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `period_number` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room_number` varchar(20) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_schedules`
--

INSERT INTO `class_schedules` (`id`, `class_id`, `section_id`, `day_of_week`, `period_number`, `subject_id`, `teacher_id`, `start_time`, `end_time`, `room_number`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 12, 2, 'monday', 1, 14, 1, '08:00:00', '08:45:00', '', 2, '2025-12-08 07:32:49', '2025-12-08 07:32:49'),
(2, 12, 2, 'monday', 2, 14, 1, '08:45:00', '09:30:00', '', 2, '2025-12-08 07:33:13', '2025-12-08 07:33:13'),
(3, 12, 3, 'monday', 6, 14, 1, '11:45:00', '12:30:00', '', 2, '2025-12-08 08:26:31', '2025-12-08 08:26:31'),
(6, 13, 8, 'monday', 8, 14, 1, '14:15:00', '15:00:00', '', 2, '2025-12-19 17:44:01', '2025-12-19 17:44:01'),
(7, 13, 8, 'wednesday', 4, 14, 18, '10:15:00', '11:00:00', '', 2, '2025-12-19 17:58:11', '2025-12-19 17:58:11'),
(8, 13, 8, 'thursday', 6, 10, 18, '11:45:00', '12:30:00', '', 2, '2025-12-19 17:58:30', '2025-12-19 17:58:30'),
(9, 15, 20, 'wednesday', 7, 16, 18, '13:30:00', '14:15:00', '', 2, '2025-12-20 08:37:11', '2025-12-20 08:37:11'),
(10, 15, 20, 'friday', 6, 10, 7, '11:45:00', '12:30:00', '', 2, '2025-12-22 13:24:08', '2025-12-22 13:24:08'),
(11, 15, 20, 'friday', 8, 10, 7, '14:15:00', '15:00:00', '', 2, '2025-12-22 13:25:53', '2025-12-22 13:25:53');

-- --------------------------------------------------------

--
-- Table structure for table `class_subjects`
--

CREATE TABLE `class_subjects` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) DEFAULT NULL,
  `subject_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_subjects`
--

INSERT INTO `class_subjects` (`id`, `class_id`, `section_id`, `subject_id`, `teacher_id`) VALUES
(38, 12, 2, 14, 1),
(39, 13, 8, 14, 1),
(40, 12, 2, 16, 18),
(41, 13, 8, 10, 7),
(42, 19, 2, 17, 21);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` enum('pending','read','replied','resolved') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `user_id`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(4, 'sdfghjkl', 'student1A@ambicho.edu', 'Account Issues', 'sdfghjghkjkkl;&#039;', NULL, 'resolved', NULL, '2025-10-29 08:27:00', '2025-10-29 08:42:19'),
(5, 'amnuu', 'student1A@ambicho.edu', 'Account Issues', 'acount not displayed', NULL, 'read', NULL, '2025-10-29 08:54:32', '2025-10-29 08:55:15'),
(6, 'lamoo', 'amanuelarega55@gmail.com', 'Registration', 'i want to regiestre', NULL, 'replied', NULL, '2025-10-29 08:56:15', '2025-10-29 09:02:56'),
(7, 'jn', 'ad@gmail.com', 'General Inquiry', 'ddfgfgfcgfcc', 107, 'read', NULL, '2025-12-09 20:56:29', '2025-12-16 17:57:34'),
(8, 'ammmmmm', 'addd@gmail.com', 'Registration', 'fdghjklhjhjhjhjhj', NULL, 'read', NULL, '2025-12-17 06:29:02', '2025-12-17 07:04:04'),
(9, 'dfghjk', 'dffdfdr@gmail.com', 'Other', 'dfghhgvbvbvbvbvbjhjhjhj', NULL, 'read', NULL, '2025-12-19 12:13:20', '2025-12-19 12:13:41');

-- --------------------------------------------------------

--
-- Table structure for table `contact_replies`
--

CREATE TABLE `contact_replies` (
  `id` int(11) NOT NULL,
  `contact_message_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `replied_by` int(11) NOT NULL,
  `status` enum('sent','failed','pending') DEFAULT 'sent',
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_test_log`
--

CREATE TABLE `email_test_log` (
  `id` int(11) NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `status` enum('success','failed') NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `error_message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_test_log`
--

INSERT INTO `email_test_log` (`id`, `recipient`, `subject`, `status`, `sent_at`, `error_message`) VALUES
(1, 'ephremeriso8@gmail.com', 'Test Email from Ambicho High School SIMS', 'failed', '2025-10-17 20:03:15', 'SMTP Error: Could not connect to SMTP host. Failed to connect to server'),
(2, 'ephremeriso8@gmail.com', 'Test Email from Ambicho High School SIMS', 'failed', '2025-10-17 20:10:11', 'SMTP Error: Could not connect to SMTP host. Failed to connect to server'),
(3, 'ephremeriso8@gmail.com', 'Test Email from Ambicho High School SIMS', 'failed', '2025-10-17 20:11:42', 'SMTP Error: Could not connect to SMTP host. Failed to connect to server'),
(4, 'ephremeriso8@gmail.com', 'Test Email from Ambicho High School SIMS', 'failed', '2025-10-17 20:14:58', 'SMTP Error: Could not connect to SMTP host. Failed to connect to server');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `event_type` enum('holiday','exam','meeting','activity','other') DEFAULT 'other',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `event_type`, `created_by`, `created_at`) VALUES
(1, 'kkhjhj', 'dhgjkl;', '2025-10-29', '00:00:00', 'exam', 2, '2025-10-29 13:22:05'),
(2, 'dfghj', 'dfghjk', '2025-12-16', '00:00:00', 'other', 2, '2025-12-17 07:28:37'),
(3, 'geba', 'fhssrhdfd', '2025-12-22', '00:00:00', 'holiday', 2, '2025-12-22 13:30:03');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `is_anonymous` tinyint(1) DEFAULT 0,
  `status` enum('submitted','reviewed','resolved','closed') DEFAULT 'submitted',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_categories`
--

CREATE TABLE `feedback_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback_categories`
--

INSERT INTO `feedback_categories` (`id`, `category_name`, `description`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Academic Programs', 'Feedback about curriculum, courses, and academic content', 'active', 1, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(2, 'Teaching Quality', 'Feedback about teachers and teaching methods', 'active', 2, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(3, 'School Facilities', 'Feedback about classrooms, labs, and other facilities', 'active', 3, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(4, 'Student Support', 'Feedback about counseling, guidance, and student services', 'active', 4, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(5, 'Communication', 'Feedback about school-parent communication', 'active', 5, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(6, 'School Administration', 'Feedback about school management and policies', 'active', 6, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(7, 'Extracurricular Activities', 'Feedback about sports, clubs, and other activities', 'active', 7, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(8, 'Safety & Security', 'Feedback about school safety and security measures', 'active', 8, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(9, 'Transportation', 'Feedback about school transportation services', 'active', 9, '2025-10-24 17:56:29', '2025-10-24 17:56:29'),
(10, 'Other', 'General feedback not covered by other categories', 'active', 10, '2025-10-24 17:56:29', '2025-10-24 17:56:29');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `term` enum('term1','term2','term3') NOT NULL,
  `continuous_assessment` decimal(5,2) DEFAULT 0.00,
  `mid_exam` decimal(5,2) DEFAULT 0.00,
  `final_exam` decimal(5,2) DEFAULT 0.00,
  `total_score` decimal(5,2) GENERATED ALWAYS AS (round(`continuous_assessment` + `mid_exam` + `final_exam`,2)) VIRTUAL,
  `grade` char(2) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `recorded_by` int(11) NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject_id`, `class_id`, `term`, `continuous_assessment`, `mid_exam`, `final_exam`, `grade`, `comments`, `recorded_by`, `recorded_at`) VALUES
(2, 57, 14, 12, 'term2', 23.00, 0.00, 39.00, 'C', NULL, 1, '2025-12-08 10:55:41'),
(3, 49, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(5, 45, 14, 12, 'term2', 23.00, 15.00, 45.00, 'A', NULL, 1, '2025-12-08 10:55:41'),
(9, 56, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(10, 51, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(11, 63, 14, 12, 'term2', 23.00, 0.00, 33.00, 'D', NULL, 1, '2025-12-08 10:55:41'),
(12, 38, 14, 12, 'term2', 23.20, 15.00, 33.50, 'B', NULL, 1, '2025-12-08 10:55:41'),
(13, 61, 14, 12, 'term2', 23.00, 0.00, 44.00, 'C+', NULL, 1, '2025-12-08 10:55:41'),
(15, 55, 14, 12, 'term2', 23.00, 0.00, 44.00, 'C+', NULL, 1, '2025-12-08 10:55:41'),
(16, 46, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(17, 42, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(18, 54, 14, 12, 'term2', 23.00, 0.00, 33.00, 'D', NULL, 1, '2025-12-08 10:55:41'),
(19, 62, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(20, 37, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(21, 40, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(22, 41, 14, 12, 'term2', 23.00, 0.00, 43.90, 'C+', NULL, 1, '2025-12-08 10:55:41'),
(23, 44, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(24, 36, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(25, 47, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(26, 53, 14, 12, 'term2', 23.00, 0.00, 47.40, 'B', NULL, 1, '2025-12-08 10:55:41'),
(27, 34, 14, 12, 'term2', 23.00, 0.00, 44.00, 'C+', NULL, 1, '2025-12-08 10:55:41'),
(28, 50, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(29, 59, 14, 12, 'term2', 23.00, 0.00, 44.00, 'C+', NULL, 1, '2025-12-08 10:55:41'),
(30, 39, 14, 12, 'term2', 23.00, 0.00, 45.00, 'C+', NULL, 1, '2025-12-08 10:55:41'),
(31, 52, 14, 12, 'term2', 23.00, 0.00, 50.00, 'B', NULL, 1, '2025-12-08 10:55:41'),
(65, 49, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(67, 45, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(72, 51, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(73, 63, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(74, 38, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(75, 61, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(77, 55, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(78, 46, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(79, 42, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(80, 54, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(81, 62, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(82, 37, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(83, 40, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(84, 41, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(85, 44, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(86, 36, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(87, 47, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(88, 53, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(89, 34, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(90, 50, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(91, 59, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(92, 39, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(93, 52, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(126, 71, 14, 12, 'term2', 30.00, 20.00, 46.80, 'A+', NULL, 1, '2025-12-08 10:55:41'),
(127, 74, 14, 12, 'term2', 20.00, 20.00, 45.00, 'A', NULL, 1, '2025-12-08 10:55:41'),
(130, 60, 14, 13, 'term1', 30.20, 15.00, 45.00, 'A+', NULL, 1, '2025-12-19 17:28:44'),
(131, 22, 14, 13, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 17:28:44'),
(133, 71, 14, 12, 'term1', 35.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(134, 74, 14, 12, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 13:29:57'),
(136, 57, 14, 13, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 17:28:44'),
(137, 64, 14, 13, 'term1', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 17:28:44'),
(138, 57, 14, 13, 'term2', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 17:31:19'),
(139, 60, 14, 13, 'term2', 12.00, 12.00, 50.00, 'B', NULL, 1, '2025-12-19 17:31:19'),
(140, 22, 14, 13, 'term2', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 17:31:19'),
(141, 64, 14, 13, 'term2', 0.00, 0.00, 0.00, 'F', NULL, 1, '2025-12-19 17:31:19');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','danger','primary') DEFAULT 'info',
  `priority` varchar(200) DEFAULT NULL,
  `related_url` varchar(255) DEFAULT 'notifications.php',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `priority`, `related_url`, `is_read`, `created_at`, `expires_at`) VALUES
(2042, 1, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2043, 2, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2044, 3, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2045, 5, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2046, 16, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2047, 17, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2048, 21, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2049, 36, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2050, 37, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2051, 38, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2052, 39, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2053, 40, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2054, 41, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2055, 42, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2056, 43, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2057, 44, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2058, 45, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2059, 46, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2060, 48, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2061, 49, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2062, 50, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2063, 51, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2064, 52, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2065, 54, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2066, 55, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2067, 56, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2068, 57, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2069, 58, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2070, 59, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2071, 60, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2072, 61, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2073, 62, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2074, 63, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2075, 64, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2076, 65, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2077, 66, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2078, 67, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2079, 69, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2080, 70, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2081, 71, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2082, 72, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2083, 73, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2084, 74, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2085, 75, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2086, 77, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2087, 78, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2088, 79, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2089, 80, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2090, 82, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2091, 83, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2092, 84, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2093, 85, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2094, 86, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2095, 87, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2096, 88, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2097, 89, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2098, 90, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2100, 92, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2101, 93, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2102, 94, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2103, 97, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2105, 99, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2106, 105, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2107, 107, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2108, 108, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2109, 110, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2110, 111, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2111, 112, 'dfgghghjwkgndf', 'ggethjghjgfsdhjgfs', 'info', 'normal', 'notifications.php', 1, '2025-12-19 13:25:42', '2026-01-18 13:25:42'),
(2112, 108, 'Grade Added', 'Your Amharic grade has been added for term1. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2113, 82, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2115, 78, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2116, 89, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2117, 84, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2118, 96, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2119, 71, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2120, 94, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2121, 111, 'Grade Added', 'Your Amharic grade has been added for term1. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2122, 88, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2123, 79, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2124, 75, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2125, 87, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2126, 95, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2127, 70, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2128, 73, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2129, 74, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2130, 77, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2131, 69, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2132, 80, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2133, 86, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2134, 67, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2135, 83, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2136, 92, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2137, 72, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2138, 85, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 13:29:57', NULL),
(2139, 90, 'Grade Added', 'Your Amharic grade has been added for term1. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:26:57', NULL),
(2140, 93, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: B', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:26:57', NULL),
(2141, 50, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:26:57', NULL),
(2142, 97, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:26:57', NULL),
(2143, 90, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:32:30', NULL),
(2144, 93, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: C+', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:32:30', NULL),
(2145, 50, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:32:30', NULL),
(2146, 97, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 14:32:30', NULL),
(2147, 90, 'Grade Added', 'Your Amharic grade has been added for term1. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:28:44', NULL),
(2148, 93, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: A+', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:28:44', NULL),
(2149, 50, 'Grade Updated', 'Your Amharic grade has been updated for term1. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:28:44', NULL),
(2150, 97, 'Grade Added', 'Your Amharic grade has been added for term1. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:28:44', NULL),
(2151, 90, 'Grade Added', 'Your Amharic grade has been added for term2. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:17', NULL),
(2152, 93, 'Grade Added', 'Your Amharic grade has been added for term2. Grade: A', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:17', NULL),
(2153, 50, 'Grade Added', 'Your Amharic grade has been added for term2. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:17', NULL),
(2154, 97, 'Grade Added', 'Your Amharic grade has been added for term2. Grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:17', NULL),
(2155, 90, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:42', NULL),
(2156, 93, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: A+', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:42', NULL),
(2157, 50, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:42', NULL),
(2158, 97, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:29:42', NULL),
(2159, 90, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:31:19', NULL),
(2160, 93, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: B', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:31:19', NULL),
(2161, 50, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:31:19', NULL),
(2162, 97, 'Grade Updated', 'Your Amharic grade has been updated for term2. New grade: F', 'info', NULL, '../student/view_grades.php', 1, '2025-12-19 17:31:19', NULL),
(2163, 1, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2164, 3, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2165, 5, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2166, 16, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2167, 17, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2168, 21, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2169, 36, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2170, 37, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2171, 38, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2172, 39, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2173, 40, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2174, 41, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2175, 42, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2176, 43, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2177, 44, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2178, 45, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2179, 46, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2180, 48, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2181, 49, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2182, 50, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2183, 51, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2184, 52, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2185, 54, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2186, 55, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2187, 56, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2188, 57, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2189, 58, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2190, 59, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2191, 60, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2192, 61, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2193, 62, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2194, 63, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2195, 64, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2196, 65, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2197, 66, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2198, 67, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2199, 69, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2200, 70, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2201, 71, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2202, 72, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2203, 73, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2204, 74, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2205, 75, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2206, 77, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2207, 78, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2208, 79, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2209, 80, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2210, 82, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2211, 83, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2212, 84, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2213, 85, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2214, 86, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2215, 87, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2216, 88, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2217, 89, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2218, 90, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2220, 92, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2221, 93, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2222, 94, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2223, 96, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2224, 97, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2226, 99, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2227, 105, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2228, 107, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2229, 108, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2230, 110, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2231, 111, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2232, 112, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2233, 115, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2234, 116, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2235, 117, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2236, 118, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL),
(2237, 119, 'payemnt', 'ye  meskerm wer werhawi kefeye ke 10 behual be ketate new', '', 'normal', 'director/manage_announcements.php', 1, '2025-12-22 13:29:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `occupation`, `relationship`, `status`, `created_at`, `updated_at`) VALUES
(3, NULL, 'Kassa', 'Guardian', 'ka@gm.com', '+251922222214', 'hossana\r\ngimbichu', 'sdfasdfasdfasdfa', NULL, 'active', '2025-10-17 22:43:54', '2025-10-17 22:43:54'),
(5, NULL, 'paru', 'paru', 'pr@gm.com', '+251926345974', '09/14/2002', '', NULL, 'active', '2025-10-29 13:52:57', '2025-10-29 13:52:57'),
(7, 107, 'Meseret', 'Handebo', 'mm@gmail.com', '+251926345975', '09/14/2002', '', NULL, 'active', '2025-10-30 18:02:49', '2025-10-30 18:02:49'),
(9, 119, 'arega', 'lerebo', 'arega1@gmail.com', '+251926345900', '09/14/2002', 'vdfx,siy', NULL, 'active', '2025-12-22 13:17:31', '2025-12-22 13:17:31'),
(11, 123, 'yosef', 'kassa', 'yosef@gmail.com', '+251925345900', '09/14/2002', 'private', NULL, 'active', '2025-12-22 14:20:16', '2025-12-22 14:20:16');

-- --------------------------------------------------------

--
-- Table structure for table `parent_students`
--

CREATE TABLE `parent_students` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parent_students`
--

INSERT INTO `parent_students` (`id`, `parent_id`, `student_id`, `relationship`, `is_primary`, `created_at`) VALUES
(2, 3, 46, 'Mother', 1, '2025-10-17 22:50:44'),
(4, 5, 57, 'Father', 1, '2025-10-30 06:15:11'),
(5, 3, 57, 'Father', 0, '2025-10-30 17:41:40'),
(6, 7, 57, 'Mother', 0, '2025-10-30 18:05:38'),
(7, 7, 60, 'Mother', 0, '2025-10-30 18:32:10'),
(8, 9, 77, 'Father', 0, '2025-12-22 13:19:16');

-- --------------------------------------------------------

--
-- Table structure for table `registration_applications`
--

CREATE TABLE `registration_applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `application_type` varchar(50) NOT NULL DEFAULT 'class_promotion',
  `current_class_id` int(11) DEFAULT NULL,
  `requested_class_id` int(11) DEFAULT NULL,
  `current_class_name` varchar(100) DEFAULT NULL,
  `requested_class_name` varchar(100) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `guardian_phone` varchar(20) DEFAULT NULL,
  `guardian_email` varchar(255) DEFAULT NULL,
  `current_gpa` decimal(3,2) DEFAULT NULL,
  `attendance_percentage` decimal(5,2) DEFAULT NULL,
  `average_grade` decimal(5,2) DEFAULT NULL,
  `previous_school` varchar(255) DEFAULT NULL,
  `previous_class` varchar(100) DEFAULT NULL,
  `reason_for_application` text DEFAULT NULL,
  `payment_photo` varchar(255) DEFAULT NULL,
  `payment_uploaded_at` timestamp NULL DEFAULT NULL,
  `payment_receipt_path` varchar(255) DEFAULT NULL,
  `documents_submitted` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents_submitted`)),
  `status` enum('pending','approved','rejected','under_review') DEFAULT 'pending',
  `officer_comments` text DEFAULT NULL,
  `officer_id` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration_applications`
--

INSERT INTO `registration_applications` (`id`, `student_id`, `user_id`, `application_type`, `current_class_id`, `requested_class_id`, `current_class_name`, `requested_class_name`, `full_name`, `email`, `phone`, `date_of_birth`, `gender`, `address`, `guardian_name`, `guardian_phone`, `guardian_email`, `current_gpa`, `attendance_percentage`, `average_grade`, `previous_school`, `previous_class`, `reason_for_application`, `payment_photo`, `payment_uploaded_at`, `payment_receipt_path`, `documents_submitted`, `status`, `officer_comments`, `officer_id`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(14, 57, 107, 'class_promotion', NULL, NULL, NULL, NULL, 'Ashenafi Tekle', 'student1E@gmail.com', '0926345974', '2025-12-20', 'Male', '09/14/2002', 'Meseret Handebo', '+251926345975', 'parent@gmail.com', NULL, NULL, NULL, NULL, '9', 'hjh', 'uploads/payment_receipts/payment_57_1766223162.jpg', '2025-12-20 09:32:42', NULL, NULL, 'approved', '', 16, '2025-12-20 09:34:25', '2025-12-20 09:32:42', '2025-12-20 09:34:25');

-- --------------------------------------------------------

--
-- Table structure for table `registration_settings`
--

CREATE TABLE `registration_settings` (
  `id` int(11) NOT NULL,
  `is_open` tinyint(1) DEFAULT 0,
  `updated_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration_settings`
--

INSERT INTO `registration_settings` (`id`, `is_open`, `updated_by`, `updated_at`) VALUES
(1, 0, 1, '2025-11-01 10:14:52');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `section_name` varchar(50) NOT NULL,
  `class_id` int(11) NOT NULL,
  `capacity` tinyint(4) DEFAULT 40,
  `room_number` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_name`, `class_id`, `capacity`, `room_number`) VALUES
(2, 'A', 12, 40, 'G9-101'),
(3, 'B', 12, 40, 'G9-102'),
(4, 'C', 12, 40, 'G9-103'),
(5, 'D', 12, 40, 'G9-104'),
(6, 'E', 12, 40, 'G9-105'),
(7, 'F', 12, 40, 'G9-106'),
(8, 'A', 13, 40, 'G10-201'),
(9, 'B', 13, 40, 'G10-202'),
(10, 'C', 13, 40, 'G10-203'),
(11, 'D', 13, 40, 'G10-204'),
(12, 'E', 13, 40, 'G10-205'),
(13, 'F', 13, 40, 'G10-206'),
(14, 'A', 14, 40, 'G11-301'),
(15, 'B', 14, 40, 'G11-302'),
(16, 'C', 14, 40, 'G11-303'),
(17, 'D', 14, 40, 'G11-304'),
(18, 'E', 14, 40, 'G11-305'),
(19, 'F', 14, 40, 'G11-306'),
(20, 'A', 15, 40, 'G12-401'),
(21, 'B', 15, 40, 'G12-402'),
(22, 'C', 15, 40, 'G12-403'),
(23, 'D', 15, 40, 'G12-404'),
(24, 'E', 15, 40, 'G12-405'),
(25, 'F', 15, 40, 'G12-406'),
(26, 'A', 19, 28, '102'),
(27, 'B', 19, 40, '103');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'school_name', 'Vision Acadmey ', 'System setting', '2025-11-26 04:53:23'),
(2, 'school_address', 'Hossana, Ethiopia', 'System setting', '2025-11-26 04:55:23'),
(3, 'school_phone', '+251 11 123 4567', 'System setting', '2025-10-29 08:19:00'),
(4, 'school_email', 'info@visionacademy.edu.et', 'System setting', '2025-11-26 04:54:50'),
(5, 'academic_year', '2025', 'System setting', '2025-10-29 08:19:00'),
(6, 'grade_scale', 'A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49', 'System setting', '2025-10-29 08:19:00'),
(7, 'email_enabled', '1', 'System setting', '2025-10-29 08:19:00'),
(8, 'email_from', 'noreply@visionacademy.edu.et', 'System setting', '2025-11-26 04:54:17'),
(9, 'security_session_timeout', '30', 'System setting', '2025-10-29 08:19:00'),
(10, 'theme_primary_color', '#1f2123', 'System setting', '2025-10-29 08:19:00'),
(11, 'theme_secondary_color', '#6c757d', 'System setting', '2025-10-29 08:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `guardian_phone` varchar(20) DEFAULT NULL,
  `guardian_relation` varchar(50) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `enrollment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `date_of_birth`, `gender`, `address`, `phone`, `guardian_name`, `guardian_phone`, `guardian_relation`, `class_id`, `section_id`, `enrollment_date`) VALUES
(2, 5, '2025-08-02', 'male', 'hossana\r\ngimbichu', '2323232323', 'tseee', '687777', 'father', 3, 1, '2025-08-22'),
(8, 36, '2008-06-15', 'female', 'Hossana, Ethiopia', '+251922222206', 'Guardian Six', '+251911000006', 'Mother', 3, 1, '2023-09-01'),
(9, 37, '2008-07-20', 'male', 'Hossana, Ethiopia', '+251922222207', 'Guardian Seven', '+251911000007', 'Father', 3, 1, '2023-09-01'),
(10, 38, '2008-08-25', 'female', 'Hossana, Ethiopia', '+251922222208', 'Guardian Eight', '+251911000008', 'Mother', 3, 1, '2023-09-01'),
(11, 39, '2008-09-30', 'male', 'Hossana, Ethiopia', '+251922222209', 'Guardian Nine', '+251911000009', 'Father', 3, 1, '2023-09-01'),
(12, 40, '2008-10-05', 'female', 'Hossana, Ethiopia', '+251922222210', 'Guardian Ten', '+251911000010', 'Mother', 3, 1, '2023-09-01'),
(13, 41, '2008-11-10', 'male', 'Hossana, Ethiopia', '+251922222211', 'Guardian Eleven', '+251911000011', 'Father', 3, 1, '2023-09-01'),
(14, 42, '2008-12-15', 'female', 'Hossana, Ethiopia', '+251922222212', 'Guardian Twelve', '+251911000012', 'Mother', 3, 1, '2023-09-01'),
(15, 43, '2009-01-20', 'male', 'Hossana, Ethiopia', '+251922222213', 'Guardian Thirteen', '+251911000013', 'Father', 3, 1, '2023-09-01'),
(16, 44, '2009-02-25', 'female', 'Hossana, Ethiopia', '+251922222214', 'Guardian Fourteen', '+251911000014', 'Mother', 3, 1, '2023-09-01'),
(17, 45, '2009-03-30', 'male', 'Hossana, Ethiopia', '+251922222215', 'Guardian Fifteen', '+251911000015', 'Father', 3, 1, '2023-09-01'),
(18, 46, '2009-04-05', 'female', 'Hossana, Ethiopia', '+251922222216', 'Guardian Sixteen', '+251911000016', 'Mother', 3, 1, '2023-09-01'),
(20, 48, '2009-06-15', 'female', 'Hossana, Ethiopia', '+251922222218', 'Guardian Eighteen', '+251911000018', 'Mother', 3, 1, '2023-09-01'),
(21, 49, '2009-07-20', 'male', 'Hossana, Ethiopia', '+251922222219', 'Guardian Nineteen', '+251911000019', 'Father', 3, 1, '2023-09-01'),
(22, 50, '2009-08-25', 'female', 'Hossana, Ethiopia', '+251922222220', 'Guardian Twenty', '+251911000020', 'Mother', 13, 20, '2023-09-01'),
(23, 51, '2009-09-30', 'male', 'Hossana, Ethiopia', '+251922222221', 'Guardian Twentyone', '+251911000021', 'Father', 3, 1, '2023-09-01'),
(24, 52, '2009-10-05', 'female', 'Hossana, Ethiopia', '+251922222222', 'Guardian Twentytwo', '+251911000022', 'Mother', 3, 1, '2023-09-01'),
(26, 54, '2009-12-15', 'female', 'Hossana, Ethiopia', '+251922222224', 'Guardian Twentyfour', '+251911000024', 'Mother', 3, 1, '2023-09-01'),
(27, 55, '2010-01-20', 'male', 'Hossana, Ethiopia', '+251922222225', 'Guardian Twentyfive', '+251911000025', 'Father', 3, 1, '2023-09-01'),
(28, 56, '2010-02-25', 'female', 'Hossana, Ethiopia', '+251922222226', 'Guardian Twentysix', '+251911000026', 'Mother', 3, 1, '2023-09-01'),
(29, 57, '2010-03-30', 'male', 'Hossana, Ethiopia', '+251922222227', 'Guardian Twentyseven', '+251911000027', 'Father', 3, 1, '2023-09-01'),
(30, 58, '2010-04-05', 'female', 'Hossana, Ethiopia', '+251922222228', 'Guardian Twentyeight', '+251911000028', 'Mother', 3, 1, '2023-09-01'),
(31, 59, '2010-05-10', 'male', 'Hossana, Ethiopia', '+251922222229', 'Guardian Twentynine', '+251911000029', 'Father', 3, 1, '2023-09-01'),
(32, 60, '2010-06-15', 'female', 'Hossana, Ethiopia', '+251922222230', 'Guardian Thirty', '+251911000030', 'Mother', 3, 1, '2023-09-01'),
(34, 67, '2008-02-20', 'female', 'Hossana, Ethiopia', '+251911111102', 'Tesfaye Guardian', '+251922222202', 'Mother', 12, 2, '2023-09-01'),
(36, 69, '2008-04-30', 'female', 'Hossana, Ethiopia', '+251911111104', 'Girma Guardian', '+251922222204', 'Mother', 12, 2, '2023-09-01'),
(37, 70, '2008-05-10', 'male', 'Hossana, Ethiopia', '+251911111105', 'Worku Guardian', '+251922222205', 'Father', 12, 2, '2023-09-01'),
(38, 71, '2008-06-15', 'female', 'Hossana, Ethiopia', '+251911111106', 'Mohammed Guardian', '+251922222206', 'Mother', 12, 2, '2023-09-01'),
(39, 72, '2008-07-20', 'male', 'Hossana, Ethiopia', '+251911111107', 'Alemu Guardian', '+251922222207', 'Father', 12, 3, '2023-09-01'),
(40, 73, '2008-08-25', 'female', 'Hossana, Ethiopia', '+251911111108', 'Getachew Guardian', '+251922222208', 'Mother', 12, 3, '2023-09-01'),
(41, 74, '2008-09-30', 'male', 'Hossana, Ethiopia', '+251911111109', 'Bekele Guardian', '+251922222209', 'Father', 12, 3, '2023-09-01'),
(42, 75, '2008-10-05', 'female', 'Hossana, Ethiopia', '+251911111110', 'Tadesse Guardian', '+251922222210', 'Mother', 12, 3, '2023-09-01'),
(44, 77, '2008-12-15', 'female', 'Hossana, Ethiopia', '+251911111112', 'Abebe Guardian', '+251922222212', 'Mother', 12, 3, '2023-09-01'),
(45, 78, '2009-01-20', 'male', 'Hossana, Ethiopia', '+251911111113', 'Teshome Guardian', '+251922222213', 'Father', 12, 7, '2023-09-01'),
(46, 79, '2009-02-25', 'female', 'Hossana, Ethiopia', '+251911111114', 'Kassa Guardian', '+251922222214', 'Mother', 12, 4, '2023-09-01'),
(47, 80, '2009-03-30', 'male', 'Hossana, Ethiopia', '+251911111115', 'Assefa Guardian', '+251922222215', 'Father', 12, 4, '2023-09-01'),
(49, 82, '2009-05-10', 'male', 'Hossana, Ethiopia', '+251911111117', 'Wondimu Guardian', '+251922222217', 'Father', 12, 7, '2023-09-01'),
(50, 83, '2009-06-15', 'female', 'Hossana, Ethiopia', '+251911111118', 'Mulugeta Guardian', '+251922222218', 'Mother', 12, 4, '2023-09-01'),
(51, 84, '2009-07-20', 'male', 'Hossana, Ethiopia', '+251911111119', 'Admasu Guardian', '+251922222219', 'Father', 12, 5, '2023-09-01'),
(52, 85, '2009-08-25', 'female', 'Hossana, Ethiopia', '+251911111120', 'Gebremichael Guardian', '+251922222220', 'Mother', 12, 5, '2023-09-01'),
(53, 86, '2009-09-30', 'male', 'Hossana, Ethiopia', '+251911111121', 'Fikadu Guardian', '+251922222221', 'Father', 12, 5, '2023-09-01'),
(54, 87, '2009-10-05', 'female', 'Hossana, Ethiopia', '+251911111122', 'Yohannes Guardian', '+251922222222', 'Mother', 12, 5, '2023-09-01'),
(55, 88, '2009-11-10', 'male', 'Hossana, Ethiopia', '+251911111123', 'Haile Guardian', '+251922222223', 'Father', 12, 5, '2023-09-01'),
(56, 89, '2009-12-15', 'female', 'Hossana, Ethiopia', '+251911111124', 'Mengistu Guardian', '+251922222224', 'Mother', 12, 7, '2023-09-01'),
(57, 90, '2010-01-20', 'male', 'Hossana, Ethiopia', '+251911111125', 'Tekle Guardian', '+251922222225', 'Father', 15, 14, '2023-09-01'),
(59, 92, '2010-03-30', 'male', 'Hossana, Ethiopia', '+251911111127', 'Adane Guardian', '+251922222227', 'Father', 12, 6, '2023-09-01'),
(60, 93, '2010-04-05', 'female', 'Hossana, Ethiopia', '+251911111128', 'Tadesse Guardian', '+251922222228', 'Mother', 13, 2, '2023-09-01'),
(61, 94, '2010-05-10', 'male', 'Hossana, Ethiopia', '+251911111129', 'Berhanu Guardian', '+251922222229', 'Father', 12, 6, '2023-09-01'),
(62, 95, '2010-06-15', 'female', 'Hossana, Ethiopia', '+251911111130', 'Abate Guardian', '+251922222230', 'Mother', 12, 6, '2023-09-01'),
(63, 96, '2020-02-20', 'male', 'hossana\r\ngimbichu', '+251945900094', 'tseee', '+251945900094', 'father', 12, 2, '2025-08-24'),
(64, 97, '2007-01-19', 'male', 'hossana\r\ngimbichu', '789898937837893', 'tseee', '333667263762', 'father', 13, 8, '2025-09-05'),
(70, 105, '2025-10-29', 'male', 'ghjnk', '096789', 'vbnm', '09667', 'pp', 14, 15, '2025-10-29'),
(71, 108, '2025-11-26', 'male', '09/14/2002', '0926345974', 'NM,', '0926345974', 'Mother', 12, 3, '2025-11-26'),
(73, 110, '2025-11-27', 'female', 'gh', '0926345974', '', '', '', 16, 2, '2025-11-28'),
(74, 111, '2025-11-27', 'male', 'sdd', '0926345974', 'sd', '0926345974', 's', 12, 2, '2025-11-28'),
(75, 116, '2025-12-20', 'female', 'hghggh', '0926345974', 'nbnvbn', 'nbnvbvb', 'nbnbn', 18, 0, '2025-12-20'),
(76, 117, '2021-02-19', 'male', '09/14/2002', '0926345974', '', '', '', NULL, NULL, '2025-12-20'),
(77, 118, '2000-12-12', 'male', 'xvbxcbnxnn', '0926345974', 'arega lerebo', '0926345926', 'father', 15, 20, '2025-12-22'),
(78, 121, '2000-01-12', 'female', '09/14/2002', '0926345974', 'yosef kassa', '0954644597', 'father', 19, 26, '2025-12-22');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `subject_code`, `description`) VALUES
(3, 'Mathematics', 'MATH', 'Mathematics subject'),
(4, 'English', 'ENG', 'English language'),
(5, 'Science', 'SCI', 'General Science'),
(6, 'Social Studies', 'SOC', 'Social Studies'),
(8, 'Physics', 'PHY', 'Physics'),
(9, 'Chemistry', 'CHEM', 'Chemistry'),
(10, 'Biology', 'BIO', 'Biology'),
(11, 'History', 'HIST', 'History'),
(12, 'Geography', 'GEO', 'Geography'),
(13, 'english', 'eng001', 'grade9'),
(14, 'Amharic', 'AMH', 'amharic language'),
(16, 'chabo', 'cabb', 'sdfg'),
(17, 'eng', 'eng00', 'dgsgd');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `qualifications` text DEFAULT NULL,
  `date_of_hire` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `date_of_birth`, `gender`, `address`, `phone`, `qualifications`, `date_of_hire`) VALUES
(1, 3, '2025-08-01', 'female', 'hossanan', '09999888884', 'diploma', '2025-08-02'),
(7, 21, '1984-11-15', 'female', 'Hossana, Ethiopia', '+251911111116', 'BEd in History', '2020-06-15'),
(17, 99, '1994-01-13', 'male', 'hossana\r\ngimbichu', '54454444443', 'jdhfjhdjfhhdhdfhdfhdh', '2019-02-06'),
(18, 112, '2025-12-05', 'male', 'bnbn', '', 'hjkl', '2025-12-05'),
(20, 115, '2025-12-19', '', '09/14/2002', '0926345974', 'ms', '2025-12-19'),
(21, 120, '2000-12-12', 'male', '09/14/2002', '+251926345911', 'diploam', '2025-12-22');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_comments`
--

CREATE TABLE `teacher_comments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `term` enum('term1','term2','term3') NOT NULL,
  `behavioral_comment` text DEFAULT NULL,
  `academic_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_comments`
--

INSERT INTO `teacher_comments` (`id`, `student_id`, `teacher_id`, `term`, `behavioral_comment`, `academic_comment`, `created_at`) VALUES
(2, 63, 1, 'term3', '', 'bole', '2025-10-30 13:05:09'),
(3, 63, 1, 'term1', '', '456tyuiouiuiuiuieithu', '2025-12-11 07:39:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','director','record_officer','teacher','student','parent') NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `notification_preferences` text DEFAULT NULL,
  `email_notifications` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `first_name`, `last_name`, `profile_picture`, `status`, `last_login`, `notification_preferences`, `email_notifications`, `created_at`, `updated_at`, `reset_token`, `reset_token_expiry`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'admin', 'System', 'Administrator', 'profile_1.jpg', 'active', '2025-12-22 04:42:39', NULL, 1, '2025-08-21 20:15:04', '2025-12-22 13:42:39', 'ce863034034e06e1c9bf1a911a487625201855666b09a1f1781adf7a7bab3547', '2025-12-19 14:04:02'),
(2, 'Chalachew', 'director@gmail.com', '$2y$10$h8NLXwQTVN4p808Ho4zJY.HWrSTPL7bzX06vGGJqjkA6V/qBaNRii', 'director', 'Mr Chalachew', 'Atinafu', 'profile_2.jpg', 'active', '2025-12-22 05:01:00', NULL, 1, '2025-08-22 19:57:07', '2025-12-22 14:01:00', 'd29aa428b50c1ae9e8b18890fa2a2490e854b2777873e539cf02bdc769879589', '2025-12-17 08:30:48'),
(3, 'teacher', 'tr@gmail.com', '$2y$10$BXJoQogMelrf.J25YHkGTepo4PK/bbKoAVa1Ly45ia8xOmJnYpdJe', 'teacher', 'hana', 'getachew', NULL, 'active', '2025-12-22 05:04:04', NULL, 1, '2025-08-22 20:33:07', '2025-12-22 14:04:04', NULL, NULL),
(5, 'stude', 'st@gmail.com', '$2y$10$TOinNzRfNUD1oX1Wsz64QO7K/Lqm.HNLHisAtTT3ky2bxZCCW2Kle', 'student', 'abenezer', 'bell', NULL, 'active', '2025-09-01 17:13:28', NULL, 1, '2025-08-22 21:56:14', '2025-11-26 05:29:52', NULL, NULL),
(16, 'officer1', 'officer1@gmail.com', '$2y$10$bQrtGvRMPOxVZJ2QbgjxGOVgIH03XMKDFSjFDo0oHBTuKqaBL9.ui', 'record_officer', 'Recordojkjkmmmm', 'Officer1', 'profile_16.jpg', 'active', '2025-12-22 05:15:12', NULL, 1, '2025-08-23 17:52:30', '2025-12-22 14:15:12', NULL, NULL),
(17, 'officer2', 'officer2@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'record_officer', 'Record', 'Officer2', NULL, 'active', '2025-10-28 04:30:22', NULL, 1, '2025-08-23 17:52:30', '2025-12-19 06:37:55', NULL, NULL),
(21, 'teacher1', 'teacher1@gmail.com', '$2y$10$IQ/wFO94xmpoTowlD7rhEuOM5nHB5WGXHr2Jvny29Hi83OT40V8Sq', 'teacher', 'Teacher', 'One', NULL, 'active', '2025-12-22 05:03:54', NULL, 1, '2025-08-23 17:52:30', '2025-12-22 14:03:54', NULL, NULL),
(36, 'student1', 'student1@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'One', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-12-19 14:13:03', NULL, NULL),
(37, 'student2', 'student2@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Two', NULL, 'active', '2025-12-20 21:43:34', NULL, 1, '2025-08-23 17:52:30', '2025-12-21 06:43:34', NULL, NULL),
(38, 'student3', 'student3@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Three', NULL, 'active', '2025-10-30 03:16:47', NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:32:54', NULL, NULL),
(39, 'student4', 'student4@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Four', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:33:03', NULL, NULL),
(40, 'student5', 'student5@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Five', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:33:24', NULL, NULL),
(41, 'student6', 'student6@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Six', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:33:32', NULL, NULL),
(42, 'student7', 'student7@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Seven', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:33:46', NULL, NULL),
(43, 'student8', 'student8@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Eight', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:33:56', NULL, NULL),
(44, 'student9', 'student9@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Nine', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:34:09', NULL, NULL),
(45, 'student10', 'student10@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Ten', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:34:34', NULL, NULL),
(46, 'student11', 'student11@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Eleven', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:34:50', NULL, NULL),
(48, 'student13', 'student13@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Thirteen', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:35:31', NULL, NULL),
(49, 'student14', 'student14@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Fourteen', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:35:41', NULL, NULL),
(50, 'student15', 'student15@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Fifteen', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:35:52', NULL, NULL),
(51, 'student16', 'student16@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Sixteen', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:36:08', NULL, NULL),
(52, 'student17', 'student17@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Seventeen', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:36:28', NULL, NULL),
(54, 'student19', 'student19@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Nineteen', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:36:39', NULL, NULL),
(55, 'student20', 'student20@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twenty', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:36:53', NULL, NULL),
(56, 'student21', 'student21@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentyone', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:37:08', NULL, NULL),
(57, 'student22', 'student22@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentytwo', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:37:26', NULL, NULL),
(58, 'student23', 'student23@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentythree', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:37:37', NULL, NULL),
(59, 'student24', 'student24@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentyfour', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:37:55', NULL, NULL),
(60, 'student25', 'student25@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentyfive', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:38:06', NULL, NULL),
(61, 'student26', 'student26@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentysix', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:38:28', NULL, NULL),
(62, 'student27', 'student27@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentyseven', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:38:50', NULL, NULL),
(63, 'student28', 'student28@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentyeight', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:39:05', NULL, NULL),
(64, 'student29', 'student29@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Twentynine', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:39:21', NULL, NULL),
(65, 'student30', 'student30@gmail.com', '$2y$10$kSNJqelN/nlq5nzE7koCue7q.DlL2jcadFXYmBIJypPQ46oXBdp6a', 'student', 'Student', 'Thirty', NULL, 'active', NULL, NULL, 1, '2025-08-23 17:52:30', '2025-11-26 05:39:33', NULL, NULL),
(66, 'student1_sectionA', 'student1A@gmail.com', '$2y$10$BQE7yxcAZQi.crASFYyWGuzc2CsqTQOaph/tb4XuslBC2OXalLcvK', 'student', 'Abebebbblll', 'Kebedevghjkl;', NULL, 'active', '2025-12-20 21:43:28', NULL, 1, '2025-08-24 17:53:10', '2025-12-21 06:43:28', NULL, NULL),
(67, 'student2_sectionA', 'student2A@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Tigist', 'Tesfaye', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:40:05', NULL, NULL),
(69, 'student4_sectionA', 'student4A@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Selam', 'Girma', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:40:19', NULL, NULL),
(70, 'student5_sectionA', 'student5A@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Mikias', 'Worku', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:40:31', NULL, NULL),
(71, 'student6_sectionA', 'student6A@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Hana', 'Mohammed', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:40:43', NULL, NULL),
(72, 'student1_sectionB', 'student1B@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Yohannes', 'Alemu', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-27 07:21:34', NULL, NULL),
(73, 'student2_sectionB', 'student2B@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Rahel', 'Getachew', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:41:14', NULL, NULL),
(74, 'student3_sectionB', 'student3B@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Samuel', 'Bekele', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:41:54', NULL, NULL),
(75, 'student4_sectionB', 'student4B@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Meron', 'Tadesse', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:42:11', NULL, NULL),
(77, 'student6_sectionB', 'student6B@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Sara', 'Abebe', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:42:41', NULL, NULL),
(78, 'student1_sectionC', 'student1C@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Daniel', 'Teshome', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:42:56', NULL, NULL),
(79, 'student2_sectionC', 'student2C@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Martha', 'Kassa', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:43:22', NULL, NULL),
(80, 'student3_sectionC', 'student3C@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Solomon', 'Assefa', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:43:43', NULL, NULL),
(82, 'student5_sectionC', 'student5C@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Bereket', 'Wondimu', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:44:06', NULL, NULL),
(83, 'student6_sectionC', 'student6C@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Tsedale', 'Mulugeta', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:44:18', NULL, NULL),
(84, 'student1_sectionD', 'student1D@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Getnet', 'Admasu', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:44:39', NULL, NULL),
(85, 'student2_sectionD', 'student2D@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Zeritu', 'Gebremichael', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:44:56', NULL, NULL),
(86, 'student3_sectionD', 'student3D@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Tewodros', 'Fikadu', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:45:07', NULL, NULL),
(87, 'student4_sectionD', 'student4D@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Meseret', 'Yohannes', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:45:18', NULL, NULL),
(88, 'student5_sectionD', 'student5D@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Kibrom', 'Haile', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:45:36', NULL, NULL),
(89, 'student6_sectionD', 'student6D@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Frehiwot', 'Mengistu', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:45:46', NULL, NULL),
(90, 'student1_sectionE', 'student1E@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Ashenafi', 'Tekle', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:46:02', NULL, NULL),
(92, 'student3_sectionE', 'student3E@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Yared', 'Adane', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:46:30', NULL, NULL),
(93, 'student4_sectionE', 'student4E@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Elsa', 'Tadesse', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:46:41', NULL, NULL),
(94, 'student5_sectionE', 'student5E@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Henok', 'Berhanu', NULL, 'active', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-11-26 05:46:51', NULL, NULL),
(95, 'student6_sectionE', 'student6E@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Mihret', 'Abate', NULL, '', NULL, NULL, 1, '2025-08-24 17:53:10', '2025-12-19 11:44:40', NULL, NULL),
(96, 'studnew', 'sstg@gmail.com', '$2y$10$RJZiBUKy5Vl2TX5UeJouqOlcDUDWehzeMpvSe.Ttr1pvi8RnszXQO', 'student', 'habtam', 'gebure', 'profile_96.jpg', 'active', '2025-12-20 22:21:25', NULL, 1, '2025-08-24 21:27:20', '2025-12-21 07:21:25', NULL, NULL),
(97, 'yabets', 'yb@gmail.com', '$2y$10$Pj7JXn3qWloaQJcsTgzMhOT/WdDw0BGDhycB389aaTWu1DrtOggRm', 'student', 'yabets', 'gedion', NULL, 'active', '2025-09-05 20:42:53', NULL, 1, '2025-09-05 16:48:08', '2025-11-26 05:47:32', NULL, NULL),
(99, 'ttrr', 'trrr@gmail.com', '$2y$10$fR4l8c/Q.MDqZckPRssKceXMIXQcG9K.Je4efkqP/nkG2ZmkgXshG', 'teacher', 'ttrr', 'ttrr', NULL, 'active', NULL, NULL, 1, '2025-09-05 17:15:19', '2025-11-26 05:47:54', NULL, NULL),
(105, 'mihretu', 'mire@gmail.com', '$2y$10$zLWgO.oZesizLXDulpVUqe5ODx3hg4iJFS/YdZbPnh16D1b5Sf47C', 'student', 'mihretuu', 'feleke', NULL, 'active', NULL, NULL, 1, '2025-10-29 20:41:12', '2025-11-26 07:31:55', NULL, NULL),
(107, 'meseret.handebo', 'parent@gmail.com', '$2y$10$v6.1lyzCMFvba.YxzfjTKe4eqMD.kzbMW98calEMon6qCbdUKNXFe', 'parent', 'Meseret', 'Handebo', NULL, 'active', '2025-12-22 04:49:10', NULL, 1, '2025-10-30 18:02:49', '2025-12-22 13:49:10', NULL, NULL),
(108, 'studeB', 'Bst@gmail.com', '$2y$10$gjKl6gknWuPlkmvte0BLZ./fNuoQsGqALAxGz8oWDzArayWq99FYa', 'student', 'abenezer', 'bell', NULL, 'active', NULL, NULL, 1, '2025-11-26 10:59:35', '2025-11-26 10:59:35', NULL, NULL),
(110, 'fikir', 'arega@gmail.com', '$2y$10$j5D46Q7IoPftZ1XprgPah.IGM7Jq0Cj7mowgCkSDhR0OZp8oEPUvi', 'student', 'ffffffffff', 'ffffffff', NULL, 'active', NULL, NULL, 1, '2025-11-28 04:46:28', '2025-11-28 04:46:28', NULL, NULL),
(111, 'kak', 'kali@gmail.com', '$2y$10$fB0FTOTYUYEB4hETo772TekdhVUdso0ST4IT7s9igal9RA/1j0xyu', 'student', 'kaluar', 'ar', NULL, 'active', NULL, NULL, 1, '2025-11-28 08:02:49', '2025-11-28 08:02:49', NULL, NULL),
(112, 'xcvbncvbn', 'xcvb@gmail.com', '$2y$10$P.CfRhPEkeEFhYxL6Tu1BelOHV.7mfK4m/WM9BlLgOheUtc2oQiXm', 'teacher', 'chabo', 'cabjj', NULL, 'active', NULL, NULL, 1, '2025-12-05 16:32:53', '2025-12-05 16:32:53', NULL, NULL),
(115, 'dwghgh', 'dn@gmail.com', '$2y$10$KJeoKVurV.0PVpQh/yCUeum9ETRYhbgroHyQB73sY06HKAZfGnBbe', 'teacher', 'dagi', 'w/m', NULL, 'active', NULL, NULL, 1, '2025-12-20 07:33:54', '2025-12-20 07:33:54', NULL, NULL),
(116, 'jhhhjhj', 'jhjghgh@gmail.com', '$2y$10$C8dhjce.G4Nq.z6qwbep3OOqdapMtajMkHbmzNPu7N8hMbOaVPH9O', 'student', 'Meserethjhjh', 'Handebonbnb', NULL, 'active', NULL, NULL, 1, '2025-12-20 09:42:26', '2025-12-20 09:42:26', NULL, NULL),
(117, 'hhghghgh', 'dfdfgd@gmail.com', '$2y$10$E0GmZM66Bahp7DdEkIVosuLdp2NN0XwSpeW4NuAMfL2MUnLZX5RMe', 'student', 'Meseret', 'Handebo', NULL, 'active', NULL, NULL, 1, '2025-12-20 11:56:44', '2025-12-20 11:56:44', NULL, NULL),
(118, 'lerabo', 'amanuel@gmail.com', '$2y$10$04KdaiUxogi5GFYPfptF1ew3D/.tLyYXRkHbNRzZ1ZE1W.SWcocTK', 'student', 'amanuel', 'arega', NULL, 'active', '2025-12-22 04:26:01', NULL, 1, '2025-12-22 13:14:44', '2025-12-22 13:26:01', NULL, NULL),
(119, 'aregaa', 'arega1@gmail.com', '$2y$10$rPsmGUXnNax5.eyQ9Ne4w.p/ue2xRv/ZtfzPKanKXCX1ibJBYQzaO', 'parent', 'arega', 'lerebo', NULL, 'active', '2025-12-22 04:20:45', NULL, 1, '2025-12-22 13:17:31', '2025-12-22 13:20:45', NULL, NULL),
(120, 'dmmmm', 'danim@gmail.com', '$2y$10$CFU8XryOG2Og/A8HRYzppOoUG28t3pOQSTMzhewJema3detBsn.xi', 'teacher', 'dani', 'mengistu', NULL, 'active', '2025-12-22 05:03:08', NULL, 1, '2025-12-22 13:52:12', '2025-12-22 14:03:08', NULL, NULL),
(121, 'kaliyo', 'kaliyo@gmail.com', '$2y$10$BP8PUeySwPyPecnOjK2fcutFkOKzkkKS79lUgd3/4KyTg9D6GkqM6', 'student', 'kali', 'yosef', NULL, 'active', NULL, NULL, 1, '2025-12-22 14:17:15', '2025-12-22 14:17:15', NULL, NULL),
(123, 'yoyo', 'yosef@gmail.com', '$2y$10$g7lWP03aJYHI.pgulBZmvemTMUz5ABhBt1H88GsGe7jATNfeWen/i', 'parent', 'yosef', 'kassa', NULL, 'active', NULL, NULL, 1, '2025-12-22 14:20:16', '2025-12-22 14:20:16', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `idx_announcements_target_role` (`target_role`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_teacher_id` (`class_teacher_id`);

--
-- Indexes for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_schedule` (`class_id`,`day_of_week`,`period_number`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_class_schedules_section` (`section_id`),
  ADD KEY `idx_class_schedules_class_section` (`class_id`,`section_id`);

--
-- Indexes for table `class_subjects`
--
ALTER TABLE `class_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `fk_class_subjects_section` (`section_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `contact_replies`
--
ALTER TABLE `contact_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_message_id` (`contact_message_id`),
  ADD KEY `replied_by` (`replied_by`);

--
-- Indexes for table `email_test_log`
--
ALTER TABLE `email_test_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `feedback_categories`
--
ALTER TABLE `feedback_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `expires_at` (`expires_at`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_parents_phone` (`phone`);

--
-- Indexes for table `parent_students`
--
ALTER TABLE `parent_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_parent_student` (`parent_id`,`student_id`),
  ADD KEY `idx_parent_students_parent` (`parent_id`),
  ADD KEY `idx_parent_students_student` (`student_id`);

--
-- Indexes for table `registration_applications`
--
ALTER TABLE `registration_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `officer_id` (`officer_id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_current_class` (`current_class_id`),
  ADD KEY `idx_requested_class` (`requested_class_id`);

--
-- Indexes for table `registration_settings`
--
ALTER TABLE `registration_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `teacher_comments`
--
ALTER TABLE `teacher_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_reset_token` (`reset_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2567;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `class_schedules`
--
ALTER TABLE `class_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `class_subjects`
--
ALTER TABLE `class_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_replies`
--
ALTER TABLE `contact_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `email_test_log`
--
ALTER TABLE `email_test_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback_categories`
--
ALTER TABLE `feedback_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2238;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `parent_students`
--
ALTER TABLE `parent_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `registration_applications`
--
ALTER TABLE `registration_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `registration_settings`
--
ALTER TABLE `registration_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `teacher_comments`
--
ALTER TABLE `teacher_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_4` FOREIGN KEY (`recorded_by`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`class_teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD CONSTRAINT `class_schedules_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_schedules_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_schedules_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_schedules_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_class_schedules_section` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `class_subjects`
--
ALTER TABLE `class_subjects`
  ADD CONSTRAINT `class_subjects_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_subjects_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_class_subjects_section` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contact_replies`
--
ALTER TABLE `contact_replies`
  ADD CONSTRAINT `contact_replies_ibfk_1` FOREIGN KEY (`contact_message_id`) REFERENCES `contact_messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_replies_ibfk_2` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `feedback_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `feedback_ibfk_4` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `feedback_ibfk_5` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_4` FOREIGN KEY (`recorded_by`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `parents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `parent_students`
--
ALTER TABLE `parent_students`
  ADD CONSTRAINT `parent_students_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `parent_students_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registration_applications`
--
ALTER TABLE `registration_applications`
  ADD CONSTRAINT `registration_applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registration_applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registration_applications_ibfk_3` FOREIGN KEY (`current_class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `registration_applications_ibfk_4` FOREIGN KEY (`requested_class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `registration_applications_ibfk_5` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `registration_settings`
--
ALTER TABLE `registration_settings`
  ADD CONSTRAINT `registration_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_comments`
--
ALTER TABLE `teacher_comments`
  ADD CONSTRAINT `teacher_comments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_comments_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
