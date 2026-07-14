-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-07-2026 a las 16:41:33
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `facturacion`
--
CREATE DATABASE IF NOT EXISTS `facturacion` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `facturacion`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle`
--

CREATE TABLE IF NOT EXISTS `detalle` (
  `id_det` int(3) NOT NULL AUTO_INCREMENT,
  `id_fac` int(3) NOT NULL,
  `cantidad_det` int(6) NOT NULL,
  `precio_det` decimal(10,2) NOT NULL,
  `nombre_det` varchar(50) NOT NULL,
  PRIMARY KEY (`id_det`),
  KEY `id_fac` (`id_fac`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle`
--

INSERT INTO `detalle` (`id_det`, `id_fac`, `cantidad_det`, `precio_det`, `nombre_det`) VALUES
(1, 2, 1, 600, 'Cama 150 cms'),
(2, 2, 2, 150, 'Mesilla 50 cms'),
(3, 6, 1, 200, 'Estantería'),
(4, 6, 2, 200, 'Estantería 150'),
(5, 7, 2, 20, 'cama 100'),
(6, 7, 2, 20, 'cama 100'),
(7, 7, 2, 20, 'cama 100'),
(8, 8, 2, 300, 'Somier'),
(9, 8, 2, 600, 'Colchón 150 cms'),
(10, 9, 1, 300, 'Mesa ordenador'),
(11, 9, 1, 150, 'Silla ordenador'),
(12, 10, 3, 150, 'Cama'),
(13, 1, 50, 200, 'Mesa'),
(14, 28, 1, 300, 'Cama'),
(17, 33, 2, 50, 'cama'),
(18, 37, 2, 50, 'cama'),
(19, 47, 5, 30, 'ajksdñfklja'),
(20, 47, 3, 50, 'añdlkjfas'),
(21, 52, 3, 50, 'Ocho'),
(22, 52, 3, 150, 'Nueve'),
(23, 52, 3, 25, '10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE IF NOT EXISTS `facturas` (
  `id_fac` int(3) NOT NULL AUTO_INCREMENT,
  `fecha_fac` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_fac`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `facturas`
--

INSERT INTO `facturas` (`id_fac`, `fecha_fac`) VALUES
(1, '2025-08-26'),
(2, '2025-08-26'),
(3, '2025-08-26'),
(4, '2025-08-26'),
(5, '2025-08-26'),
(6, '2025-08-26'),
(7, '2025-08-26'),
(8, '2025-08-26'),
(9, '2025-08-26'),
(10, '2025-08-26'),
(11, '2025-08-26'),
(12, '2025-08-26'),
(13, '2025-08-26'),
(14, '2025-08-26'),
(15, '2025-08-26'),
(16, '2025-08-26'),
(17, '2025-08-26'),
(18, '2025-08-26'),
(19, '2025-08-26'),
(20, '2025-08-26'),
(21, '2025-08-26'),
(22, '2025-08-26'),
(23, '2025-08-26'),
(24, '2025-08-26'),
(25, '2025-08-26'),
(26, '2025-08-26'),
(27, '2025-08-26'),
(28, '2025-08-26'),
(29, '2025-08-26'),
(30, '2025-08-26'),
(31, '2025-08-26'),
(32, '2025-08-26'),
(33, '2025-08-26'),
(34, '2025-08-26'),
(35, '2025-08-26'),
(36, '2025-08-26'),
(37, '2025-08-26'),
(38, '2025-08-26'),
(39, '2025-08-26'),
(40, '2025-08-26'),
(41, '2025-08-26'),
(42, '2025-08-26'),
(43, '2025-08-26'),
(44, '2025-08-26'),
(45, '2025-08-26'),
(46, '2025-08-26'),
(47, '2025-08-26'),
(48, '2025-08-26'),
(49, '2025-08-26'),
(50, '2025-08-26'),
(51, '2025-08-26'),
(52, '2025-08-26'),
(53, '2025-08-26'),
(54, '2025-08-26'),
(55, '2025-08-26'),
(56, '2025-08-26'),
(57, '2025-08-27'),
(58, '2026-07-14'),
(59, '2026-07-14');

ALTER TABLE `detalle`
  ADD CONSTRAINT `detalle_ibfk_1`
  FOREIGN KEY (`id_fac`) REFERENCES `facturas` (`id_fac`)
  ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
