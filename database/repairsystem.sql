-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 14, 2025 at 06:21 AM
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
  `appliance_id` int NOT NULL,
  `customer_id` int DEFAULT NULL,
  `brand` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `product` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `model_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `serial_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_in` date DEFAULT NULL,
  `warranty_end` date DEFAULT NULL,
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appliances`
--

INSERT INTO `appliances` (`appliance_id`, `customer_id`, `brand`, `product`, `model_no`, `serial_no`, `date_in`, `warranty_end`, `category`, `status`) VALUES
(3, 8, 'oke na ba?', 'TV', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-07-11', 'Television', 'Active'),
(5, 10, 'OKI??', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-07-11', 'Air Conditioner', 'Active'),
(8, 11, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-28', '2025-06-27', 'Oven', 'Active'),
(10, 13, 'Samsung', 'Oven', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-07-09', '2025-06-28', 'Oven', 'Active'),
(12, 14, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-06-27', 'Oven', 'Active'),
(13, 15, 'OKEEEEEEEEEE', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-06-27', '2025-06-27', 'Washing Machine', 'Active'),
(15, 17, 'Samsung', 'Washing Machine', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-07-17', '2025-07-18', 'Washing Machine', 'Active'),
(16, 6, 'acer', 'laptop', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-08-13', '2025-08-16', 'Other', 'Active'),
(17, 6, 'lenovo', 'laptop', '0G3R5CZNA04756T', 'UN65TU7000FXZA', '2025-08-13', '2025-08-16', 'Other', 'Active'),
(19, 18, 'Nokia', 'iphone-nokia', '23532453456', '12324353464', '2025-10-04', '2025-10-11', 'Other', 'Active'),
(20, 19, 'dsnda', 'kdan`', 'f3423432', '324012', '2025-10-23', '2025-10-17', 'Washing Machine', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `archive_records`
--

CREATE TABLE `archive_records` (
  `id` int NOT NULL,
  `table_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `record_id` int NOT NULL,
  `deleted_data` json NOT NULL,
  `deleted_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `reason` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `archive_records`
--

INSERT INTO `archive_records` (`id`, `table_name`, `record_id`, `deleted_data`, `deleted_by`, `deleted_at`, `reason`) VALUES
(1, 'customers', 20, '{\"address\": \"tori\", \"phone_no\": \"09690540109\", \"last_name\": \"dumangca\", \"first_name\": \"erza\", \"customer_id\": 20}', NULL, '2025-10-13 23:57:30', 'Customer and all appliances deleted'),
(2, 'appliances', 21, '{\"brand\": \"Samsung\", \"status\": \"Active\", \"date_in\": \"2025-10-17\", \"product\": \"sada\", \"category\": \"Refrigerator\", \"model_no\": \"43545\", \"serial_no\": \"3234\", \"customer_id\": 20, \"appliance_id\": 21, \"warranty_end\": \"2025-10-31\"}', NULL, '2025-10-13 23:57:30', 'Appliance deleted with customer'),
(3, 'appliances', 22, '{\"brand\": \"sdvs\", \"status\": \"Active\", \"date_in\": \"2025-10-16\", \"product\": \"cdcds\", \"category\": \"Refrigerator\", \"model_no\": \"3231\", \"serial_no\": \"1213\", \"customer_id\": 20, \"appliance_id\": 22, \"warranty_end\": \"2025-10-23\"}', NULL, '2025-10-13 23:57:30', 'Appliance deleted with customer'),
(4, 'customers', 20, 'null', NULL, '2025-10-13 23:58:07', 'Customer and all appliances deleted'),
(7, 'service_details', 9, '{\"labor\": null, \"manager\": \"ok (Technician)\", \"complaint\": null, \"detail_id\": 9, \"report_id\": 7, \"technician\": \"ok (Technician)\", \"released_by\": \"okokoeoeoke (Technician)\", \"receptionist\": \"ok (Technician)\", \"total_amount\": \"748.00\", \"date_repaired\": null, \"service_types\": \"[\\\"installation\\\"]\", \"date_delivered\": null, \"service_charge\": \"500.00\", \"pullout_delivery\": null, \"parts_total_charge\": \"248.00\"}', NULL, '2025-10-14 00:02:16', 'Service detail deleted with service report'),
(13, 'parts_used', 57, '{\"quantity\": 1, \"part_name\": \"blahnhhh\", \"report_id\": 13, \"unit_price\": \"124.00\", \"parts_total\": \"124.00\", \"part_used_id\": 57}', NULL, '2025-10-14 00:03:15', 'Part deleted with service report'),
(14, 'parts_used', 58, '{\"quantity\": 2, \"part_name\": \"blahnhhh\", \"report_id\": 13, \"unit_price\": \"124.00\", \"parts_total\": \"248.00\", \"part_used_id\": 58}', NULL, '2025-10-14 00:03:15', 'Part deleted with service report'),
(15, 'service_details', 31, '{\"labor\": \"100.00\", \"manager\": \"Select staff\", \"complaint\": null, \"detail_id\": 31, \"report_id\": 13, \"technician\": \"Select staff\", \"released_by\": \"Select staff\", \"receptionist\": \"Select staff\", \"total_amount\": \"1822.00\", \"date_repaired\": null, \"service_types\": \"[\\\"installation\\\", \\\"repair\\\", \\\"cleaning\\\", \\\"checkup\\\"]\", \"date_delivered\": null, \"service_charge\": \"1250.00\", \"pullout_delivery\": \"100.00\", \"parts_total_charge\": \"372.00\"}', NULL, '2025-10-14 00:03:15', 'Service detail deleted with service report'),
(16, 'transactions', 3, '{\"report_id\": 13, \"labor_total\": null, \"parts_total\": null, \"received_by\": null, \"payment_date\": null, \"total_amount\": \"3574.00\", \"payment_status\": \"Pending\", \"transaction_id\": 3}', NULL, '2025-10-14 00:03:15', 'Transaction deleted with service report'),
(17, 'service_reports', 13, '{\"dop\": \"2025-10-23\", \"dealer\": null, \"status\": \"Pending\", \"date_in\": \"2025-10-20\", \"remarks\": null, \"findings\": null, \"location\": \"[\\\"shop\\\"]\", \"report_id\": 13, \"customer_name\": \"oke Indin0\", \"appliance_name\": \"Samsung (Oven)\", \"date_pulled_out\": \"2025-10-28\"}', NULL, '2025-10-14 00:03:15', 'Service report deleted'),
(18, 'parts_used', 29, '{\"quantity\": 3, \"part_name\": \"okokoe\", \"report_id\": 6, \"unit_price\": \"50.00\", \"parts_total\": \"150.00\", \"part_used_id\": 29}', NULL, '2025-10-14 00:03:36', 'Part deleted with service report'),
(19, 'parts_used', 30, '{\"quantity\": 3, \"part_name\": \"blahnhhh\", \"report_id\": 6, \"unit_price\": \"124.00\", \"parts_total\": \"372.00\", \"part_used_id\": 30}', NULL, '2025-10-14 00:03:36', 'Part deleted with service report'),
(20, 'service_details', 18, '{\"labor\": null, \"manager\": \"ok (Technician)\", \"complaint\": null, \"detail_id\": 18, \"report_id\": 6, \"technician\": \"rennotoke (Technician)\", \"released_by\": \"ok (Technician)\", \"receptionist\": \"ok (Technician)\", \"total_amount\": \"1022.00\", \"date_repaired\": null, \"service_types\": \"[\\\"installation\\\"]\", \"date_delivered\": null, \"service_charge\": \"500.00\", \"pullout_delivery\": null, \"parts_total_charge\": \"522.00\"}', NULL, '2025-10-14 00:03:36', 'Service detail deleted with service report'),
(21, 'transactions', 4, '{\"report_id\": 6, \"labor_total\": null, \"parts_total\": null, \"received_by\": null, \"payment_date\": null, \"total_amount\": \"1022.00\", \"payment_status\": \"Pending\", \"transaction_id\": 4}', NULL, '2025-10-14 00:03:36', 'Transaction deleted with service report'),
(22, 'service_reports', 6, '{\"dop\": \"2025-08-06\", \"dealer\": null, \"status\": \"Completed\", \"date_in\": \"2025-08-06\", \"remarks\": null, \"findings\": \"unta mo gana?????\", \"location\": \"[\\\"shop\\\"]\", \"report_id\": 6, \"customer_name\": \"Jun Antoni Reus Indino\", \"appliance_name\": \"OKEEEEEEEEEE (Washing Machine)\", \"date_pulled_out\": null}', NULL, '2025-10-14 00:03:36', 'Service report deleted'),
(23, 'parts', 5, '{\"price\": \"12.00\", \"part_id\": 5, \"part_no\": \"32`\", \"description\": \"ewewr\", \"quantity_stock\": 1}', NULL, '2025-10-14 00:05:17', 'Part deleted'),
(24, 'parts', 4, '{\"price\": \"50.00\", \"part_id\": 4, \"part_no\": \"okokoe\", \"description\": \"nice ni sya \", \"quantity_stock\": 25}', NULL, '2025-10-14 00:08:46', 'Part deleted'),
(25, 'parts', 3, '{\"price\": \"124.00\", \"part_id\": 3, \"part_no\": \"blahnhhh\", \"description\": \"sagdfsgvxcvd\", \"quantity_stock\": 199}', NULL, '2025-10-14 00:09:02', 'Part deleted'),
(26, 'parts', 1, '{\"price\": \"1000.00\", \"part_id\": 1, \"part_no\": \"blah\", \"description\": \"very gamit kaayo sure oi\", \"quantity_stock\": 10}', NULL, '2025-10-14 00:09:24', 'Part deleted'),
(27, 'service_prices', 3, '{\"data\": {\"created_at\": \"2025-10-05 01:02:18\", \"service_id\": 3, \"service_name\": \"cleaning\", \"service_price\": \"200.00\"}, \"message\": \"Operation successful\", \"success\": true}', NULL, '2025-10-14 00:12:40', 'Service price deleted'),
(28, 'staffs', 30, '{\"role\": \"Technician\", \"email\": \"eraaefj@gmail.com\", \"status\": \"Active\", \"password\": \"$2y$10$apX/jrefaUrYgo1E4cIRgOCGiuegx24NNrPAGRZoB6lgxBHOqtClS\", \"staff_id\": 30, \"username\": \"era1213123413\", \"full_name\": \"era123\", \"last_login\": \"2025-10-10 19:27:15\", \"reset_token\": null, \"date_created\": \"2025-10-10 19:27:15\", \"reset_token_expiry\": null}', NULL, '2025-10-14 00:13:13', 'Staff deleted'),
(29, 'staffs', 29, '{\"role\": \"Manager\", \"email\": \"marianne@gmail.com\", \"status\": \"Active\", \"password\": \"$2y$10$YNOYoXyighI/PtrPet4Db.IisHOp1Fa.d9me6QwXQYn7yu6P7TSme\", \"staff_id\": 29, \"username\": \"marianne123\", \"full_name\": \"marianne\", \"last_login\": \"2025-10-10 19:26:31\", \"reset_token\": null, \"date_created\": \"2025-10-10 19:26:31\", \"reset_token_expiry\": null}', NULL, '2025-10-14 00:13:28', 'Staff deleted'),
(31, 'parts', 6, '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 250\", \"description\": \"Samsung LCD\", \"quantity_stock\": 5}', NULL, '2025-10-14 06:12:01', 'Part deleted');

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `table_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `record_id` int NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `username`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'System', 'UPDATE', 'customers', 20, '{\"address\": \"tori\", \"phone_no\": \"09690540109\", \"last_name\": \"dumangcas\", \"first_name\": \"erza\", \"customer_id\": 20}', '{\"address\": \"tori\", \"phone_no\": \"09690540109\", \"last_name\": \"dumangca\", \"first_name\": \"erza\", \"customer_id\": \"20\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-13 23:37:02'),
(2, NULL, 'System', 'DELETE', 'customers', 20, '{\"address\": \"tori\", \"phone_no\": \"09690540109\", \"last_name\": \"dumangca\", \"first_name\": \"erza\", \"customer_id\": 20}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-13 23:57:30'),
(3, NULL, 'System', 'DELETE', 'customers', 20, NULL, NULL, '::1', 'curl/8.14.1', '2025-10-13 23:58:07'),
(4, NULL, 'System', 'DELETE', 'service_reports', 13, '{\"dop\": \"2025-10-23\", \"dealer\": null, \"status\": \"Pending\", \"date_in\": \"2025-10-20\", \"remarks\": null, \"findings\": null, \"location\": \"[\\\"shop\\\"]\", \"report_id\": 13, \"customer_name\": \"oke Indin0\", \"appliance_name\": \"Samsung (Oven)\", \"date_pulled_out\": \"2025-10-28\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 00:01:54'),
(5, NULL, 'System', 'DELETE', 'service_reports', 7, '{\"dop\": \"2025-08-06\", \"dealer\": null, \"status\": \"Pending\", \"date_in\": \"2025-08-06\", \"remarks\": null, \"findings\": null, \"location\": \"[\\\"shop\\\"]\", \"report_id\": 7, \"customer_name\": \"OKOKOKOK Indino\", \"appliance_name\": \"OKI?? (Air Conditioner)\", \"date_pulled_out\": null}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:02:16'),
(6, NULL, 'System', 'DELETE', 'service_reports', 6, '{\"dop\": \"2025-08-06\", \"dealer\": null, \"status\": \"Completed\", \"date_in\": \"2025-08-06\", \"remarks\": null, \"findings\": \"unta mo gana?????\", \"location\": \"[\\\"shop\\\"]\", \"report_id\": 6, \"customer_name\": \"Jun Antoni Reus Indino\", \"appliance_name\": \"OKEEEEEEEEEE (Washing Machine)\", \"date_pulled_out\": null}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:02:30'),
(7, NULL, 'System', 'DELETE', 'service_reports', 13, '{\"dop\": \"2025-10-23\", \"dealer\": null, \"status\": \"Pending\", \"date_in\": \"2025-10-20\", \"remarks\": null, \"findings\": null, \"location\": \"[\\\"shop\\\"]\", \"report_id\": 13, \"customer_name\": \"oke Indin0\", \"appliance_name\": \"Samsung (Oven)\", \"date_pulled_out\": \"2025-10-28\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 00:03:15'),
(8, NULL, 'System', 'DELETE', 'service_reports', 6, '{\"dop\": \"2025-08-06\", \"dealer\": null, \"status\": \"Completed\", \"date_in\": \"2025-08-06\", \"remarks\": null, \"findings\": \"unta mo gana?????\", \"location\": \"[\\\"shop\\\"]\", \"report_id\": 6, \"customer_name\": \"Jun Antoni Reus Indino\", \"appliance_name\": \"OKEEEEEEEEEE (Washing Machine)\", \"date_pulled_out\": null}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:03:36'),
(9, NULL, 'System', 'DELETE', 'parts', 5, '{\"price\": \"12.00\", \"part_id\": 5, \"part_no\": \"32`\", \"description\": \"ewewr\", \"quantity_stock\": 1}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:05:17'),
(10, NULL, 'System', 'DELETE', 'parts', 4, '{\"price\": \"50.00\", \"part_id\": 4, \"part_no\": \"okokoe\", \"description\": \"nice ni sya \", \"quantity_stock\": 25}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:08:46'),
(11, NULL, 'System', 'DELETE', 'parts', 3, '{\"price\": \"124.00\", \"part_id\": 3, \"part_no\": \"blahnhhh\", \"description\": \"sagdfsgvxcvd\", \"quantity_stock\": 199}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:09:02'),
(12, NULL, 'System', 'DELETE', 'parts', 1, '{\"price\": \"1000.00\", \"part_id\": 1, \"part_no\": \"blah\", \"description\": \"very gamit kaayo sure oi\", \"quantity_stock\": 10}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 00:09:24'),
(13, NULL, 'System', 'DELETE', 'service_prices', 3, '{\"data\": {\"created_at\": \"2025-10-05 01:02:18\", \"service_id\": 3, \"service_name\": \"cleaning\", \"service_price\": \"200.00\"}, \"message\": \"Operation successful\", \"success\": true}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:12:40'),
(14, NULL, 'System', 'DELETE', 'staffs', 30, '{\"role\": \"Technician\", \"email\": \"eraaefj@gmail.com\", \"status\": \"Active\", \"password\": \"$2y$10$apX/jrefaUrYgo1E4cIRgOCGiuegx24NNrPAGRZoB6lgxBHOqtClS\", \"staff_id\": 30, \"username\": \"era1213123413\", \"full_name\": \"era123\", \"last_login\": \"2025-10-10 19:27:15\", \"reset_token\": null, \"date_created\": \"2025-10-10 19:27:15\", \"reset_token_expiry\": null}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:13:13'),
(15, NULL, 'System', 'DELETE', 'staffs', 29, '{\"role\": \"Manager\", \"email\": \"marianne@gmail.com\", \"status\": \"Active\", \"password\": \"$2y$10$YNOYoXyighI/PtrPet4Db.IisHOp1Fa.d9me6QwXQYn7yu6P7TSme\", \"staff_id\": 29, \"username\": \"marianne123\", \"full_name\": \"marianne\", \"last_login\": \"2025-10-10 19:26:31\", \"reset_token\": null, \"date_created\": \"2025-10-10 19:26:31\", \"reset_token_expiry\": null}', NULL, '::1', 'curl/8.14.1', '2025-10-14 00:13:28'),
(16, NULL, 'System', 'DELETE', 'staffs', 28, '{\"role\": \"Technician\", \"email\": \"ear@gma.viom\", \"status\": \"Active\", \"password\": \"$2y$10$8E2.cunRHEGIldmMgF1w0OzNIZsyh3ChQQjSK6yQfOc1pSSQxEK7u\", \"staff_id\": 28, \"username\": \"aedaeefae\", \"full_name\": \"era\", \"last_login\": \"2025-10-10 10:23:25\", \"reset_token\": null, \"date_created\": \"2025-10-10 10:23:25\", \"reset_token_expiry\": null}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 00:14:04'),
(17, NULL, 'System', 'CREATE', 'parts', 6, NULL, '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD \", \"description\": \"Samsung LCD\", \"quantity_stock\": 12}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 04:33:13'),
(18, NULL, 'System', 'UPDATE', 'parts', 6, '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD \", \"description\": \"Samsung LCD\", \"quantity_stock\": 12}', '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 2509\", \"description\": \"Samsung LCD\", \"quantity_stock\": 12}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 04:33:29'),
(19, NULL, 'System', 'UPDATE', 'parts', 6, '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 2509\", \"description\": \"Samsung LCD\", \"quantity_stock\": 12}', '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 2509\", \"description\": \"Samsung LCD\", \"quantity_stock\": 5}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 05:22:44'),
(20, NULL, 'System', 'UPDATE', 'parts', 6, '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 2509\", \"description\": \"Samsung LCD\", \"quantity_stock\": 5}', '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 250\", \"description\": \"Samsung LCD\", \"quantity_stock\": 5}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 06:11:47'),
(21, NULL, 'System', 'DELETE', 'parts', 6, '{\"price\": \"12.00\", \"part_id\": 6, \"part_no\": \"LCD 250\", \"description\": \"Samsung LCD\", \"quantity_stock\": 5}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 06:12:01'),
(22, NULL, 'System', 'CREATE', 'parts', 7, NULL, '{\"price\": \"50.00\", \"part_id\": 7, \"part_no\": \"dand\", \"description\": \"edan1\", \"quantity_stock\": 2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-10-14 06:17:55');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int NOT NULL,
  `first_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `phone_no` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `address`, `phone_no`) VALUES
(6, 'Jun Antoni Reus', 'Indino', 'Maya', '09690540108'),
(7, 'ren', 'oke', 'ambot', '09690540108'),
(8, 'oke', 'oke', 'oke', '1234564587869'),
(10, 'OKOKOKOK', 'Indino', 'sdsgdsf', '1234564587869'),
(11, 'oke', 'Indin0', 'efSFW', '09690540108'),
(13, 'Ren ren', 'Indino', 'Maya mayA', '09690540108'),
(14, 'lj', 'indino', 'minta\'l', '1234564587869'),
(15, 'Louise Juliet', 'henson', 'mintal hospital', '09690540108'),
(17, 'Earl', 'Pangit', 'mars', '1234567899'),
(18, 'new ', 'customer ', 'spm', '09691134567'),
(19, 'era', 'dumancgas', 'toril', '09232241');

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `part_id` int NOT NULL,
  `part_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity_stock` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`part_id`, `part_no`, `description`, `price`, `quantity_stock`) VALUES
(7, 'dand', 'edan1', '50.00', 2);

-- --------------------------------------------------------

--
-- Table structure for table `parts_used`
--

CREATE TABLE `parts_used` (
  `part_used_id` int NOT NULL,
  `report_id` int NOT NULL,
  `part_name` varchar(50) NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `parts_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parts_used`
--

INSERT INTO `parts_used` (`part_used_id`, `report_id`, `part_name`, `quantity`, `unit_price`, `parts_total`) VALUES
(17, 9, 'blah', 1, '1000.00', '1000.00'),
(18, 9, 'blahnhhh', 1, '124.00', '124.00'),
(19, 9, 'okokoe', 1, '50.00', '50.00'),
(46, 11, 'blahnhhh', 1, '124.00', '124.00'),
(50, 10, 'blahnhhh', 2, '124.00', '248.00'),
(51, 10, 'blahnhhh', 3, '124.00', '372.00'),
(52, 10, 'okokoe', 3, '50.00', '150.00'),
(53, 12, 'blah', 1, '1000.00', '1000.00'),
(54, 12, 'okokoe', 2, '50.00', '100.00'),
(59, 15, '32`', 1, '12.00', '12.00'),
(60, 16, '32`', 10, '12.00', '120.00');

-- --------------------------------------------------------

--
-- Table structure for table `service_details`
--

CREATE TABLE `service_details` (
  `detail_id` int NOT NULL,
  `report_id` int NOT NULL,
  `service_types` json NOT NULL,
  `service_charge` decimal(10,2) DEFAULT '0.00',
  `date_repaired` date DEFAULT NULL,
  `date_delivered` date DEFAULT NULL,
  `complaint` text,
  `labor` decimal(10,2) DEFAULT '0.00',
  `pullout_delivery` decimal(10,2) DEFAULT '0.00',
  `parts_total_charge` decimal(10,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `receptionist` varchar(50) DEFAULT NULL,
  `manager` varchar(50) DEFAULT NULL,
  `technician` varchar(50) DEFAULT NULL,
  `released_by` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `service_details`
--

INSERT INTO `service_details` (`detail_id`, `report_id`, `service_types`, `service_charge`, `date_repaired`, `date_delivered`, `complaint`, `labor`, `pullout_delivery`, `parts_total_charge`, `total_amount`, `receptionist`, `manager`, `technician`, `released_by`) VALUES
(14, 9, '[\"installation\", \"repair\", \"cleaning\"]', '1000.00', '2025-08-19', '2025-08-20', NULL, '3.00', '3.00', '1174.00', '2180.00', 'adminactivee (Cashier)', 'admin123 (Manager)', 'oklizz (Technician)', 'adminactivee (Cashier)'),
(25, 11, '[\"installation\"]', '500.00', NULL, NULL, NULL, '1.00', '1.00', '124.00', '626.00', 'staff (Cashier)', 'ren (Manager)', 'oklizz (Technician)', 'staff (Cashier)'),
(27, 10, '[\"installation\", \"repair\"]', '800.00', '2025-08-22', '2025-08-25', 'okeoke', '7.00', '4.00', '770.00', '1581.00', 'renadmin (Cashier)', 'admin123 (Manager)', 'oklizz (Technician)', 'renadmin (Cashier)'),
(28, 12, '[\"installation\", \"repair\", \"cleaning\", \"checkup\"]', '1250.00', NULL, NULL, NULL, '100.00', '200.00', '1100.00', '2650.00', 'Select staff', 'Select staff', 'Select staff', 'Select staff'),
(32, 15, '[\"installation\"]', '500.00', NULL, NULL, NULL, NULL, NULL, '12.00', '512.00', 'Select staff', 'Select staff', 'Select staff', 'Select staff'),
(33, 16, '[\"repair\", \"cleaning\"]', '500.00', NULL, NULL, NULL, NULL, NULL, '120.00', '620.00', 'Select staff', 'Select staff', 'Select staff', 'Select staff');

-- --------------------------------------------------------

--
-- Table structure for table `service_prices`
--

CREATE TABLE `service_prices` (
  `service_id` int NOT NULL,
  `service_name` varchar(50) NOT NULL,
  `service_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `service_prices`
--

INSERT INTO `service_prices` (`service_id`, `service_name`, `service_price`, `created_at`) VALUES
(1, 'installation', '500.00', '2025-10-04 17:02:18'),
(2, 'repair', '300.00', '2025-10-04 17:02:18');

-- --------------------------------------------------------

--
-- Table structure for table `service_reports`
--

CREATE TABLE `service_reports` (
  `report_id` int NOT NULL,
  `customer_name` varchar(50) NOT NULL,
  `appliance_name` varchar(50) NOT NULL,
  `date_in` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `dealer` varchar(50) DEFAULT NULL,
  `dop` date NOT NULL,
  `date_pulled_out` date DEFAULT NULL,
  `findings` text,
  `remarks` text,
  `location` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `service_reports`
--

INSERT INTO `service_reports` (`report_id`, `customer_name`, `appliance_name`, `date_in`, `status`, `dealer`, `dop`, `date_pulled_out`, `findings`, `remarks`, `location`) VALUES
(7, 'OKOKOKOK Indino', 'OKI?? (Air Conditioner)', '2025-08-06', 'Pending', NULL, '2025-08-06', NULL, NULL, NULL, '[\"shop\"]'),
(9, 'Jun Antoni Reus Indino', 'lenovo (Other)', '2025-08-15', 'Completed', 'ELJAY', '2025-08-15', '2025-08-22', 'unta mo gana', 'oke', '[\"shop\"]'),
(10, 'Jun Antoni Reus Indino', 'acer (Other)', '2025-08-18', 'Completed', 'ELJAY', '2025-10-04', '2025-08-25', 'okay na???', 'oke', '[\"shop\"]'),
(11, 'oke oke', 'oke na ba? (Television)', '2025-10-06', 'Pending', 'ELJAYy', '2025-10-06', '2025-10-09', NULL, NULL, '[\"shop\"]'),
(12, 'Jun Antoni Reus Indino', 'acer (Other)', '2025-10-10', 'Pending', NULL, '2025-10-10', '2025-10-22', NULL, NULL, '[\"shop\"]'),
(15, 'era dumancgas', 'dsnda (Washing Machine)', '2025-10-10', 'Pending', NULL, '2025-10-10', '2025-10-10', NULL, NULL, '[\"shop\"]'),
(16, 'era dumancgas', 'dsnda (Washing Machine)', '2025-10-13', 'Completed', NULL, '2025-10-13', '2025-10-13', NULL, NULL, '[\"shop\", \"field\"]');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `staff_id` int NOT NULL,
  `full_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reset_token_expiry` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`staff_id`, `full_name`, `username`, `email`, `password`, `role`, `status`, `date_created`, `last_login`, `reset_token`, `reset_token_expiry`) VALUES
(14, 'adminadmin', 'admin123', 'admin@email.com', '$2y$10$zAz2tZh5z94WpJbAAseVK.F65Pp4x6TE0M1O8HZkwhn8w9.vCVLTq', 'Manager', 'Active', '2025-07-03 00:00:00', '2025-10-14 14:11:07', NULL, NULL),
(16, 'blah okee', 'rennotoke', 'oke@email.com', '$2y$10$HrdFqD1NxZEX5YSQM8aVJOZskmbOiaLkh.Vsmq3bZm.x.Q6QDbMx6', 'Technician', 'Active', '2025-07-03 04:11:52', '2025-07-03 04:11:52', NULL, NULL),
(17, 'Admin Active', 'adminactivee', 'admin@email.com', '$2y$10$nANVu5BnGPM0v4eTHgE3rucUDe8uKLdhskZswutDdjSouwKf/IL1K', 'Cashier', 'Inactive', '2025-07-04 00:42:27', '2025-07-04 00:42:37', NULL, NULL),
(18, 'admin', 'renadmin', 'admin@email.com', '$2y$10$akx4372XiPsoB320taPKCeRUoCEnCW0EI4UzqHs2e8ui2M20vJNWS', 'Cashier', 'Active', '2025-07-04 12:20:52', '2025-07-04 12:20:52', NULL, NULL),
(19, 'okokoeoeoke', 'rennotokee', 'admin@email.com', '$2y$10$dEEu92vvdh6VzkqXxKv6Y.zqExJuUU2ZqHJ7dDTs5VERd27CNVPPO', 'Technician', 'Active', '2025-07-04 12:22:47', '2025-07-04 12:22:47', NULL, NULL),
(20, 'ok', 'oklizz', 'oke@email.com', '$2y$10$adAYFk9mDN/Df5TyPiHjpObVxuWZkFQnBm2biS46YPlwYa9Tk1YnC', 'Technician', 'Active', '2025-07-04 12:25:07', '2025-07-04 12:25:07', NULL, NULL),
(21, 'lj', 'ljjjj', 'oke@email.com', '$2y$10$9mUAtcb2Fgnyztl2dmSzaOHJeu9W7layJZYDMBu6HhWaYAqVp4lNO', 'Cashier', 'Active', '2025-07-04 12:36:09', '2025-07-04 12:36:09', NULL, NULL),
(22, 'blah blah oke', 'okegana', 'oke@email.com', '$2y$10$Y9x2Vlxwypr8112zUVLzVu9Cy7LyA5X1a3954IsXx9iY5UfXDiiii', 'Technician', 'Inactive', '2025-07-04 22:26:31', '2025-07-04 22:26:31', NULL, NULL),
(23, 'era dumangcas', 'era123', 'eradumangcas7@gmail.com', '$2y$10$cp8ih5L.eI.psQieboJCh.HMuwTz3t9J6KU0LOBLq.dlzNH8efSOu', 'Manager', 'Active', '2025-10-02 23:35:41', '2025-10-03 00:03:10', NULL, NULL),
(24, 'Ren Admin', 'ren', 'renindino02@gmail.com', '$2y$10$3Uw1mlyF/KieGw/Nxka1Cezdcif5l0VeAcw2Hr/rUXItf7wwEhqau', 'Manager', 'Active', '2025-10-03 00:57:16', '2025-10-03 17:04:04', NULL, NULL),
(25, 'Staff User', 'staff', 'Staff@example.com', '$2y$10$/8phNgC6N2VhMqfIlpdf7.z5MWOd4VdEjpS29WUsbrAOEFDF.qdSW', 'Cashier', 'Active', '2025-10-03 17:07:10', '2025-10-05 18:46:36', NULL, NULL),
(26, 'era g', 'era12345', 'eradumancgas7@gmail.com', '$2y$10$JGc6l5Lcxr2lKV5POCfPvOPykaGaqnGy1K4OcogkG2VK.3LuEfNvS', 'Cashier', 'Active', '2025-10-10 09:38:57', '2025-10-14 13:41:56', NULL, NULL),
(27, 'era', 'asdas', 'req3r@sdas.com', '$2y$10$3Ybc3sMJWRJ5SU2FJem8duAHM6/byQAlM9UhNLAWyl8IixJeEjdc2', 'Technician', 'Active', '2025-10-10 10:22:59', '2025-10-10 10:22:59', NULL, NULL),
(28, 'era', 'aedaeefae', 'ear@gma.viom', '$2y$10$8E2.cunRHEGIldmMgF1w0OzNIZsyh3ChQQjSK6yQfOc1pSSQxEK7u', 'Technician', 'Active', '2025-10-10 10:23:25', '2025-10-10 10:23:25', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int NOT NULL,
  `report_id` int DEFAULT NULL,
  `parts_total` decimal(10,2) DEFAULT NULL,
  `labor_total` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `received_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `report_id`, `parts_total`, `labor_total`, `total_amount`, `payment_status`, `payment_date`, `received_by`) VALUES
(1, 10, NULL, NULL, '1581.00', 'Pending', NULL, '14'),
(2, 9, NULL, NULL, '2180.00', 'Pending', NULL, NULL),
(5, 11, NULL, NULL, '626.00', 'Pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `session_id` int NOT NULL,
  `staff_id` int NOT NULL,
  `session_token` varchar(64) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`session_id`, `staff_id`, `session_token`, `created_at`, `expires_at`, `is_active`, `ip_address`, `user_agent`) VALUES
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
(93, 23, 'bb6370674c34bb63b327c1d5f6b6828459a83299c980f22ae91d98c2738cd94d', '2025-10-02 16:03:10', '2025-10-03 00:03:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(94, 14, '9eb4ed85583c5512e09cf30258593fdebb6b750ce606a4435b1fca1dc31e4961', '2025-10-02 16:42:42', '2025-10-03 00:42:42', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(95, 14, '19e5a7bf7938be096acf916cd04c83ea6a8052908dbae22e8e41d9332480d25e', '2025-10-02 16:55:15', '2025-10-03 00:55:18', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(96, 14, '6549565a4e8bf366a3f6abe66e4512a7b65972b548df6ebfcbcabc60206cf8a4', '2025-10-02 17:26:49', '2025-10-03 01:26:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(97, 24, '9344b14fa9ffbbb9108a00db01577b9ab026b158e4e2d2d367f7a01096f7b27c', '2025-10-02 17:30:44', '2025-10-03 01:30:44', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(98, 14, '9762769fe494ccaecf918c93082b1c4626a7706e34c3131206dd65a2f7130c40', '2025-10-03 03:47:26', '2025-10-03 15:51:24', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(99, 14, '216f05cc23f4bffd69cac56cad269600dcdc2ab0057a9e392e2478646f56bb06', '2025-10-03 08:55:17', '2025-10-03 16:55:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(100, 24, 'e674763c0d03162dad35c0d77f6bf8844bedea29fa173dc2e2b25c0d2dd952f0', '2025-10-03 08:55:31', '2025-10-03 16:55:31', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(101, 14, '7c672702d1346f080614d448c0ae89c67ef230e7ab57faad9a75306997e4ea3c', '2025-10-03 09:00:05', '2025-10-03 17:00:05', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(102, 24, 'a59c192dafd41c660abcd6a71aebfefe00b313a6dd791f7fe172db2edccafe12', '2025-10-03 09:00:23', '2025-10-03 17:00:23', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(103, 24, '0e52acad7c6549d5218f80505ff4bbefbcf11cfb57b384b612a4a44c6923185e', '2025-10-03 09:04:04', '2025-10-03 17:04:59', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(104, 14, '57cfe70e4bf9a3f76711f9304d4884670cdf9271178e8d5599d390b736f91777', '2025-10-03 09:06:25', '2025-10-03 17:06:28', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(105, 25, '0178555bf8c3eaa69150acd77b50aeb3853942d70420d337d79a5087801f5a85', '2025-10-03 09:07:25', '2025-10-03 17:07:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(106, 14, '91e045d938173f1f9f01d60b6e3b606662547aa831f26891a4ef6ca39ca1224b', '2025-10-03 09:07:49', '2025-10-03 17:07:50', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(107, 25, '153d1839a64a4c3ceb52ee850577a12b0b774f81c8c760d1cf030e2fd3ce6901', '2025-10-03 09:10:09', '2025-10-03 17:10:09', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(108, 14, '9de00750aa75077ff82360104537dd3ebdc9be5f8aacbb3ff4bfae0e66cbe7d0', '2025-10-03 09:11:14', '2025-10-03 17:34:32', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(109, 14, '23c7d95806a47908370ab3b655fe02b03af9b6f08a09aaafb440634d0418ce1e', '2025-10-03 09:34:43', '2025-10-03 18:26:55', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(110, 25, '2b47db86f97973e11dd464e3f7e2227e8c605fd7e108e3453f00f4f339455ecb', '2025-10-03 10:28:45', '2025-10-03 18:28:45', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(111, 14, 'f03ba163acb524549747033ecd325773846096f643543ff64dd1efd58019581b', '2025-10-03 10:29:02', '2025-10-03 18:29:02', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(112, 25, '251ddc0cf0b9b7595415ae5587529fdb62e1f10dc9841eabb85c2d1419a75bdd', '2025-10-03 10:29:21', '2025-10-03 18:30:18', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(113, 14, 'f9bc46913143337dcd6a45183e5725a29296c21d4f710797e23ca586f9ac3604', '2025-10-03 10:30:49', '2025-10-03 18:39:01', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(114, 25, 'b412a6cdd821a79e926346312e3d3d60d01559c4963b0d759b6656b3061398fd', '2025-10-03 10:51:07', '2025-10-03 19:01:21', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(115, 14, '0c0aa4a028ac921c58edaac7cc6e9d1210aeac752a40cb476198aa064ffc3c1d', '2025-10-03 11:01:42', '2025-10-03 19:09:20', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(116, 25, '49b72a8e89ee9ade65ec26409e7cd9d0383aa43c68b238981626f831bf6de638', '2025-10-03 11:15:04', '2025-10-03 19:16:25', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(117, 14, 'fe7b63a1b53c29c87412dea210fc8d4c0fd77fefd7d0d2b1dca8c9ea08ce4713', '2025-10-03 11:16:59', '2025-10-03 19:21:58', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(118, 25, '4d02a7207aabdf6780a8096a489fbf472019674c3bc4ea1bc569b994a0c16c1a', '2025-10-03 11:22:11', '2025-10-03 19:22:36', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(119, 14, 'd352f743e2ac7de2050f3eea9b1f2a62c6ea58174bc6f6a5ae0b7870f731816f', '2025-10-03 11:24:32', '2025-10-03 19:24:32', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(120, 14, '502a56117ed29849a67c03742dcc3d4fef60c98ce8c5994425ad7d5adc346121', '2025-10-04 13:52:45', '2025-10-05 09:03:26', 0, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36'),
(121, 14, '3fed2901ed584ed3be92b0304cd6a71821eac319cea6619d19ca3a6bb2f74b79', '2025-10-05 09:03:26', '2025-10-06 03:22:01', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(122, 25, '747ceb991ae573c88e079a4ab6300c036db0970dbbfd0b9ea24fd03a0e713268', '2025-10-05 10:46:36', '2025-10-05 10:46:38', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(123, 14, '798c4fe3223cacfd904e599aa2a5be17f39788424bbb60285d78925fc6320713', '2025-10-05 10:46:54', '2025-10-06 03:22:01', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(124, 14, '31e7d7351cb4f4440d60aa7eda3c5d5295808da977db48fe2a243eb5df9967cc', '2025-10-06 03:22:01', '2025-10-06 20:24:55', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(125, 14, '6b20a27a3c1115354ec5d1b61b60d882d8b40c667ca487e019dc3f8f009b3714', '2025-10-06 11:20:50', '2025-10-07 07:23:23', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(126, 14, '9fada335b201079fb80ae4076b8b32a519c12ca40c1d118714e2185f65489c01', '2025-10-06 20:24:55', '2025-10-07 07:23:23', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(127, 14, 'bcab34831b3be95cf15783b1f3229d47b5fe1743e0c1ef1e60989091d810f64a', '2025-10-07 07:23:23', '2025-10-09 20:57:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(128, 14, '23e9b8bbfef74ade7a4c18fd4fb3327ea5709df2d671a9957cd4ebd82f7561d0', '2025-10-07 07:24:02', '2025-10-09 20:57:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(129, 14, 'd43de3f0ce319fd60ddc49e74b4c96bc72f048c955b7608485503aad5571a8e3', '2025-10-07 07:26:47', '2025-10-09 20:57:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(130, 14, 'a405a596af0f3812658d054d7163b0e2d8a52f072576812ac5367661d43690c9', '2025-10-07 07:28:25', '2025-10-09 20:57:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(131, 14, '0346d2d66f402ed2cb380256f1eba7b9230301bfc596af0fb6986dbc4eac93a0', '2025-10-07 07:35:15', '2025-10-09 20:57:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(132, 14, '1aa0f30001c3ef4dd7a906cb42cbfe93ab4d71d556e6048b4ba411897d32b1eb', '2025-10-07 10:00:10', '2025-10-09 20:57:53', 0, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:143.0) Gecko/20100101 Firefox/143.0'),
(133, 14, '4ca595107cb26a94fe184fc1dd66e14734b4b6ca6bdd1333f00b84439e8991c2', '2025-10-07 10:01:15', '2025-10-09 20:57:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(134, 14, 'cee390e8bff50e4ff21b467f469b4d4ea35da3bedbd89e65b8642d2b42a35874', '2025-10-09 20:57:54', '2025-10-10 01:37:58', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(135, 14, 'cc8e2fa9a229a65cfd1eec08655622d9253bf6c69c221ba67e00ef9be3399308', '2025-10-10 01:38:15', '2025-10-10 01:39:01', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(136, 26, '3247dc8259f0d9f86a7b41ff1354c5220915cf196e092961e7f38080e859b8ca', '2025-10-10 01:39:09', '2025-10-10 01:39:18', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(137, 26, 'cff8aa8722b7dc567e71ae1e0ebe943709937adefe56dcd014c1f97e04d0bdf2', '2025-10-10 01:39:31', '2025-10-10 01:39:34', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(138, 26, '7702bd2f44b496049d57e0d86be3d7ac162913aa328f64d185f2eafff504a7e1', '2025-10-10 01:39:45', '2025-10-10 01:39:47', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(139, 14, 'b0afc5066fed69c530e61625b2eda913c6556e43a2cf2578018fd1cbe7d8dd97', '2025-10-10 01:39:52', '2025-10-10 10:52:57', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(140, 14, 'a51ddfeb6a0a6717a819418386ebaa32b104d234d63b404fae9ce3a59360ea36', '2025-10-10 09:49:57', '2025-10-12 10:10:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(141, 14, '491891e20f06b1a8e41c935200d84d720e887465f2ec91a0231ef1d1e28e50c7', '2025-10-10 09:54:37', '2025-10-10 09:55:33', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(142, 26, 'c06692d2e796c424a49964dc7e2b0677906b01bb4d667ae9211d3b3a268f674a', '2025-10-10 09:55:41', '2025-10-10 09:55:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(143, 14, '6a5ca418934692ce86da58262f5c58feb08231c6eeeb90dcbb407277b39dc3da', '2025-10-10 10:03:28', '2025-10-10 10:52:48', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(144, 26, 'b16d4e86155e9501f93108d2d0bfe7b21226694f2dbec1bdf1ac94dba09fc3f8', '2025-10-10 10:52:57', '2025-10-10 10:53:05', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(145, 14, '897e82ac076fd646493bd4b89371ff1a0871e615405675d4e78372c0e6a25b80', '2025-10-10 10:53:23', '2025-10-10 12:07:24', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(146, 26, '2e4292b099bc5b96d1b938661cc444619c34c9532d69f5ba4c7010bac4c1356c', '2025-10-10 12:07:31', '2025-10-10 12:07:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(147, 14, 'adf00116ca6f9fcfa964c45cedc173fe0587d9bde9cb156d673ab5fa55540d54', '2025-10-10 12:07:48', '2025-10-10 12:08:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(148, 14, '0ddd76a129f947b87e2877108a2a1e4ec0ab52bf5933a50e2ad24f86c43fdcd2', '2025-10-10 12:09:21', '2025-10-10 12:11:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(149, 14, 'e7e66042205f5df7d071efe3294507cf1d12390dc23f65928b4101b588287531', '2025-10-10 12:11:47', '2025-10-12 10:10:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(150, 26, '710a96c2cede5c2dd7874916cb0656d8b43a335ba2396c28ac511d22a545f0c3', '2025-10-12 10:10:50', '2025-10-12 10:13:20', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(151, 14, '23f93bce72959f0ca8a13c4a9809aedff0899d8301e0eb7254322177bc0b30f7', '2025-10-12 10:13:28', '2025-10-12 10:15:42', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(152, 14, 'dc9bd9ffe496f71d021fe8b1fcd4b06f0c1fa8267702cc010a86cc3d9e237f38', '2025-10-12 10:15:53', '2025-10-12 10:16:32', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(153, 14, '2ac0913c714898b3b4bfe5cecac028bff8baedfac2c4b0c64b9605a74ca08c0b', '2025-10-12 10:16:39', '2025-10-12 10:22:12', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(154, 26, '895bccf1747a362c59cb943c42b932a257cb3aca96738eabfaf7f26334bcf251', '2025-10-12 10:22:36', '2025-10-12 10:22:57', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(155, 14, '6b5daa2f37a55bc5090651f629b16cc9d31773982bef86c91a11e02cca383f02', '2025-10-12 10:23:05', '2025-10-12 10:28:09', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(156, 14, '3b06fd9387c58d8ccca2b7cc2c5fb18989740cc7ba898fc11f28801254870652', '2025-10-13 00:08:01', '2025-10-13 00:09:35', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(157, 14, 'cc7b8084350839229636e7eeadfc51f75d71ead7532345728b869c9b408967c7', '2025-10-13 00:09:41', '2025-10-13 00:10:22', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(158, 26, '510d837202cf5e9497d6ee82f64c3c55833e3afd75612acf0f2ff5dfaa3dcea2', '2025-10-13 00:10:29', '2025-10-13 00:10:38', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(159, 14, '27dbf819bd616f520d819e479dcb702eb7810f698ba1f32bf4477dcf93209987', '2025-10-13 00:10:50', '2025-10-13 00:12:14', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(160, 26, 'b80285f7216414dd808b26de30865d25728801de643554a1f3d5fab016b91a00', '2025-10-13 00:12:20', '2025-10-13 00:13:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(161, 14, '814144d37e15bee5ba72a2e08c0e65e2eb3a4b38f6ded897553259e917defe35', '2025-10-13 00:18:54', '2025-10-13 00:20:09', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(162, 14, '3e5a597160d7459e6701e87c238b36ec5f86617a0b26401096123a2450b87978', '2025-10-13 00:25:43', '2025-10-13 00:39:33', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(163, 14, 'c706d58a762f18b5b2fb8e5bfc215be950a1e8abf3744e3a315ce4e658887ec5', '2025-10-13 00:39:38', '2025-10-13 00:39:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(164, 14, 'f365a37967bd456810b17868ff29cafe1aedabcd290a948cc0751a9c4cc4e70e', '2025-10-13 00:39:55', '2025-10-13 05:33:26', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(165, 26, '04d593155d68fc2bee2d4051f9c9dfa5890db68cc79de15f499943e8364ed783', '2025-10-13 05:33:35', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(166, 26, '59ac6e47a8a948032e0223269518d8c6281de4b43793f5e3972321df90803b10', '2025-10-13 05:37:25', '2025-10-13 05:47:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(167, 14, '9aa54460b1f9dc74cae095b27307e444ae1d7863e8be4080c7501cc5683208d7', '2025-10-13 05:47:15', '2025-10-13 05:47:20', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(168, 14, '33f73aa5c95460ffa9d82732f824e4ae5612520ed45f348affc62e00dd6f36a9', '2025-10-13 05:47:29', '2025-10-13 05:47:32', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(169, 26, 'bfb070591e0eda67f56e8ac100a3117f41a35e59bd77c1cc6662d8357f86cb9d', '2025-10-13 05:47:45', '2025-10-13 05:51:20', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(170, 14, '9cdec3e37ee8603e4e5f3d918cd9d72ef75177a950d119925f8f9aa6264b9402', '2025-10-13 05:53:26', '2025-10-13 05:53:41', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(171, 14, 'da1d5d511c640233094da671f926f3ea26f5a45c0214a2f3da1a3cf7bdaac5fb', '2025-10-13 05:55:49', '2025-10-13 05:57:16', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(172, 14, 'c187a356c78102cf24add2bee94449693c87dad1f338afbcee533fd3cb056904', '2025-10-13 05:57:57', '2025-10-13 05:58:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(173, 14, '224926c0a1accaa50d9429c09a3d1cbac464729c65c9dcd60391ff3c0874f6e6', '2025-10-13 05:58:38', '2025-10-13 06:03:42', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(174, 26, '826e9e2494e4399e93f1e8d209f643d070be882f3f41a8fa49c795ca40c5aaf8', '2025-10-13 06:03:59', '2025-10-13 06:08:49', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(175, 14, '91f060e2b966359307c9784c71daa24f112c742c2c51fa5513e52a13be2b0619', '2025-10-13 06:08:54', '2025-10-13 06:09:54', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(176, 14, 'f9ccc146a0e807e93b3173c7d02f72808dc6c3f5ffd75726fa276b8c115e6b04', '2025-10-13 06:10:00', '2025-10-13 06:10:47', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(177, 26, '9bd4685d8b3e707c5cfc81b932e8da4cb6d9946f0d7fc797ba249c4a05612883', '2025-10-13 06:13:34', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(178, 14, 'bc8afa18641b3fe112bbad1aeb320d5ffaffdaa7aa1c1bd7e5c9ef531cb08faf', '2025-10-13 06:16:25', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(179, 14, 'e22d2c317d5399107f420c35b1697aae33b8d606a89f89f658f0fd08914544d7', '2025-10-13 06:33:38', '2025-10-13 06:34:02', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(180, 26, 'acdf3e0c16e24d589b44c3e6ba6ab73f38699dacc44d2aff4e48983781addbc5', '2025-10-13 06:34:11', '2025-10-13 06:37:09', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(181, 14, 'c20c222840ec5063709e0a82e4548c2b9676a90f2f4b58e40a4e36356c528e46', '2025-10-13 06:37:15', '2025-10-13 06:45:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(182, 26, 'f5a16247fd06ad58c991be03124f626faf4b04d72956c2a898f852839bb17235', '2025-10-13 06:45:24', '2025-10-13 06:52:29', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(183, 14, 'c649a1738fd112aac7058911eb09b51a2e42bc6a35b6d1eaf40c0178c634b24a', '2025-10-13 06:52:35', '2025-10-13 06:53:48', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(184, 26, '1147ccc3f0c0d2a9443f0298608f4cd2310f6e6daf22ed87daa81660e7dad890', '2025-10-13 06:53:54', '2025-10-13 06:54:40', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(185, 14, '86ae3fb4e10ab84e208404f8fe93ddb704ea3186b4693a12400428d64b5900d8', '2025-10-13 06:54:46', '2025-10-13 06:56:21', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(186, 26, '087c1d4dbf5ce67c2a06f0a899318ea6e29573552bd71b02b0d2ce44784743b5', '2025-10-13 06:56:28', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(187, 26, '72fd3198d082e9cf8b864b1db86f43e3883a7ccfbc712e4efef5a48b4028b45d', '2025-10-13 07:05:16', '2025-10-13 07:06:07', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(188, 26, '6c051b8b5fa3a87571ab7bc473940ebcf27c09618cfa0370fcb29bc441b0c0ee', '2025-10-13 07:06:14', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(189, 26, '59c15165305cb6588dcd3773162c6b3aaed5a104a6a169ae8e484fb2faf163df', '2025-10-13 07:09:14', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(190, 26, '44fc200c86781a0a343cb716d540aba4a0a78cc0719823669ab99ab9831574c8', '2025-10-13 07:10:50', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(191, 14, '944d9b0e4040708c456e3a0c85f0d19b35e1879d08ace275f5d8fec070ec821e', '2025-10-13 07:18:48', '2025-10-13 07:18:55', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(192, 26, '3b84bd3acde202fa04c882efe4b63d699ed84ff1803f693e02f329bf70f5b5f6', '2025-10-13 07:19:08', '2025-10-13 07:20:20', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(193, 26, '458c433ecdc7bdbc8da4d0cbb452bbcd0feb1687e65357ec1bbe2212bd5db86a', '2025-10-13 07:20:20', '2025-10-13 07:24:33', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(194, 26, '7bba503ba524973724a4c6256e7979d5952d428e4a5f4d54af50a0b01c6018cb', '2025-10-13 07:24:33', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(195, 26, '9dc9d9e36173c8b8b1746cc214dcdd399d5d2c327ca878c488a9555f405f22b9', '2025-10-13 07:31:45', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(196, 26, '8f9a8607e5349a8aefdbe6569e55cd2096b4c8345a2f2bba0df7a88f9a76212e', '2025-10-13 07:33:28', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(197, 26, 'f98022352c0650e22767ac1aa2ffcbae445e7b5112878a4103ba87f6ea0c0d9f', '2025-10-13 07:33:44', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(198, 26, 'fd3672f73de010f614c261137ee5b03dd26886e1e113d927858b6e8a6551894c', '2025-10-13 07:35:24', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(199, 26, '94b50b101fd56870ae6c0af78663b0337a2b66e395a13f25b8bc846638eb0733', '2025-10-13 07:37:03', '2025-10-13 07:45:03', 0, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Mobile Safari/537.36'),
(200, 26, 'db83c533bbf505468fb2804024e326d680c99ec892e60b3cb34038aad49b1c31', '2025-10-13 07:45:03', '2025-10-13 07:46:08', 0, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Mobile Safari/537.36'),
(201, 26, 'c566233546d211a7a5acf158634c4746dded91167605b1ee3ec996179a66922f', '2025-10-13 07:46:19', '2025-10-13 07:47:23', 0, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Mobile Safari/537.36'),
(202, 14, '0d98f5406eb25185c02fcb82e9a3b78a657c3fd26bf41ed554746e139fb57128', '2025-10-13 07:47:33', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(203, 26, 'bf4e4265c14ed474e96c28b468d63b05409137093a4668debfd51890b96598dc', '2025-10-13 07:48:05', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(204, 14, '2be1d42abdc3e100231dc1b523409edd60f586799f707ab7fdad5a4f9a6328f2', '2025-10-13 07:58:02', '2025-10-13 08:19:17', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(205, 14, 'a187314bcd516ca8b2d3ce591078a988d1103b36cba359dbd07c340daaafea16', '2025-10-13 08:19:25', '2025-10-13 08:19:53', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(206, 26, '68be0eaa8f53e10ce971a40eaaf6c1fa674ddfb8f3143dc8088cc06c70577cc8', '2025-10-13 08:20:40', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(207, 26, 'db844c633b3bb8c1117d3165476f8f81a50524289bba266853385fa9a7e91ad0', '2025-10-13 09:19:57', '2025-10-13 09:24:36', 0, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(208, 14, 'cc8fd897a489d0aa72f755bf27dfdba5cdf7c86e6ce3d59600d301af25be8d67', '2025-10-13 09:24:44', '2025-10-13 22:21:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(209, 14, 'eddb66266eb320364c12493c8d10bd8e86fceca4ecfde6f3760cfdbb4fb2d231', '2025-10-13 22:21:10', '2025-10-13 22:22:19', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(210, 26, 'af498f77353da40bf7bc011d22d9fe1bc018c302a11c51d59abaa1f8888350d7', '2025-10-13 22:22:39', '2025-10-13 22:22:47', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(211, 14, 'e668cd196249d8fb0da065eeab8b35d2494f09c5fd169fd01e95142556bfe82a', '2025-10-13 22:23:35', '2025-10-13 22:24:10', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(212, 26, 'c3e18976b677e2050b0814a0519ec7dd75bb1770dad908b93404d02964119017', '2025-10-13 22:24:17', '2025-10-13 22:24:26', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(213, 14, '250dbb3127be4c1eeb8f48f4fb0f9b831d80c87d09e1eb76fbdb1846eb2d1255', '2025-10-13 22:25:54', '2025-10-13 22:26:16', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(214, 14, '0e95e06b69a0f7aa876929d894e7d4fe8e35e2fd8751369daf5244ba6b59aca6', '2025-10-13 22:26:52', '2025-10-14 08:19:26', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(215, 14, '588b686274d598bb3c12ee4e7d278cc8e9ccad11ef2a6c18c5d49bad8729a45c', '2025-10-13 22:34:15', '2025-10-14 08:14:26', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(216, 14, '750446a960a3de3dedc39a72dc3013aae37efa1daa66a6f00413fdf4dece5f40', '2025-10-14 03:38:27', '2025-10-14 11:48:45', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(217, 14, '08b5f3bb8cf51249b224a22ab7c27bed98204acc99cfe7ff5668bcae6844170f', '2025-10-14 03:49:25', '2025-10-14 11:49:26', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(218, 26, 'c4065b3bd1a836f98bc35f372f767de4bfe0f87fba76d0f4f98776a04d4bcdd0', '2025-10-14 03:49:43', '2025-10-14 04:18:38', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(219, 14, 'f07d64e2033cf063388eba8db5b10c1f57e294f5d911da5313b35aa93cdead26', '2025-10-14 04:18:44', '2025-10-14 12:19:44', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(220, 14, 'cb37bf7fb3760cec54bb02e9fa2480b26e145858705fc116321f9c0eda48ecfa', '2025-10-14 04:24:28', '2025-10-14 12:39:44', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(221, 26, '5793fe3144790eb1578d969b71f8658b2a06f37340f1029265653e962ba5df64', '2025-10-14 04:44:06', '2025-10-14 04:52:00', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(222, 14, 'dd6a274333a453a972e38ea0ad158348f75d5a32b7e643ac406926136aa65ded', '2025-10-14 04:52:07', '2025-10-14 12:58:12', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(223, 26, 'e6d2c430432c43e1e1a9bc5b27588a03153d9341a6f924ce5d45e95262e48f76', '2025-10-14 04:58:28', '2025-10-14 12:59:35', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(224, 14, '18d933cb86aeba8ca2221f23d3401e744088832cd4ef900724555ad72a6868d1', '2025-10-14 04:59:41', '2025-10-14 13:36:22', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(225, 26, 'f9cbd064510892e28964f1ae85ed9d972e7739c987864db1e065c1cf7b53909f', '2025-10-14 05:13:50', '2025-10-14 13:13:57', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(226, 26, '42b2618faf88a70ab2aaaab2505cdaa124940ac0265dcfd84fc4618070ee7665', '2025-10-14 05:37:16', '2025-10-14 05:38:13', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(227, 26, 'c42d170438ce7d02241cbdb3ce13046ae653194400dca492300ab44283ae4150', '2025-10-14 05:41:56', '2025-10-14 13:41:56', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36'),
(228, 14, 'e3f18c34026f0a3443e17c86f0bb85c8cf17af455433f1e092b761f9e9f4b071', '2025-10-14 06:11:07', '2025-10-14 14:19:26', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appliances`
--
ALTER TABLE `appliances`
  ADD PRIMARY KEY (`appliance_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `archive_records`
--
ALTER TABLE `archive_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_table_name` (`table_name`),
  ADD KEY `idx_record_id` (`record_id`),
  ADD KEY `idx_deleted_by` (`deleted_by`),
  ADD KEY `idx_deleted_at` (`deleted_at`);

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_table_name` (`table_name`),
  ADD KEY `idx_record_id` (`record_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`part_id`);

--
-- Indexes for table `parts_used`
--
ALTER TABLE `parts_used`
  ADD PRIMARY KEY (`part_used_id`),
  ADD KEY `report_id` (`report_id`);

--
-- Indexes for table `service_details`
--
ALTER TABLE `service_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `report_id` (`report_id`);

--
-- Indexes for table `service_prices`
--
ALTER TABLE `service_prices`
  ADD PRIMARY KEY (`service_id`),
  ADD UNIQUE KEY `service_name` (`service_name`);

--
-- Indexes for table `service_reports`
--
ALTER TABLE `service_reports`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `unq_reset_token` (`reset_token`),
  ADD KEY `idx_reset_token` (`reset_token`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `fk_report_id` (`report_id`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD UNIQUE KEY `SessionToken` (`session_token`),
  ADD KEY `fk_user_sessions_staff` (`staff_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appliances`
--
ALTER TABLE `appliances`
  MODIFY `appliance_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `archive_records`
--
ALTER TABLE `archive_records`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `part_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `parts_used`
--
ALTER TABLE `parts_used`
  MODIFY `part_used_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `service_details`
--
ALTER TABLE `service_details`
  MODIFY `detail_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `service_prices`
--
ALTER TABLE `service_prices`
  MODIFY `service_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `service_reports`
--
ALTER TABLE `service_reports`
  MODIFY `report_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `staffs`
--
ALTER TABLE `staffs`
  MODIFY `staff_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `session_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appliances`
--
ALTER TABLE `appliances`
  ADD CONSTRAINT `fk_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `parts_used`
--
ALTER TABLE `parts_used`
  ADD CONSTRAINT `parts_used_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `service_reports` (`report_id`) ON DELETE CASCADE;

--
-- Constraints for table `service_details`
--
ALTER TABLE `service_details`
  ADD CONSTRAINT `service_details_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `service_reports` (`report_id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_report_id` FOREIGN KEY (`report_id`) REFERENCES `service_reports` (`report_id`);

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `fk_user_sessions_staff` FOREIGN KEY (`staff_id`) REFERENCES `staffs` (`staff_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
