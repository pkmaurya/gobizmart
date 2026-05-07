<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to access the dashboard.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Get Stats
$stmt = $pdo->prepare("SELECT COUNT(*) as total_listings FROM businesses WHERE user_id = ?");
$stmt->execute([$user_id]);
$res = $stmt->fetch();
$total_listings = $res['total_listings'] ?? 0;

$stmt = $pdo->prepare("SELECT SUM(views) as total_views FROM businesses WHERE user_id = ?");
$stmt->execute([$user_id]);
$res = $stmt->fetch();
$total_views = $res['total_views'] ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as active_reviews FROM reviews r JOIN businesses b ON r.business_id = b.id WHERE b.user_id = ? AND r.status = 'approved'");
$stmt->execute([$user_id]);
$res = $stmt->fetch();
$total_reviews = $res['active_reviews'] ?? 0;

// Recent Listings
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM businesses b JOIN categories c ON b.category_id = c.id WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_listings = $stmt->fetchAll();

// Check if user has premium/business plan
$stmt = $pdo->prepare("SELECT COUNT(*) as has_premium FROM businesses WHERE user_id = ? AND plan_id > 1");
$stmt->execute([$user_id]);
$res = $stmt->fetch();
$has_premium = ($res['has_premium'] ?? 0) > 0;

// Chart Data (Last 7 Days Views)
$raw_chart = [];
try {
    $stmt = $pdo->prepare("
        SELECT bv.view_date, SUM(bv.view_count) as daily_views 
        FROM business_views bv JOIN businesses b ON bv.business_id = b.id 
        WHERE b.user_id = ? 
        AND bv.view_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY bv.view_date 
        ORDER BY bv.view_date ASC
    ");
    $stmt->execute([$user_id]);
    $raw_chart = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    // Analytics table issue
}

// Fill missing days with zero
$chart_labels = [];
$chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('M d', strtotime($date));
    $chart_data[] = $raw_chart[$date] ?? 0;
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Stats Row -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-primary-subtle text-primary mb-0 me-3">
                                    <i class="bi bi-list-check"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0"><?php echo $total_listings; ?></h3>
                                    <p class="text-muted mb-0">Total Listings</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-success-subtle text-success mb-0 me-3">
                                    <i class="bi bi-eye"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0"><?php echo $total_views; ?></h3>
                                    <p class="text-muted mb-0">Total Views</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-warning-subtle text-warning mb-0 me-3">
                                    <i class="bi bi-star"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0"><?php echo $total_reviews; ?></h3>
                                    <p class="text-muted mb-0">Total Reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // Calculate Profile Completeness
                $completeness = 0;
                $missing_steps = [];
                
                if (!empty($_SESSION['profile_pic'])) {
                    $completeness += 20;
                } else {
                    $missing_steps[] = ['label' => 'Upload Profile Picture', 'link' => 'profile.php'];
                }

                $stmt = $pdo->prepare("SELECT * FROM businesses WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
                $stmt->execute([$user_id]);
                $main_biz = $stmt->fetch();

                if ($main_biz) {
                    $completeness += 20;
                    
                    if (!empty($main_biz['business_hours']) && $main_biz['business_hours'] !== '{}') {
                        $completeness += 20;
                    } else {
                        $missing_steps[] = ['label' => 'Add Business Hours', 'link' => 'edit-listing.php?id='.$main_biz['id']];
                    }
                    
                    if (!empty($main_biz['social_links']) && $main_biz['social_links'] !== '{}') {
                        $completeness += 20;
                    } else {
                        $missing_steps[] = ['label' => 'Link Social Media', 'link' => 'edit-listing.php?id='.$main_biz['id']];
                    }
                    
                    if (!empty($main_biz['is_verified'])) {
                        $completeness += 20;
                    } else {
                        $missing_steps[] = ['label' => 'Get Business Verified', 'link' => 'verify-business.php'];
                    }
                } else {
                    $missing_steps[] = ['label' => 'Create a Business Listing', 'link' => 'add-listing.php'];
                    $missing_steps[] = ['label' => 'Get Business Verified', 'link' => 'verify-business.php'];
                    $missing_steps[] = ['label' => 'Add Business Hours', 'link' => 'add-listing.php'];
                    $missing_steps[] = ['label' => 'Link Social Media', 'link' => 'add-listing.php'];
                }
                
                $progress_color = $completeness < 50 ? 'danger' : ($completeness < 100 ? 'warning' : 'success');
                ?>

                <!-- Profile Completeness Gamification -->
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0">Profile Completeness</h5>
                        <span class="badge bg-<?php echo $progress_color; ?>-subtle text-<?php echo $progress_color; ?> rounded-pill px-3 py-2 fw-bold"><?php echo $completeness; ?>%</span>
                    </div>
                    <div class="progress mb-4 bg-light" style="height: 10px;">
                        <div class="progress-bar bg-<?php echo $progress_color; ?> progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?php echo $completeness; ?>%;" aria-valuenow="<?php echo $completeness; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <?php if ($completeness < 100): ?>
                        <div class="bg-light rounded-4 p-3 border-dashed">
                            <h6 class="fw-bold mb-3 small text-muted text-uppercase">Next Steps to 100%</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach(array_slice($missing_steps, 0, 3) as $step): ?>
                                    <a href="<?php echo $step['link']; ?>" class="btn btn-sm btn-outline-<?php echo $progress_color; ?> rounded-pill fw-bold bg-white shadow-sm hover-up">
                                        <i class="bi bi-plus-circle me-1"></i> <?php echo $step['label']; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success border-0 rounded-4 mb-0 d-flex align-items-center">
                            <i class="bi bi-trophy-fill fs-3 me-3 text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Outstanding! Your profile is 100% complete.</h6>
                                <p class="mb-0 small text-success opacity-75">Fully optimized profiles attract up to 3x more views and inquiries.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Engagement Analytics Chart -->
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Engagement Overview (Last 7 Days)</h5>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Aggregated Views</span>
                    </div>
                    <?php if($has_premium): ?>
                        <canvas id="engagementChart" height="80"></canvas>
                    <?php else: ?>
                        <div class="text-center py-5 bg-light rounded-3 border" style="filter: blur(0px);">
                            <i class="bi bi-lock-fill display-4 text-muted mb-3"></i>
                            <h5 class="fw-bold text-dark">Analytics Locked</h5>
                            <p class="text-muted small mb-4">Upgrade your business listing to a Premium or Business plan to unlock detailed engagement analytics.</p>
                            <a href="../plans.php" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Upgrade Now</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Recent Listings Table -->
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Listings</h5>
                        <a href="add-listing.php" class="btn btn-primary btn-sm rounded-pill px-3">Add New</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Listing Name</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Views</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($recent_listings)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <p class="text-muted mb-0">No listings found. Start growing today!</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($recent_listings as $listing): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo $listing['logo'] ? APP_URL.'/uploads/logos/'.$listing['logo'] : 'https://placehold.co/40x40?text='.substr($listing['name'],0,1); ?>" class="rounded-circle me-3" width="40" height="40" style="object-fit:cover;">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold"><?php echo $listing['name']; ?></h6>
                                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($listing['created_at'])); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo $listing['category_name']; ?></td>
                                            <td>
                                                <?php if($listing['status'] == 'approved'): ?>
                                                    <span class="badge bg-success-subtle text-success">Approved</span>
                                                <?php elseif($listing['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning-subtle text-warning">Pending</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Rejected</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $listing['views']; ?></td>
                                            <td class="text-end pe-4">
                                                <a href="edit-listing.php?id=<?php echo $listing['id']; ?>" class="btn btn-sm btn-light border-0"><i class="bi bi-pencil"></i></a>
                                                <a href="delete-listing.php?id=<?php echo $listing['id']; ?>" class="btn btn-sm btn-light border-0 text-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if($has_premium): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('engagementChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Listing Views',
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4361ee',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false }
                },
                x: {
                    grid: { display: false, drawBorder: false }
                }
            }
        }
    });
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
