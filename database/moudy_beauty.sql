-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: moudy_beauty
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Current Database: `moudy_beauty`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `moudy_beauty` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `moudy_beauty`;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `actor_name` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `target` varchar(255) NOT NULL,
  `summary` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,'Ayunda Putri','Verifikasi DP','Booking #MB-2601','Bukti transfer BCA Rp 50.000 diverifikasi, slot 11:00 WIB terkunci.','2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'Ayunda Putri','Pemblokiran Slot','2026-12-05 · 19:00 WIB','Slot ditutup untuk jadwal sterilisasi autoclave & restock harian.','2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'Ayunda Putri','Update Pengaturan','Auto-Reminder','Pengingat otomatis WhatsApp aktif H-24 jam sebelum sesi treatment.','2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking_details`
--

DROP TABLE IF EXISTS `booking_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `treatment_id` bigint(20) unsigned DEFAULT NULL,
  `treatment_name` varchar(255) NOT NULL,
  `unit_price` int(10) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `subtotal` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_details_booking_id_foreign` (`booking_id`),
  KEY `booking_details_treatment_id_foreign` (`treatment_id`),
  CONSTRAINT `booking_details_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_details_treatment_id_foreign` FOREIGN KEY (`treatment_id`) REFERENCES `treatments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_details`
--

LOCK TABLES `booking_details` WRITE;
/*!40000 ALTER TABLE `booking_details` DISABLE KEYS */;
INSERT INTO `booking_details` VALUES (1,1,2,'Couture Custom Nail Art (10 Jari)',245000,1,245000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,1,9,'Gentle Removal (Gel Nails / Eyelash)',65000,1,65000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,2,5,'Wispy Natural Eyelash Extension',235000,1,235000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,3,11,'Home Treatment Wedding (CPW & Bridesmaids)',580000,3,1740000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,4,1,'Signature Russian Manicure & Gel Polish',165000,1,165000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,5,12,'Program Nail Tour — Pop-Up Event Edition',175000,2,350000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(7,6,1,'Signature Russian Manicure & Gel Polish',165000,1,165000,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(8,6,7,'Keratin Lash Lift & Tint',185000,1,185000,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `booking_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `service_type` varchar(255) NOT NULL DEFAULT 'studio',
  `booking_date` date NOT NULL,
  `slot_time` varchar(10) NOT NULL,
  `guest_count` int(10) unsigned NOT NULL DEFAULT 1,
  `design_reference_id` bigint(20) unsigned DEFAULT NULL,
  `custom_design_preview` longtext DEFAULT NULL,
  `event_location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total_price` int(10) unsigned NOT NULL,
  `dp_amount` int(10) unsigned NOT NULL DEFAULT 50000,
  `status` varchar(255) NOT NULL DEFAULT 'menunggu_dp',
  `reschedule_requested_date` date DEFAULT NULL,
  `reschedule_requested_slot` varchar(10) DEFAULT NULL,
  `reschedule_reason` text DEFAULT NULL,
  `reschedule_status` varchar(255) NOT NULL DEFAULT 'none',
  `reminder_channel` varchar(255) NOT NULL DEFAULT 'whatsapp',
  `reminder_sent_at` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_design_reference_id_foreign` (`design_reference_id`),
  CONSTRAINT `bookings_design_reference_id_foreign` FOREIGN KEY (`design_reference_id`) REFERENCES `design_references` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,'MB-2601',2,'Nadia Larasati','0813-8421-9034','studio','2026-12-05','11:00',1,1,NULL,NULL,'Minta bentuk almond medium, tidak terlalu panjang.',310000,50000,'dikonfirmasi',NULL,NULL,NULL,'none','whatsapp','2026-12-04 11:00 WIB','2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'MB-2602',3,'Rania Dewi','0857-1190-4421','studio','2026-12-05','13:00',1,7,NULL,NULL,'Curl C ukuran 9-11-12 natural wispy.',235000,50000,'verifikasi_admin',NULL,NULL,NULL,'none','whatsapp',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'MB-2603',4,'Salsabila Putri','0821-9088-3312','wedding','2026-12-06','15:00',3,3,NULL,'Hotel Gran Mahakam Kamar 812, Jakarta Selatan','1 CPW + 2 Bridesmaids, tema kebaya ivory champagne.',1740000,50000,'dikonfirmasi','2026-12-07','13:00','Jadwal gladi resik akad mundur 1 hari oleh WO.','pending','whatsapp',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,'MB-2604',5,'Clara Wijaya','0812-7761-0029','studio','2026-12-06','11:00',1,2,NULL,NULL,'Mohon pakai lem sensitive jika tambah eyelash.',165000,50000,'menunggu_dp',NULL,NULL,NULL,'none','email',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,'MB-2605',6,'Dinda Pratiwi','0878-5512-6740','nail_tour','2026-12-09','13:00',2,6,NULL,'Atrium GF Kota Kasablanka, Jakarta','Datang berdua bersama adik.',350000,50000,'verifikasi_admin',NULL,NULL,NULL,'none','whatsapp',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,'MB-2598',2,'Nadia Larasati','0813-8421-9034','studio','2026-11-23','15:00',1,2,NULL,NULL,'Pelanggan sangat puas dengan hasil blush sheer.',350000,50000,'selesai',NULL,NULL,NULL,'none','whatsapp',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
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
  `expiration` int(11) NOT NULL,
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
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `design_references`
--

DROP TABLE IF EXISTS `design_references`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `design_references` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `style` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `uploaded_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `design_references`
--

LOCK TABLES `design_references` WRITE;
/*!40000 ALTER TABLE `design_references` DISABLE KEYS */;
INSERT INTO `design_references` VALUES (1,'Berry Velvet Chrome Glaze','nails','glitter','/images/gallery-berry.jpg','Perpaduan warna berry rose lembut dengan kilau chrome mutiara yang mewah untuk acara malam maupun harian.',418,1,'2026-11-23','2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'Blush Rose Minimalist Line','nails','minimalist','/images/treatment-nail-art.jpg','Base sheer blush pink yang bersih dihiasi garis tipis keemasan — favorit wanita karier modern.',382,1,'2026-11-26','2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'Bridal Pearl French Tip','wedding','french','/images/treatment-wedding.jpg','Classic milky white French tip berpadu aksen mutiara mikro untuk momen akad dan resepsi pengantin.',529,1,'2026-11-26','2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,'Rose Quartz Marble Aura','nails','marble','/images/treatment-nail-art.jpg','Efek batu kuarsa merah muda dengan serat marmer putih halus dan kilap kaca.',294,1,'2026-11-29','2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,'Botanical Sakura Petal 3D','nails','flower','/images/gallery-berry.jpg','Lukisan kelopak bunga sakura lembut di atas sheer ivory dengan sentuhan serbuk emas mikro.',341,1,'2026-12-01','2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,'Burgundy Cat-Eye Couture','nail_tour','custom','/images/gallery-berry.jpg','Efek magnetik cat-eye maroon velvet khas Moudi Beauty yang memantulkan cahaya dari setiap sudut.',465,1,'2026-12-03','2026-12-05 06:23:19','2026-12-05 06:23:19'),(7,'Wispy Doll-Eye Silk Lashes','lashes','minimalist','/images/treatment-eyelash.jpg','Desain spike lembut bergaya Korean wispy yang membingkai mata tampak lebih besar dan manis.',390,1,'2026-12-01','2026-12-05 06:23:19','2026-12-05 06:23:19'),(8,'Champagne Shimmer Bridal','wedding','glitter','/images/treatment-wedding.jpg','Gradasi glitter champagne halus di ujung kuku yang memukau saat foto close-up cincin nikah.',312,1,'2026-12-04','2026-12-05 06:23:19','2026-12-05 06:23:19'),(9,'Ivory Micro-French Pedicure','nails','french','/images/treatment-spa.jpg','Tampilan kuku kaki ekstra bersih dengan micro-French tip putih susu di atas warna sheer nude.',228,1,'2026-12-04','2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `design_references` ENABLE KEYS */;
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
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
  `attempts` tinyint(3) unsigned NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_01_000001_create_moudi_beauty_tables',1);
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `payment_type` varchar(255) NOT NULL DEFAULT 'dp',
  `amount` int(10) unsigned NOT NULL,
  `method` varchar(255) NOT NULL DEFAULT 'transfer_bank',
  `proof_url` longtext DEFAULT NULL,
  `proof_file_name` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `verified_by` varchar(255) DEFAULT NULL,
  `verified_at` varchar(255) DEFAULT NULL,
  `rejection_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_booking_id_foreign` (`booking_id`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'dp',50000,'transfer_bank','/images/gallery-berry.jpg','transfer-dp-nadia-mb2601.jpg','verified','Ayunda Putri','2026-12-01 13:10 WIB',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,2,'dp',50000,'qris','/images/treatment-eyelash.jpg','struk-qris-rania-mb2602.jpg','pending',NULL,NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,3,'dp',50000,'transfer_bank','/images/treatment-wedding.jpg','transfer-dp-wedding-salsabila.jpg','verified','Ayunda Putri','2026-11-29 14:20 WIB',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,5,'dp',50000,'qris','/images/gallery-berry.jpg','qris-nailtour-dinda.jpg','pending',NULL,NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,6,'dp',50000,'transfer_bank',NULL,NULL,'verified','Ayunda Putri',NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,6,'pelunasan',300000,'qris',NULL,NULL,'verified','Ayunda Putri',NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salon_settings`
--

DROP TABLE IF EXISTS `salon_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `salon_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `salon_name` varchar(255) NOT NULL,
  `slogan` varchar(255) NOT NULL,
  `sub_slogan` varchar(255) NOT NULL,
  `about_story` text NOT NULL,
  `vision` text NOT NULL,
  `missions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`missions`)),
  `address` varchar(255) NOT NULL,
  `maps_url` varchar(255) NOT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `weekday_hours` varchar(255) NOT NULL,
  `sunday_hours` varchar(255) NOT NULL,
  `instagram_handle` varchar(255) NOT NULL,
  `tiktok_handle` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `bank_account` varchar(255) NOT NULL,
  `bank_holder` varchar(255) NOT NULL,
  `default_dp_amount` int(10) unsigned NOT NULL DEFAULT 50000,
  `late_tolerance_minutes` int(10) unsigned NOT NULL DEFAULT 15,
  `auto_reminder_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `reminder_hours_before` int(10) unsigned NOT NULL DEFAULT 24,
  `reminder_template` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salon_settings`
--

LOCK TABLES `salon_settings` WRITE;
/*!40000 ALTER TABLE `salon_settings` DISABLE KEYS */;
INSERT INTO `salon_settings` VALUES (1,'Moudi Beauty','Nail It, Lash It, Love It!','Tampil Percaya Diri, Mata Memikat, Jari Terpikat','Berdiri sejak tahun 2022 di Ciracas, Jakarta Timur, Moudi Beauty lahir dari kecintaan kami terhadap seni kecantikan detail yang higienis, menenangkan, dan ramah bagi setiap wanita. Berawal dari ruang studio intim dengan satu meja manicure, kini Moudi Beauty melayani perawatan studio harian, Home Treatment Wedding bagi calon pengantin & bridesmaids di seluruh Jabodetabek, hingga rangkaian Program Nail Tour di berbagai pusat gaya hidup.','Menjadi butik kecantikan kuku dan bulu mata terpercaya di Jakarta Timur yang menghadirkan standar sterilitas tinggi, desain estetis modern, dan pengalaman reservasi digital yang praktis.','[\"Menjaga sterilitas alat berstandar autoclave dan menggunakan produk gel serta lem hypoallergenic berkualitas premium.\",\"Menyediakan sistem reservasi slot real-time yang transparan, bebas bentrok jadwal, dengan pengingat otomatis yang ramah.\",\"Menghadirkan karya nail art & eyelash personal yang meningkatkan rasa percaya diri pelanggan di momen harian maupun hari pernikahan.\"]','Jl. Raya Ciracas No. 48, Kel. Ciracas, Kec. Ciracas, Jakarta Timur 13740','https://www.google.com/maps?q=Ciracas,+Jakarta+Timur&output=embed','0812-8890-2410','halo@moudibeauty.id','Senin – Sabtu · 09:00 – 20:00 WIB','Minggu · 10:00 – 18:00 WIB','@moudibeauty.id','@moudibeauty.studio','Bank BCA','5475-8821-90','Ayunda Putri (Moudi Beauty)',50000,15,1,24,'Halo Kak {nama}, ini pengingat ramah dari Moudi Beauty untuk jadwal {layanan} pada {tanggal} pukul {jam} WIB. Mohon hadir maksimal 15 menit sebelum toleransi keterlambatan ya Kak!','2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `salon_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedule_slots`
--

DROP TABLE IF EXISTS `schedule_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `schedule_slots` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `slot_time` varchar(10) NOT NULL,
  `service_type` varchar(255) NOT NULL DEFAULT 'studio',
  `status` varchar(255) NOT NULL DEFAULT 'available',
  `event_title` varchar(255) DEFAULT NULL,
  `event_location` varchar(255) DEFAULT NULL,
  `block_reason` varchar(255) DEFAULT NULL,
  `booking_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `schedule_slots_date_slot_time_unique` (`date`,`slot_time`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedule_slots`
--

LOCK TABLES `schedule_slots` WRITE;
/*!40000 ALTER TABLE `schedule_slots` DISABLE KEYS */;
INSERT INTO `schedule_slots` VALUES (1,'2026-12-05','19:00','studio','blocked',NULL,NULL,'Sterilisasi alat autoclave & restock bahan harian',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'2026-12-07','11:00','wedding','available','Slot Prioritas Home Treatment Wedding','Area Jakarta Timur & Selatan',NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'2026-12-09','13:00','nail_tour','available','Moudi Nail Tour — Pop-Up Kota Kasablanka','Atrium GF Kota Kasablanka, Jakarta',NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,'2026-12-09','15:00','nail_tour','available','Moudi Nail Tour — Pop-Up Kota Kasablanka','Atrium GF Kota Kasablanka, Jakarta',NULL,NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `schedule_slots` ENABLE KEYS */;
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
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `treatment_label` varchar(255) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `content` text NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Nadia Larasati','Couture Custom Nail Art',5,'Russian manicure-nya rapi banget sampai kutikula bersih sempurna! Sudah 3 minggu lebih gel polish berry chrome-nya masih mengilap dan tidak ada yang terkelupas sedikit pun.','/images/gallery-berry.jpg',1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'Salsabila Putri','Home Treatment Wedding',5,'Terima kasih tim Moudi Beauty sudah datang tepat waktu ke hotel untuk persiapan akad! Kuku bridal pearl aku dan 2 bridesmaids cantik banget pas difoto close-up cincin.','/images/treatment-wedding.jpg',1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'Rania Dewi','Wispy Natural Eyelash Extension',5,'Mata aku sensitif tapi di sini sama sekali tidak perih. Hasil wispy-nya super ringan kayak bulu mata asli dan studio di Ciracas wangi, bersih, nyaman banget.','/images/treatment-eyelash.jpg',1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,'Dinda Pratiwi','Royal Botanical Pedicure Spa',5,'Rendaman kaki mawar dan pijatannya bikin rileks banget sepulang kerja. Booking slot online juga praktis karena langsung kelihatan jam yang kosong.','/images/treatment-spa.jpg',1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,'Clara Wijaya','Soft Gel Nail Extension',5,'Baru pertama kali coba extension kuku dan ternyata ringan banget dipakai ngetik seharian! Kak Ayunda sabar banget bantuin pilih warna yang cocok di kulit.','/images/treatment-nail-art.jpg',1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,'Karina Melati','Keratin Lash Lift & Tint',5,'Sudah hampir 6 minggu bulu mata asli masih lentik naik cantik. Sangat direkomendasikan buat yang mau tampil rapi tanpa maskara tiap pagi.','/images/treatment-eyelash.jpg',1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(7,'Aulia Ramadhani','Program Nail Tour Pop-Up',5,'Ketemu booth Moudi Beauty saat Nail Tour, antreannya tertib karena pakai sistem slot. Langsung ketagihan mau booking lagi ke studio Ciracas!',NULL,0,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `treatments`
--

DROP TABLE IF EXISTS `treatments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `treatments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `badge_label` varchar(255) NOT NULL DEFAULT 'Treatment',
  `price` int(10) unsigned NOT NULL,
  `duration_minutes` int(10) unsigned NOT NULL DEFAULT 60,
  `short_description` text NOT NULL,
  `description` text NOT NULL,
  `ritual_steps` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ritual_steps`)),
  `inclusions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`inclusions`)),
  `image_url` varchar(255) NOT NULL DEFAULT '/images/treatment-nail-art.jpg',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `treatments_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `treatments`
--

LOCK TABLES `treatments` WRITE;
/*!40000 ALTER TABLE `treatments` DISABLE KEYS */;
INSERT INTO `treatments` VALUES (1,'signature-russian-manicure-gel','Signature Russian Manicure & Gel Polish','nails','Terlaris',165000,75,'Pembersihan kutikula presisi tinggi dengan gel polish Jepang premium berkilau tahan hingga 4 minggu.','Perawatan kuku khas Moudi Beauty menggunakan teknik dry Russian manicure agar area kutikula tampak sangat rapi dan bersih. Dilanjutkan dengan base penguat kuku serta pilihan lebih dari 180 warna gel polish bebas toksin.','[{\"step\":\"01 \\u00b7 Konsultasi & Sanitasi\",\"detail\":\"Analisis kondisi lempeng kuku serta sterilisasi tangan menggunakan mist antiseptik botanical.\"},{\"step\":\"02 \\u00b7 Presisi Russian Cuticle Care\",\"detail\":\"Pembentukan ujung kuku dan pembersihan kutikula kering secara lembut dengan alat autoclave steril.\"},{\"step\":\"03 \\u00b7 Base Strengthening & Gel Polish\",\"detail\":\"Aplikasi builder base tipis agar kuku tidak mudah patah, diikuti 2 lapis warna pilihan dan curing LED.\"},{\"step\":\"04 \\u00b7 Cuticle Oil & Hand Massage\",\"detail\":\"Finishing top coat kaca mengilap, serum kutikula almond-rose, dan pijat relaksasi tangan.\"}]','[\"Garansi perbaikan 5 hari\",\"Pilihan 180+ warna gel Jepang & Korea\",\"Alat steril autoclave individu\",\"Complimentary rose tea hangat\"]','/images/treatment-nail-art.jpg',1,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'couture-custom-nail-art','Couture Custom Nail Art (10 Jari)','nails','Signature Art',245000,90,'Desain nail art eksklusif mulai dari Minimalist, French, Chrome, Cat-Eye, Marble hingga 3D Flower.','Ekspresikan gaya personal Anda dengan layanan nail art penuh pada 10 jari. Anda dapat memilih referensi dari Katalog Moudi Beauty atau membawa foto inspirasi sendiri untuk disesuaikan dengan bentuk jari Anda.','[{\"step\":\"01 \\u00b7 Kurasi Referensi & Warna\",\"detail\":\"Pemilihan palet warna, aksen chrome\\/glitter, dan penyesuaian desain pada bentuk kuku.\"},{\"step\":\"02 \\u00b7 Prep & Russian Manicure\",\"detail\":\"Pembersihan kutikula menyeluruh dan pembentukan kuku almond, coffin, square, atau oval.\"},{\"step\":\"03 \\u00b7 Hand-Painted Art & Layering\",\"detail\":\"Pengerjaan detail lukis tangan, gradasi ombre, marble, atau ornamen mutiara mikro.\"},{\"step\":\"04 \\u00b7 Gloss Sealing & Nutrisi\",\"detail\":\"Penguncian desain dengan ultra-shine top coat anti gores dan minyak kutikula.\"}]','[\"Termasuk Manicure & Gel Base\",\"Bebas pilih motif dari katalog atau custom\",\"Aksen mutiara \\/ foil \\/ cat-eye pilihan\",\"Garansi perbaikan 7 hari\"]','/images/gallery-berry.jpg',1,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'soft-gel-nail-extension','Soft Gel Nail Extension + Color','nails','Natural Length',295000,105,'Sambung kuku soft gel ultra-ringan yang lentur, tampak natural, dan nyaman untuk aktivitas harian.','Menggunakan tip soft gel premium yang tidak membuat kuku terasa tebal atau berat. Ideal untuk memperindah kuku pendek sebelum acara spesial, wisuda, atau liburan.','[{\"step\":\"01 \\u00b7 Fitting Ukuran Tip\",\"detail\":\"Pengukuran presisi pada tiap jari dan penentuan panjang serta bentuk kuku ideal.\"},{\"step\":\"02 \\u00b7 Nail Prep & Cuticle Care\",\"detail\":\"Pembersihan kutikula lembut dan aplikasi primer non-acid agar kuku asli tetap sehat.\"},{\"step\":\"03 \\u00b7 Pemasangan Soft Gel Extension\",\"detail\":\"Rekat penuh menggunakan gel khusus tanpa celah udara sehingga tahan lama dan anti jamur.\"},{\"step\":\"04 \\u00b7 Color Coating & Finishing\",\"detail\":\"Poles warna gel pilihan dengan top coat gloss atau velvety matte.\"}]','[\"Soft gel tip ringan & bebas bau tajam\",\"Termasuk 1 warna gel polish solid\",\"Bisa ditambah upgrade nail art\",\"Steril & aman untuk kuku sensitif\"]','/images/treatment-nail-art.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,'royal-botanical-pedicure-spa','Royal Botanical Pedicure Spa & Gel','nails','Relaksasi',215000,85,'Rendam kaki kelopak mawar, eksfoliasi tumit lembut, pijat aromaterapi, dan gel polish berkilau.','Manjakan kaki lelah Anda dengan ritual pedicure spa lengkap. Menghilangkan kulit mati di area tumit, merapikan kuku kaki secara higienis, serta memberi warna gel yang awet berminggu-minggu.','[{\"step\":\"01 \\u00b7 Warm Rose Petal Foot Soak\",\"detail\":\"Perendaman kaki dengan garam mineral hangat dan minyak esensial mawar menenangkan.\"},{\"step\":\"02 \\u00b7 Callus Smoothing & Cuticle Care\",\"detail\":\"Eksfoliasi tumit dan scrub gula organik diikuti pembersihan kuku kaki.\"},{\"step\":\"03 \\u00b7 Gel Polish Application\",\"detail\":\"Aplikasi warna gel pilihan dengan lampu LED cepat kering tanpa takut tergores sandal.\"},{\"step\":\"04 \\u00b7 Masker Kaki & Pijat Refleksi\",\"detail\":\"Aplikasi krim pelembap hangat dan pijat ringan pada betis serta telapak kaki.\"}]','[\"Scrub & masker kaki botanical organik\",\"Termasuk gel polish warna solid\",\"Handuk hangat & sandal spa higienis\",\"Teh hangat \\/ infused water\"]','/images/treatment-spa.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,'wispy-natural-eyelash-extension','Wispy Natural Eyelash Extension','lashes','Best Seller',235000,90,'Bulu mata sambung serat sutra ultra-halus dengan efek wispy lentik natural tanpa rasa mengganjal.','Dirancang khusus mengikuti lengkung kelopak mata Asia agar tatapan mata terlihat lebih terbuka, manis, dan tetap natural untuk ke kantor maupun acara kasual.','[{\"step\":\"01 \\u00b7 Eye Mapping & Konsultasi\",\"detail\":\"Pemetaan bentuk mata untuk menentukan curl (J\\/C\\/CC\\/D), panjang, dan gaya wispy ideal.\"},{\"step\":\"02 \\u00b7 Lash Bath & Protein Removal\",\"detail\":\"Pembersihan bulu mata asli dengan foam lembut bebas minyak agar daya rekat maksimal.\"},{\"step\":\"03 \\u00b7 Isolasi & Pemasangan 1-on-1\",\"detail\":\"Setiap helai dipasang presisi dengan lem hypoallergenic rendah uap tanpa menyentuh kulit kelopak.\"},{\"step\":\"04 \\u00b7 Nano Mist & Lash Brushing\",\"detail\":\"Pengeringan lembut dengan nano mist agar tidak perih serta penyisiran akhir.\"}]','[\"Serat cashmere silk ultra-ringan\",\"Lem medical-grade ramah mata sensitif\",\"Gratis spoolie brush + panduan aftercare\",\"Garansi retouch ringan 3 hari\"]','/images/treatment-eyelash.jpg',1,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,'russian-volume-eyelash-extension','Russian Soft Volume Eyelash','lashes','Glam Look',315000,110,'Tampilan bulu mata penuh, lembut, dan dramatis dengan teknik handmade fan 3D–5D super ringan.','Pilihan sempurna untuk Anda yang menginginkan efek eyeliner alami dan volume penuh tanpa perlu maskara. Setiap fan dirangkai manual oleh lash artist bersertifikat.','[{\"step\":\"01 \\u00b7 Custom Volume Mapping\",\"detail\":\"Analisis kekuatan bulu mata asli untuk menentukan bobot fan yang aman dan tahan lama.\"},{\"step\":\"02 \\u00b7 Deep Lash Cleansing\",\"detail\":\"Pembersihan menyeluruh menggunakan sampo bulu mata pH seimbang dan primer.\"},{\"step\":\"03 \\u00b7 Handmade Fan Application\",\"detail\":\"Pemasangan fan 3D\\u20135D secara merata dengan jarak aman dari akar kelopak.\"},{\"step\":\"04 \\u00b7 Sealing & Styling Check\",\"detail\":\"Aplikasi bonder tahan lembap sehingga bulu mata awet 4\\u20135 minggu.\"}]','[\"Handmade cashmere fan 0.05 mm\",\"Super bonder anti-lembap\",\"Gratis spoolie & eye patch kolagen\",\"Nyaman dipakai tidur & berwudhu\"]','/images/treatment-eyelash.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(7,'keratin-lash-lift-tint','Keratin Lash Lift & Tint','lashes','No Extension',185000,60,'Melentikkan dan menghitamkan bulu mata asli Anda dengan serum keratin menutrisi, tahan 6–8 minggu.','Solusi praktis bagi Anda yang menyukai tampilan effortless tanpa ekstensi. Bulu mata asli diangkat dari akar, diwarnai hitam lembut, lalu diperkaya vitamin keratin.','[{\"step\":\"01 \\u00b7 Pembersihan & Pemilihan Shield\",\"detail\":\"Pemilihan silikon shield sesuai panjang bulu mata asli untuk lengkungan natural.\"},{\"step\":\"02 \\u00b7 Lifting & Setting Lotion\",\"detail\":\"Proses pelentikan lembut bebas amonia yang menjaga elastisitas helaian.\"},{\"step\":\"03 \\u00b7 Botanical Black Tint\",\"detail\":\"Pewarnaan hitam pekat aman untuk mata agar bulu mata tampak lebih tebal.\"},{\"step\":\"04 \\u00b7 Keratin Infusion\",\"detail\":\"Pelapisan serum keratin dan peptida untuk kilau sehat serta mencegah kerontokan.\"}]','[\"Serum keratin & peptida Eropa\",\"Bebas rasa berat, mudah dibersihkan\",\"Hasil tahan 6\\u20138 minggu\",\"Termasuk eye patch hidrasi\"]','/images/treatment-eyelash.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(8,'eyelash-retouch-2-3-minggu','Eyelash Extension Retouch (2–3 Minggu)','lashes','Maintenance',145000,60,'Isi ulang celah bulu mata sambung yang mulai tumbuh agar kembali rapi dan penuh seperti baru.','Khusus untuk sisa pemasangan minimal 50% dalam rentang 14–21 hari. Bulu mata yang sudah tumbuh terlalu jauh dilepas lembut dan diganti dengan helai baru.','[{\"step\":\"01 \\u00b7 Evaluasi & Lash Bath\",\"detail\":\"Pembersihan sisa minyak harian dan pengecekan bulu mata yang sudah tumbuh jauh.\"},{\"step\":\"02 \\u00b7 Outgrown Removal\",\"detail\":\"Pelepasan mekanis halus pada helai yang miring tanpa menarik bulu mata asli.\"},{\"step\":\"03 \\u00b7 Refill Presisi\",\"detail\":\"Pengisian kembali bagian kosong mengikuti gaya dan panjang pemasangan awal.\"},{\"step\":\"04 \\u00b7 Final Brushing & Bonder\",\"detail\":\"Penguncian lem dan penyisiran agar simetris kanan-kiri.\"}]','[\"Termasuk lash bath gratis\",\"Menjaga keawetan bulu mata asli\",\"Durasi cepat 60 menit\"]','/images/treatment-eyelash.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(9,'gentle-removal-nails-lashes','Gentle Removal (Gel Nails / Eyelash)','additional','Additional',65000,30,'Pelepasan gel polish, nail extension, atau eyelash extension secara lembut tanpa merusak kuku maupun bulu mata asli.','Dilakukan dengan cairan remover khusus berpelembap atau cream remover anti-perih, diikuti perawatan nutrisi agar kuku atau bulu mata kembali sehat.','[{\"step\":\"01 \\u00b7 Proteksi Kulit & Kelopak\",\"detail\":\"Perlindungan area kulit sekitar sebelum aplikasi remover.\"},{\"step\":\"02 \\u00b7 Soft Dissolving\",\"detail\":\"Pelunakan gel\\/lem secara perlahan tanpa mengikis atau menarik paksa.\"},{\"step\":\"03 \\u00b7 Pembersihan Total\",\"detail\":\"Pembersihan residu hingga benar-benar bersih dan halus.\"},{\"step\":\"04 \\u00b7 Vitamin & Conditioning\",\"detail\":\"Aplikasi serum vitamin E pada kuku atau kondisioner bulu mata.\"}]','[\"Bebas pengikisan kasar\",\"Termasuk vitamin kuku \\/ lash bath\",\"Bisa digabung dengan layanan utama\"]','/images/treatment-spa.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(10,'precision-brows-threading','Precision Brows Threading & Soothing Gel','additional','Additional',75000,25,'Pembentukan alis simetris dengan benang katun organik steril serta gel lidah buaya penenang kulit.','Merapikan rambut alis halus secara presisi mengikuti tulang alis alami Anda, memberikan bingkai wajah lebih tegas dan bersih.','[{\"step\":\"01 \\u00b7 Brow Mapping Simetris\",\"detail\":\"Penentuan titik pangkal, lengkung, dan ujung alis sesuai proporsi wajah.\"},{\"step\":\"02 \\u00b7 Organic Cotton Threading\",\"detail\":\"Pencabutan presisi dengan benang katun lembut ramah kulit sensitif.\"},{\"step\":\"03 \\u00b7 Trimming & Finishing\",\"detail\":\"Perapian panjang rambut alis agar tampak rapi natural.\"},{\"step\":\"04 \\u00b7 Aloe Cooling Massage\",\"detail\":\"Kompres gel dingin untuk meredakan kemerahan seketika.\"}]','[\"Benang katun steril sekali pakai\",\"Gel penenang lidah buaya & chamomile\",\"Bebas bahan kimia wax\"]','/images/treatment-eyelash.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(11,'home-treatment-wedding-bride-bridesmaids','Home Treatment Wedding (CPW & Bridesmaids)','wedding','Home Service',580000,150,'Layanan eksklusif ke hotel atau rumah Jabodetabek untuk Calon Pengantin Wanita & rombongan bridesmaids.','Tim Master Artist Moudi Beauty datang langsung ke lokasi persiapan pernikahan Anda membawa perlengkapan studio lengkap, pencahayaan portabel, serta pilihan desain bridal pearl, French lace, hingga wispy bridal lashes.','[{\"step\":\"01 \\u00b7 Pra-Konsultasi Tema Gaun\",\"detail\":\"Diskusi palet warna kebaya\\/gaun pengantin serta jumlah peserta (CPW + bridesmaids\\/ibu).\"},{\"step\":\"02 \\u00b7 Setup Mini Boutique di Lokasi\",\"detail\":\"Tim tiba 20 menit lebih awal menata peralatan steril dan lampu kerja di kamar hotel\\/rumah.\"},{\"step\":\"03 \\u00b7 Bridal Nails & Lashes Execution\",\"detail\":\"Pengerjaan Custom Bridal Nail Art + Soft Gel Extension atau Bridal Eyelash Extension.\"},{\"step\":\"04 \\u00b7 Bridal Touch-Up Kit\",\"detail\":\"Finishing anti-gores siap foto close-up cincin + kit darurat lem kuku & cuticle oil.\"}]','[\"Harga per orang (bisa booking rombongan 1\\u201310 orang)\",\"Termasuk Custom Bridal Nail Art & Russian Manicure\",\"Gratis transport area Jakarta Timur & sekitarnya\",\"Prioritas jadwal & fleksibilitas waktu hotel\"]','/images/treatment-wedding.jpg',1,1,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(12,'program-nail-tour-pop-up','Program Nail Tour — Pop-Up Event Edition','nail_tour','Edisi Terbatas',175000,60,'Pengalaman perawatan nail art ekspres di lokasi pop-up mall & event komunitas pilihan Jabodetabek.','Moudi Beauty hadir lebih dekat lewat rangkaian Program Nail Tour di pusat perbelanjaan dan event lifestyle pilihan. Dapatkan menu gel polish & signature nail art edisi khusus dengan harga spesial event.','[{\"step\":\"01 \\u00b7 Check-In Slot Event\",\"detail\":\"Verifikasi kode booking #MB di booth Moudi Beauty tanpa antre panjang.\"},{\"step\":\"02 \\u00b7 Express Cuticle Prep\",\"detail\":\"Perapian bentuk kuku dan pembersihan kutikula higienis.\"},{\"step\":\"03 \\u00b7 Event Signature Design\",\"detail\":\"Pilihan 12 desain kurasi Nail Tour (Minimalist, Glitter, Berry Chrome, atau French).\"},{\"step\":\"04 \\u00b7 Photo Corner & Souvenir\",\"detail\":\"Foto hasil kuku di ring-light booth plus voucher diskon kunjungan studio Ciracas.\"}]','[\"Slot terjadwal tanpa antre di booth event\",\"Voucher diskon Rp 35.000 untuk kunjungan studio\",\"Alat steril individu standar klinik\"]','/images/gallery-berry.jpg',0,1,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `treatments` ENABLE KEYS */;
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
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `notes` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ayunda Putri','admin@moudibeauty.id','0812-8890-2410',NULL,'$2y$12$IWnE6N0wBtf0wcKJLRkkpO6uSr.mCdDkw93Ti68b1ai1h0o8xRSqW','admin','Founder & Lead Nail Artist Moudi Beauty',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(2,'Nadia Larasati','nadia.sari@email.com','0813-8421-9034',NULL,'$2y$12$nGFm6o9PbB2zvRIhZ.5mcuJutpRa.nZhReTboxpH9VDMKz80fKW8.','customer','Pelanggan setia — suka warna berry sheer & french minimalis',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(3,'Rania Dewi','rania.dewi@email.com','0857-1190-4421',NULL,'$2y$12$y4HMUvTod0h1mzEGaPt6NONg9czAB0H4IyOyQDh8sKMFQORUL2aN6','customer','Preferensi eyelash wispy natural lentik C-curl',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(4,'Salsabila Putri','salsa.putri@email.com','0821-9088-3312',NULL,'$2y$12$cRhgJdwMlIELulqmv4O9mOIE9EG.FHsJ4B2Itl.OhsItqRbqgzjja','customer','Booking paket Home Treatment Wedding (Hotel Gran Mahakam)',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(5,'Clara Wijaya','clara.wijaya@email.com','0812-7761-0029',NULL,'$2y$12$0E7PdXPjWwkfcbtUAfwVnuAa8j3Fu7uhj5DXhg64CdvCkrhbentnG','customer','Alergi lem berat, selalu gunakan lem sensitive organic',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19'),(6,'Dinda Pratiwi','dinda.pratiwi@email.com','0878-5512-6740',NULL,'$2y$12$8EKXrM8zefOwZkOzLSKOregQyrRNyIjqS11HE4RXlX0xG9bOv0NLS','customer','Rutin pedicure spa setiap bulan',NULL,'2026-12-05 06:23:19','2026-12-05 06:23:19');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'moudy_beauty'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05 20:27:36
