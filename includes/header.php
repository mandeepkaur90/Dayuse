<?php
// Dynamic Header for Dayuse Clone
if (!isset($page_title)) {
    $page_title = 'Hourly Hotels and Day Rooms - Dayuse';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?> | Dayuse Clone</title>
  <meta name="description" content="Book a hotel room for the day at discount prices. Save up to 75% off overnight rates. Pay at the hotel, free cancellation.">
  
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Leaflet CSS for Maps (Loaded on search and detail pages) -->
  <?php if (isset($load_map) && $load_map): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
  <?php endif; ?>
  
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>

  <!-- Sticky Responsive Navigation Header -->
  <header id="main-header" <?php if (isset($header_scrolled) && $header_scrolled) echo 'class="scrolled" data-force-scrolled="true"'; ?>>
    <div class="header-container container">
      
      <!-- Brand Logo -->
      <a href="index.php" class="logo" aria-label="Dayuse Home">
        <span class="logo-text">DAY<span class="logo-use">USE</span></span>
      </a>

      <!-- Header Search Bar -->
      <div class="header-search">
        <form action="search.php" method="GET">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="query" placeholder="Where? City, hotel, airport..." autocomplete="off">
        </form>
      </div>

      <!-- Nav Links (desktop) -->
      <nav class="nav-menu" id="nav-menu">
        <a href="search.php" class="nav-link">Destinations</a>
        <a href="#how-it-works" class="nav-link">How does it work?</a>
        <a href="#" class="nav-link">Help</a>
        <a href="tel:9292842269" class="nav-phone">(929) 284-2269</a>
      </nav>

      <!-- Header Right Actions -->
      <div class="header-actions">

        <!-- Language/Currency selector -->
        <div class="dropdown" id="lang-dropdown">
          <button class="btn-lang-text" aria-haspopup="true" aria-expanded="false">
            EN <span class="lang-dot">•</span> USD <i class="fa-solid fa-chevron-down lang-chevron"></i>
          </button>
          <div class="dropdown-menu">
            <span class="dropdown-item">English (USD)</span>
            <span class="dropdown-item">English (CAD)</span>
            <span class="dropdown-item">Français (EUR)</span>
            <div class="dropdown-divider"></div>
            <span class="dropdown-item">Manage settings</span>
          </div>
        </div>

        <!-- List my property button -->
        <a href="#" class="btn-list-property">List my property</a>

        <!-- Profile avatar circle -->
        <div class="dropdown" id="profile-dropdown">
          <button class="btn-avatar" aria-haspopup="true" aria-expanded="false">
            <i class="fa-regular fa-user"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-profile">
            <span class="dropdown-item" onclick="alert('Log in')"><i class="fa-solid fa-right-to-bracket"></i> Log in</span>
            <span class="dropdown-item" onclick="alert('Sign up')"><i class="fa-solid fa-user-plus"></i> Create account</span>
            <div class="dropdown-divider"></div>
            <a href="search.php" class="dropdown-item"><i class="fa-solid fa-magnifying-glass"></i> Book a room</a>
            <span class="dropdown-item"><i class="fa-solid fa-circle-info"></i> Support / Help</span>
          </div>
        </div>

        <!-- Hamburger / Mobile menu toggle -->
        <button class="btn-hamburger" id="mobile-menu-toggle" aria-label="Open menu">
          <i class="fa-solid fa-bars"></i>
        </button>

      </div>
    </div>

    <!-- Mobile Nav Drawer -->
    <div class="mobile-nav" id="mobile-nav">
      <div class="mobile-nav-header">
        <span class="logo-text">DAY<span class="logo-use">USE</span></span>
        <button id="mobile-menu-close" aria-label="Close menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <a href="search.php" class="mobile-nav-link">Destinations</a>
      <a href="#how-it-works" class="mobile-nav-link">How does it work?</a>
      <a href="#" class="mobile-nav-link">Help</a>
      <a href="tel:9292842269" class="mobile-nav-link">(929) 284-2269</a>
      <div class="mobile-nav-divider"></div>
      <a href="#" class="mobile-nav-link">List my property</a>
      <span class="mobile-nav-link" onclick="alert('Log in')">Log in</span>
      <span class="mobile-nav-link" onclick="alert('Sign up')">Create account</span>
    </div>
    <div class="mobile-nav-overlay" id="mobile-nav-overlay"></div>
  </header>

