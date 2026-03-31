<?php 
session_start();


include("../includes/db.php"); 
include("../includes/header.php"); 
?>

<div class="forbidden-viewport">
    <div class="container">
        <div class="forbidden-container">
            <div class="corner top-l"></div>
            <div class="corner top-r"></div>
            <div class="corner bot-l"></div>
            <div class="corner bot-r"></div>

            <div class="error-ghost">403</div>

            <div class="content-vault">
                <i class="bi bi-shield-lock seal-icon"></i>
                
                <h1 class="ancient-h1">FORBIDDEN SEALS</h1>

                <div class="royal-divider">
                    <span class="divider-left"></span>
                    <i class="eye-symbol">𓂀</i>
                    <span class="divider-right"></span>
                </div>

                <p class="forbidden-p">
                    You have reached the Chamber of High Scribes. 
                    This sacred knowledge is protected by ancient seals and is 
                    restricted to the guardians of the Great Archive.
                </p>

                <div class="btn-wrapper">
                    <a href="../index.php" class="btn-portal">
                        LEAVE THE CHAMBER
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --gold: #c5a059;
        --dark-void: #050505;
    }

    .forbidden-viewport {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 0;
        background-color: var(--dark-void);
    }

    .forbidden-container {
        position: relative;
        max-width: 700px;
        width: 100%;
        padding: 80px 40px;
        background: #0a0a0a;
        border: 1px solid rgba(197, 160, 89, 0.2);
        text-align: center;
        margin: 0 auto;
        box-shadow: 0 0 50px rgba(0,0,0,0.8);
        overflow: hidden;
    }

    .corner {
        position: absolute;
        width: 40px;
        height: 40px;
        border: 2px solid var(--gold);
        z-index: 2;
    }
    .top-l { top: 15px; left: 15px; border-right: none; border-bottom: none; }
    .top-r { top: 15px; right: 15px; border-left: none; border-bottom: none; }
    .bot-l { bottom: 15px; left: 15px; border-right: none; border-top: none; }
    .bot-r { bottom: 15px; right: 15px; border-left: none; border-top: none; }

    .error-ghost {
        font-family: 'Cinzel', serif;
        font-size: clamp(5rem, 15vw, 10rem);
        font-weight: 700;
        color: rgba(197, 160, 89, 0.03);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 0;
        letter-spacing: 20px;
        pointer-events: none;
    }

    .content-vault { position: relative; z-index: 1; }

    .seal-icon {
        font-size: 4rem;
        color: var(--gold);
        margin-bottom: 20px;
        display: block;
    }

    .ancient-h1 {
        font-family: 'Cinzel Decorative', cursive;
        font-size: 2rem;
        color: #fff;
        letter-spacing: 4px;
        margin-bottom: 25px;
    }

    .royal-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 30px;
    }
    .royal-divider span {
        width: 80px;
        height: 1px;
        background: linear-gradient(to var(--dir, right), var(--gold), transparent);
    }
    .divider-left { --dir: left; }
    .divider-right { --dir: right; }
    
    .eye-symbol { color: var(--gold); font-size: 1.5rem; }

    .forbidden-p {
        color: #888;
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 40px;
        font-family: 'Jost', sans-serif;
    }

    .btn-portal {
        display: inline-block;
        padding: 15px 40px;
        border: 1px solid var(--gold);
        color: var(--gold);
        text-decoration: none;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 3px;
        font-size: 0.8rem;
        transition: 0.5s;
        font-family: 'Cinzel', serif;
    }

    .btn-portal:hover {
        background: var(--gold);
        color: #000;
        box-shadow: 0 0 30px rgba(197, 160, 89, 0.4);
        transform: translateY(-5px);
    }

    .forbidden-container::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url('https://www.transparenttextures.com/patterns/egyptian-hieroglyphs.png');
        opacity: 0.04;
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .forbidden-container { padding: 60px 20px; margin: 0 15px; }
        .ancient-h1 { font-size: 1.5rem; }
        .royal-divider span { width: 40px; }
    }
</style>

<?php include("../includes/footer.php"); ?>