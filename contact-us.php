<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = true;
        } catch (PDOException $e) {
            $error = "Something went wrong. Please try again later.";
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden bg-light bg-pattern-radial">
    <!-- Decorative Shapes -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 0;">
        <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(67, 97, 238, 0.05); filter: blur(40px); top: -10%; left: -5%;"></div>
        <div class="position-absolute rounded-circle" style="width: 400px; height: 400px; background: rgba(67, 97, 238, 0.05); filter: blur(60px); bottom: -20%; right: -10%;"></div>
    </div>
    
    <div class="container position-relative py-5" style="z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">GET IN TOUCH</div>
                <h1 class="display-4 fw-bold mb-3 text-dark" style="font-family: 'Outfit', sans-serif;">Contact Our Team</h1>
                <p class="lead text-muted mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Have questions about our platform? Need support or want to explore partnership opportunities? We're here to help.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-5">
            <!-- Left Column: Contact Info -->
            <div class="col-lg-5 pe-lg-5">
                <h3 class="fw-bold mb-4 text-dark" style="font-family: 'Outfit', sans-serif;">Let's talk about your business</h3>
                <p class="text-muted mb-5" style="line-height: 1.8;">Our support team is available Monday to Friday during regular business hours to assist you with any inquiries regarding the GlobalBiz directory.</p>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="icon-box-modern bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="bi bi-geo-alt-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Our Headquarters</h6>
                        <p class="text-muted small mb-0">Connaught Place, New Delhi<br>India 110001</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="icon-box-modern bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="bi bi-envelope-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Email Us</h6>
                        <p class="text-muted small mb-0"><a href="mailto:support@globalbiz.com" class="text-decoration-none text-muted">support@globalbiz.com</a><br><a href="mailto:partnerships@globalbiz.com" class="text-decoration-none text-muted">partnerships@globalbiz.com</a></p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-5">
                    <div class="icon-box-modern bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="bi bi-telephone-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Call Us</h6>
                        <p class="text-muted small mb-0"><a href="tel:+919999912345" class="text-decoration-none text-muted">+91 99999 12345</a><br><span class="text-muted opacity-75">Mon-Fri, 9am-6pm IST</span></p>
                    </div>
                </div>
                
                <hr class="opacity-10 mb-4">
                
                <h6 class="fw-bold text-dark mb-3">Follow Us</h6>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; transition: all 0.2s ease;"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; transition: all 0.2s ease;"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; transition: all 0.2s ease;"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; transition: all 0.2s ease;"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            
            <!-- Right Column: Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white" style="border: 1px solid rgba(0,0,0,0.05) !important;">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4 text-dark" style="font-family: 'Outfit', sans-serif;">Send us a message</h4>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4 d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                <div>
                                    <strong>Thank you!</strong> Your message has been sent successfully. We'll get back to you shortly.
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 mb-4">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="contact-us.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-dark">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control form-control-lg bg-light border-0 shadow-none px-3 py-2 fs-6 rounded-3" placeholder="John Doe" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-dark">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control form-control-lg bg-light border-0 shadow-none px-3 py-2 fs-6 rounded-3" placeholder="john@example.com" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label small fw-bold text-dark">Subject</label>
                                    <input type="text" name="subject" class="form-control form-control-lg bg-light border-0 shadow-none px-3 py-2 fs-6 rounded-3" placeholder="How can we help you?">
                                </div>
                                <div class="col-12 mb-4">
                                    <label class="form-label small fw-bold text-dark">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control form-control-lg bg-light border-0 shadow-none px-3 py-3 fs-6 rounded-3" rows="5" placeholder="Write your message here..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 w-100 w-md-auto transition-all" style="background: #4361ee;">
                                        Send Message <i class="bi bi-send-fill small"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
