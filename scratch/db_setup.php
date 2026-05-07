<?php
require 'includes/config.php';

try {
    // 1. Create testimonials table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `testimonials` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `role` VARCHAR(100) DEFAULT 'Business Owner',
        `content` TEXT NOT NULL,
        `rating` INT DEFAULT 5,
        `image` VARCHAR(255) DEFAULT NULL,
        `status` ENUM('pending', 'approved') DEFAULT 'approved',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Testimonials table created/verified.\n";

    // 2. Create claim_requests table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `claim_requests` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `business_id` INT NOT NULL,
        `user_id` INT NOT NULL,
        `message` TEXT,
        `documents` VARCHAR(255) DEFAULT NULL,
        `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    )");
    echo "Claim requests table created/verified.\n";

    // 3. Add whatsapp column to businesses
    // Check if column exists first
    $stmt = $pdo->query("SHOW COLUMNS FROM `businesses` LIKE 'whatsapp'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `businesses` ADD COLUMN `whatsapp` VARCHAR(20) DEFAULT NULL AFTER `phone` ");
        echo "Whatsapp column added to businesses table.\n";
    } else {
        echo "Whatsapp column already exists.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
