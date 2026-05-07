<!-- Footer -->
<!-- Footer -->
<footer class="pt-5 pb-4" style="background: #0a0a1f;">
    <div class="container text-white-50">
        <div class="row g-5">
            <div class="col-lg-3">
                <div class="d-flex align-items-center mb-4">
                    <a href="<?php echo APP_URL; ?>">
                        <?php
                        $logo = getSetting('site_logo', $pdo);
                        if ($logo): ?>
                            <img src="<?php echo APP_URL; ?>/uploads/site/<?php echo $logo; ?>" alt="Logo"
                                style="height: 40px;">
                        <?php else: ?>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-3 p-2 me-2 d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    <i class="bi bi-globe-americas text-white fs-5"></i>
                                </div>
                                <span class="text-dark fw-bold fs-4">GlobalBiz</span>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>
                <p class="small lh-lg mb-4">The ultimate platform to discover, compare and connect with the best
                    businesses near you.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50 hover-white fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white-50 hover-white fs-5"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white-50 hover-white fs-5"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="text-white-50 hover-white fs-5"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white fw-bold mb-4">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/search.php"
                            class="text-white-50 hover-white">Explore</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/categories.php"
                            class="text-white-50 hover-white">Categories</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/about-us.php"
                            class="text-white-50 hover-white">About Us</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/contact-us.php"
                            class="text-white-50 hover-white">Contact Us</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/site-map.php"
                            class="text-white-50 hover-white">Sitemap</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white fw-bold mb-4">For Businesses</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/user/add-listing.php"
                            class="text-white-50 hover-white">List Your Business</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/user/dashboard.php"
                            class="text-white-50 hover-white">Business Dashboard</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/plans.php"
                            class="text-white-50 hover-white">Pricing</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white fw-bold mb-4">Resources</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/blog.php"
                            class="text-white-50 hover-white">Blog</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/support.php" class="text-white-50 hover-white">Help
                            Center</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/terms-of-use.php"
                            class="text-white-50 hover-white">Terms
                            of Use</a></li>
                    <li class="mb-2"><a href="<?php echo APP_URL; ?>/privacy-policy.php"
                            class="text-white-50 hover-white">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-bold mb-4">Newsletter</h6>
                <p class="small mb-4">Get the latest updates and tips straight to your inbox.</p>
                <form id="newsletter-form"
                    class="d-flex gap-0 p-1 bg-white bg-opacity-5 rounded-3 border border-white border-opacity-10 overflow-hidden">
                    <input type="email" name="email" class="form-control border-0 bg-transparent text-white px-3 py-2"
                        style="box-shadow: none;" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary btn-sm rounded-2 px-3 py-2 fw-bold">Subscribe</button>
                </form>
                <div id="newsletter-message" class="mt-2 small"></div>
            </div>
        </div>
        <hr class="my-5 opacity-10">
        <div class="row align-items-center small">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">© <?php echo date('Y'); ?> GlobalBiz. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">

            </div>
        </div>
    </div>
</footer>

<style>
    .hover-primary:hover {
        color: var(--primary) !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .hover-white:hover {
        color: #fff !important;
        padding-left: 5px;
        transition: all 0.3s ease;
    }
</style>

<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

<!-- Custom JS -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Newsletter AJAX
        const newsletterForm = document.getElementById('newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const messageBox = document.getElementById('newsletter-message');
                const btn = this.querySelector('button');
                const originalBtnText = btn.innerHTML;

                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

                const formData = new FormData(this);

                fetch('<?php echo APP_URL; ?>/includes/newsletter_handler.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        messageBox.style.display = 'block';
                        messageBox.innerHTML = data.message;
                        messageBox.className = 'mt-2 small ' + (data.status === 'success' ? 'text-success fw-bold' : 'text-danger');

                        if (data.status === 'success') {
                            this.reset();
                        }
                    })
                    .catch(error => {
                        messageBox.style.display = 'block';
                        messageBox.innerHTML = 'An error occurred. Please try again.';
                        messageBox.className = 'mt-2 small text-danger';
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalBtnText;
                        setTimeout(() => {
                            if (data.status === 'success') {
                                messageBox.style.display = 'none';
                            }
                        }, 5000);
                    });
            });
        }
    });
</script>
<?php echo getSetting('footer_scripts', $pdo); ?>
</body>

</html>