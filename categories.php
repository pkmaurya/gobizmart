<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch All Categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">Explore All Categories</h1>
            <p class="lead text-muted">Find exactly what you're looking for by browsing our diverse categories.</p>
        </div>

        <div class="row g-4">
            <?php foreach($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="search.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark h-100">
                        <div class="card h-100 border-0 shadow-sm category-card p-4 text-center hover-up transition-all bg-white rounded-4">
                            <div class="icon-box mx-auto mb-3 bg-primary bg-opacity-10 text-primary">
                                <i class="bi <?php echo $cat['icon']; ?>"></i>
                            </div>
                            <h5 class="fw-bold mb-2"><?php echo $cat['name']; ?></h5>
                            <p class="text-muted small mb-0">Browse listings in this category</p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
    .transition-all { transition: all 0.3s ease; }
    .hover-up:hover { transform: translateY(-10px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
