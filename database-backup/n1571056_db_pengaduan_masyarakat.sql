-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 22, 2025 at 03:28 PM
-- Server version: 10.11.14-MariaDB-cll-lve
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `n1571056_db_pengaduan_masyarakat`
--

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengaduan_id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attachments`
--

INSERT INTO `attachments` (`id`, `pengaduan_id`, `filename`, `file_path`, `mime_type`, `created_at`, `updated_at`) VALUES
(6, 6, '1754449987_Gambar-1-Tahapan-Metode-RAD-Sumber-bitlabsid.png', 'attachments/1754449987_Gambar-1-Tahapan-Metode-RAD-Sumber-bitlabsid.png', 'image/png', '2025-08-05 20:13:07', '2025-08-05 20:13:07'),
(7, 7, '1754450047_TURNITIN AI.png', 'attachments/1754450047_TURNITIN AI.png', 'image/png', '2025-08-05 20:14:07', '2025-08-05 20:14:07'),
(8, 9, '1754450666_User Flow Sederhana.docx', 'attachments/1754450666_User Flow Sederhana.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', '2025-08-05 20:24:26', '2025-08-05 20:24:26'),
(9, 10, '1754450687_Tugas ke-2 PAI.pdf', 'attachments/1754450687_Tugas ke-2 PAI.pdf', 'application/pdf', '2025-08-05 20:24:47', '2025-08-05 20:24:47'),
(10, 11, '1754453478_Screenshot 2024-10-25 122938.png', 'attachments/1754453478_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-05 21:11:18', '2025-08-05 21:11:18'),
(11, 12, '1754456312_IMG_7563(1).PNG', 'attachments/1754456312_IMG_7563(1).PNG', 'image/png', '2025-08-05 21:58:32', '2025-08-05 21:58:32'),
(12, 13, '1754536136_IMG_7563(1).PNG', 'attachments/1754536136_IMG_7563(1).PNG', 'image/png', '2025-08-06 20:08:56', '2025-08-06 20:08:56'),
(13, 17, '1754552664_Screenshot 2024-10-25 122938.png', 'attachments/1754552664_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-07 00:44:24', '2025-08-07 00:44:24'),
(14, 18, '1754552694_Screenshot 2024-10-25 122938.png', 'attachments/1754552694_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-07 07:44:54', '2025-08-07 07:44:54'),
(15, 21, '1754641334_IMG_2280.png', 'attachments/1754641334_IMG_2280.png', 'image/png', '2025-08-08 08:22:14', '2025-08-08 08:22:14'),
(16, 22, '1754641675_Transformasi.png', 'attachments/1754641675_Transformasi.png', 'image/png', '2025-08-08 08:27:55', '2025-08-08 08:27:55'),
(17, 23, '1755345538_WhatsApp Image 2025-08-08 at 15.29.19.jpeg', 'attachments/1755345538_WhatsApp Image 2025-08-08 at 15.29.19.jpeg', 'image/jpeg', '2025-08-16 11:58:58', '2025-08-16 11:58:58');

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
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2024_08_20_133803_create_roles_table', 1),
(7, '2024_08_20_133822_alter_users_table', 1),
(8, '2025_08_05_153526_create_statuses_table', 2),
(9, '2025_08_05_153527_create_pengaduans_table', 2),
(10, '2025_08_05_153527_create_tickets_table', 2),
(11, '2025_08_05_153528_create_attachments_table', 2),
(12, '2025_08_06_040131_add_comment_to_pengaduans_table', 3),
(13, '2025_08_06_042439_create_ticket_attachments_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `pengaduans`
--

CREATE TABLE `pengaduans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `status_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(10) UNSIGNED DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaduans`
--

INSERT INTO `pengaduans` (`id`, `user_id`, `subject`, `body`, `status_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(6, 7, 'Odit ullamco ex ad d', 'Officia voluptatem', 3, NULL, NULL, '2025-08-05 20:13:07', '2025-08-24 07:38:47'),
(7, 7, 'Sunt ut perspiciatis', 'Incidunt amet vita', 3, 5, 'asdasdasdasd', '2025-08-05 20:14:07', '2025-08-07 00:41:27'),
(9, 7, 'asd', 'asd', 1, NULL, NULL, '2025-08-05 20:24:26', '2025-08-05 20:24:26'),
(10, 7, 'asd', 'asd', 1, NULL, NULL, '2025-08-05 20:24:47', '2025-08-05 20:24:47'),
(11, 8, 'asd', 'asd', 2, NULL, NULL, '2025-08-05 21:11:18', '2025-08-05 21:13:34'),
(12, 8, 'asd', 'asd', 2, NULL, NULL, '2025-08-05 21:58:32', '2025-08-06 22:24:13'),
(13, 9, 'Dana tidak disalurkan dengan baik', 'Berdasarkan pengamatan dan informasi yang saya saksikan terdapat beberapa hal yang menjadi keprihatinan masyarakat tentang dana desa. papan informasi atau sosialisasi terbuka mengenai jumlah dana desa yang diterima dan rincian penggunaannya. Masyarakat tidak mengetahui proyek apa saja yang dibiayai oleh dana tersebut.\r\n\r\nMohon bisa untuk ditindaklanjuti', 2, NULL, NULL, '2025-08-06 20:08:56', '2025-08-06 20:15:01'),
(14, 14, 'Kades', 'Kades sering tidak masuk kekantor', 3, NULL, NULL, '2025-08-06 22:56:27', '2025-08-06 23:04:11'),
(15, 14, 'Dana bansos', 'Tidak tepat sasaran', 2, NULL, NULL, '2025-08-06 23:09:55', '2025-08-06 23:15:35'),
(16, 14, 'Dana bansos', 'Tidak tepat sasaran', 3, NULL, NULL, '2025-08-06 23:09:57', '2025-08-07 16:00:09'),
(17, 7, 'test time', 'test time', 1, NULL, NULL, '2025-08-07 00:44:24', '2025-08-07 00:44:24'),
(18, 7, 'test time', 'test time', 3, 5, 'Terima kasih bantuannya, saya merasa puas atas layanan ini', '2025-08-07 07:44:54', '2025-08-07 08:28:33'),
(19, 14, 'Desa', 'Perangkat desa kurang ramah', 3, 5, 'Good', '2025-08-07 08:27:24', '2025-08-07 08:30:35'),
(20, 17, 'Kades', 'Kades berulah', 3, 5, NULL, '2025-08-08 08:02:18', '2025-08-08 08:10:10'),
(21, 18, 'Perangkat desa', 'Sering tidak masuk kekantor', 3, NULL, NULL, '2025-08-08 08:22:14', '2025-08-08 08:28:15'),
(22, 19, 'Dana tidak disalurkan dengan baik', 'Mohon dong', 1, NULL, NULL, '2025-08-08 08:27:55', '2025-08-08 08:27:55'),
(23, 14, 'kades jarang masuk', 'bskjsihid', 3, NULL, NULL, '2025-08-16 11:58:58', '2025-08-16 12:10:14'),
(24, 19, 'Kades sering tidak ada di tempat', 'Mohon ditindaklanjuti dan disikapi kades yang sering tidak ada di desa ABC kelurahan XYZ. kades sering tidak hadir dan menyusahkan masyarakat karena proses administrasi seringkali terhambat', 1, NULL, NULL, '2025-09-13 04:18:19', '2025-09-13 04:18:19');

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
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'admin', NULL, NULL),
(2, 'user', NULL, NULL),
(3, 'petugas', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'baru', '2025-08-05 01:53:12', '2025-08-05 01:53:12'),
(2, 'diproses', '2025-08-05 01:53:12', '2025-08-05 01:53:12'),
(3, 'selesai', '2025-08-05 01:53:12', '2025-08-05 01:53:12'),
(4, 'ditolak', '2025-08-05 01:53:12', '2025-08-05 01:53:12');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengaduan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'reply',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `pengaduan_id`, `user_id`, `message`, `type`, `created_at`, `updated_at`) VALUES
(17, 6, 7, 'Officia voluptatem', 'reply', '2025-08-05 20:13:07', '2025-08-05 20:13:07'),
(18, 7, 7, 'Incidunt amet vita', 'reply', '2025-08-05 20:14:07', '2025-08-05 20:14:07'),
(19, 6, 1, 'Segera kami sikapi', 'reply', '2025-08-05 20:17:13', '2025-08-05 20:17:13'),
(20, 6, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'diproses\'', 'status_update', '2025-08-05 20:18:58', '2025-08-05 20:18:58'),
(21, 7, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-05 20:19:45', '2025-08-05 20:19:45'),
(38, 9, 1, 'asd', 'reply', '2025-08-05 22:02:04', '2025-08-05 22:02:04'),
(39, 9, 1, 'daasd as das das das das d', 'reply', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(40, 13, 9, 'Berdasarkan pengamatan dan informasi yang saya saksikan terdapat beberapa hal yang menjadi keprihatinan masyarakat tentang dana desa. papan informasi atau sosialisasi terbuka mengenai jumlah dana desa yang diterima dan rincian penggunaannya. Masyarakat tidak mengetahui proyek apa saja yang dibiayai oleh dana tersebut.\r\n\r\nMohon bisa untuk ditindaklanjuti', 'reply', '2025-08-06 20:08:56', '2025-08-06 20:08:56'),
(41, 13, 9, 'Mohon disegerakan', 'reply', '2025-08-06 20:09:18', '2025-08-06 20:09:18'),
(42, 13, 1, 'Laporan anda sudah kami terima dan kami proses\r\nterima kasih telah menghubungi kami, berikut adalah bukti dari proses  tinjauan lapangan dari pihak yang memiliki kewenangan dalam tugas monitoring penyaluran dana desa', 'reply', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(43, 13, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'diproses\'', 'status_update', '2025-08-06 20:15:01', '2025-08-06 20:15:01'),
(44, 13, 1, 'Laporan sudah diselesaikan', 'reply', '2025-08-06 20:19:02', '2025-08-06 20:19:02'),
(46, 6, 7, 'asdasdsad', 'reply', '2025-08-06 22:05:43', '2025-08-06 22:05:43'),
(47, 6, 7, 'aaaaaaaaaaaa', 'reply', '2025-08-06 22:06:32', '2025-08-06 22:06:32'),
(48, 12, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'diproses\'', 'status_update', '2025-08-06 22:19:16', '2025-08-06 22:19:16'),
(49, 12, 1, 'Status pengaduan diubah dari \'diproses\' menjadi \'selesai\'', 'status_update', '2025-08-06 22:19:32', '2025-08-06 22:19:32'),
(50, 12, 1, 'Status pengaduan diubah dari \'selesai\' menjadi \'ditolak\'', 'status_update', '2025-08-06 22:19:45', '2025-08-06 22:19:45'),
(51, 12, 1, 'test', 'reply', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(52, 12, 1, 'Status pengaduan diubah dari \'ditolak\' menjadi \'diproses\'', 'status_update', '2025-08-06 22:24:13', '2025-08-06 22:24:13'),
(53, 12, 8, 'waduh, ko gtu sih...', 'reply', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(54, 14, 14, 'Kades sering tidak masuk kekantor', 'reply', '2025-08-06 22:56:27', '2025-08-06 22:56:27'),
(55, 10, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'baru\'', 'status_update', '2025-08-06 23:01:26', '2025-08-06 23:01:26'),
(56, 10, 1, 'Oke', 'reply', '2025-08-06 23:01:38', '2025-08-06 23:01:38'),
(57, 14, 1, 'Baik', 'reply', '2025-08-06 23:02:19', '2025-08-06 23:02:19'),
(58, 14, 1, 'Sdh di TL', 'reply', '2025-08-06 23:02:36', '2025-08-06 23:02:36'),
(59, 14, 1, 'Sdh', 'reply', '2025-08-06 23:03:29', '2025-08-06 23:03:29'),
(60, 14, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-06 23:04:11', '2025-08-06 23:04:11'),
(61, 14, 1, 'Oke', 'reply', '2025-08-06 23:04:26', '2025-08-06 23:04:26'),
(62, 15, 14, 'Tidak tepat sasaran', 'reply', '2025-08-06 23:09:55', '2025-08-06 23:09:55'),
(63, 16, 14, 'Tidak tepat sasaran', 'reply', '2025-08-06 23:09:57', '2025-08-06 23:09:57'),
(64, 15, 14, 'Segerra di TL', 'reply', '2025-08-06 23:14:31', '2025-08-06 23:14:31'),
(65, 15, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'diproses\'', 'status_update', '2025-08-06 23:15:35', '2025-08-06 23:15:35'),
(66, 15, 1, 'Baik segera kami proses', 'reply', '2025-08-06 23:15:55', '2025-08-06 23:15:55'),
(67, 17, 7, 'test time', 'reply', '2025-08-07 00:44:24', '2025-08-07 00:44:24'),
(68, 18, 7, 'test time', 'reply', '2025-08-07 07:44:54', '2025-08-07 07:44:54'),
(69, 18, 1, 'Sudah dibantu ya', 'reply', '2025-08-07 08:25:44', '2025-08-07 08:25:44'),
(70, 18, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-07 08:26:10', '2025-08-07 08:26:10'),
(71, 19, 14, 'Perangkat desa kurang ramah', 'reply', '2025-08-07 08:27:24', '2025-08-07 08:27:24'),
(72, 19, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-07 08:28:35', '2025-08-07 08:28:35'),
(73, 19, 1, 'Sdh di TL', 'reply', '2025-08-07 08:28:47', '2025-08-07 08:28:47'),
(74, 16, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-07 16:00:09', '2025-08-07 16:00:09'),
(75, 20, 17, 'Kades berulah', 'reply', '2025-08-08 08:02:18', '2025-08-08 08:02:18'),
(76, 20, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-08 08:07:13', '2025-08-08 08:07:13'),
(77, 20, 1, 'Baik sdh di TL', 'reply', '2025-08-08 08:08:03', '2025-08-08 08:08:03'),
(78, 21, 18, 'Sering tidak masuk kekantor', 'reply', '2025-08-08 08:22:14', '2025-08-08 08:22:14'),
(79, 22, 19, 'Mohon dong', 'reply', '2025-08-08 08:27:55', '2025-08-08 08:27:55'),
(80, 21, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'selesai\'', 'status_update', '2025-08-08 08:28:15', '2025-08-08 08:28:15'),
(81, 21, 1, 'Baik sdh diproses', 'reply', '2025-08-08 08:28:33', '2025-08-08 08:28:33'),
(82, 22, 1, 'Sudah di FU ya', 'reply', '2025-08-08 08:28:45', '2025-08-08 08:28:45'),
(83, 23, 14, 'bskjsihid', 'reply', '2025-08-16 11:58:58', '2025-08-16 11:58:58'),
(84, 23, 1, 'Status pengaduan diubah dari \'baru\' menjadi \'diproses\'', 'status_update', '2025-08-16 12:04:09', '2025-08-16 12:04:09'),
(85, 23, 1, 'Status pengaduan diubah dari \'diproses\' menjadi \'diproses\'', 'status_update', '2025-08-16 12:04:12', '2025-08-16 12:04:12'),
(86, 23, 1, 'Status pengaduan diubah dari \'diproses\' menjadi \'diproses\'', 'status_update', '2025-08-16 12:04:15', '2025-08-16 12:04:15'),
(87, 23, 1, 'baik akan segera diproses', 'reply', '2025-08-16 12:08:58', '2025-08-16 12:08:58'),
(88, 23, 1, 'Status pengaduan diubah dari \'diproses\' menjadi \'selesai\'', 'status_update', '2025-08-16 12:10:14', '2025-08-16 12:10:14'),
(89, 6, 1, 'Status pengaduan diubah dari \'diproses\' menjadi \'selesai\'', 'status_update', '2025-08-24 07:38:47', '2025-08-24 07:38:47'),
(90, 24, 19, 'Mohon ditindaklanjuti dan disikapi kades yang sering tidak ada di desa ABC kelurahan XYZ. kades sering tidak hadir dan menyusahkan masyarakat karena proses administrasi seringkali terhambat', 'reply', '2025-09-13 04:18:19', '2025-09-13 04:18:19');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_attachments`
--

CREATE TABLE `ticket_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_attachments`
--

INSERT INTO `ticket_attachments` (`id`, `ticket_id`, `filename`, `file_path`, `mime_type`, `created_at`, `updated_at`) VALUES
(12, 38, '1754456524_IMG_7563(1).PNG', 'attachments/1754456524_IMG_7563(1).PNG', 'image/png', '2025-08-05 22:02:04', '2025-08-05 22:02:04'),
(13, 39, '1754456554_Screenshot 2024-10-25 121303.png', 'attachments/1754456554_Screenshot 2024-10-25 121303.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(14, 39, '1754456554_Screenshot 2024-10-25 122938.png', 'attachments/1754456554_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(15, 39, '1754456554_Screenshot 2024-10-25 123032.png', 'attachments/1754456554_Screenshot 2024-10-25 123032.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(16, 39, '1754456554_Screenshot 2024-10-25 124244.png', 'attachments/1754456554_Screenshot 2024-10-25 124244.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(17, 39, '1754456554_Screenshot 2024-10-25 153358.png', 'attachments/1754456554_Screenshot 2024-10-25 153358.png', 'image/png', '2025-08-05 22:02:34', '2025-08-05 22:02:34'),
(18, 42, '1754536469_dana-desa-oki.jpeg', 'attachments/1754536469_dana-desa-oki.jpeg', 'image/jpeg', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(19, 42, '1754536469_images.jpeg', 'attachments/1754536469_images.jpeg', 'image/jpeg', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(20, 42, '1754536469_penandatanganan-pakta-integritas-pengelolaan-dana-desa_20180508_142140.jpg', 'attachments/1754536469_penandatanganan-pakta-integritas-pengelolaan-dana-desa_20180508_142140.jpg', 'image/jpeg', '2025-08-06 20:14:29', '2025-08-06 20:14:29'),
(21, 44, '1754536742_images.jpeg', 'attachments/1754536742_images.jpeg', 'image/jpeg', '2025-08-06 20:19:02', '2025-08-06 20:19:02'),
(22, 46, '1754543143_IMG_7563(1).PNG', 'attachments/1754543143_IMG_7563(1).PNG', 'image/png', '2025-08-06 22:05:43', '2025-08-06 22:05:43'),
(23, 47, '1754543192_Screenshot 2024-10-25 153613.png', 'attachments/1754543192_Screenshot 2024-10-25 153613.png', 'image/png', '2025-08-06 22:06:32', '2025-08-06 22:06:32'),
(24, 51, '1754544067_Screenshot 2024-10-25 121303.png', 'attachments/1754544067_Screenshot 2024-10-25 121303.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(25, 51, '1754544067_Screenshot 2024-10-25 122938.png', 'attachments/1754544067_Screenshot 2024-10-25 122938.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(26, 51, '1754544067_Screenshot 2024-10-25 123032.png', 'attachments/1754544067_Screenshot 2024-10-25 123032.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(27, 51, '1754544067_Screenshot 2024-10-25 124244.png', 'attachments/1754544067_Screenshot 2024-10-25 124244.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(28, 51, '1754544067_Screenshot 2024-10-25 153358.png', 'attachments/1754544067_Screenshot 2024-10-25 153358.png', 'image/png', '2025-08-06 22:21:07', '2025-08-06 22:21:07'),
(29, 53, '1754544290_Screenshot 2024-10-26 103634.png', 'attachments/1754544290_Screenshot 2024-10-26 103634.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(30, 53, '1754544290_Screenshot 2024-10-26 103744.png', 'attachments/1754544290_Screenshot 2024-10-26 103744.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(31, 53, '1754544290_Screenshot 2024-10-26 122636.png', 'attachments/1754544290_Screenshot 2024-10-26 122636.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(32, 53, '1754544290_Screenshot 2024-10-26 122820.png', 'attachments/1754544290_Screenshot 2024-10-26 122820.png', 'image/png', '2025-08-06 22:24:50', '2025-08-06 22:24:50'),
(33, 64, '1754547271_Kewarganegaraan_Rika Sefia Damayanti_210101070025.pdf', 'attachments/1754547271_Kewarganegaraan_Rika Sefia Damayanti_210101070025.pdf', 'application/pdf', '2025-08-06 23:14:31', '2025-08-06 23:14:31'),
(34, 69, '1754555144_images.jpeg', 'attachments/1754555144_images.jpeg', 'image/jpeg', '2025-08-07 08:25:44', '2025-08-07 08:25:44'),
(35, 82, '1754641725_LRS.png', 'attachments/1754641725_LRS.png', 'image/png', '2025-08-08 08:28:45', '2025-08-08 08:28:45');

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
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`) VALUES
(1, 'Joko Handokos', 'admin@harakirimail.com', NULL, '$2y$10$2u7bNKbXmfCOpHAj39.Lb.kC3ojSNXhwNipicq54scgCtpMBRnWgu', NULL, '2025-08-04 17:45:54', '2025-08-08 17:38:58', 1),
(7, 'Player Kawakans', 'playerkawakan@gmail.com', NULL, '$2y$10$vQxFOK7xXMPsMMG16aUVFOs925GgjOD1eV0vmcVbDS8AJkPItHrMO', NULL, '2025-08-05 16:06:01', '2025-08-06 22:14:14', 2),
(8, 'user', 'user@harakirimail.com', NULL, '$2y$10$CHfM2nlKWUDJqctsKrZf9unKoBsqRVCeJULanz5eZ3K/iWx/lQtVy', 'phQY6dexqAyY6pKryPCGZ1NlMFOMIF4R9KPaVwWCv5HNDEaYwygMgYLZwsBR', '2025-08-05 20:21:59', '2025-08-08 17:31:13', 2),
(9, 'Minerva Bean', 'andyjhoow@gmail.com', NULL, '$2y$10$v.1R9kjJzHThfOijHFpTb.lX0ELZzangBpTDmu9Q/cEjXYGyEOefq', NULL, '2025-08-06 20:06:14', '2025-08-06 20:06:14', 2),
(13, 'Tamekah Fleming', 'notanamozu@mailinator.com', NULL, '$2y$10$wtJ4wRst6swYci8CQ5NJBu88Jf6YmiglNHeIs9Y3oJKKjcI21RdxS', NULL, '2025-08-06 20:25:57', '2025-08-06 20:25:57', 1),
(14, 'Suly', 'suly@gmail.com', NULL, '$2y$10$jkyZiCYByVUtAwPcuuFNyeBRNRe7nLBZuCbbKvgf881FRNn/tK/f2', NULL, '2025-08-06 21:56:48', '2025-08-06 21:56:48', 2),
(15, 'Peter Mcconnell', 'xapoma@gmail.com', NULL, '$2y$10$qrO2o3DTbCgd1TelUjPmYuLMLJJ0M7f8RJU5H0JRRnTMAdjh/U2YW', NULL, '2025-08-07 14:46:57', '2025-08-07 14:46:57', 1),
(17, 'Fitri', 'litebesar@gmail.com', NULL, '$2y$10$qp35ccJHmn2/WU2a7ylgHuSOBNXysFCbM6Sm9wkbTt7ffqDr/mERq', NULL, '2025-08-08 08:01:10', '2025-08-08 08:01:10', 2),
(18, 'Wartini', 'wartinisekayu@gmail.com', NULL, '$2y$10$4Do8oM111OMbO9TFdVzlIO6PSiDgLsIi7JaA26ggHLXbBPS6cMj8i', NULL, '2025-08-08 08:21:39', '2025-08-08 08:21:39', 2),
(19, 'Galih andita', 'galih.anditaa@gmail.com', NULL, '$2y$10$al63HxuKjZC73JYeH6P.K.Vh.DDeqkgW2sMfVL0YbbsVbz4.pN6PG', NULL, '2025-08-08 08:27:27', '2025-08-08 08:27:27', 2),
(20, 'Daraya', 'darayastore01@gmail.com', NULL, '$2y$10$aIgAEN/gPXEegFsruwOH7.o.ZJ1e0pmXqVhywuY/UhvH6sBWZFubi', NULL, '2025-08-24 07:38:02', '2025-09-08 02:54:12', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attachments_pengaduan_id_foreign` (`pengaduan_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengaduans`
--
ALTER TABLE `pengaduans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengaduans_user_id_foreign` (`user_id`),
  ADD KEY `pengaduans_status_id_foreign` (`status_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `statuses_name_unique` (`name`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tickets_pengaduan_id_foreign` (`pengaduan_id`),
  ADD KEY `tickets_user_id_foreign` (`user_id`);

--
-- Indexes for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_attachments_ticket_id_foreign` (`ticket_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pengaduans`
--
ALTER TABLE `pengaduans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_pengaduan_id_foreign` FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduans` (`id`);

--
-- Constraints for table `pengaduans`
--
ALTER TABLE `pengaduans`
  ADD CONSTRAINT `pengaduans_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`),
  ADD CONSTRAINT `pengaduans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_pengaduan_id_foreign` FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduans` (`id`),
  ADD CONSTRAINT `tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  ADD CONSTRAINT `ticket_attachments_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
