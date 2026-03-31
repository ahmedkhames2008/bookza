<?php include("../includes/db.php"); 
        session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}
?>
<?php include("./includes/header.php"); ?>

<style>
    .gallery-viewport { padding: 20px; background: #000; min-height: 100vh; }
    @media (min-width: 992px) { .gallery-viewport { padding: 40px; } }

    .page-title-box { border-bottom: 1px solid rgba(212, 175, 55, 0.2); padding-bottom: 20px; margin-bottom: 40px; display: flex; flex-direction: column; gap: 20px; }
    @media (min-width: 768px) { .page-title-box { flex-direction: row; justify-content: space-between; align-items: center; } }

    .book-card-admin { background: #0d0d0d; border: 1px solid rgba(255, 255, 255, 0.1); transition: 0.4s; height: 100%; position: relative; display: flex; flex-direction: column; }
    .book-card-admin:hover { border-color: #d4af37; transform: translateY(-5px); }

    .book-img-container { position: relative; height: 350px; overflow: hidden; border-bottom: 1px solid rgba(212, 175, 55, 0.1); background: #050505; }
    .book-img-container img { width: 100%; height: 100%; object-fit: cover; opacity: 0.8; transition: 0.5s; }
    .book-card-admin:hover img { opacity: 1; transform: scale(1.05); }

    .book-overlay-actions { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); display: flex; gap: 15px; justify-content: center; align-items: center; opacity: 0; transition: 0.4s; z-index: 10; }
    .book-card-admin:hover .book-overlay-actions { opacity: 1; }

    .action-circle { width: 45px; height: 45px; background: #d4af37; color: #000; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none; transition: 0.3s; }
    .action-circle:hover { background: #fff; transform: scale(1.1); color: #000; }

    .book-details { padding: 20px; text-align: center; flex-grow: 1; }
    .book-category { color: #d4af37; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px; }
    .book-title { font-family: 'Cinzel', serif; color: #fff; font-size: 0.95rem; margin-bottom: 10px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.8rem; }
    
    .stock-badge { position: absolute; top: 15px; right: 15px; background: #000; color: #d4af37; padding: 5px 12px; font-size: 0.65rem; border: 1px solid #d4af37; z-index: 5; letter-spacing: 1px; font-weight: bold; }
    
    .luxury-alert { background: #0a0a0a; border-left: 3px solid #d4af37; color: #fff; border-radius: 0; font-family: 'Jost', sans-serif; letter-spacing: 1px; font-size: 0.85rem; padding: 15px 25px; margin-bottom: 30px; border-top: 0; border-right: 0; border-bottom: 0; }
</style>

<div class="gallery-viewport">
    
    <div class="page-title-box">
        <div>
            <h1 style="font-family: 'Cinzel', serif; color: #fff; letter-spacing: 4px; margin: 0; font-size: 1.8rem;">BOOK GALLERY</h1>
            <p style="color: #d4af37; font-size: 0.7rem; letter-spacing: 2px; margin-top: 5px; text-transform: uppercase;">Manage Archived Manuscripts</p>
        </div>
        <a href="add_book.php" class="btn" style="border: 1px solid #d4af37; color: #d4af37; border-radius: 0; font-family: 'Cinzel', serif; padding: 12px 25px; font-size: 0.8rem; letter-spacing: 2px;">
            <i class="bi bi-plus-lg me-2"></i> ADD NEW PIECE
        </a>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert luxury-alert alert-dismissible fade show" role="alert">
            <i class="bi bi-check2-circle me-2" style="color: #d4af37;"></i>
            The archive has been successfully updated.
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert luxury-alert alert-dismissible fade show" role="alert" style="border-left-color: #ff4444;">
            <i class="bi bi-exclamation-triangle me-2" style="color: #ff4444;"></i>
            An error occurred while processing the request.
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php
        $query = "SELECT books.*, categories.name as cat_name 
                  FROM books 
                  LEFT JOIN categories ON books.category_id = categories.id 
                  ORDER BY books.id DESC";
        $stmt = $conn->query($query);
        
        while($book = $stmt->fetch()):
        ?>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="book-card-admin">
                <div class="stock-badge">PUBLISHED_YEAR: <?php echo $book['published_year']; ?></div>
                <div class="book-img-container">
                    <img src="../assets/img/covers/<?php echo $book['image']; ?>"   oncontextmenu="return false" draggable="false"   alt="<?php echo $book['title']; ?>">
                    <div class="book-overlay-actions">
                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="action-circle">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="../actions/delete_book_action.php?id=<?php echo $book['id']; ?>" 
                           class="action-circle" 
                           style="background: #ff4444; color: #fff;"
                           onclick="return confirm('Are you sure you want to remove this piece from the archive?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="book-details">
                    <span class="book-category"><?php echo $book['cat_name'] ?? 'Uncategorized'; ?></span>
                    <h3 class="book-title"><?php echo strtoupper($book['title']); ?></h3>
                    <span class="book-price" style="color: #d4af37; font-weight: bold; letter-spacing: 1px;">
                        <?php echo number_format($book['price'], 2); ?> EGP 
                    </span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

        <?php if($stmt->rowCount() == 0): ?>
            <div class="col-12 text-center py-5">
                <p style="color: rgba(255,255,255,0.3); font-family: 'Cinzel', serif; letter-spacing: 2px;">No manuscripts found in the gallery.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>