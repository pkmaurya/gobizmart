<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Check if user is admin
if (!isAdmin()) {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

reset($_FILES);
$temp = current($_FILES);

if (is_uploaded_file($temp['tmp_name'])) {
    // Sanitize input
    if (preg_match("/([^\w\s\d\-_~,;:\[\]\(\).])|([\.]{2,})/", $temp['name'])) {
        header("HTTP/1.1 400 Invalid file name.");
        return;
    }

    // Verify extension
    $extension = strtolower(pathinfo($temp['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, array("gif", "jpg", "png", "webp", "jpeg"))) {
        header("HTTP/1.1 400 Invalid extension.");
        return;
    }

    // Accept upload if there was no error
    $filename = 'blog_' . time() . '_' . uniqid() . '.' . $extension;
    $filetowrite = __DIR__ . '/../uploads/blog/' . $filename;

    if (move_uploaded_file($temp['tmp_name'], $filetowrite)) {
        // Determine the base URL for the response
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http';
        $base_url = APP_URL . '/uploads/blog/';
        
        // Respond to the successful upload with JSON for CKEditor 5
        echo json_encode(['url' => $base_url . $filename]);
    } else {
        header("HTTP/1.1 500 Server Error");
    }
} else {
    header("HTTP/1.1 500 Server Error");
}
?>
