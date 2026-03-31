<?php 
session_start();
include("../includes/header.php"); 
?>

<div class="notfound-desert">
    <div class="container">
        <div class="sand-frame">
            <div class="hieroglyph-overlay"></div>
            
            <div class="content-box">
                <div class="errorCode">404</div>
                <h1 class="ancient-text">LOST IN THE DUNES</h1>
                
                <div class="divider-eye">
                    <span></span>
                    <i class="eye-icon">𓂀</i>
                    <span></span>
                </div>

                <p class="scroll-msg">
                    The sacred scroll you seek has been swallowed by the great sandstorm. 
                    The archive guards cannot find any trace of this record in the current dynasty.
                </p>

                <div class="action-gate">
                    <a href="../index.php" class="gate-link">
                        <span class="prefix">←</span> BACK TO THE VALLEY
                    </a>
                </div>
            </div>

            <div class="corner-ornament top-left"></div>
            <div class="corner-ornament top-right"></div>
            <div class="corner-ornament bottom-left"></div>
            <div class="corner-ornament bottom-right"></div>
        </div>
    </div>
</div>

<style>
    :root { 
        --gold: #c5a059; 
        --sand: #1a160f;
        --border-gold: rgba(197, 160, 89, 0.4);
    }

    .notfound-desert {
        min-height: 80vh;
        display: flex;
        align-items: center;
        background: #050505;
        padding: 40px 0;
    }

    .sand-frame {
        position: relative;
        border: 1px solid var(--border-gold);
        background: var(--sand);
        padding: 80px 40px;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        overflow: hidden;
    }

    .hieroglyph-overlay {
        position: absolute;
        inset: 0;
        background-image: url('https://www.transparenttextures.com/patterns/egyptian-hieroglyphs.png');
        opacity: 0.03;
        pointer-events: none;
    }

    .errorCode {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--gold);
        letter-spacing: 10px;
        margin-bottom: 10px;
        opacity: 0.6;
    }

    .ancient-text {
        font-family: 'Cinzel Decorative', cursive;
        font-size: clamp(1.8rem, 5vw, 3rem);
        color: #fff;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 4px;
    }

    .divider-eye {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .divider-eye span {
        width: 80px;
        height: 1px;
        background: var(--border-gold);
    }

    .eye-icon {
        color: var(--gold);
        font-size: 2rem;
    }

    .scroll-msg {
        color: #888;
        font-size: 1.1rem;
        line-height: 1.8;
        max-width: 550px;
        margin: 0 auto 50px;
    }

    .gate-link {
        display: inline-block;
        color: var(--gold);
        text-decoration: none;
        font-family: 'Cinzel', serif;
        font-size: 0.9rem;
        letter-spacing: 3px;
        border: 1px solid var(--gold);
        padding: 15px 40px;
        transition: 0.4s;
    }

    .gate-link:hover {
        background: var(--gold);
        color: #000;
        transform: translateY(-5px);
    }

    .corner-ornament {
        position: absolute;
        width: 30px;
        height: 30px;
        border: 2px solid var(--gold);
    }

    .top-left { top: 15px; left: 15px; border-right: none; border-bottom: none; }
    .top-right { top: 15px; right: 15px; border-left: none; border-bottom: none; }
    .bottom-left { bottom: 15px; left: 15px; border-right: none; border-top: none; }
    .bottom-right { bottom: 15px; right: 15px; border-left: none; border-top: none; }

    @media (max-width: 768px) {
        .sand-frame { padding: 60px 20px; margin: 0 15px; }
        .ancient-text { font-size: 1.5rem; }
        .divider-eye span { width: 40px; }
    }
</style>

<?php include("../includes/footer.php"); ?>