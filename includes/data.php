<?php
// Mock Database for Dayuse.com Clone

// 1. Popular Cities
$CITIES = [
    'montreal' => [
        'id' => 'montreal',
        'name' => 'Montréal',
        'province' => 'Quebec',
        'country' => 'Canada',
        'hotel_count' => 48,
        'image' => 'https://images.unsplash.com/photo-1519112232436-9923c6192a53?auto=format&fit=crop&w=600&q=80'
    ],
    'toronto' => [
        'id' => 'toronto',
        'name' => 'Toronto',
        'province' => 'Ontario',
        'country' => 'Canada',
        'hotel_count' => 62,
        'image' => 'https://images.unsplash.com/photo-1507984211203-76701d7bb120?auto=format&fit=crop&w=600&q=80'
    ],
    'vancouver' => [
        'id' => 'vancouver',
        'name' => 'Vancouver',
        'province' => 'British Columbia',
        'country' => 'Canada',
        'hotel_count' => 35,
        'image' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=600&q=80'
    ],
    'quebec' => [
        'id' => 'quebec',
        'name' => 'Québec City',
        'province' => 'Quebec',
        'country' => 'Canada',
        'hotel_count' => 22,
        'image' => 'https://images.unsplash.com/photo-1505881502353-a1986add3762?auto=format&fit=crop&w=600&q=80'
    ]
];

// Helper to get city name safely
function getCityName($id) {
    global $CITIES;
    return isset($CITIES[$id]) ? $CITIES[$id]['name'] : ucfirst($id);
}

// 2. Hotels Data
$HOTELS = [
    'sofitel-golden-mile' => [
        'id' => 'sofitel-golden-mile',
        'name' => 'Sofitel Montréal Golden Mile',
        'stars' => 5,
        'rating' => 4.7,
        'review_count' => 312,
        'city_id' => 'montreal',
        'neighborhood' => 'Golden Square Mile',
        'address' => '1155 Sherbrooke St W, Montreal, QC H3A 2N3',
        'lat' => 45.5025,
        'lng' => -73.5768,
        'description' => 'Experience French art de vivre in the heart of Montreal. Located at the foot of Mount Royal and steps away from the museum district and high-end shopping, Sofitel Montreal Golden Mile offers elegant design, luxurious comforts, and an exquisite culinary experience.',
        'images' => [
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80'
        ],
        'amenities' => ['wifi', 'gym', 'restaurant', 'bar', 'spa', 'parking'],
        'rooms' => [
            [
                'id' => 'room-sofitel-superior',
                'name' => 'Superior King Room',
                'size' => '32 m²',
                'capacity' => '2 Adults',
                'bed' => '1 King Bed',
                'description' => 'Elegant spacious room with a King size MyBed, work desk, high-speed Wi-Fi, and luxurious Lanvin bath amenities.',
                'slots' => [
                    [
                        'id' => 'slot-sofitel-sup-morning',
                        'check_in' => '09:00 AM',
                        'check_out' => '03:00 PM',
                        'hours' => '6h',
                        'price' => 149,
                        'original_price' => 280
                    ],
                    [
                        'id' => 'slot-sofitel-sup-day',
                        'check_in' => '10:00 AM',
                        'check_out' => '05:00 PM',
                        'hours' => '7h',
                        'price' => 169,
                        'original_price' => 320
                    ]
                ]
            ],
            [
                'id' => 'room-sofitel-luxury',
                'name' => 'Luxury Queen Room',
                'size' => '38 m²',
                'capacity' => '2 Adults',
                'bed' => '2 Queen Beds',
                'description' => 'Beautifully designed room featuring two Queen beds, Bose sound system, and floor-to-ceiling windows showing city views.',
                'slots' => [
                    [
                        'id' => 'slot-sofitel-lux-day',
                        'check_in' => '10:00 AM',
                        'check_out' => '05:00 PM',
                        'hours' => '7h',
                        'price' => 189,
                        'original_price' => 360
                    ]
                ]
            ]
        ]
    ],
    'hotel-bonaventure' => [
        'id' => 'hotel-bonaventure',
        'name' => 'Hotel Bonaventure Montreal',
        'stars' => 4,
        'rating' => 4.4,
        'review_count' => 541,
        'city_id' => 'montreal',
        'neighborhood' => 'Downtown Montreal',
        'address' => '900 De La Gauchetiere St W, Montreal, QC H5A 1E4',
        'lat' => 45.4998,
        'lng' => -73.5654,
        'description' => 'A true urban oasis nestled in the top floors of a major complex. Boasting 2.5 acres of beautiful rooftop gardens, streams, and a year-round outdoor heated pool, Bonaventure combines central business convenience with resort relaxation.',
        'images' => [
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1568495248636-6432b97bd949?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80'
        ],
        'amenities' => ['wifi', 'pool', 'gym', 'restaurant', 'bar', 'parking'],
        'rooms' => [
            [
                'id' => 'room-bonaventure-standard',
                'name' => 'Standard Double Room',
                'size' => '28 m²',
                'capacity' => '2 Adults',
                'bed' => '1 Double Bed',
                'description' => 'Comfortable room overlooking the quiet rooftop garden paths. Perfect for getting some work done or taking a mid-day nap.',
                'slots' => [
                    [
                        'id' => 'slot-bonaventure-std-midday',
                        'check_in' => '11:00 AM',
                        'check_out' => '04:00 PM',
                        'hours' => '5h',
                        'price' => 99,
                        'original_price' => 190
                    ],
                    [
                        'id' => 'slot-bonaventure-std-full',
                        'check_in' => '09:00 AM',
                        'check_out' => '05:00 PM',
                        'hours' => '8h',
                        'price' => 119,
                        'original_price' => 220
                    ]
                ]
            ]
        ]
    ],
    'bisha-hotel-toronto' => [
        'id' => 'bisha-hotel-toronto',
        'name' => 'Bisha Hotel Toronto',
        'stars' => 5,
        'rating' => 4.8,
        'review_count' => 220,
        'city_id' => 'toronto',
        'neighborhood' => 'Entertainment District',
        'address' => '80 Blue Jays Way, Toronto, ON M5V 2G3',
        'lat' => 43.6453,
        'lng' => -79.3918,
        'description' => 'Rising 44 stories above the Entertainment District, Bisha is a luxury lifestyle hotel designed to provoke. Blending rock-and-roll attitude with high design, it features curated art, custom finishes, and a stunning infinity pool.',
        'images' => [
            'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80'
        ],
        'amenities' => ['wifi', 'pool', 'gym', 'restaurant', 'bar', 'spa'],
        'rooms' => [
            [
                'id' => 'room-bisha-nina',
                'name' => 'The Nina Suite',
                'size' => '45 m²',
                'capacity' => '2 Adults',
                'bed' => '1 King Bed',
                'description' => 'A beautifully appointed boutique suite with custom designed furniture, curated art pieces, and a stylish marble bathroom.',
                'slots' => [
                    [
                        'id' => 'slot-bisha-nina-day',
                        'check_in' => '10:00 AM',
                        'check_out' => '04:00 PM',
                        'hours' => '6h',
                        'price' => 229,
                        'original_price' => 450
                    ]
                ]
            ]
        ]
    ],
    'one-king-west' => [
        'id' => 'one-king-west',
        'name' => 'One King West Hotel & Residence',
        'stars' => 4,
        'rating' => 4.3,
        'review_count' => 712,
        'city_id' => 'toronto',
        'neighborhood' => 'Financial District',
        'address' => '1 King St West, Toronto, ON M5H 1A1',
        'lat' => 43.6493,
        'lng' => -79.3789,
        'description' => 'Housed in a landmark historic bank building built in 1914, One King West combines historic charm with modern comforts. Located directly at Yonge & King, it offers immediate subway access and is steps from the financial core.',
        'images' => [
            'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1611891405914-ee72668989a1?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1606046604972-77cc76aee944?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&q=80'
        ],
        'amenities' => ['wifi', 'gym', 'restaurant', 'bar', 'parking'],
        'rooms' => [
            [
                'id' => 'room-okw-tower',
                'name' => 'Tower Deluxe Suite',
                'size' => '35 m²',
                'capacity' => '2 Adults',
                'bed' => '1 Queen Bed',
                'description' => 'Features stunning views of the city skyline or lake, complete with a kitchenette, working area, and elegant modern finishes.',
                'slots' => [
                    [
                        'id' => 'slot-okw-tower-morning',
                        'check_in' => '09:00 AM',
                        'check_out' => '03:00 PM',
                        'hours' => '6h',
                        'price' => 125,
                        'original_price' => 240
                    ],
                    [
                        'id' => 'slot-okw-tower-afternoon',
                        'check_in' => '12:00 PM',
                        'check_out' => '06:00 PM',
                        'hours' => '6h',
                        'price' => 135,
                        'original_price' => 260
                    ]
                ]
            ]
        ]
    ],
    'l-hermitage-vancouver' => [
        'id' => 'l-hermitage-vancouver',
        'name' => 'L\'Hermitage Hotel Vancouver',
        'stars' => 4,
        'rating' => 4.8,
        'review_count' => 195,
        'city_id' => 'vancouver',
        'neighborhood' => 'Downtown Vancouver',
        'address' => '788 Richards St, Vancouver, BC V6B 3A8',
        'lat' => 49.2801,
        'lng' => -123.1165,
        'description' => 'A boutique luxury hotel in downtown Vancouver. Voted one of the top hotels in Canada, L\'Hermitage offers an outdoor heated salt-water pool, a beautiful garden terrace, and personal concierge services.',
        'images' => [
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?auto=format&fit=crop&w=800&q=80'
        ],
        'amenities' => ['wifi', 'pool', 'gym', 'bar', 'parking'],
        'rooms' => [
            [
                'id' => 'room-lhermitage-boutique',
                'name' => 'Boutique King Room',
                'size' => '30 m²',
                'capacity' => '2 Adults',
                'bed' => '1 King Bed',
                'description' => 'Features stylish design, high-end Italian linens, flat-screen TV, dynamic work space and premium bathrobes.',
                'slots' => [
                    [
                        'id' => 'slot-lhermitage-morning',
                        'check_in' => '09:00 AM',
                        'check_out' => '02:00 PM',
                        'hours' => '5h',
                        'price' => 139,
                        'original_price' => 270
                    ],
                    [
                        'id' => 'slot-lhermitage-day',
                        'check_in' => '10:00 AM',
                        'check_out' => '05:00 PM',
                        'hours' => '7h',
                        'price' => 159,
                        'original_price' => 310
                    ]
                ]
            ]
        ]
    ]
];

// 3. User Reviews
$REVIEWS = [
    [
        'name' => 'Sarah M.',
        'location' => 'Montreal, QC',
        'rating' => 5,
        'comment' => 'Wonderful experience at the Sofitel! The room was spotless, check-in took 2 minutes, and we enjoyed the pool for a perfect mid-day break.',
        'date' => 'May 2026'
    ],
    [
        'name' => 'James L.',
        'location' => 'Toronto, ON',
        'rating' => 5,
        'comment' => 'Used Dayuse to book a quiet room for remote work between flights. Strong Wi-Fi, helpful staff, and paid half the nightly price!',
        'date' => 'June 2026'
    ],
    [
        'name' => 'Elena R.',
        'location' => 'Vancouver, BC',
        'rating' => 4,
        'comment' => 'Great value. Free cancellation is a lifesaver because my meetings got rescheduled. Very smooth check-in process.',
        'date' => 'April 2026'
    ]
];

// 4. FAQ Content
$FAQS = [
    [
        'question' => 'How does booking a hotel for the day work?',
        'answer' => 'Dayuse allows you to book a hotel room for a few hours during the day. You select your hotel, choose a check-in/check-out slot that fits your schedule, and book. You get access to the room and all hotel amenities (pool, gym, spa, bar) during the slot hours.'
    ],
    [
        'question' => 'Do I need a credit card to book?',
        'answer' => 'No credit card is required for most bookings! You book online instantly and pay directly at the hotel when you check in. Cancellation is also 100% free up to the last minute.'
    ],
    [
        'question' => 'Can I use the hotel amenities like the pool or spa?',
        'answer' => 'Yes! When booking a day room through Dayuse, you have full access to all the open hotel amenities, including fitness centers, swimming pools, restaurants, business centers, and spas, unless otherwise noted in the hotel description.'
    ],
    [
        'question' => 'Is my booking discreet?',
        'answer' => 'Absolutely. Your booking is handled with full confidentiality. You only present your ID at the front desk when checking in, just like a standard overnight stay.'
    ]
];

// Helper to filter hotels by city or parameters
function searchHotels($cityId = '', $minPrice = 0, $maxPrice = 999, $amenities = [], $hours = []) {
    global $HOTELS;
    $results = [];

    foreach ($HOTELS as $id => $hotel) {
        // City Filter
        if (!empty($cityId) && $hotel['city_id'] !== $cityId) {
            continue;
        }

        // Amenities Filter
        if (!empty($amenities)) {
            $hasAll = true;
            foreach ($amenities as $amenity) {
                if (!in_array($amenity, $hotel['amenities'])) {
                    $hasAll = false;
                    break;
                }
            }
            if (!$hasAll) continue;
        }

        // Check slots for price range & hours
        $matchingRooms = [];
        $hasMatchingSlot = false;
        
        foreach ($hotel['rooms'] as $room) {
            $matchingSlots = [];
            foreach ($room['slots'] as $slot) {
                // Price filter
                if ($slot['price'] < $minPrice || $slot['price'] > $maxPrice) {
                    continue;
                }
                
                // Duration filter
                if (!empty($hours)) {
                    $matchHour = false;
                    foreach ($hours as $h) {
                        if (strpos($slot['hours'], $h) !== false) {
                            $matchHour = true;
                            break;
                        }
                    }
                    if (!$matchHour) continue;
                }

                $matchingSlots[] = $slot;
                $hasMatchingSlot = true;
            }
            
            if (!empty($matchingSlots)) {
                $roomCopy = $room;
                $roomCopy['slots'] = $matchingSlots;
                $matchingRooms[] = $roomCopy;
            }
        }

        if ($hasMatchingSlot) {
            $hotelCopy = $hotel;
            $hotelCopy['rooms'] = $matchingRooms;
            
            // Set dynamic min price for listing display
            $prices = [];
            foreach ($matchingRooms as $r) {
                foreach ($r['slots'] as $s) {
                    $prices[] = $s['price'];
                }
            }
            $hotelCopy['min_price'] = min($prices);
            
            $results[$id] = $hotelCopy;
        }
    }

    return $results;
}

// Find a single hotel by id
function getHotelById($id) {
    global $HOTELS;
    return isset($HOTELS[$id]) ? $HOTELS[$id] : null;
}

// Find a room/slot details
function getSlotDetails($hotelId, $roomId, $slotId) {
    $hotel = getHotelById($hotelId);
    if (!$hotel) return null;
    
    foreach ($hotel['rooms'] as $room) {
        if ($room['id'] === $roomId) {
            foreach ($room['slots'] as $slot) {
                if ($slot['id'] === $slotId) {
                    return [
                        'hotel' => $hotel,
                        'room' => $room,
                        'slot' => $slot
                    ];
                }
            }
        }
    }
    return null;
}
