<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Vāṇī Archive | Imperial Echoes of Duggar</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@600;700;800&family=Faustina:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --royal-maroon: #4a0404;
            --bright-maroon: #8b0000;
            --antique-gold: #d4af37;
            --bright-gold: #b8860b;
            --ivory: #fdf6e3;
            --pure-white: #ffffff;
            --text-dark: #2c2c2c;
            --shadow-premium: 0 10px 30px rgba(0, 0, 0, 0.12);
            --transition-smooth: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            margin: 0; 
            padding: 0;
            background-color: var(--ivory);
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            font-family: 'Faustina', serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- Navigation Bar --- */
        .royal-nav {
            background: linear-gradient(135deg, var(--royal-maroon) 0%, var(--bright-maroon) 50%, var(--royal-maroon) 100%);
            padding: 16px 0;
            text-align: center;
            border-bottom: 4px double var(--antique-gold);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
        }

        .nav-container {
            width: 92%; 
            margin: 0 auto; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            gap: 20px; 
            flex-wrap: wrap;
        }

        .royal-nav a {
            color: var(--ivory); 
            font-family: 'Cinzel', serif; 
            font-size: 1rem; 
            font-weight: 700;
            text-decoration: none; 
            text-transform: uppercase; 
            padding: 6px 14px; 
            transition: var(--transition-smooth);
            letter-spacing: 1px;
            border-radius: 4px;
        }

        .royal-nav a:hover, 
        .royal-nav a.active { 
            color: var(--antique-gold); 
            background: rgba(212, 175, 55, 0.15);
            text-shadow: 0 0 8px rgba(212, 175, 55, 0.6);
        }

        /* --- Hero Section --- */
        .hero-section {
            background: linear-gradient(rgba(74, 4, 4, 0.88), rgba(74, 4, 4, 0.88)), 
                        url('https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            padding: 80px 20px 100px 20px;
            text-align: center;
            color: var(--ivory);
            border-bottom: 6px solid var(--antique-gold);
        }

        .hero-section h1 {
            font-family: 'Cinzel Decorative', cursive;
            font-size: 3.5rem;
            margin: 0;
            color: var(--antique-gold);
            text-shadow: 2px 4px 10px rgba(0,0,0,0.8);
        }

        .hero-section p {
            font-size: 1.3rem;
            font-style: italic;
            margin-top: 15px;
            color: var(--ivory);
            letter-spacing: 1px;
        }

        /* --- Filter Navigation --- */
        .filter-nav {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: -30px auto 40px auto;
            position: relative;
            z-index: 100;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .filter-btn {
            background: var(--royal-maroon);
            color: var(--antique-gold);
            border: 2px solid var(--antique-gold);
            padding: 10px 22px;
            font-family: 'Cinzel', serif;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            border-radius: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            transition: var(--transition-smooth);
        }

        .filter-btn:hover, 
        .filter-btn.active {
            background: var(--antique-gold);
            color: var(--royal-maroon);
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(212, 175, 55, 0.4);
        }

        /* --- Archive Cards Grid --- */
        .archive-grid {
            max-width: 1300px;
            margin: 0 auto 70px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .archive-card {
            background: var(--pure-white);
            border: 1px solid #e2d7be;
            padding: 24px;
            border-radius: 10px;
            box-shadow: var(--shadow-premium);
            transition: var(--transition-smooth);
            border-top: 5px solid var(--antique-gold);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .archive-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(74, 4, 4, 0.16);
        }

        .card-header-group {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .card-icon {
            background: var(--royal-maroon);
            color: var(--antique-gold);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            border: 2px solid var(--antique-gold);
            flex-shrink: 0;
        }

        .card-title {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            font-size: 1.25rem;
            margin: 0;
            font-weight: 700;
            line-height: 1.2;
        }

        .card-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-family: 'Cinzel', serif;
            background: #f4eae1;
            color: var(--bright-maroon);
            padding: 3px 10px;
            border-radius: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .card-description {
            line-height: 1.6;
            color: #4a4a4a;
            font-size: 0.98rem;
            margin-bottom: 20px;
        }

        /* --- Media Responsive Container --- */
        .video-container {
            border: 2px solid var(--antique-gold);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
            background: #000;
        }

        .video-responsive {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .video-responsive iframe {
            position: absolute;
            top: 0; 
            left: 0;
            width: 100%; 
            height: 100%;
            border: 0;
        }

        /* --- Preservation Info Box --- */
        .info-preservation-box {
            max-width: 900px;
            margin: 0 auto 80px auto;
            text-align: center;
            background: var(--pure-white);
            padding: 40px 30px;
            border: 2px solid var(--antique-gold);
            border-radius: 8px;
            box-shadow: var(--shadow-premium);
        }

        .info-preservation-box h2 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            margin-top: 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        /* --- Footer --- */
        footer {
            background: var(--royal-maroon);
            color: #f1d592;
            text-align: center;
            padding: 30px 20px;
            font-family: 'Cinzel', serif;
            border-top: 4px solid var(--antique-gold);
            letter-spacing: 1.5px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .hero-section h1 { font-size: 2.2rem; }
            .hero-section p { font-size: 1.05rem; }
            .archive-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="royal-nav">
        <div class="nav-container">
            <a href="index.php">Home</a>
            <a href="map.php">Map</a>
            <a href="history.php">History</a>
            <a href="culture.php">Culture</a>
            <a href="vani-archive.php" class="active">Vāṇī Archive</a>
            <a href="heritage.php">Heritage</a>
            <a href="rulers.php">Rulers</a>
            <a href="admin.php">Admin</a>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="hero-section">
        <h1>The Vāṇī Archive</h1>
        <p>"Preserving the Heartbeat of the Shivaliks through Sound & Vision"</p>
    </header>

    <!-- Category Filter Controls -->
    <div class="filter-nav">
        <button class="filter-btn active" onclick="filterArchive('all', this)">🎵 All Archives</button>
        <button class="filter-btn" onclick="filterArchive('karak', this)">🪕 Devotional Karak</button>
        <button class="filter-btn" onclick="filterArchive('bakh', this)">🎙️ Traditional Bakh</button>
        <button class="filter-btn" onclick="filterArchive('flute', this)">🪈 Pahadi Flute</button>
        <button class="filter-btn" onclick="filterArchive('song', this)">🎶 Dogri Folk & Masala</button>
        <button class="filter-btn" onclick="filterArchive('video', this)">🎬 Documentaries</button>
    </div>

    <!-- Main Content Grid -->
    <main>
        <div class="archive-grid">

            <!-- Card 1: Bawe Wali Mata Ki Karak -->
            <div class="archive-card" data-category="karak">
                <div>
                    <div class="card-header-group">
                        <div class="card-icon"><i class="fa-solid fa-hands-praying"></i></div>
                        <div>
                            <h3 class="card-title">Bawe Wali Mata Karak</h3>
                            <span class="card-tag">Varsha Jamwal & Naresh NB</span>
                        </div>
                    </div>
                    <p class="card-description">Official devotional Karak <strong>"Teri Jai Howe Bawe Aali"</strong> celebrating the divine protector of Jammu region.</p>
                </div>
                <div class="video-container">
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/EM1yDJP2gRo" title="Karak Bawe Wali Mata" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- Card 2: Data Baba Jitto Ji Karak -->
            <div class="archive-card" data-category="karak">
                <div>
                    <div class="card-header-group">
                        <div class="card-icon" style="background: var(--bright-gold); color: var(--royal-maroon);"><i class="fa-solid fa-guitar"></i></div>
                        <div>
                            <h3 class="card-title">Data Baba Jitto Ji Karak</h3>
                            <span class="card-tag">Heroic Folk Legend</span>
                        </div>
                    </div>
                    <p class="card-description">Authentic traditional ballad celebrating the supreme sacrifice of <strong>Baba Jitto Ji</strong>, traditionally recited by native Jogis.</p>
                </div>
                <div class="video-container">
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/P3gIIjeDZIw" title="Baba Jitto Ji Karak" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- Card 3: Pahadi Bansuri Dhun -->
            <div class="archive-card" data-category="flute">
                <div>
                    <div class="card-header-group">
                        <div class="card-icon" style="background: var(--bright-gold); color: var(--royal-maroon);"><i class="fa-solid fa-wind"></i></div>
                        <div>
                            <h3 class="card-title">Pahadi Bansuri Dhun</h3>
                            <span class="card-tag">Shivalik Pastoral Flute</span>
                        </div>
                    </div>
                    <p class="card-description">Mesmerizing mountain bamboo flute melody evoking the serenity of Shivalik pine valleys and high pastures.</p>
                </div>
                <div class="video-container">
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/Ln6PTV91OT4" title="Pahadi Flute Dhun" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- Card 4: Dogri Bakh Vocal Art -->
<div class="archive-card" data-category="bakh">
    <div>
        <div class="card-header-group">
            <div class="card-icon"><i class="fa-solid fa-microphone-lines"></i></div>
            <div>
                <h3 class="card-title">Traditional Dogri Bakh</h3>
                <span class="card-tag">Polyphonic Vocal Tradition</span>
            </div>
        </div>
        <p class="card-description">Rare traditional Dogri A cappella vocal art expressing heroic narrative poetry without any musical instruments.</p>
    </div>
    <div class="video-container">
        <div class="video-responsive">
            <!-- Fixed iframe URL format below -->
            <iframe src="https://www.youtube.com/embed/Lu2hgEaPXwA" title="Traditional Dogri Bakh" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</div>

            <!-- Card 5: Dogri Masala Folk Mix -->
            <div class="archive-card" data-category="song">
                <div>
                    <div class="card-header-group">
                        <div class="card-icon" style="background: var(--bright-maroon); color: #fff;"><i class="fa-solid fa-fire"></i></div>
                        <div>
                            <h3 class="card-title">Dogri Masala Folk Mix</h3>
                            <span class="card-tag">High Energy Festive Beats</span>
                        </div>
                    </div>
                    <p class="card-description">Upbeat Dogri cultural dance mashup featuring traditional dhol rhythm mixed with modern festive folk beats.</p>
                </div>
                <div class="video-container">
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/GCg1sViClYw" title="Dogri High Energy Song" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- Card 6: Classic Chanchalo Kunjua Folk Song -->
            <div class="archive-card" data-category="song">
                <div>
                    <div class="card-header-group">
                        <div class="card-icon"><i class="fa-solid fa-music"></i></div>
                        <div>
                            <h3 class="card-title">Chanchalo Kunjua Legend</h3>
                            <span class="card-tag">Classic Dogri Folk Ballad</span>
                        </div>
                    </div>
                    <p class="card-description">Evergreen romantic Dogri folk narrative ballad of Kunju and Chanchalo, preserved by classic archives.</p>
                </div>
                <div class="video-container">
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/-djtnBLIydE" title="Chanchalo Kunjua Dogri Song" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

            <!-- Card 7: Mubarak Mandi Heritage Documentary -->
            <div class="archive-card" data-category="video">
                <div>
                    <div class="card-header-group">
                        <div class="card-icon"><i class="fa-solid fa-film"></i></div>
                        <div>
                            <h3 class="card-title">Mubarak Mandi Palace</h3>
                            <span class="card-tag">Royal Architectural Tour</span>
                        </div>
                    </div>
                    <p class="card-description">Comprehensive architectural and historical documentary detailing the grand heritage of the royal Dogra palace complex.</p>
                </div>
                <div class="video-container">
                    <div class="video-responsive">
                        <iframe src="https://www.youtube.com/embed/PkDkCf5KoTo" title="Mubarak Mandi Palace Heritage" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>

        </div>

        <!-- Digital Preservation Section -->
        <div class="info-preservation-box">
            <h2>Digital Preservation Protocol</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; color: #444; margin: 0;">
                This repository serves as an <strong>Intangible Cultural Heritage Archive</strong>. Utilizing modern HTML5 & CSS Grid standards, we preserve the traditional devotional Karaks, oral chronicles, mountain flutes, and cultural documentaries of Duggar Land.
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 THE IMPERIAL DOGRA ARCHIVES | MCA PROJECT</p>
    </footer>

    <!-- Category Filter JavaScript -->
    <script>
        function filterArchive(category, btnElement) {
            // Update Active Class on Buttons
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            if(btnElement) {
                btnElement.classList.add('active');
            }

            // Filter Archive Cards
            const cards = document.querySelectorAll('.archive-card');
            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (category === 'all' || cardCat === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>