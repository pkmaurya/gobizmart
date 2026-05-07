<?php 
require_once __DIR__ . '/header.php'; 

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Delete Action
if ($action == 'delete' && $id) {
    if ($id == 1) { // Protecting the main admin
        setFlash('danger', 'Cannot delete the primary admin.');
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('danger', 'User deleted.');
    }
    redirect('users.php');
}

// Verify Action
if ($action == 'verify' && $id) {
    $stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('success', 'User verified.');
    redirect('users.php');
}

// Toggle Status (Active/Deactivate)
if ($action == 'status' && $id) {
    if ($id == 1) {
        setFlash('danger', 'Cannot deactivate the primary admin.');
    } else {
        $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $current_status = $stmt->fetchColumn();
        $new_status = ($current_status == 'active') ? 'deactivated' : 'active';
        
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        setFlash('success', 'User status updated to ' . $new_status);
    }
    redirect('users.php');
}

// Update User (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $user_id = $_POST['user_id'];
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $role = $_POST['role'];
    
    if ($user_id == 1 && $role != 'admin') {
        setFlash('danger', 'Primary admin must remain an admin.');
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $email, $role, $user_id]);
        setFlash('success', 'User updated successfully.');
    }
    redirect('users.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch items
$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM businesses WHERE user_id = u.id) as business_count FROM users u ORDER BY created_at DESC LIMIT $limit OFFSET $offset")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manage Users</h3>
</div>

<div class="card p-4 bg-white shadow-sm border-0 rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="ps-3">User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Listings</th>
                    <th>Verified</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-3" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <h6 class="mb-0 fw-bold"><?php echo $user['username']; ?></h6>
                            </div>
                        </td>
                        <td class="text-muted small"><?php echo $user['email']; ?></td>
                        <td>
                            <span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary'; ?> uppercase small">
                                <?php echo $user['role']; ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $userStatus = strtolower(trim($user['status'] ?? 'active'));
                            if($userStatus == 'active' || empty($userStatus)): 
                            ?>
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success border-opacity-25 px-2">Active</span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger border-opacity-25 px-2">Deactivated</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?php echo $user['business_count']; ?></td>
                        <td>
                            <?php if($user['is_verified']): ?>
                                <i class="bi bi-patch-check-fill text-primary" title="Verified"></i>
                            <?php else: ?>
                                <a href="users.php?action=verify&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-link text-muted p-0" title="Verify User"><i class="bi bi-patch-check"></i></a>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-sm btn-light rounded-circle border shadow-sm" data-bs-toggle="modal" data-bs-target="#editUser<?php echo $user['id']; ?>" title="Edit User">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <a href="users.php?action=status&id=<?php echo $user['id']; ?>" class="btn btn-sm <?php echo $user['status'] == 'active' ? 'btn-outline-warning' : 'btn-outline-success'; ?> rounded-circle border shadow-sm" title="<?php echo $user['status'] == 'active' ? 'Deactivate' : 'Activate'; ?>">
                                    <i class="bi <?php echo $user['status'] == 'active' ? 'bi-person-x' : 'bi-person-check'; ?>"></i>
                                </a>

                                <?php if($user['role'] != 'admin'): ?>
                                    <a href="users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-light text-danger rounded-circle border shadow-sm" onclick="return confirm('Permanently delete this user?')" title="Delete User">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php echo renderPagination($total_pages, $page, "users.php?page={page}"); ?>
</div>

<!-- Modals outside the table to prevent flickering -->
<?php foreach($users as $user): ?>
<div class="modal fade text-start" id="editUser<?php echo $user['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="users.php" method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-4">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Role</label>
                        <select name="role" class="form-select rounded-3">
                            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_user" class="btn btn-primary rounded-pill px-4">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
