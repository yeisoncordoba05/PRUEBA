-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-02-2020 a las 21:22:57
-- Versión del servidor: 5.6.17
-- Versión de PHP: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `usuarios_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE IF NOT EXISTS `usuarioss` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `cat` varchar(55) DEFAULT NULL,
  `grado` int(12) DEFAULT NULL,
  `blqa` int(1) DEFAULT NULL,
  `gpo` varchar(30) DEFAULT NULL,
  `linea` varchar(40) DEFAULT NULL,
  `nest` int(10) DEFAULT NULL,
  `cdcu` varchar(200) DEFAULT NULL,
  `ncu` varchar(50) DEFAULT NULL,
  `cre` int(6) DEFAULT NULL,
  `docen` varchar(50) DEFAULT NULL,
  `tip` varchar(50) DEFAULT NULL,
  `ap` varchar(10) DEFAULT NULL,
   `niv` varchar(20) DEFAULT NULL,
   `doc` varchar(30) DEFAULT NULL,
   `nombre` varchar(50) DEFAULT NULL,
   `dir` varchar(20) DEFAULT NULL,
   `pro` varchar(20) DEFAULT NULL,
   `tel` varchar(20) DEFAULT NULL,
   `se` varchar(20) DEFAULT NULL,
   `hi` varchar(20) DEFAULT NULL,
   `hf` varchar(20) DEFAULT NULL,
   `nh` int(6) DEFAULT NULL,
   `val` int(40) DEFAULT NULL,
   `fop` varchar(20) DEFAULT NULL,
   `nop` varchar(20) DEFAULT NULL,
   `ncon` varchar(20) DEFAULT NULL,

  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1002 ;

--
-- Volcado de datos para la tabla `usuarioss`
--

INSERT INTO `usuarios` (`user_id`, `cat`, `grado`, `blqa`, `gpo`, `linea`, `nest`,  `cdcu`, `ncu`, `cre`, `docen`, `tip`, `ap`, `niv`, `doc`, `nombre`, `dir`, `pro`, `tel`, `se`, `hi`, `hf`, `nh`, `val`, `fop`, `nop`, `ncon`) VALUES
(17, 'mstephan', 'Miller', 'Stephan', 'Male', 'aaa', 1);
INSERT INTO `usuarioss` (`user_id`, `cat`, `grado`, `blqa`, `gpo`, `linea`, `nest`, `cdcu`, `ncu`, `cre`, `docen`, `tip`, `ap`, `niv`, `doc`, `nombre`, `dir`, `pro`, `tel`, `se`, `hi`, `hf`, `nh`, `val`, `fop`, `nop`, `ncon`) VALUES
(18, 'jperez', 'Jorge', 'Perez', 'Masculino', 'sss', 1);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
