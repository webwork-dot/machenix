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
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `is_company_supplier` tinyint(1) NOT NULL DEFAULT 0,
  `company_supplier_id` int(11) DEFAULT NULL,
  `company_supplier_name` varchar(255) DEFAULT NULL,
  `type` enum('import','local') NOT NULL DEFAULT 'import',
  `name` varchar(250) NOT NULL,
  `gst_name` varchar(250) DEFAULT NULL,
  `gst_no` varchar(250) DEFAULT NULL,
  `contact_name` varchar(250) DEFAULT NULL,
  `c_code` varchar(255) DEFAULT NULL,
  `contact_no` varchar(250) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `t_code` varchar(255) DEFAULT NULL,
  `tel_no` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `address_2` mediumtext DEFAULT NULL,
  `address_3` mediumtext DEFAULT NULL,
  `pincode` varchar(250) DEFAULT NULL,
  `country_id` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `state_name` varchar(50) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `city_name` varchar(50) DEFAULT NULL,
  `state_code` varchar(10) DEFAULT NULL,
  `beneficiary` varchar(250) DEFAULT NULL,
  `account_no` varchar(250) DEFAULT NULL,
  `advising_bank` varchar(250) DEFAULT NULL,
  `bank_address` longtext DEFAULT NULL,
  `swift_code` varchar(250) DEFAULT NULL,
  `signature_image` varchar(255) DEFAULT NULL,
  `outstanding_rmb` decimal(16,2) NOT NULL DEFAULT 0.00,
  `outstanding_inr` decimal(16,2) NOT NULL DEFAULT 0.00,
  `outstanding_usd` decimal(16,2) NOT NULL DEFAULT 0.00,
  `added_by_id` int(11) DEFAULT NULL,
  `added_by_name` varchar(100) DEFAULT NULL,
  `added_date` datetime NOT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
