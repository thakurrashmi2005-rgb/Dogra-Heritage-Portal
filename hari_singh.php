<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Visionary | Maharaja Hari Singh Bahadur</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal-emerald: #004d40;
            --antique-gold: #c5a059;
            --paper-white: #fdfaf5;
            --ink-black: #1a1a1a;
        }

        body {
            background-color: #f5f5f5;
            color: var(--ink-black);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            line-height: 1.8;
        }

        .btn-back {
            position: fixed;
            top: 30px;
            left: 30px;
            background: var(--royal-emerald);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 2px;
            border: 1px solid var(--antique-gold);
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        header {
            height: 55vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('culture/hari_singh_palace.jpg');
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
            font-size: 4rem;
            margin: 0;
            letter-spacing: 8px;
            text-shadow: 2px 2px 15px rgba(0,0,0,0.5);
        }

        .motto {
            font-family: 'Cinzel', serif;
            font-size: 1.3rem;
            color: var(--antique-gold);
            margin-top: 15px;
            letter-spacing: 5px;
            font-weight: bold;
        }

        .document-scroll {
            width: 85%;
            max-width: 1050px;
            margin: -80px auto 80px;
            background: var(--paper-white);
            padding: 90px 75px;
            border: 1px solid #d4c8b0;
            box-shadow: 0 40px 80px rgba(0,0,0,0.2);
            position: relative;
        }

        .document-scroll::before {
            content: "";
            position: absolute;
            top: 25px; left: 25px; right: 25px; bottom: 25px;
            border: 1px solid var(--antique-gold);
            opacity: 0.3;
            pointer-events: none;
        }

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
            color: var(--royal-emerald);
        }

        .portrait-side {
            float: right;
            width: 350px;
            margin: 0 0 30px 40px;
            padding: 15px;
            background: white;
            border: 1px solid #e0d9c5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .portrait-side img {
            width: 100%;
            height: auto;
            border-bottom: 4px solid var(--royal-emerald);
        }

        .reform-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 60px 0;
        }

        .reform-item {
            padding: 30px;
            background: #f0f7f4;
            border-left: 5px solid var(--royal-emerald);
        }

        .reform-item h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-emerald);
            margin-top: 0;
            font-size: 1.4rem;
        }

        .quote-section {
            margin-top: 80px;
            padding: 60px;
            background: #fff;
            border: 1px solid var(--antique-gold);
            text-align: center;
            position: relative;
        }

        .dogri-blessing {
            font-family: 'Cinzel', serif;
            font-size: 2.4rem;
            color: var(--royal-emerald);
            margin-top: 25px;
        }

        footer {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 0.9rem;
            letter-spacing: 2px;
        }

        @media (max-width: 768px) {
            .portrait-side { float: none; width: 100%; margin: 0 0 30px 0; }
            .reform-grid { grid-template-columns: 1fr; }
            .document-scroll { padding: 40px 25px; }
            header h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← ARCHIVE</a>

<header>
    <h1>Maharaja Hari Singh</h1>
    <p class="motto">"JUSTICE IS MY RELIGION"</p>
</header>

<div class="document-scroll">
    
    <section>
        <div class="portrait-side">
            <img src="images/Hari_Singh.jpg" alt="Maharaja Hari Singh">
            <p style="text-align: center; font-style: italic; color: #666; margin-top: 10px;">The Last Sovereign Maharaja (1895–1961)</p>
        </div>

        <p class="narrative">
            <span class="dropcap">M</span>aharaja Hari Singh ji was a ruler whose heart beat for his people and whose mind was ahead of his time. Ascending the throne in 1925, he introduced himself not just as a King, but as a servant of justice. He was a man of iron conviction who stood tall during the most turbulent period of the Indian subcontinent, eventually signing the <b>Instrument of Accession</b> in 1947, forever linking the fate of Jammu & Kashmir with the Republic of India.
        </p>

        <p class="narrative">
            His legacy is not defined by the wars he fought, but by the walls he broke. In an era of rigid social boundaries, he opened the doors of the sacred temples to everyone, regardless of caste, and made primary education compulsory for all children. He was a Dogra who believed that true royalty lies in the upliftment of the downtrodden.
        </p>
    </section>

    <h2>The Pillars of a Modern State</h2>
    <div class="reform-grid">
        <div class="reform-item">
            <h3>Social Equality</h3>
            <p>He was a pioneer of social reform, banning child marriage and opening state departments to all citizens. His decree to allow 'Dalits' into the Raghunath Temple was a revolutionary step for its time.</p>
        </div>
        <div class="reform-item">
            <h3>Patriotism & Accession</h3>
            <p>A true patriot, he famously stated at the Round Table Conference in London that his first loyalty was to his motherland, India. His decision in 1947 secured our place as an integral part of the nation.</p>
        </div>
        <div class="reform-item">
            <h3>The High Court</h3>
            <p>In 1928, he established the High Court of Judicature, ensuring that law and justice were supreme. He believed that even the Maharaja was not above the law of the land.</p>
        </div>
        <div class="reform-item">
            <h3>Village Republics</h3>
            <p>He strengthened the local governance by reviving the 'Panchayat' system, giving power back to the common man in the farthest corners of the Duggar region.</p>
        </div>
    </div>

    <div class="quote-section">
        <h3 style="font-family: 'Cinzel', serif; color: var(--royal-emerald);">A Message to the Future</h3>
        <p style="font-size: 1.5rem; font-style: italic; color: #333;">
            "As a ruler, I have no religion other than Justice. My duty is to protect the weak and ensure that the light of progress reaches every home, from the plains of Jammu to the peaks of Gilgit."
        </p>
        <div class="dogri-blessing">"Sada maan, sada abhimaan — Maharaja Hari Singh"</div>
        <p style="color: var(--antique-gold); font-weight: bold; text-transform: uppercase; letter-spacing: 2px;">(Our Honor, Our Pride — Maharaja Hari Singh)</p>
    </div>

    <footer>
        © 2026 ROYAL DOGRA ARCHIVE | PRESERVING THE LEGACY OF THE PATRIOT KING
    </footer>
</div>

</body>
</html>