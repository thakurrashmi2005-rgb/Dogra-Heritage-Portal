<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Vāṇī Archive | Imperial Echoes of Duggar</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Faustina:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- Standard Royal Navigation (Same as yours) --- */
        .royal-nav {
            background: linear-gradient(135deg, #4a0404 0%, #8b0000 50%, #4a0404 100%);
            padding: 20px 0;
            text-align: center;
            border-bottom: 5px double #d4af37;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
        }

        .nav-container {
            width: 98%; margin: 0 auto; display: flex; justify-content: center; align-items: center; gap: 20px;
        }

        .royal-nav a {
            color: #fdf6e3; font-family: 'Cinzel', serif; font-size: 22px; font-weight: 700;
            text-decoration: none; text-transform: uppercase; padding: 8px 12px; transition: 0.3s;
        }

        .royal-nav a:hover { color: #d4af37; text-shadow: 0 0 10px rgba(212, 175, 55, 0.7); }

        /* --- Standalone Page Styling --- */
        body {
            margin: 0; padding: 0;
            background-color: #fdf6e3;
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png'); /* Real Paper Texture */
            font-family: 'Faustina', serif;
            color: #333;
        }

        .hero-section {
            background: linear-gradient(rgba(74, 4, 4, 0.8), rgba(74, 4, 4, 0.8)), 
                        url('https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&q=80'); /* Professional Background */
            background-size: cover;
            background-position: center;
            padding: 100px 20px;
            text-align: center;
            color: #fdf6e3;
            border-bottom: 10px solid #d4af37;
        }

        .hero-section h1 {
            font-family: 'Cinzel Decorative', cursive;
            font-size: 4rem;
            margin: 0;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.5);
        }

        .archive-grid {
            max-width: 1200px;
            margin: -50px auto 80px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .archive-card {
            background: white;
            border: 1px solid #d4c5a9;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-top: 5px solid #d4af37;
        }

        .archive-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(74, 4, 4, 0.15);
        }

        .card-icon {
            background: #4a0404;
            color: #d4af37;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .audio-player {
            background: #f9f4e8;
            padding: 15px;
            border-radius: 50px;
            border: 1px solid #d4af37;
            margin-top: 20px;
        }

        .video-container {
            margin-top: 20px;
            border: 4px solid #fff;
            outline: 1px solid #d4af37;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        footer {
            background: #4a0404;
            color: #f1d592;
            text-align: center;
            padding: 40px;
            font-family: 'Cinzel', serif;
            border-top: 5px solid #d4af37;
        }
    </style>
</head>
<body>

    <nav class="royal-nav">
        <div class="nav-container">
            <a href="index.php">Home</a>
            <a href="map.php">Map</a>
            <a href="history.php">History</a>
            <a href="culture.php">Culture</a>
            <a href="vani-archive.php" style="color: #d4af37;">Vāṇī Archive</a>
            <a href="heritage.php">Heritage</a>
            <a href="rulers.php">Rulers</a>
            <a href="admin.php">Admin</a>
        </div>
    </nav>

    <header class="hero-section">
        <h1>The Vāṇī Archive</h1>
        <p style="font-size: 1.5rem; font-style: italic;">"Preserving the Heartbeat of the Shivaliks through Sound & Vision"</p>
    </header>

    <main style="padding-top: 50px;">
        
        <div class="archive-grid">
            
            <div class="archive-card">
                <div class="card-icon"><i class="fa fa-microphone-lines"></i></div>
                <h3 style="font-family: 'Cinzel', serif; color: #4a0404; font-size: 1.6rem; margin: 0;">Traditional Bakh</h3>
                <p style="margin-top: 15px; line-height: 1.6;">The hauntingly beautiful vocal melody of the Dogra hills. Performed without instruments, it echoes the emotions of the mountains.</p>
                <div class="audio-player">
                    <audio controls style="width: 100%; height: 35px;">
                        <source src="https://www.learningpundits.com/library/audio/Dogri_Folk_Song.mp3" type="audio/mpeg">
                    </audio>
                </div>
            </div>

            <div class="archive-card" style="border-top-color: #4a0404;">
                <div class="card-icon" style="background: #b8860b; color: #4a0404;"><i class="fa fa-music"></i></div>
                <h3 style="font-family: 'Cinzel', serif; color: #4a0404; font-size: 1.6rem; margin: 0;">Karak Ballads</h3>
                <p style="margin-top: 15px; line-height: 1.6;">Epic ballads of martyrs and legends like Bawa Jittoo. Sung by Jogis to preserve stories of sacrifice and valour.</p>
                <div class="audio-player" style="border-color: #4a0404;">
                    <audio controls style="width: 100%; height: 35px;">
                        <source src="https://gaana.com/song/teri-jai-howe-bawe-aali" type="audio/mpeg">
                    </audio>
                </div>
            </div>

            <div class="archive-card">
                <div class="card-icon"><i class="fa-solid fa-film"></i></div>
                <h3 style="font-family: 'Cinzel', serif; color: #4a0404; font-size: 1.6rem; margin: 0;">Mubarak Mandi Tour</h3>
                <p style="margin-top: 15px;">A cinematic exploration of the Royal Seat of Jammu, documenting its architectural splendor and historical decay.</p>
                <div class="video-container">
                    <div style="position: relative; padding-bottom: 56.25%; height: 0;">
                        <iframe style="position: absolute; top:0; left: 0; width: 100%; height: 100%;" 
                                src="https://www.youtube.com/embed/S2qUeE0Y63E" 
                                frameborder="0" allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>

        </div>

        <div style="max-width: 800px; margin: 0 auto 100px; text-align: center; background: white; padding: 40px; border: 1px solid #d4af37; border-radius: 4px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h2 style="font-family: 'Cinzel', serif; color: #4a0404;">Digital Preservation Logic</h2>
            <p style="font-size: 1.2rem; line-height: 1.8;">
                This archive serves as an **Intangible Heritage Repository**. We use HTML5 Media APIs and specialized CSS rendering to ensure that the oral chronicles of Duggar Land are preserved for generations. Each media file is synchronized with the <em>Imperial Scriptorium</em> for authentic metadata tracking.
            </p>
        </div>

    </main>

    <footer>
        <p>&copy; 2024 THE IMPERIAL DOGRA ARCHIVES | MCA PROJECT</p>
    </footer>

</body>
</html>