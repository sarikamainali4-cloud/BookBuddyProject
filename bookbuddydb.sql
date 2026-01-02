-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 12:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookbuddydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `added_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `book_image` varchar(255) DEFAULT NULL,
  `type` enum('Normal','Premium') NOT NULL DEFAULT 'Normal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `genre`, `description`, `image`, `pdf_file`, `price`, `added_date`, `book_image`, `type`) VALUES
(12, 'Beyond the Broken Mirror', 'Hamza Mugeni', '978-1-84356-001-4', 'Fantasy', '“Beyond the Broken Mirror” is a fantasy story about Mrefu, a young man who finds an ancient mirror that reveals hidden truths about himself. Guided by Taara and chased by Njuha, he travels through magical lands where each challenge reflects his inner fears and forgotten memories. Blending folklore, adventure, and self-discovery, the story shows Mrefu journey to understand his identity and heal his past.', NULL, 'uploads/1765446262_beyond-the-broken-mirror-obooko.pdf', 800.00, '2025-12-11 09:44:22', 'uploads/1765446262_beyond-the-broken-mirror-image.jpg', 'Normal');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`, `description`) VALUES
(1, 'Fantasy', 'These stories feature magic, mythical creatures, or entire made-up worlds. They often involve a great quest or a battle between good and evil forces.'),
(3, 'Mystery', 'The main character, often a detective, works to solve a crime or uncover a hidden secret. They must gather clues and put the pieces of the puzzle together.'),
(4, 'Thriller / Suspense', 'These stories are fast-paced and create a lot of tension, making the reader feel nervous. The hero is usually racing against time to stop a dangerous threat.'),
(5, 'Horror', 'The goal of this genre is to scare the reader by using monsters, ghosts, or terrifying situations. It focuses on feelings of dread and fear.'),
(6, 'Romance', 'These books center on the development of a love story between the main characters. They must overcome obstacles to achieve a satisfying and happy ending together.'),
(8, 'Action & Adventure', 'The plot involves a protagonist who undertakes a challenging and often dangerous quest or journey. The focus is on excitement, risk, and high-stakes situations.');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `viewed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `user_id`, `book_id`, `viewed_at`) VALUES
(7, 16, 12, '2025-12-11 17:11:45');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `plan_type` varchar(50) DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `book_id`, `method`, `status`, `amount`, `plan_type`, `start_time`, `end_time`, `created_at`) VALUES
(1, 1, 2, '', 'Completed', 600.00, 'N/A', NULL, NULL, '2025-11-12 20:56:22'),
(2, 1, 3, '', 'Completed', 450.00, 'N/A', NULL, NULL, '2025-11-12 20:56:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `user_type` enum('normal','premium') DEFAULT 'normal',
  `role` varchar(33) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `phone`, `address`, `user_type`, `role`) VALUES
(10, 'Sagar Mainali', 'sagar123', 'sagar2@gmail.com', '9878695456', 'Jhapa', 'normal', 'user'),
(12, 'Yogesh Mishra', 'yogesh123', 'yogi@gmail.com', '9843432345', 'Bhaktapur', 'normal', 'user'),
(13, 'Chandra Bimali', 'chandra123', 'chandra@gmail.com', '9806956834', 'Ilam', 'premium', 'user'),
(14, 'Aashika Lamichanne', 'aashika123', 'ashu44@gmail.com', '9806953423', 'Bhaktapur', 'normal', 'user'),
(15, 'Manish Rai', 'Manish123', 'rai@gmail.com', '9734854534', 'Bhaktapur', 'normal', 'user'),
(16, 'Sita Dangal', 'sita1234', 'sita22@gmail.com', '9658345629', 'Pokhara', 'normal', 'user'),
(18, 'Sarika Mainali', 'admin123', 'admin123@gmail.com', '984637248321', 'Jhapa', 'normal', 'admin'),
(19, 'Happy sharma', 'happy123', 'happy22@gmail.com', '847745958', 'Sinamangal\r\n', 'normal', 'user'),
(20, 'Nitisha Uperity', 'guthey12', 'nitu22@gmail.com', '8675438456', 'Bhaktapur', 'premium', 'user'),
(21, 'Rakesh Sai', 'rakesh123', 'sai@1334.com', '4567890432', 'pokhara', 'normal', 'user'),
(22, 'Ram Bhadur', 'ram12345', 'ram44@gmail.com', '9843423457', 'kathmandu', 'premium', 'user'),
(23, 'Lucky Bhadur', 'lucky123', 'luck22@gmail.com', '65748395', 'Bouddha', 'normal', 'user'),
(24, 'Nishal Tamang', 'nishal123', 'nishu11@gmail.com', '9875453235', 'chitwan', 'premium', 'user'),
(25, 'Khushi Pathak', 'khushi123', 'khushi12@gmail.com', '9854367543', 'janakpur', 'premium', 'user'),
(26, 'Kamana Bohara', 'kamana123', 'kamana1@gmail.com', '985743456', 'makalbari', 'normal', 'user'),
(27, 'Rita Kapoor', 'rita123', 'rita1@gmail.com', '9876434567', 'janakpur', 'normal', 'user'),
(28, 'Pooja Rai', 'pooja123', 'pooja1@gmail.com', '9875456345', 'Palpa', 'normal', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `history_ibfk_2` (`book_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `history_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
