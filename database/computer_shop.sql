-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 12:43 PM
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
-- Database: `computer_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `address`, `phone`, `total`, `created_at`) VALUES
(1, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 590.00, '2025-09-16 08:40:12'),
(2, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 590.00, '2025-09-16 08:40:18'),
(3, 'ปัญญา จินดา', 'tumoter6@gmail.com', '426', '0838168846', 2099.00, '2025-09-16 08:43:48'),
(4, 'ปัญญา จินดา', 'tumoter6@gmail.com', '426', '0838168846', 2099.00, '2025-09-16 08:44:54'),
(5, 'ปัญญา จินดา', 'tumoter6@gmail.com', '426', '0838168846', 2099.00, '2025-09-16 08:44:56'),
(6, 'ปัญญา จินดา', 'tumoter6@gmail.com', '426', '0838168846', 2099.00, '2025-09-16 08:44:59'),
(7, 'ปัญญา จินดา', 'tumoter6@gmail.com', '426', '0838168846', 2099.00, '2025-09-16 08:47:04'),
(8, 'ปัญญา จินดา', 'tumoter6@gmail.com', '426', '0838168846', 2099.00, '2025-09-16 08:47:07'),
(9, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 2099.00, '2025-09-16 08:50:46'),
(10, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 2099.00, '2025-09-16 08:53:58'),
(11, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 2099.00, '2025-09-16 08:54:10'),
(12, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 2099.00, '2025-09-16 08:55:22'),
(13, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 2099.00, '2025-09-16 08:59:02'),
(14, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 99999999.99, '2025-09-16 09:59:55'),
(15, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 99999999.99, '2025-09-16 10:01:42'),
(16, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 99999999.99, '2025-09-16 10:03:08'),
(17, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 99999999.99, '2025-09-16 10:05:25'),
(18, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 80590.00, '2025-09-16 10:16:50'),
(19, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 99999999.99, '2025-09-16 10:18:31'),
(20, 'ปัญญา จินดา', 'tumoter6@gmail.com', '456/2', '0838168846', 99999999.99, '2025-09-16 10:19:09');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(23, 20, NULL, 1, 99999999.99),
(24, 20, NULL, 1, 590.00),
(25, 20, NULL, 1, 80000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`, `details`, `created_at`, `updated_at`) VALUES
(3, 'Asus ROG 8', 'มือถือ', 80000.00, '1757406127_ChatGPT Image Sep 9, 2025, 12_28_22 PM.png', 'แรงๆ', '2025-09-16 07:14:48', '2025-09-16 08:30:48'),
(6, 'EGA TYPE J2 Gaming Joy Controller จอยเกมมิ่งไร้สาย ของแท้รับประกันสินค้า 1 ปี', 'มือถือ', 590.00, 'KA.jpg', 'เเรง', '2025-09-16 08:53:23', '2025-09-16 08:53:37'),
(9, 'ซงจิอู', 'จักรพรรรดิเงา', 99999999.99, '1757483680_JU.gif', 'โครตเบียว โครตเท่', '2025-09-16 09:44:23', '2025-09-16 09:58:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `address`, `phone`, `email`, `password`, `created_at`, `role`, `profile_image`) VALUES
(7, 'ปัญญา', 'จินดา', 'ถ.นครปฐม 425/78', '0838168846', 'tumoter6@5gmail.com', '$2y$10$RceDrZ78JqAMNM6caZUW2OtCjVizJzFCA3mfbG0sUCA5TR/5RLgyW', '2025-07-23 06:01:27', 'customer', 'MA.gif'),
(8, 'ปัญญา', 'จินดา', '426/569', '0838168846', 'tumoter6@gmail.com', '$2y$10$1wabPFWQ9yHfLjOT.7ECk.4F2iHFvS0OidEpvE3sDqqi.x7IamNW6', '2025-07-23 06:01:50', 'admin', 'real-madrid-real-madrid-champions-league-ricardo-kaka-2013-wallpaper-preview.jpg'),
(9, 'Y', 'P', '456/2', '11111111111', 'tumoter67777@gmail.com', '$2y$10$CK/f6gQoK1ktpkcxXKfdpO1PcrcPD3rmLkA0LYCVq88rERtWecNMS', '2025-08-19 03:40:01', 'customer', 'JU.gif'),
(10, 'ปัญญา', 'จินดา', '428', '0838168841', 'tumoter641@gmail.com', '$2y$10$vmGpfqe25cEHOaCMf4WHoOLX/ZY9GTclu.yKVjf2ThAxmHMoQp6VW', '2025-09-16 07:19:48', 'customer', '12.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
