-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2024 at 04:04 PM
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
-- Database: `e-attendancebahgiadental`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointmentid` int(11) NOT NULL,
  `treatment` varchar(50) NOT NULL,
  `detail` text DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `place` varchar(50) DEFAULT NULL,
  `image` varchar(20) DEFAULT NULL,
  `point` int(11) DEFAULT NULL,
  `managerid` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointmentid`, `treatment`, `detail`, `date`, `place`, `image`, `point`, `managerid`) VALUES
(2, 'Mouthguards', 'Protect your teeth, gums, lips, tongue and jaws with your own  custom-made mouthguards made by our dentists :) !', '2024-09-16 10:23:00', 'Bahgia Dental', '1707190706.jpg', 10, 'admin'),
(3, 'Orthodontic Treatment', 'Recommended to correct your abnormalities in jaw and tooth position such as crowding, protruding upper/lower teeth.Treatment may include braces or a removable device.', '2024-09-16 15:07:00', 'Bahgia Dental', '1707382453.jpg', 10, 'admin'),
(4, 'Dental Fillings', 'We will treat your tooth decay that has caused a cavity.Our dentist removes decay from the tooth, cleans the cavity, dries and seals it with a filling material that can be chosen ^^', '2024-10-05 14:30:00', 'Bahgia Dental', '1707385412.jpg', 10, 'admin'),
(5, 'Dental Check-Ups', 'Our dentist will check each of your tooth using small instruments, such as a mirror and probe while looking for issues such as tooth decay, gum disease and other conditions.', '2024-08-23 12:50:00', 'Bahgia Dental', '1707384983.jpg', 10, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `attend`
--

CREATE TABLE `attend` (
  `attendanceid` int(11) NOT NULL,
  `patientid` varchar(20) NOT NULL,
  `appointmentid` int(11) NOT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attend`
--

INSERT INTO `attend` (`attendanceid`, `patientid`, `appointmentid`, `status`) VALUES
(23, 'BDC01', 2, NULL),
(21, 'BDC01', 3, NULL),
(25, 'BDC01', 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `doctorid` int(11) NOT NULL,
  `doctorsname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`doctorid`, `doctorsname`) VALUES
(117, 'Dr. Alia'),
(6, 'Dr. Husnil'),
(8, 'Dr. Shah');

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

CREATE TABLE `manager` (
  `managerid` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `managersname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`managerid`, `password`, `managersname`) VALUES
('admin', '123456', 'Super Admin');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `patientid` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `patientsname` varchar(50) NOT NULL,
  `doctorid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`patientid`, `password`, `patientsname`, `doctorid`) VALUES
('BDC01', '123456', 'mira', 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointmentid`),
  ADD KEY `fk_appointment_manager` (`managerid`);

--
-- Indexes for table `attend`
--
ALTER TABLE `attend`
  ADD PRIMARY KEY (`patientid`,`appointmentid`),
  ADD KEY `attendanceid` (`attendanceid`),
  ADD KEY `fk_attend_appointment` (`appointmentid`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`doctorid`),
  ADD UNIQUE KEY `doctorsname` (`doctorsname`);

--
-- Indexes for table `manager`
--
ALTER TABLE `manager`
  ADD PRIMARY KEY (`managerid`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`patientid`),
  ADD KEY `fk_patient_doctor` (`doctorid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointmentid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attend`
--
ALTER TABLE `attend`
  MODIFY `attendanceid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `doctorid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `fk_appointment_manager` FOREIGN KEY (`managerid`) REFERENCES `manager` (`managerid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `attend`
--
ALTER TABLE `attend`
  ADD CONSTRAINT `fk_attend_appointment` FOREIGN KEY (`appointmentid`) REFERENCES `appointment` (`appointmentid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_attend_patient` FOREIGN KEY (`patientid`) REFERENCES `patient` (`patientid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `patient`
--
ALTER TABLE `patient`
  ADD CONSTRAINT `fk_patient_doctor` FOREIGN KEY (`doctorid`) REFERENCES `doctor` (`doctorid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
