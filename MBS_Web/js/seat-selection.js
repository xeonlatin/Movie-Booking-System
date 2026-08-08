const selectedSeats = new Set();
let totalAmount = 0;
const bookingFeeRate = 0.05;
const taxRate = 0.10;

const urlParams  = new URLSearchParams(window.location.search);
const showtimeId = urlParams.get('showtime_id') || '1';

// Fetch already booked seats and mark them reserved
fetch('get_seats.php?showtime_id=' + showtimeId + '&_=' + Date.now())
    .then(res => res.json())
    .then(data => {
        data.booked.forEach(seatId => {
            const btn = document.querySelector('[data-seat="' + seatId + '"]');
            if (btn) {
                btn.classList.add('reserved');
                btn.disabled = true;
            }
        });
    });

// Seat click
document.querySelectorAll('.seat').forEach(seat => {
    seat.addEventListener('click', function () {
        if (this.classList.contains('reserved')) return;
        const seatNumber = this.dataset.seat;
        if (this.classList.contains('selected')) {
            this.classList.remove('selected');
            selectedSeats.delete(seatNumber);
        } else {
            this.classList.add('selected');
            selectedSeats.add(seatNumber);
        }
        updateBookingSummary();
    });
});

function updateBookingSummary() {
    const selectedSeatsList = document.getElementById('selectedSeatsList');
    const seatCount         = document.getElementById('seatCount');
    const seatsTotal        = document.getElementById('seatsTotal');
    const bookingFee        = document.getElementById('bookingFee');
    const tax               = document.getElementById('tax');
    const totalAmountEl     = document.getElementById('totalAmount');
    const proceedBtn        = document.getElementById('proceedBtn');

    selectedSeatsList.innerHTML = '';

    if (selectedSeats.size === 0) {
        selectedSeatsList.innerHTML = '<p class="no-seats">No seats selected</p>';
        proceedBtn.disabled = true;
        seatCount.textContent = '0';
        seatsTotal.textContent = '0.00';
        bookingFee.textContent = '0.00';
        tax.textContent = '0.00';
        totalAmountEl.textContent = '0.00';
        return;
    }

    let subtotal = 0;
    selectedSeats.forEach(seatNumber => {
        const seatButton = document.querySelector('[data-seat="' + seatNumber + '"]');
        const price = parseFloat(seatButton.dataset.price);
        subtotal += price;
        const seatItem = document.createElement('div');
        seatItem.className = 'seat-item';
        seatItem.innerHTML = '<span>Seat ' + seatNumber + '</span><span>$' + price.toFixed(2) + '</span>';
        selectedSeatsList.appendChild(seatItem);
    });

    const bookingFeeAmount = subtotal * bookingFeeRate;
    const taxAmount = (subtotal + bookingFeeAmount) * taxRate;
    totalAmount = subtotal + bookingFeeAmount + taxAmount;

    seatCount.textContent     = selectedSeats.size;
    seatsTotal.textContent    = subtotal.toFixed(2);
    bookingFee.textContent    = bookingFeeAmount.toFixed(2);
    tax.textContent           = taxAmount.toFixed(2);
    totalAmountEl.textContent = totalAmount.toFixed(2);
    proceedBtn.disabled       = false;
}

// Clear button
const clearBtn = document.getElementById('clearBtn');
if (clearBtn) {
    clearBtn.addEventListener('click', function () {
        document.querySelectorAll('.seat.selected').forEach(seat => seat.classList.remove('selected'));
        selectedSeats.clear();
        updateBookingSummary();
    });
}

// Proceed — save seats to DB first, then redirect to booking
const proceedBtn = document.getElementById('proceedBtn');
if (proceedBtn) {
    proceedBtn.addEventListener('click', function () {
        if (selectedSeats.size === 0) return;

        const seatsArray = Array.from(selectedSeats);
        const movieName  = urlParams.get('movie') || '';
        const movieImage = urlParams.get('image') || '';

        // Disable button to prevent double-click
        proceedBtn.disabled = true;
        proceedBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Reserving...';

        fetch('save_seats.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                showtime_id: parseInt(showtimeId),
                seats: seatsArray
            })
        })
        .then(res => res.json())
        .then(data => {
            console.log('save_seats response:', data);
            if (data.success) {
                window.location.href = 'booking.php'
                    + '?movie='       + encodeURIComponent(movieName)
                    + '&image='       + encodeURIComponent(movieImage)
                    + '&seats='       + encodeURIComponent(seatsArray.join(','))
                    + '&showtime_id=' + encodeURIComponent(showtimeId)
                    + '&base_amount=' + encodeURIComponent(totalAmount.toFixed(2));
            } else {
                // Re-enable button so user can try again
                proceedBtn.disabled = false;
                proceedBtn.innerHTML = '<i class="fas fa-lock"></i> Proceed to Payment';
                showNotification(data.message || 'Could not reserve seats. Please try again.');

                // If seats were already taken, refresh the seat map to show updated reservations
                if (data.message && data.message.includes('already booked')) {
                    setTimeout(() => location.reload(), 2000);
                }
            }
        })
        .catch(err => {
            console.error('save_seats error:', err);
            proceedBtn.disabled = false;
            proceedBtn.innerHTML = '<i class="fas fa-lock"></i> Proceed to Payment';
            showNotification('Could not reserve seats. Please try again.');
        });
    });
}

// Promo code
const promoInput = document.getElementById('promoInput');
const applyBtn   = document.querySelector('.btn-apply');
if (applyBtn && promoInput) {
    applyBtn.addEventListener('click', function () {
        const promoCode = promoInput.value.trim().toUpperCase();
        if (!promoCode) { showNotification('Please enter a promo code'); return; }

        fetch('apply_promo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ code: promoCode })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const discount       = data.discount_percent / 100;
                const discountAmount = totalAmount * discount;
                totalAmount          = totalAmount - discountAmount;
                document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
                const priceBreakdown   = document.querySelector('.price-breakdown');
                const existingDiscount = priceBreakdown.querySelector('.discount-row');
                if (existingDiscount) existingDiscount.remove();
                const discountRow = document.createElement('div');
                discountRow.className = 'price-row discount-row';
                discountRow.style.color = '#46d369';
                discountRow.innerHTML = '<span>Promo (' + data.code + ')</span><span>- $' + discountAmount.toFixed(2) + '</span>';
                priceBreakdown.insertBefore(discountRow, priceBreakdown.querySelector('.price-divider'));
                showNotification('Promo applied! Saved $' + discountAmount.toFixed(2));
                promoInput.value  = '';
                applyBtn.disabled = true;
            } else {
                showNotification(data.message);
            }
        })
        .catch(() => showNotification('Could not apply promo code. Try again.'));
    });
}

function showNotification(message) {
    const n = document.createElement('div');
    n.textContent = message;
    n.style.cssText = 'position:fixed;bottom:30px;right:30px;background:#e50914;color:white;padding:15px 25px;border-radius:8px;box-shadow:0 10px 30px rgba(0,0,0,0.3);z-index:10000;';
    document.body.appendChild(n);
    setTimeout(() => { n.style.opacity = '0'; setTimeout(() => n.remove(), 300); }, 3000);
}
