-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 25-10-2025 a las 23:33:02
-- Versión del servidor: 11.8.3-MariaDB-log
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Base de datos: `u923427786_AkorE`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bissi_content`
--

CREATE TABLE `bissi_content` (
  `index` int(11) DEFAULT NULL,
  `PAIS` text DEFAULT NULL,
  `CUADRO` text DEFAULT NULL,
  `CONCEPTO` text DEFAULT NULL,
  `SUBCONCEPTO` text DEFAULT NULL,
  `CONTENIDO` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bissi_content`
--

INSERT INTO `bissi_content` (`index`, `PAIS`, `CUADRO`, `CONCEPTO`, `SUBCONCEPTO`, `CONTENIDO`) VALUES
(0, 'Costa Rica', 'Organización', 'Asistencia Sanitaria', 'Ministerio o Departamento de dirección o tutela', 'Ministerio de Salud Pública.'),
(1, 'Costa Rica', 'Organización', 'Asistencia Sanitaria', 'Organismos gestores públicos', 'Caja Costarricense de Seguro Social (CCSS)'),
(2, 'Costa Rica', 'Organización', 'Asistencia Sanitaria', 'Organismos privados', 'En caso de falta de personal o dificultades para conceder atención en las inhalaciones públicas, se puede acceder a consultorios, clínicas y hospitales privados, con reconocimiento parcial del coste, en algunos casos'),
(3, 'Costa Rica', 'Organización', 'Asistencia Sanitaria', 'Requisitos para la actuación en la gestión de las prestaciones', 'Los profesionales de la salud, para ejercer en sus consultorios privados, requieren estar incorporados al Colegio Profesional respectivo.'),
(4, 'Costa Rica', 'Organización', 'Vejez', 'Ministerio o Departamento de dirección o tutela', 'Caja Costarricense de Seguro Social (CCSS)'),
(5, 'Costa Rica', 'Organización', 'Vejez', 'Organismos gestores públicos', 'Caja Costarricense de Seguro Social (CCSS), a través de la Gerencia de Pensiones, que administra el Seguro de Invalidez, Vejez y Muerte (IVM).<br>Junta Administrativa del Fondo de Jubilaciones y Pensiones del Poder Judicial, que administra el Régimen de Pensiones y Jubilaciones del Poder Judicial.<br>Junta de Pensiones y Jubilaciones del Magisterio Nacional (JUPEMA), a través de la Dirección Ejecutiva que administra el Régimen de Capitalización Colectiva.<br>Instituto Nacional de Seguros, a través de una Junta Administrativa nombrada para que administre el Fondo de Pensiones y Jubilaciones del Benemérito Cuerpo de Bomberos.<br>Dirección Nacional de Pensiones del Ministerio de Trabajo y Seguridad Social que administra los regímenes de pensiones con cargo al presupuesto nacional.'),
(6, 'Costa Rica', 'Organización', 'Vejez', 'Organismos privados', 'Operadoras de pensiones complementarias'),
(7, 'Costa Rica', 'Organización', 'Vejez', 'Requisitos para la actuación en la gestión de las prestaciones', 'Cumplir los requisitos establecidos en cada una de las leyes de creación de los regímenes especiales de pensiones.'),
(8, 'Costa Rica', 'Organización', 'Prestaciones monetarias por enfermedad', 'Ministerio o Departamento de dirección o tutela', 'Ministerio de Salud Pública'),
(9, 'Costa Rica', 'Organización', 'Prestaciones monetarias por enfermedad', 'Organismos gestores públicos', 'Caja Costarricense de Seguro Social (CCSS)<br>Instituto Nacional de Seguros (INS)'),
(10, 'Costa Rica', 'Organización', 'Prestaciones monetarias por enfermedad', 'Organismos privados', 'Operadoras de Pensiones Complementarias (OPC)');


--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bissi_content`
--
ALTER TABLE `bissi_content`
  ADD KEY `ix_bissi_content_index` (`index`);
COMMIT;
