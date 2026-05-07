<?php require_once __DIR__ . '/header.php';

// Fetch Stats with safety
try {
    $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?: 0;
    $total_businesses = $pdo->query("SELECT COUNT(*) FROM businesses")->fetchColumn() ?: 0;
    $pending_listings = $pdo->query("SELECT COUNT(*) FROM businesses WHERE status = 'pending'")->fetchColumn() ?: 0;
    $total_revenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE status = 'success'")->fetchColumn() ?? 0;
    $total_leads = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn() ?: 0;
    $total_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn() ?: 0;
} catch (PDOException $e) {
    // Fail gracefully
    $total_users = $total_users ?? 0;
    $total_businesses = $total_businesses ?? 0;
    $pending_listings = $pending_listings ?? 0;
    $total_revenue = $total_revenue ?? 0;
    $total_leads = 0;
    $total_messages = 0;
}

// Recent Businesses
$recent_biz = $pdo->query("SELECT b.*, u.username as owner_name FROM businesses b JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();

// Chart Data (Last 7 Days Platform Views)
$chart_labels = [];
$chart_data = [];

try {
    $stmt = $pdo->prepare("
        SELECT DATE(created_at) as view_date, COUNT(*) as daily_views 
        FROM analytics 
        WHERE action_type = 'view' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY DATE(created_at) 
        ORDER BY DATE(created_at) ASC
    ");
    $stmt->execute();
    $raw_chart = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $chart_labels[] = date('M d', strtotime($date));
        $chart_data[] = $raw_chart[$date] ?? 0;
    }
} catch (PDOException $e) {
    // Analytics table might be empty or missing, provide defaults
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $chart_labels[] = date('M d', strtotime($date));
        $chart_data[] = 0;
    }
}
// Revenue Chart Data (Last 6 Months)
$revenue_labels = [];
$revenue_data = [];
$stmtRev = $pdo->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(amount) as total 
    FROM payments 
    WHERE status IN ('success', 'completed') AND created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
    GROUP BY month 
    ORDER BY month ASC
");
$stmtRev->execute();
$rev_raw = $stmtRev->fetchAll(PDO::FETCH_KEY_PAIR);

for ($i = 5; $i >= 0; $i--) {
    $month_key = date('Y-m', strtotime("-$i months"));
    $revenue_labels[] = date('M Y', strtotime($month_key));
    $revenue_data[] = $rev_raw[$month_key] ?? 0;
}
?>

<div class="row g-4 mb-5">
    <div class="col-md-2">
        <div class="card p-4 border-0 shadow-sm h-100" style="border-left: 5px solid #4361ee !important;">
            <div class="text-center">
                <h6 class="text-muted small fw-bold mb-1">Users</h6>
                <h4 class="fw-bold mb-0"><?php echo number_format($total_users); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-4 border-0 shadow-sm h-100" style="border-left: 5px solid #3f37c9 !important;">
            <div class="text-center">
                <h6 class="text-muted small fw-bold mb-1">Businesses</h6>
                <h4 class="fw-bold mb-0"><?php echo number_format($total_businesses); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-4 border-0 shadow-sm h-100" style="border-left: 5px solid #f72585 !important;">
            <div class="text-center">
                <h6 class="text-muted small fw-bold mb-1">Pending</h6>
                <h4 class="fw-bold mb-0"><?php echo number_format($pending_listings); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-4 border-0 shadow-sm h-100" style="border-left: 5px solid #4cc9f0 !important;">
            <div class="text-center">
                <h6 class="text-muted small fw-bold mb-1">Revenue</h6>
                <h4 class="fw-bold mb-0" style="font-size: 1.1rem;"><?php echo formatCurrency($total_revenue); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-4 border-0 shadow-sm h-100" style="border-left: 5px solid #7209b7 !important;">
            <div class="text-center">
                <h6 class="text-muted small fw-bold mb-1">Leads</h6>
                <h4 class="fw-bold mb-0"><?php echo number_format($total_leads); ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-4 border-0 shadow-sm h-100" style="border-left: 5px solid #ff9f1c !important;">
            <div class="text-center">
                <h6 class="text-muted small fw-bold mb-1">Messages</h6>
                <h4 class="fw-bold mb-0"><?php echo number_format($total_messages); ?></h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card p-4 bg-white border-0 shadow-sm rounded-4 h-100">
            <h5 class="fw-bold mb-3">Platform Engagement (Last 7 Days)</h5>
            <canvas id="adminChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card p-4 bg-white border-0 shadow-sm rounded-4 h-100">
            <h5 class="fw-bold mb-3">Revenue Trend</h5>
            <canvas id="revenueChart" height="250"></canvas>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card p-4 bg-white border-0 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Recent Listings</h5>
                <a href="businesses.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Business</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_biz as $biz): ?>
                            <tr>
                                <td>
                                    <h6 class="mb-0 fw-bold"><?php echo $biz['name']; ?></h6>
                                    <small class="text-muted"><?php echo $biz['slug']; ?></small>
                                </td>
                                <td><?php echo $biz['owner_name']; ?></td>
                                <td>
                                    <?php if ($biz['status'] == 'approved'): ?>
                                        <span
                                            class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Approved</span>
                                    <?php elseif ($biz['status'] == 'pending'): ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">Pending</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($biz['created_at'])); ?></td>
                                <td class="text-end">
                                    <a href="businesses.php?action=edit&id=<?php echo $biz['id']; ?>"
                                        class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card p-4 bg-white">
            <h5 class="fw-bold mb-4">Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="categories.php?action=add" class="btn btn-outline-primary text-start p-3"><i
                        class="bi bi-plus-circle me-2"></i> Add New Category</a>
                <a href="blogs.php?action=add" class="btn btn-outline-primary text-start p-3"><i
                        class="bi bi-file-earmark-plus me-2"></i> New Blog Post</a>
                <a href="plans.php" class="btn btn-outline-primary text-start p-3"><i class="bi bi-gear me-2"></i>
                    Manage Price Plans</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Platform Engagement Chart
    const ctx = document.getElementById('adminChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Platform Listing Views',
                data: <?php echo json_encode($chart_data); ?>,
                backgroundColor: '#4361ee',
                borderRadius: 4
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

    // Revenue Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($revenue_labels); ?>,
            datasets: [{
                label: 'Monthly Revenue',
                data: <?php echo json_encode($revenue_data); ?>,
                borderColor: '#4cc9f0',
                backgroundColor: 'rgba(76, 201, 240, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>