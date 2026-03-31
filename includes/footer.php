<button id="bkz-scroll-top" class="bkz-scroll-top" aria-label="Return to top">
    <i class="bi bi-chevron-up"></i>
    <span class="scroll-text">TOP</span>
</button>

<footer class="bkz-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <a class="dynasty-logo mb-3 d-inline-block" href="/index.php" style="text-decoration:none; color:var(--gold-king); font-family:'Cinzel Decorative'; font-size:1.5rem;">𓂀 BOOKZA</a>
                <p class="bkz-footer-text">
                    The sovereign digital archive where every scroll tells a story. We preserve the essence of human wisdom for the seekers of tomorrow.
                </p>
                <div class="bk_social_links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="bkz-footer-title">Navigation</h5>
                <ul class="list-unstyled">
                    <li><a href="/pages/collection.php">Home Archive</a></li>
                    <li><a href="/pages/collection.php">Collections</a></li>
                    <li><a href="/pages/about.php">Our Legacy</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="bkz-footer-title">Account</h5>
                <ul class="list-unstyled">
                    <li><a href="/pages/profile.php">Scribe Profile</a></li>
                    <li><a href="/pages/cart.php">My Scrolls</a></li>
                    <li><a href="/pages/wishlist.php">Wishlist</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5 class="bkz-footer-title">Newsletter</h5>
                <p class="bkz-footer-text">Subscribe to receive scrolls of wisdom.</p>
                <form class="bkz-footer-form">
                    <input type="email" placeholder="Your Email Address" required>
                    <button type="submit">Join</button>
                </form>
            </div>
        </div>

        <div class="bkz-footer-bottom">
            <p>&copy; 2024 BOOKZA Empire. All rights reserved. <span class="ms-2">𓋹 𓂀 𓏛</span></p>
        </div>
    </div>
</footer>

<style>
    :root {
        --gold-king: #c5a059;
    }

    .bkz-scroll-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background-color: transparent;
        border: 1px solid var(--gold-king);
        color: var(--gold-king);
        border-radius: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 999;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
    }

    .bkz-scroll-top.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .bkz-scroll-top i { font-size: 1.2rem; line-height: 1; }
    .bkz-scroll-top .scroll-text { font-size: 0.6rem; font-family: 'Cinzel', serif; letter-spacing: 1px; margin-top: 2px; }
    .bkz-scroll-top:hover { background-color: var(--gold-king); color: #000; box-shadow: 0 0 15px rgba(197, 160, 89, 0.4); }

    .bkz-footer { background-color: #050505; border-top: 1px solid rgba(197, 160, 89, 0.2); padding: 80px 0 30px; margin-top: 50px; }
    .bkz-footer-title { font-family: 'Cinzel Decorative', cursive; color: var(--gold-king); font-size: 1.1rem; margin-bottom: 25px; letter-spacing: 2px; }
    .bkz-footer-text { color: #888; font-size: 0.9rem; line-height: 1.8; }
    .bkz-footer ul li { margin-bottom: 12px; }
    .bkz-footer ul li a { color: #aaa; text-decoration: none; font-size: 0.85rem; transition: 0.3s; font-family: 'Plus Jakarta Sans', sans-serif; }
    .bkz-footer ul li a:hover { color: var(--gold-king); padding-left: 5px; }
    .bk_social_links a { color: var(--gold-king); font-size: 1.2rem; margin-right: 20px; transition: 0.3s; opacity: 0.6; }
    .bk_social_links a:hover { opacity: 1; filter: drop-shadow(0 0 5px var(--gold-king)); }
    
    .bkz-footer-form { display: flex; gap: 10px; margin-top: 20px; }
    .bkz-footer-form input { background: #0a0a0a; border: 1px solid #222; padding: 10px 15px; color: #fff; font-size: 0.9rem; width: 100%; outline: none; }
    .bkz-footer-form button { background: var(--gold-king); border: none; padding: 10px 25px; color: #000; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; cursor: pointer; transition: 0.3s; }
    .bkz-footer-form button:hover { background: #fff; }

    .bkz-footer-bottom { text-align: center; margin-top: 60px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); }
    .bkz-footer-bottom p { color: #444; font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
    const loader = document.getElementById('bkz-royal-loader');
    function hideLoader() {
        if (loader && !loader.classList.contains('bkz-loader-hidden')) {
            loader.classList.add('bkz-loader-hidden');
            document.body.classList.remove('loading-active');
            document.body.style.overflow = 'visible';
        }
    }

    const scrollBtn = document.getElementById('bkz-scroll-top');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 400) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    window.addEventListener('load', () => setTimeout(hideLoader, 1200));

    setTimeout(hideLoader, 5000);
})();
</script>