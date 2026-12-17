-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sql305.infinityfree.com
-- Generation Time: Dec 10, 2026 at 09:28 AM
-- Server version: 11.8.10-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43016812_neithan_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_links`
--

CREATE TABLE `contact_links` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '',
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact_links`
--

INSERT INTO `contact_links` (`id`, `name`, `url`, `description`, `sort_order`) VALUES
(1, 'Email', 'mailto:neithangula0@gmail.com', 'neithangula0@gmail.com', 1),
(2, 'Phone', 'tel:09204698967', '09204698967', 2),
(3, 'GitHub', 'https://github.com/Neith-non/', NULL, 3),
(4, 'LinkedIn', 'https://www.linkedin.com/in/neithan-deniel-gula-32a8a33a7/', NULL, 4),
(5, 'Facebook', 'https://www.facebook.com/neithhateneith', NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `personal_info`
--

CREATE TABLE `personal_info` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `tagline` text NOT NULL,
  `school` varchar(150) NOT NULL,
  `course` varchar(150) NOT NULL,
  `photo_url` varchar(255) NOT NULL,
  `contact_heading` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_info`
--

INSERT INTO `personal_info` (`id`, `name`, `tagline`, `school`, `course`, `photo_url`, `contact_heading`) VALUES
(1, 'Neithan Deniel B. Gula', 'I build the engines that make the web run and the games play.', 'Western Mindanao State University', 'College of Computing Studies - BSCS', '', 'Let\'s build something.');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `year` varchar(4) NOT NULL,
  `start_month` varchar(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `year`, `start_month`, `title`, `link`, `description`, `image_url`, `sort_order`) VALUES
(2, '2025', 'Dec', 'RoBai (Robot Buddy)', NULL, 'A game concept focusing on customization and social interaction. Players utilize a \"Scrap Yard\" mechanic to find parts and build unique robots. Features include collaborative photo modes and social lobbies.', 'images/uploads/b2cc4bf16699b0cdfedebd121788166d.png', 2),
(3, '2026', 'Jan', 'Student Clearance System', NULL, 'A full-stack web application designed for the College of Computing Studies. Streamlines the semester clearance process by digitizing signatures and database management for student records.', NULL, 4),
(4, '2025', 'April', 'Pokedex', 'https://pokedexnitan.netlify.app/', 'Simple UI/UX 1st year web dev API usage of Pokemon using HTML/CSS/JS.', '/images/pokedex.png', 1),
(5, '2025', 'Dec', 'RoBai (Robot Buddy)', NULL, 'A game concept focusing on customization and social interaction. Players utilize a \"Scrap Yard\" mechanic to find parts and build unique robots. Features include collaborative photo modes and social lobbies.', NULL, 3),
(6, '2026', 'Jan', 'Student Clearance System', NULL, 'A full-stack web application designed for the College of Computing Studies. Streamlines the semester clearance process by digitizing signatures and database management for student records.', NULL, 5),
(7, '2026', 'Feb', 'Saint Joseph Calendar Of Event System', 'https://www.facebook.com/share/p/1EoK7kpjG4/', 'We built this web application using PHP and MySQL as a core requirement during my internship at Saint Joseph School in Zamboanga City. It helps the school organize and schedule events online instead of using manual tracking. A key feature is automated conflict checking: the system makes sure events do not overlap and checks that assigned people, like students or staff, are actually free and not double-booked.', 'images/uploads/7b4fe3f58aba3d3cdf5a7f620537f2e4.jpg', 6);

-- --------------------------------------------------------

--
-- Table structure for table `project_tags`
--

CREATE TABLE `project_tags` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `tag` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_tags`
--

INSERT INTO `project_tags` (`id`, `project_id`, `tag`) VALUES
(25, 3, 'PHP'),
(26, 3, 'MySQL'),
(27, 3, 'HTML/CSS'),
(32, 2, 'Kotlin'),
(33, 2, 'XML'),
(34, 2, 'MySQL'),
(43, 7, 'PHP'),
(44, 7, 'MySQL'),
(45, 7, 'Javascript'),
(46, 7, 'HTML/CSS');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `category`, `name`, `level`) VALUES
(1, 'Languages', 'C++', 8),
(2, 'Languages', 'Python', 7),
(3, 'Languages', 'PHP', 6),
(4, 'Backend & DB', 'Node.js', 4),
(5, 'Backend & DB', 'MySQL', 5),
(6, 'Backend & DB', 'Express', 4),
(7, 'Frontend', 'HTML / CSS', 5),
(8, 'Frontend', 'Tailwind', 4),
(9, 'Frontend', 'EJS Templates', 5),
(10, 'Core Stats', 'Backend Logic', 8),
(11, 'Core Stats', 'UI Designing', 7),
(12, 'Core Stats', 'Problem Solving', 8),
(13, 'Languages', 'C++', 8),
(14, 'Languages', 'Python', 7),
(15, 'Languages', 'PHP', 6),
(16, 'Backend & DB', 'Node.js', 4),
(17, 'Backend & DB', 'MySQL', 5),
(18, 'Backend & DB', 'Express', 4),
(19, 'Frontend', 'HTML / CSS', 5),
(20, 'Frontend', 'Tailwind', 4),
(21, 'Frontend', 'EJS Templates', 5),
(22, 'Core Stats', 'Backend Logic', 8),
(23, 'Core Stats', 'UI Designing', 7),
(24, 'Core Stats', 'Problem Solving', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_links`
--
ALTER TABLE `contact_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_info`
--
ALTER TABLE `personal_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_tags`
--
ALTER TABLE `project_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_links`
--
ALTER TABLE `contact_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `project_tags`
--
ALTER TABLE `project_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `project_tags`
--
ALTER TABLE `project_tags`
  ADD CONSTRAINT `project_tags_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
