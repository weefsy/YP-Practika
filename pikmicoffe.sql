-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 18 2026 г., 09:20
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `pikmicoffe`
--

-- --------------------------------------------------------

--
-- Структура таблицы `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'admin123', '2026-04-11 11:33:31');

-- --------------------------------------------------------

--
-- Структура таблицы `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `category`, `image_url`, `is_available`, `created_at`) VALUES
(3, 'Эспрессо', 'Крепкий и насыщенный классический кофе', '150.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(4, 'Американо', 'Эспрессо с горячей водой, мягкий вкус', '180.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(5, 'Капучино', 'Классический вкус с густой молочной пенкой', '250.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(6, 'Латте', 'Нежное сочетание кофе и молока с пенкой', '280.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(7, 'Раф-кофе', 'С ванильным сиропом и взбитыми сливками', '320.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(8, 'Матча латте', 'Японский чай с молоком', '350.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(9, 'Мокко', 'Шоколадный кофейный напиток', '320.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(10, 'Флэт уайт', 'Двойной эспрессо с молочной пенкой', '280.00', 'Кофе', NULL, 1, '2026-04-11 11:36:33'),
(11, 'Лимонад', 'Домашний лимонный лимонад', '250.00', 'Напитки', NULL, 1, '2026-04-11 11:36:33'),
(12, 'Какао', 'Горячий шоколад с молоком', '220.00', 'Напитки', NULL, 1, '2026-04-11 11:36:33'),
(13, 'Милкшейк', 'С мороженым на выбор', '350.00', 'Напитки', NULL, 1, '2026-04-11 11:36:33'),
(14, 'Круассан', 'Слоёное тесто с маслом, классический', '120.00', 'Выпечка', NULL, 1, '2026-04-11 11:36:33'),
(15, 'Круассан с шоколадом', 'С шоколадной начинкой', '150.00', 'Выпечка', NULL, 1, '2026-04-11 11:36:33'),
(17, 'Cinnamon Roll', 'С корицей и глазурью', '130.00', 'Выпечка', NULL, 1, '2026-04-11 11:36:33'),
(18, 'Бриошь', 'Французская сдоба', '80.00', 'Выпечка', NULL, 1, '2026-04-11 11:36:33'),
(19, 'Чизкейк', 'Нью-Йорк классический', '280.00', 'Десерты', NULL, 1, '2026-04-11 11:36:33'),
(20, 'Чизкейк клубничный', 'С клубничным топпингом', '300.00', 'Десерты', NULL, 1, '2026-04-11 11:36:33'),
(21, 'Тирамису', 'Итальянский кофейный десерт', '350.00', 'Десерты', NULL, 1, '2026-04-11 11:36:33'),
(23, 'Омлет', 'С сыром и зеленью', '350.00', 'Завтраки', NULL, 1, '2026-04-11 11:36:33'),
(24, 'Скримблз', 'Яичница с тостом', '420.00', 'Завтраки', NULL, 1, '2026-04-11 11:36:33'),
(25, 'Сэндвич', 'С курицей и овощами', '380.00', 'Завтраки', NULL, 1, '2026-04-11 11:36:33'),
(26, 'Овсянка', 'С ягодами и мёдом', '280.00', 'Завтраки', NULL, 1, '2026-04-11 11:36:33'),
(27, 'Эспрессо', 'Крепкий и насыщенный классический кофе', '150.00', 'Кофе', 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400', 1, '2026-04-11 11:38:19'),
(28, 'Американо', 'Эспрессо с горячей водой, мягкий вкус', '180.00', 'Кофе', 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=400', 1, '2026-04-11 11:38:19'),
(29, 'Капучино', 'Классический вкус с густой молочной пенкой', '250.00', 'Кофе', 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400', 1, '2026-04-11 11:38:19'),
(30, 'Латте', 'Нежное сочетание кофе и молока с пенкой', '280.00', 'Кофе', 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=400', 1, '2026-04-11 11:38:19'),
(31, 'Раф-кофе', 'С ванильным сиропом и взбитыми сливками', '320.00', 'Кофе', 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', 1, '2026-04-11 11:38:19'),
(32, 'Матча латте', 'Японский чай с молоком', '350.00', 'Кофе', 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400', 1, '2026-04-11 11:38:19'),
(33, 'Мокко', 'Шоколадный кофейный напиток', '320.00', 'Кофе', 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=400', 1, '2026-04-11 11:38:19'),
(34, 'Флэт уайт', 'Двойной эспрессо с молочной пенкой', '280.00', 'Кофе', 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400', 1, '2026-04-11 11:38:19'),
(35, 'Лимонад', 'Домашний лимонный лимонад', '250.00', 'Напитки', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400', 1, '2026-04-11 11:38:19'),
(36, 'Какао', 'Горячий шоколад с молоком', '220.00', 'Напитки', 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400', 1, '2026-04-11 11:38:19'),
(37, 'Милкшейк', 'С мороженым на выбор', '350.00', 'Напитки', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', 1, '2026-04-11 11:38:19'),
(38, 'Круассан', 'Слоёное тесто с маслом, классический', '120.00', 'Выпечка', 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400', 1, '2026-04-11 11:38:19'),
(39, 'Круассан с шоколадом', 'С шоколадной начинкой', '150.00', 'Выпечка', 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400', 1, '2026-04-11 11:38:19'),
(41, 'Cinnamon Roll', 'С корицей и глазурью', '130.00', 'Выпечка', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400', 1, '2026-04-11 11:38:19'),
(42, 'Бриошь', 'Французская сдоба', '80.00', 'Выпечка', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400', 1, '2026-04-11 11:38:19'),
(43, 'Чизкейк', 'Нью-Йорк классический', '280.00', 'Десерты', 'https://images.unsplash.com/photo-1524351199678-941a58a3df50?w=400', 1, '2026-04-11 11:38:19'),
(44, 'Чизкейк клубничный', 'С клубничным топпингом', '300.00', 'Десерты', 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400', 1, '2026-04-11 11:38:19'),
(47, 'Омлет', 'С сыром и зеленью', '350.00', 'Завтраки', 'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?w=400', 1, '2026-04-11 11:38:19'),
(48, 'Скримблз', 'Яичница с тостом', '420.00', 'Завтраки', 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=400', 1, '2026-04-11 11:38:19'),
(49, 'Сэндвич', 'С курицей и овощами', '380.00', 'Завтраки', 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=400', 1, '2026-04-11 11:38:19');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `rating`, `message`, `is_approved`, `created_at`) VALUES
(1, 'Анна', 'anna@example.com', 5, 'Прекрасная кофейня! Очень уютная атмосфера, бариста делают потрясающий латте с красивым рисунком. Обязательно приду снова.', 1, '2026-03-15 11:30:00'),
(2, 'Сергей', 'sergey@example.com', 4, 'Хорошее место для работы. Wi-Fi стабильный, много розеток. Кофе отличный, круассаны свежие.', 1, '2026-03-12 07:15:00'),
(3, 'Мария', 'maria@example.com', 5, 'Заказывали торт на день рождения - просто бомба!', 1, '2026-03-08 15:45:00'),
(4, 'Дмитрий', NULL, 5, 'Лучший кофе в районе!', 1, '2026-03-05 06:20:00'),
(5, 'Елена', 'elena@example.com', 4, 'Часто забегаю на завтрак. Авокадо-тост - объедение!', 1, '2026-02-28 04:50:00'),
(6, 'Игорь', NULL, 5, 'Отличное место для встреч с друзьями!', 1, '2026-02-20 13:30:00'),
(7, 'Кирилл Золотарев', '', 1, 'ну и хуйня кофе', 1, '2026-04-13 14:01:56'),
(16, 'Тимур Курбанов', '', 1, 'Облили горячим кофе мои казаки, -rep ебал аделю', 1, '2026-04-13 14:05:26'),
(18, 'агата', '', 1, 'Хуйня ебанное кофе', 1, '2026-04-13 14:43:04'),
(19, 'агата', '', 5, 'Прекрасный кофе! Аделя, я вам руки целовала!!!', 0, '2026-04-13 14:43:57'),
(20, 'агата', '', 5, 'Прекрасный кофе! Аделя, я вам руки целовала!!!', 0, '2026-04-13 14:44:21');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Индексы таблицы `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
