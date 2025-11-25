-- phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 23, 2018 at 03:15 PM
-- Server version: 10.1.31-MariaDB
-- PHP Version: 7.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `id7234080_seba`
--

-- --------------------------------------------------------

--
-- Table structure for table `donate`
--

CREATE TABLE `donate` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `amount` double NOT NULL,
  `card_no` varchar(255) NOT NULL,
  `cvv` varchar(10) NOT NULL,
  `trans_date` date NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donate`
--

INSERT INTO `donate` (`id`, `user_name`, `user_id`, `amount`, `card_no`, `cvv`, `trans_date`, `date_time`) VALUES
(1, 'asdad', 'asdsad', 25333, '1213213123', '123', '2018-09-11', '2018-09-13 04:26:32'),
(2, 'Jessica', '2', 15000, '8569742356894125', '523', '2018-09-13', '2018-09-13 04:37:02'),
(3, 'Smith', '2', 12500, '2365876545678976', '346', '2018-09-18', '2018-09-18 13:16:16'),
(4, 'katha', '3', 23000, '2341567839078657', '423', '2018-09-19', '2018-09-19 05:00:19'),
(5, 'rai', '3', 10000, '5674365893245678', '452', '2018-09-19', '2018-09-19 05:01:12'),
(6, 'rani', '3', 7520, '1234567890098765', '521', '2018-09-19', '2018-09-19 05:02:01'),
(7, 'denis', '2', 20000, '1234567890098765', '456', '2018-09-19', '2018-09-19 05:03:15'),
(8, 'suzi', '2', 852000, '1234567890098765', '452', '2018-09-19', '2018-09-19 05:04:03'),
(9, 'divya', '2', 40000, '1234567890098765', '789', '2018-09-19', '2018-09-19 05:05:13'),
(10, 'messi', '2', 1000, '1234567890098765', '423', '2018-09-19', '2018-09-19 05:06:31'),
(11, 'sreya', '3', 63244, '1234567890098765', '752', '2018-09-19', '2018-09-19 05:07:26'),
(12, 'ditipriya', '3', 78966, '1234567890098765', '456', '2018-09-19', '2018-09-19 05:08:11'),
(13, 'diya', '5', 78966, '1234567890098761', '789', '2018-09-19', '2018-09-19 05:13:05'),
(14, 'rani', '5', 789566, '1234567890098765', '789', '2018-09-19', '2018-09-19 05:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `place` varchar(255) NOT NULL,
  `event_on` varchar(255) NOT NULL,
  `event_time` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `picture1` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `ph_no` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `ph_no`, `message`, `date_time`) VALUES
(1, 'John Doe', 'john@example.com', '8574965236', 'Hello', '2018-09-16 17:59:59'),
(2, 'Avijit mal', '', '', '', '2018-09-23 06:52:57'),
(3, 'Avijit banerjee', 'abhijit.banerjee2222@gmail.com', '9239023760', 'TRY TO IMPROVE YOUR WEBSITE.', '2018-09-23 07:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `news_on` varchar(255) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `picture` varchar(255) NOT NULL,
  `upload_at` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `p_id` varchar(255) NOT NULL,
  `address` longtext NOT NULL,
  `quantity` double NOT NULL,
  `price` double NOT NULL,
  `order_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `phone`, `p_id`, `address`, `quantity`, `price`, `order_at`, `status`) VALUES
(1, 'dsd;fkl ;sdf;lsd', '89897', '2', 'sdsdfsdf', 1, 200, '2018-09-23 05:14:07', '1'),
(2, 'Avi', '9239023760', '5', 'Na', 1, 435, '2018-09-23 07:59:16', '1'),
(3, 'Koustavi das', '8276076525', '2', 'Chandannagar', 1, 200, '2018-09-23 08:47:22', '1'),
(4, 'K das', '9903410499', '1', 'Chandannagar', 2, 640, '2018-09-23 12:52:15', '1');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `price` double NOT NULL,
  `p_catagory` varchar(255) NOT NULL,
  `material` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `p_content` varchar(255) NOT NULL,
  `fragrence` varchar(255) NOT NULL,
  `load_capacity` varchar(255) NOT NULL,
  `weight` varchar(255) NOT NULL,
  `shape` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `upload_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `p_name`, `description`, `price`, `p_catagory`, `material`, `color`, `p_content`, `fragrence`, `load_capacity`, `weight`, `shape`, `image`, `upload_at`, `status`) VALUES
(1, 'Handcrafted Pottery vase (Brown)', 'As this product is handcrafted there might be a slight color, shape or design variation, which is natural and hence makes the product unique.', 640, '', 'Ceramic', 'Brown', '1 vase', '', '', '', '', 'image/potteey.jpg', '2018-09-21 15:16:25', '1'),
(2, 'aggarbati', 'hand made', 200, '', '', '', '8 packets', 'Aromatic', '', '', '', 'image/stick.jpg', '2018-09-21 15:19:03', '1'),
(3, 'Cane stool', 'Handmade ecofriendly material lightweight and easy to handle', 800, '', 'cane', '', '1 piece', '', '100 kg', '', '', 'image/stool.jpg', '2018-09-21 15:20:49', '1'),
(4, 'Doll', 'hand made', 250, '', 'cotton', '', '2 piece', '', '', '', '', 'image/doll.jpg', '2018-09-21 15:21:38', '1'),
(5, 'wooden chakla belon', 'for roti making', 435, '', 'shishum wood', '', '1 Set', '', '', '', '', 'image/chaklabelon.jpg', '2018-09-21 15:23:39', '1'),
(6, 'Mango pickle', 'organic', 175, '', 'mango', '', '', '', '', '250gm', '', 'image/mango pickle.jpg', '2018-09-21 15:24:46', '1'),
(7, 'Rakhi', 'special handmade design rakhi', 100, '', '', '', '3 Pcs.', '', '', '', '', 'image/rakhi.jpg', '2018-09-21 15:25:59', '1'),
(8, 'cane basket', 'handmade ecofriendly material', 400, '', 'cane', 'Brown', '1 Pcs', '', '', '', 'square', 'image/cane-busket.jpg', '2018-09-21 15:27:17', '1'),
(9, 'Soap', 'handmade', 75, '', '', '', '1 Pcs', 'Aromatic', '', '', '', 'image/soap.jpg', '2018-09-21 15:28:05', '1');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `ph_no` varchar(255) NOT NULL,
  `email_id` varchar(255) NOT NULL,
  `address` longtext NOT NULL,
  `password` varchar(255) NOT NULL,
  `register_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `dob`, `photo`, `ph_no`, `email_id`, `address`, `password`, `register_time`) VALUES
(1, 'John Doe', '1995-02-05', '', '8569745896', 'john@example.com', 'Kolkata', '1234', '2018-09-04 06:22:36'),
(2, 'Smith', '1986-02-08', 'uploads/flower_nature_plant_beautiful_colorful_flowers_1920x1079 (2).jpg', '8961453036', 'smith@gmail.com', 'London', '1234', '2018-09-04 07:25:10'),
(3, 'koustavi Das', '7/5/2000', 'uploads/buuterfly_2880x1800.jpg', '8276076525', 'katha@gmail.com', 'chandannagar', '12345678', '2018-09-19 04:59:27'),
(4, 'Rai Das', '8/5/2000', 'uploads/flower_nature_plant_beautiful_colorful_flowers_1920x1080 (11).jpg', '6290466030', 'rai@gmail.com', 'mankundu', '123456789', '2018-09-19 05:10:22'),
(5, 'rani das', '7/5/2000', 'uploads/3d.jpg', '9903410499', 'rani@gmail.com', 'mankundu', '123456789', '2018-09-19 05:12:25'),
(6, 'Avijit banerjee', '1992-01-24', 'uploads/avi ohoto.jpg', '9239023760', 'abhijit.banerjee2222@gmail.com', 'chandanngar', 'Abhijit@2222', '2018-09-23 07:46:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donate`
--
ALTER TABLE `donate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donate`
--
ALTER TABLE `donate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
