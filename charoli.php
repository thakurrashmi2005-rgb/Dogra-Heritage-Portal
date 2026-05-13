<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Sacred Sweet | Dogra Charoli</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --saffron-gold: #f4c430;
            --royal-purple: #4a0e0e;
            --cream-white: #fffdf5;
            --text-dark: #2c2c2c;
        }

        body {
            background-color: #f7f3e9;
            color: var(--text-dark);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .btn-back {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--royal-purple);
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            border: 1px solid var(--saffron-gold);
            z-index: 1000;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .heritage-wrapper {
            width: 80%;
            max-width: 950px;
            margin: 80px auto;
            background: var(--cream-white);
            padding: 90px 70px;
            border: 1px solid #d4c8b0;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        }

        /* Royal Manuscript Border */
        .heritage-wrapper::before {
            content: "";
            position: absolute;
            top: 20px; left: 20px; right: 20px; bottom: 20px;
            border: 1px solid var(--saffron-gold);
            opacity: 0.3;
            pointer-events: none;
        }

        header {
            text-align: center;
            margin-bottom: 60px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            color: var(--royal-purple);
            margin: 0;
            letter-spacing: 5px;
        }

        .occasion-tag {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--saffron-gold);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .dish-image {
            width: 100%;
            height: 480px;
            object-fit: cover;
            border: 1px solid var(--saffron-gold);
            margin: 40px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .narrative-content {
            font-size: 1.45rem;
            text-align: justify;
            margin-bottom: 40px;
            color: #333;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5.5rem;
            line-height: 0.7;
            padding: 10px 15px 0 0;
            color: var(--royal-purple);
        }

        .tradition-box {
            background: #fdfaf0;
            border-left: 5px solid var(--saffron-gold);
            padding: 40px;
            margin-top: 60px;
            font-style: italic;
            font-size: 1.3rem;
        }

        .ingredient-note {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 60px;
            border-top: 1px solid #eee;
            padding-top: 40px;
        }

        .note-item h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-purple);
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .heartfelt-footer {
            margin-top: 80px;
            text-align: center;
            border-top: 2px double var(--saffron-gold);
            padding-top: 50px;
        }

        .dogri-blessing {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--royal-purple);
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #999;
            font-size: 0.9rem;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← BACK TO ARCHIVE</a>

<div class="heritage-wrapper">
    <header>
        <p class="occasion-tag">A Celebration of Sweetness</p>
        <h1>Dogra Charoli</h1>
    </header>

    <img src="culture/charoli.png" alt="Traditional Dogra Charoli" class="dish-image">

    <section>
        <p class="narrative-content">
            <span class="dropcap">W</span>hen the aroma of roasting flour and pure desi ghee begins to waft through a Dogra courtyard, the heart knows that a special occasion has arrived. <b>Charoli</b> is more than just a traditional dessert; it is the taste of a mother’s blessing and a family’s joy. Often prepared during the sacred ceremonies of birthdays or the arrival of a new soul, it represents the sweetness we wish to pour into the lives of our loved ones.
        </p>
        
        <p class="narrative-content">
            Every grain of Charoli is a testament to the slow, rhythmic art of Dogra cooking. It is a dish that demands patience—roasting the wheat flour until it achieves that perfect, sun-kissed golden hue, then marrying it with the richness of milk, sugar, and the crunch of dried fruits. It is a warm embrace in a bowl, a tradition that has been handed down from one generation of hands to the next.
        </p>
    </section>

    <div class="tradition-box">
        "In our hills, no celebration is complete until the Charoli is served. It is said that the more love you put into the stirring, the sweeter the bond becomes between those who share the meal."
    </div>

    <div class="ingredient-note">
        <div class="note-item">
            <h3>The Golden Roast</h3>
            <p>The secret of a professional Charoli lies in the 'Bhuna'. It must be roasted on a slow flame until the aroma fills the entire house, signaling the neighbors that a celebration is underway.</p>
        </div>
        <div class="note-item">
            <h3>A Shagun (Ritual)</h3>
            <p>Traditionally served in small brass bowls, Charoli is often the first thing shared after a prayer, marking the beginning of festivities with a grateful heart.</p>
        </div>
    </div>

    <div class="heartfelt-footer">
        <div class="dogri-blessing">"Sada mitha mitha muhan rahey"</div>
        <p style="font-size: 1.2rem; color: var(--saffron-gold); text-transform: uppercase; font-weight: bold;">(May our lives always remain sweet and joyful)</p>
        <p style="font-style: italic; margin-top: 20px;">Prepared with love, served with pride.</p>
    </div>

    <footer>
        <p>© 2026 DOGRA HERITAGE ARCHIVE | CULINARY LEGACIES OF JAMMU</p>
    </footer>
</div>

</body>
</html>