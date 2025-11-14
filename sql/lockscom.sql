-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2025 at 04:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lockscom`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `insertarCasilleros` ()   BEGIN
    DECLARE i INT DEFAULT 1;
    WHILE i<=100 DO
        INSERT INTO casillero (numLocker) VALUES (i);
        SET i=i+1;
    END WHILE;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `usuario` varchar(50) NOT NULL,
  `pwd` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`usuario`, `pwd`) VALUES
('adminESCOM', 'a1d5m1n_34');

-- --------------------------------------------------------

--
-- Table structure for table `alumno`
--

CREATE TABLE `alumno` (
  `boleta` varchar(10) NOT NULL,
  `tipoTramite` varchar(15) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido1` varchar(50) NOT NULL,
  `apellido2` varchar(50) DEFAULT NULL,
  `numTel` varchar(15) NOT NULL,
  `correo` varchar(50) DEFAULT NULL,
  `estatura` int(11) DEFAULT NULL,
  `usuario` varchar(50) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  `rutaCredencial` varchar(255) DEFAULT NULL,
  `rutaHorario` varchar(255) DEFAULT NULL,
  `rutaComprobantePago` varchar(255) DEFAULT NULL,
  `fechaRegistro` datetime NOT NULL DEFAULT current_timestamp(),
  `numLocker` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `casillero`
--

CREATE TABLE `casillero` (
  `numLocker` int(11) DEFAULT NULL,
  `estatus` enum('Disponible','No disponible') NOT NULL DEFAULT 'Disponible',
  `idLocker` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `casillero`
--

INSERT INTO `casillero` (`numLocker`, `estatus`, `idLocker`) VALUES
(1, 'Disponible', 1),
(2, 'Disponible', 2),
(3, 'Disponible', 3),
(4, 'Disponible', 4),
(5, 'Disponible', 5),
(6, 'Disponible', 6),
(7, 'Disponible', 7),
(8, 'Disponible', 8),
(9, 'Disponible', 9),
(10, 'Disponible', 10),
(11, 'Disponible', 11),
(12, 'Disponible', 12),
(13, 'Disponible', 13),
(14, 'Disponible', 14),
(15, 'Disponible', 15),
(16, 'Disponible', 16),
(17, 'Disponible', 17),
(18, 'Disponible', 18),
(19, 'Disponible', 19),
(20, 'Disponible', 20),
(21, 'Disponible', 21),
(22, 'Disponible', 22),
(23, 'Disponible', 23),
(24, 'Disponible', 24),
(25, 'Disponible', 25),
(26, 'Disponible', 26),
(27, 'Disponible', 27),
(28, 'Disponible', 28),
(29, 'Disponible', 29),
(30, 'Disponible', 30),
(31, 'Disponible', 31),
(32, 'Disponible', 32),
(33, 'Disponible', 33),
(34, 'Disponible', 34),
(35, 'Disponible', 35),
(36, 'Disponible', 36),
(37, 'Disponible', 37),
(38, 'Disponible', 38),
(39, 'Disponible', 39),
(40, 'Disponible', 40),
(41, 'Disponible', 41),
(42, 'Disponible', 42),
(43, 'Disponible', 43),
(44, 'Disponible', 44),
(45, 'Disponible', 45),
(46, 'Disponible', 46),
(47, 'Disponible', 47),
(48, 'Disponible', 48),
(49, 'Disponible', 49),
(50, 'Disponible', 50),
(51, 'Disponible', 51),
(52, 'Disponible', 52),
(53, 'Disponible', 53),
(54, 'Disponible', 54),
(55, 'Disponible', 55),
(56, 'Disponible', 56),
(57, 'Disponible', 57),
(58, 'Disponible', 58),
(59, 'Disponible', 59),
(60, 'Disponible', 60),
(61, 'Disponible', 61),
(62, 'Disponible', 62),
(63, 'Disponible', 63),
(64, 'Disponible', 64),
(65, 'Disponible', 65),
(66, 'Disponible', 66),
(67, 'Disponible', 67),
(68, 'Disponible', 68),
(69, 'Disponible', 69),
(70, 'Disponible', 70),
(71, 'Disponible', 71),
(72, 'Disponible', 72),
(73, 'Disponible', 73),
(74, 'Disponible', 74),
(75, 'Disponible', 75),
(76, 'Disponible', 76),
(77, 'Disponible', 77),
(78, 'Disponible', 78),
(79, 'Disponible', 79),
(80, 'Disponible', 80),
(81, 'Disponible', 81),
(82, 'Disponible', 82),
(83, 'Disponible', 83),
(84, 'Disponible', 84),
(85, 'Disponible', 85),
(86, 'Disponible', 86),
(87, 'Disponible', 87),
(88, 'Disponible', 88),
(89, 'Disponible', 89),
(90, 'Disponible', 90),
(91, 'Disponible', 91),
(92, 'Disponible', 92),
(93, 'Disponible', 93),
(94, 'Disponible', 94),
(95, 'Disponible', 95),
(96, 'Disponible', 96),
(97, 'Disponible', 97),
(98, 'Disponible', 98),
(99, 'Disponible', 99),
(100, 'Disponible', 100);

-- --------------------------------------------------------

--
-- Table structure for table `solicitud`
--

CREATE TABLE `solicitud` (
  `numSolicitud` int(11) NOT NULL,
  `alumno` varchar(10) NOT NULL,
  `tipoTramite` enum('primeraVez','renovacion') NOT NULL,
  `locker` int(11) DEFAULT NULL,
  `estatus` enum('Pendiente','Asignado','Lista de espera') NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`usuario`);

--
-- Indexes for table `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`boleta`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `alumno_ibfk_1` (`numLocker`);

--
-- Indexes for table `casillero`
--
ALTER TABLE `casillero`
  ADD PRIMARY KEY (`idLocker`),
  ADD UNIQUE KEY `numLocker` (`numLocker`);

--
-- Indexes for table `solicitud`
--
ALTER TABLE `solicitud`
  ADD PRIMARY KEY (`numSolicitud`),
  ADD KEY `locker` (`locker`),
  ADD KEY `solicitud_ibfk_2` (`alumno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `casillero`
--
ALTER TABLE `casillero`
  MODIFY `idLocker` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `solicitud`
--
ALTER TABLE `solicitud`
  MODIFY `numSolicitud` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `solicitud`
--
ALTER TABLE `solicitud`
  ADD CONSTRAINT `solicitud_ibfk_1` FOREIGN KEY (`alumno`) REFERENCES `alumno` (`boleta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
