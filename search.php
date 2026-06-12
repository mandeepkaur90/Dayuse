<?php
// Dayuse Search Results Page
require_once 'includes/data.php';

// 1. Process GET inputs
$city_id = isset($_GET['city']) ? trim($_GET['city']) : '';
$max_price = isset($_GET['price']) ? intval($_GET['price']) : 300;
$selected_amenities = isset($_GET['amenities']) ? (array)$_GET['amenities'] : [];
$selected_hours = isset($_GET['hours']) ? (array)$_GET['hours'] : [];
$sort_order = isset($_GET['sort']) ? $_GET['sort'] : 'popularity';

// Default prices
$min_price = 0;

// Resolve City Name
$city_name = 'Canada';
if (!empty($city_id) && isset($CITIES[$city_id])) {
    $city_name = $CITIES[$city_id]['name'];
}

// 2. Query Hotels
$results = searchHotels($city_id, $min_price, $max_price, $selected_amenities, $selected_hours);

// 3. Sort Results
if ($sort_order === 'price-asc') {
    uasort($results, function($a, $b) {
        return $a['min_price'] <=> $b['min_price'];
    });
} elseif ($sort_order === 'price-desc') {
    uasort($results, function($a, $b) {
        return $b['min_price'] <=> $a['min_price'];
    });
}

// 4. Map Center Setup
$map_centers = [
    'montreal' => [45.5025, -73.5768],
    'toronto' => [43.6493, -79.3789],
    'vancouver' => [49.2801, -123.1165],
    'quebec' => [46.8139, -71.2082]
];

$center = isset($map_centers[$city_id]) ? $map_centers[$city_id] : [45.5025, -73.5768]; // default montreal
$zoom = (!empty($city_id)) ? 13 : 11;

// Prepare data for Leaflet marker plotting
$map_hotel_data = [];
foreach ($results as $h) {
    $map_hotel_data[] = [
        'id' => $h['id'],
        'name' => $h['name'],
        'lat' => $h['lat'],
        'lng' => $h['lng'],
        'price' => $h['min_price'],
        'stars' => $h['stars'],
        'image' => $h['images'][0]
    ];
}

$page_title = "Hourly and Day Hotels in " . htmlspecialchars($city_name);
$load_map = true;
$header_scrolled = true; // Force header scrolled theme (solid background)

require_once 'includes/header.php';
?>

  <div class="search-page">
    
    <!-- Results panel (Left) -->
    <div class="results-panel">
      
      <!-- Filters header/form -->
      <form action="search.php" method="GET" id="filter-form">
        <!-- Maintain city search context -->
        <input type="hidden" name="city" value="<?php echo htmlspecialchars($city_id); ?>">
        
        <div class="filter-bar">
          <!-- Price Filter Dropdown -->
          <div class="filter-dropdown" id="price-filter">
            <button type="button" class="filter-btn <?php echo $max_price < 300 ? 'active' : ''; ?>">
              Price: max $<?php echo htmlspecialchars($max_price); ?> <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </button>
            <div class="filter-popover">
              <h3 class="filter-title">Maximum Price</h3>
              <div class="price-range-slider">
                <input type="range" id="price-slider" name="price" min="50" max="300" step="10" value="<?php echo htmlspecialchars($max_price); ?>" style="width: 100%; accent-color: var(--color-ginger-orange);">
                <div style="display: flex; justify-content: space-between; font-size: 12px; margin-top: 8px; font-weight: 700;">
                  <span>$50</span>
                  <span id="price-val-label" style="color: var(--color-teal);">$<?php echo htmlspecialchars($max_price); ?></span>
                  <span>$300</span>
                </div>
              </div>
              <div class="popover-actions">
                <button type="button" onclick="window.location.href='search.php?city=<?php echo $city_id; ?>'" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Reset</button>
                <button type="submit" class="btn btn-dark" style="padding: 6px 12px; font-size: 12px;">Apply</button>
              </div>
            </div>
          </div>

          <!-- Hours/Duration Filter Dropdown -->
          <div class="filter-dropdown" id="hours-filter">
            <button type="button" class="filter-btn <?php echo !empty($selected_hours) ? 'active' : ''; ?>">
              Duration: <?php echo !empty($selected_hours) ? implode(', ', $selected_hours) : 'Any'; ?> <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </button>
            <div class="filter-popover">
              <h3 class="filter-title">Stay Duration</h3>
              <div class="filter-checkbox-list">
                <?php foreach (['5h', '6h', '7h', '8h'] as $hr): ?>
                  <label class="checkbox-label">
                    <input type="checkbox" name="hours[]" value="<?php echo $hr; ?>" <?php echo in_array($hr, $selected_hours) ? 'checked' : ''; ?>>
                    <?php echo $hr; ?> stay
                  </label>
                <?php endforeach; ?>
              </div>
              <div class="popover-actions">
                <button type="button" onclick="document.querySelectorAll('#hours-filter input').forEach(c=>c.checked=false); this.form.submit();" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Clear</button>
                <button type="submit" class="btn btn-dark" style="padding: 6px 12px; font-size: 12px;">Apply</button>
              </div>
            </div>
          </div>

          <!-- Amenities Filter Dropdown -->
          <div class="filter-dropdown" id="amenities-filter">
            <button type="button" class="filter-btn <?php echo !empty($selected_amenities) ? 'active' : ''; ?>">
              Amenities <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </button>
            <div class="filter-popover" style="min-width: 320px;">
              <h3 class="filter-title">Hotel Amenities</h3>
              <div class="filter-checkbox-list" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <?php foreach (['wifi' => 'Wi-Fi', 'pool' => 'Pool', 'spa' => 'Spa', 'gym' => 'Gym', 'restaurant' => 'Restaurant', 'bar' => 'Bar', 'parking' => 'Parking'] as $val => $lbl): ?>
                  <label class="checkbox-label">
                    <input type="checkbox" name="amenities[]" value="<?php echo $val; ?>" <?php echo in_array($val, $selected_amenities) ? 'checked' : ''; ?>>
                    <?php echo $lbl; ?>
                  </label>
                <?php endforeach; ?>
              </div>
              <div class="popover-actions">
                <button type="button" onclick="document.querySelectorAll('#amenities-filter input').forEach(c=>c.checked=false); this.form.submit();" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Clear</button>
                <button type="submit" class="btn btn-dark" style="padding: 6px 12px; font-size: 12px;">Apply</button>
              </div>
            </div>
          </div>

          <!-- Sort Select (Submits form on change) -->
          <div style="margin-left: auto;">
            <select name="sort" onchange="this.form.submit();" class="sort-select" aria-label="Sort search results">
              <option value="popularity" <?php echo $sort_order === 'popularity' ? 'selected' : ''; ?>>Popularity</option>
              <option value="price-asc" <?php echo $sort_order === 'price-asc' ? 'selected' : ''; ?>>Price: Low to High</option>
              <option value="price-desc" <?php echo $sort_order === 'price-desc' ? 'selected' : ''; ?>>Price: High to Low</option>
            </select>
          </div>
        </div>
      </form>

      <!-- Hotel listing grid -->
      <div class="results-header">
        <h2 class="results-count"><?php echo count($results); ?> day hotels in <?php echo htmlspecialchars($city_name); ?></h2>
      </div>

      <?php if (empty($results)): ?>
        <div class="no-results">
          <i class="fa-solid fa-hotel" style="font-size: 48px; margin-bottom: 16px; color: var(--color-shadow-black-20);"></i>
          <p>No hotels match your filters.</p>
          <p style="font-size: 14px; margin-top: 8px; color: var(--color-shadow-black-40);">Try clearing some parameters or expand your price budget.</p>
          <a href="search.php?city=<?php echo htmlspecialchars($city_id); ?>" class="btn btn-primary" style="margin-top: 24px;">Reset Filters</a>
        </div>
      <?php else: ?>
        <div class="hotel-results-grid">
          <?php foreach ($results as $hotel): ?>
            <!-- Hotel card component inside list -->
            <div class="hotel-card">
              <div class="hotel-card-image">
                <img src="<?php echo htmlspecialchars($hotel['images'][0]); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                <span class="rating-badge">
                  <i class="fa-solid fa-star"></i> <?php echo htmlspecialchars($hotel['rating']); ?>
                </span>
              </div>
              
              <div class="hotel-card-content">
                <div>
                  <div class="stars-container">
                    <?php for ($i = 0; $i < floor($hotel['stars']); $i++): ?>
                      <i class="fa-solid fa-star"></i>
                    <?php endfor; ?>
                  </div>
                  <h3 class="hotel-name">
                    <a href="hotel.php?id=<?php echo htmlspecialchars($hotel['id']); ?>"><?php echo htmlspecialchars($hotel['name']); ?></a>
                  </h3>
                  <p class="hotel-address">
                    <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($hotel['address']); ?>
                  </p>
                  
                  <div class="hotel-amenities-tags">
                    <?php foreach ($hotel['amenities'] as $amenity): ?>
                      <span class="amenity-tag"><?php echo htmlspecialchars(ucfirst($amenity)); ?></span>
                    <?php endforeach; ?>
                  </div>
                </div>
                
                <div class="hotel-card-footer">
                  <div>
                    <span class="hotel-price-label">Day room from</span>
                    <div style="display: flex; align-items: baseline;">
                      <span class="hotel-price">$<?php echo htmlspecialchars($hotel['min_price']); ?></span>
                      <?php 
                      // Draw strike price of slot
                      $orig = 0;
                      foreach($hotel['rooms'] as $rm) {
                        foreach($rm['slots'] as $sl) {
                          if ($sl['price'] == $hotel['min_price']) {
                            $orig = $sl['original_price'];
                            break 2;
                          }
                        }
                      }
                      if ($orig > 0): ?>
                        <span class="hotel-original-price">$<?php echo htmlspecialchars($orig); ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                  <a href="hotel.php?id=<?php echo htmlspecialchars($hotel['id']); ?>" class="btn btn-dark" style="padding: 10px 20px; font-size: 13px;">Book Slot</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>

    <!-- Map panel (Right, sticky split view) -->
    <div class="map-panel">
      <div id="map"></div>
    </div>

  </div>

  <!-- Mobile Toggle Button (Switches List/Map layout) -->
  <button id="map-toggle-btn" class="btn btn-dark map-toggle-btn">
    <i class="fa-solid fa-map"></i> Show Map
  </button>

  <!-- Pass search markers to JavaScript -->
  <script>
    window.hotelMapData = {
      center: <?php echo json_encode($center); ?>,
      zoom: <?php echo $zoom; ?>,
      hotels: <?php echo json_encode($map_hotel_data); ?>
    };
  </script>

<?php require_once 'includes/footer.php'; ?>
