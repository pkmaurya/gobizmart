<?php 
require_once __DIR__ . '/header.php'; 
?>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable {
        min-height: 400px;
        border-radius: 0 0 1rem 1rem !important;
    }
    .ck-toolbar {
        border-radius: 1rem 1rem 0 0 !important;
        background: #f8f9fa !important;
        border-bottom: 1px solid #dee2e6 !important;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        ClassicEditor
            .create(document.querySelector('#content'), {
                ckfinder: {
                    uploadUrl: 'upload_handler.php'
                },
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                        'blockQuote', 'insertTable', 'imageUpload', 'undo', 'redo'
                    ]
                },
                language: 'en',
                image: {
                    toolbar: [
                        'imageTextAlternative', 'imageStyle:full', 'imageStyle:side'
                    ]
                },
                table: {
                    contentToolbar: [
                        'tableColumn', 'tableRow', 'mergeTableCells'
                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
    });
</script>
<?php

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Fetch Admin Users for Author selection
$admins = $pdo->query("SELECT id, username FROM users WHERE role = 'admin'")->fetchAll();

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $slug = sanitize($_POST['slug']); // Explicit slug
    if (empty($slug)) {
        $slug = slugify($title);
    }
    $content = $_POST['content'];
    $author_id = $_POST['author_id'] ?? $_SESSION['user_id'];
    $published_at = $_POST['published_at'] ?? date('Y-m-d H:i:s');
    $tags = sanitize($_POST['tags']);
    $keywords = sanitize($_POST['keywords']);
    $meta_title = sanitize($_POST['meta_title']);
    $meta_description = sanitize($_POST['meta_description']);
    $status = sanitize($_POST['status'] ?? 'published');

    // Handle Featured Image Upload
    $img_name = $_POST['existing_image'] ?? null;
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        $img_name = 'featured_' . time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['featured_image']['tmp_name'], __DIR__ . '/../uploads/blog/' . $img_name);
    }

    if ($action == 'add') {
        $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, tags, keywords, meta_title, meta_description, published_at, author_id, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $content, $tags, $keywords, $meta_title, $meta_description, $published_at, $author_id, $img_name, $status]);
        logAdminAction('Blog Created', "New post: $title", $pdo);
        setFlash('success', 'Blog post created successfully.');
    } elseif ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, tags = ?, keywords = ?, meta_title = ?, meta_description = ?, published_at = ?, author_id = ?, image = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $slug, $content, $tags, $keywords, $meta_title, $meta_description, $published_at, $author_id, $img_name, $status, $id]);
        logAdminAction('Blog Updated', "Post ID: $id ($title)", $pdo);
        setFlash('success', 'Blog post updated successfully.');
    }
    redirect('blogs.php');
}

if ($action == 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    logAdminAction('Blog Deleted', "Post ID: $id", $pdo);
    setFlash('danger', 'Blog post deleted.');
    redirect('blogs.php');
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total
$total_items = $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch items
$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT $limit OFFSET $offset")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Manage Blog Posts</h3>
        <p class="text-muted small mb-0">Create, edit, and publish blog articles.</p>
    </div>
    <?php if($action == 'list'): ?>
        <a href="blogs.php?action=add" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-lg me-1"></i> New Post</a>
    <?php else: ?>
        <a href="blogs.php" class="btn btn-outline-secondary rounded-pill px-4"><i class="bi bi-arrow-left me-1"></i> Back to List</a>
    <?php endif; ?>
</div>

<?php if($action == 'add' || $action == 'edit'): 
    $post = [
        'title' => '', 'slug' => '', 'content' => '', 
        'tags' => '', 'keywords' => '', 'meta_title' => '', 
        'meta_description' => '', 'published_at' => date('Y-m-d H:i'), 
        'author_id' => $_SESSION['user_id'] ?? 1, 'image' => '', 'status' => 'published'
    ];
    if($action == 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        $fetched = $stmt->fetch();
        if ($fetched) $post = array_merge($post, $fetched);
    }
?>
    <div class="card p-0 bg-white border-0 rounded-4 shadow-sm overflow-hidden">
        <div class="bg-primary bg-opacity-10 p-4 border-bottom">
            <h5 class="fw-bold mb-0 text-primary"><?php echo ($action == 'edit' ? 'Edit Existing Post' : 'Create New Post'); ?></h5>
        </div>
        <form action="blogs.php?action=<?php echo $action; ?><?php echo $id ? '&id='.$id : ''; ?>" method="POST" enctype="multipart/form-data" class="p-4 p-md-5">
            <div class="row">
                <!-- Left Column: Main Content -->
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Post Title</label>
                        <input type="text" name="title" class="form-control form-control-lg rounded-3 px-4 py-3" value="<?php echo htmlspecialchars($post['title']); ?>" required placeholder="Enter a catchy title...">
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold">Post Content</label>
                        <div class="editor-container rounded-3 border overflow-hidden">
                            <textarea name="content" id="content" class="form-control border-0" rows="15" placeholder="Write your blog content here..."><?php echo $post['content']; ?></textarea>
                        </div>
                    </div>

                    <div class="card bg-light border-0 rounded-4 p-4 mb-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-search me-2"></i>SEO Settings</h6>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control rounded-3" value="<?php echo htmlspecialchars($post['meta_title']); ?>" placeholder="Title for search engines...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Keywords</label>
                            <input type="text" name="keywords" class="form-control rounded-3" value="<?php echo htmlspecialchars($post['keywords']); ?>" placeholder="SEO keywords, comma separated...">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold">Meta Description</label>
                            <textarea name="meta_description" class="form-control rounded-3" rows="3" placeholder="Brief summary for search results..."><?php echo htmlspecialchars($post['meta_description']); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Metadata -->
                <div class="col-lg-4">
                    <div class="card bg-light border-0 rounded-4 p-4 mb-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-gear me-2"></i>Post Settings</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Post Slug</label>
                            <input type="text" name="slug" class="form-control rounded-3" value="<?php echo htmlspecialchars($post['slug']); ?>" placeholder="url-friendly-slug">
                            <div class="form-text text-muted smaller">Auto-generated from title if blank.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Featured Image</label>
                            <?php if ($post['image']): ?>
                                <div class="mb-2">
                                    <img src="../uploads/blog/<?php echo $post['image']; ?>" class="img-fluid rounded border shadow-sm" alt="Featured">
                                    <input type="hidden" name="existing_image" value="<?php echo $post['image']; ?>">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="featured_image" class="form-control rounded-3">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tags</label>
                            <input type="text" name="tags" class="form-control rounded-3" value="<?php echo htmlspecialchars($post['tags']); ?>" placeholder="tag1, tag2...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Publish Date</label>
                            <input type="datetime-local" name="published_at" class="form-control rounded-3" value="<?php echo date('Y-m-d\TH:i', strtotime($post['published_at'])); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Author</label>
                            <select name="author_id" class="form-select rounded-3">
                                <?php foreach ($admins as $admin): ?>
                                    <option value="<?php echo $admin['id']; ?>" <?php echo $admin['id'] == $post['author_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($admin['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="published" <?php echo $post['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $post['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm py-3">
                            <i class="bi bi-save me-2"></i><?php echo ($action == 'add' ? 'Publish Now' : 'Update Post'); ?>
                        </button>
                        <a href="blogs.php" class="btn btn-light rounded-pill py-2">Back to List</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="card p-4 bg-white shadow-sm border-0 rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-3">Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($posts as $p): ?>
                        <tr>
                            <td class="ps-3 fw-bold"><?php echo $p['title']; ?></td>
                            <td class="text-muted small"><?php echo $p['slug']; ?></td>
                            <td>
                                <span class="badge <?php echo $p['status'] == 'published' ? 'bg-success' : 'bg-warning text-dark'; ?> rounded-pill">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                            <td class="text-end pe-3">
                                <a href="blogs.php?action=edit&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-light rounded-pill px-3 me-1">Edit</a>
                                <a href="blogs.php?action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-light text-danger rounded-circle border-0" onclick="return confirm('Delete this post?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php echo renderPagination($total_pages, $page, "blogs.php?page={page}"); ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
