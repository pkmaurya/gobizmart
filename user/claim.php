<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to claim a business listing.');
    redirect(APP_URL . '/login.php');
}

$business_id = $_GET['id'] ?? null;
if (!$business_id) redirect(APP_URL);

// Fetch Business
$stmt = $pdo->prepare("SELECT * FROM businesses WHERE id = ?");
$stmt->execute([$business_id]);
$biz = $stmt->fetch();

if (!$biz) redirect(APP_URL);

// Handle Claim Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken($_POST['csrf_token']);
    
    $user_id = $_SESSION['user_id'];
    $message = sanitize($_POST['message']);
    
    // In a real app, we would store this in a 'claims' table for admin review.
    // For now, we'll simulate an admin notification.
    
    setFlash('success', 'Your claim request for "' . $biz['name'] . '" has been submitted for review. Our team will contact you shortly.');
    redirect(APP_URL . '/user/dashboard.php');
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-dark text-white p-4">
                        <h4 class="fw-bold mb-0">Claim Your Business</h4>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4 text-center">
                            <div class="icon-box bg-primary-subtle text-primary mx-auto mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-patch-check-fill fs-1"></i>
                            </div>
                            <h5 class="fw-bold"><?php echo $biz['name']; ?></h5>
                            <p class="text-muted small">Verify ownership to manage your profile, reply to reviews, and see analytics.</p>
                        </div>

                        <form action="" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase">Verification Message</label>
                                <textarea name="message" class="form-control rounded-3" rows="4" placeholder="Briefly describe your relationship with this business (Owner, Manager, etc.)" required></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase">Proof of Ownership (Optional)</label>
                                <input type="file" class="form-control rounded-pill">
                                <small class="text-muted mt-2 d-block">Upload a business license or utility bill to speed up verification.</small>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">Submit Claim Request</button>
                            <a href="<?php echo APP_URL; ?>/listing/<?php echo $biz['slug']; ?>" class="btn btn-link w-100 text-muted mt-3 text-decoration-none">Cancel and Return</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
