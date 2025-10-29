-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 10, 2024 at 06:53 PM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `110sql`
--

-- --------------------------------------------------------

--
-- Table structure for table `parking_bookings`
--

DROP TABLE IF EXISTS `parking_bookings`;
CREATE TABLE IF NOT EXISTS `parking_bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `slot` int DEFAULT NULL,
  `car_no` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parking_bookings`
--

INSERT INTO `parking_bookings` (`id`, `date`, `duration`, `slot`, `car_no`) VALUES
(8, '2024-03-21', 4, 14, 'CBA1425'),
(9, '2024-03-20', 7, 9, 'vv'),
(10, '2024-03-08', 3, 8, 'cccccc'),
(11, '2024-03-23', 5, 9, 'gggggggg'),
(12, '2024-03-21', 7, 18, 'cccc'),
(13, '2024-03-31', 4, 10, 'althaf'),
(14, '2024-03-27', 1, 4, 'cba1425'),
(15, '2024-03-01', 6, 1, 'cba1425'),
(16, '2024-03-01', 1, 4, 'cba'),
(17, '2024-03-28', 1, 16, 'mn'),
(18, '2024-03-08', 4, 5, 'qw'),
(19, '2024-03-13', 4, 8, 'qw'),
(20, '2024-03-30', 6, 11, 'qw'),
(21, '2024-03-13', 7, 9, 'CBA1425'),
(22, '2024-03-22', 1, 1, 'cba');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
