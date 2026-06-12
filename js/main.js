/**
 * Dayuse.com PHP Clone Client-Side Script
 * Manages sticky header, dropdowns, custom suggestions, custom datepicker, filter overlays,
 * FAQ accordions, and Leaflet Map integrations.
 */

document.addEventListener('DOMContentLoaded', () => {

  // --- 1. STICKY HEADER EFFECT ---
  const header = document.getElementById('main-header');
  if (header) {
    const handleScroll = () => {
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        // Only remove if we aren't forcing scrolled on other pages
        if (!header.dataset.forceScrolled) {
          header.classList.remove('scrolled');
        }
      }
    };
    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Run once in case page loads scrolled down
  }

  // --- 2. DROPDOWN TOGGLES (Language & Profile) ---
  const setupDropdown = (dropdownId) => {
    const dropdown = document.getElementById(dropdownId);
    if (!dropdown) return;
    
    const trigger = dropdown.querySelector('button');
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      // Close other dropdowns
      document.querySelectorAll('.dropdown').forEach(d => {
        if (d.id !== dropdownId) d.classList.remove('open');
      });
      dropdown.classList.toggle('open');
    });
  };

  setupDropdown('lang-dropdown');
  setupDropdown('profile-dropdown');

  // Close dropdowns and popovers when clicking outside
  document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
    document.querySelectorAll('.filter-dropdown').forEach(fd => fd.classList.remove('open'));
    
    const suggestions = document.getElementById('suggestions-box');
    if (suggestions) suggestions.style.display = 'none';
    
    const datepicker = document.getElementById('datepicker-popover');
    if (datepicker) datepicker.style.display = 'none';
  });

  // --- 3. FAQ ACCORDION ---
  const faqQuestions = document.querySelectorAll('.faq-question');
  faqQuestions.forEach(q => {
    q.addEventListener('click', () => {
      const item = q.parentElement;
      item.classList.toggle('open');
    });
  });

  // --- 4. AUTOCOMPLETE SUGGESTIONS ("Where?") ---
  const citiesList = [
    { id: 'montreal', name: 'Montréal, QC, Canada' },
    { id: 'toronto', name: 'Toronto, ON, Canada' },
    { id: 'vancouver', name: 'Vancouver, BC, Canada' },
    { id: 'quebec', name: 'Québec City, QC, Canada' }
  ];

  const searchInput = document.getElementById('dest-search');
  const suggestionsBox = document.getElementById('suggestions-box');
  const cityIdInput = document.getElementById('city-id-hidden');

  if (searchInput && suggestionsBox) {
    searchInput.addEventListener('click', (e) => {
      e.stopPropagation();
      renderSuggestions(searchInput.value);
    });

    searchInput.addEventListener('input', (e) => {
      renderSuggestions(e.target.value);
    });

    function renderSuggestions(query) {
      suggestionsBox.innerHTML = '';
      const filtered = citiesList.filter(city => 
        city.name.toLowerCase().includes(query.toLowerCase())
      );

      if (filtered.length === 0) {
        suggestionsBox.style.display = 'none';
        return;
      }

      filtered.forEach(city => {
        const item = document.createElement('div');
        item.className = 'autocomplete-suggestion';
        item.innerHTML = `<i class="fa-solid fa-location-dot"></i> <span>${city.name}</span>`;
        item.addEventListener('click', (e) => {
          e.stopPropagation();
          searchInput.value = city.name.split(',')[0]; // Set name to search input (e.g. Montréal)
          if (cityIdInput) cityIdInput.value = city.id; // Set hidden ID
          suggestionsBox.style.display = 'none';
        });
        suggestionsBox.appendChild(item);
      });

      suggestionsBox.style.display = 'block';
    }
  }

  // --- 5. CUSTOM DATEPICKER ("When?") ---
  const dateInput = document.getElementById('date-search');
  const datePopover = document.getElementById('datepicker-popover');

  if (dateInput && datePopover) {
    dateInput.addEventListener('click', (e) => {
      e.stopPropagation();
      // Close other dropdowns
      document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
      datePopover.style.display = 'block';
    });

    datePopover.addEventListener('click', (e) => {
      e.stopPropagation(); // Prevent closing popover when interacting with it
    });

    // Populate a simple June 2026 calendar
    const daysGrid = datePopover.querySelector('.calendar-grid');
    if (daysGrid) {
      // Setup grid headers (Su, Mo, Tu, etc. are already static)
      // June 1st 2026 is a Monday. Days in June 2026: 30 days.
      // Offset: we need 1 empty block before June 1st if Sunday is first column.
      
      // Clear previous day numbers (keep headers)
      const dayNumbers = daysGrid.querySelectorAll('.day-number');
      dayNumbers.forEach(dn => dn.remove());

      // Add empty grid cells for offset (1 empty cell for Sunday offset since June 1 is Monday)
      const emptyDiv = document.createElement('div');
      daysGrid.appendChild(emptyDiv);

      const today = new Date();
      // Let's assume current date is June 11, 2026 (based on current date meta)
      const currentDay = 11; 

      for (let d = 1; d <= 30; d++) {
        const dayCell = document.createElement('div');
        dayCell.className = 'day-number';
        dayCell.innerText = d;

        // Mark past dates as disabled
        if (d < currentDay) {
          dayCell.classList.add('disabled');
        } else {
          dayCell.addEventListener('click', () => {
            const formattedDate = `Thursday, June ${d}, 2026`;
            dateInput.value = formattedDate;
            
            // Mark selected visual class
            daysGrid.querySelectorAll('.day-number').forEach(cell => cell.classList.remove('selected'));
            dayCell.classList.add('selected');
            
            datePopover.style.display = 'none';
          });
        }

        // Highlight selected cell (by default, let's select today, June 11)
        if (d === currentDay) {
          dayCell.classList.add('selected');
          if (!dateInput.value) {
            dateInput.value = `Thursday, June ${d}, 2026`;
          }
        }

        daysGrid.appendChild(dayCell);
      }
    }
  }

  // --- 6. FILTER POPOVERS (search.php) ---
  const filterDropdowns = document.querySelectorAll('.filter-dropdown');
  filterDropdowns.forEach(fd => {
    const btn = fd.querySelector('.filter-btn');
    const popover = fd.querySelector('.filter-popover');
    if (btn && popover) {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        
        // Close others
        filterDropdowns.forEach(other => {
          if (other !== fd) other.classList.remove('open');
        });
        
        fd.classList.toggle('open');
      });
      
      popover.addEventListener('click', (e) => {
        e.stopPropagation();
      });
    }
  });

  // Price slider helper
  const priceSlider = document.getElementById('price-slider');
  const priceLabel = document.getElementById('price-val-label');
  if (priceSlider && priceLabel) {
    priceSlider.addEventListener('input', (e) => {
      priceLabel.innerText = `$${e.target.value}`;
    });
  }

  // --- 7. MOBILE SPLIT VIEW TOGGLE ---
  const toggleMapBtn = document.getElementById('map-toggle-btn');
  const searchPageContainer = document.querySelector('.search-page');

  if (toggleMapBtn && searchPageContainer) {
    toggleMapBtn.addEventListener('click', () => {
      searchPageContainer.classList.toggle('show-map');
      
      if (searchPageContainer.classList.contains('show-map')) {
        toggleMapBtn.innerHTML = '<i class="fa-solid fa-list"></i> Show List';
      } else {
        toggleMapBtn.innerHTML = '<i class="fa-solid fa-map"></i> Show Map';
      }
      
      // Invalidate map size to trigger Leaflet recalculations on layout changes
      if (window.leafletMap) {
        setTimeout(() => {
          window.leafletMap.invalidateSize();
        }, 100);
      }
    });
  }

  // --- 8. LEAFLET MAP INTEGRATIONS ---
  
  // A. Search Results Page Map
  const mapElement = document.getElementById('map');
  if (mapElement && typeof L !== 'undefined') {
    // Collect hotel markers from the DOM script block
    // Center map on the selected city or first hotel
    const mapCenter = window.hotelMapData && window.hotelMapData.center 
      ? window.hotelMapData.center 
      : [45.5025, -73.5768]; // default Montreal
      
    const mapZoom = window.hotelMapData && window.hotelMapData.zoom ? window.hotelMapData.zoom : 13;

    const map = L.map('map', {
      scrollWheelZoom: false
    }).setView(mapCenter, mapZoom);

    window.leafletMap = map;

    // Use standard clean cartodb tiles (looks premium and minimalist)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
      subdomains: 'abcd',
      maxZoom: 20
    }).addTo(map);

    // Render Markers
    if (window.hotelMapData && window.hotelMapData.hotels) {
      window.hotelMapData.hotels.forEach(hotel => {
        // Custom yellow/teal markers matching our color theme
        const markerIcon = L.divIcon({
          className: 'custom-map-marker',
          html: `<div style="background-color: var(--color-shadow-black); color: var(--color-white); border: 2px solid var(--color-sunshine-yellow); padding: 5px 9px; border-radius: 20px; font-weight: 800; font-size: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.15); display: inline-block; white-space: nowrap;">$${hotel.price}</div>`,
          iconSize: [45, 25],
          iconAnchor: [22, 12]
        });

        const marker = L.marker([hotel.lat, hotel.lng], { icon: markerIcon }).addTo(map);
        
        // Simple Popup
        const popupContent = `
          <div style="font-family: var(--font-family); min-width: 160px; padding: 4px;">
            <img src="${hotel.image}" style="width: 100%; height: 80px; object-fit: cover; border-radius: 6px; margin-bottom: 8px;">
            <h4 style="font-size: 13px; font-weight: 800; margin: 0 0 4px;">${hotel.name}</h4>
            <div style="color: var(--color-sunshine-yellow); font-size: 10px; margin-bottom: 6px;">
              ${'★'.repeat(hotel.stars)}
            </div>
            <a href="hotel.php?id=${hotel.id}" style="display: block; text-align: center; background: var(--gradient-primary); color: var(--color-shadow-black); font-size: 11px; font-weight: 700; padding: 6px; border-radius: 12px; text-decoration: none;">View details</a>
          </div>
        `;
        marker.bindPopup(popupContent);
      });
    }
  }

  // B. Hotel Detail Page Sidebar Map
  const smallMapElement = document.getElementById('small-map');
  if (smallMapElement && typeof L !== 'undefined') {
    const lat = parseFloat(smallMapElement.dataset.lat);
    const lng = parseFloat(smallMapElement.dataset.lng);
    const name = smallMapElement.dataset.name;

    if (lat && lng) {
      const map = L.map('small-map', {
        zoomControl: false,
        attributionControl: false,
        dragging: false,
        scrollWheelZoom: false,
        touchZoom: false
      }).setView([lat, lng], 14);

      L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        maxZoom: 20
      }).addTo(map);

      // Custom marker representing the hotel
      const markerIcon = L.divIcon({
        className: 'hotel-detail-map-marker',
        html: `<div style="width: 20px; height: 20px; background-color: var(--color-teal); border: 3px solid var(--color-white); border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"></div>`,
        iconSize: [20, 20],
        iconAnchor: [10, 10]
      });

      L.marker([lat, lng], { icon: markerIcon }).addTo(map);
    }
  }

  // --- 9. INTERACTIVE GALLERY THUMBNAILS (hotel.php) ---
  const galleryThumbnails = document.querySelectorAll('.gallery-item-secondary img');
  const mainGalleryImg = document.querySelector('.gallery-item-main img');
  
  if (mainGalleryImg && galleryThumbnails.length > 0) {
    galleryThumbnails.forEach(thumb => {
      thumb.addEventListener('click', () => {
        const tempSrc = mainGalleryImg.src;
        mainGalleryImg.src = thumb.src;
        thumb.src = tempSrc;
      });
    });
  }
  // --- 10. WISHLIST BUTTON TOGGLE ---
  const wishlistButtons = document.querySelectorAll('.wishlist-btn');
  wishlistButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const icon = btn.querySelector('i');
      if (icon.classList.contains('fa-regular')) {
        icon.classList.remove('fa-regular');
        icon.classList.add('fa-solid');
        icon.style.color = '#ff4d4f';
      } else {
        icon.classList.remove('fa-solid');
        icon.classList.add('fa-regular');
        icon.style.color = '';
      }
    });
  });

  // --- 11. MOBILE NAV DRAWER TOGGLE ---
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const mobileClose = document.getElementById('mobile-menu-close');
  const mobileNav = document.getElementById('mobile-nav');
  const mobileOverlay = document.getElementById('mobile-nav-overlay');

  if (mobileToggle && mobileNav) {
    const openMenu = () => {
      console.log('Mobile menu openMenu called');
      mobileNav.classList.add('open');
      if (mobileOverlay) mobileOverlay.classList.add('open');
      document.body.style.overflow = 'hidden';
    };

    const closeMenu = () => {
      console.log('Mobile menu closeMenu called');
      mobileNav.classList.remove('open');
      if (mobileOverlay) mobileOverlay.classList.remove('open');
      document.body.style.overflow = '';
    };

    mobileToggle.addEventListener('click', (e) => {
      console.log('mobileToggle clicked!');
      e.stopPropagation();
      openMenu();
    });

    if (mobileClose) {
      mobileClose.addEventListener('click', (e) => {
        e.stopPropagation();
        closeMenu();
      });
    }

    if (mobileOverlay) {
      mobileOverlay.addEventListener('click', (e) => {
        closeMenu();
      });
    }

    const mobileLinks = mobileNav.querySelectorAll('.mobile-nav-link');
    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        closeMenu();
      });
    });
  }

});

