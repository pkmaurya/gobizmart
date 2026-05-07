<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch Dynamic Content
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = 'help-center'");
$stmt->execute();
$page = $stmt->fetch();
?>

<div class="py-5 min-vh-100" style="background-color: var(--light);">
    <!-- Hero Section -->
    <div class="container py-5 text-center overflow-hidden">
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -0.04em;"><?php echo $page['title'] ?? 'How can we help?'; ?></h1>
        <div class="col-lg-6 mx-auto">
            <div class="search-box p-1 d-flex bg-white shadow-lg rounded-pill border">
                <i class="bi bi-search ms-3 d-flex align-items-center text-muted"></i>
                <input type="text" class="form-control border-0 bg-transparent py-3 px-3" placeholder="Search for answers...">
                <button class="btn btn-primary rounded-pill px-4 fw-bold">Search</button>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="container pb-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-md-5 bg-white prose">
                <?php if(!empty($page['content'])): ?>
                    <?php echo $page['content']; ?>
                <?php else: ?>
                    <!-- Fallback to original layout if no DB content -->
                    <div class="row g-4 justify-content-center mb-5">
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 bg-light">
                                <div class="mb-3"><i class="bi bi-flag fs-1 text-primary"></i></div>
                                <h6 class="fw-bold text-dark">Getting Started</h6>
                                <p class="small text-muted mb-0">Learn the basics and set up your first listing.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 bg-light">
                                <div class="mb-3"><i class="bi bi-credit-card fs-1 text-primary"></i></div>
                                <h6 class="fw-bold text-dark">Billing & Plans</h6>
                                <p class="small text-muted mb-0">Manage your subscriptions and payments.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .prose h1, .prose h2, .prose h3 { font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; }
    .prose p { line-height: 1.8; color: #475569; margin-bottom: 1.5rem; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
