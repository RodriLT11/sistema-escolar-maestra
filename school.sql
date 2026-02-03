-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 03-02-2026 a las 01:34:28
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
-- Base de datos: `school`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `exit_evidence`
--

CREATE TABLE `exit_evidence` (
  `id` int(11) NOT NULL,
  `exit_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `justified_exits`
--

CREATE TABLE `justified_exits` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `exit_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `authorized_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `justified_exits`
--

INSERT INTO `justified_exits` (`id`, `student_id`, `exit_date`, `reason`, `authorized_by`, `created_at`) VALUES
(1, 2, '2026-01-23', 'malestar', 'rodriguez', '2026-01-24 23:01:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `condition_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `doctor_name` varchar(100) DEFAULT NULL,
  `doctor_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `medical_records`
--

INSERT INTO `medical_records` (`id`, `student_id`, `condition_name`, `description`, `allergies`, `medications`, `doctor_name`, `doctor_phone`, `created_at`) VALUES
(1, 2, 'Asma', 'asma', 'ninguna', 'inhalador', 'pedro', '9876543', '2026-01-24 23:06:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `students`
--

INSERT INTO `students` (`id`, `full_name`, `grade`, `birth_date`, `address`, `created_at`) VALUES
(2, 'student 3', '1', '2026-01-24', 'sierra', '2026-01-24 22:25:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `student_contacts`
--

CREATE TABLE `student_contacts` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `is_emergency` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `student_contacts`
--

INSERT INTO `student_contacts` (`id`, `student_id`, `name`, `relationship`, `phone`, `is_emergency`, `created_at`) VALUES
(1, 2, 'juan perez', 'padre', '83113334455', 1, '2026-01-24 22:25:59');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `exit_evidence`
--
ALTER TABLE `exit_evidence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evidence_exit` (`exit_id`);

--
-- Indices de la tabla `justified_exits`
--
ALTER TABLE `justified_exits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_exits_student` (`student_id`);

--
-- Indices de la tabla `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_medical_student` (`student_id`);

--
-- Indices de la tabla `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `student_contacts`
--
ALTER TABLE `student_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_contacts_student` (`student_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `exit_evidence`
--
ALTER TABLE `exit_evidence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `justified_exits`
--
ALTER TABLE `justified_exits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `student_contacts`
--
ALTER TABLE `student_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `exit_evidence`
--
ALTER TABLE `exit_evidence`
  ADD CONSTRAINT `fk_evidence_exit` FOREIGN KEY (`exit_id`) REFERENCES `justified_exits` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `justified_exits`
--
ALTER TABLE `justified_exits`
  ADD CONSTRAINT `fk_exits_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `fk_medical_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `student_contacts`
--
ALTER TABLE `student_contacts`
  ADD CONSTRAINT `fk_contacts_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
