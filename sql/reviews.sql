-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- مضيف: 127.0.0.1
-- وقت الجيل: 29 نوفمبر 2026 الساعة 15:17
-- إصدار الخادم: 10.11.16-MariaDB
-- نسخة PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- قاعدة بيانات: `velora`
--

-- --------------------------------------------------------

--
-- بنية الجدول `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `rating`, `feedback`, `created_at`) VALUES
(1, 'Sara', 'sara@example.com', 5, 'The pistachio latte is amazing!', '2026-11-28 14:26:20'),
(2, 'Ahmed', 'ahmed@example.com', 4, 'Great coffee, but the place was a bit crowded.', '2026-11-28 14:26:20'),
(3, 'Lama', 'lama@example.com', 5, 'Loved the cozy atmosphere and the cheesecake.', '2026-11-28 14:26:20'),
(4, 'Omar', 'omar@example.com', 3, 'Good drinks, slow service.', '2026-11-28 14:26:20'),
(5, 'Noura', 'noura@example.com', 5, 'Best matcha in town.', '2026-11-28 14:26:20'),
(6, 'Faisal', 'faisal@example.com', 4, 'The chicken pesto panini is delicious.', '2026-11-28 14:26:20'),
(7, 'Reem', 'reem@example.com', 5, 'Friendly staff and beautiful design.', '2026-11-28 14:26:20'),
(8, 'Khalid', 'khalid@example.com', 2, 'My order came cold.', '2026-11-28 14:26:20'),
(9, 'Hind', 'hind@example.com', 4, 'Nice desserts, a little pricey.', '2026-11-28 14:26:20'),
(10, 'Yousef', 'yousef@example.com', 5, 'Perfect place to study.', '2026-11-28 14:26:20');

--
-- Indexes for dumped tables
--

--
-- فهارس للجدول `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
