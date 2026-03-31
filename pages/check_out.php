<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("../includes/db.php");
include("../includes/header.php");


$subtotal = 0;
if (!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $subtotal += (float)$item['price'] * (int)$item['quantity'];
    }
} else {
    echo "<script>window.location.href='cart.php';</script>";
    exit();
}


$discount_amount = $_SESSION['promo_discount'] ?? 0;
$grand_total = max(0, $subtotal - $discount_amount);
$is_promo_applied = isset($_SESSION['applied_promo_id']);
$promo_code_text = $_SESSION['promo_code_text'] ?? '';


$wallet_balance = 0;
if(isset($_SESSION['user_id'])){
    $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $wallet_balance = (float)($user['wallet_balance'] ?? 0);
}
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root {
    --gold: #D4AF37;
    --white: #ffffff;
    --bg-card: #151515;
    --danger: #ff4d4d;
    --success-green: #2ecc71;
    --input-bg: #1a1a1a;
}

body { 
    background-color: #0a0a0a; 
    color: var(--white); 
    font-family: 'Inter', sans-serif; 
}


.checkout-card {
    background: var(--bg-card);
    border: 1px solid #252525;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.6);
}

.icon-box {
    width: 42px; height: 42px;
    background: rgba(212, 175, 55, 0.1);
    color: var(--gold);
    display: flex; align-items: center; justify-content: center;
    border-radius: 12px; margin-bottom: 20px;
    font-size: 1.2rem;
}


.form-control {
    background: var(--input-bg) !important;
    border: 1px solid #333 !important;
    color: #fff !important;
    padding: 14px !important;
    border-radius: 10px !important;
}
.form-control::placeholder { color: #777 !important; }
.form-control:focus { border-color: var(--gold) !important; box-shadow: none !important; }


.pay-option {
    cursor: pointer; border: 2px solid #252525;
    border-radius: 15px; padding: 20px; transition: 0.3s ease;
    background: rgba(255,255,255,0.02);
}
input[type="radio"]:checked + .pay-option {
    border-color: var(--gold);
    background: rgba(212, 175, 55, 0.05);
}

.wallet-badge { 
    font-weight: 700; padding: 5px 12px; border-radius: 8px; font-size: 0.85rem; 
}
.wallet-gold { background: rgba(212, 175, 55, 0.15); color: var(--gold); border: 1px solid var(--gold); }
.wallet-red { background: rgba(255, 77, 77, 0.1); color: var(--danger); border: 1px solid var(--danger); }


.btn-complete {
    background: var(--gold); color: #000; font-weight: 800;
    padding: 18px; border-radius: 12px; border: none; width: 100%;
    font-size: 1.1rem; transition: 0.3s; margin-top: 30px;
}
.btn-complete:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(212,175,55,0.2); }


.promo-active-box {
    background: rgba(46, 204, 113, 0.08);
    border: 1px dashed var(--success-green);
    border-radius: 12px;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.promo-details i { color: var(--success-green); font-size: 1.2rem; }
.remove-promo {
    color: var(--danger);
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 5px;
    transition: 0.2s;
}
.remove-promo:hover { background: rgba(255, 77, 77, 0.1); }

@media (max-width: 991px) {
    .checkout-row { display: flex; flex-direction: column-reverse; }
}
</style>

<div class="container py-5">
    <div class="row checkout-row g-4">
        
        <div class="col-lg-8">
            <div class="checkout-card">
                <form id="finalOrderForm" action="../actions/checkout_action.php" method="POST">
                    
                    <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5 class="fw-bold mb-4">1. Shipping Destination</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <input type="text" name="recipient_name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="city" class="form-control" placeholder="City" required>
                        </div>
                        <div class="col-12">
                            <textarea name="address" class="form-control" rows="2" placeholder="Full Address Details" required></textarea>
                        </div>
                    </div>

                    <div class="icon-box mt-5"><i class="bi bi-credit-card-fill"></i></div>
                    <h5 class="fw-bold mb-4">2. Payment Method</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="radio" name="payment_method" value="cod" id="cod" class="d-none" checked>
                            <label for="cod" class="pay-option d-block h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-truck me-2"></i> Cash on Delivery</span>
                                    <i class="bi bi-check-circle-fill text-gold small"></i>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <input type="radio" name="payment_method" value="wallet" id="wallet" class="d-none">
                            <label for="wallet" class="pay-option d-block h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-wallet2 me-2"></i> Digital Wallet</span>
                                    <span class="wallet-badge <?= ($wallet_balance > 0) ? 'wallet-gold' : 'wallet-red' ?>">
                                        <?= number_format($wallet_balance) ?> EGP
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-complete">CONFIRM & PLACE ORDER</button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="checkout-card" style="border-color: rgba(212, 175, 55, 0.3);">
                <div class="icon-box"><i class="bi bi-bag-check"></i></div>
                <h5 class="fw-bold mb-4">Order Summary</h5>
                
                <div class="d-flex justify-content-between mb-3 text-secondary">
                    <span>Subtotal</span>
                    <span class="text-white"><?= number_format($subtotal) ?> EGP</span>
                </div>

                <?php if($is_promo_applied): ?>
                <div class="d-flex justify-content-between mb-3 text-success">
                    <span>Promo Discount</span>
                    <span>-<?= number_format($discount_amount) ?> EGP</span>
                </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between mb-4 text-secondary">
                    <span>Shipping Fee</span>
                    <span class="text-success fw-bold">FREE</span>
                </div>

                <div class="promo-area pt-3 border-top border-secondary">
                    <?php if(!$is_promo_applied): ?>
                        <label class="small text-secondary mb-2">Have a promo code?</label>
                        <form action="../actions/apply_promo_session.php" method="POST" class="d-flex gap-2">
                            <input type="text" name="promo_code" class="form-control py-2" placeholder="Enter code" style="font-size: 0.85rem;">
                            <button type="submit" class="btn btn-outline-warning px-3" style="border-color:var(--gold); color:var(--gold);">Apply</button>
                        </form>
                    <?php else: ?>
                        <div class="promo-active-box">
                            <div class="promo-details d-flex align-items-center gap-2">
                                <i class="bi bi-patch-check-fill"></i>
                                <div>
                                    <div class="small text-white fw-bold"><?= strtoupper($promo_code_text) ?></div>
                                    <div style="font-size: 0.7rem; color: var(--success-green);">Discount Applied Successfully</div>
                                </div>
                            </div>
                            <a href="../actions/remove_promo.php" class="remove-promo">REMOVE</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-4 pt-4 border-top border-secondary d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-uppercase small text-secondary">Grand Total</span>
                    <span class="fs-2 fw-bold text-white"><?= number_format($grand_total) ?> <small class="fs-6 text-warning">EGP</small></span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>

const params = new URLSearchParams(window.location.search);
if(params.has('promo_success')) {
    Swal.fire({ icon: 'success', title: 'Promo Activated!', background: '#111', color: '#fff', confirmButtonColor: '#D4AF37' });
}
if(params.has('promo_error')) {
    Swal.fire({ icon: 'error', title: 'Invalid Code', text: params.get('promo_error'), background: '#111', color: '#fff', confirmButtonColor: '#D4AF37' });
}


document.getElementById('finalOrderForm').addEventListener('submit', function(e) {
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    const balance = <?= $wallet_balance ?>;
    const total = <?= $grand_total ?>;

    if(method === 'wallet' && balance < total) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Insufficient Balance',
            text: 'Your wallet does not have enough funds for this order.',
            background: '#111', color: '#fff', confirmButtonColor: '#D4AF37'
        });
    }
});
</script>

<?php include("../includes/footer.php"); ?>
