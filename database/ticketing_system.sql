-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 14, 2026 at 02:13 PM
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
-- Database: `ticketing_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `old_value` varchar(255) DEFAULT NULL,
  `new_value` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `ticket_id`, `user_id`, `ip_address`, `action`, `description`, `old_value`, `new_value`, `created_at`) VALUES
(1, NULL, 1, '127.0.0.1', 'ticket_created', 'Seed ticket created for initial dashboard data', NULL, 'TKT-20260720-0001', '2026-07-20 03:50:19'),
(2, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 03:56:11'),
(3, NULL, 1, '::1', 'merge_tickets', 'Linked 1 ticket(s) with parent ticket ID: 2', NULL, NULL, '2026-07-20 05:27:29'),
(4, NULL, 1, '::1', 'ticket_closed', 'Ticket #TKT-20260720-0307 (easy) closed by agent/admin', 'open', 'closed', '2026-07-20 05:28:17'),
(5, NULL, 1, '::1', 'ticket_closed', 'Merged ticket #TKT-20260720-0001 closed automatically with parent ticket', 'open', 'closed', '2026-07-20 05:28:17'),
(6, NULL, NULL, 'Unknown', 'email_ticket_created', 'Ticket created from inbound email (ama.mensah@gmail.com)', NULL, 'TKT-20260720-5878', '2026-07-20 06:03:41'),
(7, NULL, NULL, 'Unknown', 'email_ticket_created', 'Ticket created from inbound email (ama.mensah@gmail.com)', NULL, 'TKT-20260720-3315', '2026-07-20 06:03:41'),
(8, NULL, 1, '::1', 'session_timeout', 'User session expired due to 50 minutes of inactivity', 'Last activity: 2026-07-20 11:19:20', 'Logged out at: 2026-07-20 12:09:18', '2026-07-20 12:09:18'),
(9, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 12:09:21'),
(10, NULL, 1, '::1', 'session_timeout', 'User session expired due to 148 minutes of inactivity', 'Last activity: 2026-07-20 12:09:27', 'Logged out at: 2026-07-20 14:36:58', '2026-07-20 14:36:58'),
(11, NULL, 1, '197.251.240.33', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 14:53:23'),
(12, NULL, NULL, '197.251.240.33', 'email_ticket_created', 'Ticket created from inbound email (student.test@gmail.com)', NULL, 'TKT-20260720-3332', '2026-07-20 15:06:19'),
(13, NULL, NULL, '35.212.57.51', 'email_ticket_created', 'Ticket created from inbound email (unknown)', NULL, 'TKT-20260720-8271', '2026-07-20 15:11:11'),
(14, NULL, 1, '102.176.75.93', 'session_timeout', 'User session expired due to 261 minutes of inactivity', 'Last activity: 2026-07-20 15:38:33', 'Logged out at: 2026-07-20 19:59:23', '2026-07-20 19:59:23'),
(15, NULL, 1, '102.176.75.93', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 20:00:14'),
(16, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #5 (Cannot access student portal) deleted by admin', '{\"id\":\"5\",\"number\":\"TKT-20260720-3332\",\"title\":\"Cannot access student portal\"}', NULL, '2026-07-20 20:00:39'),
(17, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #3 (Portal password reset needed) deleted by admin', '{\"id\":\"3\",\"number\":\"TKT-20260720-5878\",\"title\":\"Portal password reset needed\"}', NULL, '2026-07-20 20:00:39'),
(18, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #4 (Cannot print on campus) deleted by admin', '{\"id\":\"4\",\"number\":\"TKT-20260720-3315\",\"title\":\"Cannot print on campus\"}', NULL, '2026-07-20 20:00:39'),
(19, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #2 (easy) deleted by admin', '{\"id\":\"2\",\"number\":\"TKT-20260720-0307\",\"title\":\"easy\"}', NULL, '2026-07-20 20:00:39'),
(20, NULL, NULL, '102.176.75.93', 'email_ticket_created', 'Ticket created from inbound email (student.test@gmail.com)', NULL, 'TKT-20260720-5438', '2026-07-20 20:07:39'),
(21, NULL, NULL, '35.212.50.152', 'email_ticket_created', 'Ticket created from inbound email (bob@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org)', NULL, 'TKT-20260720-6103', '2026-07-20 20:33:33'),
(22, NULL, 1, '197.251.240.245', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 11:29:41'),
(23, NULL, NULL, '35.212.235.4', 'email_ticket_created', 'Ticket created from inbound email (bob@tick.ced.com)', NULL, 'TKT-20260721-4356', '2026-07-21 11:34:27'),
(24, NULL, 1, '197.251.240.245', 'session_timeout', 'User session expired due to 17 minutes of inactivity', 'Last activity: 2026-07-21 12:15:34', 'Logged out at: 2026-07-21 12:33:01', '2026-07-21 12:33:01'),
(25, NULL, 1, '197.251.240.245', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 12:33:06'),
(26, NULL, 1, '132.145.25.111', 'session_timeout', 'User session expired due to 98 minutes of inactivity', 'Last activity: 2026-07-21 12:53:16', 'Logged out at: 2026-07-21 14:31:33', '2026-07-21 14:31:33'),
(27, NULL, 1, '132.145.25.111', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 14:31:37'),
(28, NULL, 1, '197.251.240.245', 'session_timeout', 'User session expired due to 112 minutes of inactivity', 'Last activity: 2026-07-21 14:34:46', 'Logged out at: 2026-07-21 16:26:42', '2026-07-21 16:26:42'),
(29, NULL, 1, '197.251.240.245', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 16:26:45'),
(30, NULL, 1, '197.251.240.245', 'session_timeout', 'User session expired due to 18 minutes of inactivity', 'Last activity: 2026-07-21 16:35:35', 'Logged out at: 2026-07-21 16:53:51', '2026-07-21 16:53:51'),
(31, NULL, 1, '197.251.240.245', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 16:53:56'),
(32, NULL, 1, '197.251.240.245', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-07-21 16:55:05'),
(33, NULL, 1, '197.251.240.245', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 16:57:01'),
(34, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 22:19:42'),
(35, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 22:21:09'),
(36, NULL, 1, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-10 22:22:14'),
(37, NULL, 1, '::1', 'login_failed', 'Failed login attempt for email: admin@helpdesk.local', NULL, 'IP: ::1', '2026-09-10 22:22:24'),
(38, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 22:22:29'),
(39, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 22:32:27'),
(40, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 22:33:31'),
(41, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 22:35:04'),
(42, NULL, 1, '::1', 'ticket_closed', 'Ticket #TKT-20260721-4356 (Sample POST request) closed by agent/admin', 'in_progress', 'closed', '2026-09-10 22:37:05'),
(43, NULL, 1, '::1', 'session_timeout', 'User session expired due to 18 minutes of inactivity', 'Last activity: 2026-09-10 22:44:15', 'Logged out at: 2026-09-10 23:02:06', '2026-09-10 23:02:06'),
(44, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-10 23:09:24'),
(45, NULL, 1, '::1', 'session_timeout', 'User session expired due to 606 minutes of inactivity', 'Last activity: 2026-09-10 23:10:36', 'Logged out at: 2026-09-11 09:16:06', '2026-09-11 09:16:06'),
(46, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-11 09:16:09'),
(47, NULL, 1, '::1', 'session_timeout', 'User session expired due to 17 minutes of inactivity', 'Last activity: 2026-09-11 09:18:16', 'Logged out at: 2026-09-11 09:35:20', '2026-09-11 09:35:20'),
(48, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-11 09:35:23'),
(49, NULL, 1, '::1', 'session_timeout', 'User session expired due to 81 minutes of inactivity', 'Last activity: 2026-09-11 10:02:48', 'Logged out at: 2026-09-11 11:23:43', '2026-09-11 11:23:43'),
(50, NULL, NULL, '::1', 'login_success', 'User john@example.com logged in successfully', NULL, 'IP: ::1', '2026-09-11 11:47:59'),
(51, NULL, 11, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-11 11:55:59'),
(52, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-11 11:56:13'),
(53, NULL, 11, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-11 11:57:06'),
(54, NULL, 11, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-11 12:05:48'),
(55, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-11 12:05:52'),
(56, NULL, 11, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-11 12:07:08'),
(57, NULL, 11, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-11 12:08:46'),
(58, NULL, 11, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-11 12:23:32'),
(59, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-12 20:13:35'),
(60, NULL, 11, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-12 20:17:41'),
(61, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-12 20:17:48'),
(62, NULL, 11, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-12 20:18:13'),
(63, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-12 20:18:21'),
(64, NULL, 1, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-12 20:23:04'),
(65, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-12 20:23:09'),
(66, NULL, 11, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-12 20:26:33'),
(67, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-12 20:26:37'),
(68, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-12 20:40:43'),
(69, NULL, 1, '::1', 'session_timeout', 'User session expired due to 933 minutes of inactivity', 'Last activity: 2026-09-12 20:57:45', 'Logged out at: 2026-09-13 12:30:34', '2026-09-13 12:30:34'),
(70, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 14:06:27'),
(71, NULL, 1, '::1', 'create_trending_rule', 'Created trending escalation rule: Account Access', NULL, NULL, '2026-09-13 14:33:56'),
(72, NULL, 1, '::1', 'create_trending_rule', 'Created trending escalation rule: Invalid login', NULL, NULL, '2026-09-13 14:34:26'),
(74, NULL, 1, '::1', 'ticket_deleted', 'Ticket #25 (Invalid login) deleted by admin', '{\"id\":\"25\",\"number\":\"TKT-20260913-51156A9F\",\"title\":\"Invalid login\"}', NULL, '2026-09-13 14:56:44'),
(75, NULL, 1, '::1', 'ticket_deleted', 'Ticket #24 (Invalid login) deleted by admin', '{\"id\":\"24\",\"number\":\"TKT-20260913-A0D20E88\",\"title\":\"Invalid login\"}', NULL, '2026-09-13 14:56:44'),
(76, NULL, 1, '::1', 'ticket_deleted', 'Ticket #23 (Can\'t login) deleted by admin', '{\"id\":\"23\",\"number\":\"TKT-20260913-8D00F616\",\"title\":\"Can\'t login\"}', NULL, '2026-09-13 14:56:44'),
(77, NULL, 1, '::1', 'ticket_deleted', 'Ticket #22 (Can\'t login) deleted by admin', '{\"id\":\"22\",\"number\":\"TKT-20260913-DE69D1B9\",\"title\":\"Can\'t login\"}', NULL, '2026-09-13 14:56:44'),
(78, NULL, 1, '::1', 'ticket_deleted', 'Ticket #21 (Can\'t login) deleted by admin', '{\"id\":\"21\",\"number\":\"TKT-20260913-85DAB832\",\"title\":\"Can\'t login\"}', NULL, '2026-09-13 14:56:44'),
(79, NULL, 1, '::1', 'ticket_deleted', 'Ticket #20 (Can\'t login) deleted by admin', '{\"id\":\"20\",\"number\":\"TKT-20260913-ED2BB02A\",\"title\":\"Can\'t login\"}', NULL, '2026-09-13 14:56:44'),
(80, NULL, 1, '::1', 'ticket_deleted', 'Ticket #19 (Can\'t login) deleted by admin', '{\"id\":\"19\",\"number\":\"TKT-20260913-3C670B8E\",\"title\":\"Can\'t login\"}', NULL, '2026-09-13 14:56:44'),
(81, NULL, 1, '::1', 'ticket_deleted', 'Ticket #18 (erfewrteweterwewt) deleted by admin', '{\"id\":\"18\",\"number\":\"TKT-20260912-0D974BC0\",\"title\":\"erfewrteweterwewt\"}', NULL, '2026-09-13 14:56:44'),
(82, NULL, 1, '::1', 'ticket_deleted', 'Ticket #17 (asdfjjj) deleted by admin', '{\"id\":\"17\",\"number\":\"TKT-20260911-A59D089A\",\"title\":\"asdfjjj\"}', NULL, '2026-09-13 14:56:44'),
(83, NULL, 1, '::1', 'ticket_deleted', 'Ticket #16 (tivkrty ) deleted by admin', '{\"id\":\"16\",\"number\":\"TKT-20260911-951084B4\",\"title\":\"tivkrty \"}', NULL, '2026-09-13 14:56:44'),
(84, NULL, 1, '::1', 'ticket_deleted', 'Ticket #15 (Hioo`) deleted by admin', '{\"id\":\"15\",\"number\":\"TKT-20260911-0199\",\"title\":\"Hioo`\"}', NULL, '2026-09-13 14:56:54'),
(85, NULL, 1, '::1', 'ticket_deleted', 'Ticket #14 (Hi) deleted by admin', '{\"id\":\"14\",\"number\":\"TKT-20260911-6888\",\"title\":\"Hi\"}', NULL, '2026-09-13 14:56:54'),
(86, NULL, 1, '::1', 'ticket_deleted', 'Ticket #13 (jkl;k) deleted by admin', '{\"id\":\"13\",\"number\":\"TKT-20260911-3796\",\"title\":\"jkl;k\"}', NULL, '2026-09-13 14:56:54'),
(87, NULL, 1, '::1', 'ticket_deleted', 'Ticket #12 (kjfdgdfgs) deleted by admin', '{\"id\":\"12\",\"number\":\"TKT-20260911-6129\",\"title\":\"kjfdgdfgs\"}', NULL, '2026-09-13 14:56:54'),
(88, NULL, 1, '::1', 'ticket_deleted', 'Ticket #11 (new issue) deleted by admin', '{\"id\":\"11\",\"number\":\"TKT-20260911-1845\",\"title\":\"new issue\"}', NULL, '2026-09-13 14:56:54'),
(89, NULL, 1, '::1', 'ticket_deleted', 'Ticket #10 (qwertyuio) deleted by admin', '{\"id\":\"10\",\"number\":\"TKT-20260911-3825\",\"title\":\"qwertyuio\"}', NULL, '2026-09-13 14:56:54'),
(90, NULL, 1, '::1', 'ticket_deleted', 'Ticket #9 (Sample POST request) deleted by admin', '{\"id\":\"9\",\"number\":\"TKT-20260721-4356\",\"title\":\"Sample POST request\"}', NULL, '2026-09-13 14:56:54'),
(91, NULL, 1, '::1', 'ticket_deleted', 'Ticket #8 (Sample POST request) deleted by admin', '{\"id\":\"8\",\"number\":\"TKT-20260720-6103\",\"title\":\"Sample POST request\"}', NULL, '2026-09-13 14:56:54'),
(92, NULL, 1, '::1', 'ticket_deleted', 'Ticket #7 (Cannot access student portal) deleted by admin', '{\"id\":\"7\",\"number\":\"TKT-20260720-5438\",\"title\":\"Cannot access student portal\"}', NULL, '2026-09-13 14:56:54'),
(93, NULL, 1, '::1', 'ticket_deleted', 'Ticket #6 ((No subject)) deleted by admin', '{\"id\":\"6\",\"number\":\"TKT-20260720-8271\",\"title\":\"(No subject)\"}', NULL, '2026-09-13 14:56:54'),
(94, NULL, NULL, '::1', 'trending_batch_escalation', 'Trending threshold reached: 6 tickets auto-escalated to high. Reason: Help topic reported 5 times in 24 hours (threshold: 5)', NULL, NULL, '2026-09-13 15:02:30'),
(95, NULL, 1, '::1', 'session_timeout', 'User session expired due to 68 minutes of inactivity', 'Last activity: 2026-09-13 15:05:54', 'Logged out at: 2026-09-13 16:13:35', '2026-09-13 16:13:35'),
(96, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 16:13:38'),
(97, NULL, NULL, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-13 16:29:16'),
(98, NULL, NULL, '::1', 'login_success', 'User mesutozil@knust.edu.gh logged in successfully', NULL, 'IP: ::1', '2026-09-13 16:29:27'),
(99, NULL, NULL, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-13 16:31:44'),
(100, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 16:31:49'),
(101, NULL, 1, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-13 16:32:21'),
(102, NULL, NULL, '::1', 'login_failed', 'Failed login attempt for email: mesutozil@gmail.com', NULL, 'IP: ::1', '2026-09-13 16:32:33'),
(103, NULL, NULL, '::1', 'login_success', 'User mesutozil@knust.edu.gh logged in successfully', NULL, 'IP: ::1', '2026-09-13 16:32:55'),
(104, NULL, 1, '::1', 'session_timeout', 'User session expired due to 32 minutes of inactivity', 'Last activity: 2026-09-13 16:28:37', 'Logged out at: 2026-09-13 17:00:43', '2026-09-13 17:00:43'),
(105, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 17:00:46'),
(106, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 17:06:37'),
(107, NULL, 1, '::1', 'session_timeout', 'User session expired due to 16 minutes of inactivity', 'Last activity: 2026-09-13 17:01:48', 'Logged out at: 2026-09-13 17:17:40', '2026-09-13 17:17:40'),
(108, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 17:17:43'),
(109, 32, 1, '::1', 'ticket_closed', 'Ticket #TKT-20260913-33560446 (Can\'t navigate) closed by agent/admin', 'in_progress', 'closed', '2026-09-13 17:18:29'),
(110, NULL, NULL, '::1', 'session_timeout', 'User session expired due to 230 minutes of inactivity', 'Last activity: 2026-09-13 16:43:29', 'Logged out at: 2026-09-13 20:33:29', '2026-09-13 20:33:29'),
(111, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-13 20:33:36'),
(112, NULL, 1, '::1', 'session_timeout', 'User session expired due to 186 minutes of inactivity', 'Last activity: 2026-09-13 17:27:52', 'Logged out at: 2026-09-13 20:34:05', '2026-09-13 20:34:05'),
(113, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 20:34:13'),
(114, NULL, 1, '::1', 'session_timeout', 'User session expired due to 224 minutes of inactivity', 'Last activity: 2026-09-13 17:24:49', 'Logged out at: 2026-09-13 21:09:00', '2026-09-13 21:09:00'),
(115, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 21:10:09'),
(116, NULL, 1, '::1', 'session_timeout', 'User session expired due to 25 minutes of inactivity', 'Last activity: 2026-09-13 20:54:29', 'Logged out at: 2026-09-13 21:19:19', '2026-09-13 21:19:19'),
(117, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 21:19:22'),
(118, NULL, 1, '::1', 'session_timeout', 'User session expired due to 17 minutes of inactivity', 'Last activity: 2026-09-13 21:54:08', 'Logged out at: 2026-09-13 22:10:55', '2026-09-13 22:10:55'),
(119, NULL, 1, '::1', 'login_failed', 'Failed login attempt for email: admin@helpdesk.local', NULL, 'IP: ::1', '2026-09-13 22:11:26'),
(120, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 22:11:39'),
(121, NULL, 1, '::1', 'session_timeout', 'User session expired due to 44 minutes of inactivity', 'Last activity: 2026-09-13 21:56:34', 'Logged out at: 2026-09-13 22:40:24', '2026-09-13 22:40:24'),
(122, NULL, 1, '::1', 'login_failed', 'Failed login attempt for email: admin@helpdesk.local', NULL, 'IP: ::1', '2026-09-13 22:40:26'),
(123, NULL, 1, '::1', 'login_failed', 'Failed login attempt for email: admin@helpdesk.local', NULL, 'IP: ::1', '2026-09-13 22:40:30'),
(124, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 22:41:31'),
(125, NULL, 21, '::1', 'password_reset', 'Password reset completed via email link', NULL, NULL, '2026-09-13 22:43:22'),
(126, NULL, 21, '::1', 'login_success', 'User noahloka@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-13 22:43:32'),
(127, NULL, 1, '::1', 'session_timeout', 'User session expired due to 32 minutes of inactivity', 'Last activity: 2026-09-13 22:13:25', 'Logged out at: 2026-09-13 22:45:27', '2026-09-13 22:45:27'),
(128, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-13 22:45:54'),
(129, NULL, 21, '::1', 'session_timeout', 'User session expired due to 141 minutes of inactivity', 'Last activity: 2026-09-13 22:43:36', 'Logged out at: 2026-09-14 01:04:51', '2026-09-14 01:04:51'),
(130, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-14 01:05:04'),
(131, NULL, 1, '::1', 'session_timeout', 'User session expired due to 144 minutes of inactivity', 'Last activity: 2026-09-13 22:41:35', 'Logged out at: 2026-09-14 01:06:01', '2026-09-14 01:06:01'),
(132, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 01:06:03'),
(133, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 01:18:50'),
(134, NULL, 1, '::1', 'session_timeout', 'User session expired due to 24 minutes of inactivity', 'Last activity: 2026-09-14 01:06:07', 'Logged out at: 2026-09-14 01:30:15', '2026-09-14 01:30:15'),
(135, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 01:30:18'),
(136, NULL, 1, '::1', 'session_timeout', 'User session expired due to 409 minutes of inactivity', 'Last activity: 2026-09-14 01:30:42', 'Logged out at: 2026-09-14 08:19:36', '2026-09-14 08:19:36'),
(137, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 08:19:39'),
(138, NULL, 11, '::1', 'session_timeout', 'User session expired due to 461 minutes of inactivity', 'Last activity: 2026-09-14 01:05:42', 'Logged out at: 2026-09-14 08:46:22', '2026-09-14 08:46:22'),
(139, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 08:57:24'),
(140, NULL, 1, '::1', 'session_timeout', 'User session expired due to 474 minutes of inactivity', 'Last activity: 2026-09-14 01:29:04', 'Logged out at: 2026-09-14 09:22:47', '2026-09-14 09:22:47'),
(141, NULL, 1, '::1', 'login_failed', 'Failed login attempt for email: admin@helpdesk.local', NULL, 'IP: ::1', '2026-09-14 09:25:28'),
(142, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 09:27:49'),
(143, NULL, 1, '::1', 'session_timeout', 'User session expired due to 25 minutes of inactivity', 'Last activity: 2026-09-14 09:07:37', 'Logged out at: 2026-09-14 09:32:33', '2026-09-14 09:32:33'),
(144, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 09:32:40'),
(145, 32, 1, '::1', 'ticket_reopened', 'Ticket #32 (Can\'t navigate) reopened by admin', '{\"status\":\"closed\"}', '{\"status\":\"reopened\"}', '2026-09-14 09:33:24'),
(146, 32, 1, '::1', 'ticket_reopened', 'Ticket #32 (Can\'t navigate) reopened by admin', '{\"status\":\"closed\"}', '{\"status\":\"reopened\"}', '2026-09-14 09:33:41'),
(147, 32, 1, '::1', 'ticket_reopened', 'Ticket #32 (Can\'t navigate) reopened by admin', '{\"status\":\"closed\"}', '{\"status\":\"reopened\"}', '2026-09-14 09:43:25'),
(148, NULL, 1, '::1', 'session_timeout', 'User session expired due to 24 minutes of inactivity', 'Last activity: 2026-09-14 09:36:53', 'Logged out at: 2026-09-14 10:00:28', '2026-09-14 10:00:28'),
(149, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 10:00:33'),
(150, NULL, 1, '::1', 'session_timeout', 'User session expired due to 17 minutes of inactivity', 'Last activity: 2026-09-14 09:59:47', 'Logged out at: 2026-09-14 10:16:23', '2026-09-14 10:16:23'),
(151, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 10:17:26'),
(152, NULL, 1, '::1', 'session_timeout', 'User session expired due to 21 minutes of inactivity', 'Last activity: 2026-09-14 10:00:57', 'Logged out at: 2026-09-14 10:22:18', '2026-09-14 10:22:18'),
(153, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 10:22:27'),
(154, 32, 1, '::1', 'ticket_closed', 'Ticket #TKT-20260913-33560446 (Can\'t navigate) closed by agent/admin', 'reopened', 'closed', '2026-09-14 10:22:54'),
(155, NULL, 1, '::1', 'session_timeout', 'User session expired due to 24 minutes of inactivity', 'Last activity: 2026-09-14 10:23:06', 'Logged out at: 2026-09-14 10:47:35', '2026-09-14 10:47:35'),
(156, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 10:47:40'),
(157, NULL, 1, '::1', 'session_timeout', 'User session expired due to 37 minutes of inactivity', 'Last activity: 2026-09-14 10:19:16', 'Logged out at: 2026-09-14 10:56:27', '2026-09-14 10:56:27'),
(158, NULL, 1, '::1', 'login_failed', 'Failed login attempt for email: admin@helpdesk.local', NULL, 'IP: ::1', '2026-09-14 10:57:24'),
(159, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:01:51'),
(160, NULL, 1, '::1', 'session_timeout', 'User session expired due to 20 minutes of inactivity', 'Last activity: 2026-09-14 10:47:43', 'Logged out at: 2026-09-14 11:07:48', '2026-09-14 11:07:49'),
(161, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:07:54'),
(162, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:16:06'),
(163, NULL, 1, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-14 11:18:20'),
(164, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:18:23'),
(165, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:23:22'),
(166, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:30:57'),
(167, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:36:53'),
(168, NULL, 1, '::1', 'logout', 'User logged out', NULL, 'IP: ::1', '2026-09-14 11:42:30'),
(169, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:42:36'),
(170, NULL, 1, '::1', 'password_reset_link_sent', 'Password reset link sent to senatorzak@gmail.com', NULL, NULL, '2026-09-14 11:43:06'),
(171, NULL, 11, '::1', 'login_success', 'User senatorzak@gmail.com logged in successfully', NULL, 'IP: ::1', '2026-09-14 11:48:25'),
(172, NULL, 1, '::1', 'session_timeout', 'User session expired due to 18 minutes of inactivity', 'Last activity: 2026-09-14 11:51:14', 'Logged out at: 2026-09-14 12:09:14', '2026-09-14 12:09:14'),
(173, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-09-14 12:09:26');

-- --------------------------------------------------------

--
-- Table structure for table `anonymization_log`
--

CREATE TABLE `anonymization_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `action` varchar(50) NOT NULL,
  `performed_by` int(10) UNSIGNED DEFAULT NULL,
  `original_data` longtext DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `performed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `anonymization_settings`
--

CREATE TABLE `anonymization_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anonymization_settings`
--

INSERT INTO `anonymization_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'auto_anonymize_days', '10', 'Days after closure before anonymization is eligible', 1, '2026-07-20 03:50:19'),
(2, 'anonymized_user_name', 'Anonymous User', 'Replacement name for anonymized users', 1, '2026-07-20 03:50:19'),
(3, 'anonymized_user_email', 'anonymized@system.local', 'Replacement email prefix for anonymized users', 1, '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `reply_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `file_size` int(10) UNSIGNED NOT NULL,
  `mime_type` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `canned_responses`
--

CREATE TABLE `canned_responses` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(150) DEFAULT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `canned_responses`
--

INSERT INTO `canned_responses` (`id`, `title`, `content`, `category`, `department_id`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Greeting', 'Hello, thank you for contacting support. We are looking into your request.', 'General', 1, 1, 1, '2026-07-20 03:50:19', '2026-09-13 20:36:15');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `email`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'General Support', 'General requests and first-line support', 'support@helpdesk.local', 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(2, 'Billing', 'Payments, invoices, and account billing', 'billing@helpdesk.local', 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(3, 'Technical', 'Technical incidents and system issues', 'tech@helpdesk.local', 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(4, 'Feature Request', 'Product ideas and enhancement requests', 'features@helpdesk.local', 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `department_agents`
--

CREATE TABLE `department_agents` (
  `id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `is_manager` tinyint(1) NOT NULL DEFAULT 0,
  `can_assign_tickets` tinyint(1) NOT NULL DEFAULT 1,
  `can_close_tickets` tinyint(1) NOT NULL DEFAULT 0,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_agents`
--

INSERT INTO `department_agents` (`id`, `department_id`, `user_id`, `is_manager`, `can_assign_tickets`, `can_close_tickets`, `assigned_at`) VALUES
(1, 1, 1, 1, 1, 1, '2026-07-20 03:50:19'),
(2, 3, 2, 0, 1, 1, '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `department_help_topics`
--

CREATE TABLE `department_help_topics` (
  `id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `help_topic_id` int(10) UNSIGNED NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_help_topics`
--

INSERT INTO `department_help_topics` (`id`, `department_id`, `help_topic_id`, `is_default`, `assigned_at`) VALUES
(1, 1, 6, 1, '2026-07-20 03:50:19'),
(2, 2, 2, 1, '2026-07-20 03:50:19'),
(3, 3, 3, 1, '2026-07-20 03:50:19'),
(4, 3, 4, 1, '2026-07-20 03:50:19'),
(5, 4, 5, 1, '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `email_settings`
--

CREATE TABLE `email_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `provider_name` varchar(100) NOT NULL,
  `smtp_host` varchar(190) NOT NULL,
  `smtp_port` int(11) NOT NULL,
  `smtp_username` varchar(190) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_encryption` varchar(20) DEFAULT NULL,
  `from_email` varchar(190) NOT NULL,
  `from_name` varchar(190) NOT NULL,
  `reply_to_email` varchar(190) DEFAULT NULL,
  `reply_to_name` varchar(190) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `test_mode` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_settings`
--

INSERT INTO `email_settings` (`id`, `provider_name`, `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_encryption`, `from_email`, `from_name`, `reply_to_email`, `reply_to_name`, `is_active`, `test_mode`, `created_at`, `updated_at`) VALUES
(1, 'MailHog', 'localhost', 1025, '', '', 'none', 'support@helpdesk.local', 'Helpdesk Support', 'support@helpdesk.local', 'Helpdesk Support', 1, 1, '2026-07-20 03:50:19', '2026-09-11 09:40:35');

-- --------------------------------------------------------

--
-- Table structure for table `guest_tickets`
--

CREATE TABLE `guest_tickets` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `fullname` varchar(190) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `ext` varchar(10) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `vodafone` varchar(50) DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guest_tickets`
--

INSERT INTO `guest_tickets` (`id`, `ticket_id`, `email`, `fullname`, `phone`, `ext`, `student_id`, `vodafone`, `category`, `title`, `description`, `priority`, `created_at`) VALUES
(25, 26, 'senatorzak@gmail.com', 'Senator Zak', '', '', '', '', '1', 'Can\'t login', 'Issues logging in to the portal', 'medium', '2026-09-13 14:58:24'),
(26, 27, 'ankaramessi@gmail.com', 'Ankara Messi', '', '', '', '', '1', 'Login issues', 'I can\'t login', 'medium', '2026-09-13 14:59:03'),
(29, 30, 'senatorzak@gmail.com', 'Senator Zak', '1234567890', '', '', '', '1', 'Access denied', 'Can\'t login', 'medium', '2026-09-13 15:01:42'),
(31, 32, 'noahloka@gmail.com', 'Noah Loka', '', '', '', '', '4', 'Can\'t navigate', 'I can\'t seem to scroll', 'medium', '2026-09-13 15:03:55');

-- --------------------------------------------------------

--
-- Table structure for table `help_topics`
--

CREATE TABLE `help_topics` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'low',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sla_id` int(10) UNSIGNED DEFAULT NULL,
  `keywords` longtext DEFAULT NULL,
  `subjects` longtext DEFAULT NULL,
  `subjects_admin` longtext DEFAULT NULL,
  `subjects_guest` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `help_topics`
--

INSERT INTO `help_topics` (`id`, `name`, `description`, `department_id`, `priority`, `is_active`, `sla_id`, `keywords`, `subjects`, `subjects_admin`, `subjects_guest`, `created_at`, `updated_at`) VALUES
(1, 'Account Access', 'Login, password, and account access issues', 1, 'medium', 1, 2, '[\"login\",\"password\",\"account\"]', '[\"Invalid Login\",\"Access denied\"]', '[\"Invalid Login\",\"Access denied\"]', '[\"Invalid Login\",\"Access denied\"]', '2026-07-20 03:50:19', '2026-09-14 01:25:53'),
(2, 'Billing Question', 'Invoices, charges, and payment questions', 2, 'medium', 1, 2, '[\"billing\",\"invoice\",\"payment\"]', NULL, NULL, NULL, '2026-07-20 03:50:19', '2026-09-13 21:45:34'),
(3, 'System Outage', 'Service outage or major technical incident', 3, 'urgent', 1, 4, '[\"outage\",\"down\",\"unavailable\"]', NULL, NULL, NULL, '2026-07-20 03:50:19', '2026-09-13 21:54:09'),
(4, 'Bug Report', 'Software defects and malfunction reports', 3, 'high', 1, 3, '[\"bug\",\"error\",\"issue\"]', NULL, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(5, 'Feature Request', 'Product improvement or new feature idea', 4, 'low', 1, 1, '[\"feature\",\"request\",\"idea\"]', NULL, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(6, 'General Support', 'General helpdesk questions', 1, 'medium', 1, 2, '[\"help\",\"support\",\"general\"]', NULL, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `inbound_email_messages`
--

CREATE TABLE `inbound_email_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `message_id` varchar(500) NOT NULL,
  `graph_id` varchar(255) DEFAULT NULL,
  `ticket_id` int(10) UNSIGNED DEFAULT NULL,
  `from_email` varchar(190) DEFAULT NULL,
  `from_name` varchar(190) DEFAULT NULL,
  `subject` varchar(500) DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `processed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('created','skipped','error','reply_attached') NOT NULL DEFAULT 'created',
  `error_message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inbound_email_messages`
--

INSERT INTO `inbound_email_messages` (`id`, `message_id`, `graph_id`, `ticket_id`, `from_email`, `from_name`, `subject`, `received_at`, `processed_at`, `status`, `error_message`) VALUES
(1, '<test-6a5dba3d3d1c6@mailgun.local>', NULL, 3, 'ama.mensah@gmail.com', 'Ama Mensah', 'Portal password reset needed', '2026-07-20 06:03:41', '2026-07-20 06:03:41', 'created', NULL),
(2, '<test2-6a5dba3d5c801@mailgun.local>', NULL, 4, 'ama.mensah@gmail.com', 'Ama Mensah', 'Cannot print on campus', '2026-07-20 06:03:41', '2026-07-20 06:03:41', 'created', NULL),
(3, 'sim-f0947be6254bcc48d8aedaa2', NULL, 5, 'student.test@gmail.com', 'Test Student', 'Cannot access student portal', '2026-07-20 15:06:19', '2026-07-20 15:06:19', 'created', NULL),
(4, 'mailgun-2edf2958166561c5c08cd228e53bbcdc', NULL, 6, '', '', '(No subject)', '2026-07-20 15:11:11', '2026-07-20 15:11:11', 'created', NULL),
(5, 'sim-73fdbe6c65cacf78ed5be993', NULL, 7, 'student.test@gmail.com', 'Test Student', 'Cannot access student portal', '2026-07-20 20:07:39', '2026-07-20 20:07:39', 'created', NULL),
(6, '<517ACC75.5010709@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org>', NULL, 8, 'bob@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org', 'Bob', 'Re: Sample POST request', '2013-04-26 18:50:29', '2026-07-20 20:33:33', 'created', NULL),
(7, '<517ACC75.5010709@tick.ced.com>', NULL, 9, 'bob@tick.ced.com', 'Bob', 'Re: Sample POST request', '2013-04-26 18:50:29', '2026-07-21 11:34:27', 'created', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inbound_email_settings`
--

CREATE TABLE `inbound_email_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `provider` enum('mailgun','sendgrid','microsoft_graph','imap') NOT NULL DEFAULT 'mailgun',
  `mailbox_email` varchar(190) NOT NULL DEFAULT 'helpdesk@knust.edu.gh',
  `webhook_token` varchar(64) DEFAULT NULL,
  `webhook_signing_key` varchar(255) DEFAULT NULL,
  `mailgun_api_key` varchar(255) DEFAULT NULL,
  `forward_address` varchar(190) DEFAULT NULL,
  `inbound_provider_domain` varchar(190) DEFAULT NULL,
  `tenant_id` varchar(100) DEFAULT NULL,
  `client_id` varchar(100) DEFAULT NULL,
  `client_secret` varchar(255) DEFAULT NULL,
  `imap_host` varchar(190) DEFAULT 'outlook.office365.com',
  `imap_port` int(11) NOT NULL DEFAULT 993,
  `imap_encryption` varchar(20) NOT NULL DEFAULT 'ssl',
  `imap_username` varchar(190) DEFAULT NULL,
  `imap_password` varchar(255) DEFAULT NULL,
  `folder_name` varchar(100) NOT NULL DEFAULT 'Inbox',
  `mark_as_read` tinyint(1) NOT NULL DEFAULT 1,
  `move_to_folder` varchar(100) DEFAULT 'Processed Tickets',
  `default_priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `default_ticket_type` enum('incident','problem','question','request') NOT NULL DEFAULT 'question',
  `default_department_id` int(10) UNSIGNED DEFAULT NULL,
  `default_help_topic` varchar(150) DEFAULT 'General',
  `last_fetch_at` datetime DEFAULT NULL,
  `last_fetch_status` varchar(50) DEFAULT NULL,
  `last_fetch_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inbound_email_settings`
--

INSERT INTO `inbound_email_settings` (`id`, `is_enabled`, `provider`, `mailbox_email`, `webhook_token`, `webhook_signing_key`, `mailgun_api_key`, `forward_address`, `inbound_provider_domain`, `tenant_id`, `client_id`, `client_secret`, `imap_host`, `imap_port`, `imap_encryption`, `imap_username`, `imap_password`, `folder_name`, `mark_as_read`, `move_to_folder`, `default_priority`, `default_ticket_type`, `default_department_id`, `default_help_topic`, `last_fetch_at`, `last_fetch_status`, `last_fetch_message`, `created_at`, `updated_at`) VALUES
(1, 1, 'imap', 'helpdesk@knust.edu.gh', 'aa1a77f77a530f6c72dc7eff99ce531034595cccde3ca8e4', NULL, '1cf7432d06f267a3867d46bcc6ebe769-994959c8-631969d6', 'helpdesktickets@tick.ced.com', 'tick.ced.com', '', '', NULL, 'outlook.office365.com', 993, 'ssl', 'helpdesk@knust.edu.gh', 'dyEnqj9R', 'Inbox', 1, 'Processed Tickets', 'medium', 'question', NULL, 'General', '2026-07-21 12:41:48', 'error', 'IMAP open failed: Too many login failures — check host/port/encryption, username (full email), password/app password, and that IMAP is enabled on the mailbox.', '2026-07-20 05:45:49', '2026-07-21 14:32:37');

-- --------------------------------------------------------

--
-- Table structure for table `issue_occurrences`
--

CREATE TABLE `issue_occurrences` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `subject_hash` varchar(32) NOT NULL,
  `subject_normalized` varchar(255) NOT NULL,
  `help_topic_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issue_occurrences`
--

INSERT INTO `issue_occurrences` (`id`, `ticket_id`, `user_id`, `subject_hash`, `subject_normalized`, `help_topic_id`, `created_at`) VALUES
(18, 26, 11, '2331a4e6321ce45a65eb79138ed16e1a', 'cant login', 1, '2026-09-13 14:58:24'),
(19, 27, 17, 'a9a79e2b92e7b95de846ae9543fee9d0', 'login issues', 1, '2026-09-13 14:59:03'),
(22, 30, 11, '07f66531cbc683b1676b7a4322237280', 'access denied', 1, '2026-09-13 15:01:42'),
(24, 32, 21, 'dce715516959b8f3356c1710c4dbdbd5', 'cant navigate', 4, '2026-09-13 15:03:55');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `related_ticket_id` int(10) UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `related_ticket_id`, `is_read`, `created_at`) VALUES
(1, 2, 'new_ticket', 'New Ticket #TKT-20260911-3825', 'dededr tyyu created ticket: \"qwertyuio\"', NULL, 0, '2026-09-11 09:17:41'),
(2, 2, 'new_ticket', 'New Ticket #TKT-20260911-1845', 'dededr tyyu created ticket: \"new issue\"', NULL, 0, '2026-09-11 10:02:48'),
(3, 2, 'new_ticket', 'New Ticket #TKT-20260911-3796', 'dededr tyyu created ticket: \"jkl;k\"', NULL, 0, '2026-09-11 11:31:31'),
(4, 2, 'new_ticket', 'New Ticket #TKT-20260911-951084B4', 'Senator Zak created ticket: \"tivkrty \"', NULL, 0, '2026-09-11 12:43:21'),
(5, 2, 'new_ticket', 'New Ticket #TKT-20260913-33560446', 'Noah Loka created ticket: \"Can\'t navigate\"', 32, 0, '2026-09-13 15:03:55');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`id`, `user_id`, `token`, `expires_at`, `used_at`, `ip_address`, `created_at`, `updated_at`) VALUES
(14, 13, 'de2c926a173894c50e3abe5e37eaaf7eb5277f8da8cf321c2186fb74174978ab', '2026-09-14 14:36:48', NULL, '::1', '2026-09-13 14:36:48', '2026-09-13 14:36:48'),
(15, 13, '435e3cbf40424162314c2c81c0fda978933add79e3d4c2024de0d9f88f5177a7', '2026-09-14 14:37:58', NULL, '::1', '2026-09-13 14:37:58', '2026-09-13 14:37:58'),
(17, 15, '269dbd06c1501e5686e1363fc5983e0a3e792991a29912db3f5091d3c1e2f39c', '2026-09-14 14:39:26', NULL, '::1', '2026-09-13 14:39:26', '2026-09-13 14:39:26'),
(18, 16, 'ff3ba3db4aa56c8bc9ae7cc85fe2e2df67bb2fc0d8dfecc63d713c582f6856ad', '2026-09-14 14:55:53', NULL, '::1', '2026-09-13 14:55:53', '2026-09-13 14:55:53'),
(19, 11, 'af29783603d61cdc56bbe87c5b310236a27d0b3ae84448d39a5dbccbe433cce4', '2026-09-14 14:58:24', NULL, '::1', '2026-09-13 14:58:24', '2026-09-13 14:58:24'),
(20, 17, 'c47ed68e6cd33c1fe25c58b357200635d4d0188bcc515a6dd31a08ce5f87a122', '2026-09-14 14:59:03', NULL, '::1', '2026-09-13 14:59:03', '2026-09-13 14:59:03'),
(23, 11, '7343bbde2a9b34deccbba98ec542106979dde3ce7d5238987b280b73323b228e', '2026-09-14 15:01:42', NULL, '::1', '2026-09-13 15:01:42', '2026-09-13 15:01:42'),
(25, 21, 'e223908e13cb73b63767f0644600dd347de4fc65a8440049c20a07ea9d6f92b1', '2026-09-14 15:03:55', '2026-09-13 22:43:22', '::1', '2026-09-13 15:03:55', '2026-09-13 22:43:22'),
(26, 11, '3f578c68042511dfa786350037673c56a42d4bab2b244b5a0f7ea4bec60cb6f7', '2026-09-15 11:43:06', NULL, '::1', '2026-09-14 11:43:06', '2026-09-14 11:43:06');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `display_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `display_name`, `description`, `module`, `is_active`, `created_at`) VALUES
(1, 'admin.access', 'Access Admin Panel', 'Access the administration panel', 'admin', 1, '2026-07-20 03:50:19'),
(2, 'ticket.view_all', 'View All Tickets', 'View tickets across all departments', 'tickets', 1, '2026-07-20 03:50:19'),
(3, 'ticket.create', 'Create Ticket', 'Create new support tickets', 'tickets', 1, '2026-07-20 03:50:19'),
(4, 'ticket.close', 'Close Tickets', 'Close or resolve tickets', 'tickets', 1, '2026-07-20 03:50:19'),
(5, 'user.view_all', 'View All Users', 'View all users in the system', 'users', 1, '2026-07-20 03:50:19'),
(6, 'department.view_all', 'View All Departments', 'View all departments', 'departments', 1, '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `priority_escalation_rules`
--

CREATE TABLE `priority_escalation_rules` (
  `id` int(10) UNSIGNED NOT NULL,
  `rule_name` varchar(255) NOT NULL DEFAULT '',
  `rule_type` enum('help_topic','subject_pattern') NOT NULL,
  `help_topic_id` int(10) UNSIGNED DEFAULT NULL,
  `keyword` varchar(255) DEFAULT NULL,
  `occurrence_count` int(11) NOT NULL DEFAULT 2,
  `time_window_hours` int(11) NOT NULL DEFAULT 24,
  `escalate_to_priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'high',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `priority_escalation_rules`
--

INSERT INTO `priority_escalation_rules` (`id`, `rule_name`, `rule_type`, `help_topic_id`, `keyword`, `occurrence_count`, `time_window_hours`, `escalate_to_priority`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Account Access', 'help_topic', 1, NULL, 5, 24, 'high', 1, '2026-09-13 14:33:56', '2026-09-13 14:33:56'),
(2, 'Invalid login', 'subject_pattern', NULL, NULL, 5, 24, 'urgent', 1, '2026-09-13 14:34:26', '2026-09-13 14:34:26');

-- --------------------------------------------------------

--
-- Table structure for table `replies`
--

CREATE TABLE `replies` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_internal_note` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `replies`
--

INSERT INTO `replies` (`id`, `ticket_id`, `user_id`, `message`, `is_internal_note`, `created_at`, `updated_at`) VALUES
(18, 32, 1, 'hi', 0, '2026-09-13 17:18:20', '2026-09-13 17:18:20');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `display_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `level` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `level`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'Super Administrator', 'Full system access', 100, 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(2, 'admin', 'Administrator', 'Administrative access', 80, 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(3, 'department_manager', 'Department Manager', 'Manages assigned departments', 50, 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(4, 'agent', 'Support Agent', 'Handles assigned tickets', 10, 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(5, 'user', 'Customer/User', 'Standard ticket requester', 5, 1, '2026-07-20 03:50:19', '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES
(1, 1, 1, '2026-07-20 03:50:19'),
(2, 1, 6, '2026-07-20 03:50:19'),
(3, 1, 4, '2026-07-20 03:50:19'),
(4, 1, 3, '2026-07-20 03:50:19'),
(5, 1, 2, '2026-07-20 03:50:19'),
(6, 1, 5, '2026-07-20 03:50:19'),
(8, 2, 1, '2026-07-20 03:50:19'),
(9, 2, 6, '2026-07-20 03:50:19'),
(10, 2, 4, '2026-07-20 03:50:19'),
(11, 2, 3, '2026-07-20 03:50:19'),
(12, 2, 2, '2026-07-20 03:50:19'),
(13, 2, 5, '2026-07-20 03:50:19'),
(15, 4, 4, '2026-07-20 03:50:19'),
(16, 4, 3, '2026-07-20 03:50:19'),
(18, 5, 3, '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `slas`
--

CREATE TABLE `slas` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL,
  `response_time_hours` int(11) NOT NULL,
  `resolution_time_hours` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slas`
--

INSERT INTO `slas` (`id`, `name`, `priority`, `response_time_hours`, `resolution_time_hours`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Low Priority SLA', 'low', 24, 72, 'Standard support for non-urgent issues', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(2, 'Medium Priority SLA', 'medium', 12, 48, 'Standard support for regular issues', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(3, 'High Priority SLA', 'high', 4, 24, 'Expedited support for high-priority issues', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(4, 'Urgent Priority SLA', 'urgent', 1, 4, 'Immediate support for critical issues', '2026-07-20 03:50:19', '2026-07-20 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket_number` varchar(50) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `custom_fields` longtext DEFAULT NULL,
  `status` enum('open','in_progress','pending','resolved','closed','reopened') NOT NULL DEFAULT 'open',
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `category` varchar(150) NOT NULL DEFAULT 'General',
  `ticket_type` enum('incident','problem','question','request') NOT NULL DEFAULT 'question',
  `source` enum('web','guest','email','walkin','phone') NOT NULL DEFAULT 'web',
  `email_message_id` varchar(500) DEFAULT NULL,
  `email_from` varchar(255) DEFAULT NULL,
  `email_subject` varchar(500) DEFAULT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `sla_id` int(10) UNSIGNED DEFAULT NULL,
  `help_topic_id` int(10) UNSIGNED DEFAULT NULL,
  `matched_keywords` text DEFAULT NULL,
  `auto_priority` tinyint(1) NOT NULL DEFAULT 0,
  `escalated_by_trend` tinyint(1) NOT NULL DEFAULT 0,
  `trend_reason` text DEFAULT NULL,
  `merged_into` int(10) UNSIGNED DEFAULT NULL,
  `first_response_at` datetime DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `resolution` text DEFAULT NULL,
  `is_anonymized` tinyint(1) NOT NULL DEFAULT 0,
  `anonymized_at` datetime DEFAULT NULL,
  `anonymized_by` int(10) UNSIGNED DEFAULT NULL,
  `prevent_anonymization` tinyint(1) NOT NULL DEFAULT 0,
  `original_user_data` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reopened_count` int(11) NOT NULL DEFAULT 0,
  `last_reopened_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `ticket_number`, `user_id`, `assigned_to`, `title`, `description`, `custom_fields`, `status`, `priority`, `category`, `ticket_type`, `source`, `email_message_id`, `email_from`, `email_subject`, `department_id`, `sla_id`, `help_topic_id`, `matched_keywords`, `auto_priority`, `escalated_by_trend`, `trend_reason`, `merged_into`, `first_response_at`, `closed_at`, `resolution`, `is_anonymized`, `anonymized_at`, `anonymized_by`, `prevent_anonymization`, `original_user_data`, `created_at`, `updated_at`, `reopened_count`, `last_reopened_at`) VALUES
(26, 'TKT-20260913-6493FF39', 11, NULL, 'Can\'t login', 'Issues logging in to the portal', NULL, 'open', 'high', 'Account Access', 'question', 'web', NULL, NULL, NULL, NULL, 3, NULL, NULL, 0, 1, 'Help topic reported 5 times in 24 hours (threshold: 5)', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, '2026-09-13 14:58:24', '2026-09-13 15:02:30', 0, NULL),
(27, 'TKT-20260913-4BF546F4', 17, NULL, 'Login issues', 'I can\'t login', NULL, 'open', 'high', 'Account Access', 'question', 'web', NULL, NULL, NULL, NULL, 3, NULL, NULL, 0, 1, 'Help topic reported 5 times in 24 hours (threshold: 5)', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, '2026-09-13 14:59:03', '2026-09-13 15:02:30', 0, NULL),
(30, 'TKT-20260913-8AA557B6', 11, NULL, 'Access denied', 'Can\'t login', NULL, 'open', 'high', 'Account Access', 'question', 'web', NULL, NULL, NULL, NULL, 3, NULL, NULL, 0, 1, 'Help topic reported 5 times in 24 hours (threshold: 5)', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, '2026-09-13 15:01:42', '2026-09-13 15:02:30', 0, NULL),
(32, 'TKT-20260913-33560446', 21, NULL, 'Can\'t navigate', 'I can\'t seem to scroll', NULL, 'closed', 'medium', 'Bug Report', 'question', 'web', NULL, NULL, NULL, 3, 2, NULL, NULL, 0, 0, NULL, NULL, '2026-09-13 17:18:20', '2026-09-14 10:22:54', NULL, 0, NULL, NULL, 0, NULL, '2026-09-13 15:03:55', '2026-09-14 10:22:54', 1, '2026-09-14 09:43:25');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_form_fields`
--

CREATE TABLE `ticket_form_fields` (
  `id` int(10) UNSIGNED NOT NULL,
  `field_group` enum('user','admin','guest') NOT NULL DEFAULT 'user',
  `label` varchar(190) NOT NULL,
  `field_type` enum('text','textarea','select','number','date','email') NOT NULL DEFAULT 'text',
  `options` text DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_form_settings`
--

CREATE TABLE `ticket_form_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `field_group` enum('user','admin','guest') NOT NULL DEFAULT 'user',
  `subject_type` enum('text','select') NOT NULL DEFAULT 'text',
  `show_phone` tinyint(1) NOT NULL DEFAULT 1,
  `show_ext` tinyint(1) NOT NULL DEFAULT 1,
  `show_student_id` tinyint(1) NOT NULL DEFAULT 1,
  `show_vodafone` tinyint(1) NOT NULL DEFAULT 1,
  `show_attachments` tinyint(1) NOT NULL DEFAULT 1,
  `show_priority` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_form_settings`
--

INSERT INTO `ticket_form_settings` (`id`, `field_group`, `subject_type`, `show_phone`, `show_ext`, `show_student_id`, `show_vodafone`, `show_attachments`, `show_priority`, `updated_at`) VALUES
(1, 'user', 'select', 1, 0, 1, 0, 1, 0, '2026-09-13 21:28:26'),
(2, 'admin', 'select', 1, 0, 1, 0, 1, 0, '2026-09-14 01:25:53'),
(3, 'guest', 'select', 1, 0, 1, 0, 1, 0, '2026-09-14 01:25:53');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_merges`
--

CREATE TABLE `ticket_merges` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_ticket_id` int(10) UNSIGNED NOT NULL,
  `child_ticket_id` int(10) UNSIGNED NOT NULL,
  `merged_by` int(10) UNSIGNED DEFAULT NULL,
  `merge_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `guest_origin` tinyint(1) NOT NULL DEFAULT 0,
  `guest_converted_at` datetime DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `ext` varchar(10) DEFAULT NULL,
  `vodafone` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `role`, `guest_origin`, `guest_converted_at`, `student_id`, `phone`, `ext`, `vodafone`, `is_active`, `reset_token`, `reset_token_expires`, `created_at`, `updated_at`) VALUES
(1, 'System', 'Administrator', 'admin@helpdesk.local', '$2y$10$44L6gzX4IOEev.dYyaM4ie/57ZobSueSWRXzzzTu6T9Ph/Qp9qN2y', 'admin', 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 03:50:19', '2026-09-14 11:40:01'),
(2, 'Support', 'Agent', 'agent@helpdesk.local', '$2y$10$44L6gzX4IOEev.dYyaM4ie/57ZobSueSWRXzzzTu6T9Ph/Qp9qN2y', 'agent', 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(11, 'Senator', 'Zak', 'senatorzak@gmail.com', '$2y$10$ZwfiHDJaHQCLlX1tQVbZH.LLzDaaY5m7Ome0NakaoqTvjIbF6ELbC', 'user', 1, '2026-09-11 11:55:59', NULL, '045890989', NULL, NULL, 1, 'abecb6fcd7854a8c5c4954048ad67a04cab52b5c7f7b0e16dcefb65703faac18', '2026-09-14 16:28:37', '2026-09-11 11:52:59', '2026-09-14 10:08:35'),
(13, 'Zud', 'Ankala', 'ankaramessi2@gmail.com', '$2y$10$7lZWrYIhHgDpVHCx9CalaOgxnBvYF6O6FcRD96ZMWRhJt49zD3Opm', 'user', 0, NULL, NULL, '0234123890', NULL, NULL, 1, NULL, NULL, '2026-09-13 14:36:48', '2026-09-14 09:20:26'),
(15, 'Yolanda', 'Fiando', 'yolandafiandor@gmail.com', '$2y$10$UH1nyDMYZYedaC6bzRhyguvYWrDDjmP75S/4xiNqH3mysBDIox0O2', 'user', 0, NULL, NULL, '0245878039', NULL, NULL, 1, NULL, NULL, '2026-09-13 14:39:26', '2026-09-14 09:20:26'),
(16, 'Neymar', 'Junior', 'neymarjunior@gmail.com', '$2y$10$ekyqBTfn7ei/SJtT.cm5Su64QY1AshF28YKdv0LhV0axfB0AydyAW', 'user', 0, NULL, NULL, '0255878962', NULL, NULL, 1, NULL, NULL, '2026-09-13 14:53:38', '2026-09-14 09:20:26'),
(17, 'Ankara', 'Messi', 'ankaramessi@gmail.com', '$2y$10$Wxhf.TpZ.08LOhg.jHBAIOw5FWRoWASPayTkPhAK0ry7p.vvWCEgi', 'user', 1, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-09-13 14:59:02', '2026-09-14 10:08:35'),
(21, 'Noah', 'Loka', 'noahloka@gmail.com', '$2y$10$8/LaM2Gl.vIgPQOu7eLcPum774Vk/9ZybRbC02gGH.rulBNurCD2C', 'user', 1, '2026-09-13 22:43:22', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-09-13 15:03:55', '2026-09-14 10:08:35');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `assigned_by` int(10) UNSIGNED DEFAULT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role_id`, `assigned_by`, `assigned_at`) VALUES
(1, 1, 1, NULL, '2026-07-20 03:50:19'),
(2, 2, 4, NULL, '2026-07-20 03:50:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_logs_ticket_id` (`ticket_id`),
  ADD KEY `idx_activity_logs_user_id` (`user_id`),
  ADD KEY `idx_activity_logs_created_at` (`created_at`);

--
-- Indexes for table `anonymization_log`
--
ALTER TABLE `anonymization_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_anonymization_log_ticket_id` (`ticket_id`),
  ADD KEY `idx_anonymization_log_performed_by` (`performed_by`);

--
-- Indexes for table `anonymization_settings`
--
ALTER TABLE `anonymization_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `fk_anonymization_settings_updated_by` (`updated_by`);

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attachments_ticket_id` (`ticket_id`),
  ADD KEY `idx_attachments_reply_id` (`reply_id`),
  ADD KEY `idx_attachments_user_id` (`user_id`);

--
-- Indexes for table `canned_responses`
--
ALTER TABLE `canned_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_canned_responses_department_id` (`department_id`),
  ADD KEY `idx_canned_responses_created_by` (`created_by`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_department_name` (`name`);

--
-- Indexes for table `department_agents`
--
ALTER TABLE `department_agents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_department_agent` (`department_id`,`user_id`),
  ADD KEY `idx_department_agents_department_id` (`department_id`),
  ADD KEY `idx_department_agents_user_id` (`user_id`);

--
-- Indexes for table `department_help_topics`
--
ALTER TABLE `department_help_topics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_department_help_topic` (`department_id`,`help_topic_id`),
  ADD KEY `idx_department_help_topics_department_id` (`department_id`),
  ADD KEY `idx_department_help_topics_help_topic_id` (`help_topic_id`);

--
-- Indexes for table `email_settings`
--
ALTER TABLE `email_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guest_tickets`
--
ALTER TABLE `guest_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_guest_ticket` (`ticket_id`),
  ADD KEY `idx_guest_tickets_email` (`email`),
  ADD KEY `idx_guest_tickets_student_id` (`student_id`);

--
-- Indexes for table `help_topics`
--
ALTER TABLE `help_topics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_help_topic_name` (`name`),
  ADD KEY `idx_help_topics_department_id` (`department_id`),
  ADD KEY `idx_help_topics_sla_id` (`sla_id`);

--
-- Indexes for table `inbound_email_messages`
--
ALTER TABLE `inbound_email_messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_inbound_message_id` (`message_id`(191)),
  ADD KEY `idx_inbound_ticket_id` (`ticket_id`),
  ADD KEY `idx_inbound_from_email` (`from_email`);

--
-- Indexes for table `inbound_email_settings`
--
ALTER TABLE `inbound_email_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `issue_occurrences`
--
ALTER TABLE `issue_occurrences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_issue_occurrences_ticket_id` (`ticket_id`),
  ADD KEY `idx_issue_occurrences_user_id` (`user_id`),
  ADD KEY `idx_issue_occurrences_help_topic_id` (`help_topic_id`),
  ADD KEY `idx_issue_occurrences_subject_hash` (`subject_hash`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_id` (`user_id`),
  ADD KEY `idx_notifications_ticket_id` (`related_ticket_id`),
  ADD KEY `idx_notifications_is_read` (`is_read`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `idx_password_reset_user_id` (`user_id`),
  ADD KEY `idx_password_reset_expires_at` (`expires_at`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `priority_escalation_rules`
--
ALTER TABLE `priority_escalation_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_priority_rules_help_topic_id` (`help_topic_id`),
  ADD KEY `idx_priority_rules_is_active` (`is_active`);

--
-- Indexes for table `replies`
--
ALTER TABLE `replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_replies_ticket_id` (`ticket_id`),
  ADD KEY `idx_replies_user_id` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_role_permission` (`role_id`,`permission_id`),
  ADD KEY `idx_role_permissions_role_id` (`role_id`),
  ADD KEY `idx_role_permissions_permission_id` (`permission_id`);

--
-- Indexes for table `slas`
--
ALTER TABLE `slas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `priority` (`priority`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_number` (`ticket_number`),
  ADD KEY `idx_tickets_user_id` (`user_id`),
  ADD KEY `idx_tickets_assigned_to` (`assigned_to`),
  ADD KEY `idx_tickets_department_id` (`department_id`),
  ADD KEY `idx_tickets_sla_id` (`sla_id`),
  ADD KEY `idx_tickets_status` (`status`),
  ADD KEY `idx_tickets_priority` (`priority`),
  ADD KEY `idx_tickets_merged_into` (`merged_into`),
  ADD KEY `fk_tickets_help_topic` (`help_topic_id`),
  ADD KEY `fk_tickets_anonymized_by` (`anonymized_by`),
  ADD KEY `idx_tickets_ticket_type` (`ticket_type`),
  ADD KEY `idx_tickets_source` (`source`),
  ADD KEY `idx_tickets_email_message_id` (`email_message_id`(191));

--
-- Indexes for table `ticket_form_fields`
--
ALTER TABLE `ticket_form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tff_group` (`field_group`);

--
-- Indexes for table `ticket_form_settings`
--
ALTER TABLE `ticket_form_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ticket_form_settings_group` (`field_group`);

--
-- Indexes for table `ticket_merges`
--
ALTER TABLE `ticket_merges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_ticket_merge` (`parent_ticket_id`,`child_ticket_id`),
  ADD KEY `idx_ticket_merges_parent` (`parent_ticket_id`),
  ADD KEY `idx_ticket_merges_child` (`child_ticket_id`),
  ADD KEY `fk_ticket_merges_merged_by` (`merged_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_is_active` (`is_active`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_role` (`user_id`,`role_id`),
  ADD KEY `idx_user_roles_user_id` (`user_id`),
  ADD KEY `idx_user_roles_role_id` (`role_id`),
  ADD KEY `fk_user_roles_assigned_by` (`assigned_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT for table `anonymization_log`
--
ALTER TABLE `anonymization_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `anonymization_settings`
--
ALTER TABLE `anonymization_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `canned_responses`
--
ALTER TABLE `canned_responses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `department_agents`
--
ALTER TABLE `department_agents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `department_help_topics`
--
ALTER TABLE `department_help_topics`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `email_settings`
--
ALTER TABLE `email_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `guest_tickets`
--
ALTER TABLE `guest_tickets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `help_topics`
--
ALTER TABLE `help_topics`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inbound_email_messages`
--
ALTER TABLE `inbound_email_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `inbound_email_settings`
--
ALTER TABLE `inbound_email_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `issue_occurrences`
--
ALTER TABLE `issue_occurrences`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `priority_escalation_rules`
--
ALTER TABLE `priority_escalation_rules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `replies`
--
ALTER TABLE `replies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `slas`
--
ALTER TABLE `slas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `ticket_form_fields`
--
ALTER TABLE `ticket_form_fields`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_form_settings`
--
ALTER TABLE `ticket_form_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ticket_merges`
--
ALTER TABLE `ticket_merges`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_activity_logs_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `anonymization_log`
--
ALTER TABLE `anonymization_log`
  ADD CONSTRAINT `fk_anonymization_log_performed_by` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_anonymization_log_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `anonymization_settings`
--
ALTER TABLE `anonymization_settings`
  ADD CONSTRAINT `fk_anonymization_settings_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `fk_attachments_reply` FOREIGN KEY (`reply_id`) REFERENCES `replies` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_attachments_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_attachments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `canned_responses`
--
ALTER TABLE `canned_responses`
  ADD CONSTRAINT `fk_canned_responses_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_canned_responses_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `department_agents`
--
ALTER TABLE `department_agents`
  ADD CONSTRAINT `fk_department_agents_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_department_agents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `department_help_topics`
--
ALTER TABLE `department_help_topics`
  ADD CONSTRAINT `fk_department_help_topics_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_department_help_topics_help_topic` FOREIGN KEY (`help_topic_id`) REFERENCES `help_topics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `guest_tickets`
--
ALTER TABLE `guest_tickets`
  ADD CONSTRAINT `fk_guest_tickets_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `help_topics`
--
ALTER TABLE `help_topics`
  ADD CONSTRAINT `fk_help_topics_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_help_topics_sla` FOREIGN KEY (`sla_id`) REFERENCES `slas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `issue_occurrences`
--
ALTER TABLE `issue_occurrences`
  ADD CONSTRAINT `fk_issue_occurrences_help_topic` FOREIGN KEY (`help_topic_id`) REFERENCES `help_topics` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_issue_occurrences_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_issue_occurrences_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_ticket` FOREIGN KEY (`related_ticket_id`) REFERENCES `tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `fk_password_reset_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `priority_escalation_rules`
--
ALTER TABLE `priority_escalation_rules`
  ADD CONSTRAINT `fk_priority_rules_help_topic` FOREIGN KEY (`help_topic_id`) REFERENCES `help_topics` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `replies`
--
ALTER TABLE `replies`
  ADD CONSTRAINT `fk_replies_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_replies_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `fk_tickets_anonymized_by` FOREIGN KEY (`anonymized_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_help_topic` FOREIGN KEY (`help_topic_id`) REFERENCES `help_topics` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_merged_into` FOREIGN KEY (`merged_into`) REFERENCES `tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_sla` FOREIGN KEY (`sla_id`) REFERENCES `slas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tickets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_merges`
--
ALTER TABLE `ticket_merges`
  ADD CONSTRAINT `fk_ticket_merges_child` FOREIGN KEY (`child_ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ticket_merges_merged_by` FOREIGN KEY (`merged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ticket_merges_parent` FOREIGN KEY (`parent_ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `fk_user_roles_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_user_roles_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user_roles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
