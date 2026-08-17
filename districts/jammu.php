<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jammu District Heritage | The Royal Archives</title>
    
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
            padding: 80px 20px 40px;
            text-align: center;
            background: linear-gradient(to bottom, rgba(61, 1, 1, 0.05), transparent);
        }

        header span {
            text-transform: uppercase;
            letter-spacing: 8px;
            font-size: 0.85rem;
            color: var(--antique-gold);
            font-weight: 700;
            display: block;
            margin-bottom: 15px;
        }

        header h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.2rem, 6vw, 4rem);
            color: var(--royal-maroon);
            margin: 0;
            letter-spacing: 3px;
            font-weight: 800;
        }

        .gold-divider {
            width: 150px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--antique-gold), transparent);
            margin: 30px auto;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto 100px;
            padding: 0 40px;
        }

        .heritage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 40px;
        }

        .heritage-card {
            background: #fff;
            border-radius: 0; 
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: all 0.5s ease;
            border: 1px solid rgba(197, 160, 89, 0.15);
        }

        .image-box {
            position: relative;
            height: 350px;
            overflow: hidden;
            background-color: var(--deep-black);
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s ease, opacity 0.5s ease;
            opacity: 0.85;
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px 25px 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            color: #fff;
            transition: 0.5s ease;
            pointer-events: none;
        }

        .card-overlay small {
            font-family: 'Cinzel', serif;
            color: var(--antique-gold);
            letter-spacing: 2px;
            font-size: 0.75rem;
        }

        .heritage-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(61, 1, 1, 0.12);
            border-color: var(--antique-gold);
        }

        .heritage-card:hover .image-box img {
            transform: scale(1.1);
            opacity: 0.6;
        }

        /* 360° Trigger Button */
        .btn-360-trigger {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(61, 1, 1, 0.85);
            color: var(--antique-gold);
            border: 1px solid var(--antique-gold);
            padding: 8px 16px;
            font-family: 'Cinzel', serif;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            z-index: 5;
        }

        .btn-360-trigger:hover {
            background: var(--antique-gold);
            color: var(--royal-maroon);
        }

        .card-info {
            padding: 30px 25px;
            border-top: 3px solid var(--royal-maroon);
        }

        .card-info h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.3rem;
            color: var(--royal-maroon);
            margin: 0 0 15px;
            font-weight: 700;
        }

        .card-info p {
            font-size: 0.92rem;
            line-height: 1.7;
            color: var(--text-gray);
            margin-bottom: 25px;
            height: 75px; 
            overflow: hidden;
        }

        .view-details {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--royal-maroon);
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
            border-bottom: 1px solid var(--antique-gold);
            padding-bottom: 5px;
        }

        .view-details:hover {
            color: var(--antique-gold);
            border-bottom-color: var(--royal-maroon);
        }

        .footer-logo {
            text-align: center;
            padding: 80px 0;
            background: var(--royal-maroon);
            color: var(--antique-gold);
            font-family: 'Cinzel', serif;
            letter-spacing: 4px;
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
            .heritage-grid { grid-template-columns: 1fr; }
            .container { padding: 0 20px; }
            .modal-content {
                width: 95%;
                height: 75vh;
            }
        }
    </style>
</head>
<body>

<header>
    <span>Dogra Heritage & Cultural Preservation</span>
    <h1>The Jammu Archives</h1>
    <div class="gold-divider"></div>
</header>

<div class="container">
    <div class="heritage-grid">

        <!-- Raghunath Temple -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/raghunath-temple.jpg" alt="Raghunath Temple">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/raghunath-temple.jpg', 'Raghunath Temple 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>Sacred Architecture</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Raghunath Temple</h3>
                <p>Commissioned by Maharaja Gulab Singh in 1835, this complex houses seven shrines representing a unique blend of Sikh and Mughal architectural styles.</p>
                <a href="#" class="view-details">View Manuscript</a>
            </div>
        </div>

        <!-- Mubarak Mandi Palace -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../images/mubarak-mandi.jpg" alt="Mubarak Mandi">
                <button class="btn-360-trigger" onclick="open360Modal('../images/mubarak-mandi.jpg', 'Mubarak Mandi Palace 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>The Royal Seat</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Mubarak Mandi Palace</h3>
                <p>The epicentre of Dogra power for over 150 years, featuring the iconic 'Sheesh Mahal' and Dogra Art Museum within its sprawling complex.</p>
                <a href="#" class="view-details">Historical Review</a>
            </div>
        </div>

        <!-- Bahu Fort -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/bahu-fort.jpg" alt="Bahu Fort">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/bahu-fort.jpg', 'Bahu Fort & Shrine 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>Strategic Bastion</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Bahu Fort & Shrine</h3>
                <p>Standing tall on the banks of River Tawi, this 3,000-year-old fortress is home to the 'Bawe Wali Mata', the presiding deity of the Jammu region.</p>
                <a href="#" class="view-details">Fortification Data</a>
            </div>
        </div>

        <!-- Amar Mahal -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Amar_mahal.jpg" alt="Amar Mahal">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/Amar_mahal.jpg', 'Amar Mahal Palace 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>European Elegance</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Amar Mahal Palace</h3>
                <p>A 19th-century French Chateau-style palace, commissioned by Raja Amar Singh, famous for its golden throne and extensive Kangra painting collection.</p>
                <a href="#" class="view-details">Museum Records</a>
            </div>
        </div>

        <!-- Ranbireshwar Temple -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Ranbireshwar-Temple.jpg" alt="Ranbireshwar Temple">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/Ranbireshwar-Temple.jpg', 'Ranbireshwar Temple 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>Shiva Consciousness</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Ranbireshwar Temple</h3>
                <p>Built by Maharaja Ranbir Singh in 1883, it is North India's largest Shiva temple, featuring a central lingam of seven and a half feet.</p>
                <a href="#" class="view-details">Sacred Text</a>
            </div>
        </div>

        <!-- Peer Kho Cave -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Peerkho-cave.WEBP" alt="Peer Kho Cave Temple">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/Peerkho-cave.WEBP', 'Peer Kho Cave 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>Ancient Cave Shrine</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Peer Kho Cave</h3>
                <p>One of the oldest cave shrines in the region, linked to the Ramayana era; it is a vital centre for the Nath sect of ascetics.</p>
                <a href="#" class="view-details">Explore Mythos</a>
            </div>
        </div>

        <!-- Akhnoor Fort -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/akhnoor-fort.jpg" alt="Akhnoor Fort">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/akhnoor-fort.jpg', 'Akhnoor Fort 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>Chenab Civilization</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Akhnoor Fort</h3>
                <p>Overlooking the mighty Chenab, this fort sits atop an ancient Harappan site, marking the place where Maharaja Gulab Singh was coronated.</p>
                <a href="#" class="view-details">Coronation Entry</a>
            </div>
        </div>

        <!-- Purmandal -->
        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Purmandal Temple.jpg" alt="Purmandal Temple">
                <button class="btn-360-trigger" onclick="open360Modal('../districts_images/Jammu/Purmandal Temple.jpg', 'Purmandal Temple 360° View')">
                    🔄 360° View
                </button>
                <div class="card-overlay">
                    <small>Chhota Kashi</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Purmandal Temple</h3>
                <p>An ancient temple complex located on the banks of the Devika river, often referred to as Chhota Kashi and celebrated for its spiritual heritage.</p>
                <a href="#" class="view-details">Sacred Heritage</a>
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

<footer class="footer-logo">
    <p>DIGITAL ARCHIVES OF DUGGAR HERITAGE</p>
    <div style="font-size: 0.6rem; margin-top: 10px; opacity: 0.6;">JAMMU DIVISION | EST. 2026</div>
</footer>

<!-- 360° VIEWER SCRIPT -->
<script>
let pannellumViewer = null;

function open360Modal(imagePath, title) {
    const modal = document.getElementById('modal360');
    document.getElementById('modalTitle').innerText = title;
    modal.style.display = 'flex';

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
            console.log("360 Viewer Error:", e);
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