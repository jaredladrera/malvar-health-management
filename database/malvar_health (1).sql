-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2019 at 04:34 PM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.2.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `malvar_health`
--

-- --------------------------------------------------------

--
-- Table structure for table `patient_information`
--

CREATE TABLE `patient_information` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `suffix` varchar(20) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `birthday` varchar(50) NOT NULL,
  `birthplace` varchar(200) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `resident_address` varchar(100) NOT NULL,
  `education` varchar(50) NOT NULL,
  `employment_status` varchar(50) NOT NULL,
  `family_member` varchar(50) NOT NULL,
  `civil_status` varchar(50) NOT NULL,
  `spause_name` varchar(100) NOT NULL,
  `maiden_name` varchar(120) NOT NULL,
  `dswd` varchar(50) NOT NULL,
  `facility_household_no` varchar(150) NOT NULL,
  `fourpiece_member` varchar(50) NOT NULL,
  `household_number` varchar(100) NOT NULL,
  `philhealth_member` varchar(50) NOT NULL,
  `status_type` varchar(50) NOT NULL,
  `philhealth_number` varchar(50) NOT NULL,
  `if_member_ph` varchar(50) NOT NULL,
  `primary_care_benefits` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `patient_information`
--

INSERT INTO `patient_information` (`id`, `firstname`, `lastname`, `middle_name`, `suffix`, `gender`, `birthday`, `birthplace`, `contact_number`, `resident_address`, `education`, `employment_status`, `family_member`, `civil_status`, `spause_name`, `maiden_name`, `dswd`, `facility_household_no`, `fourpiece_member`, `household_number`, `philhealth_member`, `status_type`, `philhealth_number`, `if_member_ph`, `primary_care_benefits`) VALUES
(6, 'james', 'jame', 'james', 'sr', 'Male', '2019-01-30', 'Malvar', '345', 'Bilucao (San Isidro Western)188 near church, Malvar Batangas', 'High School', 'Employed', 'Father', 'Single', 'undefined', '', 'Yes', '23', 'No', '456', 'Yes', 'Member', '6878', 'FE-Private', 'Yes'),
(8, 'asd', 'lan', 'asd', 'a', 'Male', '2019-02-13', 'Malvar', '123432', 'Bilucao (San Isidro Western)188 near church, Malvar Batangas', 'No Formal Education', 'Student', 'Father', 'Married', 'jake', 'dfdf', 'Yes', 'ads', 'Yes', 'asd', 'Yes', 'Member', 'a243', 'FE-Private', 'Yes');

-- --------------------------------------------------------

--
-- Table structure for table `user_information`
--

CREATE TABLE `user_information` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `contact_number` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_information`
--

INSERT INTO `user_information` (`id`, `full_name`, `address`, `contact_number`, `gender`, `username`, `password`, `status`) VALUES
(1, 'ladrera jared', 'bilucao', '0293749', 'Male', 'lance', '2013', 'admin'),
(3, 'janina wiegle', 'thailand', '57683', 'Female', 'janina', 'janjan', 'user'),
(4, 'brick jim', 'elosero', '67890', 'Male', 'jack', 'jack', 'user'),
(5, 'janina wiegle', 'Bilucao (San Isidro Western)188 near church, Malvar Batangas', '57683', 'Male', 'sa', 'sa', 'user'),
(6, 'jojo', 'buhay', '13243', 'Male', 'admin', 'admin', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `patient_information`
--
ALTER TABLE `patient_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_information`
--
ALTER TABLE `user_information`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `patient_information`
--
ALTER TABLE `patient_information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_information`
--
ALTER TABLE `user_information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
