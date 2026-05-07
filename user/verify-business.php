<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to verify your business.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Get user businesses
$stmt = $pdo->prepare("SELECT id, name, is_verified, verification_doc FROM businesses WHERE user_id = ?");
$stmt->execute([$user_id]);
$businesses = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $biz_id = filter_var($_POST['business_id'] ?? 0, FILTER_VALIDATE_INT);
    
    // Check if business belongs to user
    $owns = false;
    foreach ($businesses as $b) {
        if ($b['id'] == $biz_id) $owns = true;
    }

    if ($owns && isset($_FILES['doc']) && $_FILES['doc']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['doc']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid('verify_') . '.' . $ext;
            $upload_dir = __DIR__ . '/../uploads/verifications/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            
            if (move_uploaded_file($_FILES['doc']['tmp_name'], $upload_dir . $new_filename)) {
                $stmt = $pdo->prepare("UPDATE businesses SET verification_doc = ? WHERE id = ?");
                $stmt->execute([$new_filename, $biz_id]);
                setFlash('success', 'Verification document submitted successfully! Admin will review it shortly.');
                redirect('verify-business.php');
            } else {
                setFlash('danger', 'Failed to upload document.');
            }
        } else {
            setFlash('danger', 'Invalid file type. Only JPG, PNG, and PDF allowed.');
        }
    } else {
        setFlash('danger', 'Invalid request or file missing.');
    }
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <?php require_once __DIR__ . '/sidebar.php'; ?>
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-patch-check-fill text-primary display-4 mb-3"></i>
                        <h3 class="fw-bold">Get Your Business Verified</h3>
                        <p class="text-muted">Upload a valid business license, registration document, or utility bill to get the trusted Blue Tick on your profile.</p>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <?php if (empty($businesses)): ?>
                                <div class="alert alert-warning rounded-3">You don't have any businesses yet. <a href="add-listing.php">Add one first</a>.</div>
                            <?php else: ?>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Select Business</label>
                                        <select name="business_id" class="form-select form-select-lg rounded-3 bg-light" required>
                                            <option value="">-- Choose Business --</option>
                                            <?php foreach ($businesses as $b): ?>
                                                <option value="<?php echo $b['id']; ?>" <?php echo $b['is_verified'] ? 'disabled' : ''; ?>>
                                                    <?php echo htmlspecialchars($b['name']); ?> 
                                                    <?php if($b['is_verified']) echo '(Already Verified ✓)'; ?>
                                                    <?php if(!$b['is_verified'] && $b['verification_doc']) echo '(Pending Review)'; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Upload Document <small class="text-muted fw-normal">(JPG, PNG, PDF max 5MB)</small></label>
                                        <input type="file" name="doc" class="form-control form-control-lg bg-light rounded-3" accept=".jpg,.jpeg,.png,.pdf" required>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">Submit for Verification</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
