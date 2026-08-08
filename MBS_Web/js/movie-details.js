// Movie Details JavaScript

// Trailer modal functionality
function playTrailer() {
    const modal = document.getElementById('trailerModal');
    const iframe = modal.querySelector('iframe');
    
    // Example trailer URL - replace with actual trailer
    iframe.src = 'https://www.youtube.com/embed/d9MyW72ELq0?autoplay=1';
    modal.classList.add('active');
}

// Close modal
const closeModal = document.querySelector('.close-modal');
if (closeModal) {
    closeModal.addEventListener('click', function() {
        const modal = document.getElementById('trailerModal');
        const iframe = modal.querySelector('iframe');
        iframe.src = '';
        modal.classList.remove('active');
    });
}

// Close modal on outside click
const modal = document.getElementById('trailerModal');
if (modal) {
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            const iframe = modal.querySelector('iframe');
            iframe.src = '';
            modal.classList.remove('active');
        }
    });
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('trailerModal');
        if (modal && modal.classList.contains('active')) {
            const iframe = modal.querySelector('iframe');
            iframe.src = '';
            modal.classList.remove('active');
        }
    }
});

// Smooth scroll to showtimes
function scrollToShowtimes() {
    const showtimesSection = document.getElementById('showtimes');
    if (showtimesSection) {
        showtimesSection.scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Date selector navigation
const dateItems = document.querySelectorAll('.date-item');
dateItems.forEach(item => {
    item.addEventListener('click', function() {
        dateItems.forEach(el => el.classList.remove('active'));
        this.classList.add('active');
        
        // In a real app, this would fetch showtimes for selected date
        console.log('Selected date:', this.textContent.trim());
    });
});

// Share movie functionality
document.querySelectorAll('.btn-icon-large:not(.btn-favorite)').forEach(btn => {
    btn.addEventListener('click', function() {
        const icon = this.querySelector('i');
        
        if (icon.classList.contains('fa-share-alt')) {
            // Share functionality
            if (navigator.share) {
                navigator.share({
                    title: document.querySelector('.movie-details h1').textContent,
                    text: 'Check out this movie on CineMax!',
                    url: window.location.href
                }).then(() => {
                    showNotification('Thanks for sharing!');
                }).catch(err => {
                    console.log('Error sharing:', err);
                });
            } else {
                // Fallback - copy link
                navigator.clipboard.writeText(window.location.href);
                showNotification('Link copied to clipboard!');
            }
        } 
    });
});

// Time slot selection
document.querySelectorAll('.time-slot:not(.sold-out)').forEach(slot => {
    slot.addEventListener('click', function(e) {
        if (!this.classList.contains('sold-out')) {
            // Store selected showtime in sessionStorage
            const showtimeData = {
                time: this.textContent.trim(),
                theatre: this.closest('.theatre-card').querySelector('h3').textContent.trim(),
                movie: document.querySelector('.movie-details h1').textContent
            };
            sessionStorage.setItem('showtimeData', JSON.stringify(showtimeData));
        }
    });
});

// Review helpful button
document.querySelectorAll('.review-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (this.textContent.includes('Helpful')) {
            const countElement = this.querySelector('span') || this;
            const currentCount = parseInt(countElement.textContent.match(/\d+/)[0]);
            countElement.textContent = countElement.textContent.replace(/\d+/, currentCount + 1);
            this.style.color = '#e50914';
            showNotification('Thanks for your feedback!');
        }
    });
});

// Notification helper
function showNotification(message) {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #e50914;
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Initialize parallax effect on scroll
window.addEventListener('scroll', function() {
    const movieHeader = document.querySelector('.movie-header');
    if (movieHeader) {
        const scrolled = window.pageYOffset;
        movieHeader.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});

console.log('Movie details page loaded! 🎬');
