-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Erstellungszeit: 22. Jan 2024 um 13:14
-- Server-Version: 10.4.28-MariaDB
-- PHP-Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `FitStyle` 
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Account`
--

CREATE TABLE `Account` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hashed_password` varchar(255) DEFAULT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `street` varchar(255) NOT NULL,
  `hnr` varchar(255) NOT NULL,
  `postcode` varchar(10) NOT NULL,
  `city` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Account`
--

INSERT INTO `Account` (`id`, `username`, `password`, `hashed_password`, `firstname`, `lastname`, `street`, `hnr`, `postcode`, `city`, `email`, `role`) VALUES
(1, 'jasmin', 'jasmin123', '$2y$10$vyOfpHwZ.npUrOcioM.ajuOlPH2JMth6BPv5n6jSkcMbj7L6/GddW', 'jasmin', 'fischer', 'Bahnhofstraße ', '1', '89086', 'erfurt', 'jasmin.fischer@gmail.com', 'Admin'),
(2, 'nico', 'nico123', '$2y$10$e/hrdQZvj6q6eiuYKOUtRO2e.NUTp6h.AyEGDJGidWdT8tGxjkqG6', 'nico', 'schneider', 'bahnhofstrasse ', '2', '89085', 'erfurt', 'n.schneider@gmx.de', 'User'),
(3, 'leonie', 'leonie123', '$2y$10$kq7zzRsRSpgj5bDqw..zOeSG1.6iYMmMQP6HPNxkZiSrfS8avuOJ.', 'leonie', 'mayer', 'kochstraße ', '2', '99067', 'hamburg', 'l.mayer@gmx.de', 'Admin'),
(6, 'lucas', '$2y$10$l3vRCqNmEk/lGIe9xH3K7.mGSdMAJpWrsgXCXGlQdk4JgI12am7fS', NULL, 'lucas', 'kliche', 'kochstrasse', '2', '99089', 'erfurt', 'l.kliche@gmx.de', 'User'),
(7, 'jonas', '$2y$10$95xhlSs8OmGhhUTuG6hulO8rxCby0IUI6o5aTmhPIAm1/y2wqI8W6', NULL, 'jonas', 'fischer', 'landstrasse', '2', '99898', 'erfurt', 'j.fischer@gmx.de', 'User'),
(8, 'matteo', 'matteo123', '$2y$10$Iyj1NQGHEwq7LCLGEn0nfODIbGq5DtVD9mpDkQ9MVqtHlGEwVjTVu', 'matteo', 'jakob', 'landstrasse', '2', 'sadfhkj', 'erfurt', 'm.jakob@me.de', 'User'),
(11, 'felix', 'felix123', '$2y$10$nEum21Nq32Gd5tjYagKgPuHArk./HoPlpvF8WS2c2N1pVuXOQllzu', 'felix', 'pelix', 'bergstrasse', '2', '99090', 'erfurt', 'f.pelix@gmx.de', 'User');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Cart`
--

CREATE TABLE `Cart` (
  `id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Cart`
--

INSERT INTO `Cart` (`id`, `account_id`) VALUES
(7, 1),
(8, 2),
(13, 3);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `CartItem`
--

CREATE TABLE `CartItem` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `CartItem`
--

INSERT INTO `CartItem` (`id`, `cart_id`, `product_id`, `quantity`) VALUES
(3, 7, 4, 2),
(4, 8, 42, 28),
(5, 13, 36, 82);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Contact`
--

CREATE TABLE `Contact` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Contact`
--

INSERT INTO `Contact` (`id`, `name`, `email`, `message`) VALUES
(1, 'Jonas Müller', 'j.mueller@fh-erfurt.de', 'This is amazing.'),
(2, 'Lisa Beinlich', 'l.beinlich@fh-erfurt.de', 'This is perfect.'),
(3, 'louisa kaufmann', 'louisakaufmann@fh-erfurt.de', 'This is test.'),
(4, 'mia kaufmann', 'miakaufmann@fh-erfurt.de', 'This is test number two'),
(5, 'Chris Wagner', 'c.wagner@gmx.de', 'viel glück!');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Order`
--

CREATE TABLE `Order` (
  `id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `account_username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Order`
--

INSERT INTO `Order` (`id`, `account_id`, `order_date`, `account_username`) VALUES
(59, 1, '2023-12-22 19:45:00', 'jasmin'),
(60, 2, '2023-12-23 08:30:00', 'nico');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `OrderItem`
--

CREATE TABLE `OrderItem` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `OrderItem`
--

INSERT INTO `OrderItem` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(4, 59, 1, 2),
(5, 60, 9, 12);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Product`
--

CREATE TABLE `Product` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `url` varchar(255) NOT NULL,
  `urlDetails` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `size` enum('S','M','L') NOT NULL,
  `color` enum('Red','Blue','Green') NOT NULL,
  `Categorie` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Product`
--

INSERT INTO `Product` (`id`, `title`, `description`, `url`, `urlDetails`, `price`, `quantity`, `size`, `color`, `Categorie`) VALUES
(1, 'Rib Seamless Leggings', 'Our popular seamless leggings made of rippstrick are super supple and perfectly shaped.', 'FitStyle_Dynamisch/views/img/1.JPG', 'FitStyle_Dynamisch/views/img/1_.JPG', 47.20, 14, 'S', 'Red', 'Women'),
(2, 'Guardian Sport-BH', 'Our popular seamless leggings made of rippstrick are super supple and perfectly shaped.', 'FitStyle_Dynamisch/views/img/2.JPG', 'FitStyle_Dynamisch/views/img/2_.JPG', 47.99, -1, 'M', 'Blue', 'Women'),
(3, 'Running Langarm', 'The Running Long Sleeve has a regular fit and is made of stretchable functional material to keep you cool and dry.', 'FitStyle_Dynamisch/views/img/3.JPG', 'FitStyle_Dynamisch/views/img/3_.JPG', 49.99, 15, 'S', 'Red', 'Women'),
(4, 'Essential Oversized Joggers', 'A soft cotton fabric and an inserted elastic rib at the sides makes this sweaty jogger an absolute for gym and streetstyle.', 'FitStyle_Dynamisch/views/img/4.JPG', 'FitStyle_Dynamisch/views/img/4_.JPG', 19.99, 33, 'M', 'Blue', 'Men'),
(5, 'Delta Hoodie', 'This Gorilla wear delta hoodie features a pleated shoulder design and ralana sleeves.', 'FitStyle_Dynamisch/views/img/5.JPG', 'FitStyle_Dynamisch/views/img/5_.JPG', 69.99, 30, 'M', 'Blue', 'Men'),
(6, 'Sport Shorts', 'Breathable design keeps you cool \r\n', 'FitStyle_Dynamisch/views/img/6.JPG', 'FitStyle_Dynamisch/views/img/6_.JPG', 29.99, 47, 'M', 'Blue', 'Men'),
(7, 'Running Langarm', 'The Running Long Sleeve has a regular fit and is made of stretchable functional material to keep you cool and dry.', 'FitStyle_Dynamisch/views/img/7.JPG', 'FitStyle_Dynamisch/views/img/7_.JPG', 49.99, 6, 'S', 'Red', 'Women'),
(8, 'Seamless Leggings', 'Our popular seamless leggings made of rippstrick are super supple and perfectly shaped.', 'FitStyle_Dynamisch/views/img/8.JPG', 'FitStyle_Dynamisch/views/img/8_.JPG', 24.99, 18, 'S', 'Red', 'Women'),
(9, 'Running Langarm', 'The Running Long Sleeve has a regular fit and is made of stretchable functional material to keep you cool and dry.', 'FitStyle_Dynamisch/views/img/9.JPG', 'FitStyle_Dynamisch/views/img/9_.JPG', 39.99, 44, 'S', 'Red', 'Women'),
(10, 'Guardian Bike Shorts', 'Our Guardian bike shorts are perfect for the sunny season.', 'FitStyle_Dynamisch/views/img/10.JPG', 'FitStyle_Dynamisch/views/img/10_.JPG', 25.00, 15, 'S', 'Red', 'Women'),
(11, 'Guardian Sport-BH', 'The Guardian Sports Bra has a comfortable fit and offers medium support.', 'FitStyle_Dynamisch/views/img/11.JPG', 'FitStyle_Dynamisch/views/img/11_.JPG', 49.00, 24, 'S', 'Red', 'Women'),
(12, 'Sharp Sport-BH', 'This sports bra features soft, pre-shaped cups, a lightweight cushioning effect and a unique crossback-design that ensures a comfortable fit while the slim straps add a stylish touch.', 'FitStyle_Dynamisch/views/img/12.JPG', 'FitStyle_Dynamisch/views/img/12_.JPG', 29.99, 33, 'S', 'Red', 'Women'),
(13, 'Guardian Leggins', 'Practical enough to sweat, and dressy enough to be on the move.', 'FitStyle_Dynamisch/views/img/13.JPG', 'FitStyle_Dynamisch/views/img/13_.JPG', 58.99, 30, 'S', 'Red', 'Women'),
(14, 'Sharp Sport-BH', 'This sports bra features soft, pre-shaped cups, a lightweight cushioning effect and a unique crossback-design that ensures a comfortable fit while the slim straps add a stylish touch.', 'FitStyle_Dynamisch/views/img/14.JPG', 'FitStyle_Dynamisch/views/img/14_.JPG', 49.99, 42, 'M', 'Blue', 'Women'),
(15, 'ARRIVAL WOVEN JOGGERS', 'The Arrival collection provides you with functional basics. You need sports pants if it\'s a little more endurance? The Arrival Woven Joggers are perfect for this.', 'FitStyle_Dynamisch/views/img/15.JPG', 'FitStyle_Dynamisch/views/img/15_.JPG', 19.99, 26, 'M', 'Blue', 'Men'),
(16, 'VITAL SEAMLESS 1/4 ZIP', 'Train, sweat and rock new PBs in Vital.\r\nThe collection helps you to be the very best version of yourself in every workout, no matter how hard you work out.', 'FitStyle_Dynamisch/views/img/16.JPG', 'FitStyle_Dynamisch/views/img/16_.JPG', 49.99, 38, 'M', 'Blue', 'Men'),
(17, 'VITAL SEAMLESS 2.0 SHORTS', 'Train, sweat and rock new PBs in Vital.\r\nThe collection helps you to be the very best version of yourself in every workout, no matter how hard you work out.', 'FitStyle_Dynamisch/views/img/17.JPG', 'FitStyle_Dynamisch/views/img/17_.JPG', 50.99, 18, 'S', 'Red', 'Women'),
(18, 'ADAPT FLECK SEAMLESS LONG\r\nSLEEVE CROP TOP', 'The collection for lifting: steel yourself with Adapt Fleck in your latest outfit. With a sweat-wicking finish, seamless stretch material and simple designs, you can tune your iron with comfort and support every day.', 'FitStyle_Dynamisch/views/img/18.JPG', 'FitStyle_Dynamisch/views/img/18_.JPG', 49.99, 11, 'S', 'Red', 'Women'),
(19, 'Superwear', 'Always comfortable and casual elegant: Crest can be worn anywhere and combined with everything.', 'FitStyle_Dynamisch/views/img/19.JPG', 'FitStyle_Dynamisch/views/img/19_.JPG', 19.99, 30, 'M', 'Blue', 'Men'),
(20, 'CREST SHORTS', 'Nicer as the Crest collection for chilling actually does not work at all - Facts! We should rename Rest Day to Crest Day...', 'FitStyle_Dynamisch/views/img/20.JPG', 'FitStyle_Dynamisch/views/img/20_.JPG', 19.99, 25, 'M', 'Blue', 'Men'),
(21, 'CRITICAL 2.0 DROP ARM TANK', 'A sports top for every workout: Critical helps you get it done easily. No unnecessary extras, just hardwearing, stretchy material paired with a narrow, shaping fit and large armholes.', 'FitStyle_Dynamisch/views/img/21.JPG', 'FitStyle_Dynamisch/views/img/21_.JPG', 29.99, 27, 'M', 'Blue', 'Men'),
(22, 'SWEAT SEAMLESS WASHED MIDI TANK', 'Designed for intensive workouts: Perfect if you really get into a sweat.', 'FitStyle_Dynamisch/views/img/22.JPG', 'FitStyle_Dynamisch/views/img/22_.JPG', 60.00, 49, 'S', 'Red', 'Women'),
(23, 'HYBRID WOVEN JOGGERS', 'Whether you\'re warm-up, cooldown or training in between, the Hybrid Woven sweatpants will help you give your all during your workout.', 'FitStyle_Dynamisch/views/img/23.JPG', 'FitStyle_Dynamisch/views/img/23_.JPG', 49.99, 37, 'M', 'Blue', 'Men'),
(24, 'SPEED JOGGERS', 'Make the most of every step with the Speed Joggers. Designed specifically for running, these sweatpants feature innovative heat-mapping technology, reflective logos for more security in the dark, and zip pockets for keys, mobile phones and whatever you need on the go.', 'FitStyle_Dynamisch/views/img/24.JPG', 'FitStyle_Dynamisch/views/img/24_.JPG', 38.00, 25, 'M', 'Blue', 'Men'),
(25, 'TRAINING JACKET', 'The Training Zip Jacket is your comfortable basic for every day - from warm-up to cool down, from street style to couch style.', 'FitStyle_Dynamisch/views/img/25.JPG', 'FitStyle_Dynamisch/views/img/25_.JPG', 25.99, 45, 'L', 'Green', 'Women & Sale'),
(26, 'TRAINING ZIP UP JACKET', 'You can always rely on these colourful mix-and-match designs - no matter what workout the day has in store for you.', 'FitStyle_Dynamisch/views/img/26.JPG', 'FitStyle_Dynamisch/views/img/26_.JPG', 24.99, 16, 'L', 'Green', 'Women & Sale'),
(27, 'SWEAT SEAMLESS ZIP UP JACKET', 'Designed for intense, sweating workouts', 'FitStyle_Dynamisch/views/img/27.JPG', 'FitStyle_Dynamisch/views/img/27_.JPG', 14.99, 22, 'L', 'Green', 'Women & Sale'),
(28, 'Sport1-Bh-Best', 'Description for Sport1-Bh-Best.', 'FitStyle_Dynamisch/views/img/28.JPG', 'FitStyle_Dynamisch/views/img/28_.JPG', 29.99, 87, 'L', 'Green', 'Women & Sale'),
(29, 'Running Tank', 'Description for Running Tank.', 'FitStyle_Dynamisch/views/img/29.JPG', 'FitStyle_Dynamisch/views/img/29_.JPG', 39.99, 54, 'L', 'Green', 'Women'),
(30, 'GS Power Leggings', 'Description for GS Power Leggings.', 'FitStyle_Dynamisch/views/img/30.JPG', 'FitStyle_Dynamisch/views/img/30_.JPG', 44.99, 77, 'L', 'Green', 'Women'),
(31, 'SPORT 1/4 ZIP', 'It may have started out as a game, but it stayed because of the passion. Sport is designed so you can do your best with every workout. This durable, breathable collection that you never want to take off becomes the perfect training partner, no matter what workout or sport.', 'FitStyle_Dynamisch/views/img/31.JPG', 'FitStyle_Dynamisch/views/img/31_.JPG', 29.99, 48, 'L', 'Green', 'Women & Sale'),
(32, 'RUNNING TANK', 'These collections accompany you during all training sessions and give you the certain\r\nExtra.', 'FitStyle_Dynamisch/views/img/32.JPG', 'FitStyle_Dynamisch/views/img/32_.JPG', 39.99, 45, 'L', 'Green', 'Women'),
(33, 'GS POWER LEGGINGS', 'Lightweight', 'FitStyle_Dynamisch/views/img/33.JPG', 'FitStyle_Dynamisch/views/img/33_.JPG', 44.99, 27, 'L', 'Green', 'Women'),
(34, 'RUNNING T-SHIRT', 'Lightweight, sweat-resistant fabric that keeps you pleasantly cool', 'FitStyle_Dynamisch/views/img/34.JPG', 'FitStyle_Dynamisch/views/img/34_.JPG', 39.99, 35, 'L', 'Green', 'Women'),
(35, 'SPORT SCULPT LEGGINGS', 'You rock the gym, even when no one\'s watching? That\'s it. Let\'s go. be. The sports collection is at your side, so you can fully concentrate on your training.', 'FitStyle_Dynamisch/views/img/35.JPG', 'FitStyle_Dynamisch/views/img/35_.JPG', 29.99, 42, 'M', 'Blue', 'Men & Sale'),
(36, 'RUNNING 2 IN 1 SHORTS', 'Sweat-wicking material that keeps you cool and dry', 'FitStyle_Dynamisch/views/img/36.JPG', 'FitStyle_Dynamisch/views/img/36_.JPG', 39.99, 13, 'M', 'Blue', 'Men & Sale'),
(37, 'VITAL SEAMLESS 2.0 LEGGINGS', 'Only you can decide what conditioning means to you. And no matter what your goals are, Vital helps you to be the very best version of yourself every step of the way.', 'FitStyle_Dynamisch/views/img/37.JPG', 'FitStyle_Dynamisch/views/img/37_.JPG', 24.99, 10, 'M', 'Blue', 'Men & Sale'),
(38, 'APEX JACKET', 'Apex is designed to cool you down so you can focus on your new record performance: no distractions, no exceptions. Ventilation with Heatmapping technology supports you during the toughest training sessions.', 'FitStyle_Dynamisch/views/img/38.JPG', 'FitStyle_Dynamisch/views/img/38_.JPG', 34.99, 45, 'M', 'Blue', 'Men & Sale'),
(39, 'SPORT CREW SWEATSHIRT', 'You rock the gym, even when no one\'s watching? That\'s it. Let\'s go. be. The sports collection is at your side, so you can fully concentrate on your training.', 'FitStyle_Dynamisch/views/img/39.JPG', 'FitStyle_Dynamisch/views/img/39_.JPG', 59.99, 20, 'M', 'Blue', 'Women'),
(40, 'SPORT LONG SLEEVE T-SHIRT', 'Breathable design that keeps you cool', 'FitStyle_Dynamisch/views/img/40.JPG', 'FitStyle_Dynamisch/views/img/40_.JPG', 79.99, 39, 'M', 'Blue', 'Women'),
(41, 'SPORT SEAMLESS T-SHIRT', 'Play seriously, for fun, for the team - but always in the durable, breathable, no-wearing styles of sport. With the classic Athletic Aesthetic and cool Color Pops you can always bring your best game.', 'FitStyle_Dynamisch/views/img/41.JPG', 'FitStyle_Dynamisch/views/img/41_.JPG', 39.99, 44, 'M', 'Blue', 'Women'),
(42, 'EVERYDAY CAP SLEEVE T-SHIRT', 'Short, shoulder-fitting cap sleeves', 'FitStyle_Dynamisch/views/img/42.JPG', 'FitStyle_Dynamisch/views/img/42_.JPG', 22.00, 12, 'M', 'Blue', 'Women'),
(43, 'EVERYDAY HALTER NECK RIBBON TANK', 'Holterneck design with lacing and bow at the back', 'FitStyle_Dynamisch/views/img/43.JPG', 'FitStyle_Dynamisch/views/img/43_.JPG', 25.00, 40, 'M', 'Blue', 'Women'),
(44, 'TRAINING LONG SLEEVE CROP TOP', 'The Training Long Sleeve Crop Top is your perfect basic for every workout - from home workout to gym session, from treadmill to weightlifting.', 'FitStyle_Dynamisch/views/img/44.JPG', 'FitStyle_Dynamisch/views/img/44_.JPG', 70.00, 30, 'M', 'Blue', 'Men & Sale'),
(45, 'TRAINING VEST', 'The Training Vest is your perfect basic for every workout - from home workout to gym session, from treadmill to weightlifting.', 'FitStyle_Dynamisch/views/img/45.JPG', 'FitStyle_Dynamisch/views/img/45_.JPG', 55.99, 21, 'M', 'Blue', 'Men & Sale'),
(46, 'TRAINING CROP TANK', 'You can always count on these colourful, super-cute mix-and-match designs – no matter what workout the day has in store for you.', 'FitStyle_Dynamisch/views/img/46.JPG', 'FitStyle_Dynamisch/views/img/46_.JPG', 34.99, 47, 'M', 'Blue', 'Men & Sale'),
(47, 'BOLD T-SHIRT', 'In addition to bold logo, the Bold collection and the Bold T-shirt can also score points with silhouettes and seams that highlight your hard-won bodybuilding physique.', 'FitStyle_Dynamisch/views/img/47.JPG', 'FitStyle_Dynamisch/views/img/47_.JPG', 34.99, 40, 'M', 'Blue', 'Men & Sale'),
(48, 'BOLD DROP ARM TANK', 'Loud and proud: Bold is ready for lifting to the maximum.', 'FitStyle_Dynamisch/views/img/48.JPG', 'FitStyle_Dynamisch/views/img/48_.JPG', 55.99, 10, 'M', 'Blue', 'Men & Sale'),
(49, 'APOLLO STRINGER- BLACK/SILHOUETTE GREY', 'Premium fabric at the front, soft jersey fabric at the back', 'FitStyle_Dynamisch/views/img/49.JPG', 'FitStyle_Dynamisch/views/img/49_.JPG', 12.99, 43, 'M', 'Blue', 'Men & Sale'),
(50, 'SPORT PRINT T-SHIRT', 'Breathable design that keeps you pleasantly cool', 'FitStyle_Dynamisch/views/img/50.JPG', 'FitStyle_Dynamisch/views/img/50_.JPG', 14.99, 10, 'M', 'Blue', 'Men & Sale'),
(51, 'RETAKE WOVEN 7\" SHORTS', 'Premium fabric at the front, soft jersey fabric at the back', 'FitStyle_Dynamisch/views/img/51.JPG', 'FitStyle_Dynamisch/views/img/51_.JPG', 45.99, 34, 'M', 'Blue', 'Men & Sale');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `Review`
--

CREATE TABLE `Review` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `product_title` varchar(255) NOT NULL,
  `account_username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `Review`
--

INSERT INTO `Review` (`id`, `product_id`, `account_id`, `rating`, `comment`, `product_title`, `account_username`) VALUES
(109, 1, 1, 5, 'Great product!', 'Rib Seamless Leggings', 'jasmin'),
(110, 1, 2, 4, 'Nice fit and color.', 'Rib Seamless Leggings', 'mario'),
(111, 1, 3, 3, 'Average quality.', 'Rib Seamless Leggings', 'sophie');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `Account`
--
ALTER TABLE `Account`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `Cart`
--
ALTER TABLE `Cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `account_id` (`account_id`);

--
-- Indizes für die Tabelle `CartItem`
--
ALTER TABLE `CartItem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indizes für die Tabelle `Contact`
--
ALTER TABLE `Contact`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `Order`
--
ALTER TABLE `Order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `account_id` (`account_id`);

--
-- Indizes für die Tabelle `OrderItem`
--
ALTER TABLE `OrderItem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indizes für die Tabelle `Product`
--
ALTER TABLE `Product`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `Review`
--
ALTER TABLE `Review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `account_id` (`account_id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `Account`
--
ALTER TABLE `Account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT für Tabelle `Cart`
--
ALTER TABLE `Cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT für Tabelle `CartItem`
--
ALTER TABLE `CartItem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT für Tabelle `Contact`
--
ALTER TABLE `Contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT für Tabelle `Order`
--
ALTER TABLE `Order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT für Tabelle `OrderItem`
--
ALTER TABLE `OrderItem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT für Tabelle `Product`
--
ALTER TABLE `Product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT für Tabelle `Review`
--
ALTER TABLE `Review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `Cart`
--
ALTER TABLE `Cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `Account` (`id`);

--
-- Constraints der Tabelle `CartItem`
--
ALTER TABLE `CartItem`
  ADD CONSTRAINT `cartitem_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `Cart` (`id`),
  ADD CONSTRAINT `cartitem_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `Product` (`id`);

--
-- Constraints der Tabelle `Order`
--
ALTER TABLE `Order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `Account` (`id`);

--
-- Constraints der Tabelle `OrderItem`
--
ALTER TABLE `OrderItem`
  ADD CONSTRAINT `orderitem_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `Order` (`id`),
  ADD CONSTRAINT `orderitem_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `Product` (`id`);

--
-- Constraints der Tabelle `Review`
--
ALTER TABLE `Review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `Product` (`id`),
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `Account` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
