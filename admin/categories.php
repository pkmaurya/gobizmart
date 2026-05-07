<?php 
require_once __DIR__ . '/header.php'; 

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $slug = slugify($name);
    $icon = sanitize($_POST['icon']);
    $description = sanitize($_POST['description']);
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;

    if ($action == 'add') {
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon, description, parent_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $icon, $description, $parent_id]);
        logAdminAction('Category Created', "New category: $name", $pdo);
        setFlash('success', 'Category added successfully.');
    } elseif ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, icon = ?, description = ?, parent_id = ? WHERE id = ?");
        $stmt->execute([$name, $slug, $icon, $description, $parent_id, $id]);
        logAdminAction('Category Updated', "Category ID: $id ($name)", $pdo);
        setFlash('success', 'Category updated.');
    }
    redirect('categories.php');
}

if ($action == 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    logAdminAction('Category Deleted', "Category ID: $id", $pdo);
    setFlash('danger', 'Category deleted.');
    redirect('categories.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch All Categories for selection
$all_categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Fetch Paginated Categories for list
$categories = $pdo->query("SELECT c1.*, c2.name as parent_name FROM categories c1 LEFT JOIN categories c2 ON c1.parent_id = c2.id ORDER BY c1.name ASC LIMIT $limit OFFSET $offset")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?php echo ($action == 'add' ? 'Add Category' : ($action == 'edit' ? 'Edit Category' : 'Manage Categories')); ?></h3>
    <?php if($action == 'list'): ?>
        <a href="categories.php?action=add" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-lg me-1"></i> Add New</a>
    <?php else: ?>
        <a href="categories.php" class="btn btn-outline-secondary rounded-pill px-4">Back to List</a>
    <?php endif; ?>
</div>

<?php if($action == 'add' || $action == 'edit'): 
    $cat = ['name' => '', 'icon' => 'bi-list', 'description' => '', 'parent_id' => ''];
    if($action == 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $cat = $stmt->fetch();
    }
?>
    <div class="card p-4 p-md-5 bg-white border-0 rounded-4 shadow-sm">
        <form action="categories.php?action=<?php echo $action; ?><?php echo $id ? '&id='.$id : ''; ?>" method="POST">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control rounded-pill px-4" value="<?php echo $cat['name']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Icon (Bootstrap Icon Class)</label>
                    <input type="text" name="icon" class="form-control rounded-pill px-4" value="<?php echo $cat['icon']; ?>" placeholder="bi-shop">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Parent Category (Optional)</label>
                        <select name="parent_id" class="form-select rounded-pill px-4">
                            <option value="">None (Top Level)</option>
                            <?php foreach($all_categories as $c): if($c['id'] != $id): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $cat['parent_id'] ? 'selected' : ''; ?>><?php echo $c['name']; ?></option>
                            <?php endif; endforeach; ?>
                        </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control rounded-4 px-4" rows="3"><?php echo $cat['description']; ?></textarea>
                </div>
                <div class="col-md-12 mt-4 text-center">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm"><?php echo ($action == 'add' ? 'Create Category' : 'Update Category'); ?></button>
                </div>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="card p-4 bg-white shadow-sm border-0 rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Icon/Name</th>
                        <th>Slug</th>
                        <th>Parent</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($categories)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">No categories found.</td></tr>
                    <?php else: ?>
                        <?php foreach($categories as $c): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box bg-light text-primary me-3 mb-0" style="width: 35px; height: 35px; font-size: 0.9rem;"><i class="bi <?php echo $c['icon']; ?>"></i></div>
                                        <h6 class="mb-0 fw-bold"><?php echo $c['name']; ?></h6>
                                    </div>
                                </td>
                                <td class="text-muted"><?php echo $c['slug']; ?></td>
                                <td><?php echo $c['parent_name'] ?? '<span class="text-muted small">None</span>'; ?></td>
                                <td class="text-end pe-3">
                                    <a href="categories.php?action=edit&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-light rounded-pill px-3 me-1">Edit</a>
                                    <a href="categories.php?action=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-light text-danger rounded-circle border-0" onclick="return confirm('Permanently delete this category?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php echo renderPagination($total_pages, $page, "categories.php?page={page}"); ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
