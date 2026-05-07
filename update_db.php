<?php
require_once __DIR__ . '/includes/config.php';

try {
    $pdo->exec("ALTER TABLE businesses ADD COLUMN is_verified TINYINT(1) DEFAULT 0");
    echo "Added is_verified column.\n";
} catch (PDOException $e) {
    echo "is_verified exists or error: " . $e->getMessage() . "\n";
}

try {
    $pdo->exec("ALTER TABLE businesses ADD COLUMN verification_doc VARCHAR(255) DEFAULT NULL");
    echo "Added verification_doc column.\n";
} catch (PDOException $e) {
    echo "verification_doc exists or error: " . $e->getMessage() . "\n";
}

