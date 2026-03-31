<?php 
session_start(); 
if(isset($_SESSION['user_id'])){ 
    header("Location: ../index.php"); 
    exit; 
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sovereign Login | Bookza Archive</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Cinzel:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root { 
            --gold: #c5a059; 
            --gold-bright: #f1d592;
            --dark-bg: #050505; 
            --card-bg: #0a0a0a; 
            --input-border: #222;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        body { 
            background-color: var(--dark-bg); 
            background-image: url('https://www.transparenttextures.com/patterns/dark-leather.png'); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #fff; 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0; 
            padding: 20px; 
            overflow-x: hidden;
        }

        body.loading-active { overflow: hidden; }

        /* --- Loader Style --- */
        #bkz-loader { 
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: #000; z-index: 10000; display: flex; 
            justify-content: center; align-items: center; transition: 0.8s ease-in-out; 
        }
        .loader-inner { text-align: center; position: relative; }
        .bkz-circle { 
            position: absolute; width: 220px; height: 220px; 
            top: 50%; left: 50%; transform: translate(-50%, -50%); 
            border: 1px solid rgba(197, 160, 89, 0.05); border-radius: 50%; 
            border-top: 3px solid var(--gold); animation: orbit 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite; 
        }
        @keyframes orbit { to { transform: translate(-50%, -50%) rotate(360deg); } }
        .loader-hidden { opacity: 0; visibility: hidden; pointer-events: none; }

        /* --- Main Frame --- */
        .main-frame { 
            display: flex; width: 100%; max-width: 1000px; 
            background: var(--card-bg); border: 1px solid rgba(197, 160, 89, 0.15); 
            position: relative; box-shadow: 0 40px 100px rgba(0,0,0,0.8); 
            min-height: 620px; overflow: hidden; 
        }

        .corner { position: absolute; width: 40px; height: 40px; border: 2px solid var(--gold); z-index: 10; opacity: 0.6; }
        .tl { top: 15px; left: 15px; border-right: 0; border-bottom: 0; }
        .br { bottom: 15px; right: 15px; border-left: 0; border-top: 0; }

        /* Brand Side */
        .brand-side { 
            flex: 1; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://www.transparenttextures.com/patterns/black-linen.png'), #000; 
            display: flex; flex-direction: column; justify-content: center; 
            align-items: center; padding: 40px; text-align: center; 
            border-right: 1px solid rgba(197, 160, 89, 0.1); 
            position: relative;
        }
        .brand-name { font-family: 'Cinzel Decorative'; font-size: clamp(2rem, 5vw, 2.8rem); color: var(--gold); letter-spacing: 8px; text-shadow: 0 0 20px rgba(197,160,89,0.3); }

        /* Form Side */
        .form-side { 
            flex: 1.2; padding: clamp(40px, 8vw, 70px) clamp(20px, 5vw, 60px); 
            background: #080808; display: flex; flex-direction: column; justify-content: center; 
        }
        .form-header h2 { 
            font-family: 'Cinzel', serif; font-size: 1.5rem; color: #fff; 
            margin-bottom: 50px; letter-spacing: 4px; position: relative; 
            display: flex; align-items: center; gap: 20px;
        }
        .form-header h2::after { content: ""; height: 1px; flex: 1; background: linear-gradient(to right, var(--gold), transparent); opacity: 0.4; }

        /* Inputs */
        .input-box { position: relative; margin-bottom: 40px; }
        .input-box i { position: absolute; left: 0; bottom: 12px; color: var(--gold); font-size: 1.2rem; transition: var(--transition); }
        .form-control { 
            background: transparent !important; border: none !important; 
            border-bottom: 1px solid var(--input-border) !important; border-radius: 0 !important; 
            padding: 12px 12px 12px 35px !important; color: #fff !important; font-size: 0.9rem; 
            letter-spacing: 1px; transition: var(--transition) !important;
        }
        .form-control:focus { border-bottom-color: var(--gold) !important; box-shadow: none !important; }
        .form-control:focus + i { color: var(--gold-bright); transform: scale(1.1); }

        /* Button */
        .btn-pharaoh { 
            background: var(--gold); color: #000; border: none; padding: 20px; 
            font-family: 'Cinzel', serif; font-weight: 800; letter-spacing: 4px; 
            text-transform: uppercase; width: 100%; transition: var(--transition); 
            cursor: pointer; position: relative; z-index: 1; overflow: hidden;
        }
        .btn-pharaoh::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: 0.5s; z-index: -1;
        }
        .btn-pharaoh:hover::before { left: 100%; }
        .btn-pharaoh:hover { background: var(--gold-bright); transform: translateY(-3px); box-shadow: 0 15px 30px rgba(197, 160, 89, 0.2); }

        /* Admin Credentials Info */
        .admin-hint {
            margin-top: 20px; padding: 15px; border: 1px dashed rgba(197, 160, 89, 0.2);
            background: rgba(197, 160, 89, 0.03); border-radius: 4px;
        }
        .admin-hint p { margin: 0; font-size: 0.75rem; color: #888; letter-spacing: 1px; }
        .admin-hint strong { color: var(--gold); }

        .footer-nav { margin-top: 30px; text-align: center; font-size: 0.75rem; color: #555; letter-spacing: 1.5px; }
        .footer-nav a { color: var(--gold); text-decoration: none; font-weight: 600; transition: 0.3s; }
        .footer-nav a:hover { color: #fff; text-shadow: 0 0 10px var(--gold); }

        @media (max-width: 850px) {
            .main-frame { flex-direction: column; min-height: auto; margin: 20px; }
            .brand-side { padding: 60px 20px; border-right: none; border-bottom: 1px solid rgba(197, 160, 89, 0.1); }
            .form-side { padding: 50px 30px; }
            .corner { display: none; }
        }
    </style>
</head>
<body class="loading-active">

    <div id="bkz-loader">
        <div class="loader-inner">
            <div class="bkz-circle"></div>
            <span style="font-size: 3rem; color: var(--gold); display: block; margin-bottom: 10px;">𓋹</span>
            <h1 style="font-family: 'Cinzel Decorative'; font-size: 1.8rem; color: #fff; letter-spacing: 10px;">BOOKZA</h1>
            <p style="color: #444; font-size: 0.6rem; letter-spacing: 5px; text-transform: uppercase; margin-top: 15px;">Initializing Legacy</p>
        </div>
    </div>

    <main class="main-frame">
        <div class="corner tl"></div> 
        <div class="corner br"></div>

        <section class="brand-side">
            <div style="font-size: 4rem; color: var(--gold); margin-bottom: 20px; filter: drop-shadow(0 0 10px rgba(197,160,89,0.5));">𓋹</div>
            <h1 class="brand-name">BOOKZA</h1>
            <p style="text-transform: uppercase; letter-spacing: 5px; font-size: 0.65rem; color: var(--gold); opacity: 0.7; margin-top: 10px;">The Eternal Archive</p>
        </section>

        <section class="form-side">
            <div class="form-header">
                <h2>AUTHORIZE</h2>
            </div>

            <form id="loginForm" action="../actions/login_action.php" method="POST" novalidate>
                <div class="input-box">
                    <i class="bi bi-envelope-at"></i>
                    <input type="email" name="email" id="email" class="form-control" placeholder="SCRIBE EMAIL" autocomplete="off">
                </div>

                <div class="input-box">
                    <i class="bi bi-key"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="ROYAL PASS-KEY">
                </div>
                
                <button type="submit" class="btn-pharaoh">UNSEAL ARCHIVE</button>

                <div class="admin-hint">
                    <p><strong>Admin email:</strong> ahmedsakhames@gmail.com</p>
                    <p><strong>Secret Key:</strong> khames@00</p>
                </div>
            </form>

            <div class="footer-nav">
                NOT YET AN INITIATE? <a href="register.php">JOIN THE DYNASTY</a>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // SweetAlert Custom Theme
        const showBkzAlert = (title, text, icon = 'error') => {
            Swal.fire({
                icon: icon, 
                title: title, 
                text: text,
                background: '#0a0a0a', 
                color: '#ffffff',
                confirmButtonColor: '#c5a059', 
                iconColor: '#c5a059',
                padding: '2rem',
                customClass: {
                    popup: 'swal-bkz',
                    title: 'swal-bkz-title'
                }
            });
        };

        // Loader Handler
        window.addEventListener("load", () => {
            setTimeout(() => {
                const loader = document.getElementById("bkz-loader");
                loader.classList.add("loader-hidden");
                document.body.classList.remove("loading-active");
            }, 1200);
        });

        // Form Validation Logic (Kept as is)
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const pass = document.getElementById('password').value;

            if (!email || !pass) {
                e.preventDefault();
                showBkzAlert('AUTH DENIED', 'Access requires both scribe email and pass-key.');
            }
        });

        // PHP Params Handler
        const params = new URLSearchParams(window.location.search);
        if (params.has('error')) showBkzAlert('DENIED', params.get('error'));
        if (params.has('success')) showBkzAlert('SUCCESS', params.get('success'), 'success');
    </script>
</body>
</html>