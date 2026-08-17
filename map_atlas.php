<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Dogra Atlas V2.0 | Advanced Navigation</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Faustina:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-maroon: #4a0404;
            --antique-gold: #d4af37;
            --bright-gold: #b8860b;
            --ivory: #fdfbf7;
            --pure-white: #ffffff;
            --text-dark: #222222;
        }

        body, html { margin: 0; padding: 0; height: 100%; font-family: 'Faustina', serif; background: var(--ivory); overflow: hidden; }
        
        .main-wrapper { display: flex; width: 100%; height: 100vh; position: relative; }
        #map { flex: 1; height: 100vh; z-index: 1; }

        /* Header Overlay Styles */
        .map-header {
            position: absolute; top: 15px; left: 35%; transform: translateX(-50%);
            z-index: 1000; background: rgba(74, 4, 4, 0.96); color: var(--antique-gold);
            padding: 12px 30px; border: 2px dashed var(--antique-gold); border-radius: 4px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.6); text-align: center; backdrop-filter: blur(6px);
            min-width: 320px;
        }
        .stats-bar { display: flex; gap: 20px; font-size: 0.8rem; color: #eee; margin-top: 6px; justify-content: center; border-top: 1px dashed var(--bright-gold); padding-top: 6px;}

        /* Filter Interface */
        .filter-container {
            position: absolute; top: 105px; left: 20px; z-index: 1000;
            display: flex; gap: 8px; background: rgba(253, 251, 247, 0.95); padding: 10px;
            border: 2px solid var(--antique-gold); box-shadow: 0 6px 18px rgba(0,0,0,0.25);
            border-radius: 4px;
        }
        .filter-btn {
            background: var(--royal-maroon); color: var(--antique-gold); border: 1px solid var(--antique-gold);
            padding: 6px 16px; font-family: 'Cinzel', serif; font-size: 0.75rem; cursor: pointer; transition: all 0.3s;
            letter-spacing: 0.5px;
        }
        .filter-btn:hover, .filter-btn.active { background: var(--antique-gold); color: var(--royal-maroon); font-weight: bold; }

        /* Right Sidebar Info Panel */
        .side-info-panel {
            width: 340px; background: var(--ivory); border-left: 4px double var(--antique-gold);
            z-index: 5; display: flex; flex-direction: column; padding: 25px 20px;
            box-shadow: -8px 0 30px rgba(0,0,0,0.35); box-sizing: border-box; overflow-y: auto;
        }
        .panel-title { font-family: 'Cinzel', serif; color: var(--royal-maroon); border-bottom: 2px solid var(--antique-gold); padding-bottom: 8px; margin-top: 0; font-size: 1.4rem; letter-spacing: 1px; }
        .panel-img { width: 100%; height: 180px; object-fit: cover; border: 2px solid var(--antique-gold); margin-bottom: 15px; display: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }

        /* Legend Component Box */
        .legend-box {
            position: absolute; bottom: 30px; left: 20px; z-index: 1000;
            background: rgba(253, 251, 247, 0.96); border: 2px solid var(--antique-gold);
            padding: 12px 16px; font-size: 0.85rem; width: 180px; box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            border-radius: 4px;
        }
        .legend-item { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; font-weight: 600; color: var(--text-dark); }
        .music-control-btn {
            background: var(--royal-maroon); color: var(--antique-gold); border: 1px solid var(--antique-gold);
            width: 100%; padding: 8px; font-family: 'Cinzel', serif; font-size: 0.75rem; cursor: pointer; margin-top: 10px;
            transition: 0.2s ease;
        }

        /* Leaflet Overwrites */
        .leaflet-control-geocoder { border: 2px solid var(--antique-gold) !important; margin-top: 170px !important; margin-left: 20px !important;}
        .leaflet-routing-container { display: none !important; }
        
        .leaflet-popup-content-wrapper { background: var(--ivory); border: 2px solid var(--antique-gold); border-radius: 0; padding: 0; overflow: hidden; }
        .leaflet-popup-content { margin: 0 !important; width: 250px !important; }
        .royal-popup { max-width: 250px; }
        .popup-banner { width: 100%; height: 120px; object-fit: cover; border-bottom: 2px solid var(--antique-gold); }
        .popup-details { padding: 12px; }
        .popup-details h3 { font-family: 'Cinzel', serif; color: var(--royal-maroon); margin: 0 0 8px 0; font-size: 1.1rem; border-bottom: 1px dashed var(--antique-gold); padding-bottom: 4px;}
        .popup-details p { margin: 5px 0; font-size: 0.85rem; color: #333; }
        
        .popup-actions { display: flex; gap: 6px; margin-top: 12px; }
        .btn-p-route { background: var(--royal-maroon); color: var(--antique-gold); border: 1px solid var(--antique-gold); padding: 8px; font-family: 'Cinzel', serif; font-size: 0.7rem; cursor: pointer; flex: 1; text-transform: uppercase;}
        .btn-p-explore { background: var(--antique-gold); color: var(--royal-maroon); border: 1px solid var(--royal-maroon); padding: 8px; font-family: 'Cinzel', serif; font-size: 0.7rem; cursor: pointer; flex: 1; font-weight: bold; text-align: center; text-decoration: none; text-transform: uppercase;}

        /* Animated Marker */
        .royal-fort-marker {
            background: var(--royal-maroon); border: 2px solid var(--antique-gold);
            border-radius: 50% 50% 0 50%; transform: rotate(-45deg);
            width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
            animation: pulseMarker 2.2s infinite ease-in-out;
        }
        .royal-fort-marker span { transform: rotate(45deg); font-size: 15px; }

        @keyframes pulseMarker {
            0% { transform: rotate(-45deg) scale(1); box-shadow: 0 0 0 0 rgba(74, 4, 4, 0.8); }
            50% { transform: rotate(-45deg) scale(1.18); box-shadow: 0 0 0 12px rgba(74, 4, 4, 0); }
            100% { transform: rotate(-45deg) scale(1); box-shadow: 0 0 0 0 rgba(74, 4, 4, 0); }
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <div id="map">
        <div class="map-header">
            <h2 style="margin:0; font-size: 1.3rem; font-family:'Cinzel'; letter-spacing: 2px;">Imperial Dogra Atlas v2.0</h2>
            <div class="stats-bar">
                <span>🏰 10 Districts Mapped</span>
                <span>🛕 35 Heritage Points</span>
                <span>👑 180 Yrs Sovereignty</span>
            </div>
        </div>

        <div class="filter-container">
            <button class="filter-btn active" onclick="filterMap('all')">All Sites</button>
            <button class="filter-btn" onclick="filterMap('fort')">Forts</button>
            <button class="filter-btn" onclick="filterMap('temple')">Temples</button>
            <button class="filter-btn" onclick="filterMap('palace')">Palaces</button>
        </div>

        <div class="legend-box">
            <div style="font-family:'Cinzel'; color:var(--royal-maroon); font-weight:bold; margin-bottom:8px; font-size:0.8rem; border-bottom:1px solid #ddd; padding-bottom:2px;">Atlas Key</div>
            <div class="legend-item"><span>🏰</span> Heritage Center</div>
            <div class="legend-item"><span style="color:#007bff; font-size: 1.1rem;">🔵</span> Live User GPS</div>
            <div class="legend-item"><span style="display:inline-block; width:14px; height:14px; border:2px dashed var(--antique-gold); background:rgba(212,175,55,0.15);"></span> District Border</div>
            
            <audio id="bg-folk-music" loop src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"></audio>
            <button class="music-control-btn" onclick="toggleFolkMusic()">🎵 Play Dogri Folk</button>
        </div>
    </div>

    <div class="side-info-panel" id="panel-dashboard">
        <h3 class="panel-title" id="p-title">Jammu Division Dashboard</h3>
        <img src="" class="panel-img" id="p-img" alt="Monument">
        <div id="p-content">
            <p style="font-style: italic; line-height: 1.5; color:#555; font-size: 0.95rem;">Select any historical district marker or hover across the border lines within the Duggar domain to access geographical telemetry, traditional royal architectures, and local culinary specialities in real-time.</p>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
    // 1. Initialize Map
    var googleSat = L.tileLayer('https://mt1.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
        maxZoom: 20, attribution: 'Google Imagery | Dogra Project'
    });
    var osmStreets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');

    var map = L.map('map', { center: [33.0000, 75.0000], zoom: 8, layers: [googleSat] });
    L.control.layers({"Satellite View": googleSat, "Street View": osmStreets}, null, {position: 'bottomright'}).addTo(map);
    L.Control.geocoder({ defaultMarkGeocode: true, placeholder: "Search local centers..." }).addTo(map);

    var userLatLng = null, routingControl = null, userMarker = null, allMarkers = [];
    var royalIcon = L.divIcon({ className: 'custom-div-icon', html: "<div class='royal-fort-marker'><span>🏰</span></div>", iconSize: [32, 32], iconAnchor: [16, 32], popupAnchor: [0, -32] });

    // 2. District Boundaries Telemetry
    var districtBoundaries = [
        {"name": "Jammu District Area", "coords": [[32.60, 74.60], [32.85, 74.55], [32.95, 74.85], [32.75, 75.05], [32.60, 74.60]]},
        {"name": "Samba District Area", "coords": [[32.45, 75.00], [32.65, 74.95], [32.70, 75.20], [32.50, 75.25], [32.45, 75.00]]},
        {"name": "Kathua District Area", "coords": [[32.30, 75.35], [32.60, 75.30], [32.70, 75.75], [32.35, 75.85], [32.30, 75.35]]},
        {"name": "Udhampur District Area", "coords": [[32.80, 75.00], [33.05, 75.05], [33.15, 75.40], [32.90, 75.45], [32.80, 75.00]]},
        {"name": "Reasi District Area", "coords": [[32.95, 74.70], [33.25, 74.65], [33.30, 74.95], [33.00, 74.95], [32.95, 74.70]]},
        {"name": "Ramban District Area", "coords": [[33.15, 75.05], [33.40, 75.00], [33.45, 75.35], [33.20, 75.35], [33.15, 75.05]]},
        {"name": "Doda District Area", "coords": [[33.00, 75.40], [33.30, 75.35], [33.35, 75.80], [33.05, 75.90], [33.00, 75.40]]},
        {"name": "Kishtwar District Area", "coords": [[33.20, 75.75], [33.70, 75.60], [33.90, 76.20], [33.25, 76.25], [33.20, 75.75]]},
        {"name": "Rajouri District Area", "coords": [[33.10, 74.20], [33.50, 74.15], [33.55, 74.50], [33.15, 74.60], [33.10, 74.20]]},
        {"name": "Poonch District Area", "coords": [[33.50, 73.95], [33.90, 74.00], [33.90, 74.40], [33.60, 74.35], [33.50, 73.95]]}
    ];

    districtBoundaries.forEach(function(polygonData) {
        var poly = L.polygon(polygonData.coords, { color: 'var(--antique-gold)', fillColor: 'var(--antique-gold)', fillOpacity: 0.1, weight: 2, dashArray: '5, 5' }).addTo(map);
        poly.on('mouseover', function() { this.setStyle({ color: '#ffffff', fillColor: 'var(--royal-maroon)', fillOpacity: 0.35, weight: 4 }); });
        poly.on('mouseout', function() { this.setStyle({ color: 'var(--antique-gold)', fillColor: 'var(--antique-gold)', fillOpacity: 0.1, weight: 2 }); });
        poly.on('click', function() {
            document.getElementById('p-title').innerText = polygonData.name;
            document.getElementById('p-img').style.display = 'none';
            document.getElementById('p-content').innerHTML = `<p>Aapne <b>${polygonData.name}</b> select ki hai. Detailed variables load karne ke liye gold marker standard icon par click karein.</p>`;
            map.fitBounds(this.getBounds());
        });
    });

    // 3. GPS Tracking
    map.locate({setView: false, watch: true});
    map.on('locationfound', function(e) {
        userLatLng = e.latlng;
        if (userMarker) { userMarker.setLatLng(e.latlng); } 
        else {
            userMarker = L.marker(e.latlng, {icon: L.divIcon({ className: 'user-marker-custom', html: '<div style="background:#007bff; border:2px solid #fff; width:16px; height:16px; border-radius:50%; box-shadow:0 0 14px #007bff;"></div>', iconSize: [16, 16] })}).addTo(map).bindPopup("<b>Live GPS Location</b>");
        }
    });

    function toggleFolkMusic() {
        var audio = document.getElementById('bg-folk-music');
        if(audio.paused) { audio.play(); event.target.innerText = "⏸️ Pause Audio"; } 
        else { audio.pause(); event.target.innerText = "🎵 Play Dogri Folk"; }
    }

    function executeSidePanelUpdate(dName, palaceInfo, culinaryInfo, typeLabel, imageryPath) {
        document.getElementById('p-title').innerText = dName + " Details";
        var img = document.getElementById('p-img');
        if(imageryPath) { img.src = imageryPath; img.style.display = 'block'; } else { img.style.display = 'none'; }
        document.getElementById('p-content').innerHTML = `<p><b>👑 Palace:</b> ${palaceInfo}</p><p><b>🥘 Food:</b> ${culinaryInfo}</p><p><b>🏷️ Type:</b> <span style="color:var(--bright-gold); font-weight:bold;">${typeLabel}</span></p>`;
    }

    // 4. Dynamic PHP Server Injection Loop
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
        $targetPage = "districts/" . strtolower($name) . ".php";

        $popupTemplate = "<div class='royal-popup'><img src='$img' class='popup-banner'><div class='popup-details'><h3>$name</h3><p>🏰 $mahal</p><div class='popup-actions'><button class='btn-p-route' onclick='generateShortestRoute($lat, \"$name\", $lng)'>Route</button><a href='$targetPage' class='btn-p-explore'>Explore</a></div></div></div>";
        
        echo "
        var mkr = L.marker([$lat, $lng], {icon: royalIcon}).addTo(map).bindPopup(`$popupTemplate`);
        mkr.category = '$category';
        mkr.on('click', function() { executeSidePanelUpdate('$name', '$mahal', '$food', '$category', '$img'); });
        allMarkers.push(mkr);
        ";
    }
    ?>

    function filterMap(cat) {
        allMarkers.forEach(m => { if(cat === 'all' || m.category === cat) { map.addLayer(m); } else { map.removeLayer(m); } });
    }

    function generateShortestRoute(tLat, name, tLng) {
        if (!userLatLng) { alert("GPS coordinates missing!"); return; }
        if (routingControl) { map.removeControl(routingControl); }
        routingControl = L.Routing.control({
            waypoints: [L.latLng(userLatLng.lat, userLatLng.lng), L.latLng(tLat, tLng)],
            router: L.Routing.osrmv1({ serviceUrl: 'https://router.project-osrm.org/route/v1' }),
            lineOptions: { styles: [{color: '#4a0404', weight: 6}] }, createMarker: function() { return null; }
        }).addTo(map);
        map.closePopup();
    }
</script>
</body>
</html>