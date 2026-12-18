-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 12:37 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250032`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcement`
--

CREATE TABLE `Announcement` (
  `announcementid` int(11) NOT NULL,
  `moduleID` int(11) DEFAULT NULL,
  `description` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Announcement`
--

INSERT INTO `Announcement` (`announcementid`, `moduleID`, `description`) VALUES
(101, 201, 'New web development learning materials are available this week.');

-- --------------------------------------------------------

--
-- Table structure for table `LearningResources`
--

CREATE TABLE `LearningResources` (
  `id` int(10) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `beginnerCourses` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResources`
--

INSERT INTO `LearningResources` (`id`, `title`, `description`, `beginnerCourses`, `image`, `alt`) VALUES
(1, 'HTML', 'Learn how to structure webpages using HTML elements and semantic tags.', 'Intermediate', 'audio, img/HTML.jpg', 'HTML'),
(2, 'CSS', 'Learn how to style webpages using colors, layouts, fonts and responsive design.', 'Intermediate', 'audio, img/css.jpg', 'Css image'),
(3, 'Javascript', 'Learn how to make webpages interactive using JavaScript programming.', 'Beginner', 'audio, img/java.jpg', 'JavaScript image'),
(4, 'Python', 'Learn Python basics, variables, loops and programming concepts.', 'Intermediate', 'audio, img/Python.jpg', 'Python image');

-- --------------------------------------------------------

--
-- Stand-in structure for view `moduleStudyTips`
-- (See below for the actual view)
--
CREATE TABLE `moduleStudyTips` (
`moduleID` int(10)
,`description` varchar(250)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `moduleStudy_Tips`
-- (See below for the actual view)
--
CREATE TABLE `moduleStudy_Tips` (
`moduleID` int(10)
,`description` varchar(250)
);

-- --------------------------------------------------------

--
-- Table structure for table `StudyModules`
--

CREATE TABLE `StudyModules` (
  `moduleID` int(10) NOT NULL,
  `module` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `StudyModules`
--

INSERT INTO `StudyModules` (`moduleID`, `module`) VALUES
(201, 'Introduction to Web Development'),
(202, 'HTML Structure and Elements'),
(203, 'CSS Styling and Layout'),
(204, 'Flexbox and CSS Grid'),
(205, 'Responsive Web Design');

-- --------------------------------------------------------

--
-- Table structure for table `StudyTips`
--

CREATE TABLE `StudyTips` (
  `studytipsID` int(11) NOT NULL,
  `moduleID` int(11) DEFAULT NULL,
  `description` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `StudyTips`
--

INSERT INTO `StudyTips` (`studytipsID`, `moduleID`, `description`) VALUES
(301, 201, 'Practice coding every day.'),
(302, 201, 'Take notes while learning.Take notes while learning.'),
(303, 202, 'Build small projects.'),
(304, 202, 'Review what you learned.');

-- --------------------------------------------------------

--
-- Table structure for table `UsefulWebsite`
--

CREATE TABLE `UsefulWebsite` (
  `websiteID` int(10) NOT NULL,
  `websiteName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `UsefulWebsite`
--

INSERT INTO `UsefulWebsite` (`websiteID`, `websiteName`) VALUES
(401, 'MDN Web Docs'),
(402, 'W3Schools'),
(403, 'freeCodeCamp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD PRIMARY KEY (`announcementid`),
  ADD KEY `moduleID` (`moduleID`);

--
-- Indexes for table `LearningResources`
--
ALTER TABLE `LearningResources`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `StudyModules`
--
ALTER TABLE `StudyModules`
  ADD PRIMARY KEY (`moduleID`);

--
-- Indexes for table `StudyTips`
--
ALTER TABLE `StudyTips`
  ADD PRIMARY KEY (`studytipsID`),
  ADD KEY `moduleID` (`moduleID`);

--
-- Indexes for table `UsefulWebsite`
--
ALTER TABLE `UsefulWebsite`
  ADD PRIMARY KEY (`websiteID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcement`
--
ALTER TABLE `Announcement`
  MODIFY `announcementid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `StudyTips`
--
ALTER TABLE `StudyTips`
  MODIFY `studytipsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=305;

-- --------------------------------------------------------

--
-- Structure for view `moduleStudyTips`
--
DROP TABLE IF EXISTS `moduleStudyTips`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250032`@`localhost` SQL SECURITY DEFINER VIEW `moduleStudyTips`  AS SELECT `m`.`moduleID` AS `moduleID`, `s`.`description` AS `description` FROM (`StudyModules` `m` join `StudyTips` `s` on(`m`.`moduleID` = `s`.`moduleID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `moduleStudy_Tips`
--
DROP TABLE IF EXISTS `moduleStudy_Tips`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250032`@`localhost` SQL SECURITY DEFINER VIEW `moduleStudy_Tips`  AS SELECT `m`.`moduleID` AS `moduleID`, `s`.`description` AS `description` FROM (`StudyModules` `m` join `StudyTips` `s` on(`m`.`moduleID` = `s`.`moduleID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD CONSTRAINT `Announcement_ibfk_1` FOREIGN KEY (`moduleID`) REFERENCES `StudyModules` (`moduleID`);

--
-- Constraints for table `StudyTips`
--
ALTER TABLE `StudyTips`
  ADD CONSTRAINT `StudyTips_ibfk_1` FOREIGN KEY (`moduleID`) REFERENCES `StudyModules` (`moduleID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
