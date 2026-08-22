-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2026 at 04:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `colegio`
--

-- --------------------------------------------------------

--
-- Table structure for table `alumnos`
--

CREATE TABLE `alumnos` (
  `id_alu` int(11) NOT NULL,
  `id_gpo` int(11) DEFAULT NULL,
  `nombre_alu` varchar(60) DEFAULT NULL,
  `apellidos_alu` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `alumnos`
--

INSERT INTO `alumnos` (`id_alu`, `id_gpo`, `nombre_alu`, `apellidos_alu`) VALUES
(1, 1, 'Juan', 'Perez'),
(2, 1, 'Maria', 'Lopez'),
(3, 2, 'Carlos', 'Hernandez'),
(4, 2, 'Ana', 'Martinez'),
(5, 3, 'Luis', 'Gomez'),
(6, 3, 'Sofia', 'Ramirez'),
(7, 4, 'Diego', 'Torres'),
(8, 4, 'Valeria', 'Flores'),
(9, 5, 'Mateo', 'Sanchez'),
(10, 5, 'Camila', 'Morales'),
(11, 6, 'Manuel', 'Gama Ortega'),
(12, 6, 'Carolina', 'Hernandez Cabello'),
(13, 6, 'Hector', 'Hernandez Zepeda');

-- --------------------------------------------------------

--
-- Table structure for table `grupo`
--

CREATE TABLE `grupo` (
  `id_gpo` int(11) NOT NULL,
  `id_usu` int(11) DEFAULT NULL,
  `grupo_gpo` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `grupo`
--

INSERT INTO `grupo` (`id_gpo`, `id_usu`, `grupo_gpo`) VALUES
(1, 3, 'A'),
(2, 4, 'B'),
(3, 5, 'C'),
(4, 6, 'D'),
(5, 7, 'E'),
(6, 9, 'F'),
(7, 10, 'G'),
(8, 3, 'H'),
(9, 3, 'I');

-- --------------------------------------------------------

--
-- Table structure for table `personal`
--

CREATE TABLE `personal` (
  `id` int(11) NOT NULL,
  `id_usu` int(11) NOT NULL,
  `maestra` varchar(60) NOT NULL,
  `correo` varchar(60) NOT NULL,
  `cel` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `personal`
--

INSERT INTO `personal` (`id`, `id_usu`, `maestra`, `correo`, `cel`) VALUES
(6, 3, 'Erika Vargas', 'erika@gmail.com', '6567895643'),
(7, 3, 'Erika Vargas', 'erika@gmail.com', '6561111111'),
(8, 4, 'Yeimi Karina', 'yeimi@hotmail.com', '6562222222'),
(9, 5, 'Laura Lopez', 'laura@gmail.com', '6563333333'),
(10, 6, 'Sandra Ruiz', 'sandra@gmail.com', '6564444444'),
(11, 7, 'Patricia Soto', 'paty@gmail.com', '6565555555'),
(12, 3, 'Monica Reyes', 'monica@gmail.com', '6566666666'),
(13, 4, 'Daniela Perez', 'daniela@gmail.com', '6567777777'),
(14, 5, 'Claudia Ramos', 'claudia@gmail.com', '6568888888'),
(15, 6, 'Alejandra Cruz', 'ale@gmail.com', '6569999999'),
(16, 7, 'Fernanda Diaz', 'fer@gmail.com', '6561010101'),
(17, 9, 'Paola Dominguez Galaviz', 'paola@gmail.com', '6561234567'),
(18, 10, 'Margarita Roa Benitez', 'mago@gmail.com', '6562233441'),
(19, 3, 'Benito Perez', 'benitop3r3z@gmail.com', '6563751700'),
(20, 4, 'Fernando Gutierrez', 'Fergu@hotmail.com', '6568887543'),
(21, 7, 'Galicia Herandez', 'gal123@gmail.com', '6561234567');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usu` int(11) NOT NULL,
  `usuario_usu` varchar(32) DEFAULT NULL,
  `password_usu` varchar(32) DEFAULT NULL,
  `rol` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usu`, `usuario_usu`, `password_usu`, `rol`) VALUES
(3, 'admin', '1234', 'director'),
(4, 'admin1', '1234', 'director'),
(5, 'admin2', '1234', 'subdirector'),
(6, 'maestra1', '1234', 'docente'),
(7, 'maestra2', '1234', 'docente'),
(8, 'maestra3', '1234', 'docente'),
(9, 'pao', '1234', 'docente'),
(10, 'mago', '1234', 'docente');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id_alu`),
  ADD KEY `id_gpo` (`id_gpo`);

--
-- Indexes for table `grupo`
--
ALTER TABLE `grupo`
  ADD PRIMARY KEY (`id_gpo`),
  ADD KEY `id_usu` (`id_usu`);

--
-- Indexes for table `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usu` (`id_usu`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usu`),
  ADD KEY `usuario_usu` (`usuario_usu`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id_alu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `grupo`
--
ALTER TABLE `grupo`
  MODIFY `id_gpo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal`
--
ALTER TABLE `personal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alumnos`
--
ALTER TABLE `alumnos`
  ADD CONSTRAINT `alumnos_ibfk_1` FOREIGN KEY (`id_gpo`) REFERENCES `grupo` (`id_gpo`) ON UPDATE CASCADE;

--
-- Constraints for table `grupo`
--
ALTER TABLE `grupo`
  ADD CONSTRAINT `grupo_ibfk_1` FOREIGN KEY (`id_usu`) REFERENCES `usuarios` (`id_usu`) ON UPDATE CASCADE;

--
-- Constraints for table `personal`
--
ALTER TABLE `personal`
  ADD CONSTRAINT `personal_ibfk_1` FOREIGN KEY (`id_usu`) REFERENCES `usuarios` (`id_usu`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
