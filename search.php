<?php 
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #search-map { height: 400px; width: 100%; border-radius: 16px; margin-bottom: 30px; display: none; }
    .leaflet-popup-content-wrapper { border-radius: 12px; }
</style>
<?php

// Fetch Search Parameters
$keyword = sanitize($_GET['keyword'] ?? '');
$location = sanitize($_GET['location'] ?? '');
$category_id = sanitize($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'latest';
$radius = sanitize($_GET['radius'] ?? '');
$user_lat = $_GET['user_lat'] ?? '';
$user_lng = $_GET['user_lng'] ?? '';
$open_now = isset($_GET['open_now']) && $_GET['open_now'] == '1';

// Base Query
$distance_field = "";
$params = [];

if ($user_lat && $user_lng && is_numeric($user_lat) && is_numeric($user_lng)) {
    $distance_field = ", (6371 * acos(cos(radians(?)) * cos(radians(b.lat)) * cos(radians(b.lng) - radians(?)) + sin(radians(?)) * sin(radians(b.lat)))) AS distance";
    array_push($params, $user_lat, $user_lng, $user_lat);
}

$query = "SELECT b.*, c.name as category_name, c.slug as category_slug {$distance_field} 
          FROM businesses b 
          LEFT JOIN categories c ON b.category_id = c.id 
          WHERE b.status = 'approved'";

if ($keyword) {
    $query .= " AND (b.name LIKE ? OR b.description LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

if ($location) {
    $query .= " AND (b.city LIKE ? OR b.state LIKE ? OR b.country LIKE ? OR b.zip_code LIKE ? OR b.address LIKE ?)";
    $params[] = "%$location%";
    $params[] = "%$location%";
    $params[] = "%$location%";
    $params[] = "%$location%";
    $params[] = "%$location%";
}

if ($category_id) {
    $query .= " AND b.category_id = ?";
    $params[] = $category_id;
}

if ($radius && is_numeric($radius) && $distance_field) {
    $query .= " HAVING distance <= ?";
    $params[] = $radius;
}

// Sorting logic
if ($sort == 'popular') {
    $query .= " ORDER BY b.plan_id DESC, b.views DESC";
} elseif ($sort == 'rating') {
    $query .= " ORDER BY b.plan_id DESC, b.is_featured DESC, b.created_at DESC";
} else {
    $query .= " ORDER BY b.plan_id DESC, b.created_at DESC";
}

// Pagination
$limit = 12; // 3 columns * 4 rows
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total count
$count_query = "SELECT COUNT(*) FROM ($query) AS t";
$count_stmt = $pdo->prepare($count_query);
$count_stmt->execute($params);
$total_results = $count_stmt->fetchColumn();
$total_pages = ceil($total_results / $limit);

$query .= " LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$results = $stmt->fetchAll();

// Filter Open Now in PHP
if ($open_now) {
    $results = array_filter($results, function($biz) {
        return isBusinessOpen($biz['business_hours']);
    });
}

// Categories for filter with business counts
$categories = $pdo->query("SELECT c.*, (SELECT COUNT(id) FROM businesses WHERE category_id = c.id AND status = 'approved') as count FROM categories c ORDER BY c.name ASC")->fetchAll();

// Fetch user's saved businesses
$saved_businesses = [];
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT business_id FROM bookmarks WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $saved_businesses = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

require_once __DIR__ . '/includes/header.php'; 
?>

<script>
function toggleBookmark(btn, bizId) {
    if (!<?php echo isLoggedIn() ? 'true' : 'false'; ?>) {
        alert('Please login to save businesses.');
        window.location.href = 'login.php';
        return;
    }
    
    // Optimistic UI update
    const icon = btn.querySelector('i');
    const isSaved = icon.classList.contains('bi-heart-fill');
    
    if (isSaved) {
        icon.classList.remove('bi-heart-fill', 'text-danger');
        icon.classList.add('bi-heart', 'text-secondary');
    } else {
        icon.classList.remove('bi-heart', 'text-secondary');
        icon.classList.add('bi-heart-fill', 'text-danger');
    }
    
    fetch('api/toggle-bookmark.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'business_id=' + bizId
    })
    .then(response => response.json())
    .then(data => {
        if(data.status !== 'success') {
            // Revert UI on failure
            alert(data.message);
            if (isSaved) {
                icon.classList.remove('bi-heart', 'text-secondary');
                icon.classList.add('bi-heart-fill', 'text-danger');
            } else {
                icon.classList.remove('bi-heart-fill', 'text-danger');
                icon.classList.add('bi-heart', 'text-secondary');
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-pill p-3 p-md-4 bg-white mb-4">
                    <form action="search.php" method="GET" class="d-flex flex-column flex-md-row align-items-center mb-0 w-100">
                        <input type="hidden" name="user_lat" id="user_lat" value="<?php echo htmlspecialchars($user_lat); ?>">
                        <input type="hidden" name="user_lng" id="user_lng" value="<?php echo htmlspecialchars($user_lng); ?>">
                        
                        <div class="flex-grow-1 border-end px-3 mb-3 mb-md-0 w-100">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-0" style="font-size: 0.65rem;">Keyword</label>
                            <input type="text" name="keyword" class="form-control border-0 shadow-none p-0 bg-transparent" placeholder="What are you looking for?" value="<?php echo $keyword; ?>">
                        </div>
                        <div class="flex-grow-1 border-end px-3 mb-3 mb-md-0 w-100">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-0" style="font-size: 0.65rem;">Location</label>
                            <input type="text" name="location" class="form-control border-0 shadow-none p-0 bg-transparent" placeholder="City or Zip" value="<?php echo $location; ?>">
                        </div>
                        <div class="flex-grow-1 border-end px-3 mb-3 mb-md-0 w-100">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-0" style="font-size: 0.65rem;">Category</label>
                            <select name="category" class="form-select border-0 shadow-none p-0 bg-transparent text-dark ps-0">
                                <option value="">All Categories</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($category_id == $cat['id']) ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="flex-grow-1 border-end px-3 mb-3 mb-md-0 w-100">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-0" style="font-size: 0.65rem;">Radius</label>
                            <select name="radius" id="radiusSelect" class="form-select border-0 shadow-none p-0 bg-transparent text-dark ps-0">
                                <option value="">Any Radius</option>
                                <option value="5" <?php echo $radius == '5' ? 'selected' : ''; ?>>Within 5 km</option>
                                <option value="15" <?php echo $radius == '15' ? 'selected' : ''; ?>>Within 15 km</option>
                                <option value="50" <?php echo $radius == '50' ? 'selected' : ''; ?>>Within 50 km</option>
                            </select>
                        </div>
                        <div class="px-3 mb-3 mb-md-0 d-flex align-items-center">
                            <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                <input class="form-check-input m-0 shadow-none" type="checkbox" name="open_now" value="1" id="openNowSwitch" <?php echo $open_now ? 'checked' : ''; ?>>
                                <label class="form-check-label small fw-bold mb-0" for="openNowSwitch" style="font-size: 0.8rem;">Open Now</label>
                            </div>
                        </div>
                        <div class="ms-md-2 mt-3 mt-md-0 w-100 w-md-auto">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-bold w-100">Search</button>
                        </div>
                    </form>
                    
                    <script>
                        // Auto-fetch location for radius search
                        document.getElementById('radiusSelect')?.addEventListener('change', function() {
                            if (this.value && !document.getElementById('user_lat').value) {
                                if (navigator.geolocation) {
                                    navigator.geolocation.getCurrentPosition(function(position) {
                                        document.getElementById('user_lat').value = position.coords.latitude;
                                        document.getElementById('user_lng').value = position.coords.longitude;
                                    });
                                }
                            }
                        });
                    </script>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Sort By</h5>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="sort_radio" id="sort1" <?php echo ($sort == 'latest') ? 'checked' : ''; ?> onclick="window.location.href='search.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'latest'])); ?>'">
                        <label class="form-check-label" for="sort1">Latest Added</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="sort_radio" id="sort2" <?php echo ($sort == 'popular') ? 'checked' : ''; ?> onclick="window.location.href='search.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'popular'])); ?>'">
                        <label class="form-check-label" for="sort2">Most Popular</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="sort_radio" id="sort3" <?php echo ($sort == 'rating') ? 'checked' : ''; ?> onclick="window.location.href='search.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'rating'])); ?>'">
                        <label class="form-check-label" for="sort3">Highest Rated</label>
                    </div>
                    
                    <h5 class="fw-bold mt-4 mb-4">Market Segments</h5>
                    <ul class="list-unstyled mb-0">
                        <?php foreach($categories as $cat): ?>
                            <li class="mb-2">
                                <a href="search.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none text-secondary d-flex justify-content-between align-items-center <?php echo ($category_id == $cat['id']) ? 'fw-bold text-primary active-segment' : 'px-2'; ?>">
                                    <span class="small"><?php echo $cat['name']; ?></span>
                                    <span class="badge <?php echo ($category_id == $cat['id']) ? 'bg-primary-subtle text-primary' : 'bg-light text-muted border'; ?> rounded-pill" style="font-size: 0.7rem;"><?php echo $cat['count']; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <hr class="my-4 opacity-10">
                    <a href="search.php" class="btn btn-light text-primary w-100 rounded-pill fw-bold small py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                </div>
            </div>

            <style>
                .active-segment { background: rgba(67, 97, 238, 0.05); padding: 8px 12px; border-radius: 8px; margin-left: -12px; margin-right: -12px; }
                .premium-ribbon {
                    background: #ffc107;
                    color: #000;
                    font-size: 0.65rem;
                    font-weight: 800;
                    text-transform: uppercase;
                    padding: 4px 15px;
                    transform: rotate(-45deg) translate(-25px, -10px);
                    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                    width: 100px;
                    text-align: center;
                }
                
                /* Custom styling for inputs */
                .form-control, .form-select {
                    font-size: 0.9rem;
                }
            </style>

            <!-- Search Results -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0"><?php echo number_format($total_results); ?> Businesses Found</h4>
                    <button class="btn btn-outline-primary rounded-pill btn-sm px-4" id="map-toggle-btn">
                        <i class="bi bi-map me-2"></i> <span id="map-toggle-text">Show Map View</span>
                    </button>
                </div>

                <div id="search-map" class="shadow-sm border"></div>

                <div class="row g-4" id="results-container">
                    <?php if(empty($results) && $page == 1): ?>
                        <div class="col-12 text-center py-5">
                            <div class="icon-box bg-white mx-auto mb-4" style="width: 100px; height: 100px; line-height: 100px;">
                                <i class="bi bi-binoculars fs-1 text-muted"></i>
                            </div>
                            <h3 class="fw-bold">No businesses found!</h3>
                            <p class="text-muted">Try adjusting your keyword, location, or "Open Now" filter.</p>
                            <a href="search.php" class="btn btn-outline-primary rounded-pill px-4">Reset All Filters</a>
                        </div>
                    <?php else: ?>
                        <?php foreach($results as $biz): ?>
                            <?php include __DIR__ . '/includes/business-card.php'; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Functional Pagination matching design -->
                <?php if($total_pages > 1): ?>
                <div class="d-flex justify-content-between align-items-center mt-5 bg-white p-3 rounded-4 shadow-sm border border-light">
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-circle border-0 text-dark bg-light" href="search.php?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>"><i class="bi bi-chevron-left"></i></a>
                        </li>
                        
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if($i == 1 || $i == $total_pages || ($i >= $page - 1 && $i <= $page + 1)): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link rounded-circle border-0 <?php echo $i != $page ? 'text-dark bg-light' : ''; ?>" href="search.php?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php elseif($i == $page - 2 || $i == $page + 2): ?>
                                <li class="page-item disabled"><span class="page-link border-0 text-dark bg-transparent px-1">...</span></li>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                            <a class="page-link rounded-circle border-0 text-dark bg-light" href="search.php?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>"><i class="bi bi-chevron-right"></i></a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center d-none d-md-flex">
                        <span class="small text-muted me-2">Show</span>
                        <select class="form-select form-select-sm rounded-pill bg-light border-0 shadow-none px-3" style="width: auto;">
                            <option>12 per page</option>
                        </select>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Newsletter Banner -->
        <div class="row mt-5 mb-4">
            <div class="col-12">
                <div class="card border-0 rounded-4 overflow-hidden" style="background: #f1f5f9;">
                    <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div class="d-flex align-items-center mb-4 mb-md-0">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px;">
                                <i class="bi bi-envelope-paper-heart fs-1"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1 text-dark">Stay Updated with GlobalBiz</h4>
                                <p class="text-muted mb-0 small max-w-md">Get the latest business listings, trends and offers straight to your inbox.</p>
                            </div>
                        </div>
                        <form class="d-flex w-100" style="max-width: 400px;">
                            <div class="input-group bg-white p-1 rounded-pill shadow-sm">
                                <input type="email" class="form-control border-0 bg-transparent shadow-none ms-2" placeholder="Enter your email" required>
                                <button class="btn btn-primary rounded-pill px-4" type="button">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Comparison Bar -->
<div id="compare-bar" class="position-fixed bottom-0 start-50 translate-middle-x mb-4 z-3" style="display: none;">
    <div class="bg-dark text-white rounded-pill shadow-lg px-4 py-3 d-flex align-items-center gap-3 border border-white border-opacity-10">
        <span class="small fw-bold"><span id="compare-count">0</span> Businesses Selected</span>
        <div class="vr opacity-25"></div>
        <button class="btn btn-primary btn-sm rounded-pill px-4 fw-bold" onclick="goToCompare()">Compare Now</button>
        <button class="btn btn-link text-white-50 btn-sm text-decoration-none" onclick="clearCompare()">Clear</button>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map = null;
    let markers = [];
    const mapToggleBtn = document.getElementById('map-toggle-btn');
    const mapContainer = document.getElementById('search-map');
    const mapToggleText = document.getElementById('map-toggle-text');

    mapToggleBtn?.addEventListener('click', function() {
        if (mapContainer.style.display === 'none' || mapContainer.style.display === '') {
            mapContainer.style.display = 'block';
            mapToggleText.textContent = 'Hide Map View';
            initMap();
        } else {
            mapContainer.style.display = 'none';
            mapToggleText.textContent = 'Show Map View';
        }
    });

    function initMap() {
        if (map) return;

        map = L.map('search-map').setView([20, 0], 2);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const businessData = <?php 
            $map_data = [];
            foreach($results as $b) {
                if($b['lat'] && $b['lng']) {
                    $map_data[] = [
                        'name' => $b['name'],
                        'lat' => (float)$b['lat'],
                        'lng' => (float)$b['lng'],
                        'url' => getBizUrl($b, $pdo)
                    ];
                }
            }
            echo json_encode($map_data);
        ?>;

        if (businessData.length > 0) {
            const bounds = L.latLngBounds();
            businessData.forEach(biz => {
                const marker = L.marker([biz.lat, biz.lng]).addTo(map)
                    .bindPopup(`<b>${biz.name}</b><br><a href="${biz.url}" class="small">View Profile</a>`);
                markers.push(marker);
                bounds.extend([biz.lat, biz.lng]);
            });
            map.fitBounds(bounds, { padding: [50, 50] });
        }
    }

    // Comparison Logic
    let compareList = JSON.parse(localStorage.getItem('compareList') || '[]');

    function updateCompareUI() {
        const count = compareList.length;
        const bar = document.getElementById('compare-bar');
        const countSpan = document.getElementById('compare-count');
        
        if (count > 0) {
            bar.style.display = 'block';
            countSpan.textContent = count;
        } else {
            bar.style.display = 'none';
        }

        // Sync checkboxes
        document.querySelectorAll('.compare-checkbox').forEach(cb => {
            cb.checked = compareList.includes(cb.value);
        });
    }

    document.querySelectorAll('.compare-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            if (this.checked) {
                if (compareList.length >= 3) {
                    alert('You can compare up to 3 businesses at a time.');
                    this.checked = false;
                    return;
                }
                if (!compareList.includes(this.value)) compareList.push(this.value);
            } else {
                compareList = compareList.filter(id => id !== this.value);
            }
            localStorage.setItem('compareList', JSON.stringify(compareList));
            updateCompareUI();
        });
    });

    function clearCompare() {
        compareList = [];
        localStorage.setItem('compareList', '[]');
        updateCompareUI();
    }

    function goToCompare() {
        if (compareList.length < 2) {
            alert('Please select at least 2 businesses to compare.');
            return;
        }
        window.location.href = 'compare.php?ids=' + compareList.join(',');
    }

    // Infinite scroll removed in favor of standard pagination

    function bindCompareCheckboxes() {
        document.querySelectorAll('.compare-checkbox').forEach(cb => {
            // Remove existing listener to prevent duplicates
            cb.onclick = null; 
            cb.onchange = function() {
                if (this.checked) {
                    if (compareList.length >= 3) {
                        alert('You can compare up to 3 businesses at a time.');
                        this.checked = false;
                        return;
                    }
                    if (!compareList.includes(this.value)) compareList.push(this.value);
                } else {
                    compareList = compareList.filter(id => id !== this.value);
                }
                localStorage.setItem('compareList', JSON.stringify(compareList));
                updateCompareUI();
            };
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCompareUI();
        bindCompareCheckboxes();
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

