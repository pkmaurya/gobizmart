<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Fetch main categories for the sitemap
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC LIMIT 20")->fetchAll();
$locations = ['New York', 'London', 'Dubai', 'Singapore', 'Mumbai', 'Sydney']; // Dummy locations for demo

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden bg-light bg-pattern-radial" style="min-height: 300px; display: flex; align-items: center; margin-top: -3rem;">
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(67, 97, 238, 0.05); filter: blur(40px); top: -10%; left: -5%;"></div>
    </div>
    <div class="container position-relative py-5" style="z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">DIRECTORY OVERVIEW</div>
                <h1 class="display-4 fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Platform Sitemap</h1>
                <p class="lead text-muted mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Easily navigate through all the main sections, resources, and categories available on GlobalBiz.</p>
            </div>
        </div>
    </div>
</section>

<!-- Sitemap Content -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-5">
            <!-- Main Pages -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 bg-light shadow-sm rounded-4 h-100 p-4 transition-all hover-up">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                            <i class="bi bi-house-door fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Main Pages</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Home</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/search.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Explore Businesses</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/categories.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>All Categories</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/plans.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Pricing Plans</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/about-us.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>About Us</a></li>
                        <li class="mb-0"><a href="<?php echo APP_URL; ?>/contact-us.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Contact Support</a></li>
                    </ul>
                </div>
            </div>

            <!-- Resources -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 bg-light shadow-sm rounded-4 h-100 p-4 transition-all hover-up">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                            <i class="bi bi-book fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Resources</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/blog.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Blog & Articles</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/guides.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Business Guides</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/success-stories.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Success Stories</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/resources.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Downloadable Assets</a></li>
                        <li class="mb-0"><a href="<?php echo APP_URL; ?>/support.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Help Center</a></li>
                    </ul>
                </div>
            </div>

            <!-- Popular Categories -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 bg-light shadow-sm rounded-4 h-100 p-4 transition-all hover-up">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                            <i class="bi bi-tags fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Top Categories</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <?php foreach(array_slice($categories, 0, 6) as $cat): ?>
                            <li class="mb-3"><a href="<?php echo APP_URL; ?>/search.php?category=<?php echo $cat['id']; ?>" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i><?php echo htmlspecialchars($cat['name']); ?></a></li>
                        <?php endforeach; ?>
                        <li class="mb-0 mt-3 pt-3 border-top"><a href="<?php echo APP_URL; ?>/categories.php" class="text-primary text-decoration-none fw-bold small">View All Categories &rarr;</a></li>
                    </ul>
                </div>
            </div>

            <!-- Top Locations -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 bg-light shadow-sm rounded-4 h-100 p-4 transition-all hover-up">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 me-3">
                            <i class="bi bi-geo-alt fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Top Locations</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <?php foreach(array_slice($locations, 0, 6) as $loc): ?>
                            <li class="mb-3"><a href="<?php echo APP_URL; ?>/search.php?location=<?php echo urlencode($loc); ?>" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i><?php echo htmlspecialchars($loc); ?></a></li>
                        <?php endforeach; ?>
                        <li class="mb-0 mt-3 pt-3 border-top"><a href="<?php echo APP_URL; ?>/search.php" class="text-primary text-decoration-none fw-bold small">Explore All Locations &rarr;</a></li>
                    </ul>
                </div>
            </div>

            <!-- Legal & Auth -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 bg-light shadow-sm rounded-4 h-100 p-4 transition-all hover-up mb-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">
                            <i class="bi bi-person fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">User Account</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/login.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Sign In</a></li>
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/register.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Create Account</a></li>
                        <li class="mb-0"><a href="<?php echo APP_URL; ?>/user/add-listing.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>List Your Business</a></li>
                    </ul>
                </div>
            </div>

            <!-- Additional Policies -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 bg-light shadow-sm rounded-4 p-4 transition-all hover-up h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle p-2 me-3">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Legal</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><a href="<?php echo APP_URL; ?>/privacy-policy.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Privacy Policy</a></li>
                        <li class="mb-0"><a href="<?php echo APP_URL; ?>/terms-of-use.php" class="text-secondary text-decoration-none hover-primary fw-medium"><i class="bi bi-chevron-right small me-2 opacity-50"></i>Terms of Use</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .hover-primary:hover { color: var(--primary) !important; padding-left: 3px; transition: all 0.2s ease; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
