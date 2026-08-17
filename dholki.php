<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Dogra Dholki | Rhythms of Duggar</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;800&family=Crimson+Pro:ital,wght@0,400;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-maroon: #6b1414;
            --maroon-dark: #4a0e0e;
            --antique-gold: #b89550;
            --gold-light: #d4c8b0;
            --parchment-white: #fdfaf5;
            --ink-black: #1a1a1a;
            --text-muted: #3a3a3a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: #ede6d9;
            color: var(--ink-black);
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
            line-height: 1.85;
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            -webkit-font-smoothing: antialiased;
        }

        /* Fixed Navigation Back Button */
        .btn-back {
            position: fixed;
            top: 25px;
            left: 25px;
            background: var(--royal-maroon);
            color: #ffffff;
            padding: 10px 22px;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            border: 1px solid var(--antique-gold);
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-back:hover {
            background: var(--maroon-dark);
            color: var(--antique-gold);
            transform: translateX(-3px);
            box-shadow: 0 6px 20px rgba(107, 20, 20, 0.3);
            border-color: #ffffff;
        }

        /* Main Manuscript Container */
        .document-scroll {
            width: 90%;
            max-width: 1050px;
            margin: 80px auto 60px;
            background: var(--parchment-white);
            padding: 80px 75px;
            border: 1px solid var(--gold-light);
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Decorative Gold Inner Border Frame */
        .document-scroll::before {
            content: "";
            position: absolute;
            top: 15px; 
            left: 15px; 
            right: 15px; 
            bottom: 15px;
            border: 1px solid var(--antique-gold);
            opacity: 0.35;
            pointer-events: none;
        }

        header {
            text-align: center;
            border-bottom: 3px double var(--antique-gold);
            padding-bottom: 35px;
            margin-bottom: 50px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.2rem, 5vw, 3.4rem);
            color: var(--royal-maroon);
            margin: 0;
            letter-spacing: 5px;
            text-transform: uppercase;
            font-weight: 700;
            line-height: 1.2;
        }

        .motto {
            font-style: italic;
            font-size: 1.15rem;
            color: var(--antique-gold);
            margin-top: 12px;
            letter-spacing: 3px;
            font-weight: 600;
        }

        /* Narrative Passage & Dropcap */
        .narrative-passage {
            font-size: 1.35rem;
            text-align: justify;
            color: var(--text-muted);
            margin-bottom: 35px;
            hyphens: auto;
        }

        .dropcap {
            float: left;
            font-family: 'Cinzel', serif;
            font-size: 5rem;
            line-height: 0.75;
            padding: 8px 12px 0 0;
            color: var(--royal-maroon);
            font-weight: 800;
        }

        /* Enhanced Portrait & Media Frame (Larger Display) */
        .portrait-frame {
            width: 100%;
            margin: 50px 0;
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e0d9c5;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.4s ease;
        }

        .portrait-frame:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(107, 20, 20, 0.12);
        }

        .portrait-frame img {
            width: 100%;
            max-width: 100%;
            height: auto;
            max-height: 580px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            border-bottom: 2px solid var(--antique-gold);
        }

        .caption {
            font-style: italic;
            color: #666666;
            margin-top: 14px;
            display: block;
            font-size: 1.05rem;
        }

        /* Heritage Grid Layout */
        .legacy-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 60px;
        }

        .legacy-section {
            background: rgba(255, 255, 255, 0.4);
            padding: 25px;
            border-left: 3px solid var(--royal-maroon);
            border-bottom: 1px solid rgba(184, 149, 80, 0.2);
        }

        .legacy-section h2 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            border-bottom: 1px solid var(--antique-gold);
            padding-bottom: 10px;
            font-size: 1.6rem;
            margin-top: 0;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }

        .legacy-section p {
            font-size: 1.2rem;
            text-align: justify;
            margin: 0;
            color: var(--text-muted);
        }

        /* Soulful Closing Section */
        .heart-of-duggar {
            margin-top: 70px;
            padding: 60px 40px;
            background: #fcf9f2;
            border: 1px dashed var(--antique-gold);
            text-align: center;
            position: relative;
        }

        .heart-of-duggar h2 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.8rem;
            letter-spacing: 2px;
        }

        .dogri-verse {
            font-family: 'Cinzel', serif;
            font-size: clamp(1.4rem, 3vw, 2.2rem);
            color: var(--royal-maroon);
            margin-bottom: 20px;
            line-height: 1.3;
            font-weight: 700;
        }

        .translation {
            color: var(--antique-gold);
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0;
        }

        footer {
            text-align: center;
            margin-top: 60px;
            padding-top: 25px;
            color: var(--antique-gold);
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 2px;
            border-top: 1px solid var(--gold-light);
        }

        /* Responsive Breakpoints */
        @media (max-width: 850px) {
            .document-scroll {
                padding: 50px 30px;
                width: 95%;
                margin-top: 70px;
            }

            .legacy-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .heart-of-duggar {
                padding: 40px 20px;
            }

            .btn-back {
                position: relative;
                top: 0;
                left: 0;
                margin: 20px 0 0 20px;
                display: inline-block;
            }
        }
    </style>
</head>
<body>

<a href="culture.php" class="btn-back">← ARCHIVE</a>

<main class="document-scroll">
    <header>
        <h1>The Dogra Dholki</h1>
        <p class="motto">FOLK RHYTHM • CELEBRATION • HEARTBEAT OF DUGGAR</p>
    </header>

    <section>
        <p class="narrative-passage">
            <span class="dropcap">T</span>he Dholki is an indispensable percussion instrument in the folk music tapestry of the Duggar region. A smaller, more refined cousin of the Dhol, this two-headed drum is crafted from seasoned wood and played primarily by hand. Its vibrant, syncopated beats are the essential rhythmic backbone of Dogra festivities, traditional dances, and women's folk songs.
        </p>
    </section>

    <div class="portrait-frame">
        <img src="culture/dholki.jpg" alt="Traditional Dogra Musical Instrument - Dholki">
        <span class="caption">"Resonating Tradition: The Soulful Beats of the Dogra Dholki"</span>
    </div>

    <section class="narrative-passage">
        Whether it is the joyous Kud dance, the energetic Gittru performance, or the intimate gathering of women during wedding 'Geetru' sessions, the Dholki provides the perfect tempo. Its distinctive sound—a blend of the sharp trebles on one head and the resonant bass on the other—instantly creates an atmosphere of celebration and community bond.
    </section>

    <div class="legacy-grid">
        <div class="legacy-section">
            <h2>Craftsmanship</h2>
            <p>Carved from the hollowed trunk of local mango or shisham wood, the Dholki's heads are covered with goat skin, tightened by cotton ropes and metal rings. The precise tensioning creates the unique tonal qualities that define Dogra folk music.</p>
        </div>
        <div class="legacy-section">
            <h2>Social Fabric</h2>
            <p>More than just an instrument, the Dholki is a custodian of social traditions. In rural Jammu, its beat is the first announcement of a celebration, bringing communities together to share stories, songs, and laughter across generations.</p>
        </div>
    </div>

    <div class="heart-of-duggar">
        <h2>Voice of Celebration</h2>
        <p style="font-size: 1.3rem; font-style: italic; margin-bottom: 30px; color: #444;">
            "In every beat of the Dholki lies the joy of our ancestors, echoing the resilient spirit of the Duggar lands."
        </p>
        
        <div class="dogri-verse">
            "Dholki bajdi ta nachde Dogre aan.<br>
            Khushi de geet saare rali-mali gayan.<br>
            Sadi pehchan hai eh mithi boli,<br>
            Sadaa Duggar sangeet zinda hai."
        </div>
        <p class="translation">(When the dholki plays, we Dogras dance. Together we sing songs of joy. This sweet dialect is our identity; the spirit of Duggar music lives on forever.)</p>
    </div>

    <footer>
        <p>© 2026 THE ROYAL DUGGAR ARCHIVE | PRESERVING THE ETERNAL IDENTITY</p>
    </footer>
</main>

</body>
</html>