<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Imperial Archives | Dogra Heritage</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Cinzel:wght@700&family=Faustina:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --royal-maroon: #4a0404;
            --deep-gold: #b8860b;
            --light-gold: #d4af37;
            --parchment: #fdf6e3; 
        }

        body {
            background-color: var(--parchment);
            background-image: url('https://www.transparenttextures.com/patterns/p6.png'), 
                              linear-gradient(rgba(253, 246, 227, 0.85), rgba(253, 246, 227, 0.85)),
                              url('https://images.unsplash.com/photo-1622547748225-3fc4abd2cca0?auto=format&fit=crop&q=80&w=2000'); 
            background-attachment: fixed;
            background-size: cover;
            font-family: 'Faustina', serif;
            margin: 0; padding: 0; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* HEADER SECTION */
        .header-section {
            text-align: center;
            padding: 80px 20px; /* Reduced padding */
            background: linear-gradient(rgba(74, 4, 4, 0.96), rgba(43, 2, 2, 0.98)), 
                        url('https://www.transparenttextures.com/patterns/royal-feather.png');
            color: var(--light-gold);
            border-bottom: 6px double var(--deep-gold);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .header-section h1 {
            font-family: 'Cinzel Decorative', cursive;
            font-size: 3rem; /* Slightly smaller */
            margin: 0; letter-spacing: 8px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.6);
        }

        .header-section p {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            letter-spacing: 3px;
            margin-top: 10px;
            color: var(--light-gold);
            opacity: 0.8;
        }

        /* MAIN CONTENT - CENTERED LAYOUT */
        .content-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center; /* Centered vertically */
            padding: 60px 0; /* Reduced padding */
        }

        .timeline-wrapper { 
            display: flex;
            flex-direction: row;
            overflow-x: auto;
            gap: 30px; /* Reduced gap */
            padding: 30px 50px;
            max-width: 95vw;
            scroll-behavior: smooth;
        }

        /* SCROLLBAR STYLING */
        .timeline-wrapper::-webkit-scrollbar { height: 8px; }
        .timeline-wrapper::-webkit-scrollbar-thumb {
            background: linear-gradient(var(--deep-gold), var(--light-gold));
            border-radius: 10px;
        }

        /* COMPACT ROYAL CARDS */
        .ruler-card {
            flex: 0 0 360px; /* Smaller width */
            min-height: 520px; /* Smaller height */
            background: rgba(255, 255, 255, 0.95);
            padding: 50px 35px; /* Adjust padding */
            border: 1px solid var(--deep-gold);
            outline: 5px double var(--deep-gold);
            outline-offset: -12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            position: relative;
            transition: all 0.5s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .ruler-card:hover { 
            transform: translateY(-15px); 
            box-shadow: 0 30px 60px rgba(74, 4, 4, 0.2);
            background: #fff;
        }

        .ruler-name {
            font-family: 'Cinzel', serif; 
            color: var(--royal-maroon);
            font-size: 1.8rem; /* Smaller font */
            margin: 15px 0;
            border-bottom: 2px solid var(--deep-gold);
            padding-bottom: 10px;
            text-align: center;
        }

        .description { 
            font-size: 1.1rem; /* Smaller font for readability */
            line-height: 1.7; 
            text-align: justify; 
            font-style: italic; 
            color: #111;
            margin-bottom: 20px;
        }

        /* AUDIO PANEL */
        .audio-panel {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 8px;
            padding-top: 20px;
            border-top: 1px solid var(--deep-gold);
        }

        .btn-audio {
            background: var(--parchment); 
            border: 1px solid var(--royal-maroon); 
            color: var(--royal-maroon);
            padding: 10px 5px; 
            font-family: 'Cinzel', serif; 
            font-size: 0.7rem;
            font-weight: bold;
            cursor: pointer; 
            transition: 0.3s;
            border-radius: 2px;
        }

        .btn-audio:hover { 
            background: var(--royal-maroon); 
            color: var(--light-gold); 
        }

        /* CARD DECORATION */
        .ruler-card::before {
            content: '⚜️';
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--parchment);
            padding: 0 15px;
            font-size: 1.4rem;
            color: var(--deep-gold);
        }

        /* ROYAL FOOTER */
        footer {
            background: var(--royal-maroon);
            color: var(--light-gold);
            padding: 40px 20px; /* Reduced padding */
            text-align: center;
            border-top: 5px double var(--deep-gold);
            font-family: 'Cinzel', serif;
            margin-top: auto;
        }

        .footer-content h3 {
            font-size: 1.5rem;
            letter-spacing: 4px;
            margin-bottom: 8px;
        }

        .footer-line {
            width: 80px;
            height: 2px;
            background: var(--deep-gold);
            margin: 15px auto;
        }

        .footer-links {
            font-size: 0.85rem;
            opacity: 0.7;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<header class="header-section">
    <h1>The Imperial Archives</h1>
    <p>Chronicles of the Sovereign Dogra Lineage</p>
</header>

<div class="content-container">
    <main class="timeline-wrapper">
        <article class="ruler-card">
            <div>
                <span class="era-tag" style="display:block; text-align:center; font-weight:bold; color:var(--deep-gold)">1846 - 1857 AD</span>
                <h2 class="ruler-name">Gulab Singh</h2>
                <p id="desc-gulab" class="description">"The visionary architect of the state who unified the fragmented regions of the Himalayas into a single sovereign empire through unmatched diplomacy and strategic brilliance."</p>
            </div>
            <div class="audio-panel">
                <button class="btn-audio" onclick="playAudio('desc-gulab', 'en-GB')">🇬🇧 English</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा गुलाब सिंह डोगरा राजवंश के दूरदर्शी संस्थापक और जम्मू-कश्मीर राज्य के पहले महाराजा थे।')">🇮🇳 Hindi</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा गुलाब सिंह डोगरा राजवंश दे पैहले महाराजा ते संस्थापक हे, जिन्नें रियासत गी इक झंडे थल्ले इकट्ठा कीता।')">🔱 Dogri</button>
            </div>
        </article>

        <article class="ruler-card">
            <div>
                <span class="era-tag" style="display:block; text-align:center; font-weight:bold; color:var(--deep-gold)">1857 - 1885 AD</span>
                <h2 class="ruler-name">Ranbir Singh</h2>
                <p id="desc-ranbir" class="description">"A noble patron of arts and classical wisdom who modernized the judicial framework and established Jammu as a premier seat of learning and Sanskrit research."</p>
            </div>
            <div class="audio-panel">
                <button class="btn-audio" onclick="playAudio('desc-ranbir', 'en-GB')">🇬🇧 English</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा रणबीर सिंह कला और विद्या के महान संरक्षक थे जिन्होंने कानूनी प्रणाली का आधुनिकीकरण किया।')">🇮🇳 Hindi</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा रणबीर सिंह इक विद्वान राजा हे, जिन्नें डोगरी ते संस्कृत साहित्य गी पूरी दुनिया च बढ़ावा दित्ता।')">🔱 Dogri</button>
            </div>
        </article>

        <article class="ruler-card">
            <div>
                <span class="era-tag" style="display:block; text-align:center; font-weight:bold; color:var(--deep-gold)">1885 - 1925 AD</span>
                <h2 class="ruler-name">Pratap Singh</h2>
                <p id="desc-pratap" class="description">"His reign heralded a golden era of modern infrastructure, introducing the first railways, healthcare networks, and sustainable water systems across the state."</p>
            </div>
            <div class="audio-panel">
                <button class="btn-audio" onclick="playAudio('desc-pratap', 'en-GB')">🇬🇧 English</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा प्रताप सिंह के शासनकाल में रेलवे, आधुनिक स्वास्थ्य सेवा और बुनियादी ढांचे का अभूतपूर्व विकास हुआ।')">🇮🇳 Hindi</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा प्रताप सिंह दे टेम च रियासत च पैहली बारी रेल गड्डी, हस्पताल ते सड़कें दा आधुनिक जाल बिछैया गेया।')">🔱 Dogri</button>
            </div>
        </article>

        <article class="ruler-card">
            <div>
                <span class="era-tag" style="display:block; text-align:center; font-weight:bold; color:var(--deep-gold)">1925 - 1948 AD</span>
                <h2 class="ruler-name">Hari Singh</h2>
                <p id="desc-hari" class="description">"A progressive monarch and patriot whose historic declaration, 'Justice is my Religion,' catalyzed revolutionary social reforms and educational empowerment for all."</p>
            </div>
            <div class="audio-panel">
                <button class="btn-audio" onclick="playAudio('desc-hari', 'en-GB')">🇬🇧 English</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा हरि सिंह एक प्रगतिशील शासक थे जिनका मानना था कि न्याय ही उनका सबसे बड़ा धर्म है।')">🇮🇳 Hindi</button>
                <button class="btn-audio" onclick="playAudioHindi('महाराजा हरी सिंह इक बहादुर ते प्रगतिशील राजा हे, जिन्नें आखेया हा जे न्याय ई मेरा धर्म ऐ।')">🔱 Dogri</button>
            </div>
        </article>

        <article class="ruler-card">
            <div>
                <span class="era-tag" style="display:block; text-align:center; font-weight:bold; color:var(--deep-gold)">1949 - Present</span>
                <h2 class="ruler-name">Dr. Karan Singh</h2>
                <p id="desc-karan" class="description">"A globally acclaimed philosopher-statesman who gracefully transitioned the empire into a democracy and remains a lighthouse of cultural wisdom and heritage."</p>
            </div>
            <div class="audio-panel">
                <button class="btn-audio" onclick="playAudio('desc-karan', 'en-GB')">🇬🇧 English</button>
                <button class="btn-audio" onclick="playAudioHindi('डॉ. करण सिंह एक विश्व-प्रसिद्ध दार्शनिक और राजनेता हैं जिन्होंने आधुनिक भारत के निर्माण में बड़ा योगदान दिया।')">🇮🇳 Hindi</button>
                <button class="btn-audio" onclick="playAudioHindi('डॉ करण सिंह डोगरा राजवंश दे आख़री वारिस ते इक महान विद्वान न, जिन्नें पूरी दुनिया च डोगerें दा मान वधाइया।')">🔱 Dogri</button>
            </div>
        </article>
    </main>
</div>

<footer>
    <div class="footer-content">
        <h3>The Heritage of Duggar</h3>
        <div class="footer-line"></div>
        <p>Preserving the legacy of valour, justice, and culture for future generations.</p>
        <div class="footer-links">
            &copy; 2026 | Imperial Archives Portal | Udhampur Heritage Division
        </div>
    </div>
</footer>

<script>
    function playAudio(elementId, lang) {
        window.speechSynthesis.cancel();
        let text = document.getElementById(elementId).innerText;
        let speech = new SpeechSynthesisUtterance(text);
        speech.lang = lang;
        speech.rate = 0.85; 
        window.speechSynthesis.speak(speech);
    }

    function playAudioHindi(text) {
        window.speechSynthesis.cancel();
        let speech = new SpeechSynthesisUtterance(text);
        speech.lang = 'hi-IN';
        speech.rate = 0.85;
        window.speechSynthesis.speak(speech);
    }
</script>

</body>
</html>