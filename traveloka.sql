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


-- Dumping database structure for db_traveloka
CREATE DATABASE IF NOT EXISTS `db_traveloka` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_traveloka`;

-- Dumping structure for table db_traveloka.bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hotel_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hotel_booking_id` bigint unsigned DEFAULT NULL,
  `hotel_booking_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hotel_id` bigint unsigned NOT NULL,
  `room_id` bigint unsigned NOT NULL,
  `hotel_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `quantity` int unsigned NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `hotel_response` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_traveloka.bookings: ~4 rows (approximately)
INSERT INTO `bookings` (`id`, `booking_code`, `hotel_source`, `hotel_booking_id`, `hotel_booking_code`, `hotel_id`, `room_id`, `hotel_name`, `room_name`, `customer_name`, `customer_email`, `customer_phone`, `check_in`, `check_out`, `quantity`, `total_price`, `status`, `hotel_response`, `created_at`, `updated_at`) VALUES
	(1, 'TRV-DQRNSQRE', 'hotel_a', 1, 'HTLA-FOBCS6B2', 1, 1, 'Hotel A', 'Kamar Standard 101', 'heru', 'setiadiheru366@gmail.com', '0834676555', '2026-11-25', '2026-11-30', 3, 3750000.00, 'cancelled', '{"data": {"id": 1, "status": "pending", "room_id": "1", "check_in": "2026-11-25", "quantity": "3", "check_out": "2026-11-30", "created_at": "2026-11-21T12:32:20.000000Z", "updated_at": "2026-11-21T12:32:20.000000Z", "total_price": 3750000, "booking_code": "HTLA-FOBCS6B2", "customer_name": "heru", "customer_email": "setiadiheru366@gmail.com", "customer_phone": "0834676555"}, "message": "Booking berhasil dibuat", "success": true}', '2026-11-21 05:32:20', '2026-11-26 23:50:42'),
	(2, 'TRV-GVOQUKIL', 'hotel_a', 2, 'HTLA-QQH7TYRF', 1, 1, 'Hotel A', 'Kamar Standard 101', 'Heru Setiadi', 'heru.test@example.com', '081234567890', '2026-11-22', '2026-11-23', 1, 250000.00, 'pending', '{"data": {"id": 2, "status": "pending", "room_id": "1", "check_in": "2026-11-22", "quantity": "1", "check_out": "2026-11-23", "created_at": "2026-11-21T12:37:39.000000Z", "updated_at": "2026-11-21T12:37:39.000000Z", "total_price": 250000, "booking_code": "HTLA-QQH7TYRF", "customer_name": "Heru Setiadi", "customer_email": "heru.test@example.com", "customer_phone": "081234567890"}, "message": "Booking berhasil dibuat", "success": true}', '2026-11-21 05:37:39', '2026-11-21 05:37:39'),
	(3, 'TRV-YY41SRLP', 'hotel_a', 3, 'HTLA-5JL6OU6X', 1, 1, 'Hotel A', 'Kamar Standard 101', 'iyong', 'heru.test@example.com', '081234567890', '2026-11-22', '2026-11-23', 1, 250000.00, 'pending', '{"data": {"id": 3, "status": "pending", "room_id": "1", "check_in": "2026-11-22", "quantity": "1", "check_out": "2026-11-23", "created_at": "2026-11-21T12:50:30.000000Z", "updated_at": "2026-11-21T12:50:30.000000Z", "total_price": 250000, "booking_code": "HTLA-5JL6OU6X", "customer_name": "iyong", "customer_email": "heru.test@example.com", "customer_phone": "081234567890"}, "message": "Booking berhasil dibuat", "success": true}', '2026-11-21 05:50:30', '2026-11-21 05:50:30'),
	(4, 'TRV-XRTSXRIE', 'hotel_a', 4, 'HTLA-O6EDZHUS', 1, 1, 'Hotel A', 'Kamar Standard 101', 'jidan', 'setiadiheru366@gmail.com', '0834676555', '2026-11-27', '2026-11-28', 1, 250000.00, 'pending', '{"data": {"id": 4, "status": "pending", "room_id": "1", "check_in": "2026-11-27", "quantity": "1", "check_out": "2026-11-28", "created_at": "2026-11-21T12:52:05.000000Z", "updated_at": "2026-11-21T12:52:05.000000Z", "total_price": 250000, "booking_code": "HTLA-O6EDZHUS", "customer_name": "jidan", "customer_email": "setiadiheru366@gmail.com", "customer_phone": "0834676555"}, "message": "Booking berhasil dibuat", "success": true}', '2026-11-21 05:52:05', '2026-11-21 05:52:05'),
	(5, 'TRV-DFRKVS6N', 'hotel_b', 1, 'HB-LFVORP2I', 1, 1, 'Hotel B', 'Standard 101', 'Heru Setiadi', 'setiadiheru366@gmail.com', '788900344', '2026-11-21', '2026-11-25', 1, 1200000.00, 'confirmed', '{"data": {"id": 1, "room": {"id": 1, "hotel": {"id": 1, "city": "Bondowoso", "name": "Hotel B", "phone": "081298765432", "address": "Jl. Raya Bondowoso No. 25", "created_at": "2026-11-10T04:45:38.000000Z", "updated_at": "2026-11-10T04:45:38.000000Z", "description": "Hotel nyaman dengan fasilitas lengkap."}, "price": "300000.00", "capacity": 2, "hotel_id": 1, "room_name": "Standard 101", "room_type": "Standard", "created_at": null, "updated_at": "2026-11-10T04:54:52.000000Z", "description": "Kamar standard untuk dua orang.", "total_rooms": 5}, "status": "pending", "room_id": 1, "check_in": "2026-11-21T00:00:00.000000Z", "quantity": "1", "check_out": "2026-11-25T00:00:00.000000Z", "created_at": "2026-11-21T13:44:09.000000Z", "updated_at": "2026-11-21T13:44:09.000000Z", "total_price": "1200000.00", "booking_code": "HB-LFVORP2I", "customer_name": "Heru Setiadi", "customer_email": "setiadiheru366@gmail.com", "customer_phone": "788900344"}, "message": "Pemesanan kamar berhasil dibuat.", "success": true}', '2026-11-21 06:44:09', '2026-11-26 23:18:52');

-- Dumping structure for table db_traveloka.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_traveloka.cache: ~0 rows (approximately)

-- Dumping structure for table db_traveloka.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_traveloka.cache_locks: ~0 rows (approximately)

-- Dumping structure for table db_traveloka.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Dumping data for table db_traveloka.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table db_traveloka.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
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

-- Dumping data for table db_traveloka.jobs: ~0 rows (approximately)

-- Dumping structure for table db_traveloka.job_batches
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

-- Dumping data for table db_traveloka.job_batches: ~0 rows (approximately)

-- Dumping structure for table db_traveloka.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_traveloka.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_21_115749_create_bookings_table', 2);

-- Dumping structure for table db_traveloka.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_traveloka.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table db_traveloka.sessions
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

-- Dumping data for table db_traveloka.sessions: ~13 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('0iNyre79IkQem2HpzSZfCIqy8TCGOWHp9sLFcwnp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.1 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', 'eyJfdG9rZW4iOiJhQnZNUWhqYzdabmJodjZBWjhUdnh1Tk5pNjBDbFA2SE5jUmJ0a0h6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1794236532),
	('6rrPCbiuSwH1be8cUgAamvC8j6ZQPE21JsHkhyWz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJhcUNmbjhleEpSU3ByWDZiTGlkSzU3WllxR3NIN1dkaDREQTQ2bTNYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ib29raW5ncyIsInJvdXRlIjoiYm9va2luZ3MuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795762245),
	('eKXWyTauTyZTuWRhnnjd6UV8tNFa5vgfMIQS0Tgj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.1 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', 'eyJfdG9rZW4iOiJSamN1cEtxRDU3NDlzbGx3MkxwTm44UjVCS3llazJLOVMzWDRkMVNkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1794284014),
	('FyA9bZskUGd7mq1QJ2vxp7UfZrLZAy740k2sJkNk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'eyJfdG9rZW4iOiJPb3JzZTdtYUxvbEppOHZCQVliMVRJd3ByNXZLTXFNSnBMNkxKaFRFIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1794283933),
	('GmsvBWzr3dO0TEQ5nF4VSCHME1aytAf9qjLLp0AJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJjUklodVRzRkVvNVkzQlI1RjVsaTg5Z1JEWEQ5Z3VMMzNaYXRza2p0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ib29raW5ncz91dG1fc291cmNlPWNoYXRncHQuY29tIiwicm91dGUiOiJib29raW5ncy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795749130),
	('jgCoO2blwXc1Ai9gBx6CDgOv0cl9zqWsBOkQ4jih', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJmNFlWNk1Nc0FXYlFQVXVidTNsaXZEUnlYdnk2NkdmQjNHTE9EOGtaIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ib29raW5nXC9zdWNjZXNzXC81Iiwicm91dGUiOiJib29raW5ncy5zdWNjZXNzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795268650),
	('jNefujmaCkjWeFEVSqyRaeX1W59Y7liey235OvWt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'eyJfdG9rZW4iOiJtVUhyZktRbnFUaHo5OHBKU1pyTDlCbGFreFRNNUdmZ1JUN2tNT0JEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yb29tcyIsInJvdXRlIjoicm9vbXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795248336),
	('lz5bZSH0cJ2Zt3AYRpVHFw8c4cQ7KHYq3PRMNLW6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.147.0 Chrome/150.0.7871.250 Electron/43.8.9 Safari/537.36', 'eyJfdG9rZW4iOiJXU2hDcEtsSVBxWjdIS0F4NHdNWE5OcW9UVHhrQ2wxcjNyVXM1aW56IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795264211),
	('mwJEh0Jjct52NJEQxTNx5kpZRFYYFR0pOGJjX6Rb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'eyJfdG9rZW4iOiJRU2VRQW10UnI1S0VmVGxyTGw5WDFDZmZvaWJkbXY4UHBJeHdqQzFQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ib29raW5nXC9zdWNjZXNzXC81Iiwicm91dGUiOiJib29raW5ncy5zdWNjZXNzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795268806),
	('o4XOSQzwNHwG7UKFBs7KvjVmIuPTLqs3lhkaPver', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.145.2 Chrome/150.0.7871.250 Electron/43.8.3 Safari/537.36', 'eyJfdG9rZW4iOiJLV01yaTNPWGVCQ2l1MkdBMEtSOTZBcFZSZW9haDN4c21RZFE1TURrIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795245001),
	('qTwlo5ahtH1niiqA7RH0SvkNmglcBQFBWzYttJfT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.147.0 Chrome/150.0.7871.250 Electron/43.8.9 Safari/537.36', 'eyJfdG9rZW4iOiJkb252R25XbExDZ0tZUHdHMWRXWGxLSURyd0Y5QmtmQk9oN0NMSkt5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795748652),
	('x4bk6xv0I67NyqDdZwT8qrjAgJNwRHuIaxD5TG5D', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'eyJfdG9rZW4iOiJVZWxXN0dkQmxhTDUwV0hqWDRvdTlMQzFJOXE5OXluU3lkbEVCYkU5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795264220),
	('ztGiI6TKTmEDkOwiRsToA6wds2mqwYgMmLIxBWuy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0', 'eyJfdG9rZW4iOiI5ZnRTWG1ZSUlWMUduR2o4RFc5Vm1HRmJPb2NDS29sMm1hTFZ3VEFtIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1794236553);

-- Dumping structure for table db_traveloka.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_traveloka.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
