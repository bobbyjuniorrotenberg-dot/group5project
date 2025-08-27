-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 07:29 AM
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
-- Database: `food-order`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `full_name`, `username`, `password`) VALUES
(40, 'kaka', 'andy', 'b59c67bf196a4758191e42f76670ceba'),
(46, 'Rotenberg Osei Bobie', 'bobby', 'd79c8788088c2193f0244d8f1f36d2db'),
(47, 'group5', 'group5', 'b59c67bf196a4758191e42f76670ceba');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `title`, `image_name`, `featured`, `active`) VALUES
(20, 'Rice Dishes', 'Food_Category_701.jpeg', 'Yes', 'Yes'),
(21, 'Pizza ', 'Food_Category_653.jpg', 'Yes', 'Yes'),
(22, 'Soups & Stews', 'Food_Category_361.jpeg', 'Yes', 'Yes'),
(23, 'Breakfast Dishes', 'Food_Category_18.jpeg', 'Yes', 'Yes'),
(24, 'snacks & Pastries', 'Food_Category_742.jpeg', 'Yes', 'Yes'),
(25, 'Non-Alcoholic Beverages', 'Food_Category_986.jpeg', 'Yes', 'Yes'),
(26, 'Alcoholic Beverages', 'Food_Category_802.jpeg', 'Yes', 'Yes'),
(27, 'Desserts/Cold treats', 'Food_Category_921.jpeg', 'Yes', 'Yes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_delivery_guy`
--

CREATE TABLE `tbl_delivery_guy` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_delivery_guy`
--

INSERT INTO `tbl_delivery_guy` (`id`, `full_name`, `username`, `password`, `phone`) VALUES
(4, 'opoku', 'rider2', '5d7845ac6ee7cfffafc5fe5f35cf666d', '0244111111'),
(7, 'azaabi edward', 'azab', '934b535800b1cba8f96a5d72f72f1611', '0244333333'),
(10, 'WAG', 'WAG', 'b59c67bf196a4758191e42f76670ceba', '0244111111');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_food`
--

CREATE TABLE `tbl_food` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_food`
--

INSERT INTO `tbl_food` (`id`, `title`, `description`, `price`, `image_name`, `category_id`, `featured`, `active`) VALUES
(9, 'Jollof Rice & Chicken', '\"Tasty, spicy and smoky Jollof Rice & chicken. A true Ghana delight!\" ', 150.00, 'food-name-8064.jpeg', 20, 'Yes', 'Yes'),
(10, 'Club Beer', '\"Club Beer- The taste of Ghana. Bold, smooth and truly refreshing\"', 35.00, 'food-name-943.jpeg', 26, 'Yes', 'Yes'),
(11, 'Meat Pie', '\"Golden,flaky crust filled with tasty seasoned meat\"', 25.00, 'food-name-8498.jpeg', 24, 'Yes', 'Yes'),
(12, 'Malta Guinness', '\"rich, smooth and full of energy - malta guinness, the taste of vitality\"', 25.00, 'food-name-9104.jpeg', 25, 'Yes', 'Yes'),
(18, 'Waakye', '\"made with rice, beans and local spices, served with gari, egg,meat, wele and shito\" ', 90.00, 'food-name-8254.jpeg', 20, 'Yes', 'Yes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_group` varchar(32) DEFAULT NULL,
  `food` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `group_total` decimal(10,2) DEFAULT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_contact` varchar(10) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_address` varchar(255) NOT NULL,
  `delivery_guy_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`id`, `order_group`, `food`, `price`, `qty`, `total`, `group_total`, `order_date`, `status`, `customer_name`, `customer_contact`, `customer_email`, `customer_address`, `delivery_guy_id`) VALUES
(62, 'ORD25082621255537', 'Meat Pie', 25.00, 2, 50.00, 315.00, '2025-08-26 21:25:55', 'Delivered', 'Osei Bobie', '0554295982', NULL, 'breman', NULL),
(63, 'ORD25082621255537', 'Waakye', 90.00, 2, 180.00, 315.00, '2025-08-26 21:25:55', 'Delivered', 'Osei Bobie', '0554295982', NULL, 'breman', NULL),
(64, 'ORD25082621255537', 'Club Beer', 35.00, 1, 35.00, 315.00, '2025-08-26 21:25:55', 'Delivered', 'Osei Bobie', '0554295982', NULL, 'breman', NULL),
(65, 'ORD25082621255537', 'Malta Guinness', 25.00, 2, 50.00, 315.00, '2025-08-26 21:25:55', 'Delivered', 'Osei Bobie', '0554295982', NULL, 'breman', 10),
(66, NULL, 'Jollof Rice & Chicken', 150.00, 1, 150.00, NULL, '2025-08-26 21:28:44', 'Delivered', 'atta yeboah', '0242236044', NULL, 'maakro', NULL),
(67, 'ORD25082621485253', 'Jollof Rice & Chicken', 150.00, 1, 150.00, 265.00, '2025-08-26 21:48:52', 'Delivered', 'atta yeboah', '0242236044', NULL, 'tafo', NULL),
(68, 'ORD25082621485253', 'Meat Pie', 25.00, 1, 25.00, 265.00, '2025-08-26 21:48:52', 'Delivered', 'atta yeboah', '0242236044', NULL, 'tafo', NULL),
(69, 'ORD25082621485253', 'Waakye', 90.00, 1, 90.00, 265.00, '2025-08-26 21:48:52', 'Delivered', 'atta yeboah', '0242236044', NULL, 'tafo', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review`
--

CREATE TABLE `tbl_review` (
  `id` int(11) UNSIGNED NOT NULL,
  `order_id` int(11) UNSIGNED NOT NULL,
  `customer_contact` varchar(20) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_review`
--

INSERT INTO `tbl_review` (`id`, `order_id`, `customer_contact`, `rating`, `review_text`, `created_at`) VALUES
(4, 66, '0242236044', 4, 'nice food', '2025-08-26 19:29:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_delivery_guy`
--
ALTER TABLE `tbl_delivery_guy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tbl_food`
--
ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_review`
--
ALTER TABLE `tbl_review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order` (`order_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbl_delivery_guy`
--
ALTER TABLE `tbl_delivery_guy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_food`
--
ALTER TABLE `tbl_food`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `tbl_review`
--
ALTER TABLE `tbl_review`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_review`
--
ALTER TABLE `tbl_review`
  ADD CONSTRAINT `fk_order` FOREIGN KEY (`order_id`) REFERENCES `tbl_order` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
