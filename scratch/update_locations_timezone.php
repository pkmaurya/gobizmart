<?php
require_once __DIR__ . '/../includes/config.php';

try {
    // 1. Create business_locations table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `business_locations` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `business_id` INT NOT NULL,
        `location_type` ENUM('Headquarters', 'Branch') NOT NULL,
        `address` TEXT,
        `city` VARCHAR(100),
        `state` VARCHAR(100),
        `country` VARCHAR(100),
        `zip_code` VARCHAR(20),
        `phone` VARCHAR(20),
        `email` VARCHAR(255),
        `is_primary` TINYINT(1) DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
    )");
    echo "Table 'business_locations' created or already exists.\n";

    // 2. Add timezone column to businesses table
    try {
        $pdo->exec("ALTER TABLE businesses ADD COLUMN timezone VARCHAR(100) DEFAULT 'UTC'");
        echo "Column 'timezone' added to 'businesses' table.\n";
    } catch (PDOException $e) {
        if ($e->getCode() == '42S21') { // Column already exists
            echo "Column 'timezone' already exists in 'businesses' table.\n";
        } else {
            throw $e;
        }
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
