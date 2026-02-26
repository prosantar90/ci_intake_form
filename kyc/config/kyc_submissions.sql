-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 26, 2026 at 06:49 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u645762023_kyc`
--

-- --------------------------------------------------------

--
-- Table structure for table `kyc_submissions`
--

CREATE TABLE `kyc_submissions` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `email_id` varchar(255) DEFAULT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `project_location` varchar(255) DEFAULT NULL,
  `property_type` varchar(100) DEFAULT NULL,
  `bhk_area` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `anniversary_date` date DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `referral` varchar(255) DEFAULT NULL,
  `scope` text DEFAULT NULL,
  `units_req` varchar(255) DEFAULT NULL,
  `work_type` varchar(50) DEFAULT NULL,
  `budget` varchar(50) DEFAULT NULL,
  `purpose` varchar(50) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `handover` varchar(255) DEFAULT NULL,
  `move_in` date DEFAULT NULL,
  `house_warming` date DEFAULT NULL,
  `follow_up` text DEFAULT NULL,
  `qna` text DEFAULT NULL,
  `recording_path` varchar(255) DEFAULT NULL,
  `floor_plan` varchar(255) DEFAULT NULL,
  `design_plan` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `submitted_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kyc_submissions`
--

INSERT INTO `kyc_submissions` (`id`, `client_name`, `contact_no`, `email_id`, `project_name`, `project_location`, `property_type`, `bhk_area`, `dob`, `anniversary_date`, `visit_date`, `referral`, `scope`, `units_req`, `work_type`, `budget`, `purpose`, `start_date`, `handover`, `move_in`, `house_warming`, `follow_up`, `qna`, `recording_path`, `floor_plan`, `design_plan`, `status`, `submitted_at`) VALUES
(1, 'Navitha Gowda', '7760866050', 'navithagowda@gmail.com', '', 'Attibele', 'Ind. House', '2Bhk', '0000-00-00', '0000-00-00', '0000-00-00', '', 'She will send the floor plan', '', 'New Home', '', '', '0000-00-00', '', '0000-00-00', '0000-00-00', 'Look like she is also from Interior ', '', 'uploads/REC_1772026254.mp3', NULL, NULL, 'Pending', '2026-02-25 13:30:54'),
(2, 'Navitha Gowda', '7760866050', 'navithagowda@gmail.com', '', 'Attibele', 'Ind. House', '2Bhk', '0000-00-00', '0000-00-00', '0000-00-00', '', 'She will send the floor plan', '', 'New Home', '', '', '0000-00-00', '', '0000-00-00', '0000-00-00', 'Look like she is also from Interior ', '', 'uploads/REC_1772026268.mp3', NULL, NULL, 'Pending', '2026-02-25 13:31:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kyc_submissions`
--
ALTER TABLE `kyc_submissions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kyc_submissions`
--
ALTER TABLE `kyc_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
