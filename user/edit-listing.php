<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to edit your listing.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];
$listing_id = $_GET['id'] ?? null;

if (!$listing_id) {
    redirect('listings.php');
}

// Fetch existing listing data
$stmt = $pdo->prepare("SELECT * FROM businesses WHERE id = ? AND user_id = ?");
$stmt->execute([$listing_id, $user_id]);
$biz = $stmt->fetch();

if (!$biz) {
    setFlash('danger', 'Listing not found or access denied.');
    redirect('listings.php');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$plans = $pdo->query("SELECT * FROM plans ORDER BY price ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $tagline = sanitize($_POST['tagline'] ?? '');
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $phone = sanitize($_POST['phone']);
    $whatsapp = sanitize($_POST['whatsapp'] ?? '');
    $email = sanitize($_POST['email']);
    $website = sanitize($_POST['website']);
    $address = sanitize($_POST['address']);
    $country = sanitize($_POST['country'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $zip_code = sanitize($_POST['zip_code'] ?? '');
    $plan_id = $_POST['plan_id'] ?? 1;
    $personal_website = sanitize($_POST['personal_website'] ?? '');
    $timezone = sanitize($_POST['timezone'] ?? 'UTC');

    // Operational Hours
    $hours = $_POST['hours'] ?? [];
    $formatted_hours = [];
    foreach ($hours as $day => $data) {
        if (isset($data['is_24h'])) {
            $formatted_hours[$day] = '24hours';
        } elseif (isset($data['closed'])) {
            $formatted_hours[$day] = 'closed';
        } else {
            $formatted_hours[$day] = [
                'open' => sanitize($data['open'] ?? '09:00'),
                'close' => sanitize($data['close'] ?? '18:00')
            ];
        }
    }
    $business_hours_json = json_encode($formatted_hours);

    // Premium fields restriction
    if ($plan_id > 1) {
        $video_url = sanitize($_POST['video_url'] ?? '');
        $seo_title = sanitize($_POST['seo_title'] ?? '');
        $seo_description = sanitize($_POST['seo_description'] ?? '');
        
        $social_links = [
            'facebook' => sanitize($_POST['facebook'] ?? ''),
            'twitter' => sanitize($_POST['twitter'] ?? ''),
            'linkedin' => sanitize($_POST['linkedin'] ?? ''),
            'instagram' => sanitize($_POST['instagram'] ?? '')
        ];
        $social_links_json = json_encode(array_filter($social_links));
    } else {
        $email = null;
        $website = null;
        $video_url = null;
        $seo_title = null;
        $seo_description = null;
        $social_links_json = null;
    }

    $errors = [];

    // Basic validation
    if (empty($name) || empty($category_id) || empty($description)) {
        $errors[] = "Name, category, and description are required.";
    }

    // Validate CSRF
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $errors[] = "Security token mismatch. Please try again.";
    }

    // Handle Logo Upload
    $logo_name = $biz['logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['logo']['tmp_name'];
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $new_logo_name = 'logo_' . time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($tmp_name, __DIR__ . '/../uploads/logos/' . $new_logo_name)) {
            // Delete old logo if exists
            if ($logo_name && file_exists(__DIR__ . '/../uploads/logos/' . $logo_name)) {
                unlink(__DIR__ . '/../uploads/logos/' . $logo_name);
            }
            $logo_name = $new_logo_name;
        }
    }

    // Handle Banner Upload
    $banner_name = $biz['banner'];
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['banner']['tmp_name'];
        $ext = pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION);
        $new_banner_name = 'banner_' . time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($tmp_name, __DIR__ . '/../uploads/banners/' . $new_banner_name)) {
            // Delete old banner if exists
            if ($banner_name && file_exists(__DIR__ . '/../uploads/banners/' . $banner_name)) {
                unlink(__DIR__ . '/../uploads/banners/' . $banner_name);
            }
            $banner_name = $new_banner_name;
        }
    }

    if (empty($errors)) {
        try {
            $full_phone = sanitize($_POST['full_phone'] ?? $phone);
            
            // Only update slug if name changed significantly (to avoid breaking links unnecessarily)
            $slug_update = "";
            $new_status = ($biz['status'] === 'approved') ? 'approved' : 'pending';
            $params = [$name, $tagline, $category_id, $description, $full_phone, $whatsapp, $email, $website, $personal_website, $address, $country, $state, $city, $zip_code, $plan_id, $video_url, $seo_title, $seo_description, $social_links_json, $business_hours_json, $timezone, $logo_name, $banner_name, $new_status, $listing_id, $user_id];
            
            if ($name !== $biz['name']) {
                $new_slug = slugify($name);
                $slug_update = ", slug = ?";
                // Insert $new_slug at position 1
                array_splice($params, 1, 0, [$new_slug]);
            }

            $stmt = $pdo->prepare("UPDATE businesses SET 
                                    name = ? {$slug_update}, 
                                    tagline = ?,
                                    category_id = ?, 
                                    description = ?, 
                                    phone = ?, 
                                    whatsapp = ?,
                                    email = ?, 
                                    website = ?, 
                                    personal_website = ?,
                                    address = ?, 
                                    country = ?, 
                                    state = ?, 
                                    city = ?, 
                                    zip_code = ?, 
                                    plan_id = ?,
                                    video_url = ?,
                                    seo_title = ?,
                                    seo_description = ?,
                                    social_links = ?,
                                    business_hours = ?,
                                    timezone = ?,
                                    logo = ?,
                                    banner = ?,
                                    status = ?
                                   WHERE id = ? AND user_id = ?");
            
            $stmt->execute($params);

            // Handle Multiple Locations
            $pdo->prepare("DELETE FROM business_locations WHERE business_id = ?")->execute([$listing_id]);
            if (isset($_POST['locations']) && is_array($_POST['locations'])) {
                $stmt_loc = $pdo->prepare("INSERT INTO business_locations (business_id, location_type, address, city, state, country, zip_code, phone, email, is_primary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                foreach ($_POST['locations'] as $index => $loc) {
                    $l_type = sanitize($loc['type'] ?? 'Branch');
                    $l_address = sanitize($loc['address'] ?? '');
                    $l_city = sanitize($loc['city'] ?? '');
                    $l_state = sanitize($loc['state'] ?? '');
                    $l_country = sanitize($loc['country'] ?? '');
                    $l_zip = sanitize($loc['zip_code'] ?? '');
                    $l_phone = sanitize($loc['phone'] ?? '');
                    $l_email = sanitize($loc['email'] ?? '');
                    $is_primary = ($index === 0) ? 1 : 0;
                    
                    if ($l_address) {
                        $stmt_loc->execute([$listing_id, $l_type, $l_address, $l_city, $l_state, $l_country, $l_zip, $l_phone, $l_email, $is_primary]);
                    }
                }
            }
            
            // Handle Gallery Deletion
            if (isset($_POST['delete_gallery'])) {
                foreach ($_POST['delete_gallery'] as $del_img_id) {
                    $stmt_del = $pdo->prepare("SELECT image FROM business_gallery WHERE id = ? AND business_id = ?");
                    $stmt_del->execute([$del_img_id, $listing_id]);
                    $img = $stmt_del->fetch();
                    if ($img) {
                        $path = __DIR__ . '/../uploads/gallery/' . $img['image'];
                        if (file_exists($path)) unlink($path);
                        $pdo->prepare("DELETE FROM business_gallery WHERE id = ?")->execute([$del_img_id]);
                    }
                }
            }

            // Handle Gallery Upload for Premium/Business
            if ($plan_id > 1 && isset($_FILES['gallery'])) {
                $total_files = count($_FILES['gallery']['name']);
                for ($i = 0; $i < $total_files; $i++) {
                    if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                        $tmp_name = $_FILES['gallery']['tmp_name'][$i];
                        $ext = pathinfo($_FILES['gallery']['name'][$i], PATHINFO_EXTENSION);
                        $gallery_name = 'gallery_' . $listing_id . '_' . time() . '_' . uniqid() . '.' . $ext;
                        if (move_uploaded_file($tmp_name, __DIR__ . '/../uploads/gallery/' . $gallery_name)) {
                            $stmt_gal_ins = $pdo->prepare("INSERT INTO business_gallery (business_id, image) VALUES (?, ?)");
                            $stmt_gal_ins->execute([$listing_id, $gallery_name]);
                        }
                    }
                }
            }

            // Handle Services
            $pdo->prepare("DELETE FROM business_services WHERE business_id = ?")->execute([$listing_id]);
            if (isset($_POST['services']) && is_array($_POST['services'])) {
                $stmt_svc = $pdo->prepare("INSERT INTO business_services (business_id, service_name, sub_services) VALUES (?, ?, ?)");
                foreach ($_POST['services'] as $svc) {
                    $name = sanitize($svc['name'] ?? '');
                    $subs = sanitize($svc['sub_services'] ?? '');
                    if ($name) {
                        $stmt_svc->execute([$listing_id, $name, $subs]);
                    }
                }
            }

            // Handle Price List
            $pdo->prepare("DELETE FROM business_prices WHERE business_id = ?")->execute([$listing_id]);
            if (isset($_POST['prices']) && is_array($_POST['prices'])) {
                $stmt_prc = $pdo->prepare("INSERT INTO business_prices (business_id, title, description, price, unit) VALUES (?, ?, ?, ?, ?)");
                foreach ($_POST['prices'] as $prc) {
                    $title = sanitize($prc['title'] ?? '');
                    $desc = sanitize($prc['description'] ?? '');
                    $price = sanitize($prc['price'] ?? '');
                    $unit = sanitize($prc['unit'] ?? '');
                    if ($title) {
                        $stmt_prc->execute([$listing_id, $title, $desc, $price, $unit]);
                    }
                }
            }

            $success_msg = ($new_status === 'approved') ? 'Listing updated successfully!' : 'Listing updated successfully! It will be reviewed by admin.';
            setFlash('success', $success_msg);
            redirect('listings.php');
        } catch (PDOException $e) {
            $errors[] = "Error: " . $e->getMessage();
        }
    }
}

// Fetch Gallery Images
$stmt_gal = $pdo->prepare("SELECT * FROM business_gallery WHERE business_id = ?");
$stmt_gal->execute([$listing_id]);
$gallery_images = $stmt_gal->fetchAll();

// Fetch FAQs
$stmt_faq_list = $pdo->prepare("SELECT * FROM business_faqs WHERE business_id = ? ORDER BY id ASC");
$stmt_faq_list->execute([$listing_id]);
$faqs = $stmt_faq_list->fetchAll();

// Fetch Services
$stmt_svc_list = $pdo->prepare("SELECT * FROM business_services WHERE business_id = ? ORDER BY id ASC");
$stmt_svc_list->execute([$listing_id]);
$services = $stmt_svc_list->fetchAll();

// Fetch Price List
$stmt_prc_list = $pdo->prepare("SELECT * FROM business_prices WHERE business_id = ? ORDER BY id ASC");
$stmt_prc_list->execute([$listing_id]);
$prices = $stmt_prc_list->fetchAll();

// Fetch Locations
$stmt_loc_list = $pdo->prepare("SELECT * FROM business_locations WHERE business_id = ? ORDER BY id ASC");
$stmt_loc_list->execute([$listing_id]);
$locations = $stmt_loc_list->fetchAll();
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <?php require_once __DIR__ . '/sidebar.php'; ?>
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold mb-0"><i class="bi bi-pencil-square me-3 text-primary"></i>Edit Business</h2>
                        <a href="listings.php" class="btn btn-light rounded-pill px-4">Back to Portfolio</a>
                    </div>
                    <hr class="mb-5">

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): echo "<li>$error</li>"; endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="edit-listing.php?id=<?php echo $listing_id; ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <div class="row g-4">
                            <!-- Basic Info -->
                            <div class="col-md-12">
                                <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Basic Information</h5>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Business Name *</label>
                                <input type="text" name="name" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Business Tagline</label>
                                <input type="text" name="tagline" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['tagline'] ?? ''); ?>" placeholder="e.g. Innovating the future">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Category *</label>
                                <select name="category_id" class="form-select rounded-3" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $biz['category_id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Description *</label>
                                <textarea name="description" id="description" class="form-control rounded-3" rows="8"><?php echo htmlspecialchars($biz['description']); ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Business Logo</label>
                                <?php if($biz['logo']): ?>
                                    <div class="mb-2">
                                        <img src="<?php echo APP_URL.'/uploads/logos/'.$biz['logo']; ?>" class="rounded-3 shadow-sm" width="60" height="60" style="object-fit:cover;">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="logo" class="form-control rounded-3">
                                <small class="text-muted">Max 2MB. Square (1:1)</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Business Banner <span class="badge bg-success ms-1">Free</span></label>
                                <?php if($biz['banner']): ?>
                                    <div class="mb-2">
                                        <img src="<?php echo APP_URL.'/uploads/banners/'.$biz['banner']; ?>" class="rounded-3 shadow-sm" width="100" height="60" style="object-fit:cover;">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="banner" class="form-control rounded-3">
                                <small class="text-muted">Max 3MB. Landscape (16:9)</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Image Gallery <span class="badge bg-warning text-dark ms-2">Premium Feature</span></label>
                                <?php if($biz['plan_id'] > 1): ?>
                                    <?php if(!empty($gallery_images)): ?>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <?php foreach($gallery_images as $img): ?>
                                                <div class="position-relative">
                                                    <img src="<?php echo APP_URL.'/uploads/gallery/'.$img['image']; ?>" class="rounded-3 shadow-sm border" width="60" height="60" style="object-fit:cover;">
                                                    <div class="form-check position-absolute top-0 end-0 bg-white rounded-circle p-0" style="margin-top:-5px; margin-right:-5px;">
                                                        <input class="form-check-input m-0" type="checkbox" name="delete_gallery[]" value="<?php echo $img['id']; ?>" style="width: 20px; height: 20px; cursor: pointer;">
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <small class="text-danger d-block mb-2 small"><i class="bi bi-info-circle"></i> Check box to delete image.</small>
                                    <?php endif; ?>
                                    <input type="file" name="gallery[]" id="galleryInput" class="form-control rounded-3" multiple accept="image/*">
                                    <div id="galleryPreview" class="row g-2 mt-2"></div>
                                <?php else: ?>
                                    <div class="alert alert-warning py-2 mb-0 border-warning-subtle text-dark small rounded-3">
                                        <i class="bi bi-lock-fill text-warning me-1"></i> Upgrade to enable gallery.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Contact Info -->
                            <div class="col-md-12 mt-5">
                                <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Contact & Location</h5>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label d-block">Phone Number</label>
                                <input type="text" id="phone" class="form-control rounded-3 w-100" value="<?php echo htmlspecialchars($biz['phone']); ?>" required>
                                <input type="hidden" name="full_phone" id="full_phone" value="<?php echo htmlspecialchars($biz['phone']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">WhatsApp Number</label>
                                <input type="text" name="whatsapp" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['whatsapp'] ?? ''); ?>" placeholder="e.g. +919876543210">
                                <small class="text-muted">Include country code</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email Address <span class="badge bg-warning text-dark ms-1">Premium</span></label>
                                <input type="email" name="email" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['email']); ?>" placeholder="info@business.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Professional Website <span class="badge bg-warning text-dark ms-1">Premium</span></label>
                                <input type="url" name="website" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['website']); ?>" placeholder="https://company.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Personal Website / Portfolio <span class="badge bg-success ms-1">Free</span></label>
                                <input type="url" name="personal_website" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['personal_website'] ?? ''); ?>" placeholder="https://yourname.com">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Full Address</label>
                                <textarea name="address" class="form-control rounded-3" rows="2"><?php echo htmlspecialchars($biz['address']); ?></textarea>
                            </div>
                            
                            <!-- Static display for location as we can't easily pre-select in the Geodata JS without major changes -->
                            <div class="col-md-12">
                                <div class="alert alert-light border shadow-sm small">
                                    <i class="bi bi-info-circle me-2"></i> Current Location: 
                                    <strong><?php echo $biz['city'] . ', ' . $biz['state'] . ', ' . $biz['country']; ?></strong>
                                    <br>Use the selectors below only if you wish to change it.
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Country *</label>
                                <select name="country" id="countrySelect" class="form-select rounded-3">
                                    <option value="<?php echo $biz['country']; ?>"><?php echo $biz['country']; ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">State *</label>
                                <select name="state" id="stateSelect" class="form-select rounded-3">
                                    <option value="<?php echo $biz['state']; ?>"><?php echo $biz['state']; ?></option>
                                </select>
                            </div>
                             <div class="col-md-4">
                                <label class="form-label">City *</label>
                                <select name="city" id="citySelect" class="form-select rounded-3">
                                    <option value="<?php echo $biz['city']; ?>"><?php echo $biz['city']; ?></option>
                                </select>
                            </div>
                            <div class="col-md-4 mt-3">
                                <label class="form-label">Zip / Postal Code</label>
                                <input type="text" name="zip_code" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['zip_code']); ?>" placeholder="10001">
                            </div>
                            <div class="col-md-4 mt-3">
                                <label class="form-label">Business Timezone *</label>
                                <select name="timezone" class="form-select rounded-3" required>
                                    <?php 
                                    $timezones = DateTimeZone::listIdentifiers();
                                    foreach($timezones as $tz): ?>
                                        <option value="<?php echo $tz; ?>" <?php echo $tz == ($biz['timezone'] ?? 'Asia/Kolkata') ? 'selected' : ''; ?>><?php echo $tz; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                             <!-- Multiple Locations Section -->
                             <div class="col-md-12 mt-5">
                                 <div class="d-flex justify-content-between align-items-center mb-3 border-start border-4 border-dark ps-3">
                                     <h5 class="fw-bold mb-0">Additional Locations (Branches/HQ)</h5>
                                     <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3" onclick="addLocationRow()">
                                         <i class="bi bi-plus-lg me-1"></i> Add Location
                                     </button>
                                 </div>
                                 <div id="locations-container">
                                     <?php if(empty($locations)): ?>
                                         <div class="location-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                             <div class="row g-3">
                                                 <div class="col-md-2">
                                                     <label class="form-label small">Type</label>
                                                     <select name="locations[0][type]" class="form-select rounded-3 small">
                                                         <option value="Headquarters">Headquarters</option>
                                                         <option value="Branch" selected>Branch</option>
                                                     </select>
                                                 </div>
                                                 <div class="col-md-4">
                                                     <label class="form-label small">Full Address</label>
                                                     <input type="text" name="locations[0][address]" class="form-control rounded-3" placeholder="Address">
                                                 </div>
                                                 <div class="col-md-3">
                                                     <label class="form-label small">City</label>
                                                     <input type="text" name="locations[0][city]" class="form-control rounded-3" placeholder="City">
                                                 </div>
                                                 <div class="col-md-2">
                                                     <label class="form-label small">Phone</label>
                                                     <input type="text" name="locations[0][phone]" class="form-control rounded-3" placeholder="Phone">
                                                 </div>
                                                 <div class="col-md-1 d-flex align-items-end justify-content-center">
                                                     <button type="button" class="btn btn-link text-danger p-0 pb-2" onclick="removeLocationRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                 </div>
                                             </div>
                                         </div>
                                     <?php else: ?>
                                         <?php foreach($locations as $index => $loc): ?>
                                             <div class="location-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                                 <div class="row g-3">
                                                     <div class="col-md-2">
                                                         <label class="form-label small">Type</label>
                                                         <select name="locations[<?php echo $index; ?>][type]" class="form-select rounded-3 small">
                                                             <option value="Headquarters" <?php echo $loc['location_type'] == 'Headquarters' ? 'selected' : ''; ?>>Headquarters</option>
                                                             <option value="Branch" <?php echo $loc['location_type'] == 'Branch' ? 'selected' : ''; ?>>Branch</option>
                                                         </select>
                                                     </div>
                                                     <div class="col-md-4">
                                                         <label class="form-label small">Full Address</label>
                                                         <input type="text" name="locations[<?php echo $index; ?>][address]" class="form-control rounded-3" value="<?php echo htmlspecialchars($loc['address']); ?>">
                                                     </div>
                                                     <div class="col-md-3">
                                                         <label class="form-label small">City</label>
                                                         <input type="text" name="locations[<?php echo $index; ?>][city]" class="form-control rounded-3" value="<?php echo htmlspecialchars($loc['city']); ?>">
                                                     </div>
                                                     <div class="col-md-2">
                                                         <label class="form-label small">Phone</label>
                                                         <input type="text" name="locations[<?php echo $index; ?>][phone]" class="form-control rounded-3" value="<?php echo htmlspecialchars($loc['phone']); ?>">
                                                     </div>
                                                     <div class="col-md-1 d-flex align-items-end justify-content-center">
                                                         <button type="button" class="btn btn-link text-danger p-0 pb-2" onclick="removeLocationRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                     </div>
                                                 </div>
                                             </div>
                                         <?php endforeach; ?>
                                     <?php endif; ?>
                                 </div>
                                 <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Use this to list multiple branches or headquarters of your business.</small>
                             </div>

                            <!-- Operational Hours -->
                            <?php $saved_hours = json_decode($biz['business_hours'] ?? '{}', true); ?>
                            <div class="col-md-12 mt-5">
                                <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Operational Hours</h5>
                                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light bg-opacity-50">
                                    <?php 
                                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                    foreach($days as $day): 
                                        $d = strtolower($day);
                                        $is_closed = isset($saved_hours[$d]) && $saved_hours[$d] === 'closed';
                                        $open_time = (!$is_closed && isset($saved_hours[$d]['open'])) ? $saved_hours[$d]['open'] : '09:00';
                                        $close_time = (!$is_closed && isset($saved_hours[$d]['close'])) ? $saved_hours[$d]['close'] : '18:00';
                                    ?>
                                    <div class="row align-items-center mb-3 g-3">
                                        <div class="col-md-2">
                                            <span class="fw-bold text-dark"><?php echo $day; ?></span>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-clock"></i></span>
                                                <input type="time" name="hours[<?php echo $d; ?>][open]" class="form-control border-start-0 ps-0" value="<?php echo $open_time; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-clock-history"></i></span>
                                                <input type="time" name="hours[<?php echo $d; ?>][close]" class="form-control border-start-0 ps-0" value="<?php echo $close_time; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check form-switch">
                                                <?php $is_24h = isset($saved_hours[$d]) && $saved_hours[$d] === '24hours'; ?>
                                                <input class="form-check-input hour-24-toggle" type="checkbox" name="hours[<?php echo $d; ?>][is_24h]" id="is_24h_<?php echo $d; ?>" <?php echo $is_24h ? 'checked' : ''; ?>>
                                                <label class="form-check-label small" for="is_24h_<?php echo $d; ?>">24 Hours</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input hour-closed-toggle" type="checkbox" name="hours[<?php echo $d; ?>][closed]" id="closed_<?php echo $d; ?>" <?php echo $is_closed ? 'checked' : ''; ?>>
                                                <label class="form-check-label small" for="closed_<?php echo $d; ?>">Closed</label>
                                            </div>
                                        </div>

                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Premium Features Section -->
                            <?php $social = json_decode($biz['social_links'] ?? '{}', true); ?>
                            <div class="col-md-12 mt-5">
                                <h5 class="fw-bold mb-3 border-start border-4 border-warning ps-3">Premium Features <span class="badge bg-warning text-dark ms-2">Paid Plans Only</span></h5>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Promotional Video URL</label>
                                <input type="url" name="video_url" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['video_url'] ?? ''); ?>" placeholder="https://youtube.com/watch?v=...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SEO Title</label>
                                <input type="text" name="seo_title" class="form-control rounded-3" value="<?php echo htmlspecialchars($biz['seo_title'] ?? ''); ?>" placeholder="Custom Meta Title">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">SEO Description</label>
                                <textarea name="seo_description" class="form-control rounded-3" rows="2" placeholder="Custom Meta Description for Google Search..."><?php echo htmlspecialchars($biz['seo_description'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Facebook</label>
                                <input type="url" name="facebook" class="form-control rounded-3" value="<?php echo htmlspecialchars($social['facebook'] ?? ''); ?>" placeholder="https://facebook.com/...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Twitter</label>
                                <input type="url" name="twitter" class="form-control rounded-3" value="<?php echo htmlspecialchars($social['twitter'] ?? ''); ?>" placeholder="https://twitter.com/...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" name="linkedin" class="form-control rounded-3" value="<?php echo htmlspecialchars($social['linkedin'] ?? ''); ?>" placeholder="https://linkedin.com/...">
                            </div>
                             <div class="col-md-3">
                                 <label class="form-label">Instagram</label>
                                 <input type="url" name="instagram" class="form-control rounded-3" value="<?php echo htmlspecialchars($social['instagram'] ?? ''); ?>" placeholder="https://instagram.com/...">
                             </div>
 
                             <!-- FAQ Section -->
                             <div class="col-md-12 mt-5">
                                 <div class="d-flex justify-content-between align-items-center mb-3 border-start border-4 border-success ps-3">
                                     <h5 class="fw-bold mb-0">Frequently Asked Questions <span class="badge bg-success ms-2">Free</span></h5>
                                     <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="addFaqRow()">
                                         <i class="bi bi-plus-lg me-1"></i> Add FAQ
                                     </button>
                                 </div>
                                 <div id="faq-container">
                                     <?php if(empty($faqs)): ?>
                                         <div class="faq-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                             <div class="row g-3">
                                                 <div class="col-md-11">
                                                     <input type="text" name="faqs[0][question]" class="form-control rounded-3 mb-2" placeholder="Question (e.g. Do you offer home delivery?)">
                                                     <textarea name="faqs[0][answer]" class="form-control rounded-3" rows="2" placeholder="Answer (e.g. Yes, we provide free home delivery within 5km.)"></textarea>
                                                 </div>
                                                 <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                     <button type="button" class="btn btn-link text-danger p-0" onclick="removeFaqRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                 </div>
                                             </div>
                                         </div>
                                     <?php else: ?>
                                         <?php foreach($faqs as $index => $faq): ?>
                                             <div class="faq-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                                 <div class="row g-3">
                                                     <div class="col-md-11">
                                                         <input type="text" name="faqs[<?php echo $index; ?>][question]" class="form-control rounded-3 mb-2" value="<?php echo htmlspecialchars($faq['question']); ?>" placeholder="Question">
                                                         <textarea name="faqs[<?php echo $index; ?>][answer]" class="form-control rounded-3" rows="2" placeholder="Answer"><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                                                     </div>
                                                     <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                         <button type="button" class="btn btn-link text-danger p-0" onclick="removeFaqRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                     </div>
                                                 </div>
                                             </div>
                                         <?php endforeach; ?>
                                     <?php endif; ?>
                                 </div>
                                 <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Answer common questions to help customers decide faster.</small>
                             </div>

                             <!-- Services Section -->
                             <div class="col-md-12 mt-5">
                                 <div class="d-flex justify-content-between align-items-center mb-3 border-start border-4 border-info ps-3">
                                     <h5 class="fw-bold mb-0">Our Services <span class="badge bg-info ms-2">Featured</span></h5>
                                     <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3" onclick="addServiceRow()">
                                         <i class="bi bi-plus-lg me-1"></i> Add Service
                                     </button>
                                 </div>
                                 <div id="services-container">
                                     <?php if(empty($services)): ?>
                                         <div class="service-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                             <div class="row g-3">
                                                 <div class="col-md-11">
                                                     <input type="text" name="services[0][name]" class="form-control rounded-3 mb-2" placeholder="Service Name (e.g. Refrigerator Repair)">
                                                     <input type="text" name="services[0][sub_services]" class="form-control rounded-3" placeholder="Sub-services (comma separated, e.g. Single Door, Double Door)">
                                                 </div>
                                                 <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                     <button type="button" class="btn btn-link text-danger p-0" onclick="removeServiceRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                 </div>
                                             </div>
                                         </div>
                                     <?php else: ?>
                                         <?php foreach($services as $index => $svc): ?>
                                             <div class="service-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                                 <div class="row g-3">
                                                     <div class="col-md-11">
                                                         <input type="text" name="services[<?php echo $index; ?>][name]" class="form-control rounded-3 mb-2" value="<?php echo htmlspecialchars($svc['service_name']); ?>" placeholder="Service Name">
                                                         <input type="text" name="services[<?php echo $index; ?>][sub_services]" class="form-control rounded-3" value="<?php echo htmlspecialchars($svc['sub_services']); ?>" placeholder="Sub-services (comma separated)">
                                                     </div>
                                                     <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                         <button type="button" class="btn btn-link text-danger p-0" onclick="removeServiceRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                     </div>
                                                 </div>
                                             </div>
                                         <?php endforeach; ?>
                                     <?php endif; ?>
                                 </div>
                             </div>

                             <!-- Price List Section -->
                             <div class="col-md-12 mt-5">
                                 <div class="d-flex justify-content-between align-items-center mb-3 border-start border-4 border-primary ps-3">
                                     <h5 class="fw-bold mb-0">Price List <span class="badge bg-primary ms-2">Professional</span></h5>
                                     <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="addPriceRow()">
                                         <i class="bi bi-plus-lg me-1"></i> Add Price Item
                                     </button>
                                 </div>
                                 <div id="prices-container">
                                     <?php if(empty($prices)): ?>
                                         <div class="price-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                             <div class="row g-3">
                                                 <div class="col-md-6">
                                                     <input type="text" name="prices[0][title]" class="form-control rounded-3 mb-2" placeholder="Item/Service Title (e.g. AC Gas Refill)">
                                                     <textarea name="prices[0][description]" class="form-control rounded-3" rows="2" placeholder="Brief description..."></textarea>
                                                 </div>
                                                 <div class="col-md-3">
                                                     <label class="form-label small">Price (e.g. ₹ 2,500)</label>
                                                     <input type="text" name="prices[0][price]" class="form-control rounded-3" placeholder="2,500">
                                                 </div>
                                                 <div class="col-md-2">
                                                     <label class="form-label small">Unit (e.g. / visit)</label>
                                                     <input type="text" name="prices[0][unit]" class="form-control rounded-3" placeholder="/ visit">
                                                 </div>
                                                 <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                     <button type="button" class="btn btn-link text-danger p-0" onclick="removePriceRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                 </div>
                                             </div>
                                         </div>
                                     <?php else: ?>
                                         <?php foreach($prices as $index => $prc): ?>
                                             <div class="price-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25">
                                                 <div class="row g-3">
                                                     <div class="col-md-6">
                                                         <input type="text" name="prices[<?php echo $index; ?>][title]" class="form-control rounded-3 mb-2" value="<?php echo htmlspecialchars($prc['title']); ?>" placeholder="Item/Service Title">
                                                         <textarea name="prices[<?php echo $index; ?>][description]" class="form-control rounded-3" rows="2" placeholder="Brief description..."><?php echo htmlspecialchars($prc['description']); ?></textarea>
                                                     </div>
                                                     <div class="col-md-3">
                                                         <label class="form-label small">Price</label>
                                                         <input type="text" name="prices[<?php echo $index; ?>][price]" class="form-control rounded-3" value="<?php echo htmlspecialchars($prc['price']); ?>" placeholder="Price">
                                                     </div>
                                                     <div class="col-md-2">
                                                         <label class="form-label small">Unit</label>
                                                         <input type="text" name="prices[<?php echo $index; ?>][unit]" class="form-control rounded-3" value="<?php echo htmlspecialchars($prc['unit']); ?>" placeholder="Unit">
                                                     </div>
                                                     <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                         <button type="button" class="btn btn-link text-danger p-0" onclick="removePriceRow(this)"><i class="bi bi-trash fs-5"></i></button>
                                                     </div>
                                                 </div>
                                             </div>
                                         <?php endforeach; ?>
                                     <?php endif; ?>
                                 </div>
                             </div>

                            <!-- Pricing Plan -->
                            <div class="col-md-12 mt-5">
                                <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Pricing Plan</h5>
                            </div>
                            <div class="col-md-12">
                                <div class="row g-3">
                                    <?php foreach($plans as $plan): ?>
                                        <div class="col-md-4">
                                            <div class="card h-100 border-2 <?php echo $plan['type'] == 'free' ? 'border-primary-subtle' : 'border-warning'; ?> p-3 text-center">
                                                <div class="form-check text-start mb-2">
                                                    <input class="form-check-input" type="radio" name="plan_id" value="<?php echo $plan['id']; ?>" id="plan<?php echo $plan['id']; ?>" <?php echo $plan['id'] == $biz['plan_id'] ? 'checked' : ''; ?>>
                                                    <label class="form-check-label fw-bold" for="plan<?php echo $plan['id']; ?>">
                                                        <?php echo $plan['name']; ?> (<?php echo formatCurrency($plan['price']); ?>)
                                                    </label>
                                                </div>
                                                <p class="small text-muted mb-0"><?php echo $plan['features']; ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="col-md-12 mt-5 text-center">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-lg">Update Business Details</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Intl-Tel-Input CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<style>
    .iti { width: 100%; }
</style>

<!-- Intl-Tel-Input JS -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const phoneInputField = document.querySelector("#phone");
    const phoneInput = window.intlTelInput(phoneInputField, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        separateDialCode: true
    });

    document.querySelector("form").addEventListener("submit", function() {
        document.querySelector("#full_phone").value = phoneInput.getNumber();
    });

    const countrySelect = document.getElementById("countrySelect");
    const stateSelect = document.getElementById("stateSelect");
    const citySelect = document.getElementById("citySelect");

    fetch("https://countriesnow.space/api/v0.1/countries/states")
        .then(res => res.json())
        .then(data => {
            if (!data.error) {
                const currentCountry = "<?php echo $biz['country']; ?>";
                countrySelect.innerHTML = '<option value="' + currentCountry + '">' + currentCountry + '</option>';
                data.data.forEach(item => {
                    if(item.name !== currentCountry) {
                        const option = document.createElement("option");
                        option.value = item.name;
                        option.textContent = item.name;
                        option.dataset.states = JSON.stringify(item.states);
                        countrySelect.appendChild(option);
                    } else {
                        countrySelect.options[0].dataset.states = JSON.stringify(item.states);
                    }
                });
            }
        });

    countrySelect.addEventListener("change", function () {
        stateSelect.innerHTML = '<option value="">Select State</option>';
        citySelect.innerHTML = '<option value="">Select State First</option>';
        stateSelect.disabled = true;
        citySelect.disabled = true;

        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.value !== "") {
            const states = JSON.parse(selectedOption.dataset.states || "[]");
            if (states.length > 0) {
                states.forEach(state => {
                    const option = document.createElement("option");
                    option.value = state.name;
                    option.textContent = state.name;
                    stateSelect.appendChild(option);
                });
                stateSelect.disabled = false;
            }
        }
    });

    stateSelect.addEventListener("change", function () {
        citySelect.innerHTML = '<option value="">Loading Cities...</option>';
        citySelect.disabled = true;

        fetch("https://countriesnow.space/api/v0.1/countries/state/cities", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({ country: countrySelect.value, state: this.value })
        })
        .then(res => res.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">Select City</option>';
            if (!data.error && data.data.length > 0) {
                data.data.forEach(city => {
                    const option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    citySelect.appendChild(option);
                });
                citySelect.disabled = false;
            }
        });
    });
});

let faqCount = <?php echo count($faqs) > 0 ? count($faqs) : 1; ?>;
function addFaqRow() {
    const container = document.getElementById('faq-container');
    const row = document.createElement('div');
    row.className = 'faq-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25 animate__animated animate__fadeIn';
    row.innerHTML = `
        <div class="row g-3">
            <div class="col-md-11">
                <input type="text" name="faqs[${faqCount}][question]" class="form-control rounded-3 mb-2" placeholder="Question">
                <textarea name="faqs[${faqCount}][answer]" class="form-control rounded-3" rows="2" placeholder="Answer"></textarea>
            </div>
            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <button type="button" class="btn btn-link text-danger p-0" onclick="removeFaqRow(this)"><i class="bi bi-trash fs-5"></i></button>
            </div>
        </div>
    `;
    container.appendChild(row);
    faqCount++;
}

function removeFaqRow(btn) {
    const rows = document.querySelectorAll('.faq-row');
    if (rows.length > 1) {
        btn.closest('.faq-row').remove();
    } else {
        const row = btn.closest('.faq-row');
        row.querySelector('input').value = '';
        row.querySelector('textarea').value = '';
    }
}

// Photo Preview Logic
document.getElementById('galleryInput')?.addEventListener('change', function() {
    const preview = document.getElementById('galleryPreview');
    preview.innerHTML = '';
    if (this.files) {
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'col-3';
                div.innerHTML = `
                    <div class="position-relative">
                        <img src="${e.target.result}" class="img-fluid rounded-3 border" style="aspect-ratio: 1/1; object-fit: cover;">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="cursor: pointer;" onclick="this.parentElement.parentElement.remove()">
                            &times;
                        </span>
                    </div>
                `;
                preview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }
});

let serviceCount = <?php echo count($services) > 0 ? count($services) : 1; ?>;
function addServiceRow() {
    const container = document.getElementById('services-container');
    const row = document.createElement('div');
    row.className = 'service-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25 animate__animated animate__fadeIn';
    row.innerHTML = `
        <div class="row g-3">
            <div class="col-md-11">
                <input type="text" name="services[${serviceCount}][name]" class="form-control rounded-3 mb-2" placeholder="Service Name">
                <input type="text" name="services[${serviceCount}][sub_services]" class="form-control rounded-3" placeholder="Sub-services (comma separated)">
            </div>
            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <button type="button" class="btn btn-link text-danger p-0" onclick="removeServiceRow(this)"><i class="bi bi-trash fs-5"></i></button>
            </div>
        </div>
    `;
    container.appendChild(row);
    serviceCount++;
}

function removeServiceRow(btn) {
    const rows = document.querySelectorAll('.service-row');
    if (rows.length > 1) {
        btn.closest('.service-row').remove();
    }
}

let priceCount = <?php echo count($prices) > 0 ? count($prices) : 1; ?>;
function addPriceRow() {
    const container = document.getElementById('prices-container');
    const row = document.createElement('div');
    row.className = 'price-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25 animate__animated animate__fadeIn';
    row.innerHTML = `
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="prices[${priceCount}][title]" class="form-control rounded-3 mb-2" placeholder="Item/Service Title">
                <textarea name="prices[${priceCount}][description]" class="form-control rounded-3" rows="2" placeholder="Brief description..."></textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Price</label>
                <input type="text" name="prices[${priceCount}][price]" class="form-control rounded-3" placeholder="Price">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Unit</label>
                <input type="text" name="prices[${priceCount}][unit]" class="form-control rounded-3" placeholder="Unit">
            </div>
            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <button type="button" class="btn btn-link text-danger p-0" onclick="removePriceRow(this)"><i class="bi bi-trash fs-5"></i></button>
            </div>
        </div>
    `;
    container.appendChild(row);
    priceCount++;
}

function removePriceRow(btn) {
    const rows = document.querySelectorAll('.price-row');
    if (rows.length > 1) {
        btn.closest('.price-row').remove();
    }
}

let locationCount = <?php echo count($locations) > 0 ? count($locations) : 1; ?>;
function addLocationRow() {
    const container = document.getElementById('locations-container');
    const row = document.createElement('div');
    row.className = 'location-row card border-0 shadow-sm rounded-4 p-3 mb-3 bg-light bg-opacity-25 animate__animated animate__fadeIn';
    row.innerHTML = `
        <div class="row g-3">
            <div class="col-md-2">
                <label class="form-label small">Type</label>
                <select name="locations[${locationCount}][type]" class="form-select rounded-3 small">
                    <option value="Headquarters">Headquarters</option>
                    <option value="Branch" selected>Branch</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Full Address</label>
                <input type="text" name="locations[${locationCount}][address]" class="form-control rounded-3" placeholder="Address">
            </div>
            <div class="col-md-3">
                <label class="form-label small">City</label>
                <input type="text" name="locations[${locationCount}][city]" class="form-control rounded-3" placeholder="City">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Phone</label>
                <input type="text" name="locations[${locationCount}][phone]" class="form-control rounded-3" placeholder="Phone">
            </div>
            <div class="col-md-1 d-flex align-items-end justify-content-center">
                <button type="button" class="btn btn-link text-danger p-0 pb-2" onclick="removeLocationRow(this)"><i class="bi bi-trash fs-5"></i></button>
            </div>
        </div>
    `;
    container.appendChild(row);
    locationCount++;
}

function removeLocationRow(btn) {
    const rows = document.querySelectorAll('.location-row');
    if (rows.length > 1) {
        btn.closest('.location-row').remove();
    } else {
        const row = btn.closest('.location-row');
        row.querySelectorAll('input').forEach(i => i.value = '');
    }
}

// Operational Hours Toggles
document.querySelectorAll('.hour-24-toggle').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const row = this.closest('.row');
        const inputs = row.querySelectorAll('input[type="time"]');
        const closedToggle = row.querySelector('.hour-closed-toggle');
        if (this.checked) {
            inputs.forEach(i => i.disabled = true);
            if (closedToggle) closedToggle.checked = false;
        } else {
            inputs.forEach(i => i.disabled = false);
        }
    });
    // Trigger on load
    if (checkbox.checked) {
        const row = checkbox.closest('.row');
        row.querySelectorAll('input[type="time"]').forEach(i => i.disabled = true);
    }
});

document.querySelectorAll('.hour-closed-toggle').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const row = this.closest('.row');
        const inputs = row.querySelectorAll('input[type="time"]');
        const toggle24h = row.querySelector('.hour-24-toggle');
        if (this.checked) {
            inputs.forEach(i => i.disabled = true);
            if (toggle24h) toggle24h.checked = false;
        } else {
            inputs.forEach(i => i.disabled = false);
        }
    });
    // Trigger on load
    if (checkbox.checked) {
        const row = checkbox.closest('.row');
        row.querySelectorAll('input[type="time"]').forEach(i => i.disabled = true);
    }
});

</script>

<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable_inline {
        min-height: 250px;
    }
</style>
<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
