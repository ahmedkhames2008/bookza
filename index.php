<?php
session_start();
                     if(isset($_SESSION['user_id'])){
                         header("Location: /pages/profile.php");
                         exit;
                     }
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOKZA | The Grand Archive</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --gold: #c5a059; 
            --dark-bg: #050505;
            --card-bg: rgba(255, 255, 255, 0.02);
            --border: rgba(197, 160, 89, 0.15);
        }

        body { 
            background-color: var(--dark-bg); 
            font-family: 'Outfit', sans-serif; 
            color: #ffffff; 
            overflow-x: hidden;
        }

        #bkz-royal-loader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle, #0a0a0a 0%, #000 100%);
            z-index: 99999; display: flex; justify-content: center; align-items: center;
            transition: all 0.8s ease;
        }
        .bkz-loader-inner { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .bkz-loader-circles { position: absolute; width: 300px; height: 300px; display: flex; justify-content: center; align-items: center; }
        .bkz-circle { position: absolute; width: 100%; height: 100%; border: 2px solid rgba(197, 160, 89, 0.1); border-radius: 50%; border-top-color: var(--gold); animation: bkz-orbit 2s linear infinite; }
        .bkz-circle:nth-child(2) { width: 80%; height: 80%; border-bottom-color: var(--gold); border-top-color: transparent; animation-direction: reverse; animation-duration: 1.5s; }
        .bkz-loader-brand { text-align: center; z-index: 2; }
        .bkz-loader-ankh { font-size: 2.5rem; color: var(--gold); display: block; margin-bottom: 10px; animation: pulse 1.5s infinite; }
        .bkz-loader-logo { font-family: 'Cinzel Decorative'; font-size: 2.5rem; letter-spacing: 10px; margin: 0; background: linear-gradient(to bottom, #fff, var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .bkz-loader-bar { width: 0; height: 2px; background: linear-gradient(to right, transparent, var(--gold), transparent); margin: 15px auto; animation: line 1.2s forwards; animation-delay: 0.3s; }
        .bkz-loader-status { font-size: 0.7rem; letter-spacing: 4px; color: var(--gold); opacity: 0.8; }
        @keyframes bkz-orbit { to { transform: rotate(360deg); } }
        @keyframes pulse { 0%,100%{opacity:.5;} 50%{opacity:1;} }
        @keyframes line { to { width: 200px; } }
        .bkz-loader-hidden { opacity: 0; visibility: hidden; pointer-events: none; }


        .main-navbar { border-bottom: 1px solid var(--border); background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); }
        .navbar-brand { font-family: 'Cinzel Decorative'; color: var(--gold) !important; letter-spacing: 2px; }

        .hero-v2 {
            min-height: 90vh;
            display: flex;
            align-items: center;
            padding: 120px 0 60px;
            background: radial-gradient(circle at 10% 20%, rgba(197, 160, 89, 0.05) 0%, transparent 50%);
        }
        .hero-tag { color: var(--gold); letter-spacing: 5px; font-weight: 700; font-size: 0.75rem; display: block; margin-bottom: 15px; }
        .hero-title { font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 800; line-height: 1.1; margin-bottom: 25px; }
        .hero-title span { color: var(--gold); }
        .hero-desc { color: #888; font-size: 1.1rem; line-height: 1.7; margin-bottom: 40px; max-width: 500px; }

        .stats-row { background: var(--card-bg); border: 1px solid var(--border); padding: 30px; margin-top: 20px; position: relative; z-index: 10; backdrop-filter: blur(5px); }
        .stat-card { text-align: center; border-right: 1px solid var(--border); }
        .stat-card:last-child { border-right: none; }
        .stat-num { display: block; font-size: 1.8rem; font-weight: 800; color: var(--gold); }
        .stat-label { font-size: 0.7rem; letter-spacing: 2px; color: #555; text-transform: uppercase; }

        .section-title { font-family: 'Cinzel', serif; text-align: center; margin-bottom: 60px; }
        .section-title h2 { font-size: 2.5rem; font-weight: 700; }
        .section-title div { width: 60px; height: 3px; background: var(--gold); margin: 20px auto; }

        .feature-card-v2 {
            background: var(--card-bg);
            border: 1px solid var(--border);
            padding: 40px;
            height: 100%;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .feature-card-v2:hover { border-color: var(--gold); background: rgba(197, 160, 89, 0.05); transform: translateY(-10px); }
        .icon-circle {
            width: 70px; height: 70px; background: rgba(197, 160, 89, 0.1);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin-bottom: 25px; color: var(--gold); font-size: 1.8rem;
        }

        /* Buttons */
        .btn-bkz-primary {
            background: var(--gold); color: #000; font-weight: 800; border-radius: 0;
            padding: 16px 35px; letter-spacing: 1px; transition: 0.4s; border: 1px solid var(--gold);
        }
        .btn-bkz-primary:hover { background: transparent; color: var(--gold); box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2); }

        .btn-bkz-outline {
            border: 1px solid #333; color: #fff; font-weight: 600; border-radius: 0;
            padding: 16px 35px; transition: 0.4s;
        }
        .btn-bkz-outline:hover { border-color: var(--gold); color: var(--gold); }

        @media (max-width: 768px) {
            .stat-card { border-right: none; border-bottom: 1px solid var(--border); padding: 15px 0; }
            .stat-card:last-child { border-bottom: none; }
            .hero-v2 { text-align: center; padding-top: 150px; }
            .hero-desc { margin: 0 auto 40px; }
        }
    </style>
</head>
<body class="loading-active">

    <div id="bkz-royal-loader">
        <div class="bkz-loader-inner">
            <div class="bkz-loader-circles">
                <div class="bkz-circle"></div>
                <div class="bkz-circle"></div>
            </div>
            <div class="bkz-loader-brand">
                <span class="bkz-loader-ankh">𓋹</span>
                <h1 class="bkz-loader-logo">BOOKZA</h1>
                <div class="bkz-loader-bar"></div>
                <p class="bkz-loader-status">RESTORING ANCIENT WISDOM</p>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top main-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">BOOKZA</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-grid-3x3-gap text-gold" style="color: var(--gold); font-size: 1.5rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link px-3" href="pages/collection.php">ARCHIVE</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link px-3 text-warning" href="pages/logout.php">LOGOUT</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link px-3" href="pages/login.php">AUTHORIZE</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-v2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="hero-tag">DIGITAL MANUSCRIPTS ARC</span>
                    <h1 class="hero-title">Elevate Your <span>Intellect</span> To Royalty.</h1>
                    <p class="hero-desc">The world's most sophisticated digital library for researchers, scholars, and elite readers. Your private vault of knowledge awaits.</p>
                    <div class="d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start">
                        <a href="pages/collection.php" class="btn btn-bkz-primary">GET STARTED</a>
                        <a href="/pages/collection.php" class="btn btn-bkz-outline">VIEW COLLECTIONS</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="ps-5 text-center">
                        <i class="bi bi-shield-shaded" style="font-size: 18rem; color: rgba(197,160,89,0.03); position: absolute; transform: translate(-50%, -50%);"></i>
                        <img src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png" draggable="false" class="img-fluid opacity-75 shadow-lg" style="max-width: 400px; filter: sepia(1) brightness(0.8);" alt="Empire">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="stats-row row">
            <div class="col-md-3 stat-card">
                <span class="stat-num">15K+</span>
                <span class="stat-label">Rare Titles</span>
            </div>
            <div class="col-md-3 stat-card">
                <span class="stat-num">24/7</span>
                <span class="stat-label">Scribe Support</span>
            </div>
            <div class="col-md-3 stat-card">
                <span class="stat-num">100%</span>
                <span class="stat-label">Encrypted</span>
            </div>
            <div class="col-md-3 stat-card">
                <span class="stat-num">FREE</span>
                <span class="stat-label">Trial Access</span>
            </div>
        </div>
    </div>

    <section class="py-5 mt-5">
        <div class="container py-5">
            <div class="section-title">
                <h2>The Imperial Features</h2>
                <div></div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card-v2">
                        <div class="icon-circle"><i class="bi bi-command"></i></div>
                        <h4 class="fw-bold mb-3">Pure Interface</h4>
                        <p class="text-secondary small">Experience a distraction-free reading environment designed for deep focus and comprehension.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card-v2">
                        <div class="icon-circle"><i class="bi bi-fingerprint"></i></div>
                        <h4 class="fw-bold mb-3">Biometric Vault</h4>
                        <p class="text-secondary small">Your library is your legacy. We ensure it remains accessible only to you through high-tier protocols.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card-v2">
                        <div class="icon-circle"><i class="bi bi-stars"></i></div>
                        <h4 class="fw-bold mb-3">Elite Curation</h4>
                        <p class="text-secondary small">Every manuscript is hand-picked by our master librarians based on its global and historical impact.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 text-center border-top border-secondary mt-5 opacity-50">
        <p class="small mb-0">© 2026 BOOKZA | BY AHMED KHAMES</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.addEventListener("load", function() {
            const loader = document.getElementById("bkz-royal-loader");
            setTimeout(() => {
                loader.classList.add("bkz-loader-hidden");
                document.body.classList.remove("loading-active");
                setTimeout(() => { loader.style.display = "none"; }, 800);
            }, 1800);
        });
    </script>
</body>
</html>