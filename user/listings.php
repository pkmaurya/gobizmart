<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to view your listings.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Get All Listings for the User
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name, p.name as plan_name 
                       FROM businesses b 
                       JOIN categories c ON b.category_id = c.id 
                       LEFT JOIN plans p ON b.plan_id = p.id
                       WHERE b.user_id = ? 
                       ORDER BY b.created_at DESC");
$stmt->execute([$user_id]);
$listings = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">My Business Listings</h2>
                    <a href="add-listing.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Add Listing
                    </a>
                </div>

                <div class="row g-4">
                    <?php if(empty($listings)): ?>
                        <div class="col-12 text-center py-5">
                            <div class="icon-box bg-white mx-auto mb-4">
                                <i class="bi bi-shop fs-1"></i>
                            </div>
                            <h4>No listings found.</h4>
                            <p class="text-muted">You haven't added any businesses yet.</p>
                            <a href="add-listing.php" class="btn btn-primary rounded-pill">Add Your First Listing</a>
                        </div>
                    <?php else: ?>
                        <?php foreach($listings as $listing): ?>
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <img src="<?php echo $listing['logo'] ? APP_URL.'/uploads/logos/'.$listing['logo'] : 'https://placehold.co/100x100?text='.substr($listing['name'],0,1); ?>" class="rounded-3 shadow-sm" width="80" height="80" style="object-fit:cover;">
                                        </div>
                                        <div class="col">
                                            <div class="d-flex align-items-center mb-1">
                                                <h5 class="fw-bold mb-0 me-3"><?php echo $listing['name']; ?></h5>
                                                <?php if($listing['status'] == 'approved'): ?>
                                                    <span class="badge bg-success-subtle text-success">Approved</span>
                                                <?php elseif($listing['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning-subtle text-warning">Pending</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Rejected</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if(!empty($listing['tagline'])): ?>
                                                <p class="text-primary small fw-bold mb-1"><?php echo htmlspecialchars($listing['tagline']); ?></p>
                                            <?php endif; ?>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-tag-fill me-1"></i> <?php echo $listing['category_name']; ?> | 
                                                <i class="bi bi-credit-card me-1"></i> <?php echo $listing['plan_name']; ?> |
                                                <i class="bi bi-eye me-1"></i> <?php echo $listing['views']; ?> views
                                            </p>
                                        </div>
                                        <div class="col-auto">
                                            <div class="btn-group">
                                                <a href="../listing/<?php echo $listing['slug']; ?>" class="btn btn-outline-secondary rounded-pill btn-sm px-3 me-2" target="_blank">View</a>
                                                <a href="edit-listing.php?id=<?php echo $listing['id']; ?>" class="btn btn-outline-primary rounded-pill btn-sm px-3 me-2">Edit</a>
                                                <a href="delete-listing.php?id=<?php echo $listing['id']; ?>" class="btn btn-outline-danger rounded-pill btn-sm px-3" onclick="return confirm('Are you sure?')">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
