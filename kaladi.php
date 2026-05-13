<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Kaladi | Udhampur's Culinary Pride</title>
    <style>
        :root {
            --milk-cream: #fffdf5;
            --crust-gold: #d4a017;
            --royal-red: #7b1113;
            --deep-brown: #3e2723;
        }

        body {
            background-color: #f9f6f0;
            color: var(--deep-brown);
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .back-btn {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--royal-red);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid var(--crust-gold);
            z-index: 1000;
            box-shadow: 3px 3px 10px rgba(0,0,0,0.2);
            text-transform: uppercase;
        }

        .archive-container {
            width: 80%;
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 70px;
            border: 1px solid #e0d5c1;
            box-shadow: 0 15px 50px rgba(0,0,0,0.08);
            position: relative;
        }

        .archive-container::before {
            content: '';
            position: absolute;
            top: 10px; left: 10px; right: 10px; bottom: 10px;
            border: 1px solid var(--crust-gold);
            opacity: 0.3;
            pointer-events: none;
        }

        header {
            text-align: center;
            border-bottom: 2px solid var(--crust-gold);
            padding-bottom: 30px;
            margin-bottom: 50px;
        }

        h1 {
            font-size: 3.8em;
            color: var(--royal-red);
            margin: 0;
            letter-spacing: 2px;
            font-family: 'Playfair Display', serif;
        }

        .dropcap {
            float: left;
            font-size: 5.5em;
            line-height: 0.7;
            padding-right: 15px;
            color: var(--royal-red);
            font-weight: bold;
        }

        .story-text {
            font-size: 1.35em;
            text-align: justify;
            color: #2c2c2c;
            margin-bottom: 40px;
        }

        .feature-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border: 10px solid var(--milk-cream);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 30px 0;
        }

        .kaladi-specs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 50px;
        }

        .spec-box {
            background: var(--milk-cream);
            padding: 30px;
            border-left: 5px solid var(--crust-gold);
        }

        .spec-box h3 {
            color: var(--royal-red);
            margin-top: 0;
            font-size: 1.6em;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            font-style: italic;
            color: var(--crust-gold);
        }
    </style>
</head>
<body>

<a href="culture.php" class="back-btn">← Back to Archive</a>

<div class="archive-container">
    <header>
        <h1>Udhampur di Kaladi</h1>
        <p style="font-size: 1.5em; color: var(--crust-gold);">The Legendary Himalayan Cheese</p>
    </header>

    <img src="culture/kaladi.jpeg" alt="The Golden Fried Kaladi" class="feature-image">

    <section>
        <p class="story-text">
            <span class="dropcap">N</span>o journey through the heart of Jammu is complete without the soul-stirring taste of <b>Kaladi</b>. Born in the mist-covered hills of Panchari and Ramnagar in Udhampur, this isn't just cheese—it's a masterpiece of patience. Unlike factory-made products, Kaladi is the result of pure cow or buffalo milk, curdled and sun-dried by the hands of our traditional dairy farmers.
        </p>

        <p class="story-text">
            When it hits the iron <i>Tawa</i>, the magic begins. The outside turns into a crisp, golden-brown crust, while the inside remains creamy, dense, and slightly sour. It is a flavor that carries the essence of the Shivalik pastures, a taste that every Dogra carries in their heart, no matter where in the world they travel.
        </p>
    </section>

    <div class="kaladi-specs">
        <div class="spec-box">
            <h3>The Artisan's Touch</h3>
            <p>Every Kaladi is unique. Hand-stretched and shaped into small rounds, it is allowed to ripen naturally, giving it that signature 'stretchy' texture that rivals the best mozzarella in the world.</p>
        </div>
        <div class="spec-box">
            <h3>The Perfect Pairing</h3>
            <p>Traditionally served hot with a pinch of salt and chili flakes, or tucked inside a crisp local bun (Kulcha), accompanied by a sharp walnut or pomegranate chutney.</p>
        </div>
    </div>

    <div style="margin-top: 50px; padding: 40px; background: #fdfaf5; border: 1px dashed var(--crust-gold); text-align: center;">
        <h2 style="color: var(--royal-red); margin-top: 0;">"Kaladi is not just food; it is an emotion of the hills."</h2>
        <p>From the bustling streets of Udhampur to the royal tables of Jammu, it remains the undisputed king of Dogra street food.</p>
    </div>

    <footer>
        <p>© 2026 Dogra Heritage Archive | The Taste of Udhampur</p>
    </footer>
</div>

</body>
</html>