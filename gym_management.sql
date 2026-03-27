-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 06, 2026 at 05:03 AM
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
-- Database: `gym_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `text` text DEFAULT NULL,
  `author` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `text`, `author`, `created_at`, `updated_at`) VALUES
(31, 'Honesty', 'Civilized Humanity', 'Samir', '2026-02-04 23:52:15', '2026-02-04 23:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('gym-cache-dinesh@example.com|127.0.0.1', 'i:2;', 1769541759),
('gym-cache-dinesh@example.com|127.0.0.1:timer', 'i:1769541759;', 1769541759),
('gym-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:32:{i:0;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:10:\"view users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:1;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:16:\"view permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:2;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:13:\"view articles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:3;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:10:\"view roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:4;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:18:\"create permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:5;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:12:\"create roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:6;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:15:\"create articles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:7;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:12:\"create users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:8;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:16:\"edit permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:9;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:10:\"edit roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:10;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:13:\"edit articles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:11;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:10:\"edit users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:12;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:18:\"delete permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:13;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:12:\"delete roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:14;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:15:\"delete articles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:15;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:12:\"delete users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:16;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:14:\"create members\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:16;}}i:17;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:12:\"edit members\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:16;}}i:18;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:12:\"view members\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:11;i:1;i:15;i:2;i:16;}}i:19;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:14:\"delete members\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:16;}}i:20;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:15:\"create products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:14;}}i:21;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:15:\"delete products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:14;}}i:22;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:13:\"view products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:11;i:1;i:14;i:2;i:15;}}i:23;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:13:\"edit products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:14;}}i:24;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:13:\"view trainers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:15;}}i:25;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:15:\"create trainers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:26;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:13:\"edit trainers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:27;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:15:\"delete trainers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:11;}}i:28;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:15:\"view contact us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:11;i:1;i:15;i:2;i:18;}}i:29;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:17:\"create contact us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:18;}}i:30;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:15:\"edit contact us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:18;}}i:31;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:17:\"delete contact us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:11;i:1;i:18;}}}s:5:\"roles\";a:5:{i:0;a:3:{s:1:\"a\";i:11;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:15;s:1:\"b\";s:5:\"staff\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:16;s:1:\"b\";s:7:\"trainer\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:14;s:1:\"b\";s:6:\"member\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:18;s:1:\"b\";s:14:\"has permission\";s:1:\"c\";s:3:\"web\";}}}', 1770357128);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(18, 'dinesh', 'dinesh@example.com', NULL, 'The gym is awesome', '2026-02-04 23:50:59', '2026-02-04 23:50:59'),
(19, 'dinesh', 'dineshchy@example.com', NULL, 'message are good', '2026-02-05 00:05:42', '2026-02-05 00:05:42'),
(21, 'Dominique Good', 'zakilewa@mailinator.com', NULL, 'Sint ipsum eiusmod v', '2026-02-05 00:07:43', '2026-02-05 00:07:43');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `payment` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `package` varchar(255) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `email`, `password`, `payment`, `payment_method`, `image`, `user_id`, `phone`, `address`, `package`, `expiry_date`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(16, 'Milan Dhami', 'milandhami@example.com', '$2y$12$fES8ao5qFwnKxDRWTAS4tuO627mSxYIUpiuSwmZRibwNIGEXinwQG', 'paid', 'bank', '1769531691.jpg', 3, NULL, NULL, NULL, NULL, 'active', NULL, '2026-01-27 10:49:51', '2026-02-04 22:59:11'),
(18, 'Samir Bohora', 'samirbohora@example.com', '$2y$12$VduxRCzGSZMZhqA4nD2a1ubxvpWXv93qYG0B/hiEHiyCQz7LWUnOW', 'paid', 'cash', '1769761626.jpg', 3, NULL, NULL, NULL, NULL, 'active', NULL, '2026-01-29 22:09:36', '2026-02-04 22:58:51'),
(19, 'Kamal Saud', 'kamal@example.com', '$2y$12$JNYEVvA19LIaWaUTR/Kev.Dqclbu50iACx2QSWZsr1J22rJ.aCfzO', 'paid', 'bank', '1769782362.jpg', 3, NULL, NULL, NULL, NULL, 'active', NULL, '2026-01-30 08:27:43', '2026-02-04 23:53:51'),
(20, 'Bikram', 'bikram@example.com', '$2y$12$iDXcGKjH4.P4tOuX2DLG3uYeFP32KlqEdJ8AQJSfDZXR2LYqWWWKO', 'due', NULL, '1770269884.jpeg', 3, NULL, NULL, NULL, NULL, 'active', NULL, '2026-02-04 23:53:04', '2026-02-04 23:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_25_001802_create_permission_tables', 2),
(5, '2026_01_25_095401_create_articles_table', 3),
(6, '2026_01_26_025726_create_trainers_table', 4),
(7, '2026_01_26_025851_create_members_table', 5),
(8, '2026_01_27_030910_create_members_table', 6),
(9, '2026_01_27_031544_create_members_table', 7),
(10, '2026_01_27_033045_add_columns_to_members_table', 8),
(11, '2026_01_27_040011_create_members_table', 9),
(12, '2026_01_27_174917_create_products_table', 10),
(13, '2026_01_30_062349_create_trainers_table', 11),
(14, '2026_01_30_063530_add_name_to_trainers_table', 12),
(15, '2026_01_30_082933_add_email_to_trainers_table', 13),
(16, '2026_01_30_151551_create_contact_us_table', 14);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(8, 'App\\Models\\User', 3),
(17, 'App\\Models\\User', 55),
(18, 'App\\Models\\User', 53);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(25, 'view users', 'web', '2026-01-25 12:34:04', '2026-01-25 12:34:04'),
(26, 'view permissions', 'web', '2026-01-25 12:34:27', '2026-01-25 12:34:27'),
(27, 'view articles', 'web', '2026-01-25 12:34:38', '2026-01-25 12:34:38'),
(28, 'view roles', 'web', '2026-01-25 12:34:51', '2026-01-25 12:34:51'),
(29, 'create permissions', 'web', '2026-01-25 12:39:21', '2026-01-27 10:57:28'),
(30, 'create roles', 'web', '2026-01-25 12:39:29', '2026-01-25 12:39:29'),
(31, 'create articles', 'web', '2026-01-25 12:39:37', '2026-01-25 12:39:37'),
(32, 'create users', 'web', '2026-01-25 12:39:45', '2026-01-25 12:39:45'),
(33, 'edit permissions', 'web', '2026-01-25 12:40:03', '2026-01-25 12:40:03'),
(34, 'edit roles', 'web', '2026-01-25 12:40:13', '2026-01-25 12:40:13'),
(35, 'edit articles', 'web', '2026-01-25 12:40:22', '2026-01-25 12:40:22'),
(36, 'edit users', 'web', '2026-01-25 12:40:29', '2026-01-25 12:40:29'),
(37, 'delete permissions', 'web', '2026-01-25 12:40:50', '2026-01-25 12:40:50'),
(38, 'delete roles', 'web', '2026-01-25 12:40:59', '2026-01-25 12:40:59'),
(39, 'delete articles', 'web', '2026-01-25 12:41:09', '2026-01-25 12:41:09'),
(41, 'delete users', 'web', '2026-01-25 14:50:43', '2026-01-25 14:50:43'),
(42, 'create members', 'web', '2026-01-27 10:58:15', '2026-01-27 10:58:15'),
(43, 'edit members', 'web', '2026-01-27 10:58:40', '2026-01-27 10:58:40'),
(44, 'view members', 'web', '2026-01-27 10:58:56', '2026-01-27 10:58:56'),
(45, 'delete members', 'web', '2026-01-27 10:59:06', '2026-01-27 10:59:06'),
(47, 'create products', 'web', '2026-01-27 13:37:37', '2026-01-27 13:37:37'),
(48, 'delete products', 'web', '2026-01-27 13:37:49', '2026-01-27 13:37:49'),
(49, 'view products', 'web', '2026-01-27 13:38:08', '2026-02-02 10:40:50'),
(50, 'edit products', 'web', '2026-01-27 13:38:21', '2026-01-27 13:38:21'),
(51, 'view trainers', 'web', '2026-02-02 10:30:16', '2026-02-02 10:30:16'),
(52, 'create trainers', 'web', '2026-02-02 10:30:24', '2026-02-02 10:30:24'),
(53, 'edit trainers', 'web', '2026-02-02 10:30:34', '2026-02-02 10:30:34'),
(54, 'delete trainers', 'web', '2026-02-02 10:30:44', '2026-02-02 10:30:44'),
(55, 'view contact us', 'web', '2026-02-02 10:30:57', '2026-02-02 10:30:57'),
(56, 'create contact us', 'web', '2026-02-02 10:31:05', '2026-02-02 10:31:05'),
(57, 'edit contact us', 'web', '2026-02-02 10:31:13', '2026-02-02 10:31:13'),
(58, 'delete contact us', 'web', '2026-02-02 10:31:21', '2026-02-02 10:31:21');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `quantity`, `image`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(16, 'Diamond', 2000.00, 1, '1769765527.png', 1, NULL, '2026-01-30 03:47:07', '2026-01-30 08:31:11'),
(17, 'Gold', 1500.00, 1, '1769765563.jpeg', 1, NULL, '2026-01-30 03:47:43', '2026-01-30 08:31:03'),
(20, 'Silver', 5000.00, 1, '1770270454.jpeg', 1, NULL, '2026-02-05 00:02:34', '2026-02-05 00:02:34');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(8, 'superadmin', 'web', '2026-01-25 14:04:20', '2026-01-25 14:04:20'),
(11, 'admin', 'web', '2026-01-25 15:06:43', '2026-01-25 15:06:43'),
(14, 'member', 'web', '2026-01-27 11:04:22', '2026-01-27 11:04:22'),
(15, 'staff', 'web', '2026-01-27 11:04:39', '2026-01-27 11:04:39'),
(16, 'trainer', 'web', '2026-01-27 11:05:29', '2026-01-27 11:05:29'),
(17, 'user', 'web', '2026-01-27 11:33:58', '2026-01-27 11:33:58'),
(18, 'has permission', 'web', '2026-02-05 00:07:08', '2026-02-05 00:07:08');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(25, 11),
(25, 15),
(26, 11),
(26, 15),
(27, 11),
(27, 15),
(28, 11),
(28, 15),
(29, 11),
(30, 11),
(31, 11),
(32, 11),
(33, 11),
(33, 15),
(34, 11),
(35, 11),
(36, 11),
(37, 11),
(37, 15),
(38, 11),
(39, 11),
(41, 11),
(42, 11),
(42, 16),
(43, 11),
(43, 16),
(44, 11),
(44, 15),
(44, 16),
(45, 11),
(45, 16),
(47, 11),
(47, 14),
(48, 11),
(48, 14),
(49, 11),
(49, 14),
(49, 15),
(50, 11),
(50, 14),
(51, 11),
(51, 15),
(52, 11),
(53, 11),
(54, 11),
(55, 11),
(55, 15),
(55, 18),
(56, 11),
(56, 18),
(57, 11),
(57, 18),
(58, 11),
(58, 18);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0lMIPLSaKBIUOfNRlkW8LsSWI94VV65lNQFZkBaB', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTk1LRTZ0NkhlYVNId3VoMGJlY3NhZjZETmFjM202TEs3WGlndjJURiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1770267313),
('4VE92Bk8hr6aHUoTclstcfFujqY8PMIb1pUjeeWC', 55, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSFJGczR0WTVQZHJ6RDVmcGROZXRSYjFkaHNxNWd5WmVNclh6OG9KNCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMDoibWVtYmVyc2hpcCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU1O30=', 1770270790),
('9xPXGkWzn2FevFigt9qSyC8dv6jIeLXywzSzGPze', 3, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieENzcUJnMjNnRHlGQldJMXh3UWc5WWtxVDhiRFBFRUc2SnI1dmk0ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb2xlcyI7czo1OiJyb3V0ZSI7czoxMToicm9sZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1770270805);

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`id`, `image`, `phone`, `address`, `experience`, `status`, `deleted_at`, `created_at`, `updated_at`, `name`, `email`) VALUES
(23, '1769759515.jpg', '9856236589', 'Belauri', '5', 1, NULL, '2026-01-30 02:06:55', '2026-01-30 02:56:37', 'Dinesh', 'dinesh@example.com'),
(24, '1769759582.jpg', '9785632694', 'Dhangadhi', '6', 1, NULL, '2026-01-30 02:08:02', '2026-01-30 02:56:20', 'Sabin', 'sabin@example.com'),
(26, '1769765666.jpg', '9865231452', 'Kailali', '3', 1, NULL, '2026-01-30 03:49:26', '2026-02-04 23:54:46', 'Milan', 'milan@example.com'),
(27, '1769782017.jpg', '9785412563', 'Palpa', '4', 1, NULL, '2026-01-30 08:21:57', '2026-02-04 23:02:04', 'Basant', 'basant@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 'Superadmin', 'superadmin@example.com', NULL, '$2y$12$mNTXrgzMHpN1vglIb8wai.4fIsHrvS47GpogBzH4beHo.JcCAVPWG', NULL, '2026-01-25 14:05:23', '2026-01-25 14:06:05'),
(53, 'user01', 'user01@example.com', NULL, '$2y$12$Hok5ME0jdhu6pIH9qULegu.SrzgTXkAqSINsZjIbeFwu1AVkHp.re', NULL, '2026-02-04 23:58:15', '2026-02-04 23:58:15'),
(55, 'Drew Buck', 'suzinaj@mailinator.com', NULL, '$2y$12$wRxQUk5y21CLAIMbkkVmo.vF2gxPRaGbpNddKSAMC41hGFojqm7fW', NULL, '2026-02-05 00:08:10', '2026-02-05 00:08:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_email_unique` (`email`),
  ADD KEY `members_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
