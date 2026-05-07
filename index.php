<?php
require_once __DIR__ . '/includes/header.php';

// Fetch Featured & Latest Approved Businesses with Country Slug
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name, c.slug as category_slug, c.icon as category_icon, l.slug as country_slug
                       FROM businesses b 
                       LEFT JOIN categories c ON b.category_id = c.id 
                       LEFT JOIN locations l ON b.country_id = l.id
                       WHERE b.status = 'approved' 
                       ORDER BY b.is_featured DESC, b.plan_id DESC, b.id DESC
                       LIMIT 6");
$stmt->execute();
$featured_businesses = $stmt->fetchAll();

// Fetch Categories with Business Count
$stmt = $pdo->query("
    SELECT c.*, COUNT(b.id) as listing_count 
    FROM categories c 
    LEFT JOIN businesses b ON c.id = b.category_id AND b.status = 'approved'
    GROUP BY c.id 
    ORDER BY listing_count DESC 
    LIMIT 8
");
$popular_categories = $stmt->fetchAll();

// Fetch Latest Blog Posts
$stmt = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 3");
$latest_posts = $stmt->fetchAll();

// Fetch Testimonials
$stmt = $pdo->query("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY id DESC LIMIT 6");
$testimonials = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container position-relative z-1">
        <div class="mb-4 animate-fade-up">
            <span
                class="badge rounded-pill bg-white bg-opacity-10 text-white px-3 py-2 border border-white border-opacity-10">
                <i class="bi bi-patch-check-fill text-accent me-2"></i> Trusted by 12K+ businesses worldwide
            </span>
        </div>
        <h1 class="hero-glow-title animate-fade-up">Find Trusted Businesses <br> <span>in Seconds</span></h1>
        <p class="lead mb-3 text-white-50 max-w-700 mx-auto animate-fade-up" style="animation-delay: 0.1s;">
            Discover, compare and connect with verified businesses across 100+ categories and 85+ cities.
        </p>

        <div class="hero-search-wrapper animate-fade-up"
            style="max-width: 950px; margin: 0 auto; animation-delay: 0.2s;">
            <form action="search.php" method="GET" class="hero-search-box"
                style="background: #ffffff; border-radius: 100px; padding: 8px; display: flex; align-items: center; box-shadow: 0 30px 60px -12px rgba(0,0,0,0.25);">
                <div class="search-input-group" style="flex: 1.5; padding: 0 25px; border-right: 1px solid #e2e8f0;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-search text-muted me-2"></i>
                        <input type="text" name="keyword" class="form-control border-0 shadow-none"
                            style="background: transparent; padding: 12px 0;" placeholder="What are you looking for?">
                    </div>
                </div>
                <div class="search-input-group" style="flex: 1; padding: 0 25px; border-right: 1px solid #e2e8f0;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-grid text-muted me-2"></i>
                        <select name="category" class="form-select border-0 shadow-none"
                            style="background: transparent; padding: 12px 0;">
                            <option value="">All Categories</option>
                            <?php foreach ($popular_categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="search-input-group" style="flex: 1; padding: 0 25px;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt text-muted me-2"></i>
                        <input type="text" name="location" class="form-control border-0 shadow-none"
                            style="background: transparent; padding: 12px 0;" placeholder="Enter location">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm"
                    style="background: #4361ee; border: none;">Search Now</button>
            </form>

            <div class="mt-4 d-flex justify-content-center align-items-center gap-2 animate-fade-up"
                style="animation-delay: 0.3s;">
                <span class="text-white-50 small">Popular Searches:</span>
                <a href="search.php?keyword=Car+Service" class="popular-search-pill">Car Service</a>
                <a href="search.php?keyword=Dentist" class="popular-search-pill">Dentist</a>
                <a href="search.php?keyword=Home+Cleaning" class="popular-search-pill">Home Cleaning</a>
                <a href="search.php?keyword=Web+Development" class="popular-search-pill">Web Development</a>
                <a href="search.php?keyword=Interior+Designer" class="popular-search-pill">Interior Designer</a>
            </div>
        </div>

        <!-- Stats Bar -->
        <div class="hero-stats-bar animate-fade-up" style="animation-delay: 0.4s;">
            <div class="hero-stat-item border-end border-white border-opacity-10">
                <i class="bi bi-patch-check-fill hero-stat-icon" style="color: #7209b7;"></i>
                <div class="text-start">
                    <h5 class="fw-bold mb-0 text-white-50">12K+</h5>
                    <small class="text-white-50">Verified Businesses</small>
                </div>
            </div>
            <div class="hero-stat-item border-end border-white border-opacity-10">
                <i class="bi bi-geo-alt-fill hero-stat-icon" style="color: #4361ee;"></i>
                <div class="text-start">
                    <h5 class="fw-bold mb-0 text-white-50">85+</h5>
                    <small class="text-white-50">Cities Covered</small>
                </div>
            </div>
            <div class="hero-stat-item border-end border-white border-opacity-10">
                <i class="bi bi-graph-up-arrow hero-stat-icon" style="color: #22c55e;"></i>
                <div class="text-start">
                    <h5 class="fw-bold mb-0 text-white-50">45M+</h5>
                    <small class="text-white-50">Annual Reach</small>
                </div>
            </div>
            <div class="hero-stat-item">
                <i class="bi bi-headset hero-stat-icon" style="color: #f59e0b;"></i>
                <div class="text-start">
                    <h5 class="fw-bold mb-0 text-white-50">24/7</h5>
                    <small class="text-white-50">Support</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Action Cards -->
<section class="py-5" style="margin-top: -100px; position: relative; z-index: 10;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <a href="user/add-listing.php" class="text-decoration-none">
                    <div class="action-card hover-up">
                        <div class="action-icon-box bg-primary shadow-sm" style="background: #4361ee !important;">
                            <i class="bi bi-shop fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">List Your Business</h6>
                            <p class="small text-muted mb-0">Get discovered</p>
                        </div>
                        <i class="bi bi-arrow-right ms-auto text-muted small"></i>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="categories.php" class="text-decoration-none">
                    <div class="action-card hover-up">
                        <div class="action-icon-box bg-info shadow-sm" style="background: #4895ef !important;">
                            <i class="bi bi-grid-3x3-gap fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">Browse Categories</h6>
                            <p class="small text-muted mb-0">Explore top</p>
                        </div>
                        <i class="bi bi-arrow-right ms-auto text-muted small"></i>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="search.php" class="text-decoration-none">
                    <div class="action-card hover-up">
                        <div class="action-icon-box bg-success shadow-sm" style="background: #22c55e !important;">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">Compare Services</h6>
                            <p class="small text-muted mb-0">Compare prices</p>
                        </div>
                        <i class="bi bi-arrow-right ms-auto text-muted small"></i>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="search.php" class="text-decoration-none">
                    <div class="action-card hover-up">
                        <div class="action-icon-box bg-warning shadow-sm" style="background: #f59e0b !important;">
                            <i class="bi bi-chat-left-quote fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">Get Quotes</h6>
                            <p class="small text-muted mb-0">Receive quotes</p>
                        </div>
                        <i class="bi bi-arrow-right ms-auto text-muted small"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section>
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="fw-bold h1 mb-3">How GlobalBiz Works</h2>
            <p class="text-muted">Simple steps to find the right business for your needs.</p>
        </div>
        <div class="row g-5 how-it-works-row">
            <div class="col-md-4 text-center step-item-wrapper">
                <div class="how-it-works-connector d-none d-md-block"></div>
                <div class="step-circle">
                    <i class="bi bi-search" style="font-size: 1.5rem;"></i>
                    <span class="step-number">1</span>
                </div>
                <h5 class="fw-bold mb-3">Search</h5>
                <p class="text-muted px-4">Search for businesses by category or location</p>
            </div>
            <div class="col-md-4 text-center step-item-wrapper">
                <div class="how-it-works-connector d-none d-md-block"></div>
                <div class="step-circle" style="background: #eef2ff; color: #4361ee;">
                    <i class="bi bi-shield-check" style="font-size: 1.5rem;"></i>
                    <span class="step-number">2</span>
                </div>
                <h5 class="fw-bold mb-3">Compare</h5>
                <p class="text-muted px-4">Compare profiles, reviews and prices easily</p>
            </div>
            <div class="col-md-4 text-center step-item-wrapper">
                <div class="step-circle" style="background: #f0fdf4; color: #22c55e;">
                    <i class="bi bi-send" style="font-size: 1.5rem;"></i>
                    <span class="step-number">3</span>
                </div>
                <h5 class="fw-bold mb-3">Connect</h5>
                <p class="text-muted px-4">Connect with the best business for your needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Browse Top Categories -->
<section class="py-5 bg-light bg-opacity-50">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold h2">Browse Top Categories</h2>
            <a href="categories.php" class="btn btn-outline-primary rounded-pill px-4">View All Categories</a>
        </div>
        <div class="category-carousel-wrapper position-relative">
            <button
                class="btn btn-light rounded-circle position-absolute top-50 start-0 translate-middle-y z-1 shadow-sm carousel-nav-btn d-flex align-items-center justify-content-center"
                id="cat-prev"
                style="display: none !important; width: 40px; height: 40px; border: 1px solid #e2e8f0; left: -20px !important;"><i
                    class="bi bi-chevron-left"></i></button>
            <div class="category-carousel" id="cat-carousel">
                <?php
                $colors = ['#f3e8ff', '#e0f2fe', '#dcfce7', '#fee2e2', '#fef9c3', '#ecfeff', '#fff1f2', '#f8fafc'];
                $i = 0;
                foreach ($popular_categories as $cat): ?>
                    <div class="category-slide">
                        <a href="search.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                            <div class="cat-card-premium h-100">
                                <div class="cat-icon-wrapper"
                                    style="background: <?php echo $colors[$i % 8]; ?>; color: var(--primary);">
                                    <i class="bi <?php echo $cat['icon'] ?: 'bi-tag'; ?>"></i>
                                </div>
                                <h6 class="fw-bold mb-1 text-dark"><?php echo $cat['name']; ?></h6>
                                <p class="small text-muted mb-0"><?php echo number_format($cat['listing_count']); ?>
                                    Businesses
                                </p>
                            </div>
                        </a>
                    </div>
                    <?php $i++; endforeach; ?>
                <div class="category-slide">
                    <a href="categories.php" class="text-decoration-none">
                        <div class="cat-card-premium h-100">
                            <div class="cat-icon-wrapper bg-light text-muted">
                                <i class="bi bi-grid-3x3-gap"></i>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark">More Categories</h6>
                            <p class="small text-muted mb-0">Explore all</p>
                        </div>
                    </a>
                </div>
            </div>
            <button
                class="btn btn-light rounded-circle position-absolute top-50 end-0 translate-middle-y z-1 shadow-sm carousel-nav-btn d-flex align-items-center justify-content-center"
                id="cat-next"
                style="display: none !important; width: 40px; height: 40px; border: 1px solid #e2e8f0; right: -20px !important;"><i
                    class="bi bi-chevron-right"></i></button>
        </div>
    </div>
</section>

<!-- Featured Listings -->
<section class="py-5">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold h2">Featured Listings</h2>
            <a href="search.php" class="btn btn-outline-primary rounded-pill px-4">View All Listings</a>
        </div>
        <div class="row g-4">
            <?php foreach ($featured_businesses as $biz): ?>
                <div class="col-md-4">
                    <div class="listing-card-premium h-100 position-relative shadow-sm border-0">
                        <span class="listing-badge bg-danger text-white">Featured</span>
                        <div class="listing-rating">
                            <i class="bi bi-star-fill me-1"></i> <?php echo getAverageRating($biz['id'], $pdo); ?>
                        </div>
                        <img src="<?php echo $biz['banner'] ? APP_URL . '/uploads/banners/' . $biz['banner'] : getUnsplashImage('business', 800, 450); ?>"
                            class="w-100" style="height: 220px; object-fit: cover;" alt="<?php echo $biz['name']; ?>">
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <small class="text-primary fw-bold text-uppercase"
                                    style="letter-spacing: 0.05em; font-size: 0.7rem;"><?php echo $biz['category_name']; ?></small>
                                <!-- <button class="btn btn-link p-0 text-muted"><i class="bi bi-heart"></i></button> -->
                            </div>
                            <h5 class="fw-bold mb-1"><?php echo $biz['name']; ?></h5>
                            <p class="small text-muted mb-4"><i class="bi bi-geo-alt me-1 text-primary"></i> <?php echo $biz['city']; ?>,
                                <?php echo getCountryFlag($biz['country']); ?><?php echo $biz['country']; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="small text-success fw-bold"><i class="bi bi-clock me-1"></i> Open Now</span>
                                <a href="<?php echo getBizUrl($biz, $pdo); ?>"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">View Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Market Insights -->
<section class="py-5 bg-light bg-opacity-50">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold h2">Market Insights</h2>
            <a href="blog.php" class="btn btn-outline-primary rounded-pill px-4">View All Articles</a>
        </div>
        <div class="row g-4">
            <?php foreach ($latest_posts as $post): ?>
                <div class="col-md-4">
                    <a href="<?php echo APP_URL; ?>/blog/<?php echo $post['slug']; ?>" class="text-decoration-none">
                        <div class="card listing-card-premium h-100 border-0 rounded-4 overflow-hidden shadow-sm hover-up">
                            <img src="<?php echo $post['image'] ? APP_URL . '/uploads/blog/' . $post['image'] : getUnsplashImage('startup', 800, 500); ?>"
                                class="card-img-top" style="height: 220px; object-fit: cover;"
                                alt="<?php echo $post['title']; ?>">
                            <div class="p-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-3">Business</span>
                                <h5 class="fw-bold mb-3 text-dark"><?php echo $post['title']; ?></h5>
                                <div class="d-flex justify-content-between align-items-center text-muted small">
                                    <span><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                                    <span>• 5 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold h2 mb-3">What Our Clients Say</h2>
            <p class="text-muted">Trusted by thousands of businesses and entrepreneurs</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="row g-4">
                    <?php foreach ($testimonials as $t): ?>
                        <div class="col-md-4">
                            <div class="card listing-card-premium p-4 border-0 shadow-sm text-center h-100 rounded-4">
                                <div class="mb-3">
                                    <img src="<?php echo $t['image'] ?: 'https://i.pravatar.cc/150?u=' . $t['id']; ?>"
                                        class="rounded-circle shadow-sm"
                                        style="width: 64px; height: 64px; object-fit: cover;">
                                </div>
                                <h6 class="fw-bold mb-1"><?php echo $t['name']; ?></h6>
                                <small class="text-muted mb-3 d-block small"><?php echo $t['role']; ?></small>
                                <div class="text-warning mb-3 small">
                                    <?php for ($i = 0; $i < $t['rating']; $i++): ?><i
                                            class="bi bi-star-fill"></i><?php endfor; ?>
                                </div>
                                <p class="small text-muted mb-0 lh-lg">"<?php echo $t['content']; ?>"</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-0 mb-5">
    <div class="container">
        <div class="cta-banner-wrapper text-center">
            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10"></div>

            <!-- Illustrations -->
            <div class="cta-illustration-rocket d-none d-lg-block animate-fade-up">
                <i class="bi bi-rocket-takeoff"></i>
            </div>
            <div class="cta-illustration-trophy d-none d-lg-block animate-fade-up">
                <i class="bi bi-trophy"></i>
            </div>

            <div class="position-relative z-1 py-4">
                <h2 class="display-4 fw-bold text-white-50 mb-3">Ready to grow your business?</h2>
                <p class="lead mb-5 opacity-75 max-w-600 mx-auto">Join 12,000+ businesses and connect with millions of
                    customers today.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="user/add-listing.php"
                        class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow">Get Started</a>
                    <a href="plans.php" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">View Plans</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .section-primary {
        background: #fdfdfd;
    }

    .hover-white:hover {
        color: #fff !important;
        transform: translateY(-2px);
    }

    .category-card:hover {
        border-color: var(--bs-primary) !important;
        box-shadow: 0 10px 30px rgba(67, 97, 238, 0.15) !important;
    }

    .card-business img {
        transition: transform 0.8s ease;
    }

    .card-business:hover img {
        transform: scale(1.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carousel = document.getElementById('cat-carousel');
        const btnNext = document.getElementById('cat-next');
        const btnPrev = document.getElementById('cat-prev');

        if (carousel && btnNext && btnPrev) {
            const updateButtons = () => {
                if (carousel.scrollLeft <= 5) {
                    btnPrev.style.setProperty('display', 'none', 'important');
                } else {
                    btnPrev.style.setProperty('display', 'flex', 'important');
                }
                if (Math.ceil(carousel.scrollLeft + carousel.clientWidth) >= carousel.scrollWidth - 5) {
                    btnNext.style.setProperty('display', 'none', 'important');
                } else {
                    btnNext.style.setProperty('display', 'flex', 'important');
                }
            };

            const getScrollAmount = () => {
                const slide = carousel.querySelector('.category-slide');
                return slide ? slide.offsetWidth + 24 : 300; // 24px is gap
            };

            btnNext.addEventListener('click', () => {
                carousel.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
            });

            btnPrev.addEventListener('click', () => {
                carousel.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
            });

            carousel.addEventListener('scroll', updateButtons);
            window.addEventListener('resize', updateButtons);

            // Initial check after layout is ready
            setTimeout(updateButtons, 150);
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>