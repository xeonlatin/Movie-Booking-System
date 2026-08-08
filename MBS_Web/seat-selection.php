<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seats - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php
include "includes/header.php";

// Get movie details from URL parameters
$movieName = isset($_GET['movie']) ? urldecode($_GET['movie']) : 'Avatar: The Way of Water';
$movieImage = isset($_GET['image']) ? urldecode($_GET['image']) : 'https://images.unsplash.com/photo-1594908900066-3f47337549d8?w=300';

// Sanitize for HTML output
$movieName = htmlspecialchars($movieName, ENT_QUOTES, 'UTF-8');
$movieImage = htmlspecialchars($movieImage, ENT_QUOTES, 'UTF-8');
?>
   

    <!-- Booking Progress -->
    <section class="booking-progress">
        <div class="container">
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-icon"><i class="fas fa-film"></i></div>
                    <span>Movie & Show</span>
                </div>
                <div class="step active">
                    <div class="step-icon"><i class="fas fa-couch"></i></div>
                    <span>Select Seats</span>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fas fa-credit-card"></i></div>
                    <span>Payment</span>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fas fa-ticket-alt"></i></div>
                    <span>Confirmation</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Details -->
    <section class="booking-details-bar">
        <div class="container">
            <div class="booking-info-grid">
                <div class="info-block">
                    <h4><?php echo $movieName; ?></h4>
                    <p>IMAX 3D | English | PG-13</p>
                </div>
                <div class="info-block">
                    <h4>CineMax IMAX Theatre</h4>
                    <p>Downtown Mall, 5th Avenue</p>
                </div>
                <div class="info-block">
                    <h4>Monday, March 15, 2024</h4>
                    <p>04:45 PM</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Seat Selection Section -->
    <section class="seat-selection-section">
        <div class="container-wide">
            <div class="seat-layout-wrapper">
                <!-- Left Panel - Seat Map -->
                <div class="seat-map-panel">
                    <div class="screen-container">
                        <div class="screen">
                            <i class="fas fa-film"></i> SCREEN
                        </div>
                    </div>

                    <!-- Seat Legend -->
                    <div class="seat-legend">
                        <div class="legend-item">
                            <div class="seat-demo available"></div>
                            <span>Available</span>
                        </div>
                        <div class="legend-item">
                            <div class="seat-demo selected"></div>
                            <span>Selected</span>
                        </div>
                        <div class="legend-item">
                            <div class="seat-demo reserved"></div>
                            <span>Reserved</span>
                        </div>
                        <div class="legend-item">
                            <div class="seat-demo premium"></div>
                            <span>Premium</span>
                        </div>
                    </div>

                    <!-- Seat Map -->
                    <div class="seat-map-scroll-wrapper">
                    <div class="seat-map" id="seatMap">
                        <!-- Row A - Premium -->
                        <div class="seat-row">
                            <span class="row-label">A</span>
                            <div class="seats-container">
                                <button class="seat premium" data-seat="A1" data-price="25">1</button>
                                <button class="seat premium" data-seat="A2" data-price="25">2</button>
                                <button class="seat premium" data-seat="A3" data-price="25">3</button>
                                <button class="seat premium" data-seat="A4" data-price="25">4</button>
                                <button class="seat premium" data-seat="A5" data-price="25">5</button>
                                <button class="seat premium" data-seat="A6" data-price="25">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat premium" data-seat="A7" data-price="25">7</button>
                                <button class="seat premium" data-seat="A8" data-price="25">8</button>
                                <button class="seat premium" data-seat="A9" data-price="25">9</button>
                                <button class="seat premium" data-seat="A10" data-price="25">10</button>
                                <button class="seat premium" data-seat="A11" data-price="25">11</button>
                                <button class="seat premium" data-seat="A12" data-price="25">12</button>
                            </div>
                            <span class="row-label">A</span>
                        </div>

                        <!-- Row B - Premium -->
                        <div class="seat-row">
                            <span class="row-label">B</span>
                            <div class="seats-container">
                                <button class="seat premium" data-seat="B1" data-price="25">1</button>
                                <button class="seat premium" data-seat="B2" data-price="25">2</button>
                                <button class="seat premium" data-seat="B3" data-price="25">3</button>
                                <button class="seat premium" data-seat="B4" data-price="25">4</button>
                                <button class="seat premium" data-seat="B5" data-price="25">5</button>
                                <button class="seat premium" data-seat="B6" data-price="25">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat premium" data-seat="B7" data-price="25">7</button>
                                <button class="seat premium" data-seat="B8" data-price="25">8</button>
                                <button class="seat premium" data-seat="B9" data-price="25">9</button>
                                <button class="seat premium" data-seat="B10" data-price="25">10</button>
                                <button class="seat premium" data-seat="B11" data-price="25">11</button>
                                <button class="seat premium" data-seat="B12" data-price="25">12</button>
                            </div>
                            <span class="row-label">B</span>
                        </div>

                        <!-- Row C -->
                        <div class="seat-row">
                            <span class="row-label">C</span>
                            <div class="seats-container">
                                <button class="seat" data-seat="C1" data-price="18">1</button>
                                <button class="seat" data-seat="C2" data-price="18">2</button>
                                <button class="seat" data-seat="C3" data-price="18">3</button>
                                <button class="seat" data-seat="C4" data-price="18">4</button>
                                <button class="seat" data-seat="C5" data-price="18">5</button>
                                <button class="seat" data-seat="C6" data-price="18">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat" data-seat="C7" data-price="18">7</button>
                                <button class="seat" data-seat="C8" data-price="18">8</button>
                                <button class="seat" data-seat="C9" data-price="18">9</button>
                                <button class="seat" data-seat="C10" data-price="18">10</button>
                                <button class="seat" data-seat="C11" data-price="18">11</button>
                                <button class="seat" data-seat="C12" data-price="18">12</button>
                            </div>
                            <span class="row-label">C</span>
                        </div>

                        <!-- Row D -->
                        <div class="seat-row">
                            <span class="row-label">D</span>
                            <div class="seats-container">
                                <button class="seat" data-seat="D1" data-price="18">1</button>
                                <button class="seat" data-seat="D2" data-price="18">2</button>
                                <button class="seat" data-seat="D3" data-price="18">3</button>
                                <button class="seat" data-seat="D4" data-price="18">4</button>
                                <button class="seat" data-seat="D5" data-price="18">5</button>
                                <button class="seat" data-seat="D6" data-price="18">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat" data-seat="D7" data-price="18">7</button>
                                <button class="seat" data-seat="D8" data-price="18">8</button>
                                <button class="seat" data-seat="D9" data-price="18">9</button>
                                <button class="seat" data-seat="D10" data-price="18">10</button>
                                <button class="seat" data-seat="D11" data-price="18">11</button>
                                <button class="seat" data-seat="D12" data-price="18">12</button>
                            </div>
                            <span class="row-label">D</span>
                        </div>

                        <!-- Row E -->
                        <div class="seat-row">
                            <span class="row-label">E</span>
                            <div class="seats-container">
                                <button class="seat" data-seat="E1" data-price="18">1</button>
                                <button class="seat" data-seat="E2" data-price="18">2</button>
                                <button class="seat" data-seat="E3" data-price="18">3</button>
                                <button class="seat" data-seat="E4" data-price="18">4</button>
                                <button class="seat" data-seat="E5" data-price="18">5</button>
                                <button class="seat" data-seat="E6" data-price="18">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat" data-seat="E7" data-price="18">7</button>
                                <button class="seat" data-seat="E8" data-price="18">8</button>
                                <button class="seat" data-seat="E9" data-price="18">9</button>
                                <button class="seat" data-seat="E10" data-price="18">10</button>
                                <button class="seat" data-seat="E11" data-price="18">11</button>
                                <button class="seat" data-seat="E12" data-price="18">12</button>
                            </div>
                            <span class="row-label">E</span>
                        </div>

                        <!-- Row F -->
                        <div class="seat-row">
                            <span class="row-label">F</span>
                            <div class="seats-container">
                                <button class="seat" data-seat="F1" data-price="15">1</button>
                                <button class="seat" data-seat="F2" data-price="15">2</button>
                                <button class="seat" data-seat="F3" data-price="15">3</button>
                                <button class="seat" data-seat="F4" data-price="15">4</button>
                                <button class="seat" data-seat="F5" data-price="15">5</button>
                                <button class="seat" data-seat="F6" data-price="15">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat" data-seat="F7" data-price="15">7</button>
                                <button class="seat" data-seat="F8" data-price="15">8</button>
                                <button class="seat" data-seat="F9" data-price="15">9</button>
                                <button class="seat" data-seat="F10" data-price="15">10</button>
                                <button class="seat" data-seat="F11" data-price="15">11</button>
                                <button class="seat" data-seat="F12" data-price="15">12</button>
                            </div>
                            <span class="row-label">F</span>
                        </div>

                        <!-- Row G -->
                        <div class="seat-row">
                            <span class="row-label">G</span>
                            <div class="seats-container">
                                <button class="seat" data-seat="G1" data-price="15">1</button>
                                <button class="seat" data-seat="G2" data-price="15">2</button>
                                <button class="seat" data-seat="G3" data-price="15">3</button>
                                <button class="seat" data-seat="G4" data-price="15">4</button>
                                <button class="seat" data-seat="G5" data-price="15">5</button>
                                <button class="seat" data-seat="G6" data-price="15">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat" data-seat="G7" data-price="15">7</button>
                                <button class="seat" data-seat="G8" data-price="15">8</button>
                                <button class="seat" data-seat="G9" data-price="15">9</button>
                                <button class="seat" data-seat="G10" data-price="15">10</button>
                                <button class="seat" data-seat="G11" data-price="15">11</button>
                                <button class="seat" data-seat="G12" data-price="15">12</button>
                            </div>
                            <span class="row-label">G</span>
                        </div>

                        <!-- Row H -->
                        <div class="seat-row">
                            <span class="row-label">H</span>
                            <div class="seats-container">
                                <button class="seat" data-seat="H1" data-price="15">1</button>
                                <button class="seat" data-seat="H2" data-price="15">2</button>
                                <button class="seat" data-seat="H3" data-price="15">3</button>
                                <button class="seat" data-seat="H4" data-price="15">4</button>
                                <button class="seat" data-seat="H5" data-price="15">5</button>
                                <button class="seat" data-seat="H6" data-price="15">6</button>
                                <div class="seat-gap"></div>
                                <button class="seat" data-seat="H7" data-price="15">7</button>
                                <button class="seat" data-seat="H8" data-price="15">8</button>
                                <button class="seat" data-seat="H9" data-price="15">9</button>
                                <button class="seat" data-seat="H10" data-price="15">10</button>
                                <button class="seat" data-seat="H11" data-price="15">11</button>
                                <button class="seat" data-seat="H12" data-price="15">12</button>
                            </div>
                            <span class="row-label">H</span>
                        </div>
                    </div>
                    </div><!-- /seat-map-scroll-wrapper -->
                </div>

                <!-- Right Panel - Booking Summary -->
                <div class="booking-summary-panel">
                    <div class="summary-card sticky">
                        <h3><i class="fas fa-shopping-cart"></i> Booking Summary</h3>
                        
                        <div class="selected-seats-list" id="selectedSeatsList">
                            <p class="no-seats">No seats selected</p>
                        </div>

                        <div class="price-breakdown">
                            <div class="price-row">
                                <span>Seats (<span id="seatCount">0</span>)</span>
                                <span>$<span id="seatsTotal">0.00</span></span>
                            </div>
                            <div class="price-row">
                                <span>Booking Fee</span>
                                <span>$<span id="bookingFee">0.00</span></span>
                            </div>
                            <div class="price-row">
                                <span>Tax (10%)</span>
                                <span>$<span id="tax">0.00</span></span>
                            </div>
                            <div class="price-divider"></div>
                            <div class="price-row total">
                                <span>Total Amount</span>
                                <span>$<span id="totalAmount">0.00</span></span>
                            </div>
                        </div>

                        <div class="promo-code">
                            <input type="text" placeholder="Enter promo code" id="promoInput">
                            <button class="btn-apply">Apply</button>
                        </div>

                        <div class="summary-actions">
                            <button class="btn-proceed" id="proceedBtn" disabled>
                                <i class="fas fa-lock"></i> Proceed to Payment
                            </button>
                            <button class="btn-clear" id="clearBtn">
                                <i class="fas fa-times"></i> Clear Selection
                            </button>
                        </div>

                        <div class="timer-warning">
                            <i class="fas fa-clock"></i>
                            <span>Complete booking in <strong id="timer">10:00</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php
    include "includes/footer.php"
    ?>

    <script src="js/main.js?v=4"></script>
    <script>
    const movieNameJS = <?php echo json_encode($movieName); ?>;
</script>
    <script>
    // Force to integer. If not set, it becomes 0.
    const userId = <?php echo isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0; ?>;
</script>

<script src="js/seat-selection.js?v=5"></script>
        
</body>
</html>
