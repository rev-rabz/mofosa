<?php
require_once __DIR__ . '/admin/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - MOFOSA</title>
    <link rel="icon" type="image/png" href="assets/images/MOFOSA-removebg-preview.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .service-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            height: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 0;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .service-number {
            display: inline-block;
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 45px;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .service-title {
            color: #B8860B;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .service-description {
            color: #333;
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        .service-subtitle {
            color: #DAA520;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 10px;
            margin-top: 20px;
        }
        .service-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .service-list li {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.7;
            padding: 6px 0;
            padding-left: 25px;
            position: relative;
        }
        
        @media (max-width: 768px) {
            .service-card {
                padding: 20px;
            }
            .service-title {
                font-size: 1.3rem;
            }
            .service-description {
                font-size: 0.95rem;
            }
        }
        .service-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #DAA520;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .contact-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-top: 40px;
        }
        .contact-title {
            color: #B8860B;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-align: center;
        }
        .contact-intro {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.8;
            text-align: center;
            margin-bottom: 30px;
        }
        .contact-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #333;
            font-size: 1.1rem;
        }
        .contact-item i {
            color: #DAA520;
            font-size: 1.5rem;
        }
        .contact-item a {
            color: #B8860B;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .contact-item a:hover {
            color: #DAA520;
        }
        
        @media (max-width: 768px) {
            .service-card {
                padding: 20px;
            }
            .service-title {
                font-size: 1.3rem;
            }
            .service-description {
                font-size: 0.95rem;
            }
            .contact-section {
                padding: 30px 20px;
            }
            .contact-title {
                font-size: 1.6rem;
            }
            .contact-intro {
                font-size: 1rem;
            }
            .contact-info {
                flex-direction: column;
                gap: 20px;
            }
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
                <a href="services.php" class="nav-link active">Services</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="advertising.php" class="nav-link">Advertising</a>
                <a href="blog.php" class="nav-link">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link">Report Issue</a>
            </div>
        </nav>
        
        <header class="text-center mb-5">
            <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="logo mb-4">
            <h1 class="display-4 fw-bold mb-2">Our Services</h1>
            <p class="motto-text mb-3">Where Passion Meets the Road</p>
        </header>

        <!-- Services Section -->
        <section class="services-section mb-5">
            <div class="container">
                <div class="row g-4">
                    <!-- Service 1: Social Media Management -->
                    <div class="col-lg-6">
                        <div class="service-card">
                            <span class="service-number">1</span>
                            <h2 class="service-title">Social Media Management</h2>
                            <p class="service-description">
                                This involves managing and growing a brand's social media presence to build visibility, engagement, and trust.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Content planning and strategy</li>
                                <li>Content creation (graphics, videos, captions)</li>
                                <li>Posting and scheduling</li>
                                <li>Community management and audience engagement</li>
                                <li>Page growth and brand visibility</li>
                                <li>Performance tracking and reporting</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Service 2: Digital Marketing -->
                    <div class="col-lg-6">
                        <div class="service-card">
                            <span class="service-number">2</span>
                            <h2 class="service-title">Digital Marketing (Online Marketing)</h2>
                            <p class="service-description">
                                This involves promoting a brand online to reach, attract, and convert the right audience.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Social media advertising campaigns</li>
                                <li>Online brand awareness campaigns</li>
                                <li>Lead generation and conversion marketing</li>
                                <li>Influencer and digital collaborations</li>
                                <li>Campaign analytics and optimization</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Service 3: Ground Marketing & Activations -->
                    <div class="col-lg-6">
                        <div class="service-card">
                            <span class="service-number">3</span>
                            <h2 class="service-title">Ground Marketing & Activations</h2>
                            <p class="service-description">
                                This involves physically taking the brand to the target audience for direct engagement and impact.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Roadshows and brand activations</li>
                                <li>Product launches and physical promotions</li>
                                <li>On-ground customer engagement</li>
                                <li>Event-based marketing and sampling</li>
                                <li>Brand visibility setups and materials</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Service 4: Integrated Marketing Solutions -->
                    <div class="col-lg-6">
                        <div class="service-card">
                            <span class="service-number">4</span>
                            <h2 class="service-title">Integrated Marketing Solutions</h2>
                            <p class="service-description">
                                This involves combining online and offline marketing strategies for maximum reach and consistency.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Unified campaign planning and execution</li>
                                <li>Consistent brand messaging across platforms</li>
                                <li>Driving online engagement from physical activations</li>
                                <li>Performance monitoring and impact measurement</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Service 5: Content Creation & Branding -->
                    <div class="col-lg-6">
                        <div class="service-card">
                            <span class="service-number">5</span>
                            <h2 class="service-title">Content Creation & Branding</h2>
                            <p class="service-description">
                                This involves creating visual and written content that clearly communicates a brand's identity.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Graphic design and brand visuals</li>
                                <li>Video production and short-form content</li>
                                <li>Brand messaging and storytelling</li>
                                <li>Captions, copywriting, and content themes</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Service 6: Media Coverage & Brand Publicity -->
                    <div class="col-lg-6">
                        <div class="service-card">
                            <span class="service-number">6</span>
                            <h2 class="service-title">Media Coverage & Brand Publicity</h2>
                            <p class="service-description">
                                This involves increasing brand visibility through media exposure and strategic publicity.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Media coverage for events and campaigns</li>
                                <li>Brand features, highlights, and announcements</li>
                                <li>Press-style content and publicity materials</li>
                                <li>Online and social media exposure</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Service 7: Campaign Strategy & Consultancy -->
                    <div class="col-lg-12">
                        <div class="service-card">
                            <span class="service-number">7</span>
                            <h2 class="service-title">Campaign Strategy & Consultancy</h2>
                            <p class="service-description">
                                This involves planning and advising on marketing strategies that align with business goals.
                            </p>
                            <p class="service-subtitle">We handle:</p>
                            <ul class="service-list">
                                <li>Marketing campaign planning</li>
                                <li>Audience research and targeting</li>
                                <li>Brand positioning and messaging strategy</li>
                                <li>Campaign performance review and recommendations</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Us Section -->
        <section class="contact-section">
            <div class="container">
                <h2 class="contact-title">Contact Us</h2>
                <p class="contact-intro">
                    Interested in our services? We'd love to hear from you! Get in touch with us to discuss how we can help grow your brand and reach your marketing goals.
                </p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>Phone: <a href="tel:+254757727570">0757 727 570</a></span>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <span>Email: <a href="mailto:info@mofosa.co.ke">info@mofosa.co.ke</a></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Follow Us Section -->
        <section class="follow-us-section mt-5 mb-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="follow-us-card">
                            <h2 class="section-title">📢 Follow Us for More News</h2>
                            <p class="section-subtitle">Stay connected with Mombasa Foot Soldiers</p>
                            <p class="motto-text-section mb-3">Where Passion Meets the Road</p>
                            <div class="contact-info" style="display: block; text-align: center;">
                                <p class="contact-text">
                                    <strong>Reach us through:</strong><br>
                                    📱 Phone: <a href="tel:+254757727570" class="contact-link">0757 727 570</a><br>
                                    📧 Email: <a href="mailto:mombasafootsoldiersassociation@gmail.com" class="contact-link">mombasafootsoldiersassociation@gmail.com</a>
                                </p>
                            </div>
                            <div class="social-icons mt-4" style="display: flex; justify-content: center; gap: 15px; width: 100%;">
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
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="footer-logo">
                    <p class="footer-text mb-2">
                        <strong>MOFOSA</strong>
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

    <!-- WhatsApp Channel Floating Button -->
    <a href="https://whatsapp.com/channel/0029VaiOyij2ZjClnK8C9E2J" target="_blank" class="whatsapp-float" aria-label="Join our WhatsApp Channel">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
        </svg>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        // Set copyright year
        document.getElementById('copyrightYear').textContent = new Date().getFullYear();
    </script>
</body>
</html>
