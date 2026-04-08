-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: localhost    Database: mimuelle
-- ------------------------------------------------------
-- Server version	8.0.40

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cargas`
--

DROP TABLE IF EXISTS `cargas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cargas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tienda_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `hora_necesaria` time NOT NULL,
  `tipo_pedido` enum('pedido_p','pedido_normal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pedido_normal',
  `estado` enum('pendiente','en_proceso','completada','con_incidencia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `fecha` date NOT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cargas_tienda_id_foreign` (`tienda_id`),
  KEY `cargas_user_id_foreign` (`user_id`),
  CONSTRAINT `cargas_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cargas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cargas`
--

LOCK TABLES `cargas` WRITE;
/*!40000 ALTER TABLE `cargas` DISABLE KEYS */;
INSERT INTO `cargas` VALUES (1,5,22,'13:30:00','pedido_normal','completada','2026-04-08','Cuanto antes mejor','2026-04-08 07:34:58','2026-04-08 12:48:26'),(2,4,22,'11:35:00','pedido_p','completada','2026-04-08','problemas asegurados','2026-04-08 07:35:45','2026-04-08 12:42:51'),(3,8,22,'12:00:00','pedido_normal','completada','2026-04-08','prueba 1','2026-04-08 08:14:54','2026-04-08 12:45:05'),(4,7,1,'12:35:00','pedido_p','completada','2026-04-08','pruebaaaa23','2026-04-08 08:36:30','2026-04-08 12:45:16'),(5,1,22,'11:30:00','pedido_p','completada','2026-04-08','carga leganes','2026-04-08 09:03:16','2026-04-08 12:42:37');
/*!40000 ALTER TABLE `cargas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `incidencias`
--

DROP TABLE IF EXISTS `incidencias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `incidencias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `carga_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `tipo` enum('carga_mal','carga_volcada','falta_algo','otro') COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('abierta','revisada','resuelta') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'abierta',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incidencias_carga_id_foreign` (`carga_id`),
  KEY `incidencias_user_id_foreign` (`user_id`),
  CONSTRAINT `incidencias_carga_id_foreign` FOREIGN KEY (`carga_id`) REFERENCES `cargas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `incidencias_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `incidencias`
--

LOCK TABLES `incidencias` WRITE;
/*!40000 ALTER TABLE `incidencias` DISABLE KEYS */;
INSERT INTO `incidencias` VALUES (1,2,1,'carga_volcada','carga volcada y rota','revisada','2026-04-08 09:02:17','2026-04-08 12:14:27'),(2,5,22,'carga_volcada','caraga volcada otrea vez','revisada','2026-04-08 09:03:35','2026-04-08 12:14:22');
/*!40000 ALTER TABLE `incidencias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_04_01_142648_create_tiendas_table',1),(5,'2026_04_01_142656_create_cargas_table',1),(6,'2026_04_01_142704_create_incidencias_table',1),(7,'2026_04_01_142712_create_pizarra_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pizarra`
--

DROP TABLE IF EXISTS `pizarra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pizarra` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `colaborador_id` bigint unsigned NOT NULL,
  `fecha` date NOT NULL,
  `turno` enum('manana','tarde') COLLATE utf8mb4_unicode_ci NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `tarea` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pizarra_colaborador_id_foreign` (`colaborador_id`),
  KEY `pizarra_fecha_turno_index` (`fecha`,`turno`),
  CONSTRAINT `pizarra_colaborador_id_foreign` FOREIGN KEY (`colaborador_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pizarra`
--

LOCK TABLES `pizarra` WRITE;
/*!40000 ALTER TABLE `pizarra` DISABLE KEYS */;
INSERT INTO `pizarra` VALUES (17,21,'2026-04-08','tarde','14:30:00','15:00:00','Devoluciones','2026-04-08 12:06:29','2026-04-08 12:06:29'),(18,21,'2026-04-08','tarde','15:00:00','15:30:00','Devoluciones','2026-04-08 12:06:29','2026-04-08 12:06:29'),(19,21,'2026-04-08','tarde','15:30:00','16:00:00','Transito','2026-04-08 12:06:29','2026-04-08 12:06:29'),(20,21,'2026-04-08','tarde','16:00:00','16:30:00','Transito','2026-04-08 12:06:29','2026-04-08 12:06:29'),(21,21,'2026-04-08','tarde','16:30:00','17:00:00','Transito','2026-04-08 12:06:29','2026-04-08 12:06:29'),(22,21,'2026-04-08','tarde','17:00:00','17:30:00','Transito','2026-04-08 12:06:29','2026-04-08 12:06:29'),(23,21,'2026-04-08','tarde','17:30:00','18:00:00','N20','2026-04-08 12:06:29','2026-04-08 12:06:29'),(24,21,'2026-04-08','tarde','18:00:00','18:30:00','N20','2026-04-08 12:06:29','2026-04-08 12:06:29'),(25,21,'2026-04-08','tarde','18:30:00','19:00:00','Ofi','2026-04-08 12:06:29','2026-04-08 12:06:29'),(26,21,'2026-04-08','tarde','19:00:00','19:30:00','Ofi','2026-04-08 12:06:29','2026-04-08 12:06:29'),(27,21,'2026-04-08','tarde','19:30:00','20:00:00','Pausa','2026-04-08 12:06:29','2026-04-08 12:06:29'),(28,21,'2026-04-08','tarde','20:00:00','20:30:00','Alcorcón','2026-04-08 12:06:29','2026-04-08 12:06:29'),(29,21,'2026-04-08','tarde','20:30:00','21:00:00','Alcorcón','2026-04-08 12:06:29','2026-04-08 12:06:29'),(30,21,'2026-04-08','tarde','21:00:00','21:30:00','San Sebastián de los Reyes','2026-04-08 12:06:29','2026-04-08 12:06:29'),(31,21,'2026-04-08','tarde','21:30:00','22:00:00','San Sebastián de los Reyes','2026-04-08 12:06:29','2026-04-08 12:06:29'),(32,19,'2026-04-08','tarde','14:00:00','14:30:00','Lanzadera','2026-04-08 12:12:12','2026-04-08 12:12:12'),(33,19,'2026-04-08','tarde','14:30:00','15:00:00','Ofi','2026-04-08 12:12:12','2026-04-08 12:12:12'),(34,19,'2026-04-08','tarde','15:00:00','15:30:00','Piezas','2026-04-08 12:12:12','2026-04-08 12:12:12'),(35,19,'2026-04-08','tarde','15:30:00','16:00:00','Transito','2026-04-08 12:12:12','2026-04-08 12:12:12'),(36,19,'2026-04-08','tarde','16:00:00','16:30:00','Devoluciones','2026-04-08 12:12:12','2026-04-08 12:12:12'),(37,19,'2026-04-08','tarde','16:30:00','17:00:00','Devoluciones','2026-04-08 12:12:12','2026-04-08 12:12:12'),(38,19,'2026-04-08','tarde','17:00:00','17:30:00','Collado','2026-04-08 12:12:12','2026-04-08 12:12:12'),(39,19,'2026-04-08','tarde','17:30:00','18:00:00','Leganés','2026-04-08 12:12:12','2026-04-08 12:12:12'),(40,19,'2026-04-08','tarde','18:00:00','18:30:00','Alcobendas','2026-04-08 12:12:12','2026-04-08 12:12:12'),(41,19,'2026-04-08','tarde','18:30:00','19:00:00','Alcorcón','2026-04-08 12:12:12','2026-04-08 12:12:12'),(42,19,'2026-04-08','tarde','19:00:00','19:30:00','Pausa','2026-04-08 12:12:12','2026-04-08 12:12:12'),(43,19,'2026-04-08','tarde','19:30:00','20:00:00','Transito','2026-04-08 12:12:12','2026-04-08 12:12:12'),(44,19,'2026-04-08','tarde','20:00:00','20:30:00','Lanzadera','2026-04-08 12:12:12','2026-04-08 12:12:12'),(45,19,'2026-04-08','tarde','20:30:00','21:00:00','Lanzadera','2026-04-08 12:12:12','2026-04-08 12:12:12'),(46,19,'2026-04-08','tarde','21:00:00','21:30:00','N20','2026-04-08 12:12:12','2026-04-08 12:12:12'),(47,19,'2026-04-08','tarde','21:30:00','22:00:00','Ofi','2026-04-08 12:12:12','2026-04-08 12:12:12');
/*!40000 ALTER TABLE `pizarra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('U24KruUdD2226S59ojLCNyIrlrDqEHYGz0V1JJ8p',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ3TFV3N3BpaG5Rbm9pUnNKa3dkcjd3bVpFRmp4Mm84R0t3TWQxd1J5IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1775660626);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tiendas`
--

DROP TABLE IF EXISTS `tiendas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tiendas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiendas`
--

LOCK TABLES `tiendas` WRITE;
/*!40000 ALTER TABLE `tiendas` DISABLE KEYS */;
INSERT INTO `tiendas` VALUES (1,'Leganés',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(2,'Xanadú',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(3,'Collado',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(4,'Alcorcón',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(5,'Alcobendas',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(6,'San Sebastián de los Reyes',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(7,'Granada',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(8,'La Zenia',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(9,'Huercal',1,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(10,'Vícar',1,'2026-04-01 13:08:42','2026-04-01 13:08:42');
/*!40000 ALTER TABLE `tiendas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','colaborador_muelle','trabajador_tienda') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'colaborador_muelle',
  `tienda` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Iván Naranjo','ivan@mimuelle.com','$2y$12$4GtgyFHGyV2lDdo7XDQ67eUREKxGMNRovLBu6./.UIKd9O6bWnpG6','admin',NULL,1,NULL,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(2,'Carlos Martínez López','carlos.martinez@mimuelle.com','$2y$12$.hgZXh3LISd2RyU/tftUqeCDqyDlFUdjyQcII2DSs7kUeD8qaZ.Gu','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(3,'Pedro García Sánchez','pedro.garcia@mimuelle.com','$2y$12$Na7ZU/rzIL.wt6PSAqqWceJIl9jwz7PU9N3sh73UW9Kg9Ke4mBLQK','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(4,'Luis Rodríguez Pérez','luis.rodriguez@mimuelle.com','$2y$12$JEyG93wv6YnawiIM5jvYGOtHUQoSv5y6VijNgcHprF5VSeHbsujX.','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:42','2026-04-01 13:08:42'),(5,'Miguel Fernández Torres','miguel.fernandez@mimuelle.com','$2y$12$9aZxpXaEO8Fo0m4w6XaCOOuCIpDxN6kpyovtMx6y8qGvSVzdE3c16','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:43','2026-04-01 13:08:43'),(6,'Antonio González Ruiz','antonio.gonzalez@mimuelle.com','$2y$12$KVj2duxy5FoZ9/587H0LA.fWcdF0Vi35QqGrTpV9eKvAjdJZDR2yS','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:43','2026-04-01 13:08:43'),(7,'Javier López Díaz','javier.lopez@mimuelle.com','$2y$12$vAASGkR1c.uQCwiOsMi5SOJimVaG55EIxsRU34W94mc4TpEyNhpiu','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:43','2026-04-01 13:08:43'),(8,'Francisco Sánchez Moreno','francisco.sanchez@mimuelle.com','$2y$12$UX3GnTb64eyCUw1bdxhijuAZb0FSOXGOAfm2z2ZAzTZBSVRMSn66q','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:43','2026-04-01 13:08:43'),(9,'David Pérez Jiménez','david.perez@mimuelle.com','$2y$12$1VnotAWDeCzXgotDaU1gGurEwozfQCli6A3RVsrvKjgzhu/5FzjFu','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:43','2026-04-01 13:08:43'),(10,'José Martín Hernández','jose.martin@mimuelle.com','$2y$12$FAjhBDe5dhJ1V8.tN3Qroe/MOFclV7x0teODJKNqfEA7uAe8s6yfC','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:44','2026-04-01 13:08:44'),(11,'Alejandro Jiménez García','alejandro.jimenez@mimuelle.com','$2y$12$guZpuqam8zxXqEZjhBCF5OAELlnZgC.oyUlDDS2p5rIZGNlMmf96e','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:44','2026-04-01 13:08:44'),(12,'Manuel Ruiz Romero','manuel.ruiz@mimuelle.com','$2y$12$EbSN21QCpZCQurkfkRQ.AOJ2HeYarHTv3gVW39St0J00H1wSBJVT6','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:44','2026-04-01 13:08:44'),(13,'Roberto Díaz Alonso','roberto.diaz@mimuelle.com','$2y$12$qd9xhygtLE.a1m9yFzOdceBf1/cZqVHgCYvfwG5WYePq4l17E6xse','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:44','2026-04-01 13:08:44'),(14,'Fernando Moreno Gutiérrez','fernando.moreno@mimuelle.com','$2y$12$CLvRlNqiZpaWLkKwV53tyO7YGpqKOir/8RK4j2DJcxc0Gd9q49lem','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:44','2026-04-01 13:08:44'),(15,'Pablo Gutiérrez Vega','pablo.gutierrez@mimuelle.com','$2y$12$HNfSR/ku6XgmHbrP6jJGq.YEz3dMHiTl0nUGmyoSogDKehIQNr2/G','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:44','2026-04-01 13:08:44'),(16,'Óscar Hernández Castro','oscar.hernandez@mimuelle.com','$2y$12$77VxmT7KksQRxoHrp/TxlOg/dc2Z9Lb/E3NMDbH2B0P0tbdtERlsS','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:45','2026-04-01 13:08:45'),(17,'Raúl Alonso Ramos','raul.alonso@mimuelle.com','$2y$12$/pYCMR0XIuFHbHeHB.gu9.IO7VbGMNgTLTjbKG6rbaj4UNJlsHko2','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:45','2026-04-01 13:08:45'),(18,'Sergio Castro Flores','sergio.castro@mimuelle.com','$2y$12$bBYOcIy9.VRrPw2/BGbKwOOY7JIQYfm0r8EWRDX3oIEUi8DXQAXs2','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:45','2026-04-01 13:08:45'),(19,'Eduardo Ramos Molina','eduardo.ramos@mimuelle.com','$2y$12$nOLD3YkTuGeol4ty/UiQcOklPqI8uBfiUoeWa2FiF309XPD5d.HBq','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:45','2026-04-01 13:08:45'),(20,'Rubén Flores Delgado','ruben.flores@mimuelle.com','$2y$12$bDEz39WNXJnhp/Zmu4kdIedix2nAOwRCgPf6mGNRmfJ1WVhHm/i02','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:45','2026-04-01 13:08:45'),(21,'Adrián Molina Ortega','adrian.molina@mimuelle.com','$2y$12$Go7cpV5O2ovnNKLRnJdrAe5ElyaHmeFyDQP1BkLwr.QTn0gGh373m','colaborador_muelle',NULL,1,NULL,'2026-04-01 13:08:46','2026-04-01 13:08:46'),(22,'Ana Torres García','ana.torres@mimuelle.com','$2y$12$o.gKRObGXy1kggYTq5jk2eLHkLJ/nFbt/ktN1oPbp8KiunPhFsYxq','trabajador_tienda','Leganés',1,NULL,'2026-04-01 13:08:46','2026-04-01 13:08:46'),(23,'Laura Sanz Medina','laura.sanz@mimuelle.com','$2y$12$b7elU1NXs/rh7ilATenUyOTCUQhLmVKaaaLug0.Ye38JUJo50E9eW','trabajador_tienda','Leganés',1,NULL,'2026-04-01 13:08:46','2026-04-01 13:08:46'),(24,'María Romero Blanco','maria.romero@mimuelle.com','$2y$12$sVehcj1N2a9SxUkrfYCr6eNGggfnkExN8KVl432WMdfcEUJlqt6XS','trabajador_tienda','Xanadú',1,NULL,'2026-04-01 13:08:46','2026-04-01 13:08:46'),(25,'Carmen Blanco Iglesias','carmen.blanco@mimuelle.com','$2y$12$PiPk8lEljWBFV5JjVY9hDeUjxUv8LtGNDpQnqS96RbqDswm1IM4Be','trabajador_tienda','Xanadú',1,NULL,'2026-04-01 13:08:46','2026-04-01 13:08:46'),(26,'Isabel Serrano Cruz','isabel.serrano@mimuelle.com','$2y$12$ktyc.bYOgzQAwAT1r2EGkeBvhLerDEc7t4q81lLymLO3I89a3c0pC','trabajador_tienda','Collado',1,NULL,'2026-04-01 13:08:47','2026-04-01 13:08:47'),(27,'Pilar Cruz Ortiz','pilar.cruz@mimuelle.com','$2y$12$QUG/yxC.q3Ykl2DjujwY0uNXQiZur9lHbsm7kU1Q.iG0/.zWiC.NO','trabajador_tienda','Collado',1,NULL,'2026-04-01 13:08:47','2026-04-01 13:08:47'),(28,'Sandra Ortiz Navarro','sandra.ortiz@mimuelle.com','$2y$12$hP0DBkrtguhvAsf/2v9Znu491ahoRMnli1aITnUctij27XEGft3wa','trabajador_tienda','Alcorcón',1,NULL,'2026-04-01 13:08:47','2026-04-01 13:08:47'),(29,'Patricia Navarro Rubio','patricia.navarro@mimuelle.com','$2y$12$UG2sBRsu.7zmjmPf/Ml.mu3lw8BEZCP8ObB2plKvqRVAUGlkHdhJq','trabajador_tienda','Alcorcón',1,NULL,'2026-04-01 13:08:47','2026-04-01 13:08:47'),(30,'Rosa Rubio Cano','rosa.rubio@mimuelle.com','$2y$12$6tjKT8aZ2RIm3XuvqyDBsuzzab1b/I.S3IGk2shV3suOE3zNiQYHS','trabajador_tienda','Alcobendas',1,NULL,'2026-04-01 13:08:47','2026-04-01 13:08:47'),(31,'Elena Cano Fuentes','elena.cano@mimuelle.com','$2y$12$s7Y9TQ361HgMxqhty./JRu5pQxula/V.ReVWXCsBPrwjP49pX5mYm','trabajador_tienda','Alcobendas',1,NULL,'2026-04-01 13:08:47','2026-04-01 13:08:47'),(32,'Cristina Fuentes Peña','cristina.fuentes@mimuelle.com','$2y$12$C0HtYdbEt0pv4UauJMduye91SPuehU3NuRExK3.k4btr0CYCBGypm','trabajador_tienda','San Sebastián de los Reyes',1,NULL,'2026-04-01 13:08:48','2026-04-01 13:08:48'),(33,'Lucía Peña Mora','lucia.pena@mimuelle.com','$2y$12$QwM3n5aNrAf3w/lZtva8NueXG0c7OyJn7vF72jzfEOJ/oIQR/cQ8.','trabajador_tienda','San Sebastián de los Reyes',1,NULL,'2026-04-01 13:08:48','2026-04-01 13:08:48'),(34,'Sofía Mora Silva','sofia.mora@mimuelle.com','$2y$12$.J0OCUe5M67WLbAPb8Ruq.sYdWdz0R3.av1WsbN2k847bvKEUdO9.','trabajador_tienda','Granada',1,NULL,'2026-04-01 13:08:48','2026-04-01 13:08:48'),(35,'Nuria Silva Reyes','nuria.silva@mimuelle.com','$2y$12$yfJ2R5HbrM7MGFL16FTpj.fSP5uJfJ0QR.wCkZwAATi0abnyl/dfC','trabajador_tienda','Granada',1,NULL,'2026-04-01 13:08:48','2026-04-01 13:08:48'),(36,'Irene Reyes Lara','irene.reyes@mimuelle.com','$2y$12$V1kDcC0ElroiOKYvMk2Pj.dDKs1taKqiff9riNsvKoqTmlQWJOnmW','trabajador_tienda','La Zenia',1,NULL,'2026-04-01 13:08:48','2026-04-01 13:08:48'),(37,'Verónica Lara Polo','veronica.lara@mimuelle.com','$2y$12$xVLN4OZ3nqYBnYYDlwsepeVLjvfEKbXfDi4XWa6897jHH8qm2oLuu','trabajador_tienda','La Zenia',1,NULL,'2026-04-01 13:08:49','2026-04-01 13:08:49'),(38,'Beatriz Polo Vera','beatriz.polo@mimuelle.com','$2y$12$6RsYmXGbUtV.tDMxag4se.PKdiROqFkPbO6XHGwaVlGCejK5B6PuW','trabajador_tienda','Huercal',1,NULL,'2026-04-01 13:08:49','2026-04-01 13:08:49'),(39,'Miriam Vera Aguilar','miriam.vera@mimuelle.com','$2y$12$xwdgLQBY1GgFmjRba8C8lOvZ8MBc2gbKSKLnTvo6HKeCLwFRRfCHi','trabajador_tienda','Huercal',1,NULL,'2026-04-01 13:08:49','2026-04-01 13:08:49'),(40,'Rocío Aguilar Castillo','rocio.aguilar@mimuelle.com','$2y$12$yCtJD9XE38hIGWQ.UGYDUOFmBPnS6hvtb6LAqMmJXVB3uR7me8wWO','trabajador_tienda','Vícar',1,NULL,'2026-04-01 13:08:49','2026-04-01 13:08:49'),(41,'Alicia Castillo Nieto','alicia.castillo@mimuelle.com','$2y$12$HYVsozQzrWL6aMfzWv7Wd.KFhS/JcCioFMGgbWQ56BJqZ3D3YTV1a','trabajador_tienda','Vícar',1,NULL,'2026-04-01 13:08:49','2026-04-01 13:08:49');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-08 17:10:56
