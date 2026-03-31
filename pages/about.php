<?php
session_start();
include("../includes/db.php");
include("../includes/header.php");
?>

<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Inter:wght@300;400;600&family=EB+Garamond:ital,wght@0,400;1,400&display=swap" rel="stylesheet">

<div class="bkz-about-universe">
    <div class="bkz-about-wrapper">
        <div class="bkz-main-frame">
            <div class="bkz-corner bkz-c-tl"></div>
            <div class="bkz-corner bkz-c-tr"></div>
            <div class="bkz-corner bkz-c-bl"></div>
            <div class="bkz-corner bkz-c-br"></div>

            <header class="bkz-header">
                <h1>BOOKZA</h1>
                <p class="bkz-sub-ascii">KNOWLEDGE IS ETERNITY</p>
            </header>

            <div class="bkz-intro">
                <p>"A digital sanctuary where human wisdom is etched into the stars. We preserve the past to enlighten the future, transforming every scroll into an immortal flame of knowledge."</p>
            </div>

            <div class="bkz-stats-ribbon">
                <div class="bkz-stat-item">
                    <span class="bkz-stat-num">50K+</span>
                    <span class="bkz-stat-lab">Sacred Scrolls</span>
                </div>
                <div class="bkz-stat-item">
                    <span class="bkz-stat-num">100+</span>
                    <span class="bkz-stat-lab">Scribes</span>
                </div>
                <div class="bkz-stat-item">
                    <span class="bkz-stat-num">24/7</span>
                    <span class="bkz-stat-lab">Archive Access</span>
                </div>
                <div class="bkz-stat-item">
                    <span class="bkz-stat-num">Global</span>
                    <span class="bkz-stat-lab">Reach</span>
                </div>
            </div>

            <div class="bkz-features-grid">
                <div class="bkz-feat-card">
                    <span class="bkz-icon">𓂀</span>
                    <h3>The Archive</h3>
                    <p>A curated collection of classic literature, ancient philosophy, and modern scientific breakthroughs.</p>
                </div>
                <div class="bkz-feat-card">
                    <span class="bkz-icon">𓏛</span>
                    <h3>Swift Search</h3>
                    <p>Our intelligent retrieval system acts as a digital librarian, bringing the right book to you instantly.</p>
                </div>
                <div class="bkz-feat-card">
                    <span class="bkz-icon">𓋹</span>
                    <h3>Global Reach</h3>
                    <p>Boundless knowledge that follows you. Access your personal library from any device, anywhere.</p>
                </div>
                <div class="bkz-feat-card">
                    <span class="bkz-icon">𓇚</span>
                    <h3>Sacred Community</h3>
                    <p>Join a fellowship of scholars and thinkers. Share insights and discuss the eternal truths.</p>
                </div>
            </div>

            <div class="bkz-vision-section">
                <h2 class="bkz-section-title">Our Royal Vision</h2>
                <div class="bkz-vision-content">
                    <p>Bookza is not just a bookstore; it is a legacy. Our mission is to democratize wisdom, ensuring that the heavy gates of the great archives are open to every seeker of truth, regardless of their station.</p>
                </div>
            </div>

            <section class="bkz-developer-box">
                <div class="bkz-dev-image">
                    <img src="../assets/data/IMG-20251118-WA0024.jpg" oncontextmenu="return false" draggable="false"  alt="The Architect">
                </div>
                <div class="bkz-dev-info">
                    <span class="bkz-dev-role">FULL STACK WEB DEVELOPER</span>
                    <h2>Ahmed Khames</h2>
                    <p>
                        "I built Bookza to ensure the written word remains immortal. In an era of fleeting information, I designed this archive as a sanctuary for those who value the weight of true knowledge. Every line of code is a bridge between history and the future."
                    </p>
                    <div class="bkz-hieroglyphs">
                        𓋹 𓂀 𓂧 𓏛 𓅓
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
    .bkz-about-universe {
        background-color: #000;
        width: 100%;
        overflow-x: hidden;
        position: relative;
    }

    .bkz-about-wrapper {
        padding: 80px 15px;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .bkz-main-frame {
        position: relative;
        width: 100%;
        max-width: 1100px;
        background: #050505;
        border: 1px solid rgba(191, 149, 63, 0.2);
        padding: clamp(40px, 8vw, 80px) clamp(20px, 5vw, 60px);
        box-sizing: border-box;
    }

    .bkz-corner {
        position: absolute;
        width: clamp(30px, 10vw, 60px);
        height: clamp(30px, 10vw, 60px);
        border: 3px solid #bf953f;
        z-index: 10;
        pointer-events: none;
    }
    .bkz-c-tl { top: -5px; left: -5px; border-right: 0; border-bottom: 0; }
    .bkz-c-tr { top: -5px; right: -5px; border-left: 0; border-bottom: 0; }
    .bkz-c-bl { bottom: -5px; left: -5px; border-right: 0; border-top: 0; }
    .bkz-c-br { bottom: -5px; right: -5px; border-left: 0; border-top: 0; }

    .bkz-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .bkz-header h1 {
        font-family: 'Cinzel Decorative', cursive;
        font-size: clamp(2.2rem, 10vw, 5rem);
        color: #bf953f;
        margin: 0;
        letter-spacing: clamp(5px, 2vw, 12px);
    }

    .bkz-sub-ascii {
        color: #444;
        letter-spacing: 5px;
        font-size: 0.75rem;
        margin-top: 10px;
    }

    .bkz-intro {
        text-align: center;
        max-width: 850px;
        margin: 0 auto 60px;
    }

    .bkz-intro p {
        font-family: 'EB Garamond', serif;
        font-size: clamp(1.1rem, 4vw, 1.5rem);
        line-height: 1.6;
        color: #d1d1d1;
        font-style: italic;
    }

    .bkz-stats-ribbon {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-bottom: 60px;
        padding: 30px 0;
        border-top: 1px solid rgba(191, 149, 63, 0.1);
        border-bottom: 1px solid rgba(191, 149, 63, 0.1);
    }

    .bkz-stat-item {
        text-align: center;
        min-width: 140px;
        flex: 1;
    }

    .bkz-stat-num {
        display: block;
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: #bf953f;
        font-weight: bold;
    }

    .bkz-stat-lab {
        font-size: 0.65rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .bkz-features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 80px;
    }

    .bkz-feat-card {
        padding: 40px 25px;
        background: #080808;
        border: 1px solid rgba(191, 149, 63, 0.1);
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        z-index: 1;
    }

    .bkz-feat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(180deg, rgba(191, 149, 63, 0.05) 0%, transparent 100%);
        opacity: 0;
        transition: 0.5s ease;
        z-index: -1;
    }

    .bkz-feat-card:hover {
        border-color: #bf953f;
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6);
    }

    .bkz-feat-card:hover::before {
        opacity: 1;
    }

    .bkz-icon {
        font-size: 2.5rem;
        color: #bf953f;
        display: block;
        margin-bottom: 20px;
        transition: 0.5s transform ease;
    }

    .bkz-feat-card:hover .bkz-icon {
        transform: scale(1.2) rotate(5deg);
        text-shadow: 0 0 20px rgba(191, 149, 63, 0.4);
    }

    .bkz-feat-card h3 {
        font-family: 'Cinzel', serif;
        color: #fff;
        font-size: 1.2rem;
        margin-bottom: 15px;
        letter-spacing: 2px;
    }

    .bkz-feat-card:hover h3 { color: #bf953f; }

    .bkz-feat-card p {
        font-size: 0.85rem;
        color: #888;
        line-height: 1.6;
    }

    .bkz-vision-section {
        text-align: center;
        margin-bottom: 80px;
        padding: 40px 20px;
        background: rgba(191, 149, 63, 0.02);
        border: 1px solid rgba(191, 149, 63, 0.05);
    }

    .bkz-section-title {
        font-family: 'Cinzel Decorative';
        color: #bf953f;
        font-size: 1.8rem;
        margin-bottom: 25px;
    }

    .bkz-vision-content p {
        font-family: 'EB Garamond';
        font-size: 1.3rem;
        color: #aaa;
        max-width: 750px;
        margin: 0 auto;
        line-height: 1.7;
    }

    .bkz-developer-box {
        display: flex;
        flex-direction: column;
        gap: 40px;
        align-items: center;
        border-top: 1px solid #1a1a1a;
        padding-top: 60px;
    }

    @media (min-width: 900px) {
        .bkz-developer-box { flex-direction: row; text-align: left; }
    }

    .bkz-dev-image {
        width: 100%;
        max-width: 280px;
        aspect-ratio: 3/4;
        background: #111;
        border: 1px solid #bf953f;
        overflow: hidden;
        flex-shrink: 0;
    }

    .bkz-dev-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: grayscale(100%);
        transition: 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .bkz-dev-image:hover img {
        filter: grayscale(0%);
        transform: scale(1.1);
    }

    .bkz-dev-info { width: 100%; }

    .bkz-dev-role {
        display: block;
        color: #666;
        font-size: 0.75rem;
        letter-spacing: 3px;
        margin-bottom: 10px;
    }

    .bkz-dev-info h2 {
        font-family: 'Cinzel Decorative';
        color: #bf953f;
        font-size: clamp(1.5rem, 4vw, 2rem);
        margin-bottom: 15px;
    }

    .bkz-dev-info p {
        font-family: 'EB Garamond', serif;
        font-size: 1.2rem;
        color: #bbb;
        line-height: 1.6;
    }

    .bkz-hieroglyphs {
        margin-top: 30px;
        font-size: 1.5rem;
        color: #bf953f;
        opacity: 0.4;
        letter-spacing: 15px;
    }

    @media (max-width: 600px) {
        .bkz-stat-item { min-width: 45%; }
        .bkz-features-grid { grid-template-columns: 1fr; }
    }
</style>

<?php include("../includes/footer.php"); ?>