<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Legacy | Bookza Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;700&family=Jost:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --base-dark: #050505; --card-dark: #0a0a0a; --gold: #c5a059; --text-gray: #777; }
        body { background-color: var(--base-dark); font-family: 'Jost', sans-serif; color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px; }
        body.loading-active { overflow: hidden; }

        /* Loader */
        #bkz-loader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #000; z-index: 10000; display: flex; justify-content: center; align-items: center; transition: 0.6s; }
        .loader-inner { text-align: center; position: relative; }
        .bkz-circle { position: absolute; width: 220px; height: 220px; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 2px solid rgba(197, 160, 89, 0.1); border-radius: 50%; border-top-color: var(--gold); animation: orbit 1.5s linear infinite; }
        @keyframes orbit { to { transform: translate(-50%, -50%) rotate(360deg); } }
        .loader-hidden { opacity: 0; visibility: hidden; }

        /* Card & Design */
        .split-card { max-width: 1000px; width: 100%; background: var(--card-dark); border: 1px solid rgba(197, 160, 89, 0.1); display: flex; position: relative; box-shadow: 0 50px 100px rgba(0,0,0,0.8); min-height: 600px; overflow: hidden; }
        .corner { position: absolute; width: 30px; height: 30px; border: 2px solid var(--gold); z-index: 10; }
        .tl { top: -1px; left: -1px; border-right: 0; border-bottom: 0; }
        .br { bottom: -1px; right: -1px; border-left: 0; border-top: 0; }
        .brand-panel { flex: 1; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://www.transparenttextures.com/patterns/dark-leather.png'), #000; padding: 40px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; border-right: 1px solid rgba(197, 160, 89, 0.1); }
        .brand-name { font-family: 'Cinzel Decorative'; font-size: clamp(2rem, 5vw, 3rem); color: var(--gold); letter-spacing: 8px; }
        .form-panel { flex: 1.2; padding: clamp(30px, 5vw, 60px); background: #0c0c0c; display: flex; flex-direction: column; justify-content: center; }
        .form-header h2 { font-family: 'Cinzel'; font-size: 1.6rem; margin-bottom: 30px; letter-spacing: 2px; display: flex; align-items: center; gap: 15px; }
        .form-header h2::after { content: ""; height: 1px; flex: 1; background: linear-gradient(to right, var(--gold), transparent); }
        .input-box { position: relative; margin-bottom: 25px; }
        .form-control { background: transparent !important; border: none !important; border-bottom: 1px solid #222 !important; border-radius: 0 !important; color: #fff !important; padding: 12px 0 12px 40px !important; }
        .form-control:focus { border-bottom-color: var(--gold) !important; box-shadow: none !important; }
        .input-box i { position: absolute; left: 5px; top: 50%; transform: translateY(-50%); color: var(--gold); opacity: 0.7; }
        .btn-gold { background: var(--gold); color: #000; border: none; padding: 18px; font-family: 'Cinzel'; font-weight: 900; letter-spacing: 3px; width: 100%; transition: 0.4s; cursor: pointer; }
        .btn-gold:hover { background: #fff; transform: translateY(-3px); }
        .link-footer { text-align: center; margin-top: 25px; font-size: 0.8rem; color: var(--text-gray); }
        .link-footer a { color: var(--gold); text-decoration: none; font-weight: bold; }

        /* SweetAlert Style */
        .swal-bkz { border: 1px solid var(--gold) !important; background: #0a0a0a !important; border-radius: 0 !important; }
        .swal-bkz-title { font-family: 'Cinzel' !important; color: var(--gold) !important; }

        @media (max-width: 850px) { .split-card { flex-direction: column; } .brand-panel { border-right: none; border-bottom: 1px solid rgba(197, 160, 89, 0.1); } .tl, .br { display: none; } }
    </style>
</head>
<body class="loading-active">
    <div id="bkz-loader">
        <div class="loader-inner">
            <div class="bkz-circle"></div>
            <span style="font-size: 2.5rem; color: var(--gold);">𓋹</span>
            <h1 style="font-family: 'Cinzel Decorative'; font-size: 2rem; color: #fff; letter-spacing: 8px;">BOOKZA</h1>
            <p style="color: #666; font-size: 0.6rem; letter-spacing: 3px;">INITIATING LEGACY</p>
        </div>
    </div>

    <main class="split-card">
        <div class="corner tl"></div> <div class="corner br"></div>
        <div class="brand-panel">
            <div style="font-size: 3rem; color: var(--gold); margin-bottom: 15px;">𓋹</div>
            <h1 class="brand-name">BOOKZA</h1>
            <p style="letter-spacing: 4px; color: var(--gold); font-size: 0.7rem;">THE IMPERIAL ARCHIVE</p>
        </div>
        <div class="form-panel">
            <div class="form-header"><h2>JOIN THE CIRCLE</h2></div>
            <form id="regForm" action="../actions/register_action.php" method="POST" novalidate>
                <div class="input-box"><i class="bi bi-person"></i><input type="text" name="name" id="name" class="form-control" placeholder="YOUR FULL NAME"></div>
                <div class="input-box"><i class="bi bi-envelope"></i><input type="email" name="email" id="email" class="form-control" placeholder="OFFICIAL EMAIL"></div>
                <div class="input-box"><i class="bi bi-shield-lock"></i><input type="password" name="password" id="password" class="form-control" placeholder="ACCESS KEY"></div>
                <button type="submit" class="btn-gold">BEGIN THE JOURNEY</button>
            </form>
            <p class="link-footer">ALREADY AN INITIATE? <a href="login.php">AUTHORIZE HERE</a></p>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const showAlert = (t, m, i='error') => Swal.fire({ icon: i, title: t, text: m, background: '#0a0a0a', color: '#fff', confirmButtonColor: '#c5a059', customClass: { popup: 'swal-bkz', title: 'swal-bkz-title' } });
        window.addEventListener("load", () => setTimeout(() => { document.getElementById("bkz-loader").classList.add("loader-hidden"); document.body.classList.remove("loading-active"); }, 1000));
        
        document.getElementById('regForm').addEventListener('submit', function(e) {
            const n = document.getElementById('name').value, e_val = document.getElementById('email').value, p = document.getElementById('password').value;
            if(!n || !e_val || !p) { e.preventDefault(); showAlert('REQUIRED', 'All fields are mandatory.'); }
            else if(n.length < 3) { e.preventDefault(); showAlert('INVALID NAME', 'Name too short.'); }
            else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e_val)) { e.preventDefault(); showAlert('INVALID EMAIL', 'Enter a valid email.'); }
            else if(p.length < 8) { e.preventDefault(); showAlert('WEAK KEY', 'Key must be 8+ characters.'); }
        });

        window.onload = () => {
            const p = new URLSearchParams(window.location.search);
            if(p.has('error')) showAlert('DENIED', p.get('error'));
            if(p.has('success')) showAlert('WELCOME', p.get('success'), 'success');
        }
    </script>
</body>
</html>