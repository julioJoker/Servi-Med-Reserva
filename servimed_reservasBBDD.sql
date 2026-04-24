-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 24, 2026 at 03:25 PM
-- Server version: 10.6.25-MariaDB
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `servimed_reservas`
--

-- --------------------------------------------------------

--
-- Table structure for table `empleados`
--

CREATE TABLE `empleados` (
  `id` int(11) NOT NULL,
  `rut` varchar(20) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `rol_id` int(11) NOT NULL,
  `especialidad_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `empleados`
--

INSERT INTO `empleados` (`id`, `rut`, `nombre`, `email`, `fecha_nacimiento`, `rol_id`, `especialidad_id`, `created_at`, `updated_at`) VALUES
(1, '14678958-9', 'Juan Pérez Cotapos Echeverría', 'joker@gmail.com', '1975-10-28', 1, 6, '2021-10-30 12:53:37', '2026-04-21 18:00:12'),
(2, '22569745-0', 'Margarita Isabel Torres Messi', 'mtorres.messi@hotmail.com', '2001-05-12', 1, 1, '2021-10-30 12:56:39', '2021-11-11 20:38:48'),
(3, '12587963-6', 'Segundo Galdames', 'segundogaldames@gmail.com', '1972-05-21', 1, 5, '2021-11-11 20:23:24', '2021-11-11 20:23:24'),
(4, '11111111-2', 'Zacarías Flores del Campo', 'aaaa@aaa.aa', '2020-12-15', 1, 5, '2026-04-21 16:33:46', '2026-04-23 16:56:18'),
(5, '192270286', 'Javiera Santibañez', 'ps.javierasantibanez@gmail.com', '1995-11-03', 1, 7, '2026-04-23 19:44:24', '2026-04-23 19:44:24');

-- --------------------------------------------------------

--
-- Table structure for table `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `especialidades`
--

INSERT INTO `especialidades` (`id`, `nombre`) VALUES
(1, 'Medicina General'),
(2, 'Bronco Pulmonar'),
(3, 'Odontología'),
(4, 'Cardiología'),
(5, 'Sin Especialidad'),
(6, 'Obstetra'),
(7, 'Psicologia');

-- --------------------------------------------------------

--
-- Table structure for table `ficha_paciente`
--

CREATE TABLE `ficha_paciente` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `nombre_profe` varchar(200) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `nombre_paciente` varchar(200) DEFAULT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `altura` decimal(5,2) DEFAULT NULL,
  `sintomas` text DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `tratamiento` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ficha_paciente`
--

INSERT INTO `ficha_paciente` (`id`, `paciente_id`, `nombre_profe`, `especialidad`, `nombre_paciente`, `rut`, `peso`, `altura`, `sintomas`, `observacion`, `tratamiento`, `created_at`) VALUES
(1, 1, 'Juan Pérez Cotapos Echeverría', 'Administrador', 'Raul Mora Jimenez', '16800356-9', 170.00, 160.00, 'Tiene tos inflamación', 'No presenta observaciones', 'Tratamiento', '2026-04-24 15:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `horarios`
--

CREATE TABLE `horarios` (
  `id` int(11) NOT NULL,
  `horario` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `horarios`
--

INSERT INTO `horarios` (`id`, `horario`) VALUES
(1, '08:00 - 09:00'),
(2, '09:00 - 10:00'),
(3, '07:00 - 08:00'),
(8, '23-01'),
(9, '10:30 - 10:45'),
(10, '07-08'),
(11, '07-09');

-- --------------------------------------------------------

--
-- Table structure for table `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `rut` varchar(12) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(200) DEFAULT NULL,
  `fecha_nacimiento` date NOT NULL,
  `fonasa` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `sexo` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pacientes`
--

INSERT INTO `pacientes` (`id`, `rut`, `nombre`, `email`, `fecha_nacimiento`, `fonasa`, `created_at`, `updated_at`, `direccion`, `sexo`) VALUES
(1, '16800356-9', 'Raul Mora Jimenez', 'rmora@gmail.com', '1996-12-23', 1, '2021-11-18 20:48:13', '2021-11-18 20:48:13', NULL, NULL),
(2, '23028721-k', 'ALVAREZ', 'julio_santibandez@hotmail.com', '1987-09-18', 1, '2026-04-20 11:44:12', '2026-04-20 11:44:12', 'ddddd', '1'),
(3, '263399398', 'Perla', 'perla@gmail.com', '1985-08-14', 3, '2026-04-20 18:04:27', '2026-04-20 18:04:27', 'casa perla 15', '3'),
(4, '166943935', 'Guino Costa', 'julio_santibanez@hotmail.com', '2020-02-19', 3, '2026-04-21 08:48:03', '2026-04-21 08:48:03', 'df casa 20', '1'),
(5, '258993071', 'Armando Griezman', 'julio_santibssanez@hotmail.com', '1980-09-18', 2, '2026-04-21 10:03:33', '2026-04-21 10:03:33', 'casa 35', '3'),
(6, '79688570k', 'Médico paciente 1', 'joker@gmail.com', '1999-09-05', 3, '2026-04-21 17:14:01', '2026-04-21 17:14:01', 'uthfg rgh fhft htt    2124  21 2', '2'),
(7, '111111111', 'Paciente_1', 'aaaa@aaa.aa', '1900-01-01', 1, '2026-04-21 17:29:18', '2026-04-21 17:29:18', 'uthfg rgh fhft htt    2124  21 2', '1'),
(8, '111111138', 'Paciente_2', 'aaaa@aaa.aa', '1500-01-01', 1, '2026-04-21 17:30:55', '2026-04-21 17:30:55', 'uthfg rgh fhft htt    2124  21 2', '1'),
(9, '111111146', 'Paciente_3', 'aaaa@aaa.aa', '0900-01-01', 1, '2026-04-21 17:31:24', '2026-04-21 17:31:24', 'uthfg rgh fhft htt    2124  21 2', '4'),
(10, '111111154', 'Paciente_4', 'aaaa@aaa.aa', '0001-01-01', 2, '2026-04-21 17:31:46', '2026-04-21 17:31:46', 'uthfg rgh fhft htt    2124  21 2', '1');

-- --------------------------------------------------------

--
-- Table structure for table `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `activo` int(11) NOT NULL,
  `especialidad_id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `horario_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservas`
--

INSERT INTO `reservas` (`id`, `fecha`, `activo`, `especialidad_id`, `paciente_id`, `usuario_id`, `horario_id`, `created_at`, `updated_at`) VALUES
(2, '2026-04-22', 1, 2, 4, 1, 1, '2026-04-21 10:16:54', '2026-04-21 10:16:54'),
(5, '2026-04-16', 1, 4, 5, 1, 1, '2026-04-21 13:04:45', '2026-04-21 13:04:45'),
(10, '2026-04-21', 1, 2, 10, 1, 3, '2026-04-21 17:35:00', '2026-04-21 17:35:00');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'Supervisor'),
(3, 'Médico'),
(4, 'SuperAdmin');

-- --------------------------------------------------------

--
-- Table structure for table `telefonos`
--

CREATE TABLE `telefonos` (
  `id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `telefonoable_id` int(11) NOT NULL,
  `telefonoable_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `telefonos`
--

INSERT INTO `telefonos` (`id`, `numero`, `telefonoable_id`, `telefonoable_type`) VALUES
(3, 875632412, 1, 'Paciente'),
(4, 100000001, 1, 'Empleado'),
(5, 900000009, 4, 'Empleado'),
(6, 932415699, 6, 'Paciente');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `activo` int(11) NOT NULL,
  `empleado_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `clave`, `activo`, `empleado_id`, `created_at`, `updated_at`) VALUES
(1, '123456', 1, 1, '2021-11-04 20:57:11', '2026-04-21 13:38:47'),
(2, '123456', 1, 3, '2021-11-11 20:23:51', '2021-11-11 20:23:51'),
(3, '38de3dad70f7b7079fd60a4390450aa7fbf9ea02', 1, 2, '2021-11-11 20:40:05', '2021-11-11 20:40:05'),
(4, '00000000', 1, 4, '2026-04-23 16:56:49', '2026-04-23 16:56:49'),
(5, 'Javiera123', 1, 5, '2026-04-23 19:45:14', '2026-04-23 19:45:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rol_id` (`rol_id`),
  ADD KEY `especialidad_id` (`especialidad_id`);

--
-- Indexes for table `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ficha_paciente`
--
ALTER TABLE `ficha_paciente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Indexes for table `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `especialidad_id` (`especialidad_id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `horario_id` (`horario_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `telefonos`
--
ALTER TABLE `telefonos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `empleado_id` (`empleado_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ficha_paciente`
--
ALTER TABLE `ficha_paciente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=311;

--
-- AUTO_INCREMENT for table `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `telefonos`
--
ALTER TABLE `telefonos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `empleados_ibfk_2` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`);

--
-- Constraints for table `ficha_paciente`
--
ALTER TABLE `ficha_paciente`
  ADD CONSTRAINT `ficha_paciente_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`);

--
-- Constraints for table `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`),
  ADD CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`),
  ADD CONSTRAINT `reservas_ibfk_3` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `reservas_ibfk_4` FOREIGN KEY (`horario_id`) REFERENCES `horarios` (`id`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
