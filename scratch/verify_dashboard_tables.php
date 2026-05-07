<?php
require_once __DIR__ . '/../includes/config.php';
$tables = ['payments', 'inquiries', 'contact_messages', 'analytics'];
foreach ($tables as $t) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$t'");
        echo "$t: " . ($stmt->fetch() ? "EXISTS" : "MISSING") . "\n";
    } catch (Exception $e) {
        echo "$t: ERROR (" . $e->getMessage() . ")\n";
    }
}
