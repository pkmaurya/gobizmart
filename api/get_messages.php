<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    echo "<div class='text-center text-danger'>Not authenticated</div>";
    exit;
}

$user_id = $_SESSION['user_id'];
$business_id = $_GET['business_id'] ?? 0;

if (empty($business_id)) {
    echo "<div class='text-center text-muted'>Invalid conversation</div>";
    exit;
}

try {
    // We only load messages that belong to the current user (either sent or received) for this business context
    $stmt = $pdo->prepare("
        SELECT m.*, u.username as sender_name, u.profile_pic as sender_pic, u.first_name, u.last_name
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.business_id = ? AND (m.sender_id = ? OR m.receiver_id = ?)
        ORDER BY m.created_at ASC
    ");
    $stmt->execute([$business_id, $user_id, $user_id]);
    $messages = $stmt->fetchAll();

    if (empty($messages)) {
        echo "<div class='text-center text-muted small py-5'>No messages yet. Send a message to start the conversation!</div>";
        exit;
    }

    foreach ($messages as $msg) {
        $is_sent = $msg['sender_id'] == $user_id;
        $alignment = $is_sent ? "justify-content-end" : "justify-content-start";
        $bubble_class = $is_sent ? "msg-sent" : "msg-recv";
        $initials = getInitials(trim(($msg['first_name'] ?? '') . ' ' . ($msg['last_name'] ?? '')) ?: $msg['sender_name']);
        $time = date('h:i A', strtotime($msg['created_at']));
        
        echo "<div class='d-flex mb-3 {$alignment}'>";
        if (!$is_sent) {
            echo "<div class='rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2 flex-shrink-0' style='width: 30px; height: 30px; font-size: 10px; margin-top: auto;'>{$initials}</div>";
        }
        echo "<div class='msg-bubble {$bubble_class} shadow-sm'>";
        echo "<div class='mb-1'>" . htmlspecialchars($msg['message']) . "</div>";
        echo "<div style='font-size: 0.65rem; opacity: 0.7; text-align: right;'>" . $time . "</div>";
        echo "</div>";
        echo "</div>";
    }
} catch (PDOException $e) {
    echo "<div class='text-center text-danger'>Database error</div>";
}
