<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<style>
    .feature-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        border-color: var(--bs-primary);
    }
    .icon-shape {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        margin-bottom: 25px;
    }
    .hero-gradient {
        background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
    }
    .text-gradient {
        background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>

<div class="hero-gradient text-white py-5">
    <div class="container text-center py-5">
        <h1 class="display-3 fw-bold mb-3">Enterprise-Grade Features</h1>
        <p class="lead opacity-75 mb-0 mx-auto" style="max-width: 700px;">Explore the powerful tools we provide to help businesses grow and customers find the best services globally.</p>
    </div>
</div>

<div class="container py-5 mt-5">
    <div class="row g-5">
        <!-- Feature 1: Intelligent Search -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-primary bg-opacity-10 text-primary fs-2">
                    <i class="bi bi-search-heart"></i>
                </div>
                <h4 class="fw-bold mb-3">Smart Discovery</h4>
                <p class="text-muted">Find exactly what you need with our advanced filtering system. Search by category, location, or "Open Now" status with lightning speed.</p>
            </div>
        </div>

        <!-- Feature 2: Interactive Maps -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-info bg-opacity-10 text-info fs-2">
                    <i class="bi bi-map-fill"></i>
                </div>
                <h4 class="fw-bold mb-3">Interactive Map View</h4>
                <p class="text-muted">Visualize businesses on a real-time interactive map. See exactly where your next destination is and get directions instantly.</p>
            </div>
        </div>

        <!-- Feature 3: Trust & Verification -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-success bg-opacity-10 text-success fs-2">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <h4 class="fw-bold mb-3">Verified Badges</h4>
                <p class="text-muted">We prioritize trust. Businesses with the blue patch have been manually verified by our team, ensuring authentic services.</p>
            </div>
        </div>

        <!-- Feature 4: Lead Management -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-warning bg-opacity-10 text-warning fs-2">
                    <i class="bi bi-envelope-paper-heart"></i>
                </div>
                <h4 class="fw-bold mb-3">Direct Lead System</h4>
                <p class="text-muted">Customers can send enquiries directly to businesses. Owners receive instant notifications to never miss a potential sale.</p>
            </div>
        </div>

        <!-- Feature 5: Promotions & Deals -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-danger bg-opacity-10 text-danger fs-2">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
                <h4 class="fw-bold mb-3">Deals & Coupons</h4>
                <p class="text-muted">Save money with exclusive promotional offers. Businesses can publish discount codes to attract more visitors to their profile.</p>
            </div>
        </div>

        <!-- Feature 6: Business Events -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-dark bg-opacity-10 text-dark fs-2">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <h4 class="fw-bold mb-3">Events Directory</h4>
                <p class="text-muted">Stay updated with the latest business launches, webinars, and workshops happening in your city or industry.</p>
            </div>
        </div>

        <!-- Feature 7: Real-time Analytics -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-indigo bg-opacity-10 text-indigo fs-2" style="color: #6610f2; background: rgba(102, 16, 242, 0.1);">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>
                <h4 class="fw-bold mb-3">Performance Analytics</h4>
                <p class="text-muted">Owners get a detailed dashboard showing profile views, user engagement, and performance trends over time.</p>
            </div>
        </div>

        <!-- Feature 8: WhatsApp Integration -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-success bg-opacity-10 text-success fs-2">
                    <i class="bi bi-whatsapp"></i>
                </div>
                <h4 class="fw-bold mb-3">Instant Chat</h4>
                <p class="text-muted">Connect instantly via WhatsApp. No more waiting—chat directly with business owners for quick responses.</p>
            </div>
        </div>

        <!-- Feature 9: Review & Trust -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 feature-card border-0 shadow-sm rounded-4">
                <div class="icon-shape bg-secondary bg-opacity-10 text-secondary fs-2">
                    <i class="bi bi-star-half"></i>
                </div>
                <h4 class="fw-bold mb-3">Review Ecosystem</h4>
                <p class="text-muted">Transparent rating system where users share experiences. Owners can reply to reviews to build stronger customer relationships.</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container py-5 text-center">
        <h2 class="fw-bold mb-4">Ready to Grow Your Business?</h2>
        <p class="text-muted mb-5">Join thousands of businesses that trust GlobalBiz to reach new customers every day.</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="register.php" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">Get Started Now</a>
            <a href="search.php" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-bold">Browse Listings</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
