-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2023 at 05:43 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gso_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `property_id` varchar(255) NOT NULL,
  `cat_name` varchar(255) NOT NULL,
  `cat_code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `property_id`, `cat_name`, `cat_code`, `created_at`, `updated_at`) VALUES
(1, '3', 'Land', '01', NULL, NULL),
(2, '3', 'Land Improvements', '02', NULL, NULL),
(3, '3', 'Infrastructure Assets', '03', NULL, NULL),
(4, '3', 'Buildings and Other Structures', '04', NULL, NULL),
(5, '3', 'Machinery and Equipment', '05', NULL, NULL),
(6, '3', 'Transportation Equipment', '06', NULL, NULL),
(7, '3', 'Furniture, Fixtures and Books', '07', NULL, NULL),
(8, '3', 'Leased Assets', '08', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(10) UNSIGNED NOT NULL,
  `item_description` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `item_description`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Laptop', NULL, NULL, NULL),
(5, 'Payloader', NULL, NULL, NULL),
(7, 'Emergency Electronic Device', NULL, NULL, NULL),
(8, 'Projector', NULL, NULL, NULL),
(9, 'Aerial Drone', NULL, NULL, NULL),
(10, 'Mini Dumptruck', NULL, NULL, NULL),
(11, 'Movable Steel Goal', NULL, NULL, NULL),
(12, 'Desktop Computer', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2023_02_18_235635_create_users_table', 1),
(3, '2023_02_20_143119_create_items_table', 2),
(4, '2023_02_20_151855_create_items_table', 3),
(5, '2023_02_21_153127_create_offices_table', 4),
(6, '2023_02_21_162717_create_offices_table', 5),
(7, '2023_02_21_220753_create_offices_table', 6),
(8, '2023_02_21_222746_create_officers_table', 7),
(9, '2023_02_21_222746_create_offices_table', 8),
(10, '2023_02_24_100353_create_categories_table', 8),
(11, '2023_02_24_143317_create_categories_table', 9),
(12, '2023_02_25_030253_create_properties_table', 10),
(13, '2023_02_25_055328_create_purchases_table', 11),
(14, '2023_02_26_003236_create_purchases_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `offices`
--

CREATE TABLE `offices` (
  `id` int(10) UNSIGNED NOT NULL,
  `office_code` varchar(255) NOT NULL,
  `office_name` varchar(255) NOT NULL,
  `abbreviation` varchar(255) NOT NULL,
  `office_officer` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offices`
--

INSERT INTO `offices` (`id`, `office_code`, `office_name`, `abbreviation`, `office_officer`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '1011', 'Mayor\'s Office', 'MO', 'ERNIE T. UY, RN, JD', NULL, '2023-02-25 17:29:20', '2023-06-13 22:52:16'),
(2, '1021', 'Sangguniang Bayan', 'SB', 'JENIFER PAPILLERAS', NULL, '2023-02-25 17:30:16', '2023-06-13 23:18:49'),
(3, '1041', 'Municipal Planning and Development Coordinator', 'MPDC', 'ENGR. BRIAN AUSEJO', NULL, '2023-02-25 17:31:09', '2023-02-25 17:31:09'),
(4, '1051', 'Local Civil Registrar', 'LCR', 'CATALINA L. GARCES', NULL, '2023-02-25 17:32:06', '2023-02-25 17:32:06'),
(5, '1061', 'General Services Office', 'GSO', 'LUCRECIA C. NICOLAS', NULL, '2023-02-25 17:32:50', '2023-06-13 23:18:33'),
(6, '1081', 'Accounting Office', 'AO', 'KAREN JEAN A. LOBOS', NULL, '2023-06-13 22:50:44', '2023-06-13 22:58:09'),
(7, '8751', 'Municipal Engineering Office', 'MEO', 'ENGR. ROBERT J. ASKIN', NULL, '2023-06-13 23:08:51', '2023-06-13 23:08:51'),
(8, '4411', 'Rural Health Unit', 'RHU', 'DR. ERNEST T. UY', NULL, '2023-06-13 23:09:45', '2023-06-13 23:09:45'),
(9, '7611', 'Municipal Social Welfare Department Office', 'MSDWO', 'MELBA R. ABRIL', NULL, '2023-06-13 23:11:22', '2023-06-13 23:14:39'),
(10, '8711', 'Municipal Agriculture Office', 'MAO', 'LELANIE MALACAPAY', NULL, '2023-06-13 23:12:31', '2023-06-13 23:12:56'),
(11, '1091', 'Municipal Treasurer\'s Office', 'MTO', 'JANET T. GIGATARAS', NULL, '2023-06-13 23:15:15', '2023-06-13 23:15:15'),
(12, '8814', 'Mabinay Spring Resort', 'MSR', 'APPLE LORRAINE M. FUTALAN', NULL, '2023-06-13 23:15:53', '2023-06-13 23:15:53'),
(13, '1101', 'Municipal Assessor\'s Office', 'MAO', 'BERNADETH T. GUANZON', NULL, '2023-06-13 23:16:42', '2023-06-13 23:16:42'),
(14, '1158', 'Municipal Trial Court', 'MTC', 'HAZEL F. VILLEGAS', NULL, '2023-06-13 23:17:38', '2023-06-13 23:17:38'),
(15, '1071', 'Municipal Budget Office', 'MBO', 'MARY ANN Y. ACASO', NULL, '2023-06-13 23:20:33', '2023-06-13 23:20:33'),
(16, '8815', 'Hotel and Terminal Complex', 'HTC', 'RENALYN M. TAN', NULL, '2023-06-13 23:24:02', '2023-06-13 23:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(10) UNSIGNED NOT NULL,
  `property_id` varchar(255) NOT NULL,
  `category_id` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `account_title` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `property_id`, `category_id`, `account_number`, `account_title`, `code`, `description`, `created_at`, `updated_at`) VALUES
(1, '3', '05', '1-07-05-010', 'Machinery', '010', 'Df, fg, gh', '2023-02-24 21:01:48', '2023-07-14 17:43:40'),
(2, '3', '05', '1-07-05-020', 'Office equipment', '020', 'Photocopying machine, air conditioning units, Information and Communication Technology', '2023-02-24 21:02:55', '2023-07-14 17:45:06'),
(3, '3', '05', '1-07-05-022', 'Accumulated impairment lossess', '022', '', '2023-02-24 21:04:36', '2023-02-24 21:04:36'),
(4, '3', '06', '1-07-06-010', 'Motor vehicles', '010', '', '2023-02-24 21:06:02', '2023-02-24 21:06:02'),
(5, '3', '06', '1-07-06-011', 'Accumulated depreciation- motor vehicles', '011', '', '2023-02-24 21:07:40', '2023-02-24 21:07:40'),
(6, '3', '06', '1-07-06-012', 'Accumulated depreciasion - motorcycle vehicles', '012', '', '2023-02-24 21:08:43', '2023-02-24 21:08:43'),
(7, '3', '01', '1-07-01-010', 'Land', '010', '', '2023-02-27 06:05:47', '2023-02-27 06:05:47'),
(8, '3', '01', '1-07-01-011', 'Accumulated impairment lossess', '011', '', '2023-02-27 06:06:22', '2023-02-27 06:06:22'),
(9, '3', '02', '1-07-02-010', 'Aquaculture structures', '010', '', '2023-02-27 06:07:28', '2023-02-27 06:07:28'),
(10, '3', '02', '1-07-02-011', 'Accumulated depreciation', '011', '', '2023-02-27 06:08:40', '2023-02-27 06:08:40'),
(11, '3', '03', '1-07-03-010', 'Road networks', '010', '', '2023-02-27 06:09:47', '2023-02-27 06:09:47'),
(12, '3', '03', '1-07-03-011', 'Accumulated Depreciation - Road Networks', '011', '', '2023-02-27 06:10:56', '2023-02-27 06:10:56'),
(13, '3', '04', '1-07-04-010', 'Buildings', '010', '', '2023-02-27 06:11:41', '2023-02-27 06:11:41'),
(14, '3', '04', '1-07-04-011', 'Accumulated depreciation - buildings', '011', '', '2023-02-27 06:12:25', '2023-02-27 06:12:25'),
(15, '3', '07', '1-07-07-010', 'Forniture and fixtures', '010', '', '2023-02-27 06:16:10', '2023-02-27 06:16:10'),
(16, '3', '07', '1-07-07-011', 'Accumulated depreciation - forniture and fixtures', '011', '', '2023-02-27 06:16:42', '2023-02-27 06:16:42'),
(17, '3', '08', '1-07-08-010', 'Leased assets - land', '010', '', '2023-02-27 06:17:20', '2023-02-27 06:17:20'),
(18, '3', '08', '1-07-08-011', 'Accumulated impairment losses - leased assets, land', '011', '', '2023-02-27 06:18:36', '2023-02-27 06:18:36');

-- --------------------------------------------------------

--
-- Table structure for table `property`
--

CREATE TABLE `property` (
  `id` int(10) UNSIGNED NOT NULL,
  `default_code` varchar(255) NOT NULL,
  `property_code` varchar(255) NOT NULL,
  `property_name` varchar(255) NOT NULL,
  `abbreviation` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property`
--

INSERT INTO `property` (`id`, `default_code`, `property_code`, `property_name`, `abbreviation`, `created_at`, `updated_at`) VALUES
(1, '', '', 'Semi Expandable Property High Value', 'SPHV', NULL, NULL),
(2, '', '', 'Semi Expandable Property Low Value', 'SPLV', NULL, NULL),
(3, '1', '07', 'Property, Plant & Equipment', 'PPE', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(255) UNSIGNED NOT NULL,
  `property_id` varchar(255) NOT NULL,
  `categories_id` varchar(255) NOT NULL,
  `properties_id` varchar(255) NOT NULL,
  `office_id` varchar(255) NOT NULL,
  `item_id` varchar(255) NOT NULL,
  `item_descrip` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `item_number` varchar(255) NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `item_cost` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total_cost` varchar(255) NOT NULL,
  `property_no_generated` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Good Condition',
  `remarks` varchar(255) NOT NULL DEFAULT 'N/A',
  `date_acquired` varchar(255) NOT NULL,
  `date_stat` varchar(255) NOT NULL,
  `print_stat` varchar(255) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `property_id`, `categories_id`, `properties_id`, `office_id`, `item_id`, `item_descrip`, `description`, `item_number`, `serial_number`, `unit`, `item_cost`, `qty`, `total_cost`, `property_no_generated`, `status`, `remarks`, `date_acquired`, `date_stat`, `print_stat`, `created_at`, `updated_at`) VALUES
(8, '3', '05', '2', '6', '1', 'Laptop', 'Information and Communication Technology', '001', '0', 'unit', '78435', '1', '78435', '2023-07-07-05-020-001-1081', 'Good Condition', 'N/A', '2023-03-13', '2023-07-15', '1', '2023-07-14 17:47:08', '2023-07-14 17:47:08'),
(10, '3', '05', '2', '10', '1', 'Laptop', 'Information and Communication Technology', '002', '0', 'unit', '53000', '1', '53000', '2023-07-07-05-020-002-8711', 'Good Condition', 'N/A', '2023-03-13', '2023-07-15', '1', '2023-07-14 19:19:38', '2023-07-14 19:19:38'),
(12, '3', '06', '4', '7', '5', 'Payloader', 'none', '001', '0', 'unit', '4950000', '1', '4950000', '2023-07-07-06-010-001-8751', 'Good Condition', 'N/A', '2023-05-09', '2023-07-15', '1', '2023-07-14 19:34:34', '2023-07-14 19:34:34'),
(13, '3', '05', '2', '15', '1', 'Core i7 Intel', 'Information and Communication Technology', '003', '006', 'pc', '64800', '1', '64800', '2023-07-07-05-020-003-1071', 'Good Condition', 'N/A', '2023-07-05', '2023-07-15', '1', '2023-07-14 19:38:03', '2023-07-14 19:38:03'),
(14, '3', '05', '2', '8', '1', 'Core i7 10700', 'Information and Communication Technology', '004', '007', 'pc', '50495', '1', '50495', '2023-07-07-05-020-004-4411', 'Good Condition', 'N/A', '2023-07-07', '2023-07-15', '1', '2023-07-14 19:39:46', '2023-07-14 19:39:46'),
(15, '3', '06', '4', '1', '5', 'Mini Dumptruck (White)', 'NONE', '002', '002', 'pc', '2290000', '1', '2290000', '2023-07-07-06-010-002-1011', 'Good Condition', 'N/A', '2023-07-05', '2023-07-15', '1', '2023-07-14 19:42:16', '2023-07-14 19:42:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `lname`, `role`, `username`, `password`, `profile`, `remember_token`, `created_at`, `updated_at`) VALUES
(9, 'Edwin', 'Abril', 'Super Admin', 'Super Admin', '$2y$10$Y13OLgf3liElmlKraL5dB.bF/9AQbrwW7Ld3.f6aCU9rVTeUew2BC', 'profile.jpg', 'ukxROagx0D', '2023-02-20 04:22:26', '2023-02-20 04:22:26'),
(14, 'Lucrecia', 'Nicolas', 'Administrator', 'Administrator', '$2y$10$Y13OLgf3liElmlKraL5dB.bF/9AQbrwW7Ld3.f6aCU9rVTeUew2BC', '20230302125053newphoto.png', NULL, NULL, NULL),
(15, 'Gene Vieve', 'Omandac', 'Staff', 'gsostaff', '$2y$10$V8gdSX8ABJfVDsXcvbUuveb97GWkwc67CBODhu62D1q8O8M2cZQCq', '20230617020508newphoto.jpg', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `items_item_description_unique` (`item_description`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offices`
--
ALTER TABLE `offices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `offices_office_code_unique` (`office_code`),
  ADD UNIQUE KEY `offices_office_name_unique` (`office_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property`
--
ALTER TABLE `property`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `offices`
--
ALTER TABLE `offices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `property`
--
ALTER TABLE `property`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(255) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
