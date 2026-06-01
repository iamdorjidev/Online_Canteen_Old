-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2020 at 06:12 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlinecanteen`
--

-- --------------------------------------------------------

--
-- Table structure for table `credit`
--

CREATE TABLE `credit` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enrollmentnumber` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `creditamount` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `credit`
--

INSERT INTO `credit` (`id`, `name`, `enrollmentnumber`, `year`, `creditamount`, `created_at`, `updated_at`) VALUES
(3, 'Dorji', '12170067', 'ThirdYear', '150', '2020-05-02 11:58:35', '2020-05-02 12:45:32'),
(5, 'Dorji', '12170049', 'FirstYear', '1150', '2020-05-02 13:27:03', '2020-05-02 13:27:20'),
(7, 'sangay', '12170070', 'FirstYear', '67', '2020-05-02 14:06:52', '2020-05-02 14:07:10');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `email`, `comment`, `created_at`, `updated_at`) VALUES
(1, 'dorji@gmail.com', 'thankyou', '2020-05-02 10:29:02', '2020-05-02 10:29:02'),
(2, 'dorji@gmail.com', 'good', '2020-05-02 13:13:07', '2020-05-02 13:13:07'),
(3, '12170070@gmail.com', 'okey', '2020-05-02 13:41:12', '2020-05-02 13:41:12'),
(4, '12170070@gmail.com', 'i m okey', '2020-05-02 13:53:46', '2020-05-02 13:53:46'),
(5, 'thinleydorji215@gmail.com', 'Okey', '2020-05-02 14:26:24', '2020-05-02 14:26:24'),
(6, 'thinleydorji215@gmail.com', 'Okey', '2020-05-02 14:34:49', '2020-05-02 14:34:49');

-- --------------------------------------------------------

--
-- Table structure for table `foodmenu`
--

CREATE TABLE `foodmenu` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `foodmenu`
--

INSERT INTO `foodmenu` (`id`, `name`, `category`, `price`, `photo`, `created_at`, `updated_at`) VALUES
(2, 'amadatse', 'dinner', '150', '1613196774.jpeg', '2020-05-01 05:33:13', '2020-05-01 05:33:13'),
(3, 'Koka', 'breakfast', '50', '1968264992.jpeg', '2020-05-01 05:33:40', '2020-05-01 05:33:40'),
(7, 'alu', 'breakfast', '25', '285362307.jpeg', '2020-05-02 13:24:52', '2020-05-02 13:43:20'),
(8, 'pokara', 'special', '20', '1930224612.jpeg', '2020-05-02 13:43:09', '2020-05-02 13:43:09'),
(10, 'any', 'lunch', '150', '325911106.jpeg', '2020-05-02 13:56:56', '2020-05-02 13:56:56');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(10, '2014_10_12_000000_create_users_table', 1),
(11, '2014_10_12_100000_create_password_resets_table', 1),
(12, '2020_02_20_061352_create_sales_table', 1),
(13, '2020_03_06_091134_create_feedback_table', 1),
(14, '2020_03_08_152055_create_orders_table', 1),
(15, '2020_03_15_043507_create_products_table', 1),
(16, '2020_03_26_190754_create_foodmenu_table', 1),
(17, '2020_04_03_142507_create__credit__table', 1),
(24, '2020_04_14_094351_create_orderfoods_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orderfoods`
--

CREATE TABLE `orderfoods` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `order` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enrollment` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orderfoods`
--

INSERT INTO `orderfoods` (`id`, `created_at`, `updated_at`, `user_id`, `order`, `date`, `time`, `enrollment`, `year`, `qty`, `total`, `payment_type`) VALUES
(1, '2020-05-02 06:39:20', '2020-05-02 06:39:20', 2, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:1:{i:4;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:20;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:4;s:4:\"name\";s:6:\"Aludam\";s:8:\"category\";s:5:\"lunch\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1189930809.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:34:14\";s:10:\"updated_at\";s:19:\"2020-05-01 12:34:14\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:4;s:4:\"name\";s:6:\"Aludam\";s:8:\"category\";s:5:\"lunch\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1189930809.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:34:14\";s:10:\"updated_at\";s:19:\"2020-05-01 12:34:14\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:1;s:10:\"totalPrice\";i:20;}', '2020-05-21', '09:29', '12170067', '3st Year', '1', '20', 'credit'),
(2, '2020-05-02 11:39:26', '2020-05-02 11:39:26', 3, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:2:{i:4;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:20;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:4;s:4:\"name\";s:6:\"Aludam\";s:8:\"category\";s:5:\"lunch\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1189930809.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:34:14\";s:10:\"updated_at\";s:19:\"2020-05-01 12:34:14\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:4;s:4:\"name\";s:6:\"Aludam\";s:8:\"category\";s:5:\"lunch\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1189930809.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:34:14\";s:10:\"updated_at\";s:19:\"2020-05-01 12:34:14\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}i:3;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:50;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Koka\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"50\";s:5:\"photo\";s:15:\"1968264992.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:33:40\";s:10:\"updated_at\";s:19:\"2020-05-01 12:33:40\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Koka\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"50\";s:5:\"photo\";s:15:\"1968264992.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:33:40\";s:10:\"updated_at\";s:19:\"2020-05-01 12:33:40\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:2;s:10:\"totalPrice\";i:70;}', '2020-05-05', '00:12', '12170049', '3st Year', '2', '70', 'credit'),
(4, '2020-05-02 13:18:05', '2020-05-02 13:18:05', 5, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:2:{i:5;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:60;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:5;s:4:\"name\";s:9:\"friedRice\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"60\";s:5:\"photo\";s:14:\"375782423.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:35:18\";s:10:\"updated_at\";s:19:\"2020-05-01 12:35:18\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:5;s:4:\"name\";s:9:\"friedRice\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"60\";s:5:\"photo\";s:14:\"375782423.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:35:18\";s:10:\"updated_at\";s:19:\"2020-05-01 12:35:18\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}i:3;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:50;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Koka\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"50\";s:5:\"photo\";s:15:\"1968264992.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:33:40\";s:10:\"updated_at\";s:19:\"2020-05-01 12:33:40\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Koka\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"50\";s:5:\"photo\";s:15:\"1968264992.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:33:40\";s:10:\"updated_at\";s:19:\"2020-05-01 12:33:40\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:2;s:10:\"totalPrice\";i:110;}', '2020-05-01', '00:03', '12170049', '3st Year', '2', '110', 'credit'),
(5, '2020-05-02 13:52:56', '2020-05-02 13:52:56', 7, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:2:{i:7;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:25;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:7;s:4:\"name\";s:3:\"alu\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"25\";s:5:\"photo\";s:14:\"285362307.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:24:52\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:20\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:7;s:4:\"name\";s:3:\"alu\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"25\";s:5:\"photo\";s:14:\"285362307.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:24:52\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:20\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}i:8;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:20;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:6:\"pokara\";s:8:\"category\";s:7:\"special\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1930224612.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:43:09\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:09\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:6:\"pokara\";s:8:\"category\";s:7:\"special\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1930224612.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:43:09\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:09\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:2;s:10:\"totalPrice\";i:45;}', '2020-05-03', '12:12', '12170070', '3st Year', '2', '45', 'credit'),
(6, '2020-05-02 14:29:24', '2020-05-02 14:29:24', 8, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:2:{i:8;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:20;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:6:\"pokara\";s:8:\"category\";s:7:\"special\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1930224612.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:43:09\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:09\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:6:\"pokara\";s:8:\"category\";s:7:\"special\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1930224612.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:43:09\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:09\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}i:3;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:50;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Koka\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"50\";s:5:\"photo\";s:15:\"1968264992.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:33:40\";s:10:\"updated_at\";s:19:\"2020-05-01 12:33:40\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Koka\";s:8:\"category\";s:9:\"breakfast\";s:5:\"price\";s:2:\"50\";s:5:\"photo\";s:15:\"1968264992.jpeg\";s:10:\"created_at\";s:19:\"2020-05-01 12:33:40\";s:10:\"updated_at\";s:19:\"2020-05-01 12:33:40\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:2;s:10:\"totalPrice\";i:70;}', '2020-05-02', '10:30', '12170067', '3st Year', '2', '70', 'credit'),
(7, '2020-05-02 14:31:32', '2020-05-02 14:31:32', 8, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:1:{i:8;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:20;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:6:\"pokara\";s:8:\"category\";s:7:\"special\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1930224612.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:43:09\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:09\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:6:\"pokara\";s:8:\"category\";s:7:\"special\";s:5:\"price\";s:2:\"20\";s:5:\"photo\";s:15:\"1930224612.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:43:09\";s:10:\"updated_at\";s:19:\"2020-05-02 20:43:09\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:1;s:10:\"totalPrice\";i:20;}', '2020-05-10', '03:31', '1233', '3st Year', '1', '20', 'credit'),
(8, '2020-05-02 14:37:37', '2020-05-02 14:37:37', 8, 'O:9:\"App\\Order\":3:{s:5:\"datas\";a:1:{i:10;a:3:{s:3:\"qty\";i:1;s:5:\"price\";i:150;s:3:\"row\";O:12:\"App\\foodmenu\":26:{s:8:\"\0*\0table\";s:8:\"foodmenu\";s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:8:\"category\";i:2;s:5:\"price\";i:3;s:5:\"photo\";}s:13:\"\0*\0connection\";s:5:\"mysql\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:10;s:4:\"name\";s:3:\"any\";s:8:\"category\";s:5:\"lunch\";s:5:\"price\";s:3:\"150\";s:5:\"photo\";s:14:\"325911106.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:56:56\";s:10:\"updated_at\";s:19:\"2020-05-02 20:56:56\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:10;s:4:\"name\";s:3:\"any\";s:8:\"category\";s:5:\"lunch\";s:5:\"price\";s:3:\"150\";s:5:\"photo\";s:14:\"325911106.jpeg\";s:10:\"created_at\";s:19:\"2020-05-02 20:56:56\";s:10:\"updated_at\";s:19:\"2020-05-02 20:56:56\";}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:8:\"\0*\0dates\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}}s:8:\"totalQty\";i:1;s:10:\"totalPrice\";i:150;}', '2020-05-10', '08:37', '12170067', '3st Year', '1', '150', 'credit');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `photo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` int(11) NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('12170049@gmail.com', '$2y$10$C4/mrnj0b14OR5emwM1R4ezVefnD4baC1FuoKFCmh7zcnu0TVja.q', '2020-05-02 13:32:35'),
('12170070@gmail.com', '$2y$10$PlHysyjPKZ5vBg6/e1giEej81kO2qGX4hWCPf8/Di.uD8lyvpVEO6', '2020-05-02 14:09:53');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `customer` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `totalsales` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usertype` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enrollment` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `usertype`, `enrollment`, `email`, `email_verified_at`, `phone`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'Thinley', 'admin', '12170067', '12170067@gmail.com', NULL, '+97517709118', '$2y$10$zdis3vXwXl6JYZw92rrZoOnrFXMtsd2BaoXbyveUTIS8ci.cyk.xK', 'pDnbTPSVF54CIpYlovXsn19V8lsvjDHdfXlHLxOHF2Wokb6WCFiVQKQF9C4p', '2020-05-02 12:56:48', '2020-05-02 14:08:35'),
(7, 'sangay', 'staff', '12170070', '12170070@gmail.com', NULL, '+97517777778', '$2y$10$jzdS6Swa9LC3lwDDklzCiOR9qJ135ORk0bXEAmXJU/3InlWSNwfhS', 'ZudA4JjBM4JAD7zNP35Owf0Kn0SUd1MjEHmu3rUf4S1Y4C9qNOCMKxvVhscT', '2020-05-02 13:51:42', '2020-05-02 13:54:54'),
(8, 'ThinleyDorji', 'student', '12170067', 'thinleydorji215@gmail.com', NULL, '+97517683867', '$2y$10$VKSdoUesUT2KaV8nTcuF.uMqgOdgrl6BEmfXQ01Y1/YcO0y2p/JgK', '21dgsMJ3Fyh9bB9BoD287SOkdzXGSOmVoUwj9WJol1Y7LyP54RrBT9GmXFQj', '2020-05-02 14:27:27', '2020-05-02 14:27:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `credit`
--
ALTER TABLE `credit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foodmenu`
--
ALTER TABLE `foodmenu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orderfoods`
--
ALTER TABLE `orderfoods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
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
-- AUTO_INCREMENT for table `credit`
--
ALTER TABLE `credit`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `foodmenu`
--
ALTER TABLE `foodmenu`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `orderfoods`
--
ALTER TABLE `orderfoods`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
