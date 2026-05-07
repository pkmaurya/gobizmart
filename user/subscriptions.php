<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to view subscriptions.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Get All Subscriptions
$stmt = $pdo->prepare("SELECT s.*, b.name as business_name, p.name as plan_name, p.price 
                       FROM subscriptions s 
                       JOIN businesses b ON s.business_id = b.id 
                       JOIN plans p ON s.plan_id = p.id 
                       WHERE s.user_id = ? 
                       ORDER BY s.start_date DESC");
$stmt->execute([$user_id]);
$subscriptions = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">My Subscriptions</h2>
                    <a href="../plans.php" class="btn btn-primary rounded-pill px-4 shadow-sm">Upgrade Plan</a>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Business</th>
                                    <th>Plan</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Expires On</th>
                                    <th class="text-end pe-4">Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($subscriptions)): ?>
                                    <tr><td colspan="6" class="text-center py-5">No active subscriptions found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($subscriptions as $sub): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold"><?php echo $sub['business_name']; ?></td>
                                            <td><span class="badge bg-primary-subtle text-primary border-0"><?php echo $sub['plan_name']; ?></span></td>
                                            <td><?php echo formatCurrency($sub['price']); ?></td>
                                            <td>
                                                <?php if($sub['status'] == 'active'): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Expired</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><small class="text-muted"><?php echo date('M d, Y', strtotime($sub['end_date'])); ?></small></td>
                                            <td class="text-end pe-4">
                                                <button class="btn btn-sm btn-light rounded-pill border-0"><i class="bi bi-download"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
