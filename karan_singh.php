<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Scholar Prince | Dr. Karan Singh</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal-indigo: #1a237e;
            --antique-gold: #b89550;
            --soft-ivory: #fcfaf2;
            --text-ebony: #121212;
        }

        body {
            background-color: #f4f4f4;
            color: var(--text-ebony);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            line-height: 1.8;
        }

        .btn-back {
            position: fixed;
            top: 30px;
            left: 30px;
            background: var(--royal-indigo);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 2px;
            border: 1px solid var(--antique-gold);
            z-index: 1000;
        }

        header {
            height: 50vh;
            background: linear-gradient(rgba(26, 35, 126, 0.8), rgba(26, 35, 126, 0.8)), url('culture/karan_singh_library.jpg');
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

        .scholar-tag {
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            color: var(--antique-gold);
            margin-top: 15px;
            letter-spacing: 4px;
        }

        .archive-scroll {
            width: 85%;
            max-width: 1050px;
            margin: -60px auto 80px;
            background: var(--soft-ivory);
            padding: 100px 80px;
            border: 1px solid #d4c8b0;
            box-shadow: 0 40px 80px rgba(0,0,0,0.15);
            position: relative;
        }

        .archive-scroll::before {
            content: "";
            position: absolute;
            top: 25px; left: 25px; right: 25px; bottom: 25px;
            border: 1px solid var(--antique-gold);
            opacity: 0.2;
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
            color: var(--royal-indigo);
        }

        .portrait-container {
            float: left;
            width: 360px;
            margin: 0 40px 30px 0;
            padding: 15px;
            background: white;
            border: 1px solid #e0d9c5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .portrait-container img {
            width: 100%;
            height: auto;
            border-bottom: 4px solid var(--royal-indigo);
        }

        .achievements-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 60px 0;
        }

        .achievement-box {
            padding: 30px;
            background: #f8f9ff;
            border-top: 3px solid var(--royal-indigo);
        }

        .achievement-box h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-indigo);
            margin-top: 0;
        }

        .spiritual-section {
            margin-top: 60px;
            padding: 50px;
            background: white;
            border: 1px solid #e0d9c5;
            text-align: center;
        }

        .dogri-couplet {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--royal-indigo);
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
            .portrait-container { float: none; width: 100%; margin-bottom: 30px; }
            .achievements-grid { grid-template-columns: 1fr; }
            .archive-scroll { padding: 40px 25px; }
            header h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← THE ARCHIVE</a>

<header>
    <h1>Dr. Karan Singh</h1>
    <p class="scholar-tag">The Rajarshi of the Modern Era</p>
</header>

<div class="archive-scroll">
    
    <section>
        <div class="portrait-container">
            <img src="images/Karan_Singh.jpg" alt="Dr. Karan Singh">
            <p style="text-align: center; font-style: italic; color: #555; margin-top: 10px;">Scholar, Statesman, and Philosopher</p>
        </div>

        <p class="narrative">
            <span class="dropcap">B</span>orn in the splendor of Cannes in 1931 as the heir apparent to the throne of Jammu & Kashmir, Dr. Karan Singh ji’s life has been a bridge between two eras. When the winds of change blew across India, he demonstrated exemplary grace by transitioning from the youngest Regent at eighteen to the first <b>Sadr-i-Riyasat</b> and later the Governor of the State. He chose to trade his crown for the pursuit of knowledge and the service of the Republic.
        </p>

        <p class="narrative">
            A scholar of global repute, his deep dives into the Upanishads and the teachings of Sri Aurobindo have made him one of India’s foremost cultural ambassadors. He is the living embodiment of the Dogra spirit—brave in conviction, rooted in tradition, yet universal in his outlook.
        </p>
    </section>

    <h2>A Legacy of Intellectual Valor</h2>
    <div class="achievements-grid">
        <div class="achievement-box">
            <h3>Global Statesmanship</h3>
            <p>He has served as a Union Minister, India's Ambassador to the United States, and a long-standing Member of Parliament, representing the voice of Jammu with unmatched eloquence on the world stage.</p>
        </div>
        <div class="achievement-box">
            <h3>Guardian of Culture</h3>
            <p>As the Chairman of the <b>Dharmarth Trust</b>, he has meticulously preserved the temples and spiritual heritage founded by his ancestors, ensuring that the 'City of Temples' retains its sacred soul.</p>
        </div>
        <div class="achievement-box">
            <h3>Literary Genius</h3>
            <p>With dozens of books to his credit—from his autobiography to profound philosophical treatises—he has enriched the world's library with the wisdom of the Shivaliks.</p>
        </div>
        <div class="achievement-box">
            <h3>Environment & Wildlife</h3>
            <p>An ardent nature lover, he was instrumental in the Project Tiger initiative and remains a strong voice for the preservation of the pristine ecology of the Himalayan region.</p>
        </div>
    </div>

    <div class="spiritual-section">
        <h3 style="font-family: 'Cinzel', serif; color: var(--royal-indigo);">Wisdom of the Shivaliks</h3>
        <p style="font-size: 1.35rem; font-style: italic; color: #444;">
            "Traditional values are the roots that hold us, but modern education is the wings that allow us to fly. A true Dogra is one who can hold both with equal pride."
        </p>
        <div class="dogri-couplet">"Vidya, Vivek, te Veerta"</div>
        <p style="color: var(--antique-gold); font-weight: bold; text-transform: uppercase;">(Knowledge, Wisdom, and Valor — The True Dogra Way)</p>
    </div>

    <footer>
        © 2026 ROYAL DOGRA ARCHIVE | HONORING THE SCHOLAR PRINCE OF DUGGAR
    </footer>
</div>

</body>
</html>