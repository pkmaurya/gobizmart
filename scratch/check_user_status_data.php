<?php
require_once __DIR__ . '/../includes/config.php';
$stmt = $pdo->query("SELECT id, username, status FROM users LIMIT 10");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
