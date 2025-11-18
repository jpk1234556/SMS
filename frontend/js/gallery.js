// Gallery functionality
document.addEventListener('DOMContentLoaded', function() {
    // Simple lightbox functionality for gallery images
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            // In a full implementation, this would open a lightbox
            // For now, we'll just show an alert
            const imgSrc = this.querySelector('img').src;
            const title = this.querySelector('h3').textContent;
            console.log('Gallery item clicked:', title, imgSrc);
        });
    });
    
    // Add keyboard navigation for gallery
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Close any open lightbox (if implemented)
        }
    });
});