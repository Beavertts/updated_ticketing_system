-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2026 at 12:49 AM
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
(6, NULL, 5, 'Unknown', 'email_ticket_created', 'Ticket created from inbound email (ama.mensah@gmail.com)', NULL, 'TKT-20260720-5878', '2026-07-20 06:03:41'),
(7, NULL, 5, 'Unknown', 'email_ticket_created', 'Ticket created from inbound email (ama.mensah@gmail.com)', NULL, 'TKT-20260720-3315', '2026-07-20 06:03:41'),
(8, NULL, 1, '::1', 'session_timeout', 'User session expired due to 50 minutes of inactivity', 'Last activity: 2026-07-20 11:19:20', 'Logged out at: 2026-07-20 12:09:18', '2026-07-20 12:09:18'),
(9, NULL, 1, '::1', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 12:09:21'),
(10, NULL, 1, '::1', 'session_timeout', 'User session expired due to 148 minutes of inactivity', 'Last activity: 2026-07-20 12:09:27', 'Logged out at: 2026-07-20 14:36:58', '2026-07-20 14:36:58'),
(11, NULL, 1, '197.251.240.33', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 14:53:23'),
(12, NULL, 6, '197.251.240.33', 'email_ticket_created', 'Ticket created from inbound email (student.test@gmail.com)', NULL, 'TKT-20260720-3332', '2026-07-20 15:06:19'),
(13, 6, 7, '35.212.57.51', 'email_ticket_created', 'Ticket created from inbound email (unknown)', NULL, 'TKT-20260720-8271', '2026-07-20 15:11:11'),
(14, NULL, 1, '102.176.75.93', 'session_timeout', 'User session expired due to 261 minutes of inactivity', 'Last activity: 2026-07-20 15:38:33', 'Logged out at: 2026-07-20 19:59:23', '2026-07-20 19:59:23'),
(15, NULL, 1, '102.176.75.93', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-20 20:00:14'),
(16, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #5 (Cannot access student portal) deleted by admin', '{\"id\":\"5\",\"number\":\"TKT-20260720-3332\",\"title\":\"Cannot access student portal\"}', NULL, '2026-07-20 20:00:39'),
(17, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #3 (Portal password reset needed) deleted by admin', '{\"id\":\"3\",\"number\":\"TKT-20260720-5878\",\"title\":\"Portal password reset needed\"}', NULL, '2026-07-20 20:00:39'),
(18, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #4 (Cannot print on campus) deleted by admin', '{\"id\":\"4\",\"number\":\"TKT-20260720-3315\",\"title\":\"Cannot print on campus\"}', NULL, '2026-07-20 20:00:39'),
(19, NULL, 1, '102.176.75.93', 'ticket_deleted', 'Ticket #2 (easy) deleted by admin', '{\"id\":\"2\",\"number\":\"TKT-20260720-0307\",\"title\":\"easy\"}', NULL, '2026-07-20 20:00:39'),
(20, 7, 6, '102.176.75.93', 'email_ticket_created', 'Ticket created from inbound email (student.test@gmail.com)', NULL, 'TKT-20260720-5438', '2026-07-20 20:07:39'),
(21, 8, 8, '35.212.50.152', 'email_ticket_created', 'Ticket created from inbound email (bob@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org)', NULL, 'TKT-20260720-6103', '2026-07-20 20:33:33'),
(22, NULL, 1, '197.251.240.245', 'login_success', 'User admin@helpdesk.local logged in successfully', NULL, 'IP: ::1', '2026-07-21 11:29:41'),
(23, 9, 9, '35.212.235.4', 'email_ticket_created', 'Ticket created from inbound email (bob@tick.ced.com)', NULL, 'TKT-20260721-4356', '2026-07-21 11:34:27'),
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
(42, 9, 1, '::1', 'ticket_closed', 'Ticket #TKT-20260721-4356 (Sample POST request) closed by agent/admin', 'in_progress', 'closed', '2026-09-10 22:37:05');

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
(1, 'Greeting', 'Hello, thank you for contacting support. We are looking into your request.', 'General', 1, 1, 1, '2026-07-20 03:50:19', '2026-09-10 22:42:54');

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
(1, 'MailHog', 'localhost', 1025, 'noreply@helpdesk.local', '', 'tls', 'support@helpdesk.local', 'Helpdesk Support', 'support@helpdesk.local', 'Helpdesk Support', 1, 1, '2026-07-20 03:50:19', '2026-07-20 04:16:21');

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
(6, 6, '', '', NULL, NULL, NULL, NULL, 'General', '(No subject)', '(No message body)', 'medium', '2026-07-20 15:11:11'),
(7, 7, 'student.test@gmail.com', 'Test Student', NULL, NULL, NULL, NULL, 'General', 'Cannot access student portal', 'Hello helpdesk,\n\nI cannot log into the portal. Please assist.\n\nThanks', 'medium', '2026-07-20 20:07:39'),
(8, 8, 'bob@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org', 'Bob', NULL, NULL, NULL, NULL, 'General', 'Sample POST request', 'Hi Alice,\n\nThis is Bob.\n\nI also attached a file.\n\nThanks,\nBob\n\nOn 04/26/2013 11:29 AM, Alice wrote:\n> Hi Bob,\n>\n> This is Alice. How are you doing?\n>\n> Thanks,\n> Alice', 'medium', '2026-07-20 20:33:33'),
(9, 9, 'bob@tick.ced.com', 'Bob', NULL, NULL, NULL, NULL, 'General', 'Sample POST request', 'Hi Alice,\n\nThis is Bob.\n\nI also attached a file.\n\nThanks,\nBob\n\nOn 04/26/2013 11:29 AM, Alice wrote:\n> Hi Bob,\n>\n> This is Alice. How are you doing?\n>\n> Thanks,\n> Alice', 'medium', '2026-07-21 11:34:27');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `help_topics`
--

INSERT INTO `help_topics` (`id`, `name`, `description`, `department_id`, `priority`, `is_active`, `sla_id`, `keywords`, `created_at`, `updated_at`) VALUES
(1, 'Account Access', 'Login, password, and account access issues', 1, 'medium', 1, 2, '[\"login\",\"password\",\"account\"]', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(2, 'Billing Question', 'Invoices, charges, and payment questions', 2, 'medium', 1, 2, '[\"billing\",\"invoice\",\"payment\"]', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(3, 'System Outage', 'Service outage or major technical incident', 3, 'urgent', 1, 4, '[\"outage\",\"down\",\"unavailable\"]', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(4, 'Bug Report', 'Software defects and malfunction reports', 3, 'high', 1, 3, '[\"bug\",\"error\",\"issue\"]', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(5, 'Feature Request', 'Product improvement or new feature idea', 4, 'low', 1, 1, '[\"feature\",\"request\",\"idea\"]', '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(6, 'General Support', 'General helpdesk questions', 1, 'medium', 1, 2, '[\"help\",\"support\",\"general\"]', '2026-07-20 03:50:19', '2026-07-20 03:50:19');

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
(7, 7, 1, 'Hello, thank you for contacting support. We are looking into your request.', 0, '2026-07-20 20:32:08', '2026-07-20 20:32:08'),
(8, 9, 1, 'Hello, thank you for contacting support. We are looking into your request.', 0, '2026-09-10 22:36:48', '2026-09-10 22:36:48');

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `ticket_number`, `user_id`, `assigned_to`, `title`, `description`, `status`, `priority`, `category`, `ticket_type`, `source`, `email_message_id`, `email_from`, `email_subject`, `department_id`, `sla_id`, `help_topic_id`, `matched_keywords`, `auto_priority`, `escalated_by_trend`, `trend_reason`, `merged_into`, `first_response_at`, `closed_at`, `resolution`, `is_anonymized`, `anonymized_at`, `anonymized_by`, `prevent_anonymization`, `original_user_data`, `created_at`, `updated_at`) VALUES
(6, 'TKT-20260720-8271', 7, NULL, '(No subject)', '(No message body)', 'open', 'medium', 'General', 'question', 'email', 'mailgun-2edf2958166561c5c08cd228e53bbcdc', '', '(No subject)', NULL, 2, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, '2026-07-20 15:11:11', '2026-07-20 15:11:11'),
(7, 'TKT-20260720-5438', 6, NULL, 'Cannot access student portal', 'Hello helpdesk,\n\nI cannot log into the portal. Please assist.\n\nThanks', 'in_progress', 'medium', 'General', 'question', 'email', 'sim-73fdbe6c65cacf78ed5be993', 'student.test@gmail.com', 'Cannot access student portal', NULL, 2, NULL, NULL, 0, 0, NULL, NULL, '2026-07-20 20:32:08', NULL, NULL, 0, NULL, NULL, 0, NULL, '2026-07-20 20:07:39', '2026-07-20 20:32:08'),
(8, 'TKT-20260720-6103', 8, NULL, 'Sample POST request', 'Hi Alice,\n\nThis is Bob.\n\nI also attached a file.\n\nThanks,\nBob\n\nOn 04/26/2013 11:29 AM, Alice wrote:\n> Hi Bob,\n>\n> This is Alice. How are you doing?\n>\n> Thanks,\n> Alice', 'open', 'medium', 'General', 'request', 'email', '<517ACC75.5010709@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org>', 'bob@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org', 'Re: Sample POST request', NULL, 2, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, '2026-07-20 20:33:33', '2026-07-20 20:33:33'),
(9, 'TKT-20260721-4356', 9, NULL, 'Sample POST request', 'Hi Alice,\n\nThis is Bob.\n\nI also attached a file.\n\nThanks,\nBob\n\nOn 04/26/2013 11:29 AM, Alice wrote:\n> Hi Bob,\n>\n> This is Alice. How are you doing?\n>\n> Thanks,\n> Alice', 'closed', 'medium', 'General', 'request', 'email', '<517ACC75.5010709@tick.ced.com>', 'bob@tick.ced.com', 'Re: Sample POST request', NULL, 2, NULL, NULL, 0, 0, NULL, NULL, '2026-09-10 22:36:48', '2026-09-10 22:37:05', NULL, 0, NULL, NULL, 0, NULL, '2026-07-21 11:34:27', '2026-09-10 22:37:05');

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

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `role`, `student_id`, `phone`, `ext`, `vodafone`, `is_active`, `reset_token`, `reset_token_expires`, `created_at`, `updated_at`) VALUES
(1, 'System', 'Administrator', 'admin@helpdesk.local', '$2y$10$44L6gzX4IOEev.dYyaM4ie/57ZobSueSWRXzzzTu6T9Ph/Qp9qN2y', 'admin', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(2, 'Support', 'Agent', 'agent@helpdesk.local', '$2y$10$44L6gzX4IOEev.dYyaM4ie/57ZobSueSWRXzzzTu6T9Ph/Qp9qN2y', 'agent', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(3, 'John', 'Doe', 'john@example.com', '$2y$10$44L6gzX4IOEev.dYyaM4ie/57ZobSueSWRXzzzTu6T9Ph/Qp9qN2y', 'user', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 03:50:19', '2026-07-20 03:50:19'),
(4, 'cedric_oppong', '(Guest)', 'ceduits@gmail.com', '$2y$10$Q50rnSxfchQSkd8WEd65t.krO5Pmgq9.nOsXO20hUfeUwBfa8o79G', 'user', NULL, '0232170515', NULL, NULL, 1, NULL, NULL, '2026-07-20 04:26:26', '2026-07-20 04:26:26'),
(5, 'Ama', 'Mensah (Guest)', 'ama.mensah@gmail.com', '$2y$10$WlgxBh30kXx3RhE.53e4fOw5OLOIU8q/3uCpx2xWreUHlQi1mGGaG', 'user', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 06:03:41', '2026-07-20 06:03:41'),
(6, 'Test', 'Student (Guest)', 'student.test@gmail.com', '$2y$10$56TGrcwhHyjqP/z8mFXUD.K6xzkAotNQ8P4bFfNNbnp0Oo.JIvy5m', 'user', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 15:06:19', '2026-07-20 15:06:19'),
(7, 'unknown-sender+1fc8e9a4', '(Guest)', 'unknown-sender+1fc8e9a4@email-intake.local', '$2y$10$zEjLfUDy2eypK6XjFPnv8.YFqmhirnET8eNOwAbhdgWoGfBJsfsQW', 'user', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 15:11:11', '2026-07-20 15:11:11'),
(8, 'Bob', '(Guest)', 'bob@sandboxbe02481bd57c40a89058e06353cef897.mailgun.org', '$2y$10$CHBe7ZmHYIPXb27gE51LDOswV0vTXwpLQcZtWh0tD/25a6Cm941w2', 'user', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-20 20:33:33', '2026-07-20 20:33:33'),
(9, 'Bob', '(Guest)', 'bob@tick.ced.com', '$2y$10$ioeuAcjKdDlcmxNRBAgqJOzyC0SP49loiHeHl060vzxT6YGFGl2a.', 'user', NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-07-21 11:34:27', '2026-07-21 11:34:27');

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
(2, 2, 4, NULL, '2026-07-20 03:50:19'),
(3, 3, 5, NULL, '2026-07-20 03:50:19');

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `priority_escalation_rules`
--
ALTER TABLE `priority_escalation_rules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `replies`
--
ALTER TABLE `replies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ticket_merges`
--
ALTER TABLE `ticket_merges`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
