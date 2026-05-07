<?php 
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php'; 
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden bg-light bg-pattern-radial" style="min-height: 400px; display: flex; align-items: center; margin-top: -3rem;">
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="position-absolute rounded-circle" style="width: 400px; height: 400px; background: rgba(67, 97, 238, 0.05); filter: blur(50px); top: -10%; left: -5%;"></div>
        <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(76, 201, 240, 0.05); filter: blur(50px); bottom: -20%; right: -10%;"></div>
    </div>
    <div class="container position-relative py-5" style="z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">BUSINESS GUIDES</div>
                <h1 class="display-4 fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Master Your Market</h1>
                <p class="lead text-muted mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Expert advice, step-by-step tutorials, and actionable strategies to help your business stand out and thrive in the modern economy.</p>
            </div>
        </div>
    </div>
</section>

<!-- Guides Grid -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <!-- Filters -->
        <div class="d-flex flex-wrap gap-2 mb-5 justify-content-center">
            <a href="#" class="btn btn-primary rounded-pill px-4 small fw-bold">All Guides</a>
            <a href="#" class="btn btn-outline-secondary rounded-pill px-4 small fw-bold">SEO & Marketing</a>
            <a href="#" class="btn btn-outline-secondary rounded-pill px-4 small fw-bold">Platform Tips</a>
            <a href="#" class="btn btn-outline-secondary rounded-pill px-4 small fw-bold">Lead Generation</a>
        </div>

        <div class="row g-4">
            <!-- Guide 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="SEO Guide" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white rounded-pill backdrop-blur border-0"><i class="bi bi-clock me-1"></i> 5 min read</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-primary small fw-bold text-uppercase tracking-widest mb-2">SEO & Marketing</span>
                        <h5 class="fw-bold mb-3 text-dark">The Ultimate Local SEO Guide for 2026</h5>
                        <p class="text-secondary small mb-4 flex-grow-1">Learn how to optimize your business listing and website to dominate local search results and drive more foot traffic.</p>
                        <a href="#" class="btn btn-light w-100 rounded-pill fw-bold text-primary">Read Guide <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Guide 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="Lead Generation" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white rounded-pill backdrop-blur border-0"><i class="bi bi-clock me-1"></i> 8 min read</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-primary small fw-bold text-uppercase tracking-widest mb-2">Lead Generation</span>
                        <h5 class="fw-bold mb-3 text-dark">Converting Profile Views into Paying Clients</h5>
                        <p class="text-secondary small mb-4 flex-grow-1">Stop losing potential customers. Discover the key elements your business profile needs to maximize conversion rates.</p>
                        <a href="#" class="btn btn-light w-100 rounded-pill fw-bold text-primary">Read Guide <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Guide 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="Analytics" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white rounded-pill backdrop-blur border-0"><i class="bi bi-clock me-1"></i> 4 min read</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-primary small fw-bold text-uppercase tracking-widest mb-2">Platform Tips</span>
                        <h5 class="fw-bold mb-3 text-dark">Understanding Your Business Dashboard Analytics</h5>
                        <p class="text-secondary small mb-4 flex-grow-1">A comprehensive walkthrough of the GlobalBiz dashboard. Learn how to track views, clicks, and engagement metrics.</p>
                        <a href="#" class="btn btn-light w-100 rounded-pill fw-bold text-primary">Read Guide <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Guide 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="Branding" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white rounded-pill backdrop-blur border-0"><i class="bi bi-clock me-1"></i> 6 min read</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-primary small fw-bold text-uppercase tracking-widest mb-2">Branding</span>
                        <h5 class="fw-bold mb-3 text-dark">Writing a Tagline that Hooks Customers</h5>
                        <p class="text-secondary small mb-4 flex-grow-1">Your tagline is your first impression. Master the art of writing compelling, memorable taglines for your business.</p>
                        <a href="#" class="btn btn-light w-100 rounded-pill fw-bold text-primary">Read Guide <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Guide 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="Networking" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white rounded-pill backdrop-blur border-0"><i class="bi bi-clock me-1"></i> 7 min read</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-primary small fw-bold text-uppercase tracking-widest mb-2">Platform Tips</span>
                        <h5 class="fw-bold mb-3 text-dark">Leveraging the Similar Enterprises Feature</h5>
                        <p class="text-secondary small mb-4 flex-grow-1">How to position your business to capture traffic from competitors using our smart recommendation engine.</p>
                        <a href="#" class="btn btn-light w-100 rounded-pill fw-bold text-primary">Read Guide <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Guide 6 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1542744094-24638ea0bc40?auto=format&fit=crop&q=80&w=800" class="card-img-top" alt="Reviews" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white rounded-pill backdrop-blur border-0"><i class="bi bi-clock me-1"></i> 5 min read</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-primary small fw-bold text-uppercase tracking-widest mb-2">SEO & Marketing</span>
                        <h5 class="fw-bold mb-3 text-dark">The Anatomy of a Perfect Customer Review</h5>
                        <p class="text-secondary small mb-4 flex-grow-1">Why reviews matter more than ever, and ethical strategies to encourage your happiest clients to leave 5-star ratings.</p>
                        <a href="#" class="btn btn-light w-100 rounded-pill fw-bold text-primary">Read Guide <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Guides pagination">
                <ul class="pagination pagination-sm mb-0 gap-1">
                    <li class="page-item disabled"><a class="page-link rounded-circle border-0 text-dark bg-light" href="#"><i class="bi bi-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link rounded-circle border-0" href="#">1</a></li>
                    <li class="page-item"><a class="page-link rounded-circle border-0 text-dark bg-light" href="#">2</a></li>
                    <li class="page-item"><a class="page-link rounded-circle border-0 text-dark bg-light" href="#"><i class="bi bi-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
