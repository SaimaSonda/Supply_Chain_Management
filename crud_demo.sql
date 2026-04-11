-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2026 at 10:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crud demo`
--

-- --------------------------------------------------------

--
-- Table structure for table `productmanagement`
--

CREATE TABLE `productmanagement` (
  `productID` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `cropType` varchar(50) NOT NULL,
  `plantingDate` date NOT NULL,
  `harvestDate` date NOT NULL,
  `quantity` int(10) NOT NULL,
  `storageType` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shipmenttracking`
--

CREATE TABLE `shipmenttracking` (
  `shipmentID` int(10) NOT NULL,
  `productID` int(10) NOT NULL,
  `sourceLocation` varchar(50) NOT NULL,
  `destination` varchar(50) NOT NULL,
  `distanceCovercurrentLocationed` varchar(50) NOT NULL,
  `distanceCovered` int(10) NOT NULL,
  `remainingDistance` int(10) NOT NULL,
  `estimatedDelivery` date NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shippingdocumentmanagement`
--

CREATE TABLE `shippingdocumentmanagement` (
  `documentID` int(10) NOT NULL,
  `shipmentID` int(10) NOT NULL,
  `documentType` varchar(50) NOT NULL,
  `fileName` varchar(50) NOT NULL,
  `issueDate` date NOT NULL,
  `uploadedBy` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stocklevelmonitoring`
--

CREATE TABLE `stocklevelmonitoring` (
  `stockID` int(10) NOT NULL,
  `productID` int(10) NOT NULL,
  `currentStock` int(10) NOT NULL,
  `minLevel` int(10) NOT NULL,
  `incomingStock` int(10) NOT NULL,
  `stockChange` int(10) NOT NULL,
  `warehouse` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temperature&conditionmonitoring`
--

CREATE TABLE `temperature&conditionmonitoring` (
  `tempID` int(10) NOT NULL,
  `productID` int(10) NOT NULL,
  `temperature` varchar(50) NOT NULL,
  `humidity` int(10) NOT NULL,
  `storageType` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `lastUpdated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transportationplanningscheduling`
--

CREATE TABLE `transportationplanningscheduling` (
  `transportID` int(10) NOT NULL,
  `productID` int(10) NOT NULL,
  `vehicleNo` varchar(50) NOT NULL,
  `driverName` varchar(50) NOT NULL,
  `route` varchar(50) NOT NULL,
  `departureDate` date NOT NULL,
  `arrivalDate` date NOT NULL,
  `transportCost` int(10) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `productmanagement`
--
ALTER TABLE `productmanagement`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `shipmenttracking`
--
ALTER TABLE `shipmenttracking`
  ADD PRIMARY KEY (`shipmentID`);

--
-- Indexes for table `shippingdocumentmanagement`
--
ALTER TABLE `shippingdocumentmanagement`
  ADD PRIMARY KEY (`documentID`);

--
-- Indexes for table `stocklevelmonitoring`
--
ALTER TABLE `stocklevelmonitoring`
  ADD PRIMARY KEY (`stockID`);

--
-- Indexes for table `temperature&conditionmonitoring`
--
ALTER TABLE `temperature&conditionmonitoring`
  ADD PRIMARY KEY (`tempID`);

--
-- Indexes for table `transportationplanningscheduling`
--
ALTER TABLE `transportationplanningscheduling`
  ADD PRIMARY KEY (`transportID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `productmanagement`
--
ALTER TABLE `productmanagement`
  MODIFY `productID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shipmenttracking`
--
ALTER TABLE `shipmenttracking`
  MODIFY `shipmentID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shippingdocumentmanagement`
--
ALTER TABLE `shippingdocumentmanagement`
  MODIFY `documentID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stocklevelmonitoring`
--
ALTER TABLE `stocklevelmonitoring`
  MODIFY `stockID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temperature&conditionmonitoring`
--
ALTER TABLE `temperature&conditionmonitoring`
  MODIFY `tempID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transportationplanningscheduling`
--
ALTER TABLE `transportationplanningscheduling`
  MODIFY `transportID` int(10) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
