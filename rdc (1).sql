-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 12:10 PM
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
-- Database: `rdc`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `applied_on` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `user_id`, `applied_on`, `status`) VALUES
(1, 10, 2, '2025-10-06 12:46:34', 'approved'),
(2, 8, 2, '2025-10-06 12:48:19', 'approved'),
(3, 4, 2, '2025-10-06 13:58:40', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `employer_id` int(11) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `job_type` varchar(100) NOT NULL,
  `qualification` varchar(100) NOT NULL,
  `sub_qualification` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `salary_range` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `job_image` varchar(255) DEFAULT NULL,
  `status` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `employer_id`, `job_title`, `job_type`, `qualification`, `sub_qualification`, `specialization`, `category`, `location`, `salary_range`, `description`, `job_image`, `status`, `created_at`) VALUES
(1, 1, 'dermotlogy', 'Full-Time', 'MBBS', 'MD', 'Dermatology', 'Hospital', 'Khammam', '40000', '2 years exp', '1759577114_job1.jpg', 'pending', '2025-10-04 11:25:14'),
(2, 1, 'neurology', 'Part-Time', 'BSc Nursing', 'PhD', 'Neurology', 'Hospital', 'hyd', '50000', '3yr exp', '', 'approved', '2025-10-04 11:28:47'),
(3, 1, 'cardiology', 'Internship', 'MBBS', 'MS', 'Cardiology', 'Diagnostic Center', 'Khammam', '30000', '1yr exp', '', 'approved', '2025-10-04 11:30:08'),
(4, 3, 'dermotlogy', 'Full-Time', 'MBBS', 'MD', 'Dermatology', 'Hospital', 'Khammam', '50000', '3yr exp', '', 'approved', '2025-10-04 11:33:21'),
(8, 999, 'general medicne', 'Full-Time', 'MBBS', 'MD', 'General Medicine', 'Hospital', 'wyra', '50000', '2', '', 'approved', '2025-10-05 10:53:49'),
(10, 999, 'dental', 'Part-Time', '1', '1', '1', 'Clinic', 'kmm', '60000', '3yr', '', 'approved', '2025-10-05 16:06:22'),
(11, 999, 'dermotlogy', 'Full-Time', '3', '4', '5', 'Hospital', 'Khammam', '100000', '2yr exp', '', 'approved', '2025-10-06 10:03:40');

-- --------------------------------------------------------

--
-- Table structure for table `qualifications`
--

CREATE TABLE `qualifications` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qualifications`
--

INSERT INTO `qualifications` (`id`, `name`, `created_at`) VALUES
(1, 'BDS', '2025-10-05 14:40:23'),
(2, 'Bhms', '2025-10-05 14:55:29'),
(3, 'MBBS', '2025-10-06 05:31:26');

-- --------------------------------------------------------

--
-- Table structure for table `specializations`
--

CREATE TABLE `specializations` (
  `id` int(11) NOT NULL,
  `sub_qualification_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specializations`
--

INSERT INTO `specializations` (`id`, `sub_qualification_id`, `name`, `created_at`) VALUES
(1, 1, 'Dental', '2025-10-05 14:40:57'),
(3, 2, 'Homeopathic', '2025-10-05 14:57:36'),
(4, 3, 'Dental', '2025-10-05 16:10:20'),
(5, 4, 'Cardilogy', '2025-10-06 05:31:56'),
(6, 5, 'Dental', '2025-10-06 09:10:42');

-- --------------------------------------------------------

--
-- Table structure for table `sub_qualifications`
--

CREATE TABLE `sub_qualifications` (
  `id` int(11) NOT NULL,
  `qualification_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_qualifications`
--

INSERT INTO `sub_qualifications` (`id`, `qualification_id`, `name`, `created_at`) VALUES
(1, 1, 'ms', '2025-10-05 14:40:45'),
(2, 2, 'phd', '2025-10-05 14:56:10'),
(3, 1, 'md', '2025-10-05 16:09:53'),
(4, 3, 'MD', '2025-10-06 05:31:36'),
(5, 3, 'MS', '2025-10-06 09:10:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','employer','job_seeker') NOT NULL,
  `employer_name` varchar(150) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `number_of_beds` int(11) DEFAULT NULL,
  `number_of_employees` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `employer_name`, `type`, `state`, `city`, `address`, `number_of_beds`, `number_of_employees`, `created_at`) VALUES
(1, '', 'yasodha@gmail.com', '9874561230', '$2y$10$N6SRdg1KJHjZLwgQtIPBle1eDy8XKQ5GvhNffo6sWAR9GGLFF4snK', 'employer', 'yasodha', 'Multi-Speciality', 'Telangana', 'Raghunadhapalem', 'V Venkatayapalem', 10, 150, '2025-10-04 08:52:52'),
(2, 'punith', 'punith@gmail.com', '7894561230', '$2y$10$80mszYddZMg9y8il7MBeRO3dMB2TZS08tHQ6i0XE9Ejod76vjX6TO', 'job_seeker', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-04 09:01:12'),
(3, '', 'arogya@gmail.com', '9638527410', '$2y$10$4Sg8WKkhGbg3opBwtGbjVuQ2nA2xxA/UPtsmk.sXu1AELwST/ZLpG', 'employer', 'arogya', 'Super-Speciality', 'Telangana', 'kmm', 'kmm', 20, 100, '2025-10-04 11:32:23'),
(999, 'admin', 'admin@jobs.com', '9637418520', '12345678', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-05 10:52:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employer_id` (`employer_id`);

--
-- Indexes for table `qualifications`
--
ALTER TABLE `qualifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `specializations`
--
ALTER TABLE `specializations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_qualification_id` (`sub_qualification_id`,`name`);

--
-- Indexes for table `sub_qualifications`
--
ALTER TABLE `sub_qualifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qualification_id` (`qualification_id`,`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `qualifications`
--
ALTER TABLE `qualifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `specializations`
--
ALTER TABLE `specializations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sub_qualifications`
--
ALTER TABLE `sub_qualifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1000;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `specializations`
--
ALTER TABLE `specializations`
  ADD CONSTRAINT `specializations_ibfk_1` FOREIGN KEY (`sub_qualification_id`) REFERENCES `sub_qualifications` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_qualifications`
--
ALTER TABLE `sub_qualifications`
  ADD CONSTRAINT `sub_qualifications_ibfk_1` FOREIGN KEY (`qualification_id`) REFERENCES `qualifications` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
