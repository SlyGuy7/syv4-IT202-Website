-- phpMyAdmin SQL Dump
-- version 4.2.7.1
-- http://www.phpmyadmin.net
--
-- Host: sql1.njit.edu
-- Generation Time: Apr 10, 2025 at 08:14 PM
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
-- Table structure for table `admins`
--

CREATE TABLE IF NOT EXISTS `admins` (
`adminID` int(11) NOT NULL,
  `emailAddress` varchar(255) NOT NULL,
  `password` char(64) NOT NULL,
  `firstName` varchar(60) NOT NULL,
  `lastName` varchar(60) NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=10 ;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`adminID`, `emailAddress`, `password`, `firstName`, `lastName`) VALUES
(9, 'taylor@guitarshop.com', '3cdfa761361762ddedc01ea1428db10a92e327325f490f7f34f1b1b91d994f22', 'Taylor', 'Swift');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `categoryID` int(11) NOT NULL,
  `categoryCode` varchar(10) NOT NULL,
  `categoryName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categoryID`, `categoryCode`, `categoryName`) VALUES
(100, 'EGTR', 'ElectronicGuitars'),
(101, 'GTR', 'Guitars'),
(102, 'PIN', 'Piano'),
(200, 'BAS', 'Basses'),
(300, 'DRM', 'Drums'),
(800, '750', 'Flute');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE IF NOT EXISTS `contacts` (
`id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=2 ;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'John Doe', 'jodo@g.mail.com', 'Test', '2025-03-13 12:54:08'),
(2, 'Sally Smith', 'sally@gmail.com', 'Test B', '2025-03-13 13:00:46');

-- --------------------------------------------------------

--
-- Table structure for table `CulinaryKnifeCategories`
--

CREATE TABLE IF NOT EXISTS `CulinaryKnifeCategories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryCode` varchar(10) NOT NULL,
  `CategoryName` varchar(255) NOT NULL,
  `AisleNumber` int(11) NOT NULL,
  `DateCreated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `CulinaryKnifeCategories`
--

INSERT INTO `CulinaryKnifeCategories` (`CategoryID`, `CategoryCode`, `CategoryName`, `AisleNumber`, `DateCreated`) VALUES
(100, 'CHEF', 'Chef''s Knife', 5, '2025-03-11 10:41:52'),
(110, '100', 'test', 2, '2025-04-10 14:47:23'),
(111, '122', 'sa', 0, '2025-04-10 14:48:54'),
(120, '120', 'Test Two', 2, '2025-04-10 14:50:32'),
(123, 'abc', '12', 1, '2025-04-10 15:34:40'),
(126, '1111', 'Test', 12, '2025-04-10 15:55:24'),
(200, 'PAR', 'Paring Knife', 3, '2025-03-11 10:41:52'),
(300, 'BREAD', 'Bread Knife', 4, '2025-03-11 10:41:52'),
(400, 'STEAK', 'Steak Knife Set', 6, '2025-03-11 10:41:52'),
(500, 'BUTTER', 'Butter Knife', 2, '2025-03-11 10:41:52'),
(600, 'Cleaver', 'Cleaver Knife', 7, '2025-04-08 12:08:02'),
(900, '123', 'Test', 2, '2025-03-27 16:25:12');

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

-- --------------------------------------------------------

--
-- Table structure for table `CulinaryKnifeSetManagers`
--

CREATE TABLE IF NOT EXISTS `CulinaryKnifeSetManagers` (
`CulinaryKnifeSetManagerID` int(11) NOT NULL,
  `emailAddress` varchar(255) NOT NULL,
  `password` varchar(64) NOT NULL,
  `pronouns` varchar(60) NOT NULL,
  `firstName` varchar(60) NOT NULL,
  `lastName` varchar(60) NOT NULL,
  `dateCreated` datetime NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=12 ;

--
-- Dumping data for table `CulinaryKnifeSetManagers`
--

INSERT INTO `CulinaryKnifeSetManagers` (`CulinaryKnifeSetManagerID`, `emailAddress`, `password`, `pronouns`, `firstName`, `lastName`, `dateCreated`) VALUES
(1, 'john@culinaryknives.com', '0ecf0285c52337d198723ffcb06c19313d1790be40acb6c6887e1810e5ada879', 'He/Him', 'John', 'Doe', '2025-02-28 18:33:47'),
(2, 'jane@culinaryknives.com', '811409907504f289bb343d4921b401e07984556b7bdb350e531a723b4d515465', 'She/Her', 'Jane', 'Smith', '2025-02-28 18:33:49'),
(3, 'alex@culinaryknives.com', 'bb872bd3a35c3dff482de9819c3061a46d1467688e836f566399cdbe7becbf75', 'He/Him', 'Alex', 'Johnson', '2025-02-28 18:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE IF NOT EXISTS `games` (
`gameid` int(11) NOT NULL,
  `golferid` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=27 ;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`gameid`, `golferid`, `score`) VALUES
(1, 100, 110),
(2, 100, 115),
(3, 100, 105),
(4, 101, 110),
(5, 101, 112),
(6, 101, 130),
(7, 102, 128),
(8, 102, 127),
(9, 102, 113),
(10, 103, 148),
(11, 103, 157),
(12, 103, 109);

-- --------------------------------------------------------

--
-- Table structure for table `golfers`
--

CREATE TABLE IF NOT EXISTS `golfers` (
  `golferid` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `golfers`
--

INSERT INTO `golfers` (`golferid`, `name`, `address`, `phone`) VALUES
(100, 'Rich', '123 Main St.', '555-1234'),
(101, 'Barbara', '123 Main St.', '555-5678'),
(102, 'Steven', '378 West Rd.', '888-9887'),
(103, 'John', '23 Culver St.', '888-9174');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE IF NOT EXISTS `items` (
  `itemID` int(11) NOT NULL,
  `itemName` varchar(255) NOT NULL,
  `categoryID` int(11) NOT NULL,
  `listPrice` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`itemID`, `itemName`, `categoryID`, `listPrice`) VALUES
(1000, 'Precision', 100, 799.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
 ADD PRIMARY KEY (`adminID`), ADD UNIQUE KEY `emailAddress` (`emailAddress`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
 ADD PRIMARY KEY (`categoryID`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `CulinaryKnifeCategories`
--
ALTER TABLE `CulinaryKnifeCategories`
 ADD PRIMARY KEY (`CategoryID`), ADD UNIQUE KEY `CategoryCode` (`CategoryCode`);

--
-- Indexes for table `CulinaryKnifeProducts`
--
ALTER TABLE `CulinaryKnifeProducts`
 ADD PRIMARY KEY (`ProductID`), ADD UNIQUE KEY `ProductCode` (`ProductCode`), ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `CulinaryKnifeSetManagers`
--
ALTER TABLE `CulinaryKnifeSetManagers`
 ADD PRIMARY KEY (`CulinaryKnifeSetManagerID`), ADD UNIQUE KEY `emailAddress` (`emailAddress`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
 ADD PRIMARY KEY (`gameid`);

--
-- Indexes for table `golfers`
--
ALTER TABLE `golfers`
 ADD PRIMARY KEY (`golferid`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
 ADD PRIMARY KEY (`itemID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `CulinaryKnifeSetManagers`
--
ALTER TABLE `CulinaryKnifeSetManagers`
MODIFY `CulinaryKnifeSetManagerID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
MODIFY `gameid` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=28;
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
