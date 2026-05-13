<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Winter Soul | Saag & Toda</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --forest-green: #1e392a;
            --maize-gold: #daa520;
            --earth-brown: #4b3621;
            --cream-bg: #fdfaf5;
        }

        body {
            background-color: #f5f2e9;
            color: var(--earth-brown);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .btn-back {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--forest-green);
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            border: 1px solid var(--maize-gold);
            z-index: 1000;
            font-size: 0.8rem;
            box-shadow: 4px 4px 15px rgba(0,0,0,0.1);
        }

        .heritage-document {
            width: 85%;
            max-width: 1000px;
            margin: 80px auto;
            background: var(--cream-bg);
            padding: 90px 70px;
            border: 1px solid #dcd3bd;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        }

        .heritage-document::before {
            content: "";
            position: absolute;
            top: 20px; left: 20px; right: 20px; bottom: 20px;
            border: 1px solid var(--maize-gold);
            opacity: 0.25;
            pointer-events: none;
        }

        header {
            text-align: center;
            margin-bottom: 50px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            color: var(--forest-green);
            margin: 0;
            letter-spacing: 5px;
        }

        .sub-text {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--maize-gold);
            letter-spacing: 3px;
        }

        .hero-frame {
            width: 100%;
            height: 500px;
            overflow: hidden;
            margin: 40px 0;
            border: 10px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .hero-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .narrative {
            font-size: 1.45rem;
            text-align: justify;
            margin-bottom: 40px;
            color: #2c2c2c;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5.5rem;
            line-height: 0.7;
            padding: 10px 15px 0 0;
            color: var(--forest-green);
        }

        .flavor-profile {
            background: #fbf8f2;
            border-left: 5px solid var(--maize-gold);
            padding: 40px;
            margin: 60px 0;
            font-style: italic;
            font-size: 1.35rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 60px;
        }

        .detail-box h3 {
            font-family: 'Cinzel', serif;
            color: var(--forest-green);
            font-size: 1.6rem;
            border-bottom: 1px solid var(--maize-gold);
            padding-bottom: 10px;
        }

        .closing-section {
            margin-top: 80px;
            text-align: center;
            border-top: 2px double var(--maize-gold);
            padding-top: 50px;
        }

        .dogri-line {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--forest-green);
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            color: #999;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← THE ARCHIVE</a>

<div class="heritage-document">
    <header>
        <p class="sub-text">The Winter Warmth of Duggar</p>
        <h1>Saag & Toda</h1>
    </header>

    <div class="hero-frame">
        <img src="culture/saag and toda.jpg" alt="Traditional Saag and Toda">
    </div>

    <section>
        <p class="narrative">
            <span class="dropcap">T</span>here is a peculiar magic in the Shivalik winters—a chill that is best fought not with woolens, but with the warmth of a mitti-ka-chulla. As the mustard greens simmer slowly in a brass pot, the air begins to heavy with the earthy scent of garlic and ginger being crushed. This is <b>Saag</b>, the humble green gold of Jammu, prepared with the patience of our ancestors.
        </p>
        
        <p class="narrative">
            But the Saag is a king without a kingdom until it meets the <b>Toda</b>. Hand-patted from golden maize flour (Makki ka Atta), the Toda is slowly cooked on a flat tawa until it chars just enough to carry the smoky soul of the fire. When you break a piece of that warm, crusty Toda and scoop up a dollop of Saag crowned with white homemade butter, the world outside simply disappears.
        </p>
    </section>

    <div class="flavor-profile">
        "It’s the sound of the 'Tadka' sizzling in desi ghee and the first steam rising from the leaf-plate. It’s about family sitting around the hearth, sharing stories as the butter melts into the greens. This isn't just nutrition; it's our heritage serving us love on a plate."
    </div>

    <div class="detail-grid">
        <div class="detail-box">
            <h3>The Earthy Saag</h3>
            <p>Gathered from the fields at dawn, the mustard leaves are cleaned and slow-cooked for hours. The secret lies in the 'Ghotna' (hand-mashing), which creates that velvety texture no machine can ever replicate.</p>
        </div>
        <div class="detail-box">
            <h3>The Golden Toda</h3>
            <p>Making a Toda is an art of the palms. Without a rolling pin, our elders pat the dough into a perfect circle, ensuring it’s thick enough to hold the richness of the greens and crisp enough to bite into.</p>
        </div>
    </div>

    <div class="closing-section">
        <div class="dogri-line">"Khao Saag te Toda, bano hadiyan da joda"</div>
        <p style="font-size: 1.1rem; color: var(--maize-gold); font-weight: bold; text-transform: uppercase;">(The strength of our land in every bite)</p>
        <p style="font-style: italic; margin-top: 20px;">A winter legacy, from our fields to your soul.</p>
    </div>

    <footer>
        <p>© 2026 DOGRA CULINARY ARCHIVE | PRESERVING THE TASTE OF JAMMU</p>
    </footer>
</div>

</body>
</html>