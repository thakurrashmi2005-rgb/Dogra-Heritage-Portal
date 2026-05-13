<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Tangy Soul | Ambal & Ohriya Heritage</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --ambal-orange: #d35400;
            --mustard-yellow: #e1ad01;
            --royal-brown: #3e2723;
            --paper-cream: #f9f7f2;
        }

        body {
            background-color: #f1ede4;
            color: var(--royal-brown);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .btn-back {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--ambal-orange);
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            border: 1px solid var(--mustard-yellow);
            z-index: 1000;
            font-size: 0.8rem;
            letter-spacing: 1px;
            box-shadow: 3px 3px 10px rgba(0,0,0,0.1);
        }

        .archive-scroll {
            width: 85%;
            max-width: 1000px;
            margin: 80px auto;
            background: var(--paper-cream);
            padding: 100px 80px;
            border: 1px solid #dcd3bd;
            position: relative;
            box-shadow: 0 15px 45px rgba(0,0,0,0.08);
        }

        .archive-scroll::before {
            content: "";
            position: absolute;
            top: 15px; left: 15px; right: 15px; bottom: 15px;
            border: 1px solid var(--mustard-yellow);
            opacity: 0.2;
            pointer-events: none;
        }

        header {
            text-align: center;
            margin-bottom: 60px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            color: var(--ambal-orange);
            margin: 0;
            letter-spacing: 4px;
        }

        .tagline {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--mustard-yellow);
            letter-spacing: 2px;
        }

        .hero-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border: 10px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 40px 0;
        }

        .story-passage {
            font-size: 1.45rem;
            text-align: justify;
            margin-bottom: 40px;
            color: #3e2723;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5.5rem;
            line-height: 0.7;
            padding: 10px 15px 0 0;
            color: var(--ambal-orange);
        }

        .feast-dialogue {
            background: #fffcf0;
            border-left: 5px solid var(--ambal-orange);
            padding: 40px;
            margin: 60px 0;
            font-style: italic;
            font-size: 1.35rem;
            border-right: 5px solid var(--mustard-yellow);
        }

        .duo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 60px;
        }

        .duo-box h3 {
            font-family: 'Cinzel', serif;
            color: var(--ambal-orange);
            font-size: 1.6rem;
            border-bottom: 2px solid var(--mustard-yellow);
            padding-bottom: 10px;
        }

        .heart-note {
            text-align: center;
            margin-top: 80px;
            padding-top: 50px;
            border-top: 2px double var(--mustard-yellow);
        }

        .dogri-voice {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--ambal-orange);
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            color: #999;
            font-size: 0.8rem;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← THE ARCHIVE</a>

<div class="archive-scroll">
    <header>
        <p class="tagline">The Heart of the Dogra Dham</p>
        <h1>Ambal & Ohriya</h1>
    </header>

        <img src="culture/ambal.jpg" alt="Ambal and Ohriya - Traditional Dogra Food" class="hero-image">

    <img src="culture/ohriya.webp" alt="Ambal and Ohriya - Traditional Dogra Food" class="hero-image">

    <section>
        <p class="story-passage">
            <span class="dropcap">I</span>magine sitting on a hand-woven mat in a sun-drenched courtyard, the air thick with the scent of wood-fire and spices. In front of you is a leaf-plate, and as the <b>Ambal</b> is poured, its deep, caramel-orange glow tells a story of patience. This isn't just a pumpkin dish; it is a symphony of flavors—the sharpness of tamarind, the sweetness of jaggery, and the earthy crunch of <i>Kalan</i> (lotus stem).
        </p>
        
        <p class="story-passage">
            If Ambal is the sweetness of our celebrations, then <b>Ohriya</b> is the soul's fire. A fermented masterpiece of curd and mustard seeds (Raai), Ohriya is that pungent, tangy companion that awakens the senses. It is prepared days in advance, allowing the mustard to release its signature 'kick'—a taste that every Dogra identifies with home, heritage, and the warmth of kinship.
        </p>
    </section>

    <div class="feast-dialogue">
        "Listen to the elders at any Dham, and they will tell you—a feast may have many dishes, but it is the Ambal that settles the soul and the Ohriya that cleanses the palate. Without them, the plate is just food; with them, it is a blessing."
    </div>

    <div class="duo-grid">
        <div class="duo-box">
            <h3>The Tangy Ambal</h3>
            <p>Slow-cooked in iron cauldrons, our Ambal is legendary. The balance of <i>Khatta-Meetha</i> is achieved not by a recipe, but by the 'Andaza' (intuition) of the chef, ensuring every bite carries the essence of Jammu's tradition.</p>
        </div>
        <div class="duo-box">
            <h3>The Sharp Ohriya</h3>
            <p>Ohriya is a labor of time. The curd is infused with crushed raai and left to breathe, creating a natural fermentation that is as healthy for the body as it is delightful for the tongue.</p>
        </div>
    </div>

    <div class="heart-note">
        <div class="dogri-voice">"Ambal khattiya, te Ohriya teekha"</div>
        <p style="font-size: 1.2rem; color: var(--mustard-yellow); font-weight: bold; text-transform: uppercase;">(A balance of sweetness and fire, just like the Dogra spirit)</p>
        <p style="font-style: italic; margin-top: 20px;">Shared with love, remembered forever.</p>
    </div>

    <footer>
        <p>© 2026 DOGRA CULINARY ARCHIVE | SAVORING THE SHIVALIK FLAVORS</p>
    </footer>
</div>

</body>
</html>