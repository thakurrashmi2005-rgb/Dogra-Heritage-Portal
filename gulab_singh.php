<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Founder | Maharaja Gulab Singh Bahadur</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal-saffron: #ff9933;
            --deep-maroon: #5d1010;
            --antique-gold: #c5a059;
            --parchment: #fdfaf5;
        }

        body {
            background-color: #f2eee3;
            color: #1a1a1a;
            font-family: 'Crimson Pro', serif;
            margin: 0;
            line-height: 1.8;
        }

        /* Professional Header with Royal Motif */
        header {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('culture/maharaja_bg.jpg');
            background-size: cover;
            background-position: top;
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
            text-shadow: 3px 3px 10px rgba(0,0,0,0.5);
        }

        .shahi-laqab {
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            color: var(--antique-gold);
            letter-spacing: 4px;
            margin-top: 10px;
        }

        /* Main Document Wrapper */
        .document-wrapper {
            width: 85%;
            max-width: 1050px;
            margin: -100px auto 80px;
            background: var(--parchment);
            padding: 80px 70px;
            border: 1px solid #d4c8b0;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            position: relative;
        }

        .document-wrapper::before {
            content: "";
            position: absolute;
            top: 20px; left: 20px; right: 20px; bottom: 20px;
            border: 1px solid var(--antique-gold);
            opacity: 0.3;
            pointer-events: none;
        }

        /* Section Headings */
        h2 {
            font-family: 'Cinzel', serif;
            color: var(--deep-maroon);
            font-size: 2.2rem;
            border-bottom: 2px solid var(--antique-gold);
            padding-bottom: 10px;
            margin-top: 50px;
        }

        .narrative {
            font-size: 1.45rem;
            text-align: justify;
            margin-bottom: 35px;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5.5rem;
            line-height: 0.7;
            padding: 10px 15px 0 0;
            color: var(--deep-maroon);
        }

        /* Portrait Frame */
        .portrait-container {
            float: right;
            width: 350px;
            margin: 20px 0 30px 40px;
            padding: 15px;
            background: white;
            border: 1px solid #e0d9c5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .portrait-container img {
            width: 100%;
            height: auto;
            border-bottom: 3px solid var(--antique-gold);
        }

        /* Legacy Grid */
        .legacy-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }

        .legacy-box {
            padding: 25px;
            background: #fffcf5;
            border-left: 4px solid var(--deep-maroon);
        }

        /* Closing Verse */
        .shradhanjali {
            margin-top: 80px;
            padding: 50px;
            text-align: center;
            background: #fbf8f2;
            border: 1px dashed var(--antique-gold);
        }

        .dogri-verse {
            font-family: 'Cinzel', serif;
            font-size: 2.4rem;
            color: var(--deep-maroon);
            margin-bottom: 20px;
        }

        .btn-back {
            position: fixed;
            top: 30px;
            left: 30px;
            background: var(--deep-maroon);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 2px;
            border: 1px solid var(--antique-gold);
            z-index: 100;
        }

        footer {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 0.9rem;
            letter-spacing: 2px;
        }

        @media (max-width: 768px) {
            .portrait-container { float: none; width: 100%; margin: 20px 0; }
            .legacy-grid { grid-template-columns: 1fr; }
            .document-wrapper { padding: 40px 25px; width: 90%; }
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← ARCHIVE</a>

<header>
    <h1>Maharaja Gulab Singh</h1>
    <p class="shahi-laqab">The Architect of the Jammu & Kashmir State</p>
</header>

<div class="document-wrapper">
    
    <section>
        <h2>The Lion of Duggar</h2>
        <div class="portrait-container">
            <img src="images/gulab_singh.jpg" alt="Maharaja Gulab Singh">
            <p style="font-style: italic; color: #777; margin-top: 10px;">Maharaja Gulab Singh (1792–1857)</p>
        </div>
        <p class="narrative">
            <span class="dropcap">B</span>orn in the valiant Jamwal clan of the Dogras, Maharaja Gulab Singh was not just a king but a visionary whose strategic brilliance shaped the map of Northern India. His journey from a brave cavalryman in the court of Maharaja Ranjit Singh to the sovereign ruler of the largest princely state is a saga of grit, wisdom, and unyielding determination. 
        </p>
        <p class="narrative">
            He was a diplomat who understood the shifting sands of time. In 1846, through the Treaty of Amritsar, he founded the state of Jammu & Kashmir, uniting diverse regions—from the plains of Jammu to the peaks of Ladakh and the valley of Kashmir—under one banner. It was his leadership that ensured the Dogra flag flew high over the Karakoram ranges.
        </p>
    </section>

    <section>
        <h2>A Legacy of Administration</h2>
        <div class="legacy-grid">
            <div class="legacy-box">
                <h3 style="font-family: 'Cinzel', serif; color: var(--deep-maroon);">The Just Ruler</h3>
                <p>He was known for his 'Dastur-ul-Amal' (Code of Conduct), which focused on land reforms and the protection of the peasantry. His justice was firm, ensuring that even the humblest citizen felt the protection of the Crown.</p>
            </div>
            <div class="legacy-box">
                <h3 style="font-family: 'Cinzel', serif; color: var(--deep-maroon);">The Frontier Guardian</h3>
                <p>Under his command, Dogra generals like Zorawar Singh executed the most daring Himalayan expeditions in history, making Jammu the gateway to Central Asia and securing our northern frontiers forever.</p>
            </div>
        </div>
    </section>

    <section class="narrative" style="margin-top: 50px;">
        To understand the spirit of Jammu is to understand the life of Maharaja Gulab Singh. He built more than just palaces and forts; he built a sense of identity for the Dogras. His patronage of the Raghunath Temple complex remains a testament to his spiritual depth and his desire to make Jammu a center of culture and faith.
    </section>

    <div class="shradhanjali">
        <h2 style="border: none; margin-top: 0;">A Tribute from the Heart</h2>
        <p style="font-size: 1.4rem; font-style: italic; color: #444; margin-bottom: 30px;">
            "He consolidated the scattered pieces of our land into a jewel. We walk on the soil he protected; we breathe the air of the state he founded."
        </p>
        <div class="dogri-verse">"Dhanya ae dharti Duggar di,<br>Dhanya Maharaja Gulab Singh"</div>
        <p style="color: var(--antique-gold); font-weight: bold; text-transform: uppercase;">(Blessed is the land of Duggar, and blessed is the legacy of Maharaja Gulab Singh)</p>
    </div>

    <footer>
        © 2026 ROYAL DOGRA ARCHIVE | PRESERVING THE HISTORY OF OUR FOUNDING FATHER
    </footer>
</div>

</body>
</html>