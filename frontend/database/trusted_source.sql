-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 24, 2026 at 09:05 PM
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
-- Database: `trusted source`
--

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `achievementID` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `flavourText` varchar(40) NOT NULL,
  `image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`achievementID`, `name`, `flavourText`, `image`) VALUES
(1, 'Baby Steps', 'Make Your First Post', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/trophy.png'),
(6, 'Yours Counts', 'Vote on a Post', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/trophy.png'),
(8, 'For Later', 'Save a Post', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/trophy.png'),
(9, 'My Opinion is...', 'Make a Comment', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/trophy.png'),
(10, 'I have Questions', 'Make 10 Posts', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/sketch1787220851318.png'),
(11, 'Making a Difference', 'Vote for 10 Posts', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/sketch1787220851318.png'),
(12, 'I Know What I\'m Doing', 'Reach max trust rank', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/sketch1787220866885.png'),
(13, 'Make it My Own', 'Edit your profile', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787220910/trophy.png');

-- --------------------------------------------------------

--
-- Table structure for table `aquiredachievements`
--

CREATE TABLE `aquiredachievements` (
  `userID` int(11) NOT NULL,
  `achievementID` int(11) NOT NULL,
  `recievedAT` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aquiredachievements`
--

INSERT INTO `aquiredachievements` (`userID`, `achievementID`, `recievedAT`) VALUES
(2, 1, '2026-08-20 13:16:08'),
(2, 6, '2026-08-23 20:02:11'),
(2, 8, '2026-08-23 20:02:11'),
(9, 1, '2026-08-20 13:21:21'),
(9, 6, '2026-08-23 18:00:14'),
(9, 8, '2026-08-23 18:00:14'),
(9, 9, '2026-08-23 18:00:14'),
(10, 6, '2026-08-24 18:08:22'),
(10, 8, '2026-08-24 18:08:22'),
(10, 9, '2026-08-24 18:08:22'),
(11, 6, '2026-08-24 19:39:22'),
(11, 8, '2026-08-24 19:39:22'),
(12, 1, '2026-08-24 20:35:54'),
(12, 6, '2026-08-24 20:34:11'),
(12, 8, '2026-08-24 20:34:11'),
(12, 9, '2026-08-24 20:34:11');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `commentID` int(11) NOT NULL,
  `body` text NOT NULL,
  `postID` int(11) NOT NULL,
  `userID` int(11) NOT NULL DEFAULT 1,
  `likes` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`commentID`, `body`, `postID`, `userID`, `likes`) VALUES
(1, 'You did it!', 15, 9, 2),
(2, 'You did it!', 15, 9, 0),
(3, 'You did it!', 15, 9, 1),
(4, 'You did it!', 15, 9, 0),
(5, 'Yeah I can see the post it seems to be working', 14, 1, 2),
(6, 'I haven\'t cooked pork belly before so I appreciate any feedback', 20, 9, 0),
(7, 'If anyone knows any techniques that would also help', 20, 9, 0),
(8, 'It\'s extremely difficult to cook', 20, 10, 1),
(11, 'I like porkbelly', 20, 12, 0);

-- --------------------------------------------------------

--
-- Table structure for table `flags`
--

CREATE TABLE `flags` (
  `flagID` int(11) NOT NULL,
  `flagReason` varchar(100) NOT NULL,
  `body` varchar(100) NOT NULL,
  `postID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flags`
--

INSERT INTO `flags` (`flagID`, `flagReason`, `body`, `postID`) VALUES
(31, 'Gore', 'I don\'t like the post ', 20);

-- --------------------------------------------------------

--
-- Table structure for table `postimages`
--

CREATE TABLE `postimages` (
  `imageID` int(11) NOT NULL,
  `postID` int(11) NOT NULL,
  `imageURL` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `postimages`
--

INSERT INTO `postimages` (`imageID`, `postID`, `imageURL`) VALUES
(10, 15, 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787332040/tlhzqg39hcfbcf3dpep5.png'),
(11, 15, 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787332041/uo8ofhczgxw8ah8tbyon.png'),
(12, 21, 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787596550/jlsdiy9sp4trquf6bdkl.jpg'),
(13, 21, 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787596553/hdotov5i1yd6d3tutzjx.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `postID` int(11) NOT NULL,
  `title` varchar(40) NOT NULL,
  `body` text NOT NULL,
  `archived` tinyint(1) DEFAULT 0,
  `userID` int(11) NOT NULL,
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`postID`, `title`, `body`, `archived`, `userID`, `createdAt`) VALUES
(14, 'How do I make a post on here?', 'I need to test some features on here and for that I need to make a post How would I do that?', 1, 9, '2026-08-15 18:38:40'),
(15, 'Post with images??', 'Can you make a post with one or more images? I want to show off some of my art', 1, 9, '2026-08-17 19:07:21'),
(18, 'I\'m making my first post', 'I have no idea what to ask though. Does anyone have any ideas?', 1, 2, '2026-08-17 20:01:43'),
(20, 'Ideal Temperature for porkbelly?', 'I\'m cooking a pork belly and I don\'t know what the ideal temperature for it is. What would you guys say is the best for the juiciest pork belly?', 0, 9, '2026-08-17 17:46:27'),
(21, 'How to make a good guide for youtube', 'I want to make guides on youtube but have no idea where to start any advice is appreciated.', 0, 12, '2026-08-24 20:35:54');

-- --------------------------------------------------------

--
-- Table structure for table `replies`
--

CREATE TABLE `replies` (
  `replyID` int(11) NOT NULL,
  `commentID` int(11) NOT NULL,
  `body` text NOT NULL,
  `likes` int(11) NOT NULL DEFAULT 0,
  `userID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `replies`
--

INSERT INTO `replies` (`replyID`, `commentID`, `body`, `likes`, `userID`) VALUES
(1, 1, 'Yeah I did', 1, 9),
(2, 1, 'Yeah I did', 0, 9),
(3, 5, 'Nice so I can move on to testing some other features ', 1, 9),
(4, 6, 'I don\'t have any feedback', 0, 11),
(9, 7, 'I don\'t any', 0, 11),
(10, 6, 'Please be constuctive', 0, 9),
(11, 8, 'I agree', 0, 12);

-- --------------------------------------------------------

--
-- Table structure for table `saves`
--

CREATE TABLE `saves` (
  `postID` int(11) NOT NULL,
  `userID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saves`
--

INSERT INTO `saves` (`postID`, `userID`) VALUES
(15, 9),
(18, 2),
(18, 11),
(20, 10),
(20, 12);

-- --------------------------------------------------------

--
-- Table structure for table `taglinks`
--

CREATE TABLE `taglinks` (
  `tagID` int(11) NOT NULL,
  `postID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taglinks`
--

INSERT INTO `taglinks` (`tagID`, `postID`) VALUES
(2, 14),
(2, 20),
(5, 18),
(5, 21),
(7, 15),
(10, 21);

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `tagID` int(11) NOT NULL,
  `tagName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`tagID`, `tagName`) VALUES
(1, 'Gaming'),
(2, 'Cooking'),
(3, 'Wellness'),
(4, 'Fitness'),
(5, 'Advice'),
(6, 'Nature'),
(7, 'Technology'),
(8, 'Work'),
(9, 'Self Defence'),
(10, 'Recommendations');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `trustRank` varchar(20) NOT NULL,
  `email` varchar(225) NOT NULL,
  `bio` varchar(1000) DEFAULT NULL,
  `password` varchar(1000) NOT NULL,
  `profileImage` varchar(300) DEFAULT NULL,
  `bannerImage` varchar(300) DEFAULT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `username`, `trustRank`, `email`, `bio`, `password`, `profileImage`, `bannerImage`, `role`) VALUES
(1, 'testing', 'untrusted', 'test@gmail.com', NULL, '$2y$10$KDqD57CvsYobtwcZ89osrOpnqXa6Q9o16qdPs/d3H8sWuHjMwxlTO', NULL, NULL, 'user'),
(2, 'a', 'Slightly Credible', 'a@a', NULL, '$2y$10$Qx6VWErYBS6NPzjP0NZB9urXQ4Sn3IYo5KLM.nlPWFBTI.pGJ7LTS', NULL, NULL, 'user'),
(9, 'Most Trusted Admin', 'Fully Trusted', 'admin@tsSocials.co.za', 'Trying my best', '$2y$10$uO2MIAtunyIw4uK6csUo5OHHPRvlTUs80Q86Epy5M4ub0rAt02XAG', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787507651/pb02po7xxsiuahezum4k.jpg', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787507647/gnhmz1nsq3cci33ny2qv.jpg', 'admin'),
(10, 'Niccivz', 'Slightly Credible', 'niccivz@outlook.com', NULL, '$2y$10$DCEJa4IjxSMIk1JtcmkD0eOff3cY.xaC0yexS88gid9aMVMjRwHia', NULL, NULL, 'user'),
(11, 'New', 'Slightly Credible', 'new@gmail.com', NULL, '$2y$10$PAdiiVaDXlgkGAEwV3WTcuxYHpT97g0sgOz7QFmAoSnGDs.h7W1N.', NULL, NULL, 'user'),
(12, 'Cool', 'Mostly Reliable', 'cool@gmail.com', 'Doing cool things', '$2y$10$mKFfBfhsp2qY1IjreAWe8uJos3Fg.CIYgxfLtv6y0noO.Ocf.MKmi', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787596823/cbrizco4yz0ijbsixrph.jpg', 'https://res.cloudinary.com/kxpeig7f/image/upload/v1787596789/egeb5aspebt0ld4hk2qe.jpg', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `votedfor`
--

CREATE TABLE `votedfor` (
  `userID` int(11) NOT NULL,
  `postID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votedfor`
--

INSERT INTO `votedfor` (`userID`, `postID`) VALUES
(2, 18),
(9, 15),
(10, 20),
(11, 20),
(12, 20);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`achievementID`);

--
-- Indexes for table `aquiredachievements`
--
ALTER TABLE `aquiredachievements`
  ADD PRIMARY KEY (`userID`,`achievementID`),
  ADD KEY `achievementID` (`achievementID`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`commentID`),
  ADD KEY `postID` (`postID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `flags`
--
ALTER TABLE `flags`
  ADD PRIMARY KEY (`flagID`),
  ADD KEY `postID` (`postID`);

--
-- Indexes for table `postimages`
--
ALTER TABLE `postimages`
  ADD PRIMARY KEY (`imageID`),
  ADD KEY `postID` (`postID`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`postID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `replies`
--
ALTER TABLE `replies`
  ADD PRIMARY KEY (`replyID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `commentID` (`commentID`);

--
-- Indexes for table `saves`
--
ALTER TABLE `saves`
  ADD PRIMARY KEY (`postID`,`userID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `taglinks`
--
ALTER TABLE `taglinks`
  ADD PRIMARY KEY (`tagID`,`postID`),
  ADD KEY `postID` (`postID`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`tagID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `votedfor`
--
ALTER TABLE `votedfor`
  ADD PRIMARY KEY (`userID`,`postID`),
  ADD KEY `postID` (`postID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `achievementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `commentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `flags`
--
ALTER TABLE `flags`
  MODIFY `flagID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `postimages`
--
ALTER TABLE `postimages`
  MODIFY `imageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `postID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `replies`
--
ALTER TABLE `replies`
  MODIFY `replyID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `tagID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aquiredachievements`
--
ALTER TABLE `aquiredachievements`
  ADD CONSTRAINT `aquiredachievements_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `aquiredachievements_ibfk_2` FOREIGN KEY (`achievementID`) REFERENCES `achievements` (`achievementID`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `flags`
--
ALTER TABLE `flags`
  ADD CONSTRAINT `flags_ibfk_1` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`);

--
-- Constraints for table `postimages`
--
ALTER TABLE `postimages`
  ADD CONSTRAINT `postimages_ibfk_1` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `replies`
--
ALTER TABLE `replies`
  ADD CONSTRAINT `replies_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `replies_ibfk_2` FOREIGN KEY (`commentID`) REFERENCES `comments` (`commentID`);

--
-- Constraints for table `saves`
--
ALTER TABLE `saves`
  ADD CONSTRAINT `postID` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`) ON DELETE CASCADE,
  ADD CONSTRAINT `saves_ibfk_1` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`),
  ADD CONSTRAINT `saves_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `taglinks`
--
ALTER TABLE `taglinks`
  ADD CONSTRAINT `taglinks_ibfk_1` FOREIGN KEY (`tagID`) REFERENCES `tags` (`tagID`),
  ADD CONSTRAINT `taglinks_ibfk_2` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`);

--
-- Constraints for table `votedfor`
--
ALTER TABLE `votedfor`
  ADD CONSTRAINT `votedfor_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `votedfor_ibfk_2` FOREIGN KEY (`postID`) REFERENCES `posts` (`postID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
