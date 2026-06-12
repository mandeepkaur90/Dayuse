<?php
// Dayuse Checkout Page
require_once 'includes/data.php';

// 1. Resolve Active Booking Details
$hotel_id = isset($_GET['hotel']) ? trim($_GET['hotel']) : '';
$room_id = isset($_GET['room']) ? trim($_GET['room']) : '';
$slot_id = isset($_GET['slot']) ? trim($_GET['slot']) : '';

$booking_details = getSlotDetails($hotel_id, $room_id, $slot_id);

// If not found, load first slot of first hotel as default safety fallback
if (!$booking_details) {
    $first_hotel = reset($HOTELS);
    $first_room = $first_hotel['rooms'][0];
    $first_slot = $first_room['slots'][0];
    
    $booking_details = [
        'hotel' => $first_hotel,
        'room' => $first_room,
        'slot' => $first_slot
    ];
}

$hotel = $booking_details['hotel'];
$room = $booking_details['room'];
$slot = $booking_details['slot'];

$page_title = 'Review & Book ' . htmlspecialchars($hotel['name']);
$header_scrolled = true;

require_once 'includes/header.php';
?>

  <main class="checkout-page">
    <div class="container">
      
      <!-- Back Navigation Breadcrumb -->
      <div style="margin-bottom: 24px; font-size: 13px; font-weight: 700; color: var(--color-shadow-black-60);">
        <a href="hotel.php?id=<?php echo htmlspecialchars($hotel['id']); ?>" style="color: var(--color-shadow-black-80);"><i class="fa-solid fa-arrow-left"></i> Back to hotel rooms</a>
      </div>

      <div class="checkout-grid">
        
        <!-- Left Column: Guest Information Form -->
        <div class="checkout-card">
          <h2>1. Guest Information</h2>
          
          <form action="booking-success.php" method="POST" id="checkout-form">
            <!-- Hidden context fields for success page validation and display -->
            <input type="hidden" name="hotel_id" value="<?php echo htmlspecialchars($hotel['id']); ?>">
            <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['id']); ?>">
            <input type="hidden" name="slot_id" value="<?php echo htmlspecialchars($slot['id']); ?>">
            
            <div class="form-row">
              <!-- First Name -->
              <div class="form-group">
                <label for="first-name">First Name</label>
                <input type="text" id="first-name" name="first_name" placeholder="e.g. Jane" required>
              </div>
              
              <!-- Last Name -->
              <div class="form-group">
                <label for="last-name">Last Name</label>
                <input type="text" id="last-name" name="last_name" placeholder="e.g. Doe" required>
              </div>
            </div>

            <div class="form-row">
              <!-- Email -->
              <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="e.g. jane.doe@example.com" required>
              </div>
              
              <!-- Phone -->
              <div class="form-group">
                <label for="phone">Mobile Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="e.g. 514-555-0199" required>
              </div>
            </div>

            <!-- Special Requests -->
            <div class="form-group full-width">
              <label for="special-requests">Special Requests (Optional)</label>
              <textarea id="special-requests" name="requests" placeholder="e.g. Quiet room request, accessible room, specific bed layout..." style="width: 100%; height: 100px; padding: 12px 20px; border: 1px solid var(--color-shadow-black-20); border-radius: var(--border-radius-md); font-family: inherit; font-size: 14px; outline: none;" aria-label="Special Requests Input"></textarea>
            </div>

            <!-- Pay at hotel text info -->
            <div style="margin: 32px 0 24px; padding-top: 24px; border-top: 1px solid var(--color-shadow-black-10);">
              <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 8px;">2. Payment Method</h2>
              <p style="font-size: 14px; color: var(--color-shadow-black-80); line-height: 1.6;">
                <i class="fa-solid fa-hotel" style="color: var(--color-teal); margin-right: 6px;"></i> 
                <strong>No pre-payment required.</strong> You will pay the full amount of <strong>$<?php echo htmlspecialchars($slot['price']); ?></strong> directly at the hotel front desk during check-in using your preferred credit/debit card or cash.
              </p>
            </div>

            <!-- Terms agreement check -->
            <div style="margin-bottom: 32px;">
              <label class="checkbox-label" style="font-size: 12px; color: var(--color-shadow-black-80); font-weight: 500; align-items: flex-start;">
                <input type="checkbox" required style="margin-top: 2px;">
                <span>By booking, you agree to our Terms of Service, Privacy Policy, and authorize this request. Cancellation remains 100% free up to the last second.</span>
              </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 16px;">
              Complete Instant Booking <i class="fa-solid fa-chevron-right"></i>
            </button>
          </form>
        </div>
        
        <!-- Right Column: Stay Summary Card (Sticky) -->
        <div>
          <div class="summary-card">
            <!-- Hotel Thumbnail and Star description -->
            <div class="summary-hotel-info">
              <img src="<?php echo htmlspecialchars($hotel['images'][0]); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
              <div>
                <h3 class="summary-hotel-name"><?php echo htmlspecialchars($hotel['name']); ?></h3>
                <div class="stars-container" style="font-size: 10px; margin-bottom: 0;">
                  <?php for ($i = 0; $i < floor($hotel['stars']); $i++): ?>
                    <i class="fa-solid fa-star"></i>
                  <?php endfor; ?>
                </div>
                <div style="font-size: 12px; color: var(--color-shadow-black-60); margin-top: 4px;"><?php echo htmlspecialchars(getCityName($hotel['city_id'])); ?></div>
              </div>
            </div>

            <!-- Details List -->
            <div class="summary-details-list">
              <!-- Date -->
              <div class="summary-detail-row">
                <span>Date:</span>
                <span class="summary-detail-value">Saturday, June 13, 2026</span>
              </div>
              
              <!-- Room Type -->
              <div class="summary-detail-row">
                <span>Room Type:</span>
                <span class="summary-detail-value"><?php echo htmlspecialchars($room['name']); ?></span>
              </div>
              
              <!-- Stay Hours -->
              <div class="summary-detail-row">
                <span>Day stay hours:</span>
                <span class="summary-detail-value"><?php echo htmlspecialchars($slot['check_in']); ?> - <?php echo htmlspecialchars($slot['check_out']); ?> (<?php echo htmlspecialchars($slot['hours']); ?>)</span>
              </div>

              <!-- Price per day -->
              <div class="summary-detail-row">
                <span>Day rate:</span>
                <span class="summary-detail-value">$<?php echo htmlspecialchars($slot['price']); ?></span>
              </div>

              <!-- Booking fees -->
              <div class="summary-detail-row" style="color: var(--color-success);">
                <span>Booking fees:</span>
                <span class="summary-detail-value">FREE</span>
              </div>
            </div>

            <!-- Total price to pay -->
            <div class="summary-total-row">
              <span class="summary-total-label">Total to pay:</span>
              <span class="summary-total-price">$<?php echo htmlspecialchars($slot['price']); ?></span>
            </div>

            <!-- Value propositions badges -->
            <div class="checkout-policy-box">
              <i class="fa-solid fa-circle-check"></i>
              <div>
                <strong>Free cancellation</strong> until the last second of check-in time.
              </div>
            </div>

            <div class="checkout-policy-box" style="background-color: rgba(255, 175, 54, 0.1);">
              <i class="fa-solid fa-wallet" style="color: var(--color-ginger-orange);"></i>
              <div>
                <strong>Pay at the hotel.</strong> No charges or booking fees on your card today.
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </main>

<?php require_once 'includes/footer.php'; ?>
