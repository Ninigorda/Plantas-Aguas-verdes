-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2025 a las 20:58:37
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `vivero_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `season` varchar(50) DEFAULT 'Todo el año',
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `season`, `price`, `category`, `image`, `stock_available`, `created_at`, `updated_at`) VALUES
(157, 'Violeta africana', 'Planta de flores delicadas, ideal para interiores con luz indirecta. Sus flores pueden ser violetas, rosadas o blancas. Requiere riego moderado y humedad constante.', 'Todo el año', 3500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:48'),
(158, 'Philodendro Birkin', 'Planta tropical de hojas verdes con rayas blancas. Perfecta para interiores, requiere poca luz y riego moderado. Purifica el aire.', 'Todo el año', 8500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(159, 'Anthurium', 'Conocida como \"flor de flamenco\", tiene flores rojas brillantes que duran meses. Ideal para interiores luminosos, riego moderado.', 'Primavera-Verano', 6500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(160, 'Bromelia roja', 'Planta tropical con roseta roja central muy vistosa. Fácil cuidado, resiste interiores con poca luz. Riego en el centro de la roseta.', 'Todo el año', 5500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(161, 'Gomero mini (Ficus elastica)', 'Versión compacta del gomero clásico, hojas gruesas y brillantes. Muy resistente, ideal para principiantes. Tolera poca luz.', 'Todo el año', 4500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(162, 'Marginata tricolor', 'Dracena elegante con hojas largas de bordes rojos, amarillos y verdes. Crece en altura, perfecta para esquinas. Muy resistente.', 'Todo el año', 7000.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(163, 'Syngonium', 'Planta trepadora de hojas en forma de flecha, verde con tonos blancos. Crece rápido, ideal para macetas colgantes o tutores.', 'Primavera-Verano', 3800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:48'),
(164, 'Dracena rubra', 'Hojas rojas intensas que aportan color al interior. Muy resistente a la sequía, requiere riego espaciado. Purifica el aire.', 'Todo el año', 6200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(165, 'Chamaedorea', 'Palmera de interior elegante, crece lentamente. Tolera muy bien la sombra. Perfecta para oficinas y ambientes cerrados.', 'Todo el año', 5800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(166, 'Marginata', 'Dracena clásica de tronco fino y hojas largas verdes. Muy resistente, crece en altura. Ideal para decoración minimalista.', 'Todo el año', 6500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(167, 'Oreja de elefante (Colocasia)', 'Hojas gigantes en forma de corazón. Impactante visual, requiere humedad alta y riego abundante. Ideal para jardines o patios.', 'Primavera-Verano', 9500.00, 'Exterior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(168, 'Sansevieria', 'Lengua de suegra, una de las más resistentes. Tolera abandono, poca luz y sequía. Purifica el aire excepcionalmente bien.', 'Todo el año', 4200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(169, 'Pandurata (Ficus lyrata)', 'Higuera lira, hojas grandes en forma de violín. Planta de moda, elegante. Requiere luz brillante indirecta y riego moderado.', 'Todo el año', 12000.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(170, 'Alocasia dragon', 'Hojas oscuras con nervaduras marcadas, aspecto dramático. Requiere humedad alta y luz indirecta brillante.', 'Primavera-Verano', 11500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(171, 'Monstera', 'La planta más icónica, hojas perforadas grandes. Crece rápido, trepadora. Muy de moda, fácil de cuidar con luz indirecta.', 'Primavera-Verano', 8900.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(172, 'Estrella federal (Poinsettia)', 'La clásica de Navidad con brácteas rojas. Requiere días cortos para florecer. Decorativa durante el invierno.', 'Invierno', 4500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(173, 'Calathea', 'Hojas con diseños únicos que se mueven con la luz. Requiere humedad alta y luz indirecta. Perfecta para terrariums.', 'Todo el año', 5200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(174, 'Croton', 'Hojas multicolores vibrantes: amarillo, rojo, naranja, verde. Requiere luz brillante para mantener colores intensos.', 'Todo el año', 6800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(175, 'Hypoestes', 'Planta lunares, hojas salpicadas de rosa o blanco. Compacta, ideal para escritorios. Requiere luz brillante para colores vivos.', 'Primavera-Verano', 2800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(176, 'Asplenium', 'Helecho nido de ave, hojas brillantes onduladas. Requiere humedad alta y sombra. Perfecta para baños.', 'Todo el año', 4800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(177, 'Nidularium', 'Bromelia compacta con centro rojizo o rosado. Fácil cuidado, riego en la roseta central. Ideal interiores luminosos.', 'Todo el año', 5200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(178, 'Fitonia', 'Planta de nervios, hojas verdes con venas rosadas o blancas. Compacta, ideal para terrariums. Requiere humedad constante.', 'Primavera-Verano', 2500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(179, 'Orquídea Dendrobium', 'Orquídea elegante con varas florales largas. Flores duraderas en diversos colores. Requiere luz brillante filtrada.', 'Primavera', 8500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(180, 'Palmito', 'Palmera compacta de crecimiento lento. Tolera sombra y sequía. Perfecta para interiores y patios cubiertos.', 'Todo el año', 7500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(181, 'Aphelandra', 'Planta cebra, hojas rayadas y flores amarillas vistosas. Requiere humedad alta y luz brillante indirecta.', 'Verano', 5800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(182, 'Alocasia Wentii', 'Hojas grandes en forma de escudo, color verde oscuro con nervaduras marcadas. Requiere humedad y luz indirecta.', 'Primavera-Verano', 10500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(183, 'Dieffenbachia', 'Planta elegante con hojas variegadas verdes y blancas. Crece rápido, muy resistente. Tóxica si se ingiere.', 'Todo el año', 4500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(184, 'Calathea fasciata', 'Calathea de hojas rayadas en tonos verdes y morados. Movimiento nocturno de hojas. Requiere humedad alta.', 'Todo el año', 6200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(185, 'Nolina', 'Pata de elefante, base gruesa que almacena agua. Hojas largas y finas. Muy resistente a la sequía, ideal principiantes.', 'Todo el año', 8900.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(186, 'Lucky bamboo', 'Bambú de la suerte, crece en agua o tierra. Símbolo de buena fortuna. Muy fácil de cuidar, tolera poca luz.', 'Todo el año', 3200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(187, 'Strelitzia nicolai', 'Ave del paraíso gigante, hojas grandes tipo plátano. Crece alto, ideal para espacios amplios con luz brillante.', 'Primavera-Verano', 15000.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:48'),
(188, 'Palo de agua (Dracaena fragrans)', 'Tronco grueso con roseta de hojas verdes rayadas. Muy resistente, crece lentamente. Purifica el aire eficientemente.', 'Todo el año', 7800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(189, 'Aglaonema', 'Hojas variegadas en tonos verdes, plateados y rojos. Extremadamente resistente, tolera poca luz y abandono.', 'Todo el año', 5500.00, 'Florecientes', 'uploads/products/product_69289e3e8851f2.66620272.webp', 1, '2025-11-27 02:49:22', '2025-11-27 18:53:50'),
(190, 'Pothos', 'Planta trepadora versátil, hojas verdes con manchas amarillas. Crece en agua o tierra. Perfecta para principiantes.', 'Todo el año', 3500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(191, 'Cordatum (Philodendron cordatum)', 'Filodendro de hojas acorazonadas brillantes. Trepadora rápida, muy resistente. Ideal para macetas colgantes.', 'Todo el año', 4200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(192, 'Peperomia', 'Planta compacta con hojas carnosas. Múltiples variedades de colores y texturas. Requiere riego espaciado, ideal escritorios.', 'Todo el año', 3200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(193, 'Alocasia low rider', 'Variedad compacta de Alocasia, hojas verde oscuro brillantes. Tolera mejor la sequía que otras Alocasias.', 'Primavera-Verano', 9800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(194, 'Calathea macoyana', 'Calathea pavo real, hojas con diseño de plumas. Movimiento diurno/nocturno. Requiere humedad alta y luz filtrada.', 'Todo el año', 6500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(195, 'Alocasia cucullata', 'Hojas en forma de corazón, color verde brillante. Más tolerante que otras Alocasias, buena para principiantes del género.', 'Primavera-Verano', 8500.00, 'Tropicales', 'uploads/products/product_69289f098e7099.77647909.webp', 1, '2025-11-27 02:49:22', '2025-11-27 18:57:13'),
(196, 'Alocasia imperial red', 'Hojas rojas oscuras en el envés, aspecto dramático. Requiere luz brillante indirecta y humedad constante.', 'Primavera-Verano', 12500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(197, 'Sansevieria enana', 'Versión compacta de la lengua de suegra. Perfecta para espacios pequeños. Extremadamente resistente y purificadora.', 'Todo el año', 3500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:48'),
(198, 'Ficus Audrey', 'Higo sagrado, hojas aterciopeladas verde pálido. Alternativa más resistente al Ficus lyrata. Tolera mejor la sequía.', 'Todo el año', 11000.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(199, 'Raphis (Raphis excelsa)', 'Palmera bambú, múltiples tallos finos con hojas en abanico. Crece lentamente, muy tolerante a la sombra.', 'Todo el año', 13500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(200, 'Alocasia Frydek', 'Hojas aterciopeladas verde oscuro con nervaduras blancas marcadas. Aspecto de terciopelo. Requiere humedad alta.', 'Primavera-Verano', 14500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(201, 'Lavanda stoechas', 'Lavanda mariposa, flores con penachos en la punta. Aromática, ideal para jardines y balcones soleados.', 'Primavera', 4500.00, 'Exterior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(202, 'Cissus', 'Parra de interior, trepadora o colgante. Crece rápido, hojas brillantes. Muy resistente, tolera poca luz.', 'Primavera-Verano', 4800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(203, 'Orquídea Phalaenopsis', 'Orquídea mariposa, la más popular. Flores duraderas (meses) en diversos colores. Relativamente fácil de cuidar.', 'Todo el año', 7500.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47'),
(204, 'Zamioculca', 'Planta ZZ, hojas gruesas y brillantes. Extremadamente resistente, tolera abandono y poca luz. Ideal oficinas.', 'Todo el año', 6800.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:48'),
(205, 'Aralia', 'Arbusto elegante con hojas finamente divididas. Aporta textura aérea. Requiere luz brillante indirecta y humedad.', 'Todo el año', 7200.00, 'Interior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:46'),
(206, 'Rosa del desierto (Adenium)', 'Suculenta con flores espectaculares rosadas o rojas. Tronco grueso, ideal para bonsái. Requiere sol pleno y poco riego.', 'Primavera-Verano', 8500.00, 'Exterior', NULL, 1, '2025-11-27 02:49:22', '2025-11-27 13:53:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `client_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `deposit` decimal(10,2) DEFAULT 0.00,
  `receipt_path` varchar(255) DEFAULT NULL,
  `receipt_uploaded_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending_payment','pending_approval','confirmed','rejected','expired','completed','cancelled') DEFAULT 'pending_payment',
  `notes` text DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expiry_date` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `expiry_notification_sent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `client_name`, `email`, `phone`, `total`, `deposit`, `receipt_path`, `receipt_uploaded_at`, `status`, `notes`, `admin_notes`, `reviewed_by`, `reviewed_at`, `created_at`, `expiry_date`, `completed_at`, `cancelled_at`, `expiry_notification_sent`) VALUES
(1, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 23300.00, 6990.00, NULL, NULL, 'pending_payment', NULL, NULL, NULL, NULL, '2025-11-27 01:20:57', '2025-12-01 01:20:57', NULL, NULL, 0),
(2, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 25000.00, 7500.00, NULL, NULL, 'pending_payment', NULL, NULL, NULL, NULL, '2025-11-27 01:21:47', '2025-12-01 01:21:47', NULL, NULL, 0),
(3, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 22500.00, 6750.00, 'receipt_3_1764208826.jpg', '2025-11-27 02:00:26', 'completed', NULL, 'Retirada en vivero', 1, '2025-11-27 02:28:21', '2025-11-27 01:24:05', '2025-12-01 01:24:05', '2025-11-27 02:28:21', NULL, 0),
(4, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 33000.00, 9900.00, NULL, NULL, 'cancelled', NULL, 'No hay stock', 1, '2025-11-27 01:37:11', '2025-11-27 01:25:35', '2025-12-01 01:25:35', NULL, NULL, 0),
(5, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 30000.00, 9000.00, NULL, NULL, 'cancelled', NULL, 'Cancelada por administrador', 1, '2025-11-27 01:36:25', '2025-11-27 01:34:56', '2025-12-01 01:34:56', NULL, NULL, 0),
(6, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 34800.00, 10440.00, 'receipt_6_1764209211.jpg', '2025-11-27 02:06:51', 'cancelled', NULL, 'comprobante no valido', 1, '2025-11-27 02:07:40', '2025-11-27 02:05:30', '2025-12-01 02:05:30', NULL, NULL, 0),
(7, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 25500.00, 7650.00, NULL, NULL, 'cancelled', NULL, 'Cancelada por administrador', 1, '2025-11-27 19:01:47', '2025-11-27 03:36:51', '2025-12-01 03:36:51', NULL, NULL, 0),
(8, 2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', 24000.00, 7200.00, 'receipt_8_1764270071.jpg', '2025-11-27 19:01:11', 'confirmed', NULL, '', 1, '2025-11-27 19:01:34', '2025-11-27 19:00:44', '2025-12-01 19:00:44', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservation_items`
--

CREATE TABLE `reservation_items` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservation_items`
--

INSERT INTO `reservation_items` (`id`, `reservation_id`, `product_id`, `product_name`, `quantity`, `unit_price`) VALUES
(1, 1, NULL, 'Cactus', 1, 3000.00),
(2, 1, NULL, 'Ficus', 1, 3500.00),
(3, 1, NULL, 'Helecho', 1, 1800.00),
(4, 1, NULL, 'Monstera', 1, 15000.00),
(5, 2, NULL, 'Monstera', 1, 15000.00),
(6, 2, NULL, 'Orquídea', 1, 4500.00),
(7, 2, NULL, 'Palmera', 1, 5500.00),
(8, 3, NULL, 'Cactus', 1, 3000.00),
(9, 3, NULL, 'Monstera', 1, 15000.00),
(10, 3, NULL, 'Orquídea', 1, 4500.00),
(11, 4, NULL, 'Cactus', 1, 3000.00),
(12, 4, NULL, 'Monstera', 1, 15000.00),
(13, 4, NULL, 'Suculenta Mix', 1, 15000.00),
(14, 5, NULL, 'Monstera', 1, 15000.00),
(15, 5, NULL, 'Suculenta Mix', 1, 15000.00),
(16, 6, NULL, 'Suculenta Mix', 1, 15000.00),
(17, 6, NULL, 'Monstera', 1, 15000.00),
(18, 6, NULL, 'Helecho', 1, 1800.00),
(19, 6, NULL, 'Cactus', 1, 3000.00),
(20, 7, 189, 'Aglaonema', 1, 5500.00),
(21, 7, 195, 'Alocasia cucullata', 1, 8500.00),
(22, 7, 170, 'Alocasia dragon', 1, 11500.00),
(23, 8, 170, 'Alocasia dragon', 1, 11500.00),
(24, 8, 196, 'Alocasia imperial red', 1, 12500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('client','admin') DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Administrador', 'admin@vivero.com', '1170603043', '$2y$10$MCPYIGB4xFisQ/PQ492cju/m3ik4q7PT4jrPWz1b48ZFTGBwCo/ja', 'admin', '2025-10-28 19:13:36'),
(2, 'juan perez', 'brune.pelozo.12@gmail.com', '01170642897', '$2y$10$dfW8YTEGBLs4U2JxSowREeeWPT9u4iXe0ZDNT3YVyDxFQOvVkZs6a', 'client', '2025-10-28 19:30:56'),
(3, 'Sol Iannuzzi', 'solcitoiannuzzi@gmail.com', '01121825886', '$2y$10$D9P80vjds2kKPqZBaBo9uugx140K2poxPP2pK1Wb54RKNv75SxNqu', 'client', '2025-11-27 19:34:21');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_stock` (`stock_available`),
  ADD KEY `idx_category` (`category`);

--
-- Indices de la tabla `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviewed_by` (`reviewed_by`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_expires` (`expiry_date`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indices de la tabla `reservation_items`
--
ALTER TABLE `reservation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reservation` (`reservation_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

--
-- AUTO_INCREMENT de la tabla `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `reservation_items`
--
ALTER TABLE `reservation_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `reservation_items`
--
ALTER TABLE `reservation_items`
  ADD CONSTRAINT `reservation_items_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
