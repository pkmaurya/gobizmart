<?php
require_once __DIR__ . '/../includes/config.php';
$stmt = $pdo->query("DESCRIBE categories");
while($row = $stmt->fetch()) {
    echo $row['Field'] . "\n";
}
?>
