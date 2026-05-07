<?php
require_once __DIR__ . '/header.php';

// Handle Approve/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action']; // 'approved' or 'rejected'
    
    if ($action === 'approved') {
        // Fetch claim details
        $claim = $pdo->prepare("SELECT * FROM claim_requests WHERE id = ?")->execute([$id]);
        $claim = $pdo->prepare("SELECT * FROM claim_requests WHERE id = ?");
        $claim->execute([$id]);
        $c = $claim->fetch();
        
        if ($c) {
            // Update business owner
            $pdo->prepare("UPDATE businesses SET user_id = ? WHERE id = ?")->execute([$c['user_id'], $c['business_id']]);
            $pdo->prepare("UPDATE claim_requests SET status = 'approved' WHERE id = ?")->execute([$id]);
            setFlash('success', 'Claim approved and ownership transferred.');
        }
    } else {
        $pdo->prepare("UPDATE claim_requests SET status = 'rejected' WHERE id = ?")->execute([$id]);
        setFlash('warning', 'Claim request rejected.');
    }
    redirect('claims.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM claim_requests")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch items
$claims = $pdo->query("
    SELECT c.*, b.name as business_name, u.username as user_name 
    FROM claim_requests c 
    JOIN businesses b ON c.business_id = b.id 
    JOIN users u ON c.user_id = u.id 
    ORDER BY c.created_at DESC 
    LIMIT $limit OFFSET $offset
")->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="fw-bold">Business Claim Requests</h2>
        <p class="text-muted">Verify and transfer ownership of unclaimed business listings.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-nowrap">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Business</th>
                        <th>Claimant</th>
                        <th>Reason/Message</th>
                        <th>Documents</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($claims)): ?>
                        <tr><td colspan="6" class="text-center py-5">No claim requests found.</td></tr>
                    <?php endif; ?>
                    <?php foreach($claims as $c): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo htmlspecialchars($c['business_name']); ?></td>
                            <td><?php echo htmlspecialchars($c['user_name']); ?></td>
                            <td class="small text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($c['message']); ?></td>
                            <td>
                                <?php if($c['documents']): ?>
                                    <a href="<?php echo APP_URL; ?>/uploads/claims/<?php echo $c['documents']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> View Doc
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">No docs</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php 
                                    echo $c['status'] == 'approved' ? 'bg-success-subtle text-success' : 
                                        ($c['status'] == 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger'); 
                                ?> rounded-pill px-3">
                                    <?php echo ucfirst($c['status']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <?php if($c['status'] == 'pending'): ?>
                                    <a href="?action=approved&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 me-2" onclick="return confirm('Approve this claim? This will transfer ownership.')">
                                        Approve
                                    </a>
                                    <a href="?action=rejected&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Reject this claim?')">
                                        Reject
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Processed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-top">
            <?php echo renderPagination($total_pages, $page, "claims.php?page={page}"); ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
