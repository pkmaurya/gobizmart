<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Validate CSRF
$csrf_token = $_POST['csrf_token'] ?? '';
if (!validateCsrfToken($csrf_token)) {
    echo json_encode(['status' => 'error', 'message' => 'Security token mismatch. Please refresh.']);
    exit;
}

$business_id = filter_var($_POST['business_id'] ?? 0, FILTER_VALIDATE_INT);
$name = sanitize($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$subject = sanitize($_POST['subject'] ?? 'New Inquiry from GlobalBiz');
$message = sanitize($_POST['message'] ?? '');

if (!$business_id || !$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields correctly.']);
    exit;
}

// Check if business exists
$stmt = $pdo->prepare("SELECT id, user_id FROM businesses WHERE id = ? AND status = 'approved'");
$stmt->execute([$business_id]);
$business = $stmt->fetch();
if (!$business) {
    echo json_encode(['status' => 'error', 'message' => 'Business not found or inactive.']);
    exit;
}
$owner_id = $business['user_id'];

try {
    // Insert into traditional inquiries table
    $stmt = $pdo->prepare("INSERT INTO inquiries (business_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$business_id, $name, $email, $subject, $message]);

    // Insert into new B2B internal messages table if logged in
    if (isLoggedIn() && isset($_SESSION['user_id']) && $_SESSION['user_id'] != $owner_id) {
        $sender_id = $_SESSION['user_id'];
        $internal_message = "**" . $subject . "**\n" . $message;
        $stmt_msg = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, business_id, message) VALUES (?, ?, ?, ?)");
        $stmt_msg->execute([$sender_id, $owner_id, $business_id, $internal_message]);
    }

    // Track Engagement
    if (function_exists('trackEngagement')) {
        trackEngagement($business_id, 'inquiry', $pdo);
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Your inquiry has been sent successfully.'
    ]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error. Please try again later.']);
}
?>
