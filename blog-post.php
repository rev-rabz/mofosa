<?php
require_once __DIR__ . '/admin/config.php';

$pdo = getDB();

// Get post slug from URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: blog.php');
    exit;
}

// Get the post
$published_where = getPublishedWhereClause();
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND $published_where");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: blog.php');
    exit;
}

// Get recent posts for sidebar
$recent_stmt = $pdo->prepare("SELECT id, title, slug, created_at FROM blog_posts WHERE $published_where AND id != ? ORDER BY created_at DESC LIMIT 5");
$recent_stmt->execute([$post['id']]);
$recent_posts = $recent_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - MOFOSA Blog</title>
    <meta name="description" content="<?php echo htmlspecialchars($post['excerpt'] ?: substr(strip_tags($post['content']), 0, 160)); ?>">
    <link rel="icon" type="image/png" href="assets/images/MOFOSA-removebg-preview.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .blog-post-header {
            background: linear-gradient(135deg, rgba(184, 134, 11, 0.9) 0%, rgba(218, 165, 32, 0.9) 100%);
            color: white;
            padding: 80px 0 60px;
            margin-bottom: 50px;
            text-align: center;
        }
        .blog-post-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }
        .blog-post-meta {
            color: rgba(255,255,255,0.9);
            font-size: 1rem;
        }
        .blog-post-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .blog-post-content img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 30px 0;
        }
        .blog-post-content h2 {
            color: #B8860B;
            font-weight: 700;
            margin-top: 40px;
            margin-bottom: 20px;
        }
        .blog-post-content h3 {
            color: #DAA520;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .blog-post-content p {
            margin-bottom: 20px;
            color: #333;
        }
        .blog-post-content ul, .blog-post-content ol {
            margin-bottom: 20px;
            padding-left: 30px;
        }
        .blog-post-content li {
            margin-bottom: 10px;
        }
        .blog-sidebar {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .blog-sidebar h4 {
            color: #B8860B;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #DAA520;
        }
        .recent-post-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .recent-post-item:last-child {
            border-bottom: none;
        }
        .recent-post-item a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
            transition: color 0.3s;
        }
        .recent-post-item a:hover {
            color: #DAA520;
        }
        .recent-post-date {
            color: #999;
            font-size: 0.85rem;
        }
        .back-to-blog {
            color: #DAA520;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 30px;
            transition: color 0.3s;
        }
        .back-to-blog:hover {
            color: #B8860B;
        }
        .featured-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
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
                <a href="#" class="menu-item bus-logo-item" data-bus="janam-express">
                    <img src="assets/images/janam logo.png" alt="Janam Express" class="bus-menu-logo">
                    <span>Janam Express</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="buscar">
                    <img src="assets/images/buscar logo.png" alt="Buscar" class="bus-menu-logo">
                    <span>Buscar</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="coast-bus">
                    <img src="assets/images/coast bus logo.png" alt="Coast Bus" class="bus-menu-logo">
                    <span>Coast Bus</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="dataliner">
                    <img src="assets/images/dataliner.png" alt="Dataliner" class="bus-menu-logo">
                    <span>Dataliner</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="dreamline">
                    <img src="assets/images/dreamline.png" alt="Dreamline" class="bus-menu-logo">
                    <span>Dreamline</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="easy-coach">
                    <img src="assets/images/easy coach.png" alt="Easy Coach" class="bus-menu-logo">
                    <span>Easy Coach</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="ena-coach">
                    <img src="assets/images/ena coach.png" alt="Ena Coach" class="bus-menu-logo">
                    <span>Ena Coach</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="greenline">
                    <img src="assets/images/greenline.png" alt="Greenline" class="bus-menu-logo">
                    <span>Greenline</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="guardian">
                    <img src="assets/images/guardian angel.png" alt="Guardian" class="bus-menu-logo">
                    <span>Guardian</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="kiia-one">
                    <img src="assets/images/kidia one express.png" alt="Kidia One" class="bus-menu-logo">
                    <span>Kidia One</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="mash-poa">
                    <img src="assets/images/mash poa.png" alt="Mash POA" class="bus-menu-logo">
                    <span>Mash POA</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="mombasa-raha">
                    <img src="assets/images/mombasa raha.png" alt="Mombasa Raha" class="bus-menu-logo">
                    <span>Mombasa Raha</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="moyale-liner">
                    <img src="assets/images/moyale liner.png" alt="Moyale Liner" class="bus-menu-logo">
                    <span>Moyale Liner</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="nyamira-express">
                    <img src="assets/images/nyamira.png" alt="Nyamira Express" class="bus-menu-logo">
                    <span>Nyamira Express</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="randa-coach">
                    <img src="assets/images/randa coach.png" alt="Randa Coach" class="bus-menu-logo">
                    <span>Randa Coach</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="royal-liner">
                    <img src="assets/images/royal liner.png" alt="Royal Liner" class="bus-menu-logo">
                    <span>Royal Liner</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="tahmeed-coach">
                    <img src="assets/images/tahmeed.png" alt="Tahmeed Coach" class="bus-menu-logo">
                    <span>Tahmeed Coach</span>
                </a>
                <a href="#" class="menu-item bus-logo-item" data-bus="tawakal-coach">
                    <img src="assets/images/tawakal.png" alt="Tawakal Coach" class="bus-menu-logo">
                    <span>Tawakal Coach</span>
                </a>
            </div>
        </div>
        <div class="mobile-menu-overlay" id="menuOverlay"></div>
    </nav>

    <!-- Blog Post Header -->
    <div class="blog-post-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($post['title']); ?></h1>
            <div class="blog-post-meta">
                <span><?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                <?php if ($post['author']): ?>
                    <span> • by <?php echo htmlspecialchars($post['author']); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <!-- Navigation -->
        <nav class="main-nav mb-4">
            <div class="nav-container">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="advertising.php" class="nav-link">Advertising</a>
                <a href="blog.php" class="nav-link active">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link">Report Issue</a>
            </div>
        </nav>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <a href="blog.php" class="back-to-blog">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Back to Blog
                </a>

                <?php 
                $is_newsletter = ($post['post_type'] ?? 'blog') === 'newsletter';
                ?>
                
                <?php if ($is_newsletter && $post['pdf_file']): ?>
                    <!-- Newsletter PDF Download Section -->
                    <div class="blog-post-content text-center" style="padding: 60px 40px;">
                        <div style="font-size: 5rem; color: #dc3545; margin-bottom: 30px;">
                            <i class="bi bi-file-pdf"></i>
                        </div>
                        <h2 style="color: #333; margin-bottom: 20px;"><?php echo htmlspecialchars($post['title']); ?></h2>
                        <?php if ($post['excerpt'] || $post['content']): ?>
                            <p style="color: #666; font-size: 1.1rem; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">
                                <?php echo htmlspecialchars($post['excerpt'] ?: strip_tags($post['content'])); ?>
                            </p>
                        <?php endif; ?>
                        <a href="<?php echo htmlspecialchars(getAssetUrl($post['pdf_file'])); ?>" target="_blank" class="btn btn-danger btn-lg" style="padding: 15px 40px; font-size: 1.1rem; border-radius: 30px;">
                            <i class="bi bi-download"></i> Download PDF Newsletter
                        </a>
                        <p class="text-muted mt-3">
                            <small>Published: <?php echo date('F d, Y', strtotime($post['created_at'])); ?></small>
                        </p>
                    </div>
                <?php else: ?>
                    <?php if ($post['video_file']): ?>
                        <div class="blog-video-container mb-4">
                            <video controls class="blog-video" style="width: 100%; max-height: 500px; border-radius: 10px;">
                                <source src="<?php echo htmlspecialchars(getAssetUrl($post['video_file'])); ?>" type="video/<?php echo pathinfo($post['video_file'], PATHINFO_EXTENSION); ?>">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    <?php elseif ($post['featured_image']): ?>
                        <img src="<?php echo htmlspecialchars(getAssetUrl($post['featured_image'])); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="featured-image">
                    <?php endif; ?>
                    <div class="blog-post-content">
                        <?php echo htmlspecialchars_decode($post['content']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="blog-sidebar">
                    <h4>Recent Posts</h4>
                    <?php if (empty($recent_posts)): ?>
                        <p class="text-muted">No other posts yet</p>
                    <?php else: ?>
                        <?php foreach ($recent_posts as $recent): ?>
                            <div class="recent-post-item">
                                <a href="blog-post.php?slug=<?php echo htmlspecialchars($recent['slug']); ?>">
                                    <?php echo htmlspecialchars($recent['title']); ?>
                                </a>
                                <div class="recent-post-date">
                                    <?php echo date('M d, Y', strtotime($recent['created_at'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="blog-sidebar">
                    <h4>Stay Connected</h4>
                    <p>Follow us for the latest updates and travel news!</p>
                    <div class="social-icons-footer mt-3">
                        <a href="https://www.instagram.com/mo.fo.sa_1?igsh=MWtxcTgwNmpoZmJ6MQ==" target="_blank" class="social-icon-footer" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="http://tiktok.com/@mombasa_footsoldiers" target="_blank" class="social-icon-footer" aria-label="TikTok">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com/@mombasafootsoldiers" target="_blank" class="social-icon-footer" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=61554333053056" target="_blank" class="social-icon-footer" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="footer-logo">
                    <p class="footer-text mt-2 mb-2">Your trusted bus booking portal</p>
                    <p class="footer-text mb-2">
                        <strong>MOFOSA</strong> - Bus Booking Portal
                    </p>
                    <p class="footer-copyright">
                        &copy; <span id="copyrightYear"></span> All rights reserved.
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
        // Set copyright year
        document.getElementById('copyrightYear').textContent = new Date().getFullYear();
    </script>
</body>
</html>

