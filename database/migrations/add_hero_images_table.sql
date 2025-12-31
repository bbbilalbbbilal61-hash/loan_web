-- Migration: Add hero_images table
-- Run this SQL if you already have an existing database and need to add hero slider support

-- For MySQL
CREATE TABLE IF NOT EXISTS `hero_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title_en` VARCHAR(255) NOT NULL,
  `title_ur` VARCHAR(255) NOT NULL,
  `subtitle_en` TEXT DEFAULT NULL,
  `subtitle_ur` TEXT DEFAULT NULL,
  `image_path` VARCHAR(500) NOT NULL,
  `button_text_en` VARCHAR(100) DEFAULT NULL,
  `button_text_ur` VARCHAR(100) DEFAULT NULL,
  `button_link` VARCHAR(500) DEFAULT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_display_order` (`display_order`),
  INDEX `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample hero slides (optional)
INSERT INTO `hero_images` (`title_en`, `title_ur`, `subtitle_en`, `subtitle_ur`, `image_path`, `button_text_en`, `button_text_ur`, `button_link`, `display_order`, `is_active`) VALUES
('Welcome to S.P Foundation', 'ایس پی فاؤنڈیشن میں خوش آمدید', 'Empowering businesses and individuals through accessible microfinance solutions', 'قابل رسائی مائکروفنانس حل کے ذریعے کاروباروں اور افراد کو بااختیار بنانا', '/uploads/hero/sample-hero-1.jpg', 'Apply Now', 'ابھی درخواست دیں', '/register', 1, TRUE),
('Quick & Easy Loans', 'فوری اور آسان قرضے', 'Get approved within 24 hours with minimal documentation', 'کم سے کم دستاویزات کے ساتھ 24 گھنٹوں میں منظوری حاصل کریں', '/uploads/hero/sample-hero-2.jpg', 'View Plans', 'منصوبے دیکھیں', '/loan/categories', 2, TRUE);
