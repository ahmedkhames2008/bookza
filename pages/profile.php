<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
    include("../includes/header.php");

$user_id = $_SESSION['user_id'];

$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user_info = $user_stmt->fetch();

$order_query = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 5";
$order_stmt = $conn->prepare($order_query);
$order_stmt->execute([$user_id]);
$recent_orders = $order_stmt->fetchAll();
?>

<div class="profile-master">
    <div class="royal-seal-bg">𓂀</div>

    <div class="container custom-container">
        <div class="row gy-4 justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-10">
                <div class="identity-card">
                    <div class="card-edge top-left"></div>
                    <div class="card-edge bottom-right"></div>
                    
                    <div class="avatar-section">
                        <div class="avatar-wrapper">
                            <span class="avatar-char"><?= strtoupper(substr($user_info['name'] ?? 'U', 0, 1)); ?></span>
                            <div class="rotating-border"></div>
                        </div>
                        <h2 class="archivist-name"><?= htmlspecialchars($user_info['name'] ?? 'Archivist'); ?></h2>
                        <span class="clearance-level">LEVEL IV ARCHIVIST</span>
                    </div>

                    <div class="gold-vault-box">
                        <span class="vault-label">DIGITAL TREASURY</span>
                        <div class="vault-amount">
                            <i class="bi bi-coin"></i>
                            <span class="balance"><?= number_format($user_info['wallet_balance'] ?? 0, 2); ?></span>
                            <small>EGP</small>
                        </div>
                    </div>

                    <div class="quick-stats">
                        <div class="stat-box">
                            <span class="stat-label">SCROLLS</span>
                            <span class="stat-val"><?= count($recent_orders); ?></span>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-box">
                            <span class="stat-label">RANK</span>
                            <span class="stat-val">ELITE</span>
                        </div>
                    </div>

                    <nav class="royal-nav">
                        <a href="profile.php" class="nav-item active">
                            <i class="bi bi-person-badge"></i> <span>Personal Record</span>
                        </a>
                        <a href="sell_book.php" class="nav-item gold-link">
                            <i class="bi bi-plus-circle"></i> <span>Archive New Artifact</span>
                        </a>
                        <a href="my_books.php" class="nav-item">
                            <i class="bi bi-journal-bookmark-fill"></i> <span>My Manuscripts</span>
                        </a>
                        <a href="/pages/wishlist.php" class="nav-item">
                            <i class="bi bi-bookmarks"></i> <span>Saved Artifacts</span>
                        </a>
                        <a href="/pages/logout.php" class="nav-item logout">
                            <i class="bi bi-arrow-left-circle"></i> <span>Logout</span>
                        </a>
                    </nav>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="archive-details">
                    <div class="details-header">
                        <h3 class="gold-title">IDENTITY MANIFEST</h3>
                        <div class="title-line"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-item">
                            <label>DESIGNATION</label>
                            <p><?= htmlspecialchars($user_info['name'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="info-item">
                            <label>COMMUNICATION</label>
                            <p class="text-truncate"><?= htmlspecialchars($user_info['email'] ?? 'N/A'); ?></p>
                        </div>
                    </div>

                    <div class="acquisitions-section">
                        <h4 class="sub-title">RECENT ACQUISITIONS</h4>
                        
                        <?php if(count($recent_orders) > 0): ?>
                            <?php foreach($recent_orders as $order): 
                                $status = strtolower($order['status'] ?? 'pending');
                                $status_class = "state-$status";
                            ?>
                                <div class="artifact-card">
                                    <div class="artifact-main">
                                        <span class="artifact-id">#BZ-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></span>
                                        <span class="artifact-date"><?= date('M d, Y', strtotime($order['created_at'])); ?></span>
                                    </div>
                                    <div class="artifact-status">
                                        <span class="status-dot <?= $status_class ?>"></span>
                                        <span class="status-text"><?= strtoupper($status) ?></span>
                                    </div>
                                    <div class="artifact-price">
                                        <?= number_format($order['total_price'], 0); ?> <small>EGP</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-archive">
                                <i class="bi bi-journal-x" style="font-size: 2rem; color: var(--text-dim);"></i>
                                <p>No artifacts found in your current lineage.</p>
                                <a href="/pages/collection.php" class="btn-royal-outline">EXPLORE ARCHIVE</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --royal-gold: #c5a059;
        --royal-black: #080808;
        --royal-dark: #050505;
        --royal-gray: #1a1a1a;
        --text-dim: #888;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .profile-master { background-color: var(--royal-dark); min-height: 100vh; padding: 120px 0 60px; color: #fff; position: relative; overflow-x: hidden; }

    .gold-vault-box {
        background: linear-gradient(135deg, rgba(197, 160, 89, 0.1) 0%, rgba(0,0,0,0) 100%);
        border: 1px solid rgba(197, 160, 89, 0.2);
        padding: 15px; margin: 20px 0; border-radius: 2px;
    }
    .vault-label { display: block; font-size: 0.55rem; color: var(--royal-gold); letter-spacing: 3px; margin-bottom: 5px; font-family: 'Cinzel', serif; }
    .vault-amount { font-family: 'Cinzel', serif; font-size: 1.5rem; color: #fff; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .vault-amount i { color: var(--royal-gold); font-size: 1.2rem; filter: drop-shadow(0 0 5px var(--royal-gold)); }
    .vault-amount small { font-size: 0.6rem; color: var(--text-dim); }

    .gold-link { color: var(--royal-gold) !important; font-weight: bold; }
    .gold-link i { filter: drop-shadow(0 0 2px var(--royal-gold)); }

    .royal-seal-bg { position: fixed; top: 50%; right: -2%; transform: translateY(-50%); font-size: clamp(10rem, 20vw, 25rem); color: rgba(197, 160, 89, 0.03); pointer-events: none; z-index: 0; }
    .identity-card { background: var(--royal-black); border: 1px solid var(--royal-gray); padding: 40px 20px; position: relative; text-align: center; z-index: 2; }
    .card-edge { position: absolute; width: 30px; height: 30px; border: 2px solid var(--royal-gold); }
    .top-left { top: -1px; left: -1px; border-right: none; border-bottom: none; }
    .bottom-right { bottom: -1px; right: -1px; border-left: none; border-top: none; }
    .avatar-wrapper { width: 100px; height: 100px; margin: 0 auto 20px; position: relative; display: flex; align-items: center; justify-content: center; }
    .avatar-char { font-family: 'Cinzel Decorative', cursive; font-size: 2.5rem; color: var(--royal-gold); }
    .rotating-border { position: absolute; width: 100%; height: 100%; border: 1px dashed var(--royal-gold); border-radius: 50%; animation: spin 15s linear infinite; }
    @keyframes spin { 100% { transform: rotate(360deg); } }
    .archivist-name { font-family: 'Cinzel', serif; font-size: 1.25rem; letter-spacing: 2px; margin-bottom: 5px; }
    .clearance-level { color: var(--royal-gold); font-size: 0.65rem; letter-spacing: 3px; font-weight: bold; }
    .quick-stats { display: flex; justify-content: center; align-items: center; margin: 15px 0 30px; background: rgba(255,255,255,0.02); padding: 15px; gap: 10px; }
    .stat-box { flex: 1; }
    .stat-label { display: block; font-size: 0.6rem; color: var(--text-dim); letter-spacing: 1px; }
    .stat-val { font-family: 'Cinzel', serif; color: var(--royal-gold); font-size: 1.1rem; }
    .stat-divider { width: 1px; height: 25px; background: var(--royal-gray); }
    .royal-nav .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 15px; color: #bbb; text-decoration: none; font-size: 0.8rem; transition: var(--transition); border-left: 2px solid transparent; text-align: left; }
    .royal-nav .nav-item:hover, .royal-nav .nav-item.active { background: rgba(197, 160, 89, 0.08); color: var(--royal-gold); border-left-color: var(--royal-gold); }
    .nav-item.logout { color: #ff6b6b; }
    .archive-details { background: var(--royal-black); padding: 40px; border: 1px solid var(--royal-gray); z-index: 1; position: relative; }
    .gold-title { font-family: 'Cinzel', serif; color: var(--royal-gold); letter-spacing: 3px; font-size: 1.5rem; }
    .title-line { width: 60px; height: 2px; background: var(--royal-gold); margin: 10px 0 30px; }
    .info-row { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 40px; }
    .info-item { flex: 1; min-width: 240px; }
    .info-item label { display: block; font-size: 0.6rem; color: var(--text-dim); letter-spacing: 2px; margin-bottom: 5px; }
    .info-item p { font-size: 0.95rem; border-bottom: 1px solid #1a1a1a; padding-bottom: 8px; margin: 0; }
    .artifact-card { display: flex; align-items: center; justify-content: space-between; padding: 20px; background: #0c0c0c; border: 1px solid #151515; margin-bottom: 15px; transition: var(--transition); }
    .artifact-card:hover { border-color: var(--royal-gold); transform: translateY(-2px); }
    .artifact-main { flex: 2; }
    .artifact-id { display: block; font-family: 'Cinzel', serif; font-size: 0.9rem; color: #fff; }
    .artifact-date { font-size: 0.7rem; color: var(--text-dim); }
    .artifact-status { flex: 1; display: flex; align-items: center; gap: 8px; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; }
    .status-text { font-size: 0.6rem; letter-spacing: 1px; font-weight: bold; }
    .state-pending { background-color: #f1c40f; box-shadow: 0 0 8px rgba(241, 196, 15, 0.4); }
    .state-accepted { background-color: #2ecc71; box-shadow: 0 0 8px rgba(46, 204, 113, 0.4); }
    .state-canceled { background-color: #e74c3c; box-shadow: 0 0 8px rgba(231, 76, 60, 0.4); }
    .artifact-price { flex: 1; text-align: right; font-family: 'Cinzel', serif; color: var(--royal-gold); font-size: 1rem; }
    .empty-archive { text-align: center; padding: 40px 20px; border: 1px dashed var(--royal-gray); }
    .btn-royal-outline { display: inline-block; margin-top: 15px; padding: 10px 25px; border: 1px solid var(--royal-gold); color: var(--royal-gold); text-decoration: none; font-size: 0.7rem; letter-spacing: 2px; transition: var(--transition); }
    .btn-royal-outline:hover { background: var(--royal-gold); color: #000; }
</style>

<?php include("../includes/footer.php"); ?>