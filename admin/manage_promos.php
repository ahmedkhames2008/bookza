<?php include("../includes/db.php"); 
    session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}

$promos = $conn->query("SELECT * FROM promo_codes ORDER BY created_at DESC")->fetchAll();
?>
<?php include("includes/header.php"); ?>

<style>
    :root { 
        --gold: #d4af37; 
        --dark-bg: #050505; 
        --card-bg: #0a0a0a; 
    }

    .admin-viewport { 
        padding: clamp(20px, 5vw, 60px); 
        background: var(--dark-bg); 
        min-height: 100vh; 
    }

    .alert-success-custom {
        background: rgba(46, 204, 113, 0.1) !important;
        border: 1px solid rgba(46, 204, 113, 0.4) !important;
        color: #2ecc71 !important;
        border-radius: 0;
        font-family: 'Jost', sans-serif;
        letter-spacing: 1px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
    }

    .alert-success-custom i { font-size: 1.2rem; margin-right: 15px; }
    
    .alert-success-custom .btn-close {
        filter: invert(1);
        opacity: 0.5;
    }

    .vault-container-luxury { 
        background: var(--card-bg); 
        border: 1px solid rgba(212, 175, 55, 0.1); 
        padding: clamp(20px, 5vw, 50px); 
        max-width: 1100px; 
        margin: 0 auto; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }

    .page-title {
        font-family: 'Cinzel', serif;
        color: #fff;
        letter-spacing: 5px;
        font-size: clamp(1.5rem, 4vw, 2.2rem);
        margin-bottom: 10px;
    }

    .page-subtitle {
        color: var(--gold);
        font-size: 0.7rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 50px;
        opacity: 0.8;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
    }

    .admin-table th {
        font-family: 'Cinzel', serif;
        color: var(--gold);
        font-size: 0.7rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 15px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        text-align: left;
    }

    .admin-table td {
        padding: 20px 15px;
        border-bottom: 1px solid #1a1a1a;
        font-size: 0.85rem;
    }

    .promo-code-badge {
        border: 1px solid var(--gold);
        padding: 5px 12px;
        font-family: 'Cinzel', serif;
        color: var(--gold);
        background: rgba(212, 175, 55, 0.05);
    }

    .btn-archive-sm { 
        background: var(--gold); 
        color: #000; 
        font-family: 'Cinzel', serif; 
        font-weight: 700; 
        border-radius: 0; 
        letter-spacing: 2px; 
        padding: 10px 20px; 
        text-decoration: none;
        text-transform: uppercase; 
        transition: 0.4s; 
        font-size: 0.7rem;
    }

    .btn-archive-sm:hover {
        background: #fff;
        transform: translateY(-2px);
    }

    .status-active { color: #2ecc71; font-weight: bold; font-size: 0.7rem; letter-spacing: 1px; }
    .status-expired { color: #e74c3c; font-weight: bold; font-size: 0.7rem; letter-spacing: 1px; }

</style>

<div class="admin-viewport">
    <div class="text-center">
        <h1 class="page-title">PROMO VAULT</h1>
        <p class="page-subtitle">Manage all active manuscripts and discount scrolls</p>
    </div>

    <div class="vault-container-luxury">
        
        <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success-custom alert-dismissible fade show" role="alert">
            <i class="bi bi-check2-circle"></i>
            <div>
                <strong>SUCCESS:</strong> New artifact (Promo Code) has been registered in the eternal vault.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div style="font-family: 'Cinzel'; color: rgba(255,255,255,0.4); font-size: 0.7rem; letter-spacing: 2px;">
                ARTIFACT COUNT: <?= count($promos) ?>
            </div>
            <a href="add_promo.php" class="btn-archive-sm">Issue New Code</a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Valuation</th>
                        <th>Usage</th>
                        <th>Timeline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($promos as $promo): 
                        $isExpired = (strtotime($promo['expiry_date']) < time());
                        $isFull = ($promo['used_count'] >= $promo['usage_limit']);
                        $active = (!$isExpired && !$isFull);
                    ?>
                    <tr>
                        <td><span class="promo-code-badge"><?= $promo['code'] ?></span></td>
                        <td>
                            <?= (int)$promo['discount_value'] ?>
                            <small style="color: var(--gold)"><?= $promo['discount_type'] == 'percent' ? '%' : 'EGP' ?></small>
                        </td>
                        <td><?= $promo['used_count'] ?> / <?= $promo['usage_limit'] ?></td>
                        <td><?= date('M d, Y', strtotime($promo['expiry_date'])) ?></td>
                        <td>
                            <?php if($active): ?>
                                <span class="status-active">ACTIVE</span>
                            <?php else: ?>
                                <span class="status-expired">INACTIVE</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>