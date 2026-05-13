<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Earthen Hearth | Mitti ka Chulla & Bartan Archive</title>
    <style>
        :root {
            --terracotta: #b35a38;
            --clay-brown: #5d4037;
            --smoke-white: #f5f5f5;
            --gold-leaf: #d4af37;
            --ink-black: #212121;
        }

        body {
            background-color: #eaddca;
            color: var(--ink-black);
            font-family: 'Crimson Text', serif;
            margin: 0;
            padding: 0;
            line-height: 1.8;
        }

        .container {
            width: 85%;
            max-width: 1000px;
            margin: 50px auto;
            background: #fffdfa;
            padding: 60px;
            border: 1px solid #d7ccc8;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Decorative Border */
        .container::after {
            content: '';
            position: absolute;
            top: 15px; left: 15px; right: 15px; bottom: 15px;
            border: 2px solid var(--terracotta);
            opacity: 0.2;
            pointer-events: none;
        }

        header {
            text-align: center;
            border-bottom: 2px solid var(--terracotta);
            padding-bottom: 30px;
            margin-bottom: 50px;
        }

        h1 {
            font-size: 3.5em;
            color: var(--terracotta);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 5px;
        }

        .subtitle {
            font-style: italic;
            font-size: 1.4em;
            color: var(--clay-brown);
        }

        h2 {
            font-size: 2.2em;
            color: var(--clay-brown);
            border-left: 5px solid var(--terracotta);
            padding-left: 20px;
            margin-top: 60px;
        }

        .book-text {
            font-size: 1.3em;
            text-align: justify;
            color: #3e2723;
        }

        .dropcap {
            float: left;
            font-size: 5em;
            line-height: 0.8;
            padding: 10px 10px 0 0;
            color: var(--terracotta);
            font-weight: bold;
        }

        /* Clay Gallery Grid */
        .clay-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }

        .clay-card {
            background: #fbf8f3;
            border: 1px solid #efebe9;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .clay-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }

        .clay-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 3px solid var(--terracotta);
        }

        .card-info {
            padding: 20px;
            text-align: center;
        }

        .card-info h4 {
            margin: 0 0 10px 0;
            color: var(--terracotta);
            font-size: 1.5em;
        }

        .card-info p {
            font-size: 1em;
            color: #5d4037;
        }

        /* Traditional Utility List */
        .utility-box {
            background: #efebe9;
            padding: 30px;
            border-radius: 5px;
            margin: 40px 0;
        }

        .utility-box ul {
            list-style: none;
            padding: 0;
        }

        .utility-box li {
            padding: 10px 0;
            border-bottom: 1px solid #d7ccc8;
            font-size: 1.2em;
            display: flex;
            align-items: center;
        }

        .utility-box li::before {
            content: '⬥';
            color: var(--terracotta);
            margin-right: 15px;
        }

        footer {
            text-align: center;
            margin-top: 80px;
            font-size: 1.1em;
            color: var(--clay-brown);
            border-top: 1px solid #d7ccc8;
            padding-top: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Mitti di Khushboo</h1>
        <p class="subtitle">The Soul of the Dogra Kitchen: Chulla & Utensils</p>
    </header>

    <section>
        <p class="book-text">
            <span class="dropcap">T</span>he traditional Dogra kitchen is not merely a place for preparing meals; it is a sacred space where the four elements—Earth, Water, Fire, and Air—meet. In the heart of Duggar, the <b>Mitti ka Chulla</b> (clay hearth) serves as the anchor of the household, symbolizing the warmth of family and the purity of ancient traditions.
        </p>
    </section>

    <section>
        <h2>The Sacred Hearth: Mitti ka Chulla</h2>
        <p class="book-text">
            Hand-crafted from local clay mixed with husk and water, the Chulla is an architectural marvel of rural simplicity. Unlike modern stoves, the thick clay walls retain heat for hours, ensuring that the food is slow-cooked to perfection. This slow-burning fire, fueled by wood and dried cow-dung cakes, infuses the Rajmash and Ambal with a distinct smoky aroma that no modern appliance can replicate.
        </p>

        <div class="clay-grid">
            <div class="clay-card">
                <img src="culture/mitti ka chulla.webp" alt="Traditional Chulla">
                <div class="card-info">
                    <h4>The Double Hearth</h4>
                    <p>Designed to cook multiple dishes, reflecting the communal spirit of Dogra Dhams.</p>
                </div>
            </div>
            <div class="clay-card">
                <img src="culture/ritual painting.jpg" alt="Ritual Painting">
                <div class="card-info">
                    <h4>Pooja & Purity</h4>
                    <p>Traditionally smeared with fresh clay and decorated with floral patterns before auspicious days.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <h2>The Earthen Arsenal: Mitti de Bartan</h2>
        <p class="book-text">
            Science has only recently rediscovered what our ancestors knew for centuries: cooking in clay is the healthiest way to live. The porous nature of <b>Mitti de Bartan</b> allows moisture and heat to circulate through the food, preserving nutrients and neutralizing acidity.
        </p>

        <div class="clay-grid">
            <div class="clay-card">
                <img src="culture/ghada.webp" alt="Water Pot">
                <div class="card-info">
                    <h4>Ghada (The Pitcher)</h4>
                    <p>The natural refrigerator of Jammu, keeping Tawi water crystal cool during the scorching June sun.</p>
                </div>
            </div>
            <div class="clay-card">
                <img src="culture/Handi & Kunni.jpg" alt="Cooking Pot">
                <div class="card-info">
                    <h4>Handi & Kunni</h4>
                    <p>Deep earthen pots used for slow-cooking pulses and curries, enhancing the earthy minerals in the diet.</p>
                </div>
            </div>
            <div class="clay-card">
                <img src="culture/Thokar & Chapri.jpg" alt="Clay Plate">
                <div class="card-info">
                    <h4>Thokar & Chapri</h4>
                    <p>Clay lids and serving plates that bring the rustic elegance of the village to the dining floor.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="utility-box">
            <h3 style="margin-top:0; color:var(--terracotta);">The Legacy of Clay</h3>
            <ul>
                <li><b>Alkaline Balance:</b> Clay interacts with acid in food, making it easier to digest.</li>
                <li><b>Vitamin Retention:</b> Slow heat ensures that complex proteins in Rajmash are broken down without losing vitamins.</li>
                <li><b>Eco-Responsibility:</b> Everything comes from the earth and returns to the earth, leaving zero footprint.</li>
                <li><b>The Smokey Essence:</b> That incomparable 'Duggar' taste comes from the infusion of wood smoke into the porous clay.</li>
            </ul>
        </div>
    </section>

    <footer>
        <p><i>"Mitti se judna, kudrat se judna hai."</i></p>
        <p>© 2026 Dogra Heritage Archive | Preserving the Roots of Jammu</p>
    </footer>
</div>

</body>
</html>