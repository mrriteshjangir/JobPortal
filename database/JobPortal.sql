-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 15, 2022 at 04:23 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.0.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `JobPortal`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE `administrator` (
  `email` varchar(50) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `pass` varchar(100) DEFAULT NULL,
  `ac_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`email`, `fullname`, `pass`, `ac_status`) VALUES
('admin@admin.com', 'Job Portal Admin', '21232f297a57a5a743894a0e4a801fc3', 1);

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `app_id` varchar(50) NOT NULL,
  `job_id` varchar(50) DEFAULT NULL,
  `js_id` bigint(20) DEFAULT NULL,
  `job_location` varchar(200) DEFAULT NULL,
  `greetig` varchar(1000) DEFAULT NULL,
  `app_status` int(11) NOT NULL DEFAULT 1,
  `remark` varchar(500) DEFAULT NULL,
  `applied_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`app_id`, `job_id`, `js_id`, `job_location`, `greetig`, `app_status`, `remark`, `applied_at`) VALUES
('LN4591651909992', 'CI8751650172460', 311651909785, 'Bengloru', 'I\'m hardworking.', 3, 'sffsdsdfsdfsdf', '2022-05-07 13:23:11'),
('RK7021651769755', 'CI8751650172460', 1649860516, 'Pune', 'I\'m fit for it.', 2, 'You are under review', '2022-05-05 22:25:55'),
('UI9101651805636', 'DS7601650782348', 1649860516, 'Mumbai', 'I\'m hard working', 0, 'Not fit.', '2022-05-06 08:23:55');

-- --------------------------------------------------------

--
-- Table structure for table `fields`
--

CREATE TABLE `fields` (
  `fld_id` int(11) NOT NULL,
  `fld_title` varchar(100) DEFAULT NULL,
  `posted_on` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `fields`
--

INSERT INTO `fields` (`fld_id`, `fld_title`, `posted_on`) VALUES
(1, 'Software', '2022-05-03 18:55:51'),
(2, 'Medical', '2022-05-06 09:33:53'),
(4, 'Buisness', '2022-05-07 17:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_id` varchar(50) NOT NULL,
  `job_title` varchar(100) DEFAULT NULL,
  `rec_id` bigint(20) DEFAULT NULL,
  `fld_id` int(11) DEFAULT NULL,
  `locations` varchar(200) DEFAULT NULL,
  `skills` varchar(100) DEFAULT NULL,
  `qualifications` varchar(200) DEFAULT NULL,
  `experience` int(20) DEFAULT NULL,
  `salary` int(11) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `apply_by` date DEFAULT NULL,
  `openings` int(11) DEFAULT NULL,
  `job_description` varchar(20000) DEFAULT NULL,
  `job_status` int(11) NOT NULL DEFAULT 1,
  `posted_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_id`, `job_title`, `rec_id`, `fld_id`, `locations`, `skills`, `qualifications`, `experience`, `salary`, `joining_date`, `apply_by`, `openings`, `job_description`, `job_status`, `posted_at`) VALUES
('CI8751650172460', 'Android App Developer', 2147483647, 1, 'Pune,Bengloru', 'Android,Cotline', 'B.E.', 0, 15000, '2022-05-15', '2022-06-01', 10, 'We are a team of engineers and designers building innovative and cutting-edge software solutions. We are a people-centric organization where we aim to not only make profits but create a space that motivates people to be creative.', 1, '2022-05-05 23:19:40'),
('DS7601650782348', 'Web Designer', 2147483647, 1, 'pune,nagpur', 'JSP,HTML', 'BSC,MSC', 0, 1000, '2022-06-01', '2022-05-25', 5, '<ul><li><b>Should know bootstrap</b></li><li><b>Available for Locationswdw</b></li></ul>', 1, '2022-05-07 13:33:54'),
('DS7601650782349', 'Web Designer', 1649859224, 1, 'Mumbai,Pune', 'Java,AngularJS', 'B.Voc.', 1, 5000, '2022-10-10', '2022-08-01', 5, ' demo', 1, '2022-06-15 19:27:38'),
('FY3021651910992', 'Java Develeoper', 651651910826, 1, 'UK', 'HTML', 'BVOC', 0, 20000, '2022-06-15', '2022-05-25', 10, 'sfjkbfdjdfjkbvfjbdfjk', 1, '2022-05-08 12:07:45');

-- --------------------------------------------------------

--
-- Table structure for table `jobseeker`
--

CREATE TABLE `jobseeker` (
  `js_id` bigint(20) NOT NULL,
  `fullname` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `pass` varchar(100) DEFAULT NULL,
  `skills` varchar(200) DEFAULT NULL,
  `cv` varchar(100) DEFAULT NULL,
  `ac_status` int(11) NOT NULL DEFAULT 1,
  `reg_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jobseeker`
--

INSERT INTO `jobseeker` (`js_id`, `fullname`, `email`, `pass`, `skills`, `cv`, `ac_status`, `reg_date`) VALUES
(1649860516, 'Ramesh Bhai', 'riteshjangir00001@gmail.com', 'f91e15dbec69fc40f81f0876e7009648', 'Java,Android,JSP', 'uploads/cv/CV-1650252290-0.pdf', 1, '2022-04-13 20:05:16'),
(2147483647, 'Abc', 'imriteshjangir@gmail.com', 'f91e15dbec69fc40f81f0876e7009648', NULL, NULL, 1, '2022-04-13 17:40:13'),
(311651909785, 'John Deo', 'johndeo@gmail.com', 'f91e15dbec69fc40f81f0876e7009648', 'php,SQL', 'uploads/cv/CV-1651909860-0.pdf', 1, '2022-05-07 13:19:45');

-- --------------------------------------------------------

--
-- Table structure for table `recruiter`
--

CREATE TABLE `recruiter` (
  `rec_id` bigint(20) NOT NULL,
  `fullname` varchar(50) DEFAULT NULL,
  `company_name` varchar(50) DEFAULT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `website` varchar(100) DEFAULT NULL,
  `about_company` varchar(10000) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pass` varchar(100) DEFAULT NULL,
  `ac_status` int(11) NOT NULL DEFAULT 1,
  `reg_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `recruiter`
--

INSERT INTO `recruiter` (`rec_id`, `fullname`, `company_name`, `logo`, `website`, `about_company`, `email`, `pass`, `ac_status`, `reg_date`) VALUES
(1649859224, 'Ritesh Jangir', 'Extension IT Solutions', 'uploads/recruiter/logo/LOGO-1649994074-0.png', 'http://extensionitsolutions.in/', 'Extension IT Solutions is an emerging India-based fashion brand creating and bringing the fashion that sustains the idea of inclusivity. Pink Celestial remains dedicated to upgrading the lives of individuals, aimed at better fashion, beautifying consumers with our in-house designing team We are bringing new styles and trends each day to keep up with the ever-changing fashion needs.', 'contact@extensionitsolutions.in', 'f91e15dbec69fc40f81f0876e7009648', 1, '2022-04-13 19:43:43'),
(2147483647, 'Tata Group', 'Tata Consultancy Services', 'uploads/recruiter/logo/LOGO-1650189861-0.png', 'http://www.tcs.com/', 'Not so long back, there was a guy who was entrusted with the task of implementing a financial system for an eminent credit union. But he was not content with the complex and expensive solutions obtainable then. He deeply believed -There must be a better way-. In pursuit of a breakthrough, he met like-minded aficionado. This conclave resulted in the genesis of Sirma Business Consulting (India) and IMPACTO suite of products. Today; Sirma with its path-breaking concepts and products supports financial institutions to cakewalk their digital transformations. The overwhelming response from our customers drives us to keep innovating and inspiring.', 'imriteshjangir@gmail.com', 'f91e15dbec69fc40f81f0876e7009648', 1, '2022-04-15 09:58:13'),
(651651910826, 'Google', 'Google Jobs', 'uploads/recruiter/logo/LOGO-1651910918-0.png', 'https://www.google.com/', NULL, 'google@google.com', 'f91e15dbec69fc40f81f0876e7009648', 1, '2022-05-07 13:37:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`app_id`);

--
-- Indexes for table `fields`
--
ALTER TABLE `fields`
  ADD PRIMARY KEY (`fld_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`);

--
-- Indexes for table `jobseeker`
--
ALTER TABLE `jobseeker`
  ADD PRIMARY KEY (`js_id`);

--
-- Indexes for table `recruiter`
--
ALTER TABLE `recruiter`
  ADD PRIMARY KEY (`rec_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fields`
--
ALTER TABLE `fields`
  MODIFY `fld_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
