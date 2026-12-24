-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 01:50 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `suit_lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_calendar`
--

CREATE TABLE `academic_calendar` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `event_type` varchar(40) DEFAULT 'academic',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_calendar`
--

INSERT INTO `academic_calendar` (`id`, `title`, `event_type`, `start_date`, `end_date`, `description`) VALUES
(1, 'Fall 2025 Classes Begin', 'academic', '2025-09-01', '2025-09-01', 'First day of classes for Fall 2025'),
(2, 'Midterm Examinations', 'examination', '2025-11-10', '2025-11-15', 'Midterm exam week'),
(3, 'Final Examinations', 'examination', '2026-01-19', '2026-01-28', 'Final exam week'),
(4, 'Semester Break', 'holiday', '2026-01-29', '2026-02-08', 'Winter break');

-- --------------------------------------------------------

--
-- Table structure for table `academic_sessions`
--

CREATE TABLE `academic_sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(30) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_sessions`
--

INSERT INTO `academic_sessions` (`id`, `name`, `start_date`, `end_date`, `is_active`) VALUES
(1, '2023-2025', '2023-09-01', '2025-08-31', 0),
(2, '2025-2027', '2025-09-01', '2027-08-31', 1);

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 03:41:53'),
(2, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 03:42:54'),
(3, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 03:50:36'),
(4, NULL, 'auth.reset_request', 'Password reset requested for hamy@suit.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 03:57:16'),
(5, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 03:58:07'),
(6, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 04:00:26'),
(7, 2, 'auth.login', 'User teacher@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 04:03:24'),
(8, 2, 'attendance.session', 'Created attendance session for course #1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 04:05:07'),
(9, 2, 'auth.logout', 'User teacher@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 04:05:28'),
(10, NULL, 'auth.login', 'User student@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 04:05:58'),
(11, NULL, 'auth.login', 'User student@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-12 06:55:42'),
(12, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-13 01:38:37'),
(13, 1, 'student.create', 'Created student hmy@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-13 01:40:05'),
(14, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-13 01:40:27'),
(15, 5, 'auth.login', 'User hmy@gmail.com signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-13 01:40:48'),
(16, 5, 'auth.logout', 'User hmy@gmail.com signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-13 01:41:05'),
(17, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-13 01:41:12'),
(18, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:28:46'),
(19, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:29:57'),
(20, 2, 'auth.login', 'User teacher@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:31:13'),
(21, 2, 'attendance.session', 'Created attendance session for course #2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:31:56'),
(22, 2, 'attendance.mark', 'Marked session #2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:32:11'),
(23, 2, 'attendance.mark', 'Marked session #1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:32:20'),
(24, 2, 'auth.logout', 'User teacher@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:33:48'),
(25, NULL, 'auth.login', 'User student@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:34:11'),
(26, NULL, 'assignment.submit', 'Student 1 submitted assignment #1 (late)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:34:42'),
(27, NULL, 'auth.logout', 'User student@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:35:01'),
(28, 2, 'auth.login', 'User teacher@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-16 00:35:30'),
(29, 6, 'auth.login', 'User hammad001@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:41:30'),
(30, 6, 'auth.logout', 'User hammad001@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:42:09'),
(31, 2, 'auth.login', 'User teacher@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:42:30'),
(32, 2, 'auth.logout', 'User teacher@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:42:43'),
(33, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:42:56'),
(34, 1, 'student.update', 'Updated student #3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:43:23'),
(35, 1, 'student.toggle', 'Student #2 set to inactive', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 01:44:36'),
(36, 1, 'course.save', 'Saved course CS-313', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 02:04:59'),
(37, 1, 'course.save', 'Saved course CS-301', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 02:05:10'),
(38, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 02:15:15'),
(39, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 23:55:56'),
(40, 1, 'student.update', 'Updated student #4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 23:59:01'),
(41, 1, 'student.update', 'Updated student #3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 23:59:09'),
(42, 1, 'student.update', 'Updated student #5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 23:59:31'),
(43, 1, 'student.update', 'Updated student #6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-18 23:59:55'),
(44, 1, 'student.update', 'Updated student #7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:00:10'),
(45, 1, 'student.update', 'Updated student #8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:00:24'),
(46, 1, 'student.update', 'Updated student #9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:00:38'),
(47, 1, 'student.update', 'Updated student #10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:00:59'),
(48, 1, 'student.update', 'Updated student #11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:01:19'),
(49, 1, 'student.update', 'Updated student #12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:01:42'),
(50, 1, 'student.update', 'Updated student #13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:02:11'),
(51, 1, 'student.update', 'Updated student #14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:02:27'),
(52, 1, 'student.update', 'Updated student #15', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:02:41'),
(53, 1, 'student.update', 'Updated student #16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:20:19'),
(54, 1, 'student.update', 'Updated student #17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:20:34'),
(55, 1, 'student.update', 'Updated student #18', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:20:48'),
(56, 1, 'student.update', 'Updated student #19', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:21:15'),
(57, 1, 'student.update', 'Updated student #20', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:21:46'),
(58, 1, 'student.update', 'Updated student #21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:22:43'),
(59, 1, 'student.update', 'Updated student #22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:23:16'),
(60, 1, 'student.update', 'Updated student #23', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:23:39'),
(61, 1, 'student.update', 'Updated student #24', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:24:00'),
(62, 1, 'student.update', 'Updated student #25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:24:14'),
(63, 1, 'student.update', 'Updated student #26', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:24:41'),
(64, 1, 'student.update', 'Updated student #27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:25:23'),
(65, 1, 'student.update', 'Updated student #28', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:25:39'),
(66, 1, 'student.update', 'Updated student #29', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:25:54'),
(67, 1, 'student.update', 'Updated student #30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:26:13'),
(68, 1, 'student.update', 'Updated student #31', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:26:35'),
(69, 1, 'student.update', 'Updated student #32', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:26:52'),
(70, 1, 'student.update', 'Updated student #33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:46:58'),
(71, 1, 'student.update', 'Updated student #34', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:47:12'),
(72, 1, 'student.update', 'Updated student #35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:47:23'),
(73, 1, 'student.update', 'Updated student #36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:47:32'),
(74, 1, 'student.update', 'Updated student #37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:47:41'),
(75, 1, 'teacher.assign', 'Assigned course #5 to teacher #2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:53:36'),
(76, 1, 'teacher.assign', 'Assigned course #7 to teacher #3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:54:02'),
(77, 1, 'teacher.assign', 'Assigned course #6 to teacher #4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:54:18'),
(78, 1, 'teacher.assign', 'Assigned course #9 to teacher #5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:54:29'),
(79, 1, 'teacher.assign', 'Assigned course #8 to teacher #1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:54:54'),
(80, 1, 'teacher.unassign', 'Removed course assignment #10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:55:07'),
(81, 1, 'teacher.unassign', 'Removed course assignment #3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:55:17'),
(82, 1, 'teacher.unassign', 'Removed course assignment #5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:55:24'),
(83, 1, 'teacher.unassign', 'Removed course assignment #4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:55:30'),
(84, 1, 'teacher.unassign', 'Removed course assignment #6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:55:42'),
(85, 1, 'settings.update', 'System settings updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:58:14'),
(86, 1, 'backup.create', 'Database backup suit_lms_20261219_055821.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:58:22'),
(87, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-19 00:59:17'),
(88, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-20 13:52:53'),
(89, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-20 13:53:04'),
(90, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:12:15'),
(91, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:13:20'),
(92, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:14:03'),
(93, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:14:37'),
(94, 2, 'auth.login', 'User teacher@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:14:45'),
(95, 2, 'auth.logout', 'User teacher@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:15:01'),
(96, 6, 'auth.login', 'User hammad001@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 05:16:07'),
(97, 6, 'auth.login', 'User hammad001@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 07:09:06'),
(98, 6, 'auth.login', 'User hammad001@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 07:09:06'),
(99, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 07:14:05'),
(100, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 07:16:22'),
(101, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 09:56:11'),
(102, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:36:27'),
(103, 1, 'teacher.update', 'Updated teacher #1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:37:33'),
(104, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:43:37'),
(105, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:44:34'),
(106, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:45:30'),
(107, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:47:06'),
(108, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:47:41'),
(109, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:47:49'),
(110, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:51:29'),
(111, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:51:36'),
(112, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:54:55'),
(113, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:55:03'),
(114, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-21 23:55:11'),
(115, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:00:58'),
(116, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:01:02'),
(117, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:01:08'),
(118, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:01:23'),
(119, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:01:31'),
(120, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:11:34'),
(121, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:11:50'),
(122, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:12:05'),
(123, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:12:15'),
(124, 2, 'attendance.session', 'Created attendance session for course #8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:12:59'),
(125, 2, 'attendance.mark', 'Marked session #3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:14:37'),
(126, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:15:30'),
(127, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:15:41'),
(128, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:15:59'),
(129, 37, 'auth.login', 'User tabassum032@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:16:49'),
(130, 37, 'auth.logout', 'User tabassum032@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:17:11'),
(131, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:17:26'),
(132, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:18:37'),
(133, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:18:57'),
(134, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:20:50'),
(135, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:20:58'),
(136, 8, 'assignment.submit', 'Student 5 submitted assignment #2 (late)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:21:32'),
(137, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:22:29'),
(138, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:22:38'),
(139, 2, 'assignment.evaluate', 'Evaluated submission #2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:23:22'),
(140, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:23:32'),
(141, 8, 'auth.login', 'User fazli_wahab003@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:23:41'),
(142, 8, 'auth.logout', 'User fazli_wahab003@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:43:09'),
(143, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:43:16'),
(144, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:44:21'),
(145, 1, 'auth.login', 'User admin@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:44:31'),
(146, 1, 'auth.logout', 'User admin@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:44:42'),
(147, 7, 'auth.login', 'User jasim002@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:45:27'),
(148, 7, 'assignment.submit', 'Student 4 submitted assignment #2 (late)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:45:58'),
(149, 7, 'auth.logout', 'User jasim002@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:46:11'),
(150, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:46:20'),
(151, 2, 'assignment.evaluate', 'Evaluated submission #3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:47:01'),
(152, 2, 'auth.logout', 'User dr.umar@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:47:15'),
(153, 7, 'auth.login', 'User jasim002@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:47:24'),
(154, 7, 'auth.logout', 'User jasim002@suit.edu.pk signed out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:47:49'),
(155, 2, 'auth.login', 'User dr.umar@suit.edu.pk signed in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', '2026-12-22 00:48:00');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `body` text NOT NULL,
  `target_role` enum('all','admin','teacher','student') NOT NULL DEFAULT 'all',
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `user_id`, `title`, `body`, `target_role`, `department_id`, `course_id`, `published_at`) VALUES
(1, 1, 'Welcome to SUIT LMS', 'The Sarhad University Learning Management System is now live. Students can view courses, download materials, submit assignments and track attendance. Teachers can manage courses, assignments and results from their portals.', 'all', NULL, NULL, '2026-12-12 03:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `instructions` text DEFAULT NULL,
  `max_marks` decimal(5,2) NOT NULL DEFAULT 10.00,
  `due_date` datetime NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `course_id`, `teacher_id`, `title`, `instructions`, `max_marks`, `due_date`, `attachment_path`, `created_at`) VALUES
(1, 1, 1, 'Test', 'Just Testing', 10.00, '2026-12-15 05:33:00', NULL, '2026-12-16 00:33:28'),
(2, 8, 1, 'LMS Project', 'Project Title: Development of a Web-Based Learning Management System (LMS)', 10.00, '2026-12-22 05:20:00', NULL, '2026-12-22 00:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_feedback`
--

CREATE TABLE `assignment_feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `submission_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `comments` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignment_feedback`
--

INSERT INTO `assignment_feedback` (`id`, `submission_id`, `teacher_id`, `comments`, `created_at`) VALUES
(1, 2, 1, 'Great Job Mula Saib 😂', '2026-12-22 00:23:22'),
(2, 3, 1, '9 sae d kna 10 km ? 😂', '2026-12-22 00:47:01');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assignment_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(190) NOT NULL,
  `submitted_at` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('submitted','late','evaluated') NOT NULL DEFAULT 'submitted',
  `marks` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `evaluated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignment_submissions`
--

INSERT INTO `assignment_submissions` (`id`, `assignment_id`, `student_id`, `file_path`, `file_name`, `submitted_at`, `status`, `marks`, `feedback`, `evaluated_at`) VALUES
(2, 2, 5, 'assignments/20261222_052132_1bbd787253b3_lms_project.zip', 'lms project.zip', '2026-12-22 00:21:32', 'evaluated', 10.00, 'Great Job Mula Saib 😂', '2026-12-22 05:23:22'),
(3, 2, 4, 'assignments/20261222_054558_4156d6ff02da_lms_project.zip', 'lms project.zip', '2026-12-22 00:45:58', 'evaluated', 9.00, '9 sae d kna 10 km ? 😂', '2026-12-22 05:47:01');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('present','absent','leave','late') NOT NULL DEFAULT 'present',
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `session_id`, `student_id`, `status`, `remarks`) VALUES
(3, 3, 31, 'absent', ''),
(4, 3, 13, 'present', ''),
(5, 3, 28, 'late', ''),
(6, 3, 14, 'present', ''),
(7, 3, 12, 'present', ''),
(8, 3, 37, 'present', ''),
(9, 3, 11, 'present', ''),
(10, 3, 22, 'present', ''),
(11, 3, 25, 'present', ''),
(12, 3, 5, 'present', ''),
(13, 3, 26, 'present', ''),
(14, 3, 15, 'present', ''),
(15, 3, 21, 'present', ''),
(16, 3, 3, 'present', ''),
(17, 3, 2, 'absent', ''),
(18, 3, 16, 'present', ''),
(19, 3, 35, 'present', ''),
(20, 3, 4, 'late', ''),
(21, 3, 36, 'present', ''),
(22, 3, 18, 'present', ''),
(23, 3, 8, 'present', ''),
(24, 3, 9, 'present', ''),
(25, 3, 7, 'present', ''),
(26, 3, 10, 'present', ''),
(27, 3, 33, 'present', ''),
(28, 3, 29, 'present', ''),
(29, 3, 6, 'present', ''),
(30, 3, 32, 'present', ''),
(31, 3, 20, 'present', ''),
(32, 3, 27, 'present', ''),
(33, 3, 23, 'present', ''),
(34, 3, 34, 'late', ''),
(35, 3, 30, 'present', ''),
(36, 3, 17, 'present', ''),
(37, 3, 19, 'leave', ''),
(38, 3, 24, 'leave', '');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `session_date` date NOT NULL,
  `topic` varchar(180) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_sessions`
--

INSERT INTO `attendance_sessions` (`id`, `course_id`, `teacher_id`, `session_date`, `topic`, `created_at`) VALUES
(1, 1, 1, '2026-12-12', '', '2026-12-12 04:05:07'),
(2, 2, 1, '2026-12-16', 'test', '2026-12-16 00:31:56'),
(3, 8, 1, '2026-12-22', 'Linux cmnds', '2026-12-22 00:12:59');

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `code` varchar(20) NOT NULL,
  `building` varchar(60) DEFAULT NULL,
  `floor` varchar(20) DEFAULT NULL,
  `capacity` smallint(5) UNSIGNED DEFAULT 40
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classrooms`
--

INSERT INTO `classrooms` (`id`, `name`, `code`, `building`, `floor`, `capacity`) VALUES
(1, 'Lecture Hall A', 'LH-A', 'Main Block', 'Ground', 120),
(2, 'Computer Lab 1', 'CL-1', 'CS Block', 'First', 40),
(3, 'Computer Lab 2', 'CL-2', 'CS Block', 'First', 40),
(4, 'Room 204', 'R-204', 'Main Block', 'Second', 60);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `semester_id` int(10) UNSIGNED DEFAULT NULL,
  `code` varchar(30) NOT NULL,
  `title` varchar(150) NOT NULL,
  `credit_hours` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive','archived') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `department_id`, `semester_id`, `code`, `title`, `credit_hours`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 'CS-301', 'Data Structures & Algorithms', 3, 'Stacks, queues, trees, graphs, hashing and algorithm analysis.', 'active', '2026-12-12 03:23:11', '2026-12-18 02:05:10'),
(2, 1, 3, 'CS-305', 'Database Systems', 3, 'Relational model, SQL, normalization, transactions and indexing.', 'active', '2026-12-12 03:23:11', '2026-12-12 03:23:11'),
(3, 1, 3, 'CS-309', 'Operating Systems', 3, 'Processes, threads, memory management, file systems and scheduling.', 'active', '2026-12-12 03:23:11', '2026-12-12 03:23:11'),
(5, 1, 5, 'CS-313', 'Computer Organization & Assembly Language', 3, 'Computer architecture, CPU organization, assembly language, registers, memory and instruction execution.', 'active', '2026-12-18 01:54:21', '2026-12-21 23:51:05'),
(6, 1, 5, 'CS-315', 'Information Security', 3, 'Information security principles, confidentiality, integrity, availability, encryption, authentication and network security.', 'active', '2026-12-18 01:54:21', '2026-12-21 23:51:52'),
(7, 1, 5, 'CS-317', 'Software Requirement Specification (SRS)', 3, 'Software requirements gathering, analysis, functional and non-functional requirements, documentation and SRS development.', 'active', '2026-12-18 01:54:21', '2026-12-21 23:51:56'),
(8, 1, 5, 'CS-319', 'DevOps Tools', 3, 'Introduction to DevOps, Git, GitHub, Docker, CI/CD pipelines, automation and deployment tools.', 'active', '2026-12-18 01:54:21', '2026-12-21 23:52:01'),
(9, 1, 5, 'CS-321', 'E-Commerce', 3, 'Electronic commerce concepts, online business models, digital payments, online marketing and e-commerce platforms.', 'active', '2026-12-18 01:54:21', '2026-12-21 23:52:08');

-- --------------------------------------------------------

--
-- Table structure for table `course_announcements`
--

CREATE TABLE `course_announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_enrollments`
--

CREATE TABLE `course_enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `semester_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('enrolled','dropped','completed') NOT NULL DEFAULT 'enrolled',
  `enrolled_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_enrollments`
--

INSERT INTO `course_enrollments` (`id`, `course_id`, `student_id`, `semester_id`, `status`, `enrolled_at`) VALUES
(3, 5, 2, 5, 'enrolled', '2026-12-22 00:10:14'),
(4, 6, 2, 5, 'enrolled', '2026-12-22 00:10:14'),
(5, 8, 2, 5, 'enrolled', '2026-12-22 00:10:14'),
(6, 5, 3, 5, 'enrolled', '2026-12-22 00:10:14'),
(7, 6, 3, 5, 'enrolled', '2026-12-22 00:10:14'),
(8, 8, 3, 5, 'enrolled', '2026-12-22 00:10:14'),
(9, 5, 4, 5, 'enrolled', '2026-12-22 00:10:14'),
(10, 6, 4, 5, 'enrolled', '2026-12-22 00:10:14'),
(11, 8, 4, 5, 'enrolled', '2026-12-22 00:10:14'),
(12, 5, 5, 5, 'enrolled', '2026-12-22 00:10:14'),
(13, 6, 5, 5, 'enrolled', '2026-12-22 00:10:14'),
(14, 8, 5, 5, 'enrolled', '2026-12-22 00:10:14'),
(15, 5, 6, 5, 'enrolled', '2026-12-22 00:10:14'),
(16, 6, 6, 5, 'enrolled', '2026-12-22 00:10:14'),
(17, 8, 6, 5, 'enrolled', '2026-12-22 00:10:14'),
(18, 5, 7, 5, 'enrolled', '2026-12-22 00:10:14'),
(19, 6, 7, 5, 'enrolled', '2026-12-22 00:10:14'),
(20, 8, 7, 5, 'enrolled', '2026-12-22 00:10:14'),
(21, 5, 8, 5, 'enrolled', '2026-12-22 00:10:14'),
(22, 6, 8, 5, 'enrolled', '2026-12-22 00:10:14'),
(23, 8, 8, 5, 'enrolled', '2026-12-22 00:10:14'),
(24, 5, 9, 5, 'enrolled', '2026-12-22 00:10:14'),
(25, 6, 9, 5, 'enrolled', '2026-12-22 00:10:14'),
(26, 8, 9, 5, 'enrolled', '2026-12-22 00:10:14'),
(27, 5, 10, 5, 'enrolled', '2026-12-22 00:10:14'),
(28, 6, 10, 5, 'enrolled', '2026-12-22 00:10:14'),
(29, 8, 10, 5, 'enrolled', '2026-12-22 00:10:14'),
(30, 5, 11, 5, 'enrolled', '2026-12-22 00:10:14'),
(31, 6, 11, 5, 'enrolled', '2026-12-22 00:10:14'),
(32, 8, 11, 5, 'enrolled', '2026-12-22 00:10:14'),
(33, 5, 12, 5, 'enrolled', '2026-12-22 00:10:14'),
(34, 6, 12, 5, 'enrolled', '2026-12-22 00:10:14'),
(35, 8, 12, 5, 'enrolled', '2026-12-22 00:10:14'),
(36, 5, 13, 5, 'enrolled', '2026-12-22 00:10:14'),
(37, 6, 13, 5, 'enrolled', '2026-12-22 00:10:14'),
(38, 8, 13, 5, 'enrolled', '2026-12-22 00:10:14'),
(39, 5, 14, 5, 'enrolled', '2026-12-22 00:10:14'),
(40, 6, 14, 5, 'enrolled', '2026-12-22 00:10:14'),
(41, 8, 14, 5, 'enrolled', '2026-12-22 00:10:14'),
(42, 5, 15, 5, 'enrolled', '2026-12-22 00:10:14'),
(43, 6, 15, 5, 'enrolled', '2026-12-22 00:10:14'),
(44, 8, 15, 5, 'enrolled', '2026-12-22 00:10:14'),
(45, 5, 16, 5, 'enrolled', '2026-12-22 00:10:14'),
(46, 6, 16, 5, 'enrolled', '2026-12-22 00:10:14'),
(47, 8, 16, 5, 'enrolled', '2026-12-22 00:10:14'),
(48, 5, 17, 5, 'enrolled', '2026-12-22 00:10:14'),
(49, 6, 17, 5, 'enrolled', '2026-12-22 00:10:14'),
(50, 8, 17, 5, 'enrolled', '2026-12-22 00:10:14'),
(51, 5, 18, 5, 'enrolled', '2026-12-22 00:10:14'),
(52, 6, 18, 5, 'enrolled', '2026-12-22 00:10:14'),
(53, 8, 18, 5, 'enrolled', '2026-12-22 00:10:14'),
(54, 5, 19, 5, 'enrolled', '2026-12-22 00:10:14'),
(55, 6, 19, 5, 'enrolled', '2026-12-22 00:10:14'),
(56, 8, 19, 5, 'enrolled', '2026-12-22 00:10:14'),
(57, 5, 20, 5, 'enrolled', '2026-12-22 00:10:14'),
(58, 6, 20, 5, 'enrolled', '2026-12-22 00:10:14'),
(59, 8, 20, 5, 'enrolled', '2026-12-22 00:10:14'),
(60, 5, 21, 5, 'enrolled', '2026-12-22 00:10:14'),
(61, 6, 21, 5, 'enrolled', '2026-12-22 00:10:14'),
(62, 8, 21, 5, 'enrolled', '2026-12-22 00:10:14'),
(63, 5, 22, 5, 'enrolled', '2026-12-22 00:10:14'),
(64, 6, 22, 5, 'enrolled', '2026-12-22 00:10:14'),
(65, 8, 22, 5, 'enrolled', '2026-12-22 00:10:14'),
(66, 5, 23, 5, 'enrolled', '2026-12-22 00:10:14'),
(67, 6, 23, 5, 'enrolled', '2026-12-22 00:10:14'),
(68, 8, 23, 5, 'enrolled', '2026-12-22 00:10:14'),
(69, 5, 24, 5, 'enrolled', '2026-12-22 00:10:14'),
(70, 6, 24, 5, 'enrolled', '2026-12-22 00:10:14'),
(71, 8, 24, 5, 'enrolled', '2026-12-22 00:10:14'),
(72, 5, 25, 5, 'enrolled', '2026-12-22 00:10:14'),
(73, 6, 25, 5, 'enrolled', '2026-12-22 00:10:14'),
(74, 8, 25, 5, 'enrolled', '2026-12-22 00:10:14'),
(75, 5, 26, 5, 'enrolled', '2026-12-22 00:10:14'),
(76, 6, 26, 5, 'enrolled', '2026-12-22 00:10:14'),
(77, 8, 26, 5, 'enrolled', '2026-12-22 00:10:14'),
(78, 5, 27, 5, 'enrolled', '2026-12-22 00:10:14'),
(79, 6, 27, 5, 'enrolled', '2026-12-22 00:10:14'),
(80, 8, 27, 5, 'enrolled', '2026-12-22 00:10:14'),
(81, 5, 28, 5, 'enrolled', '2026-12-22 00:10:14'),
(82, 6, 28, 5, 'enrolled', '2026-12-22 00:10:14'),
(83, 8, 28, 5, 'enrolled', '2026-12-22 00:10:14'),
(84, 5, 29, 5, 'enrolled', '2026-12-22 00:10:14'),
(85, 6, 29, 5, 'enrolled', '2026-12-22 00:10:14'),
(86, 8, 29, 5, 'enrolled', '2026-12-22 00:10:14'),
(87, 5, 30, 5, 'enrolled', '2026-12-22 00:10:14'),
(88, 6, 30, 5, 'enrolled', '2026-12-22 00:10:14'),
(89, 8, 30, 5, 'enrolled', '2026-12-22 00:10:14'),
(90, 5, 31, 5, 'enrolled', '2026-12-22 00:10:14'),
(91, 6, 31, 5, 'enrolled', '2026-12-22 00:10:14'),
(92, 8, 31, 5, 'enrolled', '2026-12-22 00:10:14'),
(93, 5, 32, 5, 'enrolled', '2026-12-22 00:10:14'),
(94, 6, 32, 5, 'enrolled', '2026-12-22 00:10:14'),
(95, 8, 32, 5, 'enrolled', '2026-12-22 00:10:14'),
(96, 5, 33, 5, 'enrolled', '2026-12-22 00:10:14'),
(97, 6, 33, 5, 'enrolled', '2026-12-22 00:10:14'),
(98, 8, 33, 5, 'enrolled', '2026-12-22 00:10:14'),
(99, 5, 34, 5, 'enrolled', '2026-12-22 00:10:14'),
(100, 6, 34, 5, 'enrolled', '2026-12-22 00:10:14'),
(101, 8, 34, 5, 'enrolled', '2026-12-22 00:10:14'),
(102, 5, 35, 5, 'enrolled', '2026-12-22 00:10:14'),
(103, 6, 35, 5, 'enrolled', '2026-12-22 00:10:14'),
(104, 8, 35, 5, 'enrolled', '2026-12-22 00:10:14'),
(105, 5, 36, 5, 'enrolled', '2026-12-22 00:10:14'),
(106, 6, 36, 5, 'enrolled', '2026-12-22 00:10:14'),
(107, 8, 36, 5, 'enrolled', '2026-12-22 00:10:14'),
(108, 5, 37, 5, 'enrolled', '2026-12-22 00:10:14'),
(109, 6, 37, 5, 'enrolled', '2026-12-22 00:10:14'),
(110, 8, 37, 5, 'enrolled', '2026-12-22 00:10:14'),
(130, 7, 3, 5, 'enrolled', '2026-12-22 00:10:14'),
(131, 9, 3, 5, 'enrolled', '2026-12-22 00:10:14'),
(132, 7, 4, 5, 'enrolled', '2026-12-22 00:10:14'),
(133, 9, 4, 5, 'enrolled', '2026-12-22 00:10:14'),
(134, 7, 6, 5, 'enrolled', '2026-12-22 00:10:14'),
(135, 9, 6, 5, 'enrolled', '2026-12-22 00:10:14'),
(136, 7, 7, 5, 'enrolled', '2026-12-22 00:10:14'),
(137, 9, 7, 5, 'enrolled', '2026-12-22 00:10:14'),
(138, 7, 8, 5, 'enrolled', '2026-12-22 00:10:14'),
(139, 9, 8, 5, 'enrolled', '2026-12-22 00:10:14'),
(140, 7, 9, 5, 'enrolled', '2026-12-22 00:10:14'),
(141, 9, 9, 5, 'enrolled', '2026-12-22 00:10:14'),
(142, 7, 11, 5, 'enrolled', '2026-12-22 00:10:14'),
(143, 9, 11, 5, 'enrolled', '2026-12-22 00:10:14'),
(144, 7, 14, 5, 'enrolled', '2026-12-22 00:10:14'),
(145, 9, 14, 5, 'enrolled', '2026-12-22 00:10:14'),
(146, 7, 15, 5, 'enrolled', '2026-12-22 00:10:14'),
(147, 9, 15, 5, 'enrolled', '2026-12-22 00:10:14'),
(148, 7, 16, 5, 'enrolled', '2026-12-22 00:10:14'),
(149, 9, 16, 5, 'enrolled', '2026-12-22 00:10:14'),
(150, 7, 17, 5, 'enrolled', '2026-12-22 00:10:14'),
(151, 9, 17, 5, 'enrolled', '2026-12-22 00:10:14'),
(152, 7, 18, 5, 'enrolled', '2026-12-22 00:10:14'),
(153, 9, 18, 5, 'enrolled', '2026-12-22 00:10:14'),
(154, 7, 24, 5, 'enrolled', '2026-12-22 00:10:14'),
(155, 9, 24, 5, 'enrolled', '2026-12-22 00:10:14'),
(156, 7, 25, 5, 'enrolled', '2026-12-22 00:10:14'),
(157, 9, 25, 5, 'enrolled', '2026-12-22 00:10:14'),
(158, 7, 32, 5, 'enrolled', '2026-12-22 00:10:14'),
(159, 9, 32, 5, 'enrolled', '2026-12-22 00:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `course_materials`
--

CREATE TABLE `course_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(190) NOT NULL,
  `file_type` varchar(60) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT 0,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `database_backups`
--

CREATE TABLE `database_backups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_name` varchar(190) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(10) UNSIGNED DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `database_backups`
--

INSERT INTO `database_backups` (`id`, `user_id`, `file_name`, `file_path`, `file_size`, `created_at`) VALUES
(1, 1, 'suit_lms_20261219_055821.sql', 'backups/suit_lms_20261219_055821.sql', 66779, '2026-12-19 00:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(10) UNSIGNED NOT NULL,
  `faculty_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `code` varchar(20) NOT NULL,
  `head_teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `faculty_id`, `name`, `code`, `head_teacher_id`, `created_at`) VALUES
(1, 2, 'Department of Computer Science & IT', 'CSIT', NULL, '2026-12-12 03:23:11'),
(2, 2, 'Department of Mathematics', 'MATH', NULL, '2026-12-12 03:23:11'),
(3, 1, 'Department of Electrical Engineering', 'EE', NULL, '2026-12-12 03:23:11'),
(4, 3, 'Department of Business Administration', 'MBA', NULL, '2026-12-12 03:23:11'),
(5, 4, 'Department of English', 'ENG', NULL, '2026-12-12 03:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `examinations`
--

CREATE TABLE `examinations` (
  `id` int(10) UNSIGNED NOT NULL,
  `semester_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `type` enum('quiz','midterm','final','other') NOT NULL DEFAULT 'final',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('scheduled','ongoing','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  `results_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_results`
--

CREATE TABLE `exam_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `examination_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `marks_obtained` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_marks` decimal(5,2) NOT NULL DEFAULT 100.00,
  `grade` varchar(5) DEFAULT NULL,
  `grade_point` decimal(3,2) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedules`
--

CREATE TABLE `exam_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `examination_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `exam_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculties`
--

CREATE TABLE `faculties` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `code` varchar(20) NOT NULL,
  `dean_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculties`
--

INSERT INTO `faculties` (`id`, `name`, `code`, `dean_user_id`, `created_at`) VALUES
(1, 'Faculty of Engineering & Technology', 'FET', NULL, '2026-12-12 03:23:11'),
(2, 'Faculty of Sciences, Computer Science & IT', 'FCSIT', NULL, '2026-12-12 03:23:11'),
(3, 'Faculty of Management Sciences', 'FMS', NULL, '2026-12-12 03:23:11'),
(4, 'Faculty of Arts, Social Sciences & Education', 'FASSE', NULL, '2026-12-12 03:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `file_records`
--

CREATE TABLE `file_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_name` varchar(190) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(60) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT 0,
  `related_table` varchar(60) DEFAULT NULL,
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `file_records`
--

INSERT INTO `file_records` (`id`, `user_id`, `file_name`, `file_path`, `file_type`, `file_size`, `related_table`, `related_id`, `created_at`) VALUES
(1, NULL, 'Hamad Lab 3.docx', 'assignments/20261216_053442_78dea1435568_Hamad_Lab_3.docx', 'application/vnd.openxmlformats-officedocument.wordprocessing', 408742, NULL, NULL, '2026-12-16 00:34:42'),
(2, 8, 'lms project.zip', 'assignments/20261222_052132_1bbd787253b3_lms_project.zip', 'application/zip', 59467, NULL, NULL, '2026-12-22 00:21:32'),
(3, 7, 'lms project.zip', 'assignments/20261222_054558_4156d6ff02da_lms_project.zip', 'application/zip', 59467, NULL, NULL, '2026-12-22 00:45:58');

-- --------------------------------------------------------

--
-- Table structure for table `grade_scales`
--

CREATE TABLE `grade_scales` (
  `id` int(10) UNSIGNED NOT NULL,
  `grade` varchar(5) NOT NULL,
  `min_marks` decimal(5,2) NOT NULL,
  `max_marks` decimal(5,2) NOT NULL,
  `grade_point` decimal(3,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grade_scales`
--

INSERT INTO `grade_scales` (`id`, `grade`, `min_marks`, `max_marks`, `grade_point`) VALUES
(1, 'A', 85.00, 100.00, 4.00),
(2, 'B+', 80.00, 84.99, 3.70),
(3, 'B', 75.00, 79.99, 3.30),
(4, 'C+', 70.00, 74.99, 3.00),
(5, 'C', 60.00, 69.99, 2.50),
(6, 'D', 50.00, 59.99, 2.00),
(7, 'F', 0.00, 49.99, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `email`, `ip_address`, `user_agent`, `success`, `attempted_at`) VALUES
(1, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 03:41:53'),
(2, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 03:42:54'),
(3, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 03:50:36'),
(4, 'hamy@suit.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-12 03:55:48'),
(5, 'hamy@suit.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-12 03:56:44'),
(6, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 03:58:07'),
(7, 'teacher@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 04:03:24'),
(8, 'student@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 04:05:58'),
(9, 'student@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-12 06:55:42'),
(10, 'hamy@suit.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-13 01:38:02'),
(11, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-13 01:38:37'),
(12, 'hmy@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-13 01:40:48'),
(13, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-13 01:41:12'),
(14, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-16 00:28:46'),
(15, 'teacher@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-16 00:31:13'),
(16, 'student@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-16 00:34:11'),
(17, 'teacher@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-16 00:35:17'),
(18, 'teacher@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-16 00:35:30'),
(19, 'hammad001@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-18 01:41:30'),
(20, 'teacher@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-18 01:42:30'),
(21, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-18 01:42:56'),
(22, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-18 23:55:56'),
(23, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-20 01:38:05'),
(24, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-20 13:52:44'),
(25, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-20 13:52:51'),
(26, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-20 13:52:53'),
(27, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 05:12:15'),
(28, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 05:14:03'),
(29, 'teacher@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 05:14:45'),
(30, 'hammad001@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 05:16:07'),
(31, 'hammad001@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 07:09:05'),
(32, 'hammad001@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 07:09:06'),
(33, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 07:14:05'),
(34, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 09:56:11'),
(35, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 23:36:27'),
(36, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-21 23:43:58'),
(37, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 23:44:34'),
(38, 'student@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 0, '2026-12-21 23:45:41'),
(39, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 23:47:06'),
(40, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 23:47:49'),
(41, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 23:51:36'),
(42, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-21 23:55:03'),
(43, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:00:58'),
(44, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:01:08'),
(45, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:01:31'),
(46, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:11:50'),
(47, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:12:15'),
(48, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:15:41'),
(49, 'tabassum032@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:16:49'),
(50, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:17:26'),
(51, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:18:57'),
(52, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:20:58'),
(53, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:22:38'),
(54, 'fazli_wahab003@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:23:41'),
(55, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:43:16'),
(56, 'admin@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:44:31'),
(57, 'jasim002@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:45:27'),
(58, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:46:20'),
(59, 'jasim002@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:47:24'),
(60, 'dr.umar@suit.edu.pk', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 1, '2026-12-22 00:48:00');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `body` text DEFAULT NULL,
  `type` varchar(40) DEFAULT 'general',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `body`, `type`, `link`, `is_read`, `read_at`, `created_at`) VALUES
(2, 6, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(3, 7, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 1, '2026-12-22 05:45:36', '2026-12-22 00:20:33'),
(4, 8, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 1, '2026-12-22 05:21:05', '2026-12-22 00:20:33'),
(5, 9, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(6, 10, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(7, 11, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(8, 12, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(9, 13, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(10, 14, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(11, 15, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(12, 16, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(13, 17, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(14, 18, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(15, 19, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(16, 20, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(17, 21, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(18, 22, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(19, 23, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(20, 24, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(21, 25, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(22, 26, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(23, 27, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(24, 28, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(25, 29, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(26, 30, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(27, 31, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(28, 32, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(29, 33, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(30, 34, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(31, 35, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(32, 36, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(33, 37, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(34, 38, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(35, 39, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(36, 40, 'New assignment: LMS Project', 'Due 22 Dec 2026, 05:20 AM', 'assignment', '/lms 2/student/assignments.php', 0, NULL, '2026-12-22 00:20:33'),
(37, 8, 'Assignment evaluated: LMS Project', 'Marks: 10/10.00 — Great Job Mula Saib 😂', 'assignment', '', 1, '2026-12-22 05:24:10', '2026-12-22 00:23:22'),
(38, 7, 'Assignment evaluated: LMS Project', 'Marks: 9/10.00 — 9 sae d kna 10 km ? 😂', 'assignment', '', 1, '2026-12-22 05:47:33', '2026-12-22 00:47:01');

-- --------------------------------------------------------

--
-- Table structure for table `notification_preferences`
--

CREATE TABLE `notification_preferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `notification_type` varchar(40) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_preferences`
--

INSERT INTO `notification_preferences` (`id`, `user_id`, `notification_type`, `enabled`) VALUES
(1, 8, 'assignment', 1),
(2, 8, 'material', 1),
(3, 8, 'announcement', 1),
(4, 8, 'result', 1),
(5, 8, 'general', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `token` varchar(128) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 'hamy@suit.com', '77770881f709e7c4f3491784280a547c53ac6d58feafd3cd694966b9ec4bc96d', '2026-12-12 09:57:16', NULL, '2026-12-12 03:57:16');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Manage Users', 'users.manage', NULL),
(2, 'Manage Departments', 'departments.manage', NULL),
(3, 'Manage Courses', 'courses.manage', NULL),
(4, 'Manage Semesters', 'semesters.manage', NULL),
(5, 'Manage Assignments', 'assignments.manage', NULL),
(6, 'Evaluate Assignments', 'assignments.evaluate', NULL),
(7, 'Manage Attendance', 'attendance.manage', NULL),
(8, 'Manage Examinations', 'examinations.manage', NULL),
(9, 'Publish Results', 'results.publish', NULL),
(10, 'Manage Announcements', 'announcements.manage', NULL),
(11, 'View Reports', 'reports.view', NULL),
(12, 'Manage Settings', 'settings.manage', NULL),
(13, 'Submit Assignments', 'assignments.submit', NULL),
(14, 'View Own Records', 'records.view', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `code` varchar(30) NOT NULL,
  `degree_level` varchar(40) DEFAULT 'Undergraduate',
  `duration_semesters` tinyint(3) UNSIGNED DEFAULT 8,
  `total_credit_hours` smallint(5) UNSIGNED DEFAULT 136,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `department_id`, `name`, `code`, `degree_level`, `duration_semesters`, `total_credit_hours`, `created_at`) VALUES
(1, 1, 'BS Software Engineering', 'BS-CS', 'Undergraduate', 8, 136, '2026-12-12 03:23:11'),
(2, 1, 'BS Computer Science', 'BS-SE', 'Undergraduate', 8, 136, '2026-12-12 03:23:11'),
(3, 1, 'BS Artificial Intelligence', 'BS-AI', 'Undergraduate', 8, 136, '2026-12-12 03:23:11'),
(4, 3, 'BSc Electrical Engineering', 'BS-EE', 'Undergraduate', 8, 136, '2026-12-12 03:23:11'),
(5, 4, 'BBA (Hons)', 'BBA', 'Undergraduate', 8, 138, '2026-12-12 03:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'Full access to every module and setting', '2026-12-12 03:23:11'),
(2, 'Teacher', 'teacher', 'Manage assigned courses, assignments, attendance and results', '2026-12-12 03:23:11'),
(3, 'Student', 'student', 'Access own courses, materials, assignments, attendance and results', '2026-12-12 03:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(2, 5),
(2, 6),
(2, 7),
(2, 9),
(2, 10),
(2, 14),
(3, 13),
(3, 14);

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` int(10) UNSIGNED NOT NULL,
  `academic_session_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(40) NOT NULL,
  `semester_number` tinyint(3) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `academic_session_id`, `name`, `semester_number`, `start_date`, `end_date`, `is_active`) VALUES
(1, 1, 'Fall 2023', 1, '2023-09-01', '2024-01-31', 0),
(2, 1, 'Spring 2024', 2, '2024-02-01', '2024-06-30', 0),
(3, 2, 'Fall 2025', 3, '2025-09-01', '2026-01-31', 0),
(4, 2, 'Spring 2026', 4, '2026-02-01', '2026-06-30', 0),
(5, 2, 'Fall 2026', 5, '2024-02-12', '2028-02-12', 1);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `student_no` varchar(30) NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `program_id` int(10) UNSIGNED DEFAULT NULL,
  `semester_id` int(10) UNSIGNED DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `status` enum('active','inactive','graduated','suspended') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_no`, `department_id`, `program_id`, `semester_id`, `admission_date`, `status`, `created_at`, `updated_at`) VALUES
(2, 5, 'SUIT-0001-01', 1, 3, 4, '2026-12-13', 'active', '2026-12-13 01:40:05', '2026-12-13 01:40:05'),
(3, 6, 'SE-001', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(4, 7, 'SE-002', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(5, 8, 'CS-001', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(6, 9, 'SE-003', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(7, 10, 'SE-004', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(8, 11, 'SE-005', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(9, 12, 'SE-006', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(10, 13, 'CS-004', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(11, 14, 'SE-007', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(12, 15, 'CS-005', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(13, 16, 'CS-006', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(14, 17, 'SE-008', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(15, 18, 'SE-009', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(16, 19, 'SE-010', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(17, 20, 'SE-011', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(18, 21, 'SE-012', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(19, 22, 'CS-007', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(20, 23, 'CS-008', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(21, 24, 'CS-009', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(22, 25, 'CS-010', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(23, 26, 'CS-011', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(24, 27, 'SE-013', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(25, 28, 'SE-014', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(26, 29, 'CS-012', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(27, 30, 'CS-013', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(28, 31, 'CS-002', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(29, 32, 'CS-003', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(30, 33, 'CS-014', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(31, 34, 'CS-015', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(32, 35, 'SE-015', 1, 1, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(33, 36, 'CS-016', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(34, 37, 'CS-017', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(35, 38, 'CS-018', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(36, 39, 'CS-019', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48'),
(37, 40, 'CS-020', 1, 2, 5, NULL, 'active', '2026-12-18 01:40:00', '2026-12-19 00:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `category` varchar(60) DEFAULT 'general',
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `status` enum('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_replies`
--

CREATE TABLE `support_ticket_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`) VALUES
(1, 'app_name', 'SUIT LMS', 'Application display name'),
(2, 'university_name', 'Sarhad University of Science & Information Technology', 'University full name'),
(3, 'university_campus', 'Mardan Campus', 'Campus label'),
(4, 'tagline', 'Learn. Connect. Achieve.', 'Application tagline'),
(5, 'academic_year', '2024-2028', 'Current academic session'),
(6, 'max_upload_mb', '10', 'Maximum upload size in megabytes'),
(7, 'allow_registration', '0', 'Whether public self-registration is enabled');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_no` varchar(30) NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `designation` varchar(80) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `employee_no`, `department_id`, `designation`, `qualification`, `joining_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'SUIT-EMP-0001', 1, 'Assistant Professor', 'PhD Computer Science', '2018-09-01', 'active', '2026-12-12 03:23:11', '2026-12-12 03:23:11'),
(2, 69, 'SUIT-EMP-0002', 1, 'Lecturer', NULL, '2026-12-18', 'active', '2026-12-18 02:01:26', '2026-12-18 02:01:26'),
(3, 70, 'SUIT-EMP-0003', 1, 'Lecturer', NULL, '2026-12-18', 'active', '2026-12-18 02:01:26', '2026-12-18 02:01:26'),
(4, 71, 'SUIT-EMP-0004', 1, 'Lecturer', NULL, '2026-12-18', 'active', '2026-12-18 02:01:26', '2026-12-18 02:01:26'),
(5, 72, 'SUIT-EMP-0005', 1, 'Lecturer', NULL, '2026-12-18', 'active', '2026-12-18 02:01:26', '2026-12-18 02:01:26');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_courses`
--

CREATE TABLE `teacher_courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `semester_id` int(10) UNSIGNED DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 1,
  `assigned_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_courses`
--

INSERT INTO `teacher_courses` (`id`, `teacher_id`, `course_id`, `semester_id`, `is_primary`, `assigned_at`) VALUES
(11, 2, 5, 5, 1, '2026-12-19 00:53:36'),
(12, 3, 7, 5, 1, '2026-12-19 00:54:02'),
(13, 4, 6, 5, 1, '2026-12-19 00:54:18'),
(14, 5, 9, 5, 1, '2026-12-19 00:54:29'),
(15, 1, 8, 5, 1, '2026-12-19 00:54:54');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `classroom_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `semester_id` int(10) UNSIGNED DEFAULT NULL,
  `day_of_week` tinyint(3) UNSIGNED NOT NULL COMMENT '1=Monday ... 7=Sunday',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`id`, `course_id`, `classroom_id`, `teacher_id`, `semester_id`, `day_of_week`, `start_time`, `end_time`) VALUES
(1, 1, 2, 1, 3, 1, '09:00:00', '10:30:00'),
(2, 1, 2, 1, 3, 3, '09:00:00', '10:30:00'),
(3, 2, 3, 1, 3, 2, '11:00:00', '12:30:00'),
(4, 2, 3, 1, 3, 4, '11:00:00', '12:30:00'),
(20, 5, 1, 2, 5, 1, '09:00:00', '10:00:00'),
(21, 6, 2, 4, 5, 1, '10:15:00', '11:15:00'),
(22, 7, 4, 3, 5, 1, '11:30:00', '12:30:00'),
(23, 8, 1, 1, 5, 2, '09:00:00', '12:30:00'),
(24, 7, 4, 3, 5, 2, '13:00:00', '14:00:00'),
(25, 9, 4, 5, 5, 3, '09:00:00', '10:00:00'),
(26, 5, 1, 2, 5, 3, '10:15:00', '11:15:00'),
(27, 7, 4, 3, 5, 3, '11:30:00', '12:30:00'),
(28, 9, 4, 5, 5, 4, '09:00:00', '10:00:00'),
(29, 6, 1, 4, 5, 4, '10:15:00', '11:15:00'),
(30, 5, 2, 2, 5, 4, '11:30:00', '12:30:00'),
(31, 9, 4, 5, 5, 5, '09:00:00', '10:00:00'),
(32, 6, 1, 4, 5, 5, '10:00:00', '11:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `avatar`, `status`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'System Administrator', 'admin@suit.edu.pk', '$2y$10$IC0rRTeDTsbm9Iuq6RrfC.f8JH4YnJCNHDoc2ZfKa9r3OsZSUYkBu', '091-5230931', NULL, 'active', '2026-12-22 05:44:31', '2026-12-12 03:23:11', '2026-12-22 00:44:31'),
(2, 2, 'Dr. Umar', 'dr.umar@suit.edu.pk', '$2y$10$a/8vhbAhu/OY1ZEMFPT1behkMOk9.KVyB2Zlnf8eV0xiWhp2y85iK', '0300-0000001', NULL, 'active', '2026-12-22 05:48:00', '2026-12-12 03:23:11', '2026-12-22 00:48:00'),
(4, 1, 'Hammad', 'hamy@suit.com', '$2y$10$IC0rRTeDTsbm9Iuq6RrfC.f8JH4YnJCNHDoc2ZfKa9r3OsZSUYkBu', NULL, NULL, 'active', NULL, '2026-12-12 03:29:23', '2026-12-12 03:29:23'),
(5, 3, 'hmy', 'hmy@gmail.com', '$2y$12$8yOmbpyDWe4wLi.5wM/OiuV1rtydS.Amxpt29q54sRXOd3HOnct5y', '03165852636', NULL, 'inactive', '2026-12-13 06:40:48', '2026-12-13 01:40:05', '2026-12-18 01:44:36'),
(6, 3, 'Hammad', 'hammad001@suit.edu.pk', '$2y$12$klbofHKIAoy92yX1hXR6..lNv81Z4dNbMXyagwYT8Oxum7/gQuntu', '', NULL, 'active', '2026-12-21 12:09:06', '2026-12-18 01:40:00', '2026-12-21 07:09:06'),
(7, 3, 'Jasim', 'jasim002@suit.edu.pk', '$2y$12$VL6jrveXVBXH0dZ.m7WU4.VoyNSjm6qAvm4kORrb4qxqMy59K8iPm', '', NULL, 'active', '2026-12-22 05:47:24', '2026-12-18 01:40:00', '2026-12-22 00:47:24'),
(8, 3, 'Fazli Wahab', 'fazli_wahab003@suit.edu.pk', '$2y$12$568ynljamOmkXEs7Q7U6u.XGkkSMeqPmuUF4jpP5nvCYPqsZ5.0Lm', '', NULL, 'active', '2026-12-22 05:23:41', '2026-12-18 01:40:00', '2026-12-22 00:23:41'),
(9, 3, 'Sardar', 'sardar004@suit.edu.pk', '$2y$12$NvifjrTtm9P11h8GBxnXXOVNKMQSsbUdSriQT1a46U1XcNw9hi7Y.', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-18 23:59:55'),
(10, 3, 'Mohsin', 'mohsin005@suit.edu.pk', '$2y$12$cFt06XWIZvFKAJ2JKSFAFeXE3Lv/vl0oiJxHDfaBUxogYQFc2vxsm', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:00:10'),
(11, 3, 'M. Umar', 'm_umar006@suit.edu.pk', '$2y$12$ANHAIa6t7SSGOmqxBp9UFuvGJ4K13TA5ZbpPNmNezLqVK43Hrthe6', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:00:24'),
(12, 3, 'M. Usman', 'm_usman007@suit.edu.pk', '$2y$12$LgMEnisqNo0SrckeZRQwo.VjZ8cTqNH8vzdP3mDvgsyGOWLsV.JUO', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:00:38'),
(13, 3, 'Mumtaz', 'mumtaz008@suit.edu.pk', '$2y$12$Bv4Tjj.N6GOqD3Kny7jcwOSjA/b22JbrPkjwOD6KjYpdMlFZLYweC', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:00:59'),
(14, 3, 'Awais Ali', 'awais_ali009@suit.edu.pk', '$2y$12$dh1uQHA86x1nFO3xNk3FYet4s4XbPSxpu/CWDHrwH329BxBKgH9EC', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:01:19'),
(15, 3, 'Amail', 'amail010@suit.edu.pk', '$2y$12$w64cCcDo3RQeB25uHEkabOVCLsK1aR0K4dBHyDsHj1pIYohUx1FmG', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:01:42'),
(16, 3, 'Abdullah', 'abdullah011@suit.edu.pk', '$2y$12$8cYZj4ps9Y9pAMZ0o0xPeeWt5WA6WxsUd5ofq9msAwk4/KxDXsKo.', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:02:11'),
(17, 3, 'Afaq Ali', 'afaq_ali012@suit.edu.pk', '$2y$12$B013h1ELrMx/ewVFY8oKRujEiXXgjSZNkzz1Jm.vfh1blKYB519Ai', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:02:27'),
(18, 3, 'Hamayun', 'hamayun013@suit.edu.pk', '$2y$12$9B3trN9aqv6zSRdt5FnJsOgpkgNlbvsPsyVV4kKjrviJZaaNLxAeW', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:02:41'),
(19, 3, 'Huzaifa', 'huzaifa014@suit.edu.pk', '$2y$12$q9EoZ92S9SICZ6A9xRZs5OGksF4WVIPoykmM/gboDEih8jieLnnjy', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:20:19'),
(20, 3, 'Umar Farooq', 'umar_farooq015@suit.edu.pk', '$2y$12$.EN7eItSjP2xW9o36OTF6.sujVWI5zisaPzUZ42euclqzoAavfLFC', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:20:34'),
(21, 3, 'M. Adil', 'm_adil016@suit.edu.pk', '$2y$12$nt1oUEpA1w59n3F7bYFN5e/U0zRMz3C7Ez2tYS28dFZYTuBnCULzm', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:20:48'),
(22, 3, 'Zakariya', 'zakariya017@suit.edu.pk', '$2y$12$SZFw96mHSk4IQg3hF2g18e93LDu0HedT8RADCK4epuKtNg.tKoBM.', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:21:15'),
(23, 3, 'Shaheer', 'shaheer018@suit.edu.pk', '$2y$12$YsYuslLBVSIp1tOaOL0.dej6O4WBOvfuKcqty7khpxtJs4DZPLK5W', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:21:46'),
(24, 3, 'Hamid', 'hamid019@suit.edu.pk', '$2y$12$GYH4YJM5SnOnkF6mO97DmuVBpV2pQNpAoANUVfNF0K5BWENj2wNAu', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:22:43'),
(25, 3, 'Bilal', 'bilal020@suit.edu.pk', '$2y$12$DWGAnk9orFQOBYJTGkdZ7uR5B7xXPsuo9n5a34mhMIa2LYsJajibK', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:23:16'),
(26, 3, 'Sohaib', 'sohaib021@suit.edu.pk', '$2y$12$DrjEj5KNDIo9QX5yKutdIu65DkBNNStk6IV97lsYxbIFmNjFACnOa', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:23:39'),
(27, 3, 'Zubair', 'zubair022@suit.edu.pk', '$2y$12$GPh.Mmu1cXLygLGKkiesqekrNWdnAvH9s3m/9EMbuaYbWTw6/XpsS', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:24:00'),
(28, 3, 'Faizan', 'faizan023@suit.edu.pk', '$2y$12$rOriC1qBrODv9UiHK8KUz.HFIia61oludzLLDXkqHox8it4QHfjK.', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:24:14'),
(29, 3, 'Habib', 'habib024@suit.edu.pk', '$2y$12$K.y/T2XHJhuf22DeE5nbGuWBrJRDJZ7aRJ.QVctbUJH7NFptr45QS', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:24:41'),
(30, 3, 'Shawal', 'shawal025@suit.edu.pk', '$2y$12$ScsnbRkDMlZ4HGvWIOeVaeNQSjKXXZFWflwtURJBOJQw0IhfaCW.u', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:25:23'),
(31, 3, 'Afaq Ahmad', 'afaq_ahmad026@suit.edu.pk', '$2y$12$j5oDpuSe8oiQ8/zfrRBiluEn4AJazgk..UTTgyU2BZMkD5C7eQEIa', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:25:39'),
(32, 3, 'Saeed', 'saeed027@suit.edu.pk', '$2y$12$qJDiAptm3dmYErYQ/8rp5Ob6yME31/F4nNOHH1.0eb9pCALTD3Q3C', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:25:54'),
(33, 3, 'Tanveer', 'tanveer028@suit.edu.pk', '$2y$12$WuWx4TOzT0oNXYA5oppC6Os.ook6chwmk9OHV5RoUwPtbW8occgFC', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:26:13'),
(34, 3, 'Abdul Muhaimin', 'abdul_muhaimin029@suit.edu.pk', '$2y$12$JeLAKO5l.JhIMuRUxfl..OtMDWf.gfk9b2/Oe82324nSqN14EuTOW', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:26:35'),
(35, 3, 'Shah Faisal', 'shah_faisal030@suit.edu.pk', '$2y$12$zFEweHaqonv2Z/stVygPAOQz2xoyh7mxCSEt/yyInRz6JH0gw4Tla', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:26:52'),
(36, 3, 'Raweeda', 'raweeda031@suit.edu.pk', '$2y$12$hl13.sLAb4plDqPBKmELVuB1ecrH0WfODBLkrp74q9OSZ4gmdiZi.', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:46:58'),
(37, 3, 'Tabassum', 'tabassum032@suit.edu.pk', '$2y$12$ySJjXUkUOUnX1jce2R3mtO.scVTjQLk/BDK8BOnox8rYaWPqa6IqS', '', NULL, 'active', '2026-12-22 05:16:49', '2026-12-18 01:40:00', '2026-12-22 00:16:49'),
(38, 3, 'Iqra', 'iqra033@suit.edu.pk', '$2y$12$MSrXstbUcT16AFC5K3kQp.638W4B.onjTbqr1ZcLzUbaL/uLT6vpy', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:47:23'),
(39, 3, 'Khansa', 'khansa034@suit.edu.pk', '$2y$12$D9m5keOFyTJNWfOCJWNhMe5EixxIARcYCITR3GwSd/6ab9wzJiqb2', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:47:32'),
(40, 3, 'Asma', 'asma035@suit.edu.pk', '$2y$12$ihXL2.cne6qFYYGI6i/lc.ualAsk1Ef7lmiBDUb3HqOdoUM.HKMfm', '', NULL, 'active', NULL, '2026-12-18 01:40:00', '2026-12-19 00:47:41'),
(69, 2, 'M. Ismail', 'ismail@suit.edu.pk', '$2y$12$oU56kXyM1FFDYmW9Gp8nke3ZZ/B8ha..c9TCj2Daj6ma/eL/ga.22', NULL, NULL, 'active', NULL, '2026-12-18 02:01:26', '2026-12-18 02:01:26'),
(70, 2, 'Mam Kainat', 'kainat@suit.edu.pk', '$2y$12$K08Rp6g13jPsv5BbNcMA7Otr9VH8DarNdEPGEO8Fpl1Y5d5Hs6q86', NULL, NULL, 'active', NULL, '2026-12-18 02:01:26', '2026-12-18 02:01:26'),
(71, 2, 'Mam Arifa', 'arifa@suit.edu.pk', '$2y$12$s3FgAqLJsQ4i7FfXXulolu7K9yEFQnLFqVwKRvLlLdlc5of0azLo.', NULL, NULL, 'active', NULL, '2026-12-18 02:01:26', '2026-12-18 02:01:26'),
(72, 2, 'Tufail Sir', 'tufail@suit.edu.pk', '$2y$12$TLEi/EOJITgHWzPny/SApesyCSXWohbNq5t95yx3VF7wTyE99gJny', NULL, NULL, 'active', NULL, '2026-12-18 02:01:26', '2026-12-18 02:01:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_calendar`
--
ALTER TABLE `academic_calendar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sessions_name` (`name`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logs_user` (`user_id`),
  ADD KEY `idx_logs_action` (`action`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ann_target` (`target_role`),
  ADD KEY `fk_ann_user` (`user_id`),
  ADD KEY `fk_ann_dept` (`department_id`),
  ADD KEY `fk_ann_course` (`course_id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_assignments_course` (`course_id`),
  ADD KEY `fk_assign_teacher` (`teacher_id`);

--
-- Indexes for table `assignment_feedback`
--
ALTER TABLE `assignment_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fb_submission` (`submission_id`),
  ADD KEY `fk_fb_teacher` (`teacher_id`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_submission` (`assignment_id`,`student_id`),
  ADD KEY `idx_sub_student` (`student_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_att` (`session_id`,`student_id`),
  ADD KEY `idx_att_student` (`student_id`);

--
-- Indexes for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_asess_course` (`course_id`,`session_date`),
  ADD KEY `fk_asess_teacher` (`teacher_id`);

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_classrooms_code` (`code`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_courses_code` (`code`),
  ADD KEY `idx_courses_dept` (`department_id`),
  ADD KEY `idx_courses_semester` (`semester_id`);

--
-- Indexes for table `course_announcements`
--
ALTER TABLE `course_announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ca_course` (`course_id`),
  ADD KEY `fk_ca_teacher` (`teacher_id`);

--
-- Indexes for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_enroll` (`course_id`,`student_id`,`semester_id`),
  ADD KEY `idx_enroll_student` (`student_id`),
  ADD KEY `fk_enroll_semester` (`semester_id`);

--
-- Indexes for table `course_materials`
--
ALTER TABLE `course_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_materials_course` (`course_id`),
  ADD KEY `fk_materials_teacher` (`teacher_id`),
  ADD KEY `fk_materials_user` (`uploaded_by`);

--
-- Indexes for table `database_backups`
--
ALTER TABLE `database_backups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_backup_user` (`user_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_departments_code` (`code`),
  ADD KEY `idx_departments_faculty` (`faculty_id`),
  ADD KEY `fk_departments_head` (`head_teacher_id`);

--
-- Indexes for table `examinations`
--
ALTER TABLE `examinations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_exam_semester` (`semester_id`);

--
-- Indexes for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_examres` (`examination_id`,`course_id`,`student_id`),
  ADD KEY `idx_examres_student` (`student_id`),
  ADD KEY `fk_er_course` (`course_id`);

--
-- Indexes for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_es_exam` (`examination_id`),
  ADD KEY `fk_es_course` (`course_id`);

--
-- Indexes for table `faculties`
--
ALTER TABLE `faculties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_faculties_code` (`code`),
  ADD KEY `fk_faculties_dean` (`dean_user_id`);

--
-- Indexes for table `file_records`
--
ALTER TABLE `file_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_files_user` (`user_id`);

--
-- Indexes for table `grade_scales`
--
ALTER TABLE `grade_scales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_grade` (`grade`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_la_email` (`email`),
  ADD KEY `idx_la_ip` (`ip_address`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notif_user` (`user_id`,`is_read`);

--
-- Indexes for table `notification_preferences`
--
ALTER TABLE `notification_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_np` (`user_id`,`notification_type`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pr_email` (`email`),
  ADD KEY `idx_pr_token` (`token`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_permissions_slug` (`slug`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_programs_code` (`code`),
  ADD KEY `idx_programs_dept` (`department_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_roles_slug` (`slug`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_permission` (`permission_id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_semesters_session` (`academic_session_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_students_no` (`student_no`),
  ADD KEY `idx_students_dept` (`department_id`),
  ADD KEY `idx_students_semester` (`semester_id`),
  ADD KEY `fk_students_user` (`user_id`),
  ADD KEY `fk_students_program` (`program_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ticket_user` (`user_id`);

--
-- Indexes for table `support_ticket_replies`
--
ALTER TABLE `support_ticket_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_str_ticket` (`ticket_id`),
  ADD KEY `fk_str_user` (`user_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_settings_key` (`setting_key`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_teachers_empno` (`employee_no`),
  ADD KEY `idx_teachers_dept` (`department_id`),
  ADD KEY `fk_teachers_user` (`user_id`);

--
-- Indexes for table `teacher_courses`
--
ALTER TABLE `teacher_courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tc` (`teacher_id`,`course_id`,`semester_id`),
  ADD KEY `fk_tc_course` (`course_id`),
  ADD KEY `fk_tc_semester` (`semester_id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tt_course` (`course_id`),
  ADD KEY `fk_tt_room` (`classroom_id`),
  ADD KEY `fk_tt_teacher` (`teacher_id`),
  ADD KEY `fk_tt_semester` (`semester_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role_id`),
  ADD KEY `idx_users_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_calendar`
--
ALTER TABLE `academic_calendar`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assignment_feedback`
--
ALTER TABLE `assignment_feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `course_announcements`
--
ALTER TABLE `course_announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `course_materials`
--
ALTER TABLE `course_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `database_backups`
--
ALTER TABLE `database_backups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `examinations`
--
ALTER TABLE `examinations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_results`
--
ALTER TABLE `exam_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faculties`
--
ALTER TABLE `faculties`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `file_records`
--
ALTER TABLE `file_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `grade_scales`
--
ALTER TABLE `grade_scales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `notification_preferences`
--
ALTER TABLE `notification_preferences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_ticket_replies`
--
ALTER TABLE `support_ticket_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teacher_courses`
--
ALTER TABLE `teacher_courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `fk_ann_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ann_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ann_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `fk_assign_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assign_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assignment_feedback`
--
ALTER TABLE `assignment_feedback`
  ADD CONSTRAINT `fk_fb_submission` FOREIGN KEY (`submission_id`) REFERENCES `assignment_submissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fb_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `fk_sub_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sub_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_att_session` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_att_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `fk_asess_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_asess_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_courses_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course_announcements`
--
ALTER TABLE `course_announcements`
  ADD CONSTRAINT `fk_ca_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ca_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD CONSTRAINT `fk_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enroll_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_enroll_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_materials`
--
ALTER TABLE `course_materials`
  ADD CONSTRAINT `fk_materials_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_materials_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_materials_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `database_backups`
--
ALTER TABLE `database_backups`
  ADD CONSTRAINT `fk_backup_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `fk_departments_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_departments_head` FOREIGN KEY (`head_teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `examinations`
--
ALTER TABLE `examinations`
  ADD CONSTRAINT `fk_exam_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD CONSTRAINT `fk_er_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_er_exam` FOREIGN KEY (`examination_id`) REFERENCES `examinations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_er_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD CONSTRAINT `fk_es_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_es_exam` FOREIGN KEY (`examination_id`) REFERENCES `examinations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faculties`
--
ALTER TABLE `faculties`
  ADD CONSTRAINT `fk_faculties_dean` FOREIGN KEY (`dean_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `file_records`
--
ALTER TABLE `file_records`
  ADD CONSTRAINT `fk_files_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_preferences`
--
ALTER TABLE `notification_preferences`
  ADD CONSTRAINT `fk_np_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `fk_programs_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `semesters`
--
ALTER TABLE `semesters`
  ADD CONSTRAINT `fk_semesters_session` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_students_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_students_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `fk_ticket_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_ticket_replies`
--
ALTER TABLE `support_ticket_replies`
  ADD CONSTRAINT `fk_str_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_str_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `fk_teachers_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_teachers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_courses`
--
ALTER TABLE `teacher_courses`
  ADD CONSTRAINT `fk_tc_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tc_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tc_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `timetable`
--
ALTER TABLE `timetable`
  ADD CONSTRAINT `fk_tt_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tt_room` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tt_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tt_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
