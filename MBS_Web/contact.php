<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php
include "includes/header.php";
?>

    <!-- ── Hero Header ── -->
    <section class="contact-hero">
        <div class="contact-hero-bg">
            <div class="contact-hero-orb contact-hero-orb--1"></div>
            <div class="contact-hero-orb contact-hero-orb--2"></div>
        </div>
        <div class="container">
            <div class="contact-hero-content">
                <div class="about-eyebrow">
                    <i class="fas fa-headset"></i>
                    <span>We're Here to Help</span>
                </div>
                <h1>Let's <span class="text-gradient-red">Talk</span></h1>
                <p>Whether it's a booking issue, a partnership inquiry, or just a suggestion — we'd love to hear from you. Our team typically responds within 2 hours.</p>
                <div class="contact-quick-info">
                    <div class="quick-info-item">
                        <i class="fas fa-clock"></i>
                        <span>Response in <strong>&lt;2 hrs</strong></span>
                    </div>
                    <div class="quick-info-item">
                        <i class="fas fa-star"></i>
                        <span>Rated <strong>4.9/5</strong> for support</span>
                    </div>
                    <div class="quick-info-item">
                        <i class="fas fa-headset"></i>
                        <span>Available <strong>24/7</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Main Contact Section ── -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">

                <!-- Left: Form -->
                <div class="contact-form-panel">
                    <div class="contact-form-header">
                        <h2>Send Us a Message</h2>
                        <p>Fill in the form below and we'll get back to you as soon as possible.</p>
                    </div>
                    <form class="contact-form" id="contactForm" onsubmit="handleContactSubmit(event);">
                        <div class="form-row-2">
<div class="form-group">
    <label><i class="fas fa-user"></i> First Name *</label>
    <input type="text" id="firstName" placeholder="First Name *">
    <span class="field-error" id="err-firstName"></span>
</div>
                            <div class="form-group">
    <label><i class="fas fa-user"></i> Last Name *</label>
    <input type="text" id="lastName" placeholder="Last Name *">
    <span class="field-error" id="err-lastName"></span>
</div>
                        </div>
                        <div class="form-group">
    <label><i class="fas fa-envelope"></i> Email Address *</label>
    <input type="email" id="contactEmail" placeholder="Email Address *">
    <span class="field-error" id="err-email"></span>
</div>
                        <div class="form-group">
    <label><i class="fas fa-phone"></i> Phone Number</label>
    <input type="tel" id="contactPhone" placeholder="Phone Number (e.g. 03001234567)">
    <span class="field-error" id="err-phone"></span>
</div>
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Subject *</label>
                            <select required>
                                <option value="">What can we help you with?</option>
                                <option>Booking Issue</option>
                                <option>Payment Problem</option>
                                <option>Refund Request</option>
                                <option>Technical Support</option>
                                <option>Partnership Inquiry</option>
                                <option>General Inquiry</option>
                                <option>Feedback</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-comment-alt"></i> Your Message *</label>
                            <textarea rows="5" placeholder="Tell us more about your issue or question..." required></textarea>
                            <div class="char-count"><span id="charCount">0</span> / 500</div>
                        </div>
                        <div class="form-checkbox-fancy">
                            <input type="checkbox" id="newsletter">
                            <label for="newsletter">
                                <span class="cb-box"><i class="fas fa-check"></i></span>
                                Subscribe to our newsletter for movie deals and updates
                            </label>
                        </div>
                        <button type="submit" class="btn-contact-submit">
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Message</span>
                        </button>
                    </form>
                    <!-- Success state -->
                    <div class="contact-success" id="contactSuccess" style="display:none;">
                        <div class="success-icon"><i class="fas fa-check"></i></div>
                        <h3>Message Sent!</h3>
                        <p>Thank you for reaching out. We'll get back to you within 2 hours during business hours.</p>
                        <button onclick="resetForm()" class="btn-primary" style="margin-top:20px;">Send Another</button>
                    </div>
                </div>

                <!-- Right: Info -->
                <div class="contact-info-panel">

                    <div class="contact-info-header">
                        <h2>Contact Information</h2>
                        <p>Prefer to reach us directly? Here's how.</p>
                    </div>

                    <div class="contact-cards">
                        <a href="#" class="contact-card">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="contact-card-body">
                                <h3>Visit Us</h3>
                                <p>123 Cinema Street<br>New York, NY 10001<br>United States</p>
                            </div>
                            <i class="fas fa-external-link-alt contact-card-arrow"></i>
                        </a>
                        <a href="tel:+12345678900" class="contact-card">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div class="contact-card-body">
                                <h3>Call Us</h3>
                                <p>+1 234 567 8900<br>Mon–Sun · 9AM–11PM EST</p>
                            </div>
                            <i class="fas fa-arrow-right contact-card-arrow"></i>
                        </a>
                        <a href="mailto:support@cinemax.com" class="contact-card">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div class="contact-card-body">
                                <h3>Email Us</h3>
                                <p>xeonlatin@gmail.com<br>  </p>
                            </div>
                            <i class="fas fa-arrow-right contact-card-arrow"></i>
                        </a>
                        <div class="contact-card">
                            <div class="contact-icon"><i class="fas fa-clock"></i></div>
                            <div class="contact-card-body">
                                <h3>Business Hours</h3>
                                <p>Mon–Fri: 9AM–9PM<br>Sat–Sun: 10AM–11PM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Response time -->
                    <div class="response-time-card">
                        <div class="response-header">
                            <div class="status-dot"></div>
                            <span>Support team is <strong>online now</strong></span>
                        </div>
                        <div class="response-channels">
                            <div class="channel-item">
                                <i class="fas fa-comment-dots"></i>
                                <div>
                                    <strong>Live Chat</strong>
                                    <span>Instant response</span>
                                </div>
                                <span class="channel-badge channel-badge--green">Online</span>
                            </div>
                            <div class="channel-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <span>Within 2 hours</span>
                                </div>
                                <span class="channel-badge">Fast</span>
                            </div>
                            <div class="channel-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <span>Mon–Sun 9AM–11PM</span>
                                </div>
                                <span class="channel-badge">Available</span>
                            </div>
                        </div>
                    </div>

                    <!-- Social -->
                    <div class="social-connect">
                        <h3>Follow Us</h3>
                        <div class="social-links-large">
                            <a href="https://www.facebook.com/" class="social-link facebook"><i class="fab fa-facebook-f"></i><span>Facebook</span></a>
                            <a href="https://twitter.com/" class="social-link twitter"><i class="fab fa-twitter"></i><span>Twitter</span></a>
                            <a href="https://www.instagram.com/" class="social-link instagram"><i class="fab fa-instagram"></i><span>Instagram</span></a>
                            <a href="https://www.youtube.com/" class="social-link youtube"><i class="fab fa-youtube"></i><span>YouTube</span></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ── FAQ ── -->
    <section class="faq-section">
        <div class="container">
            <div class="about-section-header">
                <div class="section-label"><span>FAQ</span></div>
                <h2>Frequently Asked Questions</h2>
                <p>Can't find your answer here? <a href="#contactForm" class="text-red">Send us a message</a>.</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How do I book movie tickets online?</span>
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Simply browse movies, select your preferred show time, choose your seats, and complete the payment. You'll receive an e-ticket instantly via email and SMS.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span>What payment methods do you accept?</span>
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="faq-answer">
                        <p>We accept all major credit/debit cards (Visa, Mastercard, Amex), UPI, digital wallets (Paytm, PhonePe, GPay), and net banking.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Can I cancel or modify my booking?</span>
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Yes — cancellations are available up to 2 hours before showtime with an 80% refund. Refunds are processed within 3–5 business days to your original payment method.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How will I receive my tickets?</span>
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="faq-answer">
                        <p>E-tickets are sent instantly to your registered email and phone number. You can also download them from the My Bookings section of your profile.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Do you offer group or corporate bookings?</span>
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! We offer special rates and dedicated support for groups of 10+. Email our business team at business@cinemax.com or use the contact form above.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span>What if I face a technical issue during booking?</span>
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Our 24/7 support team is always ready. Call +1 234 567 8900, email support@cinemax.com, or use the live chat icon at the bottom of the page.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Map ── -->
    <section class="map-section">
        <div class="container">
            <div class="map-header">
                <h2 class="section-title">Find Us</h2>
                <p>123 Cinema Street, New York, NY 10001</p>
            </div>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.15830869428!2d-74.11976373946229!3d40.69766374874431!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s"
                    width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

<?php include "includes/footer.php" ?>
<script src="js/contact.js"></script>
<script>
// FAQ accordion
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    });
});

// Char counter
document.querySelector('textarea')?.addEventListener('input', function () {
    document.getElementById('charCount').textContent = this.value.length;
});

// Form submit
// Form submit
function handleContactSubmit(e) {
    e.preventDefault();

    let valid = true;

    function showErr(id, msg) {
        const el = document.getElementById(id);
        if (el) { el.textContent = msg; el.style.display = 'block'; }
    }
    function clearErr(id) {
        const el = document.getElementById(id);
        if (el) { el.textContent = ''; el.style.display = 'none'; }
    }

    // Clear all
    ['err-firstName','err-lastName','err-email','err-phone'].forEach(clearErr);

    const firstName = document.getElementById('firstName')?.value.trim() || '';
    const lastName  = document.getElementById('lastName')?.value.trim() || '';
    const email     = document.getElementById('contactEmail')?.value.trim() || '';
    const phone     = document.getElementById('contactPhone')?.value.trim() || '';

    // First Name — letters only
    if (!firstName) {
        showErr('err-firstName', 'First name is required.'); valid = false;
    } else if (!/^[a-zA-Z\s'\-]+$/.test(firstName)) {
        showErr('err-firstName', 'Name must contain letters only, no numbers or symbols.'); valid = false;
    }

    // Last Name — letters only
    if (!lastName) {
        showErr('err-lastName', 'Last name is required.'); valid = false;
    } else if (!/^[a-zA-Z\s'\-]+$/.test(lastName)) {
        showErr('err-lastName', 'Name must contain letters only, no numbers or symbols.'); valid = false;
    }

    // Email — proper format
    if (!email) {
        showErr('err-email', 'Email address is required.'); valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showErr('err-email', 'Please enter a valid email (e.g. name@example.com).'); valid = false;
    }

    // Phone — optional but if filled must be 03XXXXXXXXX
    if (phone && !/^03[0-9]{9}$/.test(phone)) {
        showErr('err-phone', 'Phone must start with 03 and be exactly 11 digits (e.g. 03001234567).'); valid = false;
    }

    if (!valid) return;

    document.getElementById('contactForm').style.display = 'none';
    document.getElementById('contactSuccess').style.display = 'flex';
}

function resetForm() {
    document.getElementById('contactForm').reset();
    document.getElementById('contactForm').style.display = 'block';
    document.getElementById('contactSuccess').style.display = 'none';
    document.getElementById('charCount').textContent = '0';
}
</script>
</body>
</html>
