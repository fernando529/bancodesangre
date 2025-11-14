-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-10-2025 a las 18:22:16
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
-- Base de datos: `banco_sangre_chiapas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bolsas_sangre`
--

CREATE TABLE `bolsas_sangre` (
  `id` int(11) NOT NULL,
  `donacion_id` int(11) NOT NULL,
  `tipo_sangre` enum('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  `fecha_extraccion` date NOT NULL,
  `fecha_caducidad` date NOT NULL,
  `estado` enum('En Cuarentena','Disponible','Asignada','Caducada') DEFAULT 'En Cuarentena',
  `ciudad` enum('Tuxtla Gutiérrez','San Cristóbal','Comitán') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bolsas_sangre`
--

INSERT INTO `bolsas_sangre` (`id`, `donacion_id`, `tipo_sangre`, `fecha_extraccion`, `fecha_caducidad`, `estado`, `ciudad`) VALUES
(1, 1, '', '2025-10-30', '2025-12-11', 'Disponible', 'Tuxtla Gutiérrez'),
(2, 2, '', '2025-10-30', '2025-12-11', 'En Cuarentena', 'Tuxtla Gutiérrez'),
(3, 3, '', '2025-10-30', '2025-12-11', 'En Cuarentena', 'Tuxtla Gutiérrez'),
(4, 4, 'O-', '2025-10-30', '2025-12-11', 'Disponible', 'San Cristóbal'),
(5, 5, 'O-', '2025-10-30', '2025-12-11', 'En Cuarentena', 'San Cristóbal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donaciones`
--

CREATE TABLE `donaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `paramedico_id` int(11) NOT NULL,
  `solicitud_id` int(11) NOT NULL,
  `fecha_donacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `mililitros` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `donaciones`
--

INSERT INTO `donaciones` (`id`, `usuario_id`, `paramedico_id`, `solicitud_id`, `fecha_donacion`, `mililitros`) VALUES
(1, 6, 4, 2, '2025-10-30 08:06:10', 450),
(2, 6, 4, 4, '2025-10-30 08:11:45', 450),
(3, 6, 4, 3, '2025-10-30 08:11:48', 450),
(4, 7, 4, 5, '2025-10-30 08:11:56', 750),
(5, 7, 4, 6, '2025-10-30 10:25:04', 450);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donadores`
--

CREATE TABLE `donadores` (
  `id` int(11) NOT NULL,
  `curp` varchar(18) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `sexo` enum('M','F') DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `tipo_sangre` varchar(3) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `ultima_donacion` date DEFAULT NULL,
  `estado` enum('Apto','No Apto') DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `donadores`
--

INSERT INTO `donadores` (`id`, `curp`, `nombre`, `sexo`, `fecha_nacimiento`, `tipo_sangre`, `telefono`, `correo`, `ultima_donacion`, `estado`, `observaciones`, `ciudad`) VALUES
(1, 'LODC050509HCSPZRA6', 'carlos sebastian lopez diaz', 'M', '2005-05-09', 'A-', '9614292822', 'sebastiancarlos101@gmail.com', NULL, '', 'Tatuajes/Perforaciones: No. Enfermedades: no. Alergias: no. Medicamentos actuales: no.', 'San Cristobal'),
(2, 'LOEJ050207HCSPSSA1', 'jostin edelztein', 'M', '2005-02-07', 'O+', '9654781235', 'jostin123@gmail.com', NULL, 'Apto', '--- CUESTIONARIO MÉDICO PRELIMINAR ---\nTatuajes/Perforaciones: No\nEnfermedades reportadas: no\nAlergias reportadas: no\nMedicamentos actuales: no\n', 'Tuxtla');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hemovigilancia`
--

CREATE TABLE `hemovigilancia` (
  `id` int(11) NOT NULL,
  `transfusion_id` int(11) DEFAULT NULL,
  `evento_adverso` text DEFAULT NULL,
  `accion_correctiva` text DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `responsable_id` int(11) DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_sangre`
--

CREATE TABLE `inventario_sangre` (
  `id` int(11) NOT NULL,
  `tipo_sangre` varchar(3) DEFAULT NULL,
  `componente` enum('Plasma','Plaquetas','Eritrocitos','Sangre Total') DEFAULT NULL,
  `volumen_ml` int(11) DEFAULT NULL,
  `fecha_extraccion` date DEFAULT NULL,
  `fecha_expiracion` date DEFAULT NULL,
  `estado` enum('Disponible','Reservado','Usado','Caducado') DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario_sangre`
--

INSERT INTO `inventario_sangre` (`id`, `tipo_sangre`, `componente`, `volumen_ml`, `fecha_extraccion`, `fecha_expiracion`, `estado`, `ciudad`) VALUES
(1, 'O+', 'Sangre Total', 450, '2025-10-30', '2025-10-30', 'Disponible', 'Tuxtla');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `curp` varchar(18) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `sexo` enum('M','F') DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `tipo_sangre` varchar(3) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `enfermedades` text DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `curp`, `nombre`, `correo`, `password`, `sexo`, `fecha_nacimiento`, `tipo_sangre`, `direccion`, `telefono`, `enfermedades`, `alergias`, `ciudad`, `fecha_registro`) VALUES
(3, 'LODC050509HCSPZRA6', 'carlos sebastian lopez diaz', 'sebastiancarlos101@gmail.com', '$2y$10$14sd.7ZATlotIukVjwirNuavzkdmK7Xhd6RthwfD1N1ErdwClp0lG', NULL, '2005-05-09', NULL, NULL, NULL, NULL, NULL, 'Tuxtla', '2025-10-30 06:03:46'),
(5, 'LOEJ050207HCSPSSA1', 'jostin edelztein', 'jostin123@gmail.com', '$2y$10$EZg2OD4uD/.caC3yEcVKne/.ilk7mb6C1L3sQsS1OrdXFLURa2CVW', 'M', '2005-02-07', 'O+', 'xddx', '9654781235', 'no', 'no', 'Tuxtla', '2025-10-30 10:11:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_medico`
--

CREATE TABLE `personal_medico` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `rol` enum('Químico','Paramédico','Médico','Enfermero') DEFAULT NULL,
  `cedula_profesional` varchar(20) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personal_medico`
--

INSERT INTO `personal_medico` (`id`, `nombre`, `rol`, `cedula_profesional`, `telefono`, `correo`, `password`, `ciudad`) VALUES
(1, 'simri', 'Paramédico', 'xddddd', NULL, 'simri@gmail.com', '$2y$10$.90o42oZF9bJUw3hFq5/5e6A26H51RtioqV4uT5Rk2FjelgKw.3e.', 'Tuxtla'),
(2, 'josue', 'Químico', 'xd', NULL, 'josue@gmail.com', '$2y$10$TbkMyJVnQEZwNKvMeTFa6OrjSg6HVgJFMkLs5X7Qc5dbxzBSmUX3u', 'Tuxtla'),
(3, 'javi', 'Químico', 'xd58', NULL, 'javi@gmail.com', '$2y$10$uuUqT2NWVvgbPQ4cCZTkyOtwfqhdr5cmUfk0YtUXcTwqHnz8DXrXe', 'Tuxtla');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pruebas_laboratorio`
--

CREATE TABLE `pruebas_laboratorio` (
  `id` int(11) NOT NULL,
  `bolsa_id` int(11) NOT NULL,
  `quimico_id` int(11) NOT NULL,
  `fecha_prueba` timestamp NOT NULL DEFAULT current_timestamp(),
  `resultado_serologia` enum('Negativo','Positivo') NOT NULL,
  `resultado_compatibilidad` enum('Aprobado','No Aprobado') NOT NULL,
  `notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pruebas_laboratorio`
--

INSERT INTO `pruebas_laboratorio` (`id`, `bolsa_id`, `quimico_id`, `fecha_prueba`, `resultado_serologia`, `resultado_compatibilidad`, `notas`) VALUES
(1, 4, 8, '2025-10-30 09:19:23', 'Negativo', 'Aprobado', 'estos fueron mis muestras xd'),
(2, 1, 8, '2025-10-30 10:25:42', 'Negativo', 'Aprobado', 'xd');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pruebas_medicas`
--

CREATE TABLE `pruebas_medicas` (
  `id` int(11) NOT NULL,
  `donador_id` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `vih` enum('Negativo','Positivo') DEFAULT NULL,
  `hepatitis_b` enum('Negativo','Positivo') DEFAULT NULL,
  `hepatitis_c` enum('Negativo','Positivo') DEFAULT NULL,
  `sifilis` enum('Negativo','Positivo') DEFAULT NULL,
  `chagas` enum('Negativo','Positivo') DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pruebas_medicas`
--

INSERT INTO `pruebas_medicas` (`id`, `donador_id`, `fecha`, `vih`, `hepatitis_b`, `hepatitis_c`, `sifilis`, `chagas`, `observaciones`) VALUES
(1, 2, '2025-10-30', 'Negativo', 'Negativo', 'Negativo', 'Negativo', 'Negativo', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_donacion`
--

CREATE TABLE `solicitudes_donacion` (
  `id` int(11) NOT NULL,
  `donador_id` int(11) DEFAULT NULL,
  `paciente_receptor_id` int(11) DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL,
  `fecha_solicitud` datetime DEFAULT current_timestamp(),
  `fecha_cita_propuesta` date DEFAULT NULL,
  `estado` enum('Pendiente','Aprobada','Rechazada') DEFAULT 'Pendiente',
  `personal_validador_id` int(11) DEFAULT NULL,
  `fecha_validacion` datetime DEFAULT NULL,
  `observaciones_validacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes_donacion`
--

INSERT INTO `solicitudes_donacion` (`id`, `donador_id`, `paciente_receptor_id`, `ciudad`, `fecha_solicitud`, `fecha_cita_propuesta`, `estado`, `personal_validador_id`, `fecha_validacion`, `observaciones_validacion`) VALUES
(1, 1, NULL, 'San Cristobal', '2025-10-30 06:06:30', '2025-10-30', 'Pendiente', NULL, NULL, NULL),
(8, 2, NULL, 'Tuxtla', '2025-10-30 10:11:22', '2025-10-30', '', 3, '2025-10-30 10:47:09', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transfusiones`
--

CREATE TABLE `transfusiones` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) DEFAULT NULL,
  `inventario_id` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `responsable_id` int(11) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `ciudad` enum('Tuxtla','San Cristobal','Comitan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('donante','paramedico','quimico') NOT NULL DEFAULT 'donante',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `peso` decimal(5,2) DEFAULT NULL,
  `tatuajes` tinyint(1) DEFAULT NULL,
  `piercings` tinyint(1) DEFAULT NULL,
  `tipo_sangre` enum('A+','A-','B+','B-','AB+','AB-','O+','O-') DEFAULT NULL,
  `ciudad` enum('Tuxtla Gutiérrez','San Cristóbal','Comitán') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `fecha_nacimiento`, `correo`, `contrasena`, `rol`, `fecha_registro`, `peso`, `tatuajes`, `piercings`, `tipo_sangre`, `ciudad`) VALUES
(2, 'Sebastian ', 'Lopez Diaz', '0000-00-00', 'sebastiancarlos101@gmail.com', '$2y$10$Y4fQFDoDyki7h4OOdaGyZO60sc9XgAYTwE9gpWEQEVZF8PsB77fpO', 'paramedico', '2025-10-30 05:45:27', NULL, NULL, NULL, NULL, NULL),
(3, 'jostin', 'estrada', '2012-02-07', 'jostin@gmail.com', '$2y$10$Bv2ZZxNSFX1DzspT26aqXu.fAsRSF4u7ygG2i4g/cCpUac6P7hl1y', 'donante', '2025-10-30 05:58:45', 55.00, 0, 1, '', 'San Cristóbal'),
(4, 'ruben', 'cruz', '0000-00-00', 'ruben2@gmail.com', '$2y$10$sPqHyBnFOWke2BovGVpAiuPv7EoDYwJfFCEz3OOPIEIhXwGXINwvS', 'paramedico', '2025-10-30 07:29:22', NULL, NULL, NULL, NULL, NULL),
(5, 'luis', 'gamez', '2025-10-30', 'luis@gmail.com', '$2y$10$tVtG8ledEjoR.chL8.FeU.PxmSIeq0EQDaajj0Fdvp8EKRMcVknTi', 'donante', '2025-10-30 07:31:27', 65.00, 1, 0, '', 'San Cristóbal'),
(6, 'eduardo', 'lopez', '2025-10-30', 'eduardo@gmail.com', '$2y$10$CrV9oh2SQ7PAwp5apGPWU.WHENM2glyNDSKmy8AY6IATf9uJjmm/W', 'donante', '2025-10-30 08:05:07', 90.00, 0, 0, '', 'Tuxtla Gutiérrez'),
(8, 'justino', 'maza', '0000-00-00', 'justino@gmail.com', '$2y$10$LW.pUUc.UEkGFOoQMbsRT.HghnOWGnY8XQw.ij.LRrkOFNPygFnwa', 'quimico', '2025-10-30 09:18:35', NULL, NULL, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bolsas_sangre`
--
ALTER TABLE `bolsas_sangre`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donacion_id` (`donacion_id`);

--
-- Indices de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `paramedico_id` (`paramedico_id`),
  ADD KEY `solicitud_id` (`solicitud_id`);

--
-- Indices de la tabla `donadores`
--
ALTER TABLE `donadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `curp` (`curp`);

--
-- Indices de la tabla `hemovigilancia`
--
ALTER TABLE `hemovigilancia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transfusion_id` (`transfusion_id`),
  ADD KEY `responsable_id` (`responsable_id`);

--
-- Indices de la tabla `inventario_sangre`
--
ALTER TABLE `inventario_sangre`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `curp` (`curp`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `personal_medico`
--
ALTER TABLE `personal_medico`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `pruebas_laboratorio`
--
ALTER TABLE `pruebas_laboratorio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bolsa_id` (`bolsa_id`),
  ADD KEY `quimico_id` (`quimico_id`);

--
-- Indices de la tabla `pruebas_medicas`
--
ALTER TABLE `pruebas_medicas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donador_id` (`donador_id`);

--
-- Indices de la tabla `solicitudes_donacion`
--
ALTER TABLE `solicitudes_donacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donador_id` (`donador_id`),
  ADD KEY `paciente_receptor_id` (`paciente_receptor_id`),
  ADD KEY `personal_validador_id` (`personal_validador_id`);

--
-- Indices de la tabla `transfusiones`
--
ALTER TABLE `transfusiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `inventario_id` (`inventario_id`),
  ADD KEY `responsable_id` (`responsable_id`);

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
-- AUTO_INCREMENT de la tabla `bolsas_sangre`
--
ALTER TABLE `bolsas_sangre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `donadores`
--
ALTER TABLE `donadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `hemovigilancia`
--
ALTER TABLE `hemovigilancia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inventario_sangre`
--
ALTER TABLE `inventario_sangre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `personal_medico`
--
ALTER TABLE `personal_medico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pruebas_laboratorio`
--
ALTER TABLE `pruebas_laboratorio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pruebas_medicas`
--
ALTER TABLE `pruebas_medicas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `solicitudes_donacion`
--
ALTER TABLE `solicitudes_donacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `transfusiones`
--
ALTER TABLE `transfusiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `bolsas_sangre`
--
ALTER TABLE `bolsas_sangre`
  ADD CONSTRAINT `bolsas_sangre_ibfk_1` FOREIGN KEY (`donacion_id`) REFERENCES `donaciones` (`id`);

--
-- Filtros para la tabla `hemovigilancia`
--
ALTER TABLE `hemovigilancia`
  ADD CONSTRAINT `hemovigilancia_ibfk_1` FOREIGN KEY (`transfusion_id`) REFERENCES `transfusiones` (`id`),
  ADD CONSTRAINT `hemovigilancia_ibfk_2` FOREIGN KEY (`responsable_id`) REFERENCES `personal_medico` (`id`);

--
-- Filtros para la tabla `pruebas_medicas`
--
ALTER TABLE `pruebas_medicas`
  ADD CONSTRAINT `pruebas_medicas_ibfk_1` FOREIGN KEY (`donador_id`) REFERENCES `donadores` (`id`);

--
-- Filtros para la tabla `solicitudes_donacion`
--
ALTER TABLE `solicitudes_donacion`
  ADD CONSTRAINT `solicitudes_donacion_ibfk_1` FOREIGN KEY (`donador_id`) REFERENCES `donadores` (`id`),
  ADD CONSTRAINT `solicitudes_donacion_ibfk_2` FOREIGN KEY (`paciente_receptor_id`) REFERENCES `pacientes` (`id`),
  ADD CONSTRAINT `solicitudes_donacion_ibfk_3` FOREIGN KEY (`personal_validador_id`) REFERENCES `personal_medico` (`id`);

--
-- Filtros para la tabla `transfusiones`
--
ALTER TABLE `transfusiones`
  ADD CONSTRAINT `transfusiones_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`),
  ADD CONSTRAINT `transfusiones_ibfk_2` FOREIGN KEY (`inventario_id`) REFERENCES `inventario_sangre` (`id`),
  ADD CONSTRAINT `transfusiones_ibfk_3` FOREIGN KEY (`responsable_id`) REFERENCES `personal_medico` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
