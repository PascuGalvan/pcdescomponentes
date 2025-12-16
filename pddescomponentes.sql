-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-02-2025 a las 23:07:59
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `componentes2`
--
CREATE DATABASE IF NOT EXISTS `componentes2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `componentes2`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos`
--

CREATE TABLE `articulos` (
  `codigo` varchar(8) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `categoria` int(11) DEFAULT NULL,
  `precio` float DEFAULT NULL,
  `imagen` varchar(200) DEFAULT NULL,
  `descuento` float DEFAULT NULL,
  `activo` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `articulos`
--

INSERT INTO `articulos` (`codigo`, `nombre`, `descripcion`, `categoria`, `precio`, `imagen`, `descuento`, `activo`) VALUES
('ART00001', 'Adaptador USB-C', 'Adaptador USB-C a HDMI 4K para conectar dispositivos.', 7, 29.99, 'uploads/adaptador (1).png', 0, 1),
('ART00002', 'Auricular Inalámbrico 3', 'Auricular Bluetooth con cancelación de ruido.', 5, 59.99, 'uploads/auricular-inalambrico (3).png', 10, 1),
('ART00003', 'Auricular Inalámbrico 4', 'Auricular deportivo resistente al agua.', 5, 49.99, 'uploads/auricular-inalambrico (4).png', 0, 1),
('ART00004', 'iPod Classic', 'Reproductor de música clásico de Apple con gran capacidad de almacenamiento.', 7, 199.99, 'uploads/ipod.png', 5, 1),
('ART00006', 'Reproductor de Música', 'Reproductor de música portátil con pantalla táctil y conectividad Bluetooth.', 7, 79.99, 'uploads/reproductor-de-musica.png', 15, 1),
('ART00007', 'Walkman', 'Walkman moderno con Bluetooth y almacenamiento expandible.', 7, 149.99, 'uploads/walkman.png', 0, 1),
('ART0001', 'Ordenador Básico', 'Ordenador asequible para tareas básicas.', 41, 399.99, 'uploads/401.jpg', 0, 1),
('ART0002', 'Portátil Profesional', 'Portátil de alta performance para tareas avanzadas.', 42, 899.99, 'uploads/408.jpg', 10, 1),
('ART0003', 'Tablet Compacta', 'Tablet ligera y funcional para uso diario.', 43, 249.99, 'uploads/421.jpg', 0, 0),
('ART0004', 'Teclado Mecánico', 'Teclado mecánico retroiluminado.', 45, 49.99, 'uploads/MN0005883181_1.jpg', 5, 1),
('ART0005', 'Ratón Inalámbrico', 'Ratón inalámbrico ergonómico.', 46, 29.99, 'uploads/AR201809110096_g1_0005871995.jpg', 0, 1),
('ART0006', 'Monitor FHD', 'Monitor Full HD de 24 pulgadas.', 47, 159.99, 'uploads/474.jpg', 0, 1),
('ART0007', 'Sistema Operativo X', 'Sistema operativo estable y eficiente.', 49, 129.99, 'uploads/V30002413153_2.jpg', 15, 1),
('ART0008', 'Suite Ofimática', 'Suite de herramientas de oficina profesionales.', 50, 199.99, 'uploads/MN0006106541.jpg', 0, 1),
('ART0009', 'Juego RPG', 'Videojuego RPG con excelente narrativa.', 52, 59.99, 'uploads/7810.jpg', 0, 1),
('ART0010', 'Router Dual-Band', 'Router de doble banda de alta velocidad.', 53, 89.99, 'uploads/523.jpg', 10, 1),
('ART0011', 'Switch Ethernet', 'Switch Gigabit Ethernet 8 puertos.', 54, 49.99, 'uploads/8156.jpg', 0, 1),
('ART0012', 'Cable de Red', 'Cable de red Cat6 de 5 metros.', 55, 9.99, 'uploads/611.jpg', 0, 1),
('ART0013', 'Procesador i5', 'CPU Intel Core i5 de décima generación.', 57, 229.99, 'uploads/visu-composants-pc.jpg', 5, 1),
('ART0014', 'Tarjeta Gráfica GTX', 'GPU NVIDIA GTX 1660 SUPER.', 58, 349.99, 'uploads/425.jpg', 0, 1),
('ART0015', 'Memoria RAM 16GB', 'Kit de RAM DDR4 de 16GB (2x8GB).', 59, 79.99, 'uploads/MN0006156174.jpg', 0, 1),
('ART0016', 'Disco Duro 2TB', 'HDD interno de 2TB.', 61, 69.99, 'uploads/428.jpg', 0, 1),
('ART0017', 'SSD 1TB', 'SSD rápido de 1TB.', 62, 129.99, 'uploads/MN0005990499.jpg', 10, 1),
('ART0018', 'Pendrive 64GB', 'Memoria USB 3.0 de 64GB.', 63, 19.99, 'uploads/MN0005554934_1.jpg', 0, 0),
('ART0019', 'Funda para Portátil', 'Funda acolchada para protección.', 65, 19.99, 'uploads/MN0006208353.jpg', 0, 1),
('ART0020', 'Soporte de Monitor', 'Soporte ergonómico para monitor.', 66, 49.99, 'uploads/MN0006011263.jpg', 0, 1),
('ART0021', 'Cable HDMI 2m', 'Cable HDMI de alta velocidad.', 67, 9.99, 'uploads/MN0006111548.jpg', 0, 1),
('ART0022', 'Silla Gamer', 'Silla ergonómica con iluminación LED.', 71, 199.99, 'uploads/visu-siege-gamer.jpg', 10, 1),
('ART0023', 'Auriculares Gamer', 'Headset con sonido envolvente.', 48, 79.99, 'uploads/AR201801310013_g1.jpg', 5, 1),
('ART0024', 'Controlador Gaming', 'Mando profesional para jugadores.', 70, 59.99, 'uploads/619.jpg', 0, 1),
('ART0025', 'Ordenador Gaming', 'Ordenador preparado para gaming de alta calidad.', 41, 1199.99, 'uploads/MN0005710711_1.jpg', 10, 1),
('ART0026', 'Portátil Ligero', 'Portátil ultraligero ideal para viajeros.', 42, 899.99, 'uploads/409.jpg', 0, 1),
('ART0027', 'Tablet Pro', 'Tablet profesional para creativos.', 43, 599.99, 'uploads/421.jpg', 15, 1),
('ART0028', 'Teclado Retroiluminado', 'Teclado mecánico con retroiluminación LED RGB.', 45, 69.99, 'uploads/MN0006197038.jpg', 5, 1),
('ART0029', 'Ratón Óptico', 'Ratón óptico preciso para gaming.', 46, 39.99, 'uploads/AR201109060152_g1.jpg', 0, 1),
('ART0030', 'Monitor 4K', 'Monitor Ultra HD de 27 pulgadas.', 47, 349.99, 'uploads/MN0005917724_1.jpg', 10, 1),
('ART0031', 'Antivirus Pro', 'Protección avanzada para tu equipo.', 50, 49.99, 'uploads/MN0006068398.jpg', 0, 1),
('ART0032', 'Editor de Video', 'Herramienta profesional para edición multimedia.', 51, 179.99, 'uploads/MN0006061480.jpg', 0, 0),
('ART0033', 'Paquete de Juegos', 'Colección de 5 videojuegos de aventura.', 52, 199.99, 'uploads/setup-gaming-650x248.jpg', 5, 1),
('ART0034', 'Router Tri-Band', 'Router inalámbrico de triple banda.', 53, 149.99, 'uploads/MN0006104599.jpg', 10, 1),
('ART0035', 'Switch Gigabit 16 Puertos', 'Switch Ethernet con 16 puertos Gigabit.', 54, 129.99, 'uploads/521.jpg', 0, 1),
('ART0036', 'Cable de Red Cat7', 'Cable Ethernet Cat7 de 10 metros.', 55, 19.99, 'uploads/MN0005423431_1.jpg', 0, 1),
('ART0037', 'Procesador i7', 'CPU Intel Core i7 de última generación.', 57, 329.99, 'uploads/441.jpg', 5, 1),
('ART0038', 'GPU RTX 3060', 'Tarjeta gráfica RTX 3060 con buena relación calidad-precio.', 58, 449.99, 'uploads/MN0005682230_1_0005916690.jpg', 10, 1),
('ART0039', 'Memoria RAM 32GB', 'Kit de memoria DDR4 de 32GB (2x16GB).', 59, 159.99, 'uploads/442.jpg', 0, 1),
('ART0040', 'Disco Externo 5TB', 'Disco duro externo de alta capacidad.', 61, 139.99, 'uploads/428.jpg', 0, 1),
('ART0041', 'SSD 2TB', 'Unidad sólida de alta velocidad.', 62, 229.99, 'uploads/MN0006117381.jpg', 0, 1),
('ART0042', 'Tarjeta MicroSD 128GB', 'Tarjeta MicroSD alta velocidad.', 64, 29.99, 'uploads/MN0005554934_1.jpg', 5, 1),
('ART0043', 'Soporte para Portátil', 'Soporte ajustable para portátiles.', 66, 34.99, 'uploads/MN0006209680.jpg', 0, 1),
('ART0044', 'Cable USB-C', 'Cable de alta velocidad USB-C.', 67, 12.99, 'uploads/597.jpg', 0, 1),
('ART0045', 'Adaptador HDMI a USB-C', 'Adaptador bidireccional.', 68, 19.99, 'uploads/625.jpg', 0, 1),
('ART0046', 'Mesa Gamer', 'Escritorio gamer con luces LED.', 70, 299.99, 'uploads/visu-bureau-gamer.jpg', 0, 1),
('ART0047', 'Teclado Gamer', 'Teclado profesional para videojuegos.', 45, 89.99, 'uploads/MN0006034271_0006034277.jpg', 5, 1),
('ART0048', 'Auriculares Gamer Pro', 'Headset con tecnología de cancelación de ruido.', 48, 99.99, 'uploads/MN0005769015_1.jpg', 10, 1),
('ART0049', 'Docking Station', 'Estación de carga y conectividad.', 65, 79.99, 'uploads/MN0006208918.jpg', 0, 1),
('ART0050', 'SO Gaming Edition', 'Sistema operativo optimizado para gamers.', 49, 79.99, 'uploads/V30006151535.jpg', 15, 0),
('ART0051', 'Pendrive Gaming USB 128GB', 'Memoria en diseño gamer.', 63, 39.99, 'uploads/MN0005286340_1.jpg', 10, 1),
('ART0052', 'Controlador Inalámbrico', 'Controlador universal para consolas.', 70, 69.99, 'uploads/MN0005757442_1.jpg', 5, 1),
('ART0053', 'Placa Base AM4', 'Placa base con socket AM4.', 60, 149.99, 'uploads/444.jpg', 0, 1),
('ART0054', 'Adaptador RJ45 a USB', 'Convertidor RJ45 a USB 3.0.', 68, 14.99, 'uploads/625.jpg', 0, 1),
('ART0055', 'Silla Oficina Ergonómica', 'Silla ergonómica ideal para gaming y trabajo.', 71, 99.99, 'uploads/503.jpg', 10, 1),
('ART0056', 'Teclado Compacto', 'Teclado portátil con conexión Bluetooth.', 45, 49.99, 'uploads/MN0005819411_1.jpg', 0, 1),
('ART0057', 'SSD Externo 512GB', 'SSD compacto para portabilidad.', 62, 109.99, 'uploads/MN0006211270.jpg', 5, 1),
('ART0058', 'Cable DisplayPort', 'Cable DisplayPort de alta velocidad de 2m.', 67, 14.99, 'uploads/MN0006207847.jpg', 0, 1),
('ART0059', 'Monitor Curvo 4K', 'Monitor curvo de 32 pulgadas.', 47, 499.99, 'uploads/MN0006024348.jpg', 0, 0),
('ART0060', 'Procesador Ryzen 5', 'CPU AMD Ryzen 5 de última generación.', 57, 279.99, 'uploads/441.jpg', 0, 0),
('ART0061', 'Cable USB 3.0 1 metro', 'Cable de alta velocidad USB 3.0. 1 metro', 67, 8.99, 'uploads/MN0006023134.jpg', 0, 0),
('ART0062', 'Auriculares Bluetooth', 'Auriculares inalámbricos con cancelación de ruido.', 48, 59.99, 'uploads/MN0005836447_1.jpg', 5, 0),
('ART0063', 'Disco Duro Externo 1TB', 'Disco duro ligero y portátil.', 61, 49.99, 'uploads/AR201508210095_g1.jpg', 0, 0),
('ART0064', 'GPU Gaming Edition', 'Tarjeta gráfica optimizada para gaming.', 58, 699.99, 'uploads/425.jpg', 10, 0),
('ART0065', 'Modulo Memoria ram DDR6 32GIGAS', 'Modulo Memoria ram DDR6 32GIGAS para placas gigabytge', 59, 100, 'uploads/MN0006209655.jpg', 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `codigo` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT NULL,
  `codCategoriaPadre` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`codigo`, `nombre`, `activo`, `codCategoriaPadre`) VALUES
(1, 'Informática', 1, NULL),
(2, 'Periféricos', 1, NULL),
(3, 'Software', 1, NULL),
(4, 'Redes', 1, NULL),
(5, 'Componentes', 1, NULL),
(6, 'Almacenamiento', 1, NULL),
(7, 'Accesorios', 1, NULL),
(8, 'Gaming', 1, NULL),
(41, 'Ordenadores', 1, 1),
(42, 'Portatiles', 1, 1),
(43, 'Tablets', 1, 1),
(44, 'Accesorios de Ordenador', 1, 1),
(45, 'Teclados', 1, 2),
(46, 'Ratones', 1, 2),
(47, 'Monitores', 1, 2),
(48, 'Headsets', 1, 2),
(49, 'Sistemas Operativos', 1, 3),
(50, 'Aplicaciones', 1, 3),
(51, 'Utilidades', 1, 3),
(52, 'Juegos', 1, 3),
(53, 'Routers', 1, 4),
(54, 'Switches', 1, 4),
(55, 'Cables', 1, 4),
(56, 'Adaptadores', 1, 4),
(57, 'Procesadores', 1, 5),
(58, 'Tarjetas Gráficas', 1, 5),
(59, 'RAM', 1, 5),
(60, 'Placas Base', 1, 5),
(61, 'Discos Duros', 1, 6),
(62, 'SSD', 1, 6),
(63, 'Memorias USB', 1, 6),
(64, 'Tarjetas SD', 1, 6),
(65, 'Fundas', 1, 7),
(66, 'Soportes', 1, 7),
(67, 'Cables de Audio', 1, 7),
(68, 'Adaptadores USB', 1, 7),
(69, 'Consolas', 1, 8),
(70, 'Accesorios de Gaming', 1, 8),
(71, 'Sillas Gamer', 1, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineapedido`
--

CREATE TABLE `lineapedido` (
  `numPedido` int(11) NOT NULL,
  `numLinea` int(11) NOT NULL,
  `codArticulo` varchar(8) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` float DEFAULT NULL,
  `descuento` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `lineapedido`
--

INSERT INTO `lineapedido` (`numPedido`, `numLinea`, `codArticulo`, `cantidad`, `precio`, `descuento`) VALUES
(1, 1, 'ART0007', 1, 129.99, NULL),
(1, 2, 'ART0004', 1, 49.99, NULL),
(2, 1, 'ART0065', 1, 100, NULL),
(3, 1, 'ART00004', 1, 199.99, NULL),
(3, 2, 'ART00002', 1, 59.99, NULL),
(3, 3, 'ART0002', 1, 899.99, NULL),
(4, 1, 'ART00006', 1, 79.99, NULL),
(5, 1, 'ART00004', 1, 199.99, NULL),
(6, 1, 'ART00006', 1, 79.99, NULL),
(7, 1, 'ART00006', 1, 79.99, NULL),
(8, 1, 'ART00006', 1, 79.99, NULL),
(9, 1, 'ART00004', 1, 199.99, NULL),
(10, 1, 'ART0002', 1, 899.99, NULL),
(11, 1, 'ART00006', 1, 79.99, NULL),
(12, 1, 'ART00006', 1, 79.99, NULL),
(13, 1, 'ART00006', 1, 79.99, NULL),
(14, 1, 'ART00004', 1, 199.99, NULL),
(15, 1, 'ART0007', 1, 129.99, NULL),
(16, 1, 'ART00004', 2, 199.99, NULL),
(16, 2, 'ART00002', 1, 59.99, NULL),
(17, 1, 'ART0007', 1, 129.99, NULL),
(18, 1, 'ART00004', 1, 199.99, NULL),
(19, 1, 'ART00006', 1, 79.99, NULL),
(20, 1, 'ART0027', 1, 599.99, NULL),
(21, 1, 'ART00006', 1, 79.99, NULL),
(22, 1, 'ART00006', 1, 79.99, NULL),
(23, 1, 'ART0007', 1, 129.99, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `idPedido` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `total` float DEFAULT NULL,
  `estado` enum('sinfinalizar','pagado','procesando','enviado') NOT NULL DEFAULT 'sinfinalizar',
  `codUsuario` varchar(9) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT NULL,
  `agencia` enum('seur','mrw','correos') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`idPedido`, `fecha`, `total`, `estado`, `codUsuario`, `activo`, `agencia`) VALUES
(1, '2025-02-08', 179.98, 'pagado', '22111333F', NULL, 'seur'),
(2, '2025-02-08', 100, 'pagado', '22146958M', NULL, 'mrw'),
(3, '2025-02-09', 1159.97, 'sinfinalizar', '92388059A', NULL, NULL),
(4, '2025-02-09', 79.99, 'enviado', '22111333F', NULL, 'mrw'),
(5, '2025-02-09', 199.99, 'pagado', '22111333F', NULL, 'seur'),
(6, '2025-02-09', 79.99, 'enviado', '22111333F', NULL, 'mrw'),
(7, '2025-02-09', 79.99, 'procesando', '22111333F', NULL, 'correos'),
(8, '2025-02-09', 79.99, 'pagado', '22111333F', NULL, 'seur'),
(9, '2025-02-09', 199.99, 'pagado', '22111333F', NULL, 'correos'),
(10, '2025-02-09', 899.99, 'enviado', '22111333F', NULL, 'correos'),
(11, '2025-02-09', 79.99, 'pagado', '22111333F', NULL, 'seur'),
(12, '2025-02-09', 79.99, 'pagado', '22111333F', NULL, 'mrw'),
(13, '2025-02-09', 79.99, 'pagado', '22111333F', NULL, 'mrw'),
(14, '2025-02-09', 199.99, 'enviado', '22111333F', NULL, 'correos'),
(15, '2025-02-09', 129.99, 'pagado', '22111333F', NULL, 'seur'),
(16, '2025-02-09', 459.97, 'pagado', '22111333F', NULL, 'mrw'),
(17, '2025-02-09', 129.99, 'procesando', '22111333F', NULL, 'seur'),
(18, '2025-02-09', 199.99, 'pagado', '22111333F', NULL, 'seur'),
(19, '2025-02-09', 84.94, 'pagado', '22111333F', NULL, 'correos'),
(20, '2025-02-09', 606.94, 'pagado', '22111333F', NULL, 'mrw'),
(21, '2025-02-09', 85.94, 'pagado', '22111333F', NULL, 'seur'),
(22, '2025-02-09', 84.94, 'pagado', '22111333F', NULL, 'correos'),
(23, '2025-02-09', 136.94, 'pagado', '83613385J', NULL, 'mrw');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `dni` varchar(9) NOT NULL,
  `clave` varchar(60) DEFAULT NULL,
  `nombre` varchar(30) DEFAULT NULL,
  `apellidos` varchar(75) DEFAULT NULL,
  `direccion` varchar(50) DEFAULT NULL,
  `localidad` varchar(30) DEFAULT NULL,
  `provincia` varchar(30) DEFAULT NULL,
  `telefono` varchar(9) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `rol` enum('administracion','cliente','compras','almacen') NOT NULL DEFAULT 'cliente',
  `activo` tinyint(1) DEFAULT NULL,
  `ultima_fecha_acceso` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`dni`, `clave`, `nombre`, `apellidos`, `direccion`, `localidad`, `provincia`, `telefono`, `email`, `rol`, `activo`, `ultima_fecha_acceso`) VALUES

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articulos`
--
ALTER TABLE `articulos`
  ADD PRIMARY KEY (`codigo`),
  ADD KEY `categoria` (`categoria`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`codigo`);

--
-- Indices de la tabla `lineapedido`
--
ALTER TABLE `lineapedido`
  ADD PRIMARY KEY (`numPedido`,`numLinea`),
  ADD KEY `codArticulo` (`codArticulo`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`idPedido`),
  ADD KEY `codUsuario` (`codUsuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`dni`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `idPedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `articulos`
--
ALTER TABLE `articulos`
  ADD CONSTRAINT `articulos_ibfk_1` FOREIGN KEY (`categoria`) REFERENCES `categorias` (`codigo`);

--
-- Filtros para la tabla `lineapedido`
--
ALTER TABLE `lineapedido`
  ADD CONSTRAINT `lineapedido_ibfk_1` FOREIGN KEY (`numPedido`) REFERENCES `pedidos` (`idPedido`),
  ADD CONSTRAINT `lineapedido_ibfk_2` FOREIGN KEY (`codArticulo`) REFERENCES `articulos` (`codigo`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`codUsuario`) REFERENCES `usuarios` (`dni`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
