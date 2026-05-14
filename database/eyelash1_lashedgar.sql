-- phpMyAdmin SQL Dump
-- version 5.2.3-1.fc43
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 14, 2026 at 04:53 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eyelash1_lashedgar`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `stylist` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `home_address` text DEFAULT NULL,
  `final_price` int(11) DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `voucher_code` varchar(255) DEFAULT NULL,
  `voucher_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `original_price` decimal(10,2) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `midtrans_transaction_id` varchar(255) DEFAULT NULL,
  `midtrans_payment_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `payment_validated_at` timestamp NULL DEFAULT NULL,
  `validated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `is_home_service` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `service_id`, `stylist`, `location`, `date`, `time`, `notes`, `home_address`, `final_price`, `status`, `payment_status`, `payment_method`, `voucher_code`, `voucher_discount`, `original_price`, `payment_proof`, `snap_token`, `midtrans_transaction_id`, `midtrans_payment_type`, `created_at`, `updated_at`, `admin_notes`, `payment_validated_at`, `validated_by`, `is_home_service`) VALUES
(12, 12, 2, 'Mutiara', 'salon', '2025-07-30', '00:00:15', NULL, NULL, 250000, 'confirmed', 'paid', 'BCA Transfer', NULL, 0.00, 250000.00, 'payment_proofs/ZUzDi962nnhROsJ5YKMqdFYEAYa1zjc5cu3aaoGm.png', NULL, NULL, NULL, '2025-07-24 09:26:38', '2025-07-24 09:27:42', NULL, '2025-07-24 09:27:42', 2, 0),
(13, 12, 3, 'Arsya', 'salon', '2025-07-30', '00:00:15', NULL, NULL, 60000, 'pending', 'pending', NULL, NULL, 0.00, 60000.00, NULL, NULL, NULL, NULL, '2025-07-25 09:19:30', '2025-07-25 09:19:30', NULL, NULL, NULL, 0),
(14, 12, 1, 'Mutiara', 'salon', '2025-08-07', '00:00:15', NULL, NULL, 90000, 'pending', 'pending', 'BCA Transfer', NULL, 0.00, 90000.00, 'payment_proofs/CKVIyxhCnoukK3qC76hlzJtWXIJGWX65abhEe1ku.png', NULL, NULL, NULL, '2025-07-31 06:38:45', '2025-07-31 06:39:25', NULL, NULL, NULL, 0),
(15, 12, 1, 'Mutiara', 'salon', '2025-08-08', '00:00:15', NULL, NULL, 90000, 'pending', 'pending', NULL, NULL, 0.00, 90000.00, NULL, NULL, NULL, NULL, '2025-07-31 08:45:08', '2025-07-31 08:45:08', NULL, NULL, NULL, 0),
(17, 12, 1, 'Mutiara', 'salon', '2025-08-15', '00:00:15', NULL, NULL, 90000, 'pending', 'pending', 'BCA Transfer', NULL, 0.00, 90000.00, 'payment_proofs/nGkGaJp6qxOG9VwGxXDczS7wGKEm2mXrJS3T1UvI.png', NULL, NULL, NULL, '2025-08-12 10:46:55', '2025-08-12 10:47:30', NULL, NULL, NULL, 0),
(18, 12, 2, 'Mutiara', 'salon', '2025-08-27', '00:00:13', NULL, NULL, 250000, 'pending', 'pending', 'BCA Transfer', NULL, 0.00, 250000.00, 'payment_proofs/kiDrht0sTxbUYq2SINmsVJ2rErbo8RpiD0cvE6z0.png', NULL, NULL, NULL, '2025-08-12 12:25:12', '2025-08-12 12:44:10', NULL, NULL, NULL, 0),
(19, 12, 1, 'Mutiara', 'salon', '2025-09-05', '00:00:15', NULL, NULL, 90000, 'pending', 'pending', 'BCA Transfer', NULL, 0.00, 90000.00, 'payment_proofs/LBdksN99sG4qL5ObOQxQs7CBGs5jSb1dS3Cosg4g.png', NULL, NULL, NULL, '2025-08-22 05:26:28', '2025-08-22 05:30:40', NULL, NULL, NULL, 0),
(20, 17, 1, 'Mutiara', 'salon', '2026-05-15', '00:00:15', NULL, NULL, 90000, 'cancelled', 'pending', NULL, NULL, 0.00, 90000.00, NULL, '9342c23a-ba2f-42eb-8ce2-1fd90b8b0039', 'CELINE-20-1778757209', NULL, '2026-05-14 04:13:27', '2026-05-14 04:43:10', NULL, NULL, NULL, 0),
(21, 17, 1, 'Mutiara', 'salon', '2026-05-14', '00:00:15', NULL, NULL, 90000, 'confirmed', 'paid', 'midtrans_bca_va', NULL, 0.00, 90000.00, NULL, NULL, 'CELINE-21-1778759336', 'bca_va', '2026-05-14 04:43:23', '2026-05-14 04:49:11', NULL, NULL, NULL, 0),
(22, 17, 1, 'Mutiara', 'salon', '2026-05-16', '00:00:15', NULL, NULL, 90000, 'completed', 'paid', 'midtrans_bca_va', NULL, 0.00, 90000.00, NULL, NULL, 'CELINE-22-1778763830', 'bca_va', '2026-05-14 06:03:39', '2026-05-14 06:12:20', NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `booking_times`
--

CREATE TABLE `booking_times` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `time` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_times`
--

INSERT INTO `booking_times` (`id`, `time`, `active`, `created_at`, `updated_at`) VALUES
(1, '21:15', 1, '2025-07-23 06:19:57', '2025-07-23 06:19:57'),
(2, '13.00', 1, '2025-07-24 07:46:05', '2025-07-24 07:46:05'),
(3, '15.00', 1, '2025-07-24 07:46:11', '2025-07-24 07:46:11'),
(4, '16.45', 1, '2025-07-24 07:46:18', '2025-07-24 07:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `client` varchar(255) DEFAULT NULL,
  `before_image` varchar(255) DEFAULT NULL,
  `after_image` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `title`, `description`, `category`, `client`, `before_image`, `after_image`, `rating`, `created_at`, `updated_at`) VALUES
(2, 'Acne Treatment Results', 'Professional acne treatment using deep cleansing facial and LED therapy. Visible improvement in skin texture and reduced inflammation.', 'Skincare', NULL, 'before_6880d86707f6b.jpg', 'after_688218fb1a6bc.jpg', 4, '2025-07-23 05:38:09', '2025-07-24 04:28:59'),
(5, 'Eyebrow Embroidery', 'Semi-permanent eyebrow enhancement using microblading technique. Natural hair-stroke pattern for fuller, defined brows.', 'Beauty', 'Sinta', 'before_6882423621dcc.png', NULL, 5, '2025-07-23 05:38:09', '2025-07-24 07:24:54'),
(6, 'Nail Art', 'Beauty preference Nail care', 'Nails', 'Centi', 'before_688242bef3045.png', 'after_688242bf01a82.png', 4, '2025-07-24 07:27:11', '2025-07-24 07:27:11'),
(7, 'Lash Lift', 'Nice work for my eyebrow', 'Beauty', 'Bintang', 'before_688243289d943.png', NULL, 4, '2025-07-24 07:28:56', '2025-07-24 07:28:56');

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
(12, '2024_06_08_000000_create_galleries_table', 1),
(59, '0001_01_01_000000_create_users_table', 2),
(60, '0001_01_01_000001_create_cache_table', 2),
(61, '2024_01_01_000100_create_services_table', 2),
(62, '2024_01_01_000101_create_bookings_table', 2),
(63, '2024_01_01_000102_create_payments_table', 2),
(64, '2024_01_01_000103_create_settings_table', 2),
(65, '2024_01_01_000104_create_reviews_table', 2),
(66, '2024_01_01_000105_add_phone_to_users_table', 2),
(67, '2024_01_01_000106_add_payment_method_to_bookings_table', 2),
(68, '2024_01_01_000107_create_payment_methods_table', 2),
(69, '2024_01_01_000108_create_booking_times_table', 2),
(70, '2025_07_18_135552_create_galleries_table', 2),
(71, '2025_07_18_135553_add_home_address_and_final_price_to_bookings_table', 2),
(72, '2025_07_23_074307_add_client_to_galleries_table', 2),
(73, '2025_07_23_081602_create_stylists_table', 2),
(74, '2025_07_23_091315_create_vouchers_table', 2),
(75, '2025_07_23_091626_add_voucher_fields_to_bookings_table', 2),
(76, '2025_07_23_111807_update_vouchers_date_fields_to_datetime', 2),
(77, '2025_05_14_100000_add_midtrans_columns_to_bookings_table', 3),
(78, '2025_07_23_152349_add_payment_validation_fields_to_bookings_table', 4),
(79, '2025_07_23_153126_add_is_home_service_to_bookings_table', 5),
(80, '2025_07_23_224757_create_password_reset_tokens_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('ahmadkhadifar@gmail.com', '$2y$12$aARwsMwvrlU5KxhC48HJce0PbfgUAxPdXmXcfHSmVGOnf44APiNs6', '2025-07-24 04:40:18'),
('rapidtest404@gmail.com', '$2y$12$0Ku/YGz5Y2jiju0tc06Zyeq8AVudRGWJmdrk6Is8y20Zgw/S4t25G', '2025-07-23 16:40:21'),
('test@example.com', '$2y$12$/5FxWc701/rvL7LVh1/OT.hB/ZHiyA/s4k6g.cSYGLoZBj7S37R1W', '2025-07-23 15:57:18');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `method` enum('BCA','DANA','QRIS') NOT NULL,
  `amount` int(11) NOT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `booking_id`, `rating`, `comment`, `status`, `created_at`, `updated_at`) VALUES
(4, 3, NULL, 4, 'Eyelash nya baguss sesuai dengan keinginan sangat rapih. Pelayanan nya juga baik, ramah. Terimakasih, Sukaaaaa bangeettt', 'approved', '2025-07-24 07:31:25', '2025-07-24 07:31:25'),
(5, 3, NULL, 4, 'Eyelash nya cakep bangett ganyesel deh pokonya❤️❤️❤️🫰', 'approved', '2025-07-24 07:32:23', '2025-07-24 07:32:23'),
(6, 3, NULL, 3, 'Pelayanannya baik dan gerceppp suka bangett sama hasilnyaa😍😍', 'approved', '2025-07-24 07:33:13', '2025-07-24 07:33:13'),
(7, 2, NULL, 5, 'Eyelash good service, ramah, recomended', 'approved', '2025-07-24 07:37:07', '2025-07-24 07:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `home_service` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `home_price` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `duration`, `category`, `home_service`, `active`, `home_price`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Eyelash Natural', 'Complete bridal beauty treatment for your special day.', 90000, 45, 'Beauty', 1, 1, 140000, 'services/service_6a05c67a243e8.png', '2025-07-23 05:38:09', '2026-05-14 05:56:26'),
(2, 'Eyebrow Embroidery', 'Professional eyebrow embroidery for natural-looking brows', 250000, 90, 'Beauty', 1, 1, 300000, 'services/service_6a05c89e7b189.png', '2025-07-23 05:38:09', '2026-05-14 06:05:34'),
(3, 'Nail Art', 'Express your style with our creative and professional nail art service', 60000, 60, 'Nails', 1, 1, 110000, 'service_6882323fcf148.png', '2025-07-23 05:38:09', '2025-07-24 06:16:47'),
(5, 'Lash Lift', 'New service from our salon', 130000, 90, 'Beauty', 1, 1, 180000, 'service_68823d5cd4ea9.png', '2025-07-24 07:04:12', '2025-07-24 07:04:12');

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

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Celine Beauty', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(2, 'site_email', 'celinebeauty@eyelashbyceline.com', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(3, 'site_phone', '+62 877-8467-8679', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(4, 'site_address', 'Jl. Batu Belah I No.100D, RT.7/RW.4, Srengseng Sawah, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12630', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(5, 'open_hours', 'Monday - Saturday: 09:00-22:00, Sunday: 10:00-20:00', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(6, 'site_description', 'Celine Beauty - Professional Beauty Services for You', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(7, 'midtrans_server_key', 'SB-Mid-server-J-uBYz0-njZHqZQ0OJDaU5e_', NULL, NULL),
(8, 'midtrans_client_key', 'SB-Mid-client-bBtKtP5b-xqz8lVW', NULL, NULL),
(9, 'midtrans_merchant_id', 'G711845073', NULL, NULL),
(10, 'midtrans_environment', 'sandbox', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stylists`
--

CREATE TABLE `stylists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `specialty` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `available_services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`available_services`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stylists`
--

INSERT INTO `stylists` (`id`, `name`, `email`, `phone`, `specialty`, `bio`, `image`, `rating`, `experience_years`, `active`, `available_services`, `created_at`, `updated_at`) VALUES
(1, 'Arsya', 'arsya@celinebeauty.com', '+62 895-0347-6012', 'Nail Artist', NULL, 'stylist_68825d57d0405.png', 4.80, 3, 1, '[\"Hair Cut\",\"Hair Color\",\"Hair Styling\",\"Hair Treatment\"]', '2025-07-23 05:44:46', '2025-07-24 09:20:39'),
(2, 'Mutiara', 'mutiara@celinebeauty.com', '+1 234-567-8902', 'Beauty Consultant', NULL, 'stylist_68825d9e75d6c.png', 4.90, 4, 1, '[\"Facial Treatment\",\"Skin Analysis\",\"Chemical Peel\",\"Microdermabrasion\"]', '2025-07-23 05:44:46', '2025-07-24 09:21:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin Celine', 'admin@celinebeauty.com', NULL, NULL, '$2y$12$OtFTtUJ1nZtJ5eTCrMGrJuGdxYOxoWK4HPauM/AxswA2J5MUAJ4Xa', 'admin', 'QSvH4i3PXCsrEkJ6jWza2gXaaiLzrE8yK0ML5vm2OkIOLRdoXBZdkB2rJfOO', '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(3, 'User Celine', 'user@celinebeauty.com', NULL, NULL, '$2y$12$8PHQ5hJgaMYcVSJOP1GK6OjRQkWW4PAVW482qvNN0n1arLntO3gVq', 'user', NULL, '2025-07-23 05:38:09', '2025-07-23 05:38:09'),
(12, 'edgar', 'edgarrizky11@gmail.com', '085813670247', NULL, '$2y$12$sG1r8/77Xepn4bP2KQaJ6uWdly1CbsUSv3ZzwcrpS/xC2JgrmTwpK', 'user', NULL, '2025-07-24 06:48:52', '2025-07-24 06:48:52'),
(14, 'Ahmad Khadifar', 'ahmadkhadifar@gmail.com', '089666285670', NULL, '$2y$12$km9sq50dVPzY1Hd97mGake6iBg/s3MUzZY8MQ8Yt2GiZQNgeXSw.W', 'admin', NULL, '2026-05-14 03:35:31', '2026-05-14 03:35:31'),
(17, 'Samsul', 'samsull2324@gmail.com', '089582758272', NULL, '$2y$12$qFJ7730IqME6PJIyOErD4uR4EEEFJhsk1z9ixA4HeKqMK.vlkscoa', 'user', NULL, '2026-05-14 04:13:12', '2026-05-14 04:13:12');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('percentage','fixed') NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `min_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `name`, `description`, `type`, `value`, `min_amount`, `usage_limit`, `used_count`, `valid_from`, `valid_until`, `active`, `created_at`, `updated_at`) VALUES
(3, 'FIXED50K', 'Fixed Discount', 'Fixed discount - IDR 50,000 off your order', 'fixed', 50000.00, 150000.00, 200, 0, '2025-07-23 12:38:16', '2025-09-06 12:38:16', 1, '2025-07-23 05:38:16', '2025-07-23 05:38:16'),
(6, 'HELLOCELINE20', 'EYELASH PROMOTION VOUCHER', 'New Opening for our customer salon', 'fixed', 30000.00, 100000.00, 7, 0, '2025-07-24 00:00:00', '2025-07-31 00:00:00', 1, '2025-07-24 06:58:56', '2025-07-24 06:58:56'),
(7, 'BEAUTY2025', 'CELINEPROMO25', 'Promotion for service 2025', 'fixed', 100000.00, 1.00, 1, 0, '2025-08-12 00:00:00', '2025-08-20 00:00:00', 1, '2025-08-12 10:54:57', '2025-08-12 10:54:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_service_id_foreign` (`service_id`);

--
-- Indexes for table `booking_times`
--
ALTER TABLE `booking_times`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `stylists`
--
ALTER TABLE `stylists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stylists_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `booking_times`
--
ALTER TABLE `booking_times`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stylists`
--
ALTER TABLE `stylists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
