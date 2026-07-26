/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: proteccion_civil
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `Control_vacaciones`
--

DROP TABLE IF EXISTS `Control_vacaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Control_vacaciones` (
  `id_control` int(11) NOT NULL AUTO_INCREMENT,
  `cedula_funcionario` varchar(20) DEFAULT NULL,
  `anos_servicio` int(11) DEFAULT NULL,
  `dias_totales_disponibles` int(11) DEFAULT NULL,
  `dias_disfrutados` int(11) DEFAULT NULL,
  `dias_restantes` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_control`),
  KEY `cedula_funcionario` (`cedula_funcionario`),
  CONSTRAINT `Control_vacaciones_ibfk_1` FOREIGN KEY (`cedula_funcionario`) REFERENCES `Funcionarios` (`cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Control_vacaciones`
--

LOCK TABLES `Control_vacaciones` WRITE;
/*!40000 ALTER TABLE `Control_vacaciones` DISABLE KEYS */;
INSERT INTO `Control_vacaciones` VALUES
(1,'12345678',NULL,16,NULL,NULL);
/*!40000 ALTER TABLE `Control_vacaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Departamentos`
--

DROP TABLE IF EXISTS `Departamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Departamentos` (
  `id_departamento` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_departamento` varchar(100) NOT NULL,
  PRIMARY KEY (`id_departamento`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Departamentos`
--

LOCK TABLES `Departamentos` WRITE;
/*!40000 ALTER TABLE `Departamentos` DISABLE KEYS */;
INSERT INTO `Departamentos` VALUES
(1,'Recursos Humanos'),
(2,'Operaciones'),
(3,'Logística');
/*!40000 ALTER TABLE `Departamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Funcionarios`
--

DROP TABLE IF EXISTS `Funcionarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Funcionarios` (
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `apellido` varchar(50) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `id_departamento` int(11) DEFAULT NULL,
  `contrasena` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`cedula`),
  KEY `id_departamento` (`id_departamento`),
  CONSTRAINT `Funcionarios_ibfk_1` FOREIGN KEY (`id_departamento`) REFERENCES `Departamentos` (`id_departamento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Funcionarios`
--

LOCK TABLES `Funcionarios` WRITE;
/*!40000 ALTER TABLE `Funcionarios` DISABLE KEYS */;
INSERT INTO `Funcionarios` VALUES
('12345678','Juan','Perez','2020-01-01',1,'1234');
/*!40000 ALTER TABLE `Funcionarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Usuarios`
--

DROP TABLE IF EXISTS `Usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `Usuarios` (
  `id_usuario` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `contrasena` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  `id_departamento` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `usuario` (`usuario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Usuarios`
--

LOCK TABLES `Usuarios` WRITE;
/*!40000 ALTER TABLE `Usuarios` DISABLE KEYS */;
INSERT INTO `Usuarios` VALUES
(4,'noris','gil','norisgil','martes07','noris@gmail.com','Operaciones',NULL);
/*!40000 ALTER TABLE `Usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `administradores`
--

DROP TABLE IF EXISTS `administradores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `administradores` (
  `id` int(11) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `nombre_completo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `administradores`
--

LOCK TABLES `administradores` WRITE;
/*!40000 ALTER TABLE `administradores` DISABLE KEYS */;
INSERT INTO `administradores` VALUES
(1,'admin','admin123','Administrador Principal');
/*!40000 ALTER TABLE `administradores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `constancias_emitidas`
--

DROP TABLE IF EXISTS `constancias_emitidas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `constancias_emitidas` (
  `id_constancia` int(11) NOT NULL AUTO_INCREMENT,
  `cedula_funcionario` varchar(20) DEFAULT NULL,
  `fecha_emision` date DEFAULT NULL,
  `motivo` varchar(100) DEFAULT NULL,
  `codigo_verificacion` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_constancia`),
  KEY `cedula_funcionario` (`cedula_funcionario`),
  CONSTRAINT `constancias_emitidas_ibfk_1` FOREIGN KEY (`cedula_funcionario`) REFERENCES `Funcionarios` (`cedula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `constancias_emitidas`
--

LOCK TABLES `constancias_emitidas` WRITE;
/*!40000 ALTER TABLE `constancias_emitidas` DISABLE KEYS */;
/*!40000 ALTER TABLE `constancias_emitidas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peticiones_vacaciones`
--

DROP TABLE IF EXISTS `peticiones_vacaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `peticiones_vacaciones` (
  `id_peticion` int(11) NOT NULL AUTO_INCREMENT,
  `cedula_funcionario` varchar(20) DEFAULT NULL,
  `fecha_solicitud` date DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado_peticion` varchar(50) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`id_peticion`),
  KEY `cedula_funcionario` (`cedula_funcionario`),
  CONSTRAINT `peticiones_vacaciones_ibfk_1` FOREIGN KEY (`cedula_funcionario`) REFERENCES `Funcionarios` (`cedula`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peticiones_vacaciones`
--

LOCK TABLES `peticiones_vacaciones` WRITE;
/*!40000 ALTER TABLE `peticiones_vacaciones` DISABLE KEYS */;
INSERT INTO `peticiones_vacaciones` VALUES
(1,'12345678','2026-07-06','2026-07-13','2026-07-16','Pendiente','voy a rescatar gente en la guaira '),
(2,'12345678','2026-07-06','2026-07-10','2026-07-14','Pendiente','tengo q jugar el clash royale'),
(3,'12345678','2026-07-06','2026-07-15','2026-07-16','Pendiente','vagancia'),
(4,'12345678','2026-07-06','2026-07-07','2026-07-10','Pendiente','estoy enfemro'),
(5,'12345678','2026-07-07','2026-07-07','2026-07-10','Pendiente','tengo que bañar a mi perro'),
(6,'12345678','2026-07-08','2026-07-08','2026-07-13','Pendiente','voy a canada haber los cuartos de final'),
(7,'12345678','2026-07-08','2026-07-08','2026-07-10','Pendiente','voy haber el mundial'),
(8,'12345678','2026-07-08','2026-07-09','2026-07-14','Pendiente','se enfermo mi abuela');
/*!40000 ALTER TABLE `peticiones_vacaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'proteccion_civil'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-25 18:33:09
