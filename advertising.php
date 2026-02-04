<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advertise With Us - MOFOSA Bus Booking Portal</title>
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
                <a href="about.php" class="nav-link">About Us</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="gallery.php" class="nav-link">Gallery</a>
                <a href="advertising.php" class="nav-link active">Advertising</a>
                <a href="blog.php" class="nav-link">Blog & Newsletter</a>
                <a href="report-misconduct.php" class="nav-link">Report Issue</a>
            </div>
        </nav>
        
        <header class="text-center mb-5">
            <img src="assets/images/MOFOSA-removebg-preview.png" alt="MOFOSA Logo" class="logo mb-4">
            <h1 class="display-4 fw-bold mb-2">Advertise With MOFOSA</h1>
            <p class="motto-text mb-3">Reach Thousands of Travelers Daily</p>
        </header>

        <!-- Hero Section -->
        <section class="advertising-hero mb-5">
            <div class="container">
                <div class="ad-hero-card">
                    <h2 class="ad-hero-title">Why Advertise With Us?</h2>
                    <p class="ad-hero-text">MOFOSA Bus Booking Portal connects thousands of travelers with bus companies across Kenya. Your business can reach this engaged audience right when they're planning their next trip.</p>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="ad-stats-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Our Reach</h2>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                            </div>
                            <h3 class="stat-number" data-target="10000" data-suffix="+">0</h3>
                            <p class="stat-label">Monthly Visitors</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                </svg>
                            </div>
                            <h3 class="stat-number" data-target="500" data-suffix="+">0</h3>
                            <p class="stat-label">Daily Active Users</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM7 2a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H7z"/>
                                </svg>
                            </div>
                            <h3 class="stat-number" data-target="45" data-prefix="18-" data-suffix="">18-0</h3>
                            <p class="stat-label">Target Age Group</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM1.5 8a6.5 6.5 0 1 1 13 0 6.5 6.5 0 0 1-13 0z"/>
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                </svg>
                            </div>
                            <h3 class="stat-number" data-target="100" data-suffix="%">0</h3>
                            <p class="stat-label">Mobile Responsive</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="ad-benefits-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Advertising Benefits</h2>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                </svg>
                            </div>
                            <h4 class="benefit-title">Premium Placement</h4>
                            <p class="benefit-text">Your ad appears in a high-visibility position, right where travelers look when booking their trips.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                </svg>
                            </div>
                            <h4 class="benefit-title">Targeted Audience</h4>
                            <p class="benefit-text">Reach travelers actively planning trips - people ready to make purchasing decisions.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                </svg>
                            </div>
                            <h4 class="benefit-title">24/7 Visibility</h4>
                            <p class="benefit-text">Your advertisement is visible around the clock, reaching customers at any time they visit.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM1.5 8a6.5 6.5 0 1 1 13 0 6.5 6.5 0 0 1-13 0z"/>
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                </svg>
                            </div>
                            <h4 class="benefit-title">Brand Association</h4>
                            <p class="benefit-text">Associate your brand with MOFOSA's trusted reputation in the travel industry.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                                </svg>
                            </div>
                            <h4 class="benefit-title">Mobile Optimized</h4>
                            <p class="benefit-text">Your ad looks perfect on all devices - desktop, tablet, and mobile phones.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M8 4a.5.5 0 0 0-.5.5v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3v-3A.5.5 0 0 0 8 4z"/>
                                </svg>
                            </div>
                            <h4 class="benefit-title">Measurable Results</h4>
                            <p class="benefit-text">Track clicks, impressions, and engagement with detailed analytics reports.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="ad-pricing-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">Advertising Packages</h2>
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-card">
                            <div class="pricing-header">
                                <h3 class="pricing-title">Basic</h3>
                                <div class="pricing-price">
                                    <span class="currency">KES</span>
                                    <span class="amount">5,000</span>
                                    <span class="period">/month</span>
                                </div>
                            </div>
                            <ul class="pricing-features">
                                <li>Premium banner placement</li>
                                <li>Logo display</li>
                                <li>Link to your website</li>
                                <li>Mobile responsive</li>
                                <li>Monthly analytics report</li>
                            </ul>
                            <a href="mailto:advert@mofosa.co.ke?subject=Basic Advertising Package Inquiry" class="pricing-btn">Get Started</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-card featured">
                            <div class="pricing-badge">Most Popular</div>
                            <div class="pricing-header">
                                <h3 class="pricing-title">Premium</h3>
                                <div class="pricing-price">
                                    <span class="currency">KES</span>
                                    <span class="amount">10,000</span>
                                    <span class="period">/month</span>
                                </div>
                            </div>
                            <ul class="pricing-features">
                                <li>Everything in Basic</li>
                                <li>Larger banner size</li>
                                <li>Social media mentions</li>
                                <li>Featured in newsletter</li>
                                <li>Priority support</li>
                                <li>Bi-weekly analytics</li>
                            </ul>
                            <a href="mailto:advert@mofosa.co.ke?subject=Premium Advertising Package Inquiry" class="pricing-btn">Get Started</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-card">
                            <div class="pricing-header">
                                <h3 class="pricing-title">Enterprise</h3>
                                <div class="pricing-price">
                                    <span class="currency">KES</span>
                                    <span class="amount">Custom</span>
                                    <span class="period"></span>
                                </div>
                            </div>
                            <ul class="pricing-features">
                                <li>Everything in Premium</li>
                                <li>Custom ad placement</li>
                                <li>Multiple ad locations</li>
                                <li>Dedicated account manager</li>
                                <li>Custom reporting</li>
                                <li>Long-term discounts</li>
                            </ul>
                            <a href="mailto:advert@mofosa.co.ke?subject=Enterprise Advertising Package Inquiry" class="pricing-btn">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="ad-testimonials-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">What Our Advertisers Say</h2>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 9 7.558V11a1 1 0 0 0 1 1h2Zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 3 7.558V11a1 1 0 0 0 1 1h2Z"/>
                                </svg>
                            </div>
                            <p class="testimonial-text">"Increased bookings by 30% - Janam Express"</p>
                            <div class="testimonial-author">
                                <strong>Janam Express</strong>
                                <span>Verified Advertiser</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 9 7.558V11a1 1 0 0 0 1 1h2Zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 3 7.558V11a1 1 0 0 0 1 1h2Z"/>
                                </svg>
                            </div>
                            <p class="testimonial-text">"Great ROI, highly recommend - Mofosa"</p>
                            <div class="testimonial-author">
                                <strong>Mofosa</strong>
                                <span>Verified Advertiser</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 9 7.558V11a1 1 0 0 0 1 1h2Zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 3 7.558V11a1 1 0 0 0 1 1h2Z"/>
                                </svg>
                            </div>
                            <p class="testimonial-text">"Excellent platform that helped us reach more customers. Our online bookings increased significantly since partnering with MOFOSA."</p>
                            <div class="testimonial-author">
                                <strong>Buupass</strong>
                                <span>Verified Advertiser</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 9 7.558V11a1 1 0 0 0 1 1h2Zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 3 7.558V11a1 1 0 0 0 1 1h2Z"/>
                                </svg>
                            </div>
                            <p class="testimonial-text">"Professional service and great exposure. MOFOSA has been instrumental in expanding our reach across Kenya. Highly recommended!"</p>
                            <div class="testimonial-author">
                                <strong>Tahmeed</strong>
                                <span>Verified Advertiser</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 9 7.558V11a1 1 0 0 0 1 1h2Zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612c0-.351.021-.703.062-1.054.062-.372.166-.703.31-.992.145-.29.331-.517.559-.683.227-.186.516-.279.868-.279V3c-.579 0-1.085.124-1.52.372a3.322 3.322 0 0 0-1.085.992 4.92 4.92 0 0 0-.62 1.458A7.712 7.712 0 0 0 3 7.558V11a1 1 0 0 0 1 1h2Z"/>
                                </svg>
                            </div>
                            <p class="testimonial-text">"Outstanding results and excellent customer support. Our brand visibility has improved tremendously. A trusted partner for our business growth."</p>
                            <div class="testimonial-author">
                                <strong>Buscar</strong>
                                <span>Verified Advertiser</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visual Benefits Section -->
        <section class="ad-visual-benefits-section mb-5">
            <div class="container">
                <h2 class="section-heading text-center mb-4">See The Impact</h2>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="visual-card">
                            <div class="visual-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                            </div>
                            <h4 class="visual-title">Before & After</h4>
                            <div class="visual-content">
                                <div class="before-after">
                                    <div class="before">
                                        <span class="label">Before</span>
                                        <span class="value">Low Visibility</span>
                                    </div>
                                    <div class="arrow">→</div>
                                    <div class="after">
                                        <span class="label">After</span>
                                        <span class="value">30% Increase</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="visual-card">
                            <div class="visual-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M0 0h1v15h15v1H0V0Zm14.817 3.113a.5.5 0 0 1 .07.704l-4.5 5.5a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61 4.15-5.073a.5.5 0 0 1 .704-.07Z"/>
                                </svg>
                            </div>
                            <h4 class="visual-title">Traffic Growth</h4>
                            <div class="visual-content">
                                <div class="traffic-chart">
                                    <div class="chart-bar" style="height: 40%"><span>Jan</span></div>
                                    <div class="chart-bar" style="height: 55%"><span>Feb</span></div>
                                    <div class="chart-bar" style="height: 70%"><span>Mar</span></div>
                                    <div class="chart-bar" style="height: 85%"><span>Apr</span></div>
                                    <div class="chart-bar" style="height: 100%"><span>May</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="visual-card">
                            <div class="visual-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                            </div>
                            <h4 class="visual-title">Audience Demographics</h4>
                            <div class="visual-content">
                                <div class="demographics">
                                    <div class="demo-item">
                                        <span class="demo-label">Age 18-30</span>
                                        <div class="demo-bar"><div class="demo-fill" style="width: 45%"></div></div>
                                        <span class="demo-value">45%</span>
                                    </div>
                                    <div class="demo-item">
                                        <span class="demo-label">Age 31-45</span>
                                        <div class="demo-bar"><div class="demo-fill" style="width: 35%"></div></div>
                                        <span class="demo-value">35%</span>
                                    </div>
                                    <div class="demo-item">
                                        <span class="demo-label">Age 46+</span>
                                        <div class="demo-bar"><div class="demo-fill" style="width: 20%"></div></div>
                                        <span class="demo-value">20%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section class="ad-contact-form-section mb-5">
            <div class="container">
                <div class="ad-contact-form-card">
                    <h2 class="section-heading text-center mb-4">Get In Touch</h2>
                    <p class="ad-contact-text text-center mb-4">Fill out the form below or choose an option that works best for you.</p>
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <form id="advertisingForm" class="ad-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="adName" class="form-label">Your Name *</label>
                                        <input type="text" class="form-control" id="adName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="adEmail" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="adEmail" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="adPhone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="adPhone">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="adCompany" class="form-label">Company Name</label>
                                        <input type="text" class="form-control" id="adCompany">
                                    </div>
                                    <div class="col-12">
                                        <label for="adPackage" class="form-label">Interested Package</label>
                                        <select class="form-select" id="adPackage">
                                            <option value="">Select a package</option>
                                            <option value="basic">Basic - KES 5,000/month</option>
                                            <option value="premium">Premium - KES 10,000/month</option>
                                            <option value="enterprise">Enterprise - Custom</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="adMessage" class="form-label">Message</label>
                                        <textarea class="form-control" id="adMessage" rows="4" placeholder="Tell us about your advertising needs..."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="ad-form-btn">Send Inquiry</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4">
                            <div class="quick-actions">
                                <h4 class="quick-actions-title">Quick Actions</h4>
                                <a href="mailto:advert@mofosa.co.ke?subject=Request a Quote - Advertising" class="quick-action-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                    </svg>
                                    <span>Request a Quote</span>
                                </a>
                                <a href="https://whatsapp.com/channel/0029VaiOyij2ZjClnK8C9E2J" target="_blank" class="quick-action-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-1.015-.063l-.985.985a.678.678 0 0 1-.663.188l-2.5-.5a.678.678 0 0 1-.188-.663l.985-.985a.678.678 0 0 0-.063-1.015l-2.307-1.794Z"/>
                                    </svg>
                                    <span>Schedule a Call</span>
                                </a>
                                <a href="tel:+254757727570" class="quick-action-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-1.015-.063l-.985.985a.678.678 0 0 1-.663.188l-2.5-.5a.678.678 0 0 1-.188-.663l.985-.985a.678.678 0 0 0-.063-1.015l-2.307-1.794Z"/>
                                    </svg>
                                    <span>Call Now</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="ad-contact-section mb-5">
            <div class="container">
                <div class="ad-contact-card">
                    <h2 class="section-heading text-center mb-4">Ready to Get Started?</h2>
                    <p class="ad-contact-text text-center mb-4">Contact us today to discuss your advertising needs and get a custom quote.</p>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="contact-info-box">
                                <div class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                                    </svg>
                                </div>
                                <h4>Email Us</h4>
                                <a href="mailto:advert@mofosa.co.ke?subject=Advertising Inquiry" class="contact-link">advert@mofosa.co.ke</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="contact-info-box">
                                <div class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-1.015-.063l-.985.985a.678.678 0 0 1-.663.188l-2.5-.5a.678.678 0 0 1-.188-.663l.985-.985a.678.678 0 0 0-.063-1.015l-2.307-1.794Z"/>
                                    </svg>
                                </div>
                                <h4>Call Us</h4>
                                <a href="tel:+254757727570" class="contact-link">0757 727 570</a>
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
        // Advertising Form Handler
        document.getElementById('advertisingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            
            // Get form data
            const formData = new FormData();
            formData.append('name', document.getElementById('adName').value);
            formData.append('email', document.getElementById('adEmail').value);
            formData.append('phone', document.getElementById('adPhone').value);
            formData.append('company', document.getElementById('adCompany').value);
            formData.append('package', document.getElementById('adPackage').value);
            formData.append('message', document.getElementById('adMessage').value);
            
            // Submit to backend
            // Use absolute URL for admin subdomain (since admin is on different subdomain)
            const submitUrl = 'https://admin.mofosa.co.ke/submit-advertising.php';
            
            fetch(submitUrl, {
                method: 'POST',
                body: formData,
                mode: 'cors',
                credentials: 'omit'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alert(data.message);
                    // Reset form
                    form.reset();
                } else {
                    alert(data.message || 'An error occurred. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    </script>
</body>
</html>

