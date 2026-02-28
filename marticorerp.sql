-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-02-2026 a las 22:06:21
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
-- Base de datos: `marticorerp`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacenes`
--

CREATE TABLE `almacenes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `almacenes`
--

INSERT INTO `almacenes` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Recepcion', 'Zona de carga y descarga de camiones.'),
(5, 'Central', 'Zona de trabajo y producción.'),
(99, 'Estanteria', 'Zona de almacenaje por ubicaciones.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos`
--

CREATE TABLE `articulos` (
  `id` int(11) NOT NULL,
  `codigo_articulo` varchar(50) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `valor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `articulos`
--

INSERT INTO `articulos` (`id`, `codigo_articulo`, `descripcion`, `valor`) VALUES
(51, '5101000001', 'PLACA MARIPOSA', 1),
(52, '5606090840', 'TRAVESAÑO 840 CRUDO', 2),
(53, '56060908405', 'TRAVESAÑO 840 PLACA MARIPOSA', 3),
(54, '5000090190', 'BASTIDOR BASE 90X190 DOBLADO', 12),
(55, '6300090190', 'BASTIDOR BASE 90X190 SOLDADO', 15),
(56, '7000090190', 'BASTIDOR BASE 90X190 TAPIZADO', 50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock`
--

CREATE TABLE `stock` (
  `id` int(11) NOT NULL,
  `id_articulo` int(11) NOT NULL,
  `id_almacen` int(11) NOT NULL CHECK (`id_almacen` in (1,5,99)),
  `pasillo` int(11) DEFAULT NULL,
  `ubicacion` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `stock`
--

INSERT INTO `stock` (`id`, `id_articulo`, `id_almacen`, `pasillo`, `ubicacion`, `cantidad`) VALUES
(1, 54, 5, NULL, NULL, 20),
(7, 52, 5, NULL, NULL, 40),
(8, 51, 5, NULL, NULL, 9),
(11, 54, 1, NULL, NULL, 1),
(12, 54, 99, 1, 1, 10),
(13, 51, 1, NULL, NULL, 0),
(14, 55, 1, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `grupo_usuario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `login`, `password`, `grupo_usuario`) VALUES
(1, 'admin', '$2y$10$r03Vxyg3mKzZDXt5p/KOWuWxQAjg7PknPSXBex/ZRDF90b7k4YMO.', 'administrador'),
(2, 'daniel', '$2y$10$tLFZjenkge47T3jLGGnJNO1uYWzkBixA8ycNtolvdZ3kuo2SJKiGK', 'administrador'),
(8, 'pepe', '$2y$10$/jWhlkOPoqslKt7VyInimuXRBDye2p5UvrlU3qdQ2QitBHPfNVKnG', 'operario'),
(9, 'marta', '$2y$10$A9ol3saSa9MjhEqHwIracOXn7HThpN5ACVs/pOm2KL7iO./e0uQSW', 'almacen'),
(10, 'toni', '$2y$10$3S3dyGBGXa4NXsmbdahXheXCSmyk.5jLRS6y4MBJ1AocSwcwigwmK', 'almacen'),
(13, 'almacen', '$2y$10$AFjAjKI/0jX/gOE9H1Yl/.B0E.VQWUln5Mpc9t.wqJ16y9nSFE5fS', 'almacen'),
(31, 'jose', '$2y$10$Vnel8xTHzUF3af3Y0o0Gy.VjZEzckGNgu.t2dGSzH23./HRLaLzRm', 'operario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacenes`
--
ALTER TABLE `almacenes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `articulos`
--
ALTER TABLE `articulos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_articulo` (`codigo_articulo`);

--
-- Indices de la tabla `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_articulo` (`id_articulo`),
  ADD KEY `id_almacen` (`id_almacen`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articulos`
--
ALTER TABLE `articulos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT de la tabla `stock`
--
ALTER TABLE `stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_ibfk_1` FOREIGN KEY (`id_articulo`) REFERENCES `articulos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_ibfk_2` FOREIGN KEY (`id_almacen`) REFERENCES `almacenes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
