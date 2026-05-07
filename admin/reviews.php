<?php 
require_once __DIR__ . '/header.php'; 

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($action && $id) {
    if ($action == 'approve') {
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
        logAdminAction('Review Approved', "Review ID: $id", $pdo);
        setFlash('success', 'Review approved.');
    } elseif ($action == 'reject') {
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
        logAdminAction('Review Rejected', "Review ID: $id", $pdo);
        setFlash('warning', 'Review rejected.');
    } elseif ($action == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$id]);
        logAdminAction('Review Deleted', "Review ID: $id", $pdo);
        setFlash('danger', 'Review deleted.');
    }
    redirect('reviews.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch Reviews
$reviews = $pdo->query("SELECT r.*, b.name as business_name, u.username FROM reviews r 
                        JOIN businesses b ON r.business_id = b.id 
                        JOIN users u ON r.user_id = u.id 
                        ORDER BY r.created_at DESC LIMIT $limit OFFSET $offset")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manage Reviews</h3>
</div>

<div class="card p-4 bg-white shadow-sm border-0 rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="ps-3">User</th>
                    <th>Business</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($reviews as $rev): ?>
                    <tr>
                        <td class="ps-3 fw-bold"><?php echo $rev['username']; ?></td>
                        <td><?php echo $rev['business_name']; ?></td>
                        <td>
                            <div class="text-warning small">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="bi <?php echo $i <= $rev['rating'] ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </td>
                        <td>
                            <small class="text-muted d-block"><?php echo htmlspecialchars(substr($rev['comment'], 0, 100)); ?>...</small>
                            <?php if($rev['reply']): ?>
                                <div class="mt-1 small text-primary italic">
                                    <i class="bi bi-reply-fill"></i> Owner: <?php echo htmlspecialchars(substr($rev['reply'], 0, 50)); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($rev['status'] == 'approved'): ?>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Approved</span>
                            <?php elseif($rev['status'] == 'pending'): ?>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <?php if($rev['status'] != 'approved'): ?>
                                <a href="reviews.php?action=approve&id=<?php echo $rev['id']; ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 me-1">Approve</a>
                            <?php endif; ?>
                            <?php if($rev['status'] != 'rejected'): ?>
                                <a href="reviews.php?action=reject&id=<?php echo $rev['id']; ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1">Reject</a>
                            <?php endif; ?>
                            <a href="reviews.php?action=delete&id=<?php echo $rev['id']; ?>" class="btn btn-sm btn-light text-danger rounded-circle border-0" onclick="return confirm('Delete this review?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php echo renderPagination($total_pages, $page, "reviews.php?page={page}"); ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
