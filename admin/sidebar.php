<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <h3 class="mb-4">
                <img src="<?php echo getAssetUrl('images/MOFOSA-removebg-preview.png'); ?>" alt="Logo" style="max-width: 150px;">
            </h3>
            <nav>
                <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="gallery.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
                    <i class="bi bi-images"></i> Gallery
                </a>
                <a href="bus-companies.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'bus-companies.php' ? 'active' : ''; ?>">
                    <i class="bi bi-bus-front"></i> Bus Companies
                </a>
                <a href="blog.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>">
                    <i class="bi bi-newspaper"></i> Blog/Newsletter
                </a>
                <a href="advertisements.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'advertisements.php' ? 'active' : ''; ?>">
                    <i class="bi bi-megaphone"></i> Advertisements
                </a>
                <a href="advertising-inquiries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'advertising-inquiries.php' ? 'active' : ''; ?>">
                    <i class="bi bi-envelope-paper"></i> Advertising Inquiries
                </a>
                <a href="misconduct-reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'misconduct-reports.php' ? 'active' : ''; ?>">
                    <i class="bi bi-shield-exclamation"></i> Misconduct Reports
                </a>
                <a href="community-support.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'community-support.php' ? 'active' : ''; ?>">
                    <i class="bi bi-heart"></i> Community Support
                </a>
                <a href="partners.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'partners.php' ? 'active' : ''; ?>">
                    <i class="bi bi-people"></i> Partners
                </a>
                <a href="faqs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'faqs.php' ? 'active' : ''; ?>">
                    <i class="bi bi-question-circle"></i> FAQs
                </a>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 20px;">
                    <i class="bi bi-person-circle"></i> My Profile
                </a>
                <a href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </nav>
        </div>
        
        <!-- Session Timeout Script -->
        <script>
        (function() {
            const TIMEOUT = 180000; // 3 minutes in milliseconds
            const WARNING_TIME = 150000; // 2.5 minutes - show warning
            let warningShown = false;
            let activityTimer;
            let warningTimer;
            let lastActivity = Date.now();
            
            // Reset timers on user activity
            function resetTimers() {
                lastActivity = Date.now();
                clearTimeout(activityTimer);
                clearTimeout(warningTimer);
                warningShown = false;
                
                // Set warning timer (2.5 minutes)
                warningTimer = setTimeout(function() {
                    if (confirm('Your session will expire in 30 seconds due to inactivity. Click OK to stay logged in, or Cancel to logout now.')) {
                        // User wants to stay - ping server to reset session
                        const currentPage = window.location.pathname;
                        fetch(currentPage + '?keepalive=1&t=' + Date.now(), {
                            method: 'GET', 
                            cache: 'no-cache',
                            credentials: 'same-origin'
                        })
                            .then(() => {
                                resetTimers();
                            })
                            .catch(() => {
                                // If keepalive fails, session might be expired
                                window.location.href = 'login.php?timeout=1';
                            });
                    } else {
                        // User chose to logout
                        window.location.href = 'logout.php';
                    }
                }, WARNING_TIME);
                
                // Set activity timer (3 minutes)
                activityTimer = setTimeout(function() {
                    alert('Your session has expired due to inactivity. You will be redirected to the login page.');
                    window.location.href = 'login.php?timeout=1';
                }, TIMEOUT);
            }
            
            // Track user activity
            const events = ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'];
            events.forEach(function(event) {
                document.addEventListener(event, resetTimers, true);
            });
            
            // Initialize timers
            resetTimers();
            
            // Handle keepalive parameter - if this is a keepalive request, don't run the script
            if (window.location.search.includes('keepalive=1')) {
                return; // Exit early for keepalive requests
            }
        })();
        </script>

