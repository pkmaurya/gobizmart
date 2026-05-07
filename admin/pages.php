<?php 
require_once __DIR__ . '/header.php'; 

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action == 'edit' && $id) {
    $content = $_POST['content'];
    $title = sanitize($_POST['title']);
    
    $stmt = $pdo->prepare("UPDATE pages SET title = ?, content = ? WHERE id = ?");
    $stmt->execute([$title, $content, $id]);
    
    logAdminAction('Page Updated', "Updated page: $title", $pdo);
    setFlash('success', 'Page content updated successfully.');
    redirect('pages.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM pages")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch items
$pages = $pdo->query("SELECT * FROM pages ORDER BY title ASC LIMIT $limit OFFSET $offset")->fetchAll();
?>

<!-- CKEditor 5 Classic -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable { min-height: 400px; }
    .ck-content { font-family: 'Outfit', sans-serif; }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        ClassicEditor
            .create(document.querySelector('#page_content'), {
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo'],
            })
            .catch(error => {
                console.error(error);
            });
    });
</script>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manage Pages</h3>
</div>

<?php if($action == 'edit' && $id): 
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = ?");
    $stmt->execute([$id]);
    $page = $stmt->fetch();
?>
    <div class="card p-4 border-0 shadow-sm rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Editing: <?php echo $page['title']; ?></h5>
            <a href="pages.php" class="btn btn-light btn-sm rounded-pill px-3">Back to List</a>
        </div>
        <form action="pages.php?action=edit&id=<?php echo $id; ?>" method="POST">
            <div class="mb-4">
                <label class="form-label fw-bold">Page Title</label>
                <input type="text" name="title" class="form-control rounded-3" value="<?php echo htmlspecialchars($page['title']); ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Page Content</label>
                <textarea name="content" id="page_content" class="form-control"><?php echo $page['content']; ?></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-premium px-5 py-3">Update Page Content</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="card p-4 border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 border-0 py-3 text-muted small text-uppercase fw-bold">Page Title</th>
                        <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Slug</th>
                        <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Last Updated</th>
                        <th class="text-end pe-4 border-0 py-3 text-muted small text-uppercase fw-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pages as $p): ?>
                        <tr>
                            <td class="ps-4"><span class="fw-bold"><?php echo $p['title']; ?></span></td>
                            <td><code>/<?php echo $p['slug']; ?>.php</code></td>
                            <td class="small text-muted"><?php echo date('M d, Y H:i', strtotime($p['updated_at'])); ?></td>
                            <td class="text-end pe-4">
                                <a href="pages.php?action=edit&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3">
                                    <i class="bi bi-pencil me-1"></i> Edit Content
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php echo renderPagination($total_pages, $page, "pages.php?page={page}"); ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
