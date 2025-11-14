-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: blog_technologies_web
-- ------------------------------------------------------
-- Server version	9.3.0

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
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `action` varchar(255) NOT NULL,
  `page` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `privilege_id` int DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateur` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=383 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (369,26,'Consultation de la liste des articles','/articles','2025-11-14 23:12:45',1,'127.0.0.1'),(370,20,'Consultation de la liste des articles','/articles','2025-11-14 23:12:57',2,'127.0.0.1'),(371,20,'Mise à jour d\'article','/article/edit?id=70','2025-11-14 23:13:16',2,'127.0.0.1'),(372,20,'Consultation de la liste des articles','/articles','2025-11-14 23:13:16',2,'127.0.0.1'),(373,20,'Consultation d\'article','/article/show?id=71','2025-11-14 23:13:22',2,'127.0.0.1'),(374,20,'Ajout d\'un commentaire','/article/show?id=71','2025-11-14 23:13:31',2,'127.0.0.1'),(375,20,'Consultation d\'article','/article/show?id=71','2025-11-14 23:13:31',2,'127.0.0.1'),(376,20,'Consultation de la liste des articles','/articles','2025-11-14 23:13:33',2,'127.0.0.1'),(377,20,'Consultation d\'article','/article/show?id=73','2025-11-14 23:13:36',2,'127.0.0.1'),(378,20,'Ajout d\'un commentaire','/article/show?id=73','2025-11-14 23:13:46',2,'127.0.0.1'),(379,20,'Consultation d\'article','/article/show?id=73','2025-11-14 23:13:46',2,'127.0.0.1'),(380,20,'Consultation de la liste des articles','/articles','2025-11-14 23:13:49',2,'127.0.0.1'),(381,26,'Consultation de la liste des articles','/articles','2025-11-14 23:13:59',1,'127.0.0.1'),(382,26,'Consultation de la liste des articles','/articles','2025-11-14 23:14:10',1,'127.0.0.1');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-14 13:14:53
