-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2024 at 04:07 AM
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
-- Database: `vehicle`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tb`
--

CREATE TABLE `admin_tb` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_tb`
--

INSERT INTO `admin_tb` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_tb`
--

CREATE TABLE `attendance_tb` (
  `id` int(11) NOT NULL,
  `business_id` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` enum('Present','Absent') DEFAULT 'Present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_tb`
--

INSERT INTO `attendance_tb` (`id`, `business_id`, `attendance_date`, `status`) VALUES
(1, NULL, '2024-10-17', 'Present'),
(2, 5, '2024-10-17', 'Present'),
(4, 6, '2024-10-17', 'Present'),
(5, 2, '2024-10-18', 'Present'),
(6, 3, '2024-10-19', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `breakdown`
--

CREATE TABLE `breakdown` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `breakdown`
--

INSERT INTO `breakdown` (`id`, `user_id`, `location`, `description`, `status`, `created_at`) VALUES
(3, 4, 'https://www.google.com/maps/place/Kongu+Vellalar+Matriculation+Higher+secondary+School/@10.9645757,78.065975,15z/data=!4m2!3m1!1s0x0:0x5d999053456ac41c?sa=X&ved=1t:2428&ictx=111', 'Car tire punchured', 'Completed', '2024-10-16 14:12:02'),
(4, 6, 'https://www.google.com/maps/place/Atlas+Arangam+%E0%AE%85%E0%AE%9F%E0%AF%8D%E0%AE%B2%E0%AE%B8%E0%AF%8D+%E0%AE%85%E0%AE%B0%E0%AE%99%E0%AF%8D%E0%AE%95%E0%AE%AE%E0%AF%8D/@10.9790859,78.0241366,14z/data=!4m14!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2s', 'My car is troubling to start.', 'Completed', '2024-10-16 14:31:58'),
(5, 1, 'https://www.google.com/maps/place/Thinnappa+Theatre/@10.9630643,78.0754835,19z/data=!4m8!3m7!1s0x3baa2fae34b3bf3d:0xd59fbc308202020d!8m2!3d10.9629387!4d78.0757584!9m1!1b1!16s%2Fg%2F1tfdbxc2?entry=ttu&g_ep=EgoyMDI0MTAwOS4wIKXMDSoASAFQAw%3D%3D', 'I have no petrol in my bike', 'Pending', '2024-10-16 15:56:08'),
(6, 1, 'https://www.google.com/maps/place/Dolphin+Dhaba/@10.9871494,78.0599118,17.34z/data=!4m15!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2sKarur,+Tamil+Nadu!3b1!8m2!3d10.9600778!4d78.0766036!16zL20vMDN4azJx!3m5!1s0x3baa2ef61b74ec69:0x5cc6def44cc8aa64!8m2!', 'i', 'Completed', '2024-10-17 03:27:08'),
(7, 7, 'https://www.google.com/maps/place/Atlas+Arangam/@10.9790859,78.0241366,14z/data=!4m15!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2sKarur,+Tamil+Nadu!3b1!8m2!3d10.9600778!4d78.0766036!16zL20vMDN4azJx!3m5!1s0x3baa2ef53b63da41:0x89daa13073d929a7!8m2!3d1', 'Bike Brake Failed. I am in near the Atlas Arangam', 'Completed', '2024-10-17 06:18:59'),
(8, 7, 'inside busstand', 'bike punchar', 'Completed', '2024-10-17 06:29:55'),
(9, 6, 'https://www.google.com/maps/place/Kongu+Vellalar+Matriculation+Higher+secondary+School/@10.9645757,78.065975,15z/data=!4m2!3m1!1s0x0:0x5d999053456ac41c?sa=X&ved=1t:2428&ictx=111', 'My car is breakdown', 'Pending', '2024-10-19 06:07:00'),
(10, 3, 'https://www.google.com/maps/place/Atlas+Arangam/@10.9790859,78.0241366,14z/data=!4m15!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2sKarur,+Tamil+Nadu!3b1!8m2!3d10.9600778!4d78.0766036!16zL20vMDN4azJx!3m5!1s0x3baa2ef53b63da41:0x89daa13073d929a7!8m2!3d1', 'high fuel', 'Completed', '2024-10-20 13:33:19'),
(11, 1, 'https://www.google.com/maps/place/Thinnappa+Theatre/@10.9630643,78.0754835,19z/data=!4m8!3m7!1s0x3baa2fae34b3bf3d:0xd59fbc308202020d!8m2!3d10.9629387!4d78.0757584!9m1!1b1!16s%2Fg%2F1tfdbxc2?entry=ttu&g_ep=EgoyMDI0MTAwOS4wIKXMDSoASAFQAw%3D%3D', 'Engine not starting.', 'Pending', '2024-10-20 13:42:11');

-- --------------------------------------------------------

--
-- Table structure for table `breakdowns`
--

CREATE TABLE `breakdowns` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `business_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `breakdowns`
--

INSERT INTO `breakdowns` (`id`, `user_id`, `location`, `description`, `status`, `created_at`, `business_id`) VALUES
(1, 1, 'https://www.google.com/maps/place/Thinnappa+Theatre/@10.9630643,78.0754835,19z/data=!4m8!3m7!1s0x3baa2fae34b3bf3d:0xd59fbc308202020d!8m2!3d10.9629387!4d78.0757584!9m1!1b1!16s%2Fg%2F1tfdbxc2?entry=ttu&g_ep=EgoyMDI0MTAwOS4wIKXMDSoASAFQAw%3D%3D', 'I have an breakdown here.', 'Completed', '2024-10-12 07:06:36', NULL),
(5, 3, 'https://www.google.com/maps/place/Atlas+Arangam+%E0%AE%85%E0%AE%9F%E0%AF%8D%E0%AE%B2%E0%AE%B8%E0%AF%8D+%E0%AE%85%E0%AE%B0%E0%AE%99%E0%AF%8D%E0%AE%95%E0%AE%AE%E0%AF%8D/@10.9790859,78.0241366,14z/data=!4m14!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2s', 'udhfliHLFI', 'Completed', '2024-10-12 08:20:38', NULL),
(6, 4, 'https://www.google.com/maps/place/Dolphin+Dhaba/@10.9871494,78.0599118,17.34z/data=!4m15!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2sKarur,+Tamil+Nadu!3b1!8m2!3d10.9600778!4d78.0766036!16zL20vMDN4azJx!3m5!1s0x3baa2ef61b74ec69:0x5cc6def44cc8aa64!8m2!', 'My car does not have Fuel.', 'Completed', '2024-10-12 08:51:07', NULL),
(7, 5, 'https://www.google.com/maps/place/Kongu+Vellalar+Matriculation+Higher+secondary+School/@10.9645757,78.065975,15z/data=!4m2!3m1!1s0x0:0x5d999053456ac41c?sa=X&ved=1t:2428&ictx=111', 'My bike was not Starting.', 'Completed', '2024-10-12 14:59:56', NULL),
(8, 1, 'https://www.google.com/maps/place/Atlas+Arangam+%E0%AE%85%E0%AE%9F%E0%AF%8D%E0%AE%B2%E0%AE%B8%E0%AF%8D+%E0%AE%85%E0%AE%B0%E0%AE%99%E0%AF%8D%E0%AE%95%E0%AE%AE%E0%AF%8D/@10.9790859,78.0241366,14z/data=!4m14!1m8!3m7!1s0x3baa2f072495398f:0x947cfc7a1f7d9f1b!2s', 'I have a car breakdown', 'Completed', '2024-10-14 10:21:34', 1);

-- --------------------------------------------------------

--
-- Table structure for table `businessrequest`
--

CREATE TABLE `businessrequest` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `company` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `businessrequest`
--

INSERT INTO `businessrequest` (`id`, `name`, `company`, `email`, `phone`, `text`) VALUES
(1, 'Henry', 'Henry Service Center', 'henry@gmail.com', '9987674508', 'I want more salary or else I will leave from your company.'),
(3, 'RDJ', 'Rb Service Centre', 'rdj@gmail.com', '8877669944', 'I am your New company partner. I hope I will do my best.'),
(4, 'Thomas Shelby', 'Shelby Brothers Limited', 'tom@gmail.com', '8345321277', 'By the order of the Peaky Blinders'),
(5, 'Henry Cavill', 'Henry Service Center', 'henry@gmail.com', '8248969617', 'Kindly increase my salary.'),
(6, 'Ed Sheeran', 'Ed Sheeran & Co', 'edsheeran@gmail.com', '8989009898', 'Thanks For partnered me with your company '),
(7, 'Henry Cavill', 'Henry Service Center', 'henry@gmail.com', '7873409867', 'i want salary');

-- --------------------------------------------------------

--
-- Table structure for table `business_tb`
--

CREATE TABLE `business_tb` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `company` varchar(70) NOT NULL,
  `username` varchar(50) NOT NULL,
  `idno` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `business_tb`
--

INSERT INTO `business_tb` (`id`, `name`, `company`, `username`, `idno`, `email`, `password`, `phone`, `address`) VALUES
(1, 'Roshan', 'KGA Service Center', 'roshan', '1', 'roshan@gmail.com', 'roshan', '7335018155', '64, New Street, Karur'),
(2, 'Henry', 'Henry', 'henry', '2', 'henry@gmail.com', 'henry', '9987674508', '77, Ravi Street, Karur'),
(3, 'RDJ', 'Rb Service Centre', 'rdj', '3', 'rdj@gmail.com', 'rdj', '8877669944', '34, Segunthapuram, Karur'),
(4, 'Cillian Murphy', 'Cillian Auto Care', 'cillianmurphy', '4', 'cillianmurphy@gmail.com', 'cillianmurphy', '8989009898', '12A, Ramakrishnapuram, Karur.'),
(5, 'Ed Sheeran', 'Ed Sheeran & Co', 'edsheeran', '5', 'edsheeran@gmail.com', 'edsheeran', '8838909087', '45G, Vadivel Nagar, Karur'),
(6, 'Santhosh', 'SS Service & Mechanic Center', 'santhosh', '5', 'santhosh@gmail.com', 'santhosh', '8767660912', '65A, 80 Feet Street Road, Karur');

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`id`, `name`, `email`, `phone`, `text`) VALUES
(1, 'ABISHEK S', 'abishekcs170604@gmail.com', '8248969617', 'Example For trying'),
(2, 'Thomas Shelby', 'thomas@gmail.com', '8845321245', 'By the order of Peaky Blinders'),
(3, 'Yukesh raja', 'yukeshking@gmail.com', '9988776655', 'I have heard about this page.'),
(4, 'Malan', 'malan@gmail.com', '7878909089', 'I visisted this page');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `business_id` int(11) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `business_id`, `feedback`, `rating`, `created_at`) VALUES
(1, 1, 4, 'This company reached fast and rectified all the problems in my bike.', 4, '2024-10-18 14:17:26'),
(7, 3, 2, 'They provide fast service', 4, '2024-10-18 14:39:37'),
(8, 6, 3, 'They provide wide range of Services. Thanks for that.', 4, '2024-10-18 14:40:48'),
(9, 3, 3, 'Your Work Excellent.', 5, '2024-10-19 06:59:28');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `breakdown_id` int(11) DEFAULT NULL,
  `payment_status` enum('Pending','Paid') DEFAULT 'Pending',
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_amount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `breakdown_id`, `payment_status`, `amount`, `payment_date`, `payment_amount`) VALUES
(1, 3, NULL, 'Paid', 200.00, '2024-10-16 14:09:22', 50.00),
(2, 4, NULL, 'Paid', 200.00, '2024-10-16 14:17:23', 50.00),
(4, NULL, 4, 'Paid', NULL, '2024-10-16 14:32:03', 50.00),
(5, NULL, 5, 'Paid', NULL, '2024-10-16 15:56:14', 50.00),
(6, NULL, 6, 'Paid', NULL, '2024-10-17 03:27:15', 50.00),
(7, NULL, 7, 'Paid', NULL, '2024-10-17 06:19:39', 50.00),
(8, NULL, 8, 'Paid', NULL, '2024-10-17 06:30:10', 50.00),
(9, NULL, 9, 'Paid', NULL, '2024-10-19 06:07:06', 50.00),
(11, NULL, 10, 'Paid', NULL, '2024-10-20 13:39:26', 50.00),
(12, NULL, 11, 'Paid', NULL, '2024-10-20 13:42:21', 50.00);

-- --------------------------------------------------------

--
-- Table structure for table `salary_tb`
--

CREATE TABLE `salary_tb` (
  `id` int(11) NOT NULL,
  `business_id` int(11) NOT NULL,
  `month` varchar(50) NOT NULL,
  `salary_amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_tb`
--

INSERT INTO `salary_tb` (`id`, `business_id`, `month`, `salary_amount`, `payment_status`) VALUES
(1, 1, 'october', 5000.00, 'paid'),
(2, 4, 'october', 6500.00, 'paid'),
(3, 5, 'october', 6000.00, 'paid'),
(4, 6, 'october', 6000.00, 'paid'),
(5, 2, 'october', 8000.00, 'paid'),
(6, 3, 'october', 7000.00, 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` enum('credit_card','paypal') DEFAULT NULL,
  `location_latitude` decimal(10,8) DEFAULT NULL,
  `location_longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_tb`
--

CREATE TABLE `user_tb` (
  `id` int(11) NOT NULL,
  `name` varchar(25) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tb`
--

INSERT INTO `user_tb` (`id`, `name`, `username`, `email`, `password`, `phone`, `address`) VALUES
(1, 'Abishek', 'abishek', 'abishekcs170604@gmail.com', 'abishek', '8248969617', '14, Ramnagar, Kamarajapuram, Karur.'),
(2, 'Johnny Depp', 'johnnydepp', 'johnnydepp@gmail.com', 'johnnydepp', '8824878756', '89A, Walton St, New York'),
(3, 'Vishnu', 'vishnu', 'vishnu@gmail.com', 'vishnu', '63697055121', '56, Vaiyapuri Nagar, Karur'),
(4, 'Hari Prakash', 'hariprakash', 'hariprakash@gmail.com', 'hariprakash', '7689354673', '23, LGB Nagar, Karur'),
(5, 'Tom Cruise', 'tomcruise', 'tomcruise@gmail.com', 'tom', '8790989056', '55, KVB Nagar, Karur'),
(6, 'Kavinesh', 'kavinesh', 'kavinesh@gmail.com', 'kavinesh', '8997656341', '169, Kavery Street , PK Post, Ganapathipalayam, Erode'),
(7, 'Gokulaprasath', 'gokul', 'gokul@gmail.com', '123', '8825954314', 'karur'),
(8, 'madhavan', 'maddy420', 'madhavanmgr14102004@gmail.com', 'madhavan', '9626042017', 'pudukottai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tb`
--
ALTER TABLE `admin_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `business_id` (`business_id`);

--
-- Indexes for table `breakdown`
--
ALTER TABLE `breakdown`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `breakdowns`
--
ALTER TABLE `breakdowns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `businessrequest`
--
ALTER TABLE `businessrequest`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_tb`
--
ALTER TABLE `business_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `business_id` (`business_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `breakdown_id` (`breakdown_id`);

--
-- Indexes for table `salary_tb`
--
ALTER TABLE `salary_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `business_id` (`business_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_tb`
--
ALTER TABLE `user_tb`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tb`
--
ALTER TABLE `admin_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `breakdown`
--
ALTER TABLE `breakdown`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `breakdowns`
--
ALTER TABLE `breakdowns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `businessrequest`
--
ALTER TABLE `businessrequest`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `business_tb`
--
ALTER TABLE `business_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `salary_tb`
--
ALTER TABLE `salary_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_tb`
--
ALTER TABLE `user_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  ADD CONSTRAINT `attendance_tb_ibfk_1` FOREIGN KEY (`business_id`) REFERENCES `business_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `breakdown`
--
ALTER TABLE `breakdown`
  ADD CONSTRAINT `breakdown_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`);

--
-- Constraints for table `breakdowns`
--
ALTER TABLE `breakdowns`
  ADD CONSTRAINT `breakdowns_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`business_id`) REFERENCES `business_tb` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`breakdown_id`) REFERENCES `breakdown` (`id`);

--
-- Constraints for table `salary_tb`
--
ALTER TABLE `salary_tb`
  ADD CONSTRAINT `salary_tb_ibfk_1` FOREIGN KEY (`business_id`) REFERENCES `business_tb` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
