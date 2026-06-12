<?php
// Dayuse Homepage Clone
require_once 'includes/data.php';

$page_title = 'Hourly Hotels and Day Rooms - Dayuse';
// Ensure header starts transparent
$header_scrolled = false;

require_once 'includes/header.php';
?>

  <!-- Hero Banner & Booking Form -->
  <section class="hero">
    <div class="container hero-content">
      <h1 class="hero-title">Experience the hotel<br>during the day</h1>
      <p style="font-size: 18px; font-weight: 500; margin-bottom: 32px; max-width: 600px; color: rgba(255,255,255,0.9); margin-left: auto; margin-right: auto; line-height: 1.5;">
        A room up to 75% off the nightly rate. Enjoy the hotel's services and have a timeless experience.
      </p>

      <!-- Booking Search Widget -->
      <form action="search.php" method="GET" class="search-widget">
        <!-- Where Input -->
        <div class="search-field">
          <div class="search-icon-circle">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <div class="search-field-text">
            <label for="dest-search">Where?</label>
            <input type="text" id="dest-search" placeholder="City, hotel, airport..." autocomplete="off" required>
            <input type="hidden" name="city" id="city-id-hidden" value="">
          </div>
          
          <!-- Suggestion List -->
          <div class="autocomplete-suggestions" id="suggestions-box"></div>
        </div>

        <!-- When Input -->
        <div class="search-field">
          <div class="search-icon-circle">
            <i class="fa-regular fa-calendar-days"></i>
          </div>
          <div class="search-field-text">
            <label for="date-search" style="display:none;">Date</label>
            <input type="text" id="date-search" name="date" value="Tomorrow" placeholder="Tomorrow" readonly required>
          </div>
          
          <!-- Custom Datepicker Modal -->
          <div class="datepicker-popover" id="datepicker-popover">
            <div class="calendar-header">
              <span>June 2026</span>
            </div>
            <div class="calendar-grid">
              <div class="day-name">Su</div>
              <div class="day-name">Mo</div>
              <div class="day-name">Tu</div>
              <div class="day-name">We</div>
              <div class="day-name">Th</div>
              <div class="day-name">Fr</div>
              <div class="day-name">Sa</div>
              <!-- Days will be dynamically injected by JS -->
            </div>
          </div>
        </div>

        <!-- Action Submit -->
        <button type="submit" class="btn btn-primary btn-search">
          See hotels
        </button>
      </form>

      <!-- Center Aligned Value Proposition sub-bar -->
      <div style="display: flex; justify-content: center; gap: 12px 24px; flex-wrap: wrap; margin-top: 24px; font-size: 14px; font-weight: 700; color: var(--color-white); text-shadow: 0 1px 3px rgba(0,0,0,0.4);">
        <span style="display: inline-flex; align-items: center; gap: 8px;"><i class="fa-solid fa-hotel"></i> Payment at the hotel</span>
        <span style="display: inline-flex; align-items: center; gap: 8px;"><i class="fa-solid fa-circle-check"></i> Free cancellation</span>
      </div>
    </div>
  </section>

  <!-- Value Propositions Section -->
  <section class="container" id="how-it-works">
    <div class="usp-strip">
      <!-- USP Item 1: Free Cancellation -->
      <div class="usp-item">
        <div class="usp-icon-illustrated">
          <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="uspGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#FF8A7B" />
                <stop offset="100%" stop-color="#FFBE5C" />
              </linearGradient>
            </defs>
            <path d="M24 2L6 10V22C6 33.1 13.68 43.34 24 46C34.32 43.34 42 33.1 42 22V10L24 2Z" fill="url(#uspGrad)"/>
            <circle cx="24" cy="22" r="10" fill="#FFFFFF"/>
            <path d="M20 22.5L22.5 25L28 19" stroke="#292935" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h3>Free cancellation</h3>
        <p>Until the last minute</p>
      </div>

      <!-- USP Item 2: Payment at the hotel -->
      <div class="usp-item">
        <div class="usp-icon-illustrated">
          <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="4" y="10" width="40" height="28" rx="4" fill="url(#uspGrad)"/>
            <rect x="4" y="16" width="40" height="4" fill="#FFFFFF"/>
            <rect x="10" y="28" width="12" height="4" rx="2" fill="#FFFFFF"/>
            <line x1="16" y1="44" x2="32" y2="4" stroke="#292935" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>
        <h3>Payment at the hotel</h3>
        <p>Reserve without prepayment</p>
      </div>

      <!-- USP Item 3: Up to 75% off -->
      <div class="usp-item">
        <div class="usp-icon-illustrated">
          <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28 6L46 24L26 44L8 26V12C8 8.68 10.68 6 14 6H28Z" fill="#292935"/>
            <path d="M24 4L42 22L22 42L4 24V10C4 6.68 6.68 4 10 4H24Z" fill="url(#uspGrad)"/>
            <circle cx="13" cy="13" r="3" fill="#FFFFFF"/>
            <circle cx="19" cy="20" r="2.5" fill="#FFFFFF"/>
            <circle cx="27" cy="28" r="2.5" fill="#FFFFFF"/>
            <line x1="26" y1="19" x2="20" y2="29" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>
        <h3>Up to 75% off</h3>
        <p>Compared to an overnight stay</p>
      </div>

      <!-- USP Item 4: Worldwide leader -->
      <div class="usp-item">
        <div class="usp-icon-illustrated">
          <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 26L10 44L18 38L24 42L30 38L38 44L34 26" fill="#292935"/>
            <circle cx="24" cy="20" r="16" fill="url(#uspGrad)"/>
            <circle cx="24" cy="20" r="10" fill="#FFFFFF"/>
            <text x="24" y="25" text-anchor="middle" font-size="14" font-weight="800" fill="#292935" font-family="sans-serif">1</text>
          </svg>
        </div>
        <h3>Worldwide leader</h3>
        <p>of daytime hotels</p>
      </div>
    </div>
  </section>

  <!-- Our Hotel Selection Section -->
  <section class="container" id="our-hotel-selection" style="margin-bottom: 60px; margin-top: 40px;">
    <h2 class="section-title" style="margin-bottom: 32px; font-weight: 800; font-size: 32px; color: #1a202c; text-align: left;">Our hotel selection</h2>
    
    <div class="hotel-selection-grid">
      <!-- Card 1: Sofitel Montréal Golden Mile -->
      <a href="hotel.php?id=sofitel-golden-mile" class="hotel-selection-card">
        <div class="hotel-card-image-wrapper">
          <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80" alt="Sofitel Montréal Golden Mile">
        </div>
        <div class="hotel-card-content">
          <div class="hotel-card-row">
            <h3 class="hotel-card-title">Sofitel Montréal Golden Mile</h3>
            <span class="hotel-card-price">US$195</span>
          </div>
          <div class="hotel-card-row" style="margin-top: 4px;">
            <div class="hotel-card-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <div class="hotel-card-discount-row">
              <span class="hotel-card-discount-badge">-34%</span>
              <span class="hotel-card-original-price">US$292.45 per night</span>
            </div>
          </div>
        </div>
      </a>

      <!-- Card 2: New York Hilton Midtown -->
      <a href="search.php" class="hotel-selection-card">
        <div class="hotel-card-image-wrapper">
          <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80" alt="New York Hilton Midtown">
        </div>
        <div class="hotel-card-content">
          <div class="hotel-card-row">
            <h3 class="hotel-card-title">New York Hilton Midtown</h3>
            <span class="hotel-card-price">US$129</span>
          </div>
          <div class="hotel-card-row" style="margin-top: 4px;">
            <div class="hotel-card-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <div class="hotel-card-discount-row">
              <span class="hotel-card-discount-badge">-61%</span>
              <span class="hotel-card-original-price">US$329 per night</span>
            </div>
          </div>
        </div>
      </a>

      <!-- Card 3: Melrose Georgetown Hotel -->
      <a href="search.php" class="hotel-selection-card">
        <div class="hotel-card-image-wrapper">
          <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80" alt="Melrose Georgetown Hotel">
        </div>
        <div class="hotel-card-content">
          <div class="hotel-card-row">
            <h3 class="hotel-card-title">Melrose Georgetown Hotel</h3>
            <span class="hotel-card-price">US$104</span>
          </div>
          <div class="hotel-card-row" style="margin-top: 4px;">
            <div class="hotel-card-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <div class="hotel-card-discount-row">
              <span class="hotel-card-discount-badge">-48%</span>
              <span class="hotel-card-original-price">US$199 per night</span>
            </div>
          </div>
        </div>
      </a>

      <!-- Card 4: Grand Hyatt Atlanta in Buckhead -->
      <a href="search.php" class="hotel-selection-card">
        <div class="hotel-card-image-wrapper">
          <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=600&q=80" alt="Grand Hyatt Atlanta in Buckhead">
        </div>
        <div class="hotel-card-content">
          <div class="hotel-card-row">
            <h3 class="hotel-card-title">Grand Hyatt Atlanta in Buckhead</h3>
            <span class="hotel-card-price">US$104</span>
          </div>
          <div class="hotel-card-row" style="margin-top: 4px;">
            <div class="hotel-card-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <div class="hotel-card-discount-row">
              <span class="hotel-card-discount-badge">-48%</span>
              <span class="hotel-card-original-price">US$199 per night</span>
            </div>
          </div>
        </div>
      </a>
    </div>

    <!-- See more hotels button -->
    <div style="text-align: center; margin-top: 40px;">
      <a href="search.php" class="btn-see-more-orange">See more hotels</a>
    </div>
  </section>

  <!-- Create a Day to Remember Section -->
  <section class="container" id="categories" style="margin-bottom: 60px;">
    <h2 class="section-title" style="margin-bottom: 8px;">Create a day to remember</h2>
    <p class="section-subtitle" style="margin-bottom: 32px;">Find the perfect hotel for a few hours of comfort and escape.</p>

    <div class="category-grid">
      <a href="search.php" class="category-card">
        <div class="category-card-image">
          <img src="images/categories/romance.png" alt="Romance & Celebration">
        </div>
        <span class="category-card-label">Romance & Celebration</span>
      </a>

      <a href="search.php" class="category-card">
        <div class="category-card-image">
          <img src="images/categories/best-rated.png" alt="Best Rated">
        </div>
        <span class="category-card-label">Best Rated</span>
      </a>

      <a href="search.php" class="category-card">
        <div class="category-card-image">
          <img src="images/categories/pools.png" alt="Our best pools">
        </div>
        <span class="category-card-label">Our best pools</span>
      </a>

      <a href="search.php" class="category-card">
        <div class="category-card-image">
          <img src="images/categories/deals.png" alt="Best Deals">
        </div>
        <span class="category-card-label">Best Deals</span>
      </a>

      <a href="search.php" class="category-card">
        <div class="category-card-image">
          <img src="images/categories/retreat.png" alt="4 & 5-Star Retreat">
        </div>
        <span class="category-card-label">4 & 5-Star Retreat</span>
      </a>

      <a href="search.php" class="category-card">
        <div class="category-card-image">
          <img src="images/categories/family.png" alt="Family room">
        </div>
        <span class="category-card-label">Family room</span>
      </a>
    </div>
  </section>

  <!-- Fresh Dayuse finds Section -->
  <section class="container" id="hotel-selection" style="margin-bottom: 60px;">
    <h2 class="section-title" style="margin-bottom: 24px;">Fresh Dayuse finds</h2>

    <div class="grid-4">
      <?php 
      $deals = array_slice($HOTELS, 0, 4);
      foreach ($deals as $hotel): 
        // Find lowest price
        $prices = [];
        foreach ($hotel['rooms'] as $room) {
          foreach ($room['slots'] as $slot) {
            $prices[] = $slot['price'];
          }
        }
        $min_price = min($prices);
        // Find original price of that slot
        $original_price = 0;
        foreach ($hotel['rooms'] as $room) {
          foreach ($room['slots'] as $slot) {
            if ($slot['price'] == $min_price) {
              $original_price = $slot['original_price'];
              break 2;
            }
          }
        }
        $discount = $original_price > 0 ? round((1 - $min_price / $original_price) * 100) : 0;
      ?>
        <!-- Hotel Selection Card -->
        <a href="hotel.php?id=<?php echo htmlspecialchars($hotel['id']); ?>" class="selection-card">
          <div class="selection-card-image" style="position: relative;">
            <img src="<?php echo htmlspecialchars($hotel['images'][0]); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
            <button class="wishlist-btn" aria-label="Add to wishlist">
              <i class="fa-regular fa-heart"></i>
            </button>
          </div>
          <div class="selection-card-info">
            <h3 class="selection-card-name"><?php echo htmlspecialchars($hotel['name']); ?></h3>
            
            <div class="selection-card-meta-row">
              <div class="selection-card-stars">
                <?php for ($i = 0; $i < floor($hotel['stars']); $i++): ?>
                  <i class="fa-solid fa-star"></i>
                <?php endfor; ?>
              </div>
              <span class="selection-card-neighborhood">
                <?php echo htmlspecialchars($hotel['neighborhood'] ?? 'Downtown'); ?>
              </span>
            </div>

            <div class="selection-card-badge-container">
              <span class="selection-card-badge">New & Noteworthy</span>
            </div>

            <div class="selection-card-bottom">
              <div class="selection-card-features">
                <div class="feature-item">
                  <i class="fa-regular fa-square-check"></i> Free cancellation
                </div>
                <div class="feature-item">
                  <i class="fa-regular fa-credit-card"></i> Payment at the hotel
                </div>
              </div>
              <div class="selection-card-pricing-v2">
                <span class="price-large">US$<?php echo htmlspecialchars($min_price); ?></span>
                <div class="price-discount-row">
                  <?php if ($discount > 0): ?>
                    <span class="discount-pill">-<?php echo $discount; ?>%</span>
                  <?php endif; ?>
                  <?php if ($original_price > 0): ?>
                    <span class="original-price">US$<?php echo htmlspecialchars($original_price); ?></span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 40px;">
      <a href="search.php" class="btn-see-more">Discover our latest additions</a>
    </div>
  </section>

  <!-- Airport Banner Section -->
  <section class="container" style="margin-bottom: 60px;">
    <div class="airport-banner" style="background-image: url('images/airport_hotels_bg.png');">
      <div class="airport-card">
        <h2 class="airport-title">Our day hotels<br>between flights</h2>
        <p class="airport-desc">Discover our daytime hotels just steps from the airport — perfect for a shower between flights or a nap after a red-eye!</p>
        <div class="airport-badges">
          <a href="search.php?query=LAX" class="airport-badge">
            <i class="fa-solid fa-plane-departure"></i> Los Angeles - LAX
          </a>
          <a href="search.php?query=JFK" class="airport-badge">
            <i class="fa-solid fa-plane-departure"></i> New York - JFK
          </a>
          <a href="search.php?query=LGA" class="airport-badge">
            <i class="fa-solid fa-plane-departure"></i> New York - LGA
          </a>
          <a href="search.php?query=MIA" class="airport-badge">
            <i class="fa-solid fa-plane-departure"></i> Miami - MIA
          </a>
          <a href="search.php?query=LHR" class="airport-badge">
            <i class="fa-solid fa-plane-departure"></i> London - LHR
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Three Steps Redesigned Section -->
  <section class="container" style="margin-bottom: 60px;">
    <div class="steps-banner">
      <!-- Left Column: Steps List -->
      <div class="steps-left">
        <h2 class="steps-banner-title">Book a hotel during the day in three steps</h2>
        
        <div class="steps-vertical-list">
          <div class="step-v-item">
            <div class="step-v-number">1</div>
            <p class="step-v-text">Choose from our collection of luxury hotels</p>
          </div>
          <div class="step-v-item">
            <div class="step-v-number">2</div>
            <p class="step-v-text">Personalize your daycay and book in peace: our offers have free cancellation</p>
          </div>
          <div class="step-v-item">
            <div class="step-v-number">3</div>
            <p class="step-v-text">Pay at the hotel and enjoy your day</p>
          </div>
        </div>
      </div>

      <!-- Right Column: Promo Card (Video Frame) -->
      <div class="steps-right">
        <video class="steps-promo-img" autoplay loop muted playsinline style="width: 100%; border-radius: 12px; object-fit: cover;">
          <source src="https://tprc0uta0c5swgn7.public.blob.vercel-storage.com/dayuse-about-video-en.mp4" type="video/mp4">
        </video>
      </div>
    </div>
    
    <div style="text-align: center; margin-top: 40px;">
      <a href="#" class="btn-outline-dark" style="border-radius: 24px; padding: 10px 24px; font-size: 13px;">View more <i class="fa-solid fa-chevron-right" style="margin-left: 8px; font-size: 10px;"></i></a>
    </div>
  </section>
  <!-- Magazine Section -->
  <section class="container" style="margin-bottom: 80px;">
    <h2 class="section-title" style="margin-bottom: 32px;">The Dayuse magazine</h2>
    <div class="magazine-grid">
      
      <!-- Card 1 -->
      <div class="magazine-card">
        <div class="magazine-img-wrapper">
          <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=400&q=80" alt="Hourly Hotels">
        </div>
        <div class="magazine-content">
          <h4>Hourly Hotels</h4>
          <p>Regardless of the time you want to relax, you can choose and book a hotel room for a few hours....</p>
          <a href="#" class="magazine-read-more">Read more articles <i class="fa-solid fa-chevron-right"></i></a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="magazine-card">
        <div class="magazine-img-wrapper">
          <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=400&q=80" alt="Early check in hotels">
        </div>
        <div class="magazine-content">
          <h4>Early check in hotels</h4>
          <p>Dayuse offers a wide selection of hotels with early check-in for when you need a room in the morning....</p>
          <a href="#" class="magazine-read-more">Read more articles <i class="fa-solid fa-chevron-right"></i></a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="magazine-card">
        <div class="magazine-img-wrapper">
          <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=400&q=80" alt="Short stay hotels">
        </div>
        <div class="magazine-content">
          <h4>Short stay hotels</h4>
          <p>Looking for a short stay hotel near you? Discover our selection of high-quality short stay hotels....</p>
          <a href="#" class="magazine-read-more">Read more articles <i class="fa-solid fa-chevron-right"></i></a>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="magazine-card">
        <div class="magazine-img-wrapper">
          <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=400&q=80" alt="Hotels For A Day">
        </div>
        <div class="magazine-content">
          <h4>Hotels For A Day</h4>
          <p>Need a romantic and discreet place away from the fuss of the city? Book hotels for a day to escape....</p>
          <a href="#" class="magazine-read-more">Read more articles <i class="fa-solid fa-chevron-right"></i></a>
        </div>
      </div>

    </div>
    
    <div style="text-align: center; margin-top: 40px;">
      <a href="#" class="btn-outline-dark">All of our articles</a>
    </div>
  </section>



  <!-- App Promo Section -->
  <section class="container" style="margin-bottom: 80px;">
    <div class="app-promo-banner">
      <div class="app-promo-info">
        <h2 class="app-promo-title">An app that caters to<br>what you need!</h2>
        <p class="app-promo-subtitle">MORE THAN ONE MILLION DOWNLOADS</p>
        
        <div class="app-promo-download-box">
          <div class="app-promo-qr-wrap">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://dayuse.com" alt="QR Code" class="app-promo-qr">
          </div>
          <div class="app-promo-badges">
            <div class="app-promo-badge-row" style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
              <a href="#" class="download-btn-horizontal">
                <div class="btn-icon">
                  <i class="fa-brands fa-apple"></i>
                </div>
                <div class="btn-text">
                  <span class="subtext">Download on the</span>
                  <span class="maintext">App Store</span>
                </div>
              </a>
              <span class="app-badge-rating" style="font-size: 11px; margin-left: 4px; color: rgba(255,255,255,0.7);">4.6 out of 5</span>
            </div>
            
            <div class="app-promo-badge-row" style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px;">
              <a href="#" class="download-btn-horizontal">
                <div class="btn-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" style="display: block;">
                    <path fill="#EA4335" d="M5.2,1.2C4.9,1.5,4.8,2,4.8,2.7v18.6c0,0.7,0.1,1.2,0.4,1.5l0.1,0.1L15.8,12v-0.2L5.3,1.1L5.2,1.2z"/>
                    <path fill="#34A853" d="M19.4,8.5L15.8,12l3.6,3.5l0.1-0.1l4.3-2.4c1.2-0.7,1.2-1.8,0-2.5l-4.3-2.4L19.4,8.5z"/>
                    <path fill="#4285F4" d="M15.8,12L5.3,22.6c0.3,0.3,0.9,0.4,1.6,0l12.5-7.1L15.8,12z"/>
                    <path fill="#FBBC05" d="M15.8,12L6.9,1.4C6.2,1,5.6,1.1,5.3,1.4L15.8,12z"/>
                  </svg>
                </div>
                <div class="btn-text">
                  <span class="subtext">GET IT ON</span>
                  <span class="maintext">Google Play</span>
                </div>
              </a>
              <span class="app-badge-rating" style="font-size: 11px; margin-left: 4px; color: rgba(255,255,255,0.7);">4.6 out of 5</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Satisfied Customers Section -->
  <section class="container" style="margin-bottom: 80px;">
    <div class="reviews-header">
      <div class="reviews-header-text">
        <h2>1 million satisfied customers in over 29 countries</h2>
        <p>People who have tried daytime hotels have not been disappointed.<br>Read about their Dayuse experiences!</p>
      </div>
      <div class="reviews-trustpilot">
        <div style="display: flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-star" style="color: #00b67a; font-size: 20px;"></i>
          <span style="font-weight: 800; font-size: 18px;">Trustpilot</span>
        </div>
        <div style="display: flex; gap: 2px;">
          <div style="background: #00b67a; padding: 4px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 14px;"></i></div>
          <div style="background: #00b67a; padding: 4px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 14px;"></i></div>
          <div style="background: #00b67a; padding: 4px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 14px;"></i></div>
          <div style="background: #00b67a; padding: 4px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 14px;"></i></div>
          <div style="background: #00b67a; padding: 4px; display: inline-flex;"><i class="fa-solid fa-star-half-stroke" style="color: white; font-size: 14px;"></i></div>
        </div>
        <span style="font-size: 11px; font-weight: 600; color: var(--color-shadow-black-60);">4.6 out of 5</span>
      </div>
    </div>

    <div class="reviews-grid">
      <!-- Review 1 -->
      <div style="border: 1px solid var(--color-shadow-black-10); border-radius: 12px; padding: 24px; background: white; display: flex; flex-direction: column; justify-content: space-between;">
        <p style="font-size: 13px; line-height: 1.5; color: var(--color-shadow-black-80); margin-bottom: 24px;">
          A warm welcome and a magnificent view of the pool from your room. The daytime booking was amazing, I strongly recommend!
        </p>
        <div>
          <div style="display: flex; gap: 2px; margin-bottom: 8px;">
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
          </div>
          <span style="font-size: 13px; font-weight: 700;">Marc</span>
        </div>
      </div>

      <!-- Review 2 -->
      <div style="border: 1px solid var(--color-shadow-black-10); border-radius: 12px; padding: 24px; background: white; display: flex; flex-direction: column; justify-content: space-between;">
        <p style="font-size: 13px; line-height: 1.5; color: var(--color-shadow-black-80); margin-bottom: 24px;">
          Quick search, payment upon arrival and cancellations available, everything was perfect. Thank you!
        </p>
        <div>
          <div style="display: flex; gap: 2px; margin-bottom: 8px;">
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
          </div>
          <span style="font-size: 13px; font-weight: 700;">John</span>
        </div>
      </div>

      <!-- Review 3 -->
      <div style="border: 1px solid var(--color-shadow-black-10); border-radius: 12px; padding: 24px; background: white; display: flex; flex-direction: column; justify-content: space-between;">
        <p style="font-size: 13px; line-height: 1.5; color: var(--color-shadow-black-80); margin-bottom: 24px;">
          Very practical. You can switch hotels if the time slots change as well! I recommend!
        </p>
        <div>
          <div style="display: flex; gap: 2px; margin-bottom: 8px;">
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
          </div>
          <span style="font-size: 13px; font-weight: 700;">Sophie</span>
        </div>
      </div>

      <!-- Review 4 -->
      <div style="border: 1px solid var(--color-shadow-black-10); border-radius: 12px; padding: 24px; background: white; display: flex; flex-direction: column; justify-content: space-between; opacity: 0.5;">
        <p style="font-size: 13px; line-height: 1.5; color: var(--color-shadow-black-80); margin-bottom: 24px;">
          Easy booking without any money needed in advance. An impeccable welcome!
        </p>
        <div>
          <div style="display: flex; gap: 2px; margin-bottom: 8px;">
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
            <div style="background: #00b67a; padding: 2px; display: inline-flex;"><i class="fa-solid fa-star" style="color: white; font-size: 10px;"></i></div>
          </div>
          <span style="font-size: 13px; font-weight: 700;">Ava</span>
        </div>
      </div>
    </div>

    <div style="text-align: center;">
      <a href="#" class="btn-outline-dark" style="border-radius: 24px; padding: 10px 24px; font-size: 13px;">Read more reviews <i class="fa-solid fa-chevron-right" style="margin-left: 8px; font-size: 10px;"></i></a>
    </div>
  </section>

  <!-- Community Section -->
  <section class="container" style="margin-bottom: 80px;">
    <div class="community-banner">
      <div class="community-icon">
        <i class="fa-brands fa-instagram"></i>
      </div>
      
      <h2>
        <span class="text-orange">Join our</span> 
        <span class="text-peach">community</span> 
        <span class="text-teal">to get inspired.</span>
      </h2>
      
      <div class="community-action">
        <a href="#" class="btn-follow">Follow us</a>
      </div>
      
      <div class="community-grid">
        <!-- Col 1 -->
        <div class="community-col col-1">
          <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=400&q=80" class="img-portrait" alt="Pool guy">
          <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=400&q=80" class="img-landscape" alt="Beach">
        </div>
        
        <!-- Col 2 -->
        <div class="community-col col-2">
          <img src="https://images.unsplash.com/photo-1616788494707-ec28f08d05a1?auto=format&fit=crop&w=400&q=80" class="img-portrait" alt="Towel girls">
          <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=400&q=80" class="img-landscape" alt="Dark room">
        </div>
        
        <!-- Col 3 -->
        <div class="community-col col-3">
          <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=400&q=80" class="img-portrait" alt="Jacuzzi couple">
        </div>

        <!-- Col 4 -->
        <div class="community-col col-4">
          <img src="https://images.unsplash.com/photo-1518002171953-a080ee817e1f?auto=format&fit=crop&w=400&q=80" class="img-portrait" alt="Rose petals">
          <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=400&q=80" class="img-landscape" alt="Balcony">
        </div>

        <!-- Col 5 -->
        <div class="community-col col-5">
          <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=400&q=80" class="img-portrait" alt="Selfie couple">
          <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=400&q=80" class="img-portrait" alt="Balcony view">
        </div>
      </div>
    </div>
  </section>
  <!-- Newsletter Section -->
  <section class="container" style="margin-bottom: 80px; margin-top: 40px;">
    <div class="newsletter-container">
      
      <!-- Cocktail Icon (Z-index 3 ensures it is never hidden) -->
      <div class="newsletter-icon">
        <img src="images/cocktail.png" alt="Cocktail icon">
      </div>

      <!-- Left Card -->
      <div class="newsletter-left">
        <h2>
          Enjoy<br>unique and<br>exclusive offers
        </h2>
      </div>

      <!-- Right Card -->
      <div class="newsletter-right">
        
        <h3>
          The Daydreamer Club
        </h3>
        
        <p>
          Discover our exclusive offers in advance by subscribing to our newsletter
        </p>
        
        <!-- Input field -->
        <div class="newsletter-input-group">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2a3543" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
            <polyline points="22,6 12,13 2,6"/>
          </svg>
          <input type="email" placeholder="Email">
          <button aria-label="Subscribe">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6"/>
            </svg>
          </button>
        </div>
      </div>

    </div>
  </section>

  <!-- FAQ Section -->
  <section class="container" style="margin-bottom: 80px;">
    <div class="faq-container">
      
      <div class="faq-tag">
        Frequently Asked Questions
      </div>
      
      <h2>
        What is a Dayuse experience?
      </h2>

      <div style="text-align: left; position: relative;">
        <!-- Item 1 -->
        <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
          <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
            <span style="font-size: 15px; font-weight: 500; color: #4a5568;">What is Dayuse and how does it work?</span>
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
          <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s ease; padding: 0 0;">
            <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
              Dayuse is a platform that lets you book hotel rooms during the day at reduced rates. Simply search for a hotel, choose your check-in and check-out times (typically between 10am and 7pm), and enjoy premium hotel amenities without spending the night. It's perfect for business travelers, couples, or anyone needing a daytime retreat.
            </p>
          </div>
        </div>
        
        <!-- Item 2 -->
        <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
          <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
            <span style="font-size: 15px; font-weight: 500; color: #4a5568;">What are the main use cases for a daytime hourly hotel?</span>
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
          <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s ease; padding: 0 0;">
            <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
              Daytime hotel bookings are ideal for remote workers needing a quiet workspace, couples looking for a romantic escape, travelers with long layovers, professionals between meetings, or anyone wanting to enjoy a hotel's spa, pool, or gym facilities during the day.
            </p>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
          <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
            <span style="font-size: 15px; font-weight: 500; color: #4a5568;">What types of hotels and services does Dayuse offer?</span>
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
          <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s ease; padding: 0 0;">
            <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
              Dayuse partners with a wide range of hotels — from boutique properties and luxury 5-star resorts to well-known international chains. Services vary by hotel but can include access to rooms, spas, swimming pools, fitness centers, and meeting rooms.
            </p>
          </div>
        </div>

        <!-- Item 4 -->
        <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
          <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
            <span style="font-size: 15px; font-weight: 500; color: #4a5568;">Whats the cost of a daytime hotel room with Dayuse?</span>
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
          <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s ease; padding: 0 0;">
            <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
              Dayuse rooms are typically available at up to 75% off the overnight rate. Prices vary depending on the hotel, location, and time slot you choose. You can find options starting from as low as $30, with luxury properties available at premium rates.
            </p>
          </div>
        </div>

        <!-- Extra FAQs (hidden by default) -->
        <div id="extra-faqs" style="max-height: 0; overflow: hidden; transition: max-height 0.5s ease;">
          <!-- Item 5 -->
          <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
            <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
              <span style="font-size: 15px; font-weight: 500; color: #4a5568;">Can I cancel or modify my Dayuse booking?</span>
              <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease; padding: 0 0;">
              <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
                Yes, most Dayuse bookings can be cancelled or modified free of charge up to a certain time before your check-in. Cancellation policies vary by hotel, so be sure to check the specific terms when booking.
              </p>
            </div>
          </div>

          <!-- Item 6 -->
          <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
            <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
              <span style="font-size: 15px; font-weight: 500; color: #4a5568;">Is Dayuse available in my city?</span>
              <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease; padding: 0 0;">
              <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
                Dayuse is available in thousands of cities worldwide across Europe, North America, Asia, and beyond. Simply enter your destination in the search bar to see available hotels near you.
              </p>
            </div>
          </div>

          <!-- Item 7 -->
          <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
            <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
              <span style="font-size: 15px; font-weight: 500; color: #4a5568;">Do I need to create an account to book?</span>
              <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease; padding: 0 0;">
              <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
                While you can browse hotels without an account, creating one allows you to manage bookings, save favorites, and receive exclusive offers through The Daydreamer Club newsletter.
              </p>
            </div>
          </div>

          <!-- Item 8 -->
          <div class="faq-item" style="border-bottom: 1px solid #ebebeb;">
            <div onclick="toggleFaq(this)" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; cursor: pointer;">
              <span style="font-size: 15px; font-weight: 500; color: #4a5568;">What amenities can I access during a day booking?</span>
              <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a0aec0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.3s ease; flex-shrink: 0;"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease; padding: 0 0;">
              <p style="font-size: 14px; line-height: 1.7; color: #718096; padding-bottom: 20px; margin: 0;">
                Depending on the hotel, you can enjoy the room itself, swimming pools, spas, saunas, fitness centers, restaurants, and even coworking spaces. Each hotel listing specifies which amenities are included.
              </p>
            </div>
          </div>
        </div>

        <!-- View more / Close button -->
        <div style="text-align: center; margin-top: -18px; position: relative; z-index: 1;">
          <a href="javascript:void(0)" id="faq-toggle-btn" onclick="toggleExtraFaqs()" style="background: white; border: 1px solid #f0f0f0; display: inline-flex; align-items: center; justify-content: center; padding: 12px 28px; border-radius: 30px; color: #4a5568; font-size: 13px; font-weight: 600; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.03); cursor: pointer;">
            View more
          </a>
        </div>
      </div>

      <script>
        function toggleFaq(el) {
          const item = el.parentElement;
          const answer = item.querySelector('.faq-answer');
          const chevron = el.querySelector('.faq-chevron');
          const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';

          // Close all other items
          document.querySelectorAll('.faq-item').forEach(function(otherItem) {
            const otherAnswer = otherItem.querySelector('.faq-answer');
            const otherChevron = otherItem.querySelector('.faq-chevron');
            if (otherItem !== item) {
              otherAnswer.style.maxHeight = '0px';
              otherChevron.style.transform = 'rotate(0deg)';
            }
          });

          // Toggle current item
          if (isOpen) {
            answer.style.maxHeight = '0px';
            chevron.style.transform = 'rotate(0deg)';
          } else {
            answer.style.maxHeight = answer.scrollHeight + 'px';
            chevron.style.transform = 'rotate(180deg)';
          }
        }

        function toggleExtraFaqs() {
          const extraFaqs = document.getElementById('extra-faqs');
          const btn = document.getElementById('faq-toggle-btn');
          const isOpen = extraFaqs.style.maxHeight && extraFaqs.style.maxHeight !== '0px';

          if (isOpen) {
            // Close extra FAQs and close any open answers inside
            extraFaqs.querySelectorAll('.faq-answer').forEach(function(ans) {
              ans.style.maxHeight = '0px';
            });
            extraFaqs.querySelectorAll('.faq-chevron').forEach(function(chev) {
              chev.style.transform = 'rotate(0deg)';
            });
            extraFaqs.style.maxHeight = '0px';
            btn.textContent = 'View more';
          } else {
            extraFaqs.style.maxHeight = extraFaqs.scrollHeight + 'px';
            btn.textContent = 'Close';
          }
        }
      </script>
      
    </div>
  </section>

  <!-- Trusted By Section -->
  <section style="background-color: #f7f7f7; padding: 60px 0; margin-bottom: 0;">
    <div class="container">
      <div style="text-align: center;">
      <h3 style="font-size: 18px; font-weight: 900; color: var(--color-shadow-black); margin-bottom: 40px; letter-spacing: 0.02em;">Trusted by</h3>
      
      <!-- Row 1 -->
      <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 32px 48px; margin-bottom: 28px;">
        <span style="font-family: 'Georgia', serif; font-size: 18px; font-weight: 400; letter-spacing: 4px; text-transform: uppercase; color: #555;">Westin</span>
        <span style="font-family: 'Courier New', monospace; font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #555; padding: 4px 10px;">Hyatt<span style="font-size: 9px; display: block; letter-spacing: 1px; font-weight: 400;">HOTELS & RESORTS</span></span>
        <span style="font-size: 14px; font-weight: 300; letter-spacing: 3px; text-transform: uppercase; color: #777; font-family: 'Georgia', serif;">Shangri-La</span>
        <span style="font-size: 15px; font-weight: 400; letter-spacing: 2px; text-transform: uppercase; color: #555; font-family: 'Georgia', serif;">Raffles</span>
        <span style="font-size: 14px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #555;">Kimpton<span style="display: block; font-size: 8px; font-weight: 400; letter-spacing: 1.5px; color: #888;">HOTELS & RESTAURANTS</span></span>
        <span style="font-size: 13px; font-weight: 300; letter-spacing: 3px; text-transform: uppercase; color: #777; font-family: 'Georgia', serif;">Aman<span style="font-size: 9px; letter-spacing: 2px;">RESORTS</span></span>
      </div>

      <!-- Row 2 -->
      <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 32px 48px; margin-bottom: 28px;">
        <span style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #555;">★ Hyatt<span style="display: block; font-size: 8px; font-weight: 400; letter-spacing: 1px; color: #888;">REGENCY</span></span>
        <span style="font-size: 14px; font-weight: 700; color: #333; font-family: 'Georgia', serif; letter-spacing: 1px;"><i>Holiday Inn</i></span>
        <span style="font-size: 16px; font-weight: 900; letter-spacing: 1px; color: #333; border: 2px solid #333; padding: 4px 12px;">Hilton</span>
        <span style="font-size: 18px; font-weight: 300; letter-spacing: 2px; color: #555; font-family: 'Georgia', serif; font-style: italic;">Hariel</span>
        <span style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #555;">Crowne<span style="display: block; font-size: 8px; font-weight: 400; letter-spacing: 1px; color: #888;">PLAZA</span></span>
        <span style="font-size: 13px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: #555; font-family: 'Georgia', serif;">Prince Hotels</span>
      </div>

      <!-- Row 3 -->
      <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 32px 48px;">
        <span style="font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #555;">Courtyard<span style="display: block; font-size: 8px; font-weight: 400; letter-spacing: 1px; color: #888;">BY MARRIOTT</span></span>
        <span style="font-size: 13px; font-weight: 300; letter-spacing: 2px; text-transform: uppercase; color: #777; font-family: 'Georgia', serif;">Accor</span>
        <span style="font-size: 13px; font-weight: 700; letter-spacing: 1px; color: #555;">NH<span style="font-weight: 400; letter-spacing: 0.5px;"> Hotel Group</span></span>
      </div>
      </div>
    </div>
    </div>
  </section>

<?php require_once 'includes/footer.php'; ?>
