-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 09, 2026 at 01:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlineshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts_customer`
--

CREATE TABLE `accounts_customer` (
  `customer_setting_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gender` varchar(30) DEFAULT NULL,
  `profile_image_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts_customer`
--

INSERT INTO `accounts_customer` (`customer_setting_id`, `user_id`, `first_name`, `last_name`, `phone_number`, `address`, `gender`, `profile_image_name`, `created_at`, `updated_at`) VALUES
(1, 3, 'Sample', 'Customer', '09171234567', '123 Sample Street, Caloocan City', 'Prefer not to say', NULL, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(2, 4, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-09 00:27:46', '2026-04-09 00:27:46');

-- --------------------------------------------------------

--
-- Table structure for table `categories_main`
--

CREATE TABLE `categories_main` (
  `main_category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories_main`
--

INSERT INTO `categories_main` (`main_category_id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'Make Up', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(2, 'Skin Care', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(3, 'Beauty Tools', '2026-04-09 00:22:14', '2026-04-09 00:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `categories_sub`
--

CREATE TABLE `categories_sub` (
  `sub_category_id` int(11) NOT NULL,
  `main_category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories_sub`
--

INSERT INTO `categories_sub` (`sub_category_id`, `main_category_id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Lipsticks', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(2, 1, 'Lip Gloss', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(3, 1, 'Lip Tints', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(4, 1, 'Face Make Up', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(5, 2, 'Creams & Moisturizers', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(6, 2, 'Serums & Oils', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(7, 3, 'Brush Sets', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(8, 3, 'Applicators', '2026-04-09 00:22:14', '2026-04-09 00:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `contact_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `datenow` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `feedback_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_status` varchar(100) NOT NULL,
  `order_track` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_customers`
--

CREATE TABLE `order_customers` (
  `order_customer_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `street_address` varchar(255) DEFAULT NULL,
  `brgy` varchar(150) DEFAULT NULL,
  `city` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email_address` varchar(150) DEFAULT NULL,
  `order_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_quantity` int(11) NOT NULL DEFAULT 1,
  `product_price` decimal(10,2) NOT NULL,
  `product_variant` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_date` datetime NOT NULL,
  `payer_id` varchar(150) DEFAULT NULL,
  `payer_email` varchar(150) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(20) DEFAULT NULL,
  `payment_status` varchar(100) DEFAULT NULL,
  `transaction_id` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `sub_category` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_unit` varchar(50) DEFAULT NULL,
  `product_quantity` int(11) DEFAULT NULL,
  `product_description` text DEFAULT NULL,
  `product_status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `sub_category`, `product_name`, `product_unit`, `product_quantity`, `product_description`, `product_status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Velvet Lipstick Collection', 'set', 6, 'Lipstick set mapped from image group 1/14/20.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(2, 2, 'Nude Lip Gloss Trio', 'set', 3, 'Gloss set mapped from image group 24/25/42.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(3, 3, 'Rose Lip Tint Set', 'set', 4, 'Tint set mapped from image group 22/23/36.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(4, 2, 'Jelly Lip Oil Collection', 'set', 5, 'Lip oil set mapped from image group 39/53/64.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(5, 3, 'Liquid Lipstick Set', 'set', 6, 'Liquid lipstick set mapped from image group 12/15/31.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(6, 1, 'Classic Bullet Lipsticks', 'set', 3, 'Classic bullet lipstick set mapped from image group 47/48/54.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(7, 1, 'Nude Bullet Lipsticks', 'set', 3, 'Nude bullet lipstick set mapped from image group 49/50/56.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(8, 1, 'Matte Lipstick Trio', 'set', 3, 'Matte lipstick trio mapped from image group 58/59/66.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(9, 7, 'Makeup Brush Set', 'set', 8, 'Brush set mapped from image group 16/17/27.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(10, 8, 'Fine Detail Brush Set', 'set', 6, 'Fine detail brush set mapped from image group 27/28/16.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(11, 5, 'Facial Cream Jar', 'jar', 50, 'Cream jar product mapped from image group 67/68/69.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(12, 5, 'Body Butter Jar', 'jar', 50, 'Jar-based moisturizer mapped from image group 71/72/74.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(13, 6, 'Serum Roll-On Collection', 'set', 5, 'Serum/oil bottle set mapped from image group 2/3/11.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(14, 6, 'Frosted Serum Bottles', 'set', 4, 'Serum bottle set mapped from image group 38/41/46.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(15, 4, 'Pressed Powder Collection', 'set', 8, 'Face make up collection mapped from image group 5/7/18.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(16, 2, 'Mini Gloss Collection', 'set', 5, 'Mini gloss collection mapped from image group 37/40/45.', 1, '2026-04-09 00:22:14', '2026-04-09 00:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `products_image`
--

CREATE TABLE `products_image` (
  `product_image_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_image_name` varchar(255) NOT NULL,
  `product_image_name_alt` varchar(255) DEFAULT NULL,
  `product_image_name_color` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products_image`
--

INSERT INTO `products_image` (`product_image_id`, `product_id`, `product_image_name`, `product_image_name_alt`, `product_image_name_color`, `created_at`, `updated_at`) VALUES
(1, 1, '1.png', '14.png', '20.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(2, 2, '24.png', '25.png', '42.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(3, 3, '22.png', '23.png', '36.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(4, 4, '39.png', '53.png', '64.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(5, 5, '12.png', '15.png', '31.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(6, 6, '47.png', '48.png', '54.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(7, 7, '49.png', '50.png', '56.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(8, 8, '58.png', '59.png', '66.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(9, 9, '16.png', '17.png', '27.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(10, 10, '27.png', '28.png', '16.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(11, 11, '67.png', '68.png', '69.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(12, 12, '71.png', '72.png', '74.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(13, 13, '2.png', '3.png', '11.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(14, 14, '38.png', '41.png', '46.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(15, 15, '5.png', '7.png', '18.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14'),
(16, 16, '37.png', '40.png', '45.png', '2026-04-09 00:22:14', '2026-04-09 00:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `products_price`
--

CREATE TABLE `products_price` (
  `stock_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_stock` int(11) NOT NULL DEFAULT 0,
  `price_status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products_price`
--

INSERT INTO `products_price` (`stock_id`, `product_id`, `product_price`, `product_stock`, `price_status`, `created_at`, `updated_at`) VALUES
(1, 1, 299.00, 50, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(2, 2, 249.00, 60, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(3, 3, 279.00, 55, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(4, 4, 259.00, 45, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(5, 5, 329.00, 40, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(6, 6, 219.00, 70, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(7, 7, 219.00, 70, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(8, 8, 239.00, 65, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(9, 9, 189.00, 35, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(10, 10, 149.00, 40, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(11, 11, 349.00, 30, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(12, 12, 369.00, 25, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(13, 13, 399.00, 20, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(14, 14, 429.00, 18, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(15, 15, 289.00, 30, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15'),
(16, 16, 229.00, 50, 1, '2026-04-09 00:22:15', '2026-04-09 00:22:15');

-- --------------------------------------------------------

--
-- Table structure for table `products_shade`
--

CREATE TABLE `products_shade` (
  `product_shade_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `shade_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shades`
--

CREATE TABLE `shades` (
  `shade_id` int(11) NOT NULL,
  `shade_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `access` enum('admin','staff','customer') NOT NULL,
  `account_id` varchar(50) DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `forgotcode` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `access`, `account_id`, `user_name`, `password`, `email`, `forgotcode`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'ACC-ADMIN-001', 'admin', '0192023a7bbd73250516f069df18b500', 'admin@beautyshop.local', NULL, '2026-04-09 00:22:14', '2026-04-09 00:29:48'),
(2, 'staff', 'ACC-STAFF-001', 'staff', 'de9bf5643eabf80f4a56fda3bbb84483', 'staff@beautyshop.local', NULL, '2026-04-09 00:22:14', '2026-04-09 00:54:09'),
(3, 'customer', 'ACC-CUST-001', 'customer', 'f4ad231214cb99a985dff0f056a36242', 'customer@beautyshop.local', NULL, '2026-04-09 00:22:14', '2026-04-09 00:54:17'),
(4, 'customer', '602932', 'danny', 'b73afe8bc7db7ce9d9258e81001b5c8f', 'dannyexample@gmail.com', NULL, '2026-04-09 00:27:46', '2026-04-09 00:27:46');

-- --------------------------------------------------------

--
-- Table structure for table `users_cart`
--

CREATE TABLE `users_cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `cart_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users_wishlist`
--

CREATE TABLE `users_wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `wishlist_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_wishlist`
--

INSERT INTO `users_wishlist` (`wishlist_id`, `user_id`, `product_id`, `wishlist_price`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 299.00, '2026-04-09 00:29:01', '2026-04-09 00:29:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts_customer`
--
ALTER TABLE `accounts_customer`
  ADD PRIMARY KEY (`customer_setting_id`),
  ADD KEY `fk_accounts_customer_user` (`user_id`);

--
-- Indexes for table `categories_main`
--
ALTER TABLE `categories_main`
  ADD PRIMARY KEY (`main_category_id`);

--
-- Indexes for table `categories_sub`
--
ALTER TABLE `categories_sub`
  ADD PRIMARY KEY (`sub_category_id`),
  ADD KEY `fk_categories_sub_main` (`main_category_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_feedbacks_user` (`user_id`),
  ADD KEY `fk_feedbacks_product` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_customers`
--
ALTER TABLE `order_customers`
  ADD PRIMARY KEY (`order_customer_id`),
  ADD KEY `fk_order_customers_order` (`order_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `fk_order_details_order` (`order_id`),
  ADD KEY `fk_order_details_product` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payments_order` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_products_sub_category` (`sub_category`);

--
-- Indexes for table `products_image`
--
ALTER TABLE `products_image`
  ADD PRIMARY KEY (`product_image_id`),
  ADD KEY `fk_products_image_product` (`product_id`);

--
-- Indexes for table `products_price`
--
ALTER TABLE `products_price`
  ADD PRIMARY KEY (`stock_id`),
  ADD KEY `fk_products_price_product` (`product_id`);

--
-- Indexes for table `products_shade`
--
ALTER TABLE `products_shade`
  ADD PRIMARY KEY (`product_shade_id`),
  ADD KEY `fk_products_shade_product` (`product_id`),
  ADD KEY `fk_products_shade_shade` (`shade_id`);

--
-- Indexes for table `shades`
--
ALTER TABLE `shades`
  ADD PRIMARY KEY (`shade_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users_cart`
--
ALTER TABLE `users_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `fk_users_cart_user` (`user_id`),
  ADD KEY `fk_users_cart_product` (`product_id`);

--
-- Indexes for table `users_wishlist`
--
ALTER TABLE `users_wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD KEY `fk_users_wishlist_user` (`user_id`),
  ADD KEY `fk_users_wishlist_product` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts_customer`
--
ALTER TABLE `accounts_customer`
  MODIFY `customer_setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories_main`
--
ALTER TABLE `categories_main`
  MODIFY `main_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories_sub`
--
ALTER TABLE `categories_sub`
  MODIFY `sub_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_customers`
--
ALTER TABLE `order_customers`
  MODIFY `order_customer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products_image`
--
ALTER TABLE `products_image`
  MODIFY `product_image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products_price`
--
ALTER TABLE `products_price`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products_shade`
--
ALTER TABLE `products_shade`
  MODIFY `product_shade_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shades`
--
ALTER TABLE `shades`
  MODIFY `shade_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users_cart`
--
ALTER TABLE `users_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users_wishlist`
--
ALTER TABLE `users_wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts_customer`
--
ALTER TABLE `accounts_customer`
  ADD CONSTRAINT `fk_accounts_customer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `categories_sub`
--
ALTER TABLE `categories_sub`
  ADD CONSTRAINT `fk_categories_sub_main` FOREIGN KEY (`main_category_id`) REFERENCES `categories_main` (`main_category_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `fk_feedbacks_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_feedbacks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_customers`
--
ALTER TABLE `order_customers`
  ADD CONSTRAINT `fk_order_customers_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `fk_order_details_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_sub_category` FOREIGN KEY (`sub_category`) REFERENCES `categories_sub` (`sub_category_id`) ON DELETE CASCADE;

--
-- Constraints for table `products_image`
--
ALTER TABLE `products_image`
  ADD CONSTRAINT `fk_products_image_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products_price`
--
ALTER TABLE `products_price`
  ADD CONSTRAINT `fk_products_price_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products_shade`
--
ALTER TABLE `products_shade`
  ADD CONSTRAINT `fk_products_shade_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_products_shade_shade` FOREIGN KEY (`shade_id`) REFERENCES `shades` (`shade_id`) ON DELETE CASCADE;

--
-- Constraints for table `users_cart`
--
ALTER TABLE `users_cart`
  ADD CONSTRAINT `fk_users_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_users_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `users_wishlist`
--
ALTER TABLE `users_wishlist`
  ADD CONSTRAINT `fk_users_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_users_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
