-- ========================================================
-- Database Schema for utilitytools.bd / Hostinger Agency Hosting
-- Target Engine: MySQL / MariaDB (PHP + MySQL)
-- ========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Users Table (Admin Authentication)
CREATE TABLE IF NOT EXISTS `users` (
  `id` varchar(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  `name` varchar(100) DEFAULT 'Admin',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Admin Settings Table (GA4, Google Ads, Pixel, GSC, Social Media)
CREATE TABLE IF NOT EXISTS `admin_settings` (
  `id` varchar(36) NOT NULL,
  `google_ads_account_id` varchar(255) DEFAULT '',
  `google_ads_client_id` varchar(255) DEFAULT '',
  `google_ads_unit_ids` text,
  `google_ads_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `ad_network` varchar(50) DEFAULT 'adsense',
  `ad_network_api_key` varchar(255) DEFAULT '',
  `gsc_verification_code` varchar(255) DEFAULT '',
  `gsc_property_url` varchar(255) DEFAULT '',
  `ga4_tracking_id` varchar(255) DEFAULT '',
  `ga4_property_id` varchar(255) DEFAULT '',
  `facebook_pixel_id` varchar(255) DEFAULT '',
  `facebook_pixel_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `ad_networks` text,
  `social_media_links` text,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Custom Ads Table
CREATE TABLE IF NOT EXISTS `ads` (
  `id` varchar(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `link` varchar(500) DEFAULT '',
  `image` varchar(500) DEFAULT '',
  `placement` varchar(50) NOT NULL DEFAULT 'home_sidebar',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Calculator Usage Tracking Table
CREATE TABLE IF NOT EXISTS `calculator_usage` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `calculator_name` varchar(150) NOT NULL,
  `user_session_id` varchar(100) DEFAULT '',
  `category` varchar(100) DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_calc_name` (`calculator_name`),
  KEY `idx_session` (`user_session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Ad Analytics Table (Impressions and Clicks)
CREATE TABLE IF NOT EXISTS `ad_analytics` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `ad_id` varchar(50) DEFAULT '',
  `ad_title` varchar(255) DEFAULT '',
  `placement` varchar(50) DEFAULT '',
  `impressions` int(11) NOT NULL DEFAULT 0,
  `clicks` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ad_id` (`ad_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Contact Submissions Table
CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `phone` varchar(50) DEFAULT 'Not provided',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Default Data Seeding
-- --------------------------------------------------------

-- Default admin removed for security; create admin manually.

-- Default Admin Settings:
INSERT INTO `admin_settings` (`id`, `google_ads_enabled`, `facebook_pixel_enabled`, `ad_networks`, `social_media_links`)
VALUES ('cfg_default0001', 0, 0, '{}', '{"facebook":"","twitter":"","instagram":"","linkedin":"","youtube":"","tiktok":""}')
ON DUPLICATE KEY UPDATE `id`=`id`;

SET FOREIGN_KEY_CHECKS = 1;

