<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traditional Games of Duggar | Royal Heritage</title>
    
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

        /* Game Block Section Styling */
        .game-card {
            margin-top: 60px;
            padding: 35px;
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--gold-light);
            border-left: 4px solid var(--royal-maroon);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease;
        }

        .game-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(107, 20, 20, 0.08);
        }

        .game-card h2 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            font-size: 1.8rem;
            margin-top: 0;
            margin-bottom: 10px;
            letter-spacing: 2px;
            border-bottom: 1px solid var(--gold-light);
            padding-bottom: 8px;
        }

        .game-subtitle {
            font-style: italic;
            color: var(--antique-gold);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: block;
        }

        /* Frame with Equalized Image Dimensions */
        .game-image-frame {
            width: 100%;
            margin: 20px 0;
            padding: 18px;
            background: #ffffff;
            border: 1px solid #e0d9c5;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        /* Equal image sizing rule across all game cards */
        .game-image-frame img {
            width: 100%;
            height: 380px; /* Fixed uniform height for all images */
            object-fit: cover; /* Ensures images scale cleanly without stretching */
            object-position: center;
            display: block;
            margin: 0 auto;
            border-bottom: 2px solid var(--antique-gold);
        }

        .caption {
            font-style: italic;
            color: #666666;
            margin-top: 12px;
            display: block;
            font-size: 1.05rem;
        }

        .game-content p {
            font-size: 1.25rem;
            text-align: justify;
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        /* Rules Grid */
        .rules-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
            background: #faf6ed;
            padding: 20px;
            border: 1px dashed var(--antique-gold);
        }

        .rule-box h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            font-size: 1.1rem;
            margin-top: 0;
            margin-bottom: 8px;
        }

        .rule-box p {
            font-size: 1.1rem;
            margin: 0;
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

            .game-image-frame img {
                height: 250px; /* Reduced height for smaller mobile screens */
            }

            .rules-grid {
                grid-template-columns: 1fr;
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
        <h1>Traditional Games of Duggar</h1>
        <p class="motto">AGILITY • FELLOWSHIP • HERITAGE OF THE HILLS</p>
    </header>

    <section>
        <p class="narrative-passage">
            <span class="dropcap">L</span>ong before the advent of digital screens, the courtyards, narrow alleys, and open fields of the Duggar region echoed with the joyful shouts of children playing indigenous games. Passed down through generations, these traditional Dogra games required minimal equipment—often just stones, wooden sticks, or clay pieces—yet fostered incredible physical endurance, hand-eye coordination, and strategic thinking.
        </p>
    </section>

    <!-- GAME 1: GULLI DANDA -->
    <article class="game-card">
        <h2>1. Gulli Danda</h2>
        <span class="game-subtitle">The Ancestral Game of Precision & Power</span>
        
        <div class="game-image-frame">
            <img src="culture/Gilli danda.jpg" alt="Traditional Game - Gulli Danda">
            <span class="caption">"Mastering the Wood: A Striker preparing to flick the Gulli into the open field."</span>
        </div>

        <div class="game-content">
            <p>Gulli Danda is one of the oldest outdoor sports played across rural Jammu. Using a long wooden stick (Danda) and a small wooden piece tapered at both ends (Gulli), players test their hitting range and timing. The striker lifts the Gulli from a small pit on the ground by tapping its edge and strikes it hard into the air before the fielders can catch it.</p>
        </div>

        <div class="rules-grid">
            <div class="rule-box">
                <h3>Key Objective</h3>
                <p>Hit the Gulli as far as possible to score distance points measured in Danda lengths.</p>
            </div>
            <div class="rule-box">
                <h3>Cultural Significance</h3>
                <p>Reflects the rustic village life where natural wood was carved by local artisans for recreation.</p>
            </div>
        </div>
    </article>

    <!-- GAME 2: SANTOLIYA (PITTHU) -->
    <article class="game-card">
        <h2>2. Santoliya (Pitthu / 7 Stones)</h2>
        <span class="game-subtitle">The Test of Speed, Aim & Teamwork</span>
        
        <div class="game-image-frame">
            <img src="culture/traditional games.jpeg" alt="Traditional Game - Santoliya Pitthu">
            <span class="caption">"Stacking the Seven Stones: Strategic focus under pressure during Santoliya."</span>
        </div>

        <div class="game-content">
            <p>Santoliya, also known as Pitthu, involves two teams, a cloth ball, and seven flat stones stacked vertically. The attacking team attempts to knock down the stack with the ball from a distance and then rebuild it, while the defending team tries to hit the attackers with the ball before the stack is completed.</p>
        </div>

        <div class="rules-grid">
            <div class="rule-box">
                <h3>Key Objective</h3>
                <p>Knock down the stone tower and rebuild it while dodging opponent throws.</p>
            </div>
            <div class="rule-box">
                <h3>Cultural Significance</h3>
                <p>Taught children swift reflexes, evasion tactics, and seamless team coordination.</p>
            </div>
        </div>
    </article>

    <!-- GAME 3: LATTOO (SPINNING TOP) -->
    <article class="game-card">
        <h2>3. Dogra Lattoo</h2>
        <span class="game-subtitle">Artistry in Motion & Rotational Balance</span>
        
        <div class="game-image-frame">
            <img src="culture/dogra lattoo.jpg" alt="Traditional Game - Lattoo Spinning Top">
            <span class="caption">"Whirling Hardwood: A hand-carved wooden Lattoo spinning smoothly on ground."</span>
        </div>

        <div class="game-content">
            <p>Crafted from hardwood with a steel nail at the bottom, the Lattoo is wrapped tightly with a thick cotton string (Chakri) and released with a sharp wrist flick. Players compete in long-spin contests, trick catches on the palm, or targeted strikes against opponents' tops inside a drawn circle.</p>
        </div>

        <div class="rules-grid">
            <div class="rule-box">
                <h3>Key Objective</h3>
                <p>Maintain the longest spin or knock rival tops out of the ring boundary.</p>
            </div>
            <div class="rule-box">
                <h3>Cultural Significance</h3>
                <p>Celebrated local carpentry skills and mastered fine motor control and patience.</p>
            </div>
        </div>
    </article>

    <!-- GAME 4: STAPU (KITH-KITH / HOPSCOTCH) -->
    <article class="game-card">
        <h2>4. Stapu (Kith-Kith)</h2>
        <span class="game-subtitle">Balance, Rhythm & Precision Footwork</span>
        
        <div class="game-image-frame">
            <img src="culture/Stapu.jpeg" alt="Traditional Game - Stapu Hopscotch">
            <span class="caption">"Numbered Grid: Hopping across chalk-drawn boxes on courtyard floors."</span>
        </div>

        <div class="game-content">
            <p>Stapu is a traditional hopscotch game popular among young girls in Dogra households. Played on a grid of numbered squares drawn with chalk or charcoal, players toss a flat stone (Gutta) into sequentially numbered boxes and hop through the grid on one foot without stepping on lines or losing balance.</p>
        </div>

        <div class="rules-grid">
            <div class="rule-box">
                <h3>Key Objective</h3>
                <p>Complete all numbered grid blocks in sequence without touching borders.</p>
            </div>
            <div class="rule-box">
                <h3>Cultural Significance</h3>
                <p>Fostered physical grace, balance, and spatial awareness in domestic spaces.</p>
            </div>
        </div>
    </article>

    <!-- GAME 5: CHHUPAN CHUPAI (LUKKA CHIPPI) -->
    <article class="game-card">
        <h2>5. Chhupan Chupai</h2>
        <span class="game-subtitle">Stealth, Observation & Territory Mastery</span>
        
        <div class="game-image-frame">
            <img src="culture/Chhupan Chupai.jpg" alt="Traditional Game - Hide and Seek">
            <span class="caption">"Echoes in the Alleys: Seeking hidden companions in heritage streets."</span>
        </div>

        <div class="game-content">
            <p>Played amidst the traditional architecture of Jammu—with its interconnected terraces, archways, and courtyards—Chhupan Chupai (Hide and Seek) allowed children to explore their surroundings. While one player closes their eyes at the base spot (Den), others conceal themselves across historical neighborhoods.</p>
        </div>

        <div class="rules-grid">
            <div class="rule-box">
                <h3>Key Objective</h3>
                <p>Find all hidden players before they reach the safe home base (Den).</p>
            </div>
            <div class="rule-box">
                <h3>Cultural Significance</h3>
                <p>Strengthened neighborhood bonds and intimate knowledge of community landscapes.</p>
            </div>
        </div>
    </article>

    <div class="heart-of-duggar">
        <h2>Voice of Childhood Memories</h2>
        <p style="font-size: 1.3rem; font-style: italic; margin-bottom: 30px; color: #444;">
            "In every courtyard where children played, the ancient spirit of laughter and brotherhood remains alive."
        </p>
        
        <div class="dogri-verse">
            "Sade vehde di raunak, saandiyan khedan.<br>
            Aaho saare rul ke bachpan diyan yaadan cheddan.<br>
            Kadde Gulli-Danda, kadde Pitthu da shauk,<br>
            Sadaa amar rahe Duggar da eh saaf-sufra shauk."
        </div>
        <p class="translation">(The charm of our courtyards and our traditional games; together let us relive childhood memories. From Gulli-Danda to Pitthu, the pure heritage of Duggar sports remains eternal.)</p>
    </div>

    <footer>
        <p>© 2026 THE ROYAL DUGGAR ARCHIVE | PRESERVING THE ETERNAL IDENTITY</p>
    </footer>
</main>

</body>
</html>