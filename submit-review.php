<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $business_id = $_POST['business_id'];
    $rating = $_POST['rating'];
    $comment = sanitize($_POST['comment']);

    // Validate CSRF
    if (!validateCsrfToken($_POST['csrf_token'])) {
        setFlash('danger', 'Security token mismatch. Please try again.');
        redirect('listing/' . $biz['slug']); // Redirect back
    }

    if ($rating >= 1 && $rating <= 5 && !empty($business_id)) {
        $stmt = $pdo->prepare("INSERT INTO reviews (business_id, user_id, rating, comment, status) VALUES (?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$business_id, $user_id, $rating, $comment])) {
            setFlash('success', 'Thank you! Your review has been submitted and is pending approval.');
            
            // Mailer Notification
            $bizStmt = $pdo->prepare("SELECT b.name, u.email FROM businesses b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
            $bizStmt->execute([$business_id]);
            $bizInfo = $bizStmt->fetch();
            if ($bizInfo) {
                require_once __DIR__ . '/includes/mailer.php';
                notifyBusinessReview($bizInfo['email'], $bizInfo['name'], $_SESSION['username'], $rating);
            }
        } else {
            setFlash('danger', 'Something went wrong. Please try again.');
        }
    }
}

// Redirect back to the business page
$stmt = $pdo->prepare("SELECT slug FROM businesses WHERE id = ?");
$stmt->execute([$business_id]);
$biz = $stmt->fetch();
redirect('listing/' . $biz['slug']);
