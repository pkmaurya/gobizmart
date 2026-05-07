<?php 
require_once __DIR__ . '/header.php'; 
?>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable_inline {
        min-height: 300px;
    }
</style>
<?php

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle Actions (Approve/Reject/Delete)
if ($id && in_array($action, ['approve', 'reject', 'delete'])) {
    // Validate CSRF token from GET
    if (!isset($_GET['csrf_token']) || !validateCsrfToken($_GET['csrf_token'])) {
        setFlash('danger', 'Security token mismatch. Action denied.');
        redirect('businesses.php');
    }
    
    if ($action == 'approve') {
        $stmt = $pdo->prepare("UPDATE businesses SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
        logAdminAction('Business Approved', "Business ID: $id", $pdo);
        setFlash('success', 'Business approved successfully.');

        // Mailer Notification
        $ownerStmt = $pdo->prepare("SELECT b.name, u.email FROM businesses b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
        $ownerStmt->execute([$id]);
        $ownerInfo = $ownerStmt->fetch();
        if ($ownerInfo) {
            require_once __DIR__ . '/../includes/mailer.php';
            notifyUserApproval($ownerInfo['email'], $ownerInfo['name']);
        }

    } elseif ($action == 'reject') {
        $stmt = $pdo->prepare("UPDATE businesses SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
        logAdminAction('Business Rejected', "Business ID: $id", $pdo);
        setFlash('warning', 'Business rejected.');

        // Mailer Notification
        $ownerStmt = $pdo->prepare("SELECT b.name, u.email FROM businesses b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
        $ownerStmt->execute([$id]);
        $ownerInfo = $ownerStmt->fetch();
        if ($ownerInfo) {
            require_once __DIR__ . '/../includes/mailer.php';
            notifyUserRejection($ownerInfo['email'], $ownerInfo['name']);
        }

    } elseif ($action == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM businesses WHERE id = ?");
        $stmt->execute([$id]);
        logAdminAction('Business Deleted', "Business ID: $id", $pdo);
        setFlash('danger', 'Business deleted permanently.');
    }
    redirect('businesses.php');
}

// Handle Create/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($action == 'edit' && $id) || $action == 'add') {
        $name = sanitize($_POST['name']);
        $tagline = sanitize($_POST['tagline'] ?? '');
        $description = $_POST['description'];
        $phone = sanitize($_POST['phone']);
        $email = sanitize($_POST['email']);
        $category_id = $_POST['category_id'];
        $country = sanitize($_POST['country'] ?? '');
        $state = sanitize($_POST['state'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        $zip_code = sanitize($_POST['zip_code'] ?? '');
        $lat = sanitize($_POST['lat'] ?? '');
        $lng = sanitize($_POST['lng'] ?? '');
        $whatsapp = sanitize($_POST['whatsapp'] ?? '');
        $trust_score = sanitize($_POST['trust_score'] ?? '');
        $seo_title = sanitize($_POST['seo_title'] ?? '');
        $seo_description = sanitize($_POST['seo_description'] ?? '');
        $seo_keywords = sanitize($_POST['seo_keywords'] ?? '');
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_verified = isset($_POST['is_verified']) ? 1 : 0;
        $status = $_POST['status'] ?? 'pending';
        $user_id = $_POST['user_id'] ?? 1; // Default to admin if no owner selected

        // Handle Logo Upload
        $logo_name = $_POST['current_logo'] ?? null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['logo']['tmp_name'];
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $new_logo_name = 'logo_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($tmp_name, __DIR__ . '/../uploads/logos/' . $new_logo_name)) {
                $logo_name = $new_logo_name;
            }
        }

        // Handle Banner Upload
        $banner_name = $_POST['current_banner'] ?? null;
        if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['banner']['tmp_name'];
            $ext = pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION);
            $new_banner_name = 'banner_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($tmp_name, __DIR__ . '/../uploads/banners/' . $new_banner_name)) {
                $banner_name = $new_banner_name;
            }
        }

        if ($action == 'edit') {
            $stmt = $pdo->prepare("UPDATE businesses SET name = ?, tagline = ?, description = ?, phone = ?, email = ?, category_id = ?, country = ?, state = ?, city = ?, zip_code = ?, lat = ?, lng = ?, seo_title = ?, seo_description = ?, seo_keywords = ?, logo = ?, banner = ?, whatsapp = ?, trust_score = ?, is_featured = ?, is_verified = ?, status = ?, user_id = ? WHERE id = ?");
            $stmt->execute([$name, $tagline, $description, $phone, $email, $category_id, $country, $state, $city, $zip_code, $lat, $lng, $seo_title, $seo_description, $seo_keywords, $logo_name, $banner_name, $whatsapp, $trust_score, $is_featured, $is_verified, $status, $user_id, $id]);
            logAdminAction('Business Updated', "Business ID: $id ($name)", $pdo);
            setFlash('success', 'Business updated successfully.');
        } else {
            $slug = createSlug($name, 'businesses', $pdo);
            $stmt = $pdo->prepare("INSERT INTO businesses (name, slug, tagline, description, phone, email, category_id, country, state, city, zip_code, lat, lng, seo_title, seo_description, seo_keywords, logo, banner, whatsapp, trust_score, is_featured, is_verified, status, user_id, plan_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$name, $slug, $tagline, $description, $phone, $email, $category_id, $country, $state, $city, $zip_code, $lat, $lng, $seo_title, $seo_description, $seo_keywords, $logo_name, $banner_name, $whatsapp, $trust_score, $is_featured, $is_verified, $status, $user_id]);
            logAdminAction('Business Created', "Name: $name", $pdo);
            setFlash('success', 'Business created successfully.');
        }
        redirect('businesses.php');
    }
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch Businesses with Pagination
$status_filter = $_GET['status'] ?? 'all';
$base_query = "FROM businesses b 
               JOIN users u ON b.user_id = u.id 
               JOIN categories c ON b.category_id = c.id";

$where = "";
$params = [];
if ($status_filter != 'all') {
    $where = " WHERE b.status = :status";
    $params['status'] = $status_filter;
}

// Count total
$count_stmt = $pdo->prepare("SELECT COUNT(*) " . $base_query . $where);
$count_stmt->execute($params);
$total_items = $count_stmt->fetchColumn();
$total_pages = ceil($total_items / $limit);

// Fetch items
$query = "SELECT b.*, u.username as owner_name, c.name as category_name " . $base_query . $where . " ORDER BY b.created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$businesses = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manage Businesses</h3>
    <div class="btn-group shadow-sm">
        <a href="businesses.php?status=all" class="btn btn-outline-secondary <?php echo $status_filter == 'all' ? 'active' : ''; ?>">All</a>
        <a href="businesses.php?status=pending" class="btn btn-outline-secondary <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">Pending</a>
        <a href="businesses.php?status=approved" class="btn btn-outline-secondary <?php echo $status_filter == 'approved' ? 'active' : ''; ?>">Approved</a>
    </div>
    <a href="businesses.php?action=add" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Add New Business
    </a>
</div>

<?php if(($action == 'edit' && $id) || $action == 'add'): 
    if ($id) {
        $stmt = $pdo->prepare("SELECT * FROM businesses WHERE id = ?");
        $stmt->execute([$id]);
        $biz = $stmt->fetch();
    } else {
        $biz = [
            'name' => '', 'tagline' => '', 'category_id' => '', 'phone' => '', 'email' => '',
            'country' => '', 'state' => '', 'city' => '', 'zip_code' => '', 'logo' => '', 'banner' => '',
            'description' => '', 'seo_title' => '', 'seo_description' => '', 'seo_keywords' => '',
            'whatsapp' => '', 'trust_score' => 'A+ Professional', 'status' => 'pending', 'is_featured' => 0, 'user_id' => 1
        ];
    }
    
    if ($action == 'edit' && !$biz) {
        setFlash('danger', 'Business not found.');
        redirect('businesses.php');
    }
    
    $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
    $users = $pdo->query("SELECT id, username FROM users")->fetchAll();
?>
    <div class="card p-4 p-md-5 bg-white border-0 rounded-4 shadow-sm">
        <h4 class="fw-bold mb-4"><?php echo $id ? 'Edit Business: '.htmlspecialchars($biz['name']) : 'Add New Business'; ?></h4>
        <form action="businesses.php?action=<?php echo $action; ?>&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="current_logo" value="<?php echo $biz['logo']; ?>">
            <input type="hidden" name="current_banner" value="<?php echo $biz['banner']; ?>">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Business Name</label>
                    <input type="text" name="name" class="form-control rounded-pill px-4" value="<?php echo $biz['name']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Business Tagline</label>
                    <input type="text" name="tagline" class="form-control rounded-pill px-4" value="<?php echo $biz['tagline'] ?? ''; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category_id" class="form-select rounded-pill px-4">
                        <option value="">Select Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $biz['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Phone</label>
                    <input type="text" name="phone" class="form-control rounded-pill px-4" value="<?php echo $biz['phone']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control rounded-pill px-4" value="<?php echo $biz['email']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">WhatsApp Number</label>
                    <input type="text" name="whatsapp" class="form-control rounded-pill px-4" value="<?php echo $biz['whatsapp'] ?? ''; ?>" placeholder="e.g. +91 9876543210">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Trust Score</label>
                    <select name="trust_score" class="form-select rounded-pill px-4">
                        <option value="A+ Professional" <?php echo ($biz['trust_score'] ?? '') == 'A+ Professional' ? 'selected' : ''; ?>>A+ Professional</option>
                        <option value="Verified Expert" <?php echo ($biz['trust_score'] ?? '') == 'Verified Expert' ? 'selected' : ''; ?>>Verified Expert</option>
                        <option value="Top Rated" <?php echo ($biz['trust_score'] ?? '') == 'Top Rated' ? 'selected' : ''; ?>>Top Rated</option>
                        <option value="Trustworthy" <?php echo ($biz['trust_score'] ?? '') == 'Trustworthy' ? 'selected' : ''; ?>>Trustworthy</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Owner (User)</label>
                    <select name="user_id" class="form-select rounded-pill px-4">
                        <?php foreach($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>" <?php echo $biz['user_id'] == $user['id'] ? 'selected' : ''; ?>><?php echo $user['username']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Country</label>
                    <input type="text" name="country" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['country'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">State</label>
                    <input type="text" name="state" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['state'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">City</label>
                    <input type="text" name="city" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['city'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Zip Code</label>
                    <input type="text" name="zip_code" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['zip_code'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Latitude</label>
                    <input type="text" name="lat" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['lat'] ?? ''); ?>" placeholder="e.g. 28.6139">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Longitude</label>
                    <input type="text" name="lng" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['lng'] ?? ''); ?>" placeholder="e.g. 77.2090">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select rounded-pill px-4">
                        <option value="pending" <?php echo $biz['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?php echo $biz['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="rejected" <?php echo $biz['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3 d-flex align-items-center pt-4 gap-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?php echo ($biz['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-bold" for="is_featured">Featured Listing</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_verified" id="is_verified" <?php echo ($biz['is_verified'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-bold text-primary" for="is_verified"><i class="bi bi-patch-check-fill me-1"></i> Verified Badge</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Business Logo</label>
                    <div class="d-flex align-items-center gap-3">
                        <?php if($biz['logo']): ?>
                            <img src="<?php echo APP_URL.'/uploads/logos/'.$biz['logo']; ?>" width="50" height="50" class="rounded border">
                        <?php endif; ?>
                        <input type="file" name="logo" class="form-control rounded-pill">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Business Banner</label>
                    <div class="d-flex align-items-center gap-3">
                        <?php if($biz['banner']): ?>
                            <img src="<?php echo APP_URL.'/uploads/banners/'.$biz['banner']; ?>" width="100" height="50" class="rounded border" style="object-fit:cover;">
                        <?php endif; ?>
                        <input type="file" name="banner" class="form-control rounded-pill">
                    </div>
                </div>
                <div class="col-12 mb-4">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" id="description" class="form-control rounded-4 px-4" rows="10"><?php echo $biz['description']; ?></textarea>
                </div>
                <div class="col-12 mb-4">
                    <hr>
                    <h5 class="fw-bold mb-3">SEO Settings</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">SEO Title</label>
                            <input type="text" name="seo_title" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['seo_title'] ?? ''); ?>" placeholder="Default: Business Name | Site Title">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">SEO Description</label>
                            <textarea name="seo_description" class="form-control rounded-4 px-4" rows="1" placeholder="Default: First 160 chars of description"><?php echo htmlspecialchars($biz['seo_description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">SEO Keywords</label>
                            <input type="text" name="seo_keywords" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($biz['seo_keywords'] ?? ''); ?>" placeholder="e.g. business, services, location">
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <a href="businesses.php" class="btn btn-light rounded-pill px-4 me-2">Cancel</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm"><?php echo $id ? 'Update Business' : 'Create Business'; ?></button>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="card p-4 bg-white shadow-sm border-0 rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 border-0 py-3 text-muted small text-uppercase fw-bold">Business</th>
                        <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Category</th>
                        <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Owner</th>
                        <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Status</th>
                        <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Featured</th>
                        <th class="text-end pe-4 border-0 py-3 text-muted small text-uppercase fw-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($businesses)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No businesses found.</td></tr>
                    <?php else: ?>
                        <?php foreach($businesses as $biz): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 position-relative">
                                            <img src="<?php echo $biz['logo'] ? APP_URL.'/uploads/logos/'.$biz['logo'] : 'https://placehold.co/40x40?text='.substr($biz['name'],0,1); ?>" class="rounded-circle shadow-sm" width="45" height="45" style="object-fit: cover;">
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold"><?php echo $biz['name']; ?></h6>
                                            <small class="text-muted d-block" style="font-size: 0.75rem;">Created: <?php echo date('M d, Y', strtotime($biz['created_at'])); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-dark fw-semibold small"><?php echo $biz['category_name']; ?></span></td>
                                <td><span class="text-secondary small"><?php echo $biz['owner_name']; ?></span></td>
                                <td>
                                    <?php if($biz['status'] == 'approved'): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Approved</span>
                                    <?php elseif($biz['status'] == 'pending'): ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">Pending</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($biz['is_featured']): ?>
                                        <span class="badge bg-primary">Featured</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-light border">
                                        <a href="businesses.php?action=edit&id=<?php echo $biz['id']; ?>" class="btn btn-sm btn-white border-0 px-3" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <?php if($biz['status'] == 'pending' || $biz['status'] == 'rejected'): ?>
                                            <a href="businesses.php?action=approve&id=<?php echo $biz['id']; ?>&csrf_token=<?php echo generateCsrfToken(); ?>" class="btn btn-sm btn-white border-0 text-success px-3" title="Approve"><i class="bi bi-check-lg"></i></a>
                                        <?php endif; ?>
                                        <?php if($biz['status'] == 'approved' || $biz['status'] == 'pending'): ?>
                                            <a href="businesses.php?action=reject&id=<?php echo $biz['id']; ?>&csrf_token=<?php echo generateCsrfToken(); ?>" class="btn btn-sm btn-white border-0 text-warning px-3" title="Reject"><i class="bi bi-x-lg"></i></a>
                                        <?php endif; ?>
                                        <a href="businesses.php?action=delete&id=<?php echo $biz['id']; ?>&csrf_token=<?php echo generateCsrfToken(); ?>" class="btn btn-sm btn-white border-0 text-danger px-3" onclick="return confirm('Permanently delete this business?')" title="Delete"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php 
        $url_pattern = "businesses.php?status=$status_filter&page={page}";
        echo renderPagination($total_pages, $page, $url_pattern); 
        ?>
    </div>
<?php endif; ?>

<script>
    if(document.querySelector('#description')) {
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    }
</script>
<?php require_once __DIR__ . '/footer.php'; ?>
