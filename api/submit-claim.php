<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Please login to submit a claim.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    echo json_encode(['status' => 'error', 'message' => 'Security token mismatch.']);
    exit;
}

$business_id = $_POST['business_id'];
$user_id = $_SESSION['user_id'];
$message = sanitize($_POST['message']);

// Handle document upload
$doc_name = null;
if (isset($_FILES['documents']) && $_FILES['documents']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['documents']['tmp_name'];
    $ext = pathinfo($_FILES['documents']['name'], PATHINFO_EXTENSION);
    $doc_name = 'claim_' . $business_id . '_' . $user_id . '_' . time() . '.' . $ext;
    
    if (!is_dir(__DIR__ . '/../uploads/claims')) {
        mkdir(__DIR__ . '/../uploads/claims', 0777, true);
    }
    move_uploaded_file($tmp_name, __DIR__ . '/../uploads/claims/' . $doc_name);
}

try {
    $stmt = $pdo->prepare("INSERT INTO claim_requests (business_id, user_id, message, documents) VALUES (?, ?, ?, ?)");
    $stmt->execute([$business_id, $user_id, $message, $doc_name]);

    echo json_encode(['status' => 'success', 'message' => 'Claim request submitted successfully.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
