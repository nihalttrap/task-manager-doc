-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 02:15 PM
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
-- Database: `task_manager`
--

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','complete') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `title`, `description`, `due_date`, `status`) VALUES
(1, 1, 'developer', 'frontend fresher are hiring..', '2004-02-04', 'pending'),
(4, 8, 'don', 'mafia', '2004-02-04', 'pending'),
(5, 9, 'fire fighter', 'water base pokemon', '2005-02-04', 'complete'),
(6, 14, 'deepak', 'user', '2011-12-12', 'complete'),
(8, 17, 'newtron', '...e', '2020-02-12', 'complete');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `join_date` date DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `join_date`, `profile_photo`) VALUES
(1, 'nihal', 'nihal1@gmail.com', '$2y$10$mKs9FAc20eOaKE.ZbNKqnO/qjx5GDArjnAWoqWOD4ugGj8byRc4We', '2025-10-06', 'uploads/68e41d1d5693e_Screenshot 2025-10-04 235200.png'),
(2, 'nidhi', 'nidhi@gmail.com', '$2y$10$tP2sG0KTvaCBp5/mQOLLBOOzrBADB.OU4FfjQjQG3JXHiBCweKFh6', '2025-10-06', NULL),
(3, 'madhu', 'madhu@gmail.com', '$2y$10$wovmoTrL1SBszWWhZtyWBuYxVSuqsU6yLcvT461kIt/piB0OPDFZy', '2025-10-06', NULL),
(4, 'sdac', 'sdac@gmail.com', '$2y$10$JxKg0vW.5ohdukKhPSO1Mu03R5Hd79SrMrVgVmiZ2v.i.cwzlAczG', '2025-10-14', NULL),
(5, 'nihalttrap', 'nihaltrap@gmail.com', '$2y$10$aSSWlYRoRyt5wTqXB.nQJeqSO4OJvLL66X7JJdhWdOyl2ilnUtvra', '2025-10-14', NULL),
(6, 'indi', 'indi@gmail.com', '$2y$10$Nqd2NlSN4zdcBzmx/dFzAegTxmPSbPjxRo20ItTA.qzbhbJngJ2si', '2025-10-14', NULL),
(7, 'neto', 'neto@gmail.com', '$2y$10$qgMj2AbtvA2yOZpD4cTLiO1/My41owFCSHGcXGimI05t4nqapN5a.', '2025-10-17', NULL),
(8, 'om', 'om@gmail.com', '$2y$10$DkFwIIgxFLp.FRpA58EkjuLO5X6IGLje0sF3u1xHofNYEmq3lTkG6', '2025-10-17', '68f1fafc5d40b_WIN_20240108_08_21_29_Pro.jpg'),
(9, 'fox', 'fox@gmail.com', '$2y$10$8/eustPz1DnrTOXWnWqRGudjQ2kHpGoBMpdBrYUULpgLPDmcifWsC', '2025-10-19', '68f537e69bf54_WIN_20240108_08_22_05_Pro.jpg'),
(14, 'deepak', 'deepak@gmail.com', '$2y$10$uYG1yk5DZwUn6yH.Nd3Dd.1N3GuuyaXCDbBJaMfKBuN.fa6rnxc3C', '2025-10-22', '68f8c1b1c26e9_526075872_18057915419522232_4856849906717792507_n.jpg'),
(17, 'india', 'india@gmail.com', '$2y$10$5lbCaSlPWjkdnkI8rNfkK.dS3uLCS8owqILCo9CoIUziBUybOjJYa', '2025-10-22', 'uploads/profile_17_68f8c74278f23.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
