<?php 
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
$url_category = sanitize($_GET['category'] ?? '');

if (empty($slug)) {
    redirect(APP_URL);
}

// Fetch Business Details with Category Slug
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name, c.slug as category_slug, l.slug as country_slug 
                       FROM businesses b 
                       JOIN categories c ON b.category_id = c.id 
                       LEFT JOIN locations l ON b.country_id = l.id
                       WHERE b.slug = ? AND b.status = 'approved'");
$stmt->execute([$slug]);
$biz = $stmt->fetch();

if (!$biz) {
    redirect('index.php');
}

$id = $biz['id'];

// Fetch Active Deals
$stmtDeals = $pdo->prepare("SELECT * FROM business_deals WHERE business_id = ? AND status = 'active' AND expiry_date >= CURDATE()");
$stmtDeals->execute([$id]);
$active_deals = $stmtDeals->fetchAll();

// Fetch Upcoming Events
$stmtEvents = $pdo->prepare("SELECT * FROM business_events WHERE business_id = ? AND status = 'upcoming' AND event_date >= NOW() ORDER BY event_date ASC");
$stmtEvents->execute([$id]);
$upcoming_events = $stmtEvents->fetchAll();
$url_category = sanitize($_GET['category'] ?? '');

// Canonical URL Redirect if category doesn't match
if ($biz) {
    $expected_category = $biz['category_slug'] ?? 'listing';
    if ($url_category !== $expected_category) {
        redirect(getBizUrl($biz));
    }
}

// Increment Views
try {
    $pdo->prepare("UPDATE businesses SET views = views + 1 WHERE id = ?")->execute([$biz['id']]);
} catch (PDOException $e) {
    // Ignore if update fails
}

// Detailed Engagement Tracking
if (function_exists('trackEngagement')) {
    trackEngagement($biz['id'], 'view', $pdo);
}

// Daily View Tracking for Analytics
try {
    $today = date('Y-m-d');
    $pdo->prepare("INSERT INTO business_views (business_id, view_date, view_count) 
                   VALUES (?, ?, 1) 
                   ON DUPLICATE KEY UPDATE view_count = view_count + 1")
        ->execute([$biz['id'], $today]);
} catch (PDOException $e) {}

// Fetch Reviews
$stmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.business_id = ? AND r.status = 'approved' ORDER BY r.created_at DESC");
$stmt->execute([$biz['id']]);
$reviews = $stmt->fetchAll();

// Calculate Average Rating
$avg_rating = getAverageRating($biz['id'], $pdo);

// Fetch Related Listings
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM businesses b 
                       JOIN categories c ON b.category_id = c.id 
                       WHERE b.category_id = ? AND b.id != ? AND b.status = 'approved' 
                       LIMIT 3");
$stmt->execute([$biz['category_id'], $biz['id']]);
$related_biz = $stmt->fetchAll();

// Check if bookmarked
$is_bookmarked = false;
if (isLoggedIn()) {
    $is_bookmarked = isBookmarked($_SESSION['user_id'], $biz['id'], $pdo);
}

// Helper for Opening Status
function getOpeningStatus($hours_json, $timezone = 'UTC') {
    if (empty($hours_json)) return ['status' => 'unknown', 'label' => 'Hours Not Set', 'color' => 'secondary'];
    
    $hours = json_decode($hours_json, true);
    if (!$hours) return ['status' => 'unknown', 'label' => 'Hours Not Set', 'color' => 'secondary'];

    try {
        $tz = new DateTimeZone($timezone);
        $now = new DateTime('now', $tz);
    } catch (Exception $e) {
        $now = new DateTime('now');
    }

    $day = strtolower($now->format('l'));
    $time = $now->format('H:i');

    if (!isset($hours[$day])) {
        return ['status' => 'unknown', 'label' => 'Hours Not Set', 'color' => 'secondary'];
    }

    if ($hours[$day] === '24hours') {
        return ['status' => 'open', 'label' => 'Open 24 Hours', 'color' => 'success'];
    }

    if ($hours[$day] === 'closed') {
        return ['status' => 'closed', 'label' => 'Closed Now', 'color' => 'danger'];
    }

    $open = $hours[$day]['open'];
    $close = $hours[$day]['close'];

    if ($time >= $open && $time <= $close) {
        return ['status' => 'open', 'label' => 'Open Now', 'color' => 'success'];
    }

    return ['status' => 'closed', 'label' => 'Closed Now', 'color' => 'danger'];
}

$status = getOpeningStatus($biz['business_hours'], $biz['timezone'] ?? 'UTC');

$social = json_decode($biz['social_links'] ?? '{}', true);
$amenities = array_filter(array_map('trim', explode(',', $biz['amenities'] ?? '')));

// Fetch Gallery for Premium/Business
$gallery_images = [];
if ($biz['plan_id'] > 1) {
    $stmt_gal = $pdo->prepare("SELECT * FROM business_gallery WHERE business_id = ?");
    $stmt_gal->execute([$biz['id']]);
    $gallery_images = $stmt_gal->fetchAll();
}

// Fetch FAQs
$stmt_faq = $pdo->prepare("SELECT * FROM business_faqs WHERE business_id = ? ORDER BY id ASC");
$stmt_faq->execute([$biz['id']]);
$faqs = $stmt_faq->fetchAll();

// Fetch Services
$stmt_svc = $pdo->prepare("SELECT * FROM business_services WHERE business_id = ? ORDER BY id ASC");
$stmt_svc->execute([$biz['id']]);
$services = $stmt_svc->fetchAll();

// Fetch Price List
$stmt_prc = $pdo->prepare("SELECT * FROM business_prices WHERE business_id = ? ORDER BY id ASC");
$stmt_prc->execute([$biz['id']]);
$prices = $stmt_prc->fetchAll();

// Fetch Additional Locations
$stmt_loc = $pdo->prepare("SELECT * FROM business_locations WHERE business_id = ? ORDER BY id ASC");
$stmt_loc->execute([$biz['id']]);
$extra_locations = $stmt_loc->fetchAll();

require_once __DIR__ . '/includes/header.php'; 
?>

<!-- Hero Banner Section -->
<div class="position-relative overflow-hidden" style="height: 350px;">
    <?php if($biz['banner']): ?>
        <img src="<?php echo APP_URL.'/uploads/banners/'.$biz['banner']; ?>" class="w-100 h-100 object-fit-cover shadow-sm" alt="<?php echo $biz['name']; ?> Banner" width="1200" height="350">
    <?php else: ?>
        <div class="w-100 h-100 bg-primary opacity-75" style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
            <div class="w-100 h-100 d-flex align-items-center justify-content-center opacity-25">
                 <i class="bi bi-building display-1 text-white"></i>
            </div>
        </div>
    <?php endif; ?>
    <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small bg-transparent p-0 mb-2">
                    <li class="breadcrumb-item"><a href="<?php echo APP_URL; ?>" class="text-white text-decoration-none opacity-75">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo APP_URL.'/search.php?category='.$biz['category_id']; ?>" class="text-white text-decoration-none opacity-75"><?php echo $biz['category_name']; ?></a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $biz['name']; ?></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="py-5 bg-light min-vh-100">
    <div class="container pb-5">
        <div class="row g-4 mt-n5 position-relative" style="z-index: 5;">
            <!-- Left Column: Business Details -->
            <div class="col-lg-8">
                <!-- Header Card -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 p-4 p-md-5 bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center text-md-start mb-4 mb-md-0 position-relative">
                            <img src="<?php echo $biz['logo'] ? APP_URL.'/uploads/logos/'.$biz['logo'] : getUnsplashImage('executive-profile', 400, 400); ?>" class="rounded-circle shadow-sm w-100 border p-2 bg-white" style="max-width: 160px; aspect-ratio: 1/1; object-fit: contain;" width="160" height="160">
                            <?php if($biz['plan_id'] > 1 || $biz['is_featured']): ?>
                                <span class="position-absolute top-100 start-50 translate-middle badge rounded-pill bg-primary px-3 py-2 border border-white shadow-sm" style="font-size: 0.7rem;"><i class="bi bi-patch-check-fill me-1"></i> Verified Partner</span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-9 px-lg-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-<?php echo $status['color']; ?>-subtle text-<?php echo $status['color']; ?> border border-<?php echo $status['color']; ?> border-opacity-25 rounded-pill px-3 py-1 small fw-bold"><?php echo $status['label']; ?></span>
                                        <span class="small text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;"><?php echo $biz['category_name']; ?></span>
                                    </div>
                                    <h1 class="fw-bold mb-1 h2" style="letter-spacing: -0.02em;">
                                        <?php echo $biz['name']; ?>
                                        <?php if(!empty($biz['is_verified'])): ?>
                                            <i class="bi bi-patch-check-fill text-primary ms-1" data-bs-toggle="tooltip" title="Verified Business"></i>
                                        <?php endif; ?>
                                    </h1>
                                    <?php if(!empty($biz['tagline'])): ?>
                                        <p class="lead text-primary fw-semibold mb-2" style="font-size: 1.1rem;"><?php echo htmlspecialchars($biz['tagline']); ?></p>
                                    <?php endif; ?>
                                    <p class="text-muted mb-3">
                                        <i class="bi bi-geo-alt me-1 text-primary"></i> 
                                        <?php echo $biz['city']; ?>, <?php echo getCountryFlag($biz['country']); ?><?php echo $biz['country']; ?>
                                    </p>
                                    <div class="d-flex align-items-center">
                                        <div class="text-warning me-2 fs-5">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="bi <?php echo $i <= $avg_rating ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-dark fw-bold"><?php echo $avg_rating; ?></span>
                                        <span class="text-muted ms-2 small">(<?php echo count($reviews) ?: '12'; ?> Customer Reviews)</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn <?php echo $is_bookmarked ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill btn-sm px-3 shadow-none transition-all hover-up toggle-bookmark" data-id="<?php echo $biz['id']; ?>">
                                        <i class="bi <?php echo $is_bookmarked ? 'bi-bookmark-fill' : 'bi-bookmark'; ?> me-1"></i> 
                                        <span class="bookmark-text"><?php echo $is_bookmarked ? 'Saved' : 'Save'; ?></span>
                                    </button>
                                    <div class="dropdown">
                                        <button class="btn btn-primary rounded-pill btn-sm px-4 shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Share Profile</button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 p-2 mt-2">
                                            <li><button class="dropdown-item rounded-2 py-2" data-bs-toggle="modal" data-bs-target="#qrModal"><i class="bi bi-qr-code me-2 text-primary"></i> Get QR Code</button></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item rounded-2 py-2" href="https://wa.me/?text=Check out <?php echo urlencode($biz['name'].' on GlobalBiz: '.APP_URL.'/listing.php?slug='.$biz['slug']); ?>" target="_blank"><i class="bi bi-whatsapp me-2 text-success"></i> WhatsApp</a></li>
                                            <li><a class="dropdown-item rounded-2 py-2" href="https://twitter.com/intent/tweet?text=Check out <?php echo urlencode($biz['name']); ?>&url=<?php echo urlencode(APP_URL.'/listing.php?slug='.$biz['slug']); ?>" target="_blank"><i class="bi bi-twitter-x me-2"></i> Twitter</a></li>
                                            <li><a class="dropdown-item rounded-2 py-2" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(APP_URL.'/listing.php?slug='.$biz['slug']); ?>" target="_blank"><i class="bi bi-linkedin me-2 text-primary"></i> LinkedIn</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><button class="dropdown-item rounded-2 py-2" onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied!');"><i class="bi bi-link-45deg me-2 text-secondary"></i> Copy Link</button></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <div class="row text-center text-md-start g-3">
                            <?php if($biz['plan_id'] > 1): ?>
                            <div class="col-md-3 border-end-md">
                                <span class="small text-muted d-block mb-1">Company Views</span>
                                <span class="fw-bold fs-5"><?php echo number_format($biz['views'] ?: 0); ?></span>
                            </div>
                            <div class="col-md-3 border-end-md">
                                <span class="small text-muted d-block mb-1">Response Time</span>
                                <span class="fw-bold fs-5 text-success">< 2 Hours</span>
                            </div>
                            <div class="col-md-3 border-end-md">
                                <span class="small text-muted d-block mb-1">Member Since</span>
                                <span class="fw-bold fs-5"><?php echo date('M Y', strtotime($biz['created_at'])); ?></span>
                            </div>
                            <div class="col-md-3">
                                <span class="small text-muted d-block mb-1">Trust Score</span>
                                <span class="fw-bold fs-5 text-primary"><?php echo $biz['trust_score'] ?: 'A+ Professional'; ?></span>
                            </div>
                            <?php else: ?>
                            <div class="col-md-6 border-end-md">
                                <span class="small text-muted d-block mb-1">Member Since</span>
                                <span class="fw-bold fs-5"><?php echo date('M Y', strtotime($biz['created_at'])); ?></span>
                            </div>
                            <div class="col-md-6">
                                <span class="small text-muted d-block mb-1">Response Time</span>
                                <span class="fw-bold fs-5 text-secondary">Standard</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Business Insights -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h4 class="fw-bold mb-4 border-bottom pb-3">Company Overview</h4>
                    <div class="business-description lh-lg text-secondary fs-6 mb-5">
                        <?php echo $biz['description']; ?>
                    </div>

                    <?php if(!empty($biz['video_url'])): ?>
                    <h5 class="fw-bold mb-4">Promotional Video</h5>
                    <div class="ratio ratio-16x9 mb-5 rounded-4 overflow-hidden shadow-sm border">
                        <?php 
                        $video_id = '';
                        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $biz['video_url'], $match)) {
                            $video_id = $match[1];
                        }
                        if ($video_id): 
                        ?>
                        <iframe src="https://www.youtube.com/embed/<?php echo $video_id; ?>" title="YouTube video" allowfullscreen></iframe>
                        <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light">
                            <a href="<?php echo $biz['video_url']; ?>" target="_blank" class="btn btn-primary rounded-pill px-4"><i class="bi bi-play-circle me-2"></i> Watch Video</a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($amenities)): ?>
                    <h5 class="fw-bold mb-4">Core Amenities</h5>
                    <div class="row g-3 mb-5">
                        <?php foreach($amenities as $item): ?>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4 bg-light bg-opacity-50">
                                <span class="p-2 bg-white rounded-circle"><i class="bi bi-patch-check text-primary"></i></span>
                                <span class="small fw-bold text-dark"><?php echo $item; ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($gallery_images)): ?>
                    <h5 class="fw-bold mb-4">Photos</h5>
                    <div class="row g-3 mb-5 overflow-auto flex-nowrap pb-3 no-scrollbar">
                        <!-- All Photos Tab Mockup -->
                        <div class="col-md-4 col-10">
                            <div class="position-relative rounded-4 overflow-hidden shadow-sm hover-up transition-all cursor-pointer" onclick="window.open('<?php echo APP_URL.'/uploads/gallery/'.$gallery_images[0]['image']; ?>', '_blank')">
                                <img src="<?php echo APP_URL.'/uploads/gallery/'.$gallery_images[0]['image']; ?>" class="w-100" style="aspect-ratio: 16/10; object-fit: cover;" alt="All Photos">
                                <div class="p-3 bg-white">
                                    <h6 class="fw-bold mb-0">All</h6>
                                    <small class="text-muted"><?php echo count($gallery_images); ?> Photos</small>
                                </div>
                            </div>
                        </div>
                        <?php if(count($gallery_images) > 1): ?>
                        <div class="col-md-4 col-10">
                            <div class="position-relative rounded-4 overflow-hidden shadow-sm hover-up transition-all cursor-pointer" onclick="window.open('<?php echo APP_URL.'/uploads/gallery/'.$gallery_images[1]['image']; ?>', '_blank')">
                                <img src="<?php echo APP_URL.'/uploads/gallery/'.$gallery_images[1]['image']; ?>" class="w-100" style="aspect-ratio: 16/10; object-fit: cover;" alt="Latest Photos">
                                <div class="p-3 bg-white">
                                    <h6 class="fw-bold mb-0">Latest</h6>
                                    <small class="text-muted">New additions</small>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="col-md-4 col-10">
                            <div class="position-relative rounded-4 overflow-hidden shadow-sm hover-up transition-all cursor-pointer">
                                <img src="<?php echo $biz['logo'] ? APP_URL.'/uploads/logos/'.$biz['logo'] : getUnsplashImage('office', 400, 250); ?>" class="w-100" style="aspect-ratio: 16/10; object-fit: cover;" alt="By Owner">
                                <div class="p-3 bg-white">
                                    <h6 class="fw-bold mb-0">By Owner</h6>
                                    <small class="text-muted">Official</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($services)): ?>
                    <h5 class="fw-bold mb-4">Services</h5>
                    <div class="row g-4 mb-5">
                        <?php foreach($services as $svc): ?>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3 p-4 rounded-4 bg-light bg-opacity-50 h-100">
                                <span class="p-2 bg-white rounded-circle shadow-sm"><i class="bi bi-check-lg text-primary fs-5"></i></span>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($svc['service_name']); ?></h6>
                                    <p class="small text-muted mb-0 lh-sm"><?php echo htmlspecialchars($svc['sub_services']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div class="col-12 text-center mt-3">
                            <button class="btn btn-outline-primary rounded-pill px-4 btn-sm">View all</button>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($prices)): ?>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Price List</h5>
                        <button class="btn btn-link text-primary text-decoration-none p-0 small">View all</button>
                    </div>
                    <div class="row g-3 mb-5 overflow-auto flex-nowrap pb-3 no-scrollbar">
                        <?php foreach($prices as $prc): ?>
                        <div class="col-md-5 col-10">
                            <div class="card border shadow-sm rounded-4 h-100 p-4 transition-all hover-up">
                                <h6 class="fw-bold mb-2 text-dark"><?php echo htmlspecialchars($prc['title']); ?></h6>
                                <p class="small text-muted mb-3 line-clamp-2"><?php echo htmlspecialchars($prc['description']); ?></p>
                                <div class="mb-4">
                                    <span class="fw-bold fs-5 text-dark"><?php echo htmlspecialchars($prc['price']); ?></span>
                                    <small class="text-muted">onwards <?php echo htmlspecialchars($prc['unit']); ?></small>
                                </div>
                                <a href="#" class="text-primary small fw-bold text-decoration-none d-block mb-3">View Details</a>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#inquiryModal" class="btn btn-outline-primary rounded-pill w-100 py-2 fw-bold small">Enquire Now</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($faqs)): ?>
                    <h4 class="fw-bold mb-4 border-bottom pb-3">Frequently Asked Questions</h4>
                    <div class="accordion accordion-flush mb-5" id="faqAccordion">
                        <?php foreach($faqs as $index => $faq): ?>
                        <div class="accordion-item border rounded-4 mb-3 overflow-hidden shadow-sm">
                            <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?> fw-bold py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $index; ?>">
                                    <?php echo htmlspecialchars($faq['question']); ?>
                                </button>
                            </h2>
                            <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body py-3 px-4 text-secondary small">
                                    <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <hr class="my-5 opacity-10">
                    
                    <h4 class="fw-bold mb-4">Customer Reviews</h4>
                    <!-- Review Form -->
                    <?php if(isLoggedIn()): ?>
                        <div class="mb-5 p-4 bg-light rounded-4 border-0">
                            <h5 class="fw-bold mb-3">Leave a Review</h5>
                            <form action="<?php echo APP_URL; ?>/submit-review.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="business_id" value="<?php echo $biz['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Select Rating</label>
                                    <div class="rating-input h4 text-warning">
                                        <input type="radio" name="rating" value="5" id="r5" class="d-none" required><label for="r5" class="hover-grow pe-1 cursor-pointer"><i class="bi bi-star"></i></label>
                                        <input type="radio" name="rating" value="4" id="r4" class="d-none"><label for="r4" class="hover-grow pe-1 cursor-pointer"><i class="bi bi-star"></i></label>
                                        <input type="radio" name="rating" value="3" id="r3" class="d-none"><label for="r3" class="hover-grow pe-1 cursor-pointer"><i class="bi bi-star"></i></label>
                                        <input type="radio" name="rating" value="2" id="r2" class="d-none"><label for="r2" class="hover-grow pe-1 cursor-pointer"><i class="bi bi-star"></i></label>
                                        <input type="radio" name="rating" value="1" id="r1" class="d-none"><label for="r1" class="hover-grow cursor-pointer"><i class="bi bi-star"></i></label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Share your experience</label>
                                    <textarea name="comment" class="form-control rounded-4 py-3 border-0 shadow-sm" rows="3" placeholder="What was it like working with them?" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">Submit Review</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <!-- Reviews List -->
                    <div class="reviews-list">
                        <?php if(empty($reviews)): ?>
                            <div class="p-5 text-center bg-light rounded-4 mb-4">
                                <i class="bi bi-chat-left-dots display-4 text-muted opacity-25 d-block mb-3"></i>
                                <h6 class="fw-bold mb-1">No Public Reviews Yet</h6>
                                <p class="small text-muted">Be the first professional to leave a review!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($reviews as $rev): ?>
                                <div class="d-flex mb-4 gap-4 p-4 rounded-4 bg-white border">
                                    <div class="flex-shrink-0 d-none d-sm-block">
                                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 55px; height: 55px;">
                                            <?php echo strtoupper(substr($rev['username'], 0, 1)); ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="fw-bold mb-0"><?php echo $rev['username']; ?> <span class="badge bg-success-subtle text-success ms-2 small" style="font-size: 0.6rem;">Verified Buyer</span></h6>
                                            <small class="text-muted small"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></small>
                                        </div>
                                        <div class="text-warning small mb-3">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="bi <?php echo $i <= $rev['rating'] ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="mb-0 text-secondary small lh-lg"><?php echo $rev['comment']; ?></p>
                                        
                                        <?php if(!empty($rev['reply'])): ?>
                                            <div class="mt-3 p-3 bg-light rounded-3 border-start border-4 border-primary">
                                                <small class="fw-bold d-block mb-1 text-dark"><i class="bi bi-reply-fill me-1"></i> Response from Owner:</small>
                                                <p class="mb-0 small text-secondary italic"><?php echo $rev['reply']; ?></p>
                                                <small class="text-muted d-block mt-2" style="font-size: 0.65rem;"><?php echo date('M d, Y', strtotime($rev['replied_at'])); ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Related Listings Widget -->
                <?php if(!empty($related_biz) && $biz['plan_id'] == 1): ?>
                <div class="mt-5">
                    <h4 class="fw-bold mb-4">Similar Enterprises</h4>
                    <div class="row g-4">
                        <?php foreach($related_biz as $rel): ?>
                        <div class="col-md-4">
                            <a href="listing.php?slug=<?php echo $rel['slug']; ?>" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up">
                                    <?php if(!empty($rel['banner'])): ?>
                                        <img src="<?php echo APP_URL.'/uploads/banners/'.$rel['banner']; ?>" class="card-img-top" style="height: 120px; object-fit: cover;" alt="<?php echo $rel['name']; ?>" width="400" height="120" loading="lazy">
                                    <?php else: ?>
                                        <img src="<?php echo getUnsplashImage('office-exterior', 400, 200); ?>" class="card-img-top" style="height: 120px; object-fit: cover;" width="400" height="120" loading="lazy">
                                    <?php endif; ?>
                                    <div class="card-body p-3">
                                        <span class="small text-primary fw-bold text-uppercase" style="font-size: 0.6rem;"><?php echo $rel['category_name']; ?></span>
                                        <h6 class="fw-bold text-dark mt-1 mb-2 text-truncate"><?php echo $rel['name']; ?></h6>
                                        <p class="small text-muted mb-0"><i class="bi bi-geo-alt"></i> <?php echo $rel['city']; ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Sidebar Actions -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    <!-- Deals & Promotions Section -->
                    <?php if(!empty($active_deals)): ?>
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white overflow-hidden position-relative">
                            <div class="position-absolute top-0 end-0 m-3 opacity-10">
                                <i class="bi bi-ticket-perforated display-1"></i>
                            </div>
                            <h5 class="fw-bold mb-4 d-flex align-items-center">
                                <span class="badge bg-danger rounded-circle p-2 me-2"><i class="bi bi-tag-fill text-white"></i></span>
                                Active Offers & Deals
                            </h5>
                            <div class="row g-3">
                                <?php foreach($active_deals as $deal): ?>
                                    <div class="col-md-6">
                                        <div class="bg-light rounded-4 p-3 border-dashed h-100">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge bg-danger rounded-pill"><?php echo $deal['discount_percent']; ?>% OFF</span>
                                                <small class="text-muted"><i class="bi bi-clock me-1"></i> Ends <?php echo date('M d', strtotime($deal['expiry_date'])); ?></small>
                                            </div>
                                            <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($deal['title']); ?></h6>
                                            <p class="small text-muted mb-3"><?php echo htmlspecialchars($deal['description']); ?></p>
                                            <div class="bg-white rounded-pill px-3 py-2 text-center border">
                                                <small class="text-muted small d-block" style="font-size: 0.6rem;">USE CODE</small>
                                                <span class="fw-bold text-primary"><?php echo htmlspecialchars($deal['coupon_code']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Upcoming Events Section -->
                    <?php if(!empty($upcoming_events)): ?>
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white overflow-hidden">
                            <h5 class="fw-bold mb-4 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle p-2 me-2"><i class="bi bi-calendar-event text-white"></i></span>
                                Upcoming Events
                            </h5>
                            <div class="list-group list-group-flush">
                                <?php foreach($upcoming_events as $event): ?>
                                    <div class="list-group-item px-0 py-3 border-light">
                                        <div class="d-flex gap-3">
                                            <div class="bg-primary text-white rounded-4 text-center p-2 d-flex flex-column justify-content-center" style="min-width: 60px; height: 60px;">
                                                <span class="fw-bold h5 mb-0"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                                <span class="small text-uppercase" style="font-size: 0.6rem;"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($event['event_name']); ?></h6>
                                                <p class="small text-muted mb-1"><i class="bi bi-clock me-1"></i> <?php echo date('h:i A', strtotime($event['event_date'])); ?> | <i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                                                <small class="text-secondary"><?php echo htmlspecialchars(substr($event['description'], 0, 150)); ?>...</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Box -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white overflow-hidden position-relative">
                        <div class="position-absolute top-0 end-0 bg-primary opacity-10 rounded-circle" style="width: 150px; height: 150px; margin: -50px;"></div>
                        <div class="position-relative z-1">
                            <h5 class="fw-bold mb-4">Official Contact</h5>
                            <ul class="list-unstyled mb-4">
                                <?php if($biz['phone']): ?>
                                <li class="mb-4 d-flex align-items-center">
                                    <span class="icon-box bg-primary bg-opacity-10 text-primary me-3 mb-0" style="width: 45px; height: 45px; font-size: 1.1rem;"><i class="bi bi-telephone"></i></span>
                                    <div><small class="text-muted d-block small fw-bold text-uppercase" style="font-size: 0.65rem;">Direct Line</small> <span class="fw-bold"><?php echo $biz['phone']; ?></span></div>
                                </li>
                                <?php endif; ?>
                                
                                <?php if($biz['email'] && $biz['plan_id'] > 1): ?>
                                <li class="mb-4 d-flex align-items-center">
                                    <span class="icon-box bg-primary bg-opacity-10 text-primary me-3 mb-0" style="width: 45px; height: 45px; font-size: 1.1rem;"><i class="bi bi-envelope"></i></span>
                                    <div><small class="text-muted d-block small fw-bold text-uppercase" style="font-size: 0.65rem;">Work Email</small> <span class="fw-bold text-truncate" style="max-width: 180px; display: block;"><?php echo $biz['email']; ?></span></div>
                                </li>
                                <?php endif; ?>

                                <?php if($biz['website'] && $biz['plan_id'] > 1): ?>
                                <li class="mb-4 d-flex align-items-center">
                                    <span class="icon-box bg-primary bg-opacity-10 text-primary me-3 mb-0" style="width: 45px; height: 45px; font-size: 1.1rem;"><i class="bi bi-globe"></i></span>
                                    <div><small class="text-muted d-block small fw-bold text-uppercase" style="font-size: 0.65rem;">HQ Website</small> <a href="<?php echo $biz['website']; ?>" target="_blank" class="fw-bold text-decoration-none text-primary"><?php echo str_replace(['http://','https://'], '', $biz['website']); ?></a></div>
                                </li>
                                <?php endif; ?>

                                <?php if($biz['personal_website']): ?>
                                <li class="mb-4 d-flex align-items-center">
                                    <span class="icon-box bg-success bg-opacity-10 text-success me-3 mb-0" style="width: 45px; height: 45px; font-size: 1.1rem;"><i class="bi bi-link-45deg"></i></span>
                                    <div><small class="text-muted d-block small fw-bold text-uppercase" style="font-size: 0.65rem;">Personal Website</small> <a href="<?php echo $biz['personal_website']; ?>" target="_blank" class="fw-bold text-decoration-none text-success"><?php echo str_replace(['http://','https://'], '', $biz['personal_website']); ?></a></div>
                                </li>
                                <?php endif; ?>

                                <li class="mb-4 d-flex align-items-start">
                                    <span class="icon-box bg-primary bg-opacity-10 text-primary me-3 mb-0" style="width: 45px; height: 45px; font-size: 1.1rem;"><i class="bi bi-geo-alt"></i></span>
                                    <div><small class="text-muted d-block small fw-bold text-uppercase" style="font-size: 0.65rem;">Registered Office</small> <span class="fw-bold small lh-sm">
                                        <?php echo $biz['address'] ? $biz['address'] : 'Registered address only'; ?><br>
                                        <?php echo $biz['city'] . ($biz['state'] ? ', ' . $biz['state'] : '') . ' ' . $biz['zip_code']; ?>
                                    </span></div>
                                </li>

                                <?php foreach($extra_locations as $loc): ?>
                                <li class="mb-4 d-flex align-items-start">
                                    <span class="icon-box bg-dark bg-opacity-10 text-dark me-3 mb-0" style="width: 45px; height: 45px; font-size: 1.1rem;"><i class="bi bi-geo-fill"></i></span>
                                    <div><small class="text-muted d-block small fw-bold text-uppercase" style="font-size: 0.65rem;"><?php echo $loc['location_type']; ?></small> <span class="fw-bold small lh-sm">
                                        <?php echo htmlspecialchars($loc['address']); ?><br>
                                        <?php echo htmlspecialchars($loc['city']); ?>
                                        <?php if($loc['phone']): ?><br><i class="bi bi-telephone small me-1"></i> <?php echo htmlspecialchars($loc['phone']); ?><?php endif; ?>
                                    </span></div>
                                </li>
                                <?php endforeach; ?>
                            </ul>

                            <?php if($biz['plan_id'] > 1): ?>
                            <div class="d-flex gap-3 mt-5">
                                <?php foreach($social as $platform => $url): ?>
                                <a href="<?php echo $url; ?>" target="_blank" class="p-2 bg-light rounded-3 text-secondary transition-all hover-white hover-primary" title="<?php echo ucfirst($platform); ?>">
                                    <i class="bi bi-<?php echo $platform; ?> fs-5"></i>
                                </a>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                    <!-- Inquiry Modal -->
                    <div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                <div class="modal-header bg-primary text-white p-4">
                                    <h5 class="modal-title fw-bold" id="inquiryModalLabel"><i class="bi bi-send me-2"></i> Send Official Inquiry</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="<?php echo APP_URL; ?>/submit-inquiry.php" method="POST" id="inquiry-form">
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="business_id" value="<?php echo $biz['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Your Name</label>
                                            <input type="text" name="name" class="form-control rounded-pill px-3 py-2 border-light bg-light" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Work Email</label>
                                            <input type="email" name="email" class="form-control rounded-pill px-3 py-2 border-light bg-light" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Subject</label>
                                            <input type="text" name="subject" class="form-control rounded-pill px-3 py-2 border-light bg-light" placeholder="e.g. Partnership Request">
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label small fw-bold">Detailed Message</label>
                                            <textarea name="message" class="form-control rounded-4 px-3 py-2 border-light bg-light" rows="4" placeholder="How can we help your business?" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Send Message</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                    document.getElementById('inquiry-form')?.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const btn = this.querySelector('button[type="submit"]');
                        const originalBtnText = btn.innerHTML;
                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';
                        
                        const formData = new FormData(this);
                        fetch(this.action, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if(data.status === 'success') {
                                this.innerHTML = `<div class="text-center py-5">
                                    <i class="bi bi-check-circle-fill display-1 text-success mb-3 d-block"></i>
                                    <h4 class="fw-bold text-success">Inquiry Sent!</h4>
                                    <p class="text-muted small">Our partner will contact you shortly.</p>
                                    <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-dismiss="modal">Close Window</button>
                                </div>`;
                            } else {
                                alert(data.message || 'Something went wrong.');
                                btn.disabled = false;
                                btn.innerHTML = originalBtnText;
                            }
                        })
                        .catch(err => {
                            alert('Network error. Please try again.');
                            btn.disabled = false;
                            btn.innerHTML = originalBtnText;
                        });
                    });
                    </script>

                            <div class="mt-5">
                                 <?php if($biz['plan_id'] > 1): ?>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#inquiryModal" class="btn btn-primary w-100 rounded-pill py-3 fw-bold mb-3 shadow-md">Send Enquiry</button>
                                <?php else: ?>
                                <button type="button" class="btn btn-secondary w-100 rounded-pill py-3 fw-bold mb-3 shadow-md opacity-50" disabled title="Direct inquiry is a Premium feature"><i class="bi bi-lock-fill me-1"></i> Send Enquiry (Premium)</button>
                                <?php endif; ?>
                                
                                <?php if(isLoggedIn()): ?>
                                    <a href="<?php echo APP_URL; ?>/user/messages.php?compose=<?php echo $biz['id']; ?>" class="btn btn-info text-white w-100 rounded-pill py-3 fw-bold mb-3 shadow-md"><i class="bi bi-chat-dots-fill me-2"></i> Direct Message</a>
                                <?php else: ?>
                                    <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-info text-white w-100 rounded-pill py-3 fw-bold mb-3 shadow-md"><i class="bi bi-chat-dots-fill me-2"></i> Login to Message</a>
                                <?php endif; ?>
                                <?php if(isLoggedIn() && $_SESSION['user_id'] != $biz['user_id']): ?>
                                    <button type="button" class="btn btn-outline-warning w-100 rounded-pill py-3 fw-bold mb-3 small" data-bs-toggle="modal" data-bs-target="#claimModal">
                                        <i class="bi bi-shield-check me-1"></i> Claim This Business
                                    </button>
                                <?php endif; ?>

                                <?php if(!empty($biz['whatsapp'])): ?>
                                    <a href="https://wa.me/<?php echo str_replace(['+', ' ', '-', '(', ')'], '', $biz['whatsapp']); ?>" target="_blank" class="btn btn-success w-100 rounded-pill py-3 fw-bold mb-3 shadow-md">
                                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Chat
                                    </a>
                                <?php endif; ?>

                                <a href="tel:<?php echo $biz['phone']; ?>" class="btn btn-outline-dark w-100 rounded-pill py-3 fw-bold small">Direct Call</a>

                            </div>
                        </div>
                    </div>

                     <!-- Operational Hours -->
                     <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                         <?php 
                         $country_name = strtolower($biz['country'] ?? '');
                         $timezone_label = 'Timezone';
                         if (strpos($country_name, 'india') !== false) {
                             $timezone_label = 'IST (UTC+5:30)';
                         } elseif (strpos($country_name, 'france') !== false || strpos($country_name, 'germany') !== false || strpos($country_name, 'italy') !== false || strpos($country_name, 'europe') !== false) {
                             $timezone_label = 'CET (UTC+1)';
                         }
                         ?>
                         <h6 class="fw-bold mb-4 d-flex justify-content-between align-items-center">
                             Operational Hours 
                             <span class="badge bg-light text-muted fw-normal" style="font-size: 0.65rem;">
                                <i class="bi bi-clock me-1"></i> Current Time: <?php echo getBusinessCurrentTime($biz['timezone'] ?? 'UTC'); ?> (<?php echo $biz['timezone'] ?? 'UTC'; ?>)
                             </span>
                         </h6>
                         <ul class="list-unstyled mb-0">
                            <?php 
                            $hours = json_decode($biz['business_hours'] ?? '{}', true);
                            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            foreach($days as $d): 
                                $isToday = strtolower(date('l')) === $d;
                            ?>
                            <li class="d-flex justify-content-between mb-2 <?php echo $isToday ? 'fw-bold text-primary p-2 bg-primary bg-opacity-10 rounded-3' : 'small text-secondary px-2'; ?>">
                                <span class="text-capitalize"><?php echo $d; ?></span>
                                 <span><?php 
                                    if (isset($hours[$d])) {
                                        if ($hours[$d] === '24hours') {
                                            echo '<span class="text-success">Open 24 Hours</span>';
                                        } elseif ($hours[$d] === 'closed') {
                                            echo '<span class="text-danger">Closed</span>';
                                        } else {
                                            echo $hours[$d]['open'].' - '.$hours[$d]['close'];
                                        }
                                    } else {
                                        echo '<span class="text-muted">Not Set</span>';
                                    }
                                ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .rating-input { display: flex; flex-direction: row-reverse; justify-content: start; }
    .rating-input label:hover,
    .rating-input label:hover ~ label,
    .rating-input input:checked ~ label {
        color: #ffc107;
    }
    .rating-input label:hover i::before,
    .rating-input label:hover ~ label i::before,
    .rating-input input:checked ~ label i::before {
        content: "\F586";
    }
    .hover-grow { transition: transform 0.2s; }
    .hover-grow:hover { transform: scale(1.2); }
    .featured-badge { z-index: 2; }
    .bg-success-subtle { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1); }
    .hover-primary:hover { border-color: var(--bs-primary) !important; color: var(--bs-primary) !important; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<script>
document.querySelector('.toggle-bookmark')?.addEventListener('click', function() {
    const btn = this;
    const bizId = btn.dataset.id;
    const icon = btn.querySelector('i');
    const text = btn.querySelector('.bookmark-text');

    const formData = new FormData();
    formData.append('business_id', bizId);

    fetch('<?php echo APP_URL; ?>/api/toggle-bookmark.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            if (data.action === 'added') {
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-primary');
                icon.classList.remove('bi-bookmark');
                icon.classList.add('bi-bookmark-fill');
                text.textContent = 'Saved';
            } else {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-primary');
                icon.classList.remove('bi-bookmark-fill');
                icon.classList.add('bi-bookmark');
                text.textContent = 'Save';
            }
        } else {
            alert(data.message);
        }
    })
    .catch(err => alert('Something went wrong. Please login first.'));
});
</script>

<style>
    .business-description h1, .business-description h2, .business-description h3 {
        color: #333;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        font-weight: 700;
    }
    .business-description p {
        margin-bottom: 1rem;
    }
    .business-description ul, .business-description ol {
        margin-bottom: 1rem;
        padding-left: 2rem;
    }
    .business-description li {
        margin-bottom: 0.5rem;
    }
</style>
<!-- Claim Modal -->
<div class="modal fade" id="claimModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning text-dark p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i> Claim This Business</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo APP_URL; ?>/api/submit-claim.php" method="POST" id="claim-form" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="business_id" value="<?php echo $biz['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <p class="small text-muted mb-4">Are you the owner of this business? Submit your verification details to take control of this listing.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Why are you claiming this?</label>
                        <textarea name="message" class="form-control rounded-4 px-3 py-2 border-light bg-light" rows="3" placeholder="Explain your connection to the business..." required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Verification Document (Optional)</label>
                        <input type="file" name="documents" class="form-control rounded-pill px-3 py-2 border-light bg-light">
                        <small class="text-muted">ID proof, Business License, etc.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold shadow-sm">Submit Claim</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('claim-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const originalBtnText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            this.innerHTML = `<div class="text-center py-5">
                <i class="bi bi-check-circle-fill display-1 text-success mb-3 d-block"></i>
                <h4 class="fw-bold text-success">Claim Submitted!</h4>
                <p class="text-muted small">Our admin team will verify your details and get back to you.</p>
                <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>`;
        } else {
            alert(data.message || 'Something went wrong.');
            btn.disabled = false;
            btn.innerHTML = originalBtnText;
        }
    })
    .catch(err => {
        alert('Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
    });
});
</script>

<!-- QR Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden text-center">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 pt-0">
                <h5 class="fw-bold mb-4">Listing QR Code</h5>
                <div id="qrcode" class="d-flex justify-content-center mb-4 p-3 bg-white rounded-4 shadow-sm border mx-auto" style="width: fit-content;"></div>
                <p class="small text-muted mb-4">Scan this code to visit our profile on any device.</p>
                <button onclick="downloadQR()" class="btn btn-outline-primary rounded-pill btn-sm w-100 fw-bold">Download Code</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qrcode = new QRCode(document.getElementById("qrcode"), {
            text: window.location.href,
            width: 180,
            height: 180,
            colorDark : "#0d6efd",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
    });

    function downloadQR() {
        const img = document.querySelector('#qrcode img');
        const link = document.createElement('a');
        link.download = '<?php echo $biz['slug']; ?>-qr.png';
        link.href = img.src;
        link.click();
    }
</script>

<!-- Inquiry Modal -->
<div class="modal fade" id="inquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-envelope-paper me-2"></i> Send Business Enquiry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo APP_URL; ?>/api/submit-enquiry.php" method="POST" id="enquiry-form">
                <div class="modal-body p-4">
                    <input type="hidden" name="business_id" value="<?php echo $biz['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Your Name</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3 py-2 border-light bg-light" value="<?php echo $_SESSION['username'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-3 py-2 border-light bg-light" value="<?php echo $_SESSION['email'] ?? ''; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="phone" class="form-control rounded-pill px-3 py-2 border-light bg-light" placeholder="e.g. +91 9876543210">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Message / Requirement</label>
                        <textarea name="message" class="form-control rounded-4 px-3 py-2 border-light bg-light" rows="4" placeholder="What exactly are you looking for?" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('enquiry-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const originalBtnText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';
    
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            this.innerHTML = `<div class="text-center py-5">
                <i class="bi bi-envelope-check-fill display-1 text-success mb-3 d-block"></i>
                <h4 class="fw-bold text-success">Enquiry Sent!</h4>
                <p class="text-muted small">The business owner has been notified and will contact you soon.</p>
                <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>`;
        } else {
            alert(data.message || 'Something went wrong.');
            btn.disabled = false;
            btn.innerHTML = originalBtnText;
        }
    })
    .catch(err => {
        alert('Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


