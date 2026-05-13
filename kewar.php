<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Lace | Dogra Kewar</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --kewar-gold: #d4a017;
            --royal-maroon: #5d1010;
            --parchment: #fdfaf5;
            --ink-black: #1a1a1a;
        }

        body {
            background-color: #f5f2e9;
            color: var(--ink-black);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        /* Professional Back Button */
        .btn-back {
            position: fixed;
            top: 30px;
            left: 30px;
            background: var(--royal-maroon);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 2px;
            border: 1px solid var(--kewar-gold);
            z-index: 100;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #4a0e0e;
            transform: scale(1.05);
        }

        /* Main Content Container */
        .heritage-scroll {
            width: 85%;
            max-width: 1000px;
            margin: 80px auto;
            background: var(--parchment);
            padding: 100px 80px;
            border: 1px solid #dcd3bd;
            position: relative;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
        }

        /* Decorative Corners */
        .heritage-scroll::before {
            content: "";
            position: absolute;
            top: 20px; left: 20px; right: 20px; bottom: 20px;
            border: 2px solid var(--kewar-gold);
            opacity: 0.2;
            pointer-events: none;
        }

        header {
            text-align: center;
            border-bottom: 3px double var(--kewar-gold);
            padding-bottom: 40px;
            margin-bottom: 60px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            color: var(--royal-maroon);
            margin: 0;
            letter-spacing: 6px;
        }

        .welcome-note {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--kewar-gold);
            margin-top: 10px;
            text-transform: uppercase;
        }

        /* Narrative Section */
        .narrative {
            font-size: 1.45rem;
            text-align: justify;
            margin-bottom: 40px;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5.5rem;
            line-height: 0.7;
            padding: 10px 15px 0 0;
            color: var(--royal-maroon);
        }

        /* Image Display */
        .kewar-frame {
            width: 100%;
            margin: 50px 0;
            padding: 15px;
            background: #fff;
            border: 1px solid #e0d9c5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .kewar-frame img {
            max-width: 100%;
            height: auto;
            border-bottom: 3px solid var(--kewar-gold);
        }

        /* Highlight Boxes */
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 60px;
        }

        .detail-box h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            border-bottom: 1px solid var(--kewar-gold);
            padding-bottom: 10px;
        }

        /* Soulful Closing */
        .heartfelt-closing {
            margin-top: 80px;
            padding: 60px;
            background: #fbf8f2;
            border: 1px dashed var(--kewar-gold);
            text-align: center;
        }

        .dogri-line {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--royal-maroon);
            margin-bottom: 15px;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            color: #999;
            font-size: 0.9rem;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← RETURN TO ARCHIVE</a>

<div class="heritage-scroll">
    <header>
        <p class="welcome-note">A Guest is Our Pride</p>
        <h1>Royal Kewar</h1>
    </header>

    <section>
        <p class="narrative">
            <span class="dropcap">A</span>s you step into the heart of a Dogra household, the first thing you will notice is the warmth—not just of the hearth, but of the welcome. In our culture, hospitality is an art, and <b>Kewar</b> is its most delicate masterpiece. This lace-like, fermented bread is a symbol of patience, skill, and the deep love we have for our guests. 
        </p>
        
        <p class="narrative">
            Making a perfect Kewar is like weaving a golden web. It is a ritual of the early morning, where fermented batter is drizzled with precision into a hot cauldron, creating hundreds of tiny pores that catch the light and the flavors of the feast. It is light as air, yet rich with the history of the Shivalik hills.
        </p>
    </section>

    <div class="kewar-frame">
        <img src="culture/kewar.jpg" alt="Traditional Dogra Kewar">
        <p style="font-style: italic; color: #777; margin-top: 15px;">"The intricate jaal (web) of a perfectly prepared Kewar—a hallmark of Dogra culinary excellence."</p>
    </div>

    <div class="details-grid">
        <div class="detail-box">
            <h3>The Art of Fermentation</h3>
            <p>Kewar is a labor of time. The batter is left to breathe and ferment until it reaches a consistency that only an experienced Dogra hand can recognize. It is this natural process that gives Kewar its signature tang and ethereal texture.</p>
        </div>
        <div class="detail-box">
            <h3>A Shahi Welcome</h3>
            <p>Traditionally served at weddings and special gatherings, Kewar is the crown of the Dogra Thali. Paired with honey, curd, or rich gravies, it reflects the royal aesthetic that runs through our everyday lives.</p>
        </div>
    </div>

    <div class="heartfelt-closing">
        <p style="font-size: 1.4rem; font-style: italic; margin-bottom: 30px; color: #444;">
            "Whenever a guest arrives, we don't just share our bread; we share our soul. We welcome you with open arms and a plate of the finest Kewar."
        </p>
        <div class="dogri-line">"Aao tush mitha muhan karo, sadi dharti de swaad khao"</div>
        <p style="color: var(--kewar-gold); font-weight: bold; text-transform: uppercase;">(Come, sweeten your palate and taste the soul of our land)</p>
    </div>

    <footer>
        <p>© 2026 THE DOGRA HERITAGE ARCHIVE | CULINARY EXCELLENCE PRESERVED</p>
    </footer>
</div>

</body>
</html>