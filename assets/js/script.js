// Bus company booking URLs
// Add your booking URLs here when ready
const busUrls = {
    'janam-express': 'https://www.janamexpress.co.ke', // Add booking URL
    'buscar': 'https://bus-car.co.ke/', // Add booking URL
    'coast-bus': 'https://coastbus.co.ke/', // Add booking URL
    'dataliner': 'https://www.dataliner.co.ke/', // Add booking URL
    'dreamline': 'https://www.dreamline.co.ke/', // Add booking URL
    'easy-coach': 'https://easycoachkenya.com/', // Add booking URL
    'ena-coach': 'https://www.enacoach.co.ke/', // Add booking URL
    'greenline': 'https://greenlinesafaris.com/', // Add booking URL
    'guardian': 'https://theguardian.co.ke/', // Add booking URL
    'kiia-one': 'https://kidiaoneexpress.com/', // Add booking URL
    'mash-poa': 'https://mashpoa.com/', // Add booking URL
    'mombasa-raha': 'https://mombasarahabooking.co.ke/', // Add booking URL
    'moyale-liner': 'http://moyaleliner.co.ke/', // Add booking URL
    'nyamira-express': 'https://nyamiraexpress.com/', // Add booking URL
    'randa-coach': 'https://www.randacoach.com/', // Add booking URL
    'royal-liner': 'http://royalliner.co.ke/', // Add booking URL
    'tahmeed-coach': 'https://www.tahmeedexpress.com/', // Add booking URL
    'tawakal-coach': 'https://tawakalcoaches.co.ke/' // Add booking URL
};

// Search functionality - only initialize if elements exist
const searchInput = document.getElementById('searchInput');
const clearSearchBtn = document.getElementById('clearSearch');
const busGrid = document.getElementById('busGrid');
const noResults = document.getElementById('noResults');
const busCards = document.querySelectorAll('.bus-card');

// Function to filter bus cards with smooth transitions
function filterBusCards() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    let visibleCount = 0;
    
    busCards.forEach(card => {
        const busName = card.querySelector('.bus-name').textContent.toLowerCase();
        const parentCol = card.closest('.col-lg-3');
        
        if (busName.includes(searchTerm)) {
            parentCol.classList.remove('hidden');
            setTimeout(() => {
                parentCol.style.display = '';
            }, 10);
            visibleCount++;
        } else {
            parentCol.classList.add('hidden');
            setTimeout(() => {
                if (parentCol.classList.contains('hidden')) {
                    parentCol.style.display = 'none';
                }
            }, 300);
        }
    });
    
    // Show/hide no results message with animation
    if (visibleCount === 0 && searchTerm !== '') {
        noResults.style.display = 'block';
        noResults.style.animation = 'fadeIn 0.3s ease';
    } else {
        noResults.style.display = 'none';
    }
    
    // Show/hide clear button
    if (searchTerm !== '') {
        clearSearchBtn.style.display = 'block';
        clearSearchBtn.style.animation = 'fadeIn 0.3s ease';
    } else {
        clearSearchBtn.style.display = 'none';
    }
}

// Event listener for search input - only if element exists
if (searchInput) {
    searchInput.addEventListener('input', filterBusCards);
}

// Clear search button - only if element exists
if (clearSearchBtn) {
    clearSearchBtn.addEventListener('click', function() {
        if (searchInput) {
            searchInput.value = '';
            filterBusCards();
            searchInput.focus();
        }
    });
}

// Add click event listeners to all bus cards with smooth transition - only if cards exist
if (busCards && busCards.length > 0) {
    busCards.forEach(card => {
        card.addEventListener('click', function() {
            const busName = this.getAttribute('data-bus');
            const bookingUrl = busUrls[busName];
            
            if (bookingUrl && bookingUrl.trim() !== '') {
                // Add click animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
                
                // Smooth transition to external link
                smoothTransitionTo(bookingUrl);
            } else {
                // Show a message if URL is not configured yet
                const busTitle = this.querySelector('.bus-name')?.textContent || 'Bus';
                alert(`Booking URL for ${busTitle} is not configured yet. Please add it in the script.js file.`);
            }
        });
    });
}

// Set current year in footer - only if element exists
const currentYearElement = document.getElementById('currentYear');
if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear();
}

// Set copyright year - check for both possible IDs
const copyrightYearElement = document.getElementById('copyrightYear');
if (copyrightYearElement) {
    copyrightYearElement.textContent = new Date().getFullYear();
}

// Page Loader and Smooth Transitions
const pageLoader = document.getElementById('pageLoader');
const pageTransition = document.getElementById('pageTransition');
const skeletonLoaders = document.getElementById('skeletonLoaders');
// busGrid and busCards are already declared above in search functionality section

// Show skeleton loaders initially
function showSkeletonLoaders() {
    if (skeletonLoaders) {
        skeletonLoaders.classList.add('show');
    }
    if (busGrid) {
        busGrid.style.opacity = '0';
        busGrid.style.visibility = 'hidden';
    }
}

// Hide skeleton loaders and show content
function hideSkeletonLoaders() {
    if (skeletonLoaders) {
        skeletonLoaders.classList.remove('show');
    }
    if (busGrid) {
        busGrid.style.visibility = 'visible';
        busGrid.style.opacity = '1';
        busGrid.style.transition = 'opacity 0.5s ease-in';
    }
    
    // Animate bus cards with stagger
    busCards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('loaded');
        }, index * 30);
    });
}

// Simple and reliable page loader handler
function hidePageLoader() {
    if (pageLoader) {
        pageLoader.style.opacity = '0';
        pageLoader.style.visibility = 'hidden';
        pageLoader.style.pointerEvents = 'none';
        setTimeout(() => {
            pageLoader.classList.add('hidden');
        }, 300);
    }
    if (document.body) {
        document.body.classList.remove('page-loading');
        document.body.style.overflow = '';
    }
}

function showContent() {
    if (skeletonLoaders) {
        skeletonLoaders.classList.add('show');
    }
    
    setTimeout(() => {
        hideSkeletonLoaders();
    }, 500);
}

// Hide loader when page is ready - simplified and more reliable
function initPageLoader() {
    // Always hide loader after a short delay, regardless of page state
    setTimeout(function() {
        hidePageLoader();
        
        // Only show content if elements exist (for index.html)
        if (skeletonLoaders && busGrid) {
            showContent();
        }
    }, 500);
}

// Multiple fallbacks to ensure loader always hides
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPageLoader);
} else {
    // Page already loaded
    initPageLoader();
}

// Critical fallback - always hide loader after page loads
window.addEventListener('load', function() {
    setTimeout(function() {
        hidePageLoader();
        if (busGrid) {
            busGrid.style.visibility = 'visible';
            busGrid.style.opacity = '1';
        }
        if (skeletonLoaders) {
            skeletonLoaders.classList.remove('show');
        }
    }, 800);
});

// Ultimate fallback - hide loader after 2 seconds no matter what
setTimeout(function() {
    hidePageLoader();
}, 2000);

// Smooth transition when opening external links
function smoothTransitionTo(url) {
    if (pageTransition) {
        pageTransition.classList.add('active');
        setTimeout(() => {
            window.open(url, '_blank');
            setTimeout(() => {
                pageTransition.classList.remove('active');
            }, 300);
        }, 150);
    } else {
        window.open(url, '_blank');
    }
}

// Mobile Menu Functionality - initialize when DOM is ready
function initMobileMenu() {
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenuBtn = document.getElementById('closeMenu');
    const menuOverlay = document.getElementById('menuOverlay');

    if (!hamburgerBtn || !mobileMenu) {
        console.log('Mobile menu elements not found');
        return;
    }

    // Open menu
    hamburgerBtn.addEventListener('click', function() {
        mobileMenu.classList.add('active');
        if (menuOverlay) menuOverlay.classList.add('active');
        hamburgerBtn.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    // Close menu
    function closeMenu() {
        mobileMenu.classList.remove('active');
        if (menuOverlay) menuOverlay.classList.remove('active');
        hamburgerBtn.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (closeMenuBtn) {
        closeMenuBtn.addEventListener('click', closeMenu);
    }
    if (menuOverlay) {
        menuOverlay.addEventListener('click', closeMenu);
    }

    // Handle menu item clicks using event delegation for dynamic content
    // This ensures it works even if menu items are added after page load
    mobileMenu.addEventListener('click', function(e) {
        const clickedItem = e.target.closest('.menu-item');
        
        if (!clickedItem) return;
        
        // Skip navigation menu items - they have their own href links
        if (clickedItem.classList.contains('nav-menu-item')) {
            // Let nav items use their default href behavior, just close menu
            closeMenu();
            return;
        }
        
        // Handle bus company items
        const busName = clickedItem.getAttribute('data-bus');
        
        if (!busName) {
            // If no data-bus attribute, it's not a bus company item
            return;
        }
        
        e.preventDefault();
        e.stopPropagation();
        
        const bookingUrl = busUrls[busName];
        
        if (bookingUrl && bookingUrl.trim() !== '') {
            smoothTransitionTo(bookingUrl);
            closeMenu();
        } else {
            const busTitle = clickedItem.querySelector('span') ? clickedItem.querySelector('span').textContent : clickedItem.textContent;
            alert(`Booking URL for ${busTitle} is not configured yet.`);
            closeMenu();
        }
    });
}

// Initialize mobile menu when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileMenu);
} else {
    // DOM is already ready
    initMobileMenu();
}

// Initialize additional features when DOM is ready - only if elements exist
document.addEventListener('DOMContentLoaded', function() {
    // Initialize statistics counter animation - only if elements exist
    const statNumbers = document.querySelectorAll('.stat-number');
    if (statNumbers && statNumbers.length > 0) {
        initStatsCounter();
    }
    
    // Initialize contact form - only if form exists
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        initContactForm();
    }
});

// Statistics Counter Animation
function initStatsCounter() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const animateCounter = (element) => {
        // Check if element has data-target attribute
        const targetAttr = element.getAttribute('data-target');
        if (!targetAttr) {
            // If no data-target, keep the original text (for static stats)
            return;
        }
        
        const target = parseInt(targetAttr);
        if (isNaN(target)) {
            // If target is not a valid number, keep original text
            return;
        }
        
        // Get suffix and prefix from data attributes
        const suffix = element.getAttribute('data-suffix') || '';
        const prefix = element.getAttribute('data-prefix') || '';
        
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                const displayValue = Math.floor(current).toLocaleString();
                element.textContent = prefix + displayValue + suffix;
                requestAnimationFrame(updateCounter);
            } else {
                const displayValue = target.toLocaleString();
                element.textContent = prefix + displayValue + suffix;
            }
        };
        
        // Start animation when element is in viewport
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                    updateCounter();
                }
            });
        }, { threshold: 0.3 });
        
        observer.observe(element);
    };
    
    statNumbers.forEach(animateCounter);
}

// Contact Form Handler
function initContactForm() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const subject = document.getElementById('contactSubject').value;
            const message = document.getElementById('contactMessage').value;
            
            // Simple validation
            if (!name || !email || !subject || !message) {
                alert('Please fill in all fields.');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }
            
            // Show success message
            alert('Thank you for your message! We will get back to you soon.\n\nFor immediate assistance, please contact us at:\nPhone: 0757 727 570\nEmail: mombasafootsoldiersassociation@gmail.com');
            
            // Reset form
            contactForm.reset();
            
            // In a real application, you would send this data to a server
            // For now, we'll just show a success message
        });
    }
}
