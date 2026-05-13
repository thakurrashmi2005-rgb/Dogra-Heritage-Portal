<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jammu District Heritage | The Royal Archives</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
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
            padding: 100px 20px 60px;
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
            transition: transform 1.2s ease;
            opacity: 0.85;
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px 25px;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            color: #fff;
            transform: translateY(10px);
            transition: 0.5s ease;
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
            padding: 100px 0;
            background: var(--royal-maroon);
            color: var(--antique-gold);
            font-family: 'Cinzel', serif;
            letter-spacing: 4px;
        }

        @media (max-width: 768px) {
            .heritage-grid { grid-template-columns: 1fr; }
            .container { padding: 0 20px; }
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/raghunath-temple.jpg" alt="Raghunath Temple">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../images/mubarak-mandi.jpg" alt="Mubarak Mandi">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/bahu-fort.jpg" alt="Bahu Fort">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Amar_mahal.jpg" alt="Amar Mahal">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Ranbireshwar-Temple.jpg" alt="Ranbireshwar Temple">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Peerkho-cave.WEBP" alt="Peer Kho Cave Temple">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/akhnoor-fort.jpg" alt="Akhnoor Fort">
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

        <div class="heritage-card">
            <div class="image-box">
                <img src="../districts_images/Jammu/Purmandal.jpg" alt="Purmandal Temple">
                <div class="card-overlay">
                    <small>Chhota Kashi</small>
                </div>
            </div>
            <div class="card-info">
                <h3>Purmandal Complex</h3>
                <p>Located on the banks of the Devika River, this cluster of ancient temples is revered for its self-manifested Shiva lingams.</p>
                <a href="#" class="view-details">Pilgrim Annals</a>
            </div>
        </div>

    </div>
</div>

<footer class="footer-logo">
    <p>DIGITAL ARCHIVES OF DUGGAR HERITAGE</p>
    <div style="font-size: 0.6rem; margin-top: 10px; opacity: 0.6;">JAMMU DIVISION | EST. 2026</div>
</footer>

</body>
</html>