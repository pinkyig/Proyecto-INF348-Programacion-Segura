-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 07-06-2023 a las 17:49:40
-- Versión del servidor: 10.4.21-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pruebas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones_hoteles`
--

CREATE TABLE `calificaciones_hoteles` (
  `id_calificacion` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `id_hotel` int(11) NOT NULL,
  `limpieza` int(11) NOT NULL,
  `servicio` int(11) NOT NULL,
  `decoracion` int(11) NOT NULL,
  `calidad_camas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `calificaciones_hoteles`
--

INSERT INTO `calificaciones_hoteles` (`id_calificacion`, `username`, `id_hotel`, `limpieza`, `servicio`, `decoracion`, `calidad_camas`) VALUES
(1, 'pinkyig', 1, 4, 4, 4, 4),
(2, 'pinkyig', 3, 3, 3, 3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones_paquetes`
--

CREATE TABLE `calificaciones_paquetes` (
  `id_calificacion` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `id_paquete` int(11) NOT NULL,
  `calidad_hoteles` int(11) NOT NULL,
  `transporte` int(11) NOT NULL,
  `servicio` int(11) NOT NULL,
  `relacion_precio_calidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `calificaciones_paquetes`
--

INSERT INTO `calificaciones_paquetes` (`id_calificacion`, `username`, `id_paquete`, `calidad_hoteles`, `transporte`, `servicio`, `relacion_precio_calidad`) VALUES
(3, 'pinkyig', 1, 1, 2, 3, 5),
(4, 'pinkyig', 3, 4, 4, 4, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_hotel`
--

CREATE TABLE `compras_hotel` (
  `id_comprah` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `id_hotel` int(11) NOT NULL,
  `fecha_comprah` date NOT NULL,
  `cant_noches` int(11) NOT NULL,
  `precio_totalh` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `compras_hotel`
--

INSERT INTO `compras_hotel` (`id_comprah`, `username`, `id_hotel`, `fecha_comprah`, `cant_noches`, `precio_totalh`) VALUES
(8, 'pinkyig', 1, '2023-06-07', 2, 140000),
(9, 'pinkyig', 3, '2023-06-07', 2, 80000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_paq`
--

CREATE TABLE `compras_paq` (
  `id_compra` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `id_paquete` int(11) NOT NULL,
  `fecha_compra` date NOT NULL,
  `cant_paquetes` int(11) NOT NULL,
  `precio_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `compras_paq`
--

INSERT INTO `compras_paq` (`id_compra`, `username`, `id_paquete`, `fecha_compra`, `cant_paquetes`, `precio_total`) VALUES
(12, 'Manrey', 1, '2023-06-06', 2, 380000),
(13, 'pinkyig', 1, '2023-06-07', 1, 190000),
(14, 'pinkyig', 3, '2023-06-07', 2, 1300000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hotel`
--

CREATE TABLE `hotel` (
  `Id_hotel` int(255) NOT NULL,
  `Hotel_name` varchar(255) NOT NULL,
  `Hotel_stars` int(255) NOT NULL,
  `Hotel_price` int(255) NOT NULL,
  `Hotel_city` varchar(255) NOT NULL,
  `Rooms_total` int(255) NOT NULL,
  `Rooms_dispo` int(255) NOT NULL,
  `Estacionamiento` bit(1) NOT NULL,
  `Piscina` bit(1) NOT NULL,
  `Lavanderia` bit(1) NOT NULL,
  `Pet_friendly` bit(1) NOT NULL,
  `Desayuno` bit(1) NOT NULL,
  `url_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `hotel`
--

INSERT INTO `hotel` (`Id_hotel`, `Hotel_name`, `Hotel_stars`, `Hotel_price`, `Hotel_city`, `Rooms_total`, `Rooms_dispo`, `Estacionamiento`, `Piscina`, `Lavanderia`, `Pet_friendly`, `Desayuno`, `url_name`) VALUES
(1, 'Estelar', 4, 70000, 'Cartagena de Indias', 1000, 99, b'0', b'1', b'0', b'1', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/16/6e/7f/9e/estelar-cartagena-de.jpg?w=700&h=-1&s=1'),
(2, 'Lindner', 3, 50000, 'Berlin', 400, 150, b'1', b'0', b'0', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/88569992.jpg?k=db6ed7aa08d16913437d74a7e86227ebbdbf2e4bf239a79e1c1b2829593e9a96&o=&hp=1'),
(3, 'Los Navegantes', 4, 40000, 'Punta Arenas', 500, 298, b'1', b'0', b'1', b'1', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0e/de/db/ce/hotel-los-navegantes.jpg?w=700&h=-1&s=1'),
(4, 'Alma del Lago', 5, 36000, 'Bariloche', 600, 200, b'0', b'1', b'0', b'0', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/05/d1/7a/14/alma-del-lago-suites.jpg?w=700&h=-1&s=1'),
(5, 'Mercure Hotel', 5, 60000, 'Munich', 900, 420, b'1', b'1', b'1', b'1', b'1', 'https://www.ahstatic.com/photos/a0q8_ho_00_p_1024x768.jpg'),
(6, 'Steigenberger', 3, 45000, 'Bremen', 500, 136, b'1', b'0', b'0', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/394610238.jpg?k=00597e4cad9ca92fc0d00379d75e8908f3a3a7b462e258d0fa7defb2d31e28bf&o=&hp=1'),
(7, 'Opera Hotel', 3, 58000, 'Paris', 470, 210, b'0', b'0', b'0', b'0', b'1', 'https://media-cdn.tripadvisor.com/media/photo-s/12/8b/6a/fa/hotel-paris-opera-by.jpg'),
(8, 'Tor Vergata', 4, 49000, 'Roma', 300, 76, b'0', b'0', b'0', b'0', b'1', 'https://www.primspa.com/wp-content/uploads/2021/05/hotel-roma-torvergata-35.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paquetes`
--

CREATE TABLE `paquetes` (
  `Id_paquete` int(11) NOT NULL,
  `Paquete_name` varchar(255) NOT NULL,
  `Aerolinea_ida` varchar(255) NOT NULL,
  `Id_hotel1` int(11) NOT NULL,
  `Id_hotel2` int(11) DEFAULT NULL,
  `Id_hotel3` int(11) DEFAULT NULL,
  `Aerolinea_vuelta` varchar(255) NOT NULL,
  `Fecha_salida` date NOT NULL,
  `Fecha_llegada` date NOT NULL,
  `Noches_totales` int(11) NOT NULL,
  `Paquetes_dispo` int(11) NOT NULL,
  `Paquetes_totales` int(11) NOT NULL,
  `Personas_max` int(11) NOT NULL,
  `Ciudad1` varchar(255) DEFAULT NULL,
  `Ciudad2` varchar(255) DEFAULT NULL,
  `Ciudad3` varchar(255) DEFAULT NULL,
  `Paquete_precio` int(255) NOT NULL,
  `url_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `paquetes`
--

INSERT INTO `paquetes` (`Id_paquete`, `Paquete_name`, `Aerolinea_ida`, `Id_hotel1`, `Id_hotel2`, `Id_hotel3`, `Aerolinea_vuelta`, `Fecha_salida`, `Fecha_llegada`, `Noches_totales`, `Paquetes_dispo`, `Paquetes_totales`, `Personas_max`, `Ciudad1`, `Ciudad2`, `Ciudad3`, `Paquete_precio`, `url_name`) VALUES
(1, 'PATAGONIA', 'LATAM', 4, 3, NULL, 'LATAM', '2023-10-02', '2023-10-07', 4, 6, 20, 3, 'Bariloche', 'Punta Arenas', NULL, 190000, 'https://cdn1.matadornetwork.com/blogs/2/2017/12/Torres-del-Paine-Patagonia-.jpeg'),
(2, 'VACACIONES EN CARTAGENA', 'Sky', 1, NULL, NULL, 'LATAM', '2023-11-17', '2023-11-22', 5, 98, 500, 2, 'Cartagena de Indias', NULL, NULL, 300000, 'https://f.hubspotusercontent00.net/hubfs/5696451/Torre%20del%20Reloj%20en%20Cartagena%20de%20Indias,%20Colombia.jpg'),
(3, 'TOUR EUROPEO', 'JetSmart', 7, 8, NULL, 'Sky', '2023-07-01', '2023-07-08', 7, 995, 1100, 4, 'Paris', 'Roma', NULL, 650000, 'https://previews.123rf.com/images/frenta/frenta2011/frenta201100124/159432596-fondo-de-viaje-vintage-con-fotos-retro-de-puntos-de-referencia-europeos-torre-eiffel-en-par%C3%ADs.jpg'),
(4, 'GERMAN TOUR', 'LATAM', 6, 5, 2, 'LATAM', '2023-05-26', '2023-06-04', 8, 500, 700, 3, 'Bremen', 'Munich', 'Berlin', 800000, 'https://dam.ngenespanol.com/wp-content/uploads/2021/09/GettyImages-870538650.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resenas`
--

CREATE TABLE `resenas` (
  `id_resena` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `id_hotel` int(11) DEFAULT NULL,
  `id_paquete` int(11) DEFAULT NULL,
  `resena` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `resenas`
--

INSERT INTO `resenas` (`id_resena`, `username`, `id_hotel`, `id_paquete`, `resena`) VALUES
(8, 'electromonkey', NULL, 1, 'olaola123'),
(11, 'pinkyig', 1, NULL, '1234556'),
(13, 'pinkyig', NULL, 1, 'owowowow'),
(14, 'pinkyig', 3, NULL, 'taba ediondo'),
(15, 'pinkyig', NULL, 3, 'viva europa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `user` varchar(255) NOT NULL,
  `name` varchar(50) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `pass` varchar(35) NOT NULL,
  `descuento` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`user`, `name`, `correo`, `fecha_nacimiento`, `pass`, `descuento`) VALUES
('1', '1', '1', NULL, '1', NULL),
('electromonkey', 'jesusito araya', 'jesuselcrack@gmail.com', '2002-08-12', '123', b'0'),
('loboinfestado', 'Thomas ', 'thomaseltryhard@gmail.com', NULL, '123', b'0'),
('manolo el crack', 'Manuel Silva', 'manuely@gmail.com', NULL, '123', NULL),
('Manrey', 'Allansito ', 'allanelmaspro@gmail.com', NULL, '123', b'0'),
('pinkyig', 'Alejandro Rojo', 'Alejandro@gmail.com', '2003-02-10', '123', b'0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `wishlist`
--

CREATE TABLE `wishlist` (
  `id_wishlist` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `id_hotel` int(11) DEFAULT NULL,
  `id_paquete` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `wishlist`
--

INSERT INTO `wishlist` (`id_wishlist`, `username`, `id_hotel`, `id_paquete`) VALUES
(13, 'electromonkey', NULL, 4),
(14, 'electromonkey', 3, NULL),
(15, 'pinkyig', NULL, 1),
(16, 'pinkyig', 3, NULL),
(17, 'pinkyig', 5, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `calificaciones_hoteles`
--
ALTER TABLE `calificaciones_hoteles`
  ADD PRIMARY KEY (`id_calificacion`),
  ADD KEY `username` (`username`),
  ADD KEY `id_hotel` (`id_hotel`);

--
-- Indices de la tabla `calificaciones_paquetes`
--
ALTER TABLE `calificaciones_paquetes`
  ADD PRIMARY KEY (`id_calificacion`),
  ADD KEY `username` (`username`),
  ADD KEY `id_paquete` (`id_paquete`);

--
-- Indices de la tabla `compras_hotel`
--
ALTER TABLE `compras_hotel`
  ADD PRIMARY KEY (`id_comprah`),
  ADD KEY `username` (`username`),
  ADD KEY `id_hotel` (`id_hotel`);

--
-- Indices de la tabla `compras_paq`
--
ALTER TABLE `compras_paq`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `username` (`username`),
  ADD KEY `id_paquete` (`id_paquete`);

--
-- Indices de la tabla `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`Id_hotel`),
  ADD KEY `Id_hotel` (`Id_hotel`),
  ADD KEY `Id_hotel_2` (`Id_hotel`);

--
-- Indices de la tabla `paquetes`
--
ALTER TABLE `paquetes`
  ADD PRIMARY KEY (`Id_paquete`);

--
-- Indices de la tabla `resenas`
--
ALTER TABLE `resenas`
  ADD PRIMARY KEY (`id_resena`),
  ADD KEY `username` (`username`),
  ADD KEY `id_hotel` (`id_hotel`),
  ADD KEY `id_paquete` (`id_paquete`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`user`);

--
-- Indices de la tabla `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id_wishlist`),
  ADD KEY `username` (`username`),
  ADD KEY `id_hotel` (`id_hotel`),
  ADD KEY `id_paquete` (`id_paquete`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `calificaciones_hoteles`
--
ALTER TABLE `calificaciones_hoteles`
  MODIFY `id_calificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `calificaciones_paquetes`
--
ALTER TABLE `calificaciones_paquetes`
  MODIFY `id_calificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `compras_hotel`
--
ALTER TABLE `compras_hotel`
  MODIFY `id_comprah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `compras_paq`
--
ALTER TABLE `compras_paq`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `resenas`
--
ALTER TABLE `resenas`
  MODIFY `id_resena` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id_wishlist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `calificaciones_hoteles`
--
ALTER TABLE `calificaciones_hoteles`
  ADD CONSTRAINT `calificaciones_hoteles_ibfk_1` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`),
  ADD CONSTRAINT `calificaciones_hoteles_ibfk_2` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`Id_hotel`);

--
-- Filtros para la tabla `calificaciones_paquetes`
--
ALTER TABLE `calificaciones_paquetes`
  ADD CONSTRAINT `calificaciones_paquetes_ibfk_1` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`),
  ADD CONSTRAINT `calificaciones_paquetes_ibfk_2` FOREIGN KEY (`id_paquete`) REFERENCES `paquetes` (`Id_paquete`);

--
-- Filtros para la tabla `compras_hotel`
--
ALTER TABLE `compras_hotel`
  ADD CONSTRAINT `compras_hotel_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`Id_hotel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `compras_hotel_ibfk_2` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `compras_paq`
--
ALTER TABLE `compras_paq`
  ADD CONSTRAINT `compras_paq_ibfk_1` FOREIGN KEY (`id_paquete`) REFERENCES `paquetes` (`Id_paquete`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `compras_paq_ibfk_2` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `resenas`
--
ALTER TABLE `resenas`
  ADD CONSTRAINT `resenas_ibfk_1` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `resenas_ibfk_2` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`Id_hotel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `resenas_ibfk_3` FOREIGN KEY (`id_paquete`) REFERENCES `paquetes` (`Id_paquete`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`Id_hotel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_3` FOREIGN KEY (`id_paquete`) REFERENCES `paquetes` (`Id_paquete`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
