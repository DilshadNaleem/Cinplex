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
-- Table structure for table `userr`
--

DROP TABLE IF EXISTS `userr`;
CREATE TABLE IF NOT EXISTS `userr` (
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `userRole` varchar(20) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `userr`
--

INSERT INTO `userr` (`firstname`, `lastname`, `email`, `password`, `userRole`) VALUES
('yosh', 'yosh', 'yosh@gmail.com', '$2y$10$Z7cCK71nnM6ohqgsAg6FjOz8md06Ses6sp5siLL/RbRcReY9MzStK', 'customer'),
('hh', 'qw', 'qw@gmail.com', '$2y$10$pMSu6JAo6sBpf.BRULsPCOjI25d8MnniOl8n3tSVqf39OS7f/14c2', 'customer'),
('z', 'z', 'c@gmail.com', '$2y$10$2ex60OmEAaA1DfYG6jfrFOn4svx2vuu8mlMqLGh1TbuFiFNaDup1C', 'customer'),
('althaf', 'hussain', 'althaf@gmail.com', '$2y$10$riYKcgvb.4p8yobkYNTFi.0uIF4nXvJ1FwVEu7KSyTXmKbUb93DsO', 'staff'),
('new', 'new', 'new@gmail.com', '$2y$10$SKvOZ9ENzTSK7T9quPOms.idz/plw5Tbp/O2y16u3g6OKSFoDJoLm', 'customer');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
