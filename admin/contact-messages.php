<?php 
require_once __DIR__ . '/header.php'; 

// Ensure table exists or handle error
try {
    $action = $_GET['action'] ?? 'list';
    $id = $_GET['id'] ?? null;

    if ($action == 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('danger', 'Message deleted.');
        redirect('contact-messages.php');
    }

    if ($action == 'read' && $id) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Message marked as read.');
        redirect('contact-messages.php');
    }

    // Pagination Logic
    $limit = 10;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // Count total
    $total_items = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn() ?: 0;
    $total_pages = ceil($total_items / $limit);

    // Fetch items
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT $limit OFFSET $offset")->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>";
    $messages = [];
    $total_pages = 0;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Contact Form Messages</h3>
</div>

<div class="card p-4 bg-white shadow-sm border-0 rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light bg-opacity-50">
                <tr>
                    <th class="ps-4 border-0 py-3 text-muted small text-uppercase fw-bold">From</th>
                    <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Subject</th>
                    <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Status</th>
                    <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Date</th>
                    <th class="text-end pe-4 border-0 py-3 text-muted small text-uppercase fw-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($messages)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No messages found.</td></tr>
                <?php else: ?>
                    <?php foreach($messages as $msg): ?>
                        <tr class="<?php echo $msg['status'] == 'unread' ? 'fw-bold bg-light bg-opacity-10' : ''; ?>">
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($msg['name']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($msg['email']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($msg['subject'] ?: '(No Subject)'); ?></td>
                            <td>
                                <?php if($msg['status'] == 'unread'): ?>
                                    <span class="badge rounded-pill bg-primary px-3 py-2">Unread</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-light text-muted px-3 py-2">Read</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#viewMsg<?php echo $msg['id']; ?>">View</button>
                                <a href="contact-messages.php?action=delete&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-white text-danger border shadow-sm rounded-circle" onclick="return confirm('Delete this message?')"><i class="bi bi-trash"></i></a>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="viewMsg<?php echo $msg['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-4">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold">Message Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start pt-4">
                                                <div class="mb-4">
                                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">From</label>
                                                    <div class="fw-bold fs-5"><?php echo htmlspecialchars($msg['name']); ?></div>
                                                    <div class="text-primary small"><?php echo htmlspecialchars($msg['email']); ?></div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Subject</label>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($msg['subject'] ?: '(No Subject)'); ?></div>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Message</label>
                                                    <div class="p-3 bg-light rounded-3 text-secondary" style="white-space: pre-wrap;"><?php echo htmlspecialchars($msg['message']); ?></div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <?php if($msg['status'] == 'unread'): ?>
                                                    <a href="contact-messages.php?action=read&id=<?php echo $msg['id']; ?>" class="btn btn-primary rounded-pill px-4 fw-bold">Mark as Read</a>
                                                <?php endif; ?>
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
    <?php echo renderPagination($total_pages, $page, "contact-messages.php?page={page}"); ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
