<?php 
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php'; 
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden bg-light bg-pattern-radial" style="min-height: 400px; display: flex; align-items: center; margin-top: -3rem;">
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="position-absolute rounded-circle" style="width: 400px; height: 400px; background: rgba(67, 97, 238, 0.05); filter: blur(50px); top: -20%; left: -10%;"></div>
        <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(76, 201, 240, 0.05); filter: blur(50px); bottom: -10%; right: -5%;"></div>
    </div>
    <div class="container position-relative py-5" style="z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">SUCCESS STORIES</div>
                <h1 class="display-4 fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">How Businesses Grow With Us</h1>
                <p class="lead text-muted mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Discover how companies across the globe use GlobalBiz to expand their reach, connect with new clients, and accelerate their growth.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stories Grid -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-4">
            <!-- Story 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="EcoStitch" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4 p-md-5 d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 fw-bold small me-2">+200% Leads</span>
                            <span class="small text-muted fw-medium">Retail</span>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">How EcoStitch Tripled Local Sales in 6 Months</h4>
                        <p class="text-secondary small mb-4 flex-grow-1">"Moving to the Professional Plan and getting the Verified Badge changed everything. Customers instantly trusted us more."</p>
                        <div class="d-flex align-items-center mt-auto pt-3 border-top border-light">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 45px; height: 45px; font-size: 0.9rem;">RK</div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-0 text-dark small">Rahul K.</h6>
                                <p class="text-muted small mb-0" style="font-size: 0.75rem;">Founder, EcoStitch</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Story 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="Vertex Solutions" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4 p-md-5 d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 fw-bold small me-2">Global Expansion</span>
                            <span class="small text-muted fw-medium">IT Services</span>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Vertex Solutions Finds Clients Across 15 Countries</h4>
                        <p class="text-secondary small mb-4 flex-grow-1">"The direct messaging feature allowed international clients to reach out to us effortlessly. GlobalBiz is our top lead generator."</p>
                        <div class="d-flex align-items-center mt-auto pt-3 border-top border-light">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 45px; height: 45px; font-size: 0.9rem;">MJ</div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-0 text-dark small">M. Joshi</h6>
                                <p class="text-muted small mb-0" style="font-size: 0.75rem;">Director, Vertex Solutions</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Story 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32d7?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="FreshBites" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4 p-md-5 d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 fw-bold small me-2">#1 Ranking</span>
                            <span class="small text-muted fw-medium">Hospitality</span>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Becoming the Top-Rated Cafe in the City</h4>
                        <p class="text-secondary small mb-4 flex-grow-1">"Being featured on the homepage brought so much foot traffic that we had to open a second location within a year."</p>
                        <div class="d-flex align-items-center mt-auto pt-3 border-top border-light">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 45px; height: 45px; font-size: 0.9rem;">AL</div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-0 text-dark small">Anita L.</h6>
                                <p class="text-muted small mb-0" style="font-size: 0.75rem;">Owner, FreshBites</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to action -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="bg-dark rounded-5 p-5 text-center shadow-lg position-relative overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');"></div>
            <div class="position-relative z-1 text-white">
                <h2 class="display-6 fw-bold mb-3" style="font-family: 'Outfit', sans-serif;">Ready to write your own success story?</h2>
                <p class="mb-4 opacity-75">Join thousands of businesses already growing on GlobalBiz.</p>
                <a href="<?php echo APP_URL; ?>/user/add-listing.php" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">List Your Business Today</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
