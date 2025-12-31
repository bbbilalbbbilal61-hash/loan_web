-- Email Logs Table
-- Stores history of all sent emails for tracking and debugging

CREATE TABLE IF NOT EXISTS `email_logs` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `recipient` VARCHAR(255) NOT NULL,
    `subject` VARCHAR(500) NULL,
    `template` VARCHAR(100) NULL,
    `status` ENUM('sent', 'failed', 'disabled', 'error', 'pending') DEFAULT 'pending',
    `error_message` TEXT NULL,
    `metadata` JSON NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `sent_at` TIMESTAMP NULL,

    INDEX `idx_recipient` (`recipient`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add comment
ALTER TABLE `email_logs` COMMENT = 'Stores email sending history for tracking and debugging';
