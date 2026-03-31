<?php
if(!isset($_GET['email'])){
    header("Location: register.php");
    exit;
}   
$email = $_GET['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Verification | Bookza Archive</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;700&family=Jost:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --base-dark: #050505;
            --card-dark: #0a0a0a;
            --gold-accent: #c5a059;
            --gold-glow: rgba(197, 160, 89, 0.3);
            --placeholder-gray: #444;
        }

        body {
            background-color: var(--base-dark);
            font-family: 'Jost', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            overflow: hidden;
        }

        /* الكارت الرئيسي */
        .verify-card {
            max-width: 500px;
            width: 100%;
            background: var(--card-dark);
            border: 1px solid rgba(197, 160, 89, 0.1);
            padding: 60px 40px;
            position: relative;
            box-shadow: 0 40px 100px rgba(0,0,0,0.8);
            text-align: center;
        }

        /* رسم الزوايا الفرعونية */
        .corner {
            position: absolute;
            width: 35px;
            height: 35px;
            border: 2px solid var(--gold-accent);
            transition: 0.4s;
        }
        .tl { top: 15px; left: 15px; border-right: 0; border-bottom: 0; }
        .tr { top: 15px; right: 15px; border-left: 0; border-bottom: 0; }
        .bl { bottom: 15px; left: 15px; border-right: 0; border-top: 0; }
        .br { bottom: 15px; right: 15px; border-left: 0; border-top: 0; }

        .verify-card:hover .corner { width: 45px; height: 45px; }

        .project-identity {
            font-family: 'Cinzel Decorative', cursive;
            color: var(--gold-accent);
            font-size: 1.4rem;
            letter-spacing: 6px;
            margin-bottom: 10px;
        }

        .header-title {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: #fff;
            letter-spacing: 2px;
        }

        .email-display {
            color: var(--gold-accent);
            font-size: 0.9rem;
            background: rgba(197, 160, 89, 0.05);
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 30px;
        }

        .input-box {
            position: relative;
            margin: 40px 0;
        }

        .form-control {
            background: transparent !important;
            border: none !important;
            border-bottom: 1px solid #222 !important;
            border-radius: 0 !important;
            color: #fff !important;
            padding: 15px 0 !important;
            font-size: 1.8rem;
            text-align: center;
            letter-spacing: 15px; 
            transition: 0.4s;
            font-family: 'Cinzel', serif;
        }

        .form-control::placeholder {
            color: var(--placeholder-gray) !important;
            letter-spacing: 3px;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .form-control:focus {
            border-bottom-color: var(--gold-accent) !important;
            box-shadow: 0 10px 20px -10px var(--gold-glow) !important;
        }

        .btn-gold {
            background: var(--gold-accent);
            color: #000;
            border: 1px solid var(--gold-accent);
            padding: 18px;
            font-family: 'Cinzel', serif;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 3px;
            width: 100%;
            transition: 0.4s;
            cursor: pointer;
        }

        .btn-gold:hover {
            background: #fff;
            border-color: #fff;
            box-shadow: 0 0 30px var(--gold-glow);
            transform: translateY(-3px);
        }

        .alert {
            background: rgba(255, 50, 50, 0.05);
            border: 1px solid rgba(255, 50, 50, 0.2);
            color: #ff5555;
            border-radius: 0;
            font-size: 0.85rem;
            margin-bottom: 25px;
        }

        .ankh-divider {
            color: var(--gold-accent);
            font-size: 1.2rem;
            margin: 20px 0;
            opacity: 0.5;
        }

        @media (max-width: 576px) {
            .verify-card { padding: 50px 25px; border: 1px solid rgba(197, 160, 89, 0.1); }
            .header-title { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <main class="verify-card">
        <div class="corner tl"></div>
        <div class="corner tr"></div>
        <div class="corner bl"></div>
        <div class="corner br"></div>

        <div class="project-identity">BOOKZA</div>
        <h1 class="header-title">Identity Rite</h1>
        
        <div class="email-display">
            <i class="bi bi-shield-lock-fill me-2"></i>
            <?php echo htmlspecialchars($email); ?>
        </div>

        <?php
        if(isset($_GET['error'])){
            echo '<div class="alert">'.htmlspecialchars($_GET['error']).'</div>';
        }
        ?>

        <form action="../actions/verify_action.php" method="POST">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

            <div class="input-box">
                <input type="text" name="code" class="form-control" placeholder="SACRED KEY" required autocomplete="off" maxlength="6">
            </div>

            <button type="submit" class="btn-gold">
                UNSEAL ACCESS
            </button>
        </form>

        <div class="ankh-divider">𓂀</div>

        <div class="small">
            <span class="text-secondary" style="opacity: 0.6;">Code lost in the sands?</span> 
            <br>
            <a href="register.php" class="text-decoration-none mt-2 d-inline-block" style="color: var(--gold-accent); font-weight: 600; letter-spacing: 1px;">RESTART REGISTRATION</a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
