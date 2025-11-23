-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: fdb30.awardspace.net
-- Generation Time: Oct 27, 2025 at 12:40 PM
-- Server version: 5.7.40-log
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `4208388_jayson`
--
CREATE DATABASE IF NOT EXISTS `4208388_jayson` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `4208388_jayson`;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `c_id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `barangay` varchar(50) NOT NULL,
  `municipality` varchar(50) NOT NULL,
  `cn` varchar(50) NOT NULL,
  `c_email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `c_password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`c_id`, `fname`, `lname`, `address`, `barangay`, `municipality`, `cn`, `c_email`, `username`, `c_password`) VALUES
(1, 'jobai', 'damba', 'carmen', '', '', '2147483647', 'jmdamba@gmail.com', 'daemon', 'jm'),
(2, 'darlene', 'dioleste', 'kabacan', '', '', '123', 'dd@gmail.com', 'dar', 'dar'),
(3, 'Jayson', 'Pascual', 'Katidtuan', '', '', '09385853441', 'jaysonpascual127@gmail.com', 'jaysonpascual', 'admin1999'),
(4, 'gon', 'freecs', 'japan', '', '', '2147483647', 'gon@gmail.com', 'gon', 'gon'),
(5, 'l', 'l', 'l', '', '', '99988', 'l@gmail.com', 'l', 'l'),
(6, 'a', 'a', 'a', '', '', '1212121212', 'a@gmail.com', 'a', 'a'),
(7, 'b', 'b', 'b', '', '', '12121212333', 'b@gmail.com', 'b', 'b'),
(8, 'cc', 'cc', 'cc', '', '', '3455555', 'c@gmail.com', 'c', 'c'),
(9, 'e', 'e', 'e', '', '', '09357677161', 'e@gmail.com', 'e', 'e'),
(10, 'gon', 'freecs', 'japan', '', '', '09458316566', 'gon@gmail.com', 'gon', 'gon'),
(11, 'j', 'C', 'POPO', '', '', '09234123441', 'sad@gmail.com', 'sad', 'sad'),
(12, 'jobai', 'damba', 'purok 5', 'cad', 'carmen', '09468316566', 'jobai@gmail.com', 'jobai', 'jo'),
(13, 'KARL GILBERT', 'PASCUAL', 'Purok 3', 'katidtuan', 'kabacan', '09357677161', 'lrakthunder@gmail.com', 'lrakthunder', 'l'),
(14, 'eugene', 'jaum', 'bonifacio street', 'poblacion', 'kabacan', '09108850532', 'eugenejaum@gmail.com', 'eugenejaum@gmail.com', '`12345'),
(15, 'paul', 'zamora', 'purok ii', 'katidtuan', 'kabacan', '09234234223', 'paul@gmail.com', 'paul', 'admin123'),
(16, 'a', 'za', 'aa', 'aa', 'aa', '1122323222', 'se@gmail.com', 'hanzy123', '12'),
(17, 'banyak', 'banyak', 'banyakbanyak', 'banyakbanyak', 'banyakbanyak', '4567564', 'banyakbanyak@gmail.com', 'adminasdas', 'banyakbanyak'),
(18, 'eferf', 'feferferfe', 'ferf', 'fv', 'rvrvr', '1122323222', 'cavojo7189@pricegh.com', 'hanzy', 'hn556677');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `orderid` int(11) NOT NULL,
  `memberID` int(11) NOT NULL,
  `stall_owner_ID` int(11) NOT NULL,
  `qty` int(5) NOT NULL,
  `price` double(11,2) NOT NULL,
  `productID` int(11) NOT NULL,
  `total` double(11,2) NOT NULL,
  `status` varchar(100) NOT NULL,
  `remarks` varchar(50) NOT NULL,
  `delivery` varchar(50) NOT NULL,
  `modeofpayment` varchar(100) NOT NULL,
  `transaction_code` varchar(200) NOT NULL,
  `dateOrdered` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`orderid`, `memberID`, `stall_owner_ID`, `qty`, `price`, `productID`, `total`, `status`, `remarks`, `delivery`, `modeofpayment`, `transaction_code`, `dateOrdered`) VALUES
(114, 3, 22, 5, 100.00, 54, 500.00, 'Processing', 'Confirmed', '', 'Cash on Delivery', '', '0000-00-00'),
(113, 3, 22, -1, 100.00, 54, -100.00, 'Processing', 'Confirmed', '', 'Cash on Delivery', '', '0000-00-00'),
(112, 13, 24, 1, 150.00, 59, 150.00, 'Processing', 'Processing', '', 'Cash on Delivery', '', '0000-00-00'),
(111, 13, 27, 1, 150.00, 79, 150.00, 'Processing', 'Confirmed', 'Delivered', 'Cash on Delivery', '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productID` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_code` varchar(255) NOT NULL,
  `product_price` double(11,2) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `product_location` varchar(255) NOT NULL,
  `stall_owner_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productID`, `product_name`, `product_code`, `product_price`, `product_description`, `product_category`, `product_quantity`, `product_location`, `stall_owner_ID`) VALUES
(52, 'Aglaomena Peach', '100048', 100.00, 'rare', 'Shrubs', 3, 'image/Aglaonema Peach.jpg', 22),
(53, 'Papua', '100049', 150.00, 'common', 'Shrubs', 5, 'image/Papua.jpg', 22),
(54, 'Peace Lily', '100050', 100.00, 'Rare', 'Shrubs', 5, 'image/Peace lily.jpg', 22),
(55, 'Devils Ivy', '100051', 150.00, 'Desired for its glossy, green or variegated leaves on cascading stems.', 'Shrubs', 2, 'image/dev.jpg', 23),
(56, 'calathea', '100052', 150.00, 'Calathea is a genus of flowering plants belonging to the family Marantaceae. They are commonly called calatheas or like their relatives prayer plants.', 'Shrubs', 4, 'image/Calathea.jpg', 23),
(57, 'Adenium Obesum', '100053', 150.00, 'Adenium obesum is a poisonous species of flowering plant belonging to the tribe Nerieae of the subfamily Apocynoideae of the dogbane family, Apocynaceae.', 'Shrubs', 3, 'image/Adenium Obesum.jpg', 23),
(58, 'Bougainvillea glabra', '100054', 200.00, 'Bougainvillea glabra, the lesser bougainvillea or paperflower, is the most common species of bougainvillea used for bonsai.', 'tree', 4, 'image/Bougainvillea glabra.jpg', 24),
(59, 'Duranta erecta', '100055', 150.00, 'Duranta erecta is a species of flowering shrub in the verbena family Verbenaceae, native from Mexico to South America and the Caribbean.', 'Shrubs', 3, 'image/Duranta erecta.jpg', 24),
(60, 'selaginella apoda', '100056', 150.00, 'Selaginella apoda, commonly known as meadow spikemoss, is a perennial lycophyte native to much of the eastern United States and parts of northeastern Mexico', 'Shrubs', 5, 'image/selaginella apoda.jpg', 24),
(61, 'devils lily', '100057', 50.00, 'Epipremnum aureum is a species in the arum family Araceae, native to Moorea in the Society Islands of French Polynesia', 'Herbal', 10, 'image/devils lily.jpg', 25),
(62, 'aglaonema', '100058', 150.00, 'Aglaonema is a genus of flowering plants in the arum family, Araceae. They are native to tropical and subtropical regions of Asia and New Guinea. They are known commonly as Chinese evergreens', 'Shrubs', 5, 'image/aglaonema.jpg', 25),
(63, 'gymnocalycium mihanovichii', '100059', 150.00, 'Gymnocalycium mihanovichii is a species of cactus from South America', 'Shrubs', 6, 'image/gymnocalycium mihanovichii.jpg', 25),
(64, 'garden croton', '100060', 200.00, 'Codiaeum variegatum is a species of plant in the genus Codiaeum, which is a member of the family Euphorbiaceae. It was described by Carl Linnaeus in 1753. It is native to Indonesia, Malaysia, Australia, and the western Pacific Ocean islands, growing in op', 'Shrubs', 5, 'image/garden croton.jpg', 26),
(65, 'aglaonema silver', '100061', 150.00, 'Aglaonema commutatum, the poison dart plant, is a species of flowering plant in the Chinese evergreen genus Aglaonema, family Araceae', 'tree', 5, 'image/aglaonema silver.jpg', 26),
(66, 'aglaonema red', '100062', 150.00, 'A relatively new variety to the houseplant world, this stunner shows off dark green leaves elegantly flushed with bright red or pink. Its colorful foliage makes', 'Shrubs', 5, 'image/aglaonema red.jpg', 26),
(79, 'garden croton', '100075', 150.00, 'Codiaeum variegatum is a species of plant in the genus Codiaeum, which is a member of the family Euphorbiaceae. It was described by Carl Linnaeus in 1753', 'Shrubs', 5, 'image/garden croton.jpg', 27),
(80, 'neoregelia', '100076', 200.00, 'Neoregelia is a genus of epiphytic flowering plants in the family Bromeliaceae, subfamily Bromelioideae, native to South American rainforests', 'Shrubs', 3, 'image/neoregelia.jpg', 27),
(81, 'ugaoo croton', '100077', 160.00, 'A showstopper for any indoor space, the Croton Petra plant purifies air like a pro and looks like a Baroque style painting while doing it', 'Herbal', 4, 'image/ugaoo croton.jpg', 27);

-- --------------------------------------------------------

--
-- Table structure for table `products_a`
--

CREATE TABLE `products_a` (
  `productID` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_code` varchar(255) NOT NULL,
  `product_price` double(11,2) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `product_location` varchar(255) NOT NULL,
  `stall_owner_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products_a`
--

INSERT INTO `products_a` (`productID`, `product_name`, `product_code`, `product_price`, `product_description`, `product_category`, `product_quantity`, `product_location`, `stall_owner_ID`) VALUES
(2, 'geb1', '3434', 500.00, 'fgfg', 'Shrubs', 5, 'image/6.png', 2),
(3, 'geb2', '3435', 500.00, 'dfd', 'tree', 3, 'image/15.png', 2),
(4, 'geb3', '1212', 500.00, 'asas', 'tree', 3, 'image/12.png', 2),
(10, 'dar', '789655', 345.00, 'sdsdsds', 'Shrubs', 2, 'image/14.png', 3),
(12, 'kil-1', '12122121', 500.00, 'hunterxhunter', 'Herbal', 2, 'image/1.png', 4),
(13, 'kil-2', '8796879', 450.00, 'hunterxhunter', 'Herbal', 1, 'image/2.png', 4),
(14, 'dar-2', '321231', 345.00, 'darleneyeheyyy', 'tree', 4, 'image/3.png', 3),
(18, 'job4', '100002', 340.00, 'asas', 'Herbal', 2, 'image/4.png', 1),
(19, 'job5', '100003', 234.00, 'hjshfksjkf', 'Shrubs', 2, 'image/5.png', 1),
(20, 'job7', '100004', 500.00, 'hjg', 'Shrubs', 3, 'image/7.png', 1),
(25, 'flowers', '100046', 1000.00, 'rare', 'tree', 23, 'image/11.png', 1),
(26, 'herbs', '100047', 2000.00, 'asasasasas', 'Herbal Plants', 40, 'image/24.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rental_details`
--

CREATE TABLE `rental_details` (
  `rental_id` int(11) NOT NULL,
  `stall_owner_ID` int(11) NOT NULL,
  `amount` double(11,2) NOT NULL,
  `date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `status` varchar(100) NOT NULL,
  `transactioncode` int(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rental_details`
--

INSERT INTO `rental_details` (`rental_id`, `stall_owner_ID`, `amount`, `date`, `expiry_date`, `status`, `transactioncode`) VALUES
(21, 27, 1000.00, '2022-12-08', '2022-12-09', 'Paid', 1670468780),
(22, 23, 1000.00, '2022-12-09', '2023-01-09', 'Paid', 1670551957);

-- --------------------------------------------------------

--
-- Table structure for table `review_table`
--

CREATE TABLE `review_table` (
  `review_id` int(11) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `user_rating` int(11) NOT NULL,
  `user_review` varchar(50) NOT NULL,
  `status` varchar(11) NOT NULL,
  `memberID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `review_table`
--

INSERT INTO `review_table` (`review_id`, `user_name`, `user_rating`, `user_review`, `status`, `memberID`) VALUES
(25, 'jayson', 5, 'so good and creative HAHHAHHAHA', '1', 1),
(26, 'damba', 5, 'ghhjh', '1', 6),
(27, 'cc', 5, 'ccc', '1', 8);

-- --------------------------------------------------------

--
-- Table structure for table `stall_owner`
--

CREATE TABLE `stall_owner` (
  `stall_owner_ID` int(11) NOT NULL,
  `Firstname` varchar(500) NOT NULL,
  `Middlename` varchar(500) NOT NULL,
  `Lastname` varchar(500) NOT NULL,
  `Address` varchar(500) NOT NULL,
  `Contact_Number` varchar(500) NOT NULL,
  `Email` varchar(500) NOT NULL,
  `Password` varchar(500) NOT NULL,
  `stall_name` varchar(500) NOT NULL,
  `stall_image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stall_owner`
--

INSERT INTO `stall_owner` (`stall_owner_ID`, `Firstname`, `Middlename`, `Lastname`, `Address`, `Contact_Number`, `Email`, `Password`, `stall_name`, `stall_image`) VALUES
(22, 'fe', 'blank', 'tomas', 'Kabacan Cotabato', '09385853441', 'tomas@gmail.com', 'admin123', 'FE TOMAS', 'image/IMG20221123125349.jpg'),
(23, 'clarissa', 'blank', 'Dominggo', 'Kabacan Cotabato', '09456123445', 'clarissa@gmail.com', 'admin123', 'CLARISSA', 'image/Clarissa.jpg'),
(24, 'eime', 'blank', 'daiz', 'Katidutan, kabacan', '09231453667', 'daiz@gmail.com', 'admin123', ' EIME DAIZ', 'image/IMG20221123124901.jpg'),
(25, 'wilma', 'blank', 'paranelo', 'Kabacan Cotabato', '09342667442', 'paranelo@gmail.com', 'admin123', 'WILMA PARANELO', 'image/IMG20221123125447.jpg'),
(26, 'regeane', 'blank', 'flores', 'Kabacan Cotabato', '09456234223', 'flores@gmail.com', 'admin123', 'ROGEANE FLORES', 'image/IMG20221123125619.jpg'),
(27, 'jasmin', 'blank', 'cruz', 'Kabacan Cotabato', '09452345668', 'cruz@gmail.com', 'admin123', 'JASMIN CRUZ', 'image/IMG20221123125024.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `stall_owner_a`
--

CREATE TABLE `stall_owner_a` (
  `stall_owner_ID` int(11) NOT NULL,
  `Firstname` varchar(500) NOT NULL,
  `Middlename` varchar(500) NOT NULL,
  `Lastname` varchar(500) NOT NULL,
  `Address` varchar(500) NOT NULL,
  `Contact_Number` varchar(500) NOT NULL,
  `Email` varchar(500) NOT NULL,
  `Password` varchar(500) NOT NULL,
  `stall_name` varchar(500) NOT NULL,
  `stall_image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stall_owner_a`
--

INSERT INTO `stall_owner_a` (`stall_owner_ID`, `Firstname`, `Middlename`, `Lastname`, `Address`, `Contact_Number`, `Email`, `Password`, `stall_name`, `stall_image`) VALUES
(1, 'jobai', 'manampin', 'damba', 'carmen', '09458316566', 'jm@gmail.com', 'jm', 'jmdamba', 'image/ass.jpg'),
(2, 'gebriel', 'buneg', 'lozano', 'kabacan', '09458316566', 'geb@gmail.com', 'geb', 'gebby', 'image/w4.jpg'),
(3, 'darlene', 'bacongallo', 'dioleste', 'President Roxas', '09458316566', 'dar@gmail.com', 'dar', 'Aling', 'image/w3.jpg'),
(4, 'killua', 'killua', 'zoldyck', 'japan', '123445532', 'kil@gmail.com', 'kil', 'killua', 'image/w6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tblautonumber`
--

CREATE TABLE `tblautonumber` (
  `id` int(11) NOT NULL,
  `start` int(11) NOT NULL,
  `end` int(11) NOT NULL,
  `increment` int(11) NOT NULL,
  `desc` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblautonumber`
--

INSERT INTO `tblautonumber` (`id`, `start`, `end`, `increment`, `desc`) VALUES
(1, 100000, 80, 1, 'PROD');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`user_id`, `username`, `password`, `firstname`, `lastname`) VALUES
(1, 'admin', 'admin', 'Administrator', ''),
(2, 'jm', 'jm', 'jobai', 'damba');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`orderid`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `products_a`
--
ALTER TABLE `products_a`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `rental_details`
--
ALTER TABLE `rental_details`
  ADD PRIMARY KEY (`rental_id`);

--
-- Indexes for table `review_table`
--
ALTER TABLE `review_table`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `stall_owner`
--
ALTER TABLE `stall_owner`
  ADD PRIMARY KEY (`stall_owner_ID`);

--
-- Indexes for table `stall_owner_a`
--
ALTER TABLE `stall_owner_a`
  ADD PRIMARY KEY (`stall_owner_ID`);

--
-- Indexes for table `tblautonumber`
--
ALTER TABLE `tblautonumber`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `products_a`
--
ALTER TABLE `products_a`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `rental_details`
--
ALTER TABLE `rental_details`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `review_table`
--
ALTER TABLE `review_table`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `stall_owner`
--
ALTER TABLE `stall_owner`
  MODIFY `stall_owner_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `stall_owner_a`
--
ALTER TABLE `stall_owner_a`
  MODIFY `stall_owner_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblautonumber`
--
ALTER TABLE `tblautonumber`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
