-- phpMyAdmin SQL Dump
-- version 4.2.7.1
-- http://www.phpmyadmin.net
--
-- Host: sql1.njit.edu
-- Generation Time: Apr 10, 2025 at 08:15 PM
-- Server version: 8.0.17
-- PHP Version: 7.4.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `syv4`
--

-- --------------------------------------------------------

--
-- Table structure for table `CulinaryKnifeProducts`
--

CREATE TABLE IF NOT EXISTS `CulinaryKnifeProducts` (
  `ProductID` int(11) NOT NULL,
  `ProductCode` varchar(10) NOT NULL,
  `ProductName` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `BladeMaterial` varchar(50) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `WholesalePrice` decimal(10,2) NOT NULL,
  `ListPrice` decimal(10,2) NOT NULL,
  `DateCreated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `CulinaryKnifeProducts`
--

INSERT INTO `CulinaryKnifeProducts` (`ProductID`, `ProductCode`, `ProductName`, `Description`, `BladeMaterial`, `CategoryID`, `WholesalePrice`, `ListPrice`, `DateCreated`) VALUES
(100, '231', 'Test2', 'Test2', 'Test2', 100, 12.99, 21.99, '2025-04-10 15:58:08'),
(213, '111', 'Test', 'Test', 'Test', 100, 12.99, 13.99, '2025-04-10 16:00:17'),
(600, 'CLVR', 'Cleaver Knife', 'Butcher''s Favorite Knife', 'Steel', 600, 199.99, 209.99, '2025-04-08 12:09:23'),
(700, 'Test', 'Test', 'Test', 'Test', 100, 29.99, 28.94, '2025-03-27 16:32:07'),
(1000, 'CHFKN8', '8-inch Chef''s Knife', 'Professional-grade chef''s knife with ergonomic handle.', 'Stainless Steel', 100, 57.99, 800.00, '2025-03-11 10:41:56'),
(2000, 'PAR4', '4-inch Paring Knife', 'Precision blade for peeling and small cuts.', 'High Carbon Steel', 200, 19.99, 29.99, '2025-03-11 10:41:56'),
(3000, 'BRD10', '10-inch Bread Knife', 'Serrated knife for slicing through bread without crushing.', 'Stainless Steel', 300, 24.99, 39.99, '2025-03-11 10:41:56'),
(4000, 'STKSET', 'Premium Steak Knife Set', 'Set of four high-quality steak knives.', 'Surgical Steel', 400, 39.99, 59.99, '2025-03-11 10:41:56'),
(5000, 'BUTKN', 'Stainless Steel Butter Knife', 'Elegant stainless steel butter knife for smooth spreading.', 'Stainless Steel', 500, 9.99, 19.99, '2025-03-11 10:41:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CulinaryKnifeProducts`
--
ALTER TABLE `CulinaryKnifeProducts`
 ADD PRIMARY KEY (`ProductID`), ADD UNIQUE KEY `ProductCode` (`ProductCode`), ADD KEY `CategoryID` (`CategoryID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CulinaryKnifeProducts`
--
ALTER TABLE `CulinaryKnifeProducts`
ADD CONSTRAINT `CulinaryKnifeProducts_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `CulinaryKnifeCategories` (`CategoryID`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
