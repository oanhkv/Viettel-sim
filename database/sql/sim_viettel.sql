-- Viettel SIM Store - Cơ sở dữ liệu mẫu
-- Tạo tự động từ Laravel migrations và DatabaseSeeder.
-- Dùng cho MySQL 8.x hoặc MariaDB 10.6+ (XAMPP).
-- Database đích: sim_viettel

CREATE DATABASE IF NOT EXISTS `sim_viettel`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `sim_viettel`;

/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `province` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `ward` varchar(255) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_is_default_index` (`user_id`,`is_default`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `auditable_type` varchar(255) NOT NULL,
  `auditable_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'SIM số đẹp','sim-so-dep','SIM phong thủy, số lặp và dãy số dễ nhớ.','sparkles',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,'SIM trả trước','sim-tra-truoc','Chủ động chi tiêu, nhiều gói dung lượng linh hoạt.','wallet',1,2,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,'SIM trả sau','sim-tra-sau','Ưu đãi thoại và dung lượng dành cho khách hàng thường xuyên.','receipt',1,3,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(4,'SIM dữ liệu 5G','sim-data-5g','Dung lượng tốc độ cao cho thiết bị kết nối.','signal',1,4,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(5,'eSIM Viettel','esim-viettel','Kích hoạt nhanh, không cần SIM vật lý.','chip',1,5,'2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `discount_type` varchar(20) NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `minimum_order` bigint(20) unsigned NOT NULL DEFAULT 0,
  `maximum_discount` bigint(20) unsigned DEFAULT NULL,
  `usage_limit` int(10) unsigned DEFAULT NULL,
  `used_count` int(10) unsigned NOT NULL DEFAULT 0,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `coupons_is_active_starts_at_ends_at_index` (`is_active`,`starts_at`,`ends_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES
(1,'VIETTEL100','Giảm 100.000₫ đơn từ 1 triệu','fixed',100000.00,1000000,100000,200,8,'2026-11-22 04:28:41','2027-03-22 04:28:41',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,'SO10','Giảm 10% SIM số đẹp','percent',10.00,3000000,500000,100,12,'2026-12-15 04:28:41','2027-01-22 04:28:41',1,'2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `customer_memberships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_memberships` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `membership_tier_id` bigint(20) unsigned NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `lifetime_spend` bigint(20) unsigned NOT NULL DEFAULT 0,
  `yearly_spend` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total_orders` int(10) unsigned NOT NULL DEFAULT 0,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `upgraded_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_memberships_user_id_unique` (`user_id`),
  KEY `customer_memberships_membership_tier_id_foreign` (`membership_tier_id`),
  CONSTRAINT `customer_memberships_membership_tier_id_foreign` FOREIGN KEY (`membership_tier_id`) REFERENCES `membership_tiers` (`id`),
  CONSTRAINT `customer_memberships_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `customer_memberships` WRITE;
/*!40000 ALTER TABLE `customer_memberships` DISABLE KEYS */;
INSERT INTO `customer_memberships` VALUES
(1,7,1,480,4800000,4800000,1,'2025-08-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,8,1,590,5900000,5900000,1,'2026-04-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,9,1,3200,32000000,32000000,1,'2026-08-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(4,10,1,2850,28500000,28500000,1,'2025-07-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(5,11,1,250,2500000,2500000,1,'2026-06-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(6,12,1,290,2900000,2900000,1,'2025-12-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(7,13,1,180,1800000,1800000,1,'2026-04-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(8,14,1,160,1600000,1600000,1,'2026-06-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(9,15,1,220,2200000,2200000,1,'2025-08-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(10,16,1,120,1200000,1200000,1,'2025-12-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(11,17,1,135,1350000,1350000,1,'2026-06-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(12,18,1,89,890000,890000,1,'2026-02-22 04:28:42',NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `customer_memberships` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `inventory_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_id` bigint(20) unsigned NOT NULL,
  `sim_id` bigint(20) unsigned NOT NULL,
  `performed_by` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(20) NOT NULL,
  `quantity` smallint(6) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `inventory_transactions_sim_id_foreign` (`sim_id`),
  KEY `inventory_transactions_performed_by_foreign` (`performed_by`),
  KEY `inventory_transactions_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  KEY `inventory_transactions_warehouse_id_created_at_index` (`warehouse_id`,`created_at`),
  CONSTRAINT `inventory_transactions_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_transactions_sim_id_foreign` FOREIGN KEY (`sim_id`) REFERENCES `sims` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_transactions_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `inventory_transactions` WRITE;
/*!40000 ALTER TABLE `inventory_transactions` DISABLE KEYS */;
INSERT INTO `inventory_transactions` VALUES
(1,1,1,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(2,2,2,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(3,3,3,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(4,1,4,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(5,2,5,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(6,3,6,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(7,1,7,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(8,2,8,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(9,3,9,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(10,1,10,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(11,2,11,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(12,3,12,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(13,1,13,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(14,2,14,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(15,3,15,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(16,1,16,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(17,2,17,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(18,3,18,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(19,1,19,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(20,2,20,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(21,3,21,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(22,1,22,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(23,2,23,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(24,3,24,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(25,1,25,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(26,2,26,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(27,3,27,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(28,1,28,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(29,2,29,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41'),
(30,3,30,1,'import',1,NULL,NULL,'Nhập kho dữ liệu mẫu.','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `inventory_transactions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `loyalty_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `loyalty_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_membership_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(20) NOT NULL,
  `points` int(11) NOT NULL,
  `balance_after` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `loyalty_transactions_customer_membership_id_foreign` (`customer_membership_id`),
  KEY `loyalty_transactions_order_id_foreign` (`order_id`),
  KEY `loyalty_transactions_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `loyalty_transactions_customer_membership_id_foreign` FOREIGN KEY (`customer_membership_id`) REFERENCES `customer_memberships` (`id`) ON DELETE CASCADE,
  CONSTRAINT `loyalty_transactions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `loyalty_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `loyalty_transactions` WRITE;
/*!40000 ALTER TABLE `loyalty_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `loyalty_transactions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `membership_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `membership_tiers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(30) NOT NULL,
  `rank` smallint(5) unsigned NOT NULL,
  `minimum_spend` bigint(20) unsigned NOT NULL DEFAULT 0,
  `minimum_orders` int(10) unsigned NOT NULL DEFAULT 0,
  `point_multiplier` decimal(4,2) NOT NULL DEFAULT 1.00,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `free_shipping` tinyint(1) NOT NULL DEFAULT 0,
  `priority_support` tinyint(1) NOT NULL DEFAULT 0,
  `benefits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`benefits`)),
  `color` varchar(20) NOT NULL DEFAULT '#64748b',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `membership_tiers_slug_unique` (`slug`),
  UNIQUE KEY `membership_tiers_rank_unique` (`rank`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `membership_tiers` WRITE;
/*!40000 ALTER TABLE `membership_tiers` DISABLE KEYS */;
INSERT INTO `membership_tiers` VALUES
(1,'Thành viên','member',1,0,0,1.00,0.00,0,0,'[\"T\\u00edch 1 \\u0111i\\u1ec3m m\\u1ed7i 10.000\\u20ab\",\"Theo d\\u00f5i \\u0111\\u01a1n h\\u00e0ng tr\\u1ef1c tuy\\u1ebfn\"]','#64748b',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,'Bạc','silver',2,5000000,2,1.20,2.00,0,1,'[\"T\\u00edch \\u0111i\\u1ec3m x1,2\",\"\\u01afu \\u0111\\u00e3i sinh nh\\u1eadt\",\"H\\u1ed7 tr\\u1ee3 \\u01b0u ti\\u00ean\"]','#94a3b8',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,'Vàng','gold',3,15000000,5,1.50,5.00,1,1,'[\"T\\u00edch \\u0111i\\u1ec3m x1,5\",\"Gi\\u1ea3m th\\u00eam 5%\",\"Mi\\u1ec5n ph\\u00ed v\\u1eadn chuy\\u1ec3n\"]','#ca8a04',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(4,'VIP Kim cương','vip',4,40000000,10,2.00,8.00,1,1,'[\"T\\u00edch \\u0111i\\u1ec3m x2\",\"Gi\\u1ea3m th\\u00eam 8%\",\"Gi\\u1eef s\\u1ed1 \\u01b0u ti\\u00ean\",\"CSKH ri\\u00eang\"]','#7c3aed',1,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `membership_tiers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_21_101329_create_categories_table',1),
(5,'2026_12_21_101330_create_warehouses_table',1),
(6,'2026_12_21_101331_create_sims_table',1),
(7,'2026_12_21_101332_create_inventory_transactions_table',1),
(8,'2026_12_21_101333_create_coupons_table',1),
(9,'2026_12_21_101334_create_addresses_table',1),
(10,'2026_12_21_101335_create_orders_table',1),
(11,'2026_12_21_101336_create_order_items_table',1),
(12,'2026_12_21_101337_create_payments_table',1),
(13,'2026_12_21_101338_create_settings_table',1),
(14,'2026_12_21_101339_create_audit_logs_table',1),
(15,'2026_12_21_101340_add_profile_fields_to_users_table',1),
(16,'2026_12_21_111523_create_roles_table',1),
(17,'2026_12_21_111524_create_permissions_table',1),
(18,'2026_12_21_111525_create_posts_table',1),
(19,'2026_12_21_111526_create_promotions_table',1),
(20,'2026_12_21_111527_create_page_sections_table',1),
(21,'2026_12_21_111528_create_membership_tiers_table',1),
(22,'2026_12_21_111529_create_customer_memberships_table',1),
(23,'2026_12_21_111530_create_loyalty_transactions_table',1),
(24,'2026_12_21_111531_create_support_conversations_table',1),
(25,'2026_12_21_111532_create_support_messages_table',1),
(26,'2026_12_21_111533_create_notification_preferences_table',1),
(27,'2026_12_21_111534_create_notifications_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_preferences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `in_app` tinyint(1) NOT NULL DEFAULT 1,
  `email` tinyint(1) NOT NULL DEFAULT 1,
  `sms` tinyint(1) NOT NULL DEFAULT 0,
  `zalo` tinyint(1) NOT NULL DEFAULT 0,
  `categories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`categories`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_preferences_user_id_unique` (`user_id`),
  CONSTRAINT `notification_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notification_preferences` WRITE;
/*!40000 ALTER TABLE `notification_preferences` DISABLE KEYS */;
INSERT INTO `notification_preferences` VALUES
(1,7,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,8,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,9,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(4,10,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(5,11,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(6,12,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(7,13,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(8,14,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(9,15,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(10,16,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(11,17,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(12,18,1,1,0,0,'[\"orders\",\"promotions\",\"support\",\"system\"]','2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `notification_preferences` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES
('9ed25c16-e2ad-4c22-86fc-99d69be25955','App\\Notifications\\NewOrderNotification','App\\Models\\User',1,'{\"audience\":\"admin\",\"category\":\"orders\",\"icon\":\"\\ud83d\\uded2\",\"title\":\"\\u0110\\u01a1n h\\u00e0ng m\\u1edbi VT2612200014\",\"message\":\"Di\\u00eam M\\u1eabn v\\u1eeba \\u0111\\u1eb7t \\u0111\\u01a1n 550,000\\u20ab.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/admin\\/orders\\/37556b9c-9d4c-4acd-8543-2a40866516ec\"}',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
('d51b5bb4-4866-4552-b786-1eb65e49a9c8','App\\Notifications\\OrderStatusChangedNotification','App\\Models\\User',7,'{\"audience\":\"customer\",\"category\":\"orders\",\"icon\":\"\\ud83d\\udce6\",\"title\":\"\\u0110\\u01a1n VT2612210013 \\u0111\\u00e3 c\\u1eadp nh\\u1eadt\",\"message\":\"Tr\\u1ea1ng th\\u00e1i m\\u1edbi: Ch\\u1edd x\\u00e1c nh\\u1eadn.\",\"url\":\"http:\\/\\/127.0.0.1:8001\\/tai-khoan\\/don-hang\\/293836c5-4841-4b05-86c7-1bcc0b858ced\"}',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `sim_id` bigint(20) unsigned DEFAULT NULL,
  `sku` varchar(40) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `package_name` varchar(255) DEFAULT NULL,
  `unit_price` bigint(20) unsigned NOT NULL,
  `quantity` smallint(5) unsigned NOT NULL DEFAULT 1,
  `total` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_items_order_id_sim_id_unique` (`order_id`,`sim_id`),
  KEY `order_items_sim_id_foreign` (`sim_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_sim_id_foreign` FOREIGN KEY (`sim_id`) REFERENCES `sims` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,9,'VT-0353535353','0353535353','SIM số đẹp','5G150',4800000,1,4800000,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,2,10,'VT-0345678989','0345678989','SIM trả sau','SD90',5900000,1,5900000,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,3,11,'VT-0333336868','0333336868','SIM dữ liệu 5G','V120B',32000000,1,32000000,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(4,4,12,'VT-0322227979','0322227979','eSIM Viettel','5G150',28500000,1,28500000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(5,5,13,'VT-0981268686','0981268686','SIM số đẹp','SD90',2500000,1,2500000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(6,6,14,'VT-0972686868','0972686868','SIM trả sau','V120B',2900000,1,2900000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(7,7,15,'VT-0968397979','0968397979','SIM dữ liệu 5G','5G150',1800000,1,1800000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(8,8,16,'VT-0865393939','0865393939','eSIM Viettel','SD90',1600000,1,1600000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(9,9,17,'VT-0395686789','0395686789','SIM số đẹp','V120B',2200000,1,2200000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(10,10,18,'VT-0381256868','0381256868','SIM trả sau','5G150',1200000,1,1200000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(11,11,19,'VT-0372467979','0372467979','SIM dữ liệu 5G','SD90',1350000,1,1350000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(12,12,20,'VT-0361352468','0361352468','eSIM Viettel','V120B',890000,1,890000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(13,13,21,'VT-0352468135','0352468135','SIM trả trước','5G150',650000,1,650000,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(14,14,22,'VT-0341357246','0341357246','SIM trả sau','SD90',550000,1,550000,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `coupon_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `province` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `ward` varchar(255) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `subtotal` bigint(20) unsigned NOT NULL,
  `discount` bigint(20) unsigned NOT NULL DEFAULT 0,
  `shipping_fee` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total` bigint(20) unsigned NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(20) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `customer_note` text DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_uuid_unique` (`uuid`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  KEY `orders_status_created_at_index` (`status`,`created_at`),
  KEY `orders_payment_status_created_at_index` (`payment_status`,`created_at`),
  KEY `orders_customer_phone_created_at_index` (`customer_phone`,`created_at`),
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'18832b00-0b69-4756-a259-de04a13bb801','VT2601220001',7,NULL,'Nguyễn Khánh Hằng','customer@viettel-sim.vn','0961000010','TP. Hồ Chí Minh','Quận 1','Phường Bến Nghé','123 Nguyễn Huệ',4800000,0,0,4800000,'completed','vnpay','paid',NULL,NULL,NULL,'2026-01-22 04:28:41','2026-01-22 04:28:41','2026-01-23 04:28:41','2026-01-22 04:28:41','2026-01-22 04:28:41'),
(2,'cfac7435-3f87-4976-a941-00b68f06631b','VT2602210002',8,NULL,'Diêm Mẫn','duong.cat@example.com','0924228838','Hà Nội','Ba Đình','Phường Điện Biên','18 Kim Mã',5900000,0,0,5900000,'completed','cod','paid',NULL,NULL,NULL,'2026-02-21 04:28:41','2026-02-21 04:28:41','2026-02-22 04:28:41','2026-02-21 04:28:41','2026-02-21 04:28:41'),
(3,'97bba629-df19-42ec-878d-3b650976d111','VT2603200003',9,NULL,'Vương Nghi','thang.buu@example.com','0905500698','Đà Nẵng','Hải Châu','Phường Hải Châu','95 Hùng Vương',32000000,0,0,32000000,'completed','vnpay','paid',NULL,NULL,NULL,'2026-03-20 04:28:41','2026-03-20 04:28:41','2026-03-21 04:28:41','2026-03-20 04:28:41','2026-03-20 04:28:41'),
(4,'9c6bdd8a-cbf3-49a7-bf34-3d3cd367b32e','VT2604190004',10,NULL,'Bác. Bàng Đức','buong@example.net','0946198343','Cần Thơ','Ninh Kiều','Phường Tân An','22 Hòa Bình',28500000,0,0,28500000,'completed','cod','paid',NULL,NULL,NULL,'2026-04-19 04:28:42','2026-04-19 04:28:42','2026-04-20 04:28:42','2026-04-19 04:28:42','2026-04-19 04:28:42'),
(5,'7ada5d79-49ed-4d43-bb27-1e7e56bf045b','VT2605220005',11,NULL,'Chú. Diêm Luận','ly.trieu@example.com','0924374161','TP. Hồ Chí Minh','Quận 1','Phường Bến Nghé','123 Nguyễn Huệ',2500000,0,0,2500000,'completed','vnpay','paid',NULL,NULL,NULL,'2026-05-22 04:28:42','2026-05-22 04:28:42','2026-05-23 04:28:42','2026-05-22 04:28:42','2026-05-22 04:28:42'),
(6,'b4e2cc4f-eb9f-4c96-baf7-b2103a318154','VT2606210006',12,NULL,'Cù Ngân','yen25@example.org','0947189864','Hà Nội','Ba Đình','Phường Điện Biên','18 Kim Mã',2900000,0,0,2900000,'completed','cod','paid',NULL,NULL,NULL,'2026-06-21 04:28:42','2026-06-21 04:28:42','2026-06-22 04:28:42','2026-06-21 04:28:42','2026-06-21 04:28:42'),
(7,'3b5bda2c-8f47-4ea7-b8c6-2b111bba0607','VT2607200007',13,NULL,'Chị. Đàm Khả Mẫn','hoi67@example.org','0966470881','Đà Nẵng','Hải Châu','Phường Hải Châu','95 Hùng Vương',1800000,0,0,1800000,'completed','vnpay','paid',NULL,NULL,NULL,'2026-07-20 04:28:42','2026-07-20 04:28:42','2026-07-21 04:28:42','2026-07-20 04:28:42','2026-07-20 04:28:42'),
(8,'656cf7d0-dd7b-4f8f-af3b-294503df8c34','VT2608190008',14,NULL,'Bành Nguyên Thường','hien.yen@example.net','0911039663','Cần Thơ','Ninh Kiều','Phường Tân An','22 Hòa Bình',1600000,0,0,1600000,'completed','cod','paid',NULL,NULL,NULL,'2026-08-19 04:28:42','2026-08-19 04:28:42','2026-08-20 04:28:42','2026-08-19 04:28:42','2026-08-19 04:28:42'),
(9,'e597aa38-eecf-4750-821d-ec38a3c6fbc9','VT2609220009',15,NULL,'Cụ. Hùng Khuê','mthinh@example.com','0971160056','TP. Hồ Chí Minh','Quận 1','Phường Bến Nghé','123 Nguyễn Huệ',2200000,0,0,2200000,'completed','vnpay','paid',NULL,NULL,NULL,'2026-09-22 04:28:42','2026-09-22 04:28:42','2026-09-23 04:28:42','2026-09-22 04:28:42','2026-09-22 04:28:42'),
(10,'8b9ac79c-1ee7-4fb1-a5ec-907f24c6dcaf','VT2610210010',16,NULL,'Cụ. Đồng Lạc Đoàn','ton.ngan@example.net','0933943179','Hà Nội','Ba Đình','Phường Điện Biên','18 Kim Mã',1200000,0,0,1200000,'completed','cod','paid',NULL,NULL,NULL,'2026-10-21 04:28:42','2026-10-21 04:28:42','2026-10-22 04:28:42','2026-10-21 04:28:42','2026-10-21 04:28:42'),
(11,'c23f981b-38b3-4ddc-b01c-9ee019ba5934','VT2611200011',17,NULL,'Cô. Viên Thủy Hoài','danh.phu@example.org','0943426507','Đà Nẵng','Hải Châu','Phường Hải Châu','95 Hùng Vương',1350000,0,0,1350000,'completed','vnpay','paid',NULL,NULL,NULL,'2026-11-20 04:28:42','2026-11-20 04:28:42','2026-11-21 04:28:42','2026-11-20 04:28:42','2026-11-20 04:28:42'),
(12,'41c7112b-9d7a-4a86-8ae3-20abb5f96ddb','VT2612190012',18,NULL,'Mẫn Đắc Mỹ','hhang@example.org','0919741235','Cần Thơ','Ninh Kiều','Phường Tân An','22 Hòa Bình',890000,0,0,890000,'completed','cod','paid',NULL,NULL,NULL,'2026-12-19 04:28:42','2026-12-19 04:28:42','2026-12-20 04:28:42','2026-12-19 04:28:42','2026-12-19 04:28:42'),
(13,'293836c5-4841-4b05-86c7-1bcc0b858ced','VT2612210013',7,NULL,'Nguyễn Khánh Hằng','customer@viettel-sim.vn','0961000010','TP. Hồ Chí Minh','Quận 1','Phường Bến Nghé','123 Nguyễn Huệ',650000,0,0,650000,'pending','vnpay','pending',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-21 04:28:42','2026-12-21 04:28:42'),
(14,'37556b9c-9d4c-4acd-8543-2a40866516ec','VT2612200014',8,NULL,'Diêm Mẫn','duong.cat@example.com','0924228838','Hà Nội','Ba Đình','Phường Điện Biên','18 Kim Mã',550000,0,0,550000,'pending','cod','pending',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-20 04:28:42','2026-12-20 04:28:42');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `page_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page` varchar(50) NOT NULL DEFAULT 'home',
  `type` varchar(40) NOT NULL,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content`)),
  `image` varchar(255) DEFAULT NULL,
  `link_text` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `audience` varchar(30) NOT NULL DEFAULT 'all',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `page_sections_page_is_active_sort_order_index` (`page`,`is_active`,`sort_order`),
  KEY `page_sections_page_index` (`page`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `page_sections` WRITE;
/*!40000 ALTER TABLE `page_sections` DISABLE KEYS */;
INSERT INTO `page_sections` VALUES
(1,'home','announcement','Thanh thông báo','Mua SIM trực tuyến - giao tận nơi','Miễn phí giao hàng với đơn từ 1 triệu đồng','{\"text\":\"Mi\\u1ec5n ph\\u00ed giao h\\u00e0ng v\\u1edbi \\u0111\\u01a1n t\\u1eeb 1 tri\\u1ec7u \\u0111\\u1ed3ng\"}',NULL,NULL,NULL,NULL,'all',NULL,NULL,1,1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,'home','banner','Biểu ngữ chiến dịch','Săn số đẹp - Đón tài lộc','Hàng nghìn số phong thủy tuyển chọn, giữ số tức thời.','{\"text\":\"H\\u00e0ng ngh\\u00ecn s\\u1ed1 phong th\\u1ee7y tuy\\u1ec3n ch\\u1ecdn, gi\\u1eef s\\u1ed1 t\\u1ee9c th\\u1eddi.\"}',NULL,NULL,NULL,NULL,'all',NULL,NULL,2,1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,'home','features','Cam kết dịch vụ','An tâm chọn số cùng Viettel SIM Store','Chính chủ · Minh bạch · Bảo mật · Hỗ trợ tận tâm','{\"text\":\"Ch\\u00ednh ch\\u1ee7 \\u00b7 Minh b\\u1ea1ch \\u00b7 B\\u1ea3o m\\u1eadt \\u00b7 H\\u1ed7 tr\\u1ee3 t\\u1eadn t\\u00e2m\"}',NULL,NULL,NULL,NULL,'all',NULL,NULL,3,1,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `page_sections` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `provider` varchar(20) NOT NULL,
  `request_id` varchar(255) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `amount` bigint(20) unsigned NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `response_code` varchar(255) DEFAULT NULL,
  `request_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`request_payload`)),
  `response_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`response_payload`)),
  `paid_at` timestamp NULL DEFAULT NULL,
  `webhook_received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_request_id_unique` (`request_id`),
  KEY `payments_order_id_foreign` (`order_id`),
  KEY `payments_provider_status_created_at_index` (`provider`,`status`,`created_at`),
  KEY `payments_transaction_id_index` (`transaction_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,1,'vnpay','VT2601220001-SEED','VNP00000000',4800000,'paid','00',NULL,NULL,'2026-01-22 04:28:41',NULL,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,3,'vnpay','VT2603200003-SEED','VNP00000002',32000000,'paid','00',NULL,NULL,'2026-03-20 04:28:41',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,5,'vnpay','VT2605220005-SEED','VNP00000004',2500000,'paid','00',NULL,NULL,'2026-05-22 04:28:42',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(4,7,'vnpay','VT2607200007-SEED','VNP00000006',1800000,'paid','00',NULL,NULL,'2026-07-20 04:28:42',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(5,9,'vnpay','VT2609220009-SEED','VNP00000008',2200000,'paid','00',NULL,NULL,'2026-09-22 04:28:42',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(6,11,'vnpay','VT2611200011-SEED','VNP00000010',1350000,'paid','00',NULL,NULL,'2026-11-20 04:28:42',NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(7,13,'vnpay','VT2612210013-SEED',NULL,650000,'pending',NULL,NULL,NULL,NULL,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(1,6),
(1,7),
(1,8),
(1,9),
(1,10),
(2,1),
(2,3),
(2,4),
(2,5),
(2,6),
(2,7),
(2,9),
(2,10),
(3,1),
(3,3),
(3,4),
(3,5),
(3,10),
(4,1),
(4,3),
(4,4),
(4,5),
(4,6),
(4,7),
(4,8),
(5,1),
(5,3),
(5,4),
(5,6),
(6,1),
(6,3),
(6,4),
(6,6),
(6,7),
(7,1),
(7,3),
(7,4),
(7,6),
(8,1),
(8,3),
(8,6),
(8,7),
(9,1),
(9,3),
(9,6),
(10,1),
(10,2),
(10,3),
(10,4),
(10,9),
(11,1),
(11,2),
(11,3),
(11,4),
(12,1),
(12,8),
(13,1),
(13,8),
(14,1),
(14,3),
(14,8),
(15,1),
(15,3),
(15,8),
(16,1),
(16,8),
(17,1),
(17,8),
(18,1),
(18,3),
(18,4),
(18,9),
(19,1),
(19,3),
(19,4),
(19,9),
(20,1),
(20,4),
(20,5),
(20,9),
(21,1),
(21,4),
(21,5),
(21,9),
(22,1),
(22,4),
(22,9),
(23,1),
(23,2),
(24,1),
(24,2),
(25,1),
(25,2),
(26,1),
(26,2),
(27,1),
(27,3),
(27,10),
(28,1),
(28,2);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`),
  KEY `permissions_module_index` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES
(1,'Xem tổng quan','dashboard.view','dashboard','Cho phép xem tổng quan.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,'Xem đơn hàng','orders.view','orders','Cho phép xem đơn hàng.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,'Cập nhật đơn hàng','orders.update','orders','Cho phép cập nhật đơn hàng.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(4,'Xem SIM','sims.view','sims','Cho phép xem SIM.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(5,'Thêm SIM','sims.create','sims','Cho phép thêm SIM.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(6,'Cập nhật SIM','sims.update','sims','Cho phép cập nhật SIM.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(7,'Xóa SIM','sims.delete','sims','Cho phép xóa SIM.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(8,'Xem kho','warehouses.view','warehouses','Cho phép xem kho.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(9,'Quản lý kho','warehouses.manage','warehouses','Cho phép quản lý kho.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(10,'Xem người dùng','users.view','users','Cho phép xem người dùng.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,'Cập nhật người dùng','users.update','users','Cho phép cập nhật người dùng.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(12,'Xem tin tức','news.view','news','Cho phép xem tin tức.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(13,'Quản lý tin tức','news.manage','news','Cho phép quản lý tin tức.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(14,'Xem khuyến mại','promotions.view','promotions','Cho phép xem khuyến mại.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(15,'Quản lý khuyến mại','promotions.manage','promotions','Cho phép quản lý khuyến mại.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(16,'Xem bố cục trang','cms.view','cms','Cho phép xem bố cục trang.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(17,'Quản lý bố cục trang','cms.manage','cms','Cho phép quản lý bố cục trang.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(18,'Xem thành viên','memberships.view','memberships','Cho phép xem thành viên.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(19,'Quản lý thành viên','memberships.manage','memberships','Cho phép quản lý thành viên.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(20,'Xem hỗ trợ','support.view','support','Cho phép xem hỗ trợ.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(21,'Phản hồi hỗ trợ','support.reply','support','Cho phép phản hồi hỗ trợ.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(22,'Quản lý hỗ trợ','support.manage','support','Cho phép quản lý hỗ trợ.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(23,'Xem vai trò','roles.view','roles','Cho phép xem vai trò.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(24,'Quản lý vai trò','roles.manage','roles','Cho phép quản lý vai trò.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(25,'Xem cấu hình','settings.view','settings','Cho phép xem cấu hình.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(26,'Quản lý cấu hình','settings.manage','settings','Cho phép quản lý cấu hình.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(27,'Xem báo cáo','reports.view','reports','Cho phép xem báo cáo.','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(28,'Xem nhật ký hệ thống','audit.view','audit','Cho phép xem nhật ký hệ thống.','2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `author_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(80) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `views` bigint(20) unsigned NOT NULL DEFAULT 0,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_author_id_foreign` (`author_id`),
  KEY `posts_category_index` (`category`),
  KEY `posts_status_index` (`status`),
  KEY `posts_published_at_index` (`published_at`),
  CONSTRAINT `posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES
(1,1,'Bí quyết chọn SIM phong thủy hợp mệnh năm 2027','bi-quyet-chon-sim-phong-thuy-hop-menh-nam-2027','phong-thuy','Một hướng dẫn thực tế để cân bằng sở thích, ngân sách, nhịp số và các quan niệm phong thủy khi chọn SIM sử dụng lâu dài.','Một số điện thoại thường đồng hành với người dùng trong nhiều năm, xuất hiện trên danh thiếp, tài khoản ngân hàng, hồ sơ công việc và các kênh liên lạc cá nhân. Vì vậy, nhu cầu chọn một dãy số dễ nhớ, có ý nghĩa và tạo cảm giác phù hợp là hoàn toàn dễ hiểu. Tuy nhiên, phong thủy SIM nên được xem như một lớp tham khảo văn hóa, không phải công thức bảo đảm tài chính hay thành công.\n\n## Bắt đầu từ nhu cầu sử dụng thay vì chạy theo một công thức\n\nTrước khi xét đến ngũ hành hay âm dương, hãy xác định số điện thoại sẽ phục vụ mục tiêu nào. Người làm kinh doanh thường ưu tiên số dễ đọc, dễ chia sẻ và có nhịp lặp rõ. Người dùng cá nhân có thể quan tâm đến ngày sinh, con số kỷ niệm hoặc một cấu trúc tạo cảm giác cân bằng. Với SIM phụ, SIM dữ liệu hoặc thiết bị thông minh, gói cước và chi phí duy trì lại quan trọng hơn hình thức dãy số.\n\nMột lựa chọn tốt là lựa chọn bạn có thể sử dụng lâu dài mà không tạo áp lực tài chính. Giá trị của số đẹp nằm ở độ nhận diện, tính thuận tiện và cảm giác tự tin khi giao tiếp. Nếu ngân sách bị đẩy lên quá cao chỉ vì một cách diễn giải, bạn nên lùi lại và so sánh thêm các phương án có cấu trúc gần tương đương.\n\n## Hiểu đúng về cân bằng âm dương trong dãy số\n\nTrong cách nhìn phổ biến, số chẵn thường được xem là âm và số lẻ là dương. Một dãy số có tỷ lệ tương đối cân bằng tạo cảm giác hài hòa khi quan sát. Điều này không có nghĩa mọi SIM phải đạt đúng tỷ lệ năm chẵn, năm lẻ. Đầu số nhà mạng, bộ số nhận diện và phần đuôi bạn yêu thích đều có thể làm tỷ lệ thay đổi.\n\n- Đừng loại bỏ một số dễ nhớ chỉ vì lệch một chữ số chẵn hoặc lẻ.\n- Ưu tiên nhịp đọc tự nhiên, tránh dãy gây nhầm khi đọc qua điện thoại.\n- So sánh toàn bộ mười chữ số thay vì chỉ đánh giá bốn số cuối.\n- Kiểm tra cảm nhận khi viết số theo nhóm ba hoặc bốn chữ số.\n\n## Ngũ hành nên được tham khảo như thế nào?\n\nMỗi trường phái có thể sử dụng bảng quy chiếu khác nhau giữa chữ số và ngũ hành. Vì vậy, hai công cụ trực tuyến đôi khi đưa ra kết luận không giống nhau. Cách thận trọng là xem ngũ hành như một tiêu chí phụ, sau các yếu tố chắc chắn hơn gồm tính chính chủ, nguồn gốc SIM, gói cước, tổng chi phí và độ dễ nhớ.\n\nNếu bạn vẫn muốn tham khảo theo bản mệnh, hãy yêu cầu người tư vấn giải thích rõ phương pháp đang dùng, dữ liệu đầu vào và lý do đề xuất. Một kết quả chỉ có điểm số nhưng không giải thích được từng tiêu chí sẽ khó hỗ trợ quyết định.\n\n## Cách đọc cấu trúc để tìm một số dễ nhớ\n\nNão bộ ghi nhớ tốt hơn khi thông tin có quy luật. Các nhóm như 68–68, 39–79, số tiến 1234, cặp lặp 12–12 hoặc cấu trúc đối xứng thường dễ đọc hơn một dãy ngẫu nhiên. Bạn có thể chia số thành ba nhịp: đầu số, ba số giữa và ba hoặc bốn số cuối. Hãy đọc thành tiếng vài lần, sau đó thử ghi lại mà không nhìn.\n\n### Danh sách kiểm tra nhanh trong năm phút\n\n- Đọc số cho người khác một lần và hỏi họ có ghi đúng không.\n- Kiểm tra tổng giá mua SIM và phí gói cước trong mười hai tháng.\n- Xác nhận SIM đang ở trạng thái sẵn sàng và có thể đăng ký chính chủ.\n- Tìm ít nhất ba lựa chọn cùng ngân sách để so sánh.\n- Chỉ quyết định khi bạn thấy dễ sử dụng, không phải vì bị thúc ép.\n\n## Chọn theo ngành nghề và hình ảnh cá nhân\n\nNgười bán hàng, môi giới, chủ cửa hàng hoặc chuyên gia tư vấn thường cần số có độ nhận diện cao. Cấu trúc lặp vừa phải giúp khách hàng nhớ lại sau một lần trao đổi. Trong khi đó, người làm sáng tạo có thể thích một dãy cá tính, còn doanh nghiệp cần cân nhắc khả năng xây dựng bộ số đồng nhất cho nhiều nhân sự.\n\nSố đẹp không thay thế chất lượng dịch vụ. Nó chỉ phát huy giá trị khi đi cùng cách giao tiếp chuyên nghiệp, phản hồi nhanh và trải nghiệm khách hàng nhất quán. Vì vậy, hãy coi SIM là một phần của hệ thống nhận diện thay vì một vật phẩm tách rời.\n\n## Kết luận: ưu tiên sự phù hợp và minh bạch\n\nMột SIM đáng chọn cần đáp ứng bốn điều: nguồn gốc rõ ràng, đăng ký chính chủ, chi phí phù hợp và dãy số khiến bạn tự tin khi sử dụng. Các yếu tố phong thủy có thể giúp thu hẹp lựa chọn, nhưng không nên khiến bạn bỏ qua thông tin kỹ thuật hay điều kiện gói cước.\n\nViettel SIM Store cho phép lọc theo dạng số, đầu số, ngân sách và loại thuê bao. Nếu cần tư vấn, bạn có thể gửi mục tiêu sử dụng cùng khoảng giá mong muốn để chuyên viên xây dựng danh sách ngắn, giải thích từng lựa chọn và hỗ trợ quy trình đăng ký chính chủ.',NULL,'published',1,386,'Bí quyết chọn SIM phong thủy hợp mệnh năm 2027','Một hướng dẫn thực tế để cân bằng sở thích, ngân sách, nhịp số và các quan niệm phong thủy khi chọn SIM sử dụng lâu dài.','2026-12-21 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,1,'5G Viettel: cách chọn gói dung lượng đúng nhu cầu và tránh lãng phí','5g-viettel-cach-chon-goi-dung-luong-dung-nhu-cau-va-tranh-lang-phi','5g-viettel','Phân tích dung lượng, tốc độ, thiết bị và thói quen sử dụng để chọn gói 5G đủ dùng thay vì chỉ nhìn vào con số quảng cáo.','5G mang lại tốc độ cao và độ trễ thấp, nhưng trải nghiệm thực tế còn phụ thuộc thiết bị, vị trí, vùng phủ sóng, ứng dụng và chính sách của từng gói cước. Chọn gói dung lượng phù hợp vì thế không đơn giản là mua phương án có dung lượng lớn nhất. Một gói tốt phải đáp ứng thói quen sử dụng với chi phí có thể duy trì ổn định.\n\n## Đo nhu cầu bằng hành vi hằng ngày\n\nHãy bắt đầu bằng việc xem thống kê dữ liệu trên điện thoại trong hai hoặc ba tháng gần nhất. Người chủ yếu nhắn tin, đọc tin và dùng bản đồ sẽ có nhu cầu khác với người thường xuyên họp video, tải tệp lớn hoặc phát trực tiếp. Nếu điện thoại luôn kết nối Wi-Fi tại nhà và văn phòng, dung lượng di động thực tế có thể thấp hơn bạn nghĩ.\n\n- Nhóm cơ bản: liên lạc, mạng xã hội nhẹ, bản đồ và thanh toán.\n- Nhóm linh hoạt: xem video mỗi ngày, họp trực tuyến và làm việc từ xa.\n- Nhóm cường độ cao: phát video độ phân giải cao, phát trực tiếp hoặc chia sẻ điểm phát Wi-Fi.\n- Nhóm thiết bị phụ: camera, máy tính bảng, bộ phát Wi-Fi hoặc thiết bị IoT.\n\n## Dung lượng theo ngày và theo tháng khác nhau ra sao?\n\nGói cấp dung lượng theo ngày giúp người dùng kiểm soát nhịp sử dụng đều đặn. Nếu dùng hết hạn mức trong ngày, tốc độ có thể giảm hoặc lưu lượng phát sinh được tính theo chính sách gói. Gói có tổng dung lượng theo tháng lại linh hoạt hơn cho người có ngày dùng nhiều, ngày dùng ít.\n\nKhi so sánh, đừng chỉ nhìn tổng số GB. Hãy kiểm tra thời điểm làm mới dung lượng, ứng dụng được miễn phí dữ liệu, tốc độ sau khi hết ưu đãi và khả năng mua thêm. Đây là những yếu tố quyết định trải nghiệm vào cuối chu kỳ.\n\n## Thiết bị có thực sự hỗ trợ 5G?\n\nĐiện thoại cần hỗ trợ băng tần tương thích, phần mềm cập nhật và được bật chế độ 5G. Hai thiết bị cùng xuất hiện biểu tượng 5G vẫn có thể đạt tốc độ khác nhau do modem, ăng-ten, mức pin và nhiệt độ. Ngoài ra, sử dụng hai SIM đồng thời trên một số mẫu máy có thể ảnh hưởng chế độ mạng.\n\nTrước khi đổi SIM hoặc gói, hãy kiểm tra thông số thiết bị, cập nhật hệ điều hành và thử kết nối tại những địa điểm bạn thường xuyên sử dụng. Nếu mục tiêu chính là nghe gọi và nhắn tin, việc chạy theo tốc độ cao nhất có thể không tạo ra khác biệt đáng kể.\n\n## eSIM hay SIM vật lý cho người dùng dữ liệu?\n\neSIM phù hợp với người cần kích hoạt nhanh, thường xuyên đi công tác hoặc muốn dùng đồng thời hai thuê bao mà không tháo lắp khay SIM. SIM vật lý lại thuận tiện khi cần chuyển sang thiết bị khác ngay lập tức. Cả hai hình thức đều có thể sử dụng gói 5G nếu thuê bao và thiết bị đáp ứng điều kiện.\n\n### Trước khi chọn eSIM, cần kiểm tra\n\n- Thiết bị có nằm trong danh sách hỗ trợ eSIM hay không.\n- Máy có bị khóa mạng hoặc giới hạn khu vực không.\n- Bạn đã sao lưu mã kích hoạt và thông tin thuê bao an toàn chưa.\n- Quy trình chuyển thiết bị mới và cấp lại eSIM được thực hiện thế nào.\n\n## Những cách kiểm soát dung lượng hiệu quả\n\nTắt tự động phát video, giới hạn cập nhật ứng dụng bằng dữ liệu di động và theo dõi ứng dụng chạy nền có thể giúp tiết kiệm đáng kể. Khi dùng điểm phát Wi-Fi cho máy tính, các tác vụ đồng bộ đám mây hoặc cập nhật hệ điều hành có thể tiêu tốn nhiều dung lượng mà người dùng không nhận ra.\n\nBạn nên đặt cảnh báo dung lượng ở mức khoảng tám mươi phần trăm chu kỳ. Nếu thường xuyên dư quá nhiều, cân nhắc hạ gói. Nếu liên tục phải mua thêm, chuyển lên gói cao hơn thường có tổng chi phí tốt hơn.\n\n## Chọn gói cùng với SIM số như thế nào?\n\nVới thuê bao dùng cho kinh doanh, số dễ nhớ và gói thoại phù hợp có thể quan trọng ngang dung lượng. Với thiết bị phát mạng, dạng số không phải ưu tiên; chi phí, dung lượng và độ ổn định mới là tiêu chí chính. Một trang sản phẩm tốt cần tách rõ giá sở hữu SIM, phí gói hằng tháng và thời gian cam kết.\n\n## Kết luận\n\nGói 5G phù hợp là gói đủ dùng trong phần lớn chu kỳ, có điều kiện minh bạch và phù hợp thiết bị. Hãy dựa trên dữ liệu sử dụng thật, không chỉ dựa vào tốc độ tối đa trong quảng cáo. Viettel SIM Store hiển thị riêng dung lượng, phút gọi, SMS, phí tháng và thời gian cam kết để người mua dễ so sánh trước khi quyết định.',NULL,'published',1,523,'5G Viettel: cách chọn gói dung lượng đúng nhu cầu và tránh lãng phí','Phân tích dung lượng, tốc độ, thiết bị và thói quen sử dụng để chọn gói 5G đủ dùng thay vì chỉ nhìn vào con số quảng cáo.','2026-12-18 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,1,'Hướng dẫn đăng ký SIM chính chủ an toàn từ A đến Z','huong-dan-dang-ky-sim-chinh-chu-an-toan-tu-a-den-z','huong-dan','Chuẩn bị giấy tờ, kiểm tra thông tin, bảo vệ dữ liệu cá nhân và theo dõi trạng thái kích hoạt SIM theo một quy trình rõ ràng.','Đăng ký thông tin thuê bao chính xác giúp bảo vệ quyền sử dụng số điện thoại và giảm rủi ro khi cần cấp lại SIM, xử lý tranh chấp hoặc sử dụng các dịch vụ xác thực. Khi mua SIM trực tuyến, người dùng càng cần quan tâm đến đơn vị bán, cách gửi giấy tờ và trạng thái kích hoạt.\n\n## Vì sao thông tin chính chủ quan trọng?\n\nSố điện thoại ngày nay liên kết với ngân hàng, ví điện tử, mạng xã hội, email và nhiều dịch vụ thiết yếu. Nếu thông tin thuê bao không trùng khớp, quá trình cấp lại SIM khi mất máy có thể phức tạp. Việc đứng tên đúng cũng giúp người dùng chủ động quản lý gói cước và tiếp nhận hỗ trợ từ nhà mạng.\n\n## Hồ sơ cần chuẩn bị\n\nTùy quy trình và loại thuê bao, khách hàng thường cần giấy tờ tùy thân còn hiệu lực cùng thông tin liên hệ. Ảnh giấy tờ phải rõ, không bị lóa và không che góc. Ảnh chân dung cần đủ sáng, thể hiện rõ khuôn mặt. Không nên gửi dữ liệu nhạy cảm qua tài khoản mạng xã hội cá nhân không được xác minh.\n\n- Căn cước hoặc giấy tờ nhận diện hợp lệ.\n- Ảnh chân dung theo hướng dẫn xác thực.\n- Địa chỉ nhận SIM và số liên hệ dự phòng.\n- Thông tin gói cước, hình thức trả trước hoặc trả sau.\n- Mã đơn hàng để đối soát khi cần hỗ trợ.\n\n## Quy trình mua và đăng ký trực tuyến\n\nĐầu tiên, chọn số và kiểm tra trạng thái còn hàng. Tiếp theo, xác nhận giá SIM, phí gói, thời gian cam kết và phương thức giao. Sau khi đặt hàng, nhân viên có thể liên hệ để xác thực thông tin và hướng dẫn đăng ký. Chỉ hoàn tất thanh toán trên trang có địa chỉ rõ ràng và cổng thanh toán hợp lệ.\n\nKhi nhận SIM vật lý, hãy đối chiếu số thuê bao, bao bì và thông tin đơn hàng trước khi kích hoạt. Với eSIM, mã QR kích hoạt phải được bảo mật tương tự mật khẩu vì có thể chỉ sử dụng một lần hoặc gắn với một thiết bị.\n\n## Cách bảo vệ dữ liệu cá nhân\n\nKhông công khai ảnh căn cước trong nhóm chat hoặc gửi cho người không có trách nhiệm xử lý hồ sơ. Nếu phải tải ảnh lên hệ thống, hãy kiểm tra tên miền, chính sách bảo mật và thông tin đơn vị vận hành. Không cung cấp mã OTP, mật khẩu ngân hàng hoặc mã xác thực ví điện tử cho nhân viên tư vấn.\n\n### Dấu hiệu cần dừng giao dịch\n\n- Người bán yêu cầu chuyển tiền vào tài khoản không liên quan nhưng không giải thích.\n- Giá thấp bất thường và thúc giục thanh toán ngay.\n- Không cung cấp mã đơn hàng, hóa đơn hoặc kênh hỗ trợ.\n- Yêu cầu đọc mã OTP của ngân hàng hoặc dịch vụ cá nhân.\n- Không cho kiểm tra điều kiện gói cước trước khi xác nhận.\n\n## Kiểm tra sau khi kích hoạt\n\nSau khi SIM hoạt động, kiểm tra khả năng nghe gọi, nhắn tin, truy cập dữ liệu và thông tin gói. Lưu lại mã đơn hàng, biên nhận thanh toán và kênh hỗ trợ. Đăng nhập ứng dụng quản lý chính thức để theo dõi dung lượng, thời hạn và các dịch vụ đang đăng ký.\n\nNếu thông tin hiển thị chưa đúng, liên hệ kênh hỗ trợ chính thức sớm nhất có thể. Không tiếp tục sử dụng trong thời gian dài với suy nghĩ rằng thông tin sẽ tự động được cập nhật.\n\n## Trường hợp mua SIM cho doanh nghiệp\n\nDoanh nghiệp cần xác định người quản lý bộ số, quy trình bàn giao khi nhân sự nghỉ việc và quyền truy cập các tài khoản gắn với thuê bao. Nên lập danh sách số, người sử dụng, gói cước, chi phí và ngày đối soát. Bộ số đẹp chỉ thực sự hiệu quả khi được quản trị như một tài sản vận hành.\n\n## Danh sách kiểm tra trước khi hoàn tất đơn\n\n- Đúng số điện thoại và đúng loại SIM đã chọn.\n- Giá mua, phí tháng và khuyến mại hiển thị rõ.\n- Người nhận và người đứng tên thuê bao đã được xác định.\n- Kênh gửi hồ sơ có bảo mật và có thể truy vết.\n- Có mã đơn hàng, chính sách hỗ trợ và thời gian dự kiến.\n\n## Kết luận\n\nĐăng ký chính chủ không chỉ là thủ tục mà còn là bước bảo vệ quyền sử dụng số điện thoại. Một quy trình tốt phải minh bạch từ lựa chọn sản phẩm, xác thực, thanh toán đến kích hoạt. Viettel SIM Store lưu trạng thái đơn hàng và hỗ trợ người mua đối soát từng bước, đồng thời khuyến nghị khách hàng không chia sẻ OTP hoặc thông tin đăng nhập cho bất kỳ ai.',NULL,'published',0,660,'Hướng dẫn đăng ký SIM chính chủ an toàn từ A đến Z','Chuẩn bị giấy tờ, kiểm tra thông tin, bảo vệ dữ liệu cá nhân và theo dõi trạng thái kích hoạt SIM theo một quy trình rõ ràng.','2026-12-15 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(4,1,'Ý nghĩa các đuôi số Thần Tài, Lộc Phát, Ông Địa','y-nghia-cac-duoi-so-than-tai-loc-phat-ong-dia','sim-so-dep','Giải mã nguồn gốc cách gọi 39, 79, 68, 86, 38 và 78, đồng thời hướng dẫn đánh giá một dãy số theo tính dễ nhớ và mục tiêu sử dụng.','Các tên gọi như Thần Tài, Lộc Phát hay Ông Địa hình thành từ cách đọc Hán Việt, quan niệm dân gian và thói quen của thị trường SIM số đẹp. Đây là lớp ý nghĩa văn hóa tạo cảm xúc cho người sử dụng, không phải bằng chứng về khả năng mang lại kết quả tài chính.\n\n## Đuôi 39 và 79: cách gọi Thần Tài\n\nTrong cộng đồng yêu số đẹp, 39 thường được gọi là Thần Tài nhỏ và 79 là Thần Tài lớn. Hai bộ số có nhịp đọc rõ, ngắn và dễ kết hợp với cấu trúc lặp. Khi xuất hiện ở cuối dãy, chúng tạo điểm nhấn thuận tiện cho việc giới thiệu số qua điện thoại.\n\nMột SIM có 39 hoặc 79 chưa chắc dễ nhớ nếu toàn bộ phần trước quá rời rạc. Hãy đọc cả mười chữ số, tìm nhịp lặp và xem bộ số có đứng ở vị trí dễ nhận biết không.\n\n## Đuôi 68 và 86: Lộc Phát và Phát Lộc\n\nSố 6 thường được liên tưởng đến “lộc”, số 8 liên tưởng đến “phát”. Vì vậy 68 và 86 được nhiều người kinh doanh quan tâm. Các cấu trúc 6868, 8686 hoặc kết hợp với cặp lặp có độ nhận diện cao hơn nhưng giá cũng có thể tăng đáng kể.\n\n- 68: thường được gọi là Lộc Phát.\n- 86: thường được gọi là Phát Lộc.\n- 6868: nhịp kép, dễ đọc và dễ ghi nhớ.\n- 8686: cấu trúc đảo, tạo cảm giác cân đối.\n\n## Đuôi 38 và 78: cách gọi Ông Địa\n\n38 và 78 thường được gắn với tên gọi Ông Địa trong quan niệm dân gian. Nhóm số này được một số khách hàng trong lĩnh vực bất động sản, xây dựng hoặc kinh doanh địa phương yêu thích. Ý nghĩa thực tế nhất vẫn nằm ở khả năng tạo câu chuyện và giúp người khác nhớ số.\n\n## Không nên chỉ nhìn bốn số cuối\n\nĐầu số ảnh hưởng đến độ quen thuộc; phần giữa quyết định nhịp chuyển; phần cuối tạo điểm nhấn. Một dãy cân đối thường có mối liên hệ giữa các nhóm, chẳng hạn lặp cặp, tiến đều hoặc đối xứng. Nếu chỉ mua phần đuôi đẹp nhưng toàn dãy khó đọc, hiệu quả nhận diện có thể không cao.\n\n### Bài kiểm tra ghi nhớ đơn giản\n\nĐọc số cho một người khác với tốc độ bình thường và không nhắc lại. Sau năm phút, hỏi họ còn nhớ được bao nhiêu chữ số. Bài kiểm tra này phản ánh giá trị sử dụng tốt hơn nhiều bảng chấm điểm tự động.\n\n## Chọn dạng số theo mục tiêu\n\nNgười xây dựng thương hiệu cá nhân nên ưu tiên nhịp đọc và cấu trúc gắn với tên hoặc lĩnh vực. Doanh nghiệp có thể chọn bộ số có cùng đầu, cùng phần giữa hoặc cùng cách kết thúc để tạo hệ thống. Người dùng cá nhân có thể kết hợp ngày sinh nhưng cần tránh công khai quá nhiều dữ liệu định danh.\n\n## Khoảng giá và tính thanh khoản\n\nGiá SIM số đẹp phụ thuộc độ hiếm, đầu số, cấu trúc, gói cước và nhu cầu thị trường. Không nên mặc định mọi số có cặp 68 đều có giá trị cao. Hãy so sánh các số cùng dạng, cùng đầu số và cùng loại thuê bao. Đặc biệt, cần xác nhận giá đã bao gồm những khoản nào.\n\n## Lưu ý về phong thủy và quảng cáo\n\nKhông có dãy số nào bảo đảm mang lại tài lộc. Những tuyên bố tuyệt đối nên được xem xét thận trọng. Đơn vị tư vấn chuyên nghiệp cần phân biệt rõ ý nghĩa dân gian, phân tích cấu trúc và thông tin dịch vụ thực tế.\n\n## Kết luận\n\nThần Tài, Lộc Phát và Ông Địa là những cách gọi giàu tính văn hóa, giúp người dùng tìm được dãy số có câu chuyện riêng. Hãy chọn bằng cả cảm xúc và tiêu chí thực tế: dễ nhớ, hợp ngân sách, chính chủ, gói cước rõ ràng và phù hợp mục tiêu sử dụng lâu dài.',NULL,'published',1,797,'Ý nghĩa các đuôi số Thần Tài, Lộc Phát, Ông Địa','Giải mã nguồn gốc cách gọi 39, 79, 68, 86, 38 và 78, đồng thời hướng dẫn đánh giá một dãy số theo tính dễ nhớ và mục tiêu sử dụng.','2026-12-12 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(5,1,'SIM số đẹp trong kinh doanh: khoản đầu tư nhận diện hay chi phí cảm tính?','sim-so-dep-trong-kinh-doanh-khoan-dau-tu-nhan-dien-hay-chi-phi-cam-tinh','kinh-doanh','Phân tích vai trò của số điện thoại trong thương hiệu, chăm sóc khách hàng và đo lường hiệu quả trước khi doanh nghiệp đầu tư.','Số điện thoại xuất hiện ở biển hiệu, website, quảng cáo, hợp đồng và kịch bản chăm sóc khách hàng. Một dãy số dễ nhớ có thể giảm ma sát khi khách hàng muốn liên hệ, nhưng không tự tạo ra doanh thu nếu trải nghiệm phía sau thiếu chuyên nghiệp. Doanh nghiệp nên đánh giá SIM số đẹp như một tài sản nhận diện có mục tiêu và chỉ số cụ thể.\n\n## Khi nào số đẹp tạo ra giá trị?\n\nGiá trị rõ nhất xuất hiện ở ngành có nhiều tương tác qua điện thoại: bán lẻ, tư vấn, vận chuyển, bất động sản, dịch vụ tài chính, sửa chữa và chăm sóc khách hàng. Khách nghe số trên radio, video hoặc từ nhân viên tư vấn chỉ có vài giây để ghi nhớ. Nhịp lặp và phần đuôi rõ ràng giúp giảm sai sót.\n\nVới doanh nghiệp chủ yếu giao tiếp qua ứng dụng hoặc biểu mẫu, số đẹp có thể ít tác động hơn. Khi đó, ngân sách nên ưu tiên hệ thống tổng đài, tốc độ phản hồi và chất lượng dữ liệu khách hàng.\n\n## Đừng mua số trước khi thiết kế luồng liên hệ\n\nHãy xác định số dùng cho tổng đài chung, bán hàng, hậu mãi hay từng chi nhánh. Một số duy nhất dễ truyền thông nhưng có thể gây quá tải. Bộ số phân vai rõ giúp vận hành tốt hơn nhưng cần quy tắc chuyển tiếp và đo lường thống nhất.\n\n- Số tổng đài thương hiệu dùng trên các kênh quảng cáo.\n- Số bán hàng gắn với hệ thống ghi nhận nguồn khách.\n- Số chăm sóc sau mua tách khỏi kênh tiếp nhận mới.\n- Số nội bộ hoặc thiết bị không cần đầu tư cấu trúc cao cấp.\n\n## Cách tính hiệu quả thay vì chỉ nhìn giá mua\n\nDoanh nghiệp có thể theo dõi tỷ lệ cuộc gọi đúng số, số cuộc gọi nhỡ, tỷ lệ khách nhớ số tổng đài, chi phí trên mỗi khách hàng và doanh thu qua kênh điện thoại. Nếu một số dễ nhớ giúp giảm chi phí truyền thông hoặc tăng tỷ lệ liên hệ, khoản đầu tư có cơ sở.\n\nGiá mua ban đầu chỉ là một phần. Cần cộng phí gói, thiết bị tổng đài, nhân sự tiếp nhận, chi phí thay đổi nhận diện và rủi ro phụ thuộc vào một thuê bao duy nhất.\n\n## Xây dựng bộ số cho đội ngũ\n\nMột bộ số có chung đầu hoặc chung phần đuôi tạo cảm giác thống nhất. Tuy nhiên, doanh nghiệp phải quản lý quyền sở hữu và bàn giao. Không nên để số quan trọng đứng tên cá nhân mà không có quy trình. Khi nhân sự nghỉ việc, quyền truy cập tài khoản gắn với số cần được thu hồi và thay đổi an toàn.\n\n## Kết hợp với CRM và chăm sóc khách hàng\n\nSố điện thoại chỉ tạo ra trải nghiệm tốt khi được kết nối với lịch sử tương tác. CRM giúp nhân viên nhận biết khách hàng, đơn hàng, nhu cầu và lần hỗ trợ trước. Hệ thống thông báo cuộc gọi nhỡ, phân công người xử lý và đo thời gian phản hồi sẽ có tác động lớn hơn việc chỉ sở hữu một dãy số đẹp.\n\n### Tiêu chí chọn giải pháp tích hợp\n\n- Có API hoặc webhook để đồng bộ trạng thái.\n- Phân quyền ai được xem và xuất dữ liệu cuộc gọi.\n- Lưu nhật ký thao tác và lịch sử chăm sóc.\n- Có cơ chế sao lưu, bảo mật và xử lý khi mất thiết bị.\n- Đáp ứng quy trình xin phép khi gửi tin nhắn tiếp thị.\n\n## Rủi ro cần kiểm soát\n\nĐịnh giá SIM số đẹp không hoàn toàn đồng nhất. Doanh nghiệp cần hóa đơn, thông tin nguồn gốc và điều kiện chuyển quyền sử dụng. Không nên mua dựa trên lời hứa tăng giá. Ngoài ra, việc công khai số tổng đài có thể dẫn đến cuộc gọi rác; cần chuẩn bị công cụ lọc và chính sách bảo vệ nhân sự.\n\n## Một kế hoạch triển khai hợp lý\n\nĐầu tiên, xác định vai trò của số trong hành trình khách hàng. Tiếp theo, chọn ba đến năm phương án cùng ngân sách và thử nghiệm khả năng ghi nhớ. Sau khi mua, cập nhật đồng bộ trên website, bản đồ, mạng xã hội, chữ ký email và tài liệu bán hàng. Cuối cùng, đo lường trong ít nhất một quý trước khi kết luận hiệu quả.\n\n## Kết luận\n\nSIM số đẹp có thể là khoản đầu tư nhận diện nếu gắn với chiến lược thương hiệu và hệ thống vận hành. Nó trở thành chi phí cảm tính khi doanh nghiệp mua vì xu hướng nhưng không có mục tiêu, quy trình hoặc chỉ số. Hãy bắt đầu bằng nhu cầu thật, chọn số minh bạch và xây dựng trải nghiệm chăm sóc xứng đáng với hình ảnh mà dãy số đại diện.',NULL,'published',1,934,'SIM số đẹp trong kinh doanh: khoản đầu tư nhận diện hay chi phí cảm tính?','Phân tích vai trò của số điện thoại trong thương hiệu, chăm sóc khách hàng và đo lường hiệu quả trước khi doanh nghiệp đầu tư.','2026-12-09 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42'),
(6,1,'eSIM là gì? Hướng dẫn chuyển đổi và sử dụng trên nhiều thiết bị','esim-la-gi-huong-dan-chuyen-doi-va-su-dung-tren-nhieu-thiet-bi','cong-nghe','Tìm hiểu ưu điểm, giới hạn, tính tương thích và các bước chuẩn bị trước khi chuyển từ SIM vật lý sang eSIM.','eSIM là thành phần thuê bao được tích hợp trong thiết bị và kích hoạt bằng hồ sơ điện tử thay vì lắp thẻ nhựa truyền thống. Công nghệ này giúp người dùng quản lý nhiều gói thuê bao thuận tiện hơn, nhưng vẫn cần kiểm tra khả năng tương thích và quy trình bảo mật trước khi chuyển đổi.\n\n## eSIM khác SIM vật lý ở điểm nào?\n\nSIM vật lý có thể tháo và chuyển nhanh giữa các thiết bị. eSIM được tải vào bộ nhớ bảo mật của máy bằng mã kích hoạt hoặc ứng dụng nhà mạng. Việc đổi thiết bị vì thế có thể cần cấp lại hồ sơ eSIM. Chất lượng sóng và tốc độ không mặc định cao hơn chỉ vì sử dụng eSIM; chúng phụ thuộc mạng, thiết bị và gói cước.\n\n## Lợi ích nổi bật\n\neSIM giải phóng khay SIM, phù hợp điện thoại mỏng, đồng hồ thông minh và người dùng cần hai thuê bao. Khi đi công tác, người dùng có thể giữ số chính và bổ sung gói dung lượng khác nếu thiết bị hỗ trợ. Việc kích hoạt từ xa cũng giảm thời gian chờ giao SIM vật lý.\n\n- Không lo làm mất hoặc gãy thẻ SIM.\n- Dễ quản lý nhiều hồ sơ thuê bao trên thiết bị tương thích.\n- Thuận tiện cho điện thoại hai SIM và thiết bị đeo.\n- Giảm thao tác tháo lắp khi chuyển gói hoặc thêm thuê bao.\n\n## Những giới hạn cần biết\n\nKhông phải thiết bị nào cũng hỗ trợ eSIM. Một mẫu máy có thể hỗ trợ ở thị trường này nhưng bị giới hạn ở thị trường khác. Số lượng hồ sơ lưu được và số eSIM hoạt động đồng thời cũng khác nhau. Khi máy hỏng, việc chuyển số sang thiết bị mới có thể cần hỗ trợ từ nhà mạng.\n\n## Kiểm tra tương thích trước khi mua\n\nXem mã thiết bị, khu vực phân phối và thông tin trong phần cài đặt mạng di động. Đừng chỉ dựa vào tên thương mại của điện thoại. Với đồng hồ hoặc máy tính bảng, cần kiểm tra loại gói cước và khả năng dùng độc lập hay phải ghép với điện thoại.\n\n## Quy trình kích hoạt an toàn\n\nKết nối Wi-Fi ổn định, mở phần thêm gói di động và quét mã được cung cấp qua kênh bảo mật. Không đăng ảnh mã QR lên mạng hoặc chuyển tiếp cho người khác. Sau khi kích hoạt, thử gọi, nhắn tin và truy cập dữ liệu trước khi xóa hồ sơ cũ.\n\n### Khi đổi điện thoại\n\n- Sao lưu dữ liệu và kiểm tra tài khoản đang gắn với số.\n- Liên hệ kênh hỗ trợ để biết có cần cấp lại eSIM không.\n- Không xóa hồ sơ trên máy cũ cho đến khi hiểu rõ quy trình chuyển.\n- Kiểm tra số mặc định cho cuộc gọi, dữ liệu và iMessage hoặc dịch vụ tương tự.\n\n## Dùng hai SIM sao cho hiệu quả?\n\nBạn có thể đặt một số cho công việc, một số cho cá nhân; hoặc dùng SIM chính để nghe gọi và eSIM cho dữ liệu. Hãy cấu hình số mặc định cho từng liên hệ và theo dõi biểu tượng mạng trước khi gọi. Khi ở nước ngoài, tắt chuyển vùng trên thuê bao không sử dụng để tránh phát sinh chi phí.\n\n## Bảo mật eSIM\n\neSIM không loại bỏ hoàn toàn rủi ro chiếm đoạt thuê bao. Người dùng vẫn cần bảo vệ tài khoản nhà mạng, email, mã khóa thiết bị và các bước xác thực. Nếu mất máy, hãy khóa thiết bị từ xa và liên hệ nhà mạng. Không chia sẻ OTP hoặc mã cấp lại eSIM.\n\n## Kết luận\n\neSIM phù hợp với người thích kích hoạt nhanh, dùng nhiều thuê bao hoặc thiết bị không có khay SIM. Trước khi chuyển đổi, cần kiểm tra đúng mã thiết bị, hiểu quy trình đổi máy và bảo vệ mã kích hoạt. Trên Viettel SIM Store, bạn có thể lọc riêng nhóm eSIM và xem gói dung lượng, phí tháng cùng trạng thái sản phẩm trước khi gửi yêu cầu kích hoạt.',NULL,'published',0,1071,'eSIM là gì? Hướng dẫn chuyển đổi và sử dụng trên nhiều thiết bị','Tìm hiểu ưu điểm, giới hạn, tính tương thích và các bước chuẩn bị trước khi chuyển từ SIM vật lý sang eSIM.','2026-12-06 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `badge` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `discount_type` varchar(20) DEFAULT NULL,
  `discount_value` decimal(12,2) DEFAULT NULL,
  `coupon_code` varchar(30) DEFAULT NULL,
  `target_type` varchar(30) NOT NULL DEFAULT 'all',
  `target_value` varchar(255) DEFAULT NULL,
  `minimum_tier_slug` varchar(30) DEFAULT NULL,
  `rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`rules`)),
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promotions_slug_unique` (`slug`),
  KEY `promotions_starts_at_index` (`starts_at`),
  KEY `promotions_ends_at_index` (`ends_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES
(1,'Tuần lễ SIM Lộc Phát','tuan-le-sim-loc-phat','ƯU ĐÃI 10%','Giảm đến 10% cho bộ số có dạng Lộc Phát 68, 86, 6868 và 8686 trong kho tuyển chọn.',NULL,'percent',10.00,'LOCPHAT10','pattern','Lộc phát',NULL,'{\"details\":[\"\\u00c1p d\\u1ee5ng cho SIM c\\u00f3 nh\\u00e3n L\\u1ed9c ph\\u00e1t v\\u00e0 tr\\u1ea1ng th\\u00e1i s\\u1eb5n s\\u00e0ng.\",\"Gi\\u1ea3m t\\u1ed1i \\u0111a 1.000.000\\u20ab tr\\u00ean m\\u1ed9t \\u0111\\u01a1n h\\u00e0ng.\",\"M\\u1ed7i kh\\u00e1ch h\\u00e0ng s\\u1eed d\\u1ee5ng m\\u1ed9t l\\u1ea7n trong th\\u1eddi gian ch\\u01b0\\u01a1ng tr\\u00ecnh.\",\"Kh\\u00f4ng c\\u1ed9ng d\\u1ed3n v\\u1edbi m\\u00e3 gi\\u1ea3m gi\\u00e1 kh\\u00e1c.\"],\"benefits\":[\"Gi\\u1ea3m tr\\u1ef1c ti\\u1ebfp \\u0111\\u1ebfn 10%\",\"Mi\\u1ec5n ph\\u00ed giao h\\u00e0ng to\\u00e0n qu\\u1ed1c\",\"T\\u01b0 v\\u1ea5n ch\\u1ecdn g\\u00f3i v\\u00e0 \\u0111\\u0103ng k\\u00fd ch\\u00ednh ch\\u1ee7\"],\"faqs\":[[\"M\\u00e3 c\\u00f3 \\u00e1p d\\u1ee5ng cho m\\u1ecdi \\u0111\\u1ea7u s\\u1ed1 kh\\u00f4ng?\",\"C\\u00f3, mi\\u1ec5n s\\u1ea3n ph\\u1ea9m \\u0111\\u01b0\\u1ee3c g\\u1eafn d\\u1ea1ng s\\u1ed1 L\\u1ed9c ph\\u00e1t v\\u00e0 \\u0111ang n\\u1eb1m trong danh s\\u00e1ch \\u00e1p d\\u1ee5ng.\"],[\"T\\u00f4i c\\u00f3 th\\u1ec3 gi\\u1eef s\\u1ed1 tr\\u01b0\\u1edbc r\\u1ed3i nh\\u1eadp m\\u00e3 sau kh\\u00f4ng?\",\"B\\u1ea1n c\\u00f3 th\\u1ec3 th\\u00eam SIM v\\u00e0o gi\\u1ecf v\\u00e0 nh\\u1eadp m\\u00e3 trong th\\u1eddi gian gi\\u1eef s\\u1ed1 tr\\u01b0\\u1edbc khi thanh to\\u00e1n.\"],[\"\\u01afu \\u0111\\u00e3i c\\u00f3 \\u00e1p d\\u1ee5ng cho eSIM kh\\u00f4ng?\",\"C\\u00f3 n\\u1ebfu eSIM \\u0111\\u01b0\\u1ee3c g\\u1eafn \\u0111\\u00fang d\\u1ea1ng s\\u1ed1 v\\u00e0 \\u0111\\u00e1p \\u1ee9ng c\\u00e1c \\u0111i\\u1ec1u ki\\u1ec7n c\\u00f2n l\\u1ea1i.\"]]}','2026-12-12 04:28:42','2027-01-21 04:28:42',1,1,1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,'Đặc quyền hội viên Vàng','dac-quyen-hoi-vien-vang','HỘI VIÊN VÀNG','Tặng ưu đãi 500.000₫, miễn phí vận chuyển và hỗ trợ ưu tiên cho thành viên từ hạng Vàng.',NULL,'fixed',500000.00,'VIP500','all',NULL,'gold','{\"details\":[\"T\\u00e0i kho\\u1ea3n c\\u1ea7n \\u0111\\u0103ng nh\\u1eadp v\\u00e0 \\u0111\\u1ea1t h\\u1ea1ng V\\u00e0ng ho\\u1eb7c VIP Kim c\\u01b0\\u01a1ng.\",\"\\u0110\\u01a1n h\\u00e0ng t\\u1ed1i thi\\u1ec3u 3.000.000\\u20ab.\",\"H\\u1ea1ng th\\u00e0nh vi\\u00ean \\u0111\\u01b0\\u1ee3c x\\u00e1c \\u0111\\u1ecbnh t\\u1ea1i th\\u1eddi \\u0111i\\u1ec3m thanh to\\u00e1n.\",\"Kh\\u00f4ng chuy\\u1ec3n nh\\u01b0\\u1ee3ng quy\\u1ec1n l\\u1ee3i gi\\u1eefa c\\u00e1c t\\u00e0i kho\\u1ea3n.\"],\"benefits\":[\"Gi\\u1ea3m ngay 500.000\\u20ab\",\"Mi\\u1ec5n ph\\u00ed v\\u1eadn chuy\\u1ec3n\",\"\\u01afu ti\\u00ean gi\\u1eef s\\u1ed1 v\\u00e0 ch\\u0103m s\\u00f3c ri\\u00eang\"],\"faqs\":[[\"L\\u00e0m sao bi\\u1ebft h\\u1ea1ng th\\u00e0nh vi\\u00ean c\\u1ee7a t\\u00f4i?\",\"\\u0110\\u0103ng nh\\u1eadp v\\u00e0 m\\u1edf trang t\\u00e0i kho\\u1ea3n \\u0111\\u1ec3 xem h\\u1ea1ng, \\u0111i\\u1ec3m v\\u00e0 chi ti\\u00eau t\\u00edch l\\u0169y.\"],[\"N\\u1ebfu \\u0111\\u01a1n b\\u1ecb h\\u1ee7y, m\\u00e3 c\\u00f3 d\\u00f9ng l\\u1ea1i \\u0111\\u01b0\\u1ee3c kh\\u00f4ng?\",\"H\\u1ec7 th\\u1ed1ng s\\u1ebd ho\\u00e0n quy\\u1ec1n s\\u1eed d\\u1ee5ng sau khi \\u0111\\u01a1n h\\u1ee7y \\u0111\\u01b0\\u1ee3c x\\u00e1c nh\\u1eadn.\"],[\"Th\\u00e0nh vi\\u00ean B\\u1ea1c c\\u00f3 tham gia \\u0111\\u01b0\\u1ee3c kh\\u00f4ng?\",\"Ch\\u01b0\\u01a1ng tr\\u00ecnh n\\u00e0y d\\u00e0nh t\\u1eeb h\\u1ea1ng V\\u00e0ng; th\\u00e0nh vi\\u00ean B\\u1ea1c c\\u00f3 th\\u1ec3 s\\u1eed d\\u1ee5ng c\\u00e1c \\u01b0u \\u0111\\u00e3i c\\u00f4ng khai kh\\u00e1c.\"]]}','2026-12-13 04:28:42','2027-02-02 04:28:42',1,1,2,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(3,'Combo SIM 5G siêu tốc','combo-sim-5g-sieu-toc','TẶNG DUNG LƯỢNG','Tặng thêm dung lượng tốc độ cao trong ba tháng đầu cho nhóm SIM dữ liệu 5G đủ điều kiện.',NULL,'gift',0.00,NULL,'sim_type','data',NULL,'{\"details\":[\"\\u00c1p d\\u1ee5ng cho s\\u1ea3n ph\\u1ea9m SIM d\\u1eef li\\u1ec7u 5G c\\u00f3 hi\\u1ec3n th\\u1ecb nh\\u00e3n ch\\u01b0\\u01a1ng tr\\u00ecnh.\",\"Thu\\u00ea bao c\\u1ea7n k\\u00edch ho\\u1ea1t th\\u00e0nh c\\u00f4ng trong th\\u1eddi gian quy \\u0111\\u1ecbnh.\",\"Dung l\\u01b0\\u1ee3ng t\\u1eb7ng th\\u00eam kh\\u00f4ng \\u0111\\u01b0\\u1ee3c chuy\\u1ec3n sang thu\\u00ea bao kh\\u00e1c.\",\"Chi ti\\u1ebft chu k\\u1ef3 \\u0111\\u01b0\\u1ee3c x\\u00e1c nh\\u1eadn tr\\u01b0\\u1edbc khi ho\\u00e0n t\\u1ea5t \\u0111\\u01a1n.\"],\"benefits\":[\"Dung l\\u01b0\\u1ee3ng t\\u1ed1c \\u0111\\u1ed9 cao trong 3 th\\u00e1ng\",\"H\\u1ed7 tr\\u1ee3 c\\u1ea5u h\\u00ecnh thi\\u1ebft b\\u1ecb\",\"Theo d\\u00f5i dung l\\u01b0\\u1ee3ng minh b\\u1ea1ch\"],\"faqs\":[[\"C\\u00f3 c\\u1ea7n nh\\u1eadp m\\u00e3 kh\\u00f4ng?\",\"Kh\\u00f4ng. H\\u1ec7 th\\u1ed1ng nh\\u1eadn di\\u1ec7n s\\u1ea3n ph\\u1ea9m v\\u00e0 \\u00e1p d\\u1ee5ng quy\\u1ec1n l\\u1ee3i t\\u1ef1 \\u0111\\u1ed9ng.\"],[\"Dung l\\u01b0\\u1ee3ng c\\u00f3 \\u0111\\u01b0\\u1ee3c c\\u1ed9ng d\\u1ed3n sang th\\u00e1ng sau kh\\u00f4ng?\",\"Dung l\\u01b0\\u1ee3ng \\u01b0u \\u0111\\u00e3i tu\\u00e2n theo chu k\\u1ef3 c\\u1ee7a g\\u00f3i v\\u00e0 kh\\u00f4ng m\\u1eb7c \\u0111\\u1ecbnh c\\u1ed9ng d\\u1ed3n.\"],[\"\\u0110i\\u1ec7n tho\\u1ea1i 4G c\\u00f3 d\\u00f9ng \\u0111\\u01b0\\u1ee3c kh\\u00f4ng?\",\"Thu\\u00ea bao v\\u1eabn c\\u00f3 th\\u1ec3 ho\\u1ea1t \\u0111\\u1ed9ng theo kh\\u1ea3 n\\u0103ng c\\u1ee7a thi\\u1ebft b\\u1ecb, nh\\u01b0ng \\u0111\\u1ec3 tr\\u1ea3i nghi\\u1ec7m 5G c\\u1ea7n m\\u00e1y t\\u01b0\\u01a1ng th\\u00edch v\\u00e0 v\\u00f9ng ph\\u1ee7 ph\\u00f9 h\\u1ee3p.\"]]}','2026-12-14 04:28:42','2027-02-14 04:28:42',1,1,3,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(4,'eSIM trực tuyến - Kích hoạt không chờ đợi','esim-truc-tuyen-kich-hoat-khong-cho-doi','KÍCH HOẠT NHANH','Miễn phí hỗ trợ chuyển đổi eSIM và hướng dẫn kích hoạt từ xa cho thiết bị tương thích.',NULL,'gift',0.00,'ESIMNOW','sim_type','esim',NULL,'{\"details\":[\"Kh\\u00e1ch h\\u00e0ng t\\u1ef1 ki\\u1ec3m tra thi\\u1ebft b\\u1ecb h\\u1ed7 tr\\u1ee3 eSIM tr\\u01b0\\u1edbc khi \\u0111\\u0103ng k\\u00fd.\",\"M\\u00e3 k\\u00edch ho\\u1ea1t \\u0111\\u01b0\\u1ee3c g\\u1eedi qua k\\u00eanh b\\u1ea3o m\\u1eadt sau khi x\\u00e1c th\\u1ef1c.\",\"Kh\\u00f4ng chia s\\u1ebb ho\\u1eb7c \\u0111\\u0103ng c\\u00f4ng khai m\\u00e3 QR eSIM.\",\"Ph\\u00ed g\\u00f3i c\\u01b0\\u1edbc v\\u00e0 gi\\u00e1 SIM v\\u1eabn \\u00e1p d\\u1ee5ng theo s\\u1ea3n ph\\u1ea9m \\u0111\\u00e3 ch\\u1ecdn.\"],\"benefits\":[\"Kh\\u00f4ng c\\u1ea7n ch\\u1edd giao SIM v\\u1eadt l\\u00fd\",\"H\\u01b0\\u1edbng d\\u1eabn k\\u00edch ho\\u1ea1t t\\u1eebng b\\u01b0\\u1edbc\",\"H\\u1ed7 tr\\u1ee3 ki\\u1ec3m tra t\\u01b0\\u01a1ng th\\u00edch\"],\"faqs\":[[\"M\\u00e1y x\\u00e1ch tay c\\u00f3 d\\u00f9ng \\u0111\\u01b0\\u1ee3c kh\\u00f4ng?\",\"Kh\\u1ea3 n\\u0103ng h\\u1ed7 tr\\u1ee3 ph\\u1ee5 thu\\u1ed9c m\\u00e3 m\\u00e1y v\\u00e0 th\\u1ecb tr\\u01b0\\u1eddng ph\\u00e2n ph\\u1ed1i; chuy\\u00ean vi\\u00ean s\\u1ebd h\\u1ed7 tr\\u1ee3 ki\\u1ec3m tra.\"],[\"C\\u00f3 th\\u1ec3 qu\\u00e9t l\\u1ea1i m\\u00e3 QR nhi\\u1ec1u l\\u1ea7n kh\\u00f4ng?\",\"T\\u00f9y h\\u1ed3 s\\u01a1 eSIM, m\\u00e3 c\\u00f3 th\\u1ec3 ch\\u1ec9 d\\u00f9ng m\\u1ed9t l\\u1ea7n. H\\u00e3y li\\u00ean h\\u1ec7 h\\u1ed7 tr\\u1ee3 khi \\u0111\\u1ed5i m\\u00e1y.\"],[\"T\\u00f4i c\\u00f3 gi\\u1eef SIM v\\u1eadt l\\u00fd c\\u0169 kh\\u00f4ng?\",\"Quy tr\\u00ecnh ph\\u1ee5 thu\\u1ed9c h\\u00ecnh th\\u1ee9c \\u0111\\u0103ng k\\u00fd m\\u1edbi hay chuy\\u1ec3n \\u0111\\u1ed5i; th\\u00f4ng tin s\\u1ebd \\u0111\\u01b0\\u1ee3c x\\u00e1c nh\\u1eadn tr\\u01b0\\u1edbc khi x\\u1eed l\\u00fd.\"]]}','2026-12-15 04:28:42','2027-02-26 04:28:42',1,1,4,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(5,'Săn số Thần Tài - Nhận quà cuối năm','san-so-than-tai-nhan-qua-cuoi-nam','QUÀ TẶNG ĐẶC BIỆT','Nhận bộ quà tặng chăm sóc thuê bao khi mua SIM có đuôi 39 hoặc 79 từ danh sách chương trình.',NULL,'gift',0.00,'THANTAI79','pattern','Thần tài',NULL,'{\"details\":[\"\\u00c1p d\\u1ee5ng cho SIM d\\u1ea1ng Th\\u1ea7n t\\u00e0i c\\u00f3 gi\\u00e1 t\\u1eeb 1.500.000\\u20ab.\",\"Qu\\u00e0 t\\u1eb7ng \\u0111\\u01b0\\u1ee3c g\\u1eedi c\\u00f9ng \\u0111\\u01a1n ho\\u1eb7c quy \\u0111\\u1ed5i theo danh m\\u1ee5c t\\u1ea1i th\\u1eddi \\u0111i\\u1ec3m mua.\",\"S\\u1ed1 l\\u01b0\\u1ee3ng qu\\u00e0 c\\u00f3 gi\\u1edbi h\\u1ea1n.\",\"Kh\\u00f4ng quy \\u0111\\u1ed5i qu\\u00e0 t\\u1eb7ng th\\u00e0nh ti\\u1ec1n m\\u1eb7t.\"],\"benefits\":[\"Qu\\u00e0 t\\u1eb7ng ch\\u0103m s\\u00f3c thu\\u00ea bao\",\"Mi\\u1ec5n ph\\u00ed t\\u01b0 v\\u1ea5n \\u00fd ngh\\u0129a d\\u00e3y s\\u1ed1\",\"Giao h\\u00e0ng v\\u00e0 \\u0111\\u1ed1i so\\u00e1t t\\u1eadn n\\u01a1i\"],\"faqs\":[[\"Qu\\u00e0 t\\u1eb7ng g\\u1ed3m nh\\u1eefng g\\u00ec?\",\"Danh m\\u1ee5c qu\\u00e0 \\u0111\\u01b0\\u1ee3c hi\\u1ec3n th\\u1ecb v\\u00e0 x\\u00e1c nh\\u1eadn t\\u1ea1i b\\u01b0\\u1edbc \\u0111\\u1eb7t h\\u00e0ng t\\u00f9y th\\u1eddi \\u0111i\\u1ec3m.\"],[\"C\\u00f3 th\\u1ec3 ch\\u1ecdn qu\\u00e0 kh\\u00f4ng?\",\"B\\u1ea1n c\\u00f3 th\\u1ec3 ch\\u1ecdn trong danh m\\u1ee5c c\\u00f2n h\\u00e0ng n\\u1ebfu ch\\u01b0\\u01a1ng tr\\u00ecnh cho ph\\u00e9p.\"],[\"Mua hai SIM c\\u00f3 nh\\u1eadn hai qu\\u00e0 kh\\u00f4ng?\",\"Quy\\u1ec1n l\\u1ee3i \\u0111\\u01b0\\u1ee3c t\\u00ednh theo t\\u1eebng s\\u1ea3n ph\\u1ea9m \\u0111\\u1ee7 \\u0111i\\u1ec1u ki\\u1ec7n, trong gi\\u1edbi h\\u1ea1n ch\\u01b0\\u01a1ng tr\\u00ecnh.\"]]}','2026-12-16 04:28:42','2027-03-10 04:28:42',0,1,5,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(6,'Ưu đãi khách hàng mới - Kết nối đầu tiên','uu-dai-khach-hang-moi-ket-noi-dau-tien','KHÁCH HÀNG MỚI','Giảm 150.000₫ cho đơn SIM đầu tiên và tặng điểm thành viên sau khi hoàn tất thanh toán.',NULL,'fixed',150000.00,'WELCOME150','all',NULL,NULL,'{\"details\":[\"D\\u00e0nh cho t\\u00e0i kho\\u1ea3n ch\\u01b0a c\\u00f3 \\u0111\\u01a1n h\\u00e0ng ho\\u00e0n t\\u1ea5t.\",\"\\u0110\\u01a1n h\\u00e0ng t\\u1ed1i thi\\u1ec3u 1.000.000\\u20ab.\",\"M\\u1ed7i s\\u1ed1 \\u0111i\\u1ec7n tho\\u1ea1i v\\u00e0 t\\u00e0i kho\\u1ea3n ch\\u1ec9 nh\\u1eadn \\u01b0u \\u0111\\u00e3i m\\u1ed9t l\\u1ea7n.\",\"\\u0110i\\u1ec3m th\\u01b0\\u1edfng \\u0111\\u01b0\\u1ee3c c\\u1ed9ng sau khi \\u0111\\u01a1n chuy\\u1ec3n sang ho\\u00e0n t\\u1ea5t.\"],\"benefits\":[\"Gi\\u1ea3m ngay 150.000\\u20ab\",\"Nh\\u1eadn \\u0111i\\u1ec3m th\\u00e0nh vi\\u00ean \\u0111\\u1ea7u ti\\u00ean\",\"Theo d\\u00f5i \\u0111\\u01a1n v\\u00e0 h\\u1ed7 tr\\u1ee3 sau mua\"],\"faqs\":[[\"Kh\\u00e1ch v\\u00e3ng lai c\\u00f3 d\\u00f9ng \\u0111\\u01b0\\u1ee3c kh\\u00f4ng?\",\"B\\u1ea1n c\\u1ea7n t\\u1ea1o ho\\u1eb7c \\u0111\\u0103ng nh\\u1eadp t\\u00e0i kho\\u1ea3n \\u0111\\u1ec3 h\\u1ec7 th\\u1ed1ng x\\u00e1c \\u0111\\u1ecbnh \\u0111\\u01a1n \\u0111\\u1ea7u ti\\u00ean v\\u00e0 c\\u1ed9ng \\u0111i\\u1ec3m.\"],[\"T\\u00f4i \\u0111\\u00e3 t\\u1eebng h\\u1ee7y \\u0111\\u01a1n th\\u00ec c\\u00f3 d\\u00f9ng \\u0111\\u01b0\\u1ee3c kh\\u00f4ng?\",\"C\\u00f3 th\\u1ec3, n\\u1ebfu t\\u00e0i kho\\u1ea3n ch\\u01b0a c\\u00f3 \\u0111\\u01a1n ho\\u00e0n t\\u1ea5t v\\u00e0 v\\u1eabn \\u0111\\u00e1p \\u1ee9ng \\u0111i\\u1ec1u ki\\u1ec7n ch\\u1ed1ng l\\u1ea1m d\\u1ee5ng.\"],[\"M\\u00e3 \\u00e1p d\\u1ee5ng c\\u00f9ng quy\\u1ec1n l\\u1ee3i th\\u00e0nh vi\\u00ean kh\\u00f4ng?\",\"Quy\\u1ec1n l\\u1ee3i t\\u00edch \\u0111i\\u1ec3m v\\u1eabn \\u0111\\u01b0\\u1ee3c ghi nh\\u1eadn; vi\\u1ec7c c\\u1ed9ng d\\u1ed3n gi\\u1ea3m gi\\u00e1 ph\\u1ee5 thu\\u1ed9c ch\\u00ednh s\\u00e1ch t\\u1ea1i b\\u01b0\\u1edbc thanh to\\u00e1n.\"]]}','2026-12-17 04:28:42','2027-03-22 04:28:42',0,1,6,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `role_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `assigned_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`role_id`,`user_id`),
  KEY `role_user_user_id_foreign` (`user_id`),
  KEY `role_user_assigned_by_foreign` (`assigned_by`),
  CONSTRAINT `role_user_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES
(1,1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,2,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(5,3,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(7,4,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(8,5,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(9,6,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,7,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,8,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,9,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,10,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,11,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,12,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,13,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,14,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,15,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,16,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,17,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,18,1,'2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'Quản trị tối cao','super_admin','Toàn quyền hệ thống',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,'Quản trị hệ thống','system_admin','Cấu hình, người dùng, phân quyền và nhật ký',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,'Quản lý kinh doanh','business_manager','Điều hành bán hàng và báo cáo',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(4,'Quản lý bán hàng','sales_manager','Quản lý đơn hàng, SIM và nhân viên bán hàng',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(5,'Nhân viên bán hàng','sales_staff','Tư vấn và xử lý đơn hàng',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(6,'Quản lý kho','warehouse_manager','Điều hành kho và sản phẩm',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(7,'Nhân viên kho','warehouse_staff','Cập nhật kho SIM',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(8,'Tiếp thị','marketing','Tin tức, khuyến mại và nội dung trang bán hàng',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(9,'Chăm sóc khách hàng','customer_service','Hỗ trợ, khách hàng và thành viên',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(10,'Kế toán','accountant','Đơn hàng, thanh toán và báo cáo',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,'Khách hàng','customer','Tài khoản mua hàng',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(40) NOT NULL DEFAULT 'general',
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'string',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_group_is_public_index` (`group`,`is_public`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'general','site_name','Viettel SIM Store','string',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,'general','hotline','1800 8098','string',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,'general','support_email','support@viettel-sim.vn','string',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(4,'general','company_address','285 Cách Mạng Tháng Tám, Quận 10, TP. Hồ Chí Minh','string',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(5,'general','free_shipping_threshold','1000000','integer',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(6,'general','reservation_minutes','15','integer',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(7,'general','maintenance_notice','','string',1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(8,'general','site_tagline','Số đẹp nâng tầm kết nối','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(9,'general','working_hours','08:00–22:00, từ thứ Hai đến Chủ nhật','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(10,'general','points_per_10000','1','integer',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(11,'general','points_expiry_months','24','integer',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(12,'general','birthday_bonus_points','200','integer',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(13,'general','seo_title','Viettel SIM Store - SIM số đẹp chính chủ','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(14,'general','seo_description','Kho SIM Viettel số đẹp, 5G, trả trước và trả sau.','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(15,'general','zalo_oa_url','https://zalo.me/18008098','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(16,'general','facebook_page_url','https://facebook.com/vietteltelecom','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(17,'general','messenger_url','https://m.me/vietteltelecom','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(18,'general','sms_provider','Viettel Brandname','string',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(19,'general','login_attempts','5','integer',1,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(20,'general','session_timeout_minutes','120','integer',1,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sims`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sims` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `warehouse_id` bigint(20) unsigned NOT NULL,
  `sku` varchar(40) NOT NULL,
  `phone_number` varchar(10) NOT NULL,
  `prefix` varchar(4) NOT NULL,
  `sim_type` varchar(20) NOT NULL,
  `number_patterns` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`number_patterns`)),
  `package_name` varchar(255) DEFAULT NULL,
  `data_allowance` varchar(255) DEFAULT NULL,
  `voice_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `sms_allowance` int(10) unsigned NOT NULL DEFAULT 0,
  `commitment_months` smallint(5) unsigned NOT NULL DEFAULT 0,
  `monthly_fee` bigint(20) unsigned NOT NULL DEFAULT 0,
  `cost_price` bigint(20) unsigned NOT NULL DEFAULT 0,
  `price` bigint(20) unsigned NOT NULL,
  `original_price` bigint(20) unsigned DEFAULT NULL,
  `iccid` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'available',
  `reserved_until` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sims_sku_unique` (`sku`),
  UNIQUE KEY `sims_phone_number_unique` (`phone_number`),
  UNIQUE KEY `sims_iccid_unique` (`iccid`),
  KEY `sims_category_id_foreign` (`category_id`),
  KEY `sims_warehouse_id_foreign` (`warehouse_id`),
  KEY `sims_status_is_active_price_index` (`status`,`is_active`,`price`),
  KEY `sims_prefix_sim_type_index` (`prefix`,`sim_type`),
  KEY `sims_is_featured_created_at_index` (`is_featured`,`created_at`),
  CONSTRAINT `sims_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `sims_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sims` WRITE;
/*!40000 ALTER TABLE `sims` DISABLE KEYS */;
INSERT INTO `sims` VALUES
(1,1,1,'VT-0988886868','0988886868','098','prepaid','[\"L\\u1ed9c ph\\u00e1t\",\"D\\u1ec5 nh\\u1edb\"]','SD90','1.5GB/ngày',0,0,0,90000,6930000,9900000,11088000,'8984041000000000000','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(2,3,2,'VT-0977777979','0977777979','097','postpaid','[\"T\\u1ee9 qu\\u00fd\",\"G\\u00e1nh \\u0111\\u1ea3o\"]','V120B','2GB/ngày',50,50,12,120000,8750000,12500000,14000000,'8984041000000000001','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(3,4,3,'VT-0966668686','0966668686','096','data','[\"T\\u1ee9 qu\\u00fd\",\"L\\u1ed9c ph\\u00e1t\"]','5G150','4GB/ngày',100,100,0,150000,11760000,16800000,18816000,'8984041000000000002','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(4,5,1,'VT-0868686868','0868686868','086','esim','[\"L\\u1ed9c ph\\u00e1t\",\"D\\u1ec5 nh\\u1edb\"]','SD90','1.5GB/ngày',0,0,0,90000,15399999,22000000,24640000,'8984041000000000003','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(5,1,2,'VT-0399993939','0399993939','039','prepaid','[\"T\\u1ee9 qu\\u00fd\",\"G\\u00e1nh \\u0111\\u1ea3o\"]','V120B','2GB/ngày',50,50,0,120000,10150000,14500000,16240000,'8984041000000000004','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(6,3,3,'VT-0388883838','0388883838','038','postpaid','[\"T\\u1ee9 qu\\u00fd\",\"G\\u00e1nh \\u0111\\u1ea3o\"]','5G150','4GB/ngày',100,100,12,150000,9660000,13800000,15456000,'8984041000000000005','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(7,4,1,'VT-0376868686','0376868686','037','data','[\"L\\u1ed9c ph\\u00e1t\",\"D\\u1ec5 nh\\u1edb\"]','SD90','1.5GB/ngày',0,0,0,90000,4340000,6200000,6944000,'8984041000000000006','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(8,5,2,'VT-0367896789','0367896789','036','esim','[\"Ti\\u1ebfn l\\u00ean\",\"D\\u1ec5 nh\\u1edb\"]','V120B','2GB/ngày',50,50,0,120000,5950000,8500000,9520000,'8984041000000000007','available',NULL,1,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(9,1,3,'VT-0353535353','0353535353','035','prepaid','[\"G\\u00e1nh \\u0111\\u1ea3o\",\"D\\u1ec5 nh\\u1edb\"]','5G150','4GB/ngày',100,100,0,150000,3360000,4800000,5376000,'8984041000000000008','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(10,3,1,'VT-0345678989','0345678989','034','postpaid','[\"Ti\\u1ebfn l\\u00ean\",\"D\\u1ec5 nh\\u1edb\"]','SD90','1.5GB/ngày',0,0,12,90000,4129999,5900000,6608000,'8984041000000000009','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(11,4,2,'VT-0333336868','0333336868','033','data','[\"Ng\\u0169 qu\\u00fd\",\"L\\u1ed9c ph\\u00e1t\"]','V120B','2GB/ngày',50,50,0,120000,22400000,32000000,35840000,'8984041000000000010','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(12,5,3,'VT-0322227979','0322227979','032','esim','[\"Ng\\u0169 qu\\u00fd\",\"Th\\u1ea7n t\\u00e0i\"]','5G150','4GB/ngày',100,100,0,150000,19950000,28500000,31920000,'8984041000000000011','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(13,1,1,'VT-0981268686','0981268686','098','prepaid','[\"L\\u1ed9c ph\\u00e1t\"]','SD90','1.5GB/ngày',0,0,0,90000,1750000,2500000,2800000,'8984041000000000012','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(14,3,2,'VT-0972686868','0972686868','097','postpaid','[\"L\\u1ed9c ph\\u00e1t\"]','V120B','2GB/ngày',50,50,12,120000,2029999,2900000,3248000,'8984041000000000013','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(15,4,3,'VT-0968397979','0968397979','096','data','[\"Th\\u1ea7n t\\u00e0i\"]','5G150','4GB/ngày',100,100,0,150000,1260000,1800000,2016000,'8984041000000000014','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(16,5,1,'VT-0865393939','0865393939','086','esim','[\"Th\\u1ea7n t\\u00e0i\"]','SD90','1.5GB/ngày',0,0,0,90000,1120000,1600000,1792000,'8984041000000000015','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(17,1,2,'VT-0395686789','0395686789','039','prepaid','[\"Ti\\u1ebfn l\\u00ean\"]','V120B','2GB/ngày',50,50,0,120000,1540000,2200000,2464000,'8984041000000000016','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(18,3,3,'VT-0381256868','0381256868','038','postpaid','[\"L\\u1ed9c ph\\u00e1t\"]','5G150','4GB/ngày',100,100,12,150000,840000,1200000,1344000,'8984041000000000017','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(19,4,1,'VT-0372467979','0372467979','037','data','[\"Th\\u1ea7n t\\u00e0i\"]','SD90','1.5GB/ngày',0,0,0,90000,944999,1350000,1512000,'8984041000000000018','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(20,5,2,'VT-0361352468','0361352468','036','esim','[\"D\\u1ec5 nh\\u1edb\"]','V120B','2GB/ngày',50,50,0,120000,623000,890000,996800,'8984041000000000019','sold',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(21,2,3,'VT-0352468135','0352468135','035','prepaid','[\"D\\u1ec5 nh\\u1edb\"]','5G150','4GB/ngày',100,100,0,150000,455000,650000,728000,'8984041000000000020','reserved','2026-12-23 04:28:42',0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(22,3,1,'VT-0341357246','0341357246','034','postpaid','[\"D\\u1ec5 nh\\u1edb\"]','SD90','1.5GB/ngày',0,0,12,90000,385000,550000,616000,'8984041000000000021','reserved','2026-12-23 04:28:42',0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:42',NULL),
(23,4,2,'VT-0332468246','0332468246','033','data','[\"G\\u00e1nh \\u0111\\u1ea3o\"]','V120B','2GB/ngày',50,50,0,120000,665000,950000,1064000,'8984041000000000022','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(24,5,3,'VT-0321357135','0321357135','032','esim','[\"G\\u00e1nh \\u0111\\u1ea3o\"]','5G150','4GB/ngày',100,100,0,150000,595000,850000,952000,'8984041000000000023','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(25,1,1,'VT-0985123456','0985123456','098','prepaid','[\"Ti\\u1ebfn l\\u00ean\"]','SD90','1.5GB/ngày',0,0,0,90000,2450000,3500000,3920000,'8984041000000000024','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(26,3,2,'VT-0976123456','0976123456','097','postpaid','[\"Ti\\u1ebfn l\\u00ean\"]','V120B','2GB/ngày',50,50,12,120000,2240000,3200000,3584000,'8984041000000000025','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(27,4,3,'VT-0965121212','0965121212','096','data','[\"D\\u1ec5 nh\\u1edb\"]','5G150','4GB/ngày',100,100,0,150000,770000,1100000,1232000,'8984041000000000026','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(28,5,1,'VT-0863123123','0863123123','086','esim','[\"D\\u1ec5 nh\\u1edb\"]','SD90','1.5GB/ngày',0,0,0,90000,693000,990000,1108800,'8984041000000000027','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(29,2,2,'VT-0395123456','0395123456','039','prepaid','[\"Ti\\u1ebfn l\\u00ean\"]','V120B','2GB/ngày',50,50,0,120000,1014999,1450000,1624000,'8984041000000000028','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL),
(30,3,3,'VT-0386121212','0386121212','038','postpaid','[\"D\\u1ec5 nh\\u1edb\"]','5G150','4GB/ngày',100,100,12,150000,553000,790000,884800,'8984041000000000029','available',NULL,0,1,'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.','2026-12-22 04:28:41','2026-12-22 04:28:41',NULL);
/*!40000 ALTER TABLE `sims` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `support_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `support_conversations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(15) DEFAULT NULL,
  `channel` varchar(20) NOT NULL DEFAULT 'web',
  `status` varchar(20) NOT NULL DEFAULT 'open',
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `support_conversations_uuid_unique` (`uuid`),
  KEY `support_conversations_user_id_foreign` (`user_id`),
  KEY `support_conversations_assigned_to_foreign` (`assigned_to`),
  KEY `support_conversations_status_index` (`status`),
  KEY `support_conversations_priority_index` (`priority`),
  KEY `support_conversations_last_message_at_index` (`last_message_at`),
  CONSTRAINT `support_conversations_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `support_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `support_conversations` WRITE;
/*!40000 ALTER TABLE `support_conversations` DISABLE KEYS */;
INSERT INTO `support_conversations` VALUES
(1,'289bf0bd-2be5-4c67-ab91-2e3120c0f4e2',7,6,'Tư vấn chọn SIM Lộc Phát','Nguyễn Khánh Hằng','customer@viettel-sim.vn','0961000010','web','open','high','2026-12-22 04:28:42','2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `support_conversations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `support_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `support_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `support_conversation_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `sender_type` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `support_messages_user_id_foreign` (`user_id`),
  KEY `support_messages_support_conversation_id_created_at_index` (`support_conversation_id`,`created_at`),
  CONSTRAINT `support_messages_support_conversation_id_foreign` FOREIGN KEY (`support_conversation_id`) REFERENCES `support_conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `support_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `support_messages` WRITE;
/*!40000 ALTER TABLE `support_messages` DISABLE KEYS */;
INSERT INTO `support_messages` VALUES
(1,1,7,'customer','Tôi muốn tìm số đuôi 6868 trong ngân sách dưới 5 triệu.',NULL,0,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42'),
(2,1,6,'staff','Chào anh/chị, em đã lọc một số lựa chọn phù hợp và sẽ gửi ngay trong ít phút.',NULL,0,NULL,'2026-12-22 04:28:42','2026-12-22 04:28:42');
/*!40000 ALTER TABLE `support_messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `department` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `hired_at` date DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_code_unique` (`code`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  KEY `users_role_status_index` (`role`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'NV0001','Nguyễn Minh Quản Trị','admin@viettel-sim.vn','0981000001',NULL,NULL,NULL,'$2y$12$/rJoiCx3vrolLvxBGTE5BuNRAh6ZYjaaauPox4/j9JvglS/sjHjdO','admin','active','Công nghệ thông tin','Quản trị hệ thống','2023-01-10',NULL,NULL,'2026-12-22 04:28:40','2026-12-22 04:28:40'),
(2,'NV0002','Trần Hoàng Nam','manager@viettel-sim.vn','0971000002',NULL,NULL,NULL,'$2y$12$F4.YKYbl2v689oPixEdizudbn4l6ByStQlM8q/VAMfopwRFqo8YWK','manager','active','Kinh doanh','Trưởng phòng kinh doanh','2023-05-15',NULL,NULL,'2026-12-22 04:28:40','2026-12-22 04:28:40'),
(3,'NV0003','Lê Minh Bán Hàng','sales@viettel-sim.vn','0961000003',NULL,NULL,NULL,'$2y$12$Is4HmRrXCYLi9sgBpPsiWeKYGZ7YjHPA2VOLLSFJ3NDPA1/1K9ieG','sales','active','Kinh doanh','Nhân viên bán hàng','2025-12-22',NULL,NULL,'2026-12-22 04:28:40','2026-12-22 04:28:40'),
(4,'NV0004','Phạm Thu Kho Vận','warehouse@viettel-sim.vn','0961000004',NULL,NULL,NULL,'$2y$12$MHhk8XGajIkwtbWJ9kaix.Yq41lNCZUDjoXf1Rq79H9UG8KAd3cni','warehouse','active','Kho vận','Nhân viên kho','2025-12-22',NULL,NULL,'2026-12-22 04:28:40','2026-12-22 04:28:40'),
(5,'NV0005','Võ Anh Tiếp Thị','marketing@viettel-sim.vn','0961000005',NULL,NULL,NULL,'$2y$12$f/PUW7C5UAvqITzXTHvshuKEc4UMSdVd4ASA471cZtpqVfyDtpiF.','sales','active','Tiếp thị','Chuyên viên tiếp thị','2025-12-22',NULL,NULL,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(6,'NV0006','Đỗ Hà Chăm Sóc','support@viettel-sim.vn','0961000006',NULL,NULL,NULL,'$2y$12$nZ6UzSCfMn3MEXG6AeqQHOoDM69IK5kx9aiv4hYhuCdCeCCsh/3Rq','sales','active','Chăm sóc khách hàng','Chuyên viên CSKH','2025-12-22',NULL,NULL,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(7,'KH000001','Nguyễn Khánh Hằng','customer@viettel-sim.vn','0961000010',NULL,NULL,NULL,'$2y$12$T.Mw1xeRewmKrmVjOAZe9.Hd96u9H5g2Zm67xyI.VgS4GmT/cMM6S','customer','active',NULL,NULL,NULL,NULL,NULL,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(8,'KH352904','Diêm Mẫn','duong.cat@example.com','0924228838',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'v0ZMgCzxKD','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(9,'KH060464','Vương Nghi','thang.buu@example.com','0905500698',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'Ua1Y09U86u','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(10,'KH693531','Bác. Bàng Đức','buong@example.net','0946198343',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'Y3n3S4o9ag','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(11,'KH297392','Chú. Diêm Luận','ly.trieu@example.com','0924374161',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'cRs3WePq8F','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(12,'KH004028','Cù Ngân','yen25@example.org','0947189864',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'f5yJNvhF5T','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(13,'KH907288','Chị. Đàm Khả Mẫn','hoi67@example.org','0966470881',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'UQjZDFxSQu','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(14,'KH801286','Bành Nguyên Thường','hien.yen@example.net','0911039663',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'1YE0o1cy3Y','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(15,'KH315893','Cụ. Hùng Khuê','mthinh@example.com','0971160056',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'IzV5thITNB','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(16,'KH827887','Cụ. Đồng Lạc Đoàn','ton.ngan@example.net','0933943179',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'3DxfSLx1eE','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(17,'KH123253','Cô. Viên Thủy Hoài','danh.phu@example.org','0943426507',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'xDVYbv2l5M','2026-12-22 04:28:41','2026-12-22 04:28:41'),
(18,'KH409574','Mẫn Đắc Mỹ','hhang@example.org','0919741235',NULL,NULL,'2026-12-22 04:28:41','$2y$12$ygYysvzADLtgqMfYZa.6D.U4Cp3aJodHm1vEp2ET8hqdr/.dSaqsm','customer','active',NULL,NULL,NULL,NULL,'bMwOo4UYez','2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `manager_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warehouses_code_unique` (`code`),
  KEY `warehouses_manager_id_foreign` (`manager_id`),
  CONSTRAINT `warehouses_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
INSERT INTO `warehouses` VALUES
(1,'KHO-HCM01','Kho trung tâm TP. Hồ Chí Minh','02862556688','285 Cách Mạng Tháng Tám, Quận 10, TP. Hồ Chí Minh',2,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(2,'KHO-HN01','Kho trung tâm Hà Nội','02462556688','1 Giang Văn Minh, Ba Đình, Hà Nội',1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),
(3,'KHO-DN01','Kho khu vực Đà Nẵng','02366255668','95 Hùng Vương, Hải Châu, Đà Nẵng',2,1,'2026-12-22 04:28:41','2026-12-22 04:28:41');
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

