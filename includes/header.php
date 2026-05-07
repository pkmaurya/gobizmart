<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-DV9VGR0QJR"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-DV9VGR0QJR', { 'animate_speed': true });
    </script>
    
    <!-- PWA Support -->
    <link rel="manifest" href="<?php echo APP_URL; ?>/manifest.json">
    <meta name="theme-color" content="#4361ee">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?php echo APP_URL; ?>/sw.js')
                    .then(reg => console.log('SW Registered'))
                    .catch(err => console.log('SW Error', err));
            });
        }
    </script>
    <?php
    $favicon = getSetting('site_favicon', $pdo);
    if ($favicon): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo APP_URL; ?>/uploads/site/<?php echo $favicon; ?>">
    <?php endif; ?>
    <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    $page_seo = getPageSEO($current_page, $pdo);

    // Dynamic Title Logic
    $site_title = getSetting('site_title', $pdo, 'GlobalBiz');
    if (isset($biz) && !empty($biz['seo_title'])) {
        $final_title = sanitize($biz['seo_title']);
    } elseif (isset($biz['name']) && !empty($biz['name'])) {
        $final_title = sanitize($biz['name']) . ' | ' . $site_title;
    } elseif ($page_seo && !empty($page_seo['meta_title'])) {
        $final_title = sanitize($page_seo['meta_title']);
    } else {
        $final_title = $site_title;
    }
    ?>
    <title><?php echo $final_title; ?></title>

    <?php
    $meta_desc = "";
    $meta_keys = "";
    $og_image = getSetting('site_logo', $pdo);
    $canonical_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

    if (isset($biz)) {
        // Business Page SEO
        if (!empty($biz['seo_description'])) {
            $meta_desc = $biz['seo_description'];
        } elseif (!empty($biz['description'])) {
            $meta_desc = substr(strip_tags($biz['description']), 0, 160);
        }

        if (!empty($biz['seo_keywords'])) {
            $meta_keys = $biz['seo_keywords'];
        }
        if (!empty($biz['logo'])) {
            $og_image = APP_URL . '/uploads/logos/' . $biz['logo'];
        }
    } elseif ($page_seo) {
        // Static Page SEO
        $meta_desc = $page_seo['meta_description'];
        $meta_keys = $page_seo['meta_keywords'];
    }

    generateMetaTags("", $meta_desc, $meta_keys, $pdo);
    ?>
    <link rel="canonical" href="<?php echo $canonical_url; ?>" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    <meta property="og:title" content="<?php echo $final_title; ?>">
    <meta property="og:description" content="<?php echo $meta_desc; ?>">
    <meta property="og:image" content="<?php echo $og_image; ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $canonical_url; ?>">
    <meta property="twitter:title" content="<?php echo $final_title; ?>">
    <meta property="twitter:description" content="<?php echo $meta_desc; ?>">
    <meta property="twitter:image" content="<?php echo $og_image; ?>">

    <?php echo getSetting('header_scripts', $pdo); ?>

    <!-- Dark Mode FOUC Prevention -->
    <script>
        const storedTheme = localStorage.getItem('theme');
        const getPreferredTheme = () => {
            if (storedTheme) return storedTheme;
            // Default to light mode for everyone initially
            return 'light'; 
        };
        document.documentElement.setAttribute('data-bs-theme', getPreferredTheme());
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" media="print"
        onload="this.media='all'">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
        media="print" onload="this.media='all'">

    <!-- Leaflet Maps CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" media="print"
        onload="this.media='all'">
    <!-- Leaflet Maps JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">

    <style>
        .navbar-brand {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .btn-accent {
            background: #fee440;
            color: #000;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-accent:hover {
            background: #ffd60a;
            transform: scale(1.05);
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            object-fit: cover;
        }

        .avatar-initials-sm {
            width: 32px;
            height: 32px;
            font-size: 11px;
            font-weight: 700;
            background: var(--bs-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

    <?php if (isset($biz) && !empty($biz['name'])): ?>
        <!-- JSON-LD SEO Schema -->
        <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "LocalBusiness",
              "name": "<?php echo addslashes((string) ($biz['name'] ?? '')); ?>",
              "description": "<?php echo addslashes(substr(strip_tags((string) ($biz['description'] ?? '')), 0, 160)); ?>",
              "url": "<?php echo getBizUrl($biz, $pdo); ?>",
              "address": {
                "@type": "PostalAddress",
                "streetAddress": "<?php echo addslashes((string) ($biz['address'] ?? 'Contact for address')); ?>",
                "addressLocality": "<?php echo addslashes((string) ($biz['city_name'] ?? '')); ?>",
                "addressCountry": "<?php echo addslashes((string) ($biz['country_name'] ?? '')); ?>"
              },
              "telephone": "<?php echo (string) ($biz['phone'] ?? ''); ?>",
              "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "<?php echo getAverageRating($biz['id'] ?? 0, $pdo); ?>",
                "reviewCount": "<?php echo count($reviews ?? []); ?>"
              }
            }
            </script>
        <?php
    endif; ?>
</head>

<body>

    <!-- Desktop Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top navbar-desktop d-none d-lg-flex z-9 py-3 bg-white"
        style="border-bottom: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 30px rgba(0,0,0,0.03);">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>">
                <?php
                $logo = getSetting('site_logo', $pdo);
                if ($logo): ?>
                    <img src="<?php echo APP_URL; ?>/uploads/site/<?php echo $logo; ?>" alt="Logo" style="height: 40px;">
                <?php else: ?>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-3 p-2 me-2 d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-globe-americas text-white fs-5"></i>
                        </div>
                        <span class="text-dark fw-bold fs-4">GlobalBiz</span>
                    </div>
                <?php endif; ?>
            </a>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <!-- Navigation links centered -->
                <ul class="navbar-nav gap-4">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2"
                            href="<?php echo APP_URL; ?>/search.php">Explore</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2"
                            href="<?php echo APP_URL; ?>/categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="<?php echo APP_URL; ?>/blog.php">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="<?php echo APP_URL; ?>/plans.php">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="<?php echo APP_URL; ?>/about-us.php">About
                            Us</a>
                    </li>
                </ul>
            </div>

            <!-- Action buttons on the right -->
            <div class="d-flex align-items-center gap-4">
                <button class="btn btn-link text-decoration-none p-0 text-dark theme-toggle-btn" id="theme-toggler">
                    <i class="bi bi-moon-stars-fill fs-5"></i>
                </button>
                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <button
                            class="btn btn-transparent text-dark dropdown-toggle p-0 border-0 d-flex align-items-center gap-2"
                            type="button" data-bs-toggle="dropdown">
                            <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                                <img src="<?php echo APP_URL; ?>/uploads/profiles/<?php echo $_SESSION['profile_pic']; ?>"
                                    class="rounded-circle avatar-sm border border-2 border-dark border-opacity-25" alt="Avatar">
                            <?php else: ?>
                                <div class="avatar-initials-sm rounded-circle border border-2 border-dark border-opacity-25">
                                    <?php echo getInitials(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']); ?>
                                </div>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 rounded-4 p-2">
                            <li><a class="dropdown-item rounded-3 py-2" href="<?php echo APP_URL; ?>/user/dashboard.php"><i
                                        class="bi bi-grid-1x2 me-2"></i>
                                    Dashboard</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger rounded-3 py-2"
                                    href="<?php echo APP_URL; ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i>
                                    Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/login.php" class="text-dark text-decoration-none fw-medium small">Log
                        In</a>
                <?php endif; ?>
                <a href="<?php echo APP_URL; ?>/user/add-listing.php"
                    class="btn btn-primary rounded-pill px-4 py-2 shadow fw-bold"
                    style="background: #4361ee; border: none; font-size: 0.85rem;">
                    <i class="bi bi-plus-lg me-1"></i> Add Listing
                </a>
            </div>
        </div>
    </nav>

    <style>
        .hover-opacity-100:hover {
            opacity: 1 !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeBtns = document.querySelectorAll('.theme-toggle-btn');
            const html = document.documentElement;

            const updateIcons = (theme) => {
                themeBtns.forEach(btn => {
                    const icon = btn.querySelector('i');
                    if (theme === 'dark') {
                        icon.classList.remove('bi-moon-stars-fill', 'text-dark', 'text-slate');
                        icon.classList.add('bi-sun-fill', 'text-warning');
                    } else {
                        icon.classList.remove('bi-sun-fill', 'text-warning');
                        icon.classList.add('bi-moon-stars-fill');
                        // Add back original colors based on button location
                        if(btn.id === 'theme-toggler-mobile') icon.classList.add('text-slate');
                        else icon.classList.add('text-dark');
                    }
                });
            };

            updateIcons(html.getAttribute('data-bs-theme'));

            themeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const currentTheme = html.getAttribute('data-bs-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    html.setAttribute('data-bs-theme', newTheme);
                    localStorage.setItem('theme', newTheme);
                    updateIcons(newTheme);
                });
            });
        });
    </script>

    <!-- Mobile Top Navbar -->
    <nav class="navbar-mobile d-lg-none">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand mb-0" href="<?php echo APP_URL; ?>">
                <?php
                $logo = getSetting('site_logo', $pdo);
                if ($logo): ?>
                    <img src="<?php echo APP_URL; ?>/uploads/site/<?php echo $logo; ?>" alt="Logo" style="height: 30px;">
                <?php else: ?>
                    <i class="bi bi-globe-americas me-2 text-primary"></i>GlobalBiz
                <?php endif; ?>
            </a>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-link text-decoration-none p-2 theme-toggle-btn" id="theme-toggler-mobile">
                    <i class="bi bi-moon-stars-fill text-slate fs-5"></i>
                </button>
                <button class="btn btn-light rounded-circle shadow-sm" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Offcanvas Menu -->
    <div class="offcanvas offcanvas-end mobile-offcanvas" tabindex="-1" id="offcanvasNavbar"
        aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header border-bottom border-opacity-10">
            <h5 class="offcanvas-title fw-bold d-flex align-items-center gap-2" id="offcanvasNavbarLabel">
                <?php if (isLoggedIn()): ?>
                    <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                        <img src="<?php echo APP_URL; ?>/uploads/profiles/<?php echo $_SESSION['profile_pic']; ?>"
                            class="rounded-circle avatar-sm shadow-sm" alt="Avatar">
                    <?php else: ?>
                        <div class="avatar-initials-sm rounded-circle shadow-sm">
                            <?php echo getInitials(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']); ?>
                        </div>
                    <?php endif; ?>
                    <span class="text-truncate" style="max-width: 200px;"><?php echo trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')) ?: $_SESSION['username']; ?></span>
                <?php else: ?>
                    <div class="bg-primary-subtle p-2 rounded-3 me-2">
                        <i class="bi bi-globe-americas text-primary"></i>
                    </div>
                    <span>GlobalBiz Menu</span>
                <?php endif; ?>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column h-100">
            <div class="mb-4">
                <p class="text-uppercase small fw-bold text-muted mb-3 opacity-75">Navigation</p>
                <div class="list-group list-group-flush border-0">
                    <a href="<?php echo APP_URL; ?>/search.php"
                        class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1"><i
                            class="bi bi-compass me-3 text-primary fs-5"></i> Explore</a>
                    <a href="<?php echo APP_URL; ?>/categories.php"
                        class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1"><i
                            class="bi bi-grid me-3 text-primary fs-5"></i> Categories</a>
                    <a href="<?php echo APP_URL; ?>/blog.php"
                        class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1"><i
                            class="bi bi-journal-text me-3 text-primary fs-5"></i> Blog</a>
                    <a href="<?php echo APP_URL; ?>/events.php"
                        class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1"><i
                            class="bi bi-calendar-event me-3 text-primary fs-5"></i> Events</a>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-uppercase small fw-bold text-muted mb-3 opacity-75">Account</p>
                <?php if (isLoggedIn()): ?>
                    <div class="list-group list-group-flush border-0">
                        <a href="<?php echo APP_URL; ?>/user/dashboard.php"
                            class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1"><i
                                class="bi bi-grid-1x2 me-3 text-primary fs-5"></i> Dashboard</a>
                        <a href="<?php echo APP_URL; ?>/user/listings.php"
                            class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1"><i
                                class="bi bi-list-task me-3 text-primary fs-5"></i> My Listings</a>
                        <a href="<?php echo APP_URL; ?>/logout.php"
                            class="list-group-item list-group-item-action bg-transparent border-0 px-3 py-3 rounded-4 mb-1 text-danger"><i
                                class="bi bi-box-arrow-right me-3 fs-5"></i> Logout</a>
                    </div>
                <?php else: ?>
                    <div class="d-grid gap-2">
                        <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-outline-primary rounded-pill">Login</a>
                        <a href="<?php echo APP_URL; ?>/register.php" class="btn btn-primary rounded-pill">Join Now</a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-auto pt-4 pb-2">
                <a href="<?php echo APP_URL; ?>/user/add-listing.php"
                    class="btn btn-warning w-100 rounded-pill py-3 fw-bold">
                    <i class="bi bi-plus-lg me-1"></i> Add listing
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <div class="mobile-bottom-nav d-lg-none">
        <a href="<?php echo APP_URL; ?>"
            class="mobile-bottom-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
            <i class="bi bi-house-door"></i>
            <span>Home</span>
        </a>
        <a href="<?php echo APP_URL; ?>/search.php"
            class="mobile-bottom-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'search.php') ? 'active' : ''; ?>">
            <i class="bi bi-search"></i>
            <span>Search</span>
        </a>
        <a href="<?php echo APP_URL; ?>/user/add-listing.php" class="mobile-bottom-nav-item center-action shadow-lg">
            <i class="bi bi-plus-lg"></i>
        </a>
        <a href="<?php echo APP_URL; ?>/categories.php"
            class="mobile-bottom-nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'categories.php') ? 'active' : ''; ?>">
            <i class="bi bi-grid"></i>
            <span>Explore</span>
        </a>
        <?php if (isLoggedIn()): ?>
            <a href="<?php echo APP_URL; ?>/user/dashboard.php"
                class="mobile-bottom-nav-item <?php echo (strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? 'active' : ''; ?>">
                <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                    <img src="<?php echo APP_URL; ?>/uploads/avatars/<?php echo $_SESSION['profile_pic']; ?>"
                        class="rounded-circle border border-2 border-white shadow-sm"
                        style="width: 24px; height: 24px; object-fit: cover; margin-bottom: 2px;" alt="Avatar">
                <?php else: ?>
                    <div class="avatar-initials-sm rounded-circle shadow-sm"
                        style="width: 24px; height: 24px; font-size: 8px; margin-bottom: 2px;">
                        <?php echo getInitials($_SESSION['username']); ?>
                    </div>
                <?php endif; ?>
                <span>Profile</span>
            </a>
        <?php else: ?>
            <a href="<?php echo APP_URL; ?>/login.php" class="mobile-bottom-nav-item">
                <i class="bi bi-person"></i>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="container mt-3 position-absolute start-50 translate-middle-x z-3" style="top: 80px;">
            <?php displayFlash(); ?>
        </div>
        <?php
    endif; ?>