<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$wish_count = 0;
if (isset($conn) && isset($_SESSION['user_id'])) {
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $wish_count = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $wish_count = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookza - Sovereign Archive</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --gold-king: #c5a059; 
            --onyx-black: #050505; 
            --aura-gold: rgba(197, 160, 89, 0.4);
        }

        body { 
            background-color: var(--onyx-black); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #ffffff; 
            margin: 0;
        }

        /* --- Loader Styles --- */
        #bkz-royal-loader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle, #0a0a0a 0%, #000 100%);
            z-index: 99999; display: flex; justify-content: center; align-items: center;
            transition: all 0.8s cubic-bezier(0.65, 0, 0.35, 1);
        }
        .bkz-loader-hidden { opacity: 0; visibility: hidden; transform: scale(1.1); }
        .bkz-loader-inner { position: relative; text-align: center; }
        .bkz-loader-circles {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: clamp(200px, 40vw, 280px); height: clamp(200px, 40vw, 280px);
        }
        .bkz-circle {
            position: absolute; width: 100%; height: 100%; border: 1px solid rgba(197, 160, 89, 0.1);
            border-radius: 50%; border-top-color: var(--gold-king); animation: bkz-orbit 2s linear infinite;
        }
        .bkz-circle:nth-child(2) {
            width: 80%; height: 80%; top: 10%; left: 10%; border-bottom-color: var(--gold-king);
            border-top-color: transparent; animation-direction: reverse; animation-duration: 1.5s;
        }
        .bkz-loader-ankh {
            font-size: 2.5rem; color: var(--gold-king); display: block; margin-bottom: 10px;
            filter: drop-shadow(0 0 10px var(--aura-gold)); animation: bkz-pulse-gold 1.5s ease-in-out infinite;
        }
        .bkz-loader-logo {
            font-family: 'Cinzel Decorative', cursive; font-size: clamp(2rem, 8vw, 3rem);
            color: #fff; letter-spacing: 12px; margin: 0;
            background: linear-gradient(to bottom, #fff 0%, var(--gold-king) 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .bkz-loader-status { font-family: 'Cinzel Decorative', cursive; font-size: 0.6rem; color: #666; letter-spacing: 4px; text-transform: uppercase; }
        @keyframes bkz-orbit { to { transform: rotate(360deg); } }
        @keyframes bkz-pulse-gold { 0%, 100% { opacity: 0.6; transform: scale(1); } 50% { opacity: 1; transform: scale(1.1); } }
        body.loading-active { overflow: hidden !important; }

        /* --- Navbar Styles --- */
        .pharaonic-nav {
            background-color: rgba(5, 5, 5, 0.9);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 15px 0;
            backdrop-filter: blur(15px);
            z-index: 10000;
        }

        .dynasty-logo {
            font-family: 'Cinzel Decorative', cursive;
            color: var(--gold-king) !important;
            font-size: 1.6rem;
            letter-spacing: 4px;
            font-weight: 900;
            text-decoration: none;
            text-shadow: 0 0 10px var(--aura-gold);
        }

        .scroll-link {
            color: rgba(255,255,255,0.7) !important;
            font-family: 'Cinzel Decorative', cursive;
            font-size: 0.75rem;
            letter-spacing: 2px;
            margin: 0 15px;
            text-transform: uppercase;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .scroll-link:hover { color: var(--gold-king) !important; }

        /* Icon Container & Badge Positioning */
        .artifact-tray {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-left: auto; 
        }

        .artifact-icon {
            position: relative;
            color: var(--gold-king);
            font-size: 1.8rem; 
            transition: 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .artifact-icon:hover {
            color: #fff;
            transform: scale(1.1);
        }

        .relic-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background-color: var(--gold-king);
            color: #000;
            font-size: 0.65rem;
            font-weight: 800;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid var(--onyx-black);
            z-index: 10;
        }

        .shrine-toggler { border: none; background: transparent; padding: 0; }
        
        /* Mobile Adjustments */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: #0a0a0a;
                padding: 30px;
                margin-top: 15px;
                border: 1px solid rgba(197, 160, 89, 0.3);
                text-align: center;
            }
            .scroll-link { display: block; margin: 20px 0; font-size: 1rem; }
            .artifact-tray { 
                margin: 25px auto 0;
                justify-content: center; 
                width: 100%;
                border-top: 1px solid rgba(197, 160, 89, 0.1);
                padding-top: 20px;
            }
            .artifact-icon { margin: 0 15px; font-size: 2.2rem; }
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
                <p class="bkz-loader-status">RESTORING ANCIENT WISDOM</p>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg pharaonic-nav sticky-top">
        <div class="container">
            <a class="dynasty-logo" href="/pages/collection.php">𓂀 BOOKZA</a>
            
            <button class="shrine-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#gateMenu">
                <i class="bi bi-list" style="color: var(--gold-king); font-size: 2.2rem;"></i>
            </button>

            <div class="collapse navbar-collapse" id="gateMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="scroll-link" href="/pages/collection.php">Home</a></li>
                    <li class="nav-item"><a class="scroll-link" href="/pages/collection.php">Collections</a></li>
                    <li class="nav-item"><a class="scroll-link" href="/pages/about.php">Our Legacy</a></li>
                    <li class="nav-item"><a class="scroll-link" href="/pages/contact_us.php">Contact</a></li>
                </ul>

                <div class="artifact-tray">
                    <a href="/pages/wishlist.php" class="artifact-icon" title="Wishlist">
                        <i class="bi bi-suit-heart"></i>
                        <?php if ($wish_count > 0): ?>
                            <span class="relic-badge"><?= (int)$wish_count ?></span>
                        <?php endif; ?>
                    </a>

                    <a href="/pages/cart.php" class="artifact-icon" title="Cart">
                        <i class="bi bi-bag"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="relic-badge"><?= (int)$cart_count ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <a href="/pages/profile.php" class="artifact-icon" title="Profile">
                        <i class="bi bi-person"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    