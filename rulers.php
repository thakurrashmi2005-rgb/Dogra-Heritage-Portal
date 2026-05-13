<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Dogra Dynasty | Royal Heritage Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-maroon: #5c0a0a;  /* Deep Velvet Red */
            --royal-gold: #d4af37;    /* Classic Antique Gold */
            --soft-gold: #f4e4bc;     /* Light Cream Gold */
            --ivory-white: #fdfaf1;   /* Off-white for Royal look */
            --deep-black: #1a150e;    /* Rich Charcoal */
            --transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--ivory-white);
            color: var(--deep-black);
            line-height: 1.6;
        }

        /* --- Royal Hero Section --- */
        header {
            background: linear-gradient(rgba(45, 5, 5, 0.8), rgba(26, 21, 14, 0.95)), 
                        url('https://images.unsplash.com/photo-1590050752117-23a9d7f28d91?auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            height: 480px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--royal-gold);
            padding: 0 20px;
            border-bottom: 5px double var(--royal-gold); /* Double line for royalty */
        }

        h1 {
            font-family: 'Cinzel', serif; /* Royal Roman Style Font */
            font-size: clamp(2.2rem, 5vw, 4rem);
            letter-spacing: 8px;
            text-transform: uppercase;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .gold-emblem {
            width: 120px;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--royal-gold), transparent);
            margin: 20px auto;
        }

        .hero-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-style: italic;
            letter-spacing: 3px;
            color: var(--soft-gold);
        }

        /* --- Grid Layout --- */
        main {
            padding: 100px 0;
            max-width: 1600px;
            margin: 0 auto;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(5, 1fr); /* 5 cards in one row */
            gap: 25px;
            padding: 0 40px;
        }

        /* --- Card Design: The Royal Box --- */
        .card {
            background: #fff;
            border: 1px solid var(--soft-gold);
            border-radius: 0;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 45px rgba(92, 10, 10, 0.15);
            border-color: var(--royal-maroon);
        }

        .image-box {
            width: 100%;
            height: 340px;
            overflow: hidden;
            background: var(--deep-black);
            border-bottom: 4px solid var(--royal-gold);
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.8s ease;
        }

        .card:hover img {
            transform: scale(1.08);
        }

        /* --- Content Styling: Better Visibility --- */
        .content {
            padding: 30px 20px;
            text-align: center;
            background: linear-gradient(to bottom, #ffffff, var(--ivory-white));
            flex-grow: 1;
        }

        .content h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.4rem;
            color: var(--royal-maroon);
            margin-bottom: 15px;
            font-weight: 800; /* Extra bold for visibility */
            letter-spacing: 1px;
            border-bottom: 1px solid var(--soft-gold);
            padding-bottom: 10px;
            display: inline-block;
            width: 100%;
        }

        .content p {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.95rem;
            color: #222; /* Darker for better reading */
            margin-bottom: 25px;
            min-height: 60px;
            font-weight: 500; /* Medium weight to pop out */
            line-height: 1.5;
        }

        /* --- Royal Button --- */
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: var(--royal-maroon);
            color: var(--royal-gold) ;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: 1px solid var(--royal-gold);
            transition: var(--transition);
        }

        .btn:hover {
            background: var(--royal-gold);
            color: var(--royal-maroon);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        }

        /* --- Footer --- */
        footer {
            background: var(--deep-black);
            color: var(--soft-gold);
            padding: 60px 20px;
            text-align: center;
            border-top: 4px solid var(--royal-gold);
        }

        footer h4 {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--royal-gold);
        }

        /* --- Responsive Settings --- */
        @media (max-width: 1400px) {
            .container { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 900px) {
            .container { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .container { grid-template-columns: 1fr; }
            header { height: 350px; }
        }
    </style>
</head>
<body>

<header>
    <h1>The Dogra Sovereigns</h1>
    <div class="gold-emblem"></div>
    <p class="hero-text">Legacy of the Dogra Dynasty | Jammu & Kashmir</p>
</header>

<main>
    <div class="container">
        <div class="card">
            <div class="image-box">
                <img src="images/gulab_singh.jpg" alt="Maharaja Gulab Singh">
            </div>
            <div class="content">
                <h3>Maharaja Gulab Singh</h3>
                <p>The founder of the Dogra Dynasty and the first Maharaja of the unified state of Jammu and Kashmir.</p>
                <a href="gulab_singh.php" class="btn">Learn More</a>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="images/Ranbir_Singh.jpeg" alt="Maharaja Ranbir Singh">
            </div>
            <div class="content">
                <h3>maharaja Ranbir Singh</h3>
                <p>A great reformer known for his religious tolerance and the landmark Ranbir Penal Code.</p>
                <a href="Ranbir_Singh.php" class="btn">Learn More</a>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="images/Pratap_Singh.jpeg" alt="Maharaja Pratap Singh">
            </div>
            <div class="content">
                <h3>Maharaja Pratap Singh</h3>
                <p>An architect of progress who modernized infrastructure and advanced state education.</p>
                <a href="Pratap_Singh.php" class="btn">Learn More</a>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="images/Hari_Singh.jpg" alt="Maharaja Hari Singh">
            </div>
            <div class="content">
                <h3> Maharaja Hari Singh</h3>
                <p>The last ruling Maharaja, celebrated for his progressive social reforms and justice for all.</p>
                <a href="Hari_Singh.php" class="btn">Learn More</a>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="images/Karan_Singh.jpg" alt="Dr. Karan Singh">
            </div>
            <div class="content">
                <h3>Dr. Karan Singh</h3>
                <p>The last Yuvraj and an eminent scholar who served as the first Sadr-i-Riyasat of the state.</p>
                <a href="karan_singh.php" class="btn">Learn More</a>
            </div>
        </div>
    </div>
</main>

<footer>
    <h4>Dogra Royal Archive</h4>
    <p>&copy; 2026 Preserving the Sovereign History of the Dogra Dynasty</p>
</footer>

</body>
</html>