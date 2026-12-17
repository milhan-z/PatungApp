-- PatungApp: struktur dan data demo
-- Final Project PBKK C 2026 - Muhammad Hilman Azhar (5025241264), A. Wildan Kevin Assyauqi (5025241265)
--
-- Cara impor:
--   1. Buat database:  CREATE DATABASE patungapp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   2. Impor file ini: mysql -u root patungapp < database.sql  (atau menu Import di phpMyAdmin)
--
-- Diambil dari database hasil `php artisan migrate:fresh --seed` pada 17 Desember 2026.
-- Akun demo dan kata sandinya tercantum di DEMO.md pada repositori.
-- Tabel sessions, cache, dan jobs hanya disertakan strukturnya (datanya sementara).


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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `house_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `activity_logs_house_id_foreign` (`house_id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_house_id_foreign` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,2,'Hilman membuat kos Kontrakan Keputih Gg. 2','2026-09-28 02:00:00');
INSERT INTO `activity_logs` VALUES (2,1,3,'Wildan bergabung ke kos','2026-09-28 04:00:00');
INSERT INTO `activity_logs` VALUES (3,1,4,'Dimas bergabung ke kos','2026-09-28 05:00:00');
INSERT INTO `activity_logs` VALUES (4,1,5,'Raka bergabung ke kos','2026-09-28 06:00:00');
INSERT INTO `activity_logs` VALUES (5,1,6,'Sari bergabung ke kos','2026-09-28 07:00:00');
INSERT INTO `activity_logs` VALUES (6,1,2,'Hilman menambahkan Wifi Oktober Rp300.000','2026-10-03 04:54:00');
INSERT INTO `activity_logs` VALUES (7,1,2,'Hilman menambahkan Iuran kebersihan Oktober Rp50.000','2026-10-05 09:36:00');
INSERT INTO `activity_logs` VALUES (8,1,3,'Wildan menambahkan Token listrik Oktober Rp245.000','2026-10-08 02:17:00');
INSERT INTO `activity_logs` VALUES (9,1,4,'Dimas menambahkan Isi ulang galon Rp20.000','2026-10-04 10:40:00');
INSERT INTO `activity_logs` VALUES (10,1,5,'Raka menambahkan Isi ulang galon Rp20.000','2026-10-08 05:19:00');
INSERT INTO `activity_logs` VALUES (11,1,3,'Wildan menambahkan Isi ulang galon Rp20.000','2026-10-12 10:53:00');
INSERT INTO `activity_logs` VALUES (12,1,2,'Hilman menambahkan Isi ulang galon Rp20.000','2026-10-16 11:04:00');
INSERT INTO `activity_logs` VALUES (13,1,5,'Raka menambahkan Gas elpiji 3 kg Rp25.000','2026-10-14 01:18:00');
INSERT INTO `activity_logs` VALUES (14,1,6,'Sari menambahkan Belanja dapur: beras dan minyak Rp85.000','2026-10-06 04:48:00');
INSERT INTO `activity_logs` VALUES (15,1,3,'Wildan menambahkan Belanja dapur bulanan Rp120.000','2026-10-20 02:56:00');
INSERT INTO `activity_logs` VALUES (16,1,2,'Hilman menambahkan Wifi November Rp300.000','2026-11-03 14:11:00');
INSERT INTO `activity_logs` VALUES (17,1,2,'Hilman menambahkan Iuran kebersihan November Rp50.000','2026-11-05 13:33:00');
INSERT INTO `activity_logs` VALUES (18,1,4,'Dimas menambahkan Token listrik November Rp280.000','2026-11-08 11:18:00');
INSERT INTO `activity_logs` VALUES (19,1,5,'Raka menambahkan Isi ulang galon Rp20.000','2026-11-04 10:20:00');
INSERT INTO `activity_logs` VALUES (20,1,4,'Dimas menambahkan Isi ulang galon Rp20.000','2026-11-08 08:04:00');
INSERT INTO `activity_logs` VALUES (21,1,3,'Wildan menambahkan Isi ulang galon Rp20.000','2026-11-12 03:17:00');
INSERT INTO `activity_logs` VALUES (22,1,2,'Hilman menambahkan Isi ulang galon Rp20.000','2026-11-16 03:41:00');
INSERT INTO `activity_logs` VALUES (23,1,5,'Raka menambahkan Isi ulang galon Rp20.000','2026-11-16 01:19:00');
INSERT INTO `activity_logs` VALUES (24,1,6,'Sari menambahkan Belanja dapur: telur dan sabun cuci Rp60.000','2026-11-09 14:24:00');
INSERT INTO `activity_logs` VALUES (25,1,5,'Raka menambahkan Belanja dapur bulanan Rp145.000','2026-11-23 08:05:00');
INSERT INTO `activity_logs` VALUES (26,1,2,'Hilman menambahkan Wifi Desember Rp300.000','2026-12-03 13:10:00');
INSERT INTO `activity_logs` VALUES (27,1,2,'Hilman menambahkan Iuran kebersihan Desember Rp50.000','2026-12-05 12:08:00');
INSERT INTO `activity_logs` VALUES (28,1,5,'Raka menambahkan Token listrik Desember Rp190.000','2026-12-08 10:16:00');
INSERT INTO `activity_logs` VALUES (29,1,3,'Wildan menambahkan Isi ulang galon Rp20.000','2026-12-04 04:23:00');
INSERT INTO `activity_logs` VALUES (30,1,5,'Raka menambahkan Isi ulang galon Rp20.000','2026-12-08 11:49:00');
INSERT INTO `activity_logs` VALUES (31,1,2,'Hilman menambahkan Isi ulang galon Rp20.000','2026-12-12 04:57:00');
INSERT INTO `activity_logs` VALUES (32,1,5,'Raka menambahkan Gas elpiji 3 kg Rp25.000','2026-12-02 11:21:00');
INSERT INTO `activity_logs` VALUES (33,1,3,'Wildan menambahkan Belanja dapur: beras dan minyak Rp95.000','2026-12-07 05:11:00');
INSERT INTO `activity_logs` VALUES (34,1,4,'Dimas mencatat pembayaran Rp165.000 ke Wildan','2026-11-02 12:00:00');
INSERT INTO `activity_logs` VALUES (35,1,3,'Wildan menerima pembayaran Rp165.000 dari Dimas','2026-11-02 15:00:00');
INSERT INTO `activity_logs` VALUES (36,1,5,'Raka mencatat pembayaran Rp140.000 ke Hilman','2026-11-02 13:00:00');
INSERT INTO `activity_logs` VALUES (37,1,2,'Hilman menerima pembayaran Rp140.000 dari Raka','2026-11-02 15:05:00');
INSERT INTO `activity_logs` VALUES (38,1,6,'Sari mencatat pembayaran Rp45.000 ke Hilman','2026-11-02 14:00:00');
INSERT INTO `activity_logs` VALUES (39,1,2,'Hilman menerima pembayaran Rp45.000 dari Sari','2026-11-02 15:10:00');
INSERT INTO `activity_logs` VALUES (40,1,6,'Sari mencatat pembayaran Rp35.000 ke Wildan','2026-11-02 15:00:00');
INSERT INTO `activity_logs` VALUES (41,1,3,'Wildan menerima pembayaran Rp35.000 dari Sari','2026-11-02 15:15:00');
INSERT INTO `activity_logs` VALUES (42,1,3,'Wildan mencatat pembayaran Rp172.000 ke Hilman','2026-12-01 13:00:00');
INSERT INTO `activity_logs` VALUES (43,1,2,'Hilman menolak pembayaran Rp172.000 dari Wildan','2026-12-02 00:45:00');
INSERT INTO `activity_logs` VALUES (44,1,6,'Sari mencatat pembayaran Rp107.000 ke Dimas','2026-12-01 13:00:00');
INSERT INTO `activity_logs` VALUES (45,1,4,'Dimas menerima pembayaran Rp107.000 dari Sari','2026-12-01 15:05:00');
INSERT INTO `activity_logs` VALUES (46,1,5,'Raka mencatat pembayaran Rp6.000 ke Hilman','2026-12-01 14:00:00');
INSERT INTO `activity_logs` VALUES (47,1,2,'Hilman menerima pembayaran Rp6.000 dari Raka','2026-12-01 15:10:00');
INSERT INTO `activity_logs` VALUES (48,1,5,'Raka mencatat pembayaran Rp1.000 ke Dimas','2026-12-01 15:00:00');
INSERT INTO `activity_logs` VALUES (49,1,4,'Dimas menerima pembayaran Rp1.000 dari Raka','2026-12-01 15:15:00');
INSERT INTO `activity_logs` VALUES (50,1,4,'Dimas mencatat pembayaran Rp147.000 ke Hilman','2026-12-15 13:30:00');
INSERT INTO `activity_logs` VALUES (51,1,6,'Sari mencatat pembayaran Rp88.000 ke Raka','2026-12-16 01:10:00');
INSERT INTO `activity_logs` VALUES (52,2,7,'Bima membuat kos Kos Mulyosari Blok C','2026-09-30 03:00:00');
INSERT INTO `activity_logs` VALUES (53,2,8,'Nadia bergabung ke kos','2026-09-30 05:00:00');
INSERT INTO `activity_logs` VALUES (54,2,9,'Fajar bergabung ke kos','2026-09-30 06:00:00');
INSERT INTO `activity_logs` VALUES (55,2,7,'Bima menambahkan Wifi Oktober Rp150.000','2026-10-02 09:31:00');
INSERT INTO `activity_logs` VALUES (56,2,8,'Nadia menambahkan Token listrik Oktober Rp120.000','2026-10-06 06:59:00');
INSERT INTO `activity_logs` VALUES (57,2,7,'Bima menambahkan Isi ulang galon Rp21.000','2026-10-10 08:06:00');
INSERT INTO `activity_logs` VALUES (58,2,7,'Bima menambahkan Wifi November Rp150.000','2026-11-02 07:29:00');
INSERT INTO `activity_logs` VALUES (59,2,9,'Fajar menambahkan Token listrik November Rp135.000','2026-11-06 06:58:00');
INSERT INTO `activity_logs` VALUES (60,2,7,'Bima menambahkan Isi ulang galon Rp21.000','2026-11-10 07:44:00');
INSERT INTO `activity_logs` VALUES (61,2,7,'Bima menambahkan Wifi Desember Rp150.000','2026-12-02 06:51:00');
INSERT INTO `activity_logs` VALUES (62,2,8,'Nadia menambahkan Token listrik Desember Rp105.000','2026-12-06 14:05:00');
INSERT INTO `activity_logs` VALUES (63,2,7,'Bima menambahkan Isi ulang galon Rp21.000','2026-12-10 13:51:00');
INSERT INTO `activity_logs` VALUES (64,2,9,'Fajar mencatat pembayaran Rp74.000 ke Bima','2026-11-03 12:00:00');
INSERT INTO `activity_logs` VALUES (65,2,7,'Bima menerima pembayaran Rp74.000 dari Fajar','2026-11-03 15:00:00');
INSERT INTO `activity_logs` VALUES (66,2,9,'Fajar mencatat pembayaran Rp23.000 ke Nadia','2026-11-03 13:00:00');
INSERT INTO `activity_logs` VALUES (67,2,8,'Nadia menerima pembayaran Rp23.000 dari Fajar','2026-11-03 15:05:00');
INSERT INTO `activity_logs` VALUES (68,2,8,'Nadia mencatat pembayaran Rp69.000 ke Bima','2026-12-02 12:00:00');
INSERT INTO `activity_logs` VALUES (69,2,7,'Bima menerima pembayaran Rp69.000 dari Nadia','2026-12-02 15:00:00');
INSERT INTO `activity_logs` VALUES (70,2,8,'Nadia mencatat pembayaran Rp33.000 ke Fajar','2026-12-02 13:00:00');
INSERT INTO `activity_logs` VALUES (71,2,9,'Fajar menerima pembayaran Rp33.000 dari Nadia','2026-12-02 15:05:00');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `color` char(7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Listrik','#C9952B','2026-12-16 23:57:32','2026-12-16 23:57:32');
INSERT INTO `categories` VALUES (2,'Wifi','#4A6FA5','2026-12-16 23:57:32','2026-12-16 23:57:32');
INSERT INTO `categories` VALUES (3,'Air & Galon','#2E8B8B','2026-12-16 23:57:32','2026-12-16 23:57:32');
INSERT INTO `categories` VALUES (4,'Gas','#C2683A','2026-12-16 23:57:32','2026-12-16 23:57:32');
INSERT INTO `categories` VALUES (5,'Kebersihan','#7A8B3A','2026-12-16 23:57:32','2026-12-16 23:57:32');
INSERT INTO `categories` VALUES (6,'Belanja Dapur','#8E3B46','2026-12-16 23:57:32','2026-12-16 23:57:32');
INSERT INTO `categories` VALUES (7,'Lainnya','#7D7870','2026-12-16 23:57:32','2026-12-16 23:57:32');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expense_shares`
--

DROP TABLE IF EXISTS `expense_shares`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expense_shares` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `expense_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `amount` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expense_shares_expense_id_user_id_unique` (`expense_id`,`user_id`),
  KEY `expense_shares_user_id_foreign` (`user_id`),
  CONSTRAINT `expense_shares_expense_id_foreign` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expense_shares_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=156 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expense_shares`
--

LOCK TABLES `expense_shares` WRITE;
/*!40000 ALTER TABLE `expense_shares` DISABLE KEYS */;
INSERT INTO `expense_shares` VALUES (1,1,2,60000);
INSERT INTO `expense_shares` VALUES (2,1,3,60000);
INSERT INTO `expense_shares` VALUES (3,1,4,60000);
INSERT INTO `expense_shares` VALUES (4,1,5,60000);
INSERT INTO `expense_shares` VALUES (5,1,6,60000);
INSERT INTO `expense_shares` VALUES (6,2,2,10000);
INSERT INTO `expense_shares` VALUES (7,2,3,10000);
INSERT INTO `expense_shares` VALUES (8,2,4,10000);
INSERT INTO `expense_shares` VALUES (9,2,5,10000);
INSERT INTO `expense_shares` VALUES (10,2,6,10000);
INSERT INTO `expense_shares` VALUES (11,3,2,49000);
INSERT INTO `expense_shares` VALUES (12,3,3,49000);
INSERT INTO `expense_shares` VALUES (13,3,4,49000);
INSERT INTO `expense_shares` VALUES (14,3,5,49000);
INSERT INTO `expense_shares` VALUES (15,3,6,49000);
INSERT INTO `expense_shares` VALUES (16,4,2,5000);
INSERT INTO `expense_shares` VALUES (17,4,3,5000);
INSERT INTO `expense_shares` VALUES (18,4,4,5000);
INSERT INTO `expense_shares` VALUES (19,4,5,5000);
INSERT INTO `expense_shares` VALUES (20,5,2,5000);
INSERT INTO `expense_shares` VALUES (21,5,3,5000);
INSERT INTO `expense_shares` VALUES (22,5,4,5000);
INSERT INTO `expense_shares` VALUES (23,5,5,5000);
INSERT INTO `expense_shares` VALUES (24,6,2,5000);
INSERT INTO `expense_shares` VALUES (25,6,3,5000);
INSERT INTO `expense_shares` VALUES (26,6,4,5000);
INSERT INTO `expense_shares` VALUES (27,6,5,5000);
INSERT INTO `expense_shares` VALUES (28,7,2,5000);
INSERT INTO `expense_shares` VALUES (29,7,3,5000);
INSERT INTO `expense_shares` VALUES (30,7,4,5000);
INSERT INTO `expense_shares` VALUES (31,7,5,5000);
INSERT INTO `expense_shares` VALUES (32,8,2,5000);
INSERT INTO `expense_shares` VALUES (33,8,3,5000);
INSERT INTO `expense_shares` VALUES (34,8,4,5000);
INSERT INTO `expense_shares` VALUES (35,8,5,5000);
INSERT INTO `expense_shares` VALUES (36,8,6,5000);
INSERT INTO `expense_shares` VALUES (37,9,2,17000);
INSERT INTO `expense_shares` VALUES (38,9,3,17000);
INSERT INTO `expense_shares` VALUES (39,9,4,17000);
INSERT INTO `expense_shares` VALUES (40,9,5,17000);
INSERT INTO `expense_shares` VALUES (41,9,6,17000);
INSERT INTO `expense_shares` VALUES (42,10,2,24000);
INSERT INTO `expense_shares` VALUES (43,10,3,24000);
INSERT INTO `expense_shares` VALUES (44,10,4,24000);
INSERT INTO `expense_shares` VALUES (45,10,5,24000);
INSERT INTO `expense_shares` VALUES (46,10,6,24000);
INSERT INTO `expense_shares` VALUES (47,11,2,60000);
INSERT INTO `expense_shares` VALUES (48,11,3,60000);
INSERT INTO `expense_shares` VALUES (49,11,4,60000);
INSERT INTO `expense_shares` VALUES (50,11,5,60000);
INSERT INTO `expense_shares` VALUES (51,11,6,60000);
INSERT INTO `expense_shares` VALUES (52,12,2,10000);
INSERT INTO `expense_shares` VALUES (53,12,3,10000);
INSERT INTO `expense_shares` VALUES (54,12,4,10000);
INSERT INTO `expense_shares` VALUES (55,12,5,10000);
INSERT INTO `expense_shares` VALUES (56,12,6,10000);
INSERT INTO `expense_shares` VALUES (57,13,2,56000);
INSERT INTO `expense_shares` VALUES (58,13,3,56000);
INSERT INTO `expense_shares` VALUES (59,13,4,56000);
INSERT INTO `expense_shares` VALUES (60,13,5,56000);
INSERT INTO `expense_shares` VALUES (61,13,6,56000);
INSERT INTO `expense_shares` VALUES (62,14,2,5000);
INSERT INTO `expense_shares` VALUES (63,14,3,5000);
INSERT INTO `expense_shares` VALUES (64,14,4,5000);
INSERT INTO `expense_shares` VALUES (65,14,5,5000);
INSERT INTO `expense_shares` VALUES (66,15,2,5000);
INSERT INTO `expense_shares` VALUES (67,15,3,5000);
INSERT INTO `expense_shares` VALUES (68,15,4,5000);
INSERT INTO `expense_shares` VALUES (69,15,5,5000);
INSERT INTO `expense_shares` VALUES (70,16,2,5000);
INSERT INTO `expense_shares` VALUES (71,16,3,5000);
INSERT INTO `expense_shares` VALUES (72,16,4,5000);
INSERT INTO `expense_shares` VALUES (73,16,5,5000);
INSERT INTO `expense_shares` VALUES (74,17,2,5000);
INSERT INTO `expense_shares` VALUES (75,17,3,5000);
INSERT INTO `expense_shares` VALUES (76,17,4,5000);
INSERT INTO `expense_shares` VALUES (77,17,5,5000);
INSERT INTO `expense_shares` VALUES (78,18,2,5000);
INSERT INTO `expense_shares` VALUES (79,18,3,5000);
INSERT INTO `expense_shares` VALUES (80,18,4,5000);
INSERT INTO `expense_shares` VALUES (81,18,5,5000);
INSERT INTO `expense_shares` VALUES (82,19,2,12000);
INSERT INTO `expense_shares` VALUES (83,19,3,12000);
INSERT INTO `expense_shares` VALUES (84,19,4,12000);
INSERT INTO `expense_shares` VALUES (85,19,5,12000);
INSERT INTO `expense_shares` VALUES (86,19,6,12000);
INSERT INTO `expense_shares` VALUES (87,20,2,29000);
INSERT INTO `expense_shares` VALUES (88,20,3,29000);
INSERT INTO `expense_shares` VALUES (89,20,4,29000);
INSERT INTO `expense_shares` VALUES (90,20,5,29000);
INSERT INTO `expense_shares` VALUES (91,20,6,29000);
INSERT INTO `expense_shares` VALUES (92,21,2,60000);
INSERT INTO `expense_shares` VALUES (93,21,3,60000);
INSERT INTO `expense_shares` VALUES (94,21,4,60000);
INSERT INTO `expense_shares` VALUES (95,21,5,60000);
INSERT INTO `expense_shares` VALUES (96,21,6,60000);
INSERT INTO `expense_shares` VALUES (97,22,2,10000);
INSERT INTO `expense_shares` VALUES (98,22,3,10000);
INSERT INTO `expense_shares` VALUES (99,22,4,10000);
INSERT INTO `expense_shares` VALUES (100,22,5,10000);
INSERT INTO `expense_shares` VALUES (101,22,6,10000);
INSERT INTO `expense_shares` VALUES (102,23,2,38000);
INSERT INTO `expense_shares` VALUES (103,23,3,38000);
INSERT INTO `expense_shares` VALUES (104,23,4,38000);
INSERT INTO `expense_shares` VALUES (105,23,5,38000);
INSERT INTO `expense_shares` VALUES (106,23,6,38000);
INSERT INTO `expense_shares` VALUES (107,24,2,5000);
INSERT INTO `expense_shares` VALUES (108,24,3,5000);
INSERT INTO `expense_shares` VALUES (109,24,4,5000);
INSERT INTO `expense_shares` VALUES (110,24,5,5000);
INSERT INTO `expense_shares` VALUES (111,25,2,5000);
INSERT INTO `expense_shares` VALUES (112,25,3,5000);
INSERT INTO `expense_shares` VALUES (113,25,4,5000);
INSERT INTO `expense_shares` VALUES (114,25,5,5000);
INSERT INTO `expense_shares` VALUES (115,26,2,5000);
INSERT INTO `expense_shares` VALUES (116,26,3,5000);
INSERT INTO `expense_shares` VALUES (117,26,4,5000);
INSERT INTO `expense_shares` VALUES (118,26,5,5000);
INSERT INTO `expense_shares` VALUES (119,27,2,5000);
INSERT INTO `expense_shares` VALUES (120,27,3,5000);
INSERT INTO `expense_shares` VALUES (121,27,4,5000);
INSERT INTO `expense_shares` VALUES (122,27,5,5000);
INSERT INTO `expense_shares` VALUES (123,27,6,5000);
INSERT INTO `expense_shares` VALUES (124,28,2,19000);
INSERT INTO `expense_shares` VALUES (125,28,3,19000);
INSERT INTO `expense_shares` VALUES (126,28,4,19000);
INSERT INTO `expense_shares` VALUES (127,28,5,19000);
INSERT INTO `expense_shares` VALUES (128,28,6,19000);
INSERT INTO `expense_shares` VALUES (129,29,7,50000);
INSERT INTO `expense_shares` VALUES (130,29,8,50000);
INSERT INTO `expense_shares` VALUES (131,29,9,50000);
INSERT INTO `expense_shares` VALUES (132,30,7,40000);
INSERT INTO `expense_shares` VALUES (133,30,8,40000);
INSERT INTO `expense_shares` VALUES (134,30,9,40000);
INSERT INTO `expense_shares` VALUES (135,31,7,7000);
INSERT INTO `expense_shares` VALUES (136,31,8,7000);
INSERT INTO `expense_shares` VALUES (137,31,9,7000);
INSERT INTO `expense_shares` VALUES (138,32,7,50000);
INSERT INTO `expense_shares` VALUES (139,32,8,50000);
INSERT INTO `expense_shares` VALUES (140,32,9,50000);
INSERT INTO `expense_shares` VALUES (141,33,7,45000);
INSERT INTO `expense_shares` VALUES (142,33,8,45000);
INSERT INTO `expense_shares` VALUES (143,33,9,45000);
INSERT INTO `expense_shares` VALUES (144,34,7,7000);
INSERT INTO `expense_shares` VALUES (145,34,8,7000);
INSERT INTO `expense_shares` VALUES (146,34,9,7000);
INSERT INTO `expense_shares` VALUES (147,35,7,50000);
INSERT INTO `expense_shares` VALUES (148,35,8,50000);
INSERT INTO `expense_shares` VALUES (149,35,9,50000);
INSERT INTO `expense_shares` VALUES (150,36,7,35000);
INSERT INTO `expense_shares` VALUES (151,36,8,35000);
INSERT INTO `expense_shares` VALUES (152,36,9,35000);
INSERT INTO `expense_shares` VALUES (153,37,7,7000);
INSERT INTO `expense_shares` VALUES (154,37,8,7000);
INSERT INTO `expense_shares` VALUES (155,37,9,7000);
/*!40000 ALTER TABLE `expense_shares` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `house_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `paid_by` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `title` varchar(100) NOT NULL,
  `amount` bigint(20) unsigned NOT NULL,
  `expense_date` date NOT NULL,
  `split_type` enum('equal','exact') NOT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_category_id_foreign` (`category_id`),
  KEY `expenses_paid_by_foreign` (`paid_by`),
  KEY `expenses_created_by_foreign` (`created_by`),
  KEY `expenses_house_id_expense_date_index` (`house_id`,`expense_date`),
  CONSTRAINT `expenses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `expenses_house_id_foreign` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_paid_by_foreign` FOREIGN KEY (`paid_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES (1,1,2,2,2,'Wifi Oktober',300000,'2026-10-03','equal',NULL,NULL,'2026-10-03 04:54:00','2026-10-03 04:54:00');
INSERT INTO `expenses` VALUES (2,1,5,2,2,'Iuran kebersihan Oktober',50000,'2026-10-05','equal',NULL,NULL,'2026-10-05 09:36:00','2026-10-05 09:36:00');
INSERT INTO `expenses` VALUES (3,1,1,3,3,'Token listrik Oktober',245000,'2026-10-08','equal',NULL,NULL,'2026-10-08 02:17:00','2026-10-08 02:17:00');
INSERT INTO `expenses` VALUES (4,1,3,4,4,'Isi ulang galon',20000,'2026-10-04','exact',NULL,NULL,'2026-10-04 10:40:00','2026-10-04 10:40:00');
INSERT INTO `expenses` VALUES (5,1,3,5,5,'Isi ulang galon',20000,'2026-10-08','exact',NULL,NULL,'2026-10-08 05:19:00','2026-10-08 05:19:00');
INSERT INTO `expenses` VALUES (6,1,3,3,3,'Isi ulang galon',20000,'2026-10-12','exact',NULL,NULL,'2026-10-12 10:53:00','2026-10-12 10:53:00');
INSERT INTO `expenses` VALUES (7,1,3,2,2,'Isi ulang galon',20000,'2026-10-16','exact',NULL,NULL,'2026-10-16 11:04:00','2026-10-16 11:04:00');
INSERT INTO `expenses` VALUES (8,1,4,5,5,'Gas elpiji 3 kg',25000,'2026-10-14','equal',NULL,NULL,'2026-10-14 01:18:00','2026-10-14 01:18:00');
INSERT INTO `expenses` VALUES (9,1,6,6,6,'Belanja dapur: beras dan minyak',85000,'2026-10-06','equal',NULL,NULL,'2026-10-06 04:48:00','2026-10-06 04:48:00');
INSERT INTO `expenses` VALUES (10,1,6,3,3,'Belanja dapur bulanan',120000,'2026-10-20','equal',NULL,NULL,'2026-10-20 02:56:00','2026-10-20 02:56:00');
INSERT INTO `expenses` VALUES (11,1,2,2,2,'Wifi November',300000,'2026-11-03','equal',NULL,NULL,'2026-11-03 14:11:00','2026-11-03 14:11:00');
INSERT INTO `expenses` VALUES (12,1,5,2,2,'Iuran kebersihan November',50000,'2026-11-05','equal',NULL,NULL,'2026-11-05 13:33:00','2026-11-05 13:33:00');
INSERT INTO `expenses` VALUES (13,1,1,4,4,'Token listrik November',280000,'2026-11-08','equal',NULL,NULL,'2026-11-08 11:18:00','2026-11-08 11:18:00');
INSERT INTO `expenses` VALUES (14,1,3,5,5,'Isi ulang galon',20000,'2026-11-04','exact',NULL,NULL,'2026-11-04 10:20:00','2026-11-04 10:20:00');
INSERT INTO `expenses` VALUES (15,1,3,4,4,'Isi ulang galon',20000,'2026-11-08','exact',NULL,NULL,'2026-11-08 08:04:00','2026-11-08 08:04:00');
INSERT INTO `expenses` VALUES (16,1,3,3,3,'Isi ulang galon',20000,'2026-11-12','exact',NULL,NULL,'2026-11-12 03:17:00','2026-11-12 03:17:00');
INSERT INTO `expenses` VALUES (17,1,3,2,2,'Isi ulang galon',20000,'2026-11-16','exact',NULL,NULL,'2026-11-16 03:41:00','2026-11-16 03:41:00');
INSERT INTO `expenses` VALUES (18,1,3,5,5,'Isi ulang galon',20000,'2026-11-16','exact',NULL,NULL,'2026-11-16 01:19:00','2026-11-16 01:19:00');
INSERT INTO `expenses` VALUES (19,1,6,6,6,'Belanja dapur: telur dan sabun cuci',60000,'2026-11-09','equal',NULL,NULL,'2026-11-09 14:24:00','2026-11-09 14:24:00');
INSERT INTO `expenses` VALUES (20,1,6,5,5,'Belanja dapur bulanan',145000,'2026-11-23','equal',NULL,NULL,'2026-11-23 08:05:00','2026-11-23 08:05:00');
INSERT INTO `expenses` VALUES (21,1,2,2,2,'Wifi Desember',300000,'2026-12-03','equal',NULL,NULL,'2026-12-03 13:10:00','2026-12-03 13:10:00');
INSERT INTO `expenses` VALUES (22,1,5,2,2,'Iuran kebersihan Desember',50000,'2026-12-05','equal',NULL,NULL,'2026-12-05 12:08:00','2026-12-05 12:08:00');
INSERT INTO `expenses` VALUES (23,1,1,5,5,'Token listrik Desember',190000,'2026-12-08','equal',NULL,NULL,'2026-12-08 10:16:00','2026-12-08 10:16:00');
INSERT INTO `expenses` VALUES (24,1,3,3,3,'Isi ulang galon',20000,'2026-12-04','exact',NULL,NULL,'2026-12-04 04:23:00','2026-12-04 04:23:00');
INSERT INTO `expenses` VALUES (25,1,3,5,5,'Isi ulang galon',20000,'2026-12-08','exact',NULL,NULL,'2026-12-08 11:49:00','2026-12-08 11:49:00');
INSERT INTO `expenses` VALUES (26,1,3,2,2,'Isi ulang galon',20000,'2026-12-12','exact',NULL,NULL,'2026-12-12 04:57:00','2026-12-12 04:57:00');
INSERT INTO `expenses` VALUES (27,1,4,5,5,'Gas elpiji 3 kg',25000,'2026-12-02','equal',NULL,NULL,'2026-12-02 11:21:00','2026-12-02 11:21:00');
INSERT INTO `expenses` VALUES (28,1,6,3,3,'Belanja dapur: beras dan minyak',95000,'2026-12-07','equal',NULL,NULL,'2026-12-07 05:11:00','2026-12-07 05:11:00');
INSERT INTO `expenses` VALUES (29,2,2,7,7,'Wifi Oktober',150000,'2026-10-02','equal',NULL,NULL,'2026-10-02 09:31:00','2026-10-02 09:31:00');
INSERT INTO `expenses` VALUES (30,2,1,8,8,'Token listrik Oktober',120000,'2026-10-06','equal',NULL,NULL,'2026-10-06 06:59:00','2026-10-06 06:59:00');
INSERT INTO `expenses` VALUES (31,2,3,7,7,'Isi ulang galon',21000,'2026-10-10','equal',NULL,NULL,'2026-10-10 08:06:00','2026-10-10 08:06:00');
INSERT INTO `expenses` VALUES (32,2,2,7,7,'Wifi November',150000,'2026-11-02','equal',NULL,NULL,'2026-11-02 07:29:00','2026-11-02 07:29:00');
INSERT INTO `expenses` VALUES (33,2,1,9,9,'Token listrik November',135000,'2026-11-06','equal',NULL,NULL,'2026-11-06 06:58:00','2026-11-06 06:58:00');
INSERT INTO `expenses` VALUES (34,2,3,7,7,'Isi ulang galon',21000,'2026-11-10','equal',NULL,NULL,'2026-11-10 07:44:00','2026-11-10 07:44:00');
INSERT INTO `expenses` VALUES (35,2,2,7,7,'Wifi Desember',150000,'2026-12-02','equal',NULL,NULL,'2026-12-02 06:51:00','2026-12-02 06:51:00');
INSERT INTO `expenses` VALUES (36,2,1,8,8,'Token listrik Desember',105000,'2026-12-06','equal',NULL,NULL,'2026-12-06 14:05:00','2026-12-06 14:05:00');
INSERT INTO `expenses` VALUES (37,2,3,7,7,'Isi ulang galon',21000,'2026-12-10','equal',NULL,NULL,'2026-12-10 13:51:00','2026-12-10 13:51:00');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `house_members`
--

DROP TABLE IF EXISTS `house_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `house_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `house_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `role` enum('bendahara','anggota') NOT NULL DEFAULT 'anggota',
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `house_members_house_id_user_id_unique` (`house_id`,`user_id`),
  KEY `house_members_user_id_foreign` (`user_id`),
  CONSTRAINT `house_members_house_id_foreign` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `house_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `house_members`
--

LOCK TABLES `house_members` WRITE;
/*!40000 ALTER TABLE `house_members` DISABLE KEYS */;
INSERT INTO `house_members` VALUES (1,1,2,'bendahara','2026-09-28 02:00:00');
INSERT INTO `house_members` VALUES (2,1,3,'anggota','2026-09-28 04:00:00');
INSERT INTO `house_members` VALUES (3,1,4,'anggota','2026-09-28 05:00:00');
INSERT INTO `house_members` VALUES (4,1,5,'anggota','2026-09-28 06:00:00');
INSERT INTO `house_members` VALUES (5,1,6,'anggota','2026-09-28 07:00:00');
INSERT INTO `house_members` VALUES (6,2,7,'bendahara','2026-09-30 03:00:00');
INSERT INTO `house_members` VALUES (7,2,8,'anggota','2026-09-30 05:00:00');
INSERT INTO `house_members` VALUES (8,2,9,'anggota','2026-09-30 06:00:00');
/*!40000 ALTER TABLE `house_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `houses`
--

DROP TABLE IF EXISTS `houses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `houses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `invite_code` char(6) NOT NULL,
  `payment_info` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `houses_invite_code_unique` (`invite_code`),
  KEY `houses_created_by_foreign` (`created_by`),
  CONSTRAINT `houses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `houses`
--

LOCK TABLES `houses` WRITE;
/*!40000 ALTER TABLE `houses` DISABLE KEYS */;
INSERT INTO `houses` VALUES (1,'Kontrakan Keputih Gg. 2','Jl. Keputih Gg. 2 No. 14, Sukolilo, Surabaya','KPT2AB','BCA 1234567890 a.n. Hilman Azhar / GoPay 081234567890',2,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `houses` VALUES (2,'Kos Mulyosari Blok C','Jl. Mulyosari Blok C No. 7, Mulyorejo, Surabaya','MLY7CQ','Mandiri 1400012345678 a.n. Bima Saputra',7,'2026-09-30 03:00:00','2026-09-30 03:00:00');
/*!40000 ALTER TABLE `houses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` VALUES (4,'2026_12_16_000001_create_houses_table',1);
INSERT INTO `migrations` VALUES (5,'2026_12_16_000002_create_categories_table',1);
INSERT INTO `migrations` VALUES (6,'2026_12_16_000003_create_expenses_table',1);
INSERT INTO `migrations` VALUES (7,'2026_12_16_000004_create_settlements_table',1);
INSERT INTO `migrations` VALUES (8,'2026_12_16_000005_create_activity_logs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
-- Table structure for table `settlements`
--

DROP TABLE IF EXISTS `settlements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settlements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `house_id` bigint(20) unsigned NOT NULL,
  `from_user_id` bigint(20) unsigned NOT NULL,
  `to_user_id` bigint(20) unsigned NOT NULL,
  `amount` bigint(20) unsigned NOT NULL,
  `paid_at` date NOT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','rejected') NOT NULL DEFAULT 'pending',
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `settlements_from_user_id_foreign` (`from_user_id`),
  KEY `settlements_to_user_id_foreign` (`to_user_id`),
  KEY `settlements_house_id_status_index` (`house_id`,`status`),
  CONSTRAINT `settlements_from_user_id_foreign` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `settlements_house_id_foreign` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `settlements_to_user_id_foreign` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settlements`
--

LOCK TABLES `settlements` WRITE;
/*!40000 ALTER TABLE `settlements` DISABLE KEYS */;
INSERT INTO `settlements` VALUES (1,1,4,3,165000,'2026-11-02',NULL,NULL,'confirmed','2026-11-02 15:00:00','2026-11-02 12:00:00','2026-11-02 12:00:00');
INSERT INTO `settlements` VALUES (2,1,5,2,140000,'2026-11-02',NULL,NULL,'confirmed','2026-11-02 15:05:00','2026-11-02 13:00:00','2026-11-02 13:00:00');
INSERT INTO `settlements` VALUES (3,1,6,2,45000,'2026-11-02',NULL,NULL,'confirmed','2026-11-02 15:10:00','2026-11-02 14:00:00','2026-11-02 14:00:00');
INSERT INTO `settlements` VALUES (4,1,6,3,35000,'2026-11-02',NULL,NULL,'confirmed','2026-11-02 15:15:00','2026-11-02 15:00:00','2026-11-02 15:00:00');
INSERT INTO `settlements` VALUES (5,1,3,2,172000,'2026-12-01',NULL,'Transfer patungan November','rejected','2026-12-02 00:45:00','2026-12-01 13:00:00','2026-12-01 13:00:00');
INSERT INTO `settlements` VALUES (6,1,6,4,107000,'2026-12-01',NULL,NULL,'confirmed','2026-12-01 15:05:00','2026-12-01 13:00:00','2026-12-01 13:00:00');
INSERT INTO `settlements` VALUES (7,1,5,2,6000,'2026-12-01',NULL,NULL,'confirmed','2026-12-01 15:10:00','2026-12-01 14:00:00','2026-12-01 14:00:00');
INSERT INTO `settlements` VALUES (8,1,5,4,1000,'2026-12-01',NULL,NULL,'confirmed','2026-12-01 15:15:00','2026-12-01 15:00:00','2026-12-01 15:00:00');
INSERT INTO `settlements` VALUES (9,1,4,2,147000,'2026-12-15',NULL,NULL,'pending',NULL,'2026-12-15 13:30:00','2026-12-15 13:30:00');
INSERT INTO `settlements` VALUES (10,1,6,5,88000,'2026-12-16',NULL,'Lewat GoPay ya','pending',NULL,'2026-12-16 01:10:00','2026-12-16 01:10:00');
INSERT INTO `settlements` VALUES (11,2,9,7,74000,'2026-11-03',NULL,NULL,'confirmed','2026-11-03 15:00:00','2026-11-03 12:00:00','2026-11-03 12:00:00');
INSERT INTO `settlements` VALUES (12,2,9,8,23000,'2026-11-03',NULL,NULL,'confirmed','2026-11-03 15:05:00','2026-11-03 13:00:00','2026-11-03 13:00:00');
INSERT INTO `settlements` VALUES (13,2,8,7,69000,'2026-12-02',NULL,NULL,'confirmed','2026-12-02 15:00:00','2026-12-02 12:00:00','2026-12-02 12:00:00');
INSERT INTO `settlements` VALUES (14,2,8,9,33000,'2026-12-02',NULL,NULL,'confirmed','2026-12-02 15:05:00','2026-12-02 13:00:00','2026-12-02 13:00:00');
/*!40000 ALTER TABLE `settlements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin PatungApp','admin@patungapp.test',NULL,'admin',1,'2026-09-28 02:00:00','$2y$12$cmQWk2vwsbwozdcnW1P4.eqSDRzsvdoe7aIytLyFBgQ6HQk.x8uiC',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (2,'Hilman Azhar','hilman@patungapp.test','081234567890','user',1,'2026-09-28 02:00:00','$2y$12$hOJcDEBEzar0F4LmvH2byu1uJqc70L36BkFe/q75rv.Orwz6AJsym',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (3,'Wildan Kevin','wildan@patungapp.test','081234567891','user',1,'2026-09-28 02:00:00','$2y$12$ivCorNlTofT4tCdRktdHdevCNn1g4.yJPt3uc3SiEq/bc2srI0nQW',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (4,'Dimas Pratama','dimas@patungapp.test','081234567892','user',1,'2026-09-28 02:00:00','$2y$12$9jXAVkOvOyQormzQKEsnLeWyB1n4jWrbwhHtfQKW20Naf0HO9Rq5i',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (5,'Raka Aditya','raka@patungapp.test','081234567893','user',1,'2026-09-28 02:00:00','$2y$12$ncwoHEl0Y8fIwCNgFC8C3earjv8rGG/HT.YviG1/OEo96AqWhBRXu',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (6,'Sari Wulandari','sari@patungapp.test','081234567894','user',1,'2026-09-28 02:00:00','$2y$12$fPs9WxI7LFkCnplaED0nxuuWfO0MxYaOTzSJZxUxslKQfWJ4Xzsoa',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (7,'Bima Saputra','bima@patungapp.test','081234567895','user',1,'2026-09-28 02:00:00','$2y$12$tbpwe4NNxq6OJw.0dH0cze9hSs5FFTSBap1puft/0gv9CiJfPEeIK',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (8,'Nadia Putri','nadia@patungapp.test','081234567896','user',1,'2026-09-28 02:00:00','$2y$12$R6r4gFPGZ4dW9eFSN.iF4.m0X2vUda1wMCV9vI7Fb9JHT8SFWHRsC',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
INSERT INTO `users` VALUES (9,'Fajar Ramadhan','fajar@patungapp.test','081234567897','user',1,'2026-09-28 02:00:00','$2y$12$uT0m2DitM0Id1rnx.RhtmurfCIfPeG506U9EFAI5rAUmvXWBfPL/6',NULL,'2026-09-28 02:00:00','2026-09-28 02:00:00');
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

-- Dump completed
