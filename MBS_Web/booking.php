<?php
session_start();
include "includes/db.php";

define('ADULT_PRICE', 25.00);
define('KIDS_PRICE',  12.50);
define('KIDS_MAX_AGE', 12);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ── Sanitize inputs ──────────────────────────────────────────────
    $booking_id     = isset($_POST['booking_id'])     ? intval($_POST['booking_id'])               : 0;
    $kids_count     = isset($_POST['kids_count'])     ? intval($_POST['kids_count'])                : 0;
    $payment_method = isset($_POST['payment_method']) ? htmlspecialchars($_POST['payment_method']) : 'card';
    $full_name      = trim($_POST['full_name']  ?? '');
    $email          = trim($_POST['email']       ?? '');
    $phone          = trim($_POST['phone']       ?? '');
    $status         = 'completed';
    $payment_date   = date('Y-m-d H:i:s');

    // ── Server-side validation ───────────────────────────────────────
    if (empty($full_name))
        $errors['full_name'] = 'Full name is required.';
    elseif (strlen($full_name) < 3)
        $errors['full_name'] = 'Full name must be at least 3 characters.';
elseif (!preg_match('/^[a-zA-Z\s\'\-]+$/', $full_name))
    $errors['full_name'] = 'Name must contain letters only — no numbers or special characters.';

    if (empty($email))
        $errors['email'] = 'Email address is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Please enter a valid email address.';

    if (empty($phone))
        $errors['phone'] = 'Phone number is required.';
elseif (!preg_match('/^03[0-9]{9}$/', $phone))
    $errors['phone'] = 'Phone must start with 03 and be exactly 11 digits (e.g. 03001234567).';

    if ($payment_method === 'card') {
        $card_number = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
        $expiry      = trim($_POST['expiry_date'] ?? '');
        $cvv         = trim($_POST['cvv']         ?? '');
        $card_name   = trim($_POST['card_name']   ?? '');

        if (empty($card_number) || !preg_match('/^\d{13,19}$/', $card_number))
            $errors['card_number'] = 'Please enter a valid card number (13–19 digits).';
        if (empty($expiry) || !preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiry))
            $errors['expiry'] = 'Enter expiry as MM/YY.';
        else {
            [$m, $y] = explode('/', $expiry);
            $exp = mktime(0, 0, 0, (int)$m + 1, 1, 2000 + (int)$y);
            if ($exp < time()) $errors['expiry'] = 'This card has expired.';
        }
        if (empty($cvv) || !preg_match('/^\d{3,4}$/', $cvv))
            $errors['cvv'] = 'CVV must be 3 or 4 digits.';

    }

    if ($payment_method === 'upi') {
        $upi_id = trim($_POST['upi_id'] ?? '');
        if (empty($upi_id) || !preg_match('/^[\w.\-]+@[\w]+$/', $upi_id))
            $errors['upi_id'] = 'Enter a valid UPI ID (e.g. name@upi).';
    }

    if (!isset($_POST['terms']))
        $errors['terms'] = 'You must agree to the Terms & Conditions.';

    // ── Process if no errors ─────────────────────────────────────────
    if (empty($errors)) {
        $base_amount   = floatval($_POST['base_amount'] ?? 0.00);
        $kids_discount = $kids_count * (ADULT_PRICE - KIDS_PRICE);
        $amount        = max(0, $base_amount - $kids_discount);

        if (!isset($conn)) {
            $errors['db'] = "Database connection failed. Check includes/db.php";
        } else {

            // ── INSERT INTO bookings ─────────────────────────────────
            $booking_ref = 'BK' . strtoupper(uniqid());
            $user_id     = $_SESSION['user_id'] ?? 1;
            
            $showtime_id = intval($_POST['showtime_id'] ?? $_GET['showtime_id'] ?? $_SESSION['showtime_id'] ?? 1);
            $seats       = $_POST['seats'] ?? 'N/A'; 

            $stmt1 = $conn->prepare(
                "INSERT INTO bookings (user_id, showtime_id, seats, total_amount, status, booking_ref, created_at, updated_at)
                 VALUES (?, ?, ?, ?, 'confirmed', ?, NOW(), NOW())"
            );
            if (!$stmt1) {
                $errors['db'] = "Booking prepare failed: " . $conn->error;
            } else {
                $stmt1->bind_param("iisds", $user_id, $showtime_id, $seats, $amount, $booking_ref);
                if ($stmt1->execute()) {
                    $booking_id = $stmt1->insert_id;
                    $stmt1->close();

                    // ── INSERT INTO payment ──────────────────────────
                    $stmt = $conn->prepare(
                        "INSERT INTO payment (booking_id, amount, status, payment_date) VALUES (?, ?, ?, ?)"
                    );
                    if (!$stmt) {
                        $errors['db'] = "Query prepare failed: " . $conn->error;
                    } else {
                        $stmt->bind_param("idss", $booking_id, $amount, $status, $payment_date);
                        if ($stmt->execute()) {
                            $payment_id = $stmt->insert_id;
                            $stmt->close();
                            $mN = urlencode($_POST['movie_name']  ?? '');
                            $mI = urlencode($_POST['movie_image'] ?? '');
                            header("Location: confirmation.php?movie=$mN&image=$mI&payment_id=$payment_id");
                            exit();
                        } else {
                            $errors['db'] = "Payment failed. Error: " . $stmt->error;
                            $stmt->close();
                        }
                    }
                } else {
                    $errors['db'] = "Booking insert failed. Error: " . $stmt1->error;
                    $stmt1->close();
                }
            }
        }
    }
}

// ── Page GET vars ────────────────────────────────────────────────────
$movieName  = isset($_GET['movie'])      ? urldecode($_GET['movie'])   : 'Avatar: The Way of Water';
$movieImage = isset($_GET['image'])      ? urldecode($_GET['image'])   : 'https://images.unsplash.com/photo-1594908900066-3f47337549d8?w=300';
$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
$seats      = isset($_GET['seats'])      ? htmlspecialchars(urldecode($_GET['seats']), ENT_QUOTES, 'UTF-8') : ''; 
$get_showtime_id = isset($_GET['showtime_id']) ? intval($_GET['showtime_id']) : 1; 

$movieName  = htmlspecialchars($movieName,  ENT_QUOTES, 'UTF-8');
$movieImage = htmlspecialchars($movieImage, ENT_QUOTES, 'UTF-8');

// Helper: old POST value
function old($key, $default = '') {
    return htmlspecialchars($_POST[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}
// Helper: error span
function err($key, $errors) {
    return isset($errors[$key])
        ? '<span class="field-error"><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($errors[$key]) . '</span>'
        : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
</head>
<body>
<?php include "includes/header.php"; ?>

    <section class="booking-progress">
        <div class="container">
            <div class="progress-steps">
                <div class="step completed"><div class="step-icon"><i class="fas fa-film"></i></div><span>Movie &amp; Show</span></div>
                <div class="step completed"><div class="step-icon"><i class="fas fa-couch"></i></div><span>Select Seats</span></div>
                <div class="step active"><div class="step-icon"><i class="fas fa-credit-card"></i></div><span>Payment</span></div>
                <div class="step"><div class="step-icon"><i class="fas fa-ticket-alt"></i></div><span>Confirmation</span></div>
            </div>
        </div>
    </section>

    <section class="payment-section">
        <div class="container">

            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <strong><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $e): ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="payment-grid">
                <!-- ── LEFT: Payment Form ─────────────────────────────── -->
                <div class="payment-form-panel">
                    <h2><i class="fas fa-credit-card"></i> Payment Details</h2>

                    <form method="POST" action="booking.php" id="paymentForm" novalidate>
                        <input type="hidden" name="booking_id"     value="<?php echo $booking_id; ?>">
                        <input type="hidden" name="base_amount" value="<?php echo isset($_GET['base_amount']) ? htmlspecialchars($_GET['base_amount']) : '0.00'; ?>">
                        <input type="hidden" name="movie_name"     value="<?php echo $movieName; ?>">
                        <input type="hidden" name="movie_image"    value="<?php echo $movieImage; ?>">
                        <input type="hidden" name="kids_count"     id="kidsCountInput" value="0">
                        <input type="hidden" name="payment_method" id="paymentMethodHidden" value="card">
                        <input type="hidden" name="seats"          value="<?php echo $seats; ?>"> 
                        <input type="hidden" name="showtime_id"    value="<?php echo isset($_GET['showtime_id']) ? intval($_GET['showtime_id']) : 1; ?>"> 

                        <!-- Kids discount -->
                        <div class="form-section" style="background:#1f1f1f;border:1px solid #2a2a2a;border-radius:6px;padding:16px 20px;margin-bottom:24px;">
                            <h3 style="color:var(--warning);margin-bottom:14px;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:1px;">
                                <i class="fas fa-child"></i> &nbsp;Kids Discount — Under <?php echo KIDS_MAX_AGE; ?> yrs (50% OFF)
                            </h3>
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                                <div>
                                    <span style="color:var(--text-primary);font-weight:600;font-size:15px;">Kids Ticket</span>
                                    <span style="background:#c5c2c2;color:var(--warning);font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-left:8px;">$<?php echo number_format(KIDS_PRICE,2); ?> each</span>
                                    <div style="color:var(--text-secondary);font-size:13px;margin-top:4px;">Regular $<?php echo number_format(ADULT_PRICE,2); ?> · Save $<?php echo number_format(ADULT_PRICE-KIDS_PRICE,2); ?> per ticket</div>
                                </div>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <button type="button" onclick="changeKids(-1)" style="width:32px;height:32px;border-radius:6px;border:1px solid var(--border-color);background:var(--bg-light);color:var(--text-primary);font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;">−</button>
                                    <span id="kidsQtyDisplay" style="min-width:24px;text-align:center;font-size:16px;font-weight:700;color:var(--text-primary);">0</span>
                                    <button type="button" onclick="changeKids(1)" style="width:32px;height:32px;border-radius:6px;border:1px solid var(--border-color);background:var(--bg-light);color:var(--text-primary);font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;">+</button>
                                    <span id="kidsSavingLabel" style="color:var(--success);font-size:13px;font-weight:600;min-width:80px;">$0.00 saved</span>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="form-section">
                            <h3>Contact Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Full Name *</label>
                                    <input type="text" name="full_name" id="full_name"
                                           value="<?php echo old('full_name'); ?>"
                                           maxlength="80" autocomplete="name"
                                           class="<?php echo isset($errors['full_name']) ? 'invalid' : ''; ?>">
                                    <?php echo err('full_name', $errors); ?>
                                </div>
                                <div class="form-group">
                                    <label>Email Address *</label>
                                    <input type="email" name="email" id="email"
                                           value="<?php echo old('email'); ?>"
                                           autocomplete="email"
                                           class="<?php echo isset($errors['email']) ? 'invalid' : ''; ?>">
                                    <?php echo err('email', $errors); ?>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Phone Number *</label>
                                    <input type="tel" name="phone" id="phone"
                                           value="<?php echo old('phone'); ?>"
                                           maxlength="15" autocomplete="tel"
                                           class="<?php echo isset($errors['phone']) ? 'invalid' : ''; ?>">
                                    <?php echo err('phone', $errors); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="form-section">
                            <h3>Select Payment Method</h3>
                            <div class="payment-methods">
                                <label class="payment-method <?php echo (old('payment','card')==='card')?'active':''; ?>">
                                    <input type="radio" name="payment" value="card" <?php echo (old('payment','card')==='card')?'checked':''; ?> onchange="switchMethod(this)">
                                    <div class="method-content"><i class="fas fa-credit-card"></i><span>Credit/Debit Card</span></div>
                                </label>
                                <label class="payment-method <?php echo (old('payment')==='upi')?'active':''; ?>">
                                    <input type="radio" name="payment" value="upi" <?php echo (old('payment')==='upi')?'checked':''; ?> onchange="switchMethod(this)">
                                    <div class="method-content"><i class="fas fa-mobile-alt"></i><span>UPI</span></div>
                                </label>
                                <label class="payment-method <?php echo (old('payment')==='wallet')?'active':''; ?>">
                                    <input type="radio" name="payment" value="wallet" <?php echo (old('payment')==='wallet')?'checked':''; ?> onchange="switchMethod(this)">
                                    <div class="method-content"><i class="fas fa-wallet"></i><span>Wallet</span></div>
                                </label>
                                <label class="payment-method <?php echo (old('payment')==='netbanking')?'active':''; ?>">
                                    <input type="radio" name="payment" value="netbanking" <?php echo (old('payment')==='netbanking')?'checked':''; ?> onchange="switchMethod(this)">
                                    <div class="method-content"><i class="fas fa-university"></i><span>Net Banking</span></div>
                                </label>
                            </div>
                        </div>

                        <!-- Card Details -->
                        <div class="form-section" id="cardPaymentForm"
                             style="display:<?php echo (old('payment','card')==='card')?'block':'none'; ?>;">
                            <h3>Card Details</h3>
                            <div class="card-brands">
                                <img src="https://img.icons8.com/color/48/visa.png" alt="Visa">
                                <img src="https://img.icons8.com/color/48/mastercard.png" alt="Mastercard">
                                <img src="https://img.icons8.com/color/48/amex.png" alt="Amex">
                            </div>
                            <div class="form-group">
                                <label>Card Number *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-credit-card"></i>
                                    <input type="text" name="card_number" id="cardNumber" maxlength="19"
                                           placeholder="1234 5678 9012 3456"
                                           value="<?php echo old('card_number'); ?>"
                                           class="<?php echo isset($errors['card_number']) ? 'invalid' : ''; ?>">
                                </div>
                                <?php echo err('card_number', $errors); ?>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Expiry Date *</label>
                                    <input type="text" name="expiry_date" id="expiryDate" maxlength="5"
                                           placeholder="MM/YY"
                                           value="<?php echo old('expiry_date'); ?>"
                                           class="<?php echo isset($errors['expiry']) ? 'invalid' : ''; ?>">
                                    <?php echo err('expiry', $errors); ?>
                                </div>
                                <div class="form-group">
                                    <label>CVV *</label>
                                    <div class="input-with-icon">
                                        <input type="password" name="cvv" id="cvv" maxlength="4"
                                               placeholder="•••"
                                               value="<?php echo old('cvv'); ?>"
                                               class="<?php echo isset($errors['cvv']) ? 'invalid' : ''; ?>">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <?php echo err('cvv', $errors); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Cardholder Name *</label>
                                <input type="text" name="card_name" id="cardName"
                                       placeholder="Name as on card"
                                       value="<?php echo old('card_name'); ?>"
                                       class="<?php echo isset($errors['card_name']) ? 'invalid' : ''; ?>">
                                <?php echo err('card_name', $errors); ?>
                            </div>
                            <div class="form-checkbox">
                                <input type="checkbox" id="saveCard" name="save_card">
                                <label for="saveCard">Save this card for future payments</label>
                            </div>
                        </div>

                        <!-- UPI -->
                        <div class="form-section" id="upiPaymentForm"
                             style="display:<?php echo (old('payment')==='upi')?'block':'none'; ?>;">
                            <h3>UPI Payment</h3>
                            <div class="form-group">
                                <label>Enter UPI ID *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-at"></i>
                                    <input type="text" name="upi_id" id="upiId"
                                           placeholder="yourname@upi"
                                           value="<?php echo old('upi_id'); ?>"
                                           class="<?php echo isset($errors['upi_id']) ? 'invalid' : ''; ?>">
                                </div>
                                <?php echo err('upi_id', $errors); ?>
                            </div>
                            <div class="upi-apps">
                                <button type="button" class="upi-app"><img src="https://img.icons8.com/color/48/google-pay-india.png" alt="GPay"> Google Pay</button>
                                <button type="button" class="upi-app"><img src="https://img.icons8.com/color/48/paytm.png" alt="Paytm"> Paytm</button>
                                <button type="button" class="upi-app"><img src="https://img.icons8.com/color/48/phonepe.png" alt="PhonePe"> PhonePe</button>
                            </div>
                        </div>
                        <!-- Wallet / Net Banking message -->
<div id="walletMsg" class="form-section" style="display:none; text-align:center; padding:24px; color:var(--text-secondary);">
    <i class="fas fa-check-circle" style="font-size:40px; color:#46d369; margin-bottom:12px; display:block;"></i>
    <p style="font-size:15px;">No additional details needed.<br>You'll be redirected to complete payment after clicking Pay.</p>
</div>

                        <!-- Terms -->
                        <div class="form-section">
                            <div class="form-checkbox">
                                <input type="checkbox" id="terms" name="terms"
                                       <?php echo isset($_POST['terms']) ? 'checked' : ''; ?>>
                                <label for="terms">I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a></label>
                            </div>
                            <?php echo err('terms', $errors); ?>
                        </div>

                        <button type="submit" class="btn-pay" id="submitBtn">
                            <i class="fas fa-lock"></i> Pay <span id="payBtnAmount">$0.00</span>
                        </button>
                    </form>

                    <div class="secure-payment"><i class="fas fa-shield-alt"></i><span>Your payment information is secure and encrypted</span></div>
                </div>

                <!-- ── RIGHT: Booking Summary ────────────────────────── -->
                <div class="booking-summary-sticky">
                    <div class="summary-card">
                        <h3><i class="fas fa-ticket-alt"></i> Booking Summary</h3>
                        <div class="movie-summary">
                            <img src="<?php echo $movieImage; ?>" alt="Movie">
                            <div class="movie-summary-info"><h4><?php echo $movieName; ?></h4><p>IMAX 3D | English | PG-13</p></div>
                        </div>
                        <div class="booking-info-list">
                            <?php
$showtime_info = null;
if ($get_showtime_id) {
    $st = mysqli_prepare($conn, "SELECT s.start_time, s.show_date, t.name AS theater 
        FROM showtimes s 
        JOIN movies m ON s.movie_id = m.id 
        JOIN theaters t ON m.theater_id = t.id 
        WHERE s.id = ?");
    mysqli_stmt_bind_param($st, "i", $get_showtime_id);
    mysqli_stmt_execute($st);
    $showtime_info = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
}
?>
<div class="info-row"><span><i class="fas fa-building"></i> Theatre</span><span><?php echo $showtime_info ? htmlspecialchars($showtime_info['theater']) : 'CineMax'; ?></span></div>
<div class="info-row"><span><i class="fas fa-calendar"></i> Date</span><span><?php echo $showtime_info ? date('D, M j, Y', strtotime($showtime_info['show_date'])) : 'N/A'; ?></span></div>
<div class="info-row"><span><i class="fas fa-clock"></i> Time</span><span><?php echo $showtime_info ? date('h:i A', strtotime($showtime_info['start_time'])) : 'N/A'; ?></span></div>
                            <div class="info-row"><span><i class="fas fa-couch"></i> Seats</span><span><?php echo !empty($seats) ? $seats : 'Not selected'; ?></span></div>
                        </div>
                        <div class="price-breakdown">
                            <div class="price-row"><span>Seats</span><span>$<span id="summarySeatsTotal">0.00</span></span></div>
<div class="price-row discount" id="summaryPromoRow" style="display:none;"><span>Promo Discount</span><span id="summaryPromoAmt">- $0.00</span></div>
                            <div class="price-row discount" id="kidsDiscountRow" style="display:none;">
                                <span><i class="fas fa-child"></i> Kids Discount</span>
                                <span id="kidsDiscountAmount" style="color:var(--success);">- $0.00</span>
                            </div>
                            <div class="price-row"><span>Booking Fee (5%)</span><span>$<span id="summaryFee">0.00</span></span></div>
<div class="price-row"><span>Tax (10%)</span><span>$<span id="summaryTax">0.00</span></span></div>
                            <div class="price-divider"></div>
                            <div class="price-row total"><span>Total Amount</span><span id="totalAmount">$0.00</span></div>
                        </div>
                        <div class="timer-warning"><i class="fas fa-clock"></i><span>Complete payment in <strong id="paymentTimer">05:00</strong></span></div>
                        <div class="cancellation-policy"><h4><i class="fas fa-info-circle"></i> Cancellation Policy</h4><p>Cancellation available up to 2 hours before show time with 80% refund.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include "includes/footer.php"; ?>

<script src="js/booking.js?v=5"></script>

<script>
const ADULT_PRICE = <?php echo ADULT_PRICE; ?>;
const KIDS_PRICE  = <?php echo KIDS_PRICE; ?>;
const urlParams   = new URLSearchParams(window.location.search);
const BASE_TOTAL  = parseFloat(urlParams.get('base_amount') || '0.00');
// Populate summary from URL params
(function() { try {
    // Reverse-calculate subtotal from total (total = subtotal * 1.05 * 1.10)
    const subtotal   = BASE_TOTAL / (1.05 * 1.10);
    const fee        = subtotal * 0.05;
    const tax        = (subtotal + fee) * 0.10;

    document.getElementById('summarySeatsTotal').textContent = subtotal.toFixed(2);
    document.getElementById('summaryFee').textContent        = fee.toFixed(2);
    document.getElementById('summaryTax').textContent        = tax.toFixed(2);
    document.getElementById('totalAmount').textContent       = '$' + BASE_TOTAL.toFixed(2);
    document.getElementById('payBtnAmount').textContent      = '$' + BASE_TOTAL.toFixed(2);
    const baInput = document.querySelector('[name="base_amount"]');
    if (baInput) baInput.value = BASE_TOTAL.toFixed(2);
} catch(e) { console.error('Summary init error:', e); } })();
let kidsCount = 0;

function changeKids(delta) {
    const seatsCount = (urlParams.get('seats') || '').split(',').filter(Boolean).length;
    kidsCount = Math.min(Math.max(0, kidsCount + delta), seatsCount);
    document.getElementById('kidsCountInput').value = kidsCount;
    document.getElementById('kidsQtyDisplay').textContent = kidsCount;

    const subtotal    = BASE_TOTAL / (1.05 * 1.10);
    const kidsTotal   = kidsCount * KIDS_PRICE;
    const newSubtotal = subtotal + kidsTotal;
    const fee         = newSubtotal * 0.05;
    const tax         = (newSubtotal + fee) * 0.10;
    const newTotal    = newSubtotal + fee + tax;

    document.getElementById('summaryFee').textContent = fee.toFixed(2);
    document.getElementById('summaryTax').textContent = tax.toFixed(2);
    document.getElementById('kidsSavingLabel').textContent =
        kidsCount > 0 ? '$' + kidsTotal.toFixed(2) : '$0.00';

    const row = document.getElementById('kidsDiscountRow');
    if (kidsCount > 0) {
        row.style.display = 'flex';
        document.getElementById('kidsDiscountAmount').textContent =
            '+ $' + kidsTotal.toFixed(2) + ' (' + kidsCount + ' kid' + (kidsCount > 1 ? 's' : '') + ')';
    } else { row.style.display = 'none'; }

    document.getElementById('totalAmount').textContent  = '$' + newTotal.toFixed(2);
    document.getElementById('payBtnAmount').textContent = '$' + newTotal.toFixed(2);
}


function switchMethod(radio) {
    document.getElementById('paymentMethodHidden').value = radio.value;
    document.getElementById('cardPaymentForm').style.display = radio.value === 'card' ? 'block' : 'none';
    document.getElementById('upiPaymentForm').style.display  = radio.value === 'upi'  ? 'block' : 'none';
    document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('active'));
    radio.closest('.payment-method').classList.add('active');

    // For wallet/netbanking, no extra fields needed — show a simple confirmation message
    const walletMsg = document.getElementById('walletMsg');
    if (walletMsg) walletMsg.style.display = (radio.value === 'wallet' || radio.value === 'netbanking') ? 'block' : 'none';
}

let secs = 300;
const timerEl = document.getElementById('paymentTimer');
const tick = setInterval(() => {
    if (--secs <= 0) { clearInterval(tick); timerEl.textContent = '00:00'; return; }
    timerEl.textContent = String(Math.floor(secs/60)).padStart(2,'0') + ':' + String(secs%60).padStart(2,'0');
}, 1000);

const $ = id => document.getElementById(id);

function setFieldState(input, valid, msg) {
    input.classList.toggle('invalid', !valid);
    input.classList.toggle('valid',    valid);
    let errEl = input.parentElement.querySelector('.field-error');
    if (!errEl) errEl = input.closest('.form-group')?.querySelector('.field-error');
    if (!errEl) {
        errEl = document.createElement('span');
        errEl.className = 'field-error';
        input.closest('.form-group').appendChild(errEl);
    }
    if (!valid && msg) {
        errEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + msg;
        errEl.style.display = 'block';
    } else {
        errEl.style.display = 'none';
    }
}

function validateName(input) {
    const v = input.value.trim();
    if (!v) return setFieldState(input, false, 'Full name is required.');
    if (v.length < 3) return setFieldState(input, false, 'At least 3 characters required.');
    if (!/^[a-zA-Z\s'\-]+$/.test(v)) return setFieldState(input, false, 'Only letters, spaces, hyphens allowed.');
    setFieldState(input, true, '');
}
function validateEmail(input) {
    const v = input.value.trim();
    if (!v) return setFieldState(input, false, 'Email is required.');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return setFieldState(input, false, 'Enter a valid email address.');
    setFieldState(input, true, '');
}
function validatePhone(input) {
    const v = input.value.trim();
    if (!v) return setFieldState(input, false, 'Phone number is required.');
    if (!/^03[0-9]{9}$/.test(v)) return setFieldState(input, false, 'Phone must start with 03 and be exactly 11 digits (e.g. 03001234567).');
    setFieldState(input, true, '');
}
function validateCardNumber(input) {
    const v = input.value.replace(/\s/g,'');
    if (!v) return setFieldState(input, false, 'Card number is required.');
    if (!/^\d{13,19}$/.test(v)) return setFieldState(input, false, 'Must be 13–19 digits.');
    setFieldState(input, true, '');
}
function validateExpiry(input) {
    const v = input.value.trim();
    if (!v) return setFieldState(input, false, 'Expiry date is required.');
    if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(v)) return setFieldState(input, false, 'Use MM/YY format.');
    const [m, y] = v.split('/');
    const exp = new Date(2000 + +y, +m, 1);
    if (exp <= new Date()) return setFieldState(input, false, 'This card has expired.');
    setFieldState(input, true, '');
}
function validateCVV(input) {
    const v = input.value.trim();
    if (!v) return setFieldState(input, false, 'CVV is required.');
    if (!/^\d{3,4}$/.test(v)) return setFieldState(input, false, 'CVV must be 3 or 4 digits.');
    setFieldState(input, true, '');
}
function validateUPI(input) {
    const v = input.value.trim();
    if (!v) return setFieldState(input, false, 'UPI ID is required.');
    if (!/^[\w.\-]+@[\w]+$/.test(v)) return setFieldState(input, false, 'Enter a valid UPI ID (e.g. name@upi).');
    setFieldState(input, true, '');
}

$('full_name').addEventListener('blur',  e => validateName(e.target));
$('full_name').addEventListener('input', e => validateName(e.target));
$('email').addEventListener('blur',  e => validateEmail(e.target));
$('email').addEventListener('input', e => validateEmail(e.target));
$('phone').addEventListener('blur',  e => validatePhone(e.target));
$('phone').addEventListener('input', e => validatePhone(e.target));
$('cardNumber').addEventListener('blur',  e => validateCardNumber(e.target));
$('cardNumber').addEventListener('input', e => {
    let val = e.target.value.replace(/\D/g,'').substring(0,16);
    e.target.value = val.replace(/(.{4})/g,'$1 ').trim();
    validateCardNumber(e.target);
});
$('expiryDate').addEventListener('blur',  e => validateExpiry(e.target));
$('expiryDate').addEventListener('input', e => {
    let val = e.target.value.replace(/\D/g,'');
    if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2,4);
    e.target.value = val;
    validateExpiry(e.target);
});
$('cvv').addEventListener('blur',  e => validateCVV(e.target));
$('cvv').addEventListener('input', e => validateCVV(e.target));
if ($('upiId')) {
    $('upiId').addEventListener('blur',  e => validateUPI(e.target));
    $('upiId').addEventListener('input', e => validateUPI(e.target));
}

document.getElementById('paymentForm').addEventListener('submit', function(e) {
    let ok = true;
    validateName($('full_name'));
    validateEmail($('email'));
    validatePhone($('phone'));
    if ($('full_name').classList.contains('invalid')) ok = false;
    if ($('email').classList.contains('invalid'))     ok = false;
    if ($('phone').classList.contains('invalid'))     ok = false;

    const method = document.getElementById('paymentMethodHidden').value;
    if (method === 'card') {
        validateCardNumber($('cardNumber'));
        validateExpiry($('expiryDate'));
        validateCVV($('cvv'));
        if ($('cardNumber').classList.contains('invalid')) ok = false;
        if ($('expiryDate').classList.contains('invalid')) ok = false;
        if ($('cvv').classList.contains('invalid'))        ok = false;
    }
    if (method === 'upi') {
        validateUPI($('upiId'));
        if ($('upiId').classList.contains('invalid')) ok = false;
    }
    if (!$('terms').checked) {
        let errEl = $('terms').closest('.form-checkbox').nextElementSibling;
        if (!errEl || !errEl.classList.contains('field-error')) {
            errEl = document.createElement('span');
            errEl.className = 'field-error';
            $('terms').closest('.form-section').appendChild(errEl);
        }
        errEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> You must agree to the Terms & Conditions.';
        errEl.style.display = 'block';
        ok = false;
    }
if (!ok) {
        e.preventDefault();
    } else {
        const btn = document.querySelector('.btn-pay');
        if (btn) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.style.opacity = '0.7';
            btn.style.cursor = 'not-allowed';
        }
    }
});
</script>
</body>
</html>