<?php
// Dayuse Booking Confirmation Success Page
require_once 'includes/data.php';

// 1. Process Form POST Data or load fallback mock
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_id = isset($_POST['hotel_id']) ? trim($_POST['hotel_id']) : '';
    $room_id = isset($_POST['room_id']) ? trim($_POST['room_id']) : '';
    $slot_id = isset($_POST['slot_id']) ? trim($_POST['slot_id']) : '';
    
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : 'Guest';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : 'User';
    $email = isset($_POST['email']) ? trim($_POST['email']) : 'guest@example.com';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : 'N/A';
    $requests = isset($_POST['requests']) ? trim($_POST['requests']) : '';
} else {
    // Fallback if page accessed directly
    $hotel_id = 'sofitel-golden-mile';
    $room_id = 'room-sofitel-superior';
    $slot_id = 'slot-sofitel-sup-day';
    
    $first_name = 'Jane';
    $last_name = 'Doe';
    $email = 'jane.doe@example.com';
    $phone = '514-555-0199';
    $requests = 'Quiet room request please.';
}

$booking_details = getSlotDetails($hotel_id, $room_id, $slot_id);

// Safe fallback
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

// Generate a mock booking reference
$booking_ref = 'DU-' . rand(10000, 99999) . '-' . strtoupper(substr($hotel['city_id'], 0, 3));

$page_title = 'Booking Confirmed - Ref: ' . $booking_ref;
$header_scrolled = true;

require_once 'includes/header.php';
?>

  <main class="success-page">
    <div class="voucher-card">
      
      <!-- Header Banner -->
      <div class="voucher-header">
        <div class="voucher-icon-wrap">
          <i class="fa-solid fa-check"></i>
        </div>
        <h1>Booking Confirmed!</h1>
        <p>Thank you, <?php echo htmlspecialchars($first_name); ?>. Your room is secured.</p>
      </div>
      
      <!-- Voucher Content -->
      <div class="voucher-body">
        <!-- Reference Number Box -->
        <div class="voucher-ref">
          <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--color-shadow-black-40); display: block; margin-bottom: 2px;">Booking Reference</span>
          <?php echo htmlspecialchars($booking_ref); ?>
        </div>

        <!-- Booking details Grid -->
        <div class="voucher-grid">
          <!-- Hotel Name -->
          <div class="voucher-item" style="grid-column: span 2;">
            <label>Hotel</label>
            <p><?php echo htmlspecialchars($hotel['name']); ?></p>
            <span style="font-size: 13px; color: var(--color-shadow-black-60); display: block; margin-top: 2px;">
              <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($hotel['address']); ?>
            </span>
          </div>

          <!-- Date of stay -->
          <div class="voucher-item">
            <label>Date of Stay</label>
            <p>Saturday, June 13, 2026</p>
          </div>

          <!-- Hours of Slot -->
          <div class="voucher-item">
            <label>Day Stay Hours</label>
            <p><?php echo htmlspecialchars($slot['check_in']); ?> - <?php echo htmlspecialchars($slot['check_out']); ?> (<?php echo htmlspecialchars($slot['hours']); ?>)</p>
          </div>

          <!-- Room category -->
          <div class="voucher-item">
            <label>Selected Room</label>
            <p><?php echo htmlspecialchars($room['name']); ?></p>
          </div>

          <!-- Total price -->
          <div class="voucher-item">
            <label>Total to Pay at Hotel</label>
            <p style="color: var(--color-teal); font-size: 18px; font-weight: 800;">$<?php echo htmlspecialchars($slot['price']); ?> CAD</p>
          </div>

          <!-- Guest contact details -->
          <div class="voucher-item">
            <label>Guest</label>
            <p><?php echo htmlspecialchars($first_name . ' ' . $last_name); ?></p>
          </div>

          <!-- Guest phone -->
          <div class="voucher-item">
            <label>Phone</label>
            <p><?php echo htmlspecialchars($phone); ?></p>
          </div>

          <!-- Special requests -->
          <?php if (!empty($requests)): ?>
            <div class="voucher-item" style="grid-column: span 2; background-color: var(--color-shadow-black-3); padding: 12px; border-radius: var(--border-radius-sm); border: 1px solid var(--color-shadow-black-10);">
              <label>Special Requests</label>
              <p style="font-size: 13px; font-weight: 500; font-style: italic; color: var(--color-shadow-black-80); margin-top: 2px;">
                "<?php echo htmlspecialchars($requests); ?>"
              </p>
            </div>
          <?php endif; ?>
        </div>

        <div style="background-color: rgba(16, 185, 129, 0.08); border-left: 4px solid var(--color-success); padding: 16px; border-radius: var(--border-radius-sm); font-size: 13px; line-height: 1.5; color: var(--color-shadow-black-80);">
          <i class="fa-solid fa-circle-info" style="color: var(--color-success); margin-right: 6px;"></i>
          <strong>No credit card charged.</strong> You will pay the hotel directly upon check-in. Cancellations are 100% free. You can cancel directly from the email voucher sent to <strong><?php echo htmlspecialchars($email); ?></strong>.
        </div>
      </div>

      <!-- Voucher Footer Actions -->
      <div class="voucher-footer">
        <a href="index.php" class="btn btn-dark" style="padding: 12px 32px;">Back to Homepage</a>
        <div style="margin-top: 16px; font-size: 11px; color: var(--color-shadow-black-40); font-weight: 700;">
          <i class="fa-solid fa-print"></i> Print Voucher • <i class="fa-solid fa-mobile-screen-button"></i> Show on Mobile
        </div>
      </div>

    </div>
  </main>

<?php require_once 'includes/footer.php'; ?>
