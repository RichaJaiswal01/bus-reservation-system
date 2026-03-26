-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Mar 11, 2026 at 11:34 AM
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
-- Database: `bus-reservation-system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'Password123!', '2026-02-18 03:16:29');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `bus_number` varchar(20) DEFAULT NULL,
  `seat_number` int(11) NOT NULL,
  `status` enum('pending','booked','cancelled') DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded') DEFAULT 'unpaid',
  `route` varchar(255) NOT NULL,
  `trip_date` date NOT NULL,
  `passengers` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `boarding_point` varchar(255) DEFAULT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `bus_id`, `bus_number`, `seat_number`, `status`, `payment_status`, `route`, `trip_date`, `passengers`, `price`, `full_name`, `email`, `mobile_number`, `boarding_point`, `booking_time`, `created_at`) VALUES
(18, 31, 1, NULL, 1, 'booked', 'paid', 'Pokhara - Kathmandu', '2026-03-28', 2, 6000.00, 'Reecha Jaiswal', 'reecha12@gmail.com', '9819748365', 'Hari chowk (9:30 AM)', '2026-03-11 10:20:00', '2026-03-11 10:20:00'),
(19, 31, 1, NULL, 2, 'booked', 'paid', 'Pokhara - Kathmandu', '2026-03-28', 2, 6000.00, 'Reecha Jaiswal', 'reecha12@gmail.com', '9819748365', 'Hari chowk (9:30 AM)', '2026-03-11 10:20:00', '2026-03-11 10:20:00'),
(20, 24, 2, NULL, 7, 'booked', 'paid', 'Kathmandu - Pokhara', '2026-03-29', 2, 6000.00, 'Bhawana Kumari', 'bhawana12@gmail.com', '9810022916', 'Gongabu Buspark (11:00 AM)', '2026-03-11 10:20:53', '2026-03-11 10:20:53'),
(21, 24, 2, NULL, 8, 'booked', 'paid', 'Kathmandu - Pokhara', '2026-03-29', 2, 6000.00, 'Bhawana Kumari', 'bhawana12@gmail.com', '9810022916', 'Gongabu Buspark (11:00 AM)', '2026-03-11 10:20:53', '2026-03-11 10:20:53'),
(22, 25, 3, NULL, 5, 'booked', 'paid', 'Kathmandu - Dhangadhi', '2026-03-30', 4, 14000.00, 'Ram Sharma', 'ram12@gmail.com', '9819100045', 'Gongabu Buspark (7:30 PM)', '2026-03-11 10:23:10', '2026-03-11 10:23:10'),
(23, 25, 3, NULL, 6, 'booked', 'paid', 'Kathmandu - Dhangadhi', '2026-03-30', 4, 14000.00, 'Ram Sharma', 'ram12@gmail.com', '9819100045', 'Gongabu Buspark (7:30 PM)', '2026-03-11 10:23:10', '2026-03-11 10:23:10'),
(24, 25, 3, NULL, 7, 'booked', 'paid', 'Kathmandu - Dhangadhi', '2026-03-30', 4, 14000.00, 'Ram Sharma', 'ram12@gmail.com', '9819100045', 'Gongabu Buspark (7:30 PM)', '2026-03-11 10:23:10', '2026-03-11 10:23:10'),
(25, 25, 3, NULL, 8, 'booked', 'paid', 'Kathmandu - Dhangadhi', '2026-03-30', 4, 14000.00, 'Ram Sharma', 'ram12@gmail.com', '9819100045', 'Gongabu Buspark (7:30 PM)', '2026-03-11 10:23:10', '2026-03-11 10:23:10'),
(26, 42, 4, NULL, 13, 'booked', 'paid', 'Pokhara - Dhangadhi', '2026-03-31', 1, 2500.00, 'Bharati Kumari', 'bharati12@gmail.com', '9812345666', 'Hari chowk (6:30 PM)', '2026-03-11 10:25:08', '2026-03-11 10:25:08'),
(27, 27, 5, NULL, 10, 'booked', 'paid', 'Pokhara - Attariya', '2026-04-01', 1, 5000.00, 'Shyam Shah', 'shyam12@gmail.com', '9819100045', 'Hari chowk (7:30 PM)', '2026-03-11 10:26:03', '2026-03-11 10:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

CREATE TABLE `bus` (
  `id` int(11) NOT NULL,
  `bus_name` varchar(100) NOT NULL,
  `Tel` varchar(15) NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `status` enum('Active','Maintenance','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`id`, `bus_name`, `Tel`, `bus_number`, `status`, `created_at`) VALUES
(1, 'Gen Z sangathan', '9808544563', 'A BC 1234', 'Active', '2026-02-18 03:45:18'),
(2, 'BusTrack', '9872003147', 'B TA 7014', 'Active', '2026-02-24 01:58:19'),
(3, 'Star Deluxe', '9745110327', 'S TA 7070', 'Active', '2026-02-24 02:04:00'),
(4, 'Unique Travels', '9821654733', 'U NQ 0170', 'Active', '2026-02-24 02:06:26'),
(5, 'Sunrise Travels', '9852177031', 'S UN 4104', 'Active', '2026-02-24 02:08:42');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `route`
--

CREATE TABLE `route` (
  `id` int(11) NOT NULL,
  `Source` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `bus_name` varchar(100) NOT NULL,
  `bus_number` varchar(50) NOT NULL,
  `departure_date` date NOT NULL,
  `departure_time` time NOT NULL,
  `total_seats` int(11) NOT NULL,
  `available_seats` int(11) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `route`
--

INSERT INTO `route` (`id`, `Source`, `destination`, `bus_name`, `bus_number`, `departure_date`, `departure_time`, `total_seats`, `available_seats`, `cost`, `created_at`) VALUES
(1, 'Pokhara', 'Kathmandu', 'Gen Z sangathan', 'A BC 1234', '2026-03-28', '09:30:00', 44, 44, 3000.00, '2026-02-18 03:49:03'),
(2, 'Kathmandu', 'Pokhara', 'Star Deluxe', 'S TA 7070', '2026-03-29', '11:00:00', 44, 44, 3000.00, '2026-02-24 02:19:05'),
(3, 'Kathmandu', 'Dhangadhi', 'BusTrack', 'B TA 7014', '2026-03-30', '19:30:00', 33, 33, 3500.00, '2026-02-24 02:30:25'),
(4, 'Pokhara', 'Dhangadhi', 'Unique Travels', 'U NQ 0170', '2026-03-31', '18:30:00', 33, 33, 2500.00, '2026-02-25 00:57:47'),
(5, 'Pokhara', 'Attariya', 'Sunrise Travels', 'S UN 4104', '2026-04-01', '19:30:00', 38, 38, 5000.00, '2026-02-25 01:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `Role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `First_Name`, `Last_Name`, `username`, `email`, `password`, `created_at`, `Role`) VALUES
(4, 'Richa ', 'Jaiswal', 'Richa', 'richa123@gmail.com', 'Richa@123', '2026-02-20 03:59:39', 'admin'),
(20, 'Gita', 'Jaiswal', 'Gita', 'gita123@gmail.com', 'Gita123@', '2026-03-08 07:25:18', 'user'),
(24, 'Bhawana', 'Kumari', 'Bhawana', 'bhawana12@gmail.com', 'Bhawana12@', '2026-03-09 10:05:51', 'user'),
(25, 'Ram', 'Sharma', 'Ram', 'ram12@gmail.com', 'Ram1234@', '2026-03-09 10:11:20', 'user'),
(27, 'Shyam', 'Shah', 'Shyam', 'shyam12@gmail.com', 'Shyam12@', '2026-03-09 10:14:12', 'user'),
(29, 'Shreya', 'Dahal', 'Shreya', 'shreyadahal567@gmail.com', 'Shreya12@', '2026-03-10 02:27:06', 'user'),
(31, 'Reecha', 'Jaiswal', 'Reecha', 'reecha12@gmail.com', 'Reecha12@', '2026-03-10 09:04:53', 'user'),
(33, 'Pari', 'Jaiswal', 'Pari', 'pari123@gmail.com', 'Pari123@', '2026-03-10 09:12:11', 'user'),
(38, 'Priya', 'shah', 'Priya', 'priya12@gmail.com', 'Priya12@', '2026-03-10 09:24:06', 'user'),
(39, 'Radha', 'Jaiswal', 'Radha', 'radha12@gmail.com', 'Radha12@', '2026-03-10 16:36:42', 'user'),
(40, 'John', 'Doe', 'John', 'john12@gmail.com', 'John123@', '2026-03-11 09:36:43', 'user'),
(42, 'Bharati', 'Kumari', 'Bharati', 'bharati12@gmail.com', 'Bharati12@', '2026-03-11 10:00:51', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_seat` (`bus_id`,`seat_number`,`trip_date`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bus`
--
ALTER TABLE `bus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Bus_Number` (`bus_number`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `route`
--
ALTER TABLE `route`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Source` (`Source`,`destination`,`departure_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `bus`
--
ALTER TABLE `bus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `route`
--
ALTER TABLE `route`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `bus` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
