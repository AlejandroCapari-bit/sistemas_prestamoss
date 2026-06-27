-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-06-2026 a las 00:16:10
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
-- Base de datos: `sistema_prestamos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `amortizaciones`
--

CREATE TABLE `amortizaciones` (
  `id_amortizacion` int(11) NOT NULL,
  `id_prestamo` int(11) NOT NULL,
  `numero_periodo` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `interes_a_pagar` decimal(12,2) NOT NULL,
  `capital_a_pagar` decimal(12,2) DEFAULT 0.00,
  `saldo_capital` decimal(12,2) NOT NULL,
  `estado` enum('pendiente','pagado','vencido') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `amortizaciones`
--

INSERT INTO `amortizaciones` (`id_amortizacion`, `id_prestamo`, `numero_periodo`, `fecha_inicio`, `fecha_fin`, `interes_a_pagar`, `capital_a_pagar`, `saldo_capital`, `estado`) VALUES
(1, 1, 1, '2026-07-07', '2026-08-07', 8.33, 0.00, 1000.00, 'pagado'),
(2, 1, 2, '2026-08-07', '2026-09-07', 8.33, 0.00, 1000.00, 'pagado'),
(3, 1, 3, '2026-09-07', '2026-10-07', 8.33, 0.00, 1000.00, 'pagado'),
(4, 1, 4, '2026-10-07', '2026-11-07', 8.33, 0.00, 1000.00, 'pagado'),
(5, 1, 5, '2026-11-07', '2026-12-07', 8.33, 0.00, 1000.00, 'pagado'),
(6, 1, 6, '2026-12-07', '2027-01-07', 8.33, 0.00, 1000.00, 'pagado'),
(7, 1, 7, '2027-01-07', '2027-02-07', 8.33, 0.00, 1000.00, 'pagado'),
(8, 1, 8, '2027-02-07', '2027-03-07', 8.33, 0.00, 1000.00, 'pagado'),
(9, 1, 9, '2027-03-07', '2027-04-07', 8.33, 0.00, 1000.00, 'pagado'),
(10, 1, 10, '2027-04-07', '2027-05-07', 8.33, 0.00, 1000.00, 'pagado'),
(11, 1, 11, '2027-05-07', '2027-06-07', 8.33, 0.00, 1000.00, 'pagado'),
(12, 1, 12, '2027-06-07', '2027-07-07', 8.33, 1000.00, 0.00, 'pagado'),
(13, 2, 1, '2026-05-27', '2026-06-27', 15.00, 2000.00, 0.00, 'pendiente'),
(14, 3, 1, '2025-01-01', '2025-02-01', 41.67, 5000.00, 0.00, 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `tipo_documento` enum('CI','NIT','PASAPORTE') DEFAULT 'CI',
  `documento` varchar(50) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `ciudad` varchar(50) DEFAULT NULL,
  `pais` varchar(50) DEFAULT 'Bolivia',
  `ingresos_mensuales` decimal(12,2) DEFAULT NULL,
  `ocupacion` varchar(100) DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp(),
  `actualizado_en` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `tipo_documento`, `documento`, `nombre_completo`, `apellidos`, `fecha_nacimiento`, `telefono`, `email`, `direccion`, `ciudad`, `pais`, `ingresos_mensuales`, `ocupacion`, `creado_en`, `actualizado_en`) VALUES
(1, 'CI', '123456789', 'Juan Carlos', 'Pérez Gómez', '1985-06-15', '76543210', 'juan.perez@email.com', 'Av. Principal 123, La Paz', NULL, 'Bolivia', 5000.00, NULL, '2026-06-26 15:59:09', NULL),
(5, 'CI', '12345678', 'alejo', 'cap', '2000-06-02', '87654321', 'alejo@gmail.com', 'calle madrid # 8', 'lapaz', 'Bolivia', 1500.00, 'obrero', '2026-06-26 17:03:13', NULL),
(10, 'CI', '131802784', 'rodolfo', 'rodrigues ayma', '1999-02-01', '67890123', 'Rodolfo@gmail.com', 'calle madrid # 678', 'lapaz', 'Bolivia', 4000.00, 'obrero', '2026-06-27 15:10:34', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `garantias`
--

CREATE TABLE `garantias` (
  `id_garantia` int(11) NOT NULL,
  `id_prestamo` int(11) NOT NULL,
  `tipo_bien` enum('joya','auto','laptop','celular','electrodomestico','otro') NOT NULL,
  `descripcion` text NOT NULL,
  `valor_avaluo` decimal(12,2) NOT NULL,
  `num_serie` varchar(50) DEFAULT NULL,
  `estado_fisico` varchar(50) DEFAULT NULL,
  `documento_adjunto` varchar(200) DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `garantias`
--

INSERT INTO `garantias` (`id_garantia`, `id_prestamo`, `tipo_bien`, `descripcion`, `valor_avaluo`, `num_serie`, `estado_fisico`, `documento_adjunto`, `creado_en`) VALUES
(2, 3, 'joya', 'joya de oro', 3000.00, '1234', 'excelente', NULL, '2026-06-27 16:58:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs_auditoria`
--

CREATE TABLE `logs_auditoria` (
  `id_log` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `tabla_afectada` varchar(50) DEFAULT NULL,
  `registro_id` int(11) DEFAULT NULL,
  `detalles` text DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL,
  `id_amortizacion` int(11) NOT NULL,
  `monto_pagado` decimal(12,2) NOT NULL,
  `fecha_pago` date NOT NULL,
  `metodo_pago` enum('efectivo','transferencia','banco') DEFAULT 'efectivo',
  `comprobante` varchar(200) DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id_pago`, `id_amortizacion`, `monto_pagado`, `fecha_pago`, `metodo_pago`, `comprobante`, `creado_en`) VALUES
(1, 1, 8.33, '2026-06-26', 'efectivo', NULL, '2026-06-26 17:08:28'),
(2, 2, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:00:54'),
(3, 12, 1008.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:00:59'),
(4, 3, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:01'),
(5, 4, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:03'),
(6, 5, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:05'),
(7, 6, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:07'),
(8, 7, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:10'),
(9, 8, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:12'),
(10, 9, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:13'),
(11, 10, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:15'),
(12, 11, 8.33, '2026-06-27', 'efectivo', NULL, '2026-06-26 18:01:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id_prestamo` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_usuario_aprueba` int(11) DEFAULT NULL,
  `monto_prestado` decimal(12,2) NOT NULL,
  `tasa_interes_anual` decimal(5,2) NOT NULL,
  `plazo_meses` int(11) NOT NULL,
  `estado` enum('solicitado','aprobado','activo','cancelado','mora') DEFAULT 'solicitado',
  `fecha_desembolso` date NOT NULL,
  `fecha_vencimiento_capital` date NOT NULL,
  `total_interes_pagado` decimal(12,2) DEFAULT 0.00,
  `capital_pagado` decimal(12,2) DEFAULT 0.00,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id_prestamo`, `id_cliente`, `id_usuario_aprueba`, `monto_prestado`, `tasa_interes_anual`, `plazo_meses`, `estado`, `fecha_desembolso`, `fecha_vencimiento_capital`, `total_interes_pagado`, `capital_pagado`, `creado_en`) VALUES
(1, 5, NULL, 1000.00, 10.00, 12, 'cancelado', '2026-07-07', '2027-07-07', 99.96, 1000.00, '2026-06-26 17:06:57'),
(2, 10, NULL, 2000.00, 9.00, 1, 'activo', '2026-05-27', '2026-06-27', 0.00, 0.00, '2026-06-27 15:12:08'),
(3, 1, NULL, 5000.00, 10.00, 1, 'activo', '2025-01-01', '2025-02-01', 0.00, 0.00, '2026-06-27 15:15:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña_hash` varchar(255) NOT NULL,
  `rol` enum('administrador','usuario') DEFAULT 'usuario',
  `two_factor_secret` varchar(255) DEFAULT NULL,
  `intentos_fallidos` int(11) DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL,
  `ultimo_acceso` datetime DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_usuario`, `correo`, `contraseña_hash`, `rol`, `two_factor_secret`, `intentos_fallidos`, `bloqueado_hasta`, `ultimo_acceso`, `creado_en`) VALUES
(1, 'admin', 'admin@sistema.com', '$2y$10$Vjr1tEiIxezA.IGRRvv0yunzf27lB.D6tYYswsaYmeSyv8zSdO1j2', 'administrador', NULL, 0, NULL, '2026-06-27 16:52:00', '2026-06-26 15:59:05'),
(2, 'usuario1', 'usuario1@sistema.com', '$2y$10$Vjr1tEiIxezA.IGRRvv0yunzf27lB.D6tYYswsaYmeSyv8zSdO1j2', 'usuario', NULL, 0, NULL, '2026-06-27 17:01:25', '2026-06-26 15:59:05');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `amortizaciones`
--
ALTER TABLE `amortizaciones`
  ADD PRIMARY KEY (`id_amortizacion`),
  ADD UNIQUE KEY `uk_prestamo_periodo` (`id_prestamo`,`numero_periodo`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `documento` (`documento`),
  ADD KEY `idx_documento` (`documento`),
  ADD KEY `idx_nombre` (`nombre_completo`);

--
-- Indices de la tabla `garantias`
--
ALTER TABLE `garantias`
  ADD PRIMARY KEY (`id_garantia`),
  ADD KEY `id_prestamo` (`id_prestamo`),
  ADD KEY `idx_tipo_bien` (`tipo_bien`);

--
-- Indices de la tabla `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `idx_accion` (`accion`),
  ADD KEY `idx_fecha_hora` (`fecha_hora`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_amortizacion` (`id_amortizacion`),
  ADD KEY `idx_fecha_pago` (`fecha_pago`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id_prestamo`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_usuario_aprueba` (`id_usuario_aprueba`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_fecha_vencimiento` (`fecha_vencimiento_capital`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `idx_correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `amortizaciones`
--
ALTER TABLE `amortizaciones`
  MODIFY `id_amortizacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `garantias`
--
ALTER TABLE `garantias`
  MODIFY `id_garantia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `amortizaciones`
--
ALTER TABLE `amortizaciones`
  ADD CONSTRAINT `amortizaciones_ibfk_1` FOREIGN KEY (`id_prestamo`) REFERENCES `prestamos` (`id_prestamo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `garantias`
--
ALTER TABLE `garantias`
  ADD CONSTRAINT `garantias_ibfk_1` FOREIGN KEY (`id_prestamo`) REFERENCES `prestamos` (`id_prestamo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD CONSTRAINT `logs_auditoria_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`id_amortizacion`) REFERENCES `amortizaciones` (`id_amortizacion`);

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `prestamos_ibfk_2` FOREIGN KEY (`id_usuario_aprueba`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
