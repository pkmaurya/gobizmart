<?php 
require_once __DIR__ . '/header.php'; 

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $price = $_POST['price'];
    $duration = $_POST['duration_days'];
    $features = $_POST['features'];

    if ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE plans SET name = ?, price = ?, duration_days = ?, features = ? WHERE id = ?");
        $stmt->execute([$name, $price, $duration, $features, $id]);
        logAdminAction('Plan Updated', "Plan ID: $id ($name)", $pdo);
        setFlash('success', 'Plan updated successfully.');
    }
    redirect('plans.php');
}

// Fetch Plans
$plans = $pdo->query("SELECT * FROM plans")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Subscription Plans</h3>
</div>

<?php if($action == 'edit' && $id): 
    $stmt = $pdo->prepare("SELECT * FROM plans WHERE id = ?");
    $stmt->execute([$id]);
    $plan = $stmt->fetch();
?>
    <div class="card p-4 bg-white border-0 rounded-4 shadow-sm">
        <h5 class="fw-bold mb-4">Edit <?php echo $plan['name']; ?> Plan</h5>
        <form action="plans.php?action=edit&id=<?php echo $id; ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Plan Name</label>
                    <input type="text" name="name" class="form-control rounded-pill px-4" value="<?php echo $plan['name']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Price ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control rounded-pill px-4" value="<?php echo $plan['price']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Duration (Days)</label>
                    <input type="number" name="duration_days" class="form-control rounded-pill px-4" value="<?php echo $plan['duration_days']; ?>" required>
                </div>
                <div class="col-12 mb-4">
                    <label class="form-label fw-bold">Features (Comma separated)</label>
                    <textarea name="features" class="form-control rounded-4 px-4 py-3" rows="3"><?php echo $plan['features']; ?></textarea>
                    <small class="text-muted">Separate each feature with a comma.</small>
                </div>
            </div>
            <div class="text-end">
                <a href="plans.php" class="btn btn-light rounded-pill px-4 me-2">Cancel</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach($plans as $p): ?>
            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm rounded-4 h-100 bg-white text-center">
                    <h5 class="fw-bold text-primary mb-3"><?php echo $p['name']; ?></h5>
                    <h2 class="fw-extrabold mb-1"><?php echo formatCurrency($p['price']); ?></h2>
                    <p class="text-muted small mb-4">per <?php echo $p['duration_days']; ?> days</p>
                    
                    <div class="p-3 bg-light rounded-4 mb-4 text-start">
                        <small class="fw-bold text-uppercase d-block mb-2 text-secondary">Features:</small>
                        <p class="small mb-0 text-secondary"><?php echo str_replace(',', ' • ', $p['features']); ?></p>
                    </div>

                    <a href="plans.php?action=edit&id=<?php echo $p['id']; ?>" class="btn btn-outline-primary rounded-pill w-100">Edit Plan</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
