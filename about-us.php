<?php 
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php'; 
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden bg-light bg-pattern-radial" style="min-height: 400px; display: flex; align-items: center; margin-top: -3rem;">
    <!-- Decorative Shapes -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(67, 97, 238, 0.05); filter: blur(40px); top: -10%; left: -5%;"></div>
        <div class="position-absolute rounded-circle" style="width: 400px; height: 400px; background: rgba(67, 97, 238, 0.05); filter: blur(60px); bottom: -20%; right: -10%;"></div>
    </div>
    
    <div class="container position-relative py-5" style="z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">ABOUT US</div>
                <h1 class="display-4 fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Empowering Global Commerce</h1>
                <p class="lead text-muted mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Connecting thousands of businesses across the globe with decision-makers, partners, and customers through transparency and innovation.</p>
            </div>
        </div>
    </div>
</section>

<style>
    h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
    p, span, div { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>

<!-- Our Story Section -->
<section class="py-5 section-white">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1200" alt="Our Team" class="img-fluid rounded-5 shadow-lg animate-fade-up" style="object-fit: cover; height: 500px; width: 100%;">
            </div>
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3 fw-bold">Our Story</span>
                <h2 class="display-5 fw-bold mb-4">How GoBizMart Started</h2>
                <p class="text-secondary lh-lg mb-4">GoBizMart was founded with a single mission: to bridge the gap between emerging enterprises and the global marketplace. We realized that while the world is more connected than ever, finding reliable, verified business partners is still a major challenge.</p>
                <p class="text-secondary lh-lg mb-4">What started as a small directory has grown into a comprehensive business ecosystem. Today, we host thousands of listings across hundreds of categories, helping businesses of all sizes find their voice and reach their full potential.</p>
                <div class="row g-4 mt-2">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle p-2">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Verified Partners</h6>
                                <p class="small text-muted mb-0">Strict vetting process for all listings.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle p-2">
                                <i class="bi bi-graph-up-arrow fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Global Growth</h6>
                                <p class="small text-muted mb-0">Expanding reach to 50+ countries.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Our Core Values</h2>
            <p class="text-muted">The principles that guide everything we do.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 transition-all hover-up">
                    <div class="mx-auto mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-eye fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Transparency</h4>
                    <p class="text-secondary small">We believe in open communication and honest reviews. Every business profile is transparent about its history and services.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 transition-all hover-up">
                    <div class="mx-auto mb-4 bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-lightning fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Innovation</h4>
                    <p class="text-secondary small">We constantly evolve our platform with smart filters, AI-driven search, and dynamic analytics to keep you ahead.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 transition-all hover-up">
                    <div class="mx-auto mb-4 bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Community</h4>
                    <p class="text-secondary small">GoBizMart is built on connections. We foster a community where businesses support each other and grow together.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 position-relative overflow-hidden" style="background: #0f172a;">
    <div class="container py-5">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <h2 class="display-4 fw-bold text-white mb-2">15,000+</h2>
                <p class="text-white-50 mb-0 text-uppercase small tracking-widest">Active Listings</p>
            </div>
            <div class="col-md-3">
                <h2 class="display-4 fw-bold text-white mb-2">120+</h2>
                <p class="text-white-50 mb-0 text-uppercase small tracking-widest">Global Categories</p>
            </div>
            <div class="col-md-3">
                <h2 class="display-4 fw-bold text-white mb-2">5M+</h2>
                <p class="text-white-50 mb-0 text-uppercase small tracking-widest">Monthly Users</p>
            </div>
            <div class="col-md-3">
                <h2 class="display-4 fw-bold text-white mb-2">98%</h2>
                <p class="text-white-50 mb-0 text-uppercase small tracking-widest">Satisfied Clients</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5">
    <div class="container py-5">
        <div class="cta-box rounded-5 p-5 text-center shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);">
            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');"></div>
            <div class="position-relative z-1 text-white">
                <h2 class="display-5 fw-bold mb-3">Join the Future of Business</h2>
                <p class="lead opacity-75 mb-4 px-lg-5">Be part of the most trusted business network. Whether you are a startup or a global corporation, GoBizMart is your gateway to success.</p>
                <div class="d-flex justify-content-center gap-3 mt-5">
                    <a href="<?php echo APP_URL; ?>/user/add-listing.php" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg">Register Your Business</a>
                    <a href="<?php echo APP_URL; ?>/search.php" class="btn btn-outline-white btn-lg rounded-pill px-5 fw-bold">Explore Listings</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
