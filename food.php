<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Cuisine | Royal Culinary Heritage of Duggar</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@600;700;800&family=Faustina:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --royal-maroon: #4a0404;
            --bright-maroon: #8b0000;
            --antique-gold: #d4af37;
            --bright-gold: #b8860b;
            --ivory: #fdf6e3;
            --pure-white: #ffffff;
            --text-dark: #2c2c2c;
            --shadow-premium: 0 10px 30px rgba(0, 0, 0, 0.12);
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            margin: 0; padding: 0;
            background-color: var(--ivory);
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            font-family: 'Faustina', serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- Royal Navigation Bar --- */
        .royal-nav {
            background: linear-gradient(135deg, var(--royal-maroon) 0%, var(--bright-maroon) 50%, var(--royal-maroon) 100%);
            padding: 18px 0;
            text-align: center;
            border-bottom: 5px double var(--antique-gold);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
        }

        .nav-container {
            width: 95%; margin: 0 auto; display: flex; justify-content: center; align-items: center; gap: 22px; flex-wrap: wrap;
        }

        .royal-nav a {
            color: var(--ivory); font-family: 'Cinzel', serif; font-size: 1.1rem; font-weight: 700;
            text-decoration: none; text-transform: uppercase; padding: 6px 14px; transition: var(--transition-smooth);
            letter-spacing: 1px;
        }

        .royal-nav a:hover, .royal-nav a.active { 
            color: var(--antique-gold); 
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);
        }

        /* --- Hero Banner --- */
        .hero-section {
            background: linear-gradient(rgba(74, 4, 4, 0.85), rgba(74, 4, 4, 0.85)), 
                        url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            padding: 90px 20px 110px 20px;
            text-align: center;
            color: var(--ivory);
            border-bottom: 8px solid var(--antique-gold);
        }

        .hero-section h1 {
            font-family: 'Cinzel Decorative', cursive;
            font-size: 3.5rem;
            margin: 0;
            color: var(--antique-gold);
            text-shadow: 3px 3px 12px rgba(0,0,0,0.7);
        }

        .hero-section p {
            font-size: 1.35rem;
            font-style: italic;
            margin-top: 15px;
            color: var(--ivory);
            letter-spacing: 1px;
        }

        /* --- Filter Controls --- */
        .filter-nav {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: -30px auto 40px auto;
            position: relative;
            z-index: 100;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .filter-btn {
            background: var(--royal-maroon);
            color: var(--antique-gold);
            border: 2px solid var(--antique-gold);
            padding: 10px 22px;
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: var(--transition-smooth);
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--antique-gold);
            color: var(--royal-maroon);
            transform: translateY(-3px);
        }

        /* --- Grid Layout --- */
        .cuisine-grid {
            max-width: 1300px;
            margin: 0 auto 70px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 35px;
            padding: 0 20px;
        }

        .cuisine-card {
            background: var(--pure-white);
            border: 1px solid #e2d7be;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow-premium);
            transition: var(--transition-smooth);
            border-top: 5px solid var(--antique-gold);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .cuisine-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(74, 4, 4, 0.18);
        }

        .card-img-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
        }

        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition-smooth);
        }

        .cuisine-card:hover .card-img-wrapper img {
            transform: scale(1.08);
        }

        .card-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--royal-maroon);
            color: var(--antique-gold);
            font-family: 'Cinzel', serif;
            font-size: 0.75rem;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 20px;
            border: 1px solid var(--antique-gold);
        }

        .card-body {
            padding: 22px;
        }

        .card-title {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            font-size: 1.4rem;
            margin: 0 0 10px 0;
            font-weight: 700;
        }

        .card-desc {
            line-height: 1.6;
            color: #555;
            font-size: 0.98rem;
            margin-bottom: 18px;
        }

        .ingredients-box {
            background: #faf6ee;
            border-left: 3px solid var(--antique-gold);
            padding: 10px 14px;
            font-size: 0.88rem;
            color: #444;
            margin-bottom: 20px;
            border-radius: 0 6px 6px 0;
        }

        .royal-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--royal-maroon), var(--bright-maroon));
            color: var(--antique-gold);
            border: 1px solid var(--antique-gold);
            padding: 11px 0;
            font-family: 'Cinzel', serif;
            font-weight: bold;
            font-size: 0.9rem;
            cursor: pointer;
            border-radius: 4px;
            transition: var(--transition-smooth);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .royal-btn:hover {
            background: var(--antique-gold);
            color: var(--royal-maroon);
        }

        /* --- Traditional Cooking Methods Section --- */
        .cooking-secrets-box {
            max-width: 1260px;
            margin: 0 auto 80px auto;
            background: var(--pure-white);
            border: 2px solid var(--antique-gold);
            border-radius: 8px;
            padding: 45px 35px;
            box-shadow: var(--shadow-premium);
        }

        .cooking-secrets-box h2 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            text-align: center;
            font-size: 2.2rem;
            margin-top: 0;
            margin-bottom: 35px;
        }

        .secrets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .secret-item {
            text-align: center;
            padding: 20px;
            background: #fdfbf7;
            border: 1px solid #ebd9b5;
            border-radius: 6px;
        }

        .secret-item i {
            font-size: 2.2rem;
            color: var(--bright-gold);
            margin-bottom: 15px;
        }

        .secret-item h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-maroon);
            margin: 10px 0;
        }

        /* --- Footer --- */
        footer {
            background: var(--royal-maroon);
            color: #f1d592;
            text-align: center;
            padding: 35px 20px;
            font-family: 'Cinzel', serif;
            border-top: 5px solid var(--antique-gold);
            letter-spacing: 1.5px;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .hero-section h1 { font-size: 2.3rem; }
            .hero-section p { font-size: 1.1rem; }
            .cuisine-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Royal Navigation Bar -->
    <nav class="royal-nav">
        <div class="nav-container">
            <a href="index.php">Home</a>
            <a href="map.php">Map</a>
            <a href="history.php">History</a>
            <a href="culture.php">Culture</a>
            <a href="cuisine.php" class="active">Imperial Cuisine</a>
            <a href="vani-archive.php">Vāṇī Archive</a>
            <a href="heritage.php">Heritage</a>
            <a href="rulers.php">Rulers</a>
            <a href="admin.php">Admin</a>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="hero-section">
        <h1>Imperial Royal Cuisine</h1>
        <p>"A Gastronomic Journey Through the Feasts & Flavors of Dogra Kings"</p>
    </header>

    <!-- Category Filter Controls -->
    <div class="filter-nav">
        <button class="filter-btn active" onclick="filterCuisine('all', event)">🍽️ All Royal Feast</button>
        <button class="filter-btn" onclick="filterCuisine('dham', event)">🍲 Dogra Royal Dham</button>
        <button class="filter-btn" onclick="filterCuisine('nonveg', event)">🥩 Imperial Non-Veg</button>
        <button class="filter-btn" onclick="filterCuisine('snack', event)">🫓 Heritage Cheese & Snacks</button>
        <button class="filter-btn" onclick="filterCuisine('sweet', event)">🥞 Court Desserts</button>
    </div>

    <!-- Main Cuisine Cards Grid -->
    <main>
        <div class="cuisine-grid">

            <!-- Card 1: Dogra Dham -->
            <div class="cuisine-card" data-category="dham">
                <div>
                    <div class="card-img-wrapper">
                        <img src="culture/dogri dham.jpeg" alt="Dogra Dham">
                        <span class="card-badge">Royal Banquet</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Dogra Royal Dham</h3>
                        <p class="card-desc">The grandest multi-course feast of Duggar served traditionally on <em>Pattal</em> (leaf plates). Crafted carefully by royal chefs (Botis) without onions or garlic.</p>
                        <div class="ingredients-box">
                            <strong>Key Elements:</strong> Rajma, Ambal, Madra, Aurlya, Meetha Bhaat.
                        </div>
                    </div>
                </div>
                <div style="padding: 0 22px 22px 22px;">
                    <button class="royal-btn" onclick="alert('Dham History: Traditionally served during royal celebrations & festivals in Jammu & Udhampur.')">Explore Royal Heritage</button>
                </div>
            </div>

            <!-- Card 2: Khatta Meat -->
            <div class="cuisine-card" data-category="nonveg">
                <div>
                    <div class="card-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1545247181-516773cae754?auto=format&fit=crop&q=80" alt="Khatta Meat">
                        <span class="card-badge">Warriors Specialty</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Imperial Khatta Meat</h3>
                        <p class="card-desc">Signature dish of Dogra royalty. Mutton cooked using dry pomegranate seeds (Anardana) and charcoal-smoke infusion (<em>Dhungar</em> technique).</p>
                        <div class="ingredients-box">
                            <strong>Key Elements:</strong> Tender Mutton, Anardana, Mustard Oil, Charcoal Dhungar.
                        </div>
                    </div>
                </div>
                <div style="padding: 0 22px 22px 22px;">
                    <button class="royal-btn" onclick="alert('Khatta Meat: Prepared without tomatoes or curd; sourness comes purely from wild pomegranate powder.')">Explore Royal Heritage</button>
                </div>
            </div>

            <!-- Card 3: Kaladi Kulcha -->
            <div class="cuisine-card" data-category="snack">
                <div>
                    <div class="card-img-wrapper">
                        <img src="culture/kaladi.jpeg" alt="Kaladi Cheese">
                        <span class="card-badge">Indigenous Cheese</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Artisan Kaladi</h3>
                        <p class="card-desc">Dense ripened raw milk cheese unique to Ramnagar & Udhampur hills. Crispy on the outside, melted and gooey inside, served with hot chutneys.</p>
                        <div class="ingredients-box">
                            <strong>Key Elements:</strong> Ripened Raw Milk Cheese, Desi Ghee, Local Spices.
                        </div>
                    </div>
                </div>
                <div style="padding: 0 22px 22px 22px;">
                    <button class="royal-btn" onclick="alert('Kaladi: Often referred to as the Mozzarella of the Shivaliks, preserved for royal winter months.')">Explore Royal Heritage</button>
                </div>
            </div>

            <!-- Card 4: Dogri Ambal -->
            <div class="cuisine-card" data-category="dham">
                <div>
                    <div class="card-img-wrapper">
                        <img src="culture/ambal.jpg" alt="Dogri Ambal">
                        <span class="card-badge">Sweet & Sour Side</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Dogri Ambal</h3>
                        <p class="card-desc">A essential royal Dham delicacy made with yellow pumpkin, tamarind (Imli), and jaggery (Gur), delivering a balanced sweet-tangy taste.</p>
                        <div class="ingredients-box">
                            <strong>Key Elements:</strong> Pumpkin, Jaggery, Tamarind, Fenugreek Seeds.
                        </div>
                    </div>
                </div>
                <div style="padding: 0 22px 22px 22px;">
                    <button class="royal-btn" onclick="alert('Ambal: Served alongside Rajma and Rice to balance heavy spices.')">Explore Royal Heritage</button>
                </div>
            </div>

            <!-- Card 5: Bhaderwahi Rajma -->
            <div class="cuisine-card" data-category="dham">
                <div>
                    <div class="card-img-wrapper">
                        <img src="culture/rajmash.jpg" alt="Bhaderwah Rajma">
                        <span class="card-badge">Shivalik Classic</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Bhaderwahi Rajma-Chawal</h3>
                        <p class="card-desc">Small red kidney beans grown in cold high-altitude valleys, cooked in pure desi ghee and paired with wild walnut-anardana chutney.</p>
                        <div class="ingredients-box">
                            <strong>Key Elements:</strong> Red Rajma, Pure Ghee, Walnut Chutney, Steamed Rice.
                        </div>
                    </div>
                </div>
                <div style="padding: 0 22px 22px 22px;">
                    <button class="royal-btn" onclick="alert('Bhaderwah Rajma: Famous for its sweet flavor and soft melting texture due to mountain spring water.')">Explore Royal Heritage</button>
                </div>
            </div>

            <!-- Card 6: Royal Kewar -->
            <div class="cuisine-card" data-category="sweet">
                <div>
                    <div class="card-img-wrapper">
                        <img src="culture/kewar.jpg" alt="Dogra Kewar">
                        <span class="card-badge">Court Dessert</span>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Imperial Kewar & Charoli</h3>
                        <p class="card-desc">A delicate lattice-patterned sweet prepared during auspicious festivals and royal weddings, dipped in fragrant saffron syrup.</p>
                        <div class="ingredients-box">
                            <strong>Key Elements:</strong> Refined Flour, Clarified Butter (Ghee), Saffron, Dry Fruits.
                        </div>
                    </div>
                </div>
                <div style="padding: 0 22px 22px 22px;">
                    <button class="royal-btn" onclick="alert('Kewar: A intricate royal delicacy prepared during Monsoon and festivals like Baisakhi.')">Explore Royal Heritage</button>
                </div>
            </div>

        </div>

        <!-- Section: Royal Culinary Secrets -->
        <div class="cooking-secrets-box">
            <h2>Secrets of the Royal Kitchens (Shahi Rasoi)</h2>
            <div class="secrets-grid">
                <div class="secret-item">
                    <i class="fa-solid fa-fire-burner"></i>
                    <h3>Dhungar Technique</h3>
                    <p>Infusing a distinct smoky aroma using burning wood charcoal topped with pure ghee inside closed brass utensils.</p>
                </div>
                <div class="secret-item">
                    <i class="fa-solid fa-whiskey-glass"></i>
                    <h3>Brass & Copper Vessels</h3>
                    <p>Feasts are cooked in heavy <em>Tamba/Pital Degs</em> over wood fires for slow, uniform thermal distribution.</p>
                </div>
                <div class="secret-item">
                    <i class="fa-solid fa-leaf"></i>
                    <h3>Leaf-Plate Heritage</h3>
                    <p>Food served on eco-friendly <em>Pattals</em> made of dried mountain tree leaves enhancing natural aromas.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 THE IMPERIAL DOGRA ARCHIVES | MCA PROJECT</p>
    </footer>

    <!-- JavaScript Filter Function -->
    <script>
        function filterCuisine(category, evt) {
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            if(evt && evt.target) {
                evt.target.classList.add('active');
            }

            const cards = document.querySelectorAll('.cuisine-card');
            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (category === 'all' || cardCat === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>