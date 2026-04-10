-- MySQL dump 10.13  Distrib 8.0.42, for Linux (x86_64)
--
-- Host: localhost    Database: magang_news_new
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ads`
--

DROP TABLE IF EXISTS `ads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` enum('header','sidebar','footer','inline_content') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `clicks` int NOT NULL DEFAULT '0',
  `views` int NOT NULL DEFAULT '0',
  `last_clicked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ads`
--

LOCK TABLES `ads` WRITE;
/*!40000 ALTER TABLE `ads` DISABLE KEYS */;
INSERT INTO `ads` VALUES (1,'Header Ad Sample','https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Header+Ad','https://example.com','header','active',0,0,NULL,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(2,'Sidebar Ad Sample','https://via.placeholder.com/300x250/10B981/FFFFFF?text=Sidebar+Ad','https://example.com','sidebar','active',0,31,NULL,'2025-10-20 08:52:57','2025-11-10 15:24:09'),(3,'Footer Ad Sample','https://via.placeholder.com/728x90/EF4444/FFFFFF?text=Footer+Ad','https://example.com','footer','active',0,13,NULL,'2025-10-20 08:52:57','2025-11-10 15:06:32'),(4,'Content Ad Sample','https://via.placeholder.com/600x300/F59E0B/FFFFFF?text=Content+Ad','https://example.com','inline_content','active',0,16,NULL,'2025-10-20 08:52:57','2025-11-10 15:17:53'),(5,'Testing','ads/01K8DVKXAMNGD4Q4334XYZ0JDQ.png','https://www.coca-cola.com/id/id','header','active',0,0,NULL,'2025-10-25 07:16:03','2025-10-25 07:16:03'),(6,'coca cola','ads/01K8DVPTSXW6V469JH1FYM5SB9.png','https://www.coca-cola.com/id/id','sidebar','active',1,34,'2025-10-25 07:17:49','2025-10-25 07:17:38','2025-11-10 15:18:18'),(8,'pepsi','ads/01K8DVTZEN23D97FT5KH8BKFXK.jpeg','https://www.pepsi.com/landing','inline_content','active',1,12,'2025-10-26 13:05:57','2025-10-25 07:19:54','2025-11-10 15:23:51'),(9,'Header Ad Sample','https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Header+Ad','https://example.com','header','active',0,0,NULL,'2025-10-25 07:26:20','2025-10-25 07:26:20'),(10,'Sidebar Ad Sample','https://via.placeholder.com/300x250/10B981/FFFFFF?text=Sidebar+Ad','https://example.com','sidebar','active',0,31,NULL,'2025-10-25 07:26:20','2025-11-10 15:23:58'),(11,'Footer Ad Sample','https://via.placeholder.com/728x90/EF4444/FFFFFF?text=Footer+Ad','https://example.com','footer','active',0,11,NULL,'2025-10-25 07:26:20','2025-11-10 15:13:24'),(12,'Content Ad Sample','https://via.placeholder.com/600x300/F59E0B/FFFFFF?text=Content+Ad','https://example.com','inline_content','active',0,15,NULL,'2025-10-25 07:26:20','2025-11-10 15:24:09');
/*!40000 ALTER TABLE `ads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `analytics`
--

DROP TABLE IF EXISTS `analytics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `analytics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `analytics_article_id_foreign` (`article_id`),
  CONSTRAINT `analytics_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `analytics`
--

LOCK TABLES `analytics` WRITE;
/*!40000 ALTER TABLE `analytics` DISABLE KEYS */;
INSERT INTO `analytics` VALUES (1,1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-20 09:00:44','2025-10-20 09:00:44','2025-10-20 09:00:44'),(2,2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-20 09:08:59','2025-10-20 09:08:59','2025-10-20 09:08:59'),(3,2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-20 09:40:44','2025-10-20 09:40:44','2025-10-20 09:40:44'),(4,3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-20 23:41:57','2025-10-20 23:41:57','2025-10-20 23:41:57'),(5,1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-20 23:43:52','2025-10-20 23:43:52','2025-10-20 23:43:52'),(6,1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-20 23:43:59','2025-10-20 23:43:59','2025-10-20 23:43:59'),(7,2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-21 00:02:42','2025-10-21 00:02:42','2025-10-21 00:02:42'),(8,5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 06:53:19','2025-10-25 06:53:19','2025-10-25 06:53:19'),(9,5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 06:54:02','2025-10-25 06:54:02','2025-10-25 06:54:02'),(10,5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 06:59:10','2025-10-25 06:59:10','2025-10-25 06:59:10'),(11,9,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:21:03','2025-10-25 07:21:03','2025-10-25 07:21:03'),(12,9,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:21:10','2025-10-25 07:21:10','2025-10-25 07:21:10'),(13,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:29:22','2025-10-25 07:29:22','2025-10-25 07:29:22'),(14,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:39:44','2025-10-25 07:39:44','2025-10-25 07:39:44'),(15,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:39:45','2025-10-25 07:39:45','2025-10-25 07:39:45'),(16,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:39:53','2025-10-25 07:39:53','2025-10-25 07:39:53'),(17,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:39:59','2025-10-25 07:39:59','2025-10-25 07:39:59'),(18,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 07:47:48','2025-10-25 07:47:48','2025-10-25 07:47:48'),(19,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:05:45','2025-10-25 08:05:45','2025-10-25 08:05:45'),(20,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:15:39','2025-10-25 08:15:39','2025-10-25 08:15:39'),(21,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:15:52','2025-10-25 08:15:52','2025-10-25 08:15:52'),(22,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:18:54','2025-10-25 08:18:54','2025-10-25 08:18:54'),(23,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:21:51','2025-10-25 08:21:51','2025-10-25 08:21:51'),(24,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:28:28','2025-10-25 08:28:28','2025-10-25 08:28:28'),(25,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:28:30','2025-10-25 08:28:30','2025-10-25 08:28:30'),(26,1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:28:40','2025-10-25 08:28:40','2025-10-25 08:28:40'),(27,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:33:40','2025-10-25 08:33:40','2025-10-25 08:33:40'),(28,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:36:51','2025-10-25 08:36:51','2025-10-25 08:36:51'),(29,12,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:41:33','2025-10-25 08:41:33','2025-10-25 08:41:33'),(30,9,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-25 08:42:50','2025-10-25 08:42:50','2025-10-25 08:42:50'),(31,12,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:00:36','2025-10-26 09:00:36','2025-10-26 09:00:36'),(32,6,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:02:24','2025-10-26 09:02:24','2025-10-26 09:02:24'),(33,9,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:02:29','2025-10-26 09:02:29','2025-10-26 09:02:29'),(34,13,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:05:34','2025-10-26 09:05:34','2025-10-26 09:05:34'),(35,9,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:05:44','2025-10-26 09:05:44','2025-10-26 09:05:44'),(36,12,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:08:29','2025-10-26 09:08:29','2025-10-26 09:08:29'),(37,12,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 09:23:10','2025-10-26 09:23:10','2025-10-26 09:23:10'),(38,14,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 12:39:08','2025-10-26 12:39:08','2025-10-26 12:39:08'),(39,2,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:01:04','2025-10-26 13:01:04','2025-10-26 13:01:04'),(40,2,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:02:29','2025-10-26 13:02:29','2025-10-26 13:02:29'),(41,10,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:05:47','2025-10-26 13:05:47','2025-10-26 13:05:47'),(42,13,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:16:39','2025-10-26 13:16:39','2025-10-26 13:16:39'),(43,13,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:16:52','2025-10-26 13:16:52','2025-10-26 13:16:52'),(44,9,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:17:01','2025-10-26 13:17:01','2025-10-26 13:17:01'),(45,11,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:26:27','2025-10-26 13:26:27','2025-10-26 13:26:27'),(46,4,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:36:42','2025-10-26 13:36:42','2025-10-26 13:36:42'),(47,3,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:36:49','2025-10-26 13:36:49','2025-10-26 13:36:49'),(48,13,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:36:53','2025-10-26 13:36:53','2025-10-26 13:36:53'),(49,14,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:36:57','2025-10-26 13:36:57','2025-10-26 13:36:57'),(50,1,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:37:03','2025-10-26 13:37:03','2025-10-26 13:37:03'),(51,11,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:37:08','2025-10-26 13:37:08','2025-10-26 13:37:08'),(52,11,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-26 13:37:30','2025-10-26 13:37:30','2025-10-26 13:37:30'),(53,14,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-29 13:29:39','2025-10-29 13:29:39','2025-10-29 13:29:39'),(54,14,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-29 13:30:11','2025-10-29 13:30:11','2025-10-29 13:30:11'),(55,10,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-10-31 13:15:00','2025-10-31 13:15:00','2025-10-31 13:15:00'),(56,8,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 14:58:16','2025-11-10 14:58:16','2025-11-10 14:58:16'),(57,3,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 14:58:38','2025-11-10 14:58:38','2025-11-10 14:58:38'),(58,7,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 14:58:41','2025-11-10 14:58:41','2025-11-10 14:58:41'),(59,12,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 14:58:43','2025-11-10 14:58:43','2025-11-10 14:58:43'),(60,14,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 14:58:44','2025-11-10 14:58:44','2025-11-10 14:58:44'),(61,13,'172.23.0.1','Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.6 Mobile/15E148 Safari/604.1','2025-11-10 15:02:01','2025-11-10 15:02:01','2025-11-10 15:02:01'),(62,14,'172.23.0.1','Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.6 Mobile/15E148 Safari/604.1','2025-11-10 15:05:37','2025-11-10 15:05:37','2025-11-10 15:05:37'),(63,14,'172.23.0.1','Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.6 Mobile/15E148 Safari/604.1','2025-11-10 15:05:43','2025-11-10 15:05:43','2025-11-10 15:05:43'),(64,4,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 15:17:57','2025-11-10 15:17:57','2025-11-10 15:17:57'),(65,12,'172.23.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36','2025-11-10 15:23:58','2025-11-10 15:23:58','2025-11-10 15:23:58');
/*!40000 ALTER TABLE `analytics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `article_tag`
--

DROP TABLE IF EXISTS `article_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `article_tag` (
  `article_id` bigint unsigned NOT NULL,
  `tag_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`article_id`,`tag_id`),
  KEY `article_tag_tag_id_foreign` (`tag_id`),
  CONSTRAINT `article_tag_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `article_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article_tag`
--

LOCK TABLES `article_tag` WRITE;
/*!40000 ALTER TABLE `article_tag` DISABLE KEYS */;
/*!40000 ALTER TABLE `article_tag` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `featured_image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_popular` tinyint(1) NOT NULL DEFAULT '0',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `display_priority` int NOT NULL DEFAULT '0',
  `views_count` int NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `view_count` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  KEY `articles_category_id_foreign` (`category_id`),
  CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,2,3,'Energi Hijau Terdesentralisasi: Revolusi Baru dengan Teknologi Hydrogen Skala Rumah Tangga','revolusi-energy-hydrogen-rumah-tangga','<p>🚀 <strong>Jakarta</strong> - Dunia energi terbarukan sedang dihadapkan pada sebuah terobosan yang dapat mengubah lanskap energi global. Sebuah perusahaan rintisan asal Indonesia, <strong>HydroGen Dynamics</strong>, baru saja meluncurkan purwarupa perangkat bernama <strong>&quot;Home Hydrogen Sphere&quot; (H2S)</strong>. Alat ini diklaim mampu memproduksi bahan bakar hidrogen secara mandiri di tingkat rumah tangga.</p><p><strong>&quot;Ini adalah lompatan besar menuju demokratisasi energi,&quot;</strong> tegas Dr. Indra Wijaya, Chief Technology Officer HydroGen Dynamics, dalam konferensi pers virtualnya. <strong>&quot;Dengan H2S, setiap rumah tidak hanya menjadi konsumen, tetapi juga produsen energi bersih.&quot;</strong></p><p>Teknologi inti dari H2S terletak pada unit elektroliser canggih yang digabungkan dengan panel surya efisiensi tinggi. Perangkat ini mengurai molekul air (H2O) menjadi hidrogen dan oksigen menggunakan listrik yang dihasilkan dari panel surya. Hidrogen yang dihasilkan kemudian disimpan dalam tabung bertekanan rendah yang aman, siap digunakan untuk memasak, memanaskan air, atau bahkan sebagai bahan bakar generator listrik cadangan.</p><p><strong>Manfaat dan Tantangan</strong></p><p>Adopsi teknologi ini diyakini akan membawa beberapa manfaat signifikan:</p><ul><li><p><strong>🟹 Kemandirian Energi:</strong> Mengurangi ketergantungan pada jaringan listrik dan gas konvensional.</p></li><li><p><strong>💶 Efisiensi Biaya:</strong> Meski investasi awalnya tidak kecil, penggunaan energi surya dan hidrogen gratis dalam jangka panjang dapat menekan tagihan listrik dan gas.</p></li><li><p><strong>🔴 Pengurangan Emisi:</strong> Proses produksi dan penggunaan hidrogen hanya menghasilkan uap air, sehingga nol-emisi.</p></li></ul><p>Namun, tantangan terbesarnya masih pada <strong>biaya produksi awal</strong> dan <strong>infrastruktur pendistribusian hidrogen</strong> yang masih terbatas. Tim HydroGen Dynamics menyatakan mereka sedang bekerja sama dengan beberapa investor dan pemerintah untuk menciptakan skema subsidi agar H2S dapat terjangkau oleh masyarakat luas.</p><p><strong>Melihat ke Depan</strong></p><p>Uji coba perangkat H2S saat ini telah dimulai di 50 rumah tangga percontohan di Bali dan Yogyakarta. Hasil awal menunjukkan pengurangan penggunaan LHK sebesar 90% dan tagihan listrik hingga 30% pada rumah-rumah tersebut.</p><p><strong>&quot;Ini baru awal. Visi kami adalah membuat energi bersih dapat diakses oleh semua orang, dimulai dari halaman belakang rumah mereka sendiri,&quot;</strong> pungkas Dr. Indra.</p><p>Dengan komitmen global untuk mencapai nol-emisi, inovasi seperti H2S tidak hanya menjadi berita tren, tetapi bisa menjadi salah satu pilar utama transisi energi di masa depan.</p>','Inovasi terbaru \"Home Hydrogen Sphere\" (H2S) menjanjikan kemandirian energi dengan mengubah air dan tenaga surya menjadi bahan bakar hydrogen, membawa kita selangkah lebih dekat ke masa depan nol-emisi.','articles/01K815KHSFP5G3YD3PC6DJ165M.png','published',1,0,1,0,0,'2025-10-20 08:57:08',4,'2025-10-20 09:00:29','2025-10-26 13:37:03'),(2,2,6,'Festival Budaya Nusantara: Merangkai Keragaman Lewat Seni dan Musik Tradisional','festival-budaya-nusantara-keragaman-seni-musik-tradisional','<p><strong>Jakarta</strong> – Suasana penuh warna membalut kawasan TMII pada akhir pekan lalu, ketika pembukaan besar-besaran acara <strong>“Festival Budaya Nusantara 2025”</strong> resmi digelar. Acara yang berlangsung selama lima hari ini memadukan pameran, pertunjukan musik tradisional, tarian daerah, kuliner khas, hingga diskusi publik mengenai pelestarian kebudayaan.</p><p>Acara dibuka oleh Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi, Nadiem Anwar Makarim, yang hadir bersama perwakilan dari 34 provinsi. Dalam sambutannya ia menyatakan,</p><blockquote><p>“Festival ini bukan sekadar pertunjukan, tetapi <strong>panggung hidup bagi keragaman Indonesia</strong>. Saat kita merawat warisan budaya, maka kita meneguhkan identitas bangsa.”</p></blockquote><p>Dalam lima hari pelaksanaan, festival menampilkan lebih dari <strong>300 kelompok seni dari seluruh provinsi</strong> — mulai dari angklung dan gamelan Jawa Barat, tarian Ma’badong dari Sulawesi Utara, hingga musik tradisional Sasando dari NTT. Area pameran juga menampilkan artefak budaya, pakaian adat, serta lokakarya batik dan tenun ikat yang dapat diikuti pengunjung.</p><h3>Warna dan Suasana</h3><p>Di area panggung utama, pengunjung dapat menyaksikan pertunjukan gabungan: opening menampilkan tarian kolosal dari Jawa Tengah dan Sumatera Barat yang dipadukan dengan proyeksi visual “peta budaya Indonesia”. Suara gamelan mengalun berseiring dengan sorak sorai masyarakat. Tak jarang pengunjung ikut berdiri, bertepuk tangan, bahkan menari bersama.</p><p>Di bagian kuliner, lebih dari 50 warung menghadirkan masakan tradisional seperti papeda dari Papua, dendeng balado dari Sumatera Barat, dan nasi liwet Solo. Aroma rempah dan bunyi tawa keluarga-keluarga yang berkunjung menyemarakkan suasana. Sebuah sudut “Bazar Kerajinan” menampilkan kerajinan tangan seperti anyaman bambu dari Kalimantan, kain songket dari Sumatera Selatan, serta ukiran kayu Toraja. Pengunjung bisa berinteraksi langsung dengan pengrajin, bahkan mencoba menenun kain sendiri.</p><h3>Dampak dan Tantangan</h3><p>Menurut data panitia, selama lima hari festival diperkirakan dikunjungi <strong>lebih dari 100.000 orang</strong> dari berbagai kota di Indonesia. Kepala Badan Pelestarian Nilai Budaya (BPNB), Badan Pelestarian Nilai Budaya, – yang menjadi mitra resmi acara – mengungkap bahwa festival semacam ini berperan penting dalam <strong>membangkitkan minat generasi muda</strong> terhadap warisan budaya:</p><blockquote><p>“Kami melihat banyak siswa dan mahasiswa yang datang, tertarik mencoba alat musik tradisional atau bercakap langsung dengan seniman daerah,” kata Kepala BPNB.</p></blockquote><p>Meski demikian, ada sejumlah tantangan yang tetap harus dihadapi agar tujuan pelestarian tercapai. Salah satunya adalah <strong>pendanaan yang terbatas</strong> untuk mengundang seniman dari daerah terpencil. Banyak kelompok kecil yang harus menanggung biaya transportasi dan akomodasi sendiri. Selain itu, koordinasi antar-provinsi di bidang kebudayaan masih dinilai kurang optimal: masih ditemukan kesulitan logistik dan perizinan antarkepulauan.</p><p>Ketua panitia, Dewi Anjani, menyampaikan bahwa pihaknya telah membuka program “Beasiswa Budaya” untuk tahun depan guna mendukung seniman dari wilayah 3T (Terdepan, Terluar, Tertinggal).</p><blockquote><p>“Kami berharap bahwa tahun depan support pemerintah daerah dan korporasi bisa lebih kuat sehingga seniman dari Sabang sampai Merauke bisa hadir penuh,” ujarnya.</p></blockquote><h3>Melihat ke Depan</h3><p>Pemerintah juga mengumumkan bahwa festival ini akan dijadikan agenda tahunan nasional, dengan lokasi berpindah-pindah antar-provinsi. Tahun 2026, giliran provinsi Sulawesi Selatan yang akan menjadi tuan rumah utama. Untuk mendukung hal ini, Kementerian Kebudayaan telah mengalokasikan anggaran tambahan sebesar Rp 35 miliar untuk program mobilitas seniman di daerah.</p><p>Pengamat budaya, Antonius Hermawan, dari Universitas Indonesia, menilai bahwa:</p><blockquote><p>“Inisiatif seperti ini penting bukan hanya untuk hiburan atau pariwisata, melainkan untuk <strong>memperkuat akar kebangsaan</strong>, terutama saat globalisasi mempercepat homogenisasi budaya.”</p></blockquote><p>Acara demi acara seperti festival ini diharapkan bisa menciptakan <strong>ekosistem budaya yang berkelanjutan</strong>: seniman diberi akses pasar, generasi muda belajar langsung dari pengrajin, dan masyarakat umum semakin menghargai dan menikmati keberagaman warisan nusantara.</p><p>Dengan demikian, Festival Budaya Nusantara 2025 bukan sekadar hiburan, tetapi <strong>wujud nyata komitmen bangsa</strong> menjaga keragaman dan menjadikannya kekuatan bersama.</p>','Ajang “Festival Budaya Nusantara 2025” digelar di Taman Mini Indonesia Indah (TMII) selama lima hari, menampilkan lebih dari 300 kelompok seni dari 34 provinsi guna memperkuat identitas bangsa dan melestarikan warisan budaya.','articles/01K8161Z17H9JTFSQ6GZBB64J7.png','published',1,0,1,0,0,'2025-10-20 09:06:31',5,'2025-10-20 09:08:21','2025-10-26 13:02:29'),(3,2,4,'Gerakan Seribu Mangrove di Pantai Marunda: Langkah Nyata Warga Hadapi Krisis Iklim','gerakan-seribu-mangrove-pantai-marunda-jakarta','<p><strong>Jakarta Utara</strong> – Pagi itu, angin laut bertiup lembut di Pantai Marunda. Puluhan anak sekolah dasar berbaris rapi sambil membawa bibit mangrove kecil di tangan mereka. Di sisi lain, para relawan mengenakan kaus bertuliskan <strong>“Hijau Bersama”</strong>—nama komunitas yang menjadi penggagas gerakan <strong>Seribu Mangrove untuk Marunda</strong>.</p><p>Aksi yang berlangsung pada Minggu (19/10) tersebut diikuti oleh lebih dari <strong>400 peserta</strong>, terdiri dari warga lokal, pelajar, mahasiswa, dan perwakilan dari Dinas Lingkungan Hidup (DLH) DKI Jakarta. Dalam satu hari, mereka berhasil menanam <strong>1.250 bibit mangrove Rhizophora mucronata</strong> di sepanjang garis pantai yang selama bertahun-tahun tergerus abrasi.</p><p></p><blockquote><p>“Kami sudah kehilangan hampir 30 meter daratan dalam lima tahun terakhir,” ujar <strong>Siti Rahma</strong>, ketua komunitas Hijau Bersama, saat ditemui di lokasi. “Mangrove bukan hanya pohon, tapi benteng terakhir yang melindungi rumah kami dari laut yang semakin mendekat.”</p></blockquote><p></p><h3>Latar Belakang</h3><p>Menurut data DLH DKI Jakarta, laju abrasi di pesisir utara mencapai <strong>1,2 meter per tahun</strong>, terutama di kawasan Marunda dan Cilincing. Penyebabnya beragam — mulai dari kenaikan permukaan air laut, pengambilan pasir ilegal, hingga berkurangnya tutupan mangrove akibat alih fungsi lahan.</p><p>Menanggapi hal tersebut, komunitas Hijau Bersama bersama <strong>Universitas Negeri Jakarta (UNJ)</strong> dan <strong>Balai Konservasi Sumber Daya Alam (BKSDA)</strong> meluncurkan gerakan tanam mangrove yang bertujuan <strong>memulihkan 10 hektare kawasan pesisir</strong> dalam tiga tahun ke depan.</p><p>Program ini tidak hanya menanam, tetapi juga melibatkan warga dalam pemeliharaan bibit. Setiap keluarga yang tinggal di sekitar area penanaman mendapat <strong>“pohon adopsi”</strong>, di mana mereka bertanggung jawab merawat mangrove selama enam bulan pertama.</p><p></p><blockquote><p>“Pendekatan kami sederhana — libatkan warga sebagai penjaga alam, bukan sekadar penerima bantuan,” jelas <strong>Dr. Bayu Setiawan</strong>, dosen biologi kelautan UNJ yang menjadi konsultan proyek.</p></blockquote><p></p><h3>Dampak Sosial dan Ekonomi</h3><p>Menariknya, kegiatan ini tidak berhenti pada aspek lingkungan. Kelompok ibu-ibu nelayan kini mulai mengolah <strong>buah mangrove menjadi sirup dan dodol</strong>, yang kemudian dijual di pasar lokal dan pameran UMKM Jakarta Utara. Produk tersebut kini menjadi <strong>sumber pendapatan tambahan</strong> bagi keluarga pesisir.</p><p>Selain itu, pemerintah kota Jakarta Utara juga berencana menjadikan lokasi ini sebagai <strong>“Taman Edukasi Mangrove Marunda”</strong>, tempat belajar konservasi untuk pelajar dan wisatawan. Diharapkan proyek tersebut dapat rampung pada pertengahan tahun 2026.</p><blockquote><p>“Kami ingin menjadikan gerakan ini sebagai model ekowisata berkelanjutan,” kata <strong>Lurah Marunda, Dedi Prakoso</strong>, di sela-sela penanaman.</p></blockquote><h3>Tantangan yang Dihadapi</h3><p>Meski penuh semangat, gerakan ini tidak lepas dari tantangan. Kualitas air laut yang tercemar dan tumpukan sampah plastik di sepanjang pantai masih menjadi masalah utama. Setiap akhir pekan, tim Hijau Bersama harus membersihkan pantai sebelum bisa menanam mangrove baru.</p><p>“Kadang bibit yang baru ditanam hanyut karena arus kuat atau mati tertimbun limbah,” ujar Siti Rahma. “Tapi kami tidak menyerah. Kalau satu mati, kami tanam dua lagi.”</p><p>DLH DKI Jakarta menyatakan akan memperbanyak <strong>papan penanda larangan pembuangan limbah</strong>, serta bekerja sama dengan pihak industri sekitar untuk mengurangi polusi yang mengalir ke laut.</p><h3>Melihat ke Depan</h3><p>Gerakan Seribu Mangrove kini telah menarik perhatian nasional. Sejumlah komunitas dari Tangerang, Demak, dan Makassar menghubungi Hijau Bersama untuk mengadopsi metode serupa. Dukungan juga datang dari beberapa perusahaan swasta yang siap membantu melalui program <strong>tanggung jawab sosial (CSR)</strong>.</p><p>Menurut catatan <strong>Greenpeace Indonesia</strong>, Indonesia kehilangan lebih dari <strong>50 ribu hektare hutan mangrove</strong> dalam dua dekade terakhir. Jika dibiarkan, abrasi dan intrusi air laut dapat mengancam ratusan ribu warga pesisir.</p><p>Namun, di tengah ancaman itu, semangat warga Marunda menjadi harapan baru.</p><blockquote><p>“Kami sadar, tidak bisa menunggu pemerintah saja. Ini rumah kami, dan kami sendiri yang harus menjaganya,” tutup Siti sambil tersenyum, tangannya masih kotor oleh lumpur pesisir.</p></blockquote><p>Aksi sederhana ini menunjukkan bahwa <strong>perubahan iklim bukan hanya isu global di ruang konferensi</strong>, tetapi persoalan nyata yang dihadapi masyarakat setiap hari — dan bisa dilawan bersama, satu pohon mangrove dalam satu genggaman.</p>','Ratusan warga pesisir Jakarta Utara bergotong royong menanam lebih dari seribu bibit mangrove di Pantai Marunda, dalam aksi yang digagas komunitas lingkungan ‘Hijau Bersama’. Kegiatan ini menjadi simbol perlawanan warga terhadap abrasi dan perubahan iklim.','articles/01K8G9Y4SRS0QWYEYJGGECT8FJ.jpeg','published',0,1,0,0,0,'2025-10-20 09:16:58',3,'2025-10-20 09:18:57','2025-11-10 14:58:38'),(4,2,4,'Wajah Sinema Palestina hingga Afrika','wajah-sinema-palestina-hingga-afrika','<p><br>SINEMA di kawasan Asia Barat dan Afrika Utara, yang dikenal sebagai <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/timur-tengah\"><strong>Timur Tengah</strong></a> bagi masyarakat Barat, memiliki akar yang panjang dalam sejarah kolonialisme, perang, dan perjuangan identitas. Wilayah yang dikenal dengan nama Timur Tengah ini mewarisi luka yang terus direkam melalui <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/sinema\"><strong>kamera</strong></a>.</p><p>Sinema di wilayah ini tumbuh di tengah dua tekanan: kekuasaan negara yang berupaya menertibkan narasi dan tatapan global yang sering menstereotipekan penduduknya. Di Afrika Utara atau kawasan Maghreb, <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/film\"><strong>film-film</strong></a> dari Maroko, Aljazair, dan Tunisia lahir dari reruntuhan kolonialisme Prancis dan berbicara dalam banyak bahasa—Arab, Prancis, dan Amazigh.</p><p>Scroll ke bawah untuk melanjutkan membaca</p><p><img src=\"https://asset.tempo.co/sb/img/logo-tempo-ads.svg\" alt=\"Logo\"></p><p>Di kawasan Levant, yang mencakup Libanon, Suriah, Yordania, dan <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/palestina\"><strong>Palestina</strong></a>, sinema menjadi cermin eksil dan diaspora. Karya Elia Suleiman (<em>Divine Intervention</em>, 2002) dan Mai Masri (<em>3000 Nights</em>, 2015) menjadikan absurditas dan kesaksian perempuan sebagai bentuk perlawanan terhadap pendudukan Israel. Sineas Palestina seperti Cherien Dabis (<em>All That’s Left of You</em>, 2025) dan kolektif Subversive Film lewat proyek arsip <em>Restoring Solidarity</em> menegaskan sinema sebagai ruang pemulihan memori.</p><p></p><p>Perlawanan juga lahir dari Semenanjung <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/arab\"><strong>Arab</strong></a> dan Iran. Haifaa al-Mansour dari Arab Saudi menandai babak baru lewat <em>Wadjda</em> (2012) dan <em>The Perfect Candidate</em> (2019), yang menampilkan perjuangan perempuan di tengah sensor dan konservatisme. Di Iran, sinema menjadi bentuk eksistensi yang melawan represi negara. Abbas Kiarostami dan Jafar Panahi memperkenalkan realisme puitis sebagai bentuk perlawanan diam terhadap sensor.</p><p>Sinema Asia Barat dan Afrika Utara  tak hanya berbicara tentang estetika, tapi juga tentang geopolitik. Peta <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/politik\"><strong>politik</strong></a> di kawasan ini, warisan Perjanjian Sykes-Picot, membentuk negara-negara dengan sejarah yang dipisahkan oleh kepentingan kolonial. Tantangan lain adalah distribusi. Banyak negara di Asia Barat dan Afrika Utara kekurangan infrastruktur bioskop dan menghadapi sensor yang ketat.</p><p></p><p>Palestina bukan sekadar lokasi konflik, melainkan juga poros moral bagi sinema di kawasan ini. Ia hadir sebagai kesadaran tentang kehilangan, ketahanan, dan kemanusiaan. Bagaimana gambaran mutakhir sinema Asia Barat dan Afrika Utara? Ketua Komite Film Dewan Kesenian Jakarta <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/penulis/sugar-nadia-azier-2774\"><strong>Sugar Nadia Azier</strong></a> menulis esai tentang itu dalam judul &quot;<a target=\"_blank\" rel=\"noopener\" href=\"https://koran.tempo.co/read/film/494380/sinema-resistansi-dan-peta-geopolitik-selatan-global\"><strong>Sinema Resistansi dan Peta Geopolitik Selatan Global</strong></a>&quot;.●</p>',NULL,'articles/01K8DT04S238495XS311ZWN2JA.jpg','published',0,1,0,0,0,'2025-10-25 06:44:51',2,'2025-10-25 06:47:46','2025-11-10 15:17:57'),(5,2,1,'Koalisi Desak Revisi UU Peradilan Militer, Bagaimana Sikap DPR?','koalisi-desak-revisi-uu-peradilan-militer-bagaimana-sikap-dpr','<p><a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/koalisi-masyarakat-sipil\"><strong>KOALISI Masyarakat Sipil</strong></a> untuk Reformasi Sektor Keamanan mendesak DPR dan pemerintah segera merevisi Undang-Undang Nomor 31 Tahun 1997 tentang Peradilan Militer usai rententan vonis ringan terhadap prajurit TNI yang terlibat tindak pidana.</p><p></p><p>Perwakilan koalisi, Muhammad Isnur, mengatakan vonis ringan terhadap militer dalam kasus tindak pidana bukan suatu peristiwa tunggal. Pengubahan vonis dari kurungan penjara seumur hidup menjadi kurungan 15 tahun penjara bagi prajurit TNI AL yang terlibat dalam kasus penembakan bos rental mobil adalah salah satunya.</p><p></p><p>&quot;Karena itu, revisi <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/uu-peradilan-militer\"><strong>UU Peradilan Militer</strong></a> adalah hal yang tidak bisa ditawar lagi. Ini harus dilakukan agar seluruh tindak pidana umum yang dilakukan dan melibatkan militer diadili di peradilan umum, sekaligus mencegah intervensi dari luar,&quot; kata Isnur melalui pesan WhatsApp pada Jumat, 24 Oktober 2025.</p><p>Perwakilan koalisi lainnya, Al Araf, mencontohkan kasus lain ihwal putusan ringan terhadap militer yang terlibat tindak pidana. Dia mengatakan, belum lama ini Pengadilan Militer I-02 Medan memvonis ringan prajurit TNI, Sersan Satu Riza Pahlivi dalam kasus penganiayaan pelajar hingga tewas.</p><p></p><p>Dalam kasus tersebut, Riza divonis hukuman kurangan 10 bulan penjara. Tentu, kata dia, vonis tersebut memicu kemarahan publik lantaran dianggap tak sesuai, bahkan lebih ringan dari vonis di kasus tindak pidana ringan.</p><p>&quot;Putusan seperti ini menunjukan masih kuatnya praktik impunitas dan lemahnya komitmen penegakkan hukum yang setara di Indonesia,&quot; ujar Al Araf.</p><p>Dihubungi terpisah, Wakil Ketua Komisi I DPR Dave Akbarshah Fikarno Laksono mengatakan pada prinsipnya DPR senantiasa mendorong agar setiap proses hukum, termasuk yang melibatkan prajurit TNI dilaksanakan secara transparan, akuntabel, dan berkeadilan.</p><p>Namun, Dave tak menjawab lugas ihwal desakan koalisi masyarakat sipil terkait revisi UU Peradilan Militer. Ia hanya mengatakan, sebagai institusi strategis yang memiliki peran vital dalam menjaga kedaulatan negara, TNI diharapkan mampu menjadi suri tauladan.</p><p>&quot;Termasuk dalam menjunjung tinggi supremasi hukum dan hak asasi manusia,&quot; kata politikus Partai Golkar itu.</p><p>Adapun pada 2 September lalu, MA membatalkan putusan hukuman penjara seumur hidup bagi Kelasi Kepala Bambang Apri Atmojo dan Sersan Satu Akbar Adli, dua eks prajurit TNI AL penembak bos rental mobil.</p><p>Dalam amar putusannya, MA mengubah putusan kasasi dari sebelumnya vonis seumur hidup menjadi penjara 15 tahun bagi keduanya. Putusan kasasi ini juga memerintahkan keduanya untuk membayarkan restitusi kepada keluarga korban.</p><p>Bambang Apri diwajibkan membayar restitusi kepada keluarga korban meninggal sebesar Rp 209 juta dan kepada korban luka sebesar Rp 146 juta. Sementara Akbar Adli diwajibkan membayar restitusi kepada keluarga korban meninggal Rp 147 juta dan korban luka Rp 73 juta.</p><p>Terdakwa lain, Sersan Satu Rafsin Hermawan dijatuhi hukuman tiga tahun penjara dari sebelumnya empat tahun. Hukuman pemecatan dinas militer tetap berlaku bagi ketiga prajurit TNI AL penembak bos rental mobil di rest area KM45, Tol Tangerang-Merak pada 2 Januari tersebut.</p>','Koalisi masyarakat sipil menyatakan revisi UU Peradilan Militer tidak bisa ditawar lagi.','articles/01K8DTB7D5R4HEB4X8AHNS0BEG.jpg','published',0,1,0,0,0,'2025-10-25 06:49:02',2,'2025-10-25 06:50:43','2025-10-25 06:54:02'),(6,2,1,'Anggota Komisi X DPR: Sekolah Lebih Baik Ajarkan Bahasa Mandarin daripada Bahasa Portugis','anggota-komisi-x-dpr-sekolah-lebih-baik-ajarkan-bahasa-mandarin-daripada-bahasa-portugis','<p>ANGGOTA Komisi X Dewan Perwakilan Rakyat, Bonnie Triyana, mengatakan lebih baik Presiden <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/prabowo\"><strong>Prabowo</strong></a> Subianto memperluas Bahasa Mandarin daripada <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/bahasa-portugis\"><strong>bahasa Portugis</strong></a>. Legislator Fraksi PDIP ini menilai pemerintah perlu mempertimbangkan kembali karena bahasa Portugis bukan bahasa yang familiar di pergaulan internasional.<br> <br>Menurut Bonnie, pernyataan Presiden Prabowo hanya untuk menghibur Presiden Brasil Luiz Inácio Lula da Silva saat menggelar pertemuan di Istana Merdeka, Jakarta. &quot;Mungkin Presiden sedang meng-<em>entertain</em> Presiden Lula sebagai bagian dari diplomasi,&quot; kata Bonnie dalam keterangan tertulis, Sabtu, 25 Oktober 2025.</p><p>Bonnie, yang merupakan anggota komisi DPR bidang pendidikan, menilai pembelajaran Bahasa Portugis akan memberatkan para siswa. Begitu pula dengan para guru yang mesti mahir berbahasa Portugis apabila mata pelajaran ini diwajibkan. Kecuali para siswa dibebaskan untuk memilih atau tidak memilih pelajaran Bahasa Portugis, seperti halnya ekstrakurikuler atau mata pelajaran tambahan. &quot;Siswa boleh memilih ikut atau tidak pelajarannya,&quot; ujarnya.<br> <br>Di sisi lain, Bonnie mempertanyakan mengenai staf pengajar atau guru yang akan mengajarkan Bahasa Portugis kepada para siswa. Ia mengatakan pelajaran tambahan tentu membutuhkan anggaran tambahan untuk mendukungnya. &quot;Namun lagi-lagi pertanyaannya siapa yang akan mengajar? Gurunya dari mana? Apakah juga siap dengan anggarannya?” kata dia.<br> <br>Bonnie menyarankan agar sekolah lebih memaksimal pengajaran Bahasa Inggris atau Bahasa Mandarin karena merupakan bahasa wajib sekaligus bahasa internasional. &quot;Lebih baik maksimalkan mutu pengajaran bahasa Inggris. Atau kalau mau ada tambahan pelajaran bahasa, bahasa Mandarin jauh lebih strategis untuk diajarkan.”</p><p></p><p>Presiden Prabowo Subianto sebelumnya mengatakan Bahasa Portugis akan diajarkan di sekolah-sekolah di Indonesia. Keputusan itu disampaikan Presiden Prabowo saat bertemu Presiden Brasil Luiz Inácio Lula da Silva di Istana Merdeka, Jakarta, Kamis, 23 Oktober 2025.<br> <br>Dalam pertemuan bilateral tersebut, kedua pemimpin negara membahas banyak persoalan, termasuk mengenai Bahasa Portugis. Prabowo awalnya menekankan bahwa Brasil merupakan mitra penting Indonesia. Karenanya, Prabowo memutuskan bahwa Bahasa Portugis akan mulai diajarkan di sekolah-sekolah Indonesia.</p>','Pembelajaran Bahasa Portugis dinilai akan memberatkan para siswa.','articles/01K8DTHC43C2KP3BS1RQMRVVC0.jpg','published',0,0,1,0,0,'2025-10-25 06:55:45',1,'2025-10-25 06:57:11','2025-10-26 09:02:24'),(7,2,4,'Dudung Abdurachman Cerita Operasi Drone TNI yang Menewaskan Tokoh OPM','dudung-abdurachman-cerita-operasi-drone-tni-yang-menewaskan-tokoh-opm','<p>PENASIHAT Khusus Presiden Bidang Pertahanan Nasional <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/dudung\"><strong>Dudung</strong></a> Abdurachman menyinggung peristiwa tewasnya tokoh dari kelompok separatis Organisasi Papua Merdeka (<a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/opm\"><strong>OPM</strong></a>) pada akhir Oktober ini. Kombatan kelompok bersenjata ini tewas terkena ledakan bom yang dijatuhkan oleh aparat militer melalui pesawat nirawak atau drone di Yahukimo, Papua.</p><p>Dudung mengaku mendapat informasi dari Kepala Staf TNI Angkatan Darat Jenderal Maruli Simanjuntak ihwal kronologi insiden tersebut. Dia bercerita bahwa peledak yang dijatuhkan prajurit lewat drone sebetulnya tidak meledak ketika mendarat di tanah.</p><p></p><p>&quot;Tokoh kelompok bersenjata lalu menemukan bom itu, pada saat ditemukan baru meledak,&quot; kata Dudung saat berbicara di acara diskusi yang digelar Peduli Hankam, di kawasan Jakarta Selatan pada Sabtu, 25 Oktober 2025.</p><p></p><p>Menurut Dudung, meledaknya bom di hadapan kombatan OPM itu sudah dituliskan sebagai takdir. Sebab, kelompok bersenjata ini telah menyengsarakan masyarakat, termasuk imigran yang datang ke Bumi Cenderawasih untuk bekerja seperti guru ataupun tenaga kesehatan.</p><p>&quot;Jadi memang sudah nasibnya, bayangkan kalau (yang menemukan) itu anak-anak,&quot; ucap mantan Kepala Staf TNI AD periode 2021-2023 ini.</p><p></p><p>Dia mengatakan hingga saat ini, situasi di Papua memang masih terjadi gejolak. Menurut dia, kehadiran pasukan TNI di Tanah Papua itu untuk memberikan bantuan kepada kepolisian.</p><p>Pada 21 Oktober lalu, sejumlah personel OPM di Yahukimo dilaporkan tewas akibat terkena ledakan dari aparat militer. Juru bicara Tentara Pembebasan Nasional Papua Barat atau TPNPB-OPM Sebby Sambom mengatakan empat orang koleganya menjadi korban tewas dari insiden tersebut. Salah satunya Lamek Alipky Taplo yang dikenal menjadi pemimpin operasi OPM di Kiwirok, Papua Pegunungan.</p><p>Atas kejadian ini, Sebby mengultimatum Presiden Prabowo Subianto bahwa konflik bersenjata akan tetap berlanjut. &quot;Kami perintahkan untuk segera eksekusi dan membakar seluruh alat berak milik militer Indonesia di seluruh wilayah Papua,&quot; kata Sebby dalam keterangannya.</p>','Pada 21 Oktober lalu, sejumlah personel OPM di Yahukimo dilaporkan tewas akibat terkena ledakan dari aparat militer.','articles/01K8DTMDFVQ2HX4ESDHQZT3T7V.jpg','published',1,0,0,0,0,'2025-10-25 06:57:37',1,'2025-10-25 06:58:51','2025-11-10 14:58:41'),(8,2,4,'Celios: Publik Kecewa dengan Kinerja Setahun Prabowo-Gibran','celios-publik-kecewa-dengan-kinerja-setahun-prabowo-gibran','<p>LEMBAGA penelitian Center for Economic and Law Studies atau <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/celios\"><strong>Celios</strong></a> menyimpulkan publik tidak puas terhadap kinerja satu tahun Presiden Prabowo Subianto dan Wakil Presiden Gibran Rakabuming Raka. Celios menyatakan itu berdasarkan hasil survei penilaian yang diikuti oleh responden pakar dengan bertanya kepada 120 jurnalis dan 60 lembaga pers.</p><p>Dalam survei tersebut, rata-rata responden memberikan nilai 3 dari skala 10 kinerja setahun Prabowo-Gibran. “Kami mau katakan dengan bahasa sederhana, publik hari ini kecewa dengan kerja Pak <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/prabowo-gibran\"><strong>Prabowo-Gibran</strong></a>, beserta jajaran menteri di dalamnya,” kata peneliti Celios, Galau D. Muhammad, dalam agenda diskusi di kawasan Tebet, Jakarta, pada Sabtu, 25 Oktober 2025.</p><p></p><p>Menurut Galau, publik juga lebih kecewa terhadap Prabowo-Gibran dibandingkan 100 hari pertama kepemimpinan mereka. Menurut survei penilaian kinerja yang dilakukan Celios saat 100 hari pemerintahan Kabinet Merah Putih, Prabowo mendapat nilai 5 dari 10, sementara Gibran mendapatkan nilai 3 dari 10. Angka tersebut kini turun menjadi 3 dari 10 untuk Prabowo dan 2 dari 10 untuk Gibran.</p><p></p><p>Tak hanya pucuk pimpinannya, Galau menyebut hasil serupa ditemukan untuk penilaian masyarakat terhadap jajaran menteri dalam survei yang berbeda. Survei kedua diikuti oleh 1.338 responden masyarakat umum dari wilayah perkotaan dan pedesaan pada 30 September-13 Oktober 2025.</p><p>Dalam survei yang diikuti oleh pakar maupun masyarakat umum, Menteri Energi dan Sumber Daya Mineral (ESDM) Bahlil Lahadalia mendapatkan nilai terendah. Hal itu lantas menempatkan Bahlil sebagai pembantu presiden dengan kinerja terburuk (nilai -151), disusul oleh Kepala Badan Gizi Nasional (nilai -81) dan Menteri Hak Asasi Manusia Natalius Pigai (-79).</p><p></p><p>Galau menjelaskan, menurut hasil survei Celios, 98 responden menilai seharusnya pemerintah merampingkan struktur kementerian dan lembaga. Celios mencatat kini ada 140 pejabat publik yang membantu kepala negara, mulai dari menteri, wakil menteri, utusan presiden, serta penasihat presiden yang digaji dengan anggaran pendapatan dan belanja negara.</p><p>Bila Prabowo tidak merombak ulang kabinet dan mencopot menteri yang dianggap bermasalah, Galau menyebut Prabowo bisa kehilangan pendukung untuk pemilihan presiden 2024. Pasalnya dalam survei Celios elektabilitas Prabowo turun sebesar 34 persen.</p><p>“Jadi 34 persen responden memilih Pak Prabowo di Pemilu 2024, dengan sangat yakin tidak akan memilih Pak Prabowo dalam kondisi ekonomi seperti ini,” ujar dia.</p><p>Atas dasar itu Galau mendesak Prabowo untuk mengevaluasi hasil kinerja pemerintah pada tahun pertama ini. Namun, jika tidak kunjung ada pengocokan ulang kabinet, ia menduga pemerintah telah terlilit masalah yaitu banyaknya pejabat yang tidak kompeten.</p>','Publik juga lebih kecewa terhadap Prabowo-Gibran dibandingkan 100 hari pertama kepemimpinan mereka.','articles/01K8DTSBQ18RRRTRR4YV2W0JXG.jpg','published',1,1,0,0,0,'2025-10-25 07:00:20',1,'2025-10-25 07:01:33','2025-11-10 14:58:16'),(9,2,6,'Anggota Komisi III DPR: RUU Perampasan Aset Dibahas Usai Revisi KUHAP Disahkan','anggota-komisi-iii-dpr-ruu-perampasan-aset-dibahas-usai-revisi-kuhap-disahkan','<p>ANGGOTA Komisi III Dewan Perwakilan Rakyat Rudianto Lallo mengatakan revisi Kitab Undang-Undang Hukum Acara Pidana (<a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/kuhap\"><strong>KUHAP</strong></a>) harus segera diselesaikan sebelum membahas Rancangan UU Perampasan Aset. Menurut Rudianto, <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/ruu-perampasan-aset\"><strong>RUU Perampasan Aset</strong></a> bisa mulai dibahas setelah masa reses DPR berakhir pada November mendatang.</p><p>Namun, Rudianto menggarisbawahi, pembahasan RUU Perampasan Aset dimungkinkan setelah revisi KUHAP disahkan menjadi undang-undang. &quot;Mungkin setelah masa sidang November nanti, dan akan jadi catatan untuk kemudian Badan Legislasi maupun Komisi untuk membahas tindak lanjut dari UU Perampasan Aset,&quot; kata dia dalam keterangan tertulis yang dikutip pada Sabtu, 25 Oktober 2025.</p><p></p><p>Politikus Partai Nasdem itu menilai KUHAP penting untuk mengantisipasi penyalahgunaan wewenang penegak hukum. Sebab, kata dia, UU KUHAP yang baru akan menjadi alat kontrol bagi penegak hukum yang diberikan kewenangan besar dalam menyita aset koruptor.</p><p></p><p>&quot;Itu yang kita mau. Hukum acara bisa mengontrol Kejaksaan, Komisi Pemberantasan Korupsi untuk bisa kemudian tidak semena-mena, karena kewenangan begitu besar diberikan oleh UU (Perampasan Aset),&quot; ujar Rudianto.</p><p>Saat ini, Komisi III masih membahas RUU KUHAP yang mulanya ditargetkan rampung pada September 2025. Namun, hingga Oktober ini, komisi yang membidangi urusan hukum itu masih membahasnya.</p><p></p><p>Di sisi lain, RUU Perampasan Aset pun ditargetkan selesai pada akhir tahun ini. Namun, DPR belum menentukan akankah RUU Perampasan Aset dibahas oleh Badan Legislasi atau Komisi III.</p><p>Sementara itu, Indonesia Corruption Watch mendorong agar pembahasan RUU Perampasan Aset dilakukan secara terbuka dan menerapkan prinsip partisipasi bermakna. Koordinator Badan Pekerja ICW Wana Alamsyah menilai perlu adanya pembatasan kewenangan kejaksaan dalam mengelola aset hasil rampasan.</p><p>Ia menuturkan, dalam draf aturan disebutkan, pengelolaan aset yang disita menjadi wewenang jaksa agung. “Adanya kewenangan tambahan dapat menimbulkan potensi <em>abuse</em> dalam hal pengelolaan aset,” kata Wana saat dihubungi pada Jumat, 12 September 2025.</p><p>Selain itu, Wana mendesak pemerintah dan DPR membatasi jenis tindak pidana yang dapat dirampas asetnya. ICW mengusulkan perampasan aset hanya berlaku untuk tindak pidana yang terorganisasi dan tindak pidana ekonomi. Menurut Wana, jika tidak dibatasi, terdapat peluang RUU Perampasan menjadi alat aparat untuk mengkriminalisasi setiap orang tanpa indikator yang jelas.</p>','Saat ini, Komisi III masih membahas RUU KUHAP yang mulanya ditargetkan rampung pada September 2025.\n','articles/01K8DTX7Y36AP8Y0PSZVCP6DWG.jpg','published',0,1,1,0,0,'2025-10-25 07:01:55',5,'2025-10-25 07:03:40','2025-10-26 13:17:01'),(10,2,2,'Pesawat Angkut Airbus A400M TNI AU Dijadwalkan Tiba 3 November','pesawat-angkut-airbus-a400m-tni-au-dijadwalkan-tiba-3-november','<p>KEPALA Dinas Penerangan TNI Angkatan Udara (Dispenau) Marsekal Pertama I Nyoman Suadnyana mengatakan pesawat angkut berat <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/airbus-a400m\"><strong>Airbus A400M</strong></a> yang dibeli Indonesia dijadwalkan tiba di Jakarta pada awal November ini.</p><p>Pesawat A400M itu akan memperkuat armada angkut berat serta ditempatkan di Pangkalan <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/tag/tni-au\"><strong>TNI AU</strong></a> atau Lanud Halim Perdanakusuma. “Sampai Jakarta rencana tanggal tiga November, sementara ditempatkan di Halim,” kata Nyoman saat dikonfirmasi, Sabtu, 25 Oktober 2025.</p><p></p><p>Kepala Staf Angkatan Udara (Kasau) Marsekal TNI M. Tonny Harjono sempat meninjau langsung proses akhir perakitan pesawat di fasilitas Airbus Military Limitada Sociedad (AMSL), Sevilla, Spanyol pada Kamis, 23 Oktober 2025.</p><p></p><p>Kunjungan tersebut dilakukan dalam rangka Commander Inspection untuk memastikan proses pengadaan pesawat berjalan sesuai kriteria dan spesifikasi yang dibutuhkan TNI AU. Uji terbang juga dilakukan untuk memastikan performa dan keandalan pesawat sebelum dikirim ke Indonesia.</p><p>Dalam kesempatan itu, Tonny disambut Head of Sales Transport &amp; Mission Aircraft AMSL, Luis Hernán Pérez, dan mendapatkan penjelasan tentang perkembangan pembuatan pesawat pertama Indonesia tersebut.</p><p>Nyoman mengatakan, kunjungan ini menjadi bagian dari upaya memastikan Indonesia memperoleh alat pertahanan terbaik. “Melalui Commander Inspection, TNI AU memastikan proses pengadaan berjalan sesuai kriteria sehingga Indonesia memperoleh alpalhankam terbaik,” kata dia.</p><p>A400M merupakan pesawat angkut militer serbaguna buatan Airbus yang mampu membawa muatan hingga puluhan ton, termasuk kendaraan lapis baja dan helikopter ringan. Pesawat ini juga dapat dioperasikan di landasan pendek dan tidak beraspal, menjadikannya aset strategis bagi TNI AU untuk mendukung operasi udara dan misi kemanusiaan di seluruh wilayah Indonesia.</p><p>Sebelumnya, Kementerian Pertahanan menandatangani kontrak pemesanan dua pesawat Airbus A400M dalam konfigurasi multirole tanker dan transport. Kontrak yang ditandatangani di sela-sela acara Dubai Airshow 2021 tersebut akan berlaku efektif pada 2022. Dalam kesempatan tersebut Kemhan juga menandatangani Letter of Intent (LoI) untuk akuisisi empat A400M di masa mendatang.</p>','Airbus A400M merupakan pesawat angkut militer serbaguna buatan Airbus yang mampu membawa muatan hingga puluhan ton.','articles/01K8DV16PECW31R898RGXFPRSB.jpg','published',1,0,1,0,0,'2025-10-25 07:03:59',2,'2025-10-25 07:05:50','2025-10-31 13:15:00'),(11,2,3,'Siapa Sosok yang Akan Menjadi Dirjen Pesantren?','siapa-sosok-yang-akan-menjadi-dirjen-pesantren','<p>SEKRETARIS Jenderal <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/kemenag\"><strong>Kementerian Agama</strong></a> Kamaruddin Amin menyatakan penentuan Direktur Jenderal Pesantren sepenuhnya berada di tangan Presiden Prabowo Subianto. Kementerian Agama, ujar Kamaruddin, hanya akan mengusulkan nama sesuai dengan mekanisme yang berlaku.</p><p></p><p>Meski begitu, Kamaruddin tak menjelaskan siapa nama yang diusulkan Kementerian Agama. “Kalau Dirjen, nanti diusulkan Menteri dan ditentukan oleh Presiden. Jadi itu ranahnya Presiden. Siapa yang diusulkan dan siapa yang ditentukan? Tunggu saja,” katanya, seperti dikutip dari keterangan tertulis di laman resmi Kementerian Agama, Sabtu, 25 Oktober 2025.</p><p></p><p>Kamaruddin memastikan pembentukan Direktorat Jenderal Pesantren Kementerian Agama terus berjalan. Ia mengungkapkan izin dari Presiden dan Kementerian Sekretariat Negara telah terbit.</p><p>Saat ini, Kamaruddin melanjutkan, pembentukan berlanjut di Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi (PANRB). “Presiden dan Mensesneg sudah mengeluarkan prakarsa, sudah dikirim ke Menteri PANRB. Tinggal tunggu waktu untuk segera diselesaikan. Insyaallah tidak menyeberang tahun,” ucapnya.</p><p></p><p>Kamaruddin berharap keberadaan Direktorat Jenderal Pesantren nantinya bisa membuat pembinaan dan pemberdayaan pesantren makin kuat, tanpa menghilangkan jati diri dan kemandirian pesantren sebagai lembaga pendidikan khas Indonesia.</p><p>Menteri Agama Nasaruddin Umar sebelumnya mengatakan Presiden menyetujui pembentukan Direktorat Jenderal Pesantren bertepatan dengan Hari Santri Nasional yang jatuh pada Rabu, 22 Oktober 2025.</p><p>Nasaruddin menuturkan persetujuan tersebut disampaikan Menteri Sekretaris Negara Prasetyo Hadi melalui surat bernomor B-617/M/D-1/HK.03.00/10/2025 tanggal 21 Oktober 2025. Dalam surat itu, Presiden memerintahkan Kementerian Agama segera membentuk Direktorat Jenderal Pesantren untuk menjadi perangkat pemerintah yang bertugas mengkonsolidasikan pesantren secara nasional.</p><p>Pembentukan Direktorat Jenderal Pesantren akan menggantikan struktur lama di bawah Direktorat Jenderal Pendidikan Islam yang selama ini hanya menangani urusan pendidikan pesantren.</p><p>Usulan pembentukan direktorat jenderal ini bergulir sejak 2019 atau saat Lukman Hakim Saifuddin masih menjabat Menteri Agama. Namun implementasi usul tersebut mandek hingga 2021. Kementerian Agama di bawah Menteri Agama Yaqut Cholil Qoumas lantas kembali mengusulkan kepada Kementerian PANRB pada 2021 dan 2023.</p>','Saat ini pembentukan Direktorat Jenderal Pesantren berlanjut di Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi.','articles/01K8DV7HH1KD4E09AFKWRECTSN.jpg','published',1,1,1,0,0,'2025-10-25 07:08:21',3,'2025-10-25 07:09:17','2025-10-26 13:37:30'),(12,2,3,'Saat Bahlil Pamer Sepatu Buatan UMKM Berlogo Kementerian ESDM','saat-bahlil-pamer-sepatu-buatan-umkm-berlogo-kementerian-esdm','<p>MENTERI Energi dan Sumber Daya Mineral (ESDM) <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/bahlil\"><strong>Bahlil</strong></a> Lahadalia memamerkan sepatu buatan Usaha Mikro, Kecil, dan Menengah atau <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/umkm\"><strong>UMKM</strong></a> saat mengunjungi ruangan media di Istana Kepresidenan, Jakarta, Jumat, 24 Oktober 2025.</p><p>Bahlil mendatangi ruangan media Istana untuk menjawab masalah stok BBM operator swasta hingga meme dirinya yang viral di media sosial. Selesai pemaparan, Bahlil memperlihatkan sepatu sneaker berwarna hitam dan kuning. Sepatu itu berlambang Kementerian ESDM pada sisinya.</p><p></p><p>“Produk UMKM ini. Warnanya kuning karena ESDM itu di dalam lambangnya ada kuning-kuningnya, coba lihat lambang ESDM ada kuningnya,” kata Ketua Umum Partai <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/golkar\"><strong>Golkar</strong></a> ini sambil mengangkat sepatunya di hadapan kamera.</p><p></p><p>Ia mengatakan sepatu buatan UMKM itu seharga Rp 250 ribu. Saat ditanya apakah warna kuning berkaitan dengan Golkar, Bahlil menyebut tidak pernah mencampuradukan politik dengan pemerintah sekalipun di dalam pemerintah ada politik. “Saya kan datang ke sini atas nama ESDM,” kata Bahlil.</p><p>Pada kesempatan ini, Bahlil menanggapi meme yang mengkritik dirinya di media sosial. Ia mengatakan kebatinannya terganggu dengan meme tersebut karena sudah menyasar dirinya pribadi. Ia bercerita sudah terbiasa dihina sejak masih kecil karena bukan anak pejabat. Bahkan, kata dia, ibunya hanya buruh cuci di rumah orang. Sedangkan ayahnya buruh bangunan. “Jadi hinaan ini terjadi sejak saya SD, masih kecil,” kata Bahlil.</p><p></p><p>Menurut Bahlil, kebijakan yang ia lakukan hanya melakukan arahan Presiden Prabowo Subianto. Ia menegaskan tidak akan mundur selangkah pun karena ada pihak yang mencoba mengintervensi negara.</p><p>“Kalau ada yang meme-meme, sudahlah saya maafkan. Tidak apa-apa. Sebenarnya kalau kritisi kebijakan itu tidak apa-apa. Tapi kalau sudah pribadi, sudah mengarah ke rasis, itu menurut saya tidak bagus,” kata Bahlil.</p><p>Di samping itu, Bahlil akan meminta organisasi kepemudaan Golkar mencabut laporan polisi terhadap penyebar meme di media sosial. “Jadi Insya allah, saya akan memanggil adik-adik saya itu, sayap organisasi, untuk sudah. Kalian yang sudah minta maaf, sudah maafkan. Jangan kita memperpanjang,” kata Bahlil.</p><p>Organisasi Kepemudaan Angkatan Muda Partai Golkar (AMPG) mendatangi Polda Metro Jaya pada Senin, 20 Oktober 2025. Kedatangan mereka ini bertujuan untuk berkonsultasi untuk melaporkan sejumlah akun media sosial yang menghina Ketua Umum Partai Golkar Bahlil Lahadalia.</p><p>“Maksud kedatangan kami hari ini untuk melaporkan beberapa akun media sosial yang secara terstruktur dan masif belakangan ini menyerang pribadi, marwah, dan martabat Ketua Umum Partai Golkar Bahlil Lahadalia,” ujar Wakil Ketua Umum AMPG, Sedek Bahta, saat ditemui di Polda Metro Jaya pada Senin, 20 Oktober 2025.</p><p>Sedek menyebut setidaknya terdapat lima hingga tujuh akun media sosial yang secara masif mengunggah konten-konten terhadap Bahlil. Dia mengatakan jumlah itu berpotensi bertambah sebab pihaknya masih menyisir akun-akun lain yang mengunggah konten serupa.</p><p><strong> Pilihan Editor: <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"https://www.tempo.co/politik/sidang-etik-gelar-doktor-bahlil-1168407\" class=\"hover:opacity-75\">Menanti Sidang Etik Pemberian Gelar Doktor untuk Bahlil</a></strong></p>','Bahlil Lahadalia memamerkan sepatu sneaker buatan UMKM berwarna hitam dan kuning. Sepatu itu berlambang kementerian ESDM.','articles/01K8DVBEK8QRE0R72BHXABKYJM.jpg','published',1,1,1,0,0,'2025-10-25 07:09:56',19,'2025-10-25 07:11:25','2025-11-10 15:23:58'),(13,2,5,'Alasan Muhammadiyah Tetapkan Awal Ramadan pada 18 Februari 2026','alasan-muhammadiyah-tetapkan-awal-ramadan-pada-18-februari-2026','<p>PIMPINAN Pusat Muhammadiyah menetapkan awal ramadan atau puasa 1447 Hijriah untuk tahun depan pada 18 Februari 2026. Keputusan tersebut tertuang dalam Maklumat PP Muhammadiyah Nomor 2/MLM/1.0/E/2025 tentang Penetapan Hisab Ramadhan, Syawal, dan Dzulhijjah 1447 Hijriah bertarikh 22 September 2025.</p><p>Ketua Bidang UMKM, Pemberdayaan Masyarakat, dan Lingkungan Hidup PP Muhammadiyah, Anwar Abbas, membenarkan keputusan lembaganya tersebut. Ia mengatakan keputusan penetapan awal ramadan itu merupakan hasil hisab hakiki Majelis Tarjih dan Tajdid Muhammadiyah.</p><p></p><p>&quot;Tentunya dengan mempedomani prinsip, syarat, dan parameter Kalender Hijriah Global Tunggal (KHGT),&quot; kata Anwar melalui pesan <em>WhatsApp</em>, pada Jumat, 24 Oktober 2025.</p><p></p><p>Anwar juga mengarahkan <em>Tempo</em> untuk menghubungi Sekretaris PP Muhammadiyah Muhammad Sayuti untuk mendapatkan penjelasan lebih rinci tentang metode dan mekanisme penetapan awal ramadan 1447 hijriah tersebut. &quot;Beliau yang lebih mengetahui lengkapnya,&quot; ujar Anwar.</p><p>Muhammad Sayuti belum menjawab konfirmasi soal ini. Dalam maklumat PP Muhammadiyah itu disebutkan bahwa penetapan awal ramadan pada 18 Februari 2026 didasari perhitungan astronomis. Misalnya, ijtimak menjelang ramadan 1447 hijriah akan terjadi pada 17 Februari 2026 pukul 12.01 UTC (<em>Temps Universel Coordonné) --</em>rujukan penetapan waktu secara global. Ijtimak adalah kondisi ketika bumi, bulan, dan matahari berada pada posisi garis bujur yang sama, atau batas antara bulan yang sedang berlangsung dengan bulan berikutnya.</p><p></p><p>Pada saat matahari terbenam di hari ijtimak, sebelum pukul 24.00 UTC tidak ada satu wilayah di muka bumi yang memenuhi Parameter Kalender Global (PKG) 1, yaitu tinggi bulan minimal 5 derajat dan elongasi minimal 8 derajat sebelum masuk pukul 24.00 UTC.</p><p>Selanjutnya, penerapan KHGT itu berlanjut dengan memeriksa PKG 2. Pemeriksaan hisab membuktikan setelah pukul 24.00 UTC, terdapat wilayah di daratan Amerika, tepatnya di koordinat 56°48’49&quot; Lintang Utara dan 158°51’44&quot; Bujur Barat, yang akan memenuhi syarat, yaitu dengan tinggi bulan minimal 5 derajat dan elongasi 8 derajat.</p><p>Di saat yang sama, waktu ijtimak tercatat sebelum fajar di Selandia Baru. Dengan demikian, berdasarkan prinsip kesatuan matlak global, 1 ramadhan 1447 hijriah ditetapkan berlaku serentak di seluruh dunia pada 18 Februari 2026.</p>','Pemeriksaan hisab, setelah pukul 24.00 UTC pada 17 Februari 2026 , ada wilayah di Amerika memenuhi syarat dengan tinggi bulan minimal 5 derajat.','articles/01K8DVFC0QCWFEGM7EWQ9309MP.jpg','published',1,1,1,0,0,'2025-10-25 07:12:09',5,'2025-10-25 07:13:34','2025-11-10 15:02:01'),(14,2,1,'Mahasiswa UI Menolak Peleburan SIL dengan SKSG jadi SPPB','mahasiswa-ui-menolak-peleburan-sil-dengan-sksg-jadi-sppb','<p>Himpunan Mahasiswa Sekolah Ilmu Lingkungan <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/universitas-indonesia\"><strong>Universitas Indonesia</strong></a> menolak penggabungan SIL dengan Sekolah Kajian Stratejik dan Global atau SKSG UI. Kedua sekolah itu dilebur dan diganti namanya menjadi Sekolah Pascasarjana Pembangunan Berkelanjutan (SPPB) atau <em>Graduate School of Sustainable Development</em> (GSSD) UI.</p><p>Himpunan Mahasiswa SIL UI mendesak rektor Heri Hermansyah untuk membatalkan keputusan mengenai peresmian SPPB. “(Kami menuntut kepada pihak Rektorat UI) untuk membatalkan surat keputusan peresmian Sekolah Pascasarjana Pembangunan Berkelajutan yang diresmikan pada tanggal 22 Oktober 2025,” kata Ketua Himpasiling UI, Aldi Agus Setiawan, dalam video yang diunggah ke akun Instagram @himpasiling_ui pada Sabtu, 25 Oktober 2025.</p><p>Dalam video tersebut, Aldi membacakan pernyataan sikap dengan didampingi sejumlah mahasiswa lain. Menurut dia, penggabungan yang dilakukan oleh Rektorat UI tidak berdasarkan kajian akademik dan minim partisipasi.</p><p></p><p>Lebih lanjut, Adi mengatakan bahwa pembentukan SPPB ini mengabaikan prinsip akuntabilitas, transparansi, hingga akses berkeadilan yang diatur dalam Peraturan Pemerintah Nomo 75 Tahun 2021 tentang Statuta Universitas Indonesia.</p><p>Atas dasar itu, Adi menyerukan agar Rektorat UI melakukan evaluasi menyeluruh terhadap proses penggabungan SIL dengan SKSG. “Segala bentuk keputusan atau pelaksanaan, pergabungan, (ditangguhkan) hingga dilakukan kajian akademik independen dan transparan dan dapat diakses publik,” kata dia.</p><p></p><p>Dia juga meminta Rektorat UI agar menyelenggarakan dialog publik yang melibatkan mahasiswa, alumni, dosen, hingga tenaga pendidikan SIL sebelum menindaklanjuti keputusan penggabungan. Adi meyakini bahwa UI adalah kampus perjuangan dan pusat ilmu pengetahuan yang menempatkan prinsip partisipasi akademik.</p><p>Dalam keterangannya, ia memaparkan tiga konsekuensi yang timbul dari peleburan SIL dan SKSG. Pertama, soal kejelasan akreditasi dan status beasiswa mahasiswa. Kedua, perubahan kurikulum yang tidak disosialisasikan. Lalu ketiga, hilangnya identitas kelembagaan SIL UI yang dianggap memiliki visi khas dalam ilmu lingkungan dan pembangunan berkelanjutan.</p><p>Dengan memperhatikan tiga hal tersebut, Adi mengajak sivitas UI yang lain untuk menolak penggabungan dan pergantian nama SIL-SKSG menjadi Sekolah Pascasarjana Pembangunan Berkelanjutan.</p><p>“Mahasiswa Sekolah Ilmu Lingkungan Universitas Indonesia menolak segala bentuk perubahan nama dan penggabungan dengan SKSG UI tanpa kajian mendalam dan pelibatan mahasiswa secara penuh,” ujar Adi menegaskan.</p><p>Pada Rabu, 22 Oktober 2025, Rektor UI <a target=\"_blank\" rel=\"noopener\" href=\"https://www.tempo.co/tag/heri-hermansyah\"><strong>Heri Hermansyah</strong></a> meresmikan SPPB di Balai Sidang UI, Depok, Jawa Barat. Menurut Heri, proses penggabungan ini melibatkan empat organ UI, yakni Senat Akademik, Dewan Guru Besar, Majelis Wali Amanat dan Rektorat.</p><p>Heri mengatakan kualitas SPPB ini dipantau oleh Senat Akademik dan perwakilan seluruh fakultas yang terdiri dari guru besar dan lektor kepala. &quot;Jadi ini sudah melalui proses yang proper, sesuai dengan regulasi yang ada di Universitas Indonesia dan tata cara akademik yang baik,&quot; kata dia.</p><p>Heri juga mengatakan penggabungan ini didasari pada studi perkembangan keilmuan secara global dan diskusi internal empat organ UI. Hasilnya, kata dia, muncul satu kata kunci, yaitu sustainable development atau pembangunan berkelanjutan.</p><p>Disinggung <em>rebranding</em> sekolah tersebut lantaran kasus disertasi mahasiswa doktoral SKSG UI dan Menteri Energi dan Sumber daya Mineral (ESDM) Bahlil Lahadalia, Heri mengatakan tim dari empat organ UI, yakni MWA, Senat Akademik, Dewan Guru Besar menemukan ada ketidakpatuhan di sana. &quot;Dengan rebranding sekolah baru, adanya sekolah yang baru, kita berharap tidak terbebani oleh masalah lalu lagi,&quot; ujar Heri.</p><p>Sementara itu, Direktur SPPB UI Supriatna mengatakan pendirian sekolah ini berkaca pada sekolah pembangunan berkelanjutan di perguruan tinggi luar negeri. &quot;Multidisiplin, interdisiplin, dan transdisiplin. Jadi sifatnya bisa masuk ke semua, baik ekonomi, sosial, politik, ilmu lingkungan, dan lain-lain,&quot; kata Supriatna.</p>','Menurut Heri, proses penggabungan SIL dan SKSG melibatkan empat organ UI, yakni Senat Akademik, Dewan Guru Besar, Majelis Wali Amanat dan Rektorat.','articles/01K8FWVHERQREME65TJ0N3G7X3.jpg','published',1,1,1,0,0,'2025-10-26 09:13:36',7,'2025-10-26 09:16:10','2025-11-10 15:05:43');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0','i:1;',1761483943),('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer','i:1761483943;',1761483943),('laravel-cache-livewire-rate-limiter:70c084e07f9b5fc30060dd5018ae4a2dfef25e13','i:1;',1761744688),('laravel-cache-livewire-rate-limiter:70c084e07f9b5fc30060dd5018ae4a2dfef25e13:timer','i:1761744688;',1761744688);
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#3B82F6',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Politik','politik',NULL,'#3B82F6',1,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(2,'Olahraga','olahraga',NULL,'#3B82F6',1,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(3,'Teknologi','teknologi',NULL,'#3B82F6',1,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(4,'Budaya','budaya',NULL,'#3B82F6',1,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(5,'Ekonomi','ekonomi',NULL,'#3B82F6',1,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(6,'Kesehatan','kesehatan',NULL,'#3B82F6',1,'2025-10-20 08:52:57','2025-10-20 08:52:57');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_10_02_132332_add_role_to_users_table',1),(5,'2025_10_02_132351_create_categories_table',1),(6,'2025_10_02_132403_create_articles_table',1),(7,'2025_10_02_132419_create_tags_table',1),(8,'2025_10_02_132448_create_article_tag_table',1),(9,'2025_10_02_132459_create_ads_table',1),(10,'2025_10_02_132512_create_analytics_table',1),(11,'2025_10_02_135000_create_sample_articles',1),(12,'2025_10_02_143730_add_color_description_active_to_categories_table',1),(13,'2025_10_02_143749_add_color_description_active_to_categories_table',1),(14,'2025_10_02_143834_add_color_description_active_to_tags_table',1),(15,'2025_10_02_161622_add_view_count_to_articles_table',1),(16,'2025_10_02_164826_fix_article_image_urls',1),(17,'2025_10_03_170144_add_admin_control_fields_to_articles_table',1),(18,'2025_10_03_171541_add_missing_fields_to_categories_table',1),(19,'2025_10_20_032320_add_clicks_to_ads_table',1),(20,'2025_10_20_032327_add_clicks_to_ads_table',1),(21,'2025_10_26_091147_create_notifications_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#10B981',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_name_unique` (`name`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','editor','writer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'writer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@example.com','2025-10-20 08:52:57','$2y$12$sYgIw1Zchel/eaOsEj88XuhE9.b00IDA/Nq4xHxHvJFBwtsjKr7vO','admin',NULL,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(2,'Admin RBTV','admin@rbtv.com','2025-10-20 08:52:57','$2y$12$WpNCys.W2bj6gYhvTJVw2elzgn2ugGKCYeRs9YaoXRJICfWWketrq','admin',NULL,'2025-10-20 08:52:57','2025-10-20 08:52:57'),(3,'Editor','editor@rbtv.com','2025-10-20 08:52:57','$2y$12$ulNwO6FC1JkKgD1O03.fZ.7HDwIPGbGhIwRrhF7XI2o1dbXNShXha','editor',NULL,'2025-10-20 08:52:57','2025-10-21 00:04:16'),(4,'writer','writer@writer.com',NULL,'$2y$12$tpWwCMjjyIbxrnSpAOB6eOhIrTxOa/FHz1Pb6YHenAlNv6Gc6O7K2','writer',NULL,'2025-10-21 00:05:02','2025-10-21 00:05:02'),(5,'Writer Test','writer@rbtv.com',NULL,'$2y$12$x8wwOSV2Bi829Hb0fglDqu0Lba7vRE.r54wC/rXc.2/DDz4Aw93Eq','writer',NULL,'2025-10-21 00:21:12','2025-10-21 00:21:12');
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

-- Dump completed on 2025-11-10 16:23:33
