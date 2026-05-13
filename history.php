<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Chronicles | Dogra Dynasty</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@500;800&family=Faustina:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-maroon: #4a0404;
            --deep-gold: #b8860b;
            --parchment: #fcf8f0;
            --border-gold: #c5a059;
            --ink: #1a1a1a;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #1a0f0a; 
            background-image: url('https://www.transparenttextures.com/patterns/black-linen.png');
            color: var(--ink);
            font-family: 'Faustina', serif;
            overflow-x: hidden;
        }

        /* --- Full Page Royal Border Fix --- */
        .page-frame {
            border: 15px solid var(--deep-gold);
            /* Golden Gradient for a more reliable royal border */
            border-image: linear-gradient(to bottom right, #b8860b, #f1d592, #b8860b) 1;
            min-height: 100vh;
            padding: 40px;
            box-sizing: border-box;
        }

        /* --- Manuscript Container --- */
        .manuscript {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--parchment);
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            padding: 80px 60px; /* Adjusted padding for better fit */
            position: relative;
            box-shadow: 0 0 50px rgba(0,0,0,0.8);
            border: 1px solid #d4c5a9;
        }

        /* Corner Ornaments */
        .manuscript::before {
            content: '✥';
            position: absolute;
            top: 20px; left: 20px;
            font-size: 30px; color: var(--deep-gold);
        }
        .manuscript::after {
            content: '✥';
            position: absolute;
            bottom: 20px; right: 20px;
            font-size: 30px; color: var(--deep-gold);
        }

        /* --- Heading Section --- */
        .header-section {
            text-align: center;
            margin-bottom: 60px;
        }

        .imperial-emblem {
            width: 80px; /* Slightly smaller for elegance */
            margin-bottom: 20px;
            /* Filter added to ensure the emblem looks gold */
            filter: brightness(0) saturate(100%) invert(58%) sepia(85%) saturate(350%) hue-rotate(1deg) brightness(92%) contrast(89%);
        }

        .chapter-number {
            font-family: 'Cinzel', serif;
            letter-spacing: 8px;
            color: var(--deep-gold);
            font-size: 0.8rem;
            text-transform: uppercase;
            display: block;
            margin-bottom: 10px;
        }

        h1.main-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: 3.5rem;
            color: var(--royal-maroon);
            margin: 10px 0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .divider {
            width: 300px;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--deep-gold), transparent);
            margin: 20px auto;
        }

        /* --- Content Layout --- */
        .content-block {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            margin-bottom: 50px;
        }

        .text-side {
            flex: 2;
        }

        .image-side {
            flex: 1;
            /* Ensure the image side behaves well on scroll */
            position: relative;
        }

        .royal-image {
            width: 100%;
            height: auto;
            border: 8px solid white; /* Thicker white for royal portrait look */
            outline: 1px solid var(--border-gold);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border-radius: 2px;
            transition: transform 0.3s ease;
        }
        
        .royal-image:hover {
            transform: scale(1.02);
        }

        .image-caption {
            font-size: 0.8rem;
            text-align: center;
            font-style: italic;
            color: #555;
            margin-top: 15px;
            display: block;
            line-height: 1.4;
        }

        /* --- Typography Details --- */
        .drop-cap {
            float: left;
            font-family: 'Cinzel Decorative', serif;
            font-size: 5rem; /* Adjusted for better alignment */
            line-height: 0.8;
            padding-top: 5px;
            padding-right: 15px;
            color: var(--royal-maroon);
        }

        p {
            font-size: 1.2rem; /* Standard professional book font size */
            text-align: justify;
            margin-bottom: 25px;
            color: #222;
            line-height: 1.7;
        }

        .highlight-quote {
            font-family: 'Cinzel', serif;
            font-size: 1.3rem;
            color: var(--royal-maroon);
            border-top: 1px solid var(--border-gold);
            border-bottom: 1px solid var(--border-gold);
            padding: 25px 10px;
            margin: 40px 0;
            text-align: center;
            font-weight: 700;
            background: rgba(184, 134, 11, 0.05); /* Light gold tint */
        }

        h2.section-heading {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            font-size: 1.8rem;
            margin-top: 60px;
            display: flex;
            align-items: center;
        }

        h2.section-heading::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-gold);
            margin-left: 20px;
            opacity: 0.5;
        }

        .footer-seal-container {
            text-align: center;
            margin-top: 80px;
            border-top: 1px double var(--border-gold);
            padding-top: 40px;
        }

        @media (max-width: 850px) {
            .content-block { flex-direction: column; }
            .manuscript { padding: 40px 25px; }
            h1.main-title { font-size: 2.2rem; }
            .image-side { width: 100%; order: -1; }
        }
    </style>
</head>
<body>

<div class="page-frame">
    <div class="manuscript">
        
        <div class="header-section">
            <img src="https://img.icons8.com/ios-filled/100/b8860b/crown.png" class="imperial-emblem" alt="Royal Seal">
            <span class="chapter-number">The Imperial Archives</span>
            <h1 class="main-title">The Sword & The Sceptre</h1>
            <div class="divider"></div>
        </div>

        <div class="content-block">
            <div class="text-side">
                <p><span class="drop-cap">T</span>he history of the Dogra Dynasty is a saga of unparalleled bravery, strategic conquest, and the preservation of ancient Vedic culture. Emerging from the rugged hills of the Duggar region, the Dogra Rajputs established a legacy that would eventually consolidate the vast northern frontiers of the Indian subcontinent.</p>
                
                <p>Through grit and vision, they unified fragmented hill principalities into one of the most powerful Princely States, bridging the plains of Punjab with the high altitudes of the Karakoram mountains.</p>
            </div>
            
            <div class="image-side">
                <img src="images/gulab_singh.jpg" class="royal-image" alt="Maharaja Gulab Singh">
                <span class="image-caption">Maharaja Gulab Singh, <br>Founder of the State of Jammu & Kashmir.</span>
            </div>
        </div>

        <div class="highlight-quote">
            "Justice is my religion, and all my subjects regardless of creed are my brothers." <br>
            <span style="font-size: 0.9rem; font-weight: normal; font-family: 'Faustina', serif; font-style: italic;">— Maharaja Hari Singh, 1925</span>
        </div>

        <h2 class="section-heading">The Sovereign Reformers</h2>
        
        <div class="content-block">
            <div class="image-side">
                <img src="images/Ranbir_singh.jpeg" class="royal-image" alt="Maharaja Ranbir Singh">
                <span class="image-caption">Maharaja Ranbir Singh, <br>The Patron of Law and Scholarship.</span>
            </div>
            <div class="text-side">
                <p>Following the foundation laid by Gulab Singh, his successors—Maharaja Ranbir Singh, Maharaja Pratap Singh, and Maharaja Hari Singh—ushered in an era of modernization. Ranbir Singh, a great patron of scholarship, established the Raghunath Pathshala, making Jammu a global center for classical learning.</p>
                <p>The drafting of the 'Ranbir Penal Code' and the opening of temples to all sections of society marked a progressive shift, ensuring that the legacy of the Dogras was defined by both the sword of protection and the sceptre of justice.</p>
            </div>
        </div>

        <div class="footer-seal-container">
            <p style="text-align: center; font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 3px; font-family: 'Cinzel', serif;">
                Digitized for the Preservation of Duggar Heritage <br>
                <span style="color: var(--deep-gold);">© 2026 Chronicles of Jammu</span>
            </p>
        </div>

    </div>
</div>

</body>
</html>