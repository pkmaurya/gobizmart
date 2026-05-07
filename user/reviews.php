<?php 
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to view reviews.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch reviews for businesses owned by this user
$stmt = $pdo->prepare("
    SELECT r.*, b.name as business_name, u.username as reviewer_name 
    FROM reviews r 
    JOIN businesses b ON r.business_id = b.id 
    JOIN users u ON r.user_id = u.id 
    WHERE b.user_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$reviews = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_id'])) {
    $review_id = $_POST['review_id'];
    $reply = sanitize($_POST['reply']);
    
    // Ensure the review belongs to a business owned by the current user
    $stmt = $pdo->prepare("SELECT r.id FROM reviews r JOIN businesses b ON r.business_id = b.id WHERE r.id = ? AND b.user_id = ?");
    $stmt->execute([$review_id, $user_id]);
    
    if ($stmt->fetch()) {
        $stmt_up = $pdo->prepare("UPDATE reviews SET reply = ?, replied_at = NOW() WHERE id = ?");
        $stmt_up->execute([$reply, $review_id]);
        setFlash('success', 'Reply posted successfully!');
    } else {
        setFlash('danger', 'Unauthorized action.');
    }
    redirect('reviews.php');
}

require_once __DIR__ . '/../includes/header.php'; 
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Market Feedback</h2>
                </div>

                <div class="row g-4">
                    <?php if(empty($reviews)): ?>
                        <div class="col-12 text-center py-5">
                            <div class="icon-box bg-white mx-auto mb-4">
                                <i class="bi bi-chat-square-text fs-1"></i>
                            </div>
                            <h4>No reviews yet.</h4>
                            <p class="text-muted">When customers review your businesses, they will appear here.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($reviews as $review): ?>
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($review['business_name']); ?></h5>
                                            <div class="text-warning mb-2">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <span class="badge <?php 
                                            echo $review['status'] == 'approved' ? 'bg-success-subtle text-success' : 
                                                ($review['status'] == 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger'); 
                                        ?> rounded-pill px-3">
                                            <?php echo ucfirst($review['status']); ?>
                                        </span>
                                    </div>
                                    <p class="text-secondary mb-3">"<?php echo htmlspecialchars($review['comment']); ?>"</p>
                                    <div class="d-flex align-items-center mt-3 pt-3 border-top justify-content-between">
                                        <div class="ms-0">
                                            <small class="text-muted">Reviewed by </small>
                                            <span class="fw-bold small"><?php echo htmlspecialchars($review['reviewer_name']); ?></span>
                                            <small class="text-muted ms-2">• <?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                                        </div>
                                        <?php if(empty($review['reply'])): ?>
                                            <button class="btn btn-primary btn-sm rounded-pill px-4" type="button" data-bs-toggle="collapse" data-bs-target="#reply-<?php echo $review['id']; ?>">
                                                Reply to Review
                                            </button>
                                        <?php endif; ?>
                                    </div>

                                    <?php if(!empty($review['reply'])): ?>
                                        <div class="mt-3 p-3 bg-light rounded-3 border-start border-4 border-primary">
                                            <small class="fw-bold d-block mb-1 text-dark"><i class="bi bi-reply-fill me-1"></i> Your Response:</small>
                                            <p class="mb-0 small text-secondary italic"><?php echo htmlspecialchars($review['reply']); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <div class="collapse mt-3" id="reply-<?php echo $review['id']; ?>">
                                        <form action="reviews.php" method="POST" class="bg-light p-3 rounded-4">
                                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                            <textarea name="reply" class="form-control rounded-3 mb-2" rows="2" placeholder="Write your reply..." required></textarea>
                                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4">Post Reply</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
