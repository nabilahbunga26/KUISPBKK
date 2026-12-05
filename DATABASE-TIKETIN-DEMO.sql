-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: tiketin_demo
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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `object_type` varchar(50) NOT NULL,
  `object_id` int(11) unsigned DEFAULT NULL,
  `metadata_safe` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `object_type_object_id` (`object_type`,`object_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;

--
-- Table structure for table `attendees`
--

DROP TABLE IF EXISTS `attendees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendees` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_item_id` int(11) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `attendees_booking_item_id_foreign` (`booking_item_id`),
  CONSTRAINT `attendees_booking_item_id_foreign` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendees`
--

/*!40000 ALTER TABLE `attendees` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendees` ENABLE KEYS */;

--
-- Table structure for table `booking_items`
--

DROP TABLE IF EXISTS `booking_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) unsigned NOT NULL,
  `ticket_category_id` int(11) unsigned NOT NULL,
  `category_name_snapshot` varchar(100) NOT NULL,
  `unit_price_snapshot` int(11) NOT NULL DEFAULT 0,
  `quantity` int(10) unsigned NOT NULL,
  `subtotal` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `booking_items_booking_id_foreign` (`booking_id`),
  KEY `booking_items_ticket_category_id_foreign` (`ticket_category_id`),
  CONSTRAINT `booking_items_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `booking_items_ticket_category_id_foreign` FOREIGN KEY (`ticket_category_id`) REFERENCES `ticket_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_items`
--

/*!40000 ALTER TABLE `booking_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `booking_items` ENABLE KEYS */;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `event_id` int(11) unsigned NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `subtotal` int(11) NOT NULL DEFAULT 0,
  `fee` int(11) NOT NULL DEFAULT 0,
  `tax` int(11) NOT NULL DEFAULT 0,
  `discount` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `bookings_event_id_foreign` (`event_id`),
  KEY `customer_id_status_expires_at` (`customer_id`,`status`,`expires_at`),
  CONSTRAINT `bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;

--
-- Table structure for table `check_ins`
--

DROP TABLE IF EXISTS `check_ins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `check_ins` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `e_ticket_id` int(11) unsigned NOT NULL,
  `officer_id` int(11) unsigned NOT NULL,
  `event_id` int(11) unsigned NOT NULL,
  `result` varchar(30) NOT NULL,
  `checked_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `check_ins_e_ticket_id_foreign` (`e_ticket_id`),
  KEY `check_ins_officer_id_foreign` (`officer_id`),
  KEY `check_ins_event_id_foreign` (`event_id`),
  CONSTRAINT `check_ins_e_ticket_id_foreign` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `check_ins_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `check_ins_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `check_ins`
--

/*!40000 ALTER TABLE `check_ins` DISABLE KEYS */;
/*!40000 ALTER TABLE `check_ins` ENABLE KEYS */;

--
-- Table structure for table `e_tickets`
--

DROP TABLE IF EXISTS `e_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `e_tickets` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `attendee_id` int(11) unsigned NOT NULL,
  `ticket_code` varchar(50) NOT NULL,
  `qr_token_hash` char(64) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Valid',
  `issued_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code_qr_token_hash` (`ticket_code`,`qr_token_hash`),
  KEY `e_tickets_attendee_id_foreign` (`attendee_id`),
  CONSTRAINT `e_tickets_attendee_id_foreign` FOREIGN KEY (`attendee_id`) REFERENCES `attendees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `e_tickets`
--

/*!40000 ALTER TABLE `e_tickets` DISABLE KEYS */;
/*!40000 ALTER TABLE `e_tickets` ENABLE KEYS */;

--
-- Table structure for table `event_categories`
--

DROP TABLE IF EXISTS `event_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_categories`
--

/*!40000 ALTER TABLE `event_categories` DISABLE KEYS */;
INSERT INTO `event_categories` VALUES (1,'Konser','Konser dan pertunjukan musik',1),(2,'Festival','Festival seni dan budaya',1),(3,'Seminar','Seminar dan konferensi',1),(4,'Workshop','Kelas dan pelatihan praktis',1),(5,'Pameran','Pameran seni dan produk',1),(6,'Komunitas','Kegiatan komunitas dan sosial',1),(7,'Olahraga','Turnamen dan kegiatan olahraga',1),(8,'Pendidikan','Kegiatan pendidikan dan akademik',1),(9,'Kuliner','Festival dan pengalaman kuliner',1),(10,'Teater','Pertunjukan teater dan drama',1),(11,'Kelas Kreatif','Kelas seni dan desain',1),(12,'Bisnis','Forum bisnis dan kewirausahaan',1);
/*!40000 ALTER TABLE `event_categories` ENABLE KEYS */;

--
-- Table structure for table `event_officers`
--

DROP TABLE IF EXISTS `event_officers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_officers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(11) unsigned NOT NULL,
  `officer_id` int(11) unsigned NOT NULL,
  `assigned_at` datetime NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_id_officer_id` (`event_id`,`officer_id`),
  KEY `event_officers_officer_id_foreign` (`officer_id`),
  CONSTRAINT `event_officers_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `event_officers_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_officers`
--

/*!40000 ALTER TABLE `event_officers` DISABLE KEYS */;
INSERT INTO `event_officers` VALUES (1,1,3,'2026-12-02 16:50:33',1),(2,2,3,'2026-12-02 16:50:33',1),(3,3,3,'2026-12-02 16:50:33',1),(4,4,3,'2026-12-02 16:50:33',1),(5,5,3,'2026-12-02 16:50:33',1),(6,6,3,'2026-12-02 16:50:33',1),(7,7,3,'2026-12-02 16:50:33',1),(8,8,3,'2026-12-02 16:50:33',1),(9,9,3,'2026-12-02 16:50:33',1),(10,10,3,'2026-12-02 16:50:33',1),(11,11,3,'2026-12-02 16:50:33',1),(12,12,3,'2026-12-02 16:50:33',1),(13,13,3,'2026-12-02 16:50:33',1),(14,14,3,'2026-12-02 16:50:33',1),(15,15,3,'2026-12-02 16:50:33',1),(16,16,3,'2026-12-02 16:50:33',1),(17,17,3,'2026-12-02 16:50:33',1),(18,18,3,'2026-12-02 16:50:33',1),(19,19,3,'2026-12-02 16:50:33',1),(20,20,3,'2026-12-02 16:50:33',1),(21,21,3,'2026-12-02 16:50:33',1),(22,22,3,'2026-12-02 16:50:33',1),(23,23,3,'2026-12-02 16:50:33',1),(24,24,3,'2026-12-02 16:50:33',1),(25,25,3,'2026-12-02 16:50:33',1),(26,27,3,'2026-12-02 16:50:33',1),(27,28,3,'2026-12-02 16:50:33',1),(28,29,3,'2026-12-02 16:50:33',1),(29,30,3,'2026-12-02 16:50:33',1),(30,31,3,'2026-12-02 16:50:33',1),(31,32,3,'2026-12-02 16:50:33',1),(32,33,3,'2026-12-02 16:50:33',1),(33,34,3,'2026-12-02 16:50:33',1),(34,35,3,'2026-12-02 16:50:33',1),(35,36,3,'2026-12-02 16:50:33',1),(36,37,3,'2026-12-02 16:50:33',1),(37,38,3,'2026-12-02 16:50:33',1),(38,39,3,'2026-12-02 16:50:33',1),(39,40,3,'2026-12-02 16:50:33',1),(40,41,3,'2026-12-02 16:50:33',1),(41,42,3,'2026-12-02 16:50:33',1),(42,43,3,'2026-12-02 16:50:33',1),(43,44,3,'2026-12-02 16:50:33',1),(44,45,3,'2026-12-02 16:50:33',1),(45,46,3,'2026-12-02 16:50:33',1),(46,47,3,'2026-12-02 16:50:33',1),(47,48,3,'2026-12-02 16:50:33',1),(48,49,3,'2026-12-02 16:50:33',1);
/*!40000 ALTER TABLE `event_officers` ENABLE KEYS */;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `events` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `organizer_id` int(11) unsigned NOT NULL,
  `category_id` int(11) unsigned NOT NULL,
  `title` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime DEFAULT NULL,
  `venue` varchar(180) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `timezone` varchar(50) NOT NULL DEFAULT 'Asia/Jakarta',
  `status` varchar(30) NOT NULL DEFAULT 'Draft',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `events_organizer_id_foreign` (`organizer_id`),
  KEY `events_category_id_foreign` (`category_id`),
  KEY `status_starts_at` (`status`,`starts_at`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,2,2,'Pink Pop Festival 2026','pink-pop-festival-2026','Festival musik, kuliner, seni visual, dan area komunitas dalam satu malam penuh warna.','https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1200&q=85','2026-12-18 18:00:00','2026-12-18 23:00:00','Jakarta Convention Hall','Jl. Gatot Subroto, Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(2,5,1,'Dreamy Night Concert','dreamy-night-concert','Konser intim bertema romantis dengan produksi cahaya dan visual spektakuler.','https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?auto=format&fit=crop&w=1200&q=85','2026-12-27 19:30:00','2026-12-27 22:30:00','ICE BSD Hall 2','BSD City, Tangerang','Asia/Jakarta','Published',NULL,NULL),(3,6,3,'Creative Business Conference','creative-business-conference','Konferensi kreator, founder, desainer, dan pemasar untuk membangun bisnis relevan.','https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=85','2027-01-21 09:00:00','2027-01-21 16:00:00','The Kasablanka Hall','Jl. Casablanca, Jakarta','Asia/Jakarta','Published',NULL,NULL),(4,2,4,'Digital Illustration Masterclass','digital-illustration-masterclass','Kelas ilustrasi digital intensif bersama praktisi profesional dari industri kreatif.','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=85','2027-01-25 09:30:00','2027-01-25 16:30:00','Creativa Studio','Jl. Cikini Raya, Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(5,5,5,'Seni Kota: Urban Art Expo','seni-kota-urban-art-expo','Pameran seni urban, instalasi interaktif, market karya lokal, dan talkshow seniman.','https://images.unsplash.com/photo-1549490349-8643362247b5?auto=format&fit=crop&w=1200&q=85','2027-02-02 10:00:00','2027-02-02 20:00:00','Grand Gallery Surabaya','Jl. Tunjungan No.12, Surabaya','Asia/Jakarta','Published',NULL,NULL),(6,6,6,'Good Circle Community Fest','good-circle-community-fest','Gerak sehat, barter, diskusi lingkungan, dan pertunjukan komunitas akhir pekan.','https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=1200&q=85','2027-02-08 07:00:00','2027-02-08 13:00:00','Taman Suropati','Menteng, Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(7,2,7,'Jakarta Sunrise Run 10K','jakarta-sunrise-run-10k','Lomba lari 10K bertema pagi kota dengan medal finisher dan entertainment.','https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=1200&q=85','2027-02-15 05:30:00','2027-02-15 10:30:00','GBK Plaza Selatan','Senayan, Jakarta','Asia/Jakarta','Published',NULL,NULL),(8,5,8,'Education & Future Career Day','education-future-career-day','Eksplorasi jalur pendidikan, portofolio, beasiswa, dan peluang karier masa depan.','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85','2027-02-20 08:00:00','2027-02-20 17:00:00','Sasana Digital Bandung','Jl. Asia Afrika, Bandung','Asia/Jakarta','Published',NULL,NULL),(9,6,9,'Jakarta Street Food Carnival','jakarta-street-food-carnival','Koleksi kuliner nusantara, demo chef, market produk UMKM, dan live music.','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=85','2027-03-05 12:00:00','2027-03-05 22:00:00','Lapangan Banteng','Sawah Besar, Jakarta','Asia/Jakarta','Published',NULL,NULL),(10,2,10,'Lara: Kisah di Balik Senyum','lara-teater-kisah-senyum','Pertunjukan teater musikal modern tentang keluarga, mimpi, dan pilihan hidup.','https://images.unsplash.com/photo-1503095396549-807759245b35?auto=format&fit=crop&w=1200&q=85','2027-03-12 19:00:00','2027-03-12 21:30:00','Teater Jakarta','Taman Ismail Marzuki','Asia/Jakarta','Published',NULL,NULL),(11,5,11,'Handmade Ceramics Weekend','handmade-ceramics-weekend','Workshop keramik praktis untuk pemula, termasuk material dan karya yang dibawa pulang.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1200&q=85','2027-03-20 09:00:00','2027-03-20 15:00:00','Ruang Tanah Studio','Kemang, Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(12,6,12,'Women Founder Summit 2027','women-founder-summit-2027','Summit pengusaha perempuan dengan sesi mentor, funding, networking, dan pitching.','https://images.unsplash.com/photo-1591115765373-5207764f72e7?auto=format&fit=crop&w=1200&q=85','2027-04-03 08:30:00','2027-04-03 17:00:00','JW Summit Ballroom','Jl. Lingkar Mega Kuningan','Asia/Jakarta','Published',NULL,NULL),(13,2,2,'Nusantara Color & Culture Fest','nusantara-color-culture-fest','Perayaan budaya nusantara dengan pertunjukan, instalasi seni, dan bazar kreatif keluarga.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=85','2027-10-09 10:00:00','2027-10-09 21:00:00','Lapangan Banteng','Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(14,5,1,'Pink Horizon Live','pink-horizon-live','Panggung musik pop dan indie dengan tata cahaya imersif dan area komunitas kreatif.','https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=1200&q=85','2027-10-16 18:00:00','2027-10-16 23:00:00','Beach City International Stadium','Ancol, Jakarta','Asia/Jakarta','Published',NULL,NULL),(15,6,3,'Ideas to Impact Summit','ideas-to-impact-summit','Forum strategi inovasi, kepemimpinan, dan transformasi digital bersama praktisi lintas industri.','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1200&q=85','2027-10-23 09:00:00','2027-10-23 16:00:00','Mulia Convention Center','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(16,2,4,'Build Your Creative Brand','build-your-creative-brand','Lokakarya praktik membangun identitas brand, strategi konten, dan portofolio yang konsisten.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=85','2027-10-30 09:00:00','2027-10-30 16:00:00','Ruang Kolaborasi','Bandung','Asia/Jakarta','Published',NULL,NULL),(17,5,5,'Ruang Rupa Indonesia Expo','ruang-rupa-indonesia-expo','Pameran karya seni kontemporer, desain produk, dan instalasi dari kreator Indonesia.','https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1200&q=85','2027-11-06 10:00:00','2027-11-06 20:00:00','Art:1 New Museum','Jakarta Utara','Asia/Jakarta','Published',NULL,NULL),(18,6,6,'Temu Komunitas Kota','temu-komunitas-kota','Hari kolaborasi komunitas dengan kelas terbuka, aksi sosial, dan pertunjukan lokal.','https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=85','2027-11-13 08:00:00','2027-11-13 15:00:00','Taman Ismail Marzuki','Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(19,2,7,'Jakarta Active Weekend','jakarta-active-weekend','Akhir pekan olahraga dengan fun run, kelas kebugaran, dan tantangan untuk semua level.','https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=85','2027-11-20 06:00:00','2027-11-20 12:00:00','Gelora Bung Karno','Senayan, Jakarta','Asia/Jakarta','Published',NULL,NULL),(20,5,8,'Future Learners Education Fair','future-learners-education-fair','Pameran pendidikan dan karier berisi konsultasi kampus, beasiswa, dan kelas inspirasi.','/assets/posters/education-future-career-day.jpg','2027-11-27 09:00:00','2027-11-27 17:00:00','Balai Kartini','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(21,6,9,'Rasa Nusantara Food Market','rasa-nusantara-food-market','Jelajah makanan daerah, demo memasak, dan produk UMKM pilihan dalam satu market.','https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&q=85','2027-12-04 11:00:00','2027-12-04 21:00:00','Taman Literasi Martha Tiahahu','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(22,2,10,'Panggung Cerita: Langkah Pulang','panggung-cerita-langkah-pulang','Drama panggung intim tentang persahabatan, keluarga, dan perjalanan menemukan rumah.','https://images.unsplash.com/photo-1503095396549-807759245b35?auto=format&fit=crop&w=1200&q=85','2027-12-11 19:00:00','2027-12-11 21:30:00','Teater Besar TIM','Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(23,5,11,'Pink Palette Art Class','pink-palette-art-class','Kelas seni santai untuk mengeksplorasi warna, ilustrasi, dan membuat karya personal.','https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1200&q=85','2027-12-18 09:00:00','2027-12-18 15:00:00','Kala Studio','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(24,6,12,'UMKM Naik Kelas Business Forum','umkm-naik-kelas-business-forum','Forum praktis pemasaran, pengelolaan keuangan, dan akses kemitraan bagi pelaku UMKM.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=85','2027-12-25 09:00:00','2027-12-25 16:00:00','Smesco Convention Hall','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(25,2,1,'Symphony of the City','symphony-of-the-city','Orkestra modern dan musisi lintas genre dalam pertunjukan malam terbuka.','https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1200&q=85','2027-04-17 18:30:00','2027-04-17 22:00:00','Gelora Bung Karno','Senayan, Jakarta','Asia/Jakarta','Published',NULL,NULL),(26,5,8,'Tech Career Bootcamp Showcase','tech-career-bootcamp-showcase','Demo project peserta bootcamp, sesi hiring, dan pembahasan karier teknologi.','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=85','2027-04-24 09:00:00','2027-04-24 16:00:00','Digital Valley','Surabaya','Asia/Jakarta','Draft',NULL,NULL),(27,6,2,'Jakarta Arts & Culture Parade','jakarta-arts-culture-parade','Pawai budaya, pertunjukan lintas daerah, dan pasar kreatif sepanjang hari.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=85','2027-05-01 15:00:00','2027-05-01 22:00:00','Monas Courtyard','Medan Merdeka, Jakarta','Asia/Jakarta','Published',NULL,NULL),(28,2,2,'Summer Music Garden','summer-music-garden','Festival musik indie di taman terbuka dengan area makanan dan instalasi seni.','https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=1200&q=85','2027-05-08 16:00:00','2027-05-08 23:30:00','Sasana Maju Garden','Bandung','Asia/Jakarta','Published',NULL,NULL),(29,5,1,'Midnight Echo Live','midnight-echo-live','Konser pop alternative dengan penampilan visual dan set akustik eksklusif.','https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1200&q=85','2027-05-15 19:00:00','2027-05-15 22:30:00','Ciputra Artpreneur','Jakarta','Asia/Jakarta','Published',NULL,NULL),(30,6,3,'Future of Digital Marketing','future-digital-marketing','Strategi marketing digital, data, content commerce, dan AI untuk brand modern.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=85','2027-05-22 09:00:00','2027-05-22 16:00:00','Agora Convention','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(31,2,3,'Startup Finance & Funding','startup-finance-funding','Sesi finance, valuation, pitching, dan relasi investor untuk startup tahap awal.','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=85','2027-05-29 09:30:00','2027-05-29 16:30:00','CoHive Plaza','Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(32,5,4,'Social Media Content Lab','social-media-content-lab','Praktik membuat konten visual, copywriting, dan campaign yang siap dipublikasikan.','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=85','2027-06-05 08:30:00','2027-06-05 15:30:00','Crea Hub','Surabaya','Asia/Jakarta','Published',NULL,NULL),(33,6,4,'UI/UX Portfolio Intensive','uiux-portfolio-intensive','Workshop portofolio UI/UX dengan studi kasus, review mentor, dan presentasi proyek.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=85','2027-06-12 09:00:00','2027-06-12 17:00:00','Digital Valley','Bandung','Asia/Jakarta','Published',NULL,NULL),(34,2,5,'New Creative Generation','new-creative-generation','Pameran karya desainer muda, fashion, seni digital, dan produk berkelanjutan.','https://images.unsplash.com/photo-1561214115-f2f134cc4912?auto=format&fit=crop&w=1200&q=85','2027-06-19 10:00:00','2027-06-19 21:00:00','Gedung Kesenian Jakarta','Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(35,5,5,'Nature & Photography Fair','nature-photography-fair','Pameran fotografi alam, workshop outdoor, dan komunitas pencinta lingkungan.','https://images.unsplash.com/photo-1452780212940-6f5c0d14d848?auto=format&fit=crop&w=1200&q=85','2027-06-26 09:00:00','2027-06-26 19:00:00','Taman Mini Gallery','Jakarta Timur','Asia/Jakarta','Published',NULL,NULL),(36,6,6,'Sunday Kindness Gathering','sunday-kindness-gathering','Kegiatan berbagi, donor buku, permainan keluarga, dan pertunjukan lokal.','https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=85','2027-07-03 07:30:00','2027-07-03 12:30:00','Senayan Park','Jakarta','Asia/Jakarta','Published',NULL,NULL),(37,2,6,'Green City Volunteer Day','green-city-volunteer-day','Aksi lingkungan, penanaman pohon, edukasi sampah, dan komunitas urban.','https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1200&q=85','2027-07-10 06:30:00','2027-07-10 13:00:00','Taman Langsat','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(38,5,7,'City Cycling Challenge','city-cycling-challenge','Kegiatan gowes santai dan kompetisi lintas kota dengan kategori pemula hingga elite.','https://images.unsplash.com/photo-1541625602330-2277a4c46182?auto=format&fit=crop&w=1200&q=85','2027-07-17 05:30:00','2027-07-17 11:00:00','Jalur Car Free Day','Jakarta','Asia/Jakarta','Published',NULL,NULL),(39,6,7,'Beach Volleyball Open','beach-volleyball-open','Turnamen voli pantai terbuka untuk komunitas dan tim amatir.','https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=1200&q=85','2027-07-24 07:00:00','2027-07-24 17:00:00','Pantai Lagoon','Ancol, Jakarta','Asia/Jakarta','Published',NULL,NULL),(40,2,8,'Student Innovation Expo','student-innovation-expo','Pameran karya inovasi pelajar dan mahasiswa dengan sesi demo serta penghargaan.','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85','2027-07-31 08:00:00','2027-07-31 16:00:00','Balai Pemuda','Surabaya','Asia/Jakarta','Published',NULL,NULL),(41,5,8,'Scholarship & Study Abroad Fair','scholarship-study-abroad-fair','Informasi beasiswa, kampus luar negeri, tes bahasa, dan konsultasi aplikasi.','https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=1200&q=85','2027-08-07 09:00:00','2027-08-07 17:00:00','Balai Kartini','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(42,6,9,'Nusantara Dessert Week','nusantara-dessert-week','Festival jajanan dan dessert nusantara dengan kelas mencicipi dan demo chef.','https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=1200&q=85','2027-08-14 11:00:00','2027-08-14 21:00:00','Agora Mall','Jakarta Barat','Asia/Jakarta','Published',NULL,NULL),(43,2,9,'Coffee, Craft & Culture','coffee-craft-culture','Eksibitor kopi lokal, roasting demo, cupping session, dan kreativitas seni.','https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1200&q=85','2027-08-21 09:00:00','2027-08-21 20:00:00','SCBD Park','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(44,5,10,'Rumah di Ujung Senja','rumah-di-ujung-senja','Drama panggung tentang persahabatan lintas generasi dalam setting keluarga modern.','https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=1200&q=85','2027-08-28 19:30:00','2027-08-28 21:45:00','Gedung Teater Kecil','Jakarta Timur','Asia/Jakarta','Published',NULL,NULL),(45,6,10,'Musikal Kota Tua','musikal-kota-tua','Pertunjukan musikal bertema sejarah kota dengan koreografi dan musik orkestra.','https://images.unsplash.com/photo-1507924538820-ede94a04019d?auto=format&fit=crop&w=1200&q=85','2027-09-04 19:00:00','2027-09-04 22:00:00','Taman Ismail Marzuki','Jakarta Pusat','Asia/Jakarta','Published',NULL,NULL),(46,2,11,'Botanical Watercolor Class','botanical-watercolor-class','Belajar melukis botani menggunakan teknik cat air dari dasar hingga karya jadi.','https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1200&q=85','2027-09-11 09:00:00','2027-09-11 15:00:00','Seni Rupa Studio','Bandung','Asia/Jakarta','Published',NULL,NULL),(47,5,11,'Leather Craft Workshop','leather-craft-workshop','Pembuatan produk kulit kecil secara manual dengan pendampingan artisan.','https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1200&q=85','2027-09-18 09:00:00','2027-09-18 16:00:00','Craft Hub Kemang','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL),(48,6,12,'Indonesia Growth Forum','indonesia-growth-forum','Diskusi pertumbuhan bisnis, ekspansi pasar, teknologi, dan kolaborasi lintas sektor.','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=85','2027-09-25 08:30:00','2027-09-25 17:00:00','Pullman Central Park','Jakarta Barat','Asia/Jakarta','Published',NULL,NULL),(49,2,12,'Founder to Founder Meetup','founder-to-founder-meetup','Networking founder, sesi bisnis mentor, dan sharing problem solving operasional.','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=85','2027-10-02 13:00:00','2027-10-02 18:30:00','GoWork Satrio','Jakarta Selatan','Asia/Jakarta','Published',NULL,NULL);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-12-02-000001','App\\Database\\Migrations\\CreateTicketinSchema','default','App',1796230232,1),(2,'2026-12-02-000002','App\\Database\\Migrations\\AddPaymentMethods','default','App',1796230232,1),(3,'2026-12-02-000003','App\\Database\\Migrations\\AddProfilesAndSupportChat','default','App',1796230232,1),(4,'2026-12-02-000004','App\\Database\\Migrations\\FixFutureLearnersPoster','default','App',1796230232,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) unsigned NOT NULL,
  `provider` varchar(50) NOT NULL DEFAULT 'demo',
  `provider_reference` varchar(100) DEFAULT NULL,
  `payment_type` varchar(20) DEFAULT NULL,
  `payment_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(100) DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `amount` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `provider_reference` (`provider_reference`),
  KEY `booking_id_status` (`booking_id`,`status`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `description` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','Akses penuh platform'),(2,'organizer','Pengelola acara'),(3,'officer','Petugas check-in'),(4,'customer','Pelanggan');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;

--
-- Table structure for table `support_conversations`
--

DROP TABLE IF EXISTS `support_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_conversations` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) unsigned NOT NULL,
  `assigned_role` varchar(20) NOT NULL DEFAULT 'admin',
  `subject` varchar(120) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Open',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id_status_updated_at` (`customer_id`,`status`,`updated_at`),
  KEY `assigned_role_status_updated_at` (`assigned_role`,`status`,`updated_at`),
  CONSTRAINT `support_conversations_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_conversations`
--

/*!40000 ALTER TABLE `support_conversations` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_conversations` ENABLE KEYS */;

--
-- Table structure for table `support_messages`
--

DROP TABLE IF EXISTS `support_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_messages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` int(11) unsigned NOT NULL,
  `sender_id` int(11) unsigned NOT NULL,
  `body` text NOT NULL,
  `created_at` datetime NOT NULL,
  `read_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `support_messages_sender_id_foreign` (`sender_id`),
  KEY `conversation_id_created_at` (`conversation_id`,`created_at`),
  CONSTRAINT `support_messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `support_conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `support_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_messages`
--

/*!40000 ALTER TABLE `support_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_messages` ENABLE KEYS */;

--
-- Table structure for table `ticket_categories`
--

DROP TABLE IF EXISTS `ticket_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ticket_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(11) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(10) unsigned NOT NULL DEFAULT 0,
  `quota` int(10) unsigned NOT NULL DEFAULT 0,
  `reserved_qty` int(10) unsigned NOT NULL DEFAULT 0,
  `sold_qty` int(10) unsigned NOT NULL DEFAULT 0,
  `max_per_order` int(10) unsigned NOT NULL DEFAULT 5,
  `sale_start` datetime NOT NULL,
  `sale_end` datetime NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `event_id_status` (`event_id`,`status`),
  CONSTRAINT `ticket_categories_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ticket_categories`
--

/*!40000 ALTER TABLE `ticket_categories` DISABLE KEYS */;
INSERT INTO `ticket_categories` VALUES (1,1,'Regular','Tiket masuk standar',175000,300,0,0,5,'2026-10-01 00:00:00','2026-12-18 18:00:00',1),(2,1,'VIP','Akses area khusus dan fasilitas tambahan',350000,80,0,0,4,'2026-10-01 00:00:00','2026-12-18 18:00:00',1),(3,2,'Regular','Tiket masuk standar',250000,300,0,17,5,'2026-10-01 00:00:00','2026-12-27 19:30:00',1),(4,2,'VIP','Akses area khusus dan fasilitas tambahan',500000,80,0,7,4,'2026-10-01 00:00:00','2026-12-27 19:30:00',1),(5,3,'Regular','Tiket masuk standar',350000,300,0,34,5,'2026-10-01 00:00:00','2027-01-21 09:00:00',1),(6,3,'VIP','Akses area khusus dan fasilitas tambahan',700000,80,0,14,4,'2026-10-01 00:00:00','2027-01-21 09:00:00',1),(7,4,'Regular','Tiket masuk standar',75000,300,0,51,5,'2026-10-01 00:00:00','2027-01-25 09:30:00',1),(8,4,'VIP','Akses area khusus dan fasilitas tambahan',150000,80,0,21,4,'2026-10-01 00:00:00','2027-01-25 09:30:00',1),(9,5,'Regular','Tiket masuk standar',180000,300,0,68,5,'2026-10-01 00:00:00','2027-02-02 10:00:00',1),(10,5,'VIP','Akses area khusus dan fasilitas tambahan',360000,80,0,28,4,'2026-10-01 00:00:00','2027-02-02 10:00:00',1),(11,6,'Regular','Tiket masuk standar',45000,300,0,85,5,'2026-10-01 00:00:00','2027-02-08 07:00:00',1),(12,6,'VIP','Akses area khusus dan fasilitas tambahan',90000,80,0,0,4,'2026-10-01 00:00:00','2027-02-08 07:00:00',1),(13,7,'Regular','Tiket masuk standar',150000,300,0,102,5,'2026-10-01 00:00:00','2027-02-15 05:30:00',1),(14,7,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-02-15 05:30:00',1),(15,8,'Regular','Tiket masuk standar',85000,300,0,119,5,'2026-10-01 00:00:00','2027-02-20 08:00:00',1),(16,8,'VIP','Akses area khusus dan fasilitas tambahan',170000,80,0,14,4,'2026-10-01 00:00:00','2027-02-20 08:00:00',1),(17,9,'Regular','Tiket masuk standar',120000,300,0,16,5,'2026-10-01 00:00:00','2027-03-05 12:00:00',1),(18,9,'VIP','Akses area khusus dan fasilitas tambahan',240000,80,0,21,4,'2026-10-01 00:00:00','2027-03-05 12:00:00',1),(19,10,'Regular','Tiket masuk standar',200000,300,0,33,5,'2026-10-01 00:00:00','2027-03-12 19:00:00',1),(20,10,'VIP','Akses area khusus dan fasilitas tambahan',400000,80,0,28,4,'2026-10-01 00:00:00','2027-03-12 19:00:00',1),(21,11,'Regular','Tiket masuk standar',225000,300,0,50,5,'2026-10-01 00:00:00','2027-03-20 09:00:00',1),(22,11,'VIP','Akses area khusus dan fasilitas tambahan',450000,80,0,0,4,'2026-10-01 00:00:00','2027-03-20 09:00:00',1),(23,12,'Regular','Tiket masuk standar',300000,300,0,67,5,'2026-10-01 00:00:00','2027-04-03 08:30:00',1),(24,12,'VIP','Akses area khusus dan fasilitas tambahan',600000,80,0,7,4,'2026-10-01 00:00:00','2027-04-03 08:30:00',1),(25,13,'Regular','Tiket masuk standar',400000,300,0,84,5,'2026-10-01 00:00:00','2027-10-09 10:00:00',1),(26,13,'VIP','Akses area khusus dan fasilitas tambahan',800000,80,0,14,4,'2026-10-01 00:00:00','2027-10-09 10:00:00',1),(27,14,'Regular','Tiket masuk standar',100000,300,0,101,5,'2026-10-01 00:00:00','2027-10-16 18:00:00',1),(28,14,'VIP','Akses area khusus dan fasilitas tambahan',200000,80,0,21,4,'2026-10-01 00:00:00','2027-10-16 18:00:00',1),(29,15,'Regular','Tiket masuk standar',150000,300,0,118,5,'2026-10-01 00:00:00','2027-10-23 09:00:00',1),(30,15,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-10-23 09:00:00',1),(31,16,'Regular','Tiket masuk standar',150000,300,0,15,5,'2026-10-01 00:00:00','2027-10-30 09:00:00',1),(32,16,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-10-30 09:00:00',1),(33,17,'Regular','Tiket masuk standar',150000,300,0,32,5,'2026-10-01 00:00:00','2027-11-06 10:00:00',1),(34,17,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-11-06 10:00:00',1),(35,18,'Regular','Tiket masuk standar',150000,300,0,49,5,'2026-10-01 00:00:00','2027-11-13 08:00:00',1),(36,18,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-11-13 08:00:00',1),(37,19,'Regular','Tiket masuk standar',150000,300,0,66,5,'2026-10-01 00:00:00','2027-11-20 06:00:00',1),(38,19,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-11-20 06:00:00',1),(39,20,'Regular','Tiket masuk standar',150000,300,0,83,5,'2026-10-01 00:00:00','2027-11-27 09:00:00',1),(40,20,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-11-27 09:00:00',1),(41,21,'Regular','Tiket masuk standar',150000,300,0,100,5,'2026-10-01 00:00:00','2027-12-04 11:00:00',1),(42,21,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-12-04 11:00:00',1),(43,22,'Regular','Tiket masuk standar',150000,300,0,117,5,'2026-10-01 00:00:00','2027-12-11 19:00:00',1),(44,22,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-12-11 19:00:00',1),(45,23,'Regular','Tiket masuk standar',150000,300,0,14,5,'2026-10-01 00:00:00','2027-12-18 09:00:00',1),(46,23,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-12-18 09:00:00',1),(47,24,'Regular','Tiket masuk standar',150000,300,0,31,5,'2026-10-01 00:00:00','2027-12-25 09:00:00',1),(48,24,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-12-25 09:00:00',1),(49,25,'Regular','Tiket masuk standar',150000,300,0,48,5,'2026-10-01 00:00:00','2027-04-17 18:30:00',1),(50,25,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-04-17 18:30:00',1),(51,26,'Regular','Tiket masuk standar',150000,300,0,65,5,'2026-10-01 00:00:00','2027-04-24 09:00:00',1),(52,26,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-04-24 09:00:00',1),(53,27,'Regular','Tiket masuk standar',150000,300,0,82,5,'2026-10-01 00:00:00','2027-05-01 15:00:00',1),(54,27,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-05-01 15:00:00',1),(55,28,'Regular','Tiket masuk standar',150000,300,0,99,5,'2026-10-01 00:00:00','2027-05-08 16:00:00',1),(56,28,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-05-08 16:00:00',1),(57,29,'Regular','Tiket masuk standar',150000,300,0,116,5,'2026-10-01 00:00:00','2027-05-15 19:00:00',1),(58,29,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-05-15 19:00:00',1),(59,30,'Regular','Tiket masuk standar',150000,300,0,13,5,'2026-10-01 00:00:00','2027-05-22 09:00:00',1),(60,30,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-05-22 09:00:00',1),(61,31,'Regular','Tiket masuk standar',150000,300,0,30,5,'2026-10-01 00:00:00','2027-05-29 09:30:00',1),(62,31,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-05-29 09:30:00',1),(63,32,'Regular','Tiket masuk standar',150000,300,0,47,5,'2026-10-01 00:00:00','2027-06-05 08:30:00',1),(64,32,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-06-05 08:30:00',1),(65,33,'Regular','Tiket masuk standar',150000,300,0,64,5,'2026-10-01 00:00:00','2027-06-12 09:00:00',1),(66,33,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-06-12 09:00:00',1),(67,34,'Regular','Tiket masuk standar',150000,300,0,81,5,'2026-10-01 00:00:00','2027-06-19 10:00:00',1),(68,34,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-06-19 10:00:00',1),(69,35,'Regular','Tiket masuk standar',150000,300,0,98,5,'2026-10-01 00:00:00','2027-06-26 09:00:00',1),(70,35,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-06-26 09:00:00',1),(71,36,'Regular','Tiket masuk standar',150000,300,0,115,5,'2026-10-01 00:00:00','2027-07-03 07:30:00',1),(72,36,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-07-03 07:30:00',1),(73,37,'Regular','Tiket masuk standar',150000,300,0,12,5,'2026-10-01 00:00:00','2027-07-10 06:30:00',1),(74,37,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-07-10 06:30:00',1),(75,38,'Regular','Tiket masuk standar',150000,300,0,29,5,'2026-10-01 00:00:00','2027-07-17 05:30:00',1),(76,38,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-07-17 05:30:00',1),(77,39,'Regular','Tiket masuk standar',150000,300,0,46,5,'2026-10-01 00:00:00','2027-07-24 07:00:00',1),(78,39,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-07-24 07:00:00',1),(79,40,'Regular','Tiket masuk standar',150000,300,0,63,5,'2026-10-01 00:00:00','2027-07-31 08:00:00',1),(80,40,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-07-31 08:00:00',1),(81,41,'Regular','Tiket masuk standar',150000,300,0,80,5,'2026-10-01 00:00:00','2027-08-07 09:00:00',1),(82,41,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-08-07 09:00:00',1),(83,42,'Regular','Tiket masuk standar',150000,300,0,97,5,'2026-10-01 00:00:00','2027-08-14 11:00:00',1),(84,42,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-08-14 11:00:00',1),(85,43,'Regular','Tiket masuk standar',150000,300,0,114,5,'2026-10-01 00:00:00','2027-08-21 09:00:00',1),(86,43,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-08-21 09:00:00',1),(87,44,'Regular','Tiket masuk standar',150000,300,0,11,5,'2026-10-01 00:00:00','2027-08-28 19:30:00',1),(88,44,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-08-28 19:30:00',1),(89,45,'Regular','Tiket masuk standar',150000,300,0,28,5,'2026-10-01 00:00:00','2027-09-04 19:00:00',1),(90,45,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,28,4,'2026-10-01 00:00:00','2027-09-04 19:00:00',1),(91,46,'Regular','Tiket masuk standar',150000,300,0,45,5,'2026-10-01 00:00:00','2027-09-11 09:00:00',1),(92,46,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,0,4,'2026-10-01 00:00:00','2027-09-11 09:00:00',1),(93,47,'Regular','Tiket masuk standar',150000,300,0,62,5,'2026-10-01 00:00:00','2027-09-18 09:00:00',1),(94,47,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,7,4,'2026-10-01 00:00:00','2027-09-18 09:00:00',1),(95,48,'Regular','Tiket masuk standar',150000,300,0,79,5,'2026-10-01 00:00:00','2027-09-25 08:30:00',1),(96,48,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,14,4,'2026-10-01 00:00:00','2027-09-25 08:30:00',1),(97,49,'Regular','Tiket masuk standar',150000,300,0,96,5,'2026-10-01 00:00:00','2027-10-02 13:00:00',1),(98,49,'VIP','Akses area khusus dan fasilitas tambahan',300000,80,0,21,4,'2026-10-01 00:00:00','2027-10-02 13:00:00',1);
/*!40000 ALTER TABLE `ticket_categories` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Alya Administrator','admin@tiketin.demo','$2y$10$mHs001SoPyBOnB3i5KXkNuGXaoDhD.SqD22x5KEFIaH.y1kNbzcO2',NULL,NULL,1,NULL,NULL),(2,2,'Rina Organizer','organizer@tiketin.demo','$2y$10$mHs001SoPyBOnB3i5KXkNuGXaoDhD.SqD22x5KEFIaH.y1kNbzcO2',NULL,NULL,1,NULL,NULL),(3,3,'Bima Petugas','officer@tiketin.demo','$2y$10$mHs001SoPyBOnB3i5KXkNuGXaoDhD.SqD22x5KEFIaH.y1kNbzcO2',NULL,NULL,1,NULL,NULL),(4,4,'Dina Pelanggan','customer@tiketin.demo','$2y$10$mHs001SoPyBOnB3i5KXkNuGXaoDhD.SqD22x5KEFIaH.y1kNbzcO2',NULL,NULL,1,NULL,NULL),(5,2,'Nadia Organizer','organizer2@tiketin.demo','$2y$10$mHs001SoPyBOnB3i5KXkNuGXaoDhD.SqD22x5KEFIaH.y1kNbzcO2',NULL,NULL,1,NULL,NULL),(6,2,'Dimas Organizer','organizer3@tiketin.demo','$2y$10$mHs001SoPyBOnB3i5KXkNuGXaoDhD.SqD22x5KEFIaH.y1kNbzcO2',NULL,NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-02 23:50:54
