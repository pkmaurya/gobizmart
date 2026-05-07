<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch Dynamic Content
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = 'terms-of-use'");
$stmt->execute();
$page = $stmt->fetch();
?>

<div class="py-5 min-vh-100" style="background-color: var(--light);">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white prose">
                    <h1 class="fw-bold mb-2"><?php echo $page['title'] ?? 'Terms of Use'; ?></h1>
                    <p class="text-muted small mb-4">Effective Date: <?php echo date('M d, Y', strtotime($page['updated_at'] ?? 'now')); ?></p>
                    <hr class="my-4 opacity-10">

                    <?php if(!empty($page['content'])): ?>
                        <?php echo $page['content']; ?>
                    <?php else: ?>
                        <p class="text-muted">Content for this page is being finalized. Please check back later.</p>
                    <?php endif; ?>

                    <div class="mt-5 p-4 bg-light rounded-4 text-center border">
                        <p class="small text-muted mb-0">Questions about our terms? Reach out to <a href="help-center.php" class="text-primary fw-bold text-decoration-none">Legal Support</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .prose h1, .prose h2, .prose h3 { font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; }
    .prose p { line-height: 1.8; color: #475569; margin-bottom: 1.5rem; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
