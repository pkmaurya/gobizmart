<?php 
require_once __DIR__ . '/header.php'; 

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_seo'])) {
    foreach ($_POST['seo'] as $page_name => $data) {
        $stmt = $pdo->prepare("UPDATE page_seo SET meta_title = ?, meta_description = ?, meta_keywords = ? WHERE page_name = ?");
        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['keywords'],
            $page_name
        ]);
    }
    logAdminAction('SEO Settings Updated', 'Updated meta tags for static pages', $pdo);
    setFlash('success', 'SEO settings updated successfully.');
    redirect('seo-settings.php');
}

// Fetch SEO Settings
$seo_settings = $pdo->query("SELECT * FROM page_seo ORDER BY page_name ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Page SEO Settings</h3>
</div>

<form action="seo-settings.php" method="POST">
    <div class="row g-4">
        <?php foreach($seo_settings as $s): ?>
            <div class="col-12">
                <div class="card p-4 border-0 shadow-sm rounded-4">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="bi bi-file-earmark-code text-primary me-2"></i> Page: <?php echo htmlspecialchars($s['page_name']); ?>
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="seo[<?php echo $s['page_name']; ?>][title]" class="form-control rounded-3" value="<?php echo htmlspecialchars($s['meta_title'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="seo[<?php echo $s['page_name']; ?>][description]" class="form-control rounded-3" rows="1"><?php echo htmlspecialchars($s['meta_description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" name="seo[<?php echo $s['page_name']; ?>][keywords]" class="form-control rounded-3" value="<?php echo htmlspecialchars($s['meta_keywords'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="col-12">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Save Changes</h5>
                        <p class="mb-0 opacity-75">Apply these SEO settings to all pages</p>
                    </div>
                    <button type="submit" name="save_seo" class="btn btn-light btn-lg rounded-pill px-5 fw-bold shadow">
                        <i class="bi bi-save me-2 text-primary"></i> Save All Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
