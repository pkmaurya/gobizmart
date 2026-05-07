<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch Plans
$plans = $pdo->query("SELECT * FROM plans ORDER BY price ASC")->fetchAll();

// Custom helper function to check if a plan should be "Recommended"
function isRecommended($planName) {
    return strtolower($planName) === 'business';
}
?>

<style>
    h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
    p, span, div, li { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>

<div class="py-5 min-vh-100 position-relative bg-light" style="overflow-x: hidden;">
    <!-- Background Grid -->
    <div class="position-absolute top-0 start-0 w-100 h-100 pointer-events-none bg-pattern-radial" style="z-index: 0;"></div>
    
    <!-- Hero Section -->
    <div class="container position-relative py-5 text-center mt-n4" style="z-index: 1;">
        <div class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-2 mb-3 fw-bold small">PRICING</div>
        <h1 class="display-4 fw-bold mb-3 text-dark">Enterprise Solutions</h1>
        <p class="lead text-secondary max-w-600 mx-auto">Elevate your brand visibility with our globally-trusted directory. Choose a professional plan tailored for your growth.</p>
        
        <!-- Toggle -->
        <div class="d-flex align-items-center justify-content-center gap-3 mt-5">
            <span class="small fw-bold text-muted" id="labelMonthly">Monthly</span>
            <div class="form-check form-switch p-0 m-0">
                <input class="form-check-input ms-0 shadow-none border-0 bg-primary" type="checkbox" id="billingToggle" role="switch" checked style="width: 45px; height: 24px; cursor: pointer;">
            </div>
            <span class="small fw-bold text-dark" id="labelYearly">Yearly <span class="badge bg-success-subtle text-success ms-1 border-0">Save 20%</span></span>
        </div>
    </div>

    <!-- Pricing Cards -->
    <div class="container pb-5">
        <div class="row g-4 justify-content-center">
            <?php foreach($plans as $plan): 
                $isRec = isRecommended($plan['name']);
            ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden transition-all hover-up <?php echo $isRec ? 'bg-dark text-white ring-primary' : 'bg-white'; ?>" style="<?php echo $isRec ? 'transform: translateY(-15px);' : ''; ?>">
                        
                        <?php if($isRec): ?>
                        <div class="position-absolute top-0 end-0 mt-3 me-3">
                            <span class="badge bg-primary rounded-pill px-3 py-2 text-uppercase fw-bold" style="font-size: 0.6rem;">Most Popular</span>
                        </div>
                        <?php endif; ?>

                        <div class="card-body p-4 p-md-5 d-flex flex-column">
                            <div class="mb-4">
                                <h5 class="fw-bold mb-1 <?php echo $isRec ? 'text-white' : ''; ?>"><?php echo $plan['name']; ?></h5>
                                <p class="<?php echo $isRec ? 'text-white-50' : 'text-muted'; ?> small mb-0">Best for small businesses.</p>
                            </div>
                            
                            <div class="mb-4">
                                <?php 
                                    $monthly = $plan['price'];
                                    $yearly = $plan['price'] * 10;
                                    if ($plan['duration_days'] == 365) {
                                        $yearly = $plan['price'];
                                        $monthly = number_format($plan['price'] / 10, 2);
                                    }
                                    if ($plan['price'] == 0) {
                                        $monthly = 0; $yearly = 0;
                                    }
                                ?>
                                <div class="d-flex align-items-baseline">
                                    <h1 class="display-4 fw-bold mb-0 plan-price <?php echo $isRec ? 'text-white' : ''; ?>" data-monthly="<?php echo $monthly; ?>" data-yearly="<?php echo $yearly; ?>"><?php echo formatCurrency($yearly); ?></h1>
                                    <span class="ms-2 opacity-75 plan-period <?php echo $isRec ? 'text-white' : ''; ?>">/yr</span>
                                </div>
                                <p class="opacity-75 small plan-desc <?php echo $isRec ? 'text-white-50' : 'text-muted'; ?>">Billed annually (365 days)</p>
                            </div>
                            
                            <ul class="list-unstyled mb-5 flex-grow-1">
                                <?php 
                                $features = explode(',', $plan['features']);
                                foreach($features as $f): ?>
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="bi bi-patch-check-fill <?php echo $isRec ? 'text-primary' : 'text-primary'; ?> me-3"></i>
                                        <span class="<?php echo $isRec ? 'text-white-50' : 'text-secondary'; ?> small"><?php echo trim($f); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <div class="mt-auto">
                                <?php if($plan['price'] == 0): ?>
                                    <a href="user/add-listing.php?plan=<?php echo $plan['id']; ?>" class="btn <?php echo $isRec ? 'btn-primary' : 'btn-outline-dark'; ?> w-100 rounded-pill py-3 fw-bold">Start Free Trial</a>
                                <?php else: ?>
                                    <a href="checkout.php?plan_id=<?php echo $plan['id']; ?>" class="btn <?php echo $isRec ? 'btn-primary shadow-lg border-0' : 'btn-dark'; ?> w-100 rounded-pill py-3 fw-bold">Get Started Now</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Comparison Table -->
    <div class="container py-5 mt-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Compare Features</h2>
            <p class="text-secondary small">A detailed look at what each plan offers.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover border rounded-4 overflow-hidden bg-white shadow-sm">
                <thead class="bg-light">
                    <tr>
                        <th class="p-4 border-0">Features</th>
                        <?php foreach($plans as $plan): ?>
                            <th class="p-4 border-0 text-center"><?php echo $plan['name']; ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="p-4 small fw-bold">Search Visibility</td>
                        <td class="p-4 text-center text-muted small">Standard</td>
                        <td class="p-4 text-center fw-bold small text-primary">High</td>
                        <td class="p-4 text-center text-muted small">Priority</td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Verified Badge</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Direct Messaging</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Hide Competitor Ads</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Promotional Video Embeds</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Custom SEO Meta Tags</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Support Response</td>
                        <td class="p-4 text-center text-muted small">48 Hours</td>
                        <td class="p-4 text-center small">24 Hours</td>
                        <td class="p-4 text-center small fw-bold text-success">Instant Chat</td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Advanced Insights (Views & Stats)</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                    <tr>
                        <td class="p-4 small fw-bold">Trust Score Badge</td>
                        <td class="p-4 text-center text-muted small"><i class="bi bi-x-circle text-danger"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                        <td class="p-4 text-center small text-success"><i class="bi bi-check-circle-fill"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="container py-5 mt-5">
        <div class="row g-4 overflow-hidden">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light transition-all hover-up">
                    <div class="d-flex gap-1 text-warning mb-3">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="small text-secondary mb-4 italic">"GlobalBiz helped our tech agency reach 30% more clients in just two months. The Business plan is a game changer."</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-white p-2 rounded-circle fw-bold small" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">SA</div>
                        <div>
                            <h6 class="fw-bold mb-0 small text-dark">Sarah Ahmed</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.7rem;">CEO, TechBloom</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light transition-all hover-up">
                    <div class="d-flex gap-1 text-warning mb-3">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="small text-secondary mb-4 italic">"The verified badge alone increased our lead trust by 50%. Highly recommended for professional services."</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white p-2 rounded-circle fw-bold small" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">MJ</div>
                        <div>
                            <h6 class="fw-bold mb-0 small text-dark">M. Joshi</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.7rem;">Director, Vertex Solutions</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light transition-all hover-up">
                    <div class="d-flex gap-1 text-warning mb-3">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="small text-secondary mb-4 italic">"We upgraded from Free to Professional and saw an immediate ROI. The customer support is top-notch."</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-warning text-dark p-2 rounded-circle fw-bold small" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">RK</div>
                        <div>
                            <h6 class="fw-bold mb-0 small text-dark">Rahul K.</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.7rem;">Founder, EcoStitch</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Plan-Specific FAQ -->
    <div class="container py-5 mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h3 class="fw-bold mb-4 text-center">Frequently asked questions</h3>
                <div class="accordion accordion-flush bg-transparent" id="planFaq">
                    <div class="accordion-item bg-transparent border-bottom mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-0" type="button" data-bs-toggle="collapse" data-bs-target="#pq-1">
                                Can I switch between plans at any time?
                            </button>
                        </h2>
                        <div id="pq-1" class="accordion-collapse collapse" data-bs-parent="#planFaq">
                            <div class="accordion-body px-0 py-3 text-secondary small">
                                Yes! You can upgrade your plan at any time through your dashboard. The price difference will be prorated for the remaining duration of your cycle.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent border-bottom mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-0" type="button" data-bs-toggle="collapse" data-bs-target="#pq-2">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="pq-2" class="accordion-collapse collapse" data-bs-parent="#planFaq">
                            <div class="accordion-body px-0 py-3 text-secondary small">
                                We accept all major credit cards, PayPal, and bank transfers for annual Enterprise plans.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold py-4 px-0" type="button" data-bs-toggle="collapse" data-bs-target="#pq-3">
                                Do you offer refunds if I cancel early?
                            </button>
                        </h2>
                        <div id="pq-3" class="accordion-collapse collapse" data-bs-parent="#planFaq">
                            <div class="accordion-body px-0 py-3 text-secondary small">
                                We offer a 14-day money-back guarantee for all premium plans. If you cancel after 14 days, your service will continue until the end of the current billing cycle.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ring-primary { box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.3); }
.accordion-button::after { background-image: none; content: "\F282"; font-family: "bootstrap-icons"; display: flex; align-items: center; justify-content: center; }
.accordion-button:not(.collapsed)::after { transform: rotate(180deg); }
.accordion-button:focus { box-shadow: none; }
.hover-up:hover { transform: translateY(-5px); transition: all 0.3s ease; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('billingToggle');
    const labelMonthly = document.getElementById('labelMonthly');
    const labelYearly = document.getElementById('labelYearly');
    
    function updatePricing(isYearly) {
        if(isYearly) {
            labelYearly.classList.remove('text-muted');
            labelYearly.classList.add('text-dark');
            labelMonthly.classList.remove('text-dark');
            labelMonthly.classList.add('text-muted');
        } else {
            labelMonthly.classList.remove('text-muted');
            labelMonthly.classList.add('text-dark');
            labelYearly.classList.remove('text-dark');
            labelYearly.classList.add('text-muted');
        }

        const prices = document.querySelectorAll('.plan-price');
        const periods = document.querySelectorAll('.plan-period');
        const descs = document.querySelectorAll('.plan-desc');
        
        prices.forEach((el, index) => {
            const monthlyVal = el.getAttribute('data-monthly');
            const yearlyVal = el.getAttribute('data-yearly');
            
            if(parseFloat(yearlyVal) === 0) return; // Skip free plan
            
            if (isYearly) {
                el.innerText = '$' + parseFloat(yearlyVal).toFixed(2);
                periods[index].innerText = '/yr';
                descs[index].innerText = 'Billed annually (365 days)';
            } else {
                el.innerText = '$' + parseFloat(monthlyVal).toFixed(2);
                periods[index].innerText = '/mo';
                descs[index].innerText = 'Billed monthly (30 days)';
            }
        });
    }

    toggle.addEventListener('change', function() {
        updatePricing(this.checked);
    });

    updatePricing(toggle.checked);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
