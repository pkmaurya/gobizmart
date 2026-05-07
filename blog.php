<?php 
require_once __DIR__ . '/includes/header.php'; 

// Fetch Blog Posts
$search = sanitize($_GET['s'] ?? '');
$now = date('Y-m-d H:i:s');

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE (title LIKE ? OR content LIKE ?) AND status = 'published' AND published_at <= ? ORDER BY published_at DESC");
    $stmt->execute(["%$search%", "%$search%", $now]);
    $posts = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE status = 'published' AND published_at <= ? ORDER BY published_at DESC");
    $stmt->execute([$now]);
    $posts = $stmt->fetchAll();
}
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE status = 'published' AND published_at <= ? ORDER BY published_at DESC LIMIT 5");
$stmt->execute([$now]);
$recent_posts = $stmt->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row g-5">
            <!-- Blog Posts -->
            <div class="col-lg-8">
                <div class="mb-5">
                    <h1 class="display-4 fw-extrabold mb-3">Enterprise Insights</h1>
                    <p class="lead text-muted">A professional chronicle of global market trends and business excellence.</p>
                </div>

                <div class="row g-4">
            <?php if(empty($posts)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No blog posts available yet. Stay tuned!</p>
                </div>
            <?php else: ?>
                <?php foreach($posts as $post): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-business hover-up">
                            <?php if ($post['image']): ?>
                                <img src="<?php echo APP_URL; ?>/uploads/blog/<?php echo $post['image']; ?>" class="card-img-top" alt="<?php echo $post['title']; ?>" style="height: 240px; object-fit: cover;">
                            <?php else: ?>
                                <img src="<?php echo getUnsplashImage('business-abstract-' . $post['id'], 600, 400); ?>" class="card-img-top" alt="<?php echo $post['title']; ?>" style="height: 240px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body p-4">
                                <div class="mb-2 d-flex align-items-center">
                                    <span class="badge bg-primary-subtle text-primary border-0 rounded-pill px-3 py-1 small fw-bold">Executive Suite</span>
                                    <small class="text-muted ms-auto"><i class="bi bi-clock me-1"></i> <?php echo date('M d, Y', strtotime($post['published_at'])); ?></small>
                                </div>
                                <h3 class="h4 card-title fw-bold mb-3"><?php echo $post['title']; ?></h3>
                                <p class="card-text text-secondary mb-4"><?php echo substr(strip_tags($post['content']), 0, 140); ?>...</p>
                                <a href="<?php echo APP_URL; ?>/blog/<?php echo $post['slug']; ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Read Article</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="sticky-top" style="top: 100px;">
                    <!-- Search Widget -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <h5 class="fw-bold mb-3">Search Insights</h5>
                        <form action="blog.php" method="GET">
                            <div class="input-group">
                                <input type="text" name="s" class="form-control rounded-pill-start px-4 border-end-0" placeholder="Keyword...">
                                <button class="btn btn-primary rounded-pill-end px-3" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <!-- Recent Posts -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <h5 class="fw-bold mb-4">Recent Despatches</h5>
                        <?php foreach($recent_posts as $rp): ?>
                            <div class="d-flex mb-3 align-items-center">
                                <?php if ($rp['image']): ?>
                                    <img src="<?php echo APP_URL; ?>/uploads/blog/<?php echo $rp['image']; ?>" class="rounded-3 me-3" width="60" height="60" style="object-fit: cover;">
                                <?php else: ?>
                                    <img src="<?php echo getUnsplashImage('blog-mini-' . $rp['id'], 80, 80); ?>" class="rounded-3 me-3" width="60" height="60" style="object-fit: cover;">
                                <?php endif; ?>
                                <div>
                                    <h6 class="mb-1 fw-bold small"><a href="<?php echo APP_URL; ?>/blog/<?php echo $rp['slug']; ?>" class="text-decoration-none text-dark"><?php echo $rp['title']; ?></a></h6>
                                    <small class="text-muted"><?php echo date('M d, Y', strtotime($rp['published_at'])); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Categories Widget -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <h5 class="fw-bold mb-3">Market Segments</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#" class="text-decoration-none text-secondary d-flex justify-content-between">Strategy <span class="badge bg-light text-dark rounded-pill">12</span></a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-secondary d-flex justify-content-between">Leadership <span class="badge bg-light text-dark rounded-pill">8</span></a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-secondary d-flex justify-content-between">Operations <span class="badge bg-light text-dark rounded-pill">5</span></a></li>
                        </ul>
                    </div>

                    <?php include __DIR__ . '/includes/ads.php'; ?>
                </aside>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
