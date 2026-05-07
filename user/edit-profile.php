<?php 
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    setFlash('danger', 'Please login to edit your profile.');
    redirect(APP_URL . '/login.php');
}

$user_id = $_SESSION['user_id'];
$errors = [];

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate CSRF
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $errors[] = "Security token mismatch. Please try again.";
    }

    if (empty($email) || empty($username)) {
        $errors[] = "Username and Email are required.";
    }

    // Check if email/username taken by others
    $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
    $stmt->execute([$username, $email, $user_id]);
    if ($stmt->fetch()) {
        $errors[] = "Username or Email already taken.";
    }

    if (empty($errors)) {
        // Handle Profile Picture Upload
        $profile_pic = $user['profile_pic'];
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $pic_name = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
                $upload_path = __DIR__ . '/../uploads/avatars/';
                if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
                
                if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path . $pic_name)) {
                    $profile_pic = $pic_name;
                }
            }
        }

        if (!empty($new_password)) {
            if ($new_password === $confirm_password) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ?, profile_pic = ? WHERE id = ?");
                $stmt->execute([$username, $email, $hashed, $profile_pic, $user_id]);
            } else {
                $errors[] = "Passwords do not match.";
            }
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, profile_pic = ? WHERE id = ?");
            $stmt->execute([$username, $email, $profile_pic, $user_id]);
        }

        if (empty($errors)) {
            $_SESSION['username'] = $username;
            $_SESSION['profile_pic'] = $profile_pic;
            setFlash('success', 'Profile updated successfully!');
            redirect('dashboard.php');
        }
    }
}

require_once __DIR__ . '/../includes/header.php'; 
?>

<div class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="list-group list-group-flush">
                        <a href="dashboard.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                        </a>
                        <a href="listings.php" class="list-group-item list-group-item-action border-0">
                            <i class="bi bi-briefcase me-2"></i> My Portfolio
                        </a>
                        <a href="edit-profile.php" class="list-group-item list-group-item-action active border-0">
                            <i class="bi bi-person-circle me-2"></i> Edit Profile
                        </a>
                        <a href="../logout.php" class="list-group-item list-group-item-action border-0 text-danger">
                            <i class="bi bi-power me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h2 class="fw-bold mb-4">Edit Profile</h2>
                    <hr class="mb-4">

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): echo "<li>$error</li>"; endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="edit-profile.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <div class="row g-4">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Profile Picture</label>
                                <div class="d-flex align-items-center gap-4">
                                    <div class="profile-preview">
                                        <?php if ($user['profile_pic']): ?>
                                            <img src="<?php echo APP_URL; ?>/uploads/avatars/<?php echo $user['profile_pic']; ?>" class="rounded-circle border border-3 border-white shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" alt="Avatar">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm fw-bold" style="width: 100px; height: 100px; font-size: 2rem;">
                                                <?php echo getInitials($user['username']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" name="profile_pic" class="form-control rounded-pill px-4">
                                        <div class="form-text mt-2 small">Recommend 200x200px. JPG, PNG or WebP.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-pill px-4" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">New Password (leave blank to keep current)</label>
                                <input type="password" name="new_password" class="form-control rounded-pill px-4" placeholder="••••••••">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control rounded-pill px-4" placeholder="••••••••">
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">Update Profile</button>
                                <a href="dashboard.php" class="btn btn-light rounded-pill px-4 ms-2">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
