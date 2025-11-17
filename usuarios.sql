-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3308
-- Tiempo de generación: 17-11-2025 a las 03:45:04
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
-- Base de datos: `sesion_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido_pat` varchar(100) NOT NULL,
  `apellido_mat` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `apellido_pat`, `apellido_mat`, `correo`, `contraseña`, `fecha_registro`) VALUES
(1, 'Camila', 'Celi', 'Ochoa', 'camilitaa18celi@gmail.com', 'camilaceli', '2025-11-17 00:27:14'),
(2, 'Leslie', 'Manzaba', 'Freire', 'leslie18@gmail.com', '$2y$10$MWgBlSqnQJhlnpINXy7q0eNWuYItKqwGQmoagi5Sjgi8C0CDWvAyO', '2025-11-17 00:30:55'),
(6, 'Leonidas', 'Pulla', 'Montoya', 'azraelmp@gmail.com', '$2y$10$2EcGBZOGKJK2ZgHqKEzIfOI5GQGCyx09ywWMzX1tXmQl4IWcIXmNe', '2025-11-17 00:34:10'),
(7, 'Marcos', 'Patiño', 'Gamboa', 'marcos_patino1@hotmail.com', '$2y$10$slI1QvJIcsK0Acl9EMUpYuGpXzBQNZ6Uursc817GybktmNEIJrvz6', '2025-11-17 00:34:58'),
(8, 'Paula', 'Montaño', 'Jimenez', 'paumontano@gmail.com', '$2y$10$z/hRicEqWP0cNMj88L3Eee38DsbUY37knxb7b7tHrQdbFVvRA1jdy', '2025-11-17 00:35:35'),
(9, 'Magaly', 'Rosillo', 'Riofrio', 'magaly1802@hotmail.com', '$2y$10$4wPqyYUr5d0TnDh23nxtSOkFJB4P9kkDYUKAPWFzIZPNL6AyTTED6', '2025-11-17 01:17:25'),
(10, 'Alex', 'Alava', 'Cisneros', 'alexcisneros@hotmail.com', '$2y$10$UvjDtUphNJkSQ55cfpP1..UuWw70EZWTw8X1jaI6EvYi7UEa5eRCS', '2025-11-17 01:28:23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
