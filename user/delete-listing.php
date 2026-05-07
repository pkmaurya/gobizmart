<?php 
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];
$listing_id = $_GET['id'] ?? null;

if ($listing_id) {
    // Ownership check
    $stmt = $pdo->prepare("SELECT logo FROM businesses WHERE id = ? AND user_id = ?");
    $stmt->execute([$listing_id, $user_id]);
    $biz = $stmt->fetch();

    if ($biz) {
        // Delete logo if exists
        if ($biz['logo'] && file_exists(__DIR__ . '/../uploads/logos/' . $biz['logo'])) {
            unlink(__DIR__ . '/../uploads/logos/' . $biz['logo']);
        }

        // Delete listing
        $stmt = $pdo->prepare("DELETE FROM businesses WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$listing_id, $user_id])) {
            setFlash('success', 'Listing deleted successfully.');
        } else {
            setFlash('danger', 'Failed to delete listing.');
        }
    } else {
        setFlash('danger', 'Listing not found or access denied.');
    }
}

redirect('listings.php');
