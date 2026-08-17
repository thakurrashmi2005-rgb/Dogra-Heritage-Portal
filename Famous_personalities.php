<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eminent Figures of Duggar | Royal Heritage Archive</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Crimson+Pro:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --royal-maroon: #6b1414;
            --maroon-dark: #4a0e0e;
            --antique-gold: #b89550;
            --gold-light: #d4c8b0;
            --parchment-white: #fdfaf5;
            --card-bg: #ffffff;
            --text-main: #1a1a1a;
            --text-muted: #4a4a4a;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #ede6d9;
            color: var(--text-main);
            font-family: 'Crimson Pro', serif;
            line-height: 1.8;
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            -webkit-font-smoothing: antialiased;
        }

        /* Back Navigation Button */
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
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: var(--maroon-dark);
            color: var(--antique-gold);
            transform: translateX(-3px);
            border-color: #ffffff;
        }

        /* Main Container */
        .archive-scroll {
            width: 90%;
            max-width: 1100px;
            margin: 80px auto 60px;
            background: var(--parchment-white);
            padding: 70px 60px;
            border: 1px solid var(--gold-light);
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Gold Outer Border Frame */
        .archive-scroll::before {
            content: "";
            position: absolute;
            top: 15px; left: 15px; right: 15px; bottom: 15px;
            border: 1px solid var(--antique-gold);
            opacity: 0.35;
            pointer-events: none;
        }

        header {
            text-align: center;
            border-bottom: 3px double var(--antique-gold);
            padding-bottom: 30px;
            margin-bottom: 50px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(2rem, 4vw, 3.2rem);
            color: var(--royal-maroon);
            letter-spacing: 4px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .subtitle {
            font-style: italic;
            font-size: 1.15rem;
            color: var(--antique-gold);
            margin-top: 10px;
            letter-spacing: 2px;
            font-weight: 600;
        }

        /* Section Category Titles */
        .category-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 60px 0 30px;
            border-bottom: 2px solid var(--gold-light);
            padding-bottom: 12px;
        }

        .category-header i {
            font-size: 1.8rem;
            color: var(--royal-maroon);
        }

        .category-header h2 {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            color: var(--royal-maroon);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Profile Row Card Layout */
        .profile-card {
            display: flex;
            background: var(--card-bg);
            border: 1px solid var(--gold-light);
            border-left: 5px solid var(--royal-maroon);
            margin-bottom: 35px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(107, 20, 20, 0.1);
        }

        /* Side Photo Box */
        .profile-photo-wrapper {
            flex: 0 0 300px;
            position: relative;
            background-color: #f4efe4;
            border-right: 1px solid var(--gold-light);
        }

        .profile-photo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
            filter: sepia(15%);
            transition: filter 0.3s ease;
        }

        .profile-card:hover .profile-photo-wrapper img {
            filter: sepia(0%);
        }

        /* Content Text Area */
        .profile-details {
            flex: 1;
            padding: 30px;
        }

        .profile-details h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.6rem;
            color: var(--royal-maroon);
            margin-bottom: 4px;
        }

        .title-badge {
            display: inline-block;
            font-family: 'Cinzel', serif;
            font-size: 0.85rem;
            color: var(--antique-gold);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
        }

        .profile-details p {
            font-size: 1.15rem;
            color: var(--text-muted);
            text-align: justify;
            margin-bottom: 15px;
        }

        .key-legacy {
            background: #faf6ed;
            padding: 12px 18px;
            border-left: 3px solid var(--antique-gold);
            font-size: 1.05rem;
            color: var(--text-main);
            font-style: italic;
        }

        .key-legacy strong {
            font-style: normal;
            color: var(--royal-maroon);
            font-family: 'Cinzel', serif;
        }

        footer {
            text-align: center;
            margin-top: 70px;
            padding-top: 25px;
            color: var(--antique-gold);
            font-family: 'Cinzel', serif;
            font-size: 0.85rem;
            letter-spacing: 2px;
            border-top: 1px solid var(--gold-light);
        }

        /* Responsive Breakpoints */
        @media (max-width: 850px) {
            .archive-scroll {
                padding: 40px 25px;
                width: 95%;
            }

            .profile-card {
                flex-direction: column;
            }

            .profile-photo-wrapper {
                flex: none;
                width: 100%;
                height: 320px;
                border-right: none;
                border-bottom: 1px solid var(--gold-light);
            }

            .btn-back {
                position: relative;
                top: 0;
                left: 0;
                margin: 20px 0 0 20px;
            }
        }
    </style>
</head>
<body>

<a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> BACK TO HOME</a>

<main class="archive-scroll">
    <header>
        <h1>Architects of Duggar Identity</h1>
        <p class="subtitle">VALOUR • LITERATURE • ARTISTRY • STATESMANSHIP</p>
    </header>

    <!-- SECTION 1: MILITARY & REFORMERS -->
    <section>
        <div class="category-header">
            <i class="fa-solid fa-shield-halved"></i>
            <h2>1. Military Stalwarts & Military Genius</h2>
        </div>

        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/general Zorawar Singh.jpg" alt="General Zorawar Singh">
            </div>
            <div class="profile-details">
                <h3>General Zorawar Singh</h3>
                <span class="title-badge">The Napoleon of India (1786–1841)</span>
                <p>
                    Revered as one of India's greatest military strategists, General Zorawar Singh was the commander under Maharaja Gulab Singh who expanded the frontiers of the Duggar realm beyond the Himalayas. He accomplished unmatched feats by conquering high-altitude mountain territories including Ladakh, Baltistan, and Kishtwar, and launching courageous campaigns into Western Tibet.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Secured the northern frontiers of modern India through high-altitude warfare mastery.
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: LITERATURE & LANGUAGE ICONS -->
    <section>
        <div class="category-header">
            <i class="fa-solid fa-feather-pointed"></i>
            <h2>2. Literature & Language Icons (Dogri Saahitya)</h2>
        </div>

        <!-- Padma Sachdev -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/Padma Sachdev.jpg" alt="Padma Sachdev">
            </div>
            <div class="profile-details">
                <h3>Padma Sachdev</h3>
                <span class="title-badge">Mother of Modern Dogri Poetry (1940–2021)</span>
                <p>
                    Padma Sachdev was a pathbreaking poetess and novelist who single-handedly elevated Dogri literature to global prominence. Writing with profound emotional warmth and regional resonance, her famous poetry collection <em>'Meri Kavita Mere Geet'</em> won the prestigious Sahitya Akademi Award. She was conferred with the Padma Shri for her monumental contribution to the vernacular arts.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Introduced the sweetness of Dogri poetry to national and international literary platforms.
                </div>
            </div>
        </div>

        <!-- Prof. Ram Nath Shastri -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/Prof. Ram Nath Shastri.jpg" alt="Prof. Ram Nath Shastri">
            </div>
            <div class="profile-details">
                <h3>Prof. Ram Nath Shastri</h3>
                <span class="title-badge">Father of Modern Dogri (1914–2009)</span>
                <p>
                    A scholar, teacher, and cultural visionary, Professor Ram Nath Shastri devoted his lifetime to resurrecting the Dogri language from local folk dialects into a recognized literary tongue. As a founding member of the Dogri Sanstha in 1944, he spearheaded the historic movement that ultimately led to Dogri's inclusion in the 8th Schedule of the Constitution of India.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Institutionalized Dogri grammar, prose, and constitutional recognition.
                </div>
            </div>
        </div>

        <!-- Dinoo Bhai Pant -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/Dinoo Bhai Pant.jpg" alt="Dinoo Bhai Pant">
            </div>
            <div class="profile-details">
                <h3>Dinoo Bhai Pant</h3>
                <span class="title-badge">Pioneer of Modern Dogri Drama & Verse (1917–1992)</span>
                <p>
                    Dinoo Bhai Pant was a revolutionary poet and playwright whose iconic works, such as <em>'Guttlyun'</em> and <em>'Sarha Bap'</em>, ignited a renaissance in Dogri folk theater and social reform. His writing captured the hardships, wit, and resilience of everyday life in the hills of Jammu, giving a authentic voice to the local populace.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Pioneered social realism and theatrical performances in Dogri folk literature.
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: MUSIC, ARTS & CINEMA -->
    <section>
        <div class="category-header">
            <i class="fa-solid fa-drum"></i>
            <h2>3. Music, Arts & Cinema (Kala aur Sangeet)</h2>
        </div>

        <!-- Ustad Allah Rakha -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/Ustad Allah Rakha.jpg" alt="Ustad Allah Rakha">
            </div>
            <div class="profile-details">
                <h3>Ustad Allah Rakha</h3>
                <span class="title-badge">World Virtuoso of Tabla (1919–2000)</span>
                <p>
                    Born in Ghagwal (Jammu), Ustad Allah Rakha Qureshi was an legendary Indian classical musician who elevated the accompaniment of Tabla into a world-famous solo art form. As the principal accompanist to Pandit Ravi Shankar, he introduced traditional rhythm cycles to global audiences, forever etching the musical roots of Jammu onto international classical stages.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Brought Indian rhythm and classical percussion to worldwide acclaim.
                </div>
            </div>
        </div>

        <!-- Pandit Shivkumar Sharma -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/Pandit Shivkumar Sharma.jpg" alt="Pandit Shivkumar Sharma">
            </div>
            <div class="profile-details">
                <h3>Pandit Shivkumar Sharma</h3>
                <span class="title-badge">Santoor Maestro & Cultural Icon (1938–2022)</span>
                <p>
                    A master musical innovator from Jammu, Pandit Shivkumar Sharma adapted the folk instrument *Santoor*—originally used in Sufiana music—into a mainstay classical concert instrument. Recipient of both the Padma Shri and Padma Vibhushan, his hypnotic compositions bridged Himalayan folk traditions with Indian classical purity.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Transformed a regional folk instrument into a globally celebrated classical art form.
                </div>
            </div>
        </div>

        <!-- Malika Pukhraj -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/Malika Pukhra.jpg" alt="Malika Pukhraj">
            </div>
            <div class="profile-details">
                <h3>Malika Pukhraj</h3>
                <span class="title-badge">Legendary Queen of Ghazal & Dogri Folk (1912–2004)</span>
                <p>
                    Hailing from Mirpur (Jammu region), Malika Pukhraj was appointed as a court singer in the royal durbar of Maharaja Hari Singh at a young age. Celebrated for her mesmerizing rendition of Hafeez Jullundhri’s <em>'Abhi To Main Jawan Hoon'</em>, she maintained an enduring connection to her roots, immortalizing numerous soulful Dogri folk melodies.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Preserved vintage court music and rural Dogri melodies with iconic vocal grace.
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: STATESMEN & INTELLECTUALS -->
    <section>
        <div class="category-header">
            <i class="fa-solid fa-landmark"></i>
            <h2>4. Statesmen, Intellectuals & National Heroes</h2>
        </div>

        <!-- Dr. Karan Singh -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/karan_singh.jpg" alt="Dr. Karan Singh">
            </div>
            <div class="profile-details">
                <h3>Dr. Karan Singh</h3>
                <span class="title-badge">Diplomat, Scholar & Visionary Statesman (Born 1931)</span>
                <p>
                    Son of Maharaja Hari Singh, Dr. Karan Singh seamlessly transitioned Jammu & Kashmir from royalty to democracy, serving as Regent, Sadr-i-Riyasat, and Governor. An internationally acclaimed scholar of Vedanta and diplomacy, he established the Amar Mahal Museum & Library and Sri Ranbir Sanskrit Research Institute to preserve the art and literature of the region.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> Preserved Dogra royal heritage while serving India as a distinguished cabinet minister and diplomat.
                </div>
            </div>
        </div>

        <!-- Brigadier Rajinder Singh -->
        <div class="profile-card">
            <div class="profile-photo-wrapper">
                <img src="images/brigadier rajinder singh.jpg" alt="Brigadier Rajinder Singh">
            </div>
            <div class="profile-details">
                <h3>Brigadier Rajinder Singh</h3>
                <span class="title-badge">Savior of Kashmir • MVC (1899–1947)</span>
                <p>
                    Born in Bagoona (Samba), Chief of Staff of the State Forces Brigadier Rajinder Singh displayed heroism during the 1947 raider invasion. With a handful of soldiers, he held off thousands of invaders along the Uri sector for critical days under Maharaja Hari Singh's explicit orders, sacrificing his life to enable the signing of the Instrument of Accession.
                </p>
                <div class="key-legacy">
                    <strong>Historical Impact:</strong> First recipient of Independent India’s Maha Vir Chakra (MVC); saved Kashmir from occupation.
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 THE ROYAL DUGGAR ARCHIVE | HONOURING OUR HERITAGE LEGENDS</p>
    </footer>
</main>

</body>
</html>