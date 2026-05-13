<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Golden Thread | Charkha & Khaddi Archive</title>
    <style>
        :root {
            --wood-brown: #4e342e;
            --silk-gold: #b8860b;
            --cotton-white: #f9f7f2;
            --royal-maroon: #5d1010;
        }

        body {
            background-color: #f4f1ea;
            color: #2c2c2c;
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .back-btn {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--royal-maroon);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid var(--silk-gold);
            z-index: 1000;
            box-shadow: 3px 3px 10px rgba(0,0,0,0.2);
            text-transform: uppercase;
            font-size: 0.9em;
        }

        .archive-wrapper {
            width: 85%;
            max-width: 1100px;
            margin: 60px auto;
            background: white;
            padding: 80px 50px;
            border: 1px solid #d1c4a9;
            box-shadow: 0 0 50px rgba(0,0,0,0.05);
        }

        header {
            text-align: center;
            border-bottom: 3px double var(--silk-gold);
            padding-bottom: 40px;
            margin-bottom: 50px;
        }

        h1 {
            font-size: 3.5em;
            color: var(--wood-brown);
            margin: 0;
            letter-spacing: 4px;
        }

        .dropcap {
            float: left;
            font-size: 4.5em;
            line-height: 0.8;
            padding-right: 15px;
            color: var(--royal-maroon);
            font-weight: bold;
        }

        .section-title {
            font-size: 2em;
            color: var(--royal-maroon);
            border-left: 6px solid var(--silk-gold);
            padding-left: 20px;
            margin: 50px 0 30px;
        }

        .heritage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }

        .display-card {
            background: var(--cotton-white);
            border: 1px solid #e0d9c5;
            padding: 20px;
            text-align: center;
        }

        .display-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-bottom: 2px solid var(--silk-gold);
            margin-bottom: 20px;
        }

        .book-content {
            font-size: 1.25em;
            text-align: justify;
            color: #333;
        }

        .info-ribbon {
            background: var(--wood-brown);
            color: #e0d9c5;
            padding: 30px;
            margin-top: 50px;
            border-radius: 2px;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            color: var(--silk-gold);
            font-style: italic;
        }
    </style>
</head>
<body>


<div class="archive-wrapper">
    <header>
        <h1>Dhara di Virasat</h1>
        <p style="font-size: 1.5em; color: var(--silk-gold);">The Rhythm of the Spinning Wheel & The Loom</p>
    </header>

    <section>
        <p class="book-content">
            <span class="dropcap">B</span>efore the machines took over the world, the sound of the <b>Charkha</b> was the background music of every Dogra household. It was not just a tool for spinning wool or cotton; it was a symbol of patience, self-reliance, and the quiet strength of our ancestors. In the hills of Jammu, the Charkha and the <b>Khaddi</b> (Handloom) represented the dignity of labor.
        </p>
    </section>

    <div class="heritage-grid">
        <div class="display-card">
            <img src="culture/charkha.webp" alt="Traditional Charkha">
            <h3 style="color: var(--wood-brown);">The Sacred Charkha</h3>
            <p>Every revolution of the wheel was a prayer. For the Dogra women, it was a source of meditation and economic independence.</p>
        </div>
        <div class="display-card">
            <img src="culture/khaddi.png" alt="Dogra Loom">
            <h3 style="color: var(--wood-brown);">The Artisan's Loom</h3>
            <p>The Khaddi is where the raw thread meets the craftsman's soul, transforming into the sturdy and warm Basohli shawls.</p>
        </div>
    </div>

    <h2 class="section-title">The Art of Hand-Weaving</h2>
    <p class="book-content">
        The Dogra Khaddi is a mechanical marvel of wood and rope. Each movement of the shuttle (<i>Nal</i>) through the warp and weft is a rhythmic dance. The wool sourced from the nomadic Gaddi and Bakarwal tribes was cleaned, carded, and spun at home. This fabric was so durable that it could withstand the harshest winters of the Shivalik and Himalayan ranges, becoming warmer with every wash.
    </p>

    <div class="info-ribbon">
        <h3 style="margin-top: 0;">Did You Know?</h3>
        <ul style="font-size: 1.1em;">
            <li>In ancient Dogra culture, a Charkha was often given as part of a bride's dowry to symbolize her ability to sustain a home.</li>
            <li>Hand-spun yarn (Pattu) has natural air pockets that keep it cooler in summer and warmer in winter compared to factory-made cloth.</li>
            <li>The rhythm of the weaving loom was used by folk poets to compose verses that are still sung in the villages today.</li>
        </ul>
    </div>
    <a href="culture.php" class="back-btn">← Back to Archive</a>

    <footer>
        <p>© 2026 Dogra Heritage Archive | Hand-Woven History of Jammu</p>
    </footer>
</div>

</body>
</html>