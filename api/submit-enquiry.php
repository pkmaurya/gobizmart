<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        echo json_encode(['status' => 'error', 'message' => 'Security token mismatch.']);
        exit;
    }

    $business_id = (int)$_POST['business_id'];
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $message = sanitize($_POST['message']);
    $user_id = $_SESSION['user_id'] ?? null;

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO enquiries (business_id, user_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$business_id, $user_id, $name, $email, $phone, $message]);

        // Optional: Notify owner via email
        $ownerStmt = $pdo->prepare("SELECT u.email, b.name as business_name FROM businesses b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
        $ownerStmt->execute([$business_id]);
        $owner = $ownerStmt->fetch();

        if ($owner) {
            require_once __DIR__ . '/../includes/mailer.php';
            // notifyOwnerNewEnquiry($owner['email'], $owner['business_name'], $name, $email, $message);
        }

        echo json_encode(['status' => 'success', 'message' => 'Enquiry submitted successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
