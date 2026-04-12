-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-06-2023 a las 02:46:40
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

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

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `calcular_clasificacion_promedio` (IN `hotel_id` INT, OUT `promedio` DECIMAL(5,1))   BEGIN
  SELECT ((limpieza + servicio + decoracion + calidad_camas) / 4)
  INTO promedio
  FROM calificaciones_hoteles
  WHERE id_hotel = hotel_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `calcular_clasificacion_promedio_paquetes` (IN `paquete_id` INT, OUT `promedio` DECIMAL(5,1))   BEGIN
  SELECT ((calidad_hoteles + transporte + servicio + relacion_precio_calidad) / 4)
  INTO promedio
  FROM calificaciones_paquetes
  WHERE id_paquete = paquete_id;
END$$

DELIMITER ;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones_hoteles`
--

INSERT INTO `calificaciones_hoteles` (`id_calificacion`, `username`, `id_hotel`, `limpieza`, `servicio`, `decoracion`, `calidad_camas`) VALUES
(2, 'electromonkey', 3, 5, 5, 5, 5),
(3, 'pinkyig', 1, 4, 4, 2, 3),
(4, 'pinkyig', 2, 4, 4, 4, 5),
(5, 'pinkyig', 4, 5, 5, 4, 4),
(6, 'pinkyig', 5, 2, 4, 3, 4),
(7, 'pinkyig', 6, 4, 5, 4, 5),
(8, 'pinkyig', 7, 4, 5, 5, 5),
(9, 'pinkyig', 11, 5, 5, 5, 5),
(10, 'pinkyig', 13, 4, 5, 4, 5),
(11, 'pinkyig', 17, 4, 5, 5, 5),
(12, 'pinkyig', 16, 1, 1, 1, 1);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones_paquetes`
--

INSERT INTO `calificaciones_paquetes` (`id_calificacion`, `username`, `id_paquete`, `calidad_hoteles`, `transporte`, `servicio`, `relacion_precio_calidad`) VALUES
(1, 'pinkyig', 1, 1, 2, 3, 4),
(3, 'electromonkey', 4, 3, 5, 5, 2),
(4, 'electromonkey', 5, 3, 4, 5, 5),
(5, 'pinkyig', 2, 5, 3, 3, 4),
(6, 'pinkyig', 7, 4, 5, 5, 4),
(7, 'pinkyig', 6, 5, 5, 5, 5),
(8, 'pinkyig', 9, 4, 3, 4, 4),
(9, 'pinkyig', 10, 4, 5, 3, 5),
(10, 'pinkyig', 3, 5, 3, 5, 5),
(11, 'pinkyig', 8, 3, 3, 3, 3),
(12, 'manolo el crack', 2, 4, 5, 4, 1),
(13, 'manolo el crack', 6, 5, 5, 5, 5);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras_hotel`
--

INSERT INTO `compras_hotel` (`id_comprah`, `username`, `id_hotel`, `fecha_comprah`, `cant_noches`, `precio_totalh`) VALUES
(10, 'electromonkey', 3, '2023-06-05', 2, 80000),
(11, 'electromonkey', 5, '2023-06-05', 1, 60000),
(12, 'electromonkey', 2, '2023-06-07', 1, 50000),
(13, 'electromonkey', 18, '2023-06-07', 2, 160000),
(14, 'electromonkey', 18, '2023-06-07', 1, 80000),
(15, 'pinkyig', 1, '2023-06-07', 2, 140000),
(16, 'pinkyig', 2, '2023-06-07', 2, 100000),
(17, 'pinkyig', 4, '2023-06-07', 2, 72000),
(18, 'pinkyig', 5, '2023-06-07', 2, 120000),
(19, 'pinkyig', 6, '2023-06-07', 2, 90000),
(20, 'pinkyig', 7, '2023-06-07', 2, 116000),
(21, 'pinkyig', 11, '2023-06-07', 2, 160000),
(22, 'pinkyig', 13, '2023-06-07', 2, 120000),
(23, 'pinkyig', 17, '2023-06-07', 2, 70000),
(24, 'pinkyig', 16, '2023-06-07', 2, 80000);

--
-- Disparadores `compras_hotel`
--
DELIMITER $$
CREATE TRIGGER `reduce_rooms_dispo` AFTER INSERT ON `compras_hotel` FOR EACH ROW BEGIN
  UPDATE hotel
  SET Rooms_dispo = Rooms_dispo - 1
  WHERE Id_hotel = NEW.id_hotel;
END
$$
DELIMITER ;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras_paq`
--

INSERT INTO `compras_paq` (`id_compra`, `username`, `id_paquete`, `fecha_compra`, `cant_paquetes`, `precio_total`) VALUES
(10, 'electromonkey', 4, '2023-06-06', 1, 800000),
(12, 'electromonkey', 2, '2023-06-07', 1, 300000),
(17, 'pinkyig', 2, '2023-06-07', 2, 600000),
(18, 'pinkyig', 7, '2023-06-07', 2, 1720000),
(20, 'pinkyig', 9, '2023-06-07', 2, 1596000),
(21, 'pinkyig', 10, '2023-06-07', 2, 1870600),
(22, 'pinkyig', 3, '2023-06-07', 2, 1300000),
(23, 'pinkyig', 8, '2023-06-07', 2, 1536000),
(24, 'manolo el crack', 2, '2023-06-07', 1, 300000),
(26, 'manolo el crack', 8, '2023-06-07', 1, 768000);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `hotel`
--

INSERT INTO `hotel` (`Id_hotel`, `Hotel_name`, `Hotel_stars`, `Hotel_price`, `Hotel_city`, `Rooms_total`, `Rooms_dispo`, `Estacionamiento`, `Piscina`, `Lavanderia`, `Pet_friendly`, `Desayuno`, `url_name`) VALUES
(1, 'Estelar', 4, 70000, 'Cartagena de Indias', 1000, 99, b'0', b'1', b'0', b'1', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/16/6e/7f/9e/estelar-cartagena-de.jpg?w=700&h=-1&s=1'),
(2, 'Lindner', 3, 50000, 'Berlin', 400, 147, b'1', b'0', b'0', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/88569992.jpg?k=db6ed7aa08d16913437d74a7e86227ebbdbf2e4bf239a79e1c1b2829593e9a96&o=&hp=1'),
(3, 'Los Navegantes', 4, 40000, 'Punta Arenas', 500, 298, b'1', b'0', b'1', b'1', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0e/de/db/ce/hotel-los-navegantes.jpg?w=700&h=-1&s=1'),
(4, 'Alma del Lago', 5, 36000, 'Bariloche', 600, 199, b'0', b'1', b'0', b'0', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/05/d1/7a/14/alma-del-lago-suites.jpg?w=700&h=-1&s=1'),
(5, 'Mercure Hotel', 5, 60000, 'Munich', 900, 416, b'1', b'1', b'1', b'1', b'1', 'https://www.ahstatic.com/photos/a0q8_ho_00_p_1024x768.jpg'),
(6, 'Steigenberger', 3, 45000, 'Bremen', 500, 135, b'1', b'0', b'0', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/394610238.jpg?k=00597e4cad9ca92fc0d00379d75e8908f3a3a7b462e258d0fa7defb2d31e28bf&o=&hp=1'),
(7, 'Opera Hotel', 3, 58000, 'Paris', 470, 209, b'0', b'0', b'0', b'0', b'1', 'https://media-cdn.tripadvisor.com/media/photo-s/12/8b/6a/fa/hotel-paris-opera-by.jpg'),
(8, 'Tor Vergata', 4, 49000, 'Roma', 300, 76, b'0', b'0', b'0', b'0', b'1', 'https://www.primspa.com/wp-content/uploads/2021/05/hotel-roma-torvergata-35.jpg'),
(9, 'Hotel Arts Barcelona', 5, 75000, 'Barcelona', 200, 150, b'1', b'1', b'1', b'0', b'1', 'https://www.oyster.com/wp-content/uploads/sites/35/2019/05/pool-v12475405-1440.jpg'),
(10, 'The Plaza Hotel', 5, 50000, 'New York City', 500, 300, b'1', b'1', b'1', b'0', b'1', 'https://i.ytimg.com/vi/BuiOfwFrUJQ/maxresdefault.jpg'),
(11, 'Burj Al Arab Jumeirah', 5, 80000, 'Dubai', 300, 199, b'1', b'1', b'1', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/457389536.jpg?k=1b5b93930a67d2372178da9df3c090ec47fb1f5622f5664dde18c4362f31b355&o=&hp=1'),
(12, 'Ritz-Carlton Kyoto', 5, 55000, 'Kyoto', 150, 100, b'1', b'0', b'1', b'1', b'1', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/29/52/c5/47/hotel-exterior.jpg?w=700&h=-1&s=1'),
(13, 'Four Seasons Resort Bora Bora', 5, 60000, 'Bora Bora', 200, 149, b'1', b'1', b'1', b'1', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/37242591.jpg?k=deb4d765a564823150f4758a47637a266cc0e43c35acd408a83527c05781e495&o=&hp=1'),
(14, 'Hotel Majestic Barrière', 5, 45000, 'Cannes', 250, 200, b'1', b'1', b'1', b'0', b'1', 'https://static-new.lhw.com/HotelImages/Final/LW0614/lw0614_153518277_370x197.jpg'),
(15, 'Hotel Adlon Kempinski', 5, 55000, 'Berlin', 300, 250, b'1', b'1', b'1', b'1', b'1', 'https://media-cdn.tripadvisor.com/media/photo-s/28/41/3b/df/exterior.jpg'),
(16, 'Mandarin Oriental Bangkok', 5, 40000, 'Bangkok', 350, 299, b'1', b'1', b'1', b'0', b'1', 'https://cdn.kiwicollection.com/media/property/PR002774/xl/002774-01-hotel-exterior-from-water-night.jpg?cb=1304633721'),
(17, 'Hotel de Glace', 4, 35000, 'Quebec City', 100, 49, b'1', b'0', b'0', b'0', b'0', 'https://gcv-static.azureedge.net/media/1936/dsc_5411.jpg?mode=crop&width=1600&height=800'),
(18, 'Marina Bay Sands', 5, 80000, 'Singapore', 1000, 796, b'1', b'1', b'1', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/297611078.jpg?k=e26cc333800386469e170cfec12cc5cc261812df76497422688608b41d30f7f3&o=&hp=1'),
(19, 'Hilton Tokyo', 4, 80000, 'Tokyo', 1500, 1200, b'1', b'0', b'1', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/38770609.jpg?k=e648da8ea4d7acc987376a330b65676db8f78760745f142d74acb01b1de91a7e&o=&hp=1'),
(20, 'Mitsui Garden', 5, 90000, 'Osaka', 700, 200, b'1', b'0', b'1', b'0', b'1', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/286695213.jpg?k=a6fa55053792d2754c2d45d27b7dafb8d4ce9ddcab86fa6752e871caf908ae43&o=&hp=1');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `paquetes`
--

INSERT INTO `paquetes` (`Id_paquete`, `Paquete_name`, `Aerolinea_ida`, `Id_hotel1`, `Id_hotel2`, `Id_hotel3`, `Aerolinea_vuelta`, `Fecha_salida`, `Fecha_llegada`, `Noches_totales`, `Paquetes_dispo`, `Paquetes_totales`, `Personas_max`, `Ciudad1`, `Ciudad2`, `Ciudad3`, `Paquete_precio`, `url_name`) VALUES
(1, 'PATAGONIA', 'LATAM', 4, 3, NULL, 'LATAM', '2023-10-02', '2023-10-07', 4, 8, 20, 3, 'Bariloche', 'Punta Arenas', NULL, 190000, 'https://cdn1.matadornetwork.com/blogs/2/2017/12/Torres-del-Paine-Patagonia-.jpeg'),
(2, 'VACACIONES EN CARTAGENA', 'Sky', 1, NULL, NULL, 'LATAM', '2023-11-17', '2023-11-22', 5, 94, 500, 2, 'Cartagena de Indias', NULL, NULL, 300000, 'https://f.hubspotusercontent00.net/hubfs/5696451/Torre%20del%20Reloj%20en%20Cartagena%20de%20Indias,%20Colombia.jpg'),
(3, 'TOUR EUROPEO', 'JetSmart', 7, 8, NULL, 'Sky', '2023-07-01', '2023-07-08', 7, 997, 1100, 4, 'Paris', 'Roma', NULL, 650000, 'https://previews.123rf.com/images/frenta/frenta2011/frenta201100124/159432596-fondo-de-viaje-vintage-con-fotos-retro-de-puntos-de-referencia-europeos-torre-eiffel-en-par%C3%ADs.jpg'),
(4, 'GERMAN TOUR', 'LATAM', 6, 5, 2, 'LATAM', '2023-05-26', '2023-06-04', 8, 497, 700, 3, 'Bremen', 'Munich', 'Berlin', 800000, 'https://dam.ngenespanol.com/wp-content/uploads/2021/09/GettyImages-870538650.jpg'),
(5, 'MEDIO ORIENTE', 'LATAM', 16, 11, NULL, 'EMIRATES', '2023-06-08', '2023-07-03', 25, 795, 1000, 2, 'Bangkok', 'Dubai', NULL, 1000000, 'https://cdn.britannica.com/15/189715-050-4310222B/Dubai-United-Arab-Emirates-Burj-Khalifa-top.jpg'),
(6, 'JAPAN DREAM', 'SKY', 19, 12, 20, 'LATAM', '2023-09-10', '2023-09-24', 14, 1746, 4000, 2, 'Tokyo', 'Kyoto', 'Osaka', 1500000, 'https://travelviajes.net/image/el-invierno-en-japon-759.jpg'),
(7, 'Aventura Gelida', 'LATAM', 5, 17, NULL, 'American Airlines', '2023-06-07', '2023-06-14', 7, 196, 250, 3, 'New York', 'Quebec', NULL, 860000, 'https://i0.wp.com/www.chiquithetraveller.com/wp-content/uploads/2018/08/hotel-de-glace-quebec-canada-hall.jpg'),
(8, 'French Tour', 'JetSmart', 7, 14, NULL, 'LATAM', '2023-12-11', '2023-12-19', 8, 397, 650, 5, 'Paris', 'Cannes', NULL, 768000, 'https://cdn.tourradar.com/s3/tour/645x430/93321_96b5a5fd.jpg'),
(9, 'European Tour', 'LATAM', 9, 7, 15, 'Lufthansa', '2023-09-22', '2023-10-03', 12, 298, 450, 2, 'Barcelona', 'Paris', 'Berlin', 798000, 'https://fotos.hoteles.net/articulos/guia-barcelona-ciudad-2400-1.jpg'),
(10, 'Caribean Tour', 'SKY', 1, 13, NULL, 'LATAM', '2024-01-06', '2024-01-15', 9, 485, 932, 2, 'Cartagena De Indias', 'Bora Bora', NULL, 935300, 'https://miro.medium.com/v2/resize:fit:1200/1*YO5yJgwx4kHUu_RlF8I-kQ.jpeg'),
(11, 'Asian Tour', 'Jetsmart', 19, 16, 18, 'SKY', '2023-08-20', '2023-08-31', 11, 342, 645, 4, 'Tokyo', 'Bangkok', 'Singapore', 859768, 'https://static.mothership.sg/1/2022/08/japan.jpg');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resenas`
--

INSERT INTO `resenas` (`id_resena`, `username`, `id_hotel`, `id_paquete`, `resena`) VALUES
(3, 'pinkyig', NULL, 1, 'muy weno el paquete este'),
(4, 'electromonkey', NULL, 4, 'ta carozii'),
(5, 'electromonkey', NULL, 5, 'Shalom'),
(6, 'pinkyig', 1, NULL, 'vien bonito el otel'),
(7, 'pinkyig', 2, NULL, 'la pase muy bien aki '),
(8, 'pinkyig', 4, NULL, 'bien epico sisisi me saludo una ballena'),
(9, 'pinkyig', 5, NULL, 'bien bueno el hotel un poco hediondo lo único malo'),
(10, 'pinkyig', 6, NULL, 'me dio un poquito de miedo lo unico malo'),
(11, 'pinkyig', 7, NULL, 'viva rattatouille'),
(12, 'pinkyig', 11, NULL, 'Muy bueno el hotel, llegue en helicoptero'),
(13, 'pinkyig', 13, NULL, 'seprece a avatar 2'),
(14, 'pinkyig', 17, NULL, 'Toda una experiencia, me sentí como kowaski'),
(15, 'pinkyig', 16, NULL, 'feo feo feo'),
(16, 'pinkyig', NULL, 2, 'Igual taba entretenio si'),
(17, 'pinkyig', NULL, 7, 'Muy buenas vacacionnes con este pack, lo unico malo es que me resbale de la cama'),
(18, 'pinkyig', NULL, 6, 'Muy epico muy muy epico'),
(19, 'pinkyig', NULL, 9, 'Viva berlin locoooo'),
(20, 'pinkyig', NULL, 10, 'Vivan los piratas del caribe'),
(21, 'manolo el crack', NULL, 6, 'konichiwa'),
(22, 'manolo el crack', NULL, 8, 'oui'),
(23, 'manolo el crack', NULL, 2, 'owowowo');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`user`, `name`, `correo`, `fecha_nacimiento`, `pass`, `descuento`) VALUES
('', '', '', NULL, '', NULL),
('1', '1', '1', NULL, '1', NULL),
('electromonkey', 'jesusito araya', 'jesuselcrack@gmail.com', '2002-08-12', '123', b'0'),
('loboinfestado', 'Thomas ', 'thomaseltryhard@gmail.com', NULL, '123', NULL),
('manolo el crack', 'Manuel Silva', 'manuely@gmail.com', NULL, '123', b'0'),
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `wishlist`
--

INSERT INTO `wishlist` (`id_wishlist`, `username`, `id_hotel`, `id_paquete`) VALUES
(14, 'electromonkey', 3, NULL),
(15, 'pinkyig', NULL, 1),
(16, 'pinkyig', 3, NULL),
(17, 'pinkyig', 5, NULL),
(18, 'electromonkey', NULL, 4),
(19, 'electromonkey', NULL, 6);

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
  MODIFY `id_calificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `calificaciones_paquetes`
--
ALTER TABLE `calificaciones_paquetes`
  MODIFY `id_calificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `compras_hotel`
--
ALTER TABLE `compras_hotel`
  MODIFY `id_comprah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `compras_paq`
--
ALTER TABLE `compras_paq`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `resenas`
--
ALTER TABLE `resenas`
  MODIFY `id_resena` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id_wishlist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `calificaciones_hoteles`
--
ALTER TABLE `calificaciones_hoteles`
  ADD CONSTRAINT `calificaciones_hoteles_ibfk_1` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`) ON DELETE CASCADE,
  ADD CONSTRAINT `calificaciones_hoteles_ibfk_2` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`Id_hotel`);

--
-- Filtros para la tabla `calificaciones_paquetes`
--
ALTER TABLE `calificaciones_paquetes`
  ADD CONSTRAINT `calificaciones_paquetes_ibfk_1` FOREIGN KEY (`username`) REFERENCES `usuarios` (`user`) ON DELETE CASCADE,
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
