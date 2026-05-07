<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to access this page.');
    redirect(APP_URL . '/login.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $business_id = (int)$_POST['business_id'];
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $coupon_code = sanitize($_POST['coupon_code']);
    $discount = (int)$_POST['discount_percent'];
    $expiry = $_POST['expiry_date'];
    $id = $_POST['id'] ?? null;

    // Verify ownership
    $check = $pdo->prepare("SELECT id FROM businesses WHERE id = ? AND user_id = ?");
    $check->execute([$business_id, $_SESSION['user_id']]);
    if (!$check->fetch()) {
        setFlash('danger', 'Unauthorized action.');
        redirect('deals.php');
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE business_deals SET title = ?, description = ?, coupon_code = ?, discount_percent = ?, expiry_date = ? WHERE id = ?");
        $stmt->execute([$title, $description, $coupon_code, $discount, $expiry, $id]);
        setFlash('success', 'Deal updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO business_deals (business_id, title, description, coupon_code, discount_percent, expiry_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$business_id, $title, $description, $coupon_code, $discount, $expiry]);
        setFlash('success', 'Deal added successfully.');
    }
    redirect('deals.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE d FROM business_deals d JOIN businesses b ON d.business_id = b.id WHERE d.id = ? AND b.user_id = ?")->execute([$id, $_SESSION['user_id']]);
    setFlash('success', 'Deal removed.');
    redirect('deals.php');
}

$my_businesses = $pdo->prepare("SELECT id, name FROM businesses WHERE user_id = ?");
$my_businesses->execute([$_SESSION['user_id']]);
$businesses = $my_businesses->fetchAll();

$stmt = $pdo->prepare("
    SELECT d.*, b.name as business_name 
    FROM business_deals d 
    JOIN businesses b ON d.business_id = b.id 
    WHERE b.user_id = ? 
    ORDER BY d.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$deals = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Promotional Deals</h2>
                        <p class="text-muted">Create discount coupons and special offers for your visitors.</p>
                    </div>
                    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#dealModal">
                        <i class="bi bi-plus-lg me-1"></i> Create Deal
                    </button>
                </div>

                <div class="row g-4">
                    <?php if(empty($deals)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-ticket-perforated display-1 text-muted opacity-25"></i>
                            <p class="mt-3">No deals active. Start by creating your first promotional offer!</p>
                        </div>
                    <?php endif; ?>
                    <?php foreach($deals as $d): ?>
                        <div class="col-md-6 col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-up">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge bg-danger rounded-pill px-3 py-2"><?php echo $d['discount_percent']; ?>% OFF</span>
                                        <div class="dropdown">
                                            <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                <li><a class="dropdown-item" href="?delete=<?php echo $d['id']; ?>" onclick="return confirm('Delete this deal?')">Delete Deal</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($d['title']); ?></h5>
                                    <small class="text-primary d-block mb-3"><?php echo htmlspecialchars($d['business_name']); ?></small>
                                    <p class="small text-muted mb-4"><?php echo htmlspecialchars($d['description']); ?></p>
                                    
                                    <div class="bg-light rounded-3 p-3 text-center border-dashed mb-3">
                                        <small class="text-uppercase text-muted d-block mb-1" style="font-size: 0.65rem;">Coupon Code</small>
                                        <span class="h5 fw-bold text-dark mb-0"><?php echo htmlspecialchars($d['coupon_code']); ?></span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center small mt-auto">
                                        <span class="text-muted"><i class="bi bi-calendar-event me-1"></i> Expires: <?php echo date('M d', strtotime($d['expiry_date'])); ?></span>
                                        <span class="badge bg-success-subtle text-success rounded-pill"><?php echo ucfirst($d['status']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Deal Modal -->
<div class="modal fade" id="dealModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Create New Deal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Select Business</label>
                    <select name="business_id" class="form-select rounded-pill px-3" required>
                        <?php foreach($businesses as $b): ?>
                            <option value="<?php echo $b['id']; ?>"><?php echo $b['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Deal Title</label>
                    <input type="text" name="title" class="form-control rounded-pill px-3" placeholder="e.g. Summer Special Sale" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Coupon Code</label>
                        <input type="text" name="coupon_code" class="form-control rounded-pill px-3" placeholder="SAVE20">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Discount (%)</label>
                        <input type="number" name="discount_percent" class="form-control rounded-pill px-3" value="0">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Short Description</label>
                    <textarea name="description" class="form-control rounded-4 px-3" rows="3" required></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control rounded-pill px-3" required>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Save Deal</button>
            </div>
        </form>
    </div>
</div>

<style>
    .border-dashed { border: 2px dashed #dee2e6; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
