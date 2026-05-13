<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Udhampur Heritage | The Heart of Duggar</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-red: #721c24;
            --antique-gold: #b89550;
            --soft-cream: #fdfaf5;
            --text-ebony: #2c2c2c;
        }

        body {
            background-color: #f4f1ea;
            margin: 0;
            font-family: 'Crimson Pro', serif;
            color: var(--text-ebony);
        }

        header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('../districts_images/udhampur/header-bg.jpg'); /* Optional background image */
            background-size: cover;
            background-position: center;
            padding: 80px 20px;
            text-align: center;
            border-bottom: 4px solid var(--antique-gold);
        }

        h1 {
            font-family: 'Cinzel', serif;
            color: #fff;
            font-size: 3rem;
            margin: 0;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .subtitle {
            color: var(--antique-gold);
            font-size: 1.2rem;
            letter-spacing: 3px;
            margin-top: 10px;
            display: block;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 60px auto;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .card {
            background: var(--soft-cream);
            border: 1px solid #d4c8b0;
            overflow: hidden;
            transition: all 0.4s ease;
            position: relative;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            border-color: var(--antique-gold);
        }

        .image-box {
            width: 100%;
            height: 240px;
            overflow: hidden;
            border-bottom: 2px solid var(--antique-gold);
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .card-content {
            padding: 25px;
        }

        .card h3 {
            font-family: 'Cinzel', serif;
            color: var(--royal-red);
            font-size: 1.6rem;
            margin: 0 0 15px 0;
            border-bottom: 1px solid #e0d9c5;
            padding-bottom: 10px;
        }

        .card p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #444;
            text-align: justify;
        }

        /* Back Button - Professional Look */
        .back-container {
            text-align: center;
            margin: 60px 0;
        }

        .back-btn {
            text-decoration: none;
            background: var(--royal-red);
            color: white;
            padding: 15px 40px;
            border: 1px solid var(--antique-gold);
            font-family: 'Cinzel', serif;
            letter-spacing: 2px;
            transition: 0.3s;
            display: inline-block;
        }

        .back-btn:hover {
            background: #4a1318;
            letter-spacing: 4px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        footer {
            text-align: center;
            padding: 40px;
            color: #777;
            font-size: 0.9rem;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>

<header>
    <h1>Udhampur District</h1>
    <span class="subtitle">The Sacred Land of Devika and Valor</span>
</header>

<div class="container">
    <div class="grid">

        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/mansar_lake.jpg" alt="Mansar Lake">
            </div>
            <div class="card-content">
                <h3>Mansar Lake</h3>
                <p>A sacred lake fringed by forest-covered hills, legendary for its shrines and the ancient Sheshnag temple. It is where spirituality meets the serene beauty of the Shivalik.</p>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/krimchi.jpg" alt="Krimchi Temples">
            </div>
            <div class="card-content">
                <h3>Krimchi Temples</h3>
                <p>Often called the 'Pandava Temples', these 8th-century stone structures reflect the magnificent Indo-Aryan architecture, standing as silent witnesses to our glorious past.</p>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/Ramnagar.png" alt="Ramnagar Fort">
            </div>
            <div class="card-content">
                <h3>Ramnagar Fort</h3>
                <p>A symbol of Dogra military might and aesthetic taste, this fort offers a glimpse into the royal lifestyle and the defensive brilliance of the Rajahs of Ramnagar.</p>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/sudh-mahadev.jpg" alt="Sudh Mahadev">
            </div>
            <div class="card-content">
                <h3>Sudh Mahadev Temple</h3>
                <p>An ancient pilgrimage site where the Trident (Trishul) of Lord Shiva is enshrined. The air here carries the echoes of a thousand-year-old mythological legacy.</p>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/mantalai.jpg" alt="Mantalai">
            </div>
            <div class="card-content">
                <h3>Mantalai</h3>
                <p>The mystical site where the divine wedding of Lord Shiva and Goddess Parvati is believed to have taken place. A peaceful retreat surrounded by lush greenery.</p>
            </div>
        </div>

        <div class="card">
            <div class="image-box">
                <img src="../districts_images/udhampur/patnitop.jpeg" alt="Patnitop">
            </div>
            <div class="card-content">
                <h3>Patnitop</h3>
                <p>Perched on a plateau in the Shivalik belt, Patnitop is our crown jewel of tourism, offering cedar forests and views that soothe the soul in every season.</p>
            </div>
        </div>

    </div>
</div>

<div class="back-container">
    <a href="../districts.php" class="back-btn">⬅ Back to Districts Archive</a>
</div>

<footer>
    © 2026 Udhampur Heritage Archive | Preservation of the Duggar Legacy
</footer>

</body>
</html>