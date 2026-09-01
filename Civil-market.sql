-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 01, 2026 at 11:32 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Civil-market`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `session_id`, `created_at`, `updated_at`) VALUES
(2, 13, NULL, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(3, NULL, 'abc123sessionxyz', '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(6, 15, NULL, '2026-03-23 06:40:34', '2026-03-23 06:40:34'),
(10, 12, NULL, '2026-04-03 18:25:15', '2026-04-03 18:25:15'),
(11, 19, NULL, '2026-08-27 15:43:46', '2026-08-27 15:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `cart_item`
--

CREATE TABLE `cart_item` (
  `id` int NOT NULL,
  `cart_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart_item`
--

INSERT INTO `cart_item` (`id`, `cart_id`, `product_id`, `quantity`, `price`, `added_at`) VALUES
(29, 2, 8, 1, '11290.00', '2026-02-27 14:43:29'),
(30, 2, 19, 5, '450.00', '2026-02-27 14:43:29'),
(31, 3, 27, 1, '5890.00', '2026-02-27 14:43:29'),
(38, 6, 14, 1, '2450.00', '2026-03-23 06:40:34'),
(103, 2, 11, 1, '9450.00', '2026-04-20 12:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `img` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `sort_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `description`, `img`, `sort_order`) VALUES
(1, 'Газовые котлы', 'Настенные и напольные газовые котлы для отопления частных домов и квартир', '/uploads/categories/category_1774352292_69c277a445dcb.jpg', 1),
(2, 'Водонагреватели', 'Накопительные и проточные водонагреватели для горячего водоснабжения', '/uploads/categories/category_1774352344_69c277d80f6d7.jpg', 2),
(3, 'Радиаторы отопления', 'Алюминиевые, биметаллические и стальные радиаторы для систем отопления', '/uploads/categories/category_1774352374_69c277f68bdbf.jpg', 3),
(4, 'Сигнализаторы газа', 'Детекторы утечки газа для безопасности вашего дома', '/uploads/categories/category_1774352433_69c2783154ba1.jpg', 4),
(5, 'Дымоходы', 'Коаксиальные и классические дымоходы для газовых котлов и колонок', '/uploads/categories/category_1774354440_69c28008f2655.jpg', 5),
(6, 'Запорная арматура', 'Краны, вентили, фильтры и регуляторы давления газа', '/uploads/categories/category_1774354461_69c2801d9494f.webp', 6),
(7, 'Газовые счетчики', 'Бытовые и промышленные счетчики учета газа', '/uploads/categories/category_1774354485_69c280351d238.webp', 7),
(8, 'Теплые полы', 'Системы водяного теплого пола и комплектующие', '/uploads/categories/category_1774354507_69c2804bc6668.webp', 8);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` tinyint DEFAULT '0' COMMENT '0 - новое, 1 - прочитано, 2 - отвечено',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `user_id`, `name`, `email`, `subject`, `body`, `status`, `created_at`, `updated_at`) VALUES
(17, 12, 'КК кк', 'q@mail.ru', 'ывфы', 'фывфывфыв', 1, '2026-04-06 15:35:43', '2026-04-06 15:36:08'),
(18, 19, 'opoo ;lkl;k', 'dd@mail.ru', 'ргшг', 'шлршшшщшщшщншнщншщнщшнщ', 0, '2026-08-27 15:45:02', '2026-08-27 15:45:02');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`id`, `user_id`, `order_id`, `title`, `message`, `is_read`, `is_archived`, `type`, `created_at`) VALUES
(1, 12, 35, 'Заказ №ORD202604279930 успешно оформлен', 'Ваш заказ на сумму 5 890 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 1 шт. x 5 890 ₽\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 1, 0, 'success', '2026-04-27 21:17:22'),
(2, 12, 35, 'Новый заказ №ORD202604279930', 'КК кк оформил(а) заказ на сумму 5 890 ₽\n\nНомер заказа: ORD202604279930\nДата оформления: 27.04.2026 21:17:22\n\nДля просмотра заказа перейдите по ссылке.', 1, 0, 'info', '2026-04-27 21:17:22'),
(3, 12, 35, 'Заказ №ORD202604279930', 'Статус заказа изменен с «Новый» на «Отменен».', 1, 0, 'cancelled', '2026-04-27 21:17:49'),
(4, 12, 36, 'Заказ №ORD202604277163 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 1, 0, 'success', '2026-04-27 21:18:03'),
(5, 12, 36, 'Новый заказ №ORD202604277163', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202604277163\nДата оформления: 27.04.2026 21:18:03\n\nДля просмотра заказа перейдите по ссылке.', 1, 0, 'info', '2026-04-27 21:18:03'),
(6, 12, 36, 'Заказ №ORD202604277163', 'Статус заказа изменен с «Новый» на «Отменен».', 1, 0, 'cancelled', '2026-04-27 21:18:35'),
(7, 12, 19, 'Заказ №ORD-20260304-3124', 'Статус заказа изменен с «Отменен» на «Новый».', 1, 0, 'new', '2026-05-06 13:32:23'),
(8, 12, 19, 'Заказ №ORD-20260304-3124', 'Статус заказа изменен с «Новый» на «В обработке».', 1, 0, 'processing', '2026-05-06 13:48:45'),
(9, 12, 19, 'Заказ №ORD-20260304-3124', 'Статус заказа изменен с «В обработке» на «Новый».', 1, 0, 'new', '2026-05-06 13:49:06'),
(10, 12, 19, 'Заказ №ORD-20260304-3124', 'Статус заказа изменен с «Новый» на «В обработке».', 1, 0, 'processing', '2026-05-06 13:54:29'),
(11, 12, 19, 'Заказ №ORD-20260304-3124', 'Статус заказа изменен с «В обработке» на «Новый».', 1, 0, 'new', '2026-05-06 14:09:34'),
(12, 12, 19, 'Заказ №ORD-20260304-3124', 'Статус заказа изменен с «Новый» на «В обработке».', 1, 0, 'processing', '2026-05-06 15:10:13'),
(13, 12, 37, 'Заказ №ORD202605121060 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 12:34:49'),
(14, 12, 37, 'Новый заказ №ORD202605121060', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605121060\nДата оформления: 12.05.2026 12:34:49\n⏰ Срок действия заказа: до 13.05.2026 12:34:49\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 12:34:49'),
(15, 12, 38, 'Заказ №ORD202605128515 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 12:50:01'),
(16, 12, 38, 'Новый заказ №ORD202605128515', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605128515\nДата оформления: 12.05.2026 12:50:01\n⏰ Срок действия заказа: до 13.05.2026 12:50:01\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 12:50:01'),
(17, 12, 39, 'Заказ №ORD202605122872 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 12:59:28'),
(18, 12, 39, 'Новый заказ №ORD202605122872', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605122872\nДата оформления: 12.05.2026 12:59:28\n⏰ Срок действия заказа: до 13.05.2026 12:59:28\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 12:59:28'),
(19, 12, 40, 'Заказ №ORD202605129422 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 13:01:49'),
(20, 12, 40, 'Новый заказ №ORD202605129422', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605129422\nДата оформления: 12.05.2026 13:01:49\n⏰ Срок действия заказа: до 13.05.2026 13:01:49\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 13:01:49'),
(21, 12, 40, 'Заказ №ORD202605129422', 'Статус заказа изменен с «Новый» на «Отменен».', 0, 0, 'cancelled', '2026-05-12 13:14:56'),
(22, 12, 40, 'Заказ №ORD202605129422 автоматически отменен', 'Ваш заказ был автоматически отменен, так как не был подтвержден в течение 24 часов.', 0, 0, 'warning', '2026-05-12 13:14:56'),
(23, 12, 42, 'Заказ №ORD202605129867 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 21 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 13:15:47'),
(24, 12, 42, 'Новый заказ №ORD202605129867', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605129867\nДата оформления: 12.05.2026 13:15:47\n⏰ Срок действия заказа: до 13.05.2026 10:15:47\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 13:15:47'),
(25, 12, 42, 'Заказ №ORD202605129867', 'Статус заказа изменен с «Новый» на «Отменен».', 0, 0, 'cancelled', '2026-05-12 13:17:48'),
(26, 12, 42, 'Заказ №ORD202605129867 автоматически отменен', 'Ваш заказ был автоматически отменен, так как не был подтвержден в течение 24 часов.', 0, 0, 'warning', '2026-05-12 13:17:48'),
(27, 12, 43, 'Заказ №ORD202605129417 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 15:22:16'),
(28, 12, 43, 'Новый заказ №ORD202605129417', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605129417\nДата оформления: 12.05.2026 15:22:16\n⏰ Срок действия заказа: до 13.05.2026 15:22:16\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 15:22:16'),
(29, 12, 43, 'Заказ №ORD202605129417', 'Статус заказа изменен с «Новый» на «Отменен».', 0, 0, 'cancelled', '2026-05-12 10:38:14'),
(30, 12, 43, 'Заказ №ORD202605129417 автоматически отменен', 'Ваш заказ был автоматически отменен, так как не был подтвержден в течение 20 часов.', 0, 0, 'warning', '2026-05-12 10:38:14'),
(31, 12, 44, 'Заказ №ORD202605125907 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 20 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 10:38:39'),
(32, 12, 44, 'Новый заказ №ORD202605125907', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605125907\nДата оформления: 12.05.2026 10:38:39\n⏰ Срок действия заказа: до 13.05.2026 06:38:39\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 10:38:39'),
(33, 12, 44, 'Заказ №ORD202605125907', 'Статус заказа изменен с «Новый» на «В обработке».', 0, 0, 'processing', '2026-05-12 10:39:17'),
(34, 12, 44, 'Заказ №ORD202605125907', 'Статус заказа изменен с «В обработке» на «Новый».', 0, 0, 'new', '2026-05-12 10:40:20'),
(35, 12, 44, 'Заказ №ORD202605125907', 'Статус заказа изменен с «Новый» на «Отменен».', 0, 0, 'cancelled', '2026-05-12 10:40:39'),
(36, 12, 45, 'Заказ №ORD202605123083 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 10:41:31'),
(37, 12, 45, 'Новый заказ №ORD202605123083', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605123083\nДата оформления: 12.05.2026 10:41:31\n⏰ Срок действия заказа: до 13.05.2026 10:41:31\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 10:41:31'),
(38, 12, 45, 'Заказ №ORD202605123083', 'Статус заказа изменен с «Новый» на «Отменен».', 0, 0, 'cancelled', '2026-05-12 10:46:26'),
(39, 12, 46, 'Заказ №ORD202605127655 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-05-12 10:46:42'),
(40, 12, 46, 'Новый заказ №ORD202605127655', 'КК кк оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202605127655\nДата оформления: 12.05.2026 10:46:42\n⏰ Срок действия заказа: до 13.05.2026 10:46:42\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-05-12 10:46:42'),
(41, 12, 46, 'Заказ №ORD202605127655', 'Статус заказа изменен с «Новый» на «Отменен».', 0, 0, 'cancelled', '2026-06-15 17:35:50'),
(42, 12, 46, 'Заказ №ORD202605127655 автоматически отменен', 'Ваш заказ был автоматически отменен, так как не был подтвержден в течение 24 часов.', 0, 0, 'warning', '2026-06-15 17:35:50'),
(43, 19, 47, 'Заказ №ORD202608271037 успешно оформлен', 'Ваш заказ на сумму 11 780 ₽ принят.\n\nСостав заказа:\n• Радиатор алюминиевый Global Vox 350 (8 секций) - 2 шт. x 5 890 ₽\n\n⏰ Заказ будет автоматически отменен через 24 ч , если не будет подтвержден менеджером.\n\nВ ближайшее время с вами свяжется менеджер для подтверждения.', 0, 0, 'success', '2026-08-27 15:43:52'),
(44, 12, 47, 'Новый заказ №ORD202608271037', 'opoo ;lkl;k оформил(а) заказ на сумму 11 780 ₽\n\nНомер заказа: ORD202608271037\nДата оформления: 27.08.2026 15:43:52\n⏰ Срок действия заказа: до 28.08.2026 15:43:52\n\nДля просмотра заказа перейдите по ссылке.', 0, 0, 'info', '2026-08-27 15:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `status_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `user_id`, `order_number`, `status_id`, `total_amount`, `comment`, `created_at`, `expires_at`) VALUES
(44, 12, 'ORD202605125907', 4, '11780.00', '', '2026-05-12 10:38:39', '2026-05-13 06:38:39'),
(45, 12, 'ORD202605123083', 4, '11780.00', '', '2026-05-12 10:41:31', '2026-05-13 10:41:31'),
(46, 12, 'ORD202605127655', 4, '11780.00', '', '2026-05-12 10:46:42', '2026-05-13 10:46:42'),
(47, 19, 'ORD202608271037', 1, '11780.00', '', '2026-08-27 15:43:52', '2026-08-28 15:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_item`
--

INSERT INTO `order_item` (`id`, `order_id`, `product_id`, `price`, `quantity`) VALUES
(89, 44, 10, '5890.00', 2),
(90, 45, 10, '5890.00', 2),
(91, 46, 10, '5890.00', 2),
(92, 47, 10, '5890.00', 2);

-- --------------------------------------------------------

--
-- Table structure for table `order_status`
--

CREATE TABLE `order_status` (
  `id` int NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `sort_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_status`
--

INSERT INTO `order_status` (`id`, `code`, `name`, `sort_order`) VALUES
(1, 'new', 'Новый', 1),
(2, 'processing', 'В обработке', 2),
(3, 'completed', 'Выполнен', 3),
(4, 'cancelled', 'Отменен', 4);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int DEFAULT '0',
  `article` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `status_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `category_id`, `name`, `description`, `price`, `old_price`, `stock_quantity`, `article`, `image_url`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Котел газовый настенный Baxi ECO-4s 24F', 'Двухконтурный газовый котел с закрытой камерой сгорания, мощностью 24 кВт. Подходит для отопления квартир и домов до 240 м².', '58990.00', '62500.00', 15, 'BAX-ECO4S-24F', '/uploads/products/product_1774352559_69c278afc3c17.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(2, 1, 'Котел газовый настенный Vaillant turboTEC pro VUW 242/5-3', 'Двухконтурный турбированный котел с мощностью 24 кВт. Надежный немецкий бренд.', '78900.00', NULL, 8, 'VAI-TTEC-242', '/uploads/products/product_1774352583_69c278c702de7.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(3, 1, 'Котел газовый напольный Protherm Wolf 16 KSO', 'Одноконтурный напольный котел мощностью 16 кВт для отопления частных домов. Энергонезависимый.', '42900.00', '45500.00', 12, 'PRO-WOLF-16', '/uploads/products/product_1774352721_69c2795129f63.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(4, 1, 'Котел газовый настенный Navien DELUXE 24K', 'Двухконтурный котел с выносным пультом управления и функцией защиты от замерзания.', '45990.00', NULL, 23, 'NAV-DELUXE-24K', '/uploads/products/product_1774352905_69c27a0930aa2.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(5, 1, 'Котел газовый настенный Bosch Gaz 6000 W WBN 6000-24 C', 'Двухконтурный котел с модуляцией пламени и встроенным насосом.', '64900.00', '67900.00', 5, 'BOS-GAZ6000-24C', '/uploads/products/product_1774352802_69c279a256ec7.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(6, 2, 'Водонагреватель накопительный Electrolux EWH 80 Formax', 'Бойлер объемом 80 литров с сухим ТЭНом и механическим управлением.', '15990.00', '17200.00', 30, 'ELE-EWH80-FX', '/uploads/products/product_1774353673_69c27d091d57f.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(7, 2, 'Водонагреватель проточный Timberk WHEL-7 OSC', 'Проточный электрический водонагреватель мощностью 7 кВт для одной точки водоразбора.', '4290.00', NULL, 45, 'TIM-WHEL7-OSC', '/uploads/products/product_1774353720_69c27d382bd82.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(8, 2, 'Водонагреватель газовый проточный (колонка) Neva 4511', 'Газовая колонка мощностью 24 кВт, производительность 11 л/мин.', '11290.00', '11900.00', 18, 'NEVA-4511', '/uploads/products/product_1774353750_69c27d56da78f.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(9, 2, 'Водонагреватель накопительный Thermex Flat Plus 50', 'Плоский бойлер 50 литров для экономии места в ванной.', '18990.00', NULL, 12, 'THX-FLAT50', '/uploads/products/product_1774353781_69c27d75290d4.jpg', 1, '2026-02-27 14:43:28', '2026-02-27 14:43:28'),
(10, 3, 'Радиатор алюминиевый Global Vox 350 (8 секций)', 'Секционный алюминиевый радиатор с межосевым расстоянием 350 мм.', '5890.00', '6200.00', 0, 'GLO-VOX350-8', '/uploads/products/product_1774353856_69c27dc05235c.jpg', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(11, 3, 'Радиатор биметаллический Rifar Base 500 (10 секций)', 'Биметаллический радиатор с межосевым расстоянием 500 мм. Рабочее давление 20 атм.', '9450.00', NULL, 0, 'RIF-BASE500-10', '/uploads/products/product_1774353878_69c27dd681976.jpg', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(12, 3, 'Радиатор стальной панельный Kermi FKO 22 500x1000', 'Стальной панельный радиатор с боковым подключением.', '7890.00', '8300.00', 5, 'KER-FKO22-5001000', '/uploads/products/product_1774353918_69c27dfe7084a.jpg', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(13, 4, 'Сигнализатор утечки газа СЗ-2-М (метан)', 'Датчик контроля метана с звуковой и световой сигнализацией. Розетка для подключения клапана.', '2450.00', '2800.00', 40, 'SZ-2M-METAN', '/uploads/products/product_1774354007_69c27e5767114.png', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(14, 4, 'Сигнализатор утечки газа СЗ-2-П (пропан)', 'Датчик контроля пропана (сжиженного газа) для домов с газгольдерами.', '2450.00', '2800.00', 35, 'SZ-2P-PROPAN', '/uploads/products/product_1774354022_69c27e66e71bc.webp', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(15, 4, 'Комплект: датчик газа + клапан-отсекатель', 'Сигнализатор утечки газа СЗ-2 в комплекте с электромагнитным клапаном для перекрытия газа.', '4950.00', NULL, 12, 'SZ-KIT-VALVE', '/uploads/products/product_1774354047_69c27e7fb8683.webp', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(16, 5, 'Дымоход коаксиальный Royal Thermo 60/100 (1м)', 'Комплект коаксиального дымохода для настенных котлов. Длина 1 метр.', '2990.00', '3300.00', 25, 'RT-60-100-1M', '/uploads/products/product_1774354080_69c27ea00caf9.webp', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(17, 5, 'Комплект дымохода для Baxi (коаксиальный)', 'Оригинальный комплект дымохода для котлов Baxi (горизонтальный вывод).', '3850.00', NULL, 14, 'BAX-CHIMNEY-KIT', '/uploads/products/product_1774354098_69c27eb2b6ff9.png', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(18, 5, 'Труба дымоходная нержавеющая 150x1000 мм', 'Одностенная труба из нержавеющей стали для сборки классического дымохода.', '2450.00', '2600.00', 60, 'ST-150-1000', '/uploads/products/product_1774354114_69c27ec24afce.webp', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(19, 6, 'Кран газовый шаровый VALTEC 1/2\" (ВР-ВР)', 'Латунный газовый кран с контргайкой для подключения газовых приборов.', '450.00', '500.00', 5, 'VAL-GAS-1-2', '/uploads/products/product_1774354154_69c27eea44dd4.jpg', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(20, 6, 'Фильтр газовый угловой 1/2\"', 'Магнитный газовый фильтр для очистки от механических примесей.', '320.00', NULL, 2, 'FILT-GAS-1-2', '/uploads/products/product_1774354170_69c27efaa7187.png', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(21, 6, 'Регулятор давления газа (редуктор) для баллона', 'Пропановый редуктор РДСГ 1-1.2 для газового баллона.', '590.00', '650.00', 85, 'RDSG-1.2', NULL, 2, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(22, 6, 'Клапан электромагнитный газовый CZ 1/2\"', 'Нормально-закрытый клапан для автоматического перекрытия газа при утечке.', '1890.00', NULL, 22, 'CZ-1-2-VALVE', NULL, 2, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(24, 7, 'Счетчик газа бытовой СГБ-4', 'Счетчик газа для плит и котлов, пропускная способность до 4 м³/ч.', '2350.00', NULL, 45, 'SGB-4', '/uploads/products/product_1774354285_69c27f6ddf7d0.webp', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(25, 7, 'Счетчик газа умный (с дистанционной передачей) Элехант', 'Счетчик с GSM-модулем для автоматической передачи показаний.', '4990.00', '5500.00', 8, 'ELEHANT-GSM', NULL, 2, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(26, 8, 'Коллектор теплого пола Valtec VTc.594 (3 выхода)', 'Латунный коллектор с расходомерами для 3 контуров теплого пола.', '5890.00', '6200.00', 15, 'VAL-VTC594-3', '/uploads/products/product_1774354337_69c27fa1a3d0d.jpg', 1, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(27, 8, 'Труба для теплого пола Valtec PE-Xa 16x2.0 (бухта 200м)', 'Сшитый полиэтилен с кислородным барьером.', '5890.00', NULL, 6, 'VAL-PEXA-16-200', NULL, 2, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(28, 8, 'Набор креплений для трубы теплого пола', 'Комплект якорей и направляющих для монтажа трубы (100 шт).', '350.00', '390.00', 300, 'FIX-100', NULL, 2, '2026-02-27 14:43:29', '2026-02-27 14:43:29'),
(29, 1, 'Котел газовый Ariston (распродажа)', 'Прошлогодняя модель, ограниченная партия.', '34990.00', '42900.00', 3, 'ARI-CLAS-24', '', 3, '2026-02-27 14:43:29', '2026-02-27 14:43:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_spec`
--

CREATE TABLE `product_spec` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `spec_name` varchar(100) NOT NULL,
  `spec_value` varchar(255) NOT NULL,
  `sort_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_spec`
--

INSERT INTO `product_spec` (`id`, `product_id`, `spec_name`, `spec_value`, `sort_order`) VALUES
(1, 1, 'Мощность, кВт', '24', 1),
(2, 1, 'Тип камеры сгорания', 'Закрытая (турбированный)', 2),
(3, 1, 'Количество контуров', '2', 3),
(4, 1, 'КПД, %', '93', 4),
(5, 1, 'Площадь отопления, м²', '240', 5),
(6, 2, 'Мощность, кВт', '24', 1),
(7, 2, 'Тип камеры сгорания', 'Закрытая', 2),
(8, 2, 'Количество контуров', '2', 3),
(9, 2, 'КПД, %', '94', 4),
(10, 2, 'Страна', 'Германия', 5),
(11, 3, 'Мощность, кВт', '16', 1),
(12, 3, 'Тип камеры сгорания', 'Открытая', 2),
(13, 3, 'Количество контуров', '1', 3),
(14, 3, 'Энергонезависимый', 'Да', 4),
(15, 4, 'Мощность, кВт', '24', 1),
(16, 4, 'Тип камеры сгорания', 'Закрытая', 2),
(17, 4, 'Пульт управления', 'Выносной', 3),
(18, 4, 'Розжиг', 'Электронный', 4),
(19, 5, 'Мощность, кВт', '24', 1),
(20, 5, 'Тип камеры сгорания', 'Закрытая', 2),
(21, 5, 'Модуляция пламени', 'Да', 3),
(22, 5, 'Встроенный насос', 'Да', 4),
(23, 6, 'Объем, л', '80', 1),
(24, 6, 'Тип ТЭНа', 'Сухой', 2),
(25, 6, 'Время нагрева до 45°С', '2.5 ч', 3),
(26, 6, 'Макс. температура', '75°С', 4),
(27, 7, 'Тип', 'Проточный', 1),
(28, 7, 'Мощность, кВт', '7', 2),
(29, 7, 'Производительность', '3 л/мин', 3),
(30, 8, 'Тип', 'Газовая колонка', 1),
(31, 8, 'Мощность, кВт', '24', 2),
(32, 8, 'Производительность', '11 л/мин', 3),
(33, 8, 'Розжиг', 'Электронный', 4),
(34, 9, 'Объем, л', '50', 1),
(35, 9, 'Форма', 'Плоский', 2),
(36, 9, 'Габариты (ШхВхГ)', '500x800x250', 3),
(37, 13, 'Тип газа', 'Метан (CH4)', 1),
(38, 13, 'Тип сигнала', 'Звуковой, световой', 2),
(39, 13, 'Напряжение', '220В', 3),
(40, 13, 'Выход на клапан', 'Есть', 4),
(41, 14, 'Тип газа', 'Пропан (C3H8)', 1),
(42, 14, 'Тип сигнала', 'Звуковой, световой', 2),
(43, 14, 'Напряжение', '220В', 3),
(44, 14, 'Выход на клапан', 'Есть', 4),
(45, 15, 'Тип газа', 'Метан/Пропан', 1),
(46, 15, 'Комплектация', 'Датчик + клапан 1/2\"', 2);

-- --------------------------------------------------------

--
-- Table structure for table `product_status`
--

CREATE TABLE `product_status` (
  `id` int NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_status`
--

INSERT INTO `product_status` (`id`, `code`, `description`, `sort_order`) VALUES
(1, 'активный', 'Товар отображается на сайте', 1),
(2, 'неактивный', 'Товар скрыт с сайта', 2),
(3, 'снят', 'Популярный товар', 3),
(4, 'новый', 'Недавно добавленный товар', 4);

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id` int NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `name`, `description`) VALUES
(1, 'Ремонт плит', 'Профессиональный ремонт газовых и электрических плит'),
(2, 'Монтаж газовых котлов', 'Установка и подключение настенных и напольных котлов с выдачей акта'),
(3, 'Обслуживание газового оборудования', 'Ежегодное техническое обслуживание (ТО) газовых котлов и колонок');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `email`, `password_hash`, `first_name`, `last_name`, `role`, `created_at`) VALUES
(12, '+7 (999) 999-99-99', 'yellowflovver@gmail.com', '$2y$13$kfr6.FQFkMgZcSU8kVeqKu6dr9EtffSNwftygIDNXqlWEea68Pxj6', 'КК', 'кк', 'admin', '2026-02-19 17:04:48'),
(13, '+7 (999) 999-99-98', 'a@mail.ru', '$2y$13$fxA9VH8677E76YQ5/F7akulIGdJ8hrz1.FoAjI8U778cTDcc2L7qy', 'a', 'aa', 'user', '2026-02-19 19:58:17'),
(15, '654657657', 'arjikeys@gmail.com', '$2y$13$kIzpqpdO/t.x/J71jbW/ruclpEDP98bUwA8I9fGaOYLQaUtWGsdJa', 'ghff', 'mhg', 'user', '2026-03-23 06:39:37'),
(16, '9876j98j0', 'kbkh@sdsgs.ty', '$2y$13$s1cU3a8s1JRHgyeLiN0zYutoTdC4JcuKl1JD/2.dxykizNAeVywmG', 'kbjkbk', 'bhkbk', 'user', '2026-03-25 08:18:24'),
(17, '243324234', 'f@mail.ru', '$2y$13$zmkcETUFS5asFrQUMa3.a.BpRVYInIJaqC4yOcgmI0.bwEGbi12Ya', 'ваыв', 'ываыва', 'user', '2026-03-26 11:37:34'),
(18, '+7 (234) 234-23-42', 'qsdfs@mail.ru', '$2y$13$8drXVP4KaHHxQC7YGdi5Keb1sJ8dbyoOstka1AKR.Vdh8gJNEwwXy', 'sfsdf', 'sdfsdf', 'user', '2026-06-04 07:42:17'),
(19, '+7 (778) 876-78-68', 'dd@mail.ru', '$2y$13$ERgkn56W3uAKzA9aWlBUHepZ9WqHQKYoY6SjlI.PrpfxWeL1Pgo..', 'opoo', ';lkl;k', 'user', '2026-08-27 15:43:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notification_user_id` (`user_id`),
  ADD KEY `idx_notification_order_id` (`order_id`),
  ADD KEY `idx_notification_user_unread` (`user_id`,`is_read`,`is_archived`),
  ADD KEY `idx_notification_user_recent` (`user_id`,`is_archived`,`created_at` DESC);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_status`
--
ALTER TABLE `order_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `product_spec`
--
ALTER TABLE `product_spec`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_status`
--
ALTER TABLE `product_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `order_status`
--
ALTER TABLE `order_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `product_spec`
--
ALTER TABLE `product_spec`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `product_status`
--
ALTER TABLE `product_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD CONSTRAINT `cart_item_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `fk_contact_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `order_status` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `order_item_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `product_status` (`id`);

--
-- Constraints for table `product_spec`
--
ALTER TABLE `product_spec`
  ADD CONSTRAINT `product_spec_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
