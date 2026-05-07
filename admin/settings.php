<?php 
require_once __DIR__ . '/header.php'; 

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    // Standard settings update
    if (isset($_POST['settings'])) {
        foreach ($_POST['settings'] as $key => $value) {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$value, $key]);
        }
    }

    // Handle Logo Upload
    if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] == 0) {
        $ext = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['site_logo']['tmp_name'], __DIR__ . '/../uploads/site/' . $filename)) {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_logo'");
            $stmt->execute([$filename]);
        }
    }

    // Handle Favicon Upload
    if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] == 0) {
        $ext = pathinfo($_FILES['site_favicon']['name'], PATHINFO_EXTENSION);
        $filename = 'favicon_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['site_favicon']['tmp_name'], __DIR__ . '/../uploads/site/' . $filename)) {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_favicon'");
            $stmt->execute([$filename]);
        }
    }

    logAdminAction('Site Settings Updated', 'Updated branding and configurations', $pdo);
    setFlash('success', 'Site settings updated successfully.');
    redirect('settings.php');
}

// Fetch Settings
$settings_raw = $pdo->query("SELECT * FROM settings")->fetchAll();
$settings = [];
foreach ($settings_raw as $s) {
    $settings[$s['setting_key']] = $s['setting_value'];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Site Settings</h3>
</div>

<form action="settings.php" method="POST" enctype="multipart/form-data" class="row g-4">
    <div class="col-lg-8">
        <!-- Branding & Appearance -->
        <div class="card p-4 mb-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-palette text-primary me-2"></i> Branding & Appearance
            </h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Site Logo</label>
                    <div class="mb-3 p-3 border rounded-3 text-center bg-light">
                        <?php if(!empty($settings['site_logo'])): ?>
                            <img src="<?php echo APP_URL; ?>/uploads/site/<?php echo $settings['site_logo']; ?>" class="img-fluid mb-2" style="max-height: 50px;">
                        <?php else: ?>
                            <div class="text-muted small py-2">No logo uploaded</div>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="site_logo" class="form-control rounded-3" accept="image/*">
                    <small class="text-muted">Recommended size: 200x50px (PNG/WebP)</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Site Favicon</label>
                    <div class="mb-3 p-3 border rounded-3 text-center bg-light">
                        <?php if(!empty($settings['site_favicon'])): ?>
                            <img src="<?php echo APP_URL; ?>/uploads/site/<?php echo $settings['site_favicon']; ?>" class="img-fluid mb-2" style="max-height: 32px;">
                        <?php else: ?>
                            <div class="text-muted small py-2">No favicon uploaded</div>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="site_favicon" class="form-control rounded-3" accept="image/*">
                    <small class="text-muted">Recommended size: 32x32px (ICO/PNG)</small>
                </div>
            </div>
        </div>

        <!-- SEO Settings -->
        <div class="card p-4 mb-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-search text-primary me-2"></i> SEO & Meta Configuration
            </h5>
            <div class="mb-3">
                <label class="form-label fw-semibold">Global Site Title</label>
                <input type="text" name="settings[site_title]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Meta Description</label>
                <textarea name="settings[site_description]" class="form-control rounded-3" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
            </div>
            <div class="mb-0">
                <label class="form-label fw-semibold">Meta Keywords</label>
                <input type="text" name="settings[site_keywords]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['site_keywords'] ?? ''); ?>">
            </div>
        </div>

        <!-- Custom Code -->
        <div class="card p-4 mb-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-code-slash text-primary me-2"></i> Header & Footer Scripts
            </h5>
            <div class="mb-3">
                <label class="form-label fw-semibold">Header Scripts (Google Analytics, Pixels, etc.)</label>
                <textarea name="settings[header_scripts]" class="form-control font-monospace rounded-3" rows="4" placeholder="<script>...</script>"><?php echo htmlspecialchars($settings['header_scripts'] ?? ''); ?></textarea>
            </div>
            <div class="mb-0">
                <label class="form-label fw-semibold">Footer Scripts</label>
                <textarea name="settings[footer_scripts]" class="form-control font-monospace rounded-3" rows="4" placeholder="<script>...</script>"><?php echo htmlspecialchars($settings['footer_scripts'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- General & Contact -->
        <div class="card p-4 mb-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-info-circle text-primary me-2"></i> General Info
            </h5>
            <div class="mb-3">
                <label class="form-label fw-semibold">Contact Email</label>
                <input type="email" name="settings[contact_email]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
            </div>
            <div class="mb-0">
                <label class="form-label fw-semibold">Footer Copyright Text</label>
                <input type="text" name="settings[footer_text]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?>">
            </div>
        </div>

        <!-- Social Media -->
        <div class="card p-4 mb-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-share text-primary me-2"></i> Social Presence
            </h5>
            <div class="mb-3">
                <label class="form-label fw-semibold">Facebook URL</label>
                <input type="text" name="settings[facebook_url]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Twitter URL</label>
                <input type="text" name="settings[twitter_url]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>">
            </div>
            <div class="mb-0">
                <label class="form-label fw-semibold">LinkedIn URL</label>
                <input type="text" name="settings[linkedin_url]" class="form-control rounded-3" value="<?php echo htmlspecialchars($settings['linkedin_url'] ?? ''); ?>">
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" name="save_settings" class="btn btn-premium py-3 shadow-sm">
                <i class="bi bi-save me-2"></i> Save Changes
            </button>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
