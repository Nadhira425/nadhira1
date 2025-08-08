-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2024 at 12:04 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bus_abc`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `bookingID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `scheduleID` int(11) DEFAULT NULL,
  `penumpang` int(11) DEFAULT NULL,
  `bookingDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`bookingID`, `userID`, `scheduleID`, `penumpang`, `bookingDate`) VALUES
(10, 2, 9, 1, '2024-08-12 14:46:30'),
(13, 2, 10, 2, '2024-08-12 15:17:31'),
(14, 2, 1, 1, '2024-08-13 15:07:33'),
(15, 2, 1, 3, '2024-08-13 16:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

CREATE TABLE `bus` (
  `busID` int(11) NOT NULL,
  `ruteID` int(11) NOT NULL,
  `jumlah_kursi` int(11) NOT NULL,
  `kapasitas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`busID`, `ruteID`, `jumlah_kursi`, `kapasitas`) VALUES
(1, 1, 30, 0),
(2, 2, 37, 0),
(3, 3, 27, 0),
(4, 4, 20, 0),
(5, 5, 20, 0),
(6, 6, 15, 0),
(7, 7, 8, 0),
(8, 8, 5, 0),
(9, 9, 0, 0),
(10, 10, 34, 0);

-- --------------------------------------------------------

--
-- Table structure for table `cancellation_requests`
--

CREATE TABLE `cancellation_requests` (
  `id` int(11) NOT NULL,
  `bookingID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reschedule_requests`
--

CREATE TABLE `reschedule_requests` (
  `id` int(11) NOT NULL,
  `bookingID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `newDate` date NOT NULL,
  `newTime` time NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reschedule_requests`
--

INSERT INTO `reschedule_requests` (`id`, `bookingID`, `userID`, `newDate`, `newTime`, `status`) VALUES
(6, 13, 2, '2024-08-31', '12:00:00', 'approved'),
(8, 14, 2, '2024-08-17', '09:00:00', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `rute`
--

CREATE TABLE `rute` (
  `ruteID` int(11) NOT NULL,
  `wktBerangkat` time DEFAULT NULL,
  `wktTiba` time DEFAULT NULL,
  `asal` varchar(30) DEFAULT NULL,
  `tujuan` varchar(30) DEFAULT NULL,
  `harga` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `rute`
--

INSERT INTO `rute` (`ruteID`, `wktBerangkat`, `wktTiba`, `asal`, `tujuan`, `harga`) VALUES
(1, '08:00:00', '12:00:00', 'Jakarta', 'Bandung', 120000),
(2, '09:00:00', '13:00:00', 'Jakarta', 'Surabaya', 300000),
(3, '07:00:00', '11:00:00', 'Bandung', 'Jakarta', 120000),
(4, '10:00:00', '14:00:00', 'Surabaya', 'Jakarta', 300000),
(5, '06:00:00', '10:00:00', 'Jakarta', 'Bandung', 120000),
(6, '12:00:00', '16:00:00', 'Bandung', 'Surabaya', 250000),
(7, '13:00:00', '17:00:00', 'Surabaya', 'Bandung', 250000),
(8, '11:00:00', '15:00:00', 'Jakarta', 'Bandung', 120000),
(9, '15:00:00', '19:00:00', 'Bandung', 'Jakarta', 120000),
(10, '16:00:00', '20:00:00', 'Surabaya', 'Jakarta', 300000);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `scheduleID` int(3) NOT NULL,
  `busID` int(3) DEFAULT NULL,
  `tglBerangkat` date DEFAULT NULL,
  `wktBerangkat` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`scheduleID`, `busID`, `tglBerangkat`, `wktBerangkat`) VALUES
(1, 4, '2024-08-17', '09:00:00'),
(4, 5, '2024-09-07', '05:55:00'),
(8, 4, '2024-08-17', '10:00:00'),
(9, 7, '2024-09-01', '13:00:00'),
(10, 10, '2024-08-31', '12:00:00'),
(13, 3, '2024-08-13', '07:00:00'),
(14, 4, '2024-08-13', '10:00:00'),
(15, 5, '2024-08-13', '06:00:00'),
(16, 6, '2024-08-13', '12:00:00'),
(17, 7, '2024-08-13', '13:00:00'),
(18, 8, '2024-08-13', '11:00:00'),
(19, 9, '2024-08-13', '15:00:00'),
(20, 10, '2024-08-13', '16:00:00'),
(21, 1, '2024-08-14', '08:00:00'),
(22, 2, '2024-08-14', '09:00:00'),
(23, 3, '2024-08-14', '07:00:00'),
(24, 4, '2024-08-14', '10:00:00'),
(25, 4, '2024-08-14', '10:00:00'),
(26, 5, '2024-08-14', '06:00:00'),
(27, 6, '2024-08-14', '12:00:00'),
(28, 6, '2024-08-14', '12:00:00'),
(29, 7, '2024-08-14', '13:00:00'),
(30, 8, '2024-08-14', '11:00:00'),
(31, 9, '2024-08-14', '15:00:00'),
(32, 10, '2024-08-14', '16:00:00'),
(33, 1, '2024-08-15', '08:00:00'),
(34, 2, '2024-08-15', '09:00:00'),
(35, 3, '2024-08-15', '07:00:00'),
(36, 4, '2024-08-15', '10:00:00'),
(37, 5, '2024-08-15', '06:00:00'),
(38, 6, '2024-08-15', '12:00:00'),
(39, 6, '2024-08-15', '12:00:00'),
(40, 7, '2024-08-15', '13:00:00'),
(41, 8, '2024-08-15', '11:00:00'),
(42, 9, '2024-08-15', '15:00:00'),
(43, 10, '2024-08-15', '16:00:00'),
(44, 1, '2024-08-16', '08:00:00'),
(45, 2, '2024-08-16', '09:00:00'),
(46, 3, '2024-08-16', '07:00:00'),
(47, 4, '2024-08-16', '10:00:00'),
(48, 5, '2024-08-16', '06:00:00'),
(49, 6, '2024-08-16', '12:00:00'),
(50, 7, '2024-08-16', '13:00:00'),
(51, 8, '2024-08-16', '11:00:00'),
(52, 9, '2024-08-16', '15:00:00'),
(53, 10, '2024-08-16', '16:00:00'),
(54, 1, '2024-08-17', '08:00:00'),
(55, 2, '2024-08-17', '09:00:00'),
(56, 3, '2024-08-17', '07:00:00'),
(57, 4, '2024-08-17', '10:00:00'),
(58, 5, '2024-08-17', '06:00:00'),
(59, 6, '2024-08-17', '12:00:00'),
(60, 7, '2024-08-17', '13:00:00'),
(61, 8, '2024-08-17', '11:00:00'),
(62, 9, '2024-08-17', '15:00:00'),
(63, 10, '2024-08-17', '16:00:00'),
(64, 1, '2024-08-18', '08:00:00'),
(65, 2, '2024-08-18', '09:00:00'),
(66, 3, '2024-08-18', '07:00:00'),
(67, 4, '2024-08-18', '10:00:00'),
(68, 5, '2024-08-18', '06:00:00'),
(69, 6, '2024-08-18', '12:00:00'),
(70, 7, '2024-08-18', '13:00:00'),
(71, 8, '2024-08-18', '11:00:00'),
(72, 9, '2024-08-18', '15:00:00'),
(73, 10, '2024-08-18', '16:00:00'),
(74, 1, '2024-08-19', '08:00:00'),
(75, 2, '2024-08-19', '09:00:00'),
(76, 3, '2024-08-19', '07:00:00'),
(77, 4, '2024-08-19', '10:00:00'),
(78, 5, '2024-08-19', '06:00:00'),
(79, 6, '2024-08-19', '12:00:00'),
(80, 7, '2024-08-19', '13:00:00'),
(81, 8, '2024-08-19', '11:00:00'),
(82, 9, '2024-08-19', '15:00:00'),
(83, 10, '2024-08-19', '16:00:00'),
(84, 1, '2024-08-20', '08:00:00'),
(85, 2, '2024-08-20', '09:00:00'),
(86, 3, '2024-08-20', '07:00:00'),
(87, 4, '2024-08-20', '10:00:00'),
(88, 5, '2024-08-20', '06:00:00'),
(89, 6, '2024-08-20', '12:00:00'),
(90, 7, '2024-08-20', '13:00:00'),
(91, 8, '2024-08-20', '11:00:00'),
(92, 9, '2024-08-20', '15:00:00'),
(93, 10, '2024-08-20', '16:00:00'),
(94, 1, '2024-08-21', '08:00:00'),
(95, 2, '2024-08-21', '09:00:00'),
(96, 3, '2024-08-21', '07:00:00'),
(97, 4, '2024-08-21', '10:00:00'),
(98, 5, '2024-08-21', '06:00:00'),
(99, 6, '2024-08-21', '12:00:00'),
(100, 7, '2024-08-21', '13:00:00'),
(101, 8, '2024-08-21', '11:00:00'),
(102, 9, '2024-08-21', '15:00:00'),
(103, 10, '2024-08-21', '16:00:00'),
(104, 1, '2024-08-22', '08:00:00'),
(105, 2, '2024-08-22', '09:00:00'),
(106, 3, '2024-08-22', '07:00:00'),
(107, 4, '2024-08-22', '10:00:00'),
(108, 5, '2024-08-22', '06:00:00'),
(109, 6, '2024-08-22', '12:00:00'),
(110, 7, '2024-08-22', '13:00:00'),
(111, 8, '2024-08-22', '11:00:00'),
(112, 9, '2024-08-22', '15:00:00'),
(113, 10, '2024-08-22', '16:00:00'),
(114, 1, '2024-08-23', '08:00:00'),
(115, 2, '2024-08-23', '09:00:00'),
(116, 3, '2024-08-23', '07:00:00'),
(117, 4, '2024-08-23', '10:00:00'),
(118, 5, '2024-08-23', '06:00:00'),
(119, 5, '2024-08-23', '06:00:00'),
(120, 6, '2024-08-23', '12:00:00'),
(121, 7, '2024-08-23', '13:00:00'),
(122, 8, '2024-08-23', '11:00:00'),
(123, 9, '2024-08-23', '15:00:00'),
(124, 10, '2024-08-23', '16:00:00'),
(125, 1, '2024-08-24', '08:00:00'),
(126, 2, '2024-08-24', '09:00:00'),
(127, 3, '2024-08-24', '07:00:00'),
(128, 4, '2024-08-24', '10:00:00'),
(129, 5, '2024-08-24', '06:00:00'),
(130, 6, '2024-08-24', '12:00:00'),
(131, 7, '2024-08-24', '13:00:00'),
(132, 8, '2024-08-24', '11:00:00'),
(133, 9, '2024-08-24', '15:00:00'),
(134, 10, '2024-08-24', '16:00:00'),
(135, 1, '2024-08-25', '08:00:00'),
(136, 2, '2024-08-25', '09:00:00'),
(137, 3, '2024-08-25', '07:00:00'),
(138, 4, '2024-08-25', '10:00:00'),
(139, 5, '2024-08-25', '06:00:00'),
(140, 6, '2024-08-25', '12:00:00'),
(141, 7, '2024-08-25', '13:00:00'),
(142, 8, '2024-08-25', '11:00:00'),
(143, 9, '2024-08-25', '15:00:00'),
(144, 10, '2024-08-25', '16:00:00'),
(145, 1, '2024-08-26', '08:00:00'),
(146, 2, '2024-08-26', '09:00:00'),
(147, 3, '2024-08-26', '07:00:00'),
(148, 4, '2024-08-26', '10:00:00'),
(149, 5, '2024-08-26', '06:00:00'),
(150, 6, '2024-08-26', '12:00:00'),
(151, 7, '2024-08-26', '13:00:00'),
(152, 8, '2024-08-26', '11:00:00'),
(153, 9, '2024-08-26', '15:00:00'),
(154, 10, '2024-08-26', '16:00:00'),
(155, 1, '2024-08-27', '08:00:00'),
(156, 2, '2024-08-27', '09:00:00'),
(157, 3, '2024-08-27', '07:00:00'),
(158, 4, '2024-08-27', '10:00:00'),
(159, 5, '2024-08-27', '06:00:00'),
(160, 6, '2024-08-27', '12:00:00'),
(161, 7, '2024-08-27', '13:00:00'),
(162, 8, '2024-08-27', '11:00:00'),
(163, 9, '2024-08-27', '15:00:00'),
(164, 10, '2024-08-27', '16:00:00'),
(165, 1, '2024-08-28', '08:00:00'),
(166, 2, '2024-08-28', '09:00:00'),
(167, 3, '2024-08-28', '07:00:00'),
(168, 4, '2024-08-28', '10:00:00'),
(169, 5, '2024-08-28', '06:00:00'),
(170, 6, '2024-08-28', '12:00:00'),
(171, 7, '2024-08-28', '13:00:00'),
(172, 8, '2024-08-28', '11:00:00'),
(173, 9, '2024-08-28', '15:00:00'),
(174, 10, '2024-08-28', '16:00:00'),
(175, 1, '2024-08-29', '08:00:00'),
(176, 2, '2024-08-29', '09:00:00'),
(177, 3, '2024-08-29', '07:00:00'),
(178, 4, '2024-08-29', '10:00:00'),
(179, 5, '2024-08-29', '06:00:00'),
(180, 6, '2024-08-29', '12:00:00'),
(181, 7, '2024-08-29', '13:00:00'),
(182, 8, '2024-08-29', '11:00:00'),
(183, 9, '2024-08-29', '15:00:00'),
(184, 10, '2024-08-29', '16:00:00'),
(185, 1, '2024-08-30', '08:00:00'),
(186, 2, '2024-08-30', '09:00:00'),
(187, 3, '2024-08-30', '07:00:00'),
(188, 4, '2024-08-30', '10:00:00'),
(189, 5, '2024-08-30', '06:00:00'),
(190, 6, '2024-08-30', '12:00:00'),
(191, 7, '2024-08-30', '13:00:00'),
(192, 8, '2024-08-30', '11:00:00'),
(193, 9, '2024-08-30', '15:00:00'),
(194, 10, '2024-08-30', '16:00:00'),
(195, 1, '2024-08-31', '08:00:00'),
(196, 2, '2024-08-31', '09:00:00'),
(197, 3, '2024-08-31', '07:00:00'),
(198, 3, '2024-08-31', '07:00:00'),
(199, 5, '2024-08-31', '06:00:00'),
(200, 6, '2024-08-31', '12:00:00'),
(201, 7, '2024-08-31', '13:00:00'),
(202, 8, '2024-08-31', '11:00:00'),
(203, 9, '2024-08-31', '15:00:00'),
(204, 10, '2024-08-31', '16:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(3) NOT NULL,
  `role` varchar(15) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `role`, `username`, `password`) VALUES
(2, 'user', 'user1', '$2y$10$ydWOH806vIj83pLRTmpxG.OZA0qsMt7HXEfrDyafnL8jD7LMre2je'),
(3, 'user', 'user2', '$2y$10$7LG2inTIdGwUP5XA.sQiRObWa0716tQghAvv98v8zOE6ggHUMBgRm'),
(4, 'user', 'user3', '$2y$10$VDO0nXHmpVedbgTqbDxmMuHXsGtnWuFbO8tkju.h/IE7fmpRl2cEi'),
(5, 'admin', 'admin1', '$2y$10$gv1eqS1IRqhX23kKFp6HUuyZ4A.7UxpUFaA5XnO77W8/6pFnlA2G.'),
(6, 'admin', 'admin2', '$2y$10$abSJd9yKdjTbyYJr7Ggiy.F7u/fjzkhYezYdS2nWviaGI/TB3cmCu'),
(7, 'admin', 'admin3', '$2y$10$XwLDbxilB3vvIS5EtCV9yuuc40Gq5aHUDRqqVyTzNxNNAmI3ojz9W'),
(8, 'owner', 'owner1', '$2y$10$ELrX5u/GCZQ1KB/f6RUCe.4cbId5GaccVFdTDv7FDcMdSuZG8BmnW'),
(9, 'user', 'user4', '$2y$10$w8KqmUM48e2PPMSw3WRF1ux2eT1EueN3W5S3zFqaKGu2iERqPrW36'),
(10, 'owner', 'owner2', '$2y$10$LLNv58UJ4aesPAy5yRK8ue7qQjImIr.GUBXO0IgYcFoFGqBl3gwPC'),
(11, 'admin', 'admin4', '$2y$10$VG8wcFYFwi.oU4/ggzAbAulOd6zjuqKzoPccgHjlGz8oykxeIsQoG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`bookingID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `bookings_ibfk_2` (`scheduleID`);

--
-- Indexes for table `bus`
--
ALTER TABLE `bus`
  ADD PRIMARY KEY (`busID`),
  ADD KEY `ruteID` (`ruteID`),
  ADD KEY `jumlah_kursi` (`jumlah_kursi`);

--
-- Indexes for table `cancellation_requests`
--
ALTER TABLE `cancellation_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userID` (`userID`),
  ADD KEY `cancellation_requests_ibfk_1` (`bookingID`);

--
-- Indexes for table `reschedule_requests`
--
ALTER TABLE `reschedule_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userID` (`userID`),
  ADD KEY `reschedule_requests_ibfk_1` (`bookingID`);

--
-- Indexes for table `rute`
--
ALTER TABLE `rute`
  ADD PRIMARY KEY (`ruteID`),
  ADD KEY `asal` (`asal`),
  ADD KEY `tujuan` (`tujuan`),
  ADD KEY `wktTiba` (`wktTiba`),
  ADD KEY `wktBerangkat_index` (`wktBerangkat`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`scheduleID`),
  ADD KEY `busID` (`busID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `bookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cancellation_requests`
--
ALTER TABLE `cancellation_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `reschedule_requests`
--
ALTER TABLE `reschedule_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `scheduleID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`scheduleID`) REFERENCES `schedules` (`scheduleID`);

--
-- Constraints for table `cancellation_requests`
--
ALTER TABLE `cancellation_requests`
  ADD CONSTRAINT `cancellation_requests_ibfk_1` FOREIGN KEY (`bookingID`) REFERENCES `bookings` (`bookingID`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancellation_requests_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `reschedule_requests`
--
ALTER TABLE `reschedule_requests`
  ADD CONSTRAINT `reschedule_requests_ibfk_1` FOREIGN KEY (`bookingID`) REFERENCES `bookings` (`bookingID`) ON DELETE CASCADE,
  ADD CONSTRAINT `reschedule_requests_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`busID`) REFERENCES `bus` (`busID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
