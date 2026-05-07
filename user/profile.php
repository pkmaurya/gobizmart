<?php 
require_once __DIR__ . '/../includes/header.php'; 

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to view your profile.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch current user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $errors[] = "Security token mismatch. Please try again.";
    } else {
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        
        $profile_pic_name = $user['profile_pic'];

        // Handle Image Upload
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['profile_pic']['tmp_name'];
            $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array(strtolower($ext), $allowed_exts)) {
                $new_pic_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
                $upload_path = __DIR__ . '/../uploads/profiles/' . $new_pic_name;
                
                if (move_uploaded_file($tmp_name, $upload_path)) {
                    // Delete old pic
                    if ($profile_pic_name && file_exists(__DIR__ . '/../uploads/profiles/' . $profile_pic_name)) {
                        unlink(__DIR__ . '/../uploads/profiles/' . $profile_pic_name);
                    }
                    $profile_pic_name = $new_pic_name;
                } else {
                    setFlash('danger', 'Failed to upload profile picture.');
                }
            } else {
                setFlash('danger', 'Invalid file type. Only JPG, PNG, WEBP are allowed.');
            }
        }

        try {
            $updateStmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, profile_pic = ? WHERE id = ?");
            $updateStmt->execute([$first_name, $last_name, $email, $profile_pic_name, $user_id]);
            
            // Update Session Data
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            $_SESSION['profile_pic'] = $profile_pic_name;
            
            setFlash('success', 'Profile updated successfully.');
            redirect('profile.php');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                setFlash('danger', 'Email is already in use by another account.');
            } else {
                setFlash('danger', 'An error occurred. Please try again.');
            }
        }
    }
}
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <?php include __DIR__ . '/sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">My Profile</h2>
                </div>

                <?php displayFlash(); ?>

                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <form action="profile.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        
                        <div class="row align-items-center mb-5">
                            <div class="col-auto">
                                <?php if ($user['profile_pic']): ?>
                                    <img src="<?php echo APP_URL; ?>/uploads/profiles/<?php echo $user['profile_pic']; ?>" class="rounded-circle object-fit-cover shadow-sm border" style="width: 100px; height: 100px;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold display-6 shadow-sm border" style="width: 100px; height: 100px;">
                                        <?php echo getInitials(trim($user['first_name'] . ' ' . $user['last_name']) ?: $user['username']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col">
                                <h5 class="fw-bold mb-2">Profile Photo</h5>
                                <p class="text-muted small mb-2">Upload a professional photo. Recommended size: 400x400px.</p>
                                <input type="file" name="profile_pic" class="form-control form-control-sm w-auto" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                        </div>
                        
                        <hr class="opacity-10 mb-5">

                        <h5 class="fw-bold mb-4">Personal Information</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">First Name</label>
                                <input type="text" name="first_name" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" placeholder="John">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Last Name</label>
                                <input type="text" name="last_name" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" placeholder="Doe">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Username</label>
                                <input type="text" class="form-control rounded-3 py-2 bg-light text-muted" value="<?php echo htmlspecialchars($user['username']); ?>" disabled title="Username cannot be changed">
                            </div>
                            
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
