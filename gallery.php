<?php
require_once __DIR__ . '/admin/config.php';

$pdo = getDB();

// Get all gallery photos
$photos = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();

// Prepare media array for lightbox
$gallery_media = [];
foreach ($photos as $index => $photo) {
    $gallery_media[] = [
        'path' => getAssetUrl($photo['image_path']),
        'type' => $photo['media_type'] ?? 'image'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - MOFOSA Bus Booking Portal</title>
    <link rel="icon" type="image/png" href="assets/images/MOFOSA-removebg-preview.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <!-- Bus Company Links will be loaded dynamically -->
            </div>
        </div>
        <div class="mobile-menu-overlay" id="menuOverlay"></div>
    </nav>

    <div class="container py-5">
        <!-- Navigation -->
        <nav class="main-nav mb-4">
            <div class="nav-container">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="gallery.php" class="nav-link active">Gallery</a>
                <a href="advertising.php" class="nav-link">Advertising</a>
                <a href="blog.php" class="nav-link">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link">Report Issue</a>
            </div>
        </nav>
        
        <header class="text-center mb-5">
            <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="logo mb-4">
            <h1 class="display-4 fw-bold mb-2">MOFOSA Gallery</h1>
            <p class="motto-text mb-3">Where Passion Meets the Road</p>
        </header>

        <!-- Gallery Section -->
        <section class="gallery-section mb-5">
            <div class="container">
                <?php if (empty($photos)): ?>
                    <div class="text-center py-5">
                        <h3 class="text-white mb-3">No Media Yet</h3>
                        <p class="text-white">Check back soon for gallery updates!</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($photos as $index => $photo): ?>
                            <div class="col-lg-4 col-md-6">
                                <div class="gallery-item">
                                    <div class="gallery-image-wrapper">
                                        <?php 
                                        $media_type = $photo['media_type'] ?? 'image';
                                        if ($media_type === 'video'): 
                                        ?>
                                            <video class="gallery-img" preload="metadata" style="width: 100%; height: 100%; object-fit: cover;">
                                                <source src="<?php echo htmlspecialchars(getAssetUrl($photo['image_path'])); ?>" type="video/<?php echo pathinfo($photo['image_path'], PATHINFO_EXTENSION); ?>">
                                            </video>
                                            <div class="video-play-icon" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 48px; z-index: 2;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                    <path d="M6.271 3.855a.5.5 0 1 1 .896-.518l6 10.5a.5.5 0 0 1-.896.518l-6-10.5z"/>
                                                    <path d="M6.271 3.855a.5.5 0 1 1 .896-.518l6 10.5a.5.5 0 0 1-.896.518l-6-10.5z"/>
                                                    <path d="M6 12.796V3.204L11.481 8 6 12.796zm.659.753 5.48-4.796a1 1 0 0 0 0-1.506L6.66 2.451C6.011 1.885 5 2.345 5 3.204v9.592a1 1 0 0 0 1.659.753z"/>
                                                </svg>
                                            </div>
                                        <?php else: ?>
                                            <img src="<?php echo htmlspecialchars(getAssetUrl($photo['image_path'])); ?>" 
                                                 alt="<?php echo htmlspecialchars($photo['title'] ?: 'MOFOSA Gallery Image ' . ($index + 1)); ?>" 
                                                 class="gallery-img">
                                        <?php endif; ?>
                                        <div class="gallery-overlay">
                                            <button class="gallery-btn" onclick="openLightbox(<?php echo $index + 1; ?>)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM2.04 4.326c.325 1.39 1.436 2.42 2.825 2.76.588.16.9.586.9 1.2 0 .633-.384 1.144-.9 1.2-.825.09-1.5.45-1.5 1.2 0 .65.525 1.2 1.2 1.2.9 0 1.5-.6 1.5-1.2 0-.633-.384-1.144-.9-1.2-.825-.09-1.5-.45-1.5-1.2 0-.65.525-1.2 1.2-1.2z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <?php if ($photo['title'] || $photo['description']): ?>
                                        <div class="gallery-caption mt-2 text-center">
                                            <?php if ($photo['title']): ?>
                                                <h5 class="text-white mb-1"><?php echo htmlspecialchars($photo['title']); ?></h5>
                                            <?php endif; ?>
                                            <?php if ($photo['description']): ?>
                                                <p class="text-white-50 small mb-0"><?php echo htmlspecialchars($photo['description']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Lightbox Modal -->
    <div class="lightbox-modal" id="lightboxModal">
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
            <button class="lightbox-prev" onclick="changeImage(-1)">&#10094;</button>
            <button class="lightbox-next" onclick="changeImage(1)">&#10095;</button>
            <img src="" alt="Gallery Image" id="lightboxImage" style="display: none;">
            <video id="lightboxVideo" controls style="display: none; max-width: 90%; max-height: 90%;">
                <source src="" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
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
    <script src="assets/js/gallery.js"></script>
    <script src="assets/js/chatbot.js"></script>
    <script>
        // Gallery media array for lightbox
        const galleryMedia = <?php echo json_encode($gallery_media); ?>;
        let currentImageIndex = 0;

        function openLightbox(index) {
            currentImageIndex = index - 1;
            const modal = document.getElementById('lightboxModal');
            const img = document.getElementById('lightboxImage');
            img.src = galleryImages[currentImageIndex];
            modal.style.display = 'block';
        }

        function closeLightbox() {
            document.getElementById('lightboxModal').style.display = 'none';
        }

        function changeImage(direction) {
            currentImageIndex += direction;
            if (currentImageIndex < 0) {
                currentImageIndex = galleryImages.length - 1;
            } else if (currentImageIndex >= galleryImages.length) {
                currentImageIndex = 0;
            }
            document.getElementById('lightboxImage').src = galleryImages[currentImageIndex];
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                changeImage(-1);
            } else if (e.key === 'ArrowRight') {
                changeImage(1);
            }
        });

        // Close on click outside
        document.getElementById('lightboxModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });

        // Set copyright year
        document.getElementById('copyrightYear').textContent = new Date().getFullYear();
    </script>
</body>
</html>

