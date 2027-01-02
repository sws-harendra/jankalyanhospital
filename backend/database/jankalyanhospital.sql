-- MySQL dump 10.13  Distrib 26.10.0, for macos26.7 (arm64)
--
-- Host: 127.0.0.1    Database: jankalyanhospital
-- ------------------------------------------------------
-- Server version	26.10.0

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
-- Table structure for table `appointment_enquiries`
--

DROP TABLE IF EXISTS `appointment_enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointment_enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `speciality_id` bigint unsigned DEFAULT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending_verification',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `appointment_enquiries_reference_code_unique` (`reference_code`),
  KEY `appointment_enquiries_doctor_id_foreign` (`doctor_id`),
  KEY `appointment_enquiries_speciality_id_foreign` (`speciality_id`),
  KEY `appointment_enquiries_mobile_number_index` (`mobile_number`),
  KEY `appointment_enquiries_preferred_date_index` (`preferred_date`),
  KEY `appointment_enquiries_status_index` (`status`),
  CONSTRAINT `appointment_enquiries_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `appointment_enquiries_speciality_id_foreign` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment_enquiries`
--

LOCK TABLES `appointment_enquiries` WRITE;
/*!40000 ALTER TABLE `appointment_enquiries` DISABLE KEYS */;
INSERT INTO `appointment_enquiries` VALUES (1,'JKEH-20261231-APRK','fsdfwsf','9798617029',NULL,1,2,'2026-12-31','Morning (09:00 AM - 12:00 PM)',NULL,'pending_verification',NULL,'127.0.0.1',NULL,'2026-12-30 20:46:01','2026-12-30 20:46:01');
/*!40000 ALTER TABLE `appointment_enquiries` ENABLE KEYS */;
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
INSERT INTO `cache` VALUES ('jan-kalyan-charitable-emergency-hospital-cache-356a192b7913b04c54574d18c28d46e6395428ab','i:1;',1798683421),('jan-kalyan-charitable-emergency-hospital-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer','i:1798683421;',1798683421),('jan-kalyan-charitable-emergency-hospital-cache-5c785c036466adea360111aa28563bfd556b5fba','i:1;',1798683300),('jan-kalyan-charitable-emergency-hospital-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1798683300;',1798683300),('jan-kalyan-charitable-emergency-hospital-cache-hospital_settings.current.v2','a:38:{s:2:\"id\";i:1;s:13:\"hospital_name\";s:40:\"Jan Kalyan Charitable Emergency Hospital\";s:10:\"trust_name\";s:34:\"Run By Jan Kalyan Charitable Trust\";s:7:\"tagline\";s:86:\"Compassionate Care, 24x7 Emergency Readiness, and Charitable Multi-Speciality Services\";s:9:\"logo_path\";s:15:\"images/logo.jpg\";s:15:\"emergency_phone\";s:22:\"+91 90000 00001 (Demo)\";s:13:\"primary_phone\";s:22:\"+91 90000 00002 (Demo)\";s:15:\"secondary_phone\";s:22:\"+91 90000 00003 (Demo)\";s:15:\"whatsapp_number\";s:13:\"+919000000002\";s:5:\"email\";s:26:\"info@jankalyanhospital.org\";s:7:\"address\";s:67:\"Hospital Campus Address (Update in Admin Panel -> Hospital Profile)\";s:4:\"city\";s:9:\"City Name\";s:5:\"state\";s:5:\"State\";s:7:\"pincode\";s:6:\"000000\";s:21:\"google_maps_embed_url\";N;s:16:\"google_maps_link\";s:23:\"https://maps.google.com\";s:19:\"opd_timings_summary\";s:52:\"Mon - Sat: 09:00 AM - 02:00 PM & 04:00 PM - 07:00 PM\";s:13:\"working_hours\";s:48:\"Emergency & Casualty: 24x7 Open | OPD: Mon - Sat\";s:10:\"hero_badge\";s:49:\"24x7 Emergency & Multi-Speciality Charitable Care\";s:12:\"hero_heading\";s:66:\"Your Health, Our Priority. Compassionate Care, Advanced Treatment.\";s:15:\"hero_subheading\";s:215:\"Jan Kalyan Charitable Emergency Hospital, run by Jan Kalyan Charitable Trust, delivers dependable emergency stabilization, experienced OPD consultations, and essential diagnostic services with transparency and care.\";s:10:\"hero_image\";s:28:\"seed/hospital_building_1.jpg\";s:13:\"about_summary\";s:246:\"Jan Kalyan Charitable Emergency Hospital is a community-focused healthcare institution established under Jan Kalyan Charitable Trust to make ethical medical consultations, 24x7 emergency care, and diagnostic facilities accessible and transparent.\";s:7:\"history\";s:325:\"Founded with a charitable mission by Jan Kalyan Charitable Trust, the hospital has been structured to bridge timely emergency care and dependable multi-speciality outpatient & inpatient services for families in the region.\n\n(Note: Hospital history and milestones can be updated directly from Admin Panel -> About Us Content.)\";s:7:\"mission\";s:145:\"To provide ethical, compassionate, and affordable emergency and multi-speciality healthcare to every patient with dignity and clinical integrity.\";s:6:\"vision\";s:137:\"To serve as a trusted community hospital recognized for 24x7 emergency readiness, transparent medical guidance, and patient-centred care.\";s:11:\"core_values\";s:162:\"[\"Compassionate Patient Care\", \"Ethical Medical Practice\", \"24x7 Emergency Readiness\", \"Transparent Consultation Information\", \"Clean & Hygienic Clinical Spaces\"]\";s:22:\"infrastructure_summary\";s:214:\"Our campus includes a 24x7 Emergency & Casualty Ward, Intensive Care Unit (ICU), Operation Theatre, Pathology & Diagnostic Laboratory, Digital X-Ray, Pharmacy, Outpatient Consultation Chambers, and Inpatient Wards.\";s:21:\"why_choose_us_summary\";s:157:\"We combine qualified medical professionals, clear OPD schedules, charitable trust values, and essential emergency & diagnostic infrastructure under one roof.\";s:14:\"certifications\";s:127:\"[\"Run by Registered Charitable Trust (Update registration details in Admin Panel)\", \"24x7 Emergency & Trauma Support Protocol\"]\";s:12:\"opd_fee_note\";s:108:\"Consultation fees and timings are subject to change. Please contact the hospital for the latest information.\";s:18:\"footer_description\";s:165:\"Jan Kalyan Charitable Emergency Hospital — Run By Jan Kalyan Charitable Trust. Providing 24x7 emergency care, specialist OPD consultations, and diagnostic support.\";s:12:\"facebook_url\";N;s:13:\"instagram_url\";N;s:11:\"youtube_url\";N;s:11:\"twitter_url\";N;s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683741),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.about','a:14:{s:2:\"id\";i:2;s:8:\"page_key\";s:5:\"about\";s:10:\"page_label\";s:8:\"About Us\";s:10:\"meta_title\";s:51:\"About Us | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:127:\"Learn about Jan Kalyan Charitable Emergency Hospital, our mission, vision, charitable trust values, and medical infrastructure.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:9:\"AboutPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683742),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.appointment','a:14:{s:2:\"id\";i:10;s:8:\"page_key\";s:11:\"appointment\";s:10:\"page_label\";s:19:\"Appointment Enquiry\";s:10:\"meta_title\";s:66:\"OPD Appointment Enquiry | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:107:\"Submit an OPD appointment enquiry with preferred doctor, speciality, date, and time for staff verification.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:14:\"MedicalWebPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683760),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.contact','a:14:{s:2:\"id\";i:9;s:8:\"page_key\";s:7:\"contact\";s:10:\"page_label\";s:10:\"Contact Us\";s:10:\"meta_title\";s:74:\"Contact Us & Emergency Helpline | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:102:\"Hospital address, 24x7 emergency phone number, OPD timings, WhatsApp, and online contact enquiry form.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:11:\"ContactPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683760),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.doctors','a:14:{s:2:\"id\";i:3;s:8:\"page_key\";s:7:\"doctors\";s:10:\"page_label\";s:17:\"Doctors Directory\";s:10:\"meta_title\";s:68:\"Our Doctors & Specialists | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:122:\"Browse specialist doctors, qualifications, OPD timings, and consultation fees at Jan Kalyan Charitable Emergency Hospital.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:14:\"MedicalWebPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683742),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.facilities','a:14:{s:2:\"id\";i:7;s:8:\"page_key\";s:10:\"facilities\";s:10:\"page_label\";s:19:\"Hospital Facilities\";s:10:\"meta_title\";s:79:\"Hospital Facilities & Infrastructure | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:114:\"Explore our hospital reception, ICU, emergency ward, operation theatre, laboratory, pharmacy, and inpatient rooms.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:14:\"MedicalWebPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683742),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.gallery','a:14:{s:2:\"id\";i:8;s:8:\"page_key\";s:7:\"gallery\";s:10:\"page_label\";s:13:\"Photo Gallery\";s:10:\"meta_title\";s:56:\"Photo Gallery | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:105:\"View photographs of Jan Kalyan Charitable Emergency Hospital campus, departments, and medical facilities.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:12:\"ImageGallery\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683760),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.home','a:14:{s:2:\"id\";i:1;s:8:\"page_key\";s:4:\"home\";s:10:\"page_label\";s:8:\"Homepage\";s:10:\"meta_title\";s:81:\"Jan Kalyan Charitable Emergency Hospital | 24x7 Emergency & Multi-Speciality Care\";s:16:\"meta_description\";s:163:\"Jan Kalyan Charitable Emergency Hospital, run by Jan Kalyan Charitable Trust. 24x7 emergency care, experienced doctors, OPD consultations, ICU, and diagnostic lab.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:8:\"Hospital\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683741),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.opd-charges','a:14:{s:2:\"id\";i:6;s:8:\"page_key\";s:11:\"opd-charges\";s:10:\"page_label\";s:18:\"OPD Charges & Fees\";s:10:\"meta_title\";s:74:\"OPD Charges & Consultation Fees | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:69:\"Check doctor-wise OPD consultation fees, timings, and available days.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:14:\"MedicalWebPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683742),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.services','a:14:{s:2:\"id\";i:5;s:8:\"page_key\";s:8:\"services\";s:10:\"page_label\";s:18:\"Services Directory\";s:10:\"meta_title\";s:74:\"Hospital Services & Diagnostics | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:113:\"24x7 Emergency, ICU, IPD, OPD, Pathology Lab, Digital X-Ray, Operation Theatre, Ambulance, and Pharmacy services.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:14:\"MedicalWebPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683742),('jan-kalyan-charitable-emergency-hospital-cache-seo_settings.v2.specialities','a:14:{s:2:\"id\";i:4;s:8:\"page_key\";s:12:\"specialities\";s:10:\"page_label\";s:22:\"Specialities Directory\";s:10:\"meta_title\";s:63:\"Medical Specialities | Jan Kalyan Charitable Emergency Hospital\";s:16:\"meta_description\";s:145:\"Explore multi-speciality medical departments including General Medicine, Surgery, Orthopaedics, Gynaecology, Paediatrics, and Emergency Medicine.\";s:13:\"meta_keywords\";N;s:13:\"canonical_url\";N;s:8:\"og_title\";N;s:14:\"og_description\";N;s:8:\"og_image\";N;s:16:\"robots_directive\";s:13:\"index, follow\";s:11:\"schema_type\";s:14:\"MedicalWebPage\";s:10:\"created_at\";s:19:\"2026-12-31 01:48:58\";s:10:\"updated_at\";s:19:\"2026-12-31 01:48:58\";}',1798683742);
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
-- Table structure for table `contact_enquiries`
--

DROP TABLE IF EXISTS `contact_enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_enquiries_mobile_number_index` (`mobile_number`),
  KEY `contact_enquiries_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_enquiries`
--

LOCK TABLES `contact_enquiries` WRITE;
/*!40000 ALTER TABLE `contact_enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_schedules`
--

DROP TABLE IF EXISTS `doctor_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned NOT NULL,
  `day_of_week` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_time` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `session_label` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_schedules_doctor_id_foreign` (`doctor_id`),
  KEY `doctor_schedules_day_of_week_index` (`day_of_week`),
  KEY `doctor_schedules_is_available_index` (`is_available`),
  CONSTRAINT `doctor_schedules_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_schedules`
--

LOCK TABLES `doctor_schedules` WRITE;
/*!40000 ALTER TABLE `doctor_schedules` DISABLE KEYS */;
INSERT INTO `doctor_schedules` VALUES (1,1,'Monday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,1,'Tuesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,1,'Wednesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,1,'Thursday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,1,'Friday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,1,'Saturday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,2,'Monday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,2,'Tuesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,2,'Wednesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,2,'Thursday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(11,2,'Friday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(12,2,'Saturday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(13,3,'Monday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(14,3,'Tuesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(15,3,'Wednesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(16,3,'Thursday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(17,3,'Friday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(18,3,'Saturday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(19,4,'Monday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(20,4,'Tuesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(21,4,'Wednesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(22,4,'Thursday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(23,4,'Friday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(24,4,'Saturday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(25,5,'Monday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(26,5,'Tuesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(27,5,'Wednesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(28,5,'Thursday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(29,5,'Friday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(30,5,'Saturday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(31,6,'Monday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(32,6,'Tuesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(33,6,'Wednesday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(34,6,'Thursday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(35,6,'Friday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(36,6,'Saturday','10:00 AM','02:00 PM','Morning OPD',1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `doctor_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_specialities`
--

DROP TABLE IF EXISTS `doctor_specialities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_specialities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned NOT NULL,
  `speciality_id` bigint unsigned NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctor_specialities_doctor_id_speciality_id_unique` (`doctor_id`,`speciality_id`),
  KEY `doctor_specialities_speciality_id_foreign` (`speciality_id`),
  CONSTRAINT `doctor_specialities_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `doctor_specialities_speciality_id_foreign` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_specialities`
--

LOCK TABLES `doctor_specialities` WRITE;
/*!40000 ALTER TABLE `doctor_specialities` DISABLE KEYS */;
INSERT INTO `doctor_specialities` VALUES (1,1,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,2,4,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,3,2,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,4,5,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,5,3,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,6,8,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `doctor_specialities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qualification` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience_years` smallint unsigned NOT NULL DEFAULT '0',
  `experience_label` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` longtext COLLATE utf8mb4_unicode_ci,
  `opd_fee` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consultation_type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OPD Consultation',
  `available_days` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opd_timing` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `languages` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_number` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctors_slug_unique` (`slug`),
  KEY `doctors_sort_order_index` (`sort_order`),
  KEY `doctors_is_featured_index` (`is_featured`),
  KEY `doctors_is_published_index` (`is_published`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctors`
--

LOCK TABLES `doctors` WRITE;
/*!40000 ALTER TABLE `doctors` DISABLE KEYS */;
INSERT INTO `doctors` VALUES (1,'Dr. Rajesh Kumar Sharma (Demo)','dr-rajesh-kumar-sharma-demo','MBBS, MD (General Medicine)','Senior Consultant Physician (Sample Profile)',15,'15+ Years (Demo)','seed/doctor_patient_1.jpg','Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.','₹200 (Demo)','General OPD','Mon - Sat','09:30 AM - 01:30 PM','Hindi, English',NULL,NULL,NULL,1,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'Dr. Priya Verma (Demo)','dr-priya-verma-demo','MBBS, MS (Obstetrics & Gynaecology)','Consultant Gynaecologist (Sample Profile)',11,'11+ Years (Demo)','seed/doctor_portrait_2.jpg','Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.','₹250 (Demo)','Specialist OPD','Mon - Sat','10:00 AM - 02:00 PM','Hindi, English',NULL,NULL,NULL,2,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'Dr. Amitabh Singh (Demo)','dr-amitabh-singh-demo','MBBS, MS (General Surgery)','Consultant Surgeon (Sample Profile)',14,'14+ Years (Demo)',NULL,'Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.','₹250 (Demo)','Surgical OPD','Mon - Sat','11:00 AM - 03:00 PM','Hindi, English',NULL,NULL,NULL,3,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'Dr. Neha Gupta (Demo)','dr-neha-gupta-demo','MBBS, MD (Paediatrics)','Consultant Paediatrician (Sample Profile)',9,'9+ Years (Demo)',NULL,'Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.','₹200 (Demo)','Paediatric OPD','Mon - Sat','10:00 AM - 01:00 PM','Hindi, English',NULL,NULL,NULL,4,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'Dr. Vikram Patel (Demo)','dr-vikram-patel-demo','MBBS, MS (Orthopaedics)','Orthopaedic & Trauma Specialist (Sample Profile)',12,'12+ Years (Demo)','seed/doctor_portrait_5.jpg','Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.','₹250 (Demo)','Orthopaedic OPD','Mon, Wed, Fri, Sat','04:00 PM - 07:00 PM','Hindi, English',NULL,NULL,NULL,5,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'Dr. Anjali Mishra (Demo)','dr-anjali-mishra-demo','MBBS, MEM (Emergency Medicine)','Emergency & Critical Care Officer (Sample Profile)',8,'8+ Years (Demo)','seed/doctor_portrait_6.jpg','Sample placeholder doctor biography for development preview. Replace with verified doctor credentials, medical registration number, and clinical background via Admin Panel -> Doctors Management.','24x7 Casualty','Emergency Triage','All Days (24x7 Roster)','24x7 Emergency Duty','Hindi, English',NULL,NULL,NULL,6,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `doctors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facilities`
--

DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Infrastructure',
  `short_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` longtext COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'building-2',
  `is_24x7` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `facilities_slug_unique` (`slug`),
  KEY `facilities_sort_order_index` (`sort_order`),
  KEY `facilities_is_published_index` (`is_published`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES (1,'Hospital Reception & Helpdesk','hospital-reception-helpdesk','Front Desk','Welcoming registration, OPD guidance, and enquiry counter.',NULL,'seed/hospital_reception_1.jpg','concierge-bell',1,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'Emergency & Casualty Ward','emergency-casualty-ward','Emergency Care','24x7 equipped casualty bay for immediate trauma and medical emergencies.',NULL,'seed/icu_ward_1.jpg','siren',1,2,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'Intensive Care Unit (ICU)','intensive-care-unit-icu','Critical Care','Dedicated critical care unit with bedside patient monitors and oxygen supply.',NULL,NULL,'activity',1,3,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'Operation Theatre','operation-theatre','Surgical Care','Sterile surgical suite supporting general and emergency surgical procedures.',NULL,'seed/operating_theatre_1.jpg','scissors',1,4,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'Pathology & Diagnostic Lab','pathology-diagnostic-lab','Diagnostics','Routine haematology, biochemistry, and clinical sample diagnostics.',NULL,'seed/diagnostic_lab_1.jpg','flask-conical',0,5,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'In-House Pharmacy','in-house-pharmacy','Support Services','Accessible pharmacy stocked with essential and emergency medications.',NULL,'seed/pharmacy_1.jpg','pill',1,6,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,'Ambulance Bay','ambulance-bay','Emergency Transport','Quick-response patient transport and emergency transfer ambulance.',NULL,'seed/ambulance_1.jpg','ambulance',1,7,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,'Patient Wards & Rooms','patient-wards-rooms','Inpatient Care','Clean, well-ventilated patient recovery beds and attentive nursing care.',NULL,'seed/patient_room_1.jpg','bed-double',1,8,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,'Patient Waiting Area','patient-waiting-area','Visitor Comfort','Comfortable seating and drinking water access for visiting families.',NULL,'seed/hospital_reception_1.jpg','armchair',1,9,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,'Campus Parking','campus-parking','Accessibility','Convenient parking space for patients, visitors, and emergency vehicles.',NULL,'seed/hospital_building_1.jpg','car',1,10,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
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
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_category_index` (`category`),
  KEY `faqs_sort_order_index` (`sort_order`),
  KEY `faqs_is_published_index` (`is_published`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'What are the OPD timings at Jan Kalyan Charitable Emergency Hospital?','OPD consultations generally operate Monday to Saturday during morning and evening sessions. Exact timings vary by specialist and are displayed on each doctor’s profile and the OPD Charges page.','OPD',1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'Is 24x7 emergency service available?','Yes. Our Emergency & Casualty Ward operates 24 hours a day, 7 days a week, including Sundays and public holidays.','Emergency',2,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'How can I submit an OPD appointment enquiry?','You can submit an enquiry through our Appointment Enquiry page or call our primary OPD desk. Please note that submitted enquiries are verified and confirmed by hospital reception staff via phone.','Appointments',3,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'Where can I check doctor consultation charges?','Indicative OPD consultation fees are published on our OPD Charges & Timings page and on individual doctor profiles. Fees are subject to change; please confirm at the reception desk.','Charges',4,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'Which medical specialities are available at the hospital?','Departments include General Medicine, General Surgery, Orthopaedics, Gynaecology, Paediatrics, Cardiology, Neurology, Emergency Medicine, and allied diagnostic & support services.','Specialities',5,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'How can I contact the hospital helpdesk?','You can call our 24x7 emergency or OPD phone numbers, visit our Contact Us page, or send a message directly via the online enquiry form.','Contact',6,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `galleries_category_index` (`category`),
  KEY `galleries_sort_order_index` (`sort_order`),
  KEY `galleries_is_featured_index` (`is_featured`),
  KEY `galleries_is_published_index` (`is_published`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Critical Care & ICU Monitoring Bay','Medical Facilities','seed/icu_ward_1.jpg','Critical Care & ICU Monitoring Bay - Jan Kalyan Charitable Emergency Hospital','Critical Care & ICU Monitoring Bay',1,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'Modern Sterile Operation Theatre','Medical Facilities','seed/operating_theatre_1.jpg','Modern Sterile Operation Theatre - Jan Kalyan Charitable Emergency Hospital','Modern Sterile Operation Theatre',2,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'Hospital Reception & Patient Lounge','Hospital Building','seed/hospital_reception_1.jpg','Hospital Reception & Patient Lounge - Jan Kalyan Charitable Emergency Hospital','Hospital Reception & Patient Lounge',3,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'Inpatient Ward & Recovery Room','Hospital Rooms','seed/patient_room_1.jpg','Inpatient Ward & Recovery Room - Jan Kalyan Charitable Emergency Hospital','Inpatient Ward & Recovery Room',4,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'Pathology & Diagnostic Laboratory','Departments','seed/diagnostic_lab_1.jpg','Pathology & Diagnostic Laboratory - Jan Kalyan Charitable Emergency Hospital','Pathology & Diagnostic Laboratory',5,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'Digital X-Ray & Radiology Suite','Medical Facilities','seed/radiology_xray_1.jpg','Digital X-Ray & Radiology Suite - Jan Kalyan Charitable Emergency Hospital','Digital X-Ray & Radiology Suite',6,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,'Hospital In-House Pharmacy','Medical Facilities','seed/pharmacy_1.jpg','Hospital In-House Pharmacy - Jan Kalyan Charitable Emergency Hospital','Hospital In-House Pharmacy',7,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,'24x7 Emergency Ambulance Service','Medical Facilities','seed/ambulance_1.jpg','24x7 Emergency Ambulance Service - Jan Kalyan Charitable Emergency Hospital','24x7 Emergency Ambulance Service',8,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,'Hospital Campus & Entrance','Hospital Building','seed/hospital_building_1.jpg','Hospital Campus & Entrance - Jan Kalyan Charitable Emergency Hospital','Hospital Campus & Entrance',9,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,'OPD Doctor Consultation','Doctors','seed/doctor_patient_1.jpg','OPD Doctor Consultation - Jan Kalyan Charitable Emergency Hospital','OPD Doctor Consultation',10,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `homepage_sections`
--

DROP TABLE IF EXISTS `homepage_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `homepage_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_button_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_button_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_button_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_button_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `extra_data` json DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `homepage_sections_section_key_unique` (`section_key`),
  KEY `homepage_sections_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `homepage_sections`
--

LOCK TABLES `homepage_sections` WRITE;
/*!40000 ALTER TABLE `homepage_sections` DISABLE KEYS */;
INSERT INTO `homepage_sections` VALUES (1,'hero','24x7 Emergency & Multi-Speciality Care','Your Health, Our Priority. Compassionate Care, Advanced Treatment.','Jan Kalyan Charitable Emergency Hospital','Run by Jan Kalyan Charitable Trust — providing round-the-clock emergency response, specialist OPD consultations, ICU support, and reliable diagnostics.','seed/hospital_building_1.jpg','Appointment Enquiry',NULL,'Explore Services',NULL,NULL,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'about','About Our Hospital','Ethical & Compassionate Care Under Jan Kalyan Charitable Trust','Community-Centred Multi-Speciality Hospital','We focus on timely emergency intervention, attentive doctor consultations, clean inpatient wards, and transparent healthcare guidance for every family.','seed/hospital_reception_1.jpg',NULL,NULL,NULL,NULL,NULL,2,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'specialities','Medical Departments','Our Medical Specialities','Dedicated clinical departments led by qualified specialists.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,3,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'doctors','Our Medical Team','Meet Our Experienced Doctors (Sample Demo Profiles)','Update doctor profiles, qualifications, OPD schedules, and fees anytime from the Admin Panel.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,4,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'services','Clinical & Diagnostic Services','Our Healthcare Services','Emergency, OPD, IPD, ICU, Operation Theatre, Diagnostic Lab, and Pharmacy.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'opd_charges','Transparent OPD Information','OPD Charges & Consultation Fees','Indicative sample fee structure (configurable from Admin Panel).',NULL,NULL,NULL,NULL,NULL,NULL,NULL,6,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,'facilities','Hospital Infrastructure','Hospital Facilities & Infrastructure','Designed for rapid emergency care, hygiene, and patient comfort.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,7,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,'why_choose_us','Why Choose Us','Trusted Care with Charitable Trust Values','Focused on clinical safety, patient dignity, and clear communication.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,'testimonials','Patient Feedback','Patient Testimonials (Sample Demo)','Sample placeholder reviews for layout demonstration — manage real approved reviews in Admin Panel.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,'gallery','Hospital Campus','Photo Gallery','Explore our hospital departments, ICU, pharmacy, ambulance, and facilities.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,10,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(11,'faq','Helpful Information','Frequently Asked Questions','Common questions regarding OPD timings, emergency support, and appointments.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(12,'cta','24x7 Medical Assistance','Need Medical Assistance? Contact Our Hospital Today.',NULL,'Call our 24x7 emergency desk or submit an OPD appointment enquiry for verification by our reception team.',NULL,NULL,NULL,NULL,NULL,NULL,12,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `homepage_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hospital_settings`
--

DROP TABLE IF EXISTS `hospital_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hospital_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hospital_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `trust_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secondary_phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_number` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_maps_embed_url` text COLLATE utf8mb4_unicode_ci,
  `google_maps_link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opd_timings_summary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `working_hours` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_badge` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subheading` text COLLATE utf8mb4_unicode_ci,
  `hero_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_summary` text COLLATE utf8mb4_unicode_ci,
  `history` longtext COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `core_values` json DEFAULT NULL,
  `infrastructure_summary` text COLLATE utf8mb4_unicode_ci,
  `why_choose_us_summary` text COLLATE utf8mb4_unicode_ci,
  `certifications` json DEFAULT NULL,
  `opd_fee_note` text COLLATE utf8mb4_unicode_ci,
  `footer_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hospital_settings`
--

LOCK TABLES `hospital_settings` WRITE;
/*!40000 ALTER TABLE `hospital_settings` DISABLE KEYS */;
INSERT INTO `hospital_settings` VALUES (1,'Jan Kalyan Charitable Emergency Hospital','Run By Jan Kalyan Charitable Trust','Compassionate Care, 24x7 Emergency Readiness, and Charitable Multi-Speciality Services','images/logo.jpg','+91 90000 00001 (Demo)','+91 90000 00002 (Demo)','+91 90000 00003 (Demo)','+919000000002','info@jankalyanhospital.org','Hospital Campus Address (Update in Admin Panel -> Hospital Profile)','City Name','State','000000',NULL,'https://maps.google.com','Mon - Sat: 09:00 AM - 02:00 PM & 04:00 PM - 07:00 PM','Emergency & Casualty: 24x7 Open | OPD: Mon - Sat','24x7 Emergency & Multi-Speciality Charitable Care','Your Health, Our Priority. Compassionate Care, Advanced Treatment.','Jan Kalyan Charitable Emergency Hospital, run by Jan Kalyan Charitable Trust, delivers dependable emergency stabilization, experienced OPD consultations, and essential diagnostic services with transparency and care.','seed/hospital_building_1.jpg','Jan Kalyan Charitable Emergency Hospital is a community-focused healthcare institution established under Jan Kalyan Charitable Trust to make ethical medical consultations, 24x7 emergency care, and diagnostic facilities accessible and transparent.','Founded with a charitable mission by Jan Kalyan Charitable Trust, the hospital has been structured to bridge timely emergency care and dependable multi-speciality outpatient & inpatient services for families in the region.\n\n(Note: Hospital history and milestones can be updated directly from Admin Panel -> About Us Content.)','To provide ethical, compassionate, and affordable emergency and multi-speciality healthcare to every patient with dignity and clinical integrity.','To serve as a trusted community hospital recognized for 24x7 emergency readiness, transparent medical guidance, and patient-centred care.','[\"Compassionate Patient Care\", \"Ethical Medical Practice\", \"24x7 Emergency Readiness\", \"Transparent Consultation Information\", \"Clean & Hygienic Clinical Spaces\"]','Our campus includes a 24x7 Emergency & Casualty Ward, Intensive Care Unit (ICU), Operation Theatre, Pathology & Diagnostic Laboratory, Digital X-Ray, Pharmacy, Outpatient Consultation Chambers, and Inpatient Wards.','We combine qualified medical professionals, clear OPD schedules, charitable trust values, and essential emergency & diagnostic infrastructure under one roof.','[\"Run by Registered Charitable Trust (Update registration details in Admin Panel)\", \"24x7 Emergency & Trauma Support Protocol\"]','Consultation fees and timings are subject to change. Please contact the hospital for the latest information.','Jan Kalyan Charitable Emergency Hospital — Run By Jan Kalyan Charitable Trust. Providing 24x7 emergency care, specialist OPD consultations, and diagnostic support.',NULL,NULL,NULL,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `hospital_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hospital_statistics`
--

DROP TABLE IF EXISTS `hospital_statistics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hospital_statistics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value_text` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activity',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hospital_statistics_sort_order_index` (`sort_order`),
  KEY `hospital_statistics_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hospital_statistics`
--

LOCK TABLES `hospital_statistics` WRITE;
/*!40000 ALTER TABLE `hospital_statistics` DISABLE KEYS */;
INSERT INTO `hospital_statistics` VALUES (1,'Specialist Doctors','15+ (Demo)','user-round-check','Configurable in Admin',1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'Medical Specialities','14 (Demo)','stethoscope','Multi-speciality OPD',2,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'Emergency Care','24x7','siren','Round-the-clock desk',3,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'Hospital Beds','50+ (Demo)','bed-double','ICU & Inpatient Wards',4,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'Departments','10+ (Demo)','building-2','Clinical & Diagnostics',5,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'Patient Support','OPD & IPD','heart-handshake','Charitable Trust Care',6,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `hospital_statistics` ENABLE KEYS */;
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
  `attempts` smallint unsigned NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_add_role_to_users_table',1),(5,'2026_01_01_000002_create_hospital_settings_table',1),(6,'2026_01_01_000003_create_homepage_sections_table',1),(7,'2026_01_01_000004_create_hospital_statistics_table',1),(8,'2026_01_01_000005_create_specialities_table',1),(9,'2026_01_01_000006_create_doctors_table',1),(10,'2026_01_01_000007_create_doctor_specialities_table',1),(11,'2026_01_01_000008_create_services_table',1),(12,'2026_01_01_000009_create_opd_charges_table',1),(13,'2026_01_01_000010_create_doctor_schedules_table',1),(14,'2026_01_01_000011_create_facilities_table',1),(15,'2026_01_01_000012_create_galleries_table',1),(16,'2026_01_01_000013_create_testimonials_table',1),(17,'2026_01_01_000014_create_faqs_table',1),(18,'2026_01_01_000015_create_contact_enquiries_table',1),(19,'2026_01_01_000016_create_appointment_enquiries_table',1),(20,'2026_01_01_000017_create_seo_settings_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `opd_charges`
--

DROP TABLE IF EXISTS `opd_charges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opd_charges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `speciality_id` bigint unsigned DEFAULT NULL,
  `doctor_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `speciality_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `consultation_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General OPD',
  `opd_charges` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `available_days` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `consultation_timing` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `opd_charges_doctor_id_foreign` (`doctor_id`),
  KEY `opd_charges_speciality_id_foreign` (`speciality_id`),
  KEY `opd_charges_sort_order_index` (`sort_order`),
  KEY `opd_charges_is_published_index` (`is_published`),
  CONSTRAINT `opd_charges_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `opd_charges_speciality_id_foreign` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `opd_charges`
--

LOCK TABLES `opd_charges` WRITE;
/*!40000 ALTER TABLE `opd_charges` DISABLE KEYS */;
INSERT INTO `opd_charges` VALUES (1,1,1,'Dr. Rajesh Kumar Sharma (Demo)','General Medicine','General OPD','₹200 (Demo)','Mon - Sat','09:30 AM - 01:30 PM',NULL,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,2,4,'Dr. Priya Verma (Demo)','Gynaecology','Specialist OPD','₹250 (Demo)','Mon - Sat','10:00 AM - 02:00 PM',NULL,2,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,3,2,'Dr. Amitabh Singh (Demo)','General Surgery','Surgical OPD','₹250 (Demo)','Mon - Sat','11:00 AM - 03:00 PM',NULL,3,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,4,5,'Dr. Neha Gupta (Demo)','Paediatrics','Paediatric OPD','₹200 (Demo)','Mon - Sat','10:00 AM - 01:00 PM',NULL,4,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,5,3,'Dr. Vikram Patel (Demo)','Orthopaedics','Orthopaedic OPD','₹250 (Demo)','Mon, Wed, Fri, Sat','04:00 PM - 07:00 PM',NULL,5,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,6,8,'Dr. Anjali Mishra (Demo)','Emergency Medicine','Emergency Triage','24x7 Casualty','All Days (24x7 Roster)','24x7 Emergency Duty',NULL,6,1,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `opd_charges` ENABLE KEYS */;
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
-- Table structure for table `seo_settings`
--

DROP TABLE IF EXISTS `seo_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seo_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots_directive` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'index, follow',
  `schema_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MedicalWebPage',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seo_settings_page_key_unique` (`page_key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seo_settings`
--

LOCK TABLES `seo_settings` WRITE;
/*!40000 ALTER TABLE `seo_settings` DISABLE KEYS */;
INSERT INTO `seo_settings` VALUES (1,'home','Homepage','Jan Kalyan Charitable Emergency Hospital | 24x7 Emergency & Multi-Speciality Care','Jan Kalyan Charitable Emergency Hospital, run by Jan Kalyan Charitable Trust. 24x7 emergency care, experienced doctors, OPD consultations, ICU, and diagnostic lab.',NULL,NULL,NULL,NULL,NULL,'index, follow','Hospital','2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'about','About Us','About Us | Jan Kalyan Charitable Emergency Hospital','Learn about Jan Kalyan Charitable Emergency Hospital, our mission, vision, charitable trust values, and medical infrastructure.',NULL,NULL,NULL,NULL,NULL,'index, follow','AboutPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'doctors','Doctors Directory','Our Doctors & Specialists | Jan Kalyan Charitable Emergency Hospital','Browse specialist doctors, qualifications, OPD timings, and consultation fees at Jan Kalyan Charitable Emergency Hospital.',NULL,NULL,NULL,NULL,NULL,'index, follow','MedicalWebPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'specialities','Specialities Directory','Medical Specialities | Jan Kalyan Charitable Emergency Hospital','Explore multi-speciality medical departments including General Medicine, Surgery, Orthopaedics, Gynaecology, Paediatrics, and Emergency Medicine.',NULL,NULL,NULL,NULL,NULL,'index, follow','MedicalWebPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'services','Services Directory','Hospital Services & Diagnostics | Jan Kalyan Charitable Emergency Hospital','24x7 Emergency, ICU, IPD, OPD, Pathology Lab, Digital X-Ray, Operation Theatre, Ambulance, and Pharmacy services.',NULL,NULL,NULL,NULL,NULL,'index, follow','MedicalWebPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'opd-charges','OPD Charges & Fees','OPD Charges & Consultation Fees | Jan Kalyan Charitable Emergency Hospital','Check doctor-wise OPD consultation fees, timings, and available days.',NULL,NULL,NULL,NULL,NULL,'index, follow','MedicalWebPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,'facilities','Hospital Facilities','Hospital Facilities & Infrastructure | Jan Kalyan Charitable Emergency Hospital','Explore our hospital reception, ICU, emergency ward, operation theatre, laboratory, pharmacy, and inpatient rooms.',NULL,NULL,NULL,NULL,NULL,'index, follow','MedicalWebPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,'gallery','Photo Gallery','Photo Gallery | Jan Kalyan Charitable Emergency Hospital','View photographs of Jan Kalyan Charitable Emergency Hospital campus, departments, and medical facilities.',NULL,NULL,NULL,NULL,NULL,'index, follow','ImageGallery','2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,'contact','Contact Us','Contact Us & Emergency Helpline | Jan Kalyan Charitable Emergency Hospital','Hospital address, 24x7 emergency phone number, OPD timings, WhatsApp, and online contact enquiry form.',NULL,NULL,NULL,NULL,NULL,'index, follow','ContactPage','2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,'appointment','Appointment Enquiry','OPD Appointment Enquiry | Jan Kalyan Charitable Emergency Hospital','Submit an OPD appointment enquiry with preferred doctor, speciality, date, and time for staff verification.',NULL,NULL,NULL,NULL,NULL,'index, follow','MedicalWebPage','2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `seo_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `speciality_id` bigint unsigned DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` longtext COLLATE utf8mb4_unicode_ci,
  `benefits` json DEFAULT NULL,
  `icon_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'heart-pulse',
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_emergency_24x7` tinyint(1) NOT NULL DEFAULT '0',
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_speciality_id_foreign` (`speciality_id`),
  KEY `services_is_emergency_24x7_index` (`is_emergency_24x7`),
  KEY `services_sort_order_index` (`sort_order`),
  KEY `services_is_featured_index` (`is_featured`),
  KEY `services_is_published_index` (`is_published`),
  CONSTRAINT `services_speciality_id_foreign` FOREIGN KEY (`speciality_id`) REFERENCES `specialities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,8,'24x7 Emergency & Trauma Services','24x7-emergency-services','Immediate round-the-clock emergency stabilization, trauma care, and casualty medical support.','Immediate round-the-clock emergency stabilization, trauma care, and casualty medical support.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','siren','seed/ambulance_1.jpg',1,NULL,NULL,1,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,1,'OPD Consultation','opd-consultation','Scheduled outpatient specialist consultations across general medicine, surgery, paediatrics, and gynaecology.','Scheduled outpatient specialist consultations across general medicine, surgery, paediatrics, and gynaecology.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','stethoscope','seed/doctor_patient_1.jpg',0,NULL,NULL,2,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,8,'ICU & Critical Care Services','icu-services','Continuous patient monitoring, oxygen therapy, and critical care nursing support.','Continuous patient monitoring, oxygen therapy, and critical care nursing support.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','activity','seed/icu_ward_1.jpg',1,NULL,NULL,3,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,1,'IPD & Inpatient Wards','ipd-services','Clean general and semi-private inpatient rooms with round-the-clock nursing attention.','Clean general and semi-private inpatient rooms with round-the-clock nursing attention.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','bed-double','seed/patient_room_1.jpg',1,NULL,NULL,4,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,1,'Pathology & Diagnostic Laboratory','pathology-laboratory','Reliable blood, urine, biochemistry, and routine diagnostic testing with timely reports.','Reliable blood, urine, biochemistry, and routine diagnostic testing with timely reports.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','flask-conical','seed/diagnostic_lab_1.jpg',0,NULL,NULL,5,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,3,'Digital X-Ray & Radiology','digital-x-ray-radiology','Digital X-ray and diagnostic imaging to assist accurate orthopaedic and medical diagnosis.','Digital X-ray and diagnostic imaging to assist accurate orthopaedic and medical diagnosis.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','scan','seed/radiology_xray_1.jpg',0,NULL,NULL,6,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,2,'Operation Theatre & General Surgery','operation-theatre-general-surgery','Equipped surgical theatre adhering to sterile infection-control protocols.','Equipped surgical theatre adhering to sterile infection-control protocols.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','scissors','seed/operating_theatre_1.jpg',1,NULL,NULL,7,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,8,'24x7 Ambulance Services','ambulance-services','Prompt emergency patient transport and hospital transfer coordination.','Prompt emergency patient transport and hospital transfer coordination.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','ambulance','seed/ambulance_1.jpg',1,NULL,NULL,8,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,NULL,'Hospital Pharmacy','pharmacy','In-house pharmacy stocking essential emergency and prescribed medicines.','In-house pharmacy stocking essential emergency and prescribed medicines.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','pill','seed/pharmacy_1.jpg',1,NULL,NULL,9,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,4,'Maternity & Antenatal Care','maternity-services','Supportive antenatal monitoring, delivery care, and postnatal guidance.','Supportive antenatal monitoring, delivery care, and postnatal guidance.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','baby','seed/patient_room_1.jpg',0,NULL,NULL,10,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(11,6,'Ultrasound & ECG Diagnostics','ultrasound-and-ecg','Routine ECG screening and diagnostic ultrasound assessments.','Routine ECG screening and diagnostic ultrasound assessments.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','heart-pulse',NULL,0,NULL,NULL,11,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(12,1,'Preventive Health Checkups','preventive-health-checkups','Periodic health screening packages for early detection and wellness monitoring.','Periodic health screening packages for early detection and wellness monitoring.\n\nFor timings, availability, or emergency coordination, please contact the Jan Kalyan Charitable Emergency Hospital reception desk.','[\"Trained medical & nursing supervision\", \"Clean and hygienic clinical protocols\", \"Transparent guidance from reception desk\", \"Coordinated specialist follow-up\"]','clipboard-check','seed/pharmacy_1.jpg',0,NULL,NULL,12,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('1OeIPVCV6i6L1nNYRcoefFNqTvzbhXX2S5zsVfCX',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJNQmpmOExENDEyYjBzeVNLTkdVcWkzNWZub3RZU09aTjhwZ21UMEZqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960),('2GaO84ZBef2PgX5raD74hw7CXGpkdPMIZa4dpHUu',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJHWkkwU04zVXJSSHNsa3l4V2VVYnplOGV5RlJ3dEdxOWJhUEQweTAwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zZXJ2aWNlcyIsInJvdXRlIjoic2VydmljZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681960),('72pi76NVtLR5Rt5YasylyIGO9LtB3ICeyCOqfa5T',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJ1bU0zYzd3YzY1aXRmdmZ2OWw1aFhsMGRmaVBUckVtcW9qbGZxV3MwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9nYWxsZXJ5Iiwicm91dGUiOiJnYWxsZXJ5In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681943),('9BzuiKi64ammYQcW9cEY2gWKBryplIPjhT0zPADh',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJ0Y2N5NUVTbVFRb0s4cXRYbHlYTVoyNlE0dzZ1b3VTS0ZEcXY3Q0ZrIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hYm91dC11cyIsInJvdXRlIjoiYWJvdXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681960),('aJNypxiWgAvZKVLuew7MHWf7TQDRrUCaMzZqfjK7',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJrR24xanpjbjFGUldqQnVSbExYVG9HRjlVNVdNWXNwWEREZzZWd2lzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9vcGQtY2hhcmdlcyIsInJvdXRlIjoib3BkLWNoYXJnZXMifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681960),('alaCw8z9TLcb0GpBSor0ajNkWPcnWwCycRwzUATV',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJudU9VcmxWZFg3d3ZmbVpzeEJuY1k2RzZ3dFNhN3JIOW5xM1J1aDBjIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zZXJ2aWNlcyIsInJvdXRlIjoic2VydmljZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681942),('AOJTOGpZnAtJnlEqbxUsxqvUaxWsbXixUCrzpmrI',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJjWUVvdVZtbUZlbzZmMGl4UHpIcHNiOGtTM1lXQzNqMXJDYkZadm9tIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mYWNpbGl0aWVzIiwicm91dGUiOiJmYWNpbGl0aWVzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960),('dCHNmxgmc12Ub4qn86Rlhdpe0iJoft8uhN7mPswl',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJoTFRSWUE1OXJTVnQ0cFFZTVNqUGJlS2UxWVNUZGtRSDM3R3JnSFFsIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mYWNpbGl0aWVzIiwicm91dGUiOiJmYWNpbGl0aWVzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681942),('dKMpAIPHuCXCQsVmlssvujlDgKyyu6sxF13tkxvS',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJjelVXUm1Db3hWanJqZXJRelVsemlhUjNuNXlFdkNCQ0ptTzhTQWxnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681912),('fr0tItz5db5TFARiau8QehwTfs1Svs2asFfRe2Ys',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJ5dUZCc0FxVGZHUWhvc2pPSjA1aUtxZWtOZDlCTWQ0Z01pMXN3NmFlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960),('fzy2Rb9Zl9gaomyRpG2wvwdF2v4ntBVnrzRqefdo',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJaZ01NMHlTRjFBbFg5b3JRaUxVSnVsZzYzd01HY3o3Qm9DODR3eGI3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zZXJ2aWNlc1wvMjR4Ny1lbWVyZ2VuY3ktc2VydmljZXMiLCJyb3V0ZSI6InNlcnZpY2VzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681960),('Hdd3b04YYL3pll2Oi2DTGw02U2bcJAWTPB30cqb3',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJhVUtwMnRZRE1OMEhTSVg0dWNqYkRsbUdZZFdZTHJUUlRpTHFsUEpUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hcHBvaW50bWVudC1lbnF1aXJ5Iiwicm91dGUiOiJhcHBvaW50bWVudC5jcmVhdGUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681960),('ihQc2dkJzRCzzZRv5u7ZdfVysy78dRmxEFj3eLX0',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Safari/605.1.15','eyJfdG9rZW4iOiI1TEI0TDg3dklldnVBN1hHWEVaMHBKeDR3Z05IMHJmU2RzMXFBd2x1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798683209),('Nen23ZJUFIXfXEHAERSQ5LWucQyxfVzbQe63pWu5',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiIxUkNyc0NnZHBFSllxd0w1N2J0MDNXeTN3WVlkZlFvWnlva1daVlVuIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681942),('o7dv6frQEC3joU4kWEBj9Lv9tQ8q8BgHK68GdnXi',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJNQU1TejhPdjVDalRkdXE1OUJISFJxQzNac2d3dmk5cWwyS1lUbGZEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kb2N0b3JzIiwicm91dGUiOiJkb2N0b3JzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960),('OIscAuhfVN53a2dIKKsDv6oSPRSsWLcXYSJQGTJd',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJuZTBrcnFYMDZZdlhUZnlpZUZRMm5tZWRLalhYS01iZ2dDSno0a29SIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zcGVjaWFsaXRpZXNcL2dlbmVyYWwtbWVkaWNpbmUiLCJyb3V0ZSI6InNwZWNpYWxpdGllcy5zaG93In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960),('P95MoaRQRBcT3HKEdMtC1G7xQ1k8ZLPTYgcRvqtS',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiI3VHA5NVlCUTZuVldrWk5ITm5qRVVLSk5zZ243RGttbkM3SmNHQXBhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zcGVjaWFsaXRpZXMiLCJyb3V0ZSI6InNwZWNpYWxpdGllcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1798681960),('r8q40Jjs3cs5IZ7AWkkre3kC6IjraxwKmr9mUdZP',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJUaTR2WElGeVY5WWw0TWt2Y3NzNW8zWnZJME1IQzdBcm10WU5Xb3g5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kb2N0b3JzXC9kci1yYWplc2gta3VtYXItc2hhcm1hLWRlbW8iLCJyb3V0ZSI6ImRvY3RvcnMuc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1798681960),('re1C8NNLMA7lopugiitE0DMnXp9MVaWAD2pdxNY7',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJjSkpiM0g0SzR6dThXSXg5Q09SOUt3ZGdxeEhBSzcybGVWNnE3UUtmIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9vcGQtY2hhcmdlcyIsInJvdXRlIjoib3BkLWNoYXJnZXMifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681942),('SuAzzQZPDntA2Y47jUEGVdMEsToSjmy3WzQ1XLiX',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJXM1NwemZuaGNjRnp1aTNCOWhrT1poY2FxV2h5bDQ1WGNyTG9ZTjZVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zcGVjaWFsaXRpZXMiLCJyb3V0ZSI6InNwZWNpYWxpdGllcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1798681942),('T6r96OhzkOK1hOWnIwxelvD2e4jh3oM7Ezk18ETH',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiI4ak5rc0pDZXlhcGRKTWtzYUdwMGU5ektiVmkzNUdHT3I0UmpQY3pzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9jb250YWN0LXVzIiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960),('tslVhuRY8yPfanqiR3U6VUczpMMUifHNo8NrK216',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJQNTV6U01Hazk4WG92SEpJNVluOWpWZVE3SEdnWk1rbjFiVDdGWmI2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hYm91dC11cyIsInJvdXRlIjoiYWJvdXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1798681942),('u1G46vG2FkSM4kzY8PFW27lC6ntCizHyopizGKiM',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJSaVZGSmpTRGtCVTVBeVZuTjdvUlpsYm9PYzl2NEVXSkgzUW81UXgzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kb2N0b3JzIiwicm91dGUiOiJkb2N0b3JzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681942),('UhNaygzZdC4eIpGXU5q2FHFQooxZ9AP66NYErmar',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJHd2ZBWFRvWTVXWGc2SFRaaVdrOTh0Y09PRFFpRzg0RjFNcjc1MjRLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zaXRlbWFwLnhtbCIsInJvdXRlIjoic2l0ZW1hcCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1798681960),('vSQp0iqGVvtYiOmq5c3iop4zmJ0RA3M5kPbPxCXd',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ5dEZMdHZSM0dydU4xWHJHaEZpTlJabXBZMmQ1bU1CV3ZyV3FhcDJ1IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9zZXR0aW5ncz90YWI9cHJvZmlsZSIsInJvdXRlIjoiYWRtaW4uc2V0dGluZ3MuZWRpdCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI5ODU4ZDA2ZDA5MThlNWVmNWM0MGUwNjIzZjZiY2M2NmM3OWRkM2VkOTY5MWQ5YWZiYmI2MTRjZDAxZGI1NmMwIn0=',1798683533),('zxVdnAqjJtfSO9IUpCpN0Y99BwM3kXaM6esdejD9',NULL,'127.0.0.1','Python-urllib/3.9','eyJfdG9rZW4iOiJkQWpzN0twN2VLaGR3dFhTb0g0VU9ab01hellFQkUxb29uVTFwdlhWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9nYWxsZXJ5Iiwicm91dGUiOiJnYWxsZXJ5In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798681960);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specialities`
--

DROP TABLE IF EXISTS `specialities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specialities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` longtext COLLATE utf8mb4_unicode_ci,
  `icon_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stethoscope',
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conditions_treated` json DEFAULT NULL,
  `procedures_offered` json DEFAULT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `specialities_slug_unique` (`slug`),
  KEY `specialities_sort_order_index` (`sort_order`),
  KEY `specialities_is_featured_index` (`is_featured`),
  KEY `specialities_is_published_index` (`is_published`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specialities`
--

LOCK TABLES `specialities` WRITE;
/*!40000 ALTER TABLE `specialities` DISABLE KEYS */;
INSERT INTO `specialities` VALUES (1,'General Medicine','general-medicine','Comprehensive primary & internal medicine care for acute fevers, chronic conditions, diabetes, and hypertension.','Comprehensive primary & internal medicine care for acute fevers, chronic conditions, diabetes, and hypertension.\n\nOur General Medicine department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','stethoscope',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,1,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'General Surgery','general-surgery','Safe surgical evaluation and operative care for abdominal, soft-tissue, and emergency surgical conditions.','Safe surgical evaluation and operative care for abdominal, soft-tissue, and emergency surgical conditions.\n\nOur General Surgery department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','scissors',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,2,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'Orthopaedics','orthopaedics','Fracture trauma care, joint pain management, bone injuries, and orthopaedic rehabilitation.','Fracture trauma care, joint pain management, bone injuries, and orthopaedic rehabilitation.\n\nOur Orthopaedics department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','bone',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,3,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(4,'Gynaecology','gynaecology','Women’s health, antenatal consultations, maternity support, and gynaecological care.','Women’s health, antenatal consultations, maternity support, and gynaecological care.\n\nOur Gynaecology department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','baby',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,4,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(5,'Paediatrics','paediatrics','Dedicated medical care for infants, children, and adolescents including growth and immunization guidance.','Dedicated medical care for infants, children, and adolescents including growth and immunization guidance.\n\nOur Paediatrics department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','smile',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,5,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(6,'Cardiology','cardiology','Cardiac evaluation, blood pressure & ECG screening, and chest pain assessment.','Cardiac evaluation, blood pressure & ECG screening, and chest pain assessment.\n\nOur Cardiology department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','heart-pulse',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,6,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(7,'Neurology','neurology','Consultation for headaches, stroke stabilization, seizures, and neurological disorders.','Consultation for headaches, stroke stabilization, seizures, and neurological disorders.\n\nOur Neurology department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','brain',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,7,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(8,'Emergency Medicine','emergency-medicine','24x7 rapid emergency triage, trauma stabilization, accident care, and critical resuscitation.','24x7 rapid emergency triage, trauma stabilization, accident care, and critical resuscitation.\n\nOur Emergency Medicine department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','siren',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,8,1,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(9,'Dermatology','dermatology','Diagnosis and management of skin, hair, and nail conditions.','Diagnosis and management of skin, hair, and nail conditions.\n\nOur Dermatology department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','sparkles',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,9,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(10,'ENT','ent','Ear, nose, throat, sinus, and hearing-related outpatient consultations.','Ear, nose, throat, sinus, and hearing-related outpatient consultations.\n\nOur ENT department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','ear',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,10,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(11,'Ophthalmology','ophthalmology','Comprehensive eye examination, vision screening, and ocular care.','Comprehensive eye examination, vision screening, and ocular care.\n\nOur Ophthalmology department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','eye',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,11,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(12,'Urology','urology','Kidney stone, urinary tract, and urological consultation services.','Kidney stone, urinary tract, and urological consultation services.\n\nOur Urology department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','droplets',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,12,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(13,'Dentistry','dentistry','Oral health checkups, dental hygiene, and preventive dental care.','Oral health checkups, dental hygiene, and preventive dental care.\n\nOur Dentistry department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','shield-plus',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,13,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(14,'Physiotherapy','physiotherapy','Post-injury and post-surgical mobility rehabilitation and pain relief therapy.','Post-injury and post-surgical mobility rehabilitation and pain relief therapy.\n\nOur Physiotherapy department at Jan Kalyan Charitable Emergency Hospital follows structured clinical evaluation and clear patient guidance. Edit detailed department protocols anytime from the Admin Panel.','activity',NULL,'[\"Outpatient Consultation\", \"Diagnostic Evaluation\", \"Follow-up Care\"]','[\"Specialist OPD Assessment\", \"Treatment Planning\", \"Referral & Emergency Coordination\"]',NULL,NULL,14,0,1,NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `specialities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department_or_treatment` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned DEFAULT NULL,
  `review_date` date DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `is_sample_demo` tinyint(1) NOT NULL DEFAULT '0',
  `is_approved` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `testimonials_is_approved_index` (`is_approved`),
  KEY `testimonials_sort_order_index` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Ramesh Verma (Sample)',NULL,'Emergency Care','Sample demo testimonial: Timely emergency attention and clear guidance from the hospital nursing and reception staff. (Replace with verified patient feedback in Admin Panel.)',NULL,'2026-12-19',0,1,1,1,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(2,'Sunita Devi (Sample)',NULL,'General Medicine OPD','Sample demo testimonial: Clean OPD waiting area, affordable consultation charges, and polite doctors who explained the prescription clearly.',NULL,'2026-12-06',0,1,1,2,'2026-12-30 20:18:58','2026-12-30 20:18:58'),(3,'Arvind Kumar (Sample)',NULL,'Diagnostic & Lab Services','Sample demo testimonial: Smooth blood test registration and timely diagnostic reports at the hospital lab counter.',NULL,'2026-11-21',0,1,1,3,'2026-12-30 20:18:58','2026-12-30 20:18:58');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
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
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Hospital Administrator','admin@jankalyanhospital.org','super_admin',1,'+91 90000 00000',NULL,'$2y$12$x/gL4ZB7GIM2Ul5ZwevrIOPtRalzHKWOG5Lb2rCI/aPlEasHcQJVy',NULL,'2026-12-30 20:18:58','2026-12-30 20:18:58');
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

-- Dump completed on 2026-12-31  8:26:58
