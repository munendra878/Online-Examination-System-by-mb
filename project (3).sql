-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2025 at 01:47 PM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `email`, `password`) VALUES
(1, 'mohitbaghel@gmail.com', 'munendra'),
(2, 'admin@admin.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `qid` int(11) NOT NULL,
  `ansid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`qid`, `ansid`) VALUES
(1, 1),
(2, 5),
(3, 9),
(4, 13),
(5, 17),
(6, 21),
(7, 25),
(8, 31),
(9, 33),
(10, 37),
(11, 41),
(12, 46),
(13, 50),
(14, 53),
(15, 58);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `feedback` text NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `subject`, `feedback`, `date`) VALUES
(69, 'kiran', 'kiran@gmail.com', 'java', 'very Usefull for Learning written Exam Based', '2025-09-14 12:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `email` varchar(255) NOT NULL,
  `eid` varchar(255) NOT NULL,
  `score` int(11) DEFAULT 0,
  `level` int(11) DEFAULT 0,
  `correct` int(11) DEFAULT 0,
  `wrong` int(11) DEFAULT 0,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`email`, `eid`, `score`, `level`, `correct`, `wrong`, `date`) VALUES
('raj@gmail.com', '1', 5, 0, 5, 0, '2025-09-14 03:49:02'),
('r@gmail.com', '2', 2, 0, 2, 3, '2025-09-21 01:40:30'),
('kiran@gmail.com', '2', 3, 0, 3, 2, '2025-10-07 04:40:10'),
('kiran@gmail.com', '1', 5, 0, 2, 3, '2025-11-10 23:36:08'),
('mohitbaghel086@gmail.com', '5', 10, 0, 5, 0, '2025-11-22 07:22:51');

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `optionid` int(11) NOT NULL,
  `qid` int(11) NOT NULL,
  `option` text NOT NULL,
  `answer` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`optionid`, `qid`, `option`, `answer`) VALUES
(1, 1, 'Java', 1),
(2, 1, 'Python', 0),
(3, 1, 'C#', 0),
(4, 1, 'PHP', 0),
(5, 2, 'Android Package Kit', 1),
(6, 2, 'Application Package Key', 0),
(7, 2, 'Android Program Key', 0),
(8, 2, 'Application Pack Kit', 0),
(9, 3, 'To start an activity or service', 1),
(10, 3, 'To store data', 0),
(11, 3, 'To handle user input', 0),
(12, 3, 'To create layouts', 0),
(13, 4, 'Activity', 1),
(14, 4, 'Service', 0),
(15, 4, 'BroadcastReceiver', 0),
(16, 4, 'ContentProvider', 0),
(17, 5, 'Called when activity is created', 1),
(18, 5, 'Called when activity is paused', 0),
(19, 5, 'Called when activity is destroyed', 0),
(20, 5, 'Called when activity is resumed', 0),
(21, 6, 'Waterfall', 1),
(22, 6, 'Agile', 0),
(23, 6, 'Spiral', 0),
(24, 6, 'RAD', 0),
(25, 7, 'Understand and document user requirements', 1),
(26, 7, 'Write code', 0),
(27, 7, 'Deploy the software', 0),
(28, 7, 'Perform testing', 0),
(29, 8, 'Sequence diagram', 0),
(30, 8, 'Activity diagram', 0),
(31, 8, 'Interaction diagram', 1),
(32, 8, 'Class diagram', 0),
(33, 9, 'Track and manage changes in code', 1),
(34, 9, 'Design the user interface', 0),
(35, 9, 'Perform unit testing', 0),
(36, 9, 'Plan the project schedule', 0),
(37, 10, 'Ensure software meets requirements and is defect-free', 1),
(38, 10, 'Write code faster', 0),
(39, 10, 'Deploy the software', 0),
(40, 10, 'Analyze requirements', 0),
(41, 11, 'Hypertext Preprocessor', 1),
(42, 11, 'Private Host Protocol', 0),
(43, 11, 'Personal Home Page', 0),
(44, 11, 'None', 0),
(45, 12, '#', 0),
(46, 12, '$', 1),
(47, 12, '@', 0),
(48, 12, '%', 0),
(49, 13, '<!-- comment -->', 0),
(50, 13, '// comment ', 1),
(51, 13, '/* comment */', 0),
(52, 13, '\\\\comment', 0),
(53, 14, 'strlen()', 1),
(54, 14, 'size()', 0),
(55, 14, 'length()', 0),
(56, 14, 'strlength()', 0),
(57, 15, 'export()', 0),
(58, 15, 'include()', 1),
(59, 15, 'import()', 0),
(60, 15, 'require()', 0);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `qid` int(11) NOT NULL,
  `eid` int(11) NOT NULL,
  `qns` text NOT NULL,
  `sn` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`qid`, `eid`, `qns`, `sn`) VALUES
(1, 1, 'Which language is primarily used for Android development?', 1),
(2, 1, 'What does APK stand for in Android?', 2),
(3, 1, 'What is the use of an Intent in Android?', 3),
(4, 1, 'Which component is responsible for user interface in Android?', 4),
(5, 1, 'What is the function of onCreate() in Android Activity?', 5),
(6, 2, 'Which SDLC model follows a sequential design process?', 1),
(7, 2, 'What is the main purpose of requirement analysis?', 2),
(8, 2, 'Which UML diagram shows object interactions over time?', 3),
(9, 2, 'What is version control used for in software development?', 4),
(10, 2, 'What is the primary goal of software testing?', 5),
(11, 5, 'PHP stands for', 1),
(12, 5, 'Which symbol is used to start a PHP variable?', 2),
(13, 5, 'How do you write a single-line comment in PHP?', 3),
(14, 5, 'Which function is used to get the length of a string in PHP?', 4),
(15, 5, 'Which method is used to include the content of one PHP file into another?', 5);

-- --------------------------------------------------------

--
-- Table structure for table `quiz`
--

CREATE TABLE `quiz` (
  `eid` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `total` int(11) NOT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `sahi` int(11) NOT NULL,
  `wrong` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz`
--

INSERT INTO `quiz` (`eid`, `title`, `total`, `tag`, `sahi`, `wrong`, `time`, `date`) VALUES
(1, 'Android Quiz', 5, 'android', 1, -1, 10, '2025-09-14 12:40:39'),
(2, 'Software Development Quiz', 5, 'software', 1, 0, 10, '2025-09-14 12:52:56'),
(5, 'php', 5, 'php', 2, -2, 5, '2025-11-22 12:35:06');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `mob` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `gender`, `college`, `email`, `mob`, `password`, `profile_pic`) VALUES
(6, 'Kiran', 'F', 'ampics', 'kiran@gmail.com', '32076819488', '$2y$10$uwqHV4oq14KlaNFVU.0Awe8KLvHZ1S1tjoWzJlmuE/gItnkYaKjGK', 'uploads/profile_1762756430.jpg'),
(8, 'Virpal', 'M', 'ampics', 'virpal@gmail.com', '1234567889', '$2y$10$0.NCQfQyLs21mfTOZfCjf.GpCxf87JwhxBXwQXJkdS6/XVJmjfIkG', 'default.png'),
(9, 'Baghel Munendrasinh Radheshyam', 'M', 'ampics', 'mohitbaghel086@gmail.com', '08000819488', '$2y$10$W8M8HjCByfQdVJDODwgxJ.cZETZtoXIjwWjQrx.RPlHXd1HjXTScC', 'uploads/profile_1763809951.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `written_answers`
--

CREATE TABLE `written_answers` (
  `id` int(11) NOT NULL,
  `wid` int(11) NOT NULL,
  `qid` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `answer` text DEFAULT NULL,
  `marks_obtained` int(11) DEFAULT 0,
  `is_checked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `written_answers`
--

INSERT INTO `written_answers` (`id`, `wid`, `qid`, `email`, `answer`, `marks_obtained`, `is_checked`) VALUES
(1, 1, 1, 'raj@gmail.com', 'Android is an operating system developed by Google for mobile devices like smartphones, tablets, smart TVs, and wearables. It is based on a modified version of the Linux kernel and is designed primarily for touchscreen devices.\r\n\r\nHere’s a concise breakdown:\r\n\r\nKey Points About Android:\r\n\r\nOpen Source: Android’s source code is available via the Android Open Source Project (AOSP), allowing developers and manufacturers to customize it.\r\n\r\nApps & Play Store: Users can install apps from Google Play Store or other sources.\r\n\r\nProgramming: Android apps are mainly developed in Java, Kotlin, or C++.\r\n\r\nComponents: Android has four main components:\r\n\r\nActivity – user interface screens\r\n\r\nService – background tasks\r\n\r\nBroadcast Receiver – system-wide messages\r\n\r\nContent Provider – manages app data\r\n\r\nVersions: Android has many versions named after desserts (e.g., Cupcake, Pie, Oreo) up to modern numeric versions like Android 13, 14, etc.', 4, 1),
(2, 1, 2, 'raj@gmail.com', 'Features of Android\r\n\r\nOpen Source – Android is based on the Linux kernel and its source code is freely available via AOSP for developers and manufacturers.\r\n\r\nUser-Friendly Interface – Touchscreen interface with icons, gestures, and menus makes it easy to use.\r\n\r\nMultitasking – Run multiple apps simultaneously without affecting performance.\r\n\r\nConnectivity Support – Supports Wi-Fi, Bluetooth, NFC, GPS, and mobile networks.\r\n\r\nCustomizable UI – Users and manufacturers can customize themes, home screens, and widgets.\r\n\r\nGoogle Services Integration – Preloaded apps like Gmail, Google Maps, Play Store, and Google Assistant.\r\n\r\nApp Support – Supports apps written in Java, Kotlin, and C++, with access to millions of apps via Google Play Store.\r\n\r\nNotifications – Real-time push notifications for emails, messages, and apps.\r\n\r\nSecurity Features – Sandboxed apps, permissions system, and regular security updates.', 5, 1),
(3, 1, 3, 'raj@gmail.com', 'Advantages of Android\r\n\r\nOpen Source – Free to use and customize for manufacturers and developers.\r\n\r\nUser-Friendly Interface – Simple, intuitive, and touchscreen-friendly.\r\n\r\nMultitasking – Run multiple apps simultaneously.\r\n\r\nWide App Availability – Millions of apps via Google Play Store.\r\n\r\nCustomizable – Home screens, widgets, themes, and launchers can be personalized.\r\n\r\nHardware Variety – Supports many devices at different price ranges.\r\n\r\nConnectivity – Supports Wi-Fi, Bluetooth, NFC, GPS, and 4G/5G.\r\n\r\nGoogle Services Integration – Gmail, Maps, Drive, Assistant, etc.\r\n\r\nRegular Updates – Frequent system updates and security patches.\r\n\r\nMultimedia Support – Handles audio, video, images, and games efficiently.\r\n\r\nDisadvantages of Android\r\n\r\nSecurity Risks – Open platform can allow malicious apps if not careful.\r\n\r\nFragmentation – Many devices run different versions, causing compatibility issues.\r\n\r\nBattery Drain – Some apps running in the background can drain battery quickly.\r\n\r\nSlower Updates – Device manufacturers may delay OS updates.\r\n\r\nAds and Bloatware – Some devices have pre-installed apps and advertisements.\r\n\r\nPerformance Variation – Low-end devices may have poor performance or lag.\r\n\r\nApp Quality Inconsistency – Not all apps on Play Store are high-quality.', 5, 1),
(4, 1, 1, 'r@gmail.com', 'Android is a mobile operating system developed by Google, primarily used for smartphones, tablets, smart TVs, and wearable devices. It is based on the Linux kernel and is open-source, meaning developers can freely access and modify its code.\r\n\r\nHere’s a clear breakdown:\r\n\r\n1. Purpose\r\n\r\nRuns apps on mobile devices.\r\n\r\nManages hardware like cameras, GPS, sensors, and touchscreen.\r\n\r\nProvides a platform for app developers to create mobile applications.', 4, 1),
(5, 1, 2, 'r@gmail.com', '1. Open Source\r\n\r\nAndroid is based on Linux kernel and its source code is freely available.\r\n\r\nDevelopers and device manufacturers can customize the OS as needed.\r\n\r\n2. User-Friendly Interface\r\n\r\nAndroid provides a touchscreen interface with easy navigation, gestures, and intuitive menus.\r\n\r\nSupports widgets, notifications, and multiple home screens.\r\n\r\n3. Multitasking\r\n\r\nAllows multiple apps to run simultaneously.\r\n\r\nSwitch between apps without closing them.\r\n\r\n4. Connectivity Options\r\n\r\nSupports Wi-Fi, Bluetooth, GPS, NFC, and mobile data.\r\n\r\nEasy integration for internet-based applications.\r\n\r\n5. Application Support\r\n\r\nAccess to Google Play Store, which has millions of apps.\r\n\r\nSupports apps written in Java, Kotlin, and C++', 4, 1),
(6, 1, 3, 'r@gmail.com', 'Disadvantages of Android\r\n\r\nSecurity Risks\r\n\r\nOpen-source nature may allow malware and unauthorized apps.\r\n\r\nFragmentation\r\n\r\nMany devices run different Android versions, causing incompatibility issues.\r\n\r\nBattery Consumption\r\n\r\nSome apps and widgets may drain battery quickly.\r\n\r\nPerformance Issues\r\n\r\nLower-end devices may lag with heavy apps or updates.\r\n\r\nApp Quality Variation\r\n\r\nGoogle Play has both high-quality and low-quality apps.\r\n\r\nUpdates Delay\r\n\r\nNot all devices receive timely OS updates.\r\n\r\nAds & Bloatware\r\n\r\nMany devices come with pre-installed apps and ads.', 4, 1),
(13, 1, 1, 'mohitbaghel086@gmail.com', '1. Operating System (OS)\r\n\r\nAn operating system is software that manages hardware and software resources on a device.\r\n\r\nAndroid allows your phone or tablet to run apps, access the internet, play media, and perform tasks.', 5, 1),
(14, 1, 2, 'mohitbaghel086@gmail.com', '2. Key Features of Android\r\n\r\nOpen Source: Android is based on Linux and is open-source, meaning developers can modify it.\r\n\r\nApp Support: Runs millions of apps from the Google Play Store.\r\n\r\nCustomizable: Device manufacturers (Samsung, Xiaomi, etc.) can customize the interface.\r\n\r\nMultitasking: Can run multiple apps at the same time.\r\n\r\nConnectivity: Supports Wi-Fi, Bluetooth, NFC, and cellular networks.', 4, 1),
(15, 1, 3, 'mohitbaghel086@gmail.com', '1. Security Issues\r\n\r\nAndroid is open-source, so it’s more vulnerable to malware and viruses compared to iOS.\r\n\r\nUsers downloading apps from outside the Google Play Store can get infected.\r\n\r\n2. Fragmentation\r\n\r\nThere are many device manufacturers (Samsung, Xiaomi, OnePlus, etc.) using different versions of Android.\r\n\r\nNot all devices get timely updates, leading to inconsistency in performance and security.\r\n\r\n3. App Quality\r\n\r\nBecause Android is open, some apps may be poorly designed or buggy.\r\n\r\nQuality control is less strict than on iOS.', 3, 1),
(16, 3, 5, 'mohitbaghel086@gmail.com', 'PHP is a server-side scripting language designed primarily for web development but also used as a general-purpose programming language. Let me explain clearly:\r\n\r\n1. Meaning\r\n\r\nPHP originally stood for “Personal Home Page”.\r\n\r\nNow it is officially called “PHP: Hypertext Preprocessor” (a recursive acronym).', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `written_exams`
--

CREATE TABLE `written_exams` (
  `id` int(11) NOT NULL,
  `exam_title` varchar(255) NOT NULL,
  `exam_description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `written_exams`
--

INSERT INTO `written_exams` (`id`, `exam_title`, `exam_description`, `created_at`, `status`) VALUES
(1, 'Andrioid_written exam', 'basic information about android', '2025-09-14 12:55:43', 'active'),
(2, 'Software Engineering', 'basic of software knowledge  ', '2025-10-07 13:30:56', 'active'),
(3, 'php', 'basic of php', '2025-11-22 17:27:44', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `written_exam_questions`
--

CREATE TABLE `written_exam_questions` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `marks` int(11) DEFAULT 5,
  `question_hi` text DEFAULT NULL,
  `question_gu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `written_exam_questions`
--

INSERT INTO `written_exam_questions` (`id`, `exam_id`, `question`, `marks`, `question_hi`, `question_gu`) VALUES
(1, 1, 'what is a Android?', 5, '\"एंड्रॉइड क्या है?', 'એન્ડ્રોઇડ શું છે?'),
(2, 1, 'Features of Android ?', 5, 'एंड्रॉइड की विशेषताएँ ?', 'એન્ડ્રોઇડના ફીચર્સ  ?'),
(3, 1, 'Give disadvantages of android', 5, 'एंड्रॉइड के नुकसान / कमियाँ  ?', 'એન્ડ્રોઇડના નુકસાન / હાનિ  ?'),
(5, 3, 'what is PHP ?', 5, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `written_results`
--

CREATE TABLE `written_results` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `wid` int(11) NOT NULL,
  `score` int(11) DEFAULT 0,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `written_results`
--

INSERT INTO `written_results` (`id`, `email`, `wid`, `score`, `date`) VALUES
(1, 'raj@gmail.com', 1, 14, '2025-09-14 09:44:01'),
(2, 'r@gmail.com', 1, 12, '2025-09-21 09:20:40'),
(3, 'kiran@gmail.com', 1, NULL, '2025-09-21 10:38:57'),
(4, 'kiran@gmail.com', 2, 5, '2025-10-07 10:16:00'),
(5, 'admin@admin.com', 2, 5, '2025-10-07 10:18:32'),
(6, 'r@gmail.com', 2, 5, '2025-10-07 10:33:19'),
(7, 'mohitbaghel086@gmail.com', 1, 12, '2025-11-22 11:52:11'),
(8, 'mohitbaghel086@gmail.com', 3, 4, '2025-11-22 13:01:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`qid`),
  ADD KEY `ansid` (`ansid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`optionid`),
  ADD KEY `qid` (`qid`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`qid`),
  ADD KEY `eid` (`eid`);

--
-- Indexes for table `quiz`
--
ALTER TABLE `quiz`
  ADD PRIMARY KEY (`eid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `written_answers`
--
ALTER TABLE `written_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wid` (`wid`),
  ADD KEY `qid` (`qid`);

--
-- Indexes for table `written_exams`
--
ALTER TABLE `written_exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `written_exam_questions`
--
ALTER TABLE `written_exam_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`);

--
-- Indexes for table `written_results`
--
ALTER TABLE `written_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wid` (`wid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `optionid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `qid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `quiz`
--
ALTER TABLE `quiz`
  MODIFY `eid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `written_answers`
--
ALTER TABLE `written_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `written_exams`
--
ALTER TABLE `written_exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `written_exam_questions`
--
ALTER TABLE `written_exam_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `written_results`
--
ALTER TABLE `written_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answer`
--
ALTER TABLE `answer`
  ADD CONSTRAINT `answer_ibfk_1` FOREIGN KEY (`qid`) REFERENCES `questions` (`qid`) ON DELETE CASCADE,
  ADD CONSTRAINT `answer_ibfk_2` FOREIGN KEY (`ansid`) REFERENCES `options` (`optionid`) ON DELETE CASCADE;

--
-- Constraints for table `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_ibfk_1` FOREIGN KEY (`qid`) REFERENCES `questions` (`qid`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`eid`) REFERENCES `quiz` (`eid`) ON DELETE CASCADE;

--
-- Constraints for table `written_answers`
--
ALTER TABLE `written_answers`
  ADD CONSTRAINT `written_answers_ibfk_1` FOREIGN KEY (`wid`) REFERENCES `written_exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `written_answers_ibfk_2` FOREIGN KEY (`qid`) REFERENCES `written_exam_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `written_exam_questions`
--
ALTER TABLE `written_exam_questions`
  ADD CONSTRAINT `written_exam_questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `written_exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `written_results`
--
ALTER TABLE `written_results`
  ADD CONSTRAINT `written_results_ibfk_1` FOREIGN KEY (`wid`) REFERENCES `written_exams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
