<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dogra Satellite Navigation | Professional Map</title>
    
    <!-- Leaflet & Routing Engine CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Faustina:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body, html { margin: 0; padding: 0; height: 100%; font-family: 'Faustina', serif; }
        #map { height: 100vh; width: 100%; }

        /* Professional Header Overlay */
        .map-header {
            position: absolute; top: 15px; left: 50%; transform: translateX(-50%);
            z-index: 1000; background: rgba(74, 4, 4, 0.9); color: #d4af37;
            padding: 10px 30px; border: 2px solid #b8860b; border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4); text-align: center;
        }

        /* Layer Switcher Styling */
        .leaflet-control-layers { border: 2px solid #b8860b !important; border-radius: 0 !important; }

        /* Popup Customization */
        .royal-popup { text-align: left; min-width: 200px; }
        .royal-popup h3 { font-family: 'Cinzel', serif; color: #4a0404; margin: 0; }
        .btn-route {
            background: #4a0404; color: white; border: none; padding: 8px 15px;
            width: 100%; margin-top: 10px; cursor: pointer; font-family: 'Cinzel';
        }
    </style>
</head>
<body>

<div class="map-header">
    <h2 style="margin:0; font-size: 1.2rem; font-family:'Cinzel'">Imperial Dogra Atlas</h2>
    <span id="location-status" style="font-size: 0.8rem;">📍 Finding your location...</span>
</div>

<div id="map"></div>

<!-- JS Libraries -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
    // 1. Initialize Layers (Satellite & Streets)
    var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}',{
        maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'], attribution: 'Google Satellite'
    });

    var osmStreets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'OpenStreetMap'
    });

    var map = L.map('map', {
        center: [32.7266, 74.8570],
        zoom: 9,
        layers: [googleSat] // Default view is Satellite
    });

    var baseMaps = {
        "Satellite View": googleSat,
        "Standard Map": osmStreets
    };

    L.control.layers(baseMaps).addTo(map);

    var userLatLng = null;
    var routingControl = null;

    // 2. Get Live Location
    map.locate({setView: false, watch: true});

    function onLocationFound(e) {
        userLatLng = e.latlng;
        document.getElementById('location-status').innerText = "📍 Live Location Active";
        
        // Custom User Icon
        var userIcon = L.divIcon({className: 'user-marker', html: '🔵', iconSize: [20, 20]});
        L.marker(e.latlng, {icon: userIcon}).addTo(map).bindPopup("You are here");
    }
    map.on('locationfound', onLocationFound);

    // 3. Add Heritage Sites from Database
    <?php
    $sql = "SELECT * FROM heritage_map";
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
        $name = $row['district_name'];
        $lat = $row['latitude'];
        $lng = $row['longitude'];
        $food = $row['famous_food'];
        $mahal = $row['royal_mahal'];
        
        $popupContent = "
            <div class='royal-popup'>
                <h3>$name Heritage</h3>
                <p><b>🏰 Mahal:</b> $mahal</p>
                <p><b>🥘 Food:</b> $food</p>
                <button class='btn-route' onclick='drawRoute($lat, $lng)'>Get Shortest Route</button>
            </div>
        ";
        echo "L.marker([$lat, $lng]).addTo(map).bindPopup(`$popupContent`);\n";
    }
    ?>

    // 4. Route Drawing Logic
    function drawRoute(destLat, destLng) {
        if (!userLatLng) {
            alert("Please enable GPS/Location access first!");
            return;
        }

        // Remove old route if exists
        if (routingControl) {
            map.removeControl(routingControl);
        }

        // Draw new route
        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(userLatLng.lat, userLatLng.lng),
                L.latLng(destLat, destLng)
            ],
            lineOptions: {
                styles: [{color: '#d4af37', opacity: 0.8, weight: 6}] // Royal Gold Line
            },
            createMarker: function() { return null; } // Don't show extra markers
        }).addTo(map);

        map.closePopup();
    }
</script>

</body>
</html>