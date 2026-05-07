<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Please login to save bookmarks.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$business_id = $_POST['business_id'] ?? null;

if (!$business_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid business ID.']);
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND business_id = ?");
    $stmt->execute([$user_id, $business_id]);
    $bookmark = $stmt->fetch();

    if ($bookmark) {
        // Remove bookmark
        $stmt_del = $pdo->prepare("DELETE FROM bookmarks WHERE user_id = ? AND business_id = ?");
        $stmt_del->execute([$user_id, $business_id]);
        echo json_encode(['status' => 'success', 'action' => 'removed', 'message' => 'Bookmark removed.']);
    } else {
        // Add bookmark
        $stmt_ins = $pdo->prepare("INSERT INTO bookmarks (user_id, business_id) VALUES (?, ?)");
        $stmt_ins->execute([$user_id, $business_id]);
        echo json_encode(['status' => 'success', 'action' => 'added', 'message' => 'Bookmark saved!']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
}
