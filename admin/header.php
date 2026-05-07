<?php 
require_once __DIR__ . '/../includes/config.php'; 
require_once __DIR__ . '/../includes/functions.php'; 

if (!isAdmin()) {
    redirect(APP_URL . '/login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | GlobalBiz</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Outfit', 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .sidebar { min-height: 100vh; background: #0f172a; color: #f8fafc; box-shadow: 4px 0 24px rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .sidebar .nav-link { color: #94a3b8; padding: 14px 24px; border-radius: 12px; margin: 4px 16px; transition: all 0.2s ease; display: flex; align-items: center; }
        .sidebar .nav-link i { font-size: 1.1rem; margin-right: 12px; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .sidebar .nav-link.active { background: #4361ee; color: #fff; box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3); }
        .main-content { padding: 40px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); transition: transform 0.3s ease; }
        .card:hover { transform: translateY(-5px); }
        .btn-premium { background: #4361ee; color: #fff; border-radius: 12px; padding: 10px 24px; font-weight: 600; border: none; transition: all 0.3s ease; }
        .btn-premium:hover { background: #374ccb; transform: scale(1.02); color: #fff; }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-none d-md-block px-0">
            <div class="p-4 text-center border-bottom border-secondary border-opacity-25 mb-3">
                <div class="mb-3 position-relative d-inline-block">
                    <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                        <img src="<?php echo APP_URL; ?>/uploads/profiles/<?php echo $_SESSION['profile_pic']; ?>" class="rounded-circle object-fit-cover shadow-sm border border-white" style="width: 60px; height: 60px;">
                    <?php else: ?>
                        <div class="rounded-circle bg-white bg-opacity-25 text-white d-flex align-items-center justify-content-center fw-bold fs-4 mx-auto border border-white" style="width: 60px; height: 60px;">
                            <?php echo getInitials(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']); ?>
                        </div>
                    <?php endif; ?>
                    <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-success border border-white" style="width: 12px; height: 12px;">&nbsp;</span>
                </div>
                <h5 class="fw-bold mb-1 text-white"><?php echo trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']; ?></h5>
                <small class="text-white-50">Admin Panel</small>
            </div>
            <nav class="nav flex-column mt-2">
                <?php 
                $current_file = basename($_SERVER['PHP_SELF']); 
                $nav_items = [
                    ['dashboard.php', 'bi-speedometer2', 'Dashboard'],
                    ['businesses.php', 'bi-shop', 'Businesses'],
                    ['inquiries.php', 'bi-envelope-paper', 'Business Leads'],
                    ['contact-messages.php', 'bi-chat-left-dots', 'Contact Messages'],
                    ['claims.php', 'bi-shield-check', 'Claim Requests'],
                    ['categories.php', 'bi-tag', 'Categories'],
                    ['users.php', 'bi-people', 'Users'],
                    ['blogs.php', 'bi-journal-text', 'Blog Posts'],
                    ['pages.php', 'bi-file-earmark-richtext', 'Manage Pages'],
                    ['reviews.php', 'bi-star', 'Reviews'],
                    ['testimonials.php', 'bi-chat-quote', 'Testimonials'],
                    ['plans.php', 'bi-credit-card', 'Paid Plans'],
                    ['seo-settings.php', 'bi-search', 'SEO Settings'],
                    ['settings.php', 'bi-gear', 'Site Settings'],
                    ['audit-logs.php', 'bi-shield-check', 'Audit Logs']
                ];
                foreach($nav_items as $item): 
                ?>
                <a class="nav-link <?php echo $current_file == $item[0] ? 'active' : ''; ?>" href="<?php echo $item[0]; ?>">
                    <i class="bi <?php echo $item[1]; ?>"></i> <?php echo $item[2]; ?>
                </a>
                <?php endforeach; ?>
                
                <div class="px-4 mt-4 mb-2">
                    <hr class="border-secondary opacity-25">
                </div>
                
                <a class="nav-link text-danger" href="../logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content area -->
        <div class="col-md-9 col-lg-10 main-content">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="fw-bold">Admin Dashboard</h2>
                <div class="dropdown">
                    <button class="btn btn-white border shadow-sm rounded-pill px-4 dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                            <img src="<?php echo APP_URL; ?>/uploads/profiles/<?php echo $_SESSION['profile_pic']; ?>"
                                class="rounded-circle shadow-sm" alt="Avatar" style="width: 24px; height: 24px; object-fit: cover;">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 24px; height: 24px; font-size: 10px; font-weight: bold;">
                                <?php echo getInitials(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']); ?>
                            </div>
                        <?php endif; ?>
                        <span class="fw-bold"><?php echo trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']; ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="../user/profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="../index.php">View Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../logout.php">Logout</a></li>
                    </ul>
                </div>
            </header>
