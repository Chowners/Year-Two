-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 03, 2026 at 11:14 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pets`
--

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `age` int(11) NOT NULL,
  `type` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `name`, `age`, `type`) VALUES
(6, 'Mochi', 2, 'Cat'),
(7, 'Rusty', 4, 'Dog'),
(9, 'Luna', 3, 'Cat'),
(10, 'Waffles', 5, 'Dog'),
(11, 'Pudding', 2, 'Rabbit'),
(12, 'Coco', 6, 'Dog'),
(13, 'Muffin', 1, 'Cat'),
(14, 'Pickles', 3, 'Guinea Pig'),
(15, 'Teddy', 4, 'Dog'),
(16, 'Noodle', 2, 'Poodle'),
(17, 'Daisy', 5, 'Rabbit'),
(18, 'Bubbles', 1, 'Fish'),
(20, 'Pumpkin', 2, 'Dog'),
(21, 'Marshmallow', 1, 'Rabbit'),
(22, 'Toffee', 7, 'Dog'),
(23, 'Sprinkles', 2, 'Hamster'),
(24, 'Cookie', 4, 'Cat'),
(25, 'Buttons', 5, 'Guinea Pig'),
(26, 'Maple', 2, 'Dog'),
(27, 'Jellybean', 1, 'Rabbit'),
(28, 'Cinnamon', 5, 'Cat'),
(29, 'Poppy', 3, 'Dog'),
(30, 'Dumpling', 2, 'Hamster'),
(31, 'Mango', 4, 'Parrot'),
(32, 'Pebbles', 1, 'Turtle'),
(33, 'Snickers', 6, 'Dog'),
(34, 'Cupcake', 2, 'Cat'),
(35, 'Nugget', 3, 'Chicken'),
(36, 'Blueberry', 1, 'Rabbit'),
(37, 'Honey', 5, 'Dog'),
(38, 'Clover', 2, 'Guinea Pig'),
(39, 'Churro', 3, 'Cat'),
(40, 'Bambi', 4, 'Deer'),
(41, 'Pancake', 1, 'Dog'),
(42, 'Twinkle', 2, 'Hamster'),
(43, 'Gizmo', 6, 'Cat'),
(44, 'Fudge', 3, 'Dog'),
(45, 'Peaches', 2, 'Rabbit'),
(46, 'Socks', 4, 'Cat'),
(47, 'Doodle', 1, 'Dog'),
(48, 'Tinkerbell', 3, 'Parrot'),
(49, 'Boba', 2, 'Hamster'),
(50, 'Rosie', 5, 'Dog'),
(51, 'Crumble', 1, 'Cat'),
(52, 'Frodo', 7, 'Rabbit'),
(53, 'Kiwi', 2, 'Parrot'),
(54, 'Sundae', 3, 'Dog'),
(55, 'Mittens', 4, 'Cat'),
(56, 'Pippin', 1, 'Guinea Pig'),
(57, 'Tater Tot', 2, 'Dog'),
(58, 'Lollipop', 3, 'Rabbit'),
(59, 'Smudge', 5, 'Cat'),
(60, 'Ziggy', 4, 'Dog'),
(61, 'Mochi Bean', 1, 'Hamster'),
(62, 'Buttercup', 2, 'Rabbit'),
(63, 'Cheddar', 6, 'Cat'),
(64, 'Pip', 3, 'Dog'),
(65, 'Fluffy', 2, 'Guinea Pig'),
(66, 'Rolo', 4, 'Dog'),
(67, 'Dinky', 1, 'Cat'),
(68, 'Biscotti', 3, 'Rabbit'),
(69, 'Pesto', 2, 'Parrot'),
(70, 'Wiggles', 5, 'Dog'),
(71, 'Miso', 1, 'Cat'),
(72, 'Dobby', 4, 'Rabbit'),
(73, 'Squeak', 2, 'Hamster'),
(74, 'Bubbles McGee', 3, 'Fish'),
(75, 'Alfie', 6, 'Dog'),
(76, 'Tuna', 2, 'Cat'),
(77, 'Marbles', 1, 'Guinea Pig'),
(78, 'Pudding Pop', 3, 'Rabbit'),
(79, 'Benny', 5, 'Dog'),
(80, 'Gingersnap', 2, 'Cat'),
(81, 'Winnie', 4, 'Dog'),
(82, 'Tofu', 1, 'Hamster'),
(83, 'Coco Puff', 3, 'Rabbit'),
(84, 'Frankie', 2, 'Dog'),
(85, 'Nibbles', 1, 'Guinea Pig'),
(86, 'Marmalade', 5, 'Cat'),
(87, 'Biscuit Bean', 3, 'Dog'),
(88, 'Doodlebug', 2, 'Rabbit'),
(89, 'Sushi', 1, 'Cat'),
(90, 'Pipkin', 4, 'Hamster'),
(91, 'Rufus', 7, 'Dog'),
(92, 'Peanut Butter', 2, 'Rabbit'),
(93, 'Mittens McGraw', 3, 'Cat'),
(94, 'Tango', 5, 'Parrot'),
(95, 'Sprout', 1, 'Turtle'),
(96, 'Dolly', 4, 'Dog'),
(97, 'Waffles Jr', 2, 'Cat'),
(98, 'Bunny', 3, 'Rabbit'),
(99, 'Chewie', 6, 'Dog'),
(100, 'Pompom', 1, 'Guinea Pig'),
(101, 'Marshy', 2, 'Hamster'),
(102, 'Nacho', 3, 'Cat'),
(103, 'Dandelion', 4, 'Rabbit'),
(104, 'Sir Barksalot', 5, 'Dog'),
(105, 'Lady Whiskers', 2, 'Cat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
