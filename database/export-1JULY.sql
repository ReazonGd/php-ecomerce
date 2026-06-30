-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Jun 30, 2026 at 10:37 PM
-- Server version: 9.7.0
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `status` enum('open','checked_out','abandoned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, 'checked_out', '2026-06-29 08:18:59', '2026-06-29 12:44:34'),
(3, 1, 'open', '2026-06-29 10:42:40', '2026-06-29 10:42:40'),
(4, 2, 'checked_out', '2026-06-30 01:30:12', '2026-06-30 01:30:37'),
(5, 5, 'checked_out', '2026-06-30 21:55:16', '2026-06-30 22:03:33'),
(6, 8, 'checked_out', '2026-06-30 22:05:02', '2026-06-30 22:07:26'),
(7, 6, 'checked_out', '2026-06-30 22:12:20', '2026-06-30 22:12:55');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint UNSIGNED NOT NULL,
  `cart_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `unit_price` decimal(12,2) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `unit_price`, `added_at`) VALUES
(4, 2, 36, 1, 240000.00, '2026-06-29 09:06:29'),
(5, 2, 32, 2, 450000.00, '2026-06-29 09:06:32'),
(6, 2, 37, 3, 1450000.00, '2026-06-29 09:37:23'),
(7, 2, 40, 3, 1900000.00, '2026-06-29 10:02:28'),
(8, 2, 41, 1, 2850000.00, '2026-06-29 10:06:59'),
(9, 2, 45, 4, 5200000.00, '2026-06-29 10:08:31'),
(10, 3, 39, 4, 1850000.00, '2026-06-29 10:42:40'),
(11, 4, 39, 3, 1850000.00, '2026-06-30 01:30:12'),
(12, 5, 18, 2, 2450000.00, '2026-06-30 21:55:16'),
(13, 5, 24, 1, 1650000.00, '2026-06-30 21:59:59'),
(14, 5, 39, 1, 1850000.00, '2026-06-30 22:03:11'),
(15, 6, 36, 1, 240000.00, '2026-06-30 22:05:02'),
(16, 6, 32, 1, 450000.00, '2026-06-30 22:05:04'),
(17, 7, 35, 1, 380000.00, '2026-06-30 22:12:20'),
(18, 7, 51, 1, 25500000.00, '2026-06-30 22:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `catalogs`
--

CREATE TABLE `catalogs` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `catalogs`
--

INSERT INTO `catalogs` (`id`, `name`, `description`, `slug`, `is_active`, `created_at`) VALUES
(1, 'CPU', 'berbagai cpu pc baik baru atau bekas. segala jenis', 'cpu', 1, '2026-06-28 06:14:11'),
(2, 'Memory', 'kumpulan komponen memori, laptop maupun pc', 'memory', 1, '2026-06-28 06:46:51'),
(4, 'elektronik', 'kumpulan berbagai elektronik keren', 'elektronik', 1, '2026-06-28 07:13:49'),
(5, 'aksesoris', 'berbagai aksesoris', 'aksesoris', 1, '2026-06-28 08:59:38'),
(6, 'Monitor', '', 'monitor', 1, '2026-06-28 09:00:22'),
(7, 'PC siap jadi', '', 'pc-siap-jadi', 1, '2026-06-28 09:01:27');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `cart_id` bigint UNSIGNED NOT NULL,
  `status` enum('sended','processed','finished','ended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sended',
  `payment_status` enum('pending','paid','failed','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `total_amount` decimal(14,2) NOT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `ordered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `cart_id`, `status`, `payment_status`, `total_amount`, `shipping_address`, `payment_method`, `notes`, `ordered_at`, `updated_at`) VALUES
(1, 2, 2, 'ended', 'paid', 38672400.00, 'Kecamatan Kalinyamatan', 'bank_transfer', '', '2026-06-29 12:44:34', '2026-06-30 15:57:03'),
(2, 2, 4, 'ended', 'paid', 6160500.00, 'Jl. Hasanuddin No. 18, Manado', 'ewallet', 'dsakofas;lk', '2026-06-30 01:30:37', '2026-06-30 15:50:03'),
(3, 5, 5, 'processed', 'pending', 9324000.00, 'Jl. Ahmad Yani No. 15, Semarang', 'bank_transfer', '', '2026-06-30 22:03:33', '2026-06-30 22:08:18'),
(4, 8, 6, 'sended', 'paid', 765900.00, 'Jl. Imam Bonjol No. 12, Makassar', 'bank_transfer', '', '2026-06-30 22:07:26', '2026-06-30 22:07:31'),
(5, 6, 7, 'finished', 'paid', 28726800.00, 'Jl. Diponegoro No. 8, Yogyakarta', 'ewallet', 'buble wrapnya yang tebel mas', '2026-06-30 22:12:55', '2026-06-30 22:15:39');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `catalog_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `stock_qty` int UNSIGNED NOT NULL DEFAULT '0',
  `sku` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `catalog_id`, `name`, `description`, `price`, `stock_qty`, `sku`, `image_url`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 1, 'AMD Ryzen 5 5600X', 'begitulah', 200000.00, 20, 'AMD-R-5-5600X', 'https://www.amd.com/content/dam/amd/en/images/products/processors/ryzen/2505503-ryzen-5-5600x.jpg', 1, '2026-06-28 07:01:48', '2026-06-28 07:01:48'),
(4, 4, 'POWERBANK 20KTJA', 'Powerbank 40W', 800000.00, 5, 'PWRBNK-20KTJA', 'https://i.pinimg.com/736x/53/de/3d/53de3d7ace770af6a68d12688a31839e.jpg', 1, '2026-06-28 08:53:43', '2026-06-29 03:30:46'),
(5, 5, 'Logitech G102 Lightsync', 'Mouse Gaming', 249000.00, 12, 'LGTCH-G102-LGHTSYNC', 'https://resource.logitechg.com/w_544,h_544,ar_1,c_fill,q_auto,f_auto,dpr_1.0/d_transparent.gif/content/dam/gaming/en/products/refreshed-g203/2025-update/g203-mouse-black-lifestyle-gallery-2.png', 1, '2026-06-28 09:08:28', '2026-06-28 09:08:28'),
(6, 7, 'Office PC', 'Intel i3 + 8GB + SSD 256GB', 40999000.00, 10, 'OFFC-PC', 'https://i.pinimg.com/1200x/1c/59/8f/1c598ff604830f50b5c705eac87bbdf0.jpg', 1, '2026-06-28 09:24:49', '2026-06-28 09:24:49'),
(7, 7, 'cyberdeck JC Torres', 'cyberdeck could be the futuristic computer you can get soon', 2999000.00, 0, 'CYBRDCK-JC-TRRS', 'https://i.pinimg.com/1200x/d7/6e/26/d76e261decbe1c2512764dbb84926bf2.jpg', 1, '2026-06-28 09:26:05', '2026-06-28 09:26:05'),
(8, 4, 'Pocket Man', 'This -Looking Handheld Gaming Console Takes a Page From Teenage Engineering', 1299000.00, 2, 'PCKT-MN', 'https://i.pinimg.com/1200x/8f/4b/53/8f4b53fc612b211bf5660029e9208190.jpg', 1, '2026-06-28 09:30:32', '2026-06-28 09:30:32'),
(9, 1, 'Intel Core i3-12100F', 'Processor Intel Gen 12', 1450000.00, 20, 'CPU-001', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(10, 1, 'Intel Core i5-12400F', 'Processor Intel Gen 12', 2550000.00, 15, 'CPU-002', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(11, 1, 'Intel Core i5-13400F', 'Processor Intel Gen 13', 3450000.00, 12, 'CPU-003', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(12, 1, 'AMD Ryzen 7 7800X3D', 'Gaming Processor', 7200000.00, 5, 'CPU-009', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(14, 2, 'Kingston DDR4 8GB 3200MHz', 'RAM DDR4', 320000.00, 30, 'MEM-001', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(15, 2, 'Kingston DDR4 16GB 3200MHz', 'RAM DDR4', 650000.00, 25, 'MEM-002', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(16, 2, 'Team Elite DDR4 16GB', 'RAM DDR4', 600000.00, 20, 'MEM-007', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(17, 2, 'G.Skill Ripjaws 16GB', 'Gaming RAM', 780000.00, 12, 'MEM-008', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(18, 2, 'Kingston Fury Beast DDR5 32GB', 'DDR5 RAM', 2450000.00, 7, 'MEM-009', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(19, 2, 'Corsair Dominator DDR5 64GB', 'Premium DDR5', 4700000.00, 3, 'MEM-010', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(20, 4, 'SSD Kingston NV2 500GB', 'NVMe SSD', 650000.00, 25, 'ELC-001', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(21, 4, 'SSD Kingston NV2 1TB', 'NVMe SSD', 980000.00, 18, 'ELC-002', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(22, 4, 'PSU Corsair CV550', 'Power Supply', 780000.00, 12, 'ELC-006', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(23, 4, 'PSU Cooler Master 650W Bronze', 'Power Supply', 980000.00, 10, 'ELC-007', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(24, 4, 'Motherboard MSI B550M PRO', 'AM4 Motherboard', 1650000.00, 8, 'ELC-008', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(25, 4, 'Motherboard ASUS B760M', 'Intel LGA1700', 2350000.00, 6, 'ELC-009', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(26, 4, 'RTX 4060 8GB', 'Graphics Card', 5200000.00, 5, 'ELC-010', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(28, 5, 'Rexus Daxa Air', 'Wireless Mouse', 520000.00, 15, 'ACC-002', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(29, 5, 'Fantech MAXFIT61', 'Mechanical Keyboard', 620000.00, 15, 'ACC-003', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(30, 5, 'Logitech K120', 'Keyboard Office', 130000.00, 25, 'ACC-004', 'https://mendrex.com/wp-content/uploads/2022/09/Logitech-K120-1-1024x1024.jpeg', 1, '2026-06-28 09:33:21', '2026-06-29 10:38:36'),
(31, 5, 'Rexus Headset HX20', 'Gaming Headset', 280000.00, 20, 'ACC-005', 'https://down-id.img.susercontent.com/file/id-11134207-7r98w-lnjq23c8hoy177', 1, '2026-06-28 09:33:21', '2026-06-29 10:39:12'),
(32, 5, 'Fantech HG23', 'Gaming Headset', 450000.00, 0, 'ACC-006', 'https://lale.ams3.digitaloceanspaces.com/fantech/uploads/attachment/upload/41/FANTECH-HG23-OCTANE-7.1-Surround-Gaming-Headset-4.jpg', 1, '2026-06-28 09:33:21', '2026-06-30 22:07:31'),
(33, 5, 'Mouse Pad XL', 'Deskmat', 90000.00, 30, 'ACC-007', 'https://p19-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/90b1daa4750e4ae3b0cf0482c018a180~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1782651752&x-signature=fVVeojOFKQrLYnaaVVux9OWra8w%3D&x-signature-webp=SG1WMucDj6FH46d6sJgTn6QRDQo%3D', 1, '2026-06-28 09:33:21', '2026-06-28 10:02:36'),
(34, 5, 'USB Hub 4 Port', 'USB Hub', 120000.00, 20, 'ACC-008', 'https://d2j6dbq0eux0bg.cloudfront.net/images/1107006/3528262189.jpg', 1, '2026-06-28 09:33:21', '2026-06-29 10:42:01'),
(35, 5, 'Webcam Full HD', '1080P Webcam', 380000.00, 11, 'ACC-009', 'https://assets.logitech.com/assets/65478/c920-pro-hd-webcam-refresh.png', 1, '2026-06-28 09:33:21', '2026-06-30 22:12:57'),
(36, 5, 'Cooling Pad Laptop', 'Cooling Fan', 240000.00, 7, 'ACC-010', 'https://m.media-amazon.com/images/I/71pZguHJAJL._AC_.jpg', 1, '2026-06-28 09:33:21', '2026-06-30 22:07:31'),
(37, 6, 'AOC 22B2HN 22\"', 'Monitor IPS keren', 1450000.00, 8, 'MON-001', 'https://cf.shopee.co.id/file/f05a48f3c7e024280706fc03312a2fb9', 1, '2026-06-28 09:33:21', '2026-06-30 06:42:42'),
(38, 6, 'LG 24MR400 24\"', 'Monitor IPS', 1750000.00, 12, 'MON-002', 'https://media.us.lg.com/transform/ecomm-PDPGallery-1100x730/767390fa-2041-4842-91d9-647f245d5f78/24MR400-B_gallery_01_3000x3000?io=transform:fill,width:599', 1, '2026-06-28 09:33:21', '2026-06-28 09:47:31'),
(39, 6, 'Samsung Essential 24\"', 'Monitor Full HD', 1850000.00, 7, 'MON-003', 'https://images.samsung.com/is/image/samsung/p6pim/my/ls24c310eaexxs/gallery/my-essential-s3-24s31c-ls24c310eaexxs-535240505?$650_519_PNG$', 1, '2026-06-28 09:33:21', '2026-06-30 05:13:32'),
(40, 6, 'MSI PRO MP241', 'Office Monitor', 1900000.00, 1, 'MON-004', 'https://asset.msi.com/resize/image/global/product/product_1751854446962a3fd999174a1aaddf93f28062a481.png62405b38c58fe0f07fcef2367d8a9ba1/600.png', 1, '2026-06-28 09:33:21', '2026-06-30 01:30:55'),
(41, 6, 'ASUS TUF VG249Q', 'Gaming 144Hz', 2850000.00, 3, 'MON-005', 'https://dlcdnwebimgs.asus.com/gain/1f0d4b71-950d-49eb-844b-be154fc55926/w692', 1, '2026-06-28 09:33:21', '2026-06-30 01:30:55'),
(42, 6, 'AOC 24G2', 'Gaming 165Hz', 3150000.00, 6, 'MON-006', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(43, 6, 'Gigabyte G24F', 'Gaming IPS', 3350000.00, 5, 'MON-007', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(44, 6, 'LG UltraGear 27GP850', 'Gaming 165Hz', 6200000.00, 3, 'MON-008', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(45, 6, 'Samsung Odyssey G5', '2K Gaming', 5200000.00, 0, 'MON-009', 'https://pisces.bbystatic.com/image2/BestBuy_US/images/products/2c90f165-3c02-4c8b-ba2a-0c589075d9d9.jpg', 1, '2026-06-28 09:33:21', '2026-06-30 01:30:55'),
(46, 6, 'ASUS ProArt PA278QV', 'Creator Monitor', 5800000.00, 2, 'MON-010', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(47, 7, 'Office PC Basic', 'Intel i3 + 8GB + SSD', 5200000.00, 5, 'PC-001', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(48, 7, 'Office PC Pro', 'Intel i5 + 16GB', 8200000.00, 5, 'PC-002', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(49, 7, 'Gaming PC Entry', 'Ryzen 5 + RTX3050', 11200000.00, 3, 'PC-003', 'https://i.pinimg.com/736x/99/5f/bb/995fbbafed14ab501581e148eb840e7a.jpg', 1, '2026-06-28 09:33:21', '2026-06-29 10:41:35'),
(50, 7, 'Gaming PC Mid', 'i5 + RTX4060', 15800000.00, 3, 'PC-004', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(51, 7, 'Gaming PC Ultra', 'Ryzen 7 + RTX4070', 25500000.00, 1, 'PC-005', 'https://i.pinimg.com/736x/7e/7f/2d/7e7f2df0945fb1e0d71c561a864fe86c.jpg', 1, '2026-06-28 09:33:21', '2026-06-30 22:12:57'),
(52, 7, 'Workstation Intel', 'i9 + RTX4080', 46500000.00, 1, 'PC-009', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21'),
(53, 7, 'Extreme Gaming PC', 'Ryzen 9 + RTX4090', 68500000.00, 1, 'PC-010', NULL, 1, '2026-06-28 09:33:21', '2026-06-28 09:33:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','employee','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `phone`, `address`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@kompjaya.net', '$2y$10$u0xntjpYcr8UzKJY1Gh9m.tCfQ8XLdca/aAtg4Bi.M78PEE8jAMdG', '6285169412094', NULL, 'admin', '2026-06-22 04:04:47', '2026-06-22 04:05:49'),
(2, 'budi', 'budi@email.com', '$2y$10$QvtLNYbzzPzYcoo0DOAD4.6GwT6eAlf5uzUUJx8dL1LvMJ1YJa1Je', '6232112432', NULL, 'customer', '2026-06-27 05:27:37', '2026-06-27 05:27:37'),
(3, 'siti aminah', 'siti.aminah@yahoo.com', '$2y$10$8OyPjqf.xum4CwScWCHHq.Z0Oa2ZyJx6wV2focav8PMIuNubuVrQa', '6285678901234', 'Jl. Sudirman No. 25, Bandung', 'customer', '2026-06-30 10:44:37', '2026-06-30 10:44:37'),
(4, 'ahmad rizki', 'ahmad.rizki@gmail.com', '$2y$10$WHj9e2MKOxl.zLrtlJtbL.Wqq6EkiJ/s.DiXP.jYGxs11vyXI5yPu', '6287890123456', 'Jl. Gatot Subroto No. 5, Surabaya', 'customer', '2026-06-30 13:05:17', '2026-06-30 13:05:17'),
(5, 'dewi lestari', 'dewi.lestari@outlook.com', '$2y$10$aisDhVMj6CoLC1Tpeak.T.Z7ol8h23kF/dWeeZCxuRE/wEJCiUpge', '6289012345678', 'Jl. Ahmad Yani No. 15, Semarang', 'customer', '2026-06-30 13:05:55', '2026-06-30 13:05:55'),
(6, 'rudi hermawan', 'rudi.h@gmail.com', '$2y$10$pnih1NX0x27/KjNoOQD4g.CQcCAL9qq8qWCFapvjCnpj2a8v6zfxG', '6281234509876', 'Jl. Diponegoro No. 8, Yogyakarta', 'customer', '2026-06-30 13:06:27', '2026-06-30 13:06:27'),
(7, 'ani kusuma', 'ani.kusuma@gmail.com', '$2y$10$.jweRlEISp.5sSUpC0jNveSRqloI0K9CkpfRLDjOjiwOQJKB7Xk/i', '6285678905432', 'Jl. Pahlawan No. 30, Medan', 'customer', '2026-06-30 13:08:15', '2026-06-30 13:08:15'),
(8, 'fajar pratama', 'fajar.p@yahoo.com', '$2y$10$BnYrNTINB6nnU2ZYol5B4eojCOZrAZ.Ajt1kxbF..e57Jz/IhvPNe', '6287890126543', 'Jl. Imam Bonjol No. 12, Makassar', 'customer', '2026-06-30 13:08:51', '2026-06-30 13:08:51'),
(9, 'maya sari', 'maya.sari@gmail.com', '$2y$10$GSDSMlv2VqqkPYxgLJ3nWeLxs.Urjl73CnFPz0JMvW96emABFopRy', '6289012347654', 'Jl. Veteran No. 7, Palembang', 'customer', '2026-06-30 13:09:34', '2026-06-30 13:09:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_carts_user` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cart_product` (`cart_id`,`product_id`),
  ADD KEY `idx_cart_items_product` (`product_id`);

--
-- Indexes for table `catalogs`
--
ALTER TABLE `catalogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_catalogs_slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_orders_cart` (`cart_id`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_products_sku` (`sku`),
  ADD KEY `idx_products_catalog` (`catalog_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `catalogs`
--
ALTER TABLE `catalogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_catalog` FOREIGN KEY (`catalog_id`) REFERENCES `catalogs` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
