<?php include("../includes/db.php"); 
    session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}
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

    .form-container-luxury { 
        background: var(--card-bg); 
        border: 1px solid rgba(212, 175, 55, 0.1); 
        padding: clamp(20px, 5vw, 50px); 
        max-width: 900px; 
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

    .section-title { 
        font-family: 'Cinzel', serif; 
        color: rgba(255,255,255,0.4); 
        font-size: 0.75rem; 
        letter-spacing: 3px; 
        text-transform: uppercase; 
        margin: 40px 0 25px; 
        display: flex; 
        align-items: center; 
    }

    .section-title::after { 
        content: ""; flex: 1; height: 1px; 
        background: linear-gradient(90deg, rgba(212,175,55,0.2), transparent); 
        margin-left: 20px; 
    }

    .admin-label { 
        display: block; 
        color: var(--gold); 
        font-family: 'Jost', sans-serif; 
        font-size: 0.65rem; 
        letter-spacing: 1.5px; 
        text-transform: uppercase; 
        margin-bottom: 8px; 
        font-weight: 600;
    }

    .admin-input-alt { 
        background: #000 !important; 
        border: 1px solid #1a1a1a !important; 
        color: #fff !important; 
        padding: 14px 18px !important; 
        font-size: 0.9rem; 
        width: 100%; 
        border-radius: 0; 
        transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
        margin-bottom: 25px; 
    }

    .admin-input-alt:focus { 
        border-color: var(--gold) !important; 
        outline: none; 
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.05);
        background: #050505 !important;
    }

    .btn-archive { 
        background: var(--gold); 
        color: #000; 
        font-family: 'Cinzel', serif; 
        font-weight: 700; 
        border-radius: 0; 
        letter-spacing: 3px; 
        padding: 20px; 
        width: 100%; 
        border: none; 
        text-transform: uppercase; 
        transition: 0.4s; 
        margin-top: 40px; 
        font-size: 0.9rem;
        cursor: pointer;
    }

    .btn-archive:hover {
        background: #fff;
        letter-spacing: 5px;
        transform: translateY(-3px);
    }
</style>

<div class="admin-viewport">
    <div class="text-center">
        <h1 class="page-title">ISSUE PROMO CODE</h1>
        <p class="page-subtitle">Create a new royal discount for the kingdom</p>
    </div>

    <div class="form-container-luxury">
        <form action="../actions/add_promo_action.php" method="POST">
            
            <div class="section-title" style="margin-top: 0;">Promo Identity</div>
            <div class="row">
                <div class="col-md-6">
                    <label class="admin-label">Promo Code String</label>
                    <input type="text" name="code" class="admin-input-alt" placeholder="e.g. WE2026" required>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">Discount Type</label>
                    <select name="discount_type" class="admin-input-alt" required>
                        <option value="percent">PERCENTAGE (%)</option>
                        <option value="fixed">FIXED AMOUNT (EGP)</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <label class="admin-label">Discount Value</label>
                    <input type="number" step="0.01" name="discount_value" class="admin-input-alt" placeholder="e.g. 20" required>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Min. Order Value (EGP)</label>
                    <input type="number" step="0.01" name="min_order_value" class="admin-input-alt" placeholder="0.00" value="0">
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Usage Limit</label>
                    <input type="number" name="usage_limit" class="admin-input-alt" placeholder="e.g. 100" value="100">
                </div>
            </div>

            <div class="section-title">Validity & Chronology</div>
            <div class="row">
                <div class="col-md-12">
                    <label class="admin-label">Expiration Date</label>
                    <input type="date" name="expiry_date" class="admin-input-alt" required>
                </div>
            </div>

            <button type="submit" class="btn-archive">Seal & Deploy Promo</button>
        </form>
    </div>
</div>

<?php include("includes/footer.php"); ?>