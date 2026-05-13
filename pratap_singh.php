<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Reformer | Maharaja Pratap Singh Bahadur</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal-blue: #1a237e;
            --antique-gold: #c5a059;
            --paper-cream: #fdfaf5;
            --deep-ink: #101010;
        }

        body {
            background-color: #f0f0f0;
            color: var(--deep-ink);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            line-height: 1.8;
        }

        /* Fixed Navigation */
        .btn-back {
            position: fixed;
            top: 30px;
            left: 30px;
            background: var(--royal-blue);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 2px;
            border: 1px solid var(--antique-gold);
            z-index: 100;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* Royal Header Section */
        header {
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('culture/pratap_singh_palace.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            border-bottom: 5px solid var(--antique-gold);
        }

        header h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            margin: 0;
            letter-spacing: 6px;
        }

        .title-sub {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--antique-gold);
            letter-spacing: 3px;
            margin-top: 10px;
        }

        /* Document Container */
        .archive-container {
            width: 85%;
            max-width: 1050px;
            margin: -80px auto 80px;
            background: var(--paper-cream);
            padding: 90px 75px;
            border: 1px solid #d4c8b0;
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
            position: relative;
        }

        .archive-container::before {
            content: "";
            position: absolute;
            top: 25px; left: 25px; right: 25px; bottom: 25px;
            border: 1px solid var(--antique-gold);
            opacity: 0.3;
            pointer-events: none;
        }

        /* Narrative & Content */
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
            color: var(--royal-blue);
        }

        .portrait-frame {
            float: left;
            width: 380px;
            margin: 0 40px 30px 0;
            padding: 15px;
            background: white;
            border: 1px solid #e0d9c5;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .portrait-frame img {
            width: 100%;
            height: auto;
            border-bottom: 4px solid var(--royal-blue);
        }

        /* Progress Grid */
        .reform-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 60px 0;
        }

        .reform-card {
            padding: 30px;
            background: #f7f9ff;
            border-top: 3px solid var(--royal-blue);
        }

        .reform-card h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-blue);
            margin-top: 0;
        }

        /* The Heartfelt Legacy */
        .spiritual-legacy {
            margin-top: 80px;
            padding: 50px;
            background: #fff;
            border: 1px solid #e0d9c5;
            text-align: center;
        }

        .dogri-line {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--royal-blue);
            margin-top: 20px;
        }

        footer {
            text-align: center;
            padding: 50px;
            color: #888;
            font-size: 0.9rem;
            letter-spacing: 2px;
        }

        @media (max-width: 768px) {
            .portrait-frame { float: none; width: 100%; margin: 0 0 30px 0; }
            .reform-grid { grid-template-columns: 1fr; }
            .archive-container { padding: 50px 30px; }
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← THE ARCHIVE</a>

<header>
    <h1>Maharaja Pratap Singh</h1>
    <p class="title-sub">The Pioneer of Modern Jammu & Kashmir</p>
</header>

<div class="archive-container">
    
    <section>
        <div class="portrait-frame">
            <img src="images/Pratap_Singh.jpeg" alt="Maharaja Pratap Singh Bahadur">
            <p style="text-align: center; font-style: italic; color: #555; margin-top: 10px;">Maharaja Pratap Singh (Reign: 1885–1925)</p>
        </div>

        <p class="narrative">
            <span class="dropcap">T</span>he reign of Maharaja Pratap Singh is remembered as a cornerstone of progress and spiritual rejuvenation for the Duggar land. A ruler of immense simplicity and deep religious conviction, he was the architect who bridged the gap between the medieval and the modern. His vision transformed the State into one of the most developed regions of Northern India during the late 19th and early 20th centuries.
        </p>

        <p class="narrative">
            Unlike many of his contemporaries, the Maharaja was known for his accessibility to the common folk. He believed that the strength of the Crown lay in the welfare of its subjects. It was under his patronage that the <b>Jhelum Valley Road</b> was completed—a marvel of engineering that opened the soul of the mountains to the world.
        </p>
    </section>

    <h2>The Era of Great Reforms</h2>
    <div class="reform-grid">
        <div class="reform-card">
            <h3>Infrastructure & Connectivity</h3>
            <p>He brought the first Railway line to Jammu (the Sialkot-Jammu link) in 1890, revolutionizing trade. His reign also saw the construction of the Banihal Cart Road, connecting the two capitals forever.</p>
        </div>
        <div class="reform-card">
            <h3>Education & Health</h3>
            <p>The establishment of the <b>Prince of Wales College</b> (now GGM Science College) in Jammu and major hospitals like SMGS are a testament to his focus on the intellectual and physical well-being of his people.</p>
        </div>
        <div class="reform-card">
            <h3>Agricultural Prosperity</h3>
            <p>By introducing the Ranbir Canal, the largest irrigation project of its time in Jammu, he turned the arid plains into fertile breadbaskets, ensuring that no Dogra home remained hungry.</p>
        </div>
        <div class="reform-card">
            <h3>Spiritual Patronage</h3>
            <p>A devout soul, he completed the majestic Raghunath Temple complex started by his ancestors, making Jammu the 'City of Temples' in its truest sense.</p>
        </div>
    </div>

    <div class="spiritual-legacy">
        <h3 style="font-family: 'Cinzel', serif; color: var(--royal-blue);">A Soulful Reflection</h3>
        <p style="font-size: 1.3rem; font-style: italic; color: #444;">
            "His life was a prayer of service. While he built roads and bridges of stone, his greatest achievement was building a bridge of trust between the King and the People."
        </p>
        <div class="dogri-line">"Rajneeti ch dharam, te dharme ch daya"</div>
        <p style="color: var(--antique-gold); font-weight: bold; text-transform: uppercase;">(Religion in Politics, and Compassion in Religion)</p>
    </div>

    <footer>
        © 2026 ROYAL DOGRA ARCHIVE | HONORING THE MODERN ARCHITECT OF DUGGAR
    </footer>
</div>

</body>
</html>