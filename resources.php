<?php 
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php'; 
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden bg-light bg-pattern-radial" style="min-height: 400px; display: flex; align-items: center; margin-top: -3rem;">
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="position-absolute rounded-circle" style="width: 400px; height: 400px; background: rgba(67, 97, 238, 0.05); filter: blur(50px); top: -20%; left: -10%;"></div>
    </div>
    <div class="container position-relative py-5" style="z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">FREE RESOURCES</div>
                <h1 class="display-4 fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Tools & Templates</h1>
                <p class="lead text-muted mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Download exclusive toolkits, spreadsheets, and checklists designed to help you run your business more efficiently.</p>
            </div>
        </div>
    </div>
</section>

<!-- Resources List -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-4">
            <!-- Resource 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-file-earmark-spreadsheet fs-3"></i>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">Spreadsheet</span>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Marketing ROI Calculator</h5>
                    <p class="text-secondary small mb-4 flex-grow-1">A simple, easy-to-use Google Sheet template to calculate the exact return on investment for your local ad campaigns.</p>
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="alert('Download started!')"><i class="bi bi-download me-2"></i> Download Asset</button>
                </div>
            </div>

            <!-- Resource 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-file-earmark-pdf fs-3"></i>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">PDF Guide</span>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Profile Setup Checklist</h5>
                    <p class="text-secondary small mb-4 flex-grow-1">A step-by-step PDF checklist to ensure your GlobalBiz profile is 100% optimized before you hit publish.</p>
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="alert('Download started!')"><i class="bi bi-download me-2"></i> Download Asset</button>
                </div>
            </div>

            <!-- Resource 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-file-earmark-slides fs-3"></i>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">Presentation</span>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">B2B Pitch Deck Template</h5>
                    <p class="text-secondary small mb-4 flex-grow-1">A beautifully designed PowerPoint template tailored for B2B service providers pitching to enterprise clients.</p>
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="alert('Download started!')"><i class="bi bi-download me-2"></i> Download Asset</button>
                </div>
            </div>
            
            <!-- Resource 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-file-earmark-text fs-3"></i>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">Templates</span>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Cold Email Templates</h5>
                    <p class="text-secondary small mb-4 flex-grow-1">10 proven cold email templates that generate responses. Just fill in the blanks and hit send.</p>
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="alert('Download started!')"><i class="bi bi-download me-2"></i> Download Asset</button>
                </div>
            </div>
            
            <!-- Resource 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-calendar-check fs-3"></i>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">Planner</span>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Social Media Content Calendar</h5>
                    <p class="text-secondary small mb-4 flex-grow-1">A 30-day social media planner to help you stay consistent and grow your audience across all platforms.</p>
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="alert('Download started!')"><i class="bi bi-download me-2"></i> Download Asset</button>
                </div>
            </div>
            
            <!-- Resource 6 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up bg-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-braces fs-3"></i>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">Code Snippets</span>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark">Website Review Widget</h5>
                    <p class="text-secondary small mb-4 flex-grow-1">Embed code to showcase your GlobalBiz reviews directly on your own website. Builds instant trust.</p>
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="alert('Download started!')"><i class="bi bi-download me-2"></i> Download Asset</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Banner -->
<section class="py-5 bg-white">
    <div class="container pb-5">
        <div class="card border-0 rounded-4 overflow-hidden bg-light">
            <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <div class="d-flex align-items-center mb-4 mb-md-0">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-gift fs-1"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1 text-dark" style="font-family: 'Outfit', sans-serif;">Want more free resources?</h4>
                        <p class="text-muted mb-0 small max-w-md">Subscribe to our newsletter to get exclusive business templates delivered to your inbox every month.</p>
                    </div>
                </div>
                <form class="d-flex w-100" style="max-width: 400px;" onsubmit="event.preventDefault(); alert('Subscribed!');">
                    <div class="input-group bg-white p-1 rounded-pill shadow-sm border border-light">
                        <input type="email" class="form-control border-0 bg-transparent shadow-none ms-2" placeholder="Enter your email" required>
                        <button class="btn btn-primary rounded-pill px-4" type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
