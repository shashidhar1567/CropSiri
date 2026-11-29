-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2025 at 02:17 PM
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
-- Database: `crop-siri`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(11) NOT NULL,
  `aname` varchar(255) NOT NULL,
  `aemail` varchar(255) NOT NULL,
  `apassword` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `aname`, `aemail`, `apassword`) VALUES
(1, 'Admin', 'admin@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `c_id` int(11) NOT NULL,
  `cname` varchar(255) NOT NULL,
  `cdate` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`c_id`, `cname`, `cdate`) VALUES
(1, 'Coffee', '2024-02-04'),
(2, 'Arecanut', '2024-02-04'),
(3, 'Pepper', '2024-02-04');

-- --------------------------------------------------------

--
-- Table structure for table `farmer`
--

CREATE TABLE `farmer` (
  `f_id` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `femail` varchar(255) NOT NULL,
  `fpassword` text NOT NULL,
  `fphone` bigint(10) NOT NULL,
  `faddress` text NOT NULL,
  `profile` text NOT NULL,
  `fdate` date NOT NULL DEFAULT current_timestamp(),
  `fstatus` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmer`
--

INSERT INTO `farmer` (`f_id`, `fname`, `femail`, `fpassword`, `fphone`, `faddress`, `profile`, `fdate`, `fstatus`) VALUES
(4, 'suman', 'suman@gmail.com', '25f9e794323b453885f5181f1b624d0b', 7854213659, 'Kalasa', 'uploads/a2.jpg', '2025-03-28', 'active'),
(5, 'ASHITH RAI T', 'ashithrait56@gmail.com', '3c38ff2c21898b082beeb9430d879c29', 0, 'Puttur', '', '2025-03-29', 'active'),
(6, 'shashidhar', 'shashi@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 9482870738, 'chickamagaluru(D) mudigere(T) kalasa', '', '2025-04-05', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `farmer_product`
--

CREATE TABLE `farmer_product` (
  `fp_id` int(11) NOT NULL,
  `c_id` int(11) NOT NULL,
  `sc_id` int(11) NOT NULL,
  `qty_kg` bigint(50) NOT NULL,
  `total_price` bigint(50) NOT NULL,
  `fp_image` text NOT NULL,
  `f_id` int(11) NOT NULL,
  `fp_date` date NOT NULL DEFAULT current_timestamp(),
  `fp_status` varchar(50) NOT NULL,
  `fp_desc` text NOT NULL,
  `mode` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmer_product`
--

INSERT INTO `farmer_product` (`fp_id`, `c_id`, `sc_id`, `qty_kg`, `total_price`, `fp_image`, `f_id`, `fp_date`, `fp_status`, `fp_desc`, `mode`) VALUES
(1, 1, 1, 50, 17000, 'uploads/What is Arabica Coffee.jpg', 1, '2025-03-25', 'purchased', 'Coffee grown in chikmangaluru\r\n                                                    ', 'upi'),
(2, 2, 4, 400, 240000, 'uploads/Areca Nuts - Areca Nuts Manufacturer, Distributor, Supplier, Trading Company, Yellapur, India.jpg', 2, '2025-03-25', 'uploaded', 'A grade quality \r\n                                                    ', ''),
(3, 1, 2, 100, 40000, 'uploads/a2.jpg', 4, '2025-03-28', 'purchased', '\r\n                        give some huge amount                             ', 'upi'),
(4, 2, 5, 100, 49000, 'uploads/Areca Nuts - Areca Nuts Manufacturer, Distributor, Supplier, Trading Company, Yellapur, India.jpg', 5, '2025-03-29', 'Pickup Completed', '\r\n         YGYUGGTY                                           ', 'cod'),
(5, 1, 7, 500, 195000, 'uploads/Espresso Superior - 330 g _ Ganze Bohnen.jpg', 6, '2025-04-05', 'purchased', 'good quality\r\n                                                    ', 'upi');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feed_id` int(11) NOT NULL,
  `f_id` int(11) NOT NULL,
  `feed` text NOT NULL,
  `fdate` date NOT NULL DEFAULT current_timestamp(),
  `fstatus` varchar(50) NOT NULL,
  `fp_id` int(30) NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feed_id`, `f_id`, `feed`, `fdate`, `fstatus`, `fp_id`, `rating`) VALUES
(1, 1, 'Good Approch for selling product directly', '2025-03-25', '', 1, 5),
(2, 4, 'he he eh', '2025-03-28', '', 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `payment_farmer`
--

CREATE TABLE `payment_farmer` (
  `pf_id` int(11) NOT NULL,
  `f_id` int(11) NOT NULL,
  `amount` bigint(50) NOT NULL,
  `transaction_id` varchar(50) NOT NULL,
  `pf_date` date NOT NULL DEFAULT current_timestamp(),
  `pf_status` varchar(50) NOT NULL,
  `mode` varchar(50) NOT NULL,
  `fp_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_farmer`
--

INSERT INTO `payment_farmer` (`pf_id`, `f_id`, `amount`, `transaction_id`, `pf_date`, `pf_status`, `mode`, `fp_id`) VALUES
(1, 1, 17000, '243254532532532', '2025-03-25', 'approve', 'upi', 1),
(2, 4, 40000, 'hdjashfjhk6656465fjd', '2025-03-28', 'approve', 'upi', 3),
(3, 5, 49000, '', '2025-04-05', 'pending', 'cod', 4),
(4, 6, 195000, '', '2025-04-05', 'pending', 'cod', 5),
(5, 6, 195000, '', '2025-04-05', 'pending', 'upi', 5),
(6, 6, 195000, '', '2025-04-05', 'pending', 'cod', 5),
(7, 6, 195000, '', '2025-04-05', 'pending', 'cod', 5),
(8, 6, 195000, '', '2025-04-05', 'pending', 'cod', 5),
(9, 6, 195000, '', '2025-04-05', 'pending', 'upi', 5),
(10, 6, 195000, '', '2025-04-05', 'pending', 'upi', 5);

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `st_id` int(11) NOT NULL,
  `c_id` int(11) NOT NULL,
  `sc_id` int(11) NOT NULL,
  `total_qty` bigint(50) NOT NULL,
  `st_date` date NOT NULL DEFAULT current_timestamp(),
  `st_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock`
--

INSERT INTO `stock` (`st_id`, `c_id`, `sc_id`, `total_qty`, `st_date`, `st_status`) VALUES
(1, 1, 1, 50, '2025-03-25', 'available'),
(2, 1, 2, 100, '2025-03-28', 'available'),
(3, 2, 5, 100, '2025-04-05', 'available'),
(4, 1, 7, 4000, '2025-04-05', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `sc_id` int(11) NOT NULL,
  `sc_name` varchar(50) NOT NULL,
  `price_kg` bigint(50) NOT NULL,
  `c_id` int(11) NOT NULL,
  `sc_image` text NOT NULL,
  `sc_status` varchar(50) NOT NULL,
  `sc_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_category`
--

INSERT INTO `sub_category` (`sc_id`, `sc_name`, `price_kg`, `c_id`, `sc_image`, `sc_status`, `sc_date`) VALUES
(3, 'White Pepper', 750, 3, 'uploads/Premium Quality White Peppercorns From Vietnam - Etsy.jpg', 'active', '2025-03-25'),
(5, 'Rashi EDI', 530, 2, 'uploads/Areca Nuts - Areca Nuts Manufacturer, Distributor, Supplier, Trading Company, Yellapur, India.jpg', 'active', '2025-03-25'),
(6, 'Arabica Parchment ', 544, 1, 'uploads/Espresso Superior - 330 g _ Ganze Bohnen.jpg', 'active', '2025-04-05'),
(7, 'Arabica Cherry', 390, 1, 'uploads/Ethiopia, Origins - Natural - 5lb.jpg', 'active', '2025-04-05'),
(8, 'Robusta Parchment ', 450, 1, 'uploads/Cherries on branch coffee tree _ High-Quality….jpg', 'active', '2025-04-05'),
(9, 'Robusta Cherry', 450, 1, 'uploads/Coffee Fruit Tea _Cascara_ Indonesia.jpg', 'active', '2025-04-05'),
(10, 'Bette', 400, 2, 'uploads/Arecanut Price _ Adike Bele_ Supari Rate _ Adakka Vila Today.jpg', 'active', '2025-04-05'),
(11, 'chali', 320, 2, 'uploads/Betel Nuts Whole Organic Dried Areca Nut Betel Nut Supari - Etsy.jpg', 'active', '2025-04-05'),
(12, 'blacks', 690, 3, 'uploads/Black Peppercorn - 140 g.jpg', 'active', '2025-04-05'),
(13, 'Hasa', 600, 2, 'uploads/Risks Areca Nut Can Bring, Are You Ready to Face Them_ (1).jpg', 'active', '2025-04-05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `farmer`
--
ALTER TABLE `farmer`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `farmer_product`
--
ALTER TABLE `farmer_product`
  ADD PRIMARY KEY (`fp_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feed_id`);

--
-- Indexes for table `payment_farmer`
--
ALTER TABLE `payment_farmer`
  ADD PRIMARY KEY (`pf_id`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`st_id`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`sc_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `farmer`
--
ALTER TABLE `farmer`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `farmer_product`
--
ALTER TABLE `farmer_product`
  MODIFY `fp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment_farmer`
--
ALTER TABLE `payment_farmer`
  MODIFY `pf_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `st_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `sc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
