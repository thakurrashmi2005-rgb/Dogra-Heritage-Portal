<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Dogra Atlas V3.0 | Premium GIS Portal</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;900&family=Faustina:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-maroon: #4a0404;
            --antique-gold: #d4af37;
            --bright-gold: #b8860b;
            --ivory: #fdfbf7;
            --pure-white: #ffffff;
            --text-dark: #222222;
            --shadow-premium: 0 10px 30px rgba(0, 0, 0, 0.4);
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body, html { 
            margin: 0; padding: 0; 
            width: 100%; height: 100%; 
            font-family: 'Faustina', serif; 
            background: var(--ivory); 
            overflow: hidden; 
        }
        
        .main-wrapper { 
            display: flex; 
            width: 100%; height: 100vh; 
            position: relative; 
        }

        #map { 
            flex: 1; 
            height: 100vh; 
            position: relative;
            background: #aad3df;
        }

        /* Premium Top Control Center */
        .control-center-header {
            position: absolute; 
            top: 20px; left: 50%; 
            transform: translateX(-50%);
            z-index: 1000; 
            background: rgba(74, 4, 4, 0.97); 
            color: var(--antique-gold);
            padding: 15px 30px; 
            border: 2px dashed var(--antique-gold); 
            border-radius: 4px;
            box-shadow: var(--shadow-premium); 
            text-align: center; 
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            min-width: 440px;
        }

        /* Search & Dropdown Navigation Group */
        .nav-group {
            display: flex;
            gap: 10px;
            width: 100%;
        }

        .search-container {
            position: relative;
            flex: 1;
        }

        .search-box {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--antique-gold);
            color: var(--ivory);
            padding: 6px 12px;
            font-family: 'Faustina', serif;
            font-size: 0.9rem;
            border-radius: 3px;
            box-sizing: border-box;
            outline: none;
        }
        .search-box::placeholder { color: #ccc; }

        .search-suggestions {
            position: absolute;
            top: 100%; left: 0; right: 0;
            background: var(--royal-maroon);
            border: 1px solid var(--antique-gold);
            border-top: none;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1010;
            border-radius: 0 0 4px 4px;
            display: none;
            text-align: left;
        }

        .suggestion-item {
            padding: 8px 12px;
            color: var(--ivory);
            cursor: pointer;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            font-size: 0.85rem;
        }
        .suggestion-item:hover {
            background: var(--antique-gold);
            color: var(--royal-maroon);
        }

        .district-selector {
            background: var(--royal-maroon);
            color: var(--antique-gold);
            border: 1px solid var(--antique-gold);
            padding: 6px 12px;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            border-radius: 3px;
            outline: none;
            cursor: pointer;
            width: 180px;
        }

        .stats-bar { 
            display: flex; gap: 20px; 
            font-size: 0.8rem; color: #f4eae1; 
            justify-content: center; 
            border-top: 1px dashed var(--bright-gold); 
            padding-top: 6px;
            width: 100%;
            font-family: 'Cinzel', serif;
            letter-spacing: 0.5px;
        }

        /* Filter Panel (Left Float) */
        .filter-container {
            position: absolute; 
            top: 25px; left: 20px; 
            z-index: 1000;
            display: flex; flex-direction: column; gap: 8px; 
            background: rgba(74, 4, 4, 0.95); 
            padding: 16px 14px;
            border: 2px solid var(--antique-gold); 
            box-shadow: var(--shadow-premium);
            border-radius: 4px;
            width: 190px;
        }

        .filter-section-title {
            font-family: 'Cinzel', serif;
            color: var(--antique-gold);
            font-size: 0.75rem;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid var(--antique-gold);
            padding-bottom: 4px;
            margin: 8px 0 4px 0;
            letter-spacing: 1px;
        }

        .filter-btn {
            background: transparent; 
            color: var(--antique-gold); 
            border: 1px solid var(--antique-gold);
            padding: 7px 12px; 
            font-family: 'Cinzel', serif; 
            font-size: 0.7rem; 
            cursor: pointer; 
            transition: var(--transition-smooth);
            border-radius: 2px;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .filter-btn:hover, .filter-btn.active { 
            background: var(--antique-gold); 
            color: var(--royal-maroon); 
            font-weight: bold; 
        }

        /* Modern Slide-In Floating Info Card */
        .slide-info-card {
            position: absolute;
            top: 25px;
            right: -420px; /* Hidden offscreen initially */
            width: 380px;
            max-height: calc(100vh - 50px);
            background: rgba(253, 251, 247, 0.98);
            border: 2px solid var(--antique-gold);
            border-radius: 6px;
            box-shadow: var(--shadow-premium);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: var(--transition-smooth);
            overflow: hidden;
        }

        .slide-info-card.active {
            right: 25px; /* Slide inward */
        }

        .card-header {
            background: var(--royal-maroon);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--antique-gold);
        }

        .panel-title { 
            font-family: 'Cinzel', serif; 
            color: var(--antique-gold); 
            margin: 0;
            font-size: 1.25rem; 
            letter-spacing: 1px; 
        }

        .close-card-btn {
            background: transparent;
            border: none;
            color: var(--antique-gold);
            font-size: 1.5rem;
            cursor: pointer;
            outline: none;
            line-height: 1;
        }

        .card-body {
            padding: 20px;
            overflow-y: auto;
            box-sizing: border-box;
        }

        .panel-img { 
            width: 100%; 
            height: 190px; 
            object-fit: cover; 
            border: 2px solid var(--antique-gold); 
            margin-bottom: 15px; 
            display: none; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15); 
        }

        /* Weather Badge Widget */
        .weather-badge {
            background: #f0e6d2;
            border: 1px solid var(--bright-gold);
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 15px;
            display: none;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--royal-maroon);
        }

        /* Map Legend Panel */
        .legend-box {
            position: absolute; 
            bottom: 30px; left: 20px; 
            z-index: 1000;
            background: rgba(253, 251, 247, 0.98); 
            border: 2px solid var(--antique-gold);
            padding: 12px 16px; font-size: 0.85rem; 
            width: 195px; box-shadow: var(--shadow-premium);
            border-radius: 4px;
        }
        .legend-item { 
            display: flex; align-items: center; gap: 12px; 
            margin-bottom: 8px; font-weight: 600; color: var(--text-dark); 
        }

        .music-control-btn {
            background: var(--royal-maroon); color: var(--antique-gold); 
            border: 1px solid var(--antique-gold);
            width: 100%; padding: 8px; 
            font-family: 'Cinzel', serif; font-size: 0.75rem; 
            cursor: pointer; margin-top: 10px;
            transition: var(--transition-smooth); font-weight: bold;
        }
        .music-control-btn:hover { background: var(--antique-gold); color: var(--royal-maroon); }

        /* Reset Floating Controller */
        .reset-map-btn {
            position: absolute;
            bottom: 30px; left: 240px;
            z-index: 1000;
            background: var(--royal-maroon);
            color: var(--antique-gold);
            border: 2px solid var(--antique-gold);
            padding: 10px 18px;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: var(--shadow-premium);
            border-radius: 4px;
            display: none;
            transition: var(--transition-smooth);
        }
        .reset-map-btn:hover { background: var(--antique-gold); color: var(--royal-maroon); }

        /* Custom Elegant Marker */
        .royal-svg-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bounceMarker 2s infinite ease-in-out;
        }
        .royal-svg-marker svg {
            filter: drop-shadow(0px 5px 5px rgba(0,0,0,0.4));
        }

        @keyframes bounceMarker {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* Permanent District Text Label Styling */
        .district-text-label {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            font-family: 'Cinzel', serif;
            font-weight: 900;
            font-size: 11px;
            color: #4a0404;
            text-shadow: -1px -1px 0 #fdfbf7, 1px -1px 0 #fdfbf7, -1px 1px 0 #fdfbf7, 1px 1px 0 #fdfbf7, 0 2px 4px rgba(0,0,0,0.5);
            letter-spacing: 2px;
            text-transform: uppercase;
            text-align: center;
            pointer-events: none !important;
        }

        /* Leaflet Controls & Popups Custom Overlay */
        .leaflet-popup-content-wrapper { 
            background: var(--ivory); border: 2px solid var(--antique-gold); 
            border-radius: 0; padding: 0; overflow: hidden; 
            box-shadow: var(--shadow-premium);
        }
        .leaflet-popup-content { margin: 0 !important; width: 260px !important; }
        .popup-banner { width: 100%; height: 135px; object-fit: cover; border-bottom: 2px solid var(--antique-gold); }
        .popup-details { padding: 12px; }
        .popup-details h3 { 
            font-family: 'Cinzel', serif; color: var(--royal-maroon); 
            margin: 0 0 8px 0; font-size: 1.1rem; 
            border-bottom: 1px dashed var(--antique-gold); padding-bottom: 4px;
        }
        .popup-details p { margin: 5px 0; font-size: 0.85rem; color: #333; }
        .popup-actions { display: flex; gap: 6px; margin-top: 12px; }
        
        .btn-p-route, .btn-p-explore { 
            padding: 8px; font-family: 'Cinzel', serif; font-size: 0.7rem; 
            cursor: pointer; flex: 1; font-weight: bold; text-align: center;
            text-transform: uppercase; border: 1px solid var(--antique-gold);
        }
        .btn-p-route { background: var(--royal-maroon); color: var(--antique-gold); }
        .btn-p-route:hover { background: var(--antique-gold); color: var(--royal-maroon); }
        .btn-p-explore { background: var(--antique-gold); color: var(--royal-maroon); text-decoration: none; }
        .btn-p-explore:hover { background: var(--royal-maroon); color: var(--antique-gold); }
    </style>
</head>
<body>

<div class="main-wrapper">
    <div id="map"></div>

    <div class="control-center-header">
        <h2 style="margin:0; font-size: 1.25rem; font-family:'Cinzel'; letter-spacing: 2px;">Imperial Dogra Atlas v3.0</h2>
        
        <div class="nav-group">
            <div class="search-container">
                <input type="text" class="search-box" id="atlas-search" placeholder="Search heritage landmarks..." oninput="triggerSearchAutocomplete(this.value)">
                <div class="search-suggestions" id="search-results"></div>
            </div>
            
            <select class="district-selector" id="quick-district-select" onchange="jumpToDistrict(this.value)">
                <option value="">🔮 Quick Zoom...</option>
                <option value="Jammu">Jammu District</option>
                <option value="Samba">Samba District</option>
                <option value="Kathua">Kathua District</option>
                <option value="Udhampur">Udhampur District</option>
                <option value="Reasi">Reasi District</option>
                <option value="Ramban">Ramban District</option>
                <option value="Doda">Doda District</option>
                <option value="Kishtwar">Kishtwar District</option>
                <option value="Rajouri">Rajouri District</option>
                <option value="Poonch">Poonch District</option>
            </select>
        </div>

        <div class="stats-bar">
            <span>🛡️ 10 Districts</span>
            <span>📍 35 Monuments</span>
            <span>⏳ Dogra Dynasty Era</span>
        </div>
    </div>

    <div class="filter-container">
        <div class="filter-section-title">Architectures</div>
        <button class="filter-btn active" id="btn-all" onclick="filterMap('all')">📍 All Sites <span>✓</span></button>
        <button class="filter-btn" id="btn-fort" onclick="filterMap('fort')">🏰 Forts <span></span></button>
        <button class="filter-btn" id="btn-temple" onclick="filterMap('temple')">🛕 Temples <span></span></button>
        <button class="filter-btn" id="btn-palace" onclick="filterMap('palace')">🏛️ Palaces <span></span></button>

        <div class="filter-section-title">Culinary Tracks</div>
        <button class="filter-btn" id="btn-culinary" onclick="filterCulinary()">🥘 Dogra Food Trails <span></span></button>

        <div class="filter-section-title">Historic Eras</div>
        <button class="filter-btn" id="btn-era-gulab" onclick="filterByEra('gulab')">👑 Maharaja Gulab <span></span></button>
        <button class="filter-btn" id="btn-era-hari" onclick="filterByEra('hari')">👑 Maharaja Hari <span></span></button>
    </div>

    <button class="reset-map-btn" id="btn-reset-map" onclick="resetEntireMap()">🔄 Reset View</button>

    <div class="legend-box">
        <div style="font-family:'Cinzel'; color:var(--royal-maroon); font-weight:bold; margin-bottom:8px; font-size:0.8rem; border-bottom:1px solid #ddd; padding-bottom:2px;">Atlas Key</div>
        <div class="legend-item">
            <svg width="20" height="20" viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 19 12 28 12 28C12 28 22 19 22 12C22 6.48 17.52 2 12 2ZM12 16C9.79 16 8 14.21 8 12C8 9.79 9.79 8 12 8C14.21 8 16 9.79 16 12C16 14.21 14.21 16 12 16Z" fill="#4a0404" stroke="#d4af37" stroke-width="2"/>
            </svg>
            Heritage Site
        </div>
        <div class="legend-item"><span style="color:#007bff; font-size: 1.1rem; margin-left:2px;">🔵</span> GPS Location</div>
        <div class="legend-item"><span style="display:inline-block; width:16px; height:16px; border:2px dashed var(--antique-gold); background:rgba(212,175,55,0.15);"></span> State Boundary</div>
        
        <audio id="bg-folk-music" loop src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"></audio>
        <button class="music-control-btn" onclick="toggleFolkMusic()">🎵 Folk Music Player</button>
    </div>

    <div class="slide-info-card" id="slide-info-container">
        <div class="card-header">
            <h3 class="panel-title" id="p-title">Duggar Telemetry</h3>
            <button class="close-card-btn" onclick="closeSlideCard()">×</button>
        </div>
        <div class="card-body">
            <div class="weather-badge" id="weather-badge-info">
                <span id="weather-icon">☀️</span>
                <span id="weather-text">Loading Weather...</span>
            </div>
            
            <img src="" class="panel-img" id="p-img" alt="Dogra Heritage">
            <div id="p-content">
                <p style="font-style: italic; line-height: 1.6; color:#555; font-size: 0.95rem;">Select any historical district marker or hover across the boundary lines within the Duggar domain to access real-time geographical analytics, traditional cuisines, and royal monument configurations.</p>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
    // 1. Initializing Layers (including Premium Hybrid Satellite)
    var osmStreets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    });
    var googleSat = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        attribution: 'Map data ©2026 Google'
    });
    var vintageSepia = L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth/{z}/{x}/{y}{r}.png', {
        attribution: '© Stadia Maps'
    });
    var darkMap = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '© CartoDB'
    });

    var map = L.map('map', { 
        center: [33.0000, 75.0000], 
        zoom: 8.5, 
        layers: [osmStreets] 
    });

    L.control.layers({
        "📜 Standard Map": osmStreets, 
        "🛰️ Hybrid Satellite": googleSat,
        "🏺 Vintage Look": vintageSepia,
        "🌑 Midnight View": darkMap
    }, null, {position: 'bottomright'}).addTo(map);

    var userLatLng = null, routingControl = null, userMarker = null, allMarkers = [];
    var activePolygons = {};

    // Custom Golden SVG Pin icon
    var goldenPinIcon = L.divIcon({
        className: 'royal-svg-marker',
        html: `
        <svg width="34" height="42" viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C6.48 2 2 6.48 2 12C2 19 12 28 12 28C12 28 22 19 22 12C22 6.48 17.52 2 12 2ZM12 16C9.79 16 8 14.21 8 12C8 9.79 9.79 8 12 8C14.21 8 16 9.79 16 12C16 14.21 14.21 16 12 16Z" fill="#4a0404" stroke="#d4af37" stroke-width="2"/>
            <circle cx="12" cy="12" r="2" fill="#d4af37"/>
        </svg>`,
        iconSize: [34, 42],
        iconAnchor: [17, 42],
        popupAnchor: [0, -42]
    });

    // Helper to calculate visual centers of the custom bounds
    function getPolygonCenter(coords) {
        var latSum = 0, lngSum = 0, len = coords.length - 1; // last coord is copy of first
        for (var i = 0; i < len; i++) {
            latSum += coords[i][0];
            lngSum += coords[i][1];
        }
        return [latSum / len, lngSum / len];
    }

    // 2. District Boundaries & Labels mapping
    var districtBoundaries = [
        {"name": "Jammu", "coords": [[32.60, 74.60], [32.85, 74.55], [32.95, 74.85], [32.75, 75.05], [32.60, 74.60]]},
        {"name": "Samba", "coords": [[32.45, 75.00], [32.65, 74.95], [32.70, 75.20], [32.50, 75.25], [32.45, 75.00]]},
        {"name": "Kathua", "coords": [[32.30, 75.35], [32.60, 75.30], [32.70, 75.75], [32.35, 75.85], [32.30, 75.35]]},
        {"name": "Udhampur", "coords": [[32.80, 75.00], [33.05, 75.05], [33.15, 75.40], [32.90, 75.45], [32.80, 75.00]]},
        {"name": "Reasi", "coords": [[32.95, 74.70], [33.25, 74.65], [33.30, 74.95], [33.00, 74.95], [32.95, 74.70]]},
        {"name": "Ramban", "coords": [[33.15, 75.05], [33.40, 75.00], [33.45, 75.35], [33.20, 75.35], [33.15, 75.05]]},
        {"name": "Doda", "coords": [[33.00, 75.40], [33.30, 75.35], [33.35, 75.80], [33.05, 75.90], [33.00, 75.40]]},
        {"name": "Kishtwar", "coords": [[33.20, 75.75], [33.70, 75.60], [33.90, 76.20], [33.25, 76.25], [33.20, 75.75]]},
        {"name": "Rajouri", "coords": [[33.10, 74.20], [33.50, 74.15], [33.55, 74.50], [33.15, 74.60], [33.10, 74.20]]},
        {"name": "Poonch", "coords": [[33.50, 73.95], [33.90, 74.00], [33.90, 74.40], [33.60, 74.35], [33.50, 73.95]]}
    ];

    districtBoundaries.forEach(function(polygonData) {
        var poly = L.polygon(polygonData.coords, { 
            color: 'var(--antique-gold)', 
            fillColor: 'var(--antique-gold)', 
            fillOpacity: 0.06, 
            weight: 2, 
            dashArray: '5, 5' 
        }).addTo(map);

        activePolygons[polygonData.name] = poly;

        // Add Permanent Floating Label over Polygon Center
        var centerLatLng = getPolygonCenter(polygonData.coords);
        L.marker(centerLatLng, {
            icon: L.divIcon({
                className: 'district-text-label',
                html: polygonData.name,
                iconSize: [120, 20],
                iconAnchor: [60, 10]
            }),
            interactive: false
        }).addTo(map);

        poly.on('mouseover', function() { 
            this.setStyle({ color: '#ffffff', fillColor: 'var(--royal-maroon)', fillOpacity: 0.2, weight: 3 }); 
        });
        poly.on('mouseout', function() { 
            this.setStyle({ color: 'var(--antique-gold)', fillColor: 'var(--antique-gold)', fillOpacity: 0.06, weight: 2 }); 
        });
        poly.on('click', function() {
            openSlideCard();
            document.getElementById('p-title').innerText = polygonData.name + " District";
            document.getElementById('p-img').style.display = 'none';
            document.getElementById('weather-badge-info').style.display = 'none';
            document.getElementById('p-content').innerHTML = `
                <p style="font-size:1rem; line-height:1.6;">Welcome to the <b>${polygonData.name} District</b> domain portal. Select localized gold vector markers to dynamically render real-time weather, travel routes, and specialized historic landmarks.</p>
            `;
            map.fitBounds(this.getBounds());
            document.getElementById('quick-district-select').value = polygonData.name;
        });
    });

    // 3. User Geolocation Services
    map.locate({setView: false, watch: true});
    map.on('locationfound', function(e) {
        userLatLng = e.latlng;
        if (userMarker) { userMarker.setLatLng(e.latlng); } 
        else {
            userMarker = L.marker(e.latlng, {
                icon: L.divIcon({ 
                    className: 'user-marker-custom', 
                    html: '<div style="background:#007bff; border:2px solid #fff; width:16px; height:16px; border-radius:50%; box-shadow:0 0 15px #007bff;"></div>', 
                    iconSize: [16, 16] 
                })
            }).addTo(map).bindPopup("<b>Current Position GPS</b>");
        }
    });

    // 4. Slide-in Card Toggle Utilities
    function openSlideCard() {
        document.getElementById('slide-info-container').classList.add('active');
    }
    function closeSlideCard() {
        document.getElementById('slide-info-container').classList.remove('active');
    }

    function jumpToDistrict(districtName) {
        if(!districtName) return;
        var poly = activePolygons[districtName];
        if(poly) {
            map.fitBounds(poly.getBounds());
            openSlideCard();
            document.getElementById('p-title').innerText = districtName + " Region";
            document.getElementById('p-img').style.display = 'none';
            document.getElementById('weather-badge-info').style.display = 'none';
            document.getElementById('p-content').innerHTML = `
                <p style="font-size:1rem; line-height:1.6;">Map view centered on <b>${districtName} Region</b>. Explore ancient monuments and cultural culinary points of this historical sub-division.</p>
            `;
        }
    }

    // 5. Real-Time Climate Weather Fetch API
    function updateLiveWeather(lat, lon) {
        var badge = document.getElementById('weather-badge-info');
        var text = document.getElementById('weather-text');
        badge.style.display = 'flex';
        text.innerText = 'Syncing weather telemetry...';

        fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true`)
            .then(res => res.json())
            .then(data => {
                if (data.current_weather) {
                    var temp = data.current_weather.temperature;
                    var code = data.current_weather.weathercode;
                    var icon = '☀️';
                    if (code > 3) icon = '☁️';
                    if (code > 50) icon = '🌧️';
                    text.innerText = `Local Weather: ${temp}°C | Live`;
                    document.getElementById('weather-icon').innerText = icon;
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(() => {
                badge.style.display = 'none';
            });
    }

    function executeSidePanelUpdate(dName, palaceInfo, culinaryInfo, typeLabel, imageryPath, lat, lon) {
        openSlideCard();
        updateLiveWeather(lat, lon);
        
        document.getElementById('p-title').innerText = dName;
        var img = document.getElementById('p-img');
        if(imageryPath) { 
            img.src = imageryPath; 
            img.style.display = 'block'; 
        } else { 
            img.style.display = 'none'; 
        }
        
        document.getElementById('p-content').innerHTML = `
            <div style="margin: 15px 0; border-bottom: 1px dashed rgba(74, 4, 4, 0.15); padding-bottom: 8px;">
                <span style="display:inline-block; font-size:1rem; color:var(--royal-maroon); font-weight:700;">👑 ROYAL MONUMENT/FORT:</span>
                <p style="margin: 4px 0; font-size:0.95rem; color:#444;">${palaceInfo}</p>
            </div>
            <div style="margin: 15px 0; border-bottom: 1px dashed rgba(74, 4, 4, 0.15); padding-bottom: 8px;">
                <span style="display:inline-block; font-size:1rem; color:var(--royal-maroon); font-weight:700;">🥘 POPULAR CUISINE:</span>
                <p style="margin: 4px 0; font-size:0.95rem; color:#444;">${culinaryInfo}</p>
            </div>
            <div style="margin: 15px 0;">
                <span style="display:inline-block; font-size:1rem; color:var(--royal-maroon); font-weight:700;">🏷️ DOMAIN CATEGORY:</span>
                <p style="margin: 4px 0; font-size:0.95rem; color:var(--bright-gold); font-weight:bold; text-transform:uppercase;">${typeLabel}</p>
            </div>
        `;
    }

    // 6. Database Dynamic PHP Loop Injection & Autocomplete Data Initialization
    var autocompleteDatabase = [];

    <?php
    $sql = "SELECT * FROM heritage_map";
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
        $name = mysqli_real_escape_string($conn, $row['district_name']);
        $lat = (float)$row['latitude']; $lng = (float)$row['longitude'];
        $food = mysqli_real_escape_string($conn, $row['famous_food']);
        $mahal = mysqli_real_escape_string($conn, $row['royal_mahal']);
        $category = mysqli_real_escape_string($conn, $row['category']);
        $img = mysqli_real_escape_string($conn, $row['image_path']);
        
        $era = 'hari';
        if (stripos($mahal, 'Ramnagar') !== false || stripos($mahal, 'Jasrota') !== false) {
            $era = 'gulab';
        }
        
        $targetPage = "districts/" . strtolower($name) . ".php";

        $popupTemplate = "<div class='royal-popup'><img src='$img' class='popup-banner'><div class='popup-details'><h3>$name</h3><p>🏰 $mahal</p><div class='popup-actions'><button class='btn-p-route' onclick='generateShortestRoute($lat, \"$name\", $lng)'>Route</button><a href='$targetPage' class='btn-p-explore'>Explore</a></div></div></div>";
        
        echo "
        var mkr = L.marker([$lat, $lng], {icon: goldenPinIcon}).addTo(map).bindPopup(`$popupTemplate`);
        mkr.category = '$category';
        mkr.hasFood = '" . (!empty($food) ? 'yes' : 'no') . "';
        mkr.era = '$era';
        mkr.on('click', function() { executeSidePanelUpdate('$name', '$mahal', '$food', '$category', '$img', $lat, $lng); });
        allMarkers.push(mkr);

        autocompleteDatabase.push({
            name: '$mahal',
            district: '$name',
            lat: $lat,
            lng: $lng,
            markerRef: mkr
        });
        ";
    }
    ?>

    // 7. Auto-complete Search Logic
    function triggerSearchAutocomplete(query) {
        var container = document.getElementById('search-results');
        container.innerHTML = '';
        if(!query) {
            container.style.display = 'none';
            return;
        }

        var filtered = autocompleteDatabase.filter(item => 
            item.name.toLowerCase().includes(query.toLowerCase()) || 
            item.district.toLowerCase().includes(query.toLowerCase())
        );

        if(filtered.length > 0) {
            container.style.display = 'block';
            filtered.forEach(item => {
                var div = document.createElement('div');
                div.className = 'suggestion-item';
                div.innerText = `${item.name} (${item.district})`;
                div.onclick = function() {
                    map.setView([item.lat, item.lng], 12);
                    item.markerRef.openPopup();
                    item.markerRef.fire('click');
                    container.style.display = 'none';
                    document.getElementById('atlas-search').value = item.name;
                };
                container.appendChild(div);
            });
        } else {
            container.style.display = 'none';
        }
    }

    // Close autocomplete lists if clicking outside
    document.addEventListener('click', function (e) {
        if (e.target.id !== 'atlas-search') {
            document.getElementById('search-results').style.display = 'none';
        }
    });

    // 8. Filters Framework
    function filterMap(cat) {
        resetFilterButtons();
        document.getElementById('btn-' + cat).classList.add('active');
        document.getElementById('btn-' + cat).querySelector('span').innerText = "✓";

        allMarkers.forEach(m => { 
            if(cat === 'all' || m.category === cat) { 
                map.addLayer(m); 
            } else { 
                map.removeLayer(m); 
            } 
        });
    }

    function filterCulinary() {
        resetFilterButtons();
        document.getElementById('btn-culinary').classList.add('active');
        document.getElementById('btn-culinary').querySelector('span').innerText = "✓";

        allMarkers.forEach(m => {
            if(m.hasFood === 'yes') {
                map.addLayer(m);
            } else {
                map.removeLayer(m);
            }
        });
    }

    function filterByEra(eraName) {
        resetFilterButtons();
        document.getElementById('btn-era-' + eraName).classList.add('active');
        document.getElementById('btn-era-' + eraName).querySelector('span').innerText = "✓";

        allMarkers.forEach(m => {
            if(m.era === eraName) {
                map.addLayer(m);
            } else {
                map.removeLayer(m);
            }
        });
    }

    function resetFilterButtons() {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
            btn.querySelector('span').innerText = "";
        });
    }

    // 9. Routing Matrix Engine
    function generateShortestRoute(tLat, name, tLng) {
        if (!userLatLng) { 
            alert("No GPS connection detected. Please allow Location permissions in your browser configurations."); 
            return; 
        }
        if (routingControl) { map.removeControl(routingControl); }
        routingControl = L.Routing.control({
            waypoints: [L.latLng(userLatLng.lat, userLatLng.lng), L.latLng(tLat, tLng)],
            router: L.Routing.osrmv1({ serviceUrl: 'https://router.project-osrm.org/route/v1' }),
            lineOptions: { styles: [{color: '#4a0404', weight: 6, opacity: 0.85}] }, 
            createMarker: function() { return null; }
        }).addTo(map);
        map.closePopup();

        document.getElementById('btn-reset-map').style.display = 'block';
    }

    function resetEntireMap() {
        if (routingControl) { 
            map.removeControl(routingControl); 
            routingControl = null;
        }
        document.getElementById('btn-reset-map').style.display = 'none';
        map.setView([33.0000, 75.0000], 8.5);
        filterMap('all');
        closeSlideCard();
        document.getElementById('quick-district-select').value = "";
        document.getElementById('atlas-search').value = "";
    }

    function toggleFolkMusic() {
        var audio = document.getElementById('bg-folk-music');
        if(audio.paused) { 
            audio.play(); 
            event.target.innerText = "⏸️ Pause Audio"; 
        } else { 
            audio.pause(); 
            event.target.innerText = "🎵 Play Folk Music"; 
        }
    }
</script>
</body>
</html>