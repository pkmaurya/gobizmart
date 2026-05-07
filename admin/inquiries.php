<?php 
require_once __DIR__ . '/header.php'; 

try {
    $action = $_GET['action'] ?? 'list';
    $id = $_GET['id'] ?? null;

    if ($action == 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('danger', 'Inquiry deleted.');
        redirect('inquiries.php');
    }

    // Pagination Logic
    $limit = 10;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // Count total
    $total_items = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn() ?: 0;
    $total_pages = ceil($total_items / $limit);

    // Fetch items
    $query = "SELECT i.*, b.name as business_name, b.slug as business_slug 
              FROM inquiries i 
              JOIN businesses b ON i.business_id = b.id 
              ORDER BY i.created_at DESC 
              LIMIT $limit OFFSET $offset";
    $inquiries = $pdo->query($query)->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>";
    $inquiries = [];
    $total_pages = 0;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Business Inquiries (Leads)</h3>
</div>

<div class="card p-4 bg-white shadow-sm border-0 rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light bg-opacity-50">
                <tr>
                    <th class="ps-4 border-0 py-3 text-muted small text-uppercase fw-bold">Prospect</th>
                    <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Business</th>
                    <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Subject</th>
                    <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Date</th>
                    <th class="text-end pe-4 border-0 py-3 text-muted small text-uppercase fw-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($inquiries)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No inquiries found.</td></tr>
                <?php else: ?>
                    <?php foreach($inquiries as $inq): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($inq['name']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($inq['email']); ?></div>
                            </td>
                            <td>
                                <a href="<?php echo APP_URL; ?>/listing/<?php echo $inq['business_slug']; ?>" target="_blank" class="text-decoration-none fw-bold text-primary small">
                                    <?php echo htmlspecialchars($inq['business_name']); ?> <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($inq['subject']); ?></td>
                            <td class="text-muted small"><?php echo date('M d, Y', strtotime($inq['created_at'])); ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#viewInq<?php echo $inq['id']; ?>">View</button>
                                <a href="inquiries.php?action=delete&id=<?php echo $inq['id']; ?>" class="btn btn-sm btn-white text-danger border shadow-sm rounded-circle" onclick="return confirm('Delete this inquiry?')"><i class="bi bi-trash"></i></a>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="viewInq<?php echo $inq['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-4">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold">Inquiry Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start pt-4">
                                                <div class="mb-4 d-flex justify-content-between">
                                                    <div>
                                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Prospect</label>
                                                        <div class="fw-bold fs-5"><?php echo htmlspecialchars($inq['name']); ?></div>
                                                        <div class="text-primary small"><?php echo htmlspecialchars($inq['email']); ?></div>
                                                    </div>
                                                    <div class="text-end">
                                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Business</label>
                                                        <div class="badge bg-light text-dark border fw-bold"><?php echo htmlspecialchars($inq['business_name']); ?></div>
                                                    </div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Subject</label>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($inq['subject']); ?></div>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Message</label>
                                                    <div class="p-3 bg-light rounded-3 text-secondary" style="white-space: pre-wrap;"><?php echo htmlspecialchars($inq['message']); ?></div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php echo renderPagination($total_pages, $page, "inquiries.php?page={page}"); ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
