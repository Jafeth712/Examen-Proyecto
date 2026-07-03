-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jul 03, 2026 at 09:04 PM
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
-- Database: `registrobancario`
--

-- --------------------------------------------------------

--
-- Table structure for table `cliente`
--

CREATE TABLE `cliente` (
  `ID_cliente` int(11) NOT NULL,
  `Nombre` varchar(32) NOT NULL,
  `ApellidoMat` varchar(32) NOT NULL,
  `ApellidoPat` varchar(32) NOT NULL,
  `NumTelefono` varchar(32) NOT NULL,
  `Estado` varchar(32) NOT NULL,
  `Direccion` varchar(64) NOT NULL,
  `ID_cuenta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cliente`
--

INSERT INTO `cliente` (`ID_cliente`, `Nombre`, `ApellidoMat`, `ApellidoPat`, `NumTelefono`, `Estado`, `Direccion`, `ID_cuenta`) VALUES
(1, 'Angel', 'Diaz', 'Castillo', '4491109897', 'Aguascalientes', 'Jesus Teran #101', 11),
(9, 'Jafeth', 'Rico', 'Diaz', '4491109898', 'Oaxaca', 'Avenida Parota #112', 12),
(11, 'Carlos', 'Galvan', 'Padilla', '4491109899', 'Tijuana', 'Calle la glorieta #303', 13),
(15, 'Steven', 'Rose', 'Universe', '4491178819', 'Sinaloa', 'Via Lactea #111', 19),
(22, 'Alvaro', 'Gamino', 'Diaz', '4495049319', 'Aguascalientes', 'Retorno Uxmal #191', 13),
(23, 'Jonathan', 'Ruvalcava', 'Gonzalez', '4491119319', 'Sonora', 'Regio Loco #222', 19);

-- --------------------------------------------------------

--
-- Table structure for table `cuenta`
--

CREATE TABLE `cuenta` (
  `ID_cuenta` int(11) NOT NULL,
  `CantDinero` float NOT NULL,
  `ID_estatus` int(11) NOT NULL,
  `Tipo_cuenta` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cuenta`
--

INSERT INTO `cuenta` (`ID_cuenta`, `CantDinero`, `ID_estatus`, `Tipo_cuenta`) VALUES
(11, 500, 3, 'Credito'),
(12, 15000, 4, 'Debito'),
(13, 1150, 1, 'Debito'),
(19, 100, 2, 'Credito');

-- --------------------------------------------------------

--
-- Table structure for table `estatus`
--

CREATE TABLE `estatus` (
  `ID_estatus` int(11) NOT NULL,
  `NomEstatus` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `estatus`
--

INSERT INTO `estatus` (`ID_estatus`, `NomEstatus`) VALUES
(1, 'Autorizada'),
(2, 'Registrada'),
(3, 'Liquidada'),
(4, 'Recibida');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`ID_cliente`),
  ADD UNIQUE KEY `ID_cliente` (`ID_cliente`,`ID_cuenta`),
  ADD KEY `cliente_cuenta` (`ID_cuenta`);

--
-- Indexes for table `cuenta`
--
ALTER TABLE `cuenta`
  ADD PRIMARY KEY (`ID_cuenta`);

--
-- Indexes for table `estatus`
--
ALTER TABLE `estatus`
  ADD PRIMARY KEY (`ID_estatus`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cliente`
--
ALTER TABLE `cliente`
  MODIFY `ID_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `cuenta`
--
ALTER TABLE `cuenta`
  MODIFY `ID_cuenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `estatus`
--
ALTER TABLE `estatus`
  MODIFY `ID_estatus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cliente`
--
ALTER TABLE `cliente`
  ADD CONSTRAINT `cliente_cuenta` FOREIGN KEY (`ID_cuenta`) REFERENCES `cuenta` (`ID_cuenta`) ON DELETE CASCADE;

--
-- Constraints for table `cuenta`
--
ALTER TABLE `cuenta`
  ADD CONSTRAINT `cuenta_estatus` FOREIGN KEY (`ID_estatus`) REFERENCES `estatus` (`ID_estatus`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
