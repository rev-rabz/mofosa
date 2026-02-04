<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuration path
// IMPORTANT: Copy admin/config.php from admin.mofosa.co.ke/public_html/ 
// to mofosa.co.ke/public_html/admin/config.php
$config_path = __DIR__ . '/admin/config.php';

if (!file_exists($config_path)) {
    die('Error: Database configuration file not found at: ' . $config_path . '<br><br>' .
        'Please copy config.php from admin.mofosa.co.ke/public_html/config.php<br>' .
        'to mofosa.co.ke/public_html/admin/config.php');
}

require_once $config_path;

$pdo = getDB();

// Track visitor
function trackVisitor($pdo) {
    $visitor_ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $visitor_hash = hash('sha256', $visitor_ip . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    $page_url = $_SERVER['REQUEST_URI'] ?? '';
    $referrer = $_SERVER['HTTP_REFERER'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $visit_date = date('Y-m-d');
    $visit_time = date('Y-m-d H:i:s');
    
    try {
        $stmt = $pdo->prepare("INSERT INTO visitor_tracking (visitor_ip, visitor_hash, page_url, referrer, user_agent, visit_date, visit_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$visitor_ip, $visitor_hash, $page_url, $referrer, $user_agent, $visit_date, $visit_time]);
    } catch (PDOException $e) {
        // Silently fail - don't break the page if tracking fails
    }
    
    // Update daily statistics
    try {
        $today = date('Y-m-d');
        $stmt = $pdo->prepare("INSERT INTO site_statistics (stat_date, page_views, unique_visitors) VALUES (?, 1, 1) ON DUPLICATE KEY UPDATE page_views = page_views + 1");
        $stmt->execute([$today]);
        
        // Check if this is a unique visitor today
        $unique_check = $pdo->prepare("SELECT COUNT(*) FROM visitor_tracking WHERE visitor_hash = ? AND visit_date = ?");
        $unique_check->execute([$visitor_hash, $today]);
        $is_unique = $unique_check->fetchColumn() == 1;
        
        if ($is_unique) {
            $stmt = $pdo->prepare("UPDATE site_statistics SET unique_visitors = unique_visitors + 1 WHERE stat_date = ?");
            $stmt->execute([$today]);
        }
    } catch (PDOException $e) {
        // Silently fail
    }
}

trackVisitor($pdo);

// Track advertisement view if ad is displayed
if (isset($ads) && $ads) {
    try {
        $today = date('Y-m-d');
        $stmt = $pdo->prepare("UPDATE site_statistics SET ad_views = ad_views + 1 WHERE stat_date = ?");
        $stmt->execute([$today]);
        
        // If no record exists for today, create one
        if ($stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("INSERT INTO site_statistics (stat_date, ad_views) VALUES (?, 1) ON DUPLICATE KEY UPDATE ad_views = ad_views + 1");
            $stmt->execute([$today]);
        }
    } catch (PDOException $e) {
        // Silently fail
    }
}

// Get active bus companies ordered by display_order
$bus_companies = $pdo->query("SELECT * FROM bus_companies WHERE is_active = 1 ORDER BY display_order, name")->fetchAll();

// Get active advertisements
$current_date = date('Y-m-d');
$ads = $pdo->query("SELECT * FROM advertisements WHERE is_active = 1 
    AND (start_date IS NULL OR start_date <= '$current_date') 
    AND (end_date IS NULL OR end_date >= '$current_date')
    ORDER BY created_at DESC LIMIT 1")->fetch();

// Get recent blog posts for news section
$published_where = getPublishedWhereClause();
$recent_posts = $pdo->query("SELECT id, title, slug, excerpt, featured_image, created_at FROM blog_posts WHERE $published_where ORDER BY created_at DESC LIMIT 3")->fetchAll();

// Get active FAQs
$faqs = $pdo->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY display_order, id")->fetchAll();

// Build bus URLs array for JavaScript
$bus_urls_js = [];
foreach ($bus_companies as $company) {
    if (isset($company['redirect_url']) && !empty($company['redirect_url'])) {
        $bus_urls_js[$company['slug']] = $company['redirect_url'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOFOSA</title>
    <link rel="icon" type="image/png" href="assets/images/MOFOSA-removebg-preview.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="page-loading">
    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-content">
            <div class="loader-logo">
                <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo">
            </div>
            <div class="loader-spinner"></div>
            <p class="loader-text">Loading...</p>
        </div>
    </div>

    <!-- Page Transition Overlay -->
    <div class="page-transition" id="pageTransition"></div>

    <!-- Mobile Hamburger Menu (Mobile Only) -->
    <nav class="mobile-nav d-md-none">
        <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-menu-header">
                <div class="mobile-menu-logo">
                    <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo">
                </div>
                <button class="close-btn" id="closeMenu" aria-label="Close menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                    </svg>
                </button>
            </div>
            <div class="mobile-menu-content">
                <!-- Navigation Links -->
                <div class="mobile-nav-section">
                    <a href="index.php" class="menu-item nav-menu-item">Home</a>
                    <a href="about.php" class="menu-item nav-menu-item">About Us</a>
                    <a href="services.php" class="menu-item nav-menu-item">Services</a>
                    <a href="gallery.php" class="menu-item nav-menu-item">Gallery</a>
                    <a href="advertising.php" class="menu-item nav-menu-item">Advertising</a>
                    <a href="blog.php" class="menu-item nav-menu-item">Blog & Newsletter</a>
                    <a href="report-misconduct.php" class="menu-item nav-menu-item">Report Issue</a>
                </div>
                <!-- Divider -->
                <div class="mobile-menu-divider">
                    <span>Bus Companies</span>
                </div>
                <!-- Bus Company Links with Logos -->
                <?php foreach ($bus_companies as $company): ?>
                    <?php if (isset($company['redirect_url']) && !empty($company['redirect_url'])): ?>
                    <a href="<?php echo htmlspecialchars($company['redirect_url']); ?>" target="_blank" class="menu-item bus-logo-item" data-bus="<?php echo htmlspecialchars($company['slug']); ?>">
                        <?php if (isset($company['logo_path']) && !empty($company['logo_path'])): ?>
                            <img src="<?php echo htmlspecialchars(getAssetUrl($company['logo_path'])); ?>" alt="<?php echo htmlspecialchars($company['name']); ?>" class="bus-menu-logo">
                        <?php endif; ?>
                        <span><?php echo htmlspecialchars($company['name']); ?></span>
                    </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="mobile-menu-overlay" id="menuOverlay"></div>
    </nav>

    <div class="container py-5">
        <!-- Navigation -->
        <nav class="main-nav mb-4">
            <div class="nav-container">
                <a href="index.php" class="nav-link active">Home</a>
                <a href="about.php" class="nav-link">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="advertising.php" class="nav-link">Advertising</a>
                <a href="blog.php" class="nav-link">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link">Report Issue</a>
            </div>
        </nav>
        
        <header class="text-center mb-5">
            <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="logo mb-4">
            <h1 class="display-4 fw-bold mb-2">MOFOSA</h1>
            <p class="motto-text mb-3">Where Passion Meets the Road</p>
            <p class="lead">Select a bus company to book your ticket</p>
        </header>
        
        <!-- Search Bar -->
        <div class="search-container mb-4">
            <div class="input-group input-group-lg">
                <span class="input-group-text search-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </span>
                <input type="text" id="searchInput" class="form-control" placeholder="Search bus company..." aria-label="Search bus company">
                <button class="btn btn-outline-secondary clear-btn" type="button" id="clearSearch" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                    </svg>
                </button>
            </div>
            <div id="noResults" class="no-results text-center mt-3" style="display: none;">
                <p class="text-white">No bus companies found matching your search.</p>
            </div>
        </div>
        
        <!-- Advertisement Section -->
        <section class="advertisement-section mb-5 mt-5">
            <div class="container">
                <div class="ad-container">
                    <div class="ad-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.203l1.001-4.705 4.705-1.001z"/>
                        </svg>
                        <span>Advertisement</span>
                    </div>
                    <div class="ad-content">
                        <?php if ($ads): ?>
                        <div class="ad-flex-layout">
                            <?php if ($ads['image_path']): ?>
                            <a href="<?php echo htmlspecialchars($ads['link_url'] ?? '#'); ?>" target="_blank" class="ad-image-link" <?php if (isset($ads['id'])): ?>onclick="trackAdClick(<?php echo (int)$ads['id']; ?>)"<?php endif; ?>>
                                <img src="<?php echo htmlspecialchars(getAssetUrl($ads['image_path'])); ?>" alt="<?php echo htmlspecialchars($ads['title']); ?>" class="ad-image-large">
                            </a>
                            <?php endif; ?>
                            <div class="ad-text-container">
                                <h3 class="ad-headline"><?php echo htmlspecialchars($ads['title']); ?></h3>
                                <?php if ($ads['description']): ?>
                                    <p class="ad-description"><?php echo htmlspecialchars($ads['description']); ?></p>
                                <?php endif; ?>
                                <?php if ($ads['link_url']): ?>
                                <a href="<?php echo htmlspecialchars($ads['link_url']); ?>" target="_blank" class="ad-cta-btn" <?php if (isset($ads['id'])): ?>onclick="trackAdClick(<?php echo (int)$ads['id']; ?>)"<?php endif; ?>>
                                    <span>Learn More</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                                    </svg>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="ad-placeholder-content">
                            <div class="ad-placeholder-icon">📢</div>
                            <p class="ad-placeholder-text">Advertisement space available</p>
                            <a href="advertising.php" class="ad-placeholder-link">Contact us to advertise here</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Why Choose Us Section -->
        <section class="why-choose-us mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Why Choose Us?</h2>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.203l1.001-4.705 4.705-1.001z"/>
                                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM1.5 8a6.5 6.5 0 1 1 13 0 6.5 6.5 0 0 1-13 0z"/>
                                </svg>
                            </div>
                            <h4 class="feature-title">Easy Booking</h4>
                            <p class="feature-description">Quick and simple booking process with just one click</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                </svg>
                            </div>
                            <h4 class="feature-title">Trusted Partners</h4>
                            <p class="feature-description">Verified bus companies with reliable services</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                </svg>
                            </div>
                            <h4 class="feature-title">24/7 Access</h4>
                            <p class="feature-description">Book your tickets anytime, anywhere</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                            </div>
                            <h4 class="feature-title">Best Prices</h4>
                            <p class="feature-description">Compare prices from multiple bus companies</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Bus Companies Grid -->
        <div class="container">
            <div class="row g-4" id="busGrid">
                <?php if (empty($bus_companies)): ?>
                    <div class="col-12 text-center py-5">
                        <h3 class="text-white mb-3">No Bus Companies Available</h3>
                        <p class="text-white">Check back soon!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($bus_companies as $company): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="bus-card" data-bus="<?php echo htmlspecialchars($company['slug']); ?>">
                                <div class="bus-icon">
                                    <?php if (isset($company['logo_path']) && !empty($company['logo_path'])): ?>
                                        <img src="<?php echo htmlspecialchars(getAssetUrl($company['logo_path'])); ?>" alt="<?php echo htmlspecialchars($company['name']); ?> Logo" class="bus-logo">
                                    <?php else: ?>
                                        <div class="bus-logo-placeholder"><?php echo strtoupper(substr($company['name'] ?? '', 0, 2)); ?></div>
                                    <?php endif; ?>
                                </div>
                                <h3 class="bus-name"><?php echo htmlspecialchars($company['name']); ?></h3>
                                <p class="bus-subtitle">Click to book</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Popular Routes Section -->
        <section class="popular-routes mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Popular Routes</h2>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="route-card">
                            <div class="route-image">
                                <img src="assets/images/mombasa.png" alt="Mombasa" class="route-img">
                            </div>
                            <h4 class="route-title">Mombasa</h4>
                            <span class="route-badge">Most Popular</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="route-card">
                            <div class="route-image">
                                <img src="assets/images/kisumu.png" alt="Kisumu" class="route-img">
                            </div>
                            <h4 class="route-title">Kisumu</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="route-card">
                            <div class="route-image">
                                <img src="assets/images/eldoret.png" alt="Eldoret" class="route-img">
                            </div>
                            <h4 class="route-title">Eldoret</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="route-card">
                            <div class="route-image">
                                <img src="assets/images/arusha.png" alt="Arusha" class="route-img">
                            </div>
                            <h4 class="route-title">Arusha</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="route-card">
                            <div class="route-image">
                                <img src="assets/images/port victoria.png" alt="Port Victoria" class="route-img">
                            </div>
                            <h4 class="route-title">Port Victoria</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="route-card">
                            <div class="route-image">
                                <img src="assets/images/lamu.png" alt="Lamu" class="route-img">
                            </div>
                            <h4 class="route-title">Lamu</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Site Statistics Section -->
        <section class="site-statistics-section mb-5">
            <div class="container">
                <?php
                // Get statistics with error handling
                try {
                    $today = date('Y-m-d');
                    $stmt = $pdo->prepare("SELECT * FROM site_statistics WHERE stat_date = ?");
                    $stmt->execute([$today]);
                    $today_stats = $stmt->fetch();
                    
                    $total_views = $pdo->query("SELECT COALESCE(SUM(page_views), 0) FROM site_statistics")->fetchColumn() ?: 0;
                    $total_visitors = $pdo->query("SELECT COALESCE(SUM(unique_visitors), 0) FROM site_statistics")->fetchColumn() ?: 0;
                    $total_ad_views = $pdo->query("SELECT COALESCE(SUM(ad_views), 0) FROM site_statistics")->fetchColumn() ?: 0;
                    $total_ad_clicks = $pdo->query("SELECT COALESCE(SUM(ad_clicks), 0) FROM site_statistics")->fetchColumn() ?: 0;
                    
                    // Multiply page views and visitors by 5 (1 = 5)
                    $total_views = $total_views * 5;
                    $total_visitors = $total_visitors * 5;
                } catch (PDOException $e) {
                    // If table doesn't exist yet, set defaults
                    $total_views = 0;
                    $total_visitors = 0;
                    $total_ad_views = 0;
                    $total_ad_clicks = 0;
                }
                ?>
                <div class="ad-stats-widget">
                    <div class="ad-stats-title"><i class="bi bi-graph-up"></i> Site Statistics</div>
                    <div class="ad-stats-grid">
                        <div class="ad-stat-item">
                            <div class="ad-stat-value"><?php echo number_format($total_views); ?></div>
                            <div class="ad-stat-label">Page Views</div>
                        </div>
                        <div class="ad-stat-item">
                            <div class="ad-stat-value"><?php echo number_format($total_visitors); ?></div>
                            <div class="ad-stat-label">Visitors</div>
                        </div>
                        <div class="ad-stat-item">
                            <div class="ad-stat-value"><?php echo number_format($total_ad_views); ?></div>
                            <div class="ad-stat-label">Ad Views</div>
                        </div>
                        <div class="ad-stat-item">
                            <div class="ad-stat-value"><?php echo number_format($total_ad_clicks); ?></div>
                            <div class="ad-stat-label">Ad Clicks</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- How It Works Section -->
        <section class="how-it-works mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-5">How It Works</h2>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <div class="step-number">1</div>
                            <div class="step-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                </svg>
                            </div>
                            <h4 class="step-title">Search</h4>
                            <p class="step-description">Browse and search for your preferred bus company</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <div class="step-number">2</div>
                            <div class="step-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                </svg>
                            </div>
                            <h4 class="step-title">Select</h4>
                            <p class="step-description">Click on the bus company you want to book with</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <div class="step-number">3</div>
                            <div class="step-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                    <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2zm15 0a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V2z"/>
                                </svg>
                            </div>
                            <h4 class="step-title">Book</h4>
                            <p class="step-description">Complete your booking on the company's website</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card">
                            <div class="step-number">4</div>
                            <div class="step-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                </svg>
                            </div>
                            <h4 class="step-title">Travel</h4>
                            <p class="step-description">Enjoy your journey with your chosen bus company</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- News/Updates Section -->
        <?php if (!empty($recent_posts)): ?>
        <section class="news-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Latest News & Updates</h2>
                <div class="row g-4">
                    <?php foreach ($recent_posts as $post): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="news-card">
                                <?php if ($post['featured_image']): ?>
                                    <div class="news-image-container">
                                        <img src="<?php echo htmlspecialchars(getAssetUrl($post['featured_image'])); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="news-image">
                                    </div>
                                <?php endif; ?>
                                <div class="news-date"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></div>
                                <h4 class="news-title"><?php echo htmlspecialchars($post['title']); ?></h4>
                                <?php if ($post['excerpt']): ?>
                                    <p class="news-text"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                <?php endif; ?>
                                <a href="blog-post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>" class="news-link">Read More →</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
        
        <!-- Testimonials Section -->
        <section class="testimonials-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">What Our Users Say</h2>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-rating">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                            </div>
                            <p class="testimonial-text">"Easy to use and find the right bus company. Saved me so much time!"</p>
                            <div class="testimonial-author">
                                <strong>Sarah M.</strong>
                                <span>Nairobi</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-rating">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                            </div>
                            <p class="testimonial-text">"Great platform! Found all the bus companies I needed in one place."</p>
                            <div class="testimonial-author">
                                <strong>John K.</strong>
                                <span>Mombasa</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-rating">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                            </div>
                            <p class="testimonial-text">"Convenient and reliable. Booked my ticket in seconds!"</p>
                            <div class="testimonial-author">
                                <strong>Amina H.</strong>
                                <span>Kisumu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- FAQs Section -->
        <?php if (!empty($faqs)): ?>
        <section class="faqs-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Frequently Asked Questions</h2>
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <div class="accordion" id="faqAccordion">
                            <?php foreach ($faqs as $index => $faq): ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $faq['id']; ?>">
                                            <?php echo htmlspecialchars($faq['question']); ?>
                                        </button>
                                    </h2>
                                    <div id="faq<?php echo $faq['id']; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
        
        <!-- Follow Us Section -->
        <section class="follow-us-section mt-5 mb-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="follow-us-card">
                            <h2 class="section-title">📢 Follow Us for More News</h2>
                            <p class="section-subtitle">Stay connected with Mombasa Foot Soldiers</p>
                            <p class="motto-text-section mb-3">Where Passion Meets the Road</p>
                            <div class="contact-info">
                                <p class="contact-text">
                                    <strong>Reach us through:</strong><br>
                                    📱 Phone: <a href="tel:+254757727570" class="contact-link">0757 727 570</a><br>
                                    📧 Email: <a href="mailto:mombasafootsoldiersassociation@gmail.com" class="contact-link">mombasafootsoldiersassociation@gmail.com</a>
                                </p>
                                <div class="social-icons mt-4">
                                    <a href="https://www.instagram.com/mo.fo.sa_1?igsh=MWtxcTgwNmpoZmJ6MQ==" target="_blank" class="social-icon" aria-label="Instagram">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                        </svg>
                                    </a>
                                    <a href="http://tiktok.com/@mombasa_footsoldiers" target="_blank" class="social-icon" aria-label="TikTok">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                        </svg>
                                    </a>
                                    <a href="https://www.youtube.com/@mombasafootsoldiers" target="_blank" class="social-icon" aria-label="YouTube">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                    </a>
                                    <a href="https://www.facebook.com/profile.php?id=61554333053056" target="_blank" class="social-icon" aria-label="Facebook">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="footer-logo">
                    <p class="footer-text mb-2">
                        <strong>MOFOSA</strong>
                    </p>
                    <p class="footer-copyright">
                        &copy; <span id="currentYear"></span> All rights reserved.
                    </p>
                    <div class="social-icons-footer mt-3">
                        <a href="https://www.instagram.com/mo.fo.sa_1?igsh=MWtxcTgwNmpoZmJ6MQ==" target="_blank" class="social-icon-footer" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="http://tiktok.com/@mombasa_footsoldiers" target="_blank" class="social-icon-footer" aria-label="TikTok">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com/@mombasafootsoldiers" target="_blank" class="social-icon-footer" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=61554333053056" target="_blank" class="social-icon-footer" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- AI Assistant Chatbot -->
    <div class="chatbot-container" id="chatbotContainer">
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <div class="chatbot-header-content">
                    <div class="chatbot-avatar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                        </svg>
                    </div>
                    <div class="chatbot-header-text">
                        <h4>MOFOSA Assistant</h4>
                        <span class="chatbot-status">Online</span>
                    </div>
                </div>
                <button class="chatbot-close" id="chatbotClose" aria-label="Close chat">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                    </svg>
                </button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="chatbot-message bot-message">
                    <div class="message-avatar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        </svg>
                    </div>
                    <div class="message-content">
                        <p>Hello! 👋 How can I help you today?</p>
                    </div>
                </div>
            </div>
            <div class="chatbot-input-area">
                <input type="text" id="chatbotInput" class="chatbot-input" placeholder="Type your message..." autocomplete="off">
                <button class="chatbot-send" id="chatbotSend" aria-label="Send message">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                        <path d="M1 8a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13A.5.5 0 0 1 1 8z"/>
                    </svg>
                </button>
            </div>
        </div>
        <button class="chatbot-toggle" id="chatbotToggle" aria-label="Open AI assistant">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 24 24">
                <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/>
                <path d="M7 9h2v2H7zm4 0h2v2h-2zm4 0h2v2h-2z"/>
            </svg>
            <span class="chatbot-notification" id="chatbotNotification"></span>
        </button>
    </div>

    <!-- WhatsApp Channel Floating Button -->
    <a href="https://whatsapp.com/channel/0029VaiOyij2ZjClnK8C9E2J" target="_blank" class="whatsapp-float" aria-label="Join our WhatsApp Channel">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
        </svg>
    </a>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/chatbot.js"></script>
    <script>
        // Dynamic bus URLs from database
        const busUrls = <?php echo json_encode($bus_urls_js); ?>;
        
        // Update bus card click handlers
        document.addEventListener('DOMContentLoaded', function() {
            const busCards = document.querySelectorAll('.bus-card');
            busCards.forEach(card => {
                const busSlug = card.getAttribute('data-bus');
                if (busUrls[busSlug]) {
                    card.style.cursor = 'pointer';
                    card.addEventListener('click', function() {
                        window.open(busUrls[busSlug], '_blank');
                    });
                }
            });
        });
        
        // Set copyright year
        document.getElementById('currentYear').textContent = new Date().getFullYear();
        
        // Track advertisement clicks
        function trackAdClick(adId) {
            fetch('track-ad-click.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ ad_id: adId })
            }).catch(err => console.error('Error tracking ad click:', err));
        }
    </script>
</body>
</html>

