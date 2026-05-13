<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Dogras | Heritage & Identity</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal-maroon: #6b1414;
            --antique-gold: #b89550;
            --parchment-white: #fdfaf5;
            --ink-black: #1a1a1a;
        }

        body {
            background-color: #ede6d9;
            color: var(--ink-black);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png'); /* Subtle paper texture */
        }

        /* Fixed Navigation */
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
            border: 1px solid var(--antique-gold);
            z-index: 100;
            transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 4px 4px 15px rgba(0,0,0,0.2);
        }

        .btn-back:hover {
            background: #4a0e0e;
            transform: translateX(5px);
            box-shadow: 6px 6px 20px rgba(0,0,0,0.3);
        }

        /* Manuscript Container */
        .document-scroll {
            width: 85%;
            max-width: 1050px;
            margin: 100px auto;
            background: var(--parchment-white);
            padding: 80px 70px;
            border: 1px solid #d4c8b0;
            box-shadow: 0 0 60px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Decorative Gold Border Corners */
        .document-scroll::before {
            content: "";
            position: absolute;
            top: 15px; left: 15px; right: 15px; bottom: 15px;
            border: 1px solid var(--antique-gold);
            opacity: 0.25;
            pointer-events: none;
        }

        header {
            text-align: center;
            border-bottom: 3px double var(--antique-gold);
            padding-bottom: 40px;
            margin-bottom: 60px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.2rem;
            color: var(--royal-maroon);
            margin: 0;
            letter-spacing: 6px;
            text-transform: uppercase;
        }

        .motto {
            font-style: italic;
            font-size: 1.1rem;
            color: var(--antique-gold);
            margin-top: 15px;
            letter-spacing: 3px;
        }

        /* Book Content Styling */
        .narrative-passage {
            font-size: 1.45rem;
            text-align: justify;
            color: #2c2c2c;
            margin-bottom: 40px;
            hyphens: auto;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5.5rem;
            line-height: 0.7;
            padding: 10px 15px 0 0;
            color: var(--royal-maroon);
            font-weight: bold;
        }

        .portrait-frame {
            width: 100%;
            margin: 60px 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e0d9c5;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            text-align: center;
        }

        .portrait-frame img {
            max-width: 100%;
            height: auto;
            filter: sepia(10%); /* Slight vintage touch */
            border-bottom: 2px solid var(--antique-gold);
        }

        .caption {
            font-style: italic;
            color: #777;
            margin-top: 15px;
            display: block;
            font-size: 1rem;
        }

        /* Heritage Grid */
        .legacy-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-top: 80px;
        }

        .legacy-section h2 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            border-bottom: 1px solid var(--antique-gold);
            padding-bottom: 10px;
            font-size: 1.7rem;
            margin-bottom: 20px;
        }

        .legacy-section p {
            font-size: 1.25rem;
            text-align: justify;
        }

        /* Soulful Closing Section */
        .heart-of-duggar {
            margin-top: 100px;
            padding: 70px 50px;
            background: #fbf8f2;
            border: 1px dashed var(--antique-gold);
            text-align: center;
            position: relative;
        }

        .dogri-verse {
            font-family: 'Cinzel', serif;
            font-size: 2.4rem;
            color: var(--royal-maroon);
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .translation {
            color: var(--antique-gold);
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        footer {
            text-align: center;
            margin-top: 80px;
            color: var(--antique-gold);
            font-size: 0.85rem;
            letter-spacing: 2px;
            border-top: 1px solid #eee;
            padding-top: 30px;
        }

        @media (max-width: 768px) {
            .legacy-grid { grid-template-columns: 1fr; }
            .document-scroll { padding: 50px 30px; }
            h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← ARCHIVE</a>

<div class="document-scroll">
    <header>
        <h1>Duggar Chronicles</h1>
        <p class="motto">VALOR • INTEGRITY • HERITAGE</p>
    </header>

    <section>
        <p class="narrative-passage">
            <span class="dropcap">T</span>he history of the Dogras is not found in modern ledgers, but etched into the rugged cliffs of the Shivalik and whispered by the eternal currents of the Tawi. To be a Dogra is to inherit a legacy of iron-willed honor. For centuries, this resilient clan has served as the sentinel of the North, distinguished by a rare blend of fierce battlefield courage and a quiet, profound humility that reflects the vastness of the mountains.
        </p>
    </section>

    <div class="portrait-frame">
        <img src="culture/dogra and dogran.jpg" alt="Traditional Dogra and Dogran Attire">
        <span class="caption">"A legacy woven in time: The Traditional Ensemble of the Duggar People"</span>
    </div>

    <section class="narrative-passage">
        Our identity is most eloquently expressed through the garments we wear. It is a visual philosophy that mirrors the Shivalik landscape—unassuming at a glance, yet majestic in detail. The hallmark of a Dogra man is his <b>Pagri</b> (Turban), a crown of self-respect that carries the weight of his lineage. Beside him stands the Dogran woman, an embodiment of grace, draped in silhouettes that perfectly balance mountain modesty with a regal, timeless poise.
    </section>

    <div class="legacy-grid">
        <div class="legacy-section">
            <h2>The Dogra Man</h2>
            <p>Defined by his 'Suthan' and 'Kurta', the Dogra man’s attire was born from necessity. Every fold of his Turban is a testament to sacrifice, dyed in the earthy hues of his homeland. This ensemble was meticulously crafted for agility, allowing the mountain warrior to navigate steep terrains while maintaining the noble posture of a guardian.</p>
        </div>
        <div class="legacy-section">
            <h2>The Dogran Woman</h2>
            <p>The moral compass of the household, the Dogran woman’s grace is reflected in her layered 'Suthan' and tailored 'Kurti'. Often adorned with intricate needlework, her attire is a symbol of resilience. Her 'Dupatta' is not merely a veil, but a banner of dignity, draped with a sophistication that has transcended centuries of change.</p>
        </div>
    </div>

    <div class="heart-of-duggar">
        <h2 style="font-family: 'Cinzel', serif; color: var(--royal-maroon); margin-bottom: 20px;">Voice of the Ancestors</h2>
        <p style="font-size: 1.4rem; font-style: italic; margin-bottom: 40px; color: #444;">
            "Our heritage is the rhythm of our breath. It is the story of our fathers' honor, the strength in our mothers' prayers, and the light we pass to our children. Wear it with pride, for it is your soul."
        </p>
        
        <div class="dogri-verse">"Bhulna nahi ki asen Dogre aan.<br> Inna kapda ch sadi ruh basdi hai.<br> Jadu tak eh pehnava hai,<br> tadu tak sadaa Duggar zinda hai."</div>
        <p class="translation">(Never forget that we are Dogras. Our soul resides within these garments. As long as this attire remains, the spirit of Duggar lives on.)</p>

    <footer>
        <p>© 2026 THE ROYAL DUGGAR ARCHIVE | PRESERVING THE ETERNAL IDENTITY</p>
    </footer>
</div>

</body>
</html>