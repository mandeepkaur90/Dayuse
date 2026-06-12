<?php
// Dayuse Hotel Details Page
require_once 'includes/data.php';

// 1. Resolve Active Hotel
$hotel_id = isset($_GET['id']) ? trim($_GET['id']) : '';
$hotel = getHotelById($hotel_id);

// If not found, default to first hotel
if (!$hotel) {
    $hotel = reset($HOTELS);
}

// Map setting
$load_map = true;
$header_scrolled = true;
$page_title = htmlspecialchars($hotel['name']);

// Icon mapping helper
$amenity_icons = [
    'wifi' => 'fa-solid fa-wifi',
    'pool' => 'fa-solid fa-water-ladder',
    'spa' => 'fa-solid fa-spa',
    'gym' => 'fa-solid fa-dumbbell',
    'restaurant' => 'fa-solid fa-utensils',
    'bar' => 'fa-solid fa-martini-glass-citrus',
    'parking' => 'fa-solid fa-square-parking'
];

require_once 'includes/header.php';
?>

  <main class="hotel-details-page">
    <div class="container">
      
      <!-- Back Navigation Breadcrumb -->
      <div style="margin-bottom: 24px; font-size: 13px; font-weight: 700; color: var(--color-shadow-black-60);">
        <a href="index.php" style="color: var(--color-shadow-black-80);">Home</a> / 
        <a href="search.php?city=<?php echo htmlspecialchars($hotel['city_id']); ?>" style="color: var(--color-shadow-black-80);"><?php echo htmlspecialchars(getCityName($hotel['city_id'])); ?></a> / 
        <span><?php echo htmlspecialchars($hotel['name']); ?></span>
      </div>

      <!-- Photo Gallery (Grid Layout) -->
      <div class="hotel-gallery-grid">
        <!-- Main Large Photo -->
        <div class="gallery-item gallery-item-main">
          <img src="<?php echo htmlspecialchars($hotel['images'][0]); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?> Main Gallery">
        </div>
        <!-- Secondary Stacked Photos (right) -->
        <div class="gallery-item gallery-item-secondary">
          <img src="<?php echo htmlspecialchars($hotel['images'][1]); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?> Room View 1" style="height: 100%; border-bottom: 6px solid var(--color-white); cursor: pointer;">
        </div>
        <div class="gallery-item gallery-item-secondary">
          <img src="<?php echo htmlspecialchars($hotel['images'][2]); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?> Room View 2" style="height: 100%; border-top: 6px solid var(--color-white); cursor: pointer;">
        </div>
      </div>

      <!-- Detail Main Layout Split -->
      <div class="hotel-detail-layout">
        
        <!-- Left Side: Description, Amenities, Rooms and Slot Listings -->
        <div class="hotel-info-section">
          
          <!-- Title & Rating Meta -->
          <h1><?php echo htmlspecialchars($hotel['name']); ?></h1>
          
          <div class="hotel-meta-row">
            <!-- Stars -->
            <div class="stars-container" style="margin-bottom: 0;">
              <?php for ($i = 0; $i < floor($hotel['stars']); $i++): ?>
                <i class="fa-solid fa-star"></i>
              <?php endfor; ?>
            </div>
            
            <!-- Overall Rating -->
            <div style="display: flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 700;">
              <span style="background-color: var(--color-shadow-black); color: var(--color-white); padding: 4px 8px; border-radius: 4px;"><?php echo htmlspecialchars($hotel['rating']); ?>/5</span>
              <span style="color: var(--color-shadow-black-60);">(<?php echo htmlspecialchars($hotel['review_count']); ?> reviews)</span>
            </div>

            <!-- Address Link -->
            <div style="font-size: 14px; font-weight: 600; color: var(--color-shadow-black-80);">
              <i class="fa-solid fa-location-dot" style="color: var(--color-shadow-black-40);"></i> <?php echo htmlspecialchars($hotel['address']); ?>
            </div>
          </div>

          <!-- Description -->
          <p class="hotel-description"><?php echo htmlspecialchars($hotel['description']); ?></p>

          <!-- Amenities Section -->
          <h2 class="detail-section-title">Highlighted Amenities</h2>
          <div class="hotel-amenities-grid">
            <?php foreach ($hotel['amenities'] as $amenity): 
              $icon = isset($amenity_icons[$amenity]) ? $amenity_icons[$amenity] : 'fa-solid fa-check';
            ?>
              <div class="amenity-item">
                <i class="<?php echo $icon; ?>"></i>
                <span><?php echo htmlspecialchars(ucfirst($amenity)); ?></span>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- Room Slots Section -->
          <h2 class="detail-section-title">Choose your Room & Daytime Slot</h2>
          
          <?php foreach ($hotel['rooms'] as $room): ?>
            <!-- Room Card -->
            <div class="room-booking-card">
              <div class="room-header">
                <div>
                  <h3 class="room-title"><?php echo htmlspecialchars($room['name']); ?></h3>
                  <div class="room-specs">
                    <span><i class="fa-solid fa-maximize"></i> <?php echo htmlspecialchars($room['size']); ?></span>
                    <span><i class="fa-solid fa-user-group"></i> <?php echo htmlspecialchars($room['capacity']); ?></span>
                    <span><i class="fa-solid fa-bed"></i> <?php echo htmlspecialchars($room['bed']); ?></span>
                  </div>
                </div>
              </div>
              
              <p class="room-desc"><?php echo htmlspecialchars($room['description']); ?></p>
              
              <!-- Slots Available -->
              <div class="slots-list">
                <?php foreach ($room['slots'] as $slot): ?>
                  <div class="slot-row">
                    <!-- Hours -->
                    <div class="slot-time">
                      <span class="slot-hours-label"><?php echo htmlspecialchars($slot['check_in']); ?> - <?php echo htmlspecialchars($slot['check_out']); ?></span>
                      <span class="slot-duration"><i class="fa-regular fa-clock"></i> Daytime Stay: <?php echo htmlspecialchars($slot['hours']); ?></span>
                    </div>
                    
                    <!-- Pricing and Book CTA -->
                    <div class="slot-pricing">
                      <div class="slot-prices">
                        <div style="font-weight: 800; font-size: 20px;">$<?php echo htmlspecialchars($slot['price']); ?></div>
                        <div style="font-size: 11px; text-decoration: line-through; color: var(--color-shadow-black-40);">Original $<?php echo htmlspecialchars($slot['original_price']); ?></div>
                      </div>
                      
                      <a href="checkout.php?hotel=<?php echo htmlspecialchars($hotel['id']); ?>&room=<?php echo htmlspecialchars($room['id']); ?>&slot=<?php echo htmlspecialchars($slot['id']); ?>" class="btn btn-primary" style="padding: 10px 24px; font-size: 13px;">Reserve</a>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
        
        <!-- Right Side: Sidebar, Interactive Small Map, Values checklist -->
        <div class="hotel-sidebar">
          
          <!-- Interactive Map Sidebar Widget -->
          <div class="sidebar-map-box">
            <div id="small-map" data-lat="<?php echo $hotel['lat']; ?>" data-lng="<?php echo $hotel['lng']; ?>" data-name="<?php echo htmlspecialchars($hotel['name']); ?>"></div>
          </div>

          <!-- Side Information Points -->
          <div class="sidebar-value-box">
            <!-- USP 1 -->
            <div class="value-point">
              <i class="fa-solid fa-bolt" style="font-size: 16px; color: var(--color-ginger-orange);"></i>
              <div>
                <h4>Instant Booking</h4>
                <p style="color: var(--color-shadow-black-80);">Your reservation is confirmed immediately. No booking fees or registration required.</p>
              </div>
            </div>

            <!-- USP 2 -->
            <div class="value-point">
              <i class="fa-solid fa-calendar-xmark" style="font-size: 16px; color: var(--color-teal);"></i>
              <div>
                <h4>Free Cancellation</h4>
                <p style="color: var(--color-shadow-black-80);">Plans changed? Cancel for free up to the last minute via your confirmation voucher.</p>
              </div>
            </div>

            <!-- USP 3 -->
            <div class="value-point">
              <i class="fa-solid fa-hotel" style="font-size: 16px;"></i>
              <div>
                <h4>Pay at Check-in</h4>
                <p style="color: var(--color-shadow-black-80);">No payment required today. Pay directly at the front desk when you arrive at the hotel.</p>
              </div>
            </div>
          </div>

        </div>

      </div>

    </div>
  </main>

<?php require_once 'includes/footer.php'; ?>
