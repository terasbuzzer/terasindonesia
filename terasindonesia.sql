-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for teras_buzzer
CREATE DATABASE IF NOT EXISTS `teras_buzzer` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `teras_buzzer`;

-- Dumping structure for table teras_buzzer.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_module_created_at_index` (`module`,`created_at`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.activity_logs: ~34 rows (approximately)
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `metadata`, `created_at`) VALUES
	(1, 1, 'seed', 'System', 'Inisialisasi data demo Sistem Invoice & BAST Teras Buzzer.', '127.0.0.1', NULL, '2026-12-27 23:08:51'),
	(2, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-27 23:09:07'),
	(3, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-27 23:10:17'),
	(4, NULL, 'client_access', 'ClientPortal', 'Klien CV Kopi Senja Sejahtera masuk menggunakan kode DOC-2026-002-TRX547.', '127.0.0.1', NULL, '2026-12-27 23:11:38'),
	(5, 1, 'login', 'Auth', 'Andi Wijaya (Super Admin) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-27 23:12:24'),
	(6, 1, 'logout', 'Auth', 'Andi Wijaya keluar dari sistem.', '127.0.0.1', NULL, '2026-12-27 23:24:18'),
	(7, 1, 'login', 'Auth', 'Andi Wijaya (Super Admin) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-27 23:37:09'),
	(8, 1, 'logout', 'Auth', 'Andi Wijaya keluar dari sistem.', '127.0.0.1', NULL, '2026-12-27 23:37:59'),
	(9, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-27 23:38:17'),
	(10, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-27 23:39:18'),
	(11, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-27 23:40:44'),
	(12, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-27 23:41:50'),
	(13, NULL, 'pdf', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi mengunduh PDF invoice INV/TB/202612/0001.', '127.0.0.1', NULL, '2026-12-27 23:42:14'),
	(14, 2, 'login', 'Auth', 'Dina Marlina (Admin / Staff) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-27 23:43:22'),
	(15, 2, 'logout', 'Auth', 'Dina Marlina keluar dari sistem.', '127.0.0.1', NULL, '2026-12-27 23:43:38'),
	(16, 1, 'login', 'Auth', 'Andi Wijaya (Super Admin) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-27 23:43:42'),
	(17, 1, 'create', 'Invoice', 'Membuat invoice INV/TB/202612/0004.', '127.0.0.1', NULL, '2026-12-27 23:59:28'),
	(18, 1, 'status', 'Invoice', 'Mengubah status invoice INV/TB/202612/0004 ke Draft.', '127.0.0.1', NULL, '2026-12-27 23:59:33'),
	(19, 1, 'status', 'Invoice', 'Mengubah status invoice INV/TB/202612/0004 ke Dikirim.', '127.0.0.1', NULL, '2026-12-27 23:59:38'),
	(20, 1, 'logout', 'Auth', 'Andi Wijaya keluar dari sistem.', '127.0.0.1', NULL, '2026-12-27 23:59:44'),
	(21, 1, 'login', 'Auth', 'Andi Wijaya (Super Admin) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-28 00:00:23'),
	(22, 1, 'payment', 'Invoice', 'Mencatat pembayaran untuk INV/TB/202612/0004 sebesar Rp200.000', '127.0.0.1', NULL, '2026-12-28 00:00:27'),
	(23, 1, 'regenerate_code', 'Klien', 'Memperbarui kode akses klien CV Kopi Senja Sejahtera menjadi DOC-2026-002-TRX393.', '127.0.0.1', NULL, '2026-12-28 00:01:15'),
	(24, 1, 'client_access', 'ClientPortal', 'Klien CV Kopi Senja Sejahtera masuk menggunakan kode DOC-2026-002-TRX393.', '127.0.0.1', NULL, '2026-12-28 00:01:18'),
	(25, 1, 'client_access', 'ClientPortal', 'Klien CV Kopi Senja Sejahtera masuk menggunakan kode DOC-2026-002-TRX393.', '127.0.0.1', NULL, '2026-12-28 00:02:10'),
	(26, 1, 'status', 'Invoice', 'Mengubah status invoice INV/TB/202612/0004 ke Dibayar Sebagian.', '127.0.0.1', NULL, '2026-12-28 00:02:56'),
	(27, 1, 'logout', 'Auth', 'Andi Wijaya keluar dari sistem.', '127.0.0.1', NULL, '2026-12-28 00:03:02'),
	(28, NULL, 'client_access', 'ClientPortal', 'Klien CV Kopi Senja Sejahtera masuk menggunakan kode DOC-2026-002-TRX393.', '127.0.0.1', NULL, '2026-12-28 00:03:07'),
	(29, 1, 'login', 'Auth', 'Andi Wijaya (Super Admin) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-28 00:03:33'),
	(30, 1, 'create', 'BAST', 'Membuat BAST BAST/TB/202612/0002.', '127.0.0.1', NULL, '2026-12-28 00:04:50'),
	(31, 1, 'logout', 'Auth', 'Andi Wijaya keluar dari sistem.', '127.0.0.1', NULL, '2026-12-28 00:14:58'),
	(32, NULL, 'client_access', 'ClientPortal', 'Klien PT Nusantara Digital Kreasi masuk menggunakan kode DOC-2026-001-TRX892.', '127.0.0.1', NULL, '2026-12-28 00:15:28'),
	(33, 1, 'login', 'Auth', 'Andi Wijaya (Super Admin) masuk ke sistem internal.', '127.0.0.1', NULL, '2026-12-28 00:15:45'),
	(34, 1, 'logout', 'Auth', 'Andi Wijaya keluar dari sistem.', '127.0.0.1', NULL, '2026-12-28 00:15:58');

-- Dumping structure for table teras_buzzer.basts
CREATE TABLE IF NOT EXISTS `basts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bast_number` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `handover_date` date NOT NULL,
  `first_party_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_party_position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Project Manager',
  `first_party_company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Teras Buzzer',
  `second_party_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `second_party_position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PIC Klien',
  `second_party_company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `condition_status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `first_party_signature` longtext COLLATE utf8mb4_unicode_ci,
  `second_party_signature` longtext COLLATE utf8mb4_unicode_ci,
  `signed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `basts_bast_number_unique` (`bast_number`),
  KEY `basts_client_id_foreign` (`client_id`),
  KEY `basts_project_id_foreign` (`project_id`),
  KEY `basts_invoice_id_foreign` (`invoice_id`),
  KEY `basts_created_by_foreign` (`created_by`),
  KEY `basts_status_handover_date_index` (`status`,`handover_date`),
  CONSTRAINT `basts_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `basts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `basts_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL,
  CONSTRAINT `basts_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.basts: ~2 rows (approximately)
INSERT INTO `basts` (`id`, `bast_number`, `client_id`, `project_id`, `invoice_id`, `handover_date`, `first_party_name`, `first_party_position`, `first_party_company`, `second_party_name`, `second_party_position`, `second_party_company`, `summary`, `condition_status`, `notes`, `status`, `first_party_signature`, `second_party_signature`, `signed_at`, `created_by`, `created_at`, `updated_at`) VALUES
	(1, 'BAST/TB/202612/0001', 1, 1, 1, '2026-12-20', 'Dina Marlina', 'Project Manager', 'Teras Buzzer', 'Raka Pratama', 'Head of Marketing', 'PT Nusantara Digital Kreasi', 'Serah terima hasil eksekusi campaign Trending X Twitter & Viral Boost Silver beserta laporan performa lengkap.', 'baik', 'Seluruh target KPI tercapai sesuai brief.', 'submitted', NULL, NULL, NULL, 2, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(2, 'BAST/TB/202612/0002', 2, NULL, 4, '2026-12-28', 'Andi Wijaya', 'Project Manager', 'Teras Buzzer', 'tes', 'PIC Klien', 'tes', NULL, 'baik', NULL, 'signed', NULL, NULL, NULL, 1, '2026-12-28 00:04:50', '2026-12-28 00:04:50');

-- Dumping structure for table teras_buzzer.bast_items
CREATE TABLE IF NOT EXISTS `bast_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bast_id` bigint unsigned NOT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specification` text COLLATE utf8mb4_unicode_ci,
  `quantity` decimal(12,2) NOT NULL DEFAULT '1.00',
  `unit` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Paket',
  `condition` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik & Sesuai',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bast_items_bast_id_foreign` (`bast_id`),
  CONSTRAINT `bast_items_bast_id_foreign` FOREIGN KEY (`bast_id`) REFERENCES `basts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.bast_items: ~3 rows (approximately)
INSERT INTO `bast_items` (`id`, `bast_id`, `item_name`, `specification`, `quantity`, `unit`, `condition`, `notes`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Campaign Trending X Twitter (2 Jam)', 'Top 5 Indonesia + Laporan Tweet & Insight', 1.00, 'Paket', 'Baik & Sesuai', NULL, 1, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(2, 1, 'Viral Boost Package Silver', '115.000+ Views, 1.100+ Komentar Real User', 1.00, 'Paket', 'Baik & Sesuai', NULL, 2, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(3, 2, 'Digital Amplification Service — Like / Like on Comment', 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000', 1.00, 'Paket', 'Baik & Sesuai', NULL, 1, '2026-12-28 00:04:50', '2026-12-28 00:04:50');

-- Dumping structure for table teras_buzzer.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.cache: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.cache_locks: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.clients
CREATE TABLE IF NOT EXISTS `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `access_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_code_generated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_access_code_unique` (`access_code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.clients: ~2 rows (approximately)
INSERT INTO `clients` (`id`, `company_name`, `pic_name`, `email`, `phone`, `address`, `notes`, `access_code`, `access_code_generated_at`, `created_at`, `updated_at`) VALUES
	(1, 'PT Nusantara Digital Kreasi', 'Raka Pratama', 'raka@nusantaradigital.id', '0812-3456-7890', 'Jl. Jend. Sudirman Kav. 52, Jakarta Selatan', 'Klien corporate campaign Q4 2026.', 'DOC-2026-001-TRX892', '2026-12-27 23:08:50', '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(2, 'CV Kopi Senja Sejahtera', 'Nadia Kusuma', 'nadia@kopisenja.co.id', '0813-9876-5432', 'Jl. Dago No. 118, Bandung', 'Brand F&B fokus TikTok & Instagram Reels.', 'DOC-2026-002-TRX393', '2026-12-28 00:01:15', '2026-12-27 23:08:50', '2026-12-28 00:01:15');

-- Dumping structure for table teras_buzzer.document_attachments
CREATE TABLE IF NOT EXISTS `document_attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_id` bigint unsigned NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned NOT NULL DEFAULT '0',
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_attachments_uploaded_by_foreign` (`uploaded_by`),
  KEY `document_attachments_document_type_document_id_index` (`document_type`,`document_id`),
  CONSTRAINT `document_attachments_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.document_attachments: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.document_revisions
CREATE TABLE IF NOT EXISTS `document_revisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_id` bigint unsigned NOT NULL,
  `action` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `changes` json DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `document_revisions_user_id_foreign` (`user_id`),
  KEY `document_revisions_document_type_document_id_index` (`document_type`,`document_id`),
  CONSTRAINT `document_revisions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.document_revisions: ~8 rows (approximately)
INSERT INTO `document_revisions` (`id`, `document_type`, `document_id`, `action`, `summary`, `changes`, `user_id`, `created_at`) VALUES
	(1, 'invoice', 1, 'created', 'Invoice dibuat dan ditandai lunas oleh Finance.', NULL, 3, '2026-12-22 23:08:51'),
	(2, 'bast', 1, 'created', 'BAST dibuat dari proyek Grand Launching Aplikasi NusantaraPay.', NULL, 2, '2026-12-25 23:08:51'),
	(3, 'invoice', 4, 'created', 'Invoice INV/TB/202612/0004 dibuat dengan total Rp200.000', NULL, 1, '2026-12-27 23:59:28'),
	(4, 'invoice', 4, 'status_changed', 'Status diubah dari draft menjadi draft.', NULL, 1, '2026-12-27 23:59:33'),
	(5, 'invoice', 4, 'status_changed', 'Status diubah dari draft menjadi sent.', NULL, 1, '2026-12-27 23:59:38'),
	(6, 'invoice', 4, 'payment', 'Mencatat pembayaran sebesar Rp200.000 (Transfer Bank BCA).', NULL, 1, '2026-12-28 00:00:27'),
	(7, 'invoice', 4, 'status_changed', 'Status diubah dari paid menjadi partial.', NULL, 1, '2026-12-28 00:02:56'),
	(8, 'bast', 2, 'created', 'BAST BAST/TB/202612/0002 dibuat.', NULL, 1, '2026-12-28 00:04:50');

-- Dumping structure for table teras_buzzer.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Dumping data for table teras_buzzer.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.invoices
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned DEFAULT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `terms` text COLLATE utf8mb4_unicode_ci,
  `signature_data` longtext COLLATE utf8mb4_unicode_ci,
  `signed_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  KEY `invoices_client_id_foreign` (`client_id`),
  KEY `invoices_project_id_foreign` (`project_id`),
  KEY `invoices_created_by_foreign` (`created_by`),
  KEY `invoices_status_issue_date_due_date_index` (`status`,`issue_date`,`due_date`),
  CONSTRAINT `invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `invoices_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.invoices: ~4 rows (approximately)
INSERT INTO `invoices` (`id`, `invoice_number`, `client_id`, `project_id`, `issue_date`, `due_date`, `subtotal`, `discount_amount`, `tax_rate`, `tax_amount`, `total_amount`, `paid_amount`, `status`, `notes`, `terms`, `signature_data`, `signed_by`, `signed_at`, `created_by`, `created_at`, `updated_at`) VALUES
	(1, 'INV/TB/202612/0001', 1, 1, '2026-12-02', '2026-12-16', 14000000.00, 500000.00, 11.00, 1485000.00, 14985000.00, 14985000.00, 'paid', 'Pembayaran peluncuran tahap 1 kampanye NusantaraPay.', 'Pembayaran via transfer BCA a.n. Teras Buzzer.', NULL, NULL, NULL, 3, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(2, 'INV/TB/202612/0002', 1, 1, '2026-12-15', '2026-12-29', 5000000.00, 0.00, 11.00, 550000.00, 5550000.00, 2500000.00, 'partial', 'Campaign Clipper Network tahap 2.', 'DP 50% di muka, pelunasan maksimal 14 hari.', NULL, NULL, NULL, 3, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(3, 'INV/TB/202612/0003', 2, 2, '2026-12-06', '2026-12-18', 1580000.00, 0.00, 0.00, 0.00, 1580000.00, 0.00, 'overdue', 'Tagihan produksi video & caption seeding Kopi Senja.', 'Jatuh tempo 12 hari setelah terbit.', NULL, NULL, NULL, 2, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(4, 'INV/TB/202612/0004', 2, NULL, '2026-12-28', '2027-01-11', 200000.00, 0.00, 0.00, 0.00, 200000.00, 200000.00, 'partial', NULL, 'Pembayaran melalui transfer bank BCA a.n. Teras Buzzer. Mohon cantumkan nomor invoice pada berita transfer.', NULL, NULL, NULL, 1, '2026-12-27 23:59:28', '2026-12-28 00:02:56');

-- Dumping structure for table teras_buzzer.invoice_items
CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Paket',
  `quantity` decimal(12,2) NOT NULL DEFAULT '1.00',
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_invoice_id_foreign` (`invoice_id`),
  CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.invoice_items: ~6 rows (approximately)
INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `unit`, `quantity`, `unit_price`, `total`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Trending X Twitter — OPSI 1 Durasi 2 Jam', 'Paket', 1.00, 6000000.00, 6000000.00, 1, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(2, 1, 'Viral Boost Package — Silver', 'Paket', 1.00, 8000000.00, 8000000.00, 2, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(3, 2, 'Campaign Clipper Network — Growth Reach', 'Paket', 1.00, 5000000.00, 5000000.00, 1, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(4, 3, 'Editing Clipper — Paket 10 Video', 'Paket', 1.00, 780000.00, 780000.00, 1, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(5, 3, 'Caption Seeding — Growth Reach', 'Paket', 1.00, 800000.00, 800000.00, 2, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(6, 4, 'Digital Amplification Service — Like / Like on Comment', 'Paket', 1.00, 200000.00, 200000.00, 1, '2026-12-27 23:59:28', '2026-12-27 23:59:28');

-- Dumping structure for table teras_buzzer.invoice_payments
CREATE TABLE IF NOT EXISTS `invoice_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Transfer Bank',
  `reference_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `recorded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_payments_invoice_id_foreign` (`invoice_id`),
  KEY `invoice_payments_recorded_by_foreign` (`recorded_by`),
  CONSTRAINT `invoice_payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.invoice_payments: ~3 rows (approximately)
INSERT INTO `invoice_payments` (`id`, `invoice_id`, `amount`, `payment_date`, `payment_method`, `reference_number`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES
	(1, 1, 14985000.00, '2026-12-05', 'Transfer Bank BCA', 'TRX-BCA-998120', 'Pelunasan penuh', 3, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(2, 2, 2500000.00, '2026-12-16', 'Transfer Bank Mandiri', 'TRX-MDR-55120', 'DP Tahap 1', 3, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(3, 4, 200000.00, '2026-12-28', 'Transfer Bank BCA', NULL, NULL, 1, '2026-12-28 00:00:27', '2026-12-28 00:00:27');

-- Dumping structure for table teras_buzzer.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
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

-- Dumping data for table teras_buzzer.jobs: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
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

-- Dumping data for table teras_buzzer.job_batches: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.migrations: ~12 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_23_045612_create_services_table', 1),
	(5, '2026_12_23_050000_create_packages_table', 1),
	(6, '2026_12_24_000001_create_clients_and_add_role_to_users_table', 1),
	(7, '2026_12_24_000002_create_projects_table', 1),
	(8, '2026_12_24_000003_create_invoices_tables', 1),
	(9, '2026_12_24_000004_create_basts_tables', 1),
	(10, '2026_12_24_000005_create_document_supporting_and_logs_tables', 1),
	(11, '2026_12_24_000006_add_username_and_client_access_code', 1),
	(12, '2026_12_28_000001_widen_client_access_code_column', 1);

-- Dumping structure for table teras_buzzer.packages
CREATE TABLE IF NOT EXISTS `packages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` bigint unsigned DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `packages_service_id_foreign` (`service_id`),
  CONSTRAINT `packages_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.packages: ~25 rows (approximately)
INSERT INTO `packages` (`id`, `service_id`, `name`, `platform`, `price`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Like / Like on Comment', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(2, 1, 'Komentar (Custom sesuai brief)', 'All Sosial Media', 300000, 'Normal 100 → Rp300.000 · Spesial 1.000 → Rp2.900.000', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(3, 1, 'Save / Favorite', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(4, 1, 'Repost / Share', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000', 4, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(5, 1, 'Story Share', 'All Sosial Media', 300000, 'Normal 100 → Rp300.000 · Spesial 1.000 → Rp2.900.000', 5, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(6, 1, 'Retweet', 'X (Twitter)', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000', 6, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(7, 1, 'Like & Comment', 'All Sosial Media', 500000, 'Normal 100 → Rp500.000 · Spesial 1.000 → Rp4.900.000', 7, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(8, 1, 'Organic Views', 'All Sosial Media', 200000, 'Normal 100 → Rp200.000 · Spesial 1.000 → Rp1.900.000', 8, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(9, 2, 'OPSI 1 — Durasi 2 Jam', 'X (Twitter)', 6000000, 'Garansi trending 2 jam. Jumlah tweet menyesuaikan, bisa dikonsultasikan.', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(10, 2, 'OPSI 1 — Durasi 3 Jam', 'X (Twitter)', 8000000, 'Garansi trending 3 jam dengan peluang bertahan lebih lama.', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(11, 2, 'OPSI 1 — Durasi 4 Jam', 'X (Twitter)', 10000000, 'Garansi trending 4 jam, berpotensi bertahan melebihi durasi.', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(12, 2, 'OPSI 2 — Durasi 4–5 Jam', 'X (Twitter)', 15000000, 'Garansi 4 jam, berpotensi bertahan hingga 5 jam. Interaksi tinggi.', 4, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(13, 3, 'Trial', 'TikTok, IG Reels, Thread Meta', 2000000, 'View 20.000–30.000 · Comment 200–300 · Like 700–1.000 · Share 400–500 · Save 100–300', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(14, 3, 'Bronze', 'TikTok, IG Reels, Thread Meta', 4500000, 'View 50.000–60.000 · Comment 500–600 · Like 2.000–2.100 · Share 1.000–1.100 · Save 400–600', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(15, 3, 'Silver', 'TikTok, IG Reels, Thread Meta', 8000000, 'View 100.000–120.000 · Comment 1.000–1.200 · Like 4.000–4.200 · Share 2.000–2.200 · Save 800–1.200', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(16, 3, 'Gold', 'TikTok, IG Reels, Thread Meta', 20000000, 'View 500.000–600.000 · Comment 3.000–3.500 · Like 10.000–10.500 · Share 5.000–5.500 · Save 2.500–3.500', 4, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(17, 4, 'Paket 5 Video', 'TikTok (9:16)', 395000, 'Harga per video Rp79.000 · Revisi 1× per video', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(18, 4, 'Paket 10 Video', 'TikTok (9:16)', 780000, 'Harga per video Rp78.000 · Revisi 1× per video', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(19, 4, 'Paket 20 Video', 'TikTok (9:16)', 1540000, 'Harga per video Rp77.000 · Revisi 1× per video', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(20, 5, 'Starter Reach', 'Instagram, TikTok', 300000, 'Target ±10.000 Views · ±6.000 Reach akun unik · report insight', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(21, 5, 'Growth Reach', 'Instagram, TikTok', 800000, 'Target ±35.000 Views · ±20.000 Reach · distribusi multi akun · report insight', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(22, 5, 'Viral Push', 'Instagram, TikTok', 1600000, 'Target ±80.000 Views · ±45.000 Reach · distribusi multi akun · report insight', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(23, 6, 'Starter Reach', 'TikTok, IG Reels, YouTube Short', 1000000, 'Target ±100.000 Views · report performa melalui insight', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(24, 6, 'Growth Reach', 'TikTok, IG Reels, YouTube Short', 5000000, 'Target ±500.000 Views · report performa melalui insight', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(25, 6, 'Viral Push', 'TikTok, IG Reels, YouTube Short', 10000000, 'Target ±1.000.000 Views · report performa melalui insight', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50');

-- Dumping structure for table teras_buzzer.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table teras_buzzer.projects
CREATE TABLE IF NOT EXISTS `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `budget` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_code_unique` (`code`),
  KEY `projects_client_id_foreign` (`client_id`),
  CONSTRAINT `projects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.projects: ~2 rows (approximately)
INSERT INTO `projects` (`id`, `client_id`, `code`, `name`, `description`, `start_date`, `end_date`, `status`, `budget`, `created_at`, `updated_at`) VALUES
	(1, 1, 'PRJ-202612-001', 'Grand Launching Aplikasi NusantaraPay', 'Kampanye trending X Twitter, viral boost TikTok, dan distribusi clipper.', '2026-12-01', '2026-12-30', 'active', 18500000.00, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(2, 2, 'PRJ-202612-002', 'Promo Akhir Tahun Kopi Senja', 'Produksi 10 video editing clipper dan paket caption seeding.', '2026-12-05', '2026-12-25', 'completed', 5500000.00, '2026-12-27 23:08:51', '2026-12-27 23:08:51');

-- Dumping structure for table teras_buzzer.services
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.services: ~6 rows (approximately)
INSERT INTO `services` (`id`, `slug`, `tag`, `name`, `platform`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 'engagement-boost', 'Engagement Boost Campaign', 'Digital Amplification Service', 'Instagram, TikTok, Facebook, X (Twitter), Threads, Shopee', 'Distribusi konten & interaksi memakai akun real user yang tersebar di seluruh Indonesia — bukan bot. Cocok untuk menaikkan engagement, jangkauan, dan kredibilitas konten brand Anda.', 1, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(2, 'trending-x-twitter', 'Trending X Twitter', 'Trending X Twitter (Opsional)', 'X (Twitter)', 'Listing Twitter/X dengan jaminan trending minimal Top 10. Setiap akun membuat original tweet, plus laporan lengkap setelah trending tercapai.', 2, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(3, 'viral-boost', 'Viral Boost Package', 'Viral Boost Package', 'TikTok, Instagram Reels, Instagram Feed, Thread Meta', 'Paket pertumbuhan semua-in-one: view, komentar, like, share, dan save dalam satu paket per tier dengan target performa terukur.', 3, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(4, 'editing-clipper', 'Video Editing', 'Editing Clipper', 'TikTok (9:16)', 'Editing video short-form sesuai brief klien — cut, trim, transisi, teks/caption, sinkron beat musik, dalam format TikTok 9:16. Revisi 1× per video.', 4, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(5, 'caption-seeding', 'Caption Seeding', 'Caption Seeding Service', 'Instagram, TikTok', 'Distribusi caption strategis via jaringan akun terkurasi untuk memperbesar jangkauan dan memaksimalkan potensi viral konten.', 5, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(6, 'campaign-clipper', 'Campaign Clipper', 'Campaign Clipper Network', 'Instagram Reels, TikTok, YouTube Short', 'Distribusi konten clipper via jaringan 3.100+ SDM (1.500+ talent Facebook & 2 grup WhatsApp).', 6, '2026-12-27 23:08:50', '2026-12-27 23:08:50');

-- Dumping structure for table teras_buzzer.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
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

-- Dumping data for table teras_buzzer.sessions: ~7 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('brJblR9Px5zurPkPglcGJNbZhhNmOsu6JVlK537j', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3VKamNtczNObHZBU3h5VHlZVWJUOHB5VGhVVE1zcFpZRDVJWkRocSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798439662),
	('JM1rgtyWZrS6RbAUicvvczqwCHPq0CiHj0EwFJaL', 1, '127.0.0.1', 'Symfony', 'YTo1OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJlVEo0Rk1nSUhvbGtZbGxsSGFjNkhHRFVEUmRrRk1uck5UMXJseWYwIjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMjM1NzNkMDliNjlhYTk2MDk0OGI4YzAzMjg3ZGEyMGFhMmVjNDQ1MTNjNjdiYTIzZGYwOTljNzQ4ODZiNjI3MSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvaW52b2ljZXMvY3JlYXRlIjtzOjU6InJvdXRlIjtzOjE1OiJpbnZvaWNlcy5jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1798440972),
	('P01nvkRNRf4nkLDaCxo2LPLnsCgkXK4RuRD2qn9z', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGRZeHFLcER0aUh1amtEVWtPMFJSVGZVNTZwWGRkT2R4aks4Q2JwRyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1798442164),
	('rm67JOVjrHpbwVJvSFXDtGXXCnMh1DdsPTGHnJxI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieDNnTE9ORTgzWWIyQnRVcTZOWW5UTm5iTk0yU05QcG9KbVZDSEpjbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1798439273),
	('s5Xymn55ScDRJ6DcRwiVPEj05ZLpocLmMbZSAxgP', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTmFSN1Iycmc0VFRJTzZ1SUxUbmhTUjRuVTlBTmJ1M1dpT09vZGttayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798439439),
	('W8vQ1qJtaDgVLJMMu2wx6OqImDrgjZUYrHjACJ46', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmVrdFJXcVpVNkdxdGgyR1llbmN5R3lIVjlJalBkaDBjcjJLTmRrRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9sb2NhbGhvc3QvY2xpZW50LWFjY2VzcyI7czo1OiJyb3V0ZSI7czoxODoiY2xpZW50LWFjY2Vzcy5mb3JtIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1798440044),
	('YRjc9GTMIqmFeJIRVnYTYm8XelwsC3Tg1WAQ1h7J', NULL, '127.0.0.1', 'Symfony', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRW11QjRpMFRFdUdERktCdTc3UmtGczVyUmxacXhDem5NRzFmODBBQiI7czoxNjoiY2xpZW50X2FjY2Vzc19pZCI7aToxO3M6MTg6ImNsaWVudF9hY2Nlc3NfY29kZSI7czoxOToiRE9DLTIwMjYtMDAxLVRSWDg5MiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHA6Ly9sb2NhbGhvc3QvY2xpZW50LWFjY2Vzcy9ET0MtMjAyNi0wMDEtVFJYODkyIjtzOjU6InJvdXRlIjtzOjE4OiJjbGllbnQtYWNjZXNzLmxpbmsiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1798438147);

-- Dumping structure for table teras_buzzer.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `client_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_client_id_foreign` (`client_id`),
  CONSTRAINT `users_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table teras_buzzer.users: ~3 rows (approximately)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `role`, `client_id`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Andi Wijaya', 'superadmin', 'superadmin@terasbuzzer.id', 'super_admin', NULL, 1, NULL, '$2y$12$ctl1hlSOI/vADYlMBW6m0.Y/XDdpic.e/GyyAio.cYMwzuSyI0wju', NULL, '2026-12-27 23:08:50', '2026-12-27 23:08:50'),
	(2, 'Dina Marlina', 'admin', 'admin@terasbuzzer.id', 'admin', NULL, 1, NULL, '$2y$12$Tn.wb.HxVqo3yOw.Brf9cuaXvfmb2d6jTPv5zPhBYl3wqt6mm5eke', NULL, '2026-12-27 23:08:51', '2026-12-27 23:08:51'),
	(3, 'Budi Santoso', 'finance', 'finance@terasbuzzer.id', 'finance', NULL, 1, NULL, '$2y$12$4I3j5dO44ynTZT/HkXQ3y.Kf0CPUu3my./dDPkxIdrmn5rB7cLT1S', NULL, '2026-12-27 23:08:51', '2026-12-27 23:08:51');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
