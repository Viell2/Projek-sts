-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 16, 2025 at 11:50 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `reservasi_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `hotel_settings`
--

CREATE TABLE `hotel_settings` (
  `id` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `hotel_name` varchar(150) DEFAULT NULL,
  `address` text,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `checkin_time` varchar(10) DEFAULT '14:00',
  `checkout_time` varchar(10) DEFAULT '12:00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int UNSIGNED NOT NULL,
  `reservation_id` int UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(50) NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `transaction_code` varchar(100) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `verified_by` int UNSIGNED DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `room_id` int UNSIGNED NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests_count` int UNSIGNED NOT NULL DEFAULT '1',
  `notes` text,
  `total_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `room_id`, `check_in`, `check_out`, `guests_count`, `notes`, `total_price`, `status`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 2, 9, '2025-10-02', '2025-10-03', 2, '', '500000.00', 'cancelled', 'paid', '2025-10-02 02:59:40', '2025-10-02 03:22:54'),
(2, 2, 1, '2025-11-02', '2025-12-10', 1, '2', '11400000.00', 'cancelled', 'paid', '2025-10-02 06:15:45', '2025-10-09 01:15:14'),
(3, 2, 15, '2025-10-11', '2025-10-13', 2, '', '1600000.00', 'confirmed', 'paid', '2025-10-09 07:47:24', '2025-10-09 07:48:08'),
(4, 2, 3, '2025-10-12', '2025-10-21', 1, '', '2700000.00', 'pending', 'unpaid', '2025-10-11 14:01:39', '2025-10-11 14:01:39'),
(5, 2, 2, '2025-10-16', '2025-10-18', 1, '', '600000.00', 'pending', 'unpaid', '2025-10-16 04:47:47', '2025-10-16 04:47:47');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int UNSIGNED NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `type` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `capacity` int UNSIGNED NOT NULL DEFAULT '1',
  `status` enum('available','maintenance','unavailable') NOT NULL DEFAULT 'available',
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `type`, `price`, `capacity`, `status`, `image`, `description`, `created_at`, `updated_at`) VALUES
(1, '101', 'Standard', '300000.00', 2, 'available', 'room1.jpg', 'Kamar Standard dengan fasilitas dasar', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(2, '102', 'Standard', '300000.00', 2, 'available', 'room1.jpg', 'Kamar Standard dengan fasilitas dasar', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(3, '103', 'Standard', '300000.00', 2, 'available', 'room1.jpg', 'Kamar Standard dengan fasilitas dasar', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(4, '104', 'Standard', '300000.00', 2, 'available', 'room1.jpg', 'Kamar Standard dengan fasilitas dasar', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(5, '105', 'Standard', '300000.00', 2, 'available', 'room1.jpg', 'Kamar Standard dengan fasilitas dasar', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(6, '201', 'Deluxe', '500000.00', 3, 'available', 'room2.jpg', 'Kamar Deluxe lebih luas dengan TV dan AC', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(7, '202', 'Deluxe', '500000.00', 3, 'available', 'room2.jpg', 'Kamar Deluxe lebih luas dengan TV dan AC', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(8, '203', 'Deluxe', '500000.00', 3, 'available', 'room2.jpg', 'Kamar Deluxe lebih luas dengan TV dan AC', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(9, '204', 'Deluxe', '500000.00', 3, 'available', 'room2.jpg', 'Kamar Deluxe lebih luas dengan TV dan AC', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(10, '205', 'Deluxe', '500000.00', 3, 'available', 'room2.jpg', 'Kamar Deluxe lebih luas dengan TV dan AC', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(11, '301', 'Suite', '800000.00', 4, 'available', 'room3.jpg', 'Suite mewah dengan ruang tamu terpisah', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(12, '302', 'Suite', '800000.00', 4, 'available', 'room3.jpg', 'Suite mewah dengan ruang tamu terpisah', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(13, '303', 'Suite', '800000.00', 4, 'available', 'room3.jpg', 'Suite mewah dengan ruang tamu terpisah', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(14, '304', 'Suite', '800000.00', 4, 'available', 'room3.jpg', 'Suite mewah dengan ruang tamu terpisah', '2025-10-01 12:29:05', '2025-10-01 12:29:05'),
(15, '305', 'Suite', '800000.00', 4, 'available', 'room3.jpg', 'Suite mewah dengan ruang tamu terpisah', '2025-10-01 12:29:05', '2025-10-01 12:29:05');

-- --------------------------------------------------------

--
-- Table structure for table `room_facilities`
--

CREATE TABLE `room_facilities` (
  `facility_id` int UNSIGNED NOT NULL,
  `room_id` int UNSIGNED NOT NULL,
  `facility_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_facilities`
--

INSERT INTO `room_facilities` (`facility_id`, `room_id`, `facility_name`) VALUES
(1, 1, 'WiFi Gratis'),
(2, 1, 'AC'),
(3, 2, 'WiFi Gratis'),
(4, 2, 'AC'),
(5, 3, 'WiFi Gratis'),
(6, 3, 'AC'),
(7, 4, 'WiFi Gratis'),
(8, 4, 'AC'),
(9, 5, 'WiFi Gratis'),
(10, 5, 'AC'),
(11, 6, 'WiFi Gratis'),
(12, 6, 'AC'),
(13, 6, 'TV'),
(14, 7, 'WiFi Gratis'),
(15, 7, 'AC'),
(16, 7, 'TV'),
(17, 8, 'WiFi Gratis'),
(18, 8, 'AC'),
(19, 8, 'TV'),
(20, 9, 'WiFi Gratis'),
(21, 9, 'AC'),
(22, 9, 'TV'),
(23, 10, 'WiFi Gratis'),
(24, 10, 'AC'),
(25, 10, 'TV'),
(26, 11, 'WiFi Gratis'),
(27, 11, 'AC'),
(28, 11, 'TV'),
(29, 11, 'Bathtub'),
(30, 12, 'WiFi Gratis'),
(31, 12, 'AC'),
(32, 12, 'TV'),
(33, 12, 'Bathtub'),
(34, 13, 'WiFi Gratis'),
(35, 13, 'AC'),
(36, 13, 'TV'),
(37, 13, 'Bathtub'),
(38, 14, 'WiFi Gratis'),
(39, 14, 'AC'),
(40, 14, 'TV'),
(41, 14, 'Bathtub'),
(42, 15, 'WiFi Gratis'),
(43, 15, 'AC'),
(44, 15, 'TV'),
(45, 15, 'Bathtub');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('tamu','admin') NOT NULL DEFAULT 'tamu',
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `username`, `password`, `role`, `phone`, `address`, `last_login`, `created_at`, `updated_at`) VALUES
(2, 'larapi', 'larapi@gmail.com', 'rapi', '$2y$10$WJ8Ht1uvb/SwRCjOHrCgj.15WfhcyMN91wGP7xqV5RrNQ/8cmfxM.', 'tamu', NULL, NULL, NULL, '2025-10-01 12:19:30', '2025-10-01 12:19:30'),
(5, 'klia', 'klia@gmail.com', 'lia', '$2y$10$jY4YLwF28qplhfP/kvqqbeE.ns.C4H5pX9g9I4VflbtBokWZ4LF/O', 'tamu', NULL, NULL, NULL, '2025-10-02 00:36:47', '2025-10-02 00:36:47'),
(10, 'Admin Arezz', 'Arezz@hotel.com', 'Arezz', '$2y$10$b.aiUVQPadB2LuIPAZWJMuaIpUf1QcxYnMSsnHOhfaxbTTAhZSXL6', 'admin', NULL, NULL, NULL, '2025-10-02 00:45:55', '2025-10-02 00:45:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hotel_settings`
--
ALTER TABLE `hotel_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `idx_reservation` (`reservation_id`),
  ADD KEY `verified_by` (`verified_by`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_room` (`room_id`),
  ADD KEY `idx_res_checkin` (`check_in`),
  ADD KEY `idx_res_checkout` (`check_out`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD UNIQUE KEY `room_number` (`room_number`),
  ADD UNIQUE KEY `room_number_2` (`room_number`);

--
-- Indexes for table `room_facilities`
--
ALTER TABLE `room_facilities`
  ADD PRIMARY KEY (`facility_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `username_2` (`username`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `room_facilities`
--
ALTER TABLE `room_facilities`
  MODIFY `facility_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_pay_res` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_res_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `room_facilities`
--
ALTER TABLE `room_facilities`
  ADD CONSTRAINT `room_facilities_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
