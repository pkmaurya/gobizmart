<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to view your bookmarks.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Get All Bookmarked Listings for the User
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name, p.name as plan_name 
                       FROM bookmarks bm
                       JOIN businesses b ON bm.business_id = b.id
                       JOIN categories c ON b.category_id = c.id 
                       LEFT JOIN plans p ON b.plan_id = p.id
                       WHERE bm.user_id = ? 
                       ORDER BY bm.created_at DESC");
$stmt->execute([$user_id]);
$bookmarks = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php require_once __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">My Saved Bookmarks</h2>
                </div>

                <div class="row g-4">
                    <?php if(empty($bookmarks)): ?>
                        <div class="col-12 text-center py-5">
                            <div class="icon-box bg-white mx-auto mb-4">
                                <i class="bi bi-bookmark fs-1 text-muted"></i>
                            </div>
                            <h4>No bookmarks yet.</h4>
                            <p class="text-muted">Explore businesses and save them to your favorites.</p>
                            <a href="../search.php" class="btn btn-primary rounded-pill">Explore Listings</a>
                        </div>
                    <?php else: ?>
                        <?php foreach($bookmarks as $listing): ?>
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white hover-up transition-all">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <img src="<?php echo $listing['logo'] ? APP_URL.'/uploads/logos/'.$listing['logo'] : 'https://placehold.co/100x100?text='.substr($listing['name'],0,1); ?>" class="rounded-3 shadow-sm" width="80" height="80" style="object-fit:cover;">
                                        </div>
                                        <div class="col">
                                            <div class="d-flex align-items-center mb-1">
                                                <h5 class="fw-bold mb-0 me-3"><?php echo $listing['name']; ?></h5>
                                                <span class="badge bg-primary-subtle text-primary small"><?php echo $listing['category_name']; ?></span>
                                            </div>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-geo-alt me-1"></i> <?php echo $listing['city'] . ', ' . $listing['country']; ?> | 
                                                <i class="bi bi-star-fill text-warning me-1"></i> <?php echo getAverageRating($listing['id'], $pdo); ?> rating
                                            </p>
                                        </div>
                                        <div class="col-auto">
                                            <div class="btn-group">
                                                <a href="../listing/<?php echo $listing['slug']; ?>" class="btn btn-primary rounded-pill btn-sm px-4 me-2">View</a>
                                                <button class="btn btn-outline-danger rounded-pill btn-sm px-3 remove-bookmark" data-id="<?php echo $listing['id']; ?>">Remove</button>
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

<script>
document.querySelectorAll('.remove-bookmark').forEach(btn => {
    btn.addEventListener('click', function() {
        if(!confirm('Remove this bookmark?')) return;
        
        const bizId = this.dataset.id;
        const card = this.closest('.col-12');
        
        const formData = new FormData();
        formData.append('business_id', bizId);
        
        fetch('../api/toggle-bookmark.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                card.style.opacity = '0';
                setTimeout(() => card.remove(), 300);
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
