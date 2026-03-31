<?php
include("../includes/db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include("../includes/header.php");

$user_id = $_SESSION['user_id'];

try {
    $query = "SELECT books.* FROM wishlist 
              JOIN books ON wishlist.book_id = books.id 
              WHERE wishlist.user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id]);
    $wishlist_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $wishlist_items = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Manuscripts | Bookza</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Cinzel+Decorative:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-gold: #c5a059;
            --dark-obsidian: #050505;
            --card-bg: #0a0a0a;
            --text-dim: #888;
            --cinzel: 'Cinzel', serif;
        }

        body {
            background-color: var(--dark-obsidian);
            color: #fff;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .wishlist-viewport { 
            background-image: radial-gradient(circle at 50% 10%, #111 0%, #050505 100%);
            min-height: 100vh; 
            padding: 140px 0 80px; 
        }

        .wishlist-header-section { margin-bottom: 70px; }
        .glyph-top { color: var(--royal-gold); font-size: 2.5rem; margin-bottom: 10px; opacity: 0.8; }
        .wishlist-header { 
            font-family: var(--cinzel); 
            font-weight: 900; 
            letter-spacing: 6px; 
            text-transform: uppercase;
            margin-bottom: 10px; 
        }
        .wishlist-subtitle { 
            font-size: 0.75rem; 
            letter-spacing: 4px; 
            color: var(--royal-gold); 
            text-transform: uppercase; 
            opacity: 0.6; 
        }
        .gold-line { width: 60px; height: 1px; background: var(--royal-gold); margin: 25px auto; }

        .wish-card {
            background: var(--card-bg);
            border: 1px solid rgba(197, 160, 89, 0.15);
            padding: 25px;
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .wish-card:hover {
            border-color: var(--royal-gold);
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.7);
        }

        .card-corner { 
            position: absolute; 
            width: 25px; 
            height: 25px; 
            border: 1px solid var(--royal-gold); 
            z-index: 5; 
        }
        .tl { top: -1px; left: -1px; border-right: 0; border-bottom: 0; }
        .br { bottom: -1px; right: -1px; border-left: 0; border-top: 0; }

        .thumb-container { 
            width: 100%; 
            margin-bottom: 25px; 
            background: #000;
            display: flex;
            justify-content: center;
        }
        .book-thumb {
            width: 100%;
            height: 300px;
            object-fit: contain;
            filter: drop-shadow(0 15px 30px rgba(0,0,0,0.6));
            transition: 0.5s;
        }
        .wish-card:hover .book-thumb { transform: scale(1.05); }

        .card-content { flex-grow: 1; text-align: center; display: flex; flex-direction: column; }
        .book-title { 
            font-family: var(--cinzel); 
            font-size: 0.95rem; 
            height: 2.8em; 
            overflow: hidden; 
            margin-bottom: 12px;
            color: #fff;
            letter-spacing: 1px;
        }
        .price-tag { 
            color: var(--royal-gold); 
            font-family: var(--cinzel); 
            font-size: 1.3rem; 
            margin-bottom: 25px; 
            font-weight: 700;
        }
        .price-tag small { font-size: 0.7rem; opacity: 0.8; margin-left: 5px; }

        .btn-unseal-fixed {
            background: var(--royal-gold);
            color: #000;
            text-decoration: none;
            padding: 15px;
            font-family: var(--cinzel);
            font-weight: 900;
            font-size: 0.8rem;
            letter-spacing: 2px;
            transition: 0.3s;
            display: block;
            width: 100%;
            border: none;
        }

        .btn-unseal-fixed:hover {
            background: #fff;
            color: #000;
            letter-spacing: 4px;
        }

        .card-actions { border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px; }
        .btn-remove-link {
            color: #ff4d4d;
            text-decoration: none;
            font-size: 0.7rem;
            letter-spacing: 2px;
            font-weight: 600;
            opacity: 0.5;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-remove-link:hover { opacity: 1; color: #ff0000; }

        .empty-icon { font-size: 4rem; color: var(--royal-gold); opacity: 0.2; margin-bottom: 25px; }
        .empty-text { letter-spacing: 5px; color: var(--text-dim); margin-bottom: 35px; text-transform: uppercase; }
        .btn-explore {
            display: inline-block;
            padding: 18px 45px;
            border: 1px solid var(--royal-gold);
            color: var(--royal-gold);
            text-decoration: none;
            font-family: var(--cinzel);
            letter-spacing: 4px;
            font-size: 0.85rem;
            transition: 0.4s;
        }
        .btn-explore:hover { background: var(--royal-gold); color: #000; }

        @media (max-width: 991px) {
            .book-thumb { height: 250px; }
            .wish-card { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="wishlist-viewport">
    <div class="container">
        <header class="wishlist-header-section text-center">
            <div class="glyph-top">𓄿</div>
            <h2 class="wishlist-header">SAVED MANUSCRIPTS</h2>
            <p class="wishlist-subtitle">Archive of Your Selected Treasures</p>
            <div class="gold-line"></div>
        </header>
        
        <div class="row g-5">
            <?php if(!empty($wishlist_items)): ?>
                <?php foreach($wishlist_items as $book): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="wish-card">
                        <div class="card-corner tl"></div>
                        <div class="card-corner br"></div>
                        
                        <div class="thumb-container">
                            <img src="../assets/img/covers/<?= htmlspecialchars($book['image']) ?>" 
                                 class="book-thumb" 
                                 oncontextmenu="return false" draggable="false" 
                                 alt="<?= htmlspecialchars($book['title']) ?>">
                        </div>

                        <div class="card-content">
                            <h6 class="book-title"><?= htmlspecialchars($book['title']) ?></h6>
                            <div class="price-tag">
                                <?= number_format($book['price'], 0) ?> 
                                <small>EGP</small>
                            </div>
                            
                            <a href="../pages/product.php?id=<?= $book['id'] ?>" class="btn-unseal-fixed">
                                VIEW DETAILS
                            </a>

                            <div class="card-actions mt-3">
                                <a href="../actions/toogle_wishlist.php?book_id=<?= $book['id'] ?>" class="btn-remove-link">
                                    <i class="bi bi-trash3"></i> DISCARD ARTIFACT
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="empty-icon">𓀾</div>
                    <p class="empty-text">Your Archive is Currently Silent</p>
                    <a href="../pages/collection.php" class="btn-explore">UNVEIL THE LIBRARY</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>