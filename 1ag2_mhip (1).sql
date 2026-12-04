-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 04:36 AM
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
-- Database: `1ag2_mhip`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`, `full_name`, `created_at`) VALUES
(1, 'admin', '123456', NULL, '2026-04-20 12:57:32');

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `answer_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answered_by` varchar(100) NOT NULL,
  `answer_text` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`answer_id`, `question_id`, `answered_by`, `answer_text`, `created_at`) VALUES
(1, 1, 'Dr. Sarah Lim', 'Early dengue symptoms include fever, headache, nausea and body pain. Please seek testing immediately.', '2026-04-20 07:58:59'),
(2, 2, 'Dr. Ahmad Firdaus', 'Always wash hands, cook food thoroughly and store food at safe temperature.', '2026-04-20 07:58:59'),
(3, 3, 'Dr. Daniel Wong', 'Influenza can spread through droplets when coughing or sneezing.', '2026-04-20 07:58:59'),
(5, 5, 'Dr. Daniel Wong', 'A cough lasting more than 2 weeks should be checked by a doctor.', '2026-04-20 07:58:59');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('Pending','Approved','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `article_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `publish_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`article_id`, `title`, `category`, `content`, `image`, `author`, `publish_date`, `created_at`) VALUES
(1, 'Dengue Cases Rising in Malaysia', 'Infectious Disease', 'Recent increase in dengue cases has been reported across several states.', NULL, 'Admin', '2026-04-20', '2026-04-20 05:31:21'),
(2, 'How to Prevent Food Poisoning', 'Health Tips', 'Always wash hands and cook food properly to prevent food poisoning.', NULL, 'Admin', '2026-04-20', '2026-04-20 05:31:21'),
(3, 'New Influenza Variant Alert', 'Virus Update', 'Health authorities are monitoring a new influenza variant.', NULL, 'Admin', '2026-04-20', '2026-04-20 05:31:21'),
(4, 'Flu Prevention Tips', 'Health Tips', 'kjudhioesnknckjhujjk', NULL, NULL, NULL, '2026-04-21 23:22:11'),
(5, 'FLU', 'Virus Update', 'YUJFKIG', NULL, NULL, NULL, '2026-04-21 23:25:02');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `disease_id` int(11) NOT NULL,
  `disease_name` varchar(150) NOT NULL,
  `symptoms` text DEFAULT NULL,
  `causes` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `prevention` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `availability` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `doctor_name`, `specialization`, `phone`, `email`, `availability`, `created_at`) VALUES
(1, 'Dr. Sarah Lim', 'Infectious Disease Specialist', '012-3456789', 'sarahlim@medivista.com', 'Monday - Friday (9:00 AM - 5:00 PM)', '2026-04-20 06:15:22'),
(2, 'Dr. Ahmad Firdaus', 'General Physician', '013-2233445', 'ahmadfirdaus@medivista.com', 'Monday - Saturday (10:00 AM - 6:00 PM)', '2026-04-20 06:15:22'),
(3, 'Dr. Nur Aisyah', 'Pediatric Specialist', '014-5566778', 'nuraisyah@medivista.com', 'Monday - Friday (8:30 AM - 4:30 PM)', '2026-04-20 06:15:22'),
(4, 'Dr. Daniel Wong', 'Respiratory Specialist', '016-7788990', 'danielwong@medivista.com', 'Tuesday - Sunday (11:00 AM - 7:00 PM)', '2026-04-20 06:15:22'),
(6, 'Dr. Syazwan', 'Neurologist', '01117621732', 'syazwan@medivista.com', 'Tue-Sunday (9.00am to 9.00pm)', '2026-04-22 04:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `health_records`
--

CREATE TABLE `health_records` (
  `record_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `blood_type` varchar(5) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `medical_history` text DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `health_warnings`
--

CREATE TABLE `health_warnings` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `severity` enum('Critical','High','Medium','Low','Informational') NOT NULL,
  `location` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `status` enum('Active','Expired','Draft') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `expires_at` date DEFAULT NULL,
  `what_to_do` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `health_warnings`
--

INSERT INTO `health_warnings` (`id`, `title`, `category`, `severity`, `location`, `description`, `status`, `created_at`, `expires_at`, `what_to_do`) VALUES
(2, 'New Influenza Variant Warning', 'Virus Update', 'Medium', 'Selangor', 'Health authorities are monitoring a new influenza strain. Citizens are advised to wear masks in crowded areas.', 'Active', '2026-04-20 06:07:49', '2026-05-15', NULL),
(3, 'Food Poisoning Alert', 'Public Health', 'High', 'Johor Bahru', 'Several food poisoning cases linked to contaminated food stalls. Public advised to avoid unsafe food vendors.', 'Expired', '2026-04-20 06:07:49', '2026-05-05', NULL),
(4, 'Heatwave Health Warning', 'Weather', 'Medium', 'Perlis', 'High temperatures expected this week. Stay hydrated and avoid outdoor activity during noon hours.', 'Active', '2026-04-20 06:07:49', '2026-06-30', ''),
(5, 'COVID-19 Cluster Notice', 'Disease', 'Low', 'Penang', 'New COVID-19 cluster detected in a residential area. Testing and isolation measures are being carried out.', 'Active', '2026-04-20 06:07:49', '2026-05-20', ''),
(8, 'Dengue Fever Outbreak — Kuantan District', 'Disease', 'Critical', 'Kuantan, Pahang', 'A dengue fever outbreak has been confirmed in several residential areas across Kuantan. Health authorities have recorded a significant rise in cases over the past two weeks. The Ministry of Health Malaysia is actively deploying fogging operations to high-risk zones.', 'Expired', '2026-05-09 19:19:56', '2026-05-01', 'Remove all stagnant water around your home\r\nUse mosquito repellent when going outdoors\r\nWear long-sleeved clothing in affected areas\r\nSeek medical attention immediately if you develop high fever\r\nReport mosquito breeding sites to your local council');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `question_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `question_title` varchar(255) NOT NULL,
  `question_text` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` varchar(30) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`question_id`, `name`, `question_title`, `question_text`, `created_at`, `status`) VALUES
(1, 'Ainin', 'What are the early symptoms of dengue fever?', 'I have been experiencing fever and headache. Could these be signs of dengue fever?', '2026-04-20 07:36:21', 'Answered'),
(2, 'Faris', 'How to prevent food poisoning at home?', 'What are the best hygiene practices to avoid food poisoning when cooking?', '2026-04-20 07:36:21', 'Answered'),
(3, 'Sarah', 'Is influenza contagious through air?', 'Can flu spread easily through coughing and sneezing in public places?', '2026-04-20 07:36:21', 'Answered'),
(5, 'Nurul', 'When should I see a doctor for persistent cough?', 'I have had a cough for more than 2 weeks. Should I visit a doctor?', '2026-04-20 07:36:21', 'Answered');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `gender`, `date_of_birth`, `address`, `created_at`) VALUES
(1, 'ainin qistina', 'aininqistina17@gmail.com', '$2y$10$NQq..BacgV1sBVnJffLYquvD1xN/POzHNld15SPeykjNq6MlJiAla', '01117621732', 'Female', '2004-12-01', 'KLUANG, JOHOR', '2026-04-20 08:12:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`answer_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`article_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`disease_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`);

--
-- Indexes for table `health_records`
--
ALTER TABLE `health_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `health_warnings`
--
ALTER TABLE `health_warnings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`question_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `article_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `disease_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `health_records`
--
ALTER TABLE `health_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `health_warnings`
--
ALTER TABLE `health_warnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `health_records`
--
ALTER TABLE `health_records`
  ADD CONSTRAINT `health_records_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
