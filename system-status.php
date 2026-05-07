<?php 
require_once __DIR__ . '/includes/header.php'; 
?>

<div class="py-5 min-vh-100" style="background-color: #f8fafc;">
    <div class="container py-5">
        <div class="col-lg-10 mx-auto">
            <!-- Overall Status -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white mb-5">
                <div class="mb-4">
                    <span class="p-4 bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-check-lg fs-1 text-success"></i>
                    </span>
                </div>
                <h1 class="fw-bold mb-2">All Systems Operational</h1>
                <p class="text-secondary small mb-0">Everything is working correctly. We're monitoring the situation closely.</p>
                <p class="small text-muted mt-2 opacity-50">Last updated: Just now</p>
            </div>

            <!-- Detailed Metrics -->
            <h5 class="fw-bold mb-4">Core Services</h5>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush border-0">
                        <!-- Service 1 -->
                        <div class="list-group-item d-flex justify-content-between align-items-center p-4 border-light">
                            <div>
                                <h6 class="fw-bold mb-1">GlobalBiz Search Platform</h6>
                                <p class="small text-muted mb-0">Search functionality and result ranking</p>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fw-bold small">Operational</span>
                            </div>
                        </div>

                        <!-- Service 2 -->
                        <div class="list-group-item d-flex justify-content-between align-items-center p-4 border-light">
                            <div>
                                <h6 class="fw-bold mb-1">Business Analytics API</h6>
                                <p class="small text-muted mb-0">Real-time data processing for business owners</p>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fw-bold small">Operational</span>
                            </div>
                        </div>

                        <!-- Service 3 -->
                        <div class="list-group-item d-flex justify-content-between align-items-center p-4 border-light">
                            <div>
                                <h6 class="fw-bold mb-1">Payment Gateway</h6>
                                <p class="small text-muted mb-0">Subscription processing and billing</p>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fw-bold small">Operational</span>
                            </div>
                        </div>

                        <!-- Service 4 -->
                        <div class="list-group-item d-flex justify-content-between align-items-center p-4 border-0">
                            <div>
                                <h6 class="fw-bold mb-1">Media Storage & CDN</h6>
                                <p class="small text-muted mb-0">Business logos and profile images</p>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2 fw-bold small">Operational</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Past Incidents -->
            <div class="mt-5 pt-4">
                <h5 class="fw-bold mb-4">Past Incidents</h5>
                <div class="bg-white p-4 rounded-4 shadow-sm border border-light">
                    <p class="small text-muted text-center mb-0">No incidents reported in the last 90 days.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
