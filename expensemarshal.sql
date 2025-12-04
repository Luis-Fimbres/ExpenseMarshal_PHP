-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 06:19 AM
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
-- Database: `expensemarshal`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(72) NOT NULL,
  `type` varchar(72) NOT NULL,
  `balance` decimal(15,2) NOT NULL,
  `created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `attachment_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `file_info` varchar(500) DEFAULT NULL,
  `upload_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `budgets`
--

CREATE TABLE `budgets` (
  `budget_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `month_num` int(11) DEFAULT NULL,
  `year_num` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(72) NOT NULL,
  `type` enum('expense','income') DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `user_id`, `name`, `type`, `parent_id`) VALUES
(108, 1, 'House Services', 'expense', NULL),
(109, 1, 'Online Services', 'expense', NULL),
(110, 1, 'Trips', 'expense', NULL),
(111, 1, 'School', 'expense', NULL),
(112, 1, 'Extras', 'expense', NULL),
(113, 1, 'Water', 'expense', 108),
(114, 1, 'Light', 'expense', 108),
(115, 1, 'Rent', 'expense', 108),
(116, 1, 'Netflix', 'expense', 109),
(117, 1, 'Prime Video', 'expense', 109),
(118, 1, 'Spotify', 'expense', 109),
(119, 1, 'GDL (June 2022)', 'expense', 110),
(120, 1, 'El Paso (April 2024)', 'expense', 110),
(122, 1, 'Phoenix (Dec 2021)', 'expense', 110),
(123, 1, 'Puebla (Ago 2018)', 'expense', 110),
(124, 1, 'Materials', 'expense', 111),
(125, 1, 'Tuition', 'expense', 111),
(126, 1, 'Other', 'expense', 111),
(128, 1, 'Mercado Libre', 'expense', 112),
(129, 1, 'House', 'expense', NULL),
(130, 1, 'Groceries', 'expense', 129);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `account_id` int(11) DEFAULT NULL,
  `total` decimal(15,2) NOT NULL,
  `type` enum('expense','income') DEFAULT NULL,
  `small_description` varchar(500) DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `user_id`, `account_id`, `total`, `type`, `small_description`, `transaction_date`, `created`) VALUES
(1, 1, NULL, 12.99, NULL, 'Payment', '2025-12-01', '2025-12-01 15:05:18'),
(4, 1, NULL, 360.99, NULL, 'Car repair payment', '2025-12-01', '2025-12-01 15:15:33'),
(29, 1, NULL, 120.99, NULL, 'Gas on the way there', '2025-12-01', '2025-12-01 18:30:57'),
(30, 1, NULL, 999.99, NULL, 'Airplane Tickets', '2025-12-01', '2025-12-01 18:32:34'),
(37, 1, NULL, 200.00, NULL, 'Past Payment', '2025-06-02', '2025-12-01 19:59:32'),
(38, 1, NULL, 500.00, NULL, 'Airplane Tickets 2', '2025-12-01', '2025-12-01 22:51:55'),
(41, 1, NULL, 250.00, NULL, 'Test', '2023-02-01', '2025-12-02 21:33:04'),
(48, 1, NULL, 120.00, NULL, 'Testing another test', '2025-12-01', '2025-12-03 11:30:40'),
(49, 1, NULL, 120.00, NULL, '123', '2025-12-03', '2025-12-03 11:43:32'),
(52, 1, NULL, 8000.00, NULL, 'Big payment', '2025-12-01', '2025-12-03 19:54:22'),
(59, 1, NULL, 120.00, NULL, 'Notebooks for school', '2025-11-08', '2025-12-03 20:58:43'),
(60, 1, NULL, 2000.00, NULL, 'Junior Tuition Payment', '2025-08-04', '2025-12-03 21:00:01'),
(61, 1, NULL, 200.00, NULL, 'Alsuper', '2025-11-29', '2025-12-03 21:01:20'),
(62, 1, NULL, 500.00, NULL, 'Alsuper', '2025-12-02', '2025-12-03 21:01:55');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_categories`
--

CREATE TABLE `transaction_categories` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `amount` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_categories`
--

INSERT INTO `transaction_categories` (`id`, `transaction_id`, `category_id`, `amount`) VALUES
(37, 59, 124, 120.00),
(38, 60, 125, 2000.00),
(39, 61, 130, 200.00),
(40, 62, 130, 500.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(32) NOT NULL,
  `email` varchar(80) DEFAULT NULL,
  `name` varchar(72) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `file` varchar(30) NOT NULL DEFAULT 'default.png',
  `created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `email`, `name`, `user_password`, `file`, `created`) VALUES
(1, 'fimbres', '2016.lafg@gmail.com', 'Luis Alberto Fimbres Garcia', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 'default.png', '2025-11-24 17:44:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`attachment_id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- Indexes for table `budgets`
--
ALTER TABLE `budgets`
  ADD PRIMARY KEY (`budget_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `account_id` (`account_id`);

--
-- Indexes for table `transaction_categories`
--
ALTER TABLE `transaction_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `attachment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budgets`
--
ALTER TABLE `budgets`
  MODIFY `budget_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `transaction_categories`
--
ALTER TABLE `transaction_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE CASCADE;

--
-- Constraints for table `budgets`
--
ALTER TABLE `budgets`
  ADD CONSTRAINT `budgets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `budgets_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `categories_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`account_id`);

--
-- Constraints for table `transaction_categories`
--
ALTER TABLE `transaction_categories`
  ADD CONSTRAINT `transaction_categories_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
