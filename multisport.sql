-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-02-2026 a las 20:55:55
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
-- Base de datos: `multisport`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `competiciones`
--

CREATE TABLE `competiciones` (
  `id` int(11) NOT NULL,
  `deporte_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `competiciones`
--

INSERT INTO `competiciones` (`id`, `deporte_id`, `nombre`) VALUES
(1, 1, 'Premier League'),
(2, 1, 'LaLiga'),
(3, 2, 'NBA'),
(4, 2, 'ACB'),
(5, 3, 'Atp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `deportes`
--

CREATE TABLE `deportes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `deportes`
--

INSERT INTO `deportes` (`id`, `nombre`) VALUES
(2, 'Baloncesto'),
(1, 'Fútbol'),
(4, 'Motor'),
(3, 'Tenis');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `noticias`
--

CREATE TABLE `noticias` (
  `id` int(11) NOT NULL,
  `competicion_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `contenido` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `noticias`
--

INSERT INTO `noticias` (`id`, `competicion_id`, `titulo`, `descripcion`, `contenido`, `imagen`, `fecha`) VALUES
(1, 1, 'Manchester gana al Liverpool', 'Victoria de Manchester...', 'Contenido completo...', 'https://imaw=800&q=80\nhttps://images.unsplash.com/photo-1605902711622-cfb43c4437d0?auto=format&fit=crop&w=800&q=80\nhttps://images.unsplash.com/photo-1605902711622-cfb43c4437d0?auto=format&fit=crop&w=800&q=80\nhttps://images.unsplash.com/photo-1605902711622', '2026-02-17 20:33:44'),
(2, 2, 'Real Madrid campeón', 'El Madrid gana LaLiga...', 'Contenido completo...', 'img/realmadrid.jpg', '2026-02-17 20:33:44'),
(3, 3, 'Lebron hace triple doble', 'NBA destaca...', 'Contenido completo...', 'https://images.unsplash.com/photo-1546519638-68e109498ffc?q=80&w=500', '2026-02-17 20:33:44'),
(4, 1, 'Manchester City vence al Arsenal en un partido épico', 'El Manchester City derrotó al Arsenal 3-2 en un partido lleno de emoción y goles de último minuto.', '<p>En un encuentro que mantuvo a los aficionados al borde del asiento, el Manchester City mostró su superioridad táctica frente al Arsenal. Con goles de Kevin De Bruyne y Erling Haaland, el equipo de Pep Guardiola logró remontar un 0-2 inicial y sellar la victoria en los últimos 10 minutos.</p>\r\n   <p>El Arsenal luchó hasta el final, pero la defensa del City y la brillante actuación de Ederson fueron claves para asegurar los tres puntos.</p>', 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=500', '2026-02-17 20:45:19'),
(5, 1, 'Liverpool encadena tres victorias consecutivas', 'El Liverpool de Klopp continúa su racha ganadora tras superar al Chelsea por 2-0.', '<p>Con un dominio sólido en el centro del campo y una defensa que apenas dio espacios, el Liverpool logró imponerse ante el Chelsea. Mohamed Salah abrió el marcador con un remate desde fuera del área y Darwin Núñez sentenció con un cabezazo tras un córner.</p>\r\n   <p>Esta victoria coloca al Liverpool en puestos europeos y mantiene viva la ilusión por la Premier League.</p>', 'https://example.com/images/liverpool-chelsea.jpg', '2026-02-17 20:45:19'),
(6, 1, 'Tottenham sorprende al Manchester United en Old Trafford', 'Los Spurs lograron una importante victoria 1-0 gracias a un gol de Harry Kane en la segunda mitad.', '<p>Tottenham se llevó los tres puntos de Old Trafford en un partido donde predominó la intensidad y la presión alta. Harry Kane, aprovechando un error en la salida del Manchester United, marcó el único gol del encuentro.</p>\r\n   <p>Con esta victoria, el Tottenham suma puntos vitales para escalar posiciones en la tabla, mientras que el United deberá replantear su estrategia para recuperar terreno.</p>', 'https://example.com/images/tottenham-united.jpg', '2026-02-17 20:45:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password`) VALUES
(4, 'pepe', 'loco@gmail.com', '4a630b8e79a0cd2fbae3f58e751abb28d0f4918f76af188d8996f13fabe08af8'),
(5, 'pepe', 'pepe@peep', '7c9e7c1494b2684ab7c19d6aff737e460fa9e98d5a234da1310c97ddf5691834');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `competiciones`
--
ALTER TABLE `competiciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_deporte` (`deporte_id`);

--
-- Indices de la tabla `deportes`
--
ALTER TABLE `deportes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `noticias`
--
ALTER TABLE `noticias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_competicion` (`competicion_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `competiciones`
--
ALTER TABLE `competiciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `deportes`
--
ALTER TABLE `deportes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `noticias`
--
ALTER TABLE `noticias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `competiciones`
--
ALTER TABLE `competiciones`
  ADD CONSTRAINT `fk_deporte` FOREIGN KEY (`deporte_id`) REFERENCES `deportes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `noticias`
--
ALTER TABLE `noticias`
  ADD CONSTRAINT `fk_competicion` FOREIGN KEY (`competicion_id`) REFERENCES `competiciones` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
