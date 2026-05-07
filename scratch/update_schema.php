<?php
require_once __DIR__ . '/../includes/config.php';

try {
    // 1. Business Services Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `business_services` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `business_id` INT NOT NULL,
        `service_name` VARCHAR(255) NOT NULL,
        `sub_services` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
    )");
    echo "Table 'business_services' created or already exists.\n";

    // 2. Business Price List Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `business_prices` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `business_id` INT NOT NULL,
        `title` VARCHAR(255) NOT NULL,
        `description` TEXT,
        `price` VARCHAR(100),
        `unit` VARCHAR(50),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
    )");
    echo "Table 'business_prices' created or already exists.\n";

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
