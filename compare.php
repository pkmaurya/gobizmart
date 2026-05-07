<?php 
require_once __DIR__ . '/includes/header.php'; 

$ids_str = $_GET['ids'] ?? '';
$ids = array_filter(explode(',', $ids_str), 'is_numeric');

if (count($ids) < 2) {
    echo "<div class='container py-5 text-center'><h3>Please select at least 2 businesses to compare.</h3><a href='search.php' class='btn btn-primary mt-3'>Back to Search</a></div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Fetch businesses to compare
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM businesses b LEFT JOIN categories c ON b.category_id = c.id WHERE b.id IN ($placeholders)");
$stmt->execute($ids);
$businesses = $stmt->fetchAll();

if (empty($businesses)) {
    echo "<div class='container py-5 text-center'><h3>No businesses found for comparison.</h3><a href='search.php' class='btn btn-primary mt-3'>Back to Search</a></div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Compare Businesses</h2>
            <p class="text-secondary">Side-by-side comparison to help you make the best decision.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow-sm rounded-4 overflow-hidden align-middle text-center">
                <thead class="bg-primary text-white border-primary">
                    <tr>
                        <th style="width: 200px;" class="py-4">Features</th>
                        <?php foreach($businesses as $b): ?>
                            <th class="py-4">
                                <div class="px-3">
                                    <img src="<?php echo $b['logo'] ? APP_URL.'/uploads/logos/'.$b['logo'] : 'https://placehold.co/100x100?text='.substr($b['name'], 0, 1); ?>" class="rounded-circle mb-3 shadow-sm border" width="60" height="60">
                                    <h6 class="fw-bold mb-0 text-white"><?php echo $b['name']; ?></h6>
                                </div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold bg-light">Category</td>
                        <?php foreach($businesses as $b): ?>
                            <td><span class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3"><?php echo $b['category_name']; ?></span></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="fw-bold bg-light">Location</td>
                        <?php foreach($businesses as $b): ?>
                            <td class="small"><?php echo $b['city'] . ', ' . $b['country']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="fw-bold bg-light">Rating</td>
                        <?php foreach($businesses as $b): ?>
                            <td class="text-warning fw-bold">
                                <i class="bi bi-star-fill me-1"></i><?php echo getAverageRating($b['id'], $pdo); ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="fw-bold bg-light">Verification</td>
                        <?php foreach($businesses as $b): ?>
                            <td>
                                <?php if($b['plan_id'] > 1): ?>
                                    <span class="text-success"><i class="bi bi-patch-check-fill me-1"></i> Verified Partner</span>
                                <?php else: ?>
                                    <span class="text-muted small">Standard Listing</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="fw-bold bg-light">Working Hours</td>
                        <?php foreach($businesses as $b): ?>
                            <td class="small">
                                <?php 
                                $hours = json_decode($b['business_hours'] ?? '{}', true);
                                $today = strtolower(date('l'));
                                echo (isset($hours[$today]) && $hours[$today] !== 'closed') ? 'Open today: '.$hours[$today]['open'].' - '.$hours[$today]['close'] : '<span class="text-danger">Closed Today</span>';
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="fw-bold bg-light">Tagline</td>
                        <?php foreach($businesses as $b): ?>
                            <td class="small italic text-muted"><?php echo $b['tagline'] ? '"'.$b['tagline'].'"' : '-'; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="fw-bold bg-light">Actions</td>
                        <?php foreach($businesses as $b): ?>
                            <td>
                                <a href="<?php echo getBizUrl($b, $pdo); ?>" class="btn btn-primary rounded-pill btn-sm px-4 fw-bold">View Profile</a>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-5">
            <a href="search.php" class="btn btn-outline-dark rounded-pill px-5 fw-bold">Add More Businesses to Compare</a>
        </div>
    </div>
</div>

<style>
    .table thead th { vertical-align: middle; }
    .table tbody td { padding: 20px; }
    .italic { font-style: italic; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
