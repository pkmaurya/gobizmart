<?php
require_once __DIR__ . '/../includes/config.php';
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('active', 'deactivated') DEFAULT 'active' AFTER role");
    echo "Status column added successfully!";
} catch (Exception $e) {
    echo "Error or already exists: " . $e->getMessage();
}
