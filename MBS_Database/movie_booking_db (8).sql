-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 09:44 PM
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
-- Database: `movie_booking_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'bcrypt hashed',
  `full_name` varchar(150) NOT NULL,
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `role` enum('super_admin','admin') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `full_name`, `avatar`, `role`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'admin@moviebooking.com', '$2y$10$g3jfvSKEVUnmgmu8St.MyOwl01Zxd/K.vZiKtryFgzPll6med1L4e', 'Super Admin', 'default-avatar.png', 'super_admin', '2026-03-10 20:25:31', '2026-03-17 22:38:50'),
(2, 'admin', 'manager@moviebooking.com', '$2y$10$g3jfvSKEVUnmgmu8St.MyOwl01Zxd/K.vZiKtryFgzPll6med1L4e', 'Movie Admin', 'default-avatar.png', 'admin', '2026-03-10 20:25:31', '2026-03-17 22:39:05');

-- --------------------------------------------------------

--
-- Table structure for table `booked_seats`
--

CREATE TABLE `booked_seats` (
  `id` int(11) UNSIGNED NOT NULL,
  `showtime_id` int(11) UNSIGNED NOT NULL,
  `seat` varchar(10) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booked_seats`
--

INSERT INTO `booked_seats` (`id`, `showtime_id`, `seat`, `user_id`, `booked_at`) VALUES
(41, 1, 'E12', 16, '2026-03-17 10:13:14'),
(42, 1, 'E11', 16, '2026-03-17 21:22:39'),
(43, 1, 'D11', 16, '2026-03-17 21:22:39'),
(44, 1, 'F11', 16, '2026-03-17 22:36:01'),
(46, 1, 'C11', 16, '2026-03-19 20:21:52'),
(48, 1, 'F12', 16, '2026-03-19 20:22:40'),
(70, 16, 'D10', 16, '2026-03-19 20:35:30');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `showtime_id` int(11) UNSIGNED NOT NULL,
  `seats` int(3) NOT NULL DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `booking_ref` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `showtime_id`, `seats`, `total_amount`, `status`, `booking_ref`, `created_at`, `updated_at`) VALUES
(16, 16, 1, 0, 17.32, 'confirmed', 'BK69B9D77C5A925', '2026-03-17 22:36:44', '2026-03-17 22:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `kids_movies`
--

CREATE TABLE `kids_movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `year` year(4) NOT NULL,
  `genre` varchar(50) DEFAULT 'kids',
  `rating` decimal(3,1) DEFAULT 0.0,
  `poster_image` varchar(500) DEFAULT '',
  `trailer_url` varchar(500) DEFAULT '',
  `status` enum('now-showing','coming-soon') DEFAULT 'now-showing',
  `release_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kids_movies`
--

INSERT INTO `kids_movies` (`id`, `title`, `year`, `genre`, `rating`, `poster_image`, `trailer_url`, `status`, `release_date`, `created_at`) VALUES
(1, 'Lion King', '2019', 'animation', 8.5, 'Pictures/lion.jfif', '', 'now-showing', '2019-07-19', '2026-03-17 01:46:00'),
(2, 'Moana 2', '2024', 'animation', 7.8, 'Pictures/moana2.jfif', '', 'now-showing', '2024-05-15', '2026-03-17 01:46:00'),
(3, 'Inside Out 2', '2024', 'animation', 8.2, 'Pictures/insideout.jfif', '', 'now-showing', '2024-06-01', '2026-03-17 01:46:00'),
(4, 'Kung Fu Panda 4', '2024', 'animation', 7.6, 'Pictures/kungfu.jfif', '', 'now-showing', '2024-07-01', '2026-03-17 01:46:00'),
(5, 'The Wild Robot', '2024', 'animation', 8.3, 'Pictures/robot.jfif', '', 'now-showing', '2024-08-01', '2026-03-17 01:46:00'),
(6, 'Despicable Me 4', '2024', 'comedy', 7.4, 'Pictures/despicable.jfif', '', 'now-showing', '2024-07-15', '2026-03-17 01:46:00'),
(7, 'Wish', '2023', 'fantasy', 7.0, 'Pictures/wish.jfif', '', 'now-showing', '2023-11-22', '2026-03-17 01:46:00'),
(8, 'Elemental', '2023', 'animation', 7.5, 'Pictures/elemental.jfif', '', 'now-showing', '2023-06-16', '2026-03-17 01:46:00'),
(9, 'Zootopia 2', '2025', 'animation', 0.0, 'Pictures/hoppers.jfif', '', 'coming-soon', '2025-05-01', '2026-03-17 01:46:00'),
(10, 'Toy Story 5', '2026', 'animation', 0.0, 'Pictures/ts5.jfif', '', 'coming-soon', '2026-06-01', '2026-03-17 01:46:00'),
(11, 'How to Train Your Dragon', '2025', 'adventure', 0.0, 'https://upload.wikimedia.org/wikipedia/en/thumb/9/95/How_to_Train_Your_Dragon_%282025_film%29_poster.jpg/220px-How_to_Train_Your_Dragon_%282025_film%29_poster.jpg', '', 'coming-soon', '2025-03-15', '2026-03-17 01:46:00'),
(12, 'Ice Age 6', '2025', 'animation', 0.0, 'https://upload.wikimedia.org/wikipedia/en/thumb/1/14/Ice_Age_Adventures_of_Buck_Wild_poster.jpg/220px-Ice_Age_Adventures_of_Buck_Wild_poster.jpg', '', 'coming-soon', '2025-07-01', '2026-03-17 01:46:00');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) UNSIGNED NOT NULL,
  `theater_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(5) NOT NULL DEFAULT 120 COMMENT 'Duration in minutes',
  `genre` varchar(100) NOT NULL,
  `language` varchar(50) NOT NULL DEFAULT 'English',
  `rating` enum('G','PG','PG-13','R','NC-17','NR') NOT NULL DEFAULT 'NR',
  `cast` text DEFAULT NULL,
  `director` varchar(150) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `poster_image` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `status` enum('now_showing','coming_soon','ended') NOT NULL DEFAULT 'now_showing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `theater_id`, `title`, `description`, `duration`, `genre`, `language`, `rating`, `cast`, `director`, `release_date`, `poster_image`, `trailer_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Avatar: The Way of Water', NULL, 192, 'Sci-Fi', 'English', 'PG-13', NULL, NULL, NULL, NULL, NULL, 'now_showing', '2026-03-17 10:11:53', '2026-03-17 10:11:53'),
(9, 1, 'Avatar: The Way of Water', NULL, 180, 'Sci-Fi', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/avatar.jfif', NULL, 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(10, 1, 'Top Gun: Maverick', NULL, 131, 'Action', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/topgun.jfif', 'qSqVVswa420', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(11, 1, 'The Batman', NULL, 176, 'Action', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/batman.jfif', 'mqqft2x_Aa4', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(12, 1, 'Dune: Part Two', NULL, 155, 'Sci-Fi', 'English', 'NR', NULL, NULL, '2024-01-01', 'Pictures/dune.jfif', 'Way9Dexny3w', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:25:17'),
(13, 1, 'The Conjuring', NULL, 112, 'Horror', 'English', 'NR', NULL, NULL, '2013-01-01', 'Pictures/conjuring.jfif', 'bMgfsdYoEEo', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(15, 1, 'Oppenheimer', NULL, 180, 'Drama', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/oppenhimer.jfif', 'uYPbbksJxIg', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(16, 1, 'Spider-Man: Across the Spider-Verse', NULL, 140, 'Animation', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/spidey.jfif', 'cqGjhVJWtEg', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(17, 1, 'Guardians of the Galaxy Vol. 3', NULL, 150, 'Sci-Fi', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/guardians.jfif', 'u3V5KDHRQvk', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(18, 1, 'The Flash', NULL, 125, 'Action', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/flash.jfif', 'hebWYacbdvc', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(19, 1, 'Mission: Impossible 8', NULL, 155, 'Action', 'English', 'NR', NULL, NULL, '2023-01-01', 'Pictures/mission.jfif', 'fsQgc9pCyDU', 'now_showing', '2026-03-17 01:02:59', '2026-03-17 01:02:59'),
(21, 1, 'barbie', NULL, 120, 'comedy', 'English', 'NR', NULL, NULL, NULL, NULL, NULL, 'now_showing', '2026-03-17 02:09:54', '2026-03-17 02:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL,
  `payment_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`id`, `booking_id`, `amount`, `status`, `payment_date`) VALUES
(1, 5, 72.50, 'completed', '2026-03-11 14:08:19'),
(2, 6, 72.50, 'completed', '2026-03-11 14:09:33'),
(3, 7, 72.50, 'completed', '2026-03-11 14:09:42'),
(4, 8, 72.50, 'completed', '2026-03-11 14:12:26'),
(5, 9, 4.82, 'completed', '2026-03-15 23:49:09'),
(6, 10, 17.32, 'completed', '2026-03-15 23:52:25'),
(7, 11, 20.79, 'completed', '2026-03-16 21:52:14'),
(8, 12, 16.38, 'completed', '2026-03-16 23:49:20'),
(9, 13, 20.79, 'completed', '2026-03-16 23:53:07'),
(10, 14, 20.79, 'completed', '2026-03-16 23:59:58'),
(11, 15, 20.79, 'completed', '2026-03-17 00:05:18'),
(12, 16, 17.32, 'completed', '2026-03-17 23:36:44');

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` int(11) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL,
  `max_uses` int(11) DEFAULT NULL COMMENT 'NULL = unlimited',
  `used_count` int(11) NOT NULL DEFAULT 0,
  `expires_at` date DEFAULT NULL COMMENT 'NULL = never expires',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `code`, `discount_percent`, `max_uses`, `used_count`, `expires_at`, `status`, `created_at`) VALUES
(1, 'FIRST10', 10.00, 100, 0, '2026-12-31', 'active', '2026-03-15 21:56:55'),
(2, 'SAVE20', 20.00, 50, 0, '2026-12-31', 'active', '2026-03-15 21:56:55'),
(3, 'WEEKEND15', 15.00, NULL, 0, '2026-12-31', 'active', '2026-03-15 21:56:55');

-- --------------------------------------------------------

--
-- Table structure for table `showtimes`
--

CREATE TABLE `showtimes` (
  `id` int(11) UNSIGNED NOT NULL,
  `movie_id` int(11) UNSIGNED NOT NULL,
  `show_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL COMMENT 'Auto-calculated or manual',
  `screen_no` int(3) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vip_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_seats` int(5) NOT NULL DEFAULT 100,
  `booked_seats` int(5) NOT NULL DEFAULT 0,
  `status` enum('active','cancelled','housefull','completed') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `showtimes`
--

INSERT INTO `showtimes` (`id`, `movie_id`, `show_date`, `start_time`, `end_time`, `screen_no`, `price`, `vip_price`, `total_seats`, `booked_seats`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-03-25', '18:00:00', NULL, 1, 12.50, 25.00, 100, 6, 'active', '2026-03-17 10:12:48', '2026-03-19 20:22:40'),
(2, 1, '2026-03-25', '13:30:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(3, 1, '2026-03-25', '16:45:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(4, 1, '2026-03-25', '20:00:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(5, 1, '2026-03-25', '23:15:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(6, 1, '2026-03-26', '09:30:00', NULL, 2, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(7, 1, '2026-03-26', '12:45:00', NULL, 2, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(8, 1, '2026-03-26', '18:00:00', NULL, 2, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(9, 1, '2026-03-27', '10:30:00', NULL, 3, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(10, 1, '2026-03-27', '14:00:00', NULL, 3, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(11, 1, '2026-03-27', '17:30:00', NULL, 3, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(12, 1, '2026-03-27', '21:00:00', NULL, 3, 12.50, 25.00, 100, 100, 'housefull', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(13, 1, '2026-03-28', '11:00:00', NULL, 4, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(14, 1, '2026-03-28', '15:15:00', NULL, 4, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(15, 1, '2026-03-28', '19:30:00', NULL, 4, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(16, 1, '2026-03-28', '22:45:00', NULL, 4, 12.50, 25.00, 100, 1, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:30'),
(17, 1, '2026-03-29', '09:00:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(18, 1, '2026-03-29', '12:30:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(19, 1, '2026-03-29', '16:00:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(20, 1, '2026-03-29', '19:30:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24'),
(21, 1, '2026-03-29', '23:00:00', NULL, 1, 12.50, 25.00, 100, 0, 'active', '2026-03-19 20:35:24', '2026-03-19 20:35:24');

-- --------------------------------------------------------

--
-- Table structure for table `theaters`
--

CREATE TABLE `theaters` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `location` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL DEFAULT '',
  `total_screens` int(3) NOT NULL DEFAULT 1,
  `amenities` varchar(255) DEFAULT NULL COMMENT 'e.g. IMAX, Dolby, 3D',
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(150) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `theaters`
--

INSERT INTO `theaters` (`id`, `name`, `location`, `city`, `total_screens`, `amenities`, `contact_phone`, `contact_email`, `status`, `image`, `created_at`, `updated_at`) VALUES
(1, 'CineWorld Grand', '123 Main Street, Downtown', 'New York', 8, 'IMAX, Dolby, 4DX', '+1-212-555-0101', NULL, 'active', NULL, '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(2, 'StarPlex Cinema', '456 Hollywood Blvd', 'Los Angeles', 6, 'IMAX, 3D, VIP Lounge', '+1-310-555-0202', NULL, 'active', NULL, '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(3, 'Metropolis Multiplex', '789 Central Avenue', 'Chicago', 10, 'Dolby, 3D, IMAX', '+1-312-555-0303', NULL, 'active', NULL, '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(4, 'Galaxy Cinemas', '321 East Side Plaza', 'Houston', 5, '3D, Standard', '+1-713-555-0404', NULL, 'active', NULL, '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(5, 'Empire Screen', '654 West End Road', 'Miami', 7, 'IMAX, VIP, Dolby', '+1-305-555-0505', NULL, 'active', NULL, '2026-03-10 20:25:31', '2026-03-10 20:25:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'bcrypt hashed',
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `status` enum('active','inactive','banned') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `avatar`, `status`, `created_at`, `updated_at`) VALUES
(1, 'john_doe', 'john.doe@email.com', '$2y$12$xyz', 'John Doe', '+1-555-0101', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(2, 'jane_smith', 'jane.smith@email.com', '$2y$12$xyz', 'Jane Smith', '+1-555-0102', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(3, 'mike_wilson', 'mike.wilson@email.com', '$2y$12$xyz', 'Mike Wilson', '+1-555-0103', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(4, 'sarah_jones', 'sarah.jones@email.com', '$2y$12$xyz', 'Sarah Jones', '+1-555-0104', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(5, 'david_brown', 'david.brown@email.com', '$2y$12$xyz', 'David Brown', '+1-555-0105', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(6, 'emily_davis', 'emily.davis@email.com', '$2y$12$xyz', 'Emily Davis', '+1-555-0106', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(7, 'chris_martin', 'chris.martin@email.com', '$2y$12$xyz', 'Chris Martin', '+1-555-0107', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(8, 'lisa_anderson', 'lisa.anderson@email.com', '$2y$12$xyz', 'Lisa Anderson', '+1-555-0108', 'default-avatar.png', 'inactive', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(9, 'tom_taylor', 'tom.taylor@email.com', '$2y$12$xyz', 'Tom Taylor', '+1-555-0109', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(10, 'anna_white', 'anna.white@email.com', '$2y$12$xyz', 'Anna White', '+1-555-0110', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(11, 'james_garcia', 'james.garcia@email.com', '$2y$12$xyz', 'James Garcia', '+1-555-0111', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(12, 'sophia_lee', 'sophia.lee@email.com', '$2y$12$xyz', 'Sophia Lee', '+1-555-0112', 'default-avatar.png', 'active', '2026-03-10 20:25:31', '2026-03-10 20:25:31'),
(14, 'xeon_latin', 'xeonlatin@gmail.com', '$2y$10$NnzpGZkcXl9aPsBizsyPJ.AFOkfuYaYwUmHG2gYV.lXkZ9uORYR2y', 'xeon latin', 'xeonlatin@gmail.com', 'uploads/avatars/avatar_14_1773608182.png', 'active', '2026-03-10 22:52:35', '2026-03-15 20:56:22'),
(16, 'xeondwd_latinwad', 'jonathan@gmail.com', '$2y$10$n5uq8.h2lhhaoGnsWo4Dze1Vn.uYz8MiIXjFR3UOn0nUSY1p1XEdm', 'xeondwd latinwad', '03350478023', 'default-avatar.png', 'active', '2026-03-15 21:51:25', '2026-03-19 20:42:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_admins_email` (`email`),
  ADD KEY `idx_admins_username` (`username`);

--
-- Indexes for table `booked_seats`
--
ALTER TABLE `booked_seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_seat` (`showtime_id`,`seat`),
  ADD KEY `fk_bookedseats_user` (`user_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_ref` (`booking_ref`),
  ADD KEY `idx_bookings_user` (`user_id`),
  ADD KEY `idx_bookings_showtime` (`showtime_id`),
  ADD KEY `idx_bookings_ref` (`booking_ref`),
  ADD KEY `idx_bookings_status` (`status`);

--
-- Indexes for table `kids_movies`
--
ALTER TABLE `kids_movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_movies_theater` (`theater_id`),
  ADD KEY `idx_movies_title` (`title`),
  ADD KEY `idx_movies_genre` (`genre`),
  ADD KEY `idx_movies_status` (`status`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `showtimes`
--
ALTER TABLE `showtimes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_showtimes_movie` (`movie_id`),
  ADD KEY `idx_showtimes_date` (`show_date`),
  ADD KEY `idx_showtimes_status` (`status`);

--
-- Indexes for table `theaters`
--
ALTER TABLE `theaters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_theaters_name` (`name`),
  ADD KEY `idx_theaters_city` (`city`),
  ADD KEY `idx_theaters_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`),
  ADD KEY `idx_users_username` (`username`),
  ADD KEY `idx_users_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `booked_seats`
--
ALTER TABLE `booked_seats`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kids_movies`
--
ALTER TABLE `kids_movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `showtimes`
--
ALTER TABLE `showtimes`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `theaters`
--
ALTER TABLE `theaters`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booked_seats`
--
ALTER TABLE `booked_seats`
  ADD CONSTRAINT `fk_bookedseats_showtime` FOREIGN KEY (`showtime_id`) REFERENCES `showtimes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookedseats_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_showtime` FOREIGN KEY (`showtime_id`) REFERENCES `showtimes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `fk_movies_theater` FOREIGN KEY (`theater_id`) REFERENCES `theaters` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `showtimes`
--
ALTER TABLE `showtimes`
  ADD CONSTRAINT `fk_showtimes_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
