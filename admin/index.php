<?php
require_once 'config.php';
requireLogin();

$pdo = getDB();

// Get comprehensive stats
$gallery_count = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
$gallery_recent = $pdo->query("SELECT COUNT(*) FROM gallery WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

$bus_total = $pdo->query("SELECT COUNT(*) FROM bus_companies")->fetchColumn();
$bus_active = $pdo->query("SELECT COUNT(*) FROM bus_companies WHERE is_active = 1")->fetchColumn();
$bus_inactive = $bus_total - $bus_active;

$blog_total = $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
$published_where = getPublishedWhereClause();
$blog_published = $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE $published_where")->fetchColumn();
$blog_drafts = $blog_total - $blog_published;
$blog_recent = $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

$ad_total = $pdo->query("SELECT COUNT(*) FROM advertisements")->fetchColumn();
$ad_active = $pdo->query("SELECT COUNT(*) FROM advertisements WHERE is_active = 1")->fetchColumn();
$ad_inactive = $ad_total - $ad_active;

// Get site statistics
$today = date('Y-m-d');
$today_stmt = $pdo->prepare("SELECT * FROM site_statistics WHERE stat_date = ?");
$today_stmt->execute([$today]);
$today_stats = $today_stmt->fetch();
$total_page_views = $pdo->query("SELECT SUM(page_views) FROM site_statistics")->fetchColumn() ?: 0;
$total_unique_visitors = $pdo->query("SELECT SUM(unique_visitors) FROM site_statistics")->fetchColumn() ?: 0;
$total_ad_views = $pdo->query("SELECT SUM(ad_views) FROM site_statistics")->fetchColumn() ?: 0;
$total_ad_clicks = $pdo->query("SELECT SUM(ad_clicks) FROM site_statistics")->fetchColumn() ?: 0;
$total_form_submissions = $pdo->query("SELECT SUM(form_submissions) FROM site_statistics")->fetchColumn() ?: 0;
$pending_reports = $pdo->query("SELECT COUNT(*) FROM misconduct_reports WHERE status = 'pending'")->fetchColumn();
$total_reports = $pdo->query("SELECT COUNT(*) FROM misconduct_reports")->fetchColumn();

// Get recent activity
$recent_gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 3")->fetchAll();
$recent_buses = $pdo->query("SELECT * FROM bus_companies ORDER BY created_at DESC LIMIT 3")->fetchAll();
$recent_posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 3")->fetchAll();
$recent_ads = $pdo->query("SELECT * FROM advertisements ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MOFOSA Admin</title>
    <link rel="icon" type="image/png" href="<?php echo getAssetUrl('images/MOFOSA-removebg-preview.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f5f5f5;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }
        .main-content {
            padding: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 40px;
            color: #DAA520;
        }
        .header-bar {
            background: white;
            padding: 15px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card {
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: none;
        }
        .card-header {
            background: #f8f9fa;
            border-bottom: 2px solid #DAA520;
            font-weight: 600;
        }
        .list-group-item {
            border: none;
            border-bottom: 1px solid #eee;
            padding: 15px;
        }
        .list-group-item:last-child {
            border-bottom: none;
        }
        .bg-primary {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%) !important;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <!-- Main Content -->
            <div class="col-md-9 main-content">
                <div class="header-bar">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Dashboard</h4>
                        <span>Welcome, <?php 
                            $current_admin = getCurrentAdmin();
                            echo htmlspecialchars($current_admin ? ($current_admin['full_name'] ?: $current_admin['username']) : ($_SESSION['admin_username'] ?? 'Admin'));
                        ?></span>
                    </div>
                </div>
                
                <h2 class="mb-4">Overview</h2>
                
                <!-- Site Statistics -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="mb-3"><i class="bi bi-graph-up"></i> Site Statistics</h5>
                                <div class="row text-center">
                                    <div class="col-md-2">
                                        <h4><?php echo number_format($total_page_views); ?></h4>
                                        <p class="mb-0">Page Views</p>
                                    </div>
                                    <div class="col-md-2">
                                        <h4><?php echo number_format($total_unique_visitors); ?></h4>
                                        <p class="mb-0">Unique Visitors</p>
                                    </div>
                                    <div class="col-md-2">
                                        <h4><?php echo number_format($total_ad_views); ?></h4>
                                        <p class="mb-0">Ad Views</p>
                                    </div>
                                    <div class="col-md-2">
                                        <h4><?php echo number_format($total_ad_clicks); ?></h4>
                                        <p class="mb-0">Ad Clicks</p>
                                    </div>
                                    <div class="col-md-2">
                                        <h4><?php echo number_format($total_form_submissions); ?></h4>
                                        <p class="mb-0">Form Submissions</p>
                                    </div>
                                    <div class="col-md-2">
                                        <h4><?php echo $total_reports; ?></h4>
                                        <p class="mb-0">Reports</p>
                                        <?php if ($pending_reports > 0): ?>
                                            <small class="badge bg-warning"><?php echo $pending_reports; ?> pending</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Summary Stats -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="mb-3"><i class="bi bi-collection"></i> Content Overview</h5>
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <h4><?php echo $gallery_count; ?></h4>
                                        <p class="mb-0">Total Photos</p>
                                    </div>
                                    <div class="col-md-3">
                                        <h4><?php echo $bus_total; ?></h4>
                                        <p class="mb-0">Total Bus Companies</p>
                                    </div>
                                    <div class="col-md-3">
                                        <h4><?php echo $blog_total; ?></h4>
                                        <p class="mb-0">Total Blog Posts</p>
                                    </div>
                                    <div class="col-md-3">
                                        <h4><?php echo $ad_total; ?></h4>
                                        <p class="mb-0">Total Advertisements</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3><?php echo $gallery_count; ?></h3>
                                    <p class="text-muted mb-0">Gallery Photos</p>
                                    <?php if ($gallery_recent > 0): ?>
                                        <small class="text-success">+<?php echo $gallery_recent; ?> this week</small>
                                    <?php endif; ?>
                                </div>
                                <div class="stat-icon">
                                    <i class="bi bi-images"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3><?php echo $bus_active; ?></h3>
                                    <p class="text-muted mb-0">Active Bus Companies</p>
                                    <small class="text-muted"><?php echo $bus_total; ?> total</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="bi bi-bus-front"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3><?php echo $blog_published; ?></h3>
                                    <p class="text-muted mb-0">Published Posts</p>
                                    <small class="text-muted"><?php echo $blog_drafts; ?> drafts</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="bi bi-newspaper"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3><?php echo $ad_active; ?></h3>
                                    <p class="text-muted mb-0">Active Ads</p>
                                    <small class="text-muted"><?php echo $ad_total; ?> total</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="bi bi-megaphone"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity Section -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Gallery Photos</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_gallery)): ?>
                                    <p class="text-muted mb-0">No gallery photos yet</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_gallery as $photo): ?>
                                            <div class="list-group-item d-flex align-items-center">
                                                <?php if ($photo['image_path']): ?>
                                                    <img src="<?php echo htmlspecialchars(getAssetUrl($photo['image_path'])); ?>" 
                                                         alt="<?php echo htmlspecialchars($photo['title'] ?: 'Photo'); ?>" 
                                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 15px;">
                                                <?php endif; ?>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($photo['title'] ?: 'Untitled Photo'); ?></h6>
                                                    <small class="text-muted"><?php echo date('M d, Y', strtotime($photo['created_at'])); ?></small>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Blog Posts</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_posts)): ?>
                                    <p class="text-muted mb-0">No blog posts yet</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_posts as $post): ?>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($post['title']); ?></h6>
                                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></small>
                                                    </div>
                                                    <?php if ($post['published']): ?>
                                                        <span class="badge bg-success">Published</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Draft</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Bus Companies</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_buses)): ?>
                                    <p class="text-muted mb-0">No bus companies yet</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_buses as $bus): ?>
                                            <div class="list-group-item d-flex align-items-center">
                                                <?php if ($bus['logo_path']): ?>
                                                    <img src="<?php echo htmlspecialchars(getAssetUrl($bus['logo_path'])); ?>" 
                                                         alt="<?php echo htmlspecialchars($bus['name']); ?>" 
                                                         style="width: 40px; height: 40px; object-fit: contain; margin-right: 15px;">
                                                <?php endif; ?>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($bus['name']); ?></h6>
                                                    <small class="text-muted"><?php echo date('M d, Y', strtotime($bus['created_at'])); ?></small>
                                                </div>
                                                <?php if ($bus['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Advertisements</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_ads)): ?>
                                    <p class="text-muted mb-0">No advertisements yet</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_ads as $ad): ?>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($ad['title']); ?></h6>
                                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($ad['created_at'])); ?></small>
                                                    </div>
                                                    <?php if ($ad['is_active']): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Quick Actions</h5>
                                <div class="d-grid gap-2 d-md-flex">
                                    <a href="gallery.php?action=add" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Add Gallery Photo
                                    </a>
                                    <a href="bus-companies.php?action=add" class="btn btn-success">
                                        <i class="bi bi-plus-circle"></i> Add Bus Company
                                    </a>
                                    <a href="blog.php?action=add" class="btn btn-info">
                                        <i class="bi bi-plus-circle"></i> Create Blog Post
                                    </a>
                                    <a href="advertisements.php?action=add" class="btn btn-warning">
                                        <i class="bi bi-plus-circle"></i> Add Advertisement
                                    </a>
                                    <?php if ($pending_reports > 0): ?>
                                        <a href="misconduct-reports.php?filter=pending" class="btn btn-danger">
                                            <i class="bi bi-shield-exclamation"></i> View Reports (<?php echo $pending_reports; ?>)
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
