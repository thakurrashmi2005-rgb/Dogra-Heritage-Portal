<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage of Jammu | Explore Districts</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-maroon: #380101;
            --deep-black: #0a0101;
            --antique-gold: #c5a059;
            --bright-gold: #ffcc66; /* Zyada visible gold */
            --gold-gradient: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            --bg-texture: #fcf9f2;
            --transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg-texture);
            background-image: url("https://www.transparenttextures.com/patterns/cream-paper.png");
            margin: 0;
            padding: 0;
            color: #1a1a1a;
        }

        /* --- Updated Header Section --- */
        .page-header {
            padding: 100px 20px 60px;
            text-align: center;
            background: linear-gradient(to bottom, rgba(56, 1, 1, 0.05), transparent);
        }

        .page-header span {
            text-transform: uppercase;
            /* Yahan changes kiye hain visibility ke liye */
            letter-spacing: 6px;
            font-weight: 800; 
            font-size: 0.9rem; 
            color: #8b6b23; /* Darker, more solid gold/brass color */
            display: block;
            margin-bottom: 15px;
            text-shadow: 1px 1px 0px rgba(255,255,255,0.5);
        }

        .page-header h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            color: var(--royal-maroon);
            margin: 0;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.2;
        }

        .decorative-emblem {
            width: 120px;
            height: 4px;
            background: var(--gold-gradient);
            margin: 25px auto;
            border-radius: 50px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* --- Container & Grid --- */
        .container {
            max-width: 1400px;
            margin: 0 auto 100px;
            padding: 0 40px;
        }

        .district-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr); 
            gap: 25px; 
        }

        /* --- Card Styling --- */
        .district-card {
            background: #fff;
            border: 1px solid rgba(197, 160, 89, 0.2);
            overflow: hidden;
            transition: var(--transition);
            position: relative;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .image-container {
            width: 100%;
            height: 280px;
            overflow: hidden;
            background: #000;
            position: relative;
        }

        .district-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
            opacity: 0.9;
        }

        /* --- District Name Plate --- */
        .card-content {
            padding: 22px 10px;
            text-align: center;
            background: linear-gradient(135deg, var(--royal-maroon), var(--deep-black));
            border-top: 2px solid var(--antique-gold);
            transition: var(--transition);
            z-index: 2;
        }

        .district-card h3 {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            margin: 0;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- Hover Effects --- */
        .district-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(56, 1, 1, 0.2);
            border-color: var(--antique-gold);
        }

        .district-card:hover img {
            transform: scale(1.1);
            opacity: 0.6;
        }

        .district-card:hover .card-content {
            background: var(--gold-gradient);
        }

        .district-card:hover h3 {
            -webkit-text-fill-color: var(--royal-maroon);
        }

        .view-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            border: 1px solid var(--bright-gold);
            padding: 12px 24px;
            opacity: 0;
            transition: var(--transition);
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
        }

        .district-card:hover .view-btn {
            opacity: 1;
        }

        /* --- Responsive Viewports --- */
        @media (max-width: 1400px) {
            .district-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 900px) {
            .district-grid { grid-template-columns: repeat(2, 1fr); }
            .container { padding: 0 20px; }
        }

        @media (max-width: 500px) {
            .district-grid { grid-template-columns: 1fr; }
            .page-header h1 { font-size: 2rem; }
        }
    </style>
</head>

<body>

<header class="page-header">
    <span>The Royal Legacy of Jammu</span>
    <h1>Regions of the Dogra Homeland</h1>
    <div class="decorative-emblem"></div>
</header>

<div class="container">
    <div class="district-grid">

        <a href="districts/jammu.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/jammu.jpg" alt="Jammu">
                <div class="view-btn">Explore Jammu History</div>
            </div>
            <div class="card-content">
                <h3>Jammu</h3>
            </div>
        </a>

        <a href="districts/kathua.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/kathua.jpg" alt="Kathua">
                <div class="view-btn">Explore Kathua History</div>
            </div>
            <div class="card-content">
                <h3>Kathua</h3>
            </div>
        </a>

        <a href="districts/samba.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/samba.jpg" alt="Samba">
                <div class="view-btn">Explore Samba History</div>
            </div>
            <div class="card-content">
                <h3>Samba</h3>
            </div>
        </a>

        <a href="districts/udhampur.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/udhampur.jpg" alt="Udhampur">
                <div class="view-btn">Explore Udhampur History</div>
            </div>
            <div class="card-content">
                <h3>Udhampur</h3>
            </div>
        </a>

        <a href="districts/reasi.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/reasi.jpg" alt="Reasi">
                <div class="view-btn">Explore Reasi History</div>
            </div>
            <div class="card-content">
                <h3>Reasi</h3>
            </div>
        </a>
        
        <a href="districts/ramban.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/ramban.jpg" alt="Ramban">
                <div class="view-btn">Explore Ramban History</div>
            </div>
            <div class="card-content">
                <h3>Ramban</h3>
            </div>
        </a>

        <a href="districts/doda.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/doda.jpg" alt="Doda">
                <div class="view-btn">Explore Doda History</div>
            </div>
            <div class="card-content">
                <h3>Doda</h3>
            </div>
        </a>

        <a href="districts/kishtwar.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/kishtwar.jpg" alt="Kishtwar">
                <div class="view-btn">Explore Kishtwar History</div>
            </div>
            <div class="card-content">
                <h3>Kishtwar</h3>
            </div>
        </a>

        <a href="districts/rajouri.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/rajouri.jpg" alt="Rajouri">
                <div class="view-btn">Explore Rajouri History</div>
            </div>
            <div class="card-content">
                <h3>Rajouri</h3>
            </div>
        </a>

        <a href="districts/poonch.php" class="district-card">
            <div class="image-container">
                <img src="districts_images/poonch.jpg" alt="Poonch">
                <div class="view-btn">Explore Poonch History</div>
            </div>
            <div class="card-content">
                <h3>Poonch</h3>
            </div>
        </a>

    </div>
</div>

<footer style="background: var(--deep-black); color: var(--antique-gold); padding: 80px 20px; text-align: center; border-top: 4px double var(--antique-gold);">
    <h2 style="font-family: 'Cinzel', serif; letter-spacing: 5px;">Duggar Archives</h2>
    <div style="margin-top: 30px; font-size: 0.7rem; opacity: 0.5; letter-spacing: 2px;">EST. 2026 | JAMMU DIVISION HERITAGE</div>
</footer>

</body>
</html>