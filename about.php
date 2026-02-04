<?php
require_once __DIR__ . '/admin/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us – MOFOSA</title>
    <link rel="icon" type="image/png" href="assets/images/MOFOSA-removebg-preview.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .csr-section {
            padding: 60px 0;
        }
        .csr-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .csr-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .csr-icon {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 20px;
        }
        .csr-title {
            color: #B8860B;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-align: center;
        }
        .csr-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: center;
        }
        .csr-link {
            color: #DAA520;
            text-decoration: none;
            font-weight: 600;
            display: block;
            text-align: center;
            transition: color 0.3s;
        }
        .csr-link:hover {
            color: #B8860B;
        }
        .csr-form-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .csr-partners-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .partner-item {
            padding: 20px;
            transition: transform 0.3s;
        }
        .partner-item:hover {
            transform: translateY(-5px);
        }
        .partner-logo {
            max-width: 100%;
            max-height: 100px;
            object-fit: contain;
            filter: grayscale(20%);
            transition: filter 0.3s;
        }
        .partner-item:hover .partner-logo {
            filter: grayscale(0%);
        }
        .partner-link {
            display: inline-block;
            text-decoration: none;
        }
        .partner-name {
            color: #B8860B;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .partner-description {
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        /* What We Offer Section Styling */
        .what-we-offer-wrapper {
            padding: 40px 20px;
            background: #FFD700;
            border-radius: 30px;
            margin: 40px 0;
        }
        
        .what-we-offer-card {
            background: #FFFFFF;
            border-radius: 40px;
            padding: 50px 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            position: relative;
        }
        
        .what-we-offer-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .what-we-offer-icon {
            width: 70px;
            height: 70px;
            background: #FFFACD;
            border: 3px solid #DAA520;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .icon-exclamation {
            font-size: 2.5rem;
            font-weight: 900;
            color: #DAA520;
            line-height: 1;
        }
        
        .what-we-offer-title {
            color: #333333;
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .what-we-offer-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px 60px;
        }
        
        .what-we-offer-item {
            text-align: left;
        }
        
        .what-we-offer-item-title {
            color: #DAA520;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 12px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .what-we-offer-item-text {
            color: #6c757d;
            font-size: 1rem;
            line-height: 1.6;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        @media (max-width: 768px) {
            .what-we-offer-wrapper {
                padding: 30px 15px;
                border-radius: 25px;
            }
            
            .what-we-offer-card {
                padding: 35px 25px;
                border-radius: 30px;
            }
            
            .what-we-offer-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                margin-bottom: 30px;
            }
            
            .what-we-offer-icon {
                width: 60px;
                height: 60px;
            }
            
            .icon-exclamation {
                font-size: 2rem;
            }
            
            .what-we-offer-title {
                font-size: 1.6rem;
            }
            
            .what-we-offer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .what-we-offer-item-title {
                font-size: 1.2rem;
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

    <div class="container py-5">
        <!-- Navigation -->
        <nav class="main-nav mb-4">
            <div class="nav-container">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link active">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="advertising.php" class="nav-link">Advertising</a>
                <a href="blog.php" class="nav-link">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link">Report Issue</a>
            </div>
        </nav>
        
        <header class="text-center mb-5">
            <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="logo mb-4">
            <h1 class="display-4 fw-bold mb-2">About Us – MOFOSA</h1>
            <p class="motto-text mb-3">Where Passion Meets the Road</p>
        </header>

        <!-- About Us Section -->
        <section class="about-section mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-9">
                        <div class="about-content">
                            <div class="about-intro mb-5">
                                <p class="about-intro-text" style="font-size: 1.1rem; line-height: 1.8; color: #1a1a1a; font-weight: 500;">
                                    MOFOSA (Mombasa Footsoldiers Association) is your go-to platform for everything transport. We cover buses, fleet updates, industry trends, and the people behind the wheels — from drivers to operators.
                                </p>
                                <p class="about-intro-text" style="font-size: 1.1rem; line-height: 1.8; margin-top: 20px; color: #1a1a1a; font-weight: 500;">
                                    Our mission is simple: keep the transport community informed, connected, and ahead of the game. Through news, insights, vehicle spotlights, and interactive content, MOFOSA ensures you never miss a beat in the ever-evolving transport scene.
                                </p>
                            </div>

                            <div class="what-we-offer-wrapper mb-5">
                                <div class="what-we-offer-card">
                                    <div class="what-we-offer-header">
                                        <div class="what-we-offer-icon">
                                            <span class="icon-exclamation">!</span>
                                        </div>
                                        <h2 class="what-we-offer-title">What We Offer</h2>
                                    </div>
                                    
                                    <div class="what-we-offer-grid">
                                        <div class="what-we-offer-item">
                                            <h4 class="what-we-offer-item-title">Social Media Management</h4>
                                            <p class="what-we-offer-item-text">Helping operators grow online presence and engage audiences</p>
                                        </div>
                                        <div class="what-we-offer-item">
                                            <h4 class="what-we-offer-item-title">Marketing & Activation</h4>
                                            <p class="what-we-offer-item-text">Digital campaigns and on-the-ground promotions that get results</p>
                                        </div>
                                        <div class="what-we-offer-item">
                                            <h4 class="what-we-offer-item-title">Industry Insights</h4>
                                            <p class="what-we-offer-item-text">Fleet trends, vehicle launches, and operator news</p>
                                        </div>
                                        <div class="what-we-offer-item">
                                            <h4 class="what-we-offer-item-title">Community Engagement</h4>
                                            <p class="what-we-offer-item-text">Building networks between operators, enthusiasts, and passengers</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="about-cta">
                                <p class="about-cta-text" style="font-size: 1.1rem; line-height: 1.8;">
                                    At MOFOSA, we believe a well-informed industry is a strong industry. Whether it's breaking news, trends, or creative campaigns, we bring the transport world closer to you.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CSR & Community Impact Section -->
        <section class="csr-section mt-5 mb-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center mb-5">
                            <h2 class="section-title">CSR & Community Impact</h2>
                            <p class="section-subtitle">Making a Difference Beyond Bus Booking</p>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4 mb-5">
                    <!-- Community Support -->
                    <div class="col-md-6 col-lg-4">
                        <div class="csr-card">
                            <div class="csr-icon">🤝</div>
                            <h3 class="csr-title">Community Support</h3>
                            <p class="csr-description">
                                We support travelers and local communities through various programs, 
                                including student discounts, emergency travel assistance, and partnerships 
                                with local organizations.
                            </p>
                            <a href="#community-support-form" class="csr-link">Learn More →</a>
                        </div>
                    </div>
                    
                    <!-- Safety Initiatives -->
                    <div class="col-md-6 col-lg-4">
                        <div class="csr-card">
                            <div class="csr-icon">🛡️</div>
                            <h3 class="csr-title">Safety Initiatives</h3>
                            <p class="csr-description">
                                Promoting safe travel through educational resources, safety tips, 
                                and awareness campaigns. We believe safety comes first in every journey.
                            </p>
                            <a href="blog.php?filter=safety" class="csr-link">View Safety Tips →</a>
                        </div>
                    </div>
                    
                    <!-- Partnerships -->
                    <div class="col-md-6 col-lg-4">
                        <div class="csr-card">
                            <div class="csr-icon">🤝</div>
                            <h3 class="csr-title">Partnerships</h3>
                            <p class="csr-description">
                                Working with local organizations, schools, NGOs, and community groups 
                                to create positive impact and support sustainable development.
                            </p>
                            <a href="#partnerships" class="csr-link">Our Partners →</a>
                        </div>
                    </div>
                </div>
                
                <!-- Community Support Form -->
                <div class="row mb-5" id="community-support-form">
                    <div class="col-lg-8 mx-auto">
                        <div class="csr-form-card">
                            <h3 class="text-center mb-4">Request Community Support</h3>
                            <p class="text-center text-muted mb-4">
                                Are you an organization or individual in need of support? 
                                Fill out the form below and we'll get back to you.
                            </p>
                            <form id="communitySupportForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" class="form-control" name="phone">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Organization (if applicable)</label>
                                        <input type="text" class="form-control" name="organization">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Type of Support Needed <span class="text-danger">*</span></label>
                                        <select class="form-select" name="support_type" required>
                                            <option value="">Select...</option>
                                            <option value="travel_assistance">Travel Assistance</option>
                                            <option value="community_event">Community Event Support</option>
                                            <option value="partnership">Partnership Opportunity</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Message <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="message" rows="5" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary w-100">Submit Request</button>
                                    </div>
                                </div>
                            </form>
                            <div id="communitySupportMessage" class="mt-3"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Partnerships Section -->
                <div class="row" id="partnerships">
                    <div class="col-12">
                        <div class="csr-partners-card">
                            <h3 class="text-center mb-4">Our Partners</h3>
                            <p class="text-center text-muted mb-4">
                                We collaborate with various organizations to create positive impact in our communities.
                            </p>
                            
                            <?php
                            // Get active partners from database
                            try {
                                $pdo = getDB();
                                $partners = $pdo->query("SELECT * FROM partners WHERE is_active = 1 ORDER BY display_order ASC, name ASC")->fetchAll();
                            } catch (PDOException $e) {
                                $partners = [];
                            }
                            ?>
                            
                            <?php if (!empty($partners)): ?>
                                <div class="row g-4 mt-3">
                                    <?php foreach ($partners as $partner): ?>
                                        <div class="col-md-4 col-lg-3">
                                            <div class="partner-item text-center">
                                                <?php if (!empty($partner['logo_path'])): ?>
                                                    <?php if (!empty($partner['website_url'])): ?>
                                                        <a href="<?php echo htmlspecialchars($partner['website_url']); ?>" target="_blank" class="partner-link">
                                                            <img src="<?php echo htmlspecialchars(getAssetUrl($partner['logo_path'])); ?>" alt="<?php echo htmlspecialchars($partner['name']); ?>" class="partner-logo">
                                                        </a>
                                                    <?php else: ?>
                                                        <img src="<?php echo htmlspecialchars(getAssetUrl($partner['logo_path'])); ?>" alt="<?php echo htmlspecialchars($partner['name']); ?>" class="partner-logo">
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <h5 class="partner-name mt-3"><?php echo htmlspecialchars($partner['name']); ?></h5>
                                                <?php if (!empty($partner['description'])): ?>
                                                    <p class="partner-description text-muted small"><?php echo htmlspecialchars($partner['description']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center">
                                    <p class="text-muted">No partners to display yet.</p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="text-center mt-4">
                                <p class="text-muted">
                                    Interested in partnering with MOFOSA? 
                                    <a href="#community-support-form" class="text-primary">Contact us</a> to discuss partnership opportunities.
                                </p>
                            </div>
                        </div>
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
</body>
</html>

