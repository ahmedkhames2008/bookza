<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$user_stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user_wallet = $user_stmt->fetchColumn();

$query = "
    SELECT 
        b.id, b.title, b.price, b.image, b.created_at,
        IFNULL(SUM(oi.quantity), 0) as total_units_sold,
        IFNULL(SUM(oi.price * oi.quantity), 0) as total_revenue
    FROM books b
    LEFT JOIN order_items oi ON b.id = oi.book_id
    LEFT JOIN orders o ON oi.order_id = o.id AND o.status = 'accepted'
    WHERE b.seller_id = ?
    GROUP BY b.id
    ORDER BY b.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);
$my_books = $stmt->fetchAll();

include("../includes/header.php");
?>

<style>
    :root {
        --royal-gold: #c5a059;
        --pure-black: #000;
        --deep-gray: #0a0a0a;
        --border-color: #1a1a1a;
    }

    body {
        background-color: var(--pure-black) !important;
        color: #fff !important;
        font-family: 'Inter', sans-serif;
    }

    .dashboard-container {
        padding: 40px 15px;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* Header Section */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .header-title h1 {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--royal-gold);
        margin: 0;
    }

    .btn-add-manuscript {
        background: var(--royal-gold);
        color: #000;
        padding: 10px 20px;
        text-decoration: none;
        font-family: 'Cinzel', serif;
        font-weight: 700;
        font-size: 0.8rem;
        transition: 0.3s;
    }

    .btn-add-manuscript:hover { background: #fff; }

    .stats-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 40px;
    }

    .stat-box {
        background: var(--deep-gray);
        border: 1px solid var(--border-color);
        padding: 20px;
        text-align: center;
    }

    .stat-box label {
        display: block;
        color: #555;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 5px;
    }

    .stat-box span {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        color: #fff;
    }

    .artifacts-grid {
        display: grid;
        grid-template-columns: 1fr; 
        gap: 15px;
    }

    @media (min-width: 768px) {
        .artifacts-grid { grid-template-columns: repeat(2, 1fr); }
    }

    .artifact-card {
        background: var(--deep-gray);
        border: 1px solid var(--border-color);
        display: flex;
        padding: 15px;
        gap: 20px;
        transition: 0.3s;
    }

    .artifact-card:hover { border-color: var(--royal-gold); }

    .artifact-poster {
        width: 80px;
        height: 110px;
        object-fit: cover;
        border: 1px solid #151515;
        flex-shrink: 0;
    }

    .artifact-details {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .artifact-details h3 {
        font-family: 'Cinzel', serif;
        font-size: 0.95rem;
        margin: 0 0 5px;
        color: #fff;
    }

    .artifact-info-row {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
        border-top: 1px solid #151515;
        padding-top: 10px;
    }

    .info-group label {
        display: block;
        font-size: 0.55rem;
        color: #444;
        text-transform: uppercase;
    }

    .info-group span {
        font-size: 0.85rem;
        font-weight: 600;
    }

    .revenue-highlight { color: #2ecc71; }

    /* Mobile Tweaks */
    @media (max-width: 576px) {
        .stats-summary { grid-template-columns: 1fr; }
        .artifact-card { padding: 10px; }
        .artifact-poster { width: 60px; height: 85px; }
        .artifact-details h3 { font-size: 0.85rem; }
    }
</style>

<div class="dashboard-container">
    
    <div class="dashboard-header">
        <div class="header-title">
            <h1>ARCHIVE VAULT</h1>
        </div>
        <a href="sell_book.php" class="btn-add-manuscript">+ NEW MANUSCRIPT</a>
    </div>

    <div class="stats-summary">
        <div class="stat-box">
            <label>Net Worth</label>
            <span><?= number_format($user_wallet, 2) ?> <small style="font-size: 0.6rem;">EGP</small></span>
        </div>
        <div class="stat-box">
            <label>Artifacts</label>
            <span><?= count($my_books) ?></span>
        </div>
        <div class="stat-box">
            <label>Sold</label>
            <span><?= array_sum(array_column($my_books, 'total_units_sold')) ?></span>
        </div>
    </div>

    <div class="artifacts-grid">
        <?php if (empty($my_books)): ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 50px; border: 1px dashed #222; color: #444;">
                No manuscripts registered in your lineage.
            </div>
        <?php else: ?>
            <?php foreach ($my_books as $book): ?>
            <div class="artifact-card">
                <img src="../assets/img/covers/<?= $book['image'] ?>" oncontextmenu="return false" draggable="false"  class="artifact-poster" alt="">
                <div class="artifact-details">
                    <div>
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <small style="color: #666; font-size: 0.7rem;"><?= date('M d, Y', strtotime($book['created_at'])) ?></small>
                    </div>
                    
                    <div class="artifact-info-row">
                        <div class="info-group">
                            <label>Price</label>
                            <span><?= number_format($book['price'], 0) ?></span>
                        </div>
                        <div class="info-group">
                            <label>Sold</label>
                            <span><?= $book['total_units_sold'] ?></span>
                        </div>
                        <div class="info-group">
                            <label>Revenue</label>
                            <span class="revenue-highlight"><?= number_format($book['total_revenue'], 0) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="margin-top: 40px; text-align: center;">
        <a href="profile.php" style="color: #333; text-decoration: none; font-size: 0.75rem; letter-spacing: 1px;">
            ← BACK TO ARCHIVIST RECORD
        </a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>