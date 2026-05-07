<?php
$current_page = basename($_SERVER['PHP_SELF']);
$unread_count = 0;
if (isLoggedIn()) {
    $unread_stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
    $unread_stmt->execute([$_SESSION['user_id']]);
    $unread_count = $unread_stmt->fetchColumn();
}
?>
<div class="col-lg-3 mb-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-4 text-center border-bottom bg-slate text-white">
            <div class="mb-3 position-relative d-inline-block">
                <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                    <img src="<?php echo APP_URL; ?>/uploads/profiles/<?php echo $_SESSION['profile_pic']; ?>" class="rounded-circle object-fit-cover shadow-sm border border-white" style="width: 80px; height: 80px;">
                <?php else: ?>
                    <div class="rounded-circle bg-white bg-opacity-25 text-white d-flex align-items-center justify-content-center fw-bold display-6 mx-auto border border-white" style="width: 80px; height: 80px;">
                        <?php echo getInitials(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']); ?>
                    </div>
                <?php endif; ?>
                <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-success border border-white" style="width: 15px; height: 15px;">&nbsp;</span>
            </div>
            <h5 class="fw-bold mb-1"><?php echo trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']; ?></h5>
            <p class="text-white-50 small mb-3">Enterprise Partner</p>
            <a href="profile.php" class="btn btn-sm btn-outline-light rounded-pill px-4 border-white-50">Edit Profile</a>
        </div>
        <div class="list-group list-group-flush p-2">
            <a href="dashboard.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="bi bi-grid-1x2-fill me-2"></i> Executive Overview
            </a>
            <a href="listings.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'listings.php' ? 'active' : ''; ?>">
                <i class="bi bi-briefcase me-2"></i> My Portfolio
            </a>
            <a href="messages.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 rounded-3 mb-1 <?php echo $current_page == 'messages.php' ? 'active' : ''; ?>">
                <div><i class="bi bi-chat-dots me-2"></i> Messages</div>
                <?php if ($unread_count > 0): ?>
                    <span class="badge bg-danger rounded-pill"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="add-listing.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'add-listing.php' ? 'active' : ''; ?>">
                <i class="bi bi-plus-circle me-2"></i> New Placement
            </a>
            <a href="reviews.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'reviews.php' ? 'active' : ''; ?>">
                <i class="bi bi-chat-square-quote me-2"></i> Market Feedback
            </a>
            <a href="enquiries.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'enquiries.php' ? 'active' : ''; ?>">
                <i class="bi bi-envelope-paper me-2"></i> Business Leads
            </a>
            <a href="deals.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'deals.php' ? 'active' : ''; ?>">
                <i class="bi bi-ticket-perforated me-2"></i> My Promotions
            </a>
            <a href="events.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'events.php' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-event me-2"></i> My Events
            </a>
            <a href="bookmarks.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'bookmarks.php' ? 'active' : ''; ?>">
                <i class="bi bi-bookmark-heart me-2"></i> Saved Bookmarks
            </a>
            <a href="subscriptions.php" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 <?php echo $current_page == 'subscriptions.php' ? 'active' : ''; ?>">
                <i class="bi bi-credit-card-2-front me-2"></i> Billing & Plans
            </a>
            <a href="../logout.php" class="list-group-item list-group-item-action border-0 rounded-3 text-danger">
                <i class="bi bi-power me-2"></i> Terminate Session
            </a>
        </div>
    </div>
</div>
