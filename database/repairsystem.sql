-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 02, 2025 at 04:13 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `repairsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `appliances`
--

CREATE TABLE `appliances` (
  `ApplianceID` int NOT NULL,
  `CustomerID` int DEFAULT NULL,
  `Brand` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Product` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Model_No` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Serial_No` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Date_in` date DEFAULT NULL,
  `Warranty_end` date DEFAULT NULL,
  `Category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appliances`
--

INSERT INTO `appliances` (`ApplianceID`, `CustomerID`, `Brand`, `Product`, `Model_No`, `Serial_No`, `Date_in`, `Warranty_end`, `Category`, `Status`) VALUES
(3, 8, 'oke na ba?', 'TV', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-07-11', 'Television', 'Active'),
(5, 10, 'OKI??', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-07-11', 'Air Conditioner', 'Active'),
(8, 11, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-28', '2025-06-27', 'Oven', 'Active'),
(10, 13, 'Samsung', 'Oven', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-07-09', '2025-06-28', 'Oven', 'Active'),
(12, 14, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-06-27', 'Oven', 'Active'),
(13, 15, 'OKEEEEEEEEEE', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-06-27', 'Washing Machine', 'Active'),
(15, 17, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-07-17', '2025-07-18', 'Washing Machine', 'Active'),
(16, 6, 'acer', 'laptop', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-08-13', '2025-08-16', 'Other', 'Active'),
(17, 6, 'lenovo', 'laptop', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-08-13', '2025-08-16', 'Other', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerID` int NOT NULL,
  `First_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Last_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `Phone_no` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerID`, `First_name`, `Last_name`, `Address`, `Phone_no`) VALUES
(6, 'Jun Antoni Reus', 'Indino', 'Maya', '09690540108'),
(7, 'ren', 'oke', 'ambot', '09690540108'),
(8, 'oke', 'oke', 'oke', '1234564587869'),
(10, 'OKOKOKOK', 'Indino', 'sdsgdsf', '1234564587869'),
(11, 'oke', 'Indin0', 'efSFW', '09690540108'),
(13, 'Ren ren', 'Indino', 'Maya mayA', '09690540108'),
(14, 'lj', 'indino', 'minta\'l', '1234564587869'),
(15, 'Louise Juliet', 'henson', 'mintal hospital', '09690540108'),
(17, 'Earl', 'Pangit', 'mars', '1234567899');

-- --------------------------------------------------------

--
-- Table structure for table `login_users`
--

CREATE TABLE `login_users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_users`
--

INSERT INTO `login_users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin123', '$2y$10$pDRfGGWKb1Cw05yG9DpYCuHVqxC9b1IcQHglwLIJNKfRz3hvRxEHC', '2025-06-20 08:21:33'),
(2, 'sampleadmin123', '$2y$10$dQxXpwcrjQjWgvhij/0HNuNFinwBoH/uNtgTbwVIIlFLWnEvu1d6K', '2025-06-20 08:21:33'),
(3, 'prototype_admin123', '$2y$10$8JTvS7BdmuVTfW/acnc3QOI4z8FAAizJiIhhDoIfUvWJU8dyLz4wW', '2025-06-20 08:21:33');

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `PartID` int NOT NULL,
  `Part_No` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `Price` decimal(10,2) DEFAULT NULL,
  `Quantity_Stock` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`PartID`, `Part_No`, `Description`, `Price`, `Quantity_Stock`) VALUES
(1, 'blah', 'very gamit kaayo sure oi', '1000.00', 15),
(3, 'blahnhhh', 'sagdfsgvxcvd', '124.00', 200),
(4, 'okokoe', 'nice ni sya ', '50.00', 27);

-- --------------------------------------------------------

--
-- Table structure for table `partsused`
--

CREATE TABLE `partsused` (
  `PartID` int NOT NULL,
  `ReportID` int NOT NULL,
  `Part_Name` varchar(50) NOT NULL,
  `Quantity` int NOT NULL,
  `Unit_Price` decimal(10,2) NOT NULL,
  `Parts_Total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `partsused`
--

INSERT INTO `partsused` (`PartID`, `ReportID`, `Part_Name`, `Quantity`, `Unit_Price`, `Parts_Total`) VALUES
(5, 5, 'blahnhhh', 1, '124.00', '124.00'),
(6, 5, 'blah', 3, '1000.00', '3000.00'),
(9, 7, 'blahnhhh', 2, '124.00', '248.00'),
(17, 9, 'blah', 1, '1000.00', '1000.00'),
(18, 9, 'blahnhhh', 1, '124.00', '124.00'),
(19, 9, 'okokoe', 1, '50.00', '50.00'),
(29, 6, 'okokoe', 3, '50.00', '150.00'),
(30, 6, 'blahnhhh', 3, '124.00', '372.00'),
(34, 10, 'blahnhhh', 2, '124.00', '248.00'),
(35, 10, 'blahnhhh', 3, '124.00', '372.00'),
(36, 10, 'okokoe', 3, '50.00', '150.00');

-- --------------------------------------------------------

--
-- Table structure for table `servicedetail`
--

CREATE TABLE `servicedetail` (
  `DetailID` int NOT NULL,
  `ReportID` int NOT NULL,
  `Service_Types` json NOT NULL,
  `Service_Charge` decimal(10,2) DEFAULT '0.00',
  `Date_Repaired` date DEFAULT NULL,
  `Date_Delivered` date DEFAULT NULL,
  `Complaint` text,
  `Labor` decimal(10,2) DEFAULT '0.00',
  `PullOut_Delivery` decimal(10,2) DEFAULT '0.00',
  `Parts_TotalCharge` decimal(10,2) DEFAULT '0.00',
  `Total_Amount` decimal(10,2) DEFAULT '0.00',
  `Receptionist` varchar(50) DEFAULT NULL,
  `Manager` varchar(50) DEFAULT NULL,
  `Technician` varchar(50) DEFAULT NULL,
  `Released_By` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `servicedetail`
--

INSERT INTO `servicedetail` (`DetailID`, `ReportID`, `Service_Types`, `Service_Charge`, `Date_Repaired`, `Date_Delivered`, `Complaint`, `Labor`, `PullOut_Delivery`, `Parts_TotalCharge`, `Total_Amount`, `Receptionist`, `Manager`, `Technician`, `Released_By`) VALUES
(7, 5, '[\"installation\", \"repair\", \"cleaning\"]', '1000.00', '2025-08-03', '2025-08-04', 'update daw', '300.00', '400.00', NULL, '1700.00', 'Admin Active (Cashier)', 'Select staff', 'blah blah oke (Technician)', 'lj (Cashier)'),
(9, 7, '[\"installation\"]', '500.00', NULL, NULL, NULL, NULL, NULL, '248.00', '748.00', 'ok (Technician)', 'ok (Technician)', 'ok (Technician)', 'okokoeoeoke (Technician)'),
(14, 9, '[\"installation\", \"repair\", \"cleaning\"]', '1000.00', '2025-08-19', '2025-08-20', NULL, '3.00', '3.00', '1174.00', '2180.00', 'adminactivee (Cashier)', 'admin123 (Manager)', 'oklizz (Technician)', 'adminactivee (Cashier)'),
(18, 6, '[\"installation\"]', '500.00', NULL, NULL, NULL, NULL, NULL, '522.00', '1022.00', 'ok (Technician)', 'ok (Technician)', 'rennotoke (Technician)', 'ok (Technician)'),
(20, 10, '[\"installation\", \"repair\"]', '800.00', '2025-08-22', '2025-08-25', 'okeoke', '7.00', '4.00', '770.00', '1581.00', 'renadmin (Cashier)', 'admin123 (Manager)', 'oklizz (Technician)', 'renadmin (Cashier)');

-- --------------------------------------------------------

--
-- Table structure for table `servicereport`
--

CREATE TABLE `servicereport` (
  `ReportID` int NOT NULL,
  `CustomerName` varchar(50) NOT NULL,
  `ApplianceName` varchar(50) NOT NULL,
  `Date_In` date NOT NULL,
  `Status` varchar(50) NOT NULL DEFAULT 'Pending',
  `Dealer` varchar(50) DEFAULT NULL,
  `DOP` date NOT NULL,
  `Date_pulled_out` date DEFAULT NULL,
  `Findings` text,
  `Remarks` text,
  `Location` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `servicereport`
--

INSERT INTO `servicereport` (`ReportID`, `CustomerName`, `ApplianceName`, `Date_In`, `Status`, `Dealer`, `DOP`, `Date_pulled_out`, `Findings`, `Remarks`, `Location`) VALUES
(5, 'Jun Antoni Reus Indino', 'Samsung (Oven)', '2025-08-02', 'Completed', 'ELJAY', '2025-08-02', '2025-08-04', 'okay na kaha?', 'oke', '[\"field\"]'),
(6, 'Jun Antoni Reus Indino', 'OKEEEEEEEEEE (Washing Machine)', '2025-08-06', 'Completed', NULL, '2025-08-06', NULL, 'unta mo gana?????', NULL, '[\"shop\"]'),
(7, 'OKOKOKOK Indino', 'OKI?? (Air Conditioner)', '2025-08-06', 'Pending', NULL, '2025-08-06', NULL, NULL, NULL, '[\"shop\"]'),
(9, 'Jun Antoni Reus Indino', 'lenovo (Other)', '2025-08-15', 'Completed', 'ELJAY', '2025-08-15', '2025-08-22', 'unta mo gana', 'oke', '[\"shop\"]'),
(10, 'Jun Antoni Reus Indino', 'acer (Other)', '2025-08-18', 'Completed', 'ELJAY', '2025-08-18', '2025-08-25', 'okay na', 'oke', '[\"shop\"]');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int NOT NULL,
  `Fullname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Date_Created` datetime DEFAULT CURRENT_TIMESTAMP,
  `Last_Login` datetime DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(64) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reset_token_expiry` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `Fullname`, `Username`, `Email`, `Password`, `Role`, `Status`, `Date_Created`, `Last_Login`, `reset_token`, `reset_token_expiry`) VALUES
(14, 'adminadmin', 'admin123', 'admin@email.com', '$2y$10$zAz2tZh5z94WpJbAAseVK.F65Pp4x6TE0M1O8HZkwhn8w9.vCVLTq', 'Manager', 'Active', '2025-07-03 00:00:00', '2025-10-02 23:48:48', NULL, NULL),
(16, 'blah oke', 'rennotoke', 'oke@email.com', '$2y$10$HrdFqD1NxZEX5YSQM8aVJOZskmbOiaLkh.Vsmq3bZm.x.Q6QDbMx6', 'Technician', 'Active', '2025-07-03 04:11:52', '2025-07-03 04:11:52', NULL, NULL),
(17, 'Admin Active', 'adminactivee', 'admin@email.com', '$2y$10$nANVu5BnGPM0v4eTHgE3rucUDe8uKLdhskZswutDdjSouwKf/IL1K', 'Cashier', 'Inactive', '2025-07-04 00:42:27', '2025-07-04 00:42:37', NULL, NULL),
(18, 'admin', 'renadmin', 'admin@email.com', '$2y$10$akx4372XiPsoB320taPKCeRUoCEnCW0EI4UzqHs2e8ui2M20vJNWS', 'Cashier', 'Active', '2025-07-04 12:20:52', '2025-07-04 12:20:52', NULL, NULL),
(19, 'okokoeoeoke', 'rennotokee', 'admin@email.com', '$2y$10$dEEu92vvdh6VzkqXxKv6Y.zqExJuUU2ZqHJ7dDTs5VERd27CNVPPO', 'Technician', 'Active', '2025-07-04 12:22:47', '2025-07-04 12:22:47', NULL, NULL),
(20, 'ok', 'oklizz', 'oke@email.com', '$2y$10$adAYFk9mDN/Df5TyPiHjpObVxuWZkFQnBm2biS46YPlwYa9Tk1YnC', 'Technician', 'Active', '2025-07-04 12:25:07', '2025-07-04 12:25:07', NULL, NULL),
(21, 'lj', 'ljjjj', 'oke@email.com', '$2y$10$9mUAtcb2Fgnyztl2dmSzaOHJeu9W7layJZYDMBu6HhWaYAqVp4lNO', 'Cashier', 'Active', '2025-07-04 12:36:09', '2025-07-04 12:36:09', NULL, NULL),
(22, 'blah blah oke', 'okegana', 'oke@email.com', '$2y$10$Y9x2Vlxwypr8112zUVLzVu9Cy7LyA5X1a3954IsXx9iY5UfXDiiii', 'Technician', 'Inactive', '2025-07-04 22:26:31', '2025-07-04 22:26:31', NULL, NULL),
(23, 'era dumangcas', 'era123', 'eradumangcas7@gmail.com', '$2y$10$cp8ih5L.eI.psQieboJCh.HMuwTz3t9J6KU0LOBLq.dlzNH8efSOu', 'Manager', 'Active', '2025-10-02 23:35:41', '2025-10-03 00:03:10', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `TransactionID` int NOT NULL,
  `ReportID` int DEFAULT NULL,
  `Parts_Total` decimal(10,2) DEFAULT NULL,
  `Labor_Total` decimal(10,2) DEFAULT NULL,
  `Total_Amount` decimal(10,2) DEFAULT NULL,
  `Payment_Status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Payment_Date` date DEFAULT NULL,
  `Received_By` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `SessionID` int NOT NULL,
  `UserID` int NOT NULL,
  `SessionToken` varchar(64) NOT NULL,
  `CreatedAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ExpiresAt` timestamp NOT NULL,
  `IsActive` tinyint(1) DEFAULT '1',
  `IPAddress` varchar(45) DEFAULT NULL,
  `UserAgent` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`SessionID`, `UserID`, `SessionToken`, `CreatedAt`, `ExpiresAt`, `IsActive`, `IPAddress`, `UserAgent`) VALUES
(83, 14, '00c769251b249f2129a63a96bda0cda882a9a5d593ac28661d642a5f4435a34c', '2025-10-02 03:10:22', '2025-10-02 11:10:22', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(84, 14, '48c6ca3c4043b1d103c18185e13480091d365f2d52264a09a42f53a82cc081af', '2025-10-02 05:55:46', '2025-10-02 13:55:46', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(85, 14, '5c5a5fcc0ed1177c838844179e0294a186e0bf6e7dfa22c595acb1b2a611c417', '2025-10-02 05:58:46', '2025-10-02 13:58:46', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(86, 14, 'a8db64bda3859b91f0025cbb642423c89b555b9afcff7ac2aaf983006bc9121a', '2025-10-02 06:00:51', '2025-10-02 14:00:51', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(87, 14, '569a8e1c08ded42c6bd81c92fc21afd164fe61294c1363038e8996c8e1ef1968', '2025-10-02 06:05:41', '2025-10-02 14:05:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(88, 14, '509ce7520b9b7d7219c4b7d536ea1fca6eee3f4521ba4d556eda74a058126595', '2025-10-02 06:11:29', '2025-10-02 14:11:29', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(89, 14, 'f7612638ba6a38d686c2b6d6ef8435430bd5f74c97617b9dc7ff3e1ee77ea727', '2025-10-02 15:08:39', '2025-10-02 23:08:39', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(90, 14, '27b92724f29120e0d186ad619285b163481ac46b5d514673b7b41fbcad5f7054', '2025-10-02 15:35:06', '2025-10-02 23:36:14', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(91, 14, 'b1c4c5d3406ffa80e5c9ae74524c4e53e8f2a048e9bc83dfc62d52862b04fd5e', '2025-10-02 15:48:48', '2025-10-02 23:48:48', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(92, 23, 'd1560e48cdfa47d83f16206922c74cde5b7f4e556373e1573c08a6a36d678a81', '2025-10-02 15:57:17', '2025-10-02 23:57:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(93, 23, 'bb6370674c34bb63b327c1d5f6b6828459a83299c980f22ae91d98c2738cd94d', '2025-10-02 16:03:10', '2025-10-03 00:03:10', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appliances`
--
ALTER TABLE `appliances`
  ADD PRIMARY KEY (`ApplianceID`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `login_users`
--
ALTER TABLE `login_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`PartID`);

--
-- Indexes for table `partsused`
--
ALTER TABLE `partsused`
  ADD PRIMARY KEY (`PartID`),
  ADD KEY `ReportID` (`ReportID`);

--
-- Indexes for table `servicedetail`
--
ALTER TABLE `servicedetail`
  ADD PRIMARY KEY (`DetailID`),
  ADD KEY `ReportID` (`ReportID`);

--
-- Indexes for table `servicereport`
--
ALTER TABLE `servicereport`
  ADD PRIMARY KEY (`ReportID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `unq_reset_token` (`reset_token`),
  ADD KEY `idx_reset_token` (`reset_token`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`TransactionID`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`SessionID`),
  ADD UNIQUE KEY `SessionToken` (`SessionToken`),
  ADD KEY `fk_user_sessions_staff` (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appliances`
--
ALTER TABLE `appliances`
  MODIFY `ApplianceID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `login_users`
--
ALTER TABLE `login_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `PartID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `partsused`
--
ALTER TABLE `partsused`
  MODIFY `PartID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `servicedetail`
--
ALTER TABLE `servicedetail`
  MODIFY `DetailID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `servicereport`
--
ALTER TABLE `servicereport`
  MODIFY `ReportID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `TransactionID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `SessionID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appliances`
--
ALTER TABLE `appliances`
  ADD CONSTRAINT `appliances_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `partsused`
--
ALTER TABLE `partsused`
  ADD CONSTRAINT `partsused_ibfk_1` FOREIGN KEY (`ReportID`) REFERENCES `servicereport` (`ReportID`) ON DELETE CASCADE;

--
-- Constraints for table `servicedetail`
--
ALTER TABLE `servicedetail`
  ADD CONSTRAINT `servicedetail_ibfk_1` FOREIGN KEY (`ReportID`) REFERENCES `servicereport` (`ReportID`) ON DELETE CASCADE;

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `fk_user_sessions_staff` FOREIGN KEY (`UserID`) REFERENCES `staff` (`StaffID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
