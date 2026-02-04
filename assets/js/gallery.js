// Gallery Lightbox Functionality
let currentImageIndex = 1;
let totalImages = 0;

// Initialize total images from galleryMedia array (set in gallery.php)
if (typeof galleryMedia !== 'undefined') {
    totalImages = galleryMedia.length;
}

function openLightbox(index) {
    if (typeof galleryMedia === 'undefined' || galleryMedia.length === 0) {
        return;
    }
    
    currentImageIndex = index - 1; // Convert to 0-based index
    const modal = document.getElementById('lightboxModal');
    const img = document.getElementById('lightboxImage');
    const video = document.getElementById('lightboxVideo');
    
    const media = galleryMedia[currentImageIndex];
    
    if (media.type === 'video') {
        if (img) img.style.display = 'none';
        if (video) {
            video.style.display = 'block';
            const ext = media.path.split('.').pop().toLowerCase();
            video.src = media.path;
            // Set proper MIME type
            const mimeTypes = {
                'mp4': 'video/mp4',
                'webm': 'video/webm',
                'mov': 'video/quicktime',
                'avi': 'video/x-msvideo',
                'mkv': 'video/x-matroska'
            };
            video.type = mimeTypes[ext] || 'video/mp4';
            video.load();
            video.play().catch(e => console.log('Video autoplay prevented:', e));
        }
    } else {
        if (video) {
            video.style.display = 'none';
            video.pause();
            video.currentTime = 0;
        }
        if (img) {
            img.style.display = 'block';
            img.src = media.path;
        }
    }
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const modal = document.getElementById('lightboxModal');
    const video = document.getElementById('lightboxVideo');
    if (video) {
        video.pause();
        video.currentTime = 0;
    }
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function changeImage(direction) {
    if (typeof galleryMedia === 'undefined' || galleryMedia.length === 0) {
        return;
    }
    
    const video = document.getElementById('lightboxVideo');
    if (video) {
        video.pause();
        video.currentTime = 0;
    }
    
    currentImageIndex += direction;
    
    if (currentImageIndex >= totalImages) {
        currentImageIndex = 0;
    } else if (currentImageIndex < 0) {
        currentImageIndex = totalImages - 1;
    }
    
    const img = document.getElementById('lightboxImage');
    const media = galleryMedia[currentImageIndex];
    
    if (media.type === 'video') {
        if (img) img.style.display = 'none';
        if (video) {
            video.style.display = 'block';
            const ext = media.path.split('.').pop().toLowerCase();
            video.src = media.path;
            // Set proper MIME type
            const mimeTypes = {
                'mp4': 'video/mp4',
                'webm': 'video/webm',
                'mov': 'video/quicktime',
                'avi': 'video/x-msvideo',
                'mkv': 'video/x-matroska'
            };
            video.type = mimeTypes[ext] || 'video/mp4';
            video.load();
            video.play().catch(e => console.log('Video autoplay prevented:', e));
        }
    } else {
        if (video) {
            video.style.display = 'none';
            video.pause();
            video.currentTime = 0;
        }
        if (img) {
            img.style.display = 'block';
            img.src = media.path;
        }
    }
}

// Close lightbox when clicking outside the image
document.addEventListener('click', function(e) {
    const modal = document.getElementById('lightboxModal');
    if (e.target === modal) {
        closeLightbox();
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('lightboxModal');
    if (modal && modal.style.display === 'flex') {
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            changeImage(-1);
        } else if (e.key === 'ArrowRight') {
            changeImage(1);
        }
    }
});
