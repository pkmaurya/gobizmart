<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid work email address.']);
    exit;
}

try {
    // Check if already subscribed
    $stmt = $pdo->prepare("SELECT id FROM newsletter WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'success', 'message' => 'You are already subscribed to our Enterprise Newsletter!']);
        exit;
    }

    // Save to database
    $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
    $stmt->execute([$email]);
    
    echo json_encode([
        'status' => 'success', 
        'message' => 'Success! You have been joined our Enterprise Newsletter.',
        'details' => 'Please check your inbox for the confirmation link.'
    ]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'System busy. Please try again later.']);
}
?>
