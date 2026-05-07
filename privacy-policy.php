<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch Dynamic Content
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = 'privacy-policy'");
$stmt->execute();
$page = $stmt->fetch();
?>

<div class="py-5 min-vh-100" style="background-color: var(--light);">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white prose">
                    <h1 class="fw-bold mb-2"><?php echo $page['title'] ?? 'Privacy Policy'; ?></h1>
                    <p class="text-muted small mb-4">Last Updated: <?php echo date('M d, Y', strtotime($page['updated_at'] ?? 'now')); ?></p>
                    <hr class="my-4 opacity-10">

                    <?php if(!empty($page['content'])): ?>
                        <?php echo $page['content']; ?>
                    <?php else: ?>
                        <p class="text-muted">Content for this page is being finalized. Please contact <?php echo getSetting('contact_email', $pdo); ?> for details.</p>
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
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
