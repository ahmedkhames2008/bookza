<?php
session_start();

include("../functions/book_functions.php");
include("../includes/db.php");
include("../includes/header.php");

$user_id = $_SESSION["user_id"] ?? 0;

$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll();

$current_cat = $_GET['category'] ?? 'all';
$search_query = $_GET['search'] ?? '';

$sql = "SELECT * FROM books WHERE 1=1";
$params = [];

if ($current_cat != 'all') {
    $sql .= " AND category_id = ?";
    $params[] = $current_cat;
}

if (!empty($search_query)) {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$sql .= " ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$faved_books = [];
if ($user_id > 0) {
    $wish_query = $conn->prepare("SELECT book_id FROM wishlist WHERE user_id = ?");
    $wish_query->execute([$user_id]);
    $faved_books = $wish_query->fetchAll(PDO::FETCH_COLUMN);
}
?>

<div class="archive-viewport">
    <div class="vault-bg"></div>

    <div class="archive-container">
        <header class="archive-intro text-center">
            <div class="glyph-top">𓋹</div>
            <h1 class="archive-title">The Royal Gallery</h1>
            <p class="archive-subtitle">Curated Masterpieces from the Eternal Vaults</p>

            <div class="search-vault-container">
                <form action="" method="GET" class="search-form">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($current_cat) ?>">
                    <div class="search-wrapper">
                        <input type="text" name="search" placeholder="Search the archives..." 
                               value="<?= htmlspecialchars($search_query) ?>" class="search-input">
                        <button type="submit" class="search-btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="gold-separator">
                <span class="line"></span>
                <span class="dot"></span>
                <span class="line"></span>
            </div>
        </header>

        <nav class="category-nav">
            <div class="category-flex">
                <a href="?category=all&search=<?= urlencode($search_query) ?>" class="cat-pill <?= $current_cat == 'all' ? 'active' : '' ?>">All Scrolls</a>
                <?php foreach($categories as $cat): ?>
                <a href="?category=<?= $cat['id'] ?>&search=<?= urlencode($search_query) ?>" class="cat-pill <?= $current_cat == $cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </nav>

        <div class="archive-list">
            <?php if(count($books) > 0): ?>
                <?php foreach($books as $index => $book): 
                    $is_faved = in_array($book['id'], $faved_books);
                    $is_even = ($index % 2 == 0);
                    $is_my_book = ($user_id > 0 && $book['seller_id'] == $user_id);
                ?>
                <div class="archive-item <?= $is_my_book ? 'owner-view' : '' ?>">
                    <div class="corner tl"></div>
                    <div class="corner br"></div>

                    <?php if($is_my_book): ?>
                        <div class="owner-badge">
                            <i class="bi bi-person-check-fill"></i>
                            <span>YOUR MANUSCRIPT</span>
                        </div>
                    <?php endif; ?>

                    <?php if(!$is_my_book): ?>
                        <a href="/actions/toogle_wishlist.php?book_id=<?= $book['id'] ?>" class="wish-btn card-wish <?= $is_faved ? 'active' : '' ?>">
                            <i class="bi <?= $is_faved ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                        </a>
                    <?php endif; ?>

                    <div class="item-flex-row <?= $is_even ? '' : 'reverse' ?>">
                        <div class="item-visual">
                            <div class="visual-inner">
                                <div class="book-glow"></div>
                                <img src="../assets/img/covers/<?= htmlspecialchars($book['image']); ?>" oncontextmenu="return false" draggable="false" class="book-cover" alt="Manuscript">
                            </div>
                        </div>

                        <div class="item-info">
                            <div class="info-content <?= $is_even ? 'align-left' : 'align-right' ?>">
                                <div class="meta-tag">
                                    <span class="artifact-id">ARTIFACT #<?= str_pad($book['id'], 3, '0', STR_PAD_LEFT); ?></span>
                                </div>
                                <h2 class="book-title"><?= htmlspecialchars($book['title']); ?></h2>
                                <p class="book-description"><?= htmlspecialchars($book['description'])?></p>
                                
                                <div class="item-controls">
                                    <div class="price-box">
                                        <span class="p-label">OFFERING VALUE</span>
                                        <span class="p-amount"><?= number_format($book['price'], 0); ?> <small>EGP</small></span>
                                    </div>
                                    <a href="<?= $is_my_book ? '/pages/my_books.php' : '/pages/product.php?id=' . $book['id']; ?>" 
   class="btn-unseal <?= $is_my_book ? 'btn-owner' : '' ?>">
    <?= $is_my_book ? 'MANAGE ARTIFACT' : 'UNSEAL SCROLL' ?>
</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-vault text-center">
                    <p>The vault is silent. No scrolls match your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    html, body {
        max-width: 100%;
        overflow-x: hidden;
        margin: 0;
        padding: 0;
        background-color: #050505;
        color: #fff;
    }

    .archive-viewport {
        width: 100%;
        padding: clamp(60px, 10vh, 100px) 0;
        position: relative;
    }

    .archive-container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .vault-bg {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at 50% 0%, #1a1a1a 0%, #050505 100%);
        z-index: -1;
    }

    .search-vault-container {
        max-width: 450px;
        margin: 30px auto 10px;
        padding: 0 15px;
    }

    .search-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        border-bottom: 1px solid rgba(197, 160, 89, 0.3);
        transition: 0.4s;
    }

    .search-wrapper:focus-within {
        border-bottom-color: #c5a059;
    }

    .search-input {
        width: 100%;
        background: transparent;
        border: none;
        color: #fff;
        padding: 12px 5px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        outline: none;
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.2);
        font-family: 'Cinzel', serif;
        font-size: 0.8rem;
    }

    .search-btn {
        background: transparent;
        border: none;
        color: #c5a059;
        font-size: 1.1rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .search-btn:hover { transform: scale(1.1); }

    .archive-item {
        background: #0a0a0a;
        border: 1px solid rgba(255, 255, 255, 0.03);
        padding: clamp(30px, 5vw, 60px);
        margin-bottom: 80px;
        position: relative;
    }

    /* Owner Badge Styling */
    .owner-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: linear-gradient(45deg, #c5a059, #8e6d31);
        color: #000;
        padding: 5px 15px;
        font-family: 'Cinzel', serif;
        font-size: 0.65rem;
        font-weight: bold;
        letter-spacing: 2px;
        z-index: 10;
        box-shadow: 0 5px 15px rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .archive-item.owner-view {
        border: 1px solid rgba(197, 160, 89, 0.2);
        background: linear-gradient(135deg, #0a0a0a 0%, #0f0f0f 100%);
    }

    .btn-unseal.btn-owner {
        background: transparent;
        border: 1px solid #c5a059;
        color: #c5a059 !important;
    }

    .btn-unseal.btn-owner:hover {
        background: #c5a059;
        color: #000 !important;
    }

    .wish-btn.card-wish {
        position: absolute;
        top: 20px;
        right: 20px;
        color: rgba(197, 160, 89, 0.4);
        font-size: 1.8rem;
        transition: 0.3s ease;
        z-index: 10;
        text-decoration: none;
    }

    .wish-btn.card-wish.active {
        color: #c5a059;
        filter: drop-shadow(0 0 10px rgba(197, 160, 89, 0.6));
    }

    .item-flex-row { display: flex; flex-wrap: wrap; align-items: center; gap: 40px; }
    .item-flex-row.reverse { flex-direction: row-reverse; }

    .item-visual { flex: 1 1 300px; text-align: center; }
    .item-info { flex: 1.2 1 350px; }

    .corner { position: absolute; width: 20px; height: 20px; border: 1px solid #c5a059; pointer-events: none; }
    .tl { top: 0; left: 0; border-right: 0; border-bottom: 0; }
    .br { bottom: 0; right: 0; border-left: 0; border-top: 0; }

    .visual-inner { position: relative; display: inline-block; width: 100%; max-width: 280px; }
    .book-cover { width: 100%; height: auto; max-height: 420px; object-fit: contain; }

    .book-title { font-family: 'Cinzel', serif; font-size: clamp(1.5rem, 4vw, 2.4rem); color: #fff; margin: 20px 0; }
    .book-description { color: #888; font-size: 0.95rem; line-height: 1.8; margin-bottom: 30px; }

    .item-controls { display: flex; align-items: center; gap: 40px; }
    .p-amount { font-family: 'Cinzel', serif; font-size: 1.8rem; color: #fff; }
    .p-amount small { font-size: 0.8rem; color: #c5a059; }

    .btn-unseal {
        background: #c5a059;
        color: #000 !important;
        padding: 15px 40px;
        font-family: 'Cinzel', serif;
        font-weight: 700;
        text-decoration: none;
        letter-spacing: 2px;
        font-size: 0.8rem;
    }

    .category-flex { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 60px; }
    .cat-pill { color: #888; border: 1px solid rgba(197, 160, 89, 0.2); padding: 8px 18px; text-decoration: none; font-size: 0.7rem; font-family: 'Cinzel', serif; transition: 0.3s; }
    .cat-pill.active { border-color: #c5a059; color: #c5a059; background: rgba(197, 160, 89, 0.05); }

    @media (max-width: 991px) {
        .item-flex-row, .item-flex-row.reverse { flex-direction: column; text-align: center; }
        .info-content { text-align: center !important; }
        .item-controls { flex-direction: column; gap: 20px; }
        .btn-unseal { width: 100%; }
        .wish-btn.card-wish { top: 15px; right: 15px; font-size: 1.5rem; }
        .search-vault-container { width: 100%; }
        .owner-badge { left: 50%; transform: translateX(-50%); top: -15px; }
    }
</style>

<?php include "../includes/footer.php"; ?>