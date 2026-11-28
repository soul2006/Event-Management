-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 11:59 AM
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
-- Database: `eventayojana`
--

-- --------------------------------------------------------

--
-- Table structure for table `event_registration`
--

CREATE TABLE `event_registration` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `event_name` varchar(150) NOT NULL,
  `venue_name` varchar(150) NOT NULL,
  `participants` int(11) NOT NULL,
  `estimated_budget` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `special_requirement` text DEFAULT NULL,
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_registration`
--

INSERT INTO `event_registration` (`id`, `full_name`, `email`, `phone`, `event_name`, `venue_name`, `participants`, `estimated_budget`, `payment_method`, `special_requirement`, `registered_at`) VALUES
(1, 'kasmika Thapaliya', 'kasmikathapaliya@gmail.com', '9866378469', 'wedding', 'Bakumari party palace', 23, 4000000.00, 'cash', 'wwwww', '2025-12-23 01:54:50'),
(2, 'sonika', 'amnpdl6@gmail.com', '9866378469', 'wedding', 'Bakumari party palace', 23, 233333.00, 'cash', '', '2025-12-23 02:04:18'),
(3, 'kasmika Thapaliya', 'kasmikathapaliya@outlook.com', '9874426116', 'wedding', 'Royal party palace', 55, 78999.00, 'online', '', '2025-12-23 04:40:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `event_registration`
--
ALTER TABLE `event_registration`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `event_registration`
--
ALTER TABLE `event_registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
