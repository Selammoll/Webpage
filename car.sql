-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2022 at 06:32 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car`
--

-- --------------------------------------------------------

--
-- Table structure for table `addcar`
--

CREATE TABLE `addcar` (
  `id` int(11) NOT NULL,
  `carname` varchar(23) NOT NULL,
  `carmodel` varchar(23) NOT NULL,
  `carprice` varchar(23) NOT NULL,
  `carcolor` varchar(32) NOT NULL,
  `image` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `addcar`
--

INSERT INTO `addcar` (`id`, `carname`, `carmodel`, `carprice`, `carcolor`, `image`) VALUES
(29, 'Nissan', 'Almera-2020', '20000', 'Red', '6218c7da4c8d8.jpg'),
(30, 'Hyundai', '2022 Elantra', '25000', 'Grey', '621957633c145.jpg'),
(31, 'Honda', 'CR-V', '63000', 'Grey', '621958c867089.jpg'),
(32, 'Nissan', 'Sentra-Turbo', '45000', 'Red', '6219590175a9f.jpg'),
(33, 'Toyota', 'Highlander-Hybrid', '55000', 'White', '6219593507dc8.jpg'),
(34, 'Chevrolet', 'Equinox', '75000', 'Bright Red', '6219598cb2b0a.jpg'),
(35, 'Ford ', 'Fusion 2020', '43500', 'Black', '621959bd96fdd.jpeg'),
(36, 'Nissan', 'Altima 2019', '55000', 'Light Grey', '621959ebe7054.jpg'),
(37, 'Honda', 'Accord 2021', '45000', 'White', '62195ba247a7b.jpg'),
(38, 'Totyota', 'Tacoma 2020', '450000', 'Grey', '621aa06ae1405.jpg'),
(39, 'Honda', 'Civi-Hatchback', '55000', 'Bright Red', '621aa0a7d354a.jpg'),
(40, 'Jeep', 'Grand-Cherokee', '62000', 'Dark Grey', '621aa0f3af141.jpg'),
(41, 'Hyundai', 'Verna', '65000', 'Black', '621b04b58d5c8.jpeg'),
(42, 'Hyundai', 'Venue', '45000', 'Dark Blue', '621b057def75e.jpg'),
(43, 'Audia', 'A7 TSFI e', '75945', 'Black-Shiny', '621b07ec52472.jpg'),
(44, 'BMW', 'Highres', '43945', 'White', '621b08f98eec1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `signlog`
--

CREATE TABLE `signlog` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `user_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `signlog`
--

INSERT INTO `signlog` (`id`, `name`, `email`, `password`, `user_type`) VALUES
(7, 'selam', 'rediet1236@gmail.com', '1231', 'admin'),
(8, 'Rediet', 'fkr@gmail.com', '1212', 'user'),
(14, 'Ato kebede', 'keb@gmail.com', '3333', 'admin'),
(18, 'abee', 'abeeee@gmail.com', '0000', 'user'),
(19, 'selam j', 'selamjemaneh@gmail.c', '1111', 'user'),
(21, 'debebe', 'DEbe@gmail.com', 'debe12', 'user'),
(22, 'hiwot', 'hiwot@gmail.com', '741741', 'user'),
(23, 'fiker', 'fike@gmail.com', '11111', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addcar`
--
ALTER TABLE `addcar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signlog`
--
ALTER TABLE `signlog`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addcar`
--
ALTER TABLE `addcar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `signlog`
--
ALTER TABLE `signlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
