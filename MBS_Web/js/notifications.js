// Notification Management System
class NotificationManager {
    constructor() {
        this.storageKey = 'cinemax_notifications';
        this.notifications = this.getNotifications();
        this.init();
    }

    // Get all notifications from localStorage
    getNotifications() {
        const stored = localStorage.getItem(this.storageKey);
        return stored ? JSON.parse(stored) : [];
    }

    // Save notifications to localStorage
    saveNotifications() {
        localStorage.setItem(this.storageKey, JSON.stringify(this.notifications));
    }

    // Add a notification
    addNotification(movieData) {
        // Check if already exists
        const exists = this.notifications.some(n => n.movieName === movieData.movieName);
        
        if (!exists) {
            const notification = {
                id: Date.now(),
                movieName: movieData.movieName,
                movieImage: movieData.movieImage,
                movieGenre: movieData.movieGenre || 'Coming Soon',
                movieRating: movieData.movieRating || '—',
                year: movieData.year || new Date().getFullYear(),
                addedDate: new Date().toISOString()
            };
            this.notifications.push(notification);
            this.saveNotifications();
            return notification;
        }
        return null;
    }

    // Remove a notification
    removeNotification(id) {
        this.notifications = this.notifications.filter(n => n.id !== id);
        this.saveNotifications();
    }

    // Clear all notifications
    clearAll() {
        if (confirm('Are you sure you want to clear all notifications?')) {
            this.notifications = [];
            this.saveNotifications();
            return true;
        }
        return false;
    }

    // Initialize event listeners
    init() {
        this.attachNotifyButtons();
        this.attachBookLinks();
        this.renderNotifications();
    }

    // Attach click handlers to all Notify Me buttons
    attachNotifyButtons() {
        const buttons = document.querySelectorAll('.btn-notify');
        buttons.forEach(btn => {
            btn.addEventListener('click', (e) => this.handleNotifyClick(e, btn));
        });
    }

    // Intercept Book Tickets links and append description query parameter
    attachBookLinks() {
        const links = document.querySelectorAll('.btn-book');
        links.forEach(link => {
            link.addEventListener('click', (e) => {
                // modify href before navigation
                const url = new URL(link.href, window.location.origin);
                // gather description from card or hero
                let desc = '';
                let card = link.closest('.movie-card');
                let horizontal = false;
                if (!card) {
                    card = link.closest('.movie-card-horizontal');
                    horizontal = true;
                }

                if (card) {
                    // look for paragraph within card
                    const para = card.querySelector('p');
                    if (para) desc = para.textContent.trim();
                } else {
                    // hero description fallback
                    const heroDescEl = document.querySelector('.hero-description');
                    if (heroDescEl) desc = heroDescEl.textContent.trim();
                }

                if (desc) {
                    url.searchParams.set('description', desc);
                }
                link.href = url.toString();
                // allow default navigation
            });
        });
    }

    // Handle Notify Me button click
    handleNotifyClick(e, btn) {
        e.preventDefault();
        
        // Get movie info from the card
        // support both standard and horizontal card layouts
        let card = btn.closest('.movie-card');
        let horizontal = false;
        if (!card) {
            card = btn.closest('.movie-card-horizontal');
            horizontal = true;
        }
        if (!card) return; // should not happen

        // selectors vary between layouts
        const movieName = (horizontal
            ? card.querySelector('.movie-info-horizontal h3')
            : card.querySelector('.movie-info h3')).textContent;
        const movieImage = (horizontal
            ? card.querySelector('.movie-poster-horizontal img')
            : card.querySelector('.movie-poster img')).src;
        const genres = (horizontal
            ? card.querySelector('.movie-meta span:nth-child(3)')
            : card.querySelector('.movie-meta span:nth-child(3)'))?.textContent || 'Coming Soon';
        const year = (horizontal
            ? card.querySelector('.movie-meta span:first-child')
            : card.querySelector('.movie-meta span:first-child'))?.textContent || new Date().getFullYear();

        const movieData = {
            movieName: movieName.trim(),
            movieImage: movieImage,
            movieGenre: genres.trim(),
            year: year.trim(),
            movieRating: card.querySelector('.movie-rating i + span')?.textContent || '—'
        };

        // Add notification
        const result = this.addNotification(movieData);
        
        if (result) {
            // Show success visual feedback
            btn.textContent = '✓ Added to Watchlist';
            btn.disabled = true;
            btn.style.background = '#4caf50';
            
            setTimeout(() => {
                btn.textContent = '';
                btn.innerHTML = '<i class="fas fa-bell"></i> Notify Me';
                btn.disabled = false;
                btn.style.background = '';
            }, 2000);

            // Show toast notification
            this.showToast(`${movieData.movieName} added to your watchlist!`);
        } else {
            this.showToast(`${movieData.movieName} is already in your watchlist!`, 'info');
        }
    }

    // Render notifications on the notifications page
    renderNotifications() {
        // Only render if we're on the notifications page
        const grid = document.getElementById('notificationsGrid');
        if (!grid) return;

        const emptyState = document.getElementById('emptyState');
        const clearBtn = document.getElementById('clearAllBtn');
        const countSpan = document.getElementById('notificationCount');

        if (this.notifications.length === 0) {
            grid.style.display = 'none';
            emptyState.style.display = 'block';
            clearBtn.style.display = 'none';
            countSpan.textContent = '(0 movies)';
            return;
        }

        grid.style.display = 'grid';
        emptyState.style.display = 'none';
        clearBtn.style.display = 'block';
        countSpan.textContent = `(${this.notifications.length} movie${this.notifications.length !== 1 ? 's' : ''})`;

        grid.innerHTML = this.notifications.map(notification => `
            <div class="movie-card" style="position: relative;">
                <button class="remove-notification" onclick="notificationManager.removeFromUI(${notification.id})">
                    <i class="fas fa-times"></i>
                </button>
                <div class="movie-poster">
                    <img src="${this.escapeHtml(notification.movieImage)}" alt="${this.escapeHtml(notification.movieName)}" onerror="this.src='https://via.placeholder.com/300x450?text=Movie'">
                    <div class="movie-overlay">
                        <div class="notify-badge"><i class="fas fa-bell"></i> In Your Watchlist</div>
                    </div>
                    <div class="movie-rating">
                        <i class="fas fa-star"></i> ${notification.movieRating}
                    </div>
                </div>
                <div class="movie-info">
                    <h3>${this.escapeHtml(notification.movieName)}</h3>
                    <div class="movie-meta">
                        <span>${notification.year}</span>
                        <span>•</span>
                        <span>${this.escapeHtml(notification.movieGenre)}</span>
                    </div>
                    <button onclick="notificationManager.removeFromUI(${notification.id})" class="btn-book" style="background: #ff6b6b;">
                        <i class="fas fa-trash-alt"></i> Remove
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Remove notification and update UI
    removeFromUI(id) {
        this.removeNotification(id);
        this.renderNotifications();
        this.showToast('Removed from your watchlist');
    }

    // Escape HTML special characters
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    // Show toast notification
    showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed;
            top: 80px;
            right: 20px;
            background: ${type === 'success' ? '#4caf50' : '#2196f3'};
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.notificationManager = new NotificationManager();

    // Add clear all button handler
    const clearBtn = document.getElementById('clearAllBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            if (notificationManager.clearAll()) {
                notificationManager.renderNotifications();
            }
        });
    }
    // also add book link behavior
    this.attachBookLinks();
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
