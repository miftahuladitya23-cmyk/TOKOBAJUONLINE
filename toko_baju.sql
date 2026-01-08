-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 08, 2026 at 06:07 AM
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
-- Database: `toko_baju`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status` enum('pending','diproses','dikirim','selesai','dibatalkan') DEFAULT 'pending',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `total_harga`, `status`, `metode_pembayaran`, `alamat_pengiriman`, `created_at`) VALUES
(1, 'ORD2026010844AC2F', 3, 520000.00, 'dikirim', 'cod', 'medan', '2026-01-08 03:29:08'),
(2, 'ORD202601083CEBE0', 3, 1400000.00, 'pending', 'cod', 'medan', '2026-01-08 04:15:47'),
(3, 'ORD202601088C1E16', 3, 175000.00, 'pending', 'cod', 'medan', '2026-01-08 04:58:16');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `harga`) VALUES
(1, 1, 2, 1, 150000.00),
(2, 1, 3, 1, 250000.00),
(3, 1, 8, 1, 120000.00),
(4, 2, 6, 2, 175000.00),
(5, 2, 2, 1, 150000.00),
(6, 2, 7, 1, 300000.00),
(7, 2, 9, 1, 350000.00),
(8, 2, 3, 1, 250000.00),
(9, 3, 6, 1, 175000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT 'default.jpg',
  `stok` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama`, `deskripsi`, `harga`, `kategori`, `gambar`, `stok`, `created_at`) VALUES
(1, 'Kaos Polos Premium', 'Kaos katun combed 30s dengan bahan lembut dan nyaman dipakai sehari-hari. Tersedia dalam berbagai ukuran.', 75000.00, 'Kaos', 'kaos_premium.jpg', 50, '2026-01-08 03:02:09'),
(2, 'Kemeja Flanel Kotak Merah', 'Kemeja flanel dengan bahan tebal dan hangat, motif kotak-kotak klasik yang stylish untuk berbagai acara.', 150000.00, 'Kemeja', 'kemeja_flanel.jpg', 28, '2026-01-08 03:02:09'),
(3, 'Celana Jeans Slim Fit Hitam', 'Celana jeans slim fit dengan bahan denim premium, warna hitam yang elegan dan cocok untuk berbagai gaya.', 250000.00, 'Celana', 'jeans_slim.jpg', 23, '2026-01-08 03:02:09'),
(4, 'Hoodie Sweater Hitam', 'Hoodie sweater dengan bahan fleece tebal, hood dengan tali penarik, kantong depan, dan nyaman dipakai musim dingin.', 200000.00, 'Jaket', 'hoodie_hitam.jpg', 40, '2026-01-08 03:02:09'),
(5, 'Kemeja Formal Putih', 'Kemeja formal untuk kerja atau acara resmi, bahan katun oxford dengan kerah klasik dan saku dada.', 180000.00, 'Kemeja', 'kemeja_formal.jpg', 35, '2026-01-08 03:02:09'),
(6, 'Celana Chino Beige', 'Celana chino casual dengan warna beige yang versatile, bahan twill katun yang nyaman dan tidak mudah kusut.', 175000.00, 'Celana', 'chino_beige.jpg', 42, '2026-01-08 03:02:09'),
(7, 'Jacket Denim Blue', 'Jaket denim klasik warna blue wash, dengan kancing metal dan kantong depan, cocok untuk gaya casual.', 300000.00, 'Jaket', 'jacket_denim.jpg', 19, '2026-01-08 03:02:09'),
(8, 'Kaos Polo Striped', 'Kaos polo dengan motif garis-garis, kerah polo klasik, bahan pique katun yang adem dan nyaman.', 120000.00, 'Kaos', 'polo_striped.jpg', 59, '2026-01-08 03:02:09'),
(9, 'Gamis Muslimah Navy', 'Gamis modern dengan bahan rayon yang flowy, warna navy elegan, dengan detail bordir dan kerawang.', 350000.00, 'Baju Muslim', 'gamis_navy.jpg', 14, '2026-01-08 03:02:09'),
(10, 'Peci Hitam Premium', 'Peci hitam dengan bahan sutra premium, cocok untuk acara formal dan ibadah, ringan dan nyaman.', 50000.00, 'Aksesoris', 'peci_hitam.jpg', 100, '2026-01-08 03:02:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('admin','pelanggan') DEFAULT 'pelanggan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `nama_lengkap`, `alamat`, `no_hp`, `role`, `created_at`) VALUES
(3, '001', 'pelanggan@gmail.com', '$2y$10$F2t8FhwqtsYeMlcYe/BwcevlBFBjeUmT8iUEKvqlLLMsWd71q6hMG', 'pelanggan', 'medan', '08123123214', 'pelanggan', '2026-01-08 03:13:56'),
(4, 'test', 'test@mail.com', '$2y$10$ziDS8zqmdFvVUyNLovIiBul6vsJz4cjRf/ZIfQoYhh97GM5a2yAve', 'adit', NULL, NULL, 'pelanggan', '2026-01-08 03:33:17'),
(7, 'manager', 'menager@mail.com', 'manager123', 'manager', NULL, NULL, 'admin', '2026-01-08 03:59:36'),
(9, 'pelanggan', 'pelanggan@mail.com', '$2y$10$S19Lej/9BT.CVepXf0eASeWPkLDUocWOu7lyPCrXBBkBVIb5LAFJO', 'pelanggan', NULL, NULL, 'pelanggan', '2026-01-08 04:18:15'),
(10, 'admin1', 'admin1@mail.com', '$2y$10$5smSLOLh.dKShcw3BYlXouBwdFrE0D5YtqrtPXEKQ10ZGwuKcta6W', 'admin1', NULL, NULL, 'admin', '2026-01-08 04:53:43'),
(11, 'admin', 'admin@mail.com', '$2y$10$oZc10kN.JA1y.uxvszrhfeGAp2EG0taHLKhPrlS1VXoErG/41xC0u', 'admin', NULL, NULL, 'pelanggan', '2026-01-08 04:57:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
