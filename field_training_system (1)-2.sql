-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 18 أغسطس 2026 الساعة 23:49
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `field_training_system`
--

-- --------------------------------------------------------

--
-- بنية الجدول `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `week_number` int(11) NOT NULL DEFAULT 1,
  `file_path` varchar(255) DEFAULT NULL,
  `institution_id` int(11) DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` enum('present','absent','late','excused') NOT NULL DEFAULT 'present',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `student_id`, `week_number`, `file_path`, `institution_id`, `attendance_date`, `check_in`, `check_out`, `status`, `notes`, `created_at`) VALUES
(2, 18, 1, NULL, 1, '2026-08-04', NULL, NULL, 'present', NULL, '2026-08-04 13:04:43'),
(3, 10, 1, NULL, 1, '2026-08-04', NULL, NULL, 'present', NULL, '2026-08-04 13:04:43'),
(4, 2, 1, NULL, 1, '2026-08-04', NULL, NULL, 'excused', NULL, '2026-08-04 13:04:43'),
(5, 9, 1, NULL, 1, '2026-08-04', NULL, NULL, 'absent', NULL, '2026-08-04 13:04:43'),
(6, 11, 1, NULL, 1, '2026-08-04', NULL, NULL, 'absent', NULL, '2026-08-04 13:04:43'),
(7, 1, 1, NULL, 1, '2026-08-04', NULL, NULL, 'absent', NULL, '2026-08-04 13:04:43'),
(10, 1, 1, 'uploads/attendance/1785940559_attendance_Screenshot_2026-08-05_171748.png', NULL, '2026-08-05', NULL, NULL, 'present', '', '2026-08-05 13:35:59'),
(11, 2, 1, 'uploads/attendance/1786016880_attendance_Screenshot_2026-08-06_143706.png', 1, '2026-08-06', NULL, NULL, 'present', '', '2026-08-06 10:48:00'),
(12, 1, 1, NULL, NULL, '2026-08-06', '08:30:00', NULL, 'present', NULL, '2026-08-06 12:53:28'),
(13, 24, 1, 'uploads/attendance/1786288750_attendance_Screenshot_2026-08-08_184025.png', 1, '2026-08-09', NULL, NULL, 'present', '', '2026-08-09 14:19:10'),
(18, 33, 1, NULL, 1, '2026-08-11', NULL, NULL, 'excused', NULL, '2026-08-11 16:14:49'),
(19, 18, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:49'),
(20, 10, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:50'),
(21, 2, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:50'),
(22, 9, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:50'),
(23, 24, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:50'),
(24, 11, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:50'),
(25, 1, 1, NULL, 1, '2026-08-11', NULL, NULL, 'absent', NULL, '2026-08-11 16:14:50'),
(29, 34, 1, 'uploads/attendance/1786535814_attendance_Screenshot_2026-08-10_192933.png', 1, '2026-08-12', NULL, NULL, 'present', '', '2026-08-12 10:56:54'),
(30, 40, 1, 'uploads/attendance/1786714663_attendance_photo_2026-07-05_19-50-02.jpg', 1, '2026-08-14', NULL, NULL, 'present', '', '2026-08-14 12:37:43'),
(34, 41, 1, NULL, 3, '2026-08-15', NULL, NULL, 'present', NULL, '2026-08-15 19:01:42'),
(35, 37, 1, NULL, 4, '2026-08-16', NULL, NULL, 'present', NULL, '2026-08-16 09:09:49'),
(36, 1, 1, NULL, 4, '2026-08-16', NULL, NULL, 'absent', NULL, '2026-08-16 09:09:49');

-- --------------------------------------------------------

--
-- بنية الجدول `companies`
--

CREATE TABLE `companies` (
  `company_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_name` varchar(255) NOT NULL,
  `field` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `status` enum('active','inactive','pending') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `companies`
--

INSERT INTO `companies` (`company_id`, `user_id`, `company_name`, `field`, `address`, `phone`, `email`, `status`, `created_at`) VALUES
(1, NULL, 'شركة الاتصالات الفلسطينية (بالتل)', 'تكنولوجيا المعلومات والاتصالات', 'غزة - الرمال', '082880000', 'info@paltel.ps', 'active', '2026-07-26 20:19:49'),
(2, 78, 'بنك فلسطين', 'المالية والأعمال', 'غزة - شارع عمر المختار', '082823300', 'bankofpalestine@training.local', 'active', '2026-07-26 20:19:49'),
(3, 79, 'شركة جوال', 'شبكات وبرمجيات', 'غزة - الجلاء', '082834000', 'jawwal@training.local', 'active', '2026-07-26 20:19:49'),
(4, 80, 'مركز جلاكسي لتدريب والتطوير', 'فورنت اند', 'خانيونس البلد', '0599995432', 'galaxy@training.local', 'active', '2026-07-27 18:27:15'),
(5, 81, 'مركز شيفرة للتدريب وتطوير', 'frontend', 'غزة الرمال', '0598213451', 'codecenter@training.local', 'active', '2026-07-29 18:16:46'),
(6, 82, 'شركة المستقبل', 'البرمجة', 'غزة الرمال', '0598213451', 'future@training.local', 'active', '2026-08-01 14:14:37'),
(7, 83, 'شركة الامل', 'ويب', 'غزة', '0595338556', 'alamal@training.local', 'active', '2026-08-01 14:36:58'),
(8, 84, 'شركة شيفرة للتدريب وتطوير', 'برمجيات', 'غزة الرمال', '0595338556', 'shifra@training.local', 'active', '2026-08-04 18:00:52'),
(9, 85, 'مركز صافي للتدريب والتطوير', 'لارفيل', 'غزة - الرمال', '0598213451', 'safi@training.local', 'active', '2026-08-09 18:06:44'),
(10, 51, 'شركة الحلول البرمجية الممتازة', NULL, NULL, '0595376453', 'company12@alaqsa.edu.ps', 'active', '2026-08-11 18:36:52'),
(11, 4, 'شركة الحلول البرمجية الممتازة', 'قطاع خاص - تكنولوجيا المعلومات', 'غزة - الرمال - شارع عمر المختار', '0599000004', 'contact@techsolutions.ps', 'active', '2026-08-11 18:36:59'),
(12, NULL, 'شركة النجوم للتدريب والتطوير', 'برمجيات', 'غزة - الرمال', '0591234567', NULL, 'active', '2026-08-12 16:51:34'),
(13, 67, 'شركة نجوم للتدريب وتطوير', NULL, NULL, '0595376453', 'start123@alaqsa.edu.ps', 'active', '2026-08-12 16:56:22'),
(14, NULL, 'مركز السلام 2', 'تطوير الويب', 'غزة - الرمال', '0591234567', NULL, 'active', '2026-08-13 16:45:05'),
(15, 69, 'شركة السلام 2', NULL, NULL, NULL, 'salam2@alaqsa.edu.ps', 'active', '2026-08-13 16:51:55'),
(16, 73, 'شركة الاتصالات الفلسطنية (بالتل)', NULL, 'غزة - الرمال', '0598833447', 'info@alaqsa.edu.ps', 'active', '2026-08-14 16:26:04'),
(17, 75, 'شركة المستقبل للتقنية والتدريب', 'تكنولوجيا المعلومات وتطوير البرمجيات', 'غزة - الرمال', '0597654321', 'future.company@alaqsa.edu.ps', 'active', '2026-08-15 20:11:26');

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(30) NOT NULL,
  `course_name` varchar(150) NOT NULL,
  `credit_hours` int(11) NOT NULL DEFAULT 3,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`, `credit_hours`, `is_active`, `created_at`) VALUES
(1, 'COMP301', 'تدريب ميداني 1', 3, 1, '2026-08-06 23:35:23'),
(2, 'COMP302', 'تدريب ميداني 2', 3, 1, '2026-08-06 23:35:23'),
(3, 'COMP303', 'مشروع تطبيقي', 3, 1, '2026-08-06 23:35:23'),
(4, 'COMP304', 'مهارات مهنية', 2, 1, '2026-08-06 23:35:23'),
(5, 'COMP305', 'تطبيقات عملية', 3, 1, '2026-08-06 23:35:23');

-- --------------------------------------------------------

--
-- بنية الجدول `course_offerings`
--

CREATE TABLE `course_offerings` (
  `offering_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `course_offerings`
--

INSERT INTO `course_offerings` (`offering_id`, `course_id`, `semester_id`, `is_active`, `created_at`) VALUES
(2, 3, 2, 1, '2026-08-07 23:50:40'),
(5, 4, 1, 1, '2026-08-07 23:50:40'),
(6, 4, 4, 1, '2026-08-07 23:50:40'),
(7, 5, 4, 1, '2026-08-07 23:50:40'),
(8, 1, 2, 1, '2026-08-08 00:07:29'),
(9, 2, 1, 1, '2026-08-08 00:07:29'),
(2, 3, 2, 1, '2026-08-07 23:50:40'),
(5, 4, 1, 1, '2026-08-07 23:50:40'),
(6, 4, 4, 1, '2026-08-07 23:50:40'),
(7, 5, 4, 1, '2026-08-07 23:50:40'),
(8, 1, 2, 1, '2026-08-08 00:07:29'),
(9, 2, 1, 1, '2026-08-08 00:07:29');

-- --------------------------------------------------------

--
-- بنية الجدول `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `email_verifications`
--

CREATE TABLE `email_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `evaluations`
--

CREATE TABLE `evaluations` (
  `evaluation_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT 1,
  `supervisor_id` int(11) DEFAULT NULL,
  `institution_id` int(11) DEFAULT NULL,
  `attendance_score` decimal(5,2) NOT NULL,
  `performance_score` decimal(5,2) NOT NULL,
  `skills_score` decimal(5,2) NOT NULL,
  `commitment_score` decimal(5,2) NOT NULL,
  `total_score` decimal(5,2) NOT NULL,
  `comments` text DEFAULT NULL,
  `evaluation_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `workflow_status` enum('draft','sent_to_supervisor','sent_to_admission') NOT NULL DEFAULT 'draft',
  `sent_to_supervisor_at` datetime DEFAULT NULL,
  `sent_to_admission_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `evaluations`
--

INSERT INTO `evaluations` (`evaluation_id`, `student_id`, `course_id`, `supervisor_id`, `institution_id`, `attendance_score`, `performance_score`, `skills_score`, `commitment_score`, `total_score`, `comments`, `evaluation_date`, `created_at`, `workflow_status`, `sent_to_supervisor_at`, `sent_to_admission_at`) VALUES
(2, 1, 1, 1, NULL, 0.00, 0.00, 0.00, 0.00, 90.00, 'ملتزم', '2026-08-16', '2026-08-08 14:19:31', 'sent_to_admission', NULL, '2026-08-16 22:04:21'),
(3, 2, 1, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 90.00, '', '0000-00-00', '2026-08-09 16:54:21', 'draft', NULL, NULL),
(5, 33, 1, NULL, 1, 23.00, 24.00, 22.00, 25.00, 94.00, '', '2026-08-11', '2026-08-11 16:16:54', 'draft', NULL, NULL),
(6, 40, 1, NULL, 2, 22.00, 20.00, 22.00, 20.00, 84.00, '', '2026-08-14', '2026-08-14 13:30:51', 'sent_to_supervisor', '2026-08-14 16:31:00', NULL),
(7, 39, 1, 4, NULL, 0.00, 0.00, 0.00, 0.00, 88.00, '', '2026-08-14', '2026-08-14 14:08:41', 'sent_to_admission', NULL, '2026-08-14 17:08:51'),
(8, 40, 1, 4, NULL, 0.00, 0.00, 0.00, 0.00, 90.00, '', '2026-08-14', '2026-08-14 14:09:22', 'sent_to_admission', NULL, '2026-08-14 17:09:26'),
(9, 24, 1, 2, NULL, 0.00, 0.00, 0.00, 0.00, 85.00, 'أداء جيد والتزام واضح بمتطلبات التدريب الميداني', '2026-08-16', '2026-08-15 21:50:26', 'draft', NULL, NULL),
(10, 37, 1, NULL, 4, 25.00, 20.00, 24.00, 21.00, 90.00, 'ملتزم', '2026-08-16', '2026-08-16 09:22:37', 'sent_to_supervisor', '2026-08-16 12:33:04', NULL),
(11, 1, 1, NULL, 4, 25.00, 24.00, 23.00, 22.00, 94.00, 'ملتزم', '2026-08-16', '2026-08-16 19:12:02', 'sent_to_supervisor', '2026-08-16 22:14:19', NULL),
(12, 34, 1, 1, NULL, 0.00, 0.00, 0.00, 0.00, 88.00, 'أداء جيد والتزام بمتطلبات التدريب الميداني', '2026-08-17', '2026-08-16 21:20:17', 'sent_to_admission', NULL, '2026-08-17 00:21:24'),
(13, 34, 1, NULL, 2, 25.00, 24.00, 22.00, 22.00, 93.00, '', '2026-08-16', '2026-08-16 21:26:54', 'sent_to_supervisor', '2026-08-17 00:27:00', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `field_visits`
--

CREATE TABLE `field_visits` (
  `visit_id` int(11) NOT NULL,
  `supervisor_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `status` enum('upcoming','completed') DEFAULT 'upcoming',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `field_visits`
--

INSERT INTO `field_visits` (`visit_id`, `supervisor_id`, `student_id`, `visit_date`, `visit_time`, `status`, `notes`, `created_at`) VALUES
(1, 5, 41, '2026-08-20', '00:00:00', 'upcoming', 'زيارة', '2026-08-15 21:04:21'),
(2, 5, 41, '2026-08-20', '00:00:00', 'upcoming', 'زيارة', '2026-08-15 21:05:32'),
(3, 5, 41, '2026-08-21', '12:00:00', 'upcoming', 'زيارة', '2026-08-15 21:28:15'),
(4, 2, 24, '2026-08-16', '13:00:00', 'upcoming', 'زيارة', '2026-08-15 22:10:05'),
(5, 2, 24, '2026-08-20', '14:00:00', 'upcoming', NULL, '2026-08-15 22:13:17'),
(6, 2, 24, '2026-08-17', '13:00:00', 'upcoming', NULL, '2026-08-15 22:29:52'),
(7, 2, 24, '2026-08-21', '14:00:00', 'upcoming', NULL, '2026-08-15 22:33:12');

-- --------------------------------------------------------

--
-- بنية الجدول `institutions`
--

CREATE TABLE `institutions` (
  `institution_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `institution_name` varchar(150) NOT NULL,
  `institution_type` varchar(50) NOT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `institutions`
--

INSERT INTO `institutions` (`institution_id`, `user_id`, `institution_name`, `institution_type`, `registration_number`, `address`, `phone`, `email`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'شركة الحلول البرمجية الممتازة', 'قطاع خاص - تكنولوجيا المعلومات', 'REG-2024-998', 'غزة - الرمال - شارع عمر المختار', '0599000004', 'contact@techsolutions.ps', 'شركة متخصصة في تطوير أنظمة إدارة المؤسسات والحلول البرمجية الذكية.', 'approved', '2026-07-25 15:54:04', '2026-07-25 15:54:04'),
(2, 73, 'شركة الاتصالات الفلسطنية (بالتل)', 'قطاع خاص', NULL, 'غير محدد', '0000000000', 'info@alaqsa.edu.ps', 'تم إنشاؤها تلقائياً لربط سجلات الحضور/التقييم بالمؤسسة', 'approved', '2026-08-14 13:29:24', '2026-08-14 13:29:24'),
(3, 75, 'شركة المستقبل للتقنية والتدريب', 'قطاع خاص', NULL, 'غير محدد', '0000000000', 'future.company@alaqsa.edu.ps', 'تم إنشاؤها تلقائياً لربط سجلات الحضور/التقييم بالمؤسسة', 'approved', '2026-08-15 17:51:26', '2026-08-15 17:51:26'),
(4, 51, 'شركة الحلول البرمجية الممتازة', 'قطاع خاص', NULL, 'غير محدد', '0595376453', 'company12@alaqsa.edu.ps', 'تم إنشاؤها تلقائياً لربط سجلات الحضور/التقييم بالمؤسسة', 'approved', '2026-08-16 09:03:14', '2026-08-16 09:03:14');

-- --------------------------------------------------------

--
-- بنية الجدول `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `messages`
--

INSERT INTO `messages` (`message_id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`) VALUES
(1, 4, 38, '1234', 0, '2026-08-04 12:57:18'),
(2, 73, 72, 'يرجى مراجعة المؤسسة لظرف طارئ', 1, '2026-08-14 13:31:40'),
(3, 51, 5, 'يرجى الالتزام بمواعيد التدريب المحددة، وتحديث المهام المطلوبة بشكل دوري. مع تمنياتنا لكم بالتوفيق', 1, '2026-08-16 17:46:07');

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 50, 'تقييم جديد من جهة التدريب', 'وصلك تقييم مؤسسة التدريب للطالب: تالا محمود اغا. يرجى مراجعته وإكمال تقييمك ثم إرساله للقبول والتسجيل.', 'evaluation', 0, '2026-08-14 13:31:00'),
(2, 1, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: امير محمد احمد. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:08:51'),
(3, 6, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: امير محمد احمد. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:08:51'),
(4, 7, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: امير محمد احمد. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:08:51'),
(5, 45, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: امير محمد احمد. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:08:51'),
(6, 1, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: تالا محمود اغا. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:09:26'),
(7, 6, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: تالا محمود اغا. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:09:26'),
(8, 7, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: تالا محمود اغا. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:09:26'),
(9, 45, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: تالا محمود اغا. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-14 14:09:26'),
(10, 2, 'زيارة ميدانية مجدولة', 'تمت جدولة زيارة ميدانية بتاريخ 2026-08-17 الساعة 13:00.', 'visit', 1, '2026-08-15 22:29:52'),
(11, 2, 'زيارة ميدانية مجدولة', 'تمت جدولة زيارة ميدانية بتاريخ 2026-08-21 الساعة 14:00.', 'visit', 0, '2026-08-15 22:33:12'),
(12, 1, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: نور وادي. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 19:04:21'),
(13, 6, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: نور وادي. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 19:04:21'),
(14, 7, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: نور وادي. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 19:04:21'),
(15, 45, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: نور وادي. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 19:04:21'),
(16, 3, 'تقييم جديد من جهة التدريب', 'وصلك تقييم مؤسسة التدريب للطالب: نور وادي. يرجى مراجعته وإكمال تقييمك ثم إرساله للقبول والتسجيل.', 'evaluation', 0, '2026-08-16 19:14:19'),
(17, 1, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: عبير حسن الخياط. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 21:21:24'),
(18, 6, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: عبير حسن الخياط. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 21:21:24'),
(19, 7, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: عبير حسن الخياط. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 21:21:24'),
(20, 45, 'تقييم تدريب ميداني من المشرف', 'وصلك تقييم المشرف الأكاديمي للطالب: عبير حسن الخياط. راجع صفحة تقييمات التدريب الميداني.', 'evaluation', 0, '2026-08-16 21:21:24'),
(21, 3, 'تقييم جديد من جهة التدريب', 'وصلك تقييم مؤسسة التدريب للطالب: عبير حسن الخياط. يرجى مراجعته وإكمال تقييمك ثم إرساله للقبول والتسجيل.', 'evaluation', 0, '2026-08-16 21:27:00');

-- --------------------------------------------------------

--
-- بنية الجدول `opportunities`
--

CREATE TABLE `opportunities` (
  `opportunity_id` int(11) NOT NULL,
  `institution_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `required_skills` text DEFAULT NULL,
  `available_slots` int(11) NOT NULL DEFAULT 1,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('open','closed','cancelled') NOT NULL DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `opportunities`
--

INSERT INTO `opportunities` (`opportunity_id`, `institution_id`, `title`, `description`, `required_skills`, `available_slots`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'تدريب مبرمج شبكات وأنظمة إدارة ومواقع', 'فرصة تدريب ميداني شاملة لتطوير أنظمة إدارة المؤسسات باستخدام PHP, MySQL, و Bootstrap', 'PHP, MySQL, HTML5, CSS3, JavaScript', 3, '2026-08-01', '2026-11-01', 'open', '2026-07-25 15:54:05', '2026-07-25 15:54:05');

-- --------------------------------------------------------

--
-- بنية الجدول `password_resets`
--

CREATE TABLE `password_resets` (
  `reset_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `semesters`
--

CREATE TABLE `semesters` (
  `semester_id` int(11) NOT NULL,
  `semester_name` varchar(100) NOT NULL,
  `academic_year` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_current` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `semesters`
--

INSERT INTO `semesters` (`semester_id`, `semester_name`, `academic_year`, `start_date`, `end_date`, `is_current`, `created_at`) VALUES
(1, 'الفصل الثاني - 2025/2026', '2025/2026', '2026-03-21', '2026-08-21', 1, '2026-07-26 18:10:48');

-- --------------------------------------------------------

--
-- بنية الجدول `skills`
--

CREATE TABLE `skills` (
  `skill_id` int(11) NOT NULL,
  `skill_name` varchar(100) NOT NULL,
  `skill_category` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `skills`
--

INSERT INTO `skills` (`skill_id`, `skill_name`, `skill_category`, `description`, `created_at`) VALUES
(1, 'PHP & MVC Architecture', 'Technical', 'إتقان برمجة الكائنات OOP ونمط Architecture MVC باستخدام PHP 8', '2026-07-25 15:54:05'),
(2, 'MySQL Database Design', 'Technical', 'تصميم قواعد البيانات العلاقية وكتابة الاستعلامات المعقدة وتحسين الأداء', '2026-07-25 15:54:05'),
(3, 'Bootstrap 5 & Frontend', 'Technical', 'تطوير واجهات المستخدم المتجاوبة بالكامل بدعم RTL', '2026-07-25 15:54:05'),
(4, 'JavaScript & Fetch API', 'Technical', 'التفاعل مع السيرفر وبناء واجهات ديناميكية عبر AJAX', '2026-07-25 15:54:05'),
(5, 'Data Analysis & BI', 'Analytical', 'تحليل البيانات وإعداد تقارير دعم اتخاذ القرار الإداري', '2026-07-25 15:54:05'),
(6, 'Cybersecurity Basics', 'Technical', 'حماية التطبيقات من ثغرات SQLi, XSS, و CSRF', '2026-07-25 15:54:05');

-- --------------------------------------------------------

--
-- بنية الجدول `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_number` varchar(255) DEFAULT NULL,
  `academic_major` varchar(100) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `gpa` decimal(3,2) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `training_status` enum('not_started','seeking','training','completed') NOT NULL DEFAULT 'not_started',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `specialization_id` int(11) DEFAULT NULL,
  `university_number` varchar(50) DEFAULT NULL,
  `national_id` varchar(50) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `completed_hours` int(11) DEFAULT 0,
  `academic_level` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `student_number`, `academic_major`, `academic_year`, `gpa`, `phone`, `address`, `training_status`, `created_at`, `updated_at`, `specialization_id`, `university_number`, `national_id`, `gender`, `completed_hours`, `academic_level`, `status`) VALUES
(1, 5, '20221234', 'نظم المعلومات الإدارية', '2025/2026', 9.99, '0599000005', NULL, 'training', '2026-07-25 15:54:04', '2026-08-16 19:40:40', NULL, '20221234', NULL, 'male', 0, NULL, 'active'),
(2, 8, 'TEMP_2', '', '', NULL, NULL, NULL, 'not_started', '2026-07-31 14:38:55', '2026-08-03 14:14:11', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(9, 26, 'TEMP_9', '', '', NULL, NULL, NULL, 'not_started', '2026-07-31 16:10:32', '2026-08-03 14:14:11', NULL, NULL, NULL, 'male', 121, 'الرابع', 'active'),
(10, 27, 'TEMP_10', '', '', NULL, '0599995432', NULL, 'training', '2026-07-31 16:11:42', '2026-08-18 21:30:16', 1, '00000000', NULL, 'male', 0, 'السنة الأولى', 'active'),
(11, 30, 'TEMP_11', '', '', NULL, '0595376453', NULL, 'not_started', '2026-08-01 11:12:11', '2026-08-03 14:14:11', 1, '00000000', NULL, 'male', 0, 'السنة الأولى', 'active'),
(18, 38, '2301200806', 'نظم المعلومات الإدارية', 'السنة الرابعة', NULL, NULL, NULL, 'training', '2026-08-03 14:24:47', '2026-08-03 14:24:47', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(19, 43, '', '', '', NULL, '0599995432', NULL, 'not_started', '2026-08-07 13:30:28', '2026-08-07 13:30:28', 1, '00000000', NULL, 'male', 0, 'السنة الأولى', 'active'),
(20, 48, '12023456', 'غير محدد', 'الرابع', NULL, '0595338556', 'غزة', 'not_started', '2026-08-08 13:19:21', '2026-08-08 13:19:21', NULL, '12023456', '915222841', 'male', 121, 'الرابع', 'active'),
(24, 49, NULL, '', '', NULL, NULL, NULL, 'training', '2026-08-09 15:05:53', '2026-08-18 21:25:20', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(25, 52, NULL, '', '', NULL, '0599995432', NULL, 'not_started', '2026-08-10 14:44:59', '2026-08-10 14:44:59', 1, '00000000', NULL, 'male', 0, 'السنة الأولى', 'active'),
(26, 53, '1230124566', '', '', NULL, '0595376453', NULL, 'not_started', '2026-08-10 15:23:31', '2026-08-10 15:43:56', 1, NULL, NULL, 'male', 0, 'السنة الأولى', 'active'),
(27, 54, '1230123412', '', '', NULL, '0598213451', NULL, 'not_started', '2026-08-10 15:45:47', '2026-08-10 15:45:47', 1, '1230123412', NULL, 'male', 0, 'السنة الأولى', 'active'),
(28, 55, '1230123413', '', '', NULL, '0599000005', NULL, 'not_started', '2026-08-10 15:51:34', '2026-08-10 15:51:34', 3, '1230123413', NULL, 'male', 0, 'السنة الأولى', 'active'),
(29, 56, '1230123414', '', '', NULL, NULL, NULL, 'not_started', '2026-08-10 16:18:35', '2026-08-10 16:33:39', 1, '1230123414', NULL, 'male', 0, 'السنة الأولى', 'active'),
(33, 60, '230120078', 'نظم المعلومات الإدارية', 'غير محدد', NULL, NULL, NULL, 'training', '2026-08-11 16:08:11', '2026-08-11 16:08:11', NULL, '230120078', NULL, NULL, 0, NULL, 'active'),
(34, 61, '2301200901', 'نظم المعلومات الإدارية', 'السنة الأولى', NULL, '0591234567', NULL, 'not_started', '2026-08-12 11:42:31', '2026-08-12 11:42:31', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(35, 62, '1230120086', 'نظم المعلومات الادارية', 'غير محدد', NULL, '0599995432', 'غزة _ الرمال', 'not_started', '2026-08-12 12:49:02', '2026-08-12 12:49:02', NULL, '1230120086', NULL, 'male', 121, 'الرابع', 'active'),
(37, 64, '123003456', 'نظم المعلومات الإدارية', 'غير محدد', NULL, NULL, NULL, 'training', '2026-08-12 13:21:26', '2026-08-12 13:21:26', NULL, '123003456', NULL, NULL, 0, NULL, 'active'),
(38, 68, '123008907', 'نظم المعلومات الإدارية', 'السنة الأولى', NULL, '0595376453', NULL, 'not_started', '2026-08-13 13:22:23', '2026-08-13 13:22:23', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(39, 70, '1203459879', 'نظم المعلومات الإدارية', '', NULL, NULL, NULL, 'not_started', '2026-08-13 15:40:37', '2026-08-13 15:41:35', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(40, 72, '2301200807', 'نظم المعلومات الإدارية', 'السنة الأولى', NULL, '0595376453', NULL, 'training', '2026-08-14 12:53:08', '2026-08-14 13:21:12', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(41, 76, '2301200999', 'نظم المعلومات الإدارية', '', NULL, NULL, NULL, 'training', '2026-08-15 17:24:02', '2026-08-15 21:34:32', NULL, NULL, NULL, NULL, 0, NULL, 'active'),
(44, 87, '2301200900', 'نظم المعلومات الإدارية', 'السنة الأولى', NULL, '0598765432', NULL, 'training', '2026-08-18 21:36:14', '2026-08-18 21:43:15', NULL, NULL, NULL, NULL, 0, NULL, 'active');

-- --------------------------------------------------------

--
-- بنية الجدول `student_courses`
--

CREATE TABLE `student_courses` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','completed','dropped') DEFAULT 'active',
  `final_grade` decimal(5,2) DEFAULT NULL,
  `grade_letter` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `student_courses`
--

INSERT INTO `student_courses` (`enrollment_id`, `student_id`, `course_id`, `semester_id`, `semester`, `enrollment_date`, `status`, `final_grade`, `grade_letter`) VALUES
(2, 1, 2, 1, '2025-2026-2', '2026-08-08 14:06:55', 'completed', 92.00, 'A'),
(3, 1, 1, 1, '1', '2026-08-08 14:19:31', 'completed', 95.00, 'A'),
(4, 18, 2, 1, '1', '2026-08-11 15:31:49', 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `student_skills`
--

CREATE TABLE `student_skills` (
  `student_skill_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `skill_level` enum('beginner','intermediate','advanced','expert') NOT NULL DEFAULT 'intermediate',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `student_skills`
--

INSERT INTO `student_skills` (`student_skill_id`, `student_id`, `skill_id`, `skill_level`, `created_at`) VALUES
(1, 1, 1, 'advanced', '2026-07-25 15:54:05'),
(2, 1, 2, 'advanced', '2026-07-25 15:54:05'),
(3, 1, 3, 'expert', '2026-07-25 15:54:05'),
(4, 1, 4, 'intermediate', '2026-07-25 15:54:05'),
(5, 1, 5, 'advanced', '2026-07-25 15:54:05');

-- --------------------------------------------------------

--
-- بنية الجدول `supervisors`
--

CREATE TABLE `supervisors` (
  `supervisor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `department` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `supervisors`
--

INSERT INTO `supervisors` (`supervisor_id`, `user_id`, `department`, `specialization`, `created_at`) VALUES
(1, 3, 'قسم نظم المعلومات الإدارية والتجارية المعاصرة', 'إدارة وتطوير الأنظمة البرمجية', '2026-07-25 15:54:04'),
(2, 2, '', '', '2026-08-04 15:55:41'),
(4, 50, '', '', '2026-08-10 14:50:08'),
(5, 74, '', '', '2026-08-15 17:06:55');

-- --------------------------------------------------------

--
-- بنية الجدول `supervisor_notification_settings`
--

CREATE TABLE `supervisor_notification_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `email_notif` tinyint(1) NOT NULL DEFAULT 1,
  `visit_notif` tinyint(1) NOT NULL DEFAULT 1,
  `request_notif` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `supervisor_notification_settings`
--

INSERT INTO `supervisor_notification_settings` (`id`, `user_id`, `email_notif`, `visit_notif`, `request_notif`, `updated_at`) VALUES
(1, 2, 1, 1, 1, '2026-08-15 22:17:38');

-- --------------------------------------------------------

--
-- بنية الجدول `surveys`
--

CREATE TABLE `surveys` (
  `survey_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `target_role` enum('student','supervisor','institution','all') NOT NULL DEFAULT 'student',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `survey_answers`
--

CREATE TABLE `survey_answers` (
  `answer_id` int(11) NOT NULL,
  `survey_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `answer_text` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `survey_questions`
--

CREATE TABLE `survey_questions` (
  `question_id` int(11) NOT NULL,
  `survey_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('text','rating','multiple_choice') NOT NULL,
  `order_number` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `system_settings`
--

INSERT INTO `system_settings` (`setting_id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'system_name', 'نظام إدارة التدريب الميداني الذكي', '2026-07-25 15:54:05'),
(2, 'university_name', 'جامعة الأقصى', '2026-07-25 15:54:05'),
(3, 'faculty_name', 'كلية الإدارة والتمويل', '2026-07-25 15:54:05'),
(4, 'department_name', 'قسم نظم المعلومات الإدارية والتجارية المعاصرة', '2026-07-25 15:54:05'),
(5, 'current_academic_year', '2025/2026', '2026-07-25 15:54:05'),
(6, 'allow_student_registration', '1', '2026-07-25 15:54:05'),
(7, 'max_training_applications', '3', '2026-07-25 15:54:05');

-- --------------------------------------------------------

--
-- بنية الجدول `tasks`
--

CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL,
  `institution_id` int(11) DEFAULT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `tasks`
--

INSERT INTO `tasks` (`task_id`, `institution_id`, `student_id`, `title`, `description`, `due_date`, `status`, `created_at`) VALUES
(1, 1, 1, 'تحليل البيانات', '', '2026-08-07', 'completed', '2026-08-03 15:45:41'),
(2, 1, 1, 'تحليل البيانات', '', '2026-08-07', 'pending', '2026-08-03 15:45:41'),
(3, 1, 18, 'تحليل متطلبات', '', '2026-08-04', 'pending', '2026-08-03 16:01:10'),
(4, 1, 33, 'تحليل بيانات api', '', '2026-08-13', 'pending', '2026-08-11 16:16:02'),
(5, 2, 40, 'لوحات تحكم', 'انجاز واجهات لوحات التحكم الثلاثة للمشروع مكتبة طالب', '2026-08-20', 'completed', '2026-08-14 13:29:24'),
(6, 3, 41, 'تحليل متطلبات نظام', 'تحليل متطلبات النظام وتحديد الوظائف الأساسية وإعداد تقرير مختصر بالنتائج', '2026-08-20', 'completed', '2026-08-15 19:03:06'),
(7, 4, 37, 'إعداد تقرير التدريب الأسبوعي', 'إعداد تقرير مختصر عن الأعمال التي تم تنفيذها خلال الأسبوع.', '2026-08-20', 'pending', '2026-08-16 09:05:28');

-- --------------------------------------------------------

--
-- بنية الجدول `training_assignments`
--

CREATE TABLE `training_assignments` (
  `assignment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `status` enum('pending','active','completed','cancelled') DEFAULT 'active',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `training_assignments`
--

INSERT INTO `training_assignments` (`assignment_id`, `student_id`, `company_id`, `supervisor_id`, `status`, `start_date`, `end_date`, `created_at`) VALUES
(4, 18, 13, 1, 'active', '2026-08-19', NULL, '2026-08-04 15:57:03'),
(17, 19, 6, 1, 'active', NULL, NULL, '2026-08-07 14:24:13'),
(19, 24, 9, 2, 'active', '2026-08-19', NULL, '2026-08-09 15:05:53'),
(20, 25, 3, 4, 'active', NULL, NULL, '2026-08-10 14:50:08'),
(22, 18, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(23, 10, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(24, 2, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(25, 9, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(26, 11, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(27, 1, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(28, 24, 11, NULL, 'active', NULL, NULL, '2026-08-11 16:06:54'),
(29, 33, 11, NULL, 'active', '0026-02-19', '2027-02-12', '2026-08-11 16:08:11'),
(31, 37, 10, NULL, 'active', '2026-09-11', '2027-02-11', '2026-08-12 13:21:26'),
(32, 34, 16, 1, 'pending', '2026-08-15', NULL, '2026-08-13 15:38:13'),
(33, 39, 3, 4, 'pending', '2026-08-19', NULL, '2026-08-13 15:41:53'),
(34, 40, 1, 4, 'active', '2026-08-15', NULL, '2026-08-14 12:53:26'),
(35, 40, 16, NULL, 'active', '2026-08-15', '2026-12-15', '2026-08-14 13:27:11'),
(36, 1, 10, 1, 'pending', '2026-08-17', NULL, '2026-08-14 22:24:20'),
(37, 41, 17, 5, 'active', '2026-08-15', NULL, '2026-08-15 17:26:35'),
(38, 10, 3, NULL, 'active', '2026-08-18', '2026-08-30', '2026-08-18 21:30:16'),
(40, 44, 7, 5, 'active', '2026-08-20', NULL, '2026-08-18 21:39:32');

-- --------------------------------------------------------

--
-- بنية الجدول `training_officers`
--

CREATE TABLE `training_officers` (
  `officer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `department` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `training_officers`
--

INSERT INTO `training_officers` (`officer_id`, `user_id`, `department`, `phone`, `created_at`) VALUES
(1, 2, 'قسم نظم المعلومات الإدارية والتجارية المعاصرة', '0599000002', '2026-07-25 15:54:04');

-- --------------------------------------------------------

--
-- بنية الجدول `training_opportunities`
--

CREATE TABLE `training_opportunities` (
  `opportunity_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `slots` int(11) DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `seats` int(11) DEFAULT 1,
  `department` varchar(100) DEFAULT NULL,
  `status` enum('open','closed','pending') DEFAULT 'open',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `training_opportunities`
--

INSERT INTO `training_opportunities` (`opportunity_id`, `company_id`, `specialization`, `slots`, `title`, `description`, `seats`, `department`, `status`, `created_at`) VALUES
(1, 16, 'عام', 1, 'تدريب برمجة وتطوير الويب', 'تدريب عملي على تطوير تطبيقات الويب باستخدام PHP و Laravel', 5, 'تكنولوجيا المعلومات', 'open', '2026-07-26 20:23:31'),
(2, 2, 'عام', 1, 'تدريب الدعم الفني والشبكات', 'إدارة الشبكات والسيرفرات وحل المشكلات الفنية', 3, 'الاتصالات', 'open', '2026-07-26 20:23:31'),
(3, 3, 'عام', 1, 'تدريب التحليل المالي والأنظمة', 'إدارة البيانات المالية والأنظمة البنكية', 2, 'المحاسبة والمالية', 'open', '2026-07-26 20:23:31'),
(4, 16, 'عام', 1, 'تدريب برمجة وتطوير الويب', 'تدريب عملي على تطوير تطبيقات الويب باستخدام PHP و Laravel', 5, 'تكنولوجيا المعلومات', 'open', '2026-07-26 20:23:31'),
(5, 2, 'عام', 1, 'تدريب الدعم الفني والشبكات', 'إدارة الشبكات والسيرفرات وحل المشكلات الفنية', 3, 'الاتصالات', 'open', '2026-07-26 20:23:31'),
(6, 3, 'عام', 1, 'تدريب التحليل المالي والأنظمة', 'إدارة البيانات المالية والأنظمة البنكية', 2, 'المحاسبة والمالية', 'open', '2026-07-26 20:23:31'),
(7, 16, 'عام', 1, 'تدريب برمجة وتطوير الويب', 'تدريب عملي على تطوير تطبيقات الويب باستخدام PHP و Laravel', 5, 'تكنولوجيا المعلومات', 'closed', '2026-07-26 20:23:35'),
(8, 2, 'عام', 1, 'تدريب الدعم الفني والشبكات', 'إدارة الشبكات والسيرفرات وحل المشكلات الفنية', 3, 'الاتصالات', 'open', '2026-07-26 20:23:35'),
(9, 3, 'عام', 1, 'تدريب التحليل المالي والأنظمة', 'إدارة البيانات المالية والأنظمة البنكية', 2, 'المحاسبة والمالية', 'open', '2026-07-26 20:23:35'),
(10, 6, 'عام', 1, 'تطوير الويب', NULL, 1, 'تكنولوجيا المعلومات', 'open', '2026-08-01 14:30:34'),
(11, 16, 'الباك اند', 1, 'متدرب في مجال الباك اند', NULL, 1, NULL, 'open', '2026-08-04 18:11:38'),
(12, 15, 'تطبيقات الموبايل', 3, 'تدريب برمجة موبايل', NULL, 1, NULL, 'open', '2026-08-13 16:47:32'),
(13, 17, 'نظم المعلومات الإدارية', 2, 'تدريب تطوير البرمجيات', NULL, 1, NULL, 'open', '2026-08-15 20:20:46'),
(14, 13, 'هندسة برمجيات', 1, 'تدريب تطوير تطبيقات الويب', NULL, 1, NULL, 'open', '2026-08-18 22:56:10'),
(15, 4, 'تطوير الويب', 1, 'تدريب تطوير الويب', NULL, 1, NULL, 'open', '2026-08-19 00:03:41'),
(16, 5, 'Frontend', 1, 'تدريب Frontend وتطوير واجهات', NULL, 1, NULL, 'open', '2026-08-19 00:03:41'),
(17, 7, 'تطوير الويب', 1, 'تدريب تطوير تطبيقات الويب', NULL, 1, NULL, 'open', '2026-08-19 00:03:41'),
(18, 8, 'برمجيات', 1, 'تدريب برمجة وتطوير أنظمة', NULL, 1, NULL, 'open', '2026-08-19 00:03:41'),
(19, 9, 'Laravel / Backend', 1, 'تدريب Laravel وتطوير Backend', NULL, 1, NULL, 'open', '2026-08-19 00:03:41'),
(20, 10, 'هندسة برمجيات', 1, 'تدريب تطوير البرمجيات', NULL, 1, NULL, 'open', '2026-08-19 00:03:41'),
(21, 11, 'تكنولوجيا المعلومات', 1, 'تدريب تطوير الأنظمة والتطبيقات', NULL, 1, NULL, 'open', '2026-08-19 00:03:41');

-- --------------------------------------------------------

--
-- بنية الجدول `training_plans`
--

CREATE TABLE `training_plans` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `week_number` int(11) NOT NULL,
  `tasks` text NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'لم يبدأ بعد',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `training_plans`
--

INSERT INTO `training_plans` (`id`, `student_id`, `week_number`, `tasks`, `notes`, `status`, `created_at`) VALUES
(5, 1, 1, 'التعرف على الهيكل التنظيمي ومهام القسم الإداري.', 'التزام كامل بالمواعيد.', 'مكتمل', '2026-08-05 15:02:04'),
(6, 1, 2, 'المشاركة في تنظيم الأرشيف وإدارة المعاملات اليومية.', 'تطبيق عملي ممتاز.', 'قيد التنفيذ', '2026-08-05 15:02:04'),
(7, 1, 3, 'المساعدة في إعداد التقارير والمراسلات الإدارية.', '-', 'لم يبدأ بعد', '2026-08-05 15:02:04'),
(8, 1, 4, 'تقييم الأداء العام وتقديم مقترحات تطويرية للقسم.', '-', 'لم يبدأ بعد', '2026-08-05 15:02:04'),
(9, 24, 1, 'التعرف على الهيكل التنظيمي ومهام القسم الإداري.', 'التزام كامل بالمواعيد.', 'مكتمل', '2026-08-09 15:08:54'),
(10, 24, 2, 'المشاركة في تنظيم الأرشيف وإدارة المعاملات اليومية.', 'تطبيق عملي ممتاز.', 'قيد التنفيذ', '2026-08-09 15:08:54');

-- --------------------------------------------------------

--
-- بنية الجدول `training_requests`
--

CREATE TABLE `training_requests` (
  `request_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `opportunity_id` int(11) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
  `application_date` date NOT NULL,
  `decision_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `training_requests`
--

INSERT INTO `training_requests` (`request_id`, `student_id`, `company_id`, `opportunity_id`, `supervisor_id`, `status`, `application_date`, `decision_date`, `notes`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 1, 1, 'approved', '2026-08-01', '2026-08-04', '', '2026-07-29 15:14:27', '2026-08-04 13:24:10'),
(5, 18, 1, 1, NULL, 'approved', '2026-08-03', NULL, NULL, '2026-08-03 14:24:47', '2026-08-03 14:24:47'),
(6, 1, 2, 0, 1, 'approved', '2026-08-05', '2026-08-05', '', '2026-08-05 14:06:45', '2026-08-05 15:06:54'),
(7, 1, 2, 0, 1, 'approved', '2026-08-05', '2026-08-05', '', '2026-08-05 14:08:19', '2026-08-05 15:16:39'),
(8, 1, 1, 0, 1, 'approved', '2026-08-05', '2026-08-05', '', '2026-08-05 14:08:47', '2026-08-05 15:16:41'),
(9, 1, 1, 0, 1, 'approved', '2026-08-05', '2026-08-05', '', '2026-08-05 14:09:33', '2026-08-05 15:16:42'),
(10, 1, 1, 0, 1, 'approved', '2026-08-05', '2026-08-05', '', '2026-08-05 14:10:41', '2026-08-05 15:16:43'),
(11, 1, 2, 0, 1, 'approved', '2026-08-05', '2026-08-05', '', '2026-08-05 14:14:45', '2026-08-05 15:16:44'),
(12, 24, 9, 19, 1, 'approved', '2026-08-09', '2026-08-19', 'تم اعتماد كتاب التدريب وتسجيل الطالب بواسطة المؤسسة.', '2026-08-09 15:08:47', '2026-08-18 21:25:20'),
(13, 19, 1, 1, 1, 'approved', '2026-08-10', '2026-08-12', '', '2026-08-10 15:14:21', '2026-08-12 11:52:40'),
(15, 18, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(16, 10, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(17, 2, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(18, 9, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(19, 11, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(20, 1, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(21, 24, 11, 0, NULL, 'approved', '2026-08-11', NULL, 'ربط تاريخي من سجلات الحضور', '2026-08-11 16:06:55', '2026-08-11 16:06:55'),
(22, 33, 11, NULL, NULL, 'approved', '2026-08-11', '2026-08-11', 'تمت الإضافة من لوحة المؤسسة | مشرف: محمد احمد', '2026-08-11 16:08:11', '2026-08-11 16:08:11'),
(23, 34, 7, 0, 4, 'approved', '2026-08-12', '2026-08-12', '', '2026-08-12 11:55:12', '2026-08-12 11:55:53'),
(24, 37, 10, NULL, NULL, 'approved', '2026-08-12', '2026-08-12', 'تمت الإضافة من لوحة المؤسسة', '2026-08-12 13:21:26', '2026-08-12 13:21:26'),
(25, 24, 12, 0, NULL, 'rejected', '2026-08-12', '2026-08-16', 'م. احمد قنن', '2026-08-12 13:55:42', '2026-08-16 20:20:53'),
(26, 38, 1, 1, NULL, 'approved', '2026-08-13', '2026-08-16', 'م. احمد قنن', '2026-08-13 13:26:51', '2026-08-16 19:42:07'),
(27, 40, 16, NULL, NULL, 'approved', '2026-08-14', '2026-08-14', 'تم اختيار الطالب من قائمة طلاب النظام بواسطة المؤسسة', '2026-08-14 13:27:11', '2026-08-14 13:27:11'),
(28, 1, 10, NULL, NULL, 'approved', '2026-08-15', '2026-08-15', 'تم اعتماد كتاب التدريب وتسجيل الطالب بواسطة المؤسسة.', '2026-08-14 22:31:47', '2026-08-14 22:31:47'),
(29, 41, 17, 13, NULL, 'approved', '2026-08-15', '2026-08-15', 'تم اعتماد كتاب التدريب وتسجيل الطالب بواسطة المؤسسة.', '2026-08-15 18:58:32', '2026-08-15 18:58:32'),
(30, 18, 13, 14, NULL, 'approved', '2026-08-19', '2026-08-19', 'تم اعتماد كتاب التدريب وتسجيل الطالب بواسطة المؤسسة.', '2026-08-18 21:16:53', '2026-08-18 21:16:53'),
(31, 10, 3, NULL, NULL, 'approved', '2026-08-19', '2026-08-19', 'تم اختيار الطالب من قائمة طلاب النظام بواسطة المؤسسة', '2026-08-18 21:30:16', '2026-08-18 21:30:16'),
(32, 44, 7, 17, NULL, 'approved', '2026-08-19', '2026-08-19', 'تم اعتماد كتاب التدريب وتسجيل الطالب بواسطة المؤسسة.', '2026-08-18 21:43:15', '2026-08-18 21:43:15');

-- --------------------------------------------------------

--
-- بنية الجدول `training_student_company`
--

CREATE TABLE `training_student_company` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `specialization` varchar(255) NOT NULL,
  `training_start_date` date NOT NULL,
  `company_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `opportunity_id` int(11) DEFAULT NULL,
  `opportunity_title` varchar(255) DEFAULT NULL,
  `supervisor_id` int(11) NOT NULL,
  `supervisor_message` text DEFAULT NULL,
  `training_hours` int(11) NOT NULL DEFAULT 120,
  `institution_letter_path` varchar(500) DEFAULT NULL,
  `status` enum('pending','active','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `training_student_company`
--

INSERT INTO `training_student_company` (`id`, `student_id`, `student_number`, `student_name`, `specialization`, `training_start_date`, `company_id`, `company_name`, `opportunity_id`, `opportunity_title`, `supervisor_id`, `supervisor_message`, `training_hours`, `institution_letter_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 20, '12023456', 'كريم ابراهيم', 'نظم المعلومات الإدارية', '2026-08-14', 3, 'شركة جوال', 3, 'تدريب التحليل المالي والأنظمة', 1, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_20_1786663571.png', 'active', '2026-08-13 20:26:11', '2026-08-13 20:26:11'),
(2, 40, '2301200807', 'تالا محمود اغا', 'نظم المعلومات الإدارية', '2026-08-15', 1, 'شركة الاتصالات الفلسطينية (بالتل)', 11, 'متدرب في مجال الباك اند', 4, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_40_1786713672.pdf', 'active', '2026-08-14 13:21:12', '2026-08-14 13:21:12'),
(3, 18, '2301200806', 'ola saad', 'نظم المعلومات الإدارية', '2026-08-19', 13, 'شركة نجوم للتدريب وتطوير', 14, 'تدريب تطوير تطبيقات الويب', 1, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_18_1787087675.png', 'active', '2026-08-14 22:04:35', '2026-08-18 21:16:53'),
(4, 34, '2301200901', 'عبير حسن الخياط', 'نظم المعلومات الإدارية', '2026-08-15', 16, 'شركة الاتصالات الفلسطنية (بالتل)', NULL, NULL, 1, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_34_1786746089.png', 'pending', '2026-08-14 22:21:29', '2026-08-14 22:21:29'),
(5, 1, '20221234', 'نور وادي', 'نظم المعلومات الإدارية', '2026-08-17', 10, 'شركة الحلول البرمجية الممتازة', NULL, NULL, 1, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_1_1786914271.png', 'pending', '2026-08-14 22:24:20', '2026-08-16 21:04:31'),
(6, 41, '2301200999', 'محمد خالد أحمد', 'نظم المعلومات الإدارية', '2026-08-15', 17, 'شركة المستقبل للتقنية والتدريب', 13, 'تدريب تطوير البرمجيات', 5, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_41_1786816274.png', 'active', '2026-08-15 17:28:56', '2026-08-15 18:58:32'),
(7, 24, '', 'محمد سليم', 'غير محدد', '2026-08-19', 9, 'مركز صافي للتدريب والتطوير', 19, 'تدريب Laravel وتطوير Backend', 2, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_24_1787087975.png', 'active', '2026-08-18 21:19:35', '2026-08-18 21:25:20'),
(8, 39, '1203459879', 'امير محمد احمد', 'نظم المعلومات الإدارية', '2026-08-19', 3, 'شركة جوال', 6, 'تدريب التحليل المالي والأنظمة', 4, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_39_1787088526.png', 'pending', '2026-08-18 21:28:46', '2026-08-18 21:28:46'),
(9, 44, '2301200900', 'أحمد محمد سالم', 'نظم المعلومات الإدارية', '2026-08-20', 7, 'شركة الامل', 17, 'تدريب تطوير تطبيقات الويب', 5, 'نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.', 120, 'uploads/training_letters/training_letter_44_1787089363.png', 'active', '2026-08-18 21:42:43', '2026-08-18 21:43:15');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `role` varchar(100) NOT NULL,
  `status` enum('active','inactive','pending','suspended') NOT NULL DEFAULT 'active',
  `profile_image` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `department` varchar(100) DEFAULT 'تكنولوجيا المعلومات',
  `college` varchar(100) DEFAULT 'كلية الإدارة والتمويل'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `role`, `status`, `profile_image`, `last_login`, `created_at`, `updated_at`, `department`, `college`) VALUES
(1, 'علا ايمن سعد', 'admin@alaqsa.edu.ps', '$2y$10$0QmDGnWtLiRL3PfN8W3aruu0XpSBB8/mDh5gZh7vNrivAoI4q5l66', '0599000001', 'admin', 'active', 'default.png', '2026-08-19 00:32:23', '2026-07-25 15:54:04', '2026-08-18 21:32:23', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(2, 'م. أسماء الجملة', 'officer@alaqsa.edu.ps', '$2y$10$2bDS9q19ryulcvPeU9k70eTtcCNpaeXmdR9NCHgdfXfoxMtzNYlBy', '0599000002', 'supervisor', 'active', 'default.png', '2026-08-19 00:19:15', '2026-07-25 15:54:04', '2026-08-18 21:19:15', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(3, 'د. أسامة النشاصي', 'supervisor@alaqsa.edu.ps', '$2y$10$TeiNtkVw.7bEJ7AsIPrV3u/hQVd5gRnC5zA386GxfiEuvtbKgrkby', '0599000003', 'supervisor', 'active', 'default.png', '2026-08-18 23:01:48', '2026-07-25 15:54:04', '2026-08-18 20:01:48', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(4, 'شركة الحلول البرمجية الممتازة', 'contact@techsolutions.ps', '$2y$10$F1KvUnvpeiZAqs/dkCXot.FI5scN3DNoF1.gPXNa15KDVqkC3JoTe', '0599000004', 'institution', 'active', 'default.png', '2026-08-15 01:24:33', '2026-07-25 15:54:04', '2026-08-14 22:24:33', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(5, 'نور وادي', 'noor1234@student.alaqsa.edu.ps', '$2y$10$l9s3xwoWiYzKrpyU2vq.Fe9kovWCwDDjiqXfzlP9OX2JfrpX2UQ6W', '0599000005', 'student', 'active', 'default.png', '2026-08-16 21:40:05', '2026-07-25 15:54:04', '2026-08-16 19:40:40', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(6, 'م. احمد علي', 'ahmedali123@institutiontrainer.ps', '$2y$10$OqutBiYAFPR8V3r54Hcs3.Ampb8503RnvXm3hR8VIvD1ha5PyqiW2', NULL, 'training_officer', 'active', NULL, NULL, '2026-07-26 18:44:32', '2026-07-27 12:59:50', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(7, 'م. اسامة محمد', 'osama123@trainingofficer.edu.ps', '$2y$10$rwSxM8Dcqnv3pZuYIUiiROszt5R94QmD3LPwlETZjdnP/NrT9iaqC', '0595376453', 'training_officer', 'active', NULL, '2026-08-09 20:22:08', '2026-07-27 13:17:26', '2026-08-09 17:22:08', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(8, 'شهد غراب', 'shade@student.alaqsa.edu.ps', '$2y$10$a5fsK9QUXhvh1fuQmayAbeseWppAaUYiolS4N8Xy6C1am4yLI7tR.', '0599995432', 'student', 'active', NULL, '2026-08-06 14:43:50', '2026-07-27 13:19:46', '2026-08-06 11:43:50', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(25, 'محمد احمد سعد', 'user_25@alaqsa.edu.ps', '$2y$10$ufywmxyURdgkp5t7vgKfweahY/NlYhXv9bAoqhtKjJf0IwVL4vdA.', NULL, 'student', 'active', NULL, NULL, '2026-07-31 16:06:31', '2026-08-03 14:09:58', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(26, 'علي حسن', 'user_26@alaqsa.edu.ps', '$2y$10$rnqoG6Kdp9td.mziiSif1eGuFlwNWCZT0JP6PDWT7aK7A61uHtAdG', NULL, 'student', 'active', NULL, NULL, '2026-07-31 16:10:32', '2026-08-03 14:09:58', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(27, 'امجد ايمن', 'amjad@student.alaqsa.edu.ps', '$2y$10$SgBVCEUHDzuIOs/9cwIBH.ffzIj768XkBDgPyk.gJKlxgxuk7AN5u', NULL, 'student', 'active', NULL, NULL, '2026-07-31 16:11:42', '2026-07-31 16:11:42', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(30, 'محمد محمد', 'moh@student.alaqsa.edu.ps', '$2y$10$HlmSPCTbXVzz.zBWGMJwV.UaTloV8NsKu/IczaAsSoAcOBPPuRi96', '0595376453', 'student', 'active', NULL, '2026-08-04 17:42:03', '2026-08-01 11:12:11', '2026-08-04 14:42:03', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(38, 'ola saad', 'olasd2002@gmail.com', '$2y$10$Yh0F9ps3Zf6Sp/q6srgq6eJPnstXAKHUOP.ls9jLGK/45q2Kp3aUm', '0595376453', 'student', 'active', NULL, NULL, '2026-08-03 14:24:47', '2026-08-03 14:24:47', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(43, 'سها حمدان', 'Soha@alaqsa.edu.ps', '$2y$10$83oN27MUrRSIOcryR7a7Q.jc84deBr9JJ3xiKUNBdo2DeE61r27.C', '0595376453', 'student', 'active', NULL, '2026-08-10 17:53:48', '2026-08-07 13:30:28', '2026-08-10 14:53:48', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(45, 'موظف القبول والتسجيل', 'admission@alaqsa.edu.ps', '$2y$10$yOTmVUBYF8u8U/3VzdSejOcPoblDeND2j.KEl8yQmTd.2JO7YAS5q', '0591234567', 'registrar', 'active', NULL, '2026-08-17 00:56:21', '2026-08-07 13:49:50', '2026-08-16 21:56:21', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(48, 'كريم ابراهيم', 'kareem@student.alaqsa.edu.ps', '$2y$10$sKH9G8rosOIP6b0ODfk2qOvABCtRBpgavJ96JUv.tgBBVu2Wzuttu', '0595338556', 'student', 'active', NULL, NULL, '2026-08-08 13:19:21', '2026-08-08 13:19:21', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(49, 'محمد سليم', 'MOHS@alaqsa.edu.ps', '$2y$10$/T.JrhuyCvQDhwOVPHmWe.lpNdEMWTb.RsCLwtjJh0v6DqUako4Sq', '0599995432', 'student', 'active', NULL, '2026-08-12 16:54:35', '2026-08-09 14:02:38', '2026-08-12 13:54:35', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(50, 'د.رمزي مطر', 'ram123@alaqsa.edu.ps', '$2y$10$WJWh8TlEF2oBqT73bAgKcOWuQtfv/XzkjcckI5cIDzFRfRkBRh9Ii', '0595338556', 'supervisor', 'active', NULL, '2026-08-19 00:28:25', '2026-08-09 17:24:50', '2026-08-18 21:28:25', 'نظم المعلومات الإدارية (MIS)', 'كلية الإدارة والتمويل'),
(51, 'شركة الحلول البرمجية الممتازة', 'company12@alaqsa.edu.ps', '$2y$10$oHl5/cIlPl07Y0MF8hC.U.2Kxv3wGAPtYhIr3mr4tkHBTb/Gdq/pO', '0595376453', 'institution', 'active', NULL, '2026-08-19 00:18:21', '2026-08-09 17:41:20', '2026-08-18 21:18:21', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(52, 'علي محمد', 'ali@alaqsa.edu.ps', '$2y$10$FmdvRAajWcNf4CYdyMpFXOGS4hdyw8OsP0NY8Gev99TBrGYrNIMh2', NULL, 'student', 'active', NULL, '2026-08-10 17:50:52', '2026-08-10 14:44:59', '2026-08-10 14:50:52', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(53, 'احمد احمد', 'ahmed@alaqsa.edu.ps', '$2y$10$Lnw/UgsWwJ4A6UwRNpIPM.kJWR2ejAhp2nzj8T9vBorIU1cP8ypwm', '0595376453', 'student', 'active', NULL, NULL, '2026-08-10 15:23:31', '2026-08-10 15:44:48', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(54, 'سامر محمد', 'samar@alaqsa.edu.ps', '$2y$10$d5ONd44htR.PpX9FFKNtSuLcKja6MlyGZHZx/egN2WA7nG8MO6O92', '0598213451', 'student', 'active', NULL, '2026-08-10 18:46:10', '2026-08-10 15:45:47', '2026-08-10 15:50:41', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(55, 'فؤاد ابراهيم', 'FOH123@alaqsa.edu.ps', '$2y$10$H3LpO9eza2FUTD3zE2v2Ve8i.yZMeAytr/Pdq9VdP0szImacKRCy.', '0599000005', 'student', 'active', NULL, '2026-08-10 18:51:48', '2026-08-10 15:51:34', '2026-08-10 16:12:02', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(56, 'سلمى سامر', 'Slma@alaqsa.edu.ps', '$2y$10$zW7jJls/PIF38r14tO4AWu.O9Epz.PMqYQ236eifrdIDjIB95c8iy', '0599995432', 'student', 'active', NULL, NULL, '2026-08-10 16:18:35', '2026-08-10 16:33:39', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(60, 'lana saad', 'lanasd2002@gmail.com', '$2y$10$v9Vde1NBEc8D3l7MNYYL/u3HjdvNqnlGXvk1KCoP7q.mfAHQog8CK', '0599000005', 'student', 'active', NULL, NULL, '2026-08-11 16:08:11', '2026-08-11 16:08:11', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(61, 'عبير حسن الخياط', 'abeer123@alaqsa.edu.ps', '$2y$10$OcWYt.EjwMBekgZpQDNSPekAMVZwvf3UoFeQ2EL8ltAZUQYhnW/nW', NULL, 'student', 'active', NULL, '2026-08-13 17:06:07', '2026-08-12 11:42:31', '2026-08-13 14:06:07', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(62, 'علا ايمن سعد', 'alaa123@alaqsa.edu.ps', '$2y$10$7TsPCVwMJeUQQF8COmnlU.5Xw9csJSESrpaNwSi7n5BFKTO53ijGS', '0599995432', 'student', 'active', NULL, NULL, '2026-08-12 12:49:02', '2026-08-12 12:49:02', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(64, 'سليم محمد سلامة', 'saleem@gmail.com', '$2y$10$KXAfFp8dkJhwXbBjreYFZOCCegMvlg3eLms/kZlpZLZxI20vM0djq', '0591234567', 'student', 'active', NULL, NULL, '2026-08-12 13:21:26', '2026-08-12 13:21:26', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(67, 'شركة نجوم للتدريب وتطوير', 'start123@alaqsa.edu.ps', '$2y$10$I437HvvC2WNnbYFrqu7iVuF1xZzZDbAk7ra/fokfBNezH.KeWc1Yi', '0595376453', 'institution', 'active', NULL, '2026-08-19 00:15:52', '2026-08-12 13:53:43', '2026-08-18 21:15:52', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(68, 'سمير احمد شعبان', 'sameer123@alaqsa.edu.ps', '$2y$10$1iWU2eEJXVQDcpuAOh3cxeg5UGgR2SYWIcfsZlslHnfiiQOZIDiW2', NULL, 'student', 'active', NULL, '2026-08-13 16:24:13', '2026-08-13 13:22:23', '2026-08-13 13:24:13', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(69, 'شركة السلام 2', 'salam2@alaqsa.edu.ps', '$2y$10$DGEIVmEoq.2DSO4GjCfZAOs4Cojpal8AQBliuHDJ8PhIyj4SVc9ay', NULL, 'institution', 'active', NULL, '2026-08-13 16:51:55', '2026-08-13 13:51:42', '2026-08-13 13:51:55', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(70, 'امير محمد احمد', 'mer@alaqsa.edu.ps', '$2y$10$dAmCa80WmhLFI6bc5WUGG.hn3dNzT2f0FlRbNl5I9TOdg3WMIs06C', '0599995432', 'student', 'active', NULL, NULL, '2026-08-13 15:40:37', '2026-08-13 15:41:35', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(72, 'تالا محمود اغا', 'tala123@alaqsa.edu.ps', '$2y$10$SRFuL8H3.HU8Te7SQl7CCO5CGE3Y8QuRmH1FddRRovcFqHIjEqQN2', NULL, 'student', 'active', NULL, '2026-08-14 18:23:23', '2026-08-14 12:53:08', '2026-08-14 15:23:23', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(73, 'شركة الاتصالات الفلسطنية (بالتل)', 'info@alaqsa.edu.ps', '$2y$10$W2159z3JBHHvFryWyYoAyuGkDsxauqdVcoip9cVE3zm6SzkQwC5iW', '0598833447', 'institution', 'active', NULL, '2026-08-17 00:26:19', '2026-08-14 13:25:52', '2026-08-16 21:26:19', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(74, 'د. خالد محمد سالم', 'khaled.supervisor@alaqsa.edu.ps', '$2y$10$faTaa8JOidusrFlaEov3L.nOZ.we4b1NIC8BOU3l2MjDIJkNtfuke', '0598484841', 'supervisor', 'active', NULL, '2026-08-19 00:41:56', '2026-08-15 17:06:55', '2026-08-18 21:41:56', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(75, 'شركة المستقبل للتقنية والتدريب', 'future.company@alaqsa.edu.ps', '$2y$10$ybS0g5qsqNOUp9ITPjljUOqfHfDp.GXVun6RFg3HrGOXyOnGCo8ry', NULL, 'institution', 'active', NULL, '2026-08-15 22:09:17', '2026-08-15 17:12:36', '2026-08-15 19:09:17', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(76, 'محمد خالد أحمد', 'mohammad.test@alaqsa.edu.ps', '$2y$10$gZe6XMaHcUefr1Lk.FbMQOzboAVWDu6N4jr976cIkv/sVvWWEK.qy', '0596543211', 'student', 'active', NULL, '2026-08-18 22:58:53', '2026-08-15 17:24:02', '2026-08-18 19:58:53', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل'),
(78, 'بنك فلسطين', 'bankofpalestine@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '082823300', 'institution', 'active', NULL, NULL, '2026-08-18 21:23:40', '2026-08-18 21:23:40', 'إدارة التدريب', 'جهة تدريب'),
(79, 'شركة جوال', 'jawwal@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '082834000', 'institution', 'active', NULL, '2026-08-19 00:29:11', '2026-08-18 21:23:40', '2026-08-18 21:29:11', 'إدارة التدريب', 'جهة تدريب'),
(80, 'مركز جلاكسي للتدريب والتطوير', 'galaxy@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '0599995432', 'institution', 'active', NULL, NULL, '2026-08-18 21:23:40', '2026-08-18 21:23:40', 'إدارة التدريب', 'جهة تدريب'),
(81, 'مركز شيفرة للتدريب وتطوير', 'codecenter@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '0598213451', 'institution', 'active', NULL, NULL, '2026-08-18 21:23:40', '2026-08-18 21:23:40', 'إدارة التدريب', 'جهة تدريب'),
(82, 'شركة المستقبل', 'future@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '0598213451', 'institution', 'active', NULL, NULL, '2026-08-18 21:23:40', '2026-08-18 21:23:40', 'إدارة التدريب', 'جهة تدريب'),
(83, 'شركة الامل', 'alamal@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '0595338556', 'institution', 'active', NULL, '2026-08-19 00:43:07', '2026-08-18 21:23:40', '2026-08-18 21:43:07', 'إدارة التدريب', 'جهة تدريب'),
(84, 'شركة شيفرة للتدريب وتطوير', 'shifra@training.local', '$2y$12$rdQ9vcyUw7UBZmkSn19Sbexy54Cgjkc0OEp3NZmHor8jHj691L/Su', '0595338556', 'institution', 'active', NULL, NULL, '2026-08-18 21:23:40', '2026-08-18 21:23:40', 'إدارة التدريب', 'جهة تدريب'),
(85, 'مركز صافي للتدريب والتطوير', 'safi@training.local', '$2y$10$RvwjYOZbGgtaHX7yDU7tD.SyN0ZO.66Dl5BSbthqtA.aPuPnTsGw6', '0598213451', 'institution', 'active', NULL, '2026-08-19 00:25:12', '2026-08-18 21:23:40', '2026-08-18 21:25:12', 'إدارة التدريب', 'جهة تدريب'),
(87, 'أحمد محمد سالم', 'ahmad.test@alaqsa.edu.ps', '$2y$10$n346ZxGO4e6UgnsYmheHXeFLV.lZOemB0ui0Wg6rZPaV8WzZswcKi', NULL, 'student', 'active', NULL, NULL, '2026-08-18 21:36:14', '2026-08-18 21:36:14', 'تكنولوجيا المعلومات', 'كلية الإدارة والتمويل');

-- --------------------------------------------------------

--
-- بنية الجدول `weekly_reports`
--

CREATE TABLE `weekly_reports` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `week_number` int(11) NOT NULL,
  `completed_tasks` text DEFAULT NULL,
  `difficulties` text DEFAULT NULL,
  `content` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'submitted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `weekly_reports`
--

INSERT INTO `weekly_reports` (`id`, `student_id`, `week_number`, `completed_tasks`, `difficulties`, `content`, `file_path`, `status`, `created_at`) VALUES
(1, 1, 1, NULL, NULL, '', 'uploads/reports/1785939449__________________________________________2.pdf', 'reviewed', '2026-08-05 14:17:29'),
(2, 1, 2, NULL, NULL, '', 'uploads/reports/1785939571____________________________________________________________________________.pdf', 'reviewed', '2026-08-05 14:19:31'),
(3, 2, 1, NULL, NULL, '', 'uploads/reports/1786016907__________________________________________2.pdf', 'submitted', '2026-08-06 11:48:27'),
(4, 24, 1, NULL, NULL, '', 'uploads/reports/1786288770____________________________________________________________________________.pdf', 'reviewed', '2026-08-09 15:19:30'),
(5, 1, 2, NULL, NULL, '', 'uploads/reports/1786468871____________________________________________________________________________.pdf', 'reviewed', '2026-08-11 17:21:11'),
(6, 34, 1, NULL, NULL, '', 'uploads/reports/1786535831____________________________________________________________________________.pdf', 'reviewed', '2026-08-12 11:57:11'),
(7, 40, 1, NULL, NULL, '', 'uploads/reports/1786714712____________________________.pdf', 'reviewed', '2026-08-14 13:38:32'),
(8, 40, 2, NULL, NULL, '', 'uploads/reports/1786720922___________________________________________________________.pdf', 'reviewed', '2026-08-14 15:22:02'),
(9, 40, 3, NULL, NULL, '', 'uploads/reports/1786721215___________________________________________________________.pdf', 'submitted', '2026-08-14 15:26:55'),
(10, 40, 4, 'انجزت موقع من 4 صفحات للمكتبة طالب', 'مشاكل في css', '', 'uploads/reports/1786721730___________________________________________________________.pdf', 'submitted', '2026-08-14 15:35:30'),
(11, 41, 1, 'تحليل متطلبات النظام وتحديد الوظائف الأساسية وإعداد تقرير مختصر بالنتائج', 'لم أواجه صعوبات كبيرة خلال هذا الأسبوع', '', 'uploads/reports/1786821142___user_stories_G5.pdf', 'reviewed', '2026-08-15 19:12:22');

-- --------------------------------------------------------

--
-- بنية الجدول `workshops`
--

CREATE TABLE `workshops` (
  `workshop_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `duration` int(11) NOT NULL COMMENT 'Duration in minutes',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `workshops`
--

INSERT INTO `workshops` (`workshop_id`, `title`, `description`, `category`, `duration`, `status`, `created_at`) VALUES
(1, 'الورشة التعريفية لأخلاقيات وآليات التدريب الميداني', 'ورشة تحضيرية تتناول قواعد السلوك المهني والتوثيق اليومي للتدريب الميداني', 'الإعداد المهني', 60, 'active', '2026-07-25 15:54:05');

-- --------------------------------------------------------

--
-- بنية الجدول `workshop_progress`
--

CREATE TABLE `workshop_progress` (
  `progress_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `workshop_id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `watched` tinyint(1) NOT NULL DEFAULT 0,
  `progress_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `workshop_registrations`
--

CREATE TABLE `workshop_registrations` (
  `registration_id` int(10) UNSIGNED NOT NULL,
  `workshop_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('registered','attended','completed','cancelled') NOT NULL DEFAULT 'registered',
  `registered_at` datetime NOT NULL DEFAULT current_timestamp(),
  `attended_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `certificate_code` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `workshop_videos`
--

CREATE TABLE `workshop_videos` (
  `video_id` int(11) NOT NULL,
  `workshop_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `duration` int(11) NOT NULL COMMENT 'Duration in seconds',
  `order_number` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `workshop_videos`
--

INSERT INTO `workshop_videos` (`video_id`, `workshop_id`, `title`, `video_url`, `duration`, `order_number`, `created_at`) VALUES
(1, 1, 'المقدمة وأهداف التدريب الميداني', 'https://www.youtube.com/watch?v=demo_video_1', 900, 1, '2026-07-25 15:54:05'),
(2, 1, 'كيفية إعداد التقارير اليومية والانضباط', 'https://www.youtube.com/watch?v=demo_video_2', 1200, 2, '2026-07-25 15:54:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `uk_student_attendance_date` (`student_id`,`attendance_date`),
  ADD KEY `idx_attendance_institution` (`institution_id`),
  ADD KEY `idx_attendance_date` (`attendance_date`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`company_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`evaluation_id`),
  ADD KEY `idx_evaluations_student` (`student_id`),
  ADD KEY `idx_evaluations_supervisor` (`supervisor_id`),
  ADD KEY `idx_evaluations_institution` (`institution_id`),
  ADD KEY `idx_evaluations_workflow_status` (`workflow_status`);

--
-- Indexes for table `field_visits`
--
ALTER TABLE `field_visits`
  ADD PRIMARY KEY (`visit_id`);

--
-- Indexes for table `institutions`
--
ALTER TABLE `institutions`
  ADD PRIMARY KEY (`institution_id`),
  ADD UNIQUE KEY `uk_institutions_user_id` (`user_id`),
  ADD KEY `idx_institutions_status` (`status`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_user` (`user_id`),
  ADD KEY `idx_notifications_read` (`is_read`);

--
-- Indexes for table `opportunities`
--
ALTER TABLE `opportunities`
  ADD PRIMARY KEY (`opportunity_id`),
  ADD KEY `idx_opportunities_institution` (`institution_id`),
  ADD KEY `idx_opportunities_status` (`status`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`reset_id`),
  ADD KEY `idx_resets_user` (`user_id`),
  ADD KEY `idx_resets_token` (`token`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`semester_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD UNIQUE KEY `uk_skills_skill_name` (`skill_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `uk_students_student_number` (`student_number`),
  ADD UNIQUE KEY `uk_students_user_id` (`user_id`);

--
-- Indexes for table `student_courses`
--
ALTER TABLE `student_courses`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `uk_student_course_semester` (`student_id`,`course_id`,`semester_id`);

--
-- Indexes for table `student_skills`
--
ALTER TABLE `student_skills`
  ADD PRIMARY KEY (`student_skill_id`),
  ADD UNIQUE KEY `uk_student_skill` (`student_id`,`skill_id`),
  ADD KEY `idx_student_skills_skill` (`skill_id`);

--
-- Indexes for table `supervisors`
--
ALTER TABLE `supervisors`
  ADD PRIMARY KEY (`supervisor_id`),
  ADD UNIQUE KEY `uk_supervisors_user_id` (`user_id`);

--
-- Indexes for table `supervisor_notification_settings`
--
ALTER TABLE `supervisor_notification_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_supervisor_notification_user` (`user_id`);

--
-- Indexes for table `surveys`
--
ALTER TABLE `surveys`
  ADD PRIMARY KEY (`survey_id`),
  ADD KEY `idx_surveys_target_role` (`target_role`),
  ADD KEY `idx_surveys_status` (`status`);

--
-- Indexes for table `survey_answers`
--
ALTER TABLE `survey_answers`
  ADD PRIMARY KEY (`answer_id`),
  ADD KEY `idx_answers_survey` (`survey_id`),
  ADD KEY `idx_answers_question` (`question_id`),
  ADD KEY `idx_answers_user` (`user_id`);

--
-- Indexes for table `survey_questions`
--
ALTER TABLE `survey_questions`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `idx_survey_questions_survey` (`survey_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `uk_system_settings_key` (`setting_key`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `training_assignments`
--
ALTER TABLE `training_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `idx_ta_company` (`company_id`),
  ADD KEY `idx_ta_supervisor` (`supervisor_id`),
  ADD KEY `idx_ta_status` (`status`),
  ADD KEY `fk_ta_student` (`student_id`);

--
-- Indexes for table `training_officers`
--
ALTER TABLE `training_officers`
  ADD PRIMARY KEY (`officer_id`),
  ADD UNIQUE KEY `uk_training_officers_user_id` (`user_id`);

--
-- Indexes for table `training_opportunities`
--
ALTER TABLE `training_opportunities`
  ADD PRIMARY KEY (`opportunity_id`),
  ADD KEY `fk_opp_company` (`company_id`);

--
-- Indexes for table `training_plans`
--
ALTER TABLE `training_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_requests`
--
ALTER TABLE `training_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `idx_requests_student` (`student_id`),
  ADD KEY `idx_requests_opportunity` (`opportunity_id`),
  ADD KEY `idx_requests_supervisor` (`supervisor_id`),
  ADD KEY `idx_requests_status` (`status`),
  ADD KEY `idx_requests_company` (`company_id`);

--
-- Indexes for table `training_student_company`
--
ALTER TABLE `training_student_company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uk_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_status` (`status`);

--
-- Indexes for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workshops`
--
ALTER TABLE `workshops`
  ADD PRIMARY KEY (`workshop_id`),
  ADD KEY `idx_workshops_status` (`status`);

--
-- Indexes for table `workshop_progress`
--
ALTER TABLE `workshop_progress`
  ADD PRIMARY KEY (`progress_id`),
  ADD UNIQUE KEY `uk_student_video_progress` (`student_id`,`video_id`),
  ADD KEY `idx_progress_workshop` (`workshop_id`),
  ADD KEY `fk_progress_video` (`video_id`);

--
-- Indexes for table `workshop_registrations`
--
ALTER TABLE `workshop_registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD UNIQUE KEY `uk_workshop_student` (`workshop_id`,`student_id`),
  ADD KEY `idx_reg_student` (`student_id`),
  ADD KEY `idx_reg_status` (`status`);

--
-- Indexes for table `workshop_videos`
--
ALTER TABLE `workshop_videos`
  ADD PRIMARY KEY (`video_id`),
  ADD KEY `idx_workshop_videos_workshop` (`workshop_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `evaluation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `field_visits`
--
ALTER TABLE `field_visits`
  MODIFY `visit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `institutions`
--
ALTER TABLE `institutions`
  MODIFY `institution_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `opportunities`
--
ALTER TABLE `opportunities`
  MODIFY `opportunity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `reset_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `semester_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `student_courses`
--
ALTER TABLE `student_courses`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `student_skills`
--
ALTER TABLE `student_skills`
  MODIFY `student_skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `supervisors`
--
ALTER TABLE `supervisors`
  MODIFY `supervisor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `supervisor_notification_settings`
--
ALTER TABLE `supervisor_notification_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surveys`
--
ALTER TABLE `surveys`
  MODIFY `survey_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `survey_answers`
--
ALTER TABLE `survey_answers`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `survey_questions`
--
ALTER TABLE `survey_questions`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `training_assignments`
--
ALTER TABLE `training_assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `training_officers`
--
ALTER TABLE `training_officers`
  MODIFY `officer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `training_opportunities`
--
ALTER TABLE `training_opportunities`
  MODIFY `opportunity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `training_plans`
--
ALTER TABLE `training_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `training_requests`
--
ALTER TABLE `training_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `training_student_company`
--
ALTER TABLE `training_student_company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `workshops`
--
ALTER TABLE `workshops`
  MODIFY `workshop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workshop_progress`
--
ALTER TABLE `workshop_progress`
  MODIFY `progress_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workshop_registrations`
--
ALTER TABLE `workshop_registrations`
  MODIFY `registration_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workshop_videos`
--
ALTER TABLE `workshop_videos`
  MODIFY `video_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_institution` FOREIGN KEY (`institution_id`) REFERENCES `institutions` (`institution_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_attendance_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `fk_evaluations_institution` FOREIGN KEY (`institution_id`) REFERENCES `institutions` (`institution_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_evaluations_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_evaluations_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `supervisors` (`supervisor_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- قيود الجداول `institutions`
--
ALTER TABLE `institutions`
  ADD CONSTRAINT `fk_institutions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_institutions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `opportunities`
--
ALTER TABLE `opportunities`
  ADD CONSTRAINT `fk_opportunities_institution` FOREIGN KEY (`institution_id`) REFERENCES `institutions` (`institution_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_students_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `student_courses`
--
ALTER TABLE `student_courses`
  ADD CONSTRAINT `fk_student_courses_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `student_skills`
--
ALTER TABLE `student_skills`
  ADD CONSTRAINT `fk_student_skills_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`skill_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_student_skills_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `supervisors`
--
ALTER TABLE `supervisors`
  ADD CONSTRAINT `fk_supervisors_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_supervisors_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `survey_answers`
--
ALTER TABLE `survey_answers`
  ADD CONSTRAINT `fk_answers_question` FOREIGN KEY (`question_id`) REFERENCES `survey_questions` (`question_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_answers_survey` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`survey_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_answers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `survey_questions`
--
ALTER TABLE `survey_questions`
  ADD CONSTRAINT `fk_survey_questions_survey` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`survey_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `training_assignments`
--
ALTER TABLE `training_assignments`
  ADD CONSTRAINT `fk_ta_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ta_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ta_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `supervisors` (`supervisor_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- قيود الجداول `training_officers`
--
ALTER TABLE `training_officers`
  ADD CONSTRAINT `fk_training_officers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_training_officers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `training_opportunities`
--
ALTER TABLE `training_opportunities`
  ADD CONSTRAINT `fk_opp_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`) ON DELETE CASCADE;

--
-- قيود الجداول `training_requests`
--
ALTER TABLE `training_requests`
  ADD CONSTRAINT `fk_requests_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_requests_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_requests_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `supervisors` (`supervisor_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- قيود الجداول `workshop_progress`
--
ALTER TABLE `workshop_progress`
  ADD CONSTRAINT `fk_progress_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_progress_video` FOREIGN KEY (`video_id`) REFERENCES `workshop_videos` (`video_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_progress_workshop` FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`workshop_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `workshop_videos`
--
ALTER TABLE `workshop_videos`
  ADD CONSTRAINT `fk_workshop_videos_workshop` FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`workshop_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
