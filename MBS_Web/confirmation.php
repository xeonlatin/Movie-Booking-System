<?php
session_start();
include "includes/db.php";

$payment_id = isset($_GET['payment_id']) ? intval($_GET['payment_id']) : 0;

$movieName  = isset($_GET['movie']) ? htmlspecialchars(urldecode($_GET['movie']), ENT_QUOTES, 'UTF-8') : 'Unknown Movie';
$movieImage = isset($_GET['image']) ? htmlspecialchars(urldecode($_GET['image']), ENT_QUOTES, 'UTF-8') : '';

$booking = null;
if ($payment_id) {
    $stmt = mysqli_prepare($conn,
        "SELECT b.booking_ref, b.seats, b.total_amount,
                s.show_date, s.start_time,
                t.name AS theater
         FROM payment p
         JOIN bookings b ON p.booking_id = b.id
         JOIN showtimes s ON b.showtime_id = s.id
         JOIN movies m ON s.movie_id = m.id
         JOIN theaters t ON m.theater_id = t.id
         WHERE p.id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $payment_id);
    mysqli_stmt_execute($stmt);
    $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$booking_ref  = $booking['booking_ref']  ?? 'N/A';
$seats        = $booking['seats']        ?? 'N/A';
$total_amount = $booking['total_amount'] ?? '0.00';
$theater      = $booking['theater']      ?? 'CineMax';
$show_date    = $booking['show_date']    ? date('l, F j, Y', strtotime($booking['show_date'])) : 'N/A';
$show_time    = $booking['start_time']   ? date('h:i A',     strtotime($booking['start_time'])) : 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php include "includes/header.php"; ?>

    <section class="confirmation-section">
        <div class="container">
            <div class="confirmation-content">
                <div class="success-animation">
                    <div class="checkmark-circle">
                        <i class="fas fa-check"></i>
                    </div>
                </div>
                <h1>Booking Confirmed!</h1>
                <p class="confirmation-message">Your tickets have been successfully booked. A confirmation email has been sent to your registered email address.</p>
                
                <div class="booking-id">
                    <span>Booking ID:</span>
                    <strong><?php echo htmlspecialchars($booking_ref); ?></strong>
                </div>

                <div class="ticket-container">
                    <div class="ticket">
                        <div class="ticket-header">
                            <div class="ticket-logo">
                                <i class="fas fa-film"></i>
                                <span>CineMax</span>
                            </div>
                            <div class="ticket-qr">
                                <i class="fas fa-qrcode"></i>
                            </div>
                        </div>
                        
                        <div class="ticket-body">
                            <div class="movie-poster-ticket">
                                <img src="<?php echo $movieImage; ?>" alt="Movie">
                            </div>
                            <div class="ticket-details">
                                <h2><?php echo $movieName; ?></h2>
                                <div class="ticket-info-grid">
                                    <div class="ticket-info-item">
                                        <i class="fas fa-building"></i>
                                        <div>
                                            <span class="label">Theatre</span>
                                            <span class="value"><?php echo htmlspecialchars($theater); ?></span>
                                        </div>
                                    </div>
                                    <div class="ticket-info-item">
                                        <i class="fas fa-calendar"></i>
                                        <div>
                                            <span class="label">Date</span>
                                            <span class="value"><?php echo $show_date; ?></span>
                                        </div>
                                    </div>
                                    <div class="ticket-info-item">
                                        <i class="fas fa-clock"></i>
                                        <div>
                                            <span class="label">Time</span>
                                            <span class="value"><?php echo $show_time; ?></span>
                                        </div>
                                    </div>
                                    <div class="ticket-info-item">
                                        <i class="fas fa-couch"></i>
                                        <div>
                                            <span class="label">Seats</span>
                                            <span class="value"><?php echo htmlspecialchars($seats); ?></span>
                                        </div>
                                    </div>
                                    <div class="ticket-info-item">
                                        <i class="fas fa-ticket-alt"></i>
                                        <div>
                                            <span class="label">Total</span>
                                            <span class="value">$<?php echo number_format($total_amount, 2); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="ticket-footer">
                            <div class="ticket-total">
                                <span>Total Paid</span>
                                <strong>$<?php echo number_format($total_amount, 2); ?></strong>
                            </div>
                            <div class="ticket-barcode">
                                <div class="barcode"></div>
                                <span><?php echo htmlspecialchars($booking_ref); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="confirmation-actions">
                    <button class="btn-download" onclick="window.print()">
                        <i class="fas fa-download"></i> Download Ticket
                    </button>
                    <button class="btn-email">
                        <i class="fas fa-envelope"></i> Email Ticket
                    </button>
                    <button class="btn-share">
                        <i class="fas fa-share-alt"></i> Share
                    </button>
                </div>

                <div class="important-info">
                    <h3><i class="fas fa-info-circle"></i> Important Information</h3>
                    <ul>
                        <li>Please arrive at the theatre at least 15 minutes before showtime</li>
                        <li>Show your e-ticket (digital or printed) at the entrance</li>
                        <li>Outside food and beverages are not allowed</li>
                        <li>Cancellation available up to 2 hours before showtime</li>
                        <li>3D glasses will be provided at the theatre</li>
                    </ul>
                </div>

                <div class="next-actions">
                    <a href="index.php" class="btn-secondary"><i class="fas fa-home"></i> Back to Home</a>
                    <a href="movies.php" class="btn-primary"><i class="fas fa-film"></i> Book More Tickets</a>
                </div>
            </div>
        </div>
    </section>

<?php include "includes/footer.php"; ?>
<script src="js/main.js?v=1"></script>
</body>
</html>