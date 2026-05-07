<?php
http_response_code(404);
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5 d-flex align-items-center justify-content-center" style="min-height: 70vh; background: radial-gradient(circle at center, rgba(67, 97, 238, 0.05) 0%, transparent 70%);">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="error-illustration mb-5 animate-fade-up">
                    <div class="display-1 fw-bold text-primary mb-0" style="font-size: 8rem; letter-spacing: -5px; opacity: 0.8;">404</div>
                    <div class="h3 fw-bold text-heading mt-n4">Oops! Page Not Found</div>
                </div>
                
                <p class="lead text-secondary mb-5 px-lg-5 animate-fade-up" style="animation-delay: 0.1s;">
                    The page you are looking for might have been removed, had its name changed, or is temporarily unavailable. 
                    Let's get you back on track!
                </p>

                <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mb-5 animate-fade-up" style="animation-delay: 0.2s;">
                    <a href="<?php echo APP_URL; ?>" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-bold">
                        <i class="bi bi-house-door me-2"></i> Go to Homepage
                    </a>
                    <a href="<?php echo APP_URL; ?>/search.php" class="btn btn-outline-dark btn-lg rounded-pill px-5 fw-bold">
                        <i class="bi bi-search me-2"></i> Search Listings
                    </a>
                </div>

                <div class="search-box-container bg-white p-4 rounded-4 shadow-sm border animate-fade-up" style="animation-delay: 0.3s;">
                    <h6 class="text-uppercase small fw-bold text-muted mb-3">Or try searching for something else</h6>
                    <form action="<?php echo APP_URL; ?>/search.php" method="GET" class="d-flex gap-2">
                        <input type="text" name="keyword" class="form-control rounded-pill px-4 border-0 bg-light" placeholder="What are you looking for?">
                        <button type="submit" class="btn btn-warning rounded-circle" style="width: 45px; height: 45px;">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .mt-n4 {
        margin-top: -1.5rem !important;
    }
    .error-illustration {
        position: relative;
    }
    .error-illustration::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 10px;
        background: rgba(0,0,0,0.05);
        filter: blur(5px);
        border-radius: 50%;
        z-index: -1;
    }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
