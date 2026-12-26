-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 28, 2023 at 04:20 PM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yourdata_drbath`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_devices`
--

CREATE TABLE `tbl_devices` (
  `id` int(11) NOT NULL,
  `email_id` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ssid` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `deviceid` varchar(8) COLLATE utf8_unicode_ci NOT NULL,
  `device` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `deviceno` int(11) NOT NULL,
  `devicestatusupdate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_devices`
--

INSERT INTO `tbl_devices` (`id`, `email_id`, `ssid`, `deviceid`, `device`, `deviceno`, `devicestatusupdate`) VALUES
(130, 'mandeepwatertechnology@gmail.com', 'Airel_8750042098', '14218160', 'Caroliteo', 0, '2023-07-31 04:17:45'),
(369, 'vijay.s.efficient@gmail.com', 'Airel_8750042098', '14218160', 'Bath Room', 1, '2023-07-31 07:03:54'),
(380, 'varun.efficientindia@gmail.com', 'Airel_8750042098', '15059398', 'Bedroom', 1, '2023-09-13 05:54:11'),
(388, 'vijay.s.efficient@gmail.com', 'Airel_8750042098', '6515201', 'Guest Room', 2, '2023-09-25 12:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_devices_old`
--

CREATE TABLE `tbl_devices_old` (
  `id` int(11) NOT NULL,
  `email_id` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `device1` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `device2` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `device3` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `device4` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `device5` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `device6` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `watertemp` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `steamtemp` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `rgb` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `rgbbrigthness` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `disco` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_devices_old`
--

INSERT INTO `tbl_devices_old` (`id`, `email_id`, `device1`, `device2`, `device3`, `device4`, `device5`, `device6`, `watertemp`, `steamtemp`, `rgb`, `rgbbrigthness`, `disco`) VALUES
(1, 'efficient.verma@gmail.com', '1', '0', '0', '0', '0', '0', '22', '33', 'F7FFE3', '232', 1),
(2, 'vijay.s.efficient@gmail.com', '0', '0', '0', '0', '0', '0', '22', '33', 'FFDBB4', '022', 0),
(3, 'mandeepwatertechnology@gmail.com', '0', '1', '0', '0', '0', '0', '22', '23', '#E612FF', '024', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_key` varchar(255) DEFAULT NULL,
  `first_name` varchar(150) DEFAULT NULL,
  `last_name` varchar(150) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `email_id` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `verification_code` varchar(10) DEFAULT NULL,
  `status` enum('0','1') DEFAULT NULL COMMENT '1=active;0=inactive',
  `devicestatus` enum('0','1') NOT NULL DEFAULT '0' COMMENT '1=active;0=inactive	',
  `devicestatusupdate` datetime NOT NULL,
  `added_on` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `user_key`, `first_name`, `last_name`, `mobile_number`, `email_id`, `password`, `verification_code`, `status`, `devicestatus`, `devicestatusupdate`, `added_on`) VALUES
(21, 'vWDmK', 'vijay', 'sharma', '9898989898', 'vijay.s.efficient@gmail.com', 'e0bfa5fee1017bdff60a346c31cd87f8742b2dd21f5ae653665c56d1f97746b1836221eedf53ee4060d9e10d7af89dba72389c101c2116538a79a0751a56f267L6NSd9LI2t+4LByuszVAWut6ztmqLtVc1yhKiJuAtNY=', '072658', '0', '1', '2022-11-10 04:15:17', '2022-10-24 08:55:50'),
(24, 'lYTqI', 'Mandeep', 'Singh', '9718889070', 'mandeepwatertechnology@gmail.com', 'e0bfa5fee1017bdff60a346c31cd87f8742b2dd21f5ae653665c56d1f97746b1836221eedf53ee4060d9e10d7af89dba72389c101c2116538a79a0751a56f267L6NSd9LI2t+4LByuszVAWut6ztmqLtVc1yhKiJuAtNY=', '548152', '1', '1', '2022-12-11 05:46:48', '2022-10-26 17:15:22'),
(25, 'i9vDN', 'Rahul', 'Verma', '9871510285', 'efficient.verma@gmail.com', 'e0bfa5fee1017bdff60a346c31cd87f8742b2dd21f5ae653665c56d1f97746b1836221eedf53ee4060d9e10d7af89dba72389c101c2116538a79a0751a56f267L6NSd9LI2t+4LByuszVAWut6ztmqLtVc1yhKiJuAtNY=', '775351', '1', '1', '2023-01-08 06:06:12', '2022-11-04 16:28:26'),
(30, '9HvwX', NULL, NULL, NULL, 'varunjaiswal605@gmail.com', NULL, '421052', '0', '0', '0000-00-00 00:00:00', '2023-03-04 17:27:53'),
(31, 'xwyMM', NULL, NULL, NULL, 'atulbharti744@gmail.com', NULL, '335241', '0', '0', '0000-00-00 00:00:00', '2023-03-04 17:28:34'),
(32, 'E4Gti', NULL, NULL, NULL, 'varunrj101@gmail.com', NULL, '327021', '0', '0', '0000-00-00 00:00:00', '2023-03-04 17:30:00'),
(33, 'i9QiS', NULL, NULL, NULL, 'atulbbarti744@gmail.com', NULL, '843886', '0', '0', '0000-00-00 00:00:00', '2023-03-04 17:33:47'),
(34, 'eb5tw', NULL, NULL, NULL, 'afulbharti744@gmail.com', NULL, '657259', '0', '0', '0000-00-00 00:00:00', '2023-03-04 17:44:24'),
(35, 'Hti2f', NULL, NULL, NULL, 'enquiry@speedbath.in', NULL, '004036', '0', '0', '0000-00-00 00:00:00', '2023-03-04 17:45:22'),
(36, 'aexw6', NULL, NULL, NULL, 'ankush9311482402@gmail.com', NULL, '941679', '0', '0', '0000-00-00 00:00:00', '2023-03-06 12:30:14'),
(38, 'jNeAd', 'varun', 'prajapati', '9695349379', 'varun.efficientindia@gmail.com', '7ed4ae00b49872d45bfce5069b80e57077c47edec70fdd50611bc3349f691fffe4a34a67f203478fed49f4003a1c11b57bf0f27bd5dcd56d6de9933fc7246cfaZYoVTDFJAF5Ux1uSbyNNrnaactiCafrs+WD8/KM66jo=', '638759', '1', '0', '0000-00-00 00:00:00', '2023-03-14 16:07:34'),
(39, 'fGtmJ', NULL, NULL, NULL, 'kushal.2318@gmail.com', NULL, '787140', '0', '0', '0000-00-00 00:00:00', '2023-03-22 14:04:01'),
(40, 'd1dMC', NULL, NULL, NULL, 'amarjeet.efficientindia@gmail.com', 'e0bfa5fee1017bdff60a346c31cd87f8742b2dd21f5ae653665c56d1f97746b1836221eedf53ee4060d9e10d7af89dba72389c101c2116538a79a0751a56f267L6NSd9LI2t+4LByuszVAWut6ztmqLtVc1yhKiJuAtNY=', '149891', '0', '0', '0000-00-00 00:00:00', '2023-04-04 17:46:04'),
(41, 'KtohE', NULL, NULL, NULL, 'adityas@adversify.com', NULL, '290801', '0', '0', '0000-00-00 00:00:00', '2023-04-18 15:31:13'),
(42, 'doMWF', 'Aditya', 'Sah', '8299432638', 'adityas@adsversify.com', 'c378a98c25ea1dfa1d4d6051b82d5b89c8d8f020063764dd288be93333147568331ae65e1d4be56a7ed0cf8eb53bc118184966fbcc1ef08600ae64babd1a3923v/+iUFn68Gga0YmP3YntYCtBqj607CytzseYkkol/DhOz6H1Oe0ocd4it8cjDlFg', '038191', '1', '0', '0000-00-00 00:00:00', '2023-04-18 15:31:56'),
(43, 'gLAMn', NULL, NULL, NULL, 'janduleo@gmail.com', 'e0bfa5fee1017bdff60a346c31cd87f8742b2dd21f5ae653665c56d1f97746b1836221eedf53ee4060d9e10d7af89dba72389c101c2116538a79a0751a56f267L6NSd9LI2t+4LByuszVAWut6ztmqLtVc1yhKiJuAtNY=', '204784', '0', '0', '0000-00-00 00:00:00', '2023-04-27 15:36:11'),
(44, 'XGbyD', NULL, NULL, NULL, 'pjwondervision@gmail.com', 'e0bfa5fee1017bdff60a346c31cd87f8742b2dd21f5ae653665c56d1f97746b1836221eedf53ee4060d9e10d7af89dba72389c101c2116538a79a0751a56f267L6NSd9LI2t+4LByuszVAWut6ztmqLtVc1yhKiJuAtNY=', '233410', '0', '0', '0000-00-00 00:00:00', '2023-05-23 19:00:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_devices`
--
ALTER TABLE `tbl_devices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `deviceid` (`deviceid`);

--
-- Indexes for table `tbl_devices_old`
--
ALTER TABLE `tbl_devices_old`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_devices`
--
ALTER TABLE `tbl_devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=389;

--
-- AUTO_INCREMENT for table `tbl_devices_old`
--
ALTER TABLE `tbl_devices_old`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
