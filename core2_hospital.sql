-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 17, 2025 at 05:08 AM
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
-- 
--

-- --------------------------------------------------------

--
-- Table structure for table `diet_plans`
--

CREATE TABLE `diet_plans` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `plan_name` varchar(100) NOT NULL,
  `calories` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `status` enum('Active','Pending','Completed') DEFAULT 'Pending',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diet_plans`
--

INSERT INTO `diet_plans` (`id`, `patient_name`, `plan_name`, `calories`, `start_date`, `status`, `image`, `created_at`) VALUES
(5, 'ewtrt', 'rtyty', 3254, '2025-10-10', 'Active', 'uploads/diets/1760581432_4bd70f490c2b.jpg', '2025-10-16 02:23:52'),
(6, 'dffd', 'fgf', 45, '2025-10-12', 'Active', 'uploads/diets/1760581555_0af60888a503.jpg', '2025-10-16 02:25:55'),
(7, 'erert', 'reyrty', 34, '2025-10-11', 'Active', 'uploads/diets/1760581770_a5017fc63f1c.jpg', '2025-10-16 02:29:30');

-- --------------------------------------------------------

--
-- Table structure for table `discharge_followups`
--

CREATE TABLE `discharge_followups` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `discharge_date` date NOT NULL,
  `follow_up_date` date DEFAULT NULL,
  `status` enum('Scheduled','Completed','Pending') DEFAULT 'Scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discharge_followups`
--

INSERT INTO `discharge_followups` (`id`, `patient_name`, `discharge_date`, `follow_up_date`, `status`) VALUES
(2, 'ssssffgg', '2025-10-18', '2025-10-23', 'Scheduled'),
(3, 'sdgfg', '2025-10-25', '2025-10-19', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availability`
--

CREATE TABLE `doctor_availability` (
  `id` int(11) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `specialty` varchar(100) NOT NULL,
  `availability_date` date NOT NULL,
  `time_slots` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_availability`
--

INSERT INTO `doctor_availability` (`id`, `doctor_name`, `specialty`, `availability_date`, `time_slots`, `created_at`) VALUES
(2, 'esgfg', 'gfhghssss', '2025-10-26', 'wrerr', '2025-10-16 01:38:57');

-- --------------------------------------------------------

--
-- Table structure for table `drugs`
--

CREATE TABLE `drugs` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drugs`
--

INSERT INTO `drugs` (`id`, `name`, `category`, `stock`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 'gfhgj', 'rtytru', 4656, '2025-10-25', '2025-10-16 08:31:24', '2025-10-16 08:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `er_schedules`
--

CREATE TABLE `er_schedules` (
  `id` int(11) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `shift_time` varchar(100) NOT NULL,
  `schedule_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `er_schedules`
--

INSERT INTO `er_schedules` (`id`, `doctor_name`, `shift_time`, `schedule_date`, `created_at`) VALUES
(2, 'fg', '325345', '2025-10-26', '2025-10-16 01:56:04');

-- --------------------------------------------------------

--
-- Table structure for table `lab_records`
--

CREATE TABLE `lab_records` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `test_type` varchar(100) NOT NULL,
  `result` varchar(255) DEFAULT NULL,
  `test_date` date NOT NULL,
  `status` enum('Pending','Processing','Completed') DEFAULT 'Pending',
  `report_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_records`
--

INSERT INTO `lab_records` (`id`, `patient_name`, `test_type`, `result`, `test_date`, `status`, `report_path`, `created_at`) VALUES
(2, 'esfef', 'etert', 'reyty', '2025-10-11', 'Completed', 'uploads/lab_reports/1760583264_133971439145095577.jpg', '2025-10-16 02:54:24'),
(3, 'rgtret', 'fdgfhg', 'fdhh', '0000-00-00', 'Processing', 'uploads/lab_reports/1760583466_133971439145095577.jpg', '2025-10-16 02:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `lab_tests`
--

CREATE TABLE `lab_tests` (
  `id` int(11) NOT NULL,
  `test_name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_tests`
--

INSERT INTO `lab_tests` (`id`, `test_name`, `category`, `cost`, `status`, `created_at`) VALUES
(2, 'sssassdddd', 'sss', 45.00, 'Inactive', '2025-10-16 03:41:23');

-- --------------------------------------------------------

--
-- Table structure for table `outpatient_appointments`
--

CREATE TABLE `outpatient_appointments` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `appointment_datetime` datetime NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `outpatient_appointments`
--

INSERT INTO `outpatient_appointments` (`id`, `patient_name`, `doctor_name`, `appointment_datetime`, `status`, `created_at`) VALUES
(2, 'fdggfhwefrgg', 'gfghj', '2025-10-31 09:44:00', 'Pending', '2025-10-16 01:44:30');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_id` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_id`, `fullname`, `dob`, `gender`, `contact`, `address`, `created_at`) VALUES
(1, 'P-0001', 'esgfg', '2025-10-08', 'Male', 'rdrfggfh', 'gfhhg', '2025-10-16 10:05:09'),
(2, 'P-0000', 'reggf', '2025-10-08', 'Male', 'fddgfg', 'fdhh', '2025-10-16 10:05:23');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(10) UNSIGNED NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `medications` text NOT NULL,
  `prescription_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `patient_name`, `doctor_name`, `medications`, `prescription_date`) VALUES
(1, 'estert', 'reyty', 'retry', '2025-10-24');

-- --------------------------------------------------------

--
-- Table structure for table `radiology_records`
--

CREATE TABLE `radiology_records` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `scan_type` varchar(100) NOT NULL,
  `scan_file` varchar(255) DEFAULT NULL,
  `scan_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `radiology_records`
--

INSERT INTO `radiology_records` (`id`, `patient_name`, `scan_type`, `scan_file`, `scan_date`, `created_at`) VALUES
(2, 'sdgffdhg', 'fdgfhg', NULL, '2025-10-25', '2025-10-16 08:16:36');

-- --------------------------------------------------------

--
-- Table structure for table `specimens`
--

CREATE TABLE `specimens` (
  `id` int(11) NOT NULL,
  `specimen_id` varchar(50) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `test_type` varchar(100) NOT NULL,
  `collection_date` date NOT NULL,
  `status` enum('Pending','In Lab','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specimens`
--

INSERT INTO `specimens` (`id`, `specimen_id`, `patient_name`, `test_type`, `collection_date`, `status`, `created_at`) VALUES
(1, 'SPC-1001', 'dgfdgsgffdhggfhgfjh', 'ghgh', '2025-10-24', 'Pending', '2025-10-16 08:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `surgery_schedules`
--

CREATE TABLE `surgery_schedules` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `surgery_type` varchar(255) NOT NULL,
  `or_room` varchar(50) NOT NULL,
  `datetime` datetime NOT NULL,
  `surgeon` varchar(255) NOT NULL,
  `status` enum('Scheduled','Pending','Cancelled','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surgery_schedules`
--

INSERT INTO `surgery_schedules` (`id`, `patient_name`, `surgery_type`, `or_room`, `datetime`, `surgeon`, `status`, `created_at`) VALUES
(1, 'wqrer', 'etet', 'etrt', '2025-10-19 09:32:00', 'reyrey', 'Scheduled', '2025-10-16 01:29:34'),
(2, 'dsgfg', 'fgfg', '242', '2025-10-25 10:58:00', 'sfdfg', 'Scheduled', '2025-10-17 02:58:37'),
(3, 'ss', 'ss', 'ss', '2025-11-07 11:05:00', 'sdfdfg', 'Scheduled', '2025-10-17 03:02:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diet_plans`
--
ALTER TABLE `diet_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discharge_followups`
--
ALTER TABLE `discharge_followups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drugs`
--
ALTER TABLE `drugs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `er_schedules`
--
ALTER TABLE `er_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lab_records`
--
ALTER TABLE `lab_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lab_tests`
--
ALTER TABLE `lab_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `outpatient_appointments`
--
ALTER TABLE `outpatient_appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_id` (`patient_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `radiology_records`
--
ALTER TABLE `radiology_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `specimens`
--
ALTER TABLE `specimens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `specimen_id` (`specimen_id`);

--
-- Indexes for table `surgery_schedules`
--
ALTER TABLE `surgery_schedules`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diet_plans`
--
ALTER TABLE `diet_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `discharge_followups`
--
ALTER TABLE `discharge_followups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `drugs`
--
ALTER TABLE `drugs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `er_schedules`
--
ALTER TABLE `er_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lab_records`
--
ALTER TABLE `lab_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lab_tests`
--
ALTER TABLE `lab_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `outpatient_appointments`
--
ALTER TABLE `outpatient_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `radiology_records`
--
ALTER TABLE `radiology_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `specimens`
--
ALTER TABLE `specimens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surgery_schedules`
--
ALTER TABLE `surgery_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
