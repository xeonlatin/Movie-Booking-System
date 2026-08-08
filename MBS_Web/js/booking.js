// Booking/Payment Page JavaScript

// Load booking data from sessionStorage
document.addEventListener('DOMContentLoaded', function() {
    const bookingData = sessionStorage.getItem('bookingData');
    
    if (bookingData) {
        const data = JSON.parse(bookingData);
        console.log('Booking data loaded:', data);
        
        // In a real app, you would populate the booking summary with this data
        // For now, it's hardcoded in the HTML
    }
});

// Payment method selection
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        // Remove active class from all
        document.querySelectorAll('.payment-method').forEach(m => {
            m.classList.remove('active');
        });
        
        // Add active class to clicked
        this.classList.add('active');
        
        // Get payment type
        const paymentType = this.querySelector('input').value;
        
        // Hide all payment forms
        document.querySelectorAll('[id$="PaymentForm"]').forEach(form => {
            form.style.display = 'none';
        });
        
        // Show selected payment form
        const selectedForm = document.getElementById(paymentType + 'PaymentForm');
        if (selectedForm) {
            selectedForm.style.display = 'block';
        }
    });
});






// Card validation
function validateCard() {
    const cardNumber = document.getElementById('cardNumber')?.value.replace(/\s/g, '');
    const expiryDate = document.getElementById('expiryDate')?.value;
    const cvv = document.getElementById('cvv')?.value;

    let isValid = true;

    // Card number: just check it's 13-19 digits
    if (!cardNumber || cardNumber.length < 13 || cardNumber.length > 19) {
        isValid = false;
    }

    // Expiry date: MM/YY format and not expired
    if (expiryDate && expiryDate.length === 5) {
        const [month, year] = expiryDate.split('/').map(num => parseInt(num));
        const currentYear = new Date().getFullYear() % 100;
        const currentMonth = new Date().getMonth() + 1;

        if (month < 1 || month > 12) {
            isValid = false;
        } else if (year < currentYear || (year === currentYear && month < currentMonth)) {
            isValid = false;
        }
    } else {
        isValid = false;
    }

    // CVV: 3 or 4 digits
    if (!cvv || cvv.length < 3) {
        isValid = false;
    }

    return isValid;
}

// UPI apps selection
document.querySelectorAll('.upi-app').forEach(app => {
    app.addEventListener('click', function() {
        const appName = this.textContent.trim();
        showNotification(`Opening ${appName}...`);
        
        // In a real app, this would open the UPI app
        setTimeout(() => {
            window.location.href = 'confirmation.php';
        }, 1500);
    });
});

// Terms checkbox validation
const termsCheckbox = document.getElementById('terms');
const payButton = document.querySelector('.btn-pay');

if (termsCheckbox && payButton) {
    termsCheckbox.addEventListener('change', function() {
        updatePayButton();
    });
}

function updatePayButton() {
    const termsChecked = document.getElementById('terms')?.checked;
    const payButton = document.querySelector('.btn-pay');
    
    if (payButton) {
        if (termsChecked) {
            payButton.style.opacity = '1';
            payButton.style.cursor = 'pointer';
        } else {
            payButton.style.opacity = '0.5';
            payButton.style.cursor = 'not-allowed';
        }
    }
}

// Initial button state
updatePayButton();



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

// Auto-fill demo (for testing - remove in production)
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'q') {
        // Quick fill for testing
        const cardNumber = document.getElementById('cardNumber');
        const expiryDate = document.getElementById('expiryDate');
        const cvv = document.getElementById('cvv');
        
if (cardNumber) cardNumber.value = '4532 1488 0343 6467';
if (expiryDate) expiryDate.value = '12/28';
if (cvv) cvv.value = '123';
        
        showNotification('Demo card details filled!');
    }
});

console.log('Payment page loaded! 💳');
console.log('Tip: Press Ctrl+Q to auto-fill demo card details');
