<?php
require_once __DIR__ . '/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$id]);
    setFlash('success', 'Testimonial deleted successfully.');
    redirect('testimonials.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $role = sanitize($_POST['role']);
    $company = sanitize($_POST['company']);
    $content = sanitize($_POST['content']);
    $rating = (int)$_POST['rating'];
    $status = $_POST['status'];
    $id = $_POST['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE testimonials SET name = ?, role = ?, company = ?, content = ?, rating = ?, status = ? WHERE id = ?");
        $stmt->execute([$name, $role, $company, $content, $rating, $status, $id]);
        setFlash('success', 'Testimonial updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, company, content, rating, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $role, $company, $content, $rating, $status]);
        setFlash('success', 'Testimonial added successfully.');
    }
    redirect('testimonials.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch items
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT $limit OFFSET $offset")->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage Testimonials</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#testiModal">
            <i class="bi bi-plus-lg me-1"></i> Add Testimonial
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Client</th>
                        <th>Role/Company</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($testimonials as $t): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold"><?php echo htmlspecialchars($t['name']); ?></div>
                                <div class="small text-muted"><?php echo substr($t['content'], 0, 50); ?>...</div>
                            </td>
                            <td><?php echo htmlspecialchars($t['role']); ?> @ <?php echo htmlspecialchars($t['company']); ?></td>
                            <td>
                                <div class="text-warning small">
                                    <?php for($i=1; $i<=5; $i++) echo '<i class="bi bi-star'.($i<=$t['rating'] ? '-fill' : '').'"></i>'; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?php echo $t['status'] == 'approved' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?> rounded-pill px-3">
                                    <?php echo ucfirst($t['status']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light border-0 edit-btn" 
                                        data-id="<?php echo $t['id']; ?>" 
                                        data-name="<?php echo htmlspecialchars($t['name']); ?>"
                                        data-role="<?php echo htmlspecialchars($t['role']); ?>"
                                        data-company="<?php echo htmlspecialchars($t['company']); ?>"
                                        data-content="<?php echo htmlspecialchars($t['content']); ?>"
                                        data-rating="<?php echo $t['rating']; ?>"
                                        data-status="<?php echo $t['status']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="?delete=<?php echo $t['id']; ?>" class="btn btn-sm btn-light border-0 text-danger" onclick="return confirm('Delete this testimonial?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-top">
            <?php echo renderPagination($total_pages, $page, "testimonials.php?page={page}"); ?>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="testiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            <input type="hidden" name="id" id="testi-id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modal-title">Add Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Client Name</label>
                    <input type="text" name="name" id="testi-name" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Role</label>
                        <input type="text" name="role" id="testi-role" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Company</label>
                        <input type="text" name="company" id="testi-company" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Testimonial Content</label>
                    <textarea name="content" id="testi-content" class="form-control" rows="4" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Rating (1-5)</label>
                        <select name="rating" id="testi-rating" class="form-select">
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" id="testi-status" class="form-select">
                            <option value="approved">Approved</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Save Testimonial</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('modal-title').innerText = 'Edit Testimonial';
        document.getElementById('testi-id').value = btn.dataset.id;
        document.getElementById('testi-name').value = btn.dataset.name;
        document.getElementById('testi-role').value = btn.dataset.role;
        document.getElementById('testi-company').value = btn.dataset.company;
        document.getElementById('testi-content').value = btn.dataset.content;
        document.getElementById('testi-rating').value = btn.dataset.rating;
        document.getElementById('testi-status').value = btn.dataset.status;
        new bootstrap.Modal(document.getElementById('testiModal')).show();
    });
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
