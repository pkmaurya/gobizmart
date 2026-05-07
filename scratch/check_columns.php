<?php
require_once __DIR__ . '/../includes/config.php';
$stmt = $pdo->query("DESCRIBE payments");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
$stmt = $pdo->query("DESCRIBE inquiries");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
$stmt = $pdo->query("DESCRIBE contact_messages");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
