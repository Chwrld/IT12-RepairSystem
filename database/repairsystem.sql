-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 01, 2025 at 09:48 AM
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
(14, 'adminadmin', 'admin123', 'admin@email.com', '$2y$10$zAz2tZh5z94WpJbAAseVK.F65Pp4x6TE0M1O8HZkwhn8w9.vCVLTq', 'Manager', 'Active', '2025-07-03 00:00:00', '2025-09-29 17:44:06'),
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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `UserType` enum('admin','staff') NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Status` enum('active','inactive') DEFAULT 'active',
  `DateCreated` datetime DEFAULT CURRENT_TIMESTAMP,
  `LastLogin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Password`, `Email`, `UserType`, `FullName`, `Status`, `DateCreated`, `LastLogin`) VALUES
(1, 'admin', '$2y$10$NVsGwOJXf.F7vsHy2UBuQOFAsDhh5fRaxLUuXS259MA2lbvOmj1AO', 'admin@example.com', 'admin', 'adminfullname', 'active', '2025-09-30 12:39:51', '2025-10-01 17:12:37'),
(2, 'staff', '$2y$10$knw3esnskB7D.YlE5QcXEel79eosXSnJDnsQgZJFDA1PF4aIeYgZO', 'staff@example.com', 'staff', 'stafffullname', 'active', '2025-09-30 12:39:51', '2025-09-30 18:26:15');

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
(1, 1, '4c87e13d8e4af1f0a8f0256e7ed05cdf62ddfce0b3dc42a7c86fad35bbc27031', '2025-09-30 06:00:52', '2025-09-30 06:00:52', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(2, 1, 'f94de5fb04482d9510fbd312ab3c5d5a99a24bf05ad45e9d2714b23036d448d0', '2025-09-30 06:01:11', '2025-09-30 06:01:11', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(3, 1, 'cf5ba55682e386171d28e42b784fee253c4270ad858f1b454980baa54841cfe6', '2025-09-30 06:08:29', '2025-09-30 06:08:29', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(4, 1, 'b33c9922d58ddc87e430f9ee43e5f7d37d8598d1f221764b8d4981e3d4d8fcf4', '2025-09-30 07:57:32', '2025-09-30 07:57:32', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(5, 1, '47c721880953c2c8ba2d7e3ce2b28904351f72b12924ce7eb9f9b10af8767863', '2025-09-30 08:06:39', '2025-09-30 08:06:39', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(6, 1, 'b889770b4bc0224f15ed19374223758e27c55020a8e9c2998516d702155c5d60', '2025-09-30 08:12:36', '2025-09-30 08:12:36', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(7, 1, '507e31e282684f6b99da0829bdfcbf617423f6abfe8305e83b40154b6af1ccd6', '2025-09-30 08:28:05', '2025-09-30 08:28:05', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(8, 1, '4be10a99f1cfd03afc5c2373a824e3fbecba34a0044a3b056b26ca9b8eb8eefe', '2025-09-30 08:37:16', '2025-09-30 08:37:16', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(9, 1, 'a5076482b249ccd03926e47a5bf81353af6d187782732fb6b6bea761bf644415', '2025-09-30 08:39:32', '2025-09-30 08:39:32', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(10, 1, '0478245d7c35eff82779355bfe1d01324fa1b0edc14355ee234e5493b31f6284', '2025-09-30 08:42:34', '2025-09-30 08:42:34', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(11, 1, '575c72e4deaec830e28f59bf617735e4461651563e3aed91aef9c57478922809', '2025-09-30 08:54:07', '2025-09-30 08:54:07', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(12, 1, '658ecd10b7420aa040acfa5965a62dc585e22a3d216f2a889f4e64407cb270e0', '2025-09-30 08:54:51', '2025-09-30 08:54:51', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(13, 1, 'f6e16b96b8ee59a056add2db16c69154babec7a480c94cbab864bb5160a54d99', '2025-09-30 08:57:12', '2025-09-30 08:57:12', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(14, 1, '050ccd28227569cbb972cea71b0b6ba39695ba9f1ff893da5df6f643e2138a90', '2025-09-30 08:59:27', '2025-09-30 08:59:27', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(15, 1, '9b1f1ea72ac18fe2bed6f50b8859797141c42212fb9a22580ba9c21268cdc116', '2025-09-30 09:04:26', '2025-09-30 09:04:26', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(16, 1, '0e85cc1e6316611738694f4135763acd307567d60e5b310c50b07c96f1593cbb', '2025-09-30 09:08:37', '2025-09-30 09:08:37', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(17, 1, 'af460600add62bfb840d040a6f3e63e0b80c6cdf409fbd7d6d47f7cf47ce32a3', '2025-09-30 09:22:04', '2025-09-30 09:22:04', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(18, 1, '47cfd20e77b408bf42406afbe56e191423827a9a60f0b5c59972d3754ddfc3ff', '2025-09-30 09:23:34', '2025-09-30 09:23:34', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(19, 1, '82786fb7ff2cde309f33bc6fefbd329b366f6628bf1642b53926edb5675fb59f', '2025-09-30 09:23:58', '2025-09-30 09:23:58', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(20, 1, '938cd24bd1cfd89c3167718523e3957eff3d2a1b141ebc776627b0c1b281abb6', '2025-09-30 09:29:31', '2025-09-30 09:29:31', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(21, 1, '4919157a4223b84dd16f4e04c9cd51391c2752b6f8c3d49f490d20a43f5ff4e2', '2025-09-30 09:32:07', '2025-09-30 09:32:07', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(22, 1, '231cd14fd66ef3094e8eb913f6e05393ba33ed864bc765946b6a758843205b21', '2025-09-30 09:34:54', '2025-09-30 09:34:54', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(23, 1, 'c89079e3f2d7c723cf66368a6a364263418ee842204ff58d01b2a0a932cf41f1', '2025-09-30 09:35:44', '2025-09-30 09:35:44', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(24, 1, 'f4051ccb2ebfcc470a6d5ce39e8570ae785be5b951dea115068e462470b23658', '2025-09-30 09:36:38', '2025-09-30 09:36:38', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(25, 1, '1658a39d59c4a0100024139fe743fde935d1e0aaf6af53969a3da8d1b1f61d28', '2025-09-30 09:38:25', '2025-09-30 09:38:25', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(26, 1, 'eb2324219e61c2f3e86f708a190b88b126f6697bb03807919d9c273f26a1fa19', '2025-09-30 09:39:39', '2025-09-30 09:39:39', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(27, 1, 'ed89bdc8237a27db928b73e144405e04fc1b498fb46d03a19746bfae1e012486', '2025-09-30 09:40:23', '2025-09-30 09:40:23', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(28, 1, '3874d28bcc6844136044bacf047e55f7ca3c8e50121c5948404337bc1d425451', '2025-09-30 09:40:49', '2025-09-30 09:40:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(29, 1, 'a2af45abf078e484438864f12e332fe7d7399da76b68cd70b5bbeea7dedb58d9', '2025-09-30 09:51:34', '2025-09-30 09:51:34', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(30, 1, '8663e1cf19ce5c457a202fb5d993e9a33fe667ff7af1ee01cac8b119e6ea0226', '2025-09-30 09:57:56', '2025-09-30 09:57:56', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(31, 1, '01a32ba3b9437749b028684a193ac770807bba43f970b50f17cc60f9229e16d3', '2025-09-30 09:58:57', '2025-09-30 09:58:57', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(32, 1, 'b65bc854be081f6283f47bb74201c29b84ec1e001600596decdef0c8bc901ad8', '2025-09-30 10:00:08', '2025-09-30 10:00:08', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(33, 1, 'c9bf4b2d115b7c040a6db0ef5d25cd4dee034a810370688e9d3bf84ead16ccc9', '2025-09-30 10:01:42', '2025-09-30 10:01:42', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(34, 1, '757434f305c0bc1189b2150b95291c347a6b19a4e89691d29448535aa6295be5', '2025-09-30 10:01:52', '2025-09-30 10:01:52', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(35, 1, '69008d160b5e48dce1f1fc87f2f41976d9df9b3ea566bcc6244c654c13a0f6d4', '2025-09-30 10:02:21', '2025-09-30 10:02:21', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(36, 1, '0d45cc9e86cced61146a375c9137d950be1f1dfde2f658582cddc815a61d13a2', '2025-09-30 10:04:17', '2025-09-30 10:04:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(37, 1, 'ec00cee0872f91ef3b11e872f15f8c9694efaf5d8fb0896e68a9a9b622389344', '2025-09-30 10:05:41', '2025-09-30 10:05:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(38, 1, '9adc32704ceb61024b3db75a7aaa0a73982c948db9d665fea5844f6b69b76aa4', '2025-09-30 10:08:41', '2025-09-30 10:08:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(39, 1, '21a652c348d95c94c90a78b5ff85c0fb8731aa8285b4addb8979221c7577a9ec', '2025-09-30 10:11:02', '2025-09-30 10:11:02', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(40, 1, '57cdaab428939ad365b0f233f92c20f38bb96b20e3849b4fe03edc5c0e98e80b', '2025-09-30 10:11:31', '2025-09-30 10:11:31', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(41, 1, '85e9616827dc4f11a1a134db4fa00c99f73d50362f309250f4a2b8bd77334b32', '2025-09-30 10:19:16', '2025-09-30 10:19:16', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(42, 2, 'd4c0cb4995c4bd6619710088091235218e02d3bca920939ea6306df7be606469', '2025-09-30 10:19:55', '2025-09-30 10:19:55', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(43, 1, '3d622edf822aa61232b43e4f2252f941c6d92ce5b7c0699b990355f9a73207d9', '2025-09-30 10:25:28', '2025-09-30 10:25:28', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(44, 2, 'cf69cbecf3733704f79482f064f4b035a697a25294c1a035e32cb37a48fa820b', '2025-09-30 10:26:15', '2025-09-30 10:26:15', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(45, 1, '49803b660868d8be2be028b5b1069d4363eb0d04b516207f1cd83fd27877f6ec', '2025-09-30 10:28:36', '2025-09-30 10:28:36', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(46, 1, 'd202fc63bf7022222a259057c7301be88e00fbb2edb281819057f906b2c6abc6', '2025-09-30 10:35:02', '2025-09-30 10:35:02', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(47, 1, '38a67104c26b18cf271bd6432a0fb5b9d28814c8ea7b4fa33a72979c8434b906', '2025-09-30 10:35:59', '2025-09-30 10:35:59', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(48, 1, '3447179876518e650a4b4061230cd0afbef04fc081f07cd1361d103f8b9003c6', '2025-09-30 10:39:27', '2025-09-30 10:39:27', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(49, 1, '91d2ae722f928095381c39fa6d3209bc7552f1f872bb34c22fc6538808498d7f', '2025-09-30 10:46:42', '2025-09-30 10:46:42', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(50, 1, '2c3ab369c05cf8f748f82eff603f267694a2d86242e2a0e725f578258260f5b0', '2025-09-30 10:53:49', '2025-09-30 10:53:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(51, 1, '7ea83835c70b2d20421f94360cb44f6d36fca3c45c9f7fad0fd33c57a9ee26a1', '2025-09-30 10:58:03', '2025-09-30 10:58:03', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(52, 1, 'df6e0935b90cbd956e8af1646189c9b62c78b9c401c6d4e23604d94774c003b2', '2025-09-30 11:20:33', '2025-09-30 11:20:33', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(53, 1, 'e9e9bc38372afd5bdbde6f56bb317f36e14a5abb98b9021a2095c5d03c556782', '2025-09-30 11:21:21', '2025-09-30 11:21:21', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(54, 1, '06160996de6d2d3023f839fcc57fb04526a6193ae9458c7e2fbc2f30ff0a92ed', '2025-09-30 11:35:15', '2025-09-30 11:35:15', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(55, 1, '0ee6e32d3756c2f58fef45fd52fe6b8fd52055a651e6a183cdfb99550b3fb387', '2025-09-30 11:35:58', '2025-09-30 11:35:58', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(56, 1, '9b1c7ba0d3cc60cb8bd28c22a26dd1061f1b76a5c88ebdeab435a52422ddd1c2', '2025-09-30 11:42:57', '2025-09-30 11:42:57', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(57, 1, 'efb11dc10fa4685d2f845d141978075e7cce39ea9b962dcadc35fbf09eaca39d', '2025-09-30 11:45:31', '2025-09-30 11:45:31', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(58, 1, '22c6ef5734aa156190676c70b90fec19336cb66647a022e2eb0151f114a126c4', '2025-09-30 11:54:49', '2025-09-30 11:54:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(59, 1, 'a754699690b2ace096d12c975688f90ea57cfbe9076d895e122f5f3d6f8ef5b3', '2025-09-30 12:18:09', '2025-09-30 12:18:09', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(60, 1, '03257bb00863ba886a48781d985578c826dc4b18d3436288158afef78736c64e', '2025-09-30 12:25:23', '2025-09-30 12:25:23', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(61, 1, 'a480e2b5dabf5d5307e02faaae420868d7a65317d5ad3d1c8bb206dec3d382c4', '2025-09-30 15:36:01', '2025-09-30 23:36:01', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(62, 1, '418690fb0ddc0611e912eaf949e18d10d2f904134bb9a7239aaef0be86d4565f', '2025-09-30 15:53:15', '2025-09-30 23:55:56', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(63, 1, '95eebaae7bebfaa982e2cd86e4087112312e0ff7e801d389d300e938f8686157', '2025-09-30 15:55:56', '2025-09-30 23:55:56', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(64, 1, 'd467b4c04f34df8c0844bfd8edda5ca786d82d69371d066db8dce6ccbbd55d45', '2025-10-01 09:03:07', '2025-10-01 17:03:07', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(65, 1, '1132f62c65351e8f43d54f6f9eb08e454ca3439ec98c1e69606befc950c75d0d', '2025-10-01 09:03:28', '2025-10-01 17:03:28', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(66, 1, '3368e8e65289a1d6ea4617fd773181cfc54f47d7b550ba0ef3af6d5c1f02895f', '2025-10-01 09:05:02', '2025-10-01 17:05:02', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(67, 1, 'daeec0557a9be9b67cb0df03b2a029ab2f444397682c799ffee3d3eeb49570d0', '2025-10-01 09:06:36', '2025-10-01 17:06:36', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(68, 1, 'fa18f81e1df0a8ba14e54c7bb45d5fb352c744bee5ced4f22003e6d5819dee75', '2025-10-01 09:08:25', '2025-10-01 17:08:25', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(69, 1, '18c700090c4a2813b3555b25c36d7bf614434340567ccf29686ed450f62c0341', '2025-10-01 09:09:55', '2025-10-01 17:12:26', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(70, 1, '55af599564cd3f486dbabb25dc80d8f52b3cba855819cb4cc1601a7f9e8e78ca', '2025-10-01 09:12:37', '2025-10-01 17:42:05', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36');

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
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`TransactionID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`SessionID`),
  ADD UNIQUE KEY `SessionToken` (`SessionToken`),
  ADD KEY `UserID` (`UserID`);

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
  MODIFY `StaffID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `TransactionID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `SessionID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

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
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
