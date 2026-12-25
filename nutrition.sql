CREATE DATABASE  IF NOT EXISTS `nutrition` /*!40100 DEFAULT CHARACTER SET utf8mb3 */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `nutrition`;
-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: localhost    Database: nutrition
-- ------------------------------------------------------
-- Server version	9.1.0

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
-- Table structure for table `activity_levels`
--

DROP TABLE IF EXISTS `activity_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_levels` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_levels`
--

LOCK TABLES `activity_levels` WRITE;
/*!40000 ALTER TABLE `activity_levels` DISABLE KEYS */;
INSERT INTO `activity_levels` VALUES (1,'SEDENTARY كسول'),(2,'LIGHT_ACTIVE نشاط خفيف sports 1–3 days/week'),(3,'MODERATE_ACTIVE نشاط متوسط sports 3–5 days/week'),(4,'VERY_ACTIVE نشاط عالي sports 6–7 days/week'),(5,'EXTREMELY_ACTIVE نشاط قوي training twice a day');
/*!40000 ALTER TABLE `activity_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ascitis_levels`
--

DROP TABLE IF EXISTS `ascitis_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ascitis_levels` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ascitis_levels`
--

LOCK TABLES `ascitis_levels` WRITE;
/*!40000 ALTER TABLE `ascitis_levels` DISABLE KEYS */;
INSERT INTO `ascitis_levels` VALUES (1,'NONE لا يوجد'),(2,'Mild خفيف'),(3,'Moderate متوسط'),(4,'Severe شديد');
/*!40000 ALTER TABLE `ascitis_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attachments`
--

DROP TABLE IF EXISTS `attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `filepath` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL,
  `visit_id` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attachments`
--

LOCK TABLES `attachments` WRITE;
/*!40000 ALTER TABLE `attachments` DISABLE KEYS */;
INSERT INTO `attachments` VALUES (2,'ما بعد رمضان.pdf','attachments/dKdGBbqAj5K8ve3dQfSrAmJ54x8OrDQ4C8EHiZJZ.pdf','2026-04-04 17:31:50',1,'2026-04-04 17:31:50');
/*!40000 ALTER TABLE `attachments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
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
  `key` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ckd_levels`
--

DROP TABLE IF EXISTS `ckd_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ckd_levels` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ckd_levels`
--

LOCK TABLES `ckd_levels` WRITE;
/*!40000 ALTER TABLE `ckd_levels` DISABLE KEYS */;
INSERT INTO `ckd_levels` VALUES (1,'Stage 1'),(2,'Stage 2'),(3,'Stage 3a'),(4,'Stage 3b'),(5,'Stage 4'),(6,'Stage 5');
/*!40000 ALTER TABLE `ckd_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diet_plan_details`
--

DROP TABLE IF EXISTS `diet_plan_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diet_plan_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `diet_plan_id` int NOT NULL,
  `exchange_list_item_id` int NOT NULL,
  `quant` int NOT NULL,
  `meal_id` int NOT NULL,
  `day_no` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diet_plan_details`
--

LOCK TABLES `diet_plan_details` WRITE;
/*!40000 ALTER TABLE `diet_plan_details` DISABLE KEYS */;
INSERT INTO `diet_plan_details` VALUES (56,57,15,1,1,0,NULL,NULL,NULL),(57,57,1,3,1,0,NULL,'2026-07-17 15:55:08','2026-07-17 16:10:36'),(58,198,1,1,1,0,NULL,'2026-07-23 12:44:11','2026-07-23 12:44:11'),(59,198,7,1,1,0,NULL,'2026-07-23 13:19:46','2026-07-23 13:19:46'),(60,198,10,1,1,0,NULL,'2026-07-23 14:35:46','2026-07-23 14:35:46'),(61,198,2,1,1,0,NULL,'2026-07-23 14:38:10','2026-07-23 14:38:10');
/*!40000 ALTER TABLE `diet_plan_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diet_plans`
--

DROP TABLE IF EXISTS `diet_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diet_plans` (
  `id` int NOT NULL AUTO_INCREMENT,
  `visit_id` int NOT NULL,
  `theraputic_diet_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  `entry_type` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=199 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diet_plans`
--

LOCK TABLES `diet_plans` WRITE;
/*!40000 ALTER TABLE `diet_plans` DISABLE KEYS */;
INSERT INTO `diet_plans` VALUES (57,1,1,'2026-07-08 18:49:01','2026-07-23 11:16:07','2026-07-23 11:16:07','exchange_lists','specific_days'),(196,4,1,'2026-07-23 11:22:07','2026-07-23 11:22:19',NULL,'exchange_lists','all_days'),(197,4,1,'2026-07-23 11:40:28','2026-07-23 11:40:36',NULL,'exchange_lists','all_days'),(198,4,1,'2026-07-23 12:15:48','2026-07-23 12:31:36',NULL,'exchange_lists','all_days');
/*!40000 ALTER TABLE `diet_plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dose_forms`
--

DROP TABLE IF EXISTS `dose_forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dose_forms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `ar_name` varchar(45) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dose_forms`
--

LOCK TABLES `dose_forms` WRITE;
/*!40000 ALTER TABLE `dose_forms` DISABLE KEYS */;
INSERT INTO `dose_forms` VALUES (1,'cup','كوب'),(2,'Teaspoon','معلقة صغيرة'),(3,'TableSpoonfull','معلقة كبيرة'),(4,'Grams','جرام'),(5,'Med Piece','ثمرة متوسطة'),(6,'Large Piece','ثمرة كبيرة'),(7,'Piece','قطعة'),(8,'Loaf','رغيف');
/*!40000 ALTER TABLE `dose_forms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `edema_levels`
--

DROP TABLE IF EXISTS `edema_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `edema_levels` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `edema_levels`
--

LOCK TABLES `edema_levels` WRITE;
/*!40000 ALTER TABLE `edema_levels` DISABLE KEYS */;
INSERT INTO `edema_levels` VALUES (1,'NONE لا يوجد'),(2,'Mild خفيف'),(3,'Moderate متوسط'),(4,'Severe شديد');
/*!40000 ALTER TABLE `edema_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exchange_list_item_doses`
--

DROP TABLE IF EXISTS `exchange_list_item_doses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exchange_list_item_doses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `exchange_list_item_id` int unsigned NOT NULL,
  `dose_form_id` int unsigned NOT NULL,
  `amount` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `dose_form_id` (`dose_form_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exchange_list_item_doses`
--

LOCK TABLES `exchange_list_item_doses` WRITE;
/*!40000 ALTER TABLE `exchange_list_item_doses` DISABLE KEYS */;
INSERT INTO `exchange_list_item_doses` VALUES (1,1,8,0.50),(2,2,8,0.25),(3,3,2,1.00),(4,4,2,1.00),(5,5,2,1.00),(6,8,3,3.00),(7,8,1,0.50),(8,1,4,30.00),(9,6,7,1.00),(10,9,1,1.00),(11,7,3,3.00),(12,10,5,1.00),(13,11,1,1.00),(14,12,7,1.00),(15,13,7,2.00),(16,14,1,1.00),(17,15,1,0.50),(18,15,4,20.00),(19,16,1,0.04),(20,16,4,20.00),(21,17,1,1.00),(22,17,3,10.00);
/*!40000 ALTER TABLE `exchange_list_item_doses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exchange_list_items`
--

DROP TABLE IF EXISTS `exchange_list_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exchange_list_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ar_name` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `food_category_id` int DEFAULT '0',
  `starch_serv_count` decimal(2,1) DEFAULT '0.0',
  `veg_serv_count` decimal(2,1) DEFAULT '0.0',
  `fruits_serv_count` decimal(2,1) DEFAULT '0.0',
  `legumes_serv_count` decimal(2,1) DEFAULT '0.0',
  `meat_serv_count` decimal(2,1) DEFAULT '0.0',
  `milk_serv_count` decimal(2,1) DEFAULT '0.0',
  `fat_serv_count` decimal(2,1) DEFAULT '0.0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`),
  UNIQUE KEY `ar_name_UNIQUE` (`ar_name`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exchange_list_items`
--

LOCK TABLES `exchange_list_items` WRITE;
/*!40000 ALTER TABLE `exchange_list_items` DISABLE KEYS */;
INSERT INTO `exchange_list_items` VALUES (1,'small local bread','خبز بلدي صغير',1,1.0,0.0,0.0,0.0,0.0,0.0,0.0),(2,'large local bread','خبز بلدي كبير',1,1.0,0.0,0.0,0.0,0.0,0.0,0.0),(3,'butter','زبده',11,0.0,0.0,0.0,0.0,0.0,0.0,1.0),(4,'corn oil','زيت ذرة',13,0.0,0.0,0.0,0.0,0.0,0.0,1.0),(5,'olive oil','زيت زيتون',12,0.0,0.0,0.0,0.0,0.0,0.0,1.0),(6,'gril potato','بطاطا مشوية',1,1.0,0.0,0.0,0.0,0.0,0.0,0.0),(7,'cooked veg with red sauce','خضار مطبوخ بالصلصة',2,0.0,1.0,0.0,0.0,0.0,0.0,0.0),(8,'beans','فول',10,0.0,0.0,0.0,1.0,0.0,0.0,0.0),(9,'skimmed milk','لبن منزوع الدسم',4,0.0,0.0,0.0,0.0,0.0,1.0,0.0),(10,'apple','تفاحه',3,0.0,0.0,0.0,0.0,0.0,1.0,0.0),(11,'full creamed milk','لبن كامل الدسم',6,0.0,0.0,0.0,0.0,0.0,1.0,0.0),(12,'grilled meat stick','شريحه لحم مشوي',9,0.0,0.0,0.0,0.0,1.0,0.0,0.0),(13,'egg','بيض مسلوق',8,0.0,0.0,0.0,0.0,1.0,0.0,0.0),(16,'Ahmed Zakaria','احمد زكريا',0,0.0,0.0,0.0,0.0,0.0,0.0,0.0),(17,'soso','sfsdfsdf',4,0.0,0.0,0.0,0.0,0.0,1.0,0.0);
/*!40000 ALTER TABLE `exchange_list_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `food_categories`
--

DROP TABLE IF EXISTS `food_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `food_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `main_food_category_id` int NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `ar_name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `carb_factor` int DEFAULT NULL,
  `protien_factor` int DEFAULT NULL,
  `fat_factor` int DEFAULT NULL,
  `fiber_factor` int DEFAULT NULL,
  `serv_calories` int DEFAULT NULL,
  `exch_list_calories` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `food_categories`
--

LOCK TABLES `food_categories` WRITE;
/*!40000 ALTER TABLE `food_categories` DISABLE KEYS */;
INSERT INTO `food_categories` VALUES (1,1,'STARCH',' النشويات',15,3,0,2,80,80),(2,2,'VEGETABLES','الخضروات',5,2,0,2,25,25),(3,3,'FRUITS',' الفواكه',15,0,0,2,25,60),(4,4,'SKIMMED Dairy','لبنيات خالي الدسم',12,8,0,2,60,100),(5,4,'HALF-FAT Dairy','لبنيات نصف دسم',12,8,5,0,120,120),(6,4,'Full-FAT Dairy',' لبنيات كامل الدسم',12,8,8,0,150,160),(7,5,'LEAN-MEAT','اللحوم قليل الدهن',0,7,2,0,45,45),(8,5,'MEDIUM-FAT MEAT','اللحوم متوسط الدهن',0,7,3,0,75,75),(9,5,'HIGH-FAT MEAT','اللحوم عالي الدهن',0,7,5,0,100,100),(10,6,'LEGUMES','بقوليات',15,9,1,8,110,110),(11,7,'SFA',' دهون مشبعة',0,0,5,0,45,45),(12,7,'MUFA','دهون غير مشبعة أحادية',0,0,5,0,45,45),(13,7,'PUFA','دهون غير مشبعة متعددة',5,0,5,0,45,45);
/*!40000 ALTER TABLE `food_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `foods`
--

DROP TABLE IF EXISTS `foods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `foods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `ar_name` varchar(45) DEFAULT NULL,
  `food_category_id` int unsigned NOT NULL,
  `carbohydrates_g` int NOT NULL,
  `protein_g` int NOT NULL,
  `fat_g` int NOT NULL,
  `ash_g` int NOT NULL,
  `fiber_g` int NOT NULL,
  `energy_kcal` int NOT NULL,
  `water_g` int NOT NULL,
  `sod_mg` int NOT NULL,
  `pot_mg` int NOT NULL,
  `calc_mg` int NOT NULL,
  `phosp_mg` int NOT NULL,
  `mag_mg` int NOT NULL,
  `iron_mg` int NOT NULL,
  `zinc_mg` int NOT NULL,
  `cu_mg` int NOT NULL,
  `vit_a_ugRE` int NOT NULL,
  `vit_c_mg` int NOT NULL,
  `thiamin_mg` int NOT NULL,
  `riboflavin_mg` int NOT NULL,
  `cholesterol_mg` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`),
  UNIQUE KEY `ar_name_UNIQUE` (`ar_name`),
  KEY `food_categories_id_foreign` (`food_category_id`),
  CONSTRAINT `food_categories_id_foreign` FOREIGN KEY (`food_category_id`) REFERENCES `food_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `foods`
--

LOCK TABLES `foods` WRITE;
/*!40000 ALTER TABLE `foods` DISABLE KEYS */;
INSERT INTO `foods` VALUES (1,'Cooked White Rice','ارز ابيض مطهي',3,28,2,0,1,0,130,70,1,35,10,30,12,0,0,0,0,0,0,0,0),(2,'Apple, raw','تفاح ني',2,14,0,0,1,2,52,85,1,150,6,11,5,0,0,0,2,5,0,0,0),(3,'Broccoli, raw','بركلي',2,7,3,0,1,3,34,89,33,316,47,66,21,1,0,0,31,89,0,0,0),(4,'Skimmed Milk','لبن منزوع الدسم',4,5,3,0,1,0,35,91,42,150,120,95,10,0,0,0,50,0,0,0,5),(5,'Chicken Breast, grilled','فراخ مشوية',5,0,31,3,1,0,165,65,74,256,15,220,29,1,1,0,13,0,0,0,85);
/*!40000 ALTER TABLE `foods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb3_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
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
  `queue` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lactating_periods`
--

DROP TABLE IF EXISTS `lactating_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lactating_periods` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lactating_periods`
--

LOCK TABLES `lactating_periods` WRITE;
/*!40000 ALTER TABLE `lactating_periods` DISABLE KEYS */;
INSERT INTO `lactating_periods` VALUES (1,'Not Lactating'),(2,'6-12 months'),(3,'12-24 months'),(4,'0-6 months');
/*!40000 ALTER TABLE `lactating_periods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `main_food_categories`
--

DROP TABLE IF EXISTS `main_food_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `main_food_categories` (
  `id` int unsigned NOT NULL,
  `name` varchar(45) DEFAULT NULL,
  `ar_name` varchar(45) DEFAULT NULL,
  `starch_serv_count` decimal(2,1) DEFAULT '0.0',
  `veg_serv_count` decimal(2,1) DEFAULT '0.0',
  `fruits_serv_count` decimal(2,1) DEFAULT '0.0',
  `legumes_serv_count` decimal(2,1) DEFAULT '0.0',
  `meat_serv_count` decimal(2,1) DEFAULT '0.0',
  `milk_serv_count` decimal(2,1) DEFAULT '0.0',
  `fat_serv_count` decimal(2,1) DEFAULT '0.0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `main_food_categories`
--

LOCK TABLES `main_food_categories` WRITE;
/*!40000 ALTER TABLE `main_food_categories` DISABLE KEYS */;
INSERT INTO `main_food_categories` VALUES (1,'STARCH',' النشويات',1.0,0.0,0.0,0.0,0.0,0.0,0.0),(2,'VEGETABLES','الخضروات',0.0,1.0,0.0,0.0,0.0,0.0,0.0),(3,'FRUITS',' الفواكه',0.0,0.0,1.0,0.0,0.0,0.0,0.0),(4,'MILK','البان',0.0,0.0,0.0,0.0,0.0,1.0,0.0),(5,'MEAT','لحوم',0.0,0.0,0.0,0.0,1.0,0.0,0.0),(6,'LEGUMES',' البقوليات',0.0,0.0,0.0,1.0,0.0,0.0,0.0),(7,'FAT','دهون',0.0,0.0,0.0,0.0,0.0,0.0,1.0),(8,'OTHERS','أخرى',0.0,0.0,0.0,0.0,0.0,0.0,0.0);
/*!40000 ALTER TABLE `main_food_categories` ENABLE KEYS */;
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
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_03_26_150013_create_notifications_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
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
  `email` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `patients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` text NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` int DEFAULT NULL,
  `race_id` int NOT NULL,
  `mobile` text NOT NULL,
  `sex` varchar(255) NOT NULL,
  `diabetic` tinyint(1) NOT NULL DEFAULT '0',
  `blood_pressure` tinyint(1) NOT NULL DEFAULT '0',
  `hyper_thyroid` tinyint(1) NOT NULL DEFAULT '0',
  `hypo_thyroid` tinyint(1) NOT NULL DEFAULT '0',
  `ckd` tinyint(1) DEFAULT '0',
  `heart_faliure` tinyint(1) NOT NULL DEFAULT '0',
  `hepatic_patient` tinyint(1) NOT NULL DEFAULT '0',
  `git_disorders` tinyint(1) NOT NULL DEFAULT '0',
  `pre_sergery` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `akd` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patients`
--

LOCK TABLES `patients` WRITE;
/*!40000 ALTER TABLE `patients` DISABLE KEYS */;
INSERT INTO `patients` VALUES (1,3,'حلا زكريا','2013-01-10',13,5,'01000000000','Female',0,0,0,0,NULL,0,0,0,0,'ddsgsgsg','2026-03-26 17:31:33','2026-04-15 18:39:04',NULL,NULL),(2,3,'ملك كريم','2004-12-31',11,1,'01223266444','Male',0,0,1,0,1,1,1,0,0,'zvadfvvvvvvvvvvvvvv999999999999','2026-03-26 17:37:59','2026-04-06 21:17:10',NULL,NULL),(3,3,'نيرمين','1985-10-01',40,5,'01000000000','Female',0,0,0,0,NULL,0,0,0,0,'سيلبلبل','2026-04-04 15:43:07','2026-04-15 20:45:55',NULL,NULL);
/*!40000 ALTER TABLE `patients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pregnant_periods`
--

DROP TABLE IF EXISTS `pregnant_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pregnant_periods` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pregnant_periods`
--

LOCK TABLES `pregnant_periods` WRITE;
/*!40000 ALTER TABLE `pregnant_periods` DISABLE KEYS */;
INSERT INTO `pregnant_periods` VALUES (1,'NO Pregnancy'),(2,'First Trimester'),(3,'Second Trimester'),(4,'Third Trimester');
/*!40000 ALTER TABLE `pregnant_periods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `preset_details`
--

DROP TABLE IF EXISTS `preset_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `preset_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `serving_preset_id` int NOT NULL,
  `food_category_id` int NOT NULL,
  `serving_units` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `preset_details`
--

LOCK TABLES `preset_details` WRITE;
/*!40000 ALTER TABLE `preset_details` DISABLE KEYS */;
INSERT INTO `preset_details` VALUES (1,10,1,3),(2,10,2,6),(3,10,3,2),(4,10,4,3),(5,10,5,0),(6,10,6,0),(7,10,7,0),(8,10,8,0),(9,10,9,1),(10,10,10,0),(11,10,11,2),(12,10,12,0),(13,10,13,0),(14,10,14,0),(15,11,1,4),(16,11,2,4),(17,11,3,2),(18,11,4,2),(19,11,5,2),(20,11,6,0),(21,11,7,0),(22,11,8,0),(23,11,9,2),(24,11,10,0),(25,11,11,1),(26,11,12,1),(27,11,13,3),(28,11,14,0),(29,13,1,4),(30,13,2,2),(31,13,3,1),(32,13,4,0),(33,13,5,2),(34,13,6,0),(35,13,7,0),(36,13,8,0),(37,13,9,0),(38,13,10,1),(39,13,11,3),(40,13,12,2),(41,13,13,0),(42,13,14,0);
/*!40000 ALTER TABLE `preset_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `races`
--

DROP TABLE IF EXISTS `races`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `races` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `races`
--

LOCK TABLES `races` WRITE;
/*!40000 ALTER TABLE `races` DISABLE KEYS */;
INSERT INTO `races` VALUES (1,'White / Caucasian - أبيض / قوقازي'),(2,'Black / African descent - أسود / من أصل إفريقي'),(3,'Asian - آسيوي'),(4,'Hispanic / Latino - لاتيني / من أصل إسباني'),(5,'Middle Eastern - شرق أوسطي'),(6,'Native American / Indigenous - أمريكي أصلي / من السكان الأصليين'),(7,'Pacific Islander - من جزر المحيط الهادئ'),(8,'Mixed Race / Multiracial - متعدد الأعراق'),(9,'Other - أخرى');
/*!40000 ALTER TABLE `races` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `serving_presets`
--

DROP TABLE IF EXISTS `serving_presets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `serving_presets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `total_cal` int NOT NULL,
  `theraputic_diet_id` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_cal_per_diet` (`theraputic_diet_id`,`total_cal`),
  CONSTRAINT `serving_presets_therap_diet_id_foreign` FOREIGN KEY (`theraputic_diet_id`) REFERENCES `theraputic_diets` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `serving_presets`
--

LOCK TABLES `serving_presets` WRITE;
/*!40000 ALTER TABLE `serving_presets` DISABLE KEYS */;
INSERT INTO `serving_presets` VALUES (10,1000,1),(11,1400,1),(13,1000,2);
/*!40000 ALTER TABLE `serving_presets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb3_unicode_ci,
  `payload` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('yqUA7hBno4lmj2pWZFNM80LwahRV0F8xooFRM2OU',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','eyJfdG9rZW4iOiJ2cDVwV2NjblhqSnlVNEVWY0pFbXp3aFdUQktubFNCOEVXZFdiZGllIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kaWV0UGxhbnNcLzE5OFwvc3RlcDIiLCJyb3V0ZSI6ImRpZXRQbGFucy5zdGVwMiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjozLCJzZXJ2aW5nX2NvdW50cyI6eyIxIjoiNCIsIjIiOiI1IiwiMyI6IjIiLCI0IjoiMiIsIjUiOiIyIiwiNiI6IjAiLCI3IjoiMCIsIjgiOiIwIiwiOSI6IjIiLCIxMCI6IjAiLCIxMSI6IjEiLCIxMiI6IjEiLCIxMyI6IjMifX0=',1784818881);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscription_packages`
--

DROP TABLE IF EXISTS `subscription_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscription_packages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `subscription_type_id` int NOT NULL,
  `period_months` int NOT NULL,
  `price` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscription_packages`
--

LOCK TABLES `subscription_packages` WRITE;
/*!40000 ALTER TABLE `subscription_packages` DISABLE KEYS */;
INSERT INTO `subscription_packages` VALUES (1,1,1,202,'2026-04-02 13:01:48','2026-04-01 20:36:43'),(2,1,3,521,'2026-04-02 13:01:56','2026-04-02 12:42:45'),(3,1,6,700,'2026-04-02 13:02:15','2026-04-02 12:43:26'),(4,2,1,400,'2026-04-02 13:03:21','2026-04-02 13:03:21'),(5,2,3,800,'2026-04-02 13:03:36','2026-04-02 13:03:36'),(6,3,1,800,'2026-04-03 13:09:10','2026-04-03 13:09:10');
/*!40000 ALTER TABLE `subscription_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscription_types`
--

DROP TABLE IF EXISTS `subscription_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscription_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subscription_types_type_foreign` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscription_types`
--

LOCK TABLES `subscription_types` WRITE;
/*!40000 ALTER TABLE `subscription_types` DISABLE KEYS */;
INSERT INTO `subscription_types` VALUES (1,'Basic','حساب يفتح لك ادخال بيانات المرضى وتحديد اجمالي السعرات اليومية فقط',NULL,NULL),(2,'Premium','حساب يفتح لك ادخال بيانات المرضى وتحديد اجمالي السعرات اليومية وعمل خطة غذائية',NULL,NULL),(3,'Enterprise','حساب يفتح لك ادخال بيانات المرضى وتحديد اجمالي السعرات اليومية وعمل خطط غذائية وداش بورد كامل',NULL,NULL);
/*!40000 ALTER TABLE `subscription_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `subscription_package_id` int unsigned NOT NULL,
  `duration_months` int NOT NULL,
  `start` date DEFAULT NULL,
  `end` date DEFAULT NULL,
  `price` bigint NOT NULL,
  `payment_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `paied` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `users_id_foreign` (`user_id`),
  KEY `subscription_package_foreign_idx` (`subscription_package_id`),
  CONSTRAINT `subscription_package_foreign` FOREIGN KEY (`subscription_package_id`) REFERENCES `subscription_packages` (`id`),
  CONSTRAINT `users_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions`
--

LOCK TABLES `subscriptions` WRITE;
/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
INSERT INTO `subscriptions` VALUES (3,3,1,1,'2026-03-03','2026-04-02',202,'gbfgnfffff  9999',0,1,'2026-03-03 10:40:27','2026-04-03 15:24:40'),(7,3,4,1,'2026-04-03','2026-05-03',400,'grthr',0,1,'2026-04-03 13:01:59','2026-05-08 15:14:53'),(8,3,6,1,'2026-05-08','2026-06-08',800,'ehety',0,1,'2026-04-03 13:09:54','2026-06-17 16:16:55'),(9,3,3,6,'2026-06-17','2026-12-17',700,'v',1,1,'2026-06-17 20:16:23','2026-06-17 20:19:11');
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theraputic_diets`
--

DROP TABLE IF EXISTS `theraputic_diets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `theraputic_diets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `carb_percentage` decimal(8,2) NOT NULL,
  `fat_percentage` decimal(8,2) NOT NULL,
  `protein_percentage` decimal(8,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theraputic_diets`
--

LOCK TABLES `theraputic_diets` WRITE;
/*!40000 ALTER TABLE `theraputic_diets` DISABLE KEYS */;
INSERT INTO `theraputic_diets` VALUES (1,'BALANCED DIET',50.00,30.00,20.00),(2,'DASH DIET',50.00,32.00,18.00),(3,'HIGH CARB VEGAN DIET',60.00,20.00,20.00),(4,'HIGH PROTEIN DIET',40.00,35.00,25.00),(5,'INTERMEDIATE CARB DIET',40.00,40.00,20.00),(6,'LOW CARB DIET',25.00,55.00,20.00),(7,'MEDITERRANEAN DIET',45.00,35.00,20.00),(8,'ZONE DIET',40.00,30.00,30.00);
/*!40000 ALTER TABLE `theraputic_diets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `prof_tittle` varchar(255) DEFAULT NULL,
  `clinic_name` varchar(255) DEFAULT NULL,
  `clinic_address` varchar(255) DEFAULT NULL,
  `clinic_contact` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `clinic_slogan` varchar(255) DEFAULT NULL,
  `clinic_logo_path` varchar(255) DEFAULT NULL,
  `page_bkg_clr` varchar(255) DEFAULT NULL,
  `text_clr` varchar(255) DEFAULT NULL,
  `card_bkg_clr` varchar(255) DEFAULT NULL,
  `hdr_bkg_clr` varchar(255) DEFAULT NULL,
  `hdr_text_clr` varchar(255) DEFAULT NULL,
  `footer_bkg_clr` varchar(255) DEFAULT NULL,
  `footer_text_clr` varchar(255) DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `remember_token` text,
  `role` varchar(45) DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'admin','01223266458','phahmed2004@yahoo.com','$2y$12$gWTTjqWAuV7DaQMxOxFp9.Gl9740SqjqEzIZ8cNOsI3JZwyK.5ZES','01254555555','dr ahmed','a-m-z','21 sfsdfsdf alex','0122222222','0122222222','لالت خثثقلثع ثق',NULL,'#be9393','#b53636','#ade6d5','#d1f2f5','#8d289a','#5570dd','#d1b31f','2026-03-25 21:26:27','2026-04-02 14:38:18','2026-03-25 19:57:48','k4Bd7hwCySGU7fpQEzWKh6cfFMKkWM0O35Gkdc5XiX1ygCYQlHpVFgcdsRq5','admin'),(3,'Ahmed Zakaria','01223266458','phahmed2004@gmail.com','$2y$12$PKWdhWYSrArpBKjkGO7FRuTwMTVgPNa7Fp1Vk4sbZfuHuAd7MqWxC','01282992014','dr ahmed','a-m-z','21 sfsdfsdf alex','0122222222','0122222222','لالت خثثقلثع ثقخثقفتخ',NULL,'#f0dbdb','#0f0f0f','#1cf2c7','#f282dd','#ff0505','#b4b8ee','#0a041a','2026-03-26 21:16:52','2026-04-04 15:57:29','2026-03-26 21:14:55','Bz395r2AVrnMOuNeZ60jFpwzYzf5ENskYNQp808IDtp6GzNON7uPRW5pd17J','user');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visits`
--

DROP TABLE IF EXISTS `visits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `patient_id` bigint unsigned NOT NULL,
  `height_cm` int NOT NULL,
  `weight_kg` decimal(5,2) NOT NULL,
  `waist_circum` int DEFAULT NULL,
  `hip_circum` int DEFAULT NULL,
  `mid_upper_circm` int DEFAULT NULL,
  `pregnant_period_id` int unsigned NOT NULL,
  `activity_level_id` int unsigned NOT NULL,
  `lactating_period_id` int unsigned NOT NULL,
  `ascitis_level_id` int unsigned NOT NULL,
  `edema_level_id` int unsigned NOT NULL,
  `attachment_id` bigint unsigned DEFAULT NULL,
  `skinfold_thick` int DEFAULT NULL,
  `fat_mass` int DEFAULT NULL,
  `muscle_mass` int DEFAULT NULL,
  `notes` text,
  `creatinine` decimal(4,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `bmi` decimal(4,2) DEFAULT NULL,
  `dry_weight` decimal(5,2) DEFAULT NULL,
  `ckd_level_id` int DEFAULT NULL,
  `infection` tinyint DEFAULT '0',
  `drain_wound` tinyint DEFAULT '0',
  `dialysis_patient` tinyint DEFAULT '0',
  `fluid_needs` int DEFAULT '0',
  `eGFR` decimal(5,2) DEFAULT NULL,
  `usual_weight` decimal(5,2) DEFAULT NULL,
  `adjusted_weight` decimal(5,2) DEFAULT NULL,
  `ideal_weight` decimal(5,2) DEFAULT NULL,
  `target_calories` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `v_attach_idx` (`attachment_id`),
  KEY `visits_pregnancy_id_foreign` (`pregnant_period_id`),
  KEY `activity_levels_id_foreign` (`activity_level_id`),
  KEY `ascitis_levels_id_foreign` (`ascitis_level_id`),
  KEY `edema_levels_id_foreign` (`edema_level_id`),
  KEY `patients_id_foreign` (`patient_id`),
  KEY `lactating_period_id_foreign` (`lactating_period_id`),
  CONSTRAINT `activity_levels_id_foreign` FOREIGN KEY (`activity_level_id`) REFERENCES `activity_levels` (`id`),
  CONSTRAINT `ascitis_levels_id_foreign` FOREIGN KEY (`ascitis_level_id`) REFERENCES `ascitis_levels` (`id`),
  CONSTRAINT `attachment_foreign` FOREIGN KEY (`attachment_id`) REFERENCES `attachments` (`id`),
  CONSTRAINT `edema_levels_id_foreign` FOREIGN KEY (`edema_level_id`) REFERENCES `edema_levels` (`id`),
  CONSTRAINT `lactating_period_id_foreign` FOREIGN KEY (`lactating_period_id`) REFERENCES `lactating_periods` (`id`),
  CONSTRAINT `patients_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visits`
--

LOCK TABLES `visits` WRITE;
/*!40000 ALTER TABLE `visits` DISABLE KEYS */;
INSERT INTO `visits` VALUES (1,1,170,120.00,44,44,44,1,1,1,4,4,2,44,44,44,'44234234',2.20,'2026-04-04 17:31:50','2026-06-26 12:16:28',NULL,41.52,96.00,3,0,0,0,3600,32.81,65.00,84.86,61.44,1444),(3,1,333,67.40,43,23,43,1,2,1,2,2,NULL,4,43,34,NULL,1.20,'2026-04-06 15:04:56','2026-05-01 18:59:40',NULL,6.08,64.20,1,0,0,0,0,NULL,NULL,NULL,NULL,1304),(4,2,112,78.50,34,56,67,2,1,1,1,1,NULL,4,44,55,NULL,1.20,'2026-04-06 15:22:01','2026-07-03 12:41:54',NULL,62.58,78.50,1,0,0,0,2355,85.92,NULL,39.45,13.42,1463),(6,2,112,78.20,34,56,67,2,1,1,1,2,NULL,4,44,55,NULL,1.20,'2026-04-06 15:36:48','2026-04-14 19:55:52',NULL,62.34,77.20,1,0,0,0,1500,86.00,NULL,NULL,NULL,NULL),(7,1,114,67.90,44,33,55,4,2,1,2,3,NULL,5,44,33,NULL,1.40,'2026-04-06 15:39:08','2026-04-06 15:39:08',NULL,52.25,60.70,2,0,0,0,0,NULL,NULL,NULL,NULL,NULL),(8,1,170,80.00,55,45,55,1,1,1,1,1,NULL,5,46,65,NULL,4.00,'2026-04-06 15:42:10','2026-04-06 18:27:14',NULL,27.68,80.00,1,0,0,1,0,NULL,NULL,NULL,NULL,NULL),(9,2,170,84.60,44,34,43,1,1,1,1,1,NULL,3,56,55,NULL,NULL,'2026-04-07 20:19:12','2026-04-07 20:41:52',NULL,29.27,84.60,1,0,1,1,2961,NULL,NULL,NULL,NULL,NULL),(10,3,164,80.00,110,50,50,1,1,1,1,1,NULL,3,33,45,NULL,1.20,'2026-04-08 17:46:11','2026-07-03 13:12:15',NULL,29.74,80.00,1,0,0,0,2400,56.48,NULL,65.60,56.00,1640),(11,2,170,88.00,NULL,NULL,NULL,1,1,1,1,1,NULL,NULL,NULL,NULL,NULL,1.20,'2026-04-08 19:09:16','2026-04-19 14:55:06',NULL,30.45,88.00,1,0,0,0,2500,86.00,NULL,NULL,NULL,2012),(12,1,170,87.00,59,50,40,1,2,1,2,2,NULL,3,30,40,NULL,52.00,'2026-04-13 13:33:17','2026-04-13 13:33:17',NULL,30.10,83.80,NULL,0,0,0,1500,1.00,NULL,NULL,NULL,NULL),(13,1,155,80.00,95,114,40,1,1,1,1,1,NULL,3,30,40,NULL,NULL,'2026-04-15 18:37:04','2026-04-15 18:37:55',NULL,33.30,80.00,1,0,0,0,2400,NULL,75.00,63.41,52.35,NULL),(14,1,155,80.00,95,114,NULL,1,1,1,1,1,NULL,NULL,NULL,NULL,NULL,NULL,'2026-04-15 18:40:03','2026-06-24 21:37:31',NULL,33.30,80.00,NULL,0,0,0,2400,NULL,75.00,60.71,47.85,2000),(15,3,164,83.00,110,100,NULL,1,2,1,1,1,NULL,NULL,NULL,NULL,NULL,NULL,'2026-04-15 20:47:10','2026-04-15 22:22:41',NULL,30.86,83.00,NULL,0,0,0,2490,NULL,80.00,66.80,56.00,2324);
/*!40000 ALTER TABLE `visits` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-29 21:06:31
