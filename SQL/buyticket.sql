-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 10, 2024 at 06:52 PM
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
-- Table structure for table `buyticket`
--

DROP TABLE IF EXISTS `buyticket`;
CREATE TABLE IF NOT EXISTS `buyticket` (
  `movie` varchar(20) NOT NULL,
  `ticketPrice` varchar(20) NOT NULL,
  `bookingDate` date NOT NULL,
  `bookingTime` varchar(10) NOT NULL,
  `selectedseat` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buyticket`
--

INSERT INTO `buyticket` (`movie`, `ticketPrice`, `bookingDate`, `bookingTime`, `selectedseat`) VALUES
('Kungfu Panda 4', '1500LKR', '2024-03-06', '04:00 PM', 3),
('Kathuru Mithuru', '500LKR', '2024-03-13', '04:00 PM', 19),
('Minnu', '500LKR', '2024-03-13', '04:00 PM', 15),
('GhostBusters', '1500LKR', '2024-03-29', '08:00 AM', 26);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
