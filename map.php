<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Dogra Atlas | Professional Map</title>
    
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
        }

        body, html { margin: 0; padding: 0; height: 100%; font-family: 'Faustina', serif; background: var(--ivory); }
        #map { height: 100vh; width: 100%; }

        /* Premium Header Overlay */
        .map-header {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            z-index: 1000; background: rgba(74, 4, 4, 0.95); color: var(--antique-gold);
            padding: 10px 30px; border: 2px dashed var(--antique-gold); border-radius: 4px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5); text-align: center;
            backdrop-filter: blur(5px); min-width: 300px;
        }

        /* Royal Custom Search Bar Overwrite */
        .leaflet-control-geocoder {
            border: 2px solid var(--antique-gold) !important;
            background: var(--royal-maroon) !important;
            border-radius: 0px !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3) !important;
            margin-top: 90px !important; /* Header ke neeche adjust kiya */
        }
        .leaflet-control-geocoder-form input {
            color: var(--ivory) !important;
            background: transparent !important;
            font-family: 'Faustina', serif;
        }
        .leaflet-control-geocoder-icon { background-color: var(--royal-maroon) !important; }

        /* Hide default instructions panel to keep layout premium */
        .leaflet-routing-container { display: none !important; }

        /* Popup Customization */
        .leaflet-popup-content-wrapper {
            background: var(--ivory); border: 2px solid var(--antique-gold); border-radius: 0px;
        }
        .leaflet-popup-tip { background: var(--antique-gold); }
        .royal-popup { text-align: left; padding: 5px; max-width: 240px; }
        .royal-popup h3 { 
            font-family: 'Cinzel', serif; color: var(--royal-maroon); 
            margin: 0 0 8px 0; border-bottom: 1px double var(--antique-gold); padding-bottom: 4px;
        }
        
        /* Interactive Buttons */
        .btn-audio {
            background: none; border: 1px solid var(--royal-maroon); color: var(--royal-maroon);
            padding: 4px 10px; width: 100%; margin-top: 8px; cursor: pointer; font-weight: 600;
        }
        .btn-audio:hover { background: var(--royal-maroon); color: white; }

        .btn-route {
            background: var(--royal-maroon); color: var(--antique-gold); border: 1px solid var(--antique-gold); 
            padding: 8px 15px; width: 100%; margin-top: 6px; cursor: pointer; font-family: 'Cinzel', serif;
        }
        .btn-route:hover { background: #610505; color: #fff; }

        /* Royal Fort Marker styling */
        .royal-fort-marker {
            background: var(--royal-maroon); border: 2px solid var(--antique-gold);
            border-radius: 50% 50% 0 50%; transform: rotate(-45deg);
            width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;
        }
        .royal-fort-marker span { transform: rotate(45deg); font-size: 14px; }
    </style>
</head>
<body>

<div class="map-header">
    <h2 style="margin:0; font-size: 1.3rem; font-family:'Cinzel'; letter-spacing: 1.5px;">Imperial Dogra Atlas</h2>
    <span id="location-status" style="font-size: 0.8rem; font-style: italic; color: #bbb;">🏰 Connecting to Duggar GPS...</span>
</div>

<div id="map"></div>

<audio id="duggar-player" style="display:none;"></audio>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
    // 1. Initialize Map and Layers
    var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}',{
        maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'], attribution: 'Google Satellite | Dogra Heritage'
    });

    var osmStreets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'OpenStreetMap'
    });

    var map = L.map('map', {
        center: [32.9266, 75.1570], 
        zoom: 9,
        layers: [googleSat] 
    });

    var baseMaps = {
        "Satellite View (Royal)": googleSat,
        "Standard Atlas": osmStreets
    };
    L.control.layers(baseMaps, null, {position: 'bottomright'}).addTo(map);

    // 2. Add Professional Global Search Bar
    var geocoder = L.Control.geocoder({
        defaultMarkGeocode: true,
        placeholder: "Search towns, forts, or routes..."
    }).addTo(map);

    var userLatLng = null;
    var routingControl = null;
    var userMarker = null;

    var royalIcon = L.divIcon({
        className: 'custom-div-icon',
        html: "<div class='royal-fort-marker'><span>🏰</span></div>",
        iconSize: [30, 30],
        iconAnchor: [15, 30],
        popupAnchor: [0, -30]
    });

    // 3. Highlight Jammu Division Districts Border (GeoJSON Simulation)
    // MCA standard ko dikhane ke liye hum poore Jammu division ki main boundary coordinates ko highlight kar rahe hain
    var jammuDivisionBoundary = [
        [32.25, 74.30], [32.50, 74.15], [32.90, 74.35], 
        [33.30, 74.10], [33.60, 74.30], [33.90, 75.20],
        [33.70, 75.90], [33.10, 76.20], [32.40, 75.80], 
        [32.20, 75.40], [32.25, 74.30] // Polygons close loop
    ];
    
    // Polyline drawing high contrast antique royal border for Jammu division
    L.polyline(jammuDivisionBoundary, {
        color: 'var(--antique-gold)',
        weight: 4,
        dashArray: '8, 8',
        opacity: 0.85
    }).addTo(map).bindTooltip("<b style='font-family:Cinzel; color:#4a0404;'>Duggar Pradesh Boundary</b>", {permanent: false, sticky: true});

    // 4. Live Location Sync
    map.locate({setView: false, watch: true});

    function onLocationFound(e) {
        userLatLng = e.latlng;
        document.getElementById('location-status').innerText = "📍 Live Location Synchronized";
        document.getElementById('location-status').style.color = "#87f587";
        
        if (userMarker) {
            userMarker.setLatLng(e.latlng);
        } else {
            var userIcon = L.divIcon({
                className: 'user-marker-custom', 
                html: '<div style="background:#007bff; border:2px solid #fff; width:14px; height:14px; border-radius:50%; box-shadow:0 0 10px #007bff;"></div>', 
                iconSize: [14, 14]
            });
            userMarker = L.marker(e.latlng, {icon: userIcon}).addTo(map).bindPopup("<b>Your Current Position</b>");
        }
    }
    map.on('locationfound', onLocationFound);

    // 5. Global Voice Player (Duggar Vani MP3 Clips)
    function playDuggarVoice(audioFile) {
        var player = document.getElementById('duggar-player');
        if(!audioFile || audioFile === '') {
            alert("Audio coming soon!");
            return;
        }
        player.src = audioFile;
        player.play();
    }

    // 6. Text-To-Speech Notification (Speaking Directions)
    // Jab navigation route calculate ho jayega, ye automatic bol kar batayega
    function speakDirectionNotification(textToSpeak) {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel(); // Stop any current speech
            var speech = new SpeechSynthesisUtterance(textToSpeak);
            speech.lang = 'hi-IN'; // Indian accent support (Hinglish tone)
            speech.pitch = 1.1;
            speech.rate = 0.95; // Slighly slower for elegant voice delivery
            window.speechSynthesis.speak(speech);
        }
    }

    // 7. Dynamic PHP Database Fetch Loop
    <?php
    $sql = "SELECT * FROM heritage_map";
    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)) {
        $name = mysqli_real_escape_string($conn, $row['district_name']);
        $lat = $row['latitude'];
        $lng = $row['longitude'];
        $food = mysqli_real_escape_string($conn, $row['famous_food']);
        $mahal = mysqli_real_escape_string($conn, $row['royal_mahal']);
        $audio = isset($row['audio_path']) ? $row['audio_path'] : '';

        $audioButton = "";
        if(!empty($audio)) {
            $audioButton = "<button class='btn-audio' onclick='playDuggarVoice(\"$audio\")'>🔊 Suno Duggar Vani</button>";
        }

        $popupContent = "
            <div class='royal-popup'>
                <h3>$name Heritage</h3>
                <p><b>🏰 Royal Site:</b> $mahal</p>
                <p><b>🥘 Local Taste:</b> $food</p>
                $audioButton
                <button class='btn-route' onclick='drawRoute($lat, \"$name\", $lng)'>Find Royal Route</button>
            </div>
        ";
        
        echo "L.marker([$lat, $lng], {icon: royalIcon}).addTo(map).bindPopup(`$popupContent`);\n";
    }
    ?>

    // 8. Shortest Route & Voice Guidance Generation Logic
    function drawRoute(destLat, destinationName, destLng) {
        if (!userLatLng) {
            alert("Please activate your device GPS to locate the shortest route!");
            return;
        }

        if (routingControl) {
            map.removeControl(routingControl);
        }

        // Trigger AI Text-to-Speech voice notification instantly
        speakDirectionNotification("Aadarniya User, aapka " + destinationName + " ke liye sabse chhota rasta taiyaar kar diya gaya hai. Shubh yatra!");

        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(userLatLng.lat, userLatLng.lng),
                L.latLng(destLat, destLng)
            ],
            router: L.Routing.osrmv1({
                serviceUrl: 'https://router.project-osrm.org/route/v1' // Accurate shortest route engine
            }),
            lineOptions: {
                styles: [
                    {color: '#4a0404', opacity: 0.4, weight: 10}, 
                    {color: '#d4af37', opacity: 1, weight: 5} 
                ]
            },
            createMarker: function() { return null; } 
        }).addTo(map);

        map.closePopup();
    }
</script>

</body>
</html>