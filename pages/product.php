<?php 
session_start();
include("../includes/db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT books.*, categories.name as cat_name 
                            FROM books 
                            LEFT JOIN categories ON books.category_id = categories.id 
                            WHERE books.id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch();

    if (!$book) {
        header("Location: ../pages/not_found.php");
        exit();
    }
} else {
    header("Location: ../pages/not_found.php");
    exit();
}
include("../includes/header.php"); 
?>

<div class="product-page-wrapper">
    <div class="container main-content-container">
        <div class="master-border-box">
            <div class="box-corner tl"></div>
            <div class="box-corner tr"></div>
            <div class="box-corner bl"></div>
            <div class="box-corner br"></div>

            <div class="product-flex-container">
                
                <div class="side-image-area">
                    <div class="image-inner-border">
                        <img src="../assets/img/covers/<?=$book['image']; ?>" oncontextmenu="return false" draggable="false"  alt="Book Cover" class="book-main-img">
                    </div>
                </div>

                <div class="side-content-area">
                    <div class="content-padding">
                        <div class="top-meta">
                            <span class="cat-tag"><?php echo htmlspecialchars($book['cat_name']); ?></span>
                            <h1 class="book-h1"><?php echo strtoupper(htmlspecialchars($book['title'])); ?></h1>
                            <div class="author-label">BY <?php echo htmlspecialchars($book['author']); ?></div>
                        </div>

                        <div class="price-box-solid">
                            <span class="price-label">ESTIMATED VALUE</span>
                            <span class="price-val"><?php echo number_format($book['price'], 0); ?> <small>EGP</small></span>
                        </div>

                        <div class="description-text">
                            <?php echo nl2br(htmlspecialchars($book['description'])); ?>
                        </div>

                        <div class="purchase-container">
                            <form action="../actions/add_to_cart.php" method="POST">
                                <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                <div class="royal-input-group">
                                    <div class="quantity-stepper">
                                        <button type="button" class="step-btn" onclick="decrementQty()">-</button>
                                        <input type="number" name="quantity" id="book-qty" value="1" min="1" readonly>
                                        <button type="button" class="step-btn" onclick="incrementQty()">+</button>
                                    </div>
                                    <button type="submit" class="btn-gold-action">ADD TO CART</button>
                                </div>
                            </form>
                        </div>

                        <div class="specs-footer-row">
                            <div class="spec-col">
                                <small>PUBLISHED</small>
                                <strong><?php echo $book['published_year']; ?></strong>
                            </div>
                            <div class="spec-col">
                                <small>PAGES</small>
                                <strong><?php echo $book['pages']; ?></strong>
                            </div>
                            <div class="spec-col">
                                <small>ARCHIVE ID</small>
                                <strong>#<?php echo $book['id']; ?></strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function incrementQty() {
        const input = document.getElementById('book-qty');
        input.value = parseInt(input.value) + 1;
    }

    function decrementQty() {
        const input = document.getElementById('book-qty');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
</script>

<style>
    :root { 
        --gold: #c5a059; 
        --bg: #050505; 
        --inner: #0a0a0a; 
        --cinzel: 'Cinzel Decorative', cursive;
        --trans: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    html, body { 
        overflow-x: hidden; 
        width: 100%; 
        background: var(--bg); 
        margin: 0; 
        padding: 0;
    }

    .product-page-wrapper { 
        padding: clamp(20px, 8vh, 80px) 0; 
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .main-content-container { max-width: 1100px; padding: 0 15px; width: 100%; }

    .master-border-box {
        border: 1px solid rgba(197, 160, 89, 0.3);
        background: var(--inner);
        position: relative;
        overflow: hidden;
    }

    .box-corner { position: absolute; width: 20px; height: 20px; border: 2px solid var(--gold); z-index: 10; pointer-events: none; }
    .tl { top: 0; left: 0; border-right: 0; border-bottom: 0; }
    .tr { top: 0; right: 0; border-left: 0; border-bottom: 0; }
    .bl { bottom: 0; left: 0; border-right: 0; border-top: 0; }
    .br { bottom: 0; right: 0; border-left: 0; border-top: 0; }

    .product-flex-container {
        display: flex;
        flex-wrap: wrap;
    }

    .side-image-area {
        flex: 1 1 320px; 
        background: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(30px, 5vw, 60px);
        border-right: 1px solid rgba(197, 160, 89, 0.15);
    }

    .side-content-area {
        flex: 1.5 1 350px;
        background: var(--inner);
    }

    .image-inner-border {
        border: 1px solid rgba(197, 160, 89, 0.1);
        padding: 15px;
        max-width: 100%;
        display: flex;
        justify-content: center;
        position: relative;
    }

    .book-main-img {
        width: 100%;
        max-width: 320px;
        height: auto;
        display: block;
        box-shadow: 0 20px 50px rgba(0,0,0,0.8);
        transition: var(--trans);
    }
    
    .book-main-img:hover { transform: scale(1.02); }

    .content-padding { padding: clamp(20px, 5vw, 50px); }

    .cat-tag { color: var(--gold); font-size: 0.65rem; letter-spacing: 3px; display: block; margin-bottom: 12px; font-weight: bold; }
    .book-h1 { font-family: var(--cinzel); font-size: clamp(1.5rem, 5vw, 2.5rem); margin-bottom: 10px; color: #fff; line-height: 1.1; letter-spacing: 1px; }
    .author-label { color: #888; font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 25px; }

    .price-box-solid {
        border-top: 1px solid rgba(197, 160, 89, 0.1);
        border-bottom: 1px solid rgba(197, 160, 89, 0.1);
        padding: 20px 0;
        margin-bottom: 30px;
    }
    .price-label { display: block; font-size: 0.6rem; color: var(--gold); letter-spacing: 2px; margin-bottom: 5px; opacity: 0.8; }
    .price-val { font-size: clamp(1.8rem, 4vw, 2.2rem); color: #fff; font-family: 'Cinzel', serif; }

    .description-text { color: #aaa; line-height: 1.8; font-size: 0.95rem; margin-bottom: 35px; text-align: justify; }

    .royal-input-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap; 
    }

    .quantity-stepper {
        display: flex;
        align-items: center;
        border: 1px solid #222;
        background: #000;
        height: 55px;
        width: 130px;
    }

    .step-btn {
        background: transparent;
        border: none;
        color: var(--gold);
        width: 45px;
        height: 100%;
        font-size: 1.2rem;
        cursor: pointer;
        transition: 0.2s;
    }
    .step-btn:hover { background: rgba(197, 160, 89, 0.1); }

    .quantity-stepper input {
        width: 40px;
        background: transparent;
        border: none;
        color: #fff;
        text-align: center;
        font-weight: bold;
        font-size: 1rem;
    }

    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

    .btn-gold-action {
        flex: 1 1 200px; 
        height: 55px;
        background: var(--gold);
        border: none;
        color: #000;
        font-family: var(--cinzel);
        font-weight: 800;
        letter-spacing: 2px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: var(--trans);
    }

    .btn-gold-action:hover { background: #fff; box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3); }

    .specs-footer-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #1a1a1a;
    }
    .spec-col { min-width: 80px; }
    .spec-col small { display: block; color: #555; font-size: 0.6rem; margin-bottom: 5px; letter-spacing: 1px; }
    .spec-col strong { color: var(--gold); font-size: 0.95rem; font-family: 'Cinzel', serif; }

    /* --- Final Polish Media Queries --- */
    @media (max-width: 991px) {
        .side-image-area { border-right: none; border-bottom: 1px solid rgba(197, 160, 89, 0.15); }
    }

    @media (max-width: 768px) {
        .content-padding { padding: 30px 20px; }
        .description-text { text-align: left; }
    }

    @media (max-width: 480px) {
        .quantity-stepper { width: 100%; justify-content: space-between; }
        .btn-gold-action { flex: 1 1 100%; }
        .specs-footer-row { display: grid; grid-template-columns: 1fr 1fr; }
    }
</style>

<?php include("../includes/footer.php"); ?>