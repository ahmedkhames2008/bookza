<?php 
session_start();
include("../includes/db.php");

// التأكد من وجود ID الطلب
$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    header("Location: ../collection.php");
    exit();
}

// جلب بيانات المستخدم والبريد الإلكتروني
$user_id = $_SESSION['user_id'] ?? null;
$user_email = 'your registered email';

if ($user_id) {
    $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    if ($user) $user_email = $user['email'];
}

// حساب الـ counts للهيدر عشان الـ badges تظهر صح
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$wish_count = 0;
if (isset($conn) && $user_id) {
    $stmt_w = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $stmt_w->execute([$user_id]);
    $wish_count = $stmt_w->fetchColumn();
}

include("../includes/header.php");
?>

<div class="bkz-success-viewport">
    <div class="container">
        <div class="bkz-success-card">
            <div class="bkz-corner bkz-tl"></div>
            <div class="bkz-corner bkz-tr"></div>
            <div class="bkz-corner bkz-bl"></div>
            <div class="bkz-corner bkz-br"></div>

            <div class="bkz-success-content">
                <div class="bkz-success-icon-wrapper">
                    <div class="bkz-check-circle">
                        <i class="bi bi-check2"></i>
                    </div>
                    <div class="bkz-icon-glow"></div>
                </div>
                
                <h1 class="bkz-ancient-h1">OFFERING ACCEPTED</h1>
                <p class="bkz-success-msg">Your request has been successfully sealed in the Great Archive.</p>
                
                <div class="bkz-info-grid">
                    <div class="bkz-info-box">
                        <span class="bkz-label">SCROLL NUMBER</span>
                        <span class="bkz-value bkz-gold">#<?php echo htmlspecialchars($order_id); ?></span>
                    </div>
                    <div class="bkz-info-box" title="<?php echo htmlspecialchars($user_email); ?>">
                        <span class="bkz-label">DISPATCHED TO</span>
                        <span class="bkz-value bkz-email-truncate">
                            <?php echo htmlspecialchars($user_email); ?>
                        </span>
                    </div>
                </div>

                <div class="bkz-mail-notice">
                    <i class="bi bi-envelope-check-fill"></i>
                    <p>A formal confirmation scroll has been sent to your inbox. <br> 
                    <small>Please check your <strong>Spam</strong> folder if it hasn't arrived.</small></p>
                </div>

                <div class="bkz-action-area">
                    <a href="../pages/collection.php" class="bkz-btn-ancient">RETURN TO ARCHIVE</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bkz-success-viewport {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #050505;
        padding: 40px 15px;
    }

    .bkz-success-card {
        background: #0a0a0a;
        /* حدود ذهبية ملكية نفس درجة الموقع */
        border: 1px solid rgba(197, 160, 89, 0.3); 
        padding: clamp(40px, 8vw, 80px) 20px;
        position: relative;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.9), 0 0 30px rgba(197, 160, 89, 0.05);
        width: 100%;
        max-width: 650px;
        margin: 0 auto;
        animation: bkzPopIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    @keyframes bkzPopIn {
        0% { opacity: 0; transform: scale(0.8) translateY(30px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Success Icon */
    .bkz-success-icon-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 30px;
    }

    .bkz-check-circle {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #28a745, #1e7e34);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: white;
        position: relative;
        z-index: 2;
        box-shadow: 0 0 40px rgba(40, 167, 69, 0.4);
        animation: bkzCheckBounce 1s 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
    }

    @keyframes bkzCheckBounce {
        0% { transform: scale(0); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    .bkz-icon-glow {
        position: absolute;
        top: 50%; left: 50%; transform: translate(-50%, -50%);
        width: 120%; height: 120%;
        background: radial-gradient(circle, rgba(40, 167, 69, 0.2) 0%, transparent 70%);
        animation: bkzGlowPulse 2s infinite ease-in-out;
    }

    @keyframes bkzGlowPulse {
        0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
        50% { opacity: 1; transform: translate(-50%, -50%) scale(1.1); }
    }

    /* Golden Corners */
    .bkz-corner { 
        position: absolute; 
        width: clamp(25px, 8vw, 45px); 
        height: clamp(25px, 8vw, 45px); 
        border: 2px solid #c5a059; 
        opacity: 0.8;
    }
    .bkz-tl { top: 15px; left: 15px; border-right: 0; border-bottom: 0; }
    .bkz-tr { top: 15px; right: 15px; border-left: 0; border-bottom: 0; }
    .bkz-bl { bottom: 15px; left: 15px; border-right: 0; border-top: 0; }
    .bkz-br { bottom: 15px; right: 15px; border-left: 0; border-top: 0; }

    /* Typography */
    .bkz-ancient-h1 {
        font-family: 'Cinzel Decorative', cursive;
        color: #fff;
        letter-spacing: 5px;
        font-size: clamp(1.4rem, 5vw, 2.2rem);
        margin-bottom: 15px;
        background: linear-gradient(to bottom, #fff, #c5a059);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .bkz-success-msg { color: #888; font-size: 0.95rem; margin-bottom: 40px; }

    /* Info Boxes */
    .bkz-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 35px;
    }

    .bkz-info-box {
        background: rgba(197, 160, 89, 0.03);
        border: 1px solid rgba(197, 160, 89, 0.1);
        padding: 20px 10px;
        border-radius: 4px;
    }

    .bkz-label {
        display: block; font-size: 0.65rem; color: #666;
        letter-spacing: 2px; margin-bottom: 8px; text-transform: uppercase;
    }

    .bkz-value { font-family: 'Cinzel', serif; font-size: 1.2rem; font-weight: bold; }
    .bkz-gold { color: #c5a059; }

    .bkz-email-truncate {
        display: block; width: 100%; max-width: 220px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #fff;
    }

    .bkz-mail-notice { border-top: 1px solid #1a1a1a; padding-top: 30px; margin-bottom: 40px; color: #666; }
    .bkz-mail-notice i { font-size: 2rem; color: #28a745; display: block; margin-bottom: 10px; }

    /* Primary Action Button */
    .bkz-btn-ancient {
        display: inline-block; padding: 18px 45px;
        background: #c5a059; color: #000;
        text-decoration: none !important; font-family: 'Cinzel', serif;
        font-weight: 800; letter-spacing: 2px; transition: 0.4s;
        width: 100%; max-width: 300px;
    }

    .bkz-btn-ancient:hover {
        background: #fff; transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.4);
    }

    @media (max-width: 480px) { .bkz-info-grid { grid-template-columns: 1fr; } }
</style>

<?php include("../includes/footer.php"); ?>