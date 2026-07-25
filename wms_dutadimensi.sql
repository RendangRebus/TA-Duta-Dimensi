-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2026 at 04:08 AM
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
-- Database: `wms_dutadimensi`
--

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
-- Table structure for table `incoming_forms`
--

CREATE TABLE `incoming_forms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `po_number` varchar(255) NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `precision_oil_gas` enum('Precision/Oil&gas','Precision','Oil&gas') NOT NULL,
  `dimension_type` enum('Dimensi','THK','Ø') NOT NULL DEFAULT 'Dimensi',
  `thickness` decimal(8,2) DEFAULT NULL,
  `width` decimal(8,2) DEFAULT NULL,
  `length` decimal(8,2) DEFAULT NULL,
  `diameter` decimal(8,2) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `unit` enum('Satuan','Pcs') NOT NULL DEFAULT 'Satuan',
  `rack_no` varchar(4) NOT NULL,
  `price` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incoming_materials`
--

CREATE TABLE `incoming_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `po_number` varchar(255) NOT NULL,
  `precision_oil_gas` enum('precision','oil_gas') NOT NULL,
  `dimensi_type` enum('diameter','thickness') DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `rack_no` varchar(255) NOT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `diameter` decimal(10,2) DEFAULT NULL,
  `diameter_length` decimal(10,2) DEFAULT NULL,
  `diameter_uom` varchar(255) DEFAULT NULL,
  `thickness` decimal(10,2) DEFAULT NULL,
  `width` decimal(10,2) DEFAULT NULL,
  `thickness_length` decimal(10,2) DEFAULT NULL,
  `thickness_uom` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `incoming_materials`
--

INSERT INTO `incoming_materials` (`id`, `serial_number`, `user_id`, `material_id`, `supplier_id`, `tanggal`, `po_number`, `precision_oil_gas`, `dimensi_type`, `qty`, `unit`, `rack_no`, `price`, `diameter`, `diameter_length`, `diameter_uom`, `thickness`, `width`, `thickness_length`, `thickness_uom`, `created_at`, `updated_at`) VALUES
(1, 'SN-MAT0001-260623-0001', 1, 1, 1, '2026-06-23', 'PODD-DSN', 'precision', 'thickness', 2, 'Pcs', 'RN17', 0.00, NULL, NULL, NULL, 12.00, 132.00, 1000.00, 'mm', '2026-06-22 20:23:18', '2026-06-22 20:35:35'),
(2, 'SN-MAT0001-260623-0002', 1, 1, 1, '2026-06-23', 'PODD-DSN-0102-0102', 'precision', 'thickness', 45, 'Pcs', 'RN01', 0.00, NULL, NULL, NULL, 12.00, 232.00, 2231.00, 'mm', '2026-06-22 20:29:58', '2026-07-19 22:45:15'),
(3, 'SN-MAT0003-260724-0001', 1, 3, 1, '2026-07-24', 'PODD-DSN', 'oil_gas', 'thickness', 24, 'Pcs', 'RN01', 0.00, NULL, NULL, NULL, 25.00, 12.00, 6.00, 'mm', '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(4, 'SN-MAT0003-260724-0002', 1, 3, 1, '2026-07-24', 'PODD-DSN', 'oil_gas', 'thickness', 24, 'Pcs', 'RN01', 0.00, NULL, NULL, NULL, 25.00, 12.00, 3.00, 'mm', '2026-07-23 19:02:52', '2026-07-23 19:04:34'),
(5, 'SN-MAT0001-260629-0001', 1, 1, 1, '2026-06-29', 'PODD-DSN', 'precision', 'diameter', 21, 'Pcs', 'RN04', 0.00, 0.00, 2.00, 'mm', NULL, NULL, NULL, NULL, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(6, 'SN-MAT0004-260724-0001', 1, 4, 1, '2026-07-24', 'PODD-DSN', 'oil_gas', 'thickness', 15, 'Pcs', 'RN01', 0.00, NULL, NULL, NULL, 25.00, 32.00, 17.00, 'cm', '2026-07-23 19:17:37', '2026-07-23 19:18:50');

-- --------------------------------------------------------

--
-- Table structure for table `invites`
--

CREATE TABLE `invites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `token` varchar(64) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invites`
--

INSERT INTO `invites` (`id`, `email`, `phone_number`, `token`, `role`, `created_at`, `updated_at`) VALUES
(2, 'habilmushani24@gmail.com', '081268145733', 'Jj0TfygTfjySF8KOMzHUOT1TKuUAaLfQ766FosK5FMi5OnpZyYTVVtgeo4Xs', 'user', '2026-06-21 04:12:20', '2026-06-21 04:12:20'),
(3, 'karra20055@gmail.com', '081268145733', 'ZXPjWuCWOAKb9cxSTrCOsDIsJCSxqy2Go2UtgI48jOerGlnnjnCiEeblnohI', 'user', '2026-06-21 04:14:03', '2026-06-21 04:14:03'),
(4, 'novalgian99@gmail.com', '082283761812', 'YbvuyyYjm7BzykxFDPYQLjbk7ScesascjADyrXnSZJgtlunsVZh9vKVn5Ouw', 'user', '2026-06-22 20:51:28', '2026-06-22 20:51:28');

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `material_name` varchar(150) NOT NULL,
  `dimensi` enum('Dimensi','THK','Diameter') NOT NULL DEFAULT 'Dimensi',
  `thk` decimal(10,2) DEFAULT 0.00,
  `diameter` decimal(10,2) DEFAULT 0.00,
  `satuan_ukur` enum('mm','cm','m','inch') NOT NULL DEFAULT 'mm',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `material_name`, `dimensi`, `thk`, `diameter`, `satuan_ukur`, `created_at`, `updated_at`) VALUES
(1, 'qwerty', 'THK', 12.00, 0.00, 'mm', '2026-06-22 20:20:22', '2026-06-22 20:20:22'),
(2, '123456', 'Diameter', 0.00, 23.00, 'mm', '2026-06-22 20:20:43', '2026-06-22 20:20:43'),
(3, 'besi', 'THK', 25.00, 0.00, 'mm', '2026-07-23 19:01:00', '2026-07-23 19:01:00'),
(4, 'BAJA', 'THK', 25.00, 0.00, 'cm', '2026-07-23 19:15:25', '2026-07-23 19:15:25');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_06_07_073058_materials', 1),
(6, '2026_06_07_112419_suppliers', 1),
(7, '2026_06_07_191827_add_wms_fields_to_users_table', 1),
(8, '2026_06_07_200232_add_avatar_status_username_to_users_table', 1),
(9, '2026_06_09_172708_create_incoming_materials_table', 1),
(10, '2026_06_11_121833_create_split_materials_table', 1),
(11, '2026_06_17_121656_create_part_numbers_table', 1),
(12, '2026_06_17_125451_create_incoming_forms_table', 1),
(13, '2026_06_17_190727_create_mtf_forms_table', 1),
(14, '2026_06_17_191351_add_stock_columns_to_part_numbers_table', 1),
(15, '2026_06_20_123103_add_short_code_to_suppliers_table', 1),
(16, '2026_06_20_123114_create_purchase_orders_table', 1),
(17, '2026_06_20_133237_fix_supplier_columns', 1),
(18, '2026_06_20_231943_add_no_drawing_to_mtf_forms_table', 1),
(19, '2026_06_20_233717_add_is_active_to_suppliers_table', 1),
(20, '2026_06_21_060225_create_invites_table', 1),
(21, '2026_06_21_094031_add_phone_number_to_invites_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mtf_forms`
--

CREATE TABLE `mtf_forms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pe_number` varchar(255) NOT NULL,
  `part_number_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `no_drawing` varchar(255) DEFAULT NULL,
  `dimensi` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL,
  `department` enum('Turning','CNC Milling','Milling Manual') NOT NULL,
  `car_no` varchar(255) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mtf_forms`
--

INSERT INTO `mtf_forms` (`id`, `pe_number`, `part_number_id`, `material_id`, `no_drawing`, `dimensi`, `qty`, `department`, `car_no`, `remark`, `user_id`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 'iuiu9', 1, 1, 'jklkl', '12.00 x 132.00 x 1000.00', 1, 'Milling Manual', NULL, NULL, 1, '2026-06-23', '2026-06-22 20:40:10', '2026-06-22 20:40:10'),
(2, '123', 117, 4, '456', '25.00 x 32.00 x 17.00', 1, 'Turning', '-', '-', 1, '2026-07-24', '2026-07-23 19:27:04', '2026-07-23 19:27:04');

-- --------------------------------------------------------

--
-- Table structure for table `part_numbers`
--

CREATE TABLE `part_numbers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `incoming_material_id` bigint(20) UNSIGNED NOT NULL,
  `part_number` varchar(50) NOT NULL,
  `status` enum('available','processed','split') NOT NULL DEFAULT 'available',
  `incoming` int(11) NOT NULL DEFAULT 1,
  `issuing` int(11) NOT NULL DEFAULT 0,
  `mtf` int(11) NOT NULL DEFAULT 0,
  `balance` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `part_numbers`
--

INSERT INTO `part_numbers` (`id`, `incoming_material_id`, `part_number`, `status`, `incoming`, `issuing`, `mtf`, `balance`, `created_at`, `updated_at`) VALUES
(1, 1, 'PN-MAT0001-260623-00001', 'split', 1, 0, 1, 0, '2026-06-22 20:23:19', '2026-06-22 20:40:10'),
(2, 1, 'PN-MAT0001-260623-00002', 'split', 1, 0, 0, 1, '2026-06-22 20:23:19', '2026-06-22 20:35:35'),
(3, 2, 'PN-MAT0001-260623-00003', 'split', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-07-19 22:45:15'),
(4, 2, 'PN-MAT0001-260623-00004', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(5, 2, 'PN-MAT0001-260623-00005', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(6, 2, 'PN-MAT0001-260623-00006', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(7, 2, 'PN-MAT0001-260623-00007', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(8, 2, 'PN-MAT0001-260623-00008', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(9, 2, 'PN-MAT0001-260623-00009', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(10, 2, 'PN-MAT0001-260623-00010', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(11, 2, 'PN-MAT0001-260623-00011', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(12, 2, 'PN-MAT0001-260623-00012', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(13, 2, 'PN-MAT0001-260623-00013', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(14, 2, 'PN-MAT0001-260623-00014', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(15, 2, 'PN-MAT0001-260623-00015', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(16, 2, 'PN-MAT0001-260623-00016', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(17, 2, 'PN-MAT0001-260623-00017', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(18, 2, 'PN-MAT0001-260623-00018', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(19, 2, 'PN-MAT0001-260623-00019', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(20, 2, 'PN-MAT0001-260623-00020', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(21, 2, 'PN-MAT0001-260623-00021', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(22, 2, 'PN-MAT0001-260623-00022', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(23, 2, 'PN-MAT0001-260623-00023', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(24, 2, 'PN-MAT0001-260623-00024', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(25, 2, 'PN-MAT0001-260623-00025', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(26, 2, 'PN-MAT0001-260623-00026', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(27, 2, 'PN-MAT0001-260623-00027', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(28, 2, 'PN-MAT0001-260623-00028', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(29, 2, 'PN-MAT0001-260623-00029', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(30, 2, 'PN-MAT0001-260623-00030', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(31, 2, 'PN-MAT0001-260623-00031', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(32, 2, 'PN-MAT0001-260623-00032', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(33, 2, 'PN-MAT0001-260623-00033', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(34, 2, 'PN-MAT0001-260623-00034', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(35, 2, 'PN-MAT0001-260623-00035', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(36, 2, 'PN-MAT0001-260623-00036', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(37, 2, 'PN-MAT0001-260623-00037', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(38, 2, 'PN-MAT0001-260623-00038', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(39, 2, 'PN-MAT0001-260623-00039', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(40, 2, 'PN-MAT0001-260623-00040', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(41, 2, 'PN-MAT0001-260623-00041', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(42, 2, 'PN-MAT0001-260623-00042', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(43, 2, 'PN-MAT0001-260623-00043', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(44, 2, 'PN-MAT0001-260623-00044', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(45, 2, 'PN-MAT0001-260623-00045', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(46, 2, 'PN-MAT0001-260623-00046', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(47, 2, 'PN-MAT0001-260623-00047', 'available', 1, 0, 0, 1, '2026-06-22 20:29:58', '2026-06-22 20:29:58'),
(48, 3, 'PN-MAT0003-260724-00001', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(49, 3, 'PN-MAT0003-260724-00002', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(50, 3, 'PN-MAT0003-260724-00003', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(51, 3, 'PN-MAT0003-260724-00004', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(52, 3, 'PN-MAT0003-260724-00005', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(53, 3, 'PN-MAT0003-260724-00006', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(54, 3, 'PN-MAT0003-260724-00007', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(55, 3, 'PN-MAT0003-260724-00008', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(56, 3, 'PN-MAT0003-260724-00009', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(57, 3, 'PN-MAT0003-260724-00010', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(58, 3, 'PN-MAT0003-260724-00011', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(59, 3, 'PN-MAT0003-260724-00012', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(60, 3, 'PN-MAT0003-260724-00013', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(61, 3, 'PN-MAT0003-260724-00014', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(62, 3, 'PN-MAT0003-260724-00015', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(63, 3, 'PN-MAT0003-260724-00016', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(64, 3, 'PN-MAT0003-260724-00017', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(65, 3, 'PN-MAT0003-260724-00018', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(66, 3, 'PN-MAT0003-260724-00019', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(67, 3, 'PN-MAT0003-260724-00020', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(68, 3, 'PN-MAT0003-260724-00021', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(69, 3, 'PN-MAT0003-260724-00022', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(70, 3, 'PN-MAT0003-260724-00023', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(71, 3, 'PN-MAT0003-260724-00024', 'available', 1, 0, 0, 1, '2026-07-23 19:02:51', '2026-07-23 19:02:51'),
(72, 4, 'PN-MAT0003-260724-00025', 'split', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:04:34'),
(73, 4, 'PN-MAT0003-260724-00026', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(74, 4, 'PN-MAT0003-260724-00027', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(75, 4, 'PN-MAT0003-260724-00028', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(76, 4, 'PN-MAT0003-260724-00029', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(77, 4, 'PN-MAT0003-260724-00030', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(78, 4, 'PN-MAT0003-260724-00031', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(79, 4, 'PN-MAT0003-260724-00032', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(80, 4, 'PN-MAT0003-260724-00033', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(81, 4, 'PN-MAT0003-260724-00034', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(82, 4, 'PN-MAT0003-260724-00035', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(83, 4, 'PN-MAT0003-260724-00036', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(84, 4, 'PN-MAT0003-260724-00037', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(85, 4, 'PN-MAT0003-260724-00038', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(86, 4, 'PN-MAT0003-260724-00039', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(87, 4, 'PN-MAT0003-260724-00040', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(88, 4, 'PN-MAT0003-260724-00041', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(89, 4, 'PN-MAT0003-260724-00042', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(90, 4, 'PN-MAT0003-260724-00043', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(91, 4, 'PN-MAT0003-260724-00044', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(92, 4, 'PN-MAT0003-260724-00045', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(93, 4, 'PN-MAT0003-260724-00046', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(94, 4, 'PN-MAT0003-260724-00047', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(95, 4, 'PN-MAT0003-260724-00048', 'available', 1, 0, 0, 1, '2026-07-23 19:02:52', '2026-07-23 19:02:52'),
(96, 5, 'PN-MAT0001-260629-00048', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(97, 5, 'PN-MAT0001-260629-00049', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(98, 5, 'PN-MAT0001-260629-00050', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(99, 5, 'PN-MAT0001-260629-00051', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(100, 5, 'PN-MAT0001-260629-00052', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(101, 5, 'PN-MAT0001-260629-00053', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(102, 5, 'PN-MAT0001-260629-00054', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(103, 5, 'PN-MAT0001-260629-00055', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(104, 5, 'PN-MAT0001-260629-00056', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(105, 5, 'PN-MAT0001-260629-00057', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(106, 5, 'PN-MAT0001-260629-00058', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(107, 5, 'PN-MAT0001-260629-00059', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(108, 5, 'PN-MAT0001-260629-00060', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(109, 5, 'PN-MAT0001-260629-00061', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(110, 5, 'PN-MAT0001-260629-00062', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(111, 5, 'PN-MAT0001-260629-00063', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(112, 5, 'PN-MAT0001-260629-00064', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(113, 5, 'PN-MAT0001-260629-00065', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(114, 5, 'PN-MAT0001-260629-00066', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(115, 5, 'PN-MAT0001-260629-00067', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(116, 5, 'PN-MAT0001-260629-00068', 'available', 1, 0, 0, 1, '2026-07-23 19:03:33', '2026-07-23 19:03:33'),
(117, 6, 'PN-MAT0004-260724-00001', 'split', 1, 0, 1, 0, '2026-07-23 19:17:37', '2026-07-23 19:27:04'),
(118, 6, 'PN-MAT0004-260724-00002', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(119, 6, 'PN-MAT0004-260724-00003', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(120, 6, 'PN-MAT0004-260724-00004', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(121, 6, 'PN-MAT0004-260724-00005', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(122, 6, 'PN-MAT0004-260724-00006', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(123, 6, 'PN-MAT0004-260724-00007', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(124, 6, 'PN-MAT0004-260724-00008', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(125, 6, 'PN-MAT0004-260724-00009', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(126, 6, 'PN-MAT0004-260724-00010', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(127, 6, 'PN-MAT0004-260724-00011', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(128, 6, 'PN-MAT0004-260724-00012', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(129, 6, 'PN-MAT0004-260724-00013', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(130, 6, 'PN-MAT0004-260724-00014', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37'),
(131, 6, 'PN-MAT0004-260724-00015', 'available', 1, 0, 0, 1, '2026-07-23 19:17:37', '2026-07-23 19:17:37');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `split_materials`
--

CREATE TABLE `split_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `incoming_material_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `part_number` varchar(255) NOT NULL,
  `split_method` varchar(255) NOT NULL,
  `cut_value` decimal(10,2) NOT NULL,
  `cut_qty` int(11) NOT NULL,
  `kerf` decimal(8,2) NOT NULL DEFAULT 0.00,
  `remnant` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `split_materials`
--

INSERT INTO `split_materials` (`id`, `incoming_material_id`, `user_id`, `part_number`, `split_method`, `cut_value`, `cut_qty`, `kerf`, `remnant`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'SN-MAT0001-260623-0001-S1', 'length', 1232.00, 1, 0.00, 1000.00, '2026-06-22 20:34:36', '2026-06-22 20:34:36'),
(2, 1, 1, 'SN-MAT0001-260623-0001-S2', 'width', 100.00, 1, 0.00, 132.00, '2026-06-22 20:35:35', '2026-06-22 20:35:35'),
(3, 2, 1, 'SN-MAT0001-260623-0002-S1', 'length', 1.00, 1, 0.00, 2231.00, '2026-07-19 22:45:15', '2026-07-19 22:45:15'),
(4, 4, 1, 'SN-MAT0003-260724-0002-S1', 'length', 3.00, 1, 0.00, 3.00, '2026-07-23 19:04:34', '2026-07-23 19:04:34'),
(5, 6, 1, 'SN-MAT0004-260724-0001-S1', 'length', 15.00, 1, 0.00, 17.00, '2026-07-23 19:18:50', '2026-07-23 19:18:50');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_code` varchar(255) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `pic_name` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_code`, `supplier_name`, `pic_name`, `phone_number`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PODD-DSN', 'PT Digital Solusi Nusantara', 'qwerty', '081268145733', 'qwerty@gmail.com', 'BATAM', 1, '2026-06-22 20:21:42', '2026-07-24 00:23:28'),
(2, 'PODD-QWERTY', 'PT. INDONESIA', 'qwerty', '12345678', 'habilmushani0102@gmail.com', 'BATAM', 1, '2026-07-23 19:20:37', '2026-07-23 19:21:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `session_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone_number`, `email_verified_at`, `password`, `role`, `session_id`, `avatar`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Habil Mushani', 'habil_admin', 'habilmushani0102@gmail.com', '081268145733', NULL, '$2y$10$IlqF09N26Oj61oS.DXBqTOUvYTwsp5AJ2yvSLroJAi9HPpf37Erha', 'admin', 'Ew9FAHjBgat22olI7ZdeV7KpC3QFxlRdj0o22DBg', 'avatars/ffOyi143yqIEb6Yxxrz4Pl0oG0ebI7w33xiJWPYj.jpg', 'active', NULL, '2026-06-21 03:54:12', '2026-07-24 00:19:01'),
(2, '123', 'CACA', 'admin@dutadimensi.id', '081268145733', NULL, '$2y$10$LG71ISNRFmc6gaouDxqeZexOtVg5h5MSMO4KT1CT/qJIKFcBAR09K', 'user', NULL, NULL, 'active', NULL, '2026-07-23 19:24:13', '2026-07-23 19:24:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `incoming_forms`
--
ALTER TABLE `incoming_forms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `incoming_forms_serial_number_unique` (`serial_number`),
  ADD KEY `incoming_forms_material_id_foreign` (`material_id`),
  ADD KEY `incoming_forms_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `incoming_materials`
--
ALTER TABLE `incoming_materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `incoming_materials_serial_number_unique` (`serial_number`),
  ADD KEY `incoming_materials_user_id_foreign` (`user_id`),
  ADD KEY `incoming_materials_material_id_foreign` (`material_id`),
  ADD KEY `incoming_materials_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `invites`
--
ALTER TABLE `invites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invites_email_unique` (`email`),
  ADD UNIQUE KEY `invites_token_unique` (`token`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mtf_forms`
--
ALTER TABLE `mtf_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mtf_forms_part_number_id_foreign` (`part_number_id`),
  ADD KEY `mtf_forms_material_id_foreign` (`material_id`),
  ADD KEY `mtf_forms_user_id_foreign` (`user_id`);

--
-- Indexes for table `part_numbers`
--
ALTER TABLE `part_numbers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `part_numbers_part_number_unique` (`part_number`),
  ADD KEY `part_numbers_incoming_material_id_foreign` (`incoming_material_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `split_materials`
--
ALTER TABLE `split_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `split_materials_incoming_material_id_foreign` (`incoming_material_id`),
  ADD KEY `split_materials_user_id_foreign` (`user_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `suppliers_supplier_code_unique` (`supplier_code`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incoming_forms`
--
ALTER TABLE `incoming_forms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incoming_materials`
--
ALTER TABLE `incoming_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `invites`
--
ALTER TABLE `invites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `mtf_forms`
--
ALTER TABLE `mtf_forms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `part_numbers`
--
ALTER TABLE `part_numbers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `split_materials`
--
ALTER TABLE `split_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `incoming_forms`
--
ALTER TABLE `incoming_forms`
  ADD CONSTRAINT `incoming_forms_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `incoming_forms_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `incoming_materials`
--
ALTER TABLE `incoming_materials`
  ADD CONSTRAINT `incoming_materials_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `incoming_materials_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `incoming_materials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `mtf_forms`
--
ALTER TABLE `mtf_forms`
  ADD CONSTRAINT `mtf_forms_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mtf_forms_part_number_id_foreign` FOREIGN KEY (`part_number_id`) REFERENCES `part_numbers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mtf_forms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `part_numbers`
--
ALTER TABLE `part_numbers`
  ADD CONSTRAINT `part_numbers_incoming_material_id_foreign` FOREIGN KEY (`incoming_material_id`) REFERENCES `incoming_materials` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `split_materials`
--
ALTER TABLE `split_materials`
  ADD CONSTRAINT `split_materials_incoming_material_id_foreign` FOREIGN KEY (`incoming_material_id`) REFERENCES `incoming_materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `split_materials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
