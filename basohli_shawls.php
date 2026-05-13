<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Weave of Basohli | Royal Dogra Shawls</title>
    <style>
        :root {
            --wool-white: #fdfbf7;
            --heritage-red: #6b1414;
            --border-gold: #b89550;
            --text-charcoal: #332d2d;
        }

        body {
            background-color: #f5f2ed;
            color: var(--text-charcoal);
            font-family: 'Palatino', 'Georgia', serif;
            margin: 0;
            padding: 0;
            line-height: 1.9;
        }

        .back-nav {
            position: fixed;
            top: 20px;
            left: 20px;
            background: var(--heritage-red);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid var(--border-gold);
            z-index: 1000;
            text-transform: uppercase;
            font-size: 0.85em;
            letter-spacing: 1px;
        }

        .manuscript-box {
            width: 85%;
            max-width: 1000px;
            margin: 60px auto;
            background: white;
            padding: 80px 60px;
            border: 1px solid #d4c8b0;
            box-shadow: 0 0 40px rgba(0,0,0,0.05);
            position: relative;
        }

        /* Royal Corners */
        .manuscript-box::before {
            content: '❦';
            position: absolute;
            top: 20px; left: 20px;
            color: var(--border-gold);
            font-size: 2em;
        }

        header {
            text-align: center;
            border-bottom: 1px solid var(--border-gold);
            padding-bottom: 30px;
            margin-bottom: 50px;
        }

        h1 {
            font-size: 3.2em;
            color: var(--heritage-red);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .dropcap {
            float: left;
            font-size: 5em;
            line-height: 0.7;
            padding: 8px 12px 0 0;
            color: var(--heritage-red);
            font-weight: bold;
        }

        .shawl-hero {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border: 1px solid var(--border-gold);
            margin: 30px 0;
        }

        .book-passage {
            font-size: 1.3em;
            text-align: justify;
            color: #444;
            margin-bottom: 30px;
        }

        .craft-details {
            display: flex;
            gap: 30px;
            margin-top: 40px;
            background: var(--wool-white);
            padding: 30px;
            border-top: 4px solid var(--heritage-red);
        }

        .detail-item h3 {
            color: var(--heritage-red);
            margin-top: 0;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            border-top: 1px solid #eee;
            padding-top: 20px;
            color: var(--border-gold);
            font-style: italic;
        }
    </style>
</head>
<body>

<a href="culture.php" class="back-nav">← Return to Archive</a>

<div class="manuscript-box">
    <header>
        <h1>Basohli Shawls</h1>
        <p style="font-size: 1.3em; font-style: italic; color: var(--border-gold);">"The Warmth of Shivalik in Every Thread"</p>
    </header>

    <img src="culture/basholi shawls.jpg" alt="Basohli Handwoven Shawl" class="shawl-hero">

    <section>
        <p class="book-passage">
            <span class="dropcap">I</span>n the quiet town of Basohli, where the Ravi river whispers ancient tales, there lives a craft that turns simple wool into a royal embrace. The <b>Basohli Shawl</b> is not a product of machines; it is a labor of love, woven on traditional handlooms that have been clicking in the same rhythmic pattern for centuries.
        </p>
        
        <p class="book-passage">
            Each shawl is a canvas. The artisans, with their calloused hands and sharp eyes, weave the essence of the hills into every inch. Unlike factory-made wraps, a Basohli shawl carries the "Dua" (blessing) of the weaver. It is said that no two shawls are ever truly the same, for each carry the mood and the heartbeat of the person who sat behind the loom for weeks to create it.
        </p>
    </section>

    <div class="craft-details">
        <div class="detail-item">
            <h3>Purity of Wool</h3>
            <p>Sourced from the high-altitude sheep of the Himalayas, the wool is hand-spun to ensure that the natural oils are preserved, providing a warmth that is both light and deep.</p>
        </div>
        <div class="detail-item">
            <h3>The Basohli Motif</h3>
            <p>From the subtle borders to the intricate patterns, the designs are inspired by the local flora and the world-famous Basohli paintings, blending two great arts into one.</p>
        </div>
    </div>

    <section style="margin-top: 40px; border-left: 3px solid var(--border-gold); padding-left: 20px; font-style: italic;">
        <p class="book-passage">
            "When you wear a Basohli shawl, you don't just wear a garment. You wrap yourself in the history of the Duggar land, the struggle of the weaver, and the timeless elegance of the Shivalik hills."
        </p>
    </section>

    <footer>
        <p>© 2026 Dogra Heritage Archive | Authenticated Basohli Handloom Legacy</p>
    </footer>
</div>

</body>
</html>