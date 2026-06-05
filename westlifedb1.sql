-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 04, 2026 at 06:02 PM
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
-- Database: `westlifedb1`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `about_id` int(11) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `albummembers`
--

CREATE TABLE `albummembers` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `album_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `album_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `release_year` year(4) NOT NULL,
  `descriptions` text NOT NULL,
  `cover_image` varchar(500) NOT NULL,
  `spotify_link` varchar(500) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`album_id`, `title`, `release_year`, `descriptions`, `cover_image`, `spotify_link`) VALUES
(9, 'Wild Dreams', '2021', 'Westlife comeback album featuring Starlight and My Hero.', 'https://i.scdn.co/image/ab67616d0000b273383a6650550988209af42960', ''),
(10, 'Spectrum', '2019', 'Features Hello My Love and Better Man.', 'https://upload.wikimedia.org/wikipedia/en/4/4f/Westlife_-_Spectrum.png', ''),
(11, 'Gravity', '2010', 'Includes the hit song Safe.', 'https://upload.wikimedia.org/wikipedia/en/4/4e/Gravity_Westlife.png', ''),
(12, 'Where We Are', '2009', 'Contains What About Now.', 'https://upload.wikimedia.org/wikipedia/en/6/6d/Westlife_-_Where_We_Are.jpg', ''),
(13, 'Back Home', '2007', 'Features Home and Us Against The World.', 'https://upload.wikimedia.org/wikipedia/en/2/2f/Westlife_-_Back_Home.jpg', ''),
(14, 'The Love Album', '2006', 'Collection of classic love songs.', 'https://upload.wikimedia.org/wikipedia/en/a/aa/TheLoveAlbum2.jpg', ''),
(15, 'Face To Face', '2005', 'Includes You Raise Me Up.', 'https://upload.wikimedia.org/wikipedia/en/2/22/Westlife-facetoface.jpg', ''),
(16, 'The Ultimate Collection', '2022', 'Greatest hits collection celebrating 25 years.', 'https://linkstorage.linkfire.com/medialinks/images/667cade8-913f-4017-8a72-3ff0d86ee102/artwork-440x440.jpg', 'https://music.apple.com/us/album/25-the-ultimate-collection/1847703970'),
(17, 'Coast to Coast', '2000', '', 'https://upload.wikimedia.org/wikipedia/en/3/3f/Westlife-CoasttoCoastEuropeanEdition.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `homepage`
--

CREATE TABLE `homepage` (
  `id` int(11) NOT NULL,
  `hero_title` varchar(255) DEFAULT 'WESTLIFE',
  `hero_subtitle` varchar(255) DEFAULT 'Timeless music and unforgettable memories',
  `hero_image` varchar(500) DEFAULT '',
  `btn_text` varchar(100) DEFAULT 'EXPLORE MUSIC',
  `btn_link` varchar(500) DEFAULT 'albums.php',
  `facebook` varchar(500) DEFAULT '#',
  `instagram` varchar(500) DEFAULT '#',
  `twitter` varchar(500) DEFAULT '#',
  `youtube` varchar(500) DEFAULT '#',
  `spotify` varchar(500) DEFAULT '#'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage`
--

INSERT INTO `homepage` (`id`, `hero_title`, `hero_subtitle`, `hero_image`, `btn_text`, `btn_link`, `facebook`, `instagram`, `twitter`, `youtube`, `spotify`) VALUES
(1, 'WESTLIFE', 'Timeless music and unforgettable memories', '', 'EXPLORE MUSIC', 'albums.php', '#', '#', '#', '#', '#');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `name`, `role`, `description`, `image`) VALUES
(1, 'Shane Filan', 'Lead Vocalist', 'Known for emotional performances and powerful vocals that helped define Westlifes timeless sound.', 'https://bookingagentinfo.com/wp-content/uploads/2022/06/Shane-Filan-2.jpg'),
(2, 'Mark Feehily', 'Lead Vocalist', 'Famous for incredible high notes and soulful ballads loved by millions around the world.', 'https://static.standard.co.uk/2022/11/28/18/eeb2336c19e4249e2aa11d088ea7e332Y29udGVudHNlYXJjaGFwaSwxNjY5NzQzNDYz-2.65774002.jpg?crop=8:5,smart&quality=75&auto=webp&width=1000'),
(3, 'Kian Egan', 'Vocalist', 'Brings energy and charisma to every performance with strong harmonies and stage presence.', 'https://focus.independent.ie/thumbor/ngXsPfVHtaZMYoYBJYm3uB6Oq8c=/0x8:1500x835/960x640/prod-mh-ireland/c2f17a52-bb51-11ed-900e-0210609a3fe2.jpg'),
(4, 'Nicky Byrne', 'Vocalist', 'Loved for his charm, warm personality, and unforgettable connection with fans worldwide.', 'https://goss.ie/wp-content/uploads/2018/02/Gossies-Awards-2018-120-696x536.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `role`) VALUES
(5, 'admin', '$2y$10$KRlbjqMJ..SFqY2tfDh3Oed6k0iCJOoeEg5jLlavjBHY6hsKz1L/m', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`about_id`);

--
-- Indexes for table `albummembers`
--
ALTER TABLE `albummembers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`album_id`);

--
-- Indexes for table `homepage`
--
ALTER TABLE `homepage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `album_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `homepage`
--
ALTER TABLE `homepage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `albummembers`
--
ALTER TABLE `albummembers`
  ADD CONSTRAINT `albummembers_ibfk_1` FOREIGN KEY (`id`) REFERENCES `albums` (`album_id`) ON DELETE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
