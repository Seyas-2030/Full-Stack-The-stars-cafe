-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 29, 2024 at 08:28 PM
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
-- Database: `the_stars_cafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(250) NOT NULL,
  `admin_email` text NOT NULL,
  `admin_password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'admin@email.com', 'e10adc3949ba59abbe56e057f20f883e');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_cost` decimal(6,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int(11) NOT NULL,
  `user_phone` int(11) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(11, 8.00, 'delivered', 8, 782145436, 'Madaba', 'Jordan - Madaba - Hanena - Macca street', '2024-08-12 00:00:00'),
(13, 6.00, 'delivered', 8, 782145436, 'Madaba', 'Madaba-Hanena-Macca street', '2024-08-22 00:00:00'),
(14, 8.00, 'paid', 8, 782145436, 'Madaba', 'Madaba-Hanena-Macca street', '2024-08-27 01:06:50'),
(15, 12.00, 'paid', 8, 782145436, 'Madaba', 'Madaba-Hanena-Macca street', '2024-08-27 11:15:26'),
(16, 7.00, 'not paid', 8, 782145436, 'Madaba', 'Madaba-Hanena-Macca street', '2024-08-27 22:20:00'),
(17, 12.00, 'paid', 9, 782145436, 'Madaba', 'Madaba-Hanena-Macca street', '2024-08-28 01:55:47'),
(18, 5.00, 'not paid', 8, 782145436, 'Madaba', 'Jordan - Madaba - Hanena - Macca street', '2024-08-28 09:22:13');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(9, 10, '16', 'Karak', 'K.jpg', 6.00, 1, 8, '2024-08-26 19:55:24'),
(10, 11, '3', 'Black coffee', 'BC.jpg', 3.00, 1, 8, '2024-08-26 20:40:37'),
(11, 12, '2', 'Americano', 'Americano.jpg', 2.00, 1, 8, '2024-08-26 23:55:34'),
(12, 13, '3', 'Black coffee', 'BC.jpg', 3.00, 1, 8, '2024-08-27 01:03:13'),
(13, 14, '4', 'Black coffee specail', 'Black coffee.jpg', 4.00, 2, 8, '2024-08-27 01:06:50'),
(14, 15, '4', 'Black coffee specail', 'Black coffee.jpg', 4.00, 3, 8, '2024-08-27 11:15:26'),
(15, 16, '4', 'Black coffee specail', 'Black coffee.jpg', 4.00, 1, 8, '2024-08-27 22:20:00'),
(16, 16, '3', 'Black coffee', 'BC.jpg', 3.00, 1, 8, '2024-08-27 22:20:00'),
(17, 17, '4', 'Black coffee specail', 'Black coffee.jpg', 4.00, 3, 9, '2024-08-28 01:55:47'),
(18, 18, '1', 'Americano specail', 'A.jpg', 1.00, 5, 8, '2024-08-28 09:22:13');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `transaction_id` varchar(250) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `user_id`, `transaction_id`, `payment_date`) VALUES
(1, 10, 8, '0', '2023-01-01'),
(2, 11, 8, '2', '2023-01-01'),
(3, 12, 8, '46963935', '2023-01-01'),
(4, 13, 8, '0', '2023-01-01'),
(5, 15, 8, '1D804842J9066073W', '2024-08-27'),
(6, 17, 9, '28V87266KT098132E', '2024-08-28');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_category` varchar(108) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_image2` varchar(255) DEFAULT NULL,
  `product_image3` varchar(255) DEFAULT NULL,
  `product_image4` varchar(255) DEFAULT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_special_offer` int(2) DEFAULT NULL,
  `product_color` varchar(108) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_image4`, `product_price`, `product_special_offer`, `product_color`) VALUES
(1, 'Americano specail', 'hot drinks', 'Americano specail choice of coffee', 'A.jpg', 'A.jpg', 'A.jpg', 'A.jpg', 1.00, 0, 'Black'),
(2, 'Americano', 'hot drinks', 'Strong and rich Americano', 'Americano.jpg', 'Americano.jpg', 'Americano.jpg', 'Americano.jpg', 2.00, 0, 'Dark Brown'),
(3, 'Black coffee', 'hot drinks', 'Bold Black Coffee for your mornings', 'BC.jpg', 'BC.jpg', 'BC.jpg', 'BC.jpg', 3.00, 0, 'Black'),
(4, 'Black coffee specail', 'hot drinks', 'Perfectly brewed Black Coffee specail', 'Black coffee.jpg', 'Black coffee.jpg', 'Black coffee.jpg', 'Black coffee.jpg', 4.00, 0, 'Black'),
(5, 'Cappuccino', 'hot drinks', 'Creamy Cappuccino with froth', 'Cappuccino.jpg', 'Cappuccino.jpg', 'Cappuccino.jpg', 'Cappuccino.jpg', 5.00, 0, 'Brown'),
(6, 'Choclate cack', 'cacks', 'Delicious Chocolate Cake', 'Choclate cack.jpg', 'Choclate cack.jpg', 'Choclate cack.jpg', 'Choclate cack.jpg', 6.00, 0, 'Dark Brown'),
(7, 'Classic', 'hot drinks', 'Classic coffee blend', 'Classic.jpg', 'Classic.jpg', 'Classic.jpg', 'Classic.jpg', 7.00, 0, 'Light Brown'),
(8, 'Classic soft latte', 'hot drinks', 'Classic soft latte Caramel flavored Coffee', 'CSL.jpg', 'CSL.jpg', 'CSL.jpg', 'CSL.jpg', 8.00, 0, 'Caramel'),
(9, 'Espresso', 'hot drinks', 'Espresso shot for a kickstart', 'E.jpg', 'E.jpg', 'E.jpg', 'E.jpg', 9.00, 0, 'Dark Brown'),
(10, 'Green tea', 'teas', 'Green Tea for a healthy choice', 'GT.jpg', 'GT.jpg', 'GT.jpg', 'GT.jpg', 10.00, 0, 'Green'),
(11, 'Ice jossi', 'ice drinks', 'Iced jossi for hot days', 'I.jpg', 'I.jpg', 'I.jpg', 'I.jpg', 1.00, 0, 'red'),
(12, 'Ice caffien', 'ice drinks', 'Iced caffien with a twist', 'IC.jpg', 'IC.jpg', 'IC.jpg', 'IC.jpg', 2.00, 0, 'Light Brown'),
(13, 'Ice coffee', 'ice drinks', 'Chilled Ice Coffee', 'Ice coffee.jpg', 'Ice coffee.jpg', 'Ice coffee.jpg', 'Ice coffee.jpg', 3.00, 0, 'Dark Brown'),
(14, 'Ice mocha', 'ice drinks', '', 'ICM.jpg', 'ICM.jpg', 'ICM.jpg', 'ICM.jpg', 4.00, 0, 'Dark Chocolate'),
(15, 'Ice tea', 'ice drinks', 'Iced Tea for a refreshing break', 'IT.jpg', 'IT.jpg', 'IT.jpg', 'IT.jpg', 5.00, 0, 'Amber'),
(16, 'Karak', 'teas', 'Karak-style coffee', 'K.jpg', 'K.jpg', 'K.jpg', 'K.jpg', 6.00, 0, 'brown'),
(17, 'Korean', 'ice drinks', 'Authentic Korean Coffee', 'Korean.jpg', 'Korean.jpg', 'Korean.jpg', 'Korean.jpg', 7.00, 0, 'Dark Brown'),
(18, 'Latte', 'hot drinks', 'Latte with a smooth finish', 'L.jpg', 'L.jpg', 'L.jpg', 'L.jpg', 8.00, 0, 'Light Brown'),
(19, 'Mohetto', 'ice drinks', 'Mohetto with a lamone', 'M.jpg', 'M.jpg', 'M.jpg', 'M.jpg', 9.00, 0, 'white green'),
(20, 'Orange cack', 'cacks', 'Zesty Orange Cake', 'Orange cack.jpg', 'Orange cack.jpg', 'Orange cack.jpg', 'Orange cack.jpg', 10.00, 0, 'Orange'),
(21, 'Strawberry cack', 'cacks', 'Sweet Strawberry Cake', 'Strawberry cack.jpg', 'Strawberry cack.jpg', 'Strawberry cack.jpg', 'Strawberry cack.jpg', 1.00, 0, 'Pink'),
(22, 'Tea', 'teas', 'Traditional Tea for a calming experience', 'T.jpg', 'T.jpg', 'T.jpg', 'T.jpg', 2.00, 0, 'Amber'),
(23, 'Tea specail', 'teas', 'Classic Tea Blend', 'Tea.jpg', 'Tea.jpg', 'Tea.jpg', 'Tea.jpg', 3.00, 0, 'Amber'),
(24, 'Vanilla cack', 'cacks', 'Vanilla Cake with smooth icing', 'Vanilla cack.jpg', 'Vanilla cack.jpg', 'Vanilla cack.jpg', 'Vanilla cack.jpg', 4.00, 0, 'Cream'),
(57, 'Hot chocolate', 'hot drinks', 'Nice drink for the winter', 'HC.jpg', 'HC.jpg', 'HC.jpg', 'HC.jpg', 4.00, 0, 'Brown');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(108) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`) VALUES
(8, 'Salah', 'salahsalman200210@gmail.com', 'e13f3643cc57e9c43577229842080912'),
(9, 'Salaheddin', 'Seyas2030@gmail.com', 'e8d67585936afcae8878c354f215aa40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `UX_Constraint` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
