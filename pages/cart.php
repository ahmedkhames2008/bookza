<?php 
session_start();
include("../includes/db.php"); 

include("../includes/header.php"); 
?>

<div class="treasury-viewport">
    <div class="container">
        
        <?php if(isset($_GET['success']) || isset($_GET['error'])): ?>
        <div class="royal-alert-wrapper">
            <?php if(isset($_GET['success'])): ?>
                <div class="royal-alert success">
                    <i class="bi bi-check2-circle"></i>
                    <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?>
                <div class="royal-alert error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <header class="treasury-header text-center">
            <div class="eye-symbol">𓂀</div>
            <h1 class="page-title">MY TREASURY</h1>
            <div class="gold-divider"></div>
        </header>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="items-list">
                    <?php if(!empty($_SESSION['cart'])): ?>
                        <?php 
                        $total = 0;
                        foreach($_SESSION['cart'] as $id => $item): 
                            $sub = $item['price'] * $item['quantity'];
                            $total += $sub;
                        ?>
                        <div class="cart-artifact-card">
                            <div class="artifact-border-box">
                                <div class="row g-0 align-items-center">
                                    <div class="col-4 col-md-3">
                                        <div class="artifact-img">
                                            <img src="../assets/img/covers/<?php echo $item['image']; ?>"  oncontextmenu="return false" draggable="false"    class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-8 col-md-9">
                                        <div class="artifact-info">
                                            <div class="info-top">
                                                <h2 class="artifact-name"><?php echo strtoupper($item['title']); ?></h2>
                                                <a href="/actions/remove_from_cart.php?id=<?php echo $id; ?>" class="remove-trigger">
                                                    <i class="bi bi-x-lg"></i>
                                                </a>
                                            </div>
                                            <div class="artifact-meta">
                                                <span class="unit-price">Value: <?php echo number_format($item['price'], 0); ?> EGP</span>
                                                <span class="artifact-qty">Quantity: <?php echo $item['quantity']; ?></span>
                                            </div>
                                            <div class="artifact-total">
                                                Total Value: <span><?php echo number_format($sub, 0); ?> EGP</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-archive"></i>
                            <p>THE TREASURY IS CURRENTLY EMPTY</p>
                            <a href="../pages/collection.php" class="btn-return">EXPLORE ARCHIVES</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-monolith">
                    <h3 class="monolith-title">OFFERING SUMMARY</h3>
                    <div class="monolith-body">
                        <div class="m-line">
                            <span>Subtotal</span>
                            <span><?php echo number_format($total ?? 0, 0); ?> EGP</span>
                        </div>
                        <div class="m-line">
                            <span>Royal Tax</span>
                            <span>Included</span>
                        </div>
                        <div class="m-line grand-total">
                            <span>TOTAL OFFERING</span>
                            <span class="gold-text"><?php echo number_format($total ?? 0, 0); ?> EGP</span>
                        </div>

                        <?php if(!empty($_SESSION['cart'])): ?>
                        <form action="../pages/check_out.php" method="POST">
                            <button type="submit" class="btn-checkout">
                                <span>UNSEAL SELECTION</span>
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root { --gold: #c5a059; --dark: #050505; --surface: #0d0d0d; --border: rgba(197, 160, 89, 0.25); }

    body { background: var(--dark); color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }

    .treasury-viewport { padding: 80px 0; min-height: 100vh; }

    /* Alerts */
    .royal-alert-wrapper { margin-bottom: 40px; }
    .royal-alert { 
        border: 1px solid var(--gold); background: var(--surface); 
        padding: 15px 25px; display: flex; align-items: center; gap: 15px;
        font-family: 'Cinzel Decorative', cursive; font-size: 0.8rem; letter-spacing: 2px;
    }
    .royal-alert.success { border-color: var(--gold); color: var(--gold); }
    .royal-alert.error { border-color: #ff4444; color: #ff4444; }

    .eye-symbol { color: var(--gold); font-size: 2rem; margin-bottom: 10px; }
    .page-title { font-family: 'Cinzel Decorative', cursive; font-size: 2.5rem; letter-spacing: 8px; }
    .gold-divider { width: 60px; height: 1px; background: var(--gold); margin: 20px auto 60px; }

    .cart-artifact-card { margin-bottom: 25px; position: relative; }
    .artifact-border-box { 
        border: 1px solid var(--border); background: var(--surface); 
        padding: 20px; transition: 0.3s;
    }
    .artifact-border-box:hover { border-color: var(--gold); background: #111; }

    .artifact-img { background: #000; padding: 10px; border: 1px solid rgba(255,255,255,0.03); text-align: center; }
    .artifact-img img { max-height: 140px; box-shadow: 0 10px 20px rgba(0,0,0,0.5); }

    .artifact-info { padding-left: 30px; }
    .info-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
    .artifact-name { font-family: 'Cinzel Decorative', cursive; font-size: 1.1rem; color: #fff; margin: 0; }
    .remove-trigger { color: #444; transition: 0.3s; }
    .remove-trigger:hover { color: #ff4444; }

    .artifact-meta { font-size: 0.8rem; color: #666; display: flex; gap: 20px; margin-bottom: 15px; }
    .artifact-total { font-size: 0.85rem; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 10px; }
    .artifact-total span { color: var(--gold); font-weight: bold; }

    .summary-monolith { 
        background: #080808; border: 1px solid var(--gold); padding: 40px; 
        position: sticky; top: 120px;
    }
    .monolith-title { font-family: 'Cinzel Decorative', cursive; font-size: 1rem; letter-spacing: 3px; border-bottom: 1px solid var(--border); padding-bottom: 20px; margin-bottom: 25px; }
    .m-line { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.9rem; color: #888; }
    .grand-total { border-top: 1px solid var(--border); padding-top: 25px; margin-top: 25px; color: #fff; }
    .gold-text { color: var(--gold); font-size: 1.5rem; font-family: 'Cinzel Decorative', cursive; }

    .btn-checkout { 
        width: 100%; padding: 18px; background: var(--gold); border: none; 
        color: #000; font-family: 'Cinzel Decorative', cursive; font-weight: 900; 
        letter-spacing: 2px; margin-top: 30px; transition: 0.4s;
        display: flex; justify-content: space-between; align-items: center;
    }
    .btn-checkout:hover { background: #fff; transform: translateY(-3px); }

    .empty-state { padding: 80px 20px; text-align: center; border: 1px dashed var(--border); }
    .empty-state i { font-size: 3rem; color: #222; margin-bottom: 20px; display: block; }
    .btn-return { color: var(--gold); text-decoration: none; border: 1px solid var(--gold); padding: 10px 25px; font-size: 0.8rem; letter-spacing: 2px; }

    @media (max-width: 991px) {
        .artifact-info { padding-left: 20px; padding-top: 0; }
        .artifact-name { font-size: 0.95rem; }
        .artifact-meta { flex-direction: column; gap: 5px; }
        .monolith-summary { margin-top: 40px; }
        .treasury-header .page-title { font-size: 1.8rem; }
    }
    
    @media (max-width: 576px) {
        .artifact-border-box { padding: 15px; }
        .artifact-img img { max-height: 100px; }
    }
</style>

<?php include("../includes/footer.php"); ?>