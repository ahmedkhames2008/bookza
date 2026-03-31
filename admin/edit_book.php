<?php include("../includes/db.php"); 
    session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}
?>
<?php include("includes/header.php"); ?>

<?php
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: manage_books.php");
    exit();
}
?>

<style>
    .admin-viewport { padding: 20px; background: #000; min-height: 100vh; }
    @media (min-width: 992px) { .admin-viewport { padding: 40px; } }
    .form-container-luxury { background: #0a0a0a; border: 1px solid rgba(212, 175, 55, 0.1); padding: 40px; max-width: 1000px; margin: 0 auto; }
    .admin-label { display: block; color: #d4af37; font-family: 'Cinzel', serif; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 12px; }
    .admin-input-alt { background: #000 !important; border: 1px solid #222 !important; color: #fff !important; padding: 12px 20px !important; font-size: 0.9rem; width: 100%; border-radius: 0; transition: 0.3s; margin-bottom: 25px; }
    .admin-input-alt:focus { border-color: #d4af37 !important; outline: none; box-shadow: 0 0 15px rgba(212, 175, 55, 0.05); }
    .section-title { font-family: 'Cinzel', serif; color: rgba(255,255,255,0.3); font-size: 0.8rem; letter-spacing: 4px; text-transform: uppercase; margin-bottom: 30px; display: flex; align-items: center; }
    .section-title::after { content: ""; flex: 1; height: 1px; background: rgba(212,175,55,0.1); margin-left: 20px; }
    .current-img-preview { width: 100px; height: 140px; object-fit: cover; border: 1px solid #d4af37; margin-bottom: 15px; }
    .btn-update { background: #d4af37; color: #000; font-family: 'Cinzel', serif; font-weight: 700; border-radius: 0; letter-spacing: 3px; padding: 18px; width: 100%; border: none; text-transform: uppercase; transition: 0.3s; margin-top: 30px; }
</style>

<div class="admin-viewport">
    <div class="page-header-alt text-center mb-5">
        <h1 style="font-family: 'Cinzel', serif; color: #fff; letter-spacing: 7px; margin: 0; font-size: 2.2rem;">EDIT MANUSCRIPT</h1>
    </div>

    <div class="form-container-luxury">
        <form action="../actions/edit_book_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
            
            <div class="section-title">Modify Core Details</div>
            <div class="row">
                <div class="col-md-6">
                    <label class="admin-label">Book Title</label>
                    <input type="text" name="title" class="admin-input-alt" value="<?php echo $book['title']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">Author</label>
                    <input type="text" name="author" class="admin-input-alt" value="<?php echo $book['author']; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <label class="admin-label">Category</label>
                    <select name="category_id" class="admin-input-alt" required>
                        <?php
                        $cats = $conn->query("SELECT * FROM categories");
                        while($cat = $cats->fetch()) {
                            $selected = ($cat['id'] == $book['category_id']) ? 'selected' : '';
                            echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Price (USD)</label>
                    <input type="number" step="0.01" name="price" class="admin-input-alt" value="<?php echo $book['price']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Pages</label>
                    <input type="number" name="pages" class="admin-input-alt" value="<?php echo $book['pages']; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label class="admin-label">Published Year</label>
                    <input type="number" name="published_year" class="admin-input-alt" value="<?php echo $book['published_year']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">Description</label>
                    <textarea name="description" class="admin-input-alt" rows="1"><?php echo $book['description']; ?></textarea>
                </div>
            </div>

            <div class="section-title">Media Update</div>
            <div class="row align-items-center">
                <div class="col-auto">
                    <img src="../assets/img/covers/<?php echo $book['image']; ?>"   oncontextmenu="return false" draggable="false"   class="current-img-preview">
                </div>
                <div class="col">
                    <label class="admin-label">Replace Artwork (Optional)</label>
                    <input type="file" name="cover" class="admin-input-alt" style="padding: 8px 0 !important;" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn-update">Update Collection Piece</button>
        </form>
    </div>
</div>

<?php include("includes/footer.php"); ?>