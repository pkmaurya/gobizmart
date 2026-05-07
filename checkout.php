<?php 
require_once __DIR__ . '/includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to proceed to checkout.');
    redirect('login.php');
}

$plan_id = $_GET['plan_id'] ?? null;
if (!$plan_id) redirect('plans.php');

// Fetch Plan
$stmt = $pdo->prepare("SELECT * FROM plans WHERE id = ?");
$stmt->execute([$plan_id]);
$plan = $stmt->fetch();

if (!$plan) redirect('plans.php');

// Handle Mock Payment Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $transaction_id = 'TXN_' . strtoupper(uniqid());
    
    // Create Subscription
    $start_date = date('Y-m-d H:i:s');
    $end_date = date('Y-m-d H:i:s', strtotime("+{$plan['duration_days']} days"));
    
    // For simplicity, we assume the user is subscribing for their LATEST listing or just a general subscription
    // In a real app, you'd associate this with a specific business_id
    $stmt = $pdo->prepare("SELECT id FROM businesses WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $biz = $stmt->fetch();
    $business_id = $biz ? $biz['id'] : 0;

    if ($business_id) {
        $stmt = $pdo->prepare("INSERT INTO subscriptions (user_id, business_id, plan_id, end_date, status) VALUES (?, ?, ?, ?, 'active')");
        $stmt->execute([$user_id, $business_id, $plan_id, $end_date]);
        $subscription_id = $pdo->lastInsertId();

        // Create Payment
        $stmt = $pdo->prepare("INSERT INTO payments (subscription_id, user_id, amount, currency, transaction_id, status) VALUES (?, ?, ?, 'USD', ?, 'success')");
        $stmt->execute([$subscription_id, $user_id, $plan['price'], $transaction_id]);

        // Update Business Plan and Featured Status
        $is_featured = ($plan['type'] != 'free') ? 1 : 0;
        $stmt = $pdo->prepare("UPDATE businesses SET plan_id = ?, is_featured = ? WHERE id = ?");
        $stmt->execute([$plan_id, $is_featured, $business_id]);

        setFlash('success', 'Payment successful! Your listing has been upgraded.');
        redirect('user/dashboard.php');
    } else {
        setFlash('danger', 'You need to create a business listing first before upgrading.');
        redirect('user/add-listing.php');
    }
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white p-4">
                        <h4 class="fw-bold mb-0">Secure Checkout</h4>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4">
                            <h5 class="fw-bold">Order Summary</h5>
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mt-3">
                                <div>
                                    <h6 class="mb-0 fw-bold"><?php echo $plan['name']; ?> Plan</h6>
                                    <small class="text-muted"><?php echo $plan['duration_days']; ?> Days Access</small>
                                </div>
                                <div class="h5 fw-bold mb-0 text-primary"><?php echo formatCurrency($plan['price']); ?></div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-4">Payment Details <small class="text-muted small fw-normal">(Demo Mode)</small></h5>
                        <form action="checkout.php?plan_id=<?php echo $plan_id; ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Cardholder Name</label>
                                <input type="text" class="form-control rounded-pill px-4" placeholder="John Doe" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Card Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-credit-card"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" placeholder="4242 4242 4242 4242" required>
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control rounded-pill px-4" placeholder="MM/YY" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">CVV</label>
                                    <input type="text" class="form-control rounded-pill px-4" placeholder="123" required>
                                </div>
                            </div>
                            
                            <div class="alert alert-info py-2 small rounded-3">
                                <i class="bi bi-shield-lock me-2"></i> This is a simulated checkout for demonstration purposes.
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">Pay <?php echo formatCurrency($plan['price']); ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
