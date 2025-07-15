-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 12, 2025 at 04:57 PM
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
(11, 5, 'Samsung', 'Oven', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-07-09', '2025-06-28', 'Oven', 'Active'),
(12, 14, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-06-27', 'Oven', 'Active'),
(13, 15, 'OKEEEEEEEEEE', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-06-27', 'Washing Machine', 'Active');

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
(5, 'Jun Antoni Reus', 'Indino', 'Maya', '09690540108'),
(6, 'Jun Antoni Reus', 'Indino', 'Maya', '09690540108'),
(7, 'ren', 'oke', 'ambot', '09690540108'),
(8, 'oke', 'oke', 'oke', '1234564587869'),
(10, 'OKOKOKOK', 'Indino', 'sdsgdsf', '1234564587869'),
(11, 'oke', 'Indin0', 'efSFW', '09690540108'),
(13, 'Ren ren', 'Indino', 'Maya mayA', '09690540108'),
(14, 'lj', 'indino', 'minta\'l', '1234564587869'),
(15, 'Louise Juliet', 'henson', 'mintal hospital', '09690540108');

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
(1, 'blah', 'very gamit kaayo', '1000.00', 13),
(3, 'blahnhhh', 'sagdfsgvxcvd', '124.00', 200);

-- --------------------------------------------------------

--
-- Table structure for table `partsused`
--

CREATE TABLE `partsused` (
  `UsageID` int NOT NULL,
  `ServiceDetailID` int DEFAULT NULL,
  `PartID` int DEFAULT NULL,
  `Quantity` int DEFAULT NULL,
  `Parts_Total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `servicedetail`
--

CREATE TABLE `servicedetail` (
  `ServiceDetailID` int NOT NULL,
  `ReportID` int DEFAULT NULL,
  `StaffID` int DEFAULT NULL,
  `Service_Type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Labor_Cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `servicereport`
--

CREATE TABLE `servicereport` (
  `ReportID` int NOT NULL,
  `CustomerID` int DEFAULT NULL,
  `ApplianceID` int DEFAULT NULL,
  `StaffID` int DEFAULT NULL,
  `Date_In` date DEFAULT NULL,
  `Date_pulled_out` date DEFAULT NULL,
  `Location` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Service_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Dealer` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Complaint` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `Total_Cost` decimal(10,2) DEFAULT NULL,
  `Date_Repaired` datetime DEFAULT CURRENT_TIMESTAMP,
  `Date_Delivered` datetime DEFAULT CURRENT_TIMESTAMP,
  `Date_Payment` datetime DEFAULT CURRENT_TIMESTAMP,
  `Findings` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int NOT NULL,
  `Fullname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Username` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Email` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Role` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Date_Created` datetime DEFAULT CURRENT_TIMESTAMP,
  `Last_Login` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `Fullname`, `Username`, `Email`, `Password`, `Role`, `Status`, `Date_Created`, `Last_Login`) VALUES
(14, 'adminadmin', 'admin123', 'admin@email.com', '$2y$10$zAz2tZh5z94WpJbAAseVK.F65Pp4x6TE0M1O8HZkwhn8w9.vCVLTq', 'Manager', 'Active', '2025-07-03 00:00:00', '2025-07-12 23:10:37'),
(16, 'blah oke', 'rennotoke', 'oke@email.com', '$2y$10$HrdFqD1NxZEX5YSQM8aVJOZskmbOiaLkh.Vsmq3bZm.x.Q6QDbMx6', 'Technician', 'Active', '2025-07-03 04:11:52', '2025-07-03 04:11:52'),
(17, 'Admin Active', 'adminactivee', 'admin@email.com', '$2y$10$nANVu5BnGPM0v4eTHgE3rucUDe8uKLdhskZswutDdjSouwKf/IL1K', 'Cashier', 'Inactive', '2025-07-04 00:42:27', '2025-07-04 00:42:37'),
(18, 'admin', 'renadmin', 'admin@email.com', '$2y$10$akx4372XiPsoB320taPKCeRUoCEnCW0EI4UzqHs2e8ui2M20vJNWS', 'Cashier', 'Active', '2025-07-04 12:20:52', '2025-07-04 12:20:52'),
(19, 'okokoeoeoke', 'rennotokee', 'admin@email.com', '$2y$10$dEEu92vvdh6VzkqXxKv6Y.zqExJuUU2ZqHJ7dDTs5VERd27CNVPPO', 'Technician', 'Active', '2025-07-04 12:22:47', '2025-07-04 12:22:47'),
(20, 'ok', 'oklizz', 'oke@email.com', '$2y$10$adAYFk9mDN/Df5TyPiHjpObVxuWZkFQnBm2biS46YPlwYa9Tk1YnC', 'Technician', 'Active', '2025-07-04 12:25:07', '2025-07-04 12:25:07'),
(21, 'lj', 'ljjjj', 'oke@email.com', '$2y$10$9mUAtcb2Fgnyztl2dmSzaOHJeu9W7layJZYDMBu6HhWaYAqVp4lNO', 'Cashier', 'Active', '2025-07-04 12:36:09', '2025-07-04 12:36:09'),
(22, 'blah blah oke', 'okegana', 'oke@email.com', '$2y$10$Y9x2Vlxwypr8112zUVLzVu9Cy7LyA5X1a3954IsXx9iY5UfXDiiii', 'Technician', 'Inactive', '2025-07-04 22:26:31', '2025-07-04 22:26:31');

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
  ADD PRIMARY KEY (`UsageID`),
  ADD KEY `ServiceDetailID` (`ServiceDetailID`),
  ADD KEY `PartID` (`PartID`);

--
-- Indexes for table `servicedetail`
--
ALTER TABLE `servicedetail`
  ADD PRIMARY KEY (`ServiceDetailID`),
  ADD KEY `ReportID` (`ReportID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `servicereport`
--
ALTER TABLE `servicereport`
  ADD PRIMARY KEY (`ReportID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ApplianceID` (`ApplianceID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`TransactionID`),
  ADD KEY `ReportID` (`ReportID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appliances`
--
ALTER TABLE `appliances`
  MODIFY `ApplianceID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `login_users`
--
ALTER TABLE `login_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `PartID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `partsused`
--
ALTER TABLE `partsused`
  MODIFY `UsageID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `servicedetail`
--
ALTER TABLE `servicedetail`
  MODIFY `ServiceDetailID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `servicereport`
--
ALTER TABLE `servicereport`
  MODIFY `ReportID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `TransactionID` int NOT NULL AUTO_INCREMENT;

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
  ADD CONSTRAINT `partsused_ibfk_1` FOREIGN KEY (`ServiceDetailID`) REFERENCES `servicedetail` (`ServiceDetailID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `partsused_ibfk_2` FOREIGN KEY (`PartID`) REFERENCES `parts` (`PartID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `servicedetail`
--
ALTER TABLE `servicedetail`
  ADD CONSTRAINT `servicedetail_ibfk_1` FOREIGN KEY (`ReportID`) REFERENCES `servicereport` (`ReportID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `servicedetail_ibfk_2` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `servicereport`
--
ALTER TABLE `servicereport`
  ADD CONSTRAINT `servicereport_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `servicereport_ibfk_2` FOREIGN KEY (`ApplianceID`) REFERENCES `appliances` (`ApplianceID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `servicereport_ibfk_3` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `transaction`
--
ALTER TABLE `transaction`
  ADD CONSTRAINT `transaction_ibfk_1` FOREIGN KEY (`ReportID`) REFERENCES `servicereport` (`ReportID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
