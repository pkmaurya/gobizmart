<?php
/**
 * Global Functions
 */

// Basic Input Sanitization
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Get Site Setting
function getSetting($key, $pdo, $default = '') {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $res = $stmt->fetch();
    return ($res && !empty($res['setting_value'])) ? $res['setting_value'] : $default;
}

// Redirect Helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Slug Generator
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) return 'n-a';
    return $text;
}

// Check if User is Logged In
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if User is Admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Flash Messages
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function displayFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo "<div class='alert alert-{$flash['type']} alert-dismissible fade show' role='alert'>
                {$flash['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}

// Format Currency
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

// Get Average Rating
function getAverageRating($business_id, $pdo) {
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE business_id = ? AND status = 'approved'");
    $stmt->execute([$business_id]);
    $result = $stmt->fetch();
    return $result['avg_rating'] ? round($result['avg_rating'], 1) : 0;
}

/**
 * Generate CSRF Token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF Token
 */
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get Unsplash Image URL
 */
function getUnsplashImage($keyword = 'corporate', $width = 800, $height = 600) {
    $keyword = urlencode($keyword);
    return "https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w={$width}&h={$height}"; // Premium Office Fallback
}

// SEO Helper: Dynamic Meta Tags
function generateMetaTags($title = "", $description = "", $keywords = "", $pdo = null) {
    global $pdo; // Fallback if not passed
    $default_desc = getSetting('site_description', $pdo, 'Global Business Directory - Connect with premier enterprises and professionals worldwide.');
    $default_keys = getSetting('site_keywords', $pdo, 'business directory, local services');
    
    $final_desc = !empty($description) ? $description : $default_desc;
    $final_keys = !empty($keywords) ? $keywords : $default_keys;
    
    echo "<meta name='description' content='" . htmlspecialchars($final_desc) . "'>\n";
    echo "<meta name='keywords' content='" . htmlspecialchars($final_keys) . "'>\n";
}

// Get Page SEO from database
function getPageSEO($page_name, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM page_seo WHERE page_name = ?");
    $stmt->execute([$page_name]);
    return $stmt->fetch();
}

/**
 * Enterprise Features: Analytics & Audit
 */

// Track Business Engagement
function trackEngagement($business_id, $type, $pdo) {
    if (!$business_id) return;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    try {
        $stmt = $pdo->prepare("INSERT INTO analytics (business_id, action_type, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$business_id, $type, $ip]);
    } catch (PDOException $e) {
        // Silently fail if table is missing or query fails
    }
}

// Log Administrative Action
function logAdminAction($action, $details, $pdo) {
    if (!isAdmin()) return;
    $admin_id = $_SESSION['user_id'];
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    try {
        $stmt = $pdo->prepare("INSERT INTO audit_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$admin_id, $action, $details, $ip]);
    } catch (PDOException $e) {
        // Silently fail if table is missing
    }
}

function getClientIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
    return $_SERVER['REMOTE_ADDR'];
}

function getInitials($name) {
    if (empty($name)) return '??';
    $name = trim($name);
    $words = preg_split("/[\s,_-]+/", $name);
    $initials = "";
    foreach ($words as $w) {
        $initials .= $w[0];
    }
    if (strlen($initials) < 2 && strlen($name) > 1) {
        $initials = substr($name, 0, 2);
    }
    return strtoupper(substr($initials, 0, 2));
}

/**
 * Check if a business is currently open based on its JSON hours
 */
function isBusinessOpen($hours_json, $timezone = 'UTC') {
    if (empty($hours_json)) return false;
    $hours = json_decode($hours_json, true);
    if (!$hours) return false;

    // Set timezone for the current check
    try {
        $tz = new DateTimeZone($timezone);
        $now = new DateTime('now', $tz);
    } catch (Exception $e) {
        $now = new DateTime('now');
    }

    $day = strtolower($now->format('l'));
    $time = $now->format('H:i');

    if (!isset($hours[$day])) {
        return false;
    }

    if ($hours[$day] === '24hours') {
        return true;
    }

    if ($hours[$day] === 'closed') {
        return false;
    }

    $open = $hours[$day]['open'];
    $close = $hours[$day]['close'];

    return ($time >= $open && $time <= $close);
}

/**
 * Get current time for a specific timezone
 */
function getBusinessCurrentTime($timezone = 'UTC') {
    try {
        $tz = new DateTimeZone($timezone);
        $now = new DateTime('now', $tz);
        return $now->format('h:i A');
    } catch (Exception $e) {
        return date('h:i A');
    }
}

/**
 * Generate SEO friendly URL for a business
 */
function getBizUrl($biz, $pdo = null) {
    $slug = $biz['slug'];
    $category_slug = '';
    
    // If category_slug is not provided in $biz, try to fetch it
    if (isset($biz['category_slug']) && !empty($biz['category_slug'])) {
        $category_slug = $biz['category_slug'];
    } elseif (isset($biz['category_id']) && $pdo) {
        $stmt = $pdo->prepare("SELECT slug FROM categories WHERE id = ?");
        $stmt->execute([$biz['category_id']]);
        $category_slug = $stmt->fetchColumn();
    }
    
    if ($category_slug) {
        return APP_URL . "/{$category_slug}/{$slug}";
    }
    
    return APP_URL . "/listing/{$slug}";
}

/**
 * Check if a business is bookmarked by a user
 */
function isBookmarked($user_id, $business_id, $pdo) {
    if (!$user_id) return false;
    $stmt = $pdo->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND business_id = ?");
    $stmt->execute([$user_id, $business_id]);
    return $stmt->fetch() ? true : false;
}

/**
 * Render Pagination Links
 */
function renderPagination($total_pages, $current_page, $url_pattern) {
    if ($total_pages <= 1) return '';
    
    $html = '<nav aria-label="Page navigation" class="mt-4"><ul class="pagination pagination-sm justify-content-center">';
    
    // Previous
    $prev_class = ($current_page <= 1) ? 'disabled' : '';
    $prev_url = ($current_page <= 1) ? '#' : str_replace('{page}', $current_page - 1, $url_pattern);
    $html .= '<li class="page-item ' . $prev_class . '"><a class="page-link rounded-pill px-3 me-2 border-0 shadow-sm" href="' . $prev_url . '">Previous</a></li>';
    
    // Pages
    for ($i = 1; $i <= $total_pages; $i++) {
        $active_class = ($i == $current_page) ? 'active' : '';
        $page_url = str_replace('{page}', $i, $url_pattern);
        $html .= '<li class="page-item ' . $active_class . '"><a class="page-link rounded-circle mx-1 border-0 shadow-sm" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" href="' . $page_url . '">' . $i . '</a></li>';
    }
    
    // Next
    $next_class = ($current_page >= $total_pages) ? 'disabled' : '';
    $next_url = ($current_page >= $total_pages) ? '#' : str_replace('{page}', $current_page + 1, $url_pattern);
    $html .= '<li class="page-item ' . $next_class . '"><a class="page-link rounded-pill px-3 ms-2 border-0 shadow-sm" href="' . $next_url . '">Next</a></li>';
    
    $html .= '</ul></nav>';
    return $html;
}

/**
 * Get Country Flag
 */
function getCountryFlag($country_name) {
    $countries = [
        'India' => 'in',
        'United States' => 'us',
        'United Kingdom' => 'gb',
        'Canada' => 'ca',
        'Australia' => 'au',
        'Germany' => 'de',
        'France' => 'fr',
        'Japan' => 'jp',
        'China' => 'cn',
        'Brazil' => 'br',
        'Russia' => 'ru',
        'Italy' => 'it',
        'Spain' => 'es',
        'United Arab Emirates' => 'ae',
        'Saudi Arabia' => 'sa',
        'Pakistan' => 'pk',
        'Bangladesh' => 'bd',
        'Singapore' => 'sg',
        'Malaysia' => 'my',
        'Netherlands' => 'nl',
        'Switzerland' => 'ch',
        'Turkey' => 'tr',
        'South Korea' => 'kr',
        'South Africa' => 'za',
        'Mexico' => 'mx'
    ];
    
    $code = $countries[$country_name] ?? null;
    if ($code) {
        return '<img src="https://flagcdn.com/16x12/' . strtolower($code) . '.png" width="16" height="12" alt="' . $country_name . '" class="me-1 mb-1">';
    }
    
    return '<i class="bi bi-globe me-1"></i>';
}
