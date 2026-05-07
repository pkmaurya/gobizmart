<?php 
require_once __DIR__ . '/includes/header.php'; 
?>

<div class="py-5 min-vh-100 bg-light">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="mb-5">
                    <h1 class="fw-bold mb-4">Contact Support</h1>
                    <p class="text-secondary small">Our dedicated support team is available 24/7 to assist you. Whether it's a technical issue or a general inquiry, we're here to help.</p>
                </div>

                <div class="d-flex gap-4 mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Email Us</h6>
                        <p class="small text-muted mb-0">support@globalbiz.com</p>
                    </div>
                </div>

                <div class="d-flex gap-4 mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4">
                        <i class="bi bi-telephone fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Call Us</h6>
                        <p class="small text-muted mb-0">+1 (555) 123-4567</p>
                    </div>
                </div>

                <div class="d-flex gap-4">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4">
                        <i class="bi bi-geo-alt fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Office</h6>
                        <p class="small text-muted mb-0">123 Business Avenue, Suite 500<br>Silicon Valley, CA 94043</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h3 class="fw-bold mb-4">Submit a Ticket</h3>
                    <form action="#" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" class="form-control rounded-3 py-2 border-light bg-light" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" class="form-control rounded-3 py-2 border-light bg-light" placeholder="john@example.com" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Subject</label>
                                <select class="form-select rounded-3 py-2 border-light bg-light" required>
                                    <option value="" selected disabled>Select a category</option>
                                    <option value="technical">Technical Support</option>
                                    <option value="billing">Billing Inquiry</option>
                                    <option value="listing">Listing Management</option>
                                    <option value="advertising">Advertising Options</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Message</label>
                                <textarea class="form-control rounded-3 py-2 border-light bg-light" rows="5" placeholder="How can we help?" required></textarea>
                            </div>
                            <div class="col-md-12">
                                <button type="button" class="btn btn-primary rounded-pill px-5 py-3 fw-bold" onclick="alert('Ticket system is under maintenance. Please email us directly.');">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
