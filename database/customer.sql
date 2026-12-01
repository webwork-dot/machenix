-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 08:35 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `machenix_dbc`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `is_distributor` tinyint(1) NOT NULL DEFAULT 0,
  `shared_id` int(11) NOT NULL DEFAULT 0,
  `type` enum('customer','leads') NOT NULL DEFAULT 'customer',
  `company_id` varchar(255) DEFAULT NULL,
  `company_name` varchar(250) DEFAULT NULL,
  `is_company_customer` tinyint(1) NOT NULL DEFAULT 0,
  `customer_company_id` int(11) DEFAULT NULL,
  `customer_company_name` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `address_2` mediumtext DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `state_name` varchar(50) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `city_name` varchar(50) DEFAULT NULL,
  `pincode` varchar(250) DEFAULT NULL,
  `gst_name` varchar(250) DEFAULT NULL,
  `gst_no` varchar(250) DEFAULT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `owner_email` varchar(255) DEFAULT NULL,
  `owner_mobile` varchar(15) DEFAULT NULL,
  `owner_whatsapp` varchar(15) DEFAULT NULL,
  `pm_name` varchar(255) DEFAULT NULL,
  `pm_email` varchar(255) DEFAULT NULL,
  `pm_mobile` varchar(15) DEFAULT NULL,
  `pm_whatsapp` varchar(15) DEFAULT NULL,
  `other_name` varchar(255) DEFAULT NULL,
  `other_email` varchar(255) DEFAULT NULL,
  `other_mobile` varchar(15) DEFAULT NULL,
  `other_whatsapp` varchar(15) DEFAULT NULL,
  `status` enum('fresh','lost','follow','stalking','') NOT NULL DEFAULT '',
  `status_label` varchar(255) DEFAULT NULL,
  `status_date` datetime DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `is_move` tinyint(1) NOT NULL DEFAULT 0,
  `move_date` datetime DEFAULT NULL,
  `outstanding` decimal(16,2) NOT NULL DEFAULT 0.00,
  `outstanding_limit` decimal(16,5) NOT NULL DEFAULT 0.00000,
  `added_by_id` int(11) DEFAULT NULL,
  `added_by_user_id` int(11) DEFAULT NULL,
  `added_by_name` varchar(100) DEFAULT NULL,
  `added_date` datetime NOT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
