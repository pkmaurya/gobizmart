<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    die("Unauthorized access.");
}

try {
    $sql = "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NULL,
        message TEXT NOT NULL,
        status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sql);
    echo "<div style='color: green; font-weight: bold; font-family: sans-serif; padding: 20px;'>
            ✅ Table 'contact_messages' has been created successfully!<br>
            <a href='dashboard.php'>Go to Dashboard</a>
          </div>";
} catch (PDOException $e) {
    echo "<div style='color: red; font-weight: bold; font-family: sans-serif; padding: 20px;'>
            ❌ Error creating table: " . $e->getMessage() . "
          </div>";
}
