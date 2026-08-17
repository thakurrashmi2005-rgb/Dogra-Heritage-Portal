<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Udhampur Heritage | The Heart of Duggar</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Pannellum 360 Library (CSS & JS CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>

    <style>
        :root {
            --royal-red: #721c24;
            --antique-gold: #b89550;
            --soft-cream: #fdfaf5;
            --text-ebony: #2c2c2c;
        }

        body {
            background-color: #f4f1ea;
            margin: 0;
            font-family: 'Crimson Pro', serif;
            color: var(--text-ebony);
        }

        header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('../districts_images/udhampur/header-bg.jpg');
            background-size: cover;
            background-position: center;
            padding: 80px 20px;
            text-align: center;
            border-bottom: 4px solid var(--antique-gold);
        }

        h1 {
            font-family: 'Cinzel', serif;
            color: #fff;
            font-size: 3rem;
            margin: 0;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .subtitle {
            color: var(--antique-gold);
            font-size: 1.2rem;
            letter-spacing: 3px;
            margin-top: 10px;
            display: block;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 60px auto;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .card {
            background: var(--soft-cream);
            border: 1px solid #d4c8b0;
            overflow: hidden;
            transition: all 0.4s ease;
            position: relative;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            border-color: var(--antique-gold);
        }

        .image-box {
            width: 100%;
            height: 240px;
            overflow: hidden;
            border-bottom: 2px solid var(--antique-gold);
            position: relative;
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        /* 360° Trigger Button */
        .btn-360-trigger {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: var(--royal-red);
            color: var(--soft-cream);
            border: 1px solid var(--antique-gold);
            padding: 8px 16px;
            font-family: 'Cinzel', serif;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 2;
        }

        .btn-360-trigger:hover {
            background: var(--antique-gold);
            color: var(--royal-red);
        }

        .card-content {
            padding: 25px;
        }

        .card h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-red);
            font-size: 1.6rem;
            margin: 0 0 15px 0;
            border-bottom: 1px solid #e0d9c5;
            padding-bottom: 10px;
        }

        .card p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #444;
            text-align: justify;
        }

        /* ------------------------------------
           360° MODAL POPUP STYLES
        ------------------------------------ */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(10, 1, 1, 0.92);
            backdrop-filter: blur(10px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 99999;
        }

        .modal-content {
            position: relative;
            width: 90%;
            max-width: 1100px;
            height: 82vh;
            background: var(--soft-cream);
            border: 2px solid var(--antique-gold);
            box-shadow: 0 20px 60px rgba(0,0,0,0.9);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal-header {
            background: var(--royal-red);
            color: var(--antique-gold);
            padding: 16px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--antique-gold);
            z-index: 10;
        }

        .modal-header h2 {
            margin: 0;
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            letter-spacing: 2px;
        }

        .close-modal {
            background: transparent;
            border: 1px solid var(--antique-gold);
            color: var(--antique-gold);
            font-size: 1.4rem;
            width: 38px;
            height: 38px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .close-modal:hover {
            background: var(--antique-gold);
            color: var(--royal-red);
        }

        #panorama-viewer {
            width: 100%;
            height: 100%;
            background-color: #050505;
        }

        footer {
            text-align: center;
            padding: 40px;
            color: #777;
            font-size: 0.9rem;
            border-top: 1px solid #ddd;
        }

        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                height: 75vh;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Udhampur District</h1>
    <span class="subtitle">The Sacred Land of Devika and Valor</span>
</header>

<div class="container">
    <div class="grid">

        <!-- Mansar Lake -->
        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/mansar_lake.jpg" alt="Mansar Lake">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/udhampur/mansar_lake.jpg', 'Mansar Lake 360° View')">
                    🔄 360° View
                </button>
            </div>
            <div class="card-content">
                <h3>Mansar Lake</h3>
                <p>A sacred lake fringed by forest-covered hills, legendary for its shrines and the ancient Sheshnag temple. It is where spirituality meets the serene beauty of the Shivalik.</p>
            </div>
        </div>

        <!-- Krimchi Temples -->
        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/krimchi.jpg" alt="Krimchi Temples">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/udhampur/krimchi.jpg', 'Krimchi Temples 360° View')">
                    🔄 360° View
                </button>
            </div>
            <div class="card-content">
                <h3>Krimchi Temples</h3>
                <p>Often called the 'Pandava Temples', these 8th-century stone structures reflect the magnificent Indo-Aryan architecture, standing as silent witnesses to our glorious past.</p>
            </div>
        </div>

        <!-- Ramnagar Fort -->
        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/Ramnagar.png" alt="Ramnagar Fort">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/udhampur/Ramnagar.png', 'Ramnagar Fort 360° View')">
                    🔄 360° View
                </button>
            </div>
            <div class="card-content">
                <h3>Ramnagar Fort</h3>
                <p>A symbol of Dogra military might and aesthetic taste, this fort offers a glimpse into the royal lifestyle and the defensive brilliance of the Rajahs of Ramnagar.</p>
            </div>
        </div>

        <!-- Sudh Mahadev Temple -->
        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/sudh-mahadev.jpg" alt="Sudh Mahadev">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/udhampur/sudh-mahadev.jpg', 'Sudh Mahadev Temple 360° View')">
                    🔄 360° View
                </button>
            </div>
            <div class="card-content">
                <h3>Sudh Mahadev Temple</h3>
                <p>An ancient pilgrimage site where the Trident (Trishul) of Lord Shiva is enshrined. The air here carries the echoes of a thousand-year-old mythological legacy.</p>
            </div>
        </div>

        <!-- Mantalai -->
        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/mantalai.jpg" alt="Mantalai">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/udhampur/mantalai.jpg', 'Mantalai 360° View')">
                    🔄 360° View
                </button>
            </div>
            <div class="card-content">
                <h3>Mantalai</h3>
                <p>The mystical site where the divine wedding of Lord Shiva and Goddess Parvati is believed to have taken place. A peaceful retreat surrounded by lush greenery.</p>
            </div>
        </div>

        <!-- Patnitop -->
        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/patnitop.jpeg" alt="Patnitop">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/udhampur/patnitop.jpeg', 'Patnitop 360° View')">
                    🔄 360° View
                </button>
            </div>
            <div class="card-content">
                <h3>Patnitop</h3>
                <p>Perched on a plateau in the Shivalik belt, Patnitop is our crown jewel of tourism, offering cedar forests and views that soothe the soul in every season.</p>
            </div>
        </div>

    </div>
</div>

<!-- 360° MODAL POPUP CONTAINER -->
<div id="modal360" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">360° Virtual Tour</h2>
            <button class="close-modal" onclick="close360Modal()">&times;</button>
        </div>
        <div id="panorama-viewer"></div>
    </div>
</div>

<footer>
    © 2026 Udhampur Heritage Archive | Preservation of the Duggar Legacy
</footer>

<!-- 360° VIEWER SCRIPT -->
<script>
let pannellumViewer = null;

function open360Modal(imagePath, title) {
    const modal = document.getElementById('modal360');
    document.getElementById('modalTitle').innerText = title;
    modal.style.display = 'flex';

    // Delay initialization to ensure modal renders correctly
    setTimeout(() => {
        if (pannellumViewer) {
            pannellumViewer.destroy();
        }

        try {
            pannellumViewer = pannellum.viewer('panorama-viewer', {
                "type": "equirectangular",
                "panorama": imagePath,
                "autoLoad": true,
                "autoRotate": -3,
                "compass": false,
                "showZoomCtrl": true,
                "showFullscreenCtrl": true,
                "haov": 360,
                "vaov": 180
            });
        } catch (e) {
            console.log("360 Viewer Initialization Error:", e);
        }
    }, 100);
}

function close360Modal() {
    const modal = document.getElementById('modal360');
    modal.style.display = 'none';
    if (pannellumViewer) {
        try {
            pannellumViewer.destroy();
        } catch(e) {}
        pannellumViewer = null;
    }
}

// Close Modal on Outside Click
window.onclick = function(event) {
    const modal = document.getElementById('modal360');
    if (event.target === modal) {
        close360Modal();
    }
}

// Close Modal on Escape Key
window.addEventListener('keydown', function(event) {
    if (event.key === "Escape") {
        close360Modal();
    }
});
</script>

</body>
</html>