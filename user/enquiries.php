<?php
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to access this page.');
    redirect(APP_URL . '/login.php');
}

// Fetch Enquiries for businesses owned by the user
$stmt = $pdo->prepare("
    SELECT e.*, b.name as business_name 
    FROM enquiries e 
    JOIN businesses b ON e.business_id = b.id 
    WHERE b.user_id = ? 
    ORDER BY e.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$enquiries = $stmt->fetchAll();

// Mark as read if ID provided
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    
    // Safety check: ensure enquiry belongs to user's business
    $stmtCheck = $pdo->prepare("SELECT e.id FROM enquiries e JOIN businesses b ON e.business_id = b.id WHERE e.id = ? AND b.user_id = ?");
    $stmtCheck->execute([$id, $_SESSION['user_id']]);
    
    if ($stmtCheck->fetch()) {
        $pdo->prepare("UPDATE enquiries SET status = 'read' WHERE id = ?")->execute([$id]);
    }
    
    redirect('enquiries.php');
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
    <div class="mb-4">
        <h2 class="fw-bold text-dark">Business Leads</h2>
        <p class="text-muted">Direct enquiries from potential customers interested in your services.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Sender Info</th>
                        <th>Business</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($enquiries)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No enquiries received yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach($enquiries as $e): ?>
                        <tr class="<?php echo $e['status'] == 'new' ? 'table-primary fw-bold' : ''; ?>">
                            <td class="ps-4">
                                <div class="text-dark"><?php echo htmlspecialchars($e['name']); ?></div>
                                <div class="small text-muted fw-normal"><?php echo htmlspecialchars($e['email']); ?></div>
                                <div class="small text-muted fw-normal"><?php echo htmlspecialchars($e['phone']); ?></div>
                            </td>
                            <td><span class="badge bg-secondary-subtle text-secondary rounded-pill px-3"><?php echo htmlspecialchars($e['business_name']); ?></span></td>
                            <td class="small" style="max-width: 300px;"><?php echo htmlspecialchars($e['message']); ?></td>
                            <td class="small text-muted"><?php echo date('M d, Y', strtotime($e['created_at'])); ?></td>
                            <td>
                                <span class="badge <?php echo $e['status'] == 'new' ? 'bg-primary' : 'bg-light text-dark'; ?> rounded-pill px-3">
                                    <?php echo ucfirst($e['status']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <?php if($e['status'] == 'new'): ?>
                                    <a href="?read=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Mark Read</a>
                                <?php endif; ?>
                                <a href="mailto:<?php echo $e['email']; ?>" class="btn btn-sm btn-primary rounded-circle shadow-sm ms-2"><i class="bi bi-reply"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
