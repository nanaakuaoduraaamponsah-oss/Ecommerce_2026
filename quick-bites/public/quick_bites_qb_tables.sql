-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 10:27 AM
-- Server version: 8.0.46-0ubuntu0.24.04.6
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Quick Bites (qb_) tables only - reward / loyalty (qb_points_ledger) removed
--

--
-- Table structure for table `qb_booking_items`
--

CREATE TABLE `qb_booking_items` (
  `qb_bitem_id` int UNSIGNED NOT NULL,
  `qb_bitem_booking_id` int UNSIGNED NOT NULL,
  `qb_bitem_product_id` int UNSIGNED NOT NULL,
  `qb_bitem_name` varchar(120) NOT NULL,
  `qb_bitem_price` decimal(10,2) NOT NULL,
  `qb_bitem_servings` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--

--
-- Table structure for table `qb_combos`
--

CREATE TABLE `qb_combos` (
  `qb_combo_id` int UNSIGNED NOT NULL,
  `qb_combo_name` varchar(100) NOT NULL,
  `qb_combo_description` varchar(255) DEFAULT NULL,
  `qb_combo_price` decimal(10,2) NOT NULL,
  `qb_combo_available_from` time DEFAULT NULL,
  `qb_combo_available_until` time DEFAULT NULL,
  `qb_combo_is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_combos`
--

INSERT INTO `qb_combos` (`qb_combo_id`, `qb_combo_name`, `qb_combo_description`, `qb_combo_price`, `qb_combo_available_from`, `qb_combo_available_until`, `qb_combo_is_active`) VALUES
(1, 'Corn Dog + Juice', 'The classic grab-and-go.', 28.00, NULL, NULL, 1),
(2, 'Evening Snack Combo', 'Kelewele, kosua ne meko and a cold juice. Evenings only.', 35.00, '17:00:00', '23:59:59', 1);

--

--
-- Table structure for table `qb_combo_items`
--

CREATE TABLE `qb_combo_items` (
  `qb_citem_id` int UNSIGNED NOT NULL,
  `qb_citem_combo_id` int UNSIGNED NOT NULL,
  `qb_citem_product_id` int UNSIGNED NOT NULL,
  `qb_citem_quantity` int UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_combo_items`
--

INSERT INTO `qb_combo_items` (`qb_citem_id`, `qb_citem_combo_id`, `qb_citem_product_id`, `qb_citem_quantity`) VALUES
(1, 1, 3, 1),
(2, 1, 6, 1),
(4, 2, 1, 1),
(5, 2, 2, 1),
(6, 2, 6, 1);

--

--
-- Table structure for table `qb_event_bookings`
--

CREATE TABLE `qb_event_bookings` (
  `qb_booking_id` int UNSIGNED NOT NULL,
  `qb_booking_user_id` int UNSIGNED NOT NULL,
  `qb_booking_event_type` enum('wedding','funeral','school','corporate','birthday','other') NOT NULL,
  `qb_booking_date` date NOT NULL,
  `qb_booking_time` time NOT NULL,
  `qb_booking_venue` varchar(255) NOT NULL,
  `qb_booking_guests` int UNSIGNED NOT NULL,
  `qb_booking_package` enum('standard','premium','custom') NOT NULL DEFAULT 'custom',
  `qb_booking_phone` varchar(20) NOT NULL,
  `qb_booking_notes` varchar(500) DEFAULT NULL,
  `qb_booking_service_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `qb_booking_discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `qb_booking_total` decimal(10,2) NOT NULL,
  `qb_booking_deposit` decimal(10,2) NOT NULL,
  `qb_booking_deposit_paid` tinyint(1) NOT NULL DEFAULT '0',
  `qb_booking_status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `qb_booking_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--

--
-- Table structure for table `qb_fruits`
--

CREATE TABLE `qb_fruits` (
  `qb_fruit_id` int UNSIGNED NOT NULL,
  `qb_fruit_name` varchar(50) NOT NULL,
  `qb_fruit_price` decimal(10,2) NOT NULL,
  `qb_fruit_color` char(7) NOT NULL,
  `qb_fruit_is_available` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_fruits`
--

INSERT INTO `qb_fruits` (`qb_fruit_id`, `qb_fruit_name`, `qb_fruit_price`, `qb_fruit_color`, `qb_fruit_is_available`) VALUES
(1, 'Pineapple', 3.00, '#FFC93C', 1),
(2, 'Watermelon', 2.50, '#FF5964', 1),
(3, 'Orange', 3.00, '#FF9F1C', 1),
(4, 'Mango', 4.00, '#FFB347', 1),
(5, 'Ginger', 1.50, '#C99A4E', 1),
(6, 'Pawpaw', 3.00, '#FF8552', 1),
(7, 'Lime', 1.50, '#7BC950', 1),
(8, 'Beetroot', 2.50, '#A4243B', 1);

--

--
-- Table structure for table `qb_juice_mixes`
--

CREATE TABLE `qb_juice_mixes` (
  `qb_mix_id` int UNSIGNED NOT NULL,
  `qb_mix_user_id` int UNSIGNED DEFAULT NULL,
  `qb_mix_name` varchar(40) NOT NULL,
  `qb_mix_fruit_ids` varchar(30) NOT NULL,
  `qb_mix_sweetness` enum('none','less','normal','extra') NOT NULL DEFAULT 'normal',
  `qb_mix_ice` enum('none','light','regular') NOT NULL DEFAULT 'regular',
  `qb_mix_size` enum('regular','large') NOT NULL DEFAULT 'regular',
  `qb_mix_is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `qb_mix_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_juice_mixes`
--

INSERT INTO `qb_juice_mixes` (`qb_mix_id`, `qb_mix_user_id`, `qb_mix_name`, `qb_mix_fruit_ids`, `qb_mix_sweetness`, `qb_mix_ice`, `qb_mix_size`, `qb_mix_is_featured`, `qb_mix_created_at`) VALUES
(1, NULL, 'Tropical Sunrise', '1,3,4', 'normal', 'regular', 'regular', 1, '2026-11-30 21:53:37'),
(2, NULL, 'Red Zinger', '2,5,7', 'normal', 'regular', 'regular', 1, '2026-11-30 21:53:37'),
(3, NULL, 'Zesty Kick', '1,5,7', 'normal', 'regular', 'regular', 1, '2026-11-30 21:53:37');

--

--
-- Table structure for table `qb_orders`
--

CREATE TABLE `qb_orders` (
  `qb_order_id` int UNSIGNED NOT NULL,
  `qb_order_user_id` int UNSIGNED NOT NULL,
  `qb_order_type` enum('pickup','delivery') NOT NULL,
  `qb_order_status` enum('received','preparing','ready','on_the_way','completed','cancelled') NOT NULL DEFAULT 'received',
  `qb_order_phone` varchar(20) NOT NULL,
  `qb_order_delivery_address` varchar(255) DEFAULT NULL,
  `qb_order_notes` varchar(255) DEFAULT NULL,
  `qb_order_delivery_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `qb_order_discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `qb_order_points_used` int UNSIGNED NOT NULL DEFAULT '0',
  `qb_order_total` decimal(10,2) NOT NULL,
  `qb_order_payment_method` enum('cash','online') NOT NULL DEFAULT 'cash',
  `qb_order_paid` tinyint(1) NOT NULL DEFAULT '0',
  `qb_order_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_orders`
--

INSERT INTO `qb_orders` (`qb_order_id`, `qb_order_user_id`, `qb_order_type`, `qb_order_status`, `qb_order_phone`, `qb_order_delivery_address`, `qb_order_notes`, `qb_order_delivery_fee`, `qb_order_discount`, `qb_order_points_used`, `qb_order_total`, `qb_order_payment_method`, `qb_order_paid`, `qb_order_created_at`) VALUES
(1, 1, 'delivery', 'completed', '+233266258712', '1 University Avenue', 'No ice', 45.00, 0.00, 0, 60.50, 'cash', 0, '2026-12-01 22:31:44'),
(2, 1, 'delivery', 'completed', '+233266258712', '1 University Avenue', 'Extra Ice', 45.00, 0.00, 0, 110.00, 'online', 1, '2026-12-10 18:21:44'),
(3, 1, 'delivery', 'completed', '+233266258712', '1 University Avenue', NULL, 45.00, 0.00, 0, 73.00, 'online', 1, '2026-12-12 14:48:48'),
(4, 1, 'pickup', 'completed', '+233266258712', NULL, NULL, 0.00, 0.00, 0, 28.00, 'online', 1, '2026-12-13 03:14:50');

--

--
-- Table structure for table `qb_order_items`
--

CREATE TABLE `qb_order_items` (
  `qb_item_id` int UNSIGNED NOT NULL,
  `qb_item_order_id` int UNSIGNED NOT NULL,
  `qb_item_product_id` int UNSIGNED DEFAULT NULL,
  `qb_item_name` varchar(120) NOT NULL,
  `qb_item_price` decimal(10,2) NOT NULL,
  `qb_item_quantity` int UNSIGNED NOT NULL,
  `qb_item_subtotal` decimal(10,2) NOT NULL,
  `qb_item_type` enum('product','juice','combo') NOT NULL DEFAULT 'product',
  `qb_item_details` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_order_items`
--

INSERT INTO `qb_order_items` (`qb_item_id`, `qb_item_order_id`, `qb_item_product_id`, `qb_item_name`, `qb_item_price`, `qb_item_quantity`, `qb_item_subtotal`, `qb_item_type`, `qb_item_details`) VALUES
(1, 1, NULL, 'Juice Mix: Tropical Sunrise', 15.50, 1, 15.50, 'juice', 'Pineapple + Mango + Beetroot · Normal · Regular ice · Regular'),
(2, 2, NULL, 'Juice Mix: My Blend', 14.00, 1, 14.00, 'juice', 'Pineapple + Watermelon + Beetroot · Extra sweet · Regular ice · Regular'),
(3, 2, 4, 'Sausage Kebab', 20.00, 1, 20.00, 'product', 'Heat: Medium'),
(4, 2, 6, 'Fresh Fruit Juice', 14.00, 1, 14.00, 'product', NULL),
(5, 2, NULL, 'Juice Mix: My Blend', 17.00, 1, 17.00, 'juice', 'Ginger + Pawpaw + Lime · Normal · Regular ice · Large'),
(6, 3, NULL, 'Combo: Corn Dog + Juice', 28.00, 1, 28.00, 'combo', 'Corn Dog, Fresh Fruit Juice'),
(7, 4, NULL, 'Combo: Corn Dog + Juice', 28.00, 1, 28.00, 'combo', 'Corn Dog, Fresh Fruit Juice');

--

--
-- Table structure for table `qb_payments`
--

CREATE TABLE `qb_payments` (
  `qb_payment_id` int UNSIGNED NOT NULL,
  `qb_payment_user_id` int UNSIGNED NOT NULL,
  `qb_payment_type` enum('order','booking') NOT NULL,
  `qb_payment_target_id` int UNSIGNED NOT NULL,
  `qb_payment_reference` varchar(64) NOT NULL,
  `qb_payment_amount` decimal(10,2) NOT NULL,
  `qb_payment_status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `qb_payment_channel` varchar(30) DEFAULT NULL,
  `qb_payment_paid_at` datetime DEFAULT NULL,
  `qb_payment_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_payments`
--

INSERT INTO `qb_payments` (`qb_payment_id`, `qb_payment_user_id`, `qb_payment_type`, `qb_payment_target_id`, `qb_payment_reference`, `qb_payment_amount`, `qb_payment_status`, `qb_payment_channel`, `qb_payment_paid_at`, `qb_payment_created_at`) VALUES
(1, 1, 'order', 3, 'QBO3-3cdddbc07cdd', 73.00, 'success', 'mobile_money', '2026-12-12 14:49:12', '2026-12-12 14:48:48'),
(2, 1, 'order', 2, 'QBO2-603d38388de1', 110.00, 'success', 'mobile_money', '2026-12-12 15:36:23', '2026-12-12 15:36:11'),
(3, 1, 'order', 4, 'QBO4-fe91c64c2fdd', 28.00, 'success', 'mobile_money', '2026-12-13 03:15:10', '2026-12-13 03:14:50');

--

--
-- Table structure for table `qb_products`
--

CREATE TABLE `qb_products` (
  `qb_product_id` int UNSIGNED NOT NULL,
  `qb_product_name` varchar(120) NOT NULL,
  `qb_product_description` text,
  `qb_product_price` decimal(10,2) NOT NULL,
  `qb_product_category` varchar(50) NOT NULL,
  `qb_product_is_available` tinyint(1) NOT NULL DEFAULT '1',
  `qb_product_image` varchar(255) DEFAULT NULL,
  `qb_product_has_heat` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_products`
--

INSERT INTO `qb_products` (`qb_product_id`, `qb_product_name`, `qb_product_description`, `qb_product_price`, `qb_product_category`, `qb_product_is_available`, `qb_product_image`, `qb_product_has_heat`) VALUES
(1, 'Kelewele', 'Spiced, golden fried plantain cubes.', 15.00, 'Snacks', 1, '50c14b6d9194631f.jpg', 1),
(2, 'Kosua ne Meko', 'Boiled eggs served with pepper sauce.', 12.00, 'Snacks', 1, 'aeb39611a78d594b.jpg', 1),
(3, 'Corn Dog', 'Crispy battered sausage on a stick.', 18.00, 'Snacks', 1, '15386d27b756396a.jpg', 0),
(4, 'Sausage Kebab', 'Grilled sausage skewers with spice.', 20.00, 'Grills', 1, 'e28bf573de7dcab4.jpg', 1),
(5, 'Kaklo', 'Sweet, crispy plantain fritters.', 10.00, 'Snacks', 1, '192833d3b78bd0b8.jpg', 0),
(6, 'Fresh Fruit Juice', 'Freshly squeezed, no preservatives.', 14.00, 'Drinks', 1, '4abc06e4503e7b2d.jpg', 0);

--

--
-- Table structure for table `qb_users`
--

CREATE TABLE `qb_users` (
  `qb_user_id` int UNSIGNED NOT NULL,
  `qb_user_name` varchar(100) NOT NULL,
  `qb_user_email` varchar(150) NOT NULL,
  `qb_user_phone` varchar(20) DEFAULT NULL,
  `qb_user_password_hash` varchar(255) NOT NULL,
  `qb_user_role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `qb_user_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `qb_users`
--

INSERT INTO `qb_users` (`qb_user_id`, `qb_user_name`, `qb_user_email`, `qb_user_phone`, `qb_user_password_hash`, `qb_user_role`, `qb_user_created_at`) VALUES
(1, 'Nana Akua', 'nanaakuaoduraaamponsah@gmail.com', '+233266258712', '$2y$10$cFfd1izHRt1IcQ8Brzac6O5iFcR247gMa5jNXETuDrx.RIdUjKJKK', 'customer', '2026-12-01 22:28:08'),
(2, 'Admin QB', 'admin@quickbites.com', '+233266258712', '$2y$10$sk7JQg8obOUVJh/o2LExPO6qDOJHB/tOoZXBJZZRYEDclQRTQ1WSi', 'admin', '2026-12-10 17:48:16');

-- --------------------------------------------------------

--
-- Indexes for dumped tables
--

--
-- Indexes for table `qb_booking_items`
--
ALTER TABLE `qb_booking_items`
  ADD PRIMARY KEY (`qb_bitem_id`),
  ADD KEY `fk_qb_bitem_booking` (`qb_bitem_booking_id`),
  ADD KEY `fk_qb_bitem_product` (`qb_bitem_product_id`);

--
-- Indexes for table `qb_combos`
--
ALTER TABLE `qb_combos`
  ADD PRIMARY KEY (`qb_combo_id`);

--
-- Indexes for table `qb_combo_items`
--
ALTER TABLE `qb_combo_items`
  ADD PRIMARY KEY (`qb_citem_id`),
  ADD KEY `fk_qb_citem_combo` (`qb_citem_combo_id`),
  ADD KEY `fk_qb_citem_product` (`qb_citem_product_id`);

--
-- Indexes for table `qb_event_bookings`
--
ALTER TABLE `qb_event_bookings`
  ADD PRIMARY KEY (`qb_booking_id`),
  ADD KEY `fk_qb_booking_user` (`qb_booking_user_id`);

--
-- Indexes for table `qb_fruits`
--
ALTER TABLE `qb_fruits`
  ADD PRIMARY KEY (`qb_fruit_id`);

--
-- Indexes for table `qb_juice_mixes`
--
ALTER TABLE `qb_juice_mixes`
  ADD PRIMARY KEY (`qb_mix_id`),
  ADD KEY `fk_qb_mix_user` (`qb_mix_user_id`);

--
-- Indexes for table `qb_orders`
--
ALTER TABLE `qb_orders`
  ADD PRIMARY KEY (`qb_order_id`),
  ADD KEY `fk_qb_order_user` (`qb_order_user_id`);

--
-- Indexes for table `qb_order_items`
--
ALTER TABLE `qb_order_items`
  ADD PRIMARY KEY (`qb_item_id`),
  ADD KEY `fk_qb_item_order` (`qb_item_order_id`),
  ADD KEY `fk_qb_item_product` (`qb_item_product_id`);

--
-- Indexes for table `qb_payments`
--
ALTER TABLE `qb_payments`
  ADD PRIMARY KEY (`qb_payment_id`),
  ADD UNIQUE KEY `uq_qb_payment_reference` (`qb_payment_reference`),
  ADD KEY `idx_qb_payment_target` (`qb_payment_type`,`qb_payment_target_id`),
  ADD KEY `fk_qb_payment_user` (`qb_payment_user_id`);

--
-- Indexes for table `qb_products`
--
ALTER TABLE `qb_products`
  ADD PRIMARY KEY (`qb_product_id`);

--
-- Indexes for table `qb_users`
--
ALTER TABLE `qb_users`
  ADD PRIMARY KEY (`qb_user_id`),
  ADD UNIQUE KEY `qb_user_email` (`qb_user_email`);


--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `qb_booking_items`
--
ALTER TABLE `qb_booking_items`
  MODIFY `qb_bitem_id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qb_combos`
--
ALTER TABLE `qb_combos`
  MODIFY `qb_combo_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `qb_combo_items`
--
ALTER TABLE `qb_combo_items`
  MODIFY `qb_citem_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `qb_event_bookings`
--
ALTER TABLE `qb_event_bookings`
  MODIFY `qb_booking_id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qb_fruits`
--
ALTER TABLE `qb_fruits`
  MODIFY `qb_fruit_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `qb_juice_mixes`
--
ALTER TABLE `qb_juice_mixes`
  MODIFY `qb_mix_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `qb_orders`
--
ALTER TABLE `qb_orders`
  MODIFY `qb_order_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `qb_order_items`
--
ALTER TABLE `qb_order_items`
  MODIFY `qb_item_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `qb_payments`
--
ALTER TABLE `qb_payments`
  MODIFY `qb_payment_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `qb_products`
--
ALTER TABLE `qb_products`
  MODIFY `qb_product_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `qb_users`
--
ALTER TABLE `qb_users`
  MODIFY `qb_user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


--
-- Constraints for dumped tables
--

--
-- Constraints for table `qb_booking_items`
--
ALTER TABLE `qb_booking_items`
  ADD CONSTRAINT `fk_qb_bitem_booking` FOREIGN KEY (`qb_bitem_booking_id`) REFERENCES `qb_event_bookings` (`qb_booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_qb_bitem_product` FOREIGN KEY (`qb_bitem_product_id`) REFERENCES `qb_products` (`qb_product_id`);

--
-- Constraints for table `qb_combo_items`
--
ALTER TABLE `qb_combo_items`
  ADD CONSTRAINT `fk_qb_citem_combo` FOREIGN KEY (`qb_citem_combo_id`) REFERENCES `qb_combos` (`qb_combo_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_qb_citem_product` FOREIGN KEY (`qb_citem_product_id`) REFERENCES `qb_products` (`qb_product_id`);

--
-- Constraints for table `qb_event_bookings`
--
ALTER TABLE `qb_event_bookings`
  ADD CONSTRAINT `fk_qb_booking_user` FOREIGN KEY (`qb_booking_user_id`) REFERENCES `qb_users` (`qb_user_id`);

--
-- Constraints for table `qb_juice_mixes`
--
ALTER TABLE `qb_juice_mixes`
  ADD CONSTRAINT `fk_qb_mix_user` FOREIGN KEY (`qb_mix_user_id`) REFERENCES `qb_users` (`qb_user_id`) ON DELETE CASCADE;

--
-- Constraints for table `qb_orders`
--
ALTER TABLE `qb_orders`
  ADD CONSTRAINT `fk_qb_order_user` FOREIGN KEY (`qb_order_user_id`) REFERENCES `qb_users` (`qb_user_id`);

--
-- Constraints for table `qb_order_items`
--
ALTER TABLE `qb_order_items`
  ADD CONSTRAINT `fk_qb_item_order` FOREIGN KEY (`qb_item_order_id`) REFERENCES `qb_orders` (`qb_order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_qb_item_product` FOREIGN KEY (`qb_item_product_id`) REFERENCES `qb_products` (`qb_product_id`);

--
-- Constraints for table `qb_payments`
--
ALTER TABLE `qb_payments`
  ADD CONSTRAINT `fk_qb_payment_user` FOREIGN KEY (`qb_payment_user_id`) REFERENCES `qb_users` (`qb_user_id`);


COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
