<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reasi District Heritage | Gateway to the Valley</title>

<link rel="stylesheet" href="../css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">

<!-- Pannellum 360 Library (CSS & JS CDN) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>

<style>
:root {
    --royal-maroon: #3d0101;
    --antique-gold: #c5a059;
    --soft-cream: #fdfaf1;
    --deep-black: #0a0101;
    --text-gray: #4a4a4a;
}

body {
    margin: 0;
    padding: 0;
    background-color: var(--soft-cream);
    background-image: url("https://www.transparenttextures.com/patterns/cream-paper.png");
    font-family: 'Montserrat', sans-serif;
    color: var(--deep-black);
}

header {
    padding: 50px 20px 30px;
    text-align: center;
    background: linear-gradient(to bottom, rgba(61, 1, 1, 0.05), transparent);
    position: relative;
}

/* Header Back Button */
.back {
    position: absolute;
    top: 30px;
    left: 40px;
}

.back a {
    text-decoration: none;
    background: var(--royal-maroon);
    color: var(--antique-gold);
    padding: 10px 22px;
    font-family: 'Cinzel', serif;
    font-size: 0.8rem;
    letter-spacing: 1.5px;
    font-weight: 700;
    text-transform: uppercase;
    border: 1px solid var(--antique-gold);
    box-shadow: 0 4px 12px rgba(61, 1, 1, 0.15);
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.back a:hover {
    background: var(--antique-gold);
    color: var(--royal-maroon);
    border-color: var(--royal-maroon);
}

header span {
    text-transform: uppercase;
    letter-spacing: 6px;
    font-size: 0.85rem;
    color: var(--antique-gold);
    font-weight: 700;
    display: block;
    margin-bottom: 12px;
}

h1 {
    font-family: 'Cinzel', serif;
    font-size: clamp(2rem, 5vw, 3.2rem);
    color: var(--royal-maroon);
    margin: 0;
    letter-spacing: 2px;
    font-weight: 800;
}

.gold-divider {
    width: 140px;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--antique-gold), transparent);
    margin: 20px auto 40px;
}

.container {
    max-width: 1350px;
    margin: 0 auto 80px;
    padding: 0 30px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 35px;
}

.card {
    background: #ffffff;
    border-radius: 0px; 
    overflow: hidden;
    position: relative;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: all 0.4s ease;
    border: 1px solid rgba(197, 160, 89, 0.2);
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(61, 1, 1, 0.12);
    border-color: var(--antique-gold);
}

.img-container {
    position: relative;
    height: 230px;
    overflow: hidden;
    background-color: var(--deep-black);
}

.card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 1s ease, opacity 0.5s ease;
    opacity: 0.9;
}

.card:hover img {
    transform: scale(1.08);
    opacity: 0.75;
}

.badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(61, 1, 1, 0.85);
    color: var(--antique-gold);
    font-family: 'Cinzel', serif;
    font-size: 0.7rem;
    padding: 5px 12px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border: 1px solid var(--antique-gold);
    z-index: 1;
}

/* 360° Trigger Button */
.btn-360-trigger {
    position: absolute;
    bottom: 15px;
    left: 15px;
    background: var(--royal-maroon);
    color: var(--antique-gold);
    border: 1px solid var(--antique-gold);
    padding: 8px 16px;
    font-family: 'Cinzel', serif;
    font-size: 0.75rem;
    font-weight: 700;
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
    color: var(--royal-maroon);
}

.card-content {
    padding: 25px 20px;
    border-top: 3px solid var(--royal-maroon);
}

.card h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.25rem;
    color: var(--royal-maroon);
    margin: 0 0 12px;
    font-weight: 700;
}

.card p {
    font-size: 0.9rem;
    line-height: 1.6;
    color: var(--text-gray);
    margin: 0 0 20px;
}

.explore-link {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--royal-maroon);
    font-weight: 700;
    text-decoration: none;
    border-bottom: 1px solid var(--antique-gold);
    padding-bottom: 4px;
    transition: 0.3s;
}

.explore-link:hover {
    color: var(--antique-gold);
    border-bottom-color: var(--royal-maroon);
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
    background: var(--royal-maroon);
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
    color: var(--royal-maroon);
}

#panorama-viewer {
    width: 100%;
    height: 100%;
    background-color: #050505;
}

@media (max-width: 768px) {
    .back {
        position: static;
        margin-bottom: 20px;
        text-align: center;
    }
    .modal-content {
        width: 95%;
        height: 75vh;
    }
}
</style>

</head>

<body>

<header>
    <span>Land of Gorges, Shrines & Marvels</span>
    <h1>Reasi District Heritage Sites</h1>
    <div class="gold-divider"></div>
</header>

<div class="container">
<div class="grid">

<!-- Chenab River Bridge -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Chenab Railway Bridge.jpg" alt="Chenab River Bridge">
        <span class="badge">Engineering Marvel</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Chenab Railway Bridge.jpg', 'Chenab Railway Bridge 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Chenab Railway Bridge</h3>
        <p>An architectural wonder standing as the world's highest railway arch bridge over the roaring Chenab River, symbolizing modern infrastructure connected with the rugged terrain.</p>
        <a href="#" class="explore-link">Engineering Review</a>
    </div>
</div>

<!-- Vaishno Devi Temple -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Vaishno Devi.jpg" alt="Vaishno Devi Temple">
        <span class="badge">Sacred Cave Shrine</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Vaishno Devi.jpg', 'Shri Mata Vaishno Devi 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Shri Mata Vaishno Devi</h3>
        <p>One of the most revered Hindu holy shrines in India, located in the Trikuta Mountains, drawing millions of pilgrims seeking blessings of the Divine Mother.</p>
        <a href="#" class="explore-link">Pilgrimage Annals</a>
    </div>
</div>

<!-- Bhimgarh Fort -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Bhimgarh Fort.jpg" alt="Bhimgarh Fort">
        <span class="badge">Royal Fortress</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Bhimgarh Fort.jpg', 'Bhimgarh Fort 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Bhimgarh Fort (Reasi Fort)</h3>
        <p>A historic stone fortress originally constructed with clay and renovated by General Zorawar Singh, standing majestically as a defensive bastion of Dogra military heritage.</p>
        <a href="#" class="explore-link">Historical Records</a>
    </div>
</div>

<!-- Salal Fort -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Salal Fort.jpg" alt="Salal Fort">
        <span class="badge">Ancient Bastion</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Salal Fort.jpg', 'Salal Fort 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Salal Fort & Environs</h3>
        <p>Perched near the strategic bends of the Chenab River, this historic fortress site offers panoramic views of the surrounding gorge and the historic Salal dam region.</p>
        <a href="#" class="explore-link">Explore Citadel</a>
    </div>
</div>

<!-- Charaina Devta Temple -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Charaina Devta Temple.jpg" alt="Charaina Devta Temple">
        <span class="badge">Local Deity Shrine</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Charaina Devta Temple.jpg', 'Charaina Devta Temple 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Charaina Devta Temple</h3>
        <p>An ancient local sanctuary nestled amidst picturesque high-altitude mountain slopes, deeply revered by local communities for its rich folklore and spiritual peace.</p>
        <a href="#" class="explore-link">View Details</a>
    </div>
</div>

<!-- Shiv Khori -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Shiv Khori Cave.jpg" alt="Shiv Khori Cave">
        <span class="badge">Natural Cave Shrine</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Shiv Khori Cave.jpg', 'Shiv Khori Cave Shrine 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Shiv Khori Cave Shrine</h3>
        <p>A renowned 150-meter-long natural cave shrine holding a self-manifested Shiva Lingam (Swayambhu), famous for its natural limestone stalagmite formations.</p>
        <a href="#" class="explore-link">Sacred Cave History</a>
    </div>
</div>

<!-- Baba Dhansar -->
<div class="card">
    <div class="img-container">
        <img src="../districts_images/reasi/Baba Dhansar Temple.jpg" alt="Baba Dhansar">
        <span class="badge">Holy Waterfall & Shrine</span>
        <button class="btn-360-trigger" onclick="open360Modal('../districts_images/reasi/Baba Dhansar Temple.jpg', 'Baba Dhansar Temple 360° View')">
            🔄 360° View
        </button>
    </div>
    <div class="card-content">
        <h3>Baba Dhansar Temple</h3>
        <p>A serene holy spot featuring a natural spring bursting from rocks into crystal-clear turquoise pools, dedicated to Lord Shiva and Lord Dhansar.</p>
        <a href="#" class="explore-link">Discover Sanctuary</a>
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

<!-- 360° VIEWER SCRIPT -->
<script>
let pannellumViewer = null;

function open360Modal(imagePath, title) {
    const modal = document.getElementById('modal360');
    document.getElementById('modalTitle').innerText = title;
    modal.style.display = 'flex';

    // Delay initialization to ensure proper modal dimensions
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