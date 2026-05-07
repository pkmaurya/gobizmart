<?php 
require_once __DIR__ . '/includes/header.php'; 

$slug = sanitize($_GET['slug'] ?? '');
if (empty($slug)) redirect(APP_URL.'/blog.php');

// Fetch Post
$stmt = $pdo->prepare("SELECT bp.*, u.username as author_name FROM blog_posts bp JOIN users u ON bp.author_id = u.id WHERE bp.slug = ?");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    echo "<div class='container py-5 text-center'><h2>Article Not Found</h2><a href='".APP_URL."/blog.php' class='btn btn-primary mt-3 rounded-pill px-4'>Back to Blog</a></div>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$meta_title = !empty($post['meta_title']) ? $post['meta_title'] : $post['title'];
$meta_desc = !empty($post['meta_description']) ? $post['meta_description'] : substr(strip_tags($post['content']), 0, 160);
$meta_keys = !empty($post['keywords']) ? $post['keywords'] : '';

generateMetaTags($meta_title, $meta_desc, $meta_keys);
?>

<div class="py-5 bg-white min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Navigation -->
                <nav aria-label="breadcrumb" class="mb-5">
                    <ol class="breadcrumb alpha-breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo APP_URL; ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo APP_URL; ?>/blog.php">Insights</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $post['title']; ?></li>
                    </ol>
                </nav>

                <div class="post-header mb-5">
                    <h1 class="display-3 fw-extrabold mb-4 lh-sm"><?php echo $post['title']; ?></h1>
                    
                    <div class="d-flex align-items-center p-3 rounded-4 bg-light bg-opacity-50">
                        <div class="rounded-circle bg-slate text-white d-flex align-items-center justify-content-center fw-bold me-3 shadow-sm" style="width: 54px; height: 54px;">
                            <?php echo strtoupper(substr($post['author_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <span class="fw-bold text-dark d-block"><?php echo $post['author_name']; ?> <small class="text-primary ms-1"><i class="bi bi-patch-check-fill"></i> Verified Editor</small></span>
                            <span class="text-muted small"><?php echo date('F d, Y', strtotime($post['created_at'])); ?> • 5 min read</span>
                        </div>
                        <div class="ms-auto d-none d-md-flex gap-2">
                             <button class="btn btn-light rounded-circle border shadow-sm"><i class="bi bi-bookmark"></i></button>
                             <button class="btn btn-light rounded-circle border shadow-sm"><i class="bi bi-share"></i></button>
                        </div>
                    </div>
                </div>

                <div class="featured-image-container position-relative mb-5">
                    <?php if ($post['image']): ?>
                        <img src="<?php echo APP_URL; ?>/uploads/blog/<?php echo $post['image']; ?>" class="img-fluid rounded-5 shadow-lg w-100" style="max-height: 550px; object-fit: cover;" alt="<?php echo $post['title']; ?>">
                    <?php else: ?>
                        <img src="<?php echo getUnsplashImage('executive-despatch', 1200, 700); ?>" class="img-fluid rounded-5 shadow-lg w-100" style="max-height: 550px; object-fit: cover;">
                    <?php endif; ?>
                </div>

                <article class="blog-content-premium lh-xl text-secondary fs-5 pb-5">
                    <?php echo $post['content']; // Outputting raw HTML from TinyMCE ?>
                </article>
                
                <hr class="my-5 border-slate opacity-10">
                
                <!-- Share Widget -->
                <div class="p-5 border-0 rounded-5 text-center bg-slate text-white shadow-xl mb-5 position-relative overflow-hidden">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-primary opacity-25"></div>
                    <div class="position-relative z-1">
                        <h3 class="fw-bold mb-3">Distribute this Insight</h3>
                        <p class="mb-4 text-white-50">Help your network achieve excellence by sharing this professional despatch.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <button class="btn btn-white rounded-pill px-4 fw-bold"><i class="bi bi-linkedin me-2 text-primary"></i> LinkedIn</button>
                            <button class="btn btn-white rounded-pill px-4 fw-bold"><i class="bi bi-twitter-x me-2 text-dark"></i> Twitter</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .alpha-breadcrumb .breadcrumb-item + .breadcrumb-item::before { content: "\F285"; font-family: "bootstrap-icons"; font-size: 0.7rem; opacity: 0.3; }
    .blog-content-premium { color: #334155; }
    .blog-content-premium p { margin-bottom: 2rem; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
