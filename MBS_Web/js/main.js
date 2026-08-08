/* ── Global Toast System ── */
function showToast(message, type = 'error', duration = 4500) {
    const icons = { error: 'fa-exclamation-circle', success: 'fa-check-circle', warning: 'fa-exclamation-triangle' };
    let container = document.getElementById('cxToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'cxToastContainer';
        container.className = 'cx-toast-container';
        document.body.appendChild(container);
    }
    const toast = document.createElement('div');
    toast.className = `cx-toast cx-${type}`;
    toast.innerHTML = `
        <i class="fas ${icons[type] || icons.error} cx-toast-icon"></i>
        <span>${message}</span>
        <button class="cx-toast-close" aria-label="Close"><i class="fas fa-times"></i></button>
    `;
    container.appendChild(toast);

    const dismiss = () => {
        if (toast._gone) return;
        toast._gone = true;
        clearTimeout(toast._t);
        toast.classList.add('cx-toast-hide');
        setTimeout(() => toast.remove(), 290);
    };
    toast._t = setTimeout(dismiss, duration);
    toast.querySelector('.cx-toast-close').addEventListener('click', dismiss);
    return toast;
}

// CineMax - Main JavaScript File

// ─────────────────────────────────────────────
// NAVBAR: scroll effect
// ─────────────────────────────────────────────
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// ─────────────────────────────────────────────
// NAVBAR: hamburger + mobile dropdown
// Single source of truth – no duplicate listeners
// ─────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {

    // NOTE: Hamburger + dropdown handled in includes/header.php

    // ─────────────────────────────────────────
    // FAQ Accordion
    // ─────────────────────────────────────────
    document.querySelectorAll('.faq-question').forEach(function (button) {
        button.addEventListener('click', function () {
            const faqItem  = this.parentElement;
            const isActive = faqItem.classList.contains('active');
            document.querySelectorAll('.faq-item').forEach(function (item) {
                item.classList.remove('active');
            });
            if (!isActive) {
                faqItem.classList.add('active');
            }
        });
    });

    // ─────────────────────────────────────────
    // Scroll-reveal animations
    // ─────────────────────────────────────────
    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -100px 0px' };
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.movie-card, .feature-card, .category-card').forEach(function (el) {
        observer.observe(el);
    });

// ─────────────────────────────────────────
// Favourites (heart button)
// ─────────────────────────────────────────
function getFavorites() {
    return JSON.parse(localStorage.getItem('cinemax_favorites') || '[]');
}
function saveFavorites(favs) {
    localStorage.setItem('cinemax_favorites', JSON.stringify(favs));
}
function applyFavoriteState(btn) {
    var title = btn.getAttribute('data-title');
    var icon  = btn.querySelector('i');
    if (!icon || !title) return;
    var isFav = getFavorites().some(function(f) { return f.title === title; });
    if (isFav) {
        icon.classList.replace('far', 'fas');
        icon.style.color = '#e50914';
    } else {
        icon.classList.replace('fas', 'far');
        icon.style.color = '';
    }
}

document.querySelectorAll('.btn-favorite').forEach(applyFavoriteState);

document.querySelectorAll('.btn-favorite').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var title = this.getAttribute('data-title');
        var image = this.getAttribute('data-image');
        var icon  = this.querySelector('i');
        if (!icon || !title) return;

        var favs   = getFavorites();
        var exists = favs.some(function(f) { return f.title === title; });

        if (!exists) {
            favs.push({ title: title, image: image });
            saveFavorites(favs);
            icon.classList.replace('far', 'fas');
            icon.style.color = '#e50914';
            showNotification('Added to favorites!');
        } else {
            favs = favs.filter(function(f) { return f.title !== title; });
            saveFavorites(favs);
            icon.classList.replace('fas', 'far');
            icon.style.color = '';
            showNotification('Removed from favorites!');
        }
    });
});

    // ─────────────────────────────────────────
    // Form validation
    // ─────────────────────────────────────────
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let isValid = true;
            this.querySelectorAll('[required]').forEach(function (input) {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#e50914';
                    setTimeout(function () { input.style.borderColor = ''; }, 2000);
                }
            });
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields!');
            }
        });
    });

    // ─────────────────────────────────────────
    // Date selector navigation arrows
    // ─────────────────────────────────────────
    const dateList    = document.querySelector('.date-list');
    const prevDateBtn = document.querySelector('.prev-date');
    const nextDateBtn = document.querySelector('.next-date');

    if (dateList && prevDateBtn) {
        prevDateBtn.addEventListener('click', function () {
            dateList.scrollBy({ left: -200, behavior: 'smooth' });
        });
    }
    if (dateList && nextDateBtn) {
        nextDateBtn.addEventListener('click', function () {
            dateList.scrollBy({ left: 200, behavior: 'smooth' });
        });
    }

    // Date item selection
    document.querySelectorAll('.date-item').forEach(function (item) {
        item.addEventListener('click', function () {
            document.querySelectorAll('.date-item').forEach(function (el) {
                el.classList.remove('active');
            });
            this.classList.add('active');
        });
    });

    // ─────────────────────────────────────────
    // Payment method selection
    // ─────────────────────────────────────────
    document.querySelectorAll('.payment-method').forEach(function (method) {
        method.addEventListener('click', function () {
            document.querySelectorAll('.payment-method').forEach(function (el) {
                el.classList.remove('active');
            });
            this.classList.add('active');

            const paymentType = this.querySelector('input') ? this.querySelector('input').value : null;
            if (!paymentType) return;

            document.querySelectorAll('[id$="PaymentForm"]').forEach(function (f) {
                f.style.display = 'none';
            });
            const selectedForm = document.getElementById(paymentType + 'PaymentForm');
            if (selectedForm) selectedForm.style.display = 'block';
        });
    });

    // ─────────────────────────────────────────
    // Card number formatting
    // ─────────────────────────────────────────
    const cardNumberInput = document.getElementById('cardNumber');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\s/g, '');
            e.target.value = (value.match(/.{1,4}/g) || []).join(' ').substring(0, 19);
        });
    }

    // Expiry date formatting
    const expiryInput = document.getElementById('expiryDate');
    if (expiryInput) {
        expiryInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
        });
    }

    // ─────────────────────────────────────────
    // Countdown timers
    // ─────────────────────────────────────────
    function startTimer(duration, display) {
        let timer = duration;
        const interval = setInterval(function () {
            const minutes = String(Math.floor(timer / 60)).padStart(2, '0');
            const seconds = String(timer % 60).padStart(2, '0');
            if (display) display.textContent = minutes + ':' + seconds;
            if (--timer < 0) {
                clearInterval(interval);
                if (display) display.textContent = '00:00';
                showNotification('Time expired! Please start booking again.');
            }
        }, 1000);
    }

    const seatTimer = document.getElementById('timer');
    if (seatTimer) startTimer(600, seatTimer);

    const paymentTimer = document.getElementById('paymentTimer');
    if (paymentTimer) startTimer(300, paymentTimer);

    // ─────────────────────────────────────────
    // Lazy-load images
    // ─────────────────────────────────────────
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) img.src = img.dataset.src;
                    img.classList.add('loaded');
                    obs.unobserve(img);
                }
            });
        });
        document.querySelectorAll('img[data-src]').forEach(function (img) {
            imageObserver.observe(img);
        });
    }

    console.log('CineMax booking system loaded successfully! 🎬');
}); // end DOMContentLoaded

// ─────────────────────────────────────────────
// GLOBAL: Toggle password visibility
// ─────────────────────────────────────────────
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon    = document.querySelector('.toggle-password');
    if (!passwordInput || !toggleIcon) return;
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// ─────────────────────────────────────────────
// GLOBAL: Smooth scroll to showtimes
// ─────────────────────────────────────────────
function scrollToShowtimes() {
    const el = document.getElementById('showtimes');
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ─────────────────────────────────────────────
// GLOBAL: Show toast notification
// ─────────────────────────────────────────────
function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'cinemax-notification';
    notification.textContent = message;
    notification.style.cssText = [
        'position:fixed',
        'bottom:30px',
        'right:30px',
        'background:#e50914',
        'color:white',
        'padding:15px 25px',
        'border-radius:8px',
        'box-shadow:0 10px 30px rgba(0,0,0,0.3)',
        'z-index:10000',
        'font-family:inherit',
        'font-size:14px',
        'font-weight:500',
        'opacity:1',
        'transition:opacity 0.3s ease'
    ].join(';');

    document.body.appendChild(notification);

    setTimeout(function () {
        notification.style.opacity = '0';
        setTimeout(function () { notification.remove(); }, 300);
    }, 3000);
}
