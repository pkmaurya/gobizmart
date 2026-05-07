<?php 
require_once __DIR__ . '/header.php'; 

// Fetch Audit Logs
$logs = $pdo->query("SELECT a.*, u.username as admin_name FROM audit_logs a JOIN users u ON a.admin_id = u.id ORDER BY a.created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Security Audit Logs</h3>
        <p class="text-muted small">Immutable record of administrative actions.</p>
    </div>
</div>

<div class="card p-4 bg-white shadow-sm border-0 rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="ps-3">Date/Time</th>
                    <th>Admin User</th>
                    <th>Action Group</th>
                    <th>Action Details</th>
                    <th class="text-end pe-3">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($logs)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No audit logs found.</td></tr>
                <?php else: ?>
                    <?php foreach($logs as $log): ?>
                        <tr>
                            <td class="ps-3 small text-muted">
                                <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="icon-box bg-primary-subtle text-primary mb-0 me-2" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                        <i class="bi bi-person-badge"></i>
                                    </div>
                                    <span class="fw-bold"><?php echo htmlspecialchars($log['admin_name']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                                    <?php echo htmlspecialchars($log['action']); ?>
                                </span>
                            </td>
                            <td class="small text-dark">
                                <?php echo htmlspecialchars($log['details']); ?>
                            </td>
                            <td class="text-end pe-3 small font-monospace text-muted">
                                <?php echo htmlspecialchars($log['ip_address']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
