<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Sacred Feast | Rajmash & Babru</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Crimson+Pro:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --rajmash-red: #7b1113;
            --babru-gold: #d4a017;
            --thali-silver: #e5e4e2;
            --text-ebony: #2c2c2c;
        }

        body {
            background-color: #fdfaf0;
            color: var(--text-ebony);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .btn-back {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--rajmash-red);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            border: 1px solid var(--babru-gold);
            z-index: 1000;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
        }

        .culinary-wrapper {
            width: 85%;
            max-width: 1000px;
            margin: 60px auto;
            background: white;
            padding: 80px 60px;
            border: 1px solid #e0d5c1;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }

        /* Traditional Border Motif */
        .culinary-wrapper::before {
            content: "";
            position: absolute;
            top: 15px; left: 15px; right: 15px; bottom: 15px;
            border: 2px solid var(--babru-gold);
            opacity: 0.2;
            pointer-events: none;
        }

        header {
            text-align: center;
            margin-bottom: 50px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.2rem;
            color: var(--rajmash-red);
            margin: 0;
            letter-spacing: 4px;
        }

        .sub-header {
            font-style: italic;
            font-size: 1.3rem;
            color: var(--babru-gold);
        }

        .food-hero {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 2px;
            border: 8px solid white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin: 30px 0;
        }

        .narrative-text {
            font-size: 1.4rem;
            text-align: justify;
            margin-bottom: 30px;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5rem;
            line-height: 0.8;
            padding: 10px 15px 0 0;
            color: var(--rajmash-red);
        }

        .pairing-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 50px;
            background: #fffcf5;
            padding: 30px;
            border-top: 3px solid var(--rajmash-red);
        }

        .item-box h3 {
            font-family: 'Cinzel', serif;
            color: var(--rajmash-red);
            font-size: 1.6rem;
            margin-bottom: 10px;
        }

        .serving-note {
            text-align: center;
            margin-top: 60px;
            padding: 40px;
            background: var(--rajmash-red);
            color: white;
            position: relative;
        }

        .serving-note h2 {
            font-family: 'Cinzel', serif;
            margin-top: 0;
        }

        .dogri-blessing {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: var(--babru-gold);
            margin-top: 20px;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            color: var(--babru-gold);
            font-style: italic;
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← The Archive</a>

<div class="culinary-wrapper">
    <header>
        <h1>Rajmash & Babru</h1>
        <p class="sub-header">The Soulful Banquet of the Dogra Thali</p>
    </header>

    <img src="culture/rajmash.jpg" alt="Rajmash " class="food-hero">
    <img src="culture/babru.jpg" alt="Babru " class="food-hero">

    <section>
        <p class="narrative-text">
            <span class="dropcap">T</span>here is a saying in the hills of Jammu that a guest who hasn't tasted <b>Rajmash-Babru</b> hasn't truly visited a Dogra home. This is not just a meal; it is a ritual of hospitality. The Rajmash, specifically sourced from the high-altitude fields of Bhaderwah or Peerah, are slow-cooked for hours until they melt into a thick, velvety gravy, infused with the warmth of local ginger and the tang of dried pomegranate seeds (Anardana).
        </p>
        
        <p class="narrative-text">
            But the Rajmash is lonely without its eternal companion—the <b>Babru</b>. Made from fermented wheat flour, deep-fried to a perfect golden-brown, these puffed delights are the heart of every Dogra celebration. One bite of a warm Babru dipped into the rich Rajmash gravy is enough to transport you back to the smoky kitchens of our grandmothers.
        </p>
    </section>

    <div class="pairing-grid">
        <div class="item-box">
            <h3>Bhaderwahi Rajmash</h3>
            <p>Tiny, red, and packed with flavor. Unlike ordinary beans, these carry the sweetness of the mountain air and the mineral richness of our soil. Cooked with pure Desi Ghee, they are the undisputed kings of the Dogra pantry.</p>
        </div>
        <div class="item-box">
            <h3>Traditional Babru</h3>
            <p>The secret lies in the fermentation. Prepared hours in advance, the dough rises under the watchful eyes of the family elders, ensuring that every Babru is soft on the inside and crisp on the edges.</p>
        </div>
    </div>

    <div class="serving-note">
        <h2>A Tradition of Hospitality</h2>
        <p style="font-size: 1.3rem;">"In our culture, we don't just fill the stomach; we satisfy the soul. Served with a dollop of fresh butter, a piece of jaggery (Gur), and the love of a Dogra host."</p>
        <div class="dogri-blessing">"Tush khao te raazi raho!"</div>
        <p>(Eat and stay blessed/happy!)</p>
    </div>

    <footer>
        <p>© 2026 Dogra Culinary Heritage | Flavors from the Heart of Jammu</p>
    </footer>
</div>

</body>
</html>