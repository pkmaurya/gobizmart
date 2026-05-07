<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch Dynamic Content
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = 'documentation'");
$stmt->execute();
$page = $stmt->fetch();
?>

<div class="py-5 min-vh-100" style="background-color: var(--light);">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Sidebar Navigation (Optional) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="sticky-top" style="top: 100px;">
                    <h6 class="text-uppercase fw-bold mb-4 small text-muted">Documentation</h6>
                    <nav class="nav flex-column gap-2 small fw-bold">
                        <a href="#overview" class="nav-link text-dark p-0 hover-primary active">Platform Overview</a>
                        <a href="help-center.php" class="nav-link text-dark p-0 hover-primary">Help Center</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="mb-5">
                    <h1 class="display-4 fw-bold mb-3" style="letter-spacing: -0.04em;"><?php echo $page['title'] ?? 'Platform Documentation'; ?></h1>
                    <p class="lead text-secondary">Updated on <?php echo date('M d, Y', strtotime($page['updated_at'] ?? 'now')); ?></p>
                </div>

                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm prose">
                    <?php if(!empty($page['content'])): ?>
                        <?php echo $page['content']; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-file-earmark-text display-1 text-light mb-4"></i>
                            <p class="text-muted">Content is being updated. Please check back later.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .prose h1, .prose h2, .prose h3 { font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; }
    .prose p { line-height: 1.8; color: #475569; margin-bottom: 1.5rem; }
    .prose ul { padding-left: 1.5rem; margin-bottom: 1.5rem; }
    .prose li { margin-bottom: 0.5rem; color: #475569; }
    .hover-primary:hover { color: var(--bs-primary) !important; padding-left: 5px; transition: all 0.3s ease; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
