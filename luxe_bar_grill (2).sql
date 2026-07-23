-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Jul 23, 2026 at 08:33 AM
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
-- Database: `luxe_bar_grill`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-01-27 20:35:32');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `status`, `created_at`) VALUES
(1, 'JOSHUA MURIMI GITHINJI', 'githinjijoshua962@gmail.com', 'hello', 'read', '2026-02-03 16:07:54'),
(2, 'Ken', 'githinjijoshua@zetech.ac.ke', 'Niaje pardus', 'unread', '2026-02-06 18:19:40');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `event_date`, `event_time`, `location`, `description`, `image_path`, `created_at`, `updated_at`) VALUES
(4, 'mugithi thursday', '2026-01-29', '20:00:00', 'thika pardus', 'karaiku master is in the building', 'uploads/events/697b771ee23ca_1769699102.jpeg', '2026-01-29 15:05:02', '2026-01-29 15:05:02'),
(7, 'SADDLEUP THURSDAY', '2026-02-12', '18:00:00', 'PARDUS LOUNGE, THIKA', 'DJ ROM ACE X SHERRIF SQUAD WILL BE IN THE BUILDING, DONT MISS OUT!!', 'uploads/events/698acefa4ad30_1770704634.jpg', '2026-02-10 06:23:54', '2026-02-10 06:23:54'),
(8, 'KARAOKE NIGHT', '2026-02-11', '20:00:00', 'PARDUS LOUNGE, THIKA', 'KARAOKE NIGHT WITH MADAM ANNE, NYOJORO, JACKARAOKE AND YOUR FAVORITE KARAOKE DJ, DJ SUPREME', 'uploads/events/698ad04bb2edd_1770704971.jpg', '2026-02-10 06:29:31', '2026-02-10 06:29:31'),
(9, 'VALENTINE POP HITS', '2026-02-14', '19:00:00', 'PARDUS LOUNGE, THIKA', 'VALENTINE WILL BE ONFIRE WITH YOUR FAVORITE DJ&#039;S,,, DJ IMRAN AND SUPREME WILL GIVE YOU HOT RNB&#039;S AND OLD SCHOOL, KOSA UCHEKWE!!', 'uploads/events/698ad11452b84_1770705172.jpg', '2026-02-10 06:32:52', '2026-02-10 06:32:52');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('drinks','accompaniments','soup','pardus special','sides','platters','snacks') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `category`, `price`, `description`, `image_path`, `created_at`, `updated_at`) VALUES
(14, 'Greens', 'sides', 100.00, 'Enjoy our greens', 'uploads/menu/6986c9da5bbdd_1770441178.jpg', '2026-01-30 10:36:49', '2026-02-07 05:12:58'),
(15, 'Cabbage', 'sides', 50.00, 'Cabbage', 'uploads/menu/6986c9cb275aa_1770441163.jpg', '2026-01-30 10:37:48', '2026-02-07 05:12:43'),
(16, 'Kachumbari', 'sides', 100.00, 'Enjoy our kachumbari', 'uploads/menu/6986ca1d34dea_1770441245.jpg', '2026-01-30 10:38:49', '2026-02-07 05:14:05'),
(17, 'Chicken soup', 'soup', 250.00, 'Enjoy chicken soup', 'uploads/menu/6986c5679b646_1770440039.jpg', '2026-01-30 10:39:52', '2026-02-07 04:53:59'),
(18, 'Kuku kibera', 'soup', 450.00, 'Enjoy sweet kibera soup from our kitchen', 'uploads/menu/6986c62990d62_1770440233.jpg', '2026-01-30 10:40:42', '2026-02-07 04:57:13'),
(19, 'Ossobucco', 'soup', 300.00, 'a classic Italian dish from Lombardy consisting of cross-cut veal shanks braised with vegetables, white wine, and broth.', 'uploads/menu/6986c63e21752_1770440254.jpg', '2026-01-30 10:42:16', '2026-02-07 04:57:34'),
(20, 'African Tea', 'drinks', 99.98, 'Enjoy our African tea', 'uploads/menu/698648c7b2cd0_1770408135.jpg', '2026-01-30 10:43:03', '2026-02-06 20:02:15'),
(21, 'Black coffee', 'drinks', 49.95, 'Black Coffee', 'uploads/menu/6986494524be2_1770408261.jpg', '2026-01-30 10:43:39', '2026-02-06 20:04:21'),
(22, 'white coffee', 'drinks', 99.90, 'white coffee', 'uploads/menu/69864b1d7c13d_1770408733.jpg', '2026-01-30 10:44:29', '2026-02-06 20:12:13'),
(23, 'Hot Chocolate', 'drinks', 50.00, 'Hot chocolate', 'uploads/menu/69864b03ba95d_1770408707.jpg', '2026-01-30 10:46:11', '2026-02-06 20:11:47'),
(24, 'concoction', 'drinks', 199.96, 'a homemade, unconventional, blend of ingredients typically herbs, spices, fruits, or teas mixed together for health, comfort, or unique flavor', 'uploads/menu/69864842f35c9_1770408002.jpg', '2026-01-30 10:47:55', '2026-02-06 20:00:03'),
(25, 'chocolate', 'drinks', 150.00, 'chocolate', 'uploads/menu/698649b89e46e_1770408376.jpg', '2026-01-30 10:48:24', '2026-02-06 20:06:16'),
(26, 'Platter one (2pax)', 'platters', 1200.00, 'Mbuzi wet/dry 500g, chips, smokies, smokies, 2pcs, kachumbari sauce', 'uploads/menu/698643d7a9977_1770406871.jpg', '2026-01-30 10:51:25', '2026-02-06 19:41:11'),
(27, 'platter two(2pax)', 'pardus special', 1200.00, 'Kienyeji chicken, 500g, Saute Potatoes, Coleslaw, Sauge 2pcs, Sauce', 'uploads/menu/6986c8bc15dad_1770440892.jpg', '2026-01-30 10:54:37', '2026-02-07 05:08:12'),
(28, 'Platter Three(4pax)', 'pardus special', 2000.00, 'Mbuzi 1kg, Roast Potatoes, Cabbage, Chapati 2pcs, Sausage 2pcs, Kachumbari sauce', 'uploads/menu/6986ca60bbf3d_1770441312.jpg', '2026-01-30 10:58:35', '2026-02-07 05:15:12'),
(29, 'Platter 4 (4pax)', 'platters', 2249.91, 'Kienyeji Chicken full, mukimo, nduma, chips, seasonal Veges, Sauce', 'uploads/menu/6986440229456_1770406914.jpg', '2026-01-30 11:01:48', '2026-02-06 19:41:54'),
(30, 'Samosa', 'snacks', 49.93, 'Samosa', 'uploads/menu/6986cce9b8229_1770441961.jpg', '2026-01-30 11:03:05', '2026-02-07 05:26:01'),
(31, 'sausage', 'snacks', 60.00, 'Sausage', 'uploads/menu/6986ccf624870_1770441974.jpg', '2026-01-30 12:43:47', '2026-02-07 05:26:14'),
(32, 'Choma sausage', 'snacks', 120.00, 'choma sausage', 'uploads/menu/6986ccc55d934_1770441925.jpg', '2026-01-30 12:44:28', '2026-02-07 05:25:25'),
(33, 'Capon piece', 'snacks', 100.00, 'a meat Known for being exceptionally tender, juicy, and less gamey than a standard rooster.', 'uploads/menu/6986ccb28f8a5_1770441906.jpg', '2026-01-30 12:46:41', '2026-02-07 05:25:06'),
(34, 'Potato Jackets', 'snacks', 50.00, 'A British  a baked potato, characterized by a crisp, salty skin (the &amp;quot;jacket&amp;quot;) and a fluffy, steaming interior', 'uploads/menu/6986ccda2b7a7_1770441946.jpg', '2026-01-30 12:48:48', '2026-02-07 05:25:46'),
(35, 'Beef 1kg (red meat)', 'pardus special', 1199.91, 'beef meat', 'uploads/menu/698644e22cf45_1770407138.jpg', '2026-01-30 12:50:22', '2026-02-06 19:45:38'),
(36, 'Beef 1/2 kg ( Red meat)', 'pardus special', 600.00, 'Beef meat', 'uploads/menu/6986c658740da_1770440280.jpg', '2026-01-30 12:51:20', '2026-02-07 04:58:00'),
(37, 'Mbuzi 1kg(Red meat)', 'pardus special', 600.00, 'mbuzi meat', 'uploads/menu/6986c7ab9b8bc_1770440619.jpg', '2026-01-30 12:52:32', '2026-02-07 05:03:39'),
(38, 'Mbuzi 1/2kg (Red meat)', 'pardus special', 1200.00, 'Mbuzi meat', 'uploads/menu/6986c77d8a636_1770440573.jpg', '2026-01-30 12:53:14', '2026-02-07 05:02:53'),
(39, 'Mbuzi 3/4  (red meat)', 'pardus special', 899.96, 'Mbuzi meat', 'uploads/menu/6986c827428fe_1770440743.jpg', '2026-01-30 12:54:10', '2026-02-07 05:05:43'),
(40, 'Mbuzi 1/4 (Red meat)', 'pardus special', 299.92, 'Mbuzi meat', 'uploads/menu/6986c75a4d922_1770440538.jpg', '2026-01-30 12:55:08', '2026-02-07 05:02:18'),
(41, 'Rabbit meat full (white meat)', 'pardus special', 1500.00, 'Rabbit meat', 'uploads/menu/6986c91065103_1770440976.jpg', '2026-01-30 12:55:46', '2026-02-07 05:09:36'),
(42, 'Kienyeji chicken full(white meat)', 'pardus special', 1600.00, 'Chicken meat', 'uploads/menu/6986c6d4569d7_1770440404.jpg', '2026-01-30 12:56:32', '2026-02-07 05:00:04'),
(43, 'Kienyeji 1/2 meat(white meat)', 'pardus special', 800.00, 'chicken meat', 'uploads/menu/6986c6e8a64a9_1770440424.jpg', '2026-01-30 12:58:13', '2026-02-07 05:00:24'),
(44, 'KIenyeji  1/4 kg )white meat)', 'pardus special', 400.00, 'chicken meat', 'uploads/menu/6986455023dd7_1770407248.jpg', '2026-01-30 12:58:59', '2026-02-06 19:47:28'),
(45, 'Brolier Full (white meat)', 'pardus special', 999.94, 'Broiler meat', 'uploads/menu/6986451daa73e_1770407197.jpg', '2026-01-30 13:00:07', '2026-02-06 19:46:37'),
(46, 'ugali', 'accompaniments', 50.00, 'ugali', 'uploads/menu/6986c54a69d66_1770440010.jpg', '2026-01-30 13:00:38', '2026-02-07 04:53:30'),
(47, 'Mukimo Mbaazi', 'accompaniments', 200.00, 'Mukimo', 'uploads/menu/69864cc60b75b_1770409158.jpg', '2026-01-30 13:01:22', '2026-02-06 20:19:18'),
(48, 'Mukimo Nduma', 'accompaniments', 199.98, 'Mukimo', 'uploads/menu/6986c27fc5796_1770439295.jpg', '2026-01-30 13:01:45', '2026-02-07 04:41:35'),
(49, 'Chips', 'accompaniments', 150.00, 'chipoo', 'uploads/menu/69864bee7c469_1770408942.jpg', '2026-01-30 13:02:13', '2026-02-06 20:15:42'),
(50, 'Chips Masala', 'accompaniments', 200.00, 'chipoo', 'uploads/menu/69864bfe78e16_1770408958.jpg', '2026-01-30 13:02:51', '2026-02-06 20:15:58'),
(51, 'Saute potatoes', 'accompaniments', 220.00, 'Enjoy our sauted potatoes recipe', 'uploads/menu/6986c3b6dc38d_1770439606.jpg', '2026-01-30 13:06:20', '2026-02-07 04:46:46'),
(52, 'Roast Potatoes', 'accompaniments', 220.00, 'Roast potatoes', 'uploads/menu/6986c3a4d4a52_1770439588.jpg', '2026-01-30 13:08:07', '2026-02-07 04:46:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
