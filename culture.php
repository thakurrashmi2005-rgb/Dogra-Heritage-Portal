<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Imperial Dogra Chronicle | Official Heritage File</title>
    <style>
        :root {
            --royal-red: #5d1010;
            --gold-accent: #c5a059;
            --paper: #fdfaf5;
            --text-main: #2b1d1d;
        }

        body {
            background-color: #f2ede4;
            color: var(--text-main);
            font-family: 'Garamond', 'Georgia', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .main-archive {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background: #ffffff;
            padding: 80px 60px;
            box-shadow: 0 0 80px rgba(0,0,0,0.2);
            border: 1px solid var(--gold-accent);
            position: relative;
        }

        /* Royal Border Decorations */
        .main-archive::before {
            content: '';
            position: absolute;
            top: 20px; left: 20px; right: 20px; bottom: 20px;
            border: 2px solid var(--gold-accent);
            pointer-events: none;
            opacity: 0.4;
        }

        header {
            text-align: center;
            border-bottom: 5px double var(--gold-accent);
            padding-bottom: 40px;
            margin-bottom: 60px;
        }

        h1 {
            font-size: 4em;
            text-transform: uppercase;
            letter-spacing: 8px;
            margin: 0;
            color: var(--royal-red);
            font-weight: normal;
        }

        h2 {
            font-size: 2.5em;
            text-align: center;
            color: var(--royal-red);
            border-bottom: 1px solid var(--gold-accent);
            margin: 70px 0 40px 0;
            padding-bottom: 10px;
            text-transform: uppercase;
        }

        h3 {
            color: var(--gold-accent);
            font-size: 1.8em;
            border-left: 5px solid var(--royal-red);
            padding-left: 15px;
            margin-top: 40px;
        }

        p {
            text-align: justify;
            font-size: 1.25em;
            margin-bottom: 20px;
        }

        /* Professional Card Gallery */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }

        .heritage-card {
            background: var(--paper);
            border: 1px solid #e5decb;
            padding: 0;
            overflow: hidden;
            transition: transform 0.4s ease;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.05);
        }

        .heritage-card:hover {
            transform: translateY(-10px);
            border-color: var(--gold-accent);
        }

        .heritage-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 3px solid var(--gold-accent);
        }

        .card-content {
            padding: 20px;
            text-align: center;
        }

        .card-content h4 {
            margin: 0 0 10px 0;
            color: var(--royal-red);
            font-size: 1.4em;
            text-transform: uppercase;
        }

        .card-content p {
            font-size: 1em;
            text-align: center;
            color: #555;
            line-height: 1.5;
        }

        footer {
            text-align: center;
            margin-top: 100px;
            font-size: 1.1em;
            color: var(--gold-accent);
            border-top: 2px solid var(--gold-accent);
            padding-top: 40px;
            font-style: italic;
        }

        .dropcap {
            float: left;
            font-size: 4.5em;
            line-height: 0.8;
            padding: 5px 10px 0 0;
            color: var(--royal-red);
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="main-archive">
    <header>
        <h1>Duggar Darpan</h1>
        <p style="font-style: italic; font-size: 1.5em; color: #8b6b23;">The Soul of Jammu: A Royal Visual Encyclopedia</p>
    </header>

    <section>
        <h2>I. The Majesty of Art & Craft</h2>
        <p><span class="dropcap">T</span>he artistic lineage of the Dogras is a testament to the sophistication of the Shivalik hills. From the intricate strokes of Basohli to the vibrant rhythm of the hills, the culture is a living museum of human expression.</p>
        
        <div class="card-container">
            <div class="heritage-card">
                <img src="culture/basholi_paintings.png" alt="Basohli Painting">
                <div class="card-content">
                    <h4>Basohli Miniature Painting</h4>
                    <p>Known for intense colors and deep expressions, it is the crown jewel of Pahari art traditions.</p>
                     <a href="basohli_miniature_art.php" class="btn">Learn More</a>

                </div>
            </div>
            <div class="heritage-card">
                <img src="culture/basholi shawls.jpg" alt="Basohli Shawls">
                <div class="card-content">
                    <h4>Basohli Shawls</h4>
                    <p>Exquisite hand-woven masterpieces featuring traditional motifs and pure woolen warmth.</p>
                     <a href="basohli_shawls.php" class="btn">Learn More</a>
                </div>
            </div>
            
            <div class="heritage-card">
                <img src="culture/dogra and dogran.jpg" alt="Dogra Dress">
                <div class="card-content">
                    <h4>Dogra & Dogran Dress</h4>
                    <p>The grace of the 'Suthan' and 'Pahari Turban' (Pagri) for men, and the elegance of traditional salwars for women.</p>
                   <a href="dogra_dogran_dress.php" class="btn">Learn More</a>
                </div>
            </div>
        </div>
        
        <h3>The Rhythms of the Hills</h3>
        <p>Cultural life in Jammu is celebrated through the <b>Gittru</b>, a traditional singing style that combines humor with social narrative, and the <b>Kud Dance</b>, performed to thank the local Gram Devtas.</p>
    </section>
    <section>

    <h2>II. Epicurean Legacy: The Dogra Kitchen</h2>
    <p class="section-intro">The Dogra kitchen is defined by its simplicity and the richness of its local spices. A traditional meal is more than nourishment; it is a royal dawat of flavors, preserved through generations.</p>

    <div class="card-container">
        <div class="heritage-card">
            <img src="culture/babru.jpg" alt="Rajmash Babru">
            <div class="card-content">
                <h4>Rajmash & Babru</h4>
                <p>The legendary red beans of Bhaderwah, slow-cooked to perfection and paired with traditional fermented Babrus.</p>
                <a href="rajmash_babru.php" class="btn">Explore Legacy →</a>   
            </div>
        </div>

        <div class="heritage-card">
            <img src="culture/charoli.png" alt="Dogra Charoli">
            <div class="card-content">
                <h4>Dogra Charoli</h4>
                <p>A celebratory sweet of roasted flour and desi ghee—the taste of Shagun and every joyous Dogra occasion.</p>
                <a href="charoli.php" class="btn">Explore Legacy →</a>  
            </div>
        </div>

        <div class="heritage-card">
            <img src="culture/kewar.jpg" alt="Dogra Kewar">
            <div class="card-content">
                <h4>Royal Kewar</h4>
                <p>The intricate, honeycomb-like fermented bread; a rare culinary art form that defines the elegance of our heritage.</p>
                <a href="kewar.php" class="btn">Explore Legacy →</a>  
            </div>
        </div>

        <div class="heritage-card">
            <img src="culture/ambal.jpg" alt="Ambal">
            <div class="card-content">
                <h4>Ambal & Ohriya</h4>
                <p>A soulful balance of the tangy-sweet pumpkin 'Ambal' and the pungent, mustard-infused 'Ohriya'.</p>
                <a href="ambal_ohriya.php" class="btn">Explore Legacy →</a> 
            </div>
        </div>

        <div class="heritage-card">
            <img src="culture/saag and toda.jpg" alt="Saag Toda">
            <div class="card-content">
                <h4>Saag & Toda</h4>
                <p>Nutritious wild greens paired with traditional maize or local grain breads, rooted in the heart of our hills.</p>
                 <a href="saag_toda.php" class="btn">Explore Legacy →</a>  
            </div>
        </div>

        <div class="heritage-card">
            <img src="culture/kaladi.jpeg" alt="Kaladi">
            <div class="card-content">
                <h4>Royal Kaladi</h4>
                <p>Our indigenous ripened 'Mozzarella' of the mountains—handcrafted, golden-crusted, and unrivaled in taste.</p>
                 <a href="kaladi.php" class="btn">Explore Legacy →</a>              
            </div>
        </div>
    </div>
    </section>

    <section>
        <h2>III. Echoes of the Shivaliks: Folk Music</h2>
        <p>The sound of the Duggar region is built on percussion and metal. These instruments are the voices of our ancestors, still echoing in every village fair.</p>

        <div class="card-container">
            <div class="heritage-card">
                <img src="culture/dhol nagara.webp" alt="Dhol Nagara">
                <div class="card-content">
                    <h4>Dhol & Nagara</h4>
                    <p>The drums of war and wedding, providing a thunderous foundation to Dogra life.</p>
                    <a href="dhol_and_nagara.php" class="btn">Explore Legacy →</a> 
                </div>
            </div>
            <div class="heritage-card">
                <img src="culture/chimta.jpg" alt="Chimta">
                <div class="card-content">
                    <h4>The Chimta</h4>
                    <p>Metallic tongs that create the sharp, rhythmic pulse of folk bhajans and songs.</p>
                    <a href="chimta.php" class="btn">Explore Legacy →</a> 
                </div>
            </div>
            <div class="heritage-card">
                <img src="culture/dholki.jpg" alt="Dholki">
                <div class="card-content">
                    <h4>The Dholki</h4>
                    <p>The soul of the women’s quarters, accompanying songs of birth and marriage.</p>
                    <a href="dholki.php" class="btn">Explore Legacy →</a> 
                </div>
            </div>
        </div>
    </section>

    <section>
        <h2>IV. The Rural Heartbeat: Games & Heritage</h2>
        <p>Life in the Duggar region was traditionally self-sufficient and centered around the home. These symbols represent a time of labor, craft, and community play.</p>

        <div class="card-container">
            <div class="heritage-card">
                <img src="culture/mitti ka chulla.webp" alt="Mitti ka Chula">
                <div class="card-content">
                    <h4>Mitti Ka Chula & Bartan</h4>
                    <p>The warmth of the clay hearth and earthen pots that lend a unique aroma to Dogra food.</p>
                    <a href="mitti_ka_chulla.php" class="btn">Learn more</a>
                </div>
            </div>
            <div class="heritage-card">
                <img src="culture/khaddi.png" alt="Charkha">
                <div class="card-content">
                    <h4>Charkha & Khaddi</h4>
                    <p>Symbols of Dogra self-reliance—the spinning wheel and the handloom for weaving wool.</p>
                    <a href="charkha_khaddi.php" class="btn">Learn more</a>
                </div>
            </div>
            <div class="heritage-card">
                <img src="culture/traditional games.jpeg" alt="Games">
                <div class="card-content">
                    <h4>Traditional Games</h4>
                    <p>The spirit of Pithu, Gulli-Danda, Kanchay, Chappar, and Santoli.</p>
                    <a href="traditional_games.php" class="btn">Learn more</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>Authenticated Dogra Heritage Archive | © 2026 | Preserving our Past for the Future</p>
    </footer>
</div>

</body>
</html>