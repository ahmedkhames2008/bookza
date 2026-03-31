<?php include("../includes/db.php"); 
        session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}

?>
<?php include("includes/header.php"); ?>

<style>
    .category-viewport { padding: 20px; background: #000; min-height: 100vh; }
    @media (min-width: 992px) { .category-viewport { padding: 40px; } }
    
    .page-header-alt { border-bottom: 1px solid rgba(212, 175, 55, 0.1); padding-bottom: 30px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px; }
    
    .add-section-minimal { background: #0a0a0a; border: 1px solid rgba(212, 175, 55, 0.2); padding: 25px; margin-bottom: 40px; }
    
    .admin-label { display: block; color: #d4af37; font-family: 'Cinzel', serif; font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 12px; }
    
    .minimal-input-group { display: flex; gap: 10px; flex-wrap: wrap; }
    
    .admin-input-alt { background: #000 !important; border: 1px solid #222 !important; color: #fff !important; padding: 12px 20px !important; font-size: 0.9rem; flex: 1; min-width: 250px; border-radius: 0; transition: 0.3s; }
    .admin-input-alt:focus { border-color: #d4af37 !important; outline: none; }
    
    .btn-create { background: #d4af37; color: #000; font-family: 'Cinzel', serif; font-weight: 700; border-radius: 0; letter-spacing: 2px; padding: 12px 35px; border: none; text-transform: uppercase; transition: 0.3s; }
    .btn-create:hover { background: #fff; transform: translateY(-2px); }

    .category-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    
    .category-item-card { background: #0d0d0d; border: 1px solid rgba(255, 255, 255, 0.05); padding: 25px; display: flex; justify-content: space-between; align-items: center; transition: 0.3s; }
    .category-item-card:hover { border-color: #d4af37; background: #111; }
    
    .cat-info h3 { font-family: 'Cinzel', serif; color: #fff; font-size: 1rem; margin: 0; letter-spacing: 1px; }
    .cat-id { color: #d4af37; font-size: 0.7rem; font-family: 'Jost', sans-serif; display: block; margin-bottom: 5px; opacity: 0.6; }
    
    .cat-actions { display: flex; gap: 15px; }
    .cat-action-btn { color: #fff; font-size: 0.8rem; text-decoration: none; opacity: 0.5; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; }
    .cat-action-btn:hover { opacity: 1; color: #d4af37; }
    .cat-action-btn.delete:hover { color: #ff4444; }
</style>

<div class="category-viewport">
    <div class="page-header-alt">
        <div>
            <h1 style="font-family: 'Cinzel', serif; color: #fff; letter-spacing: 5px; margin: 0; font-size: 2rem;">CLASSIFICATIONS</h1>
            <p style="color: #d4af37; font-size: 0.7rem; letter-spacing: 2px; margin: 5px 0 0;">MANAGE YOUR ARCHIVE CATEGORIES</p>
        </div>
        <?php if(isset($_GET['success'])): ?>
            <span class="text-success small fw-bold" style="letter-spacing: 1px;"><i class="bi bi-check2-all"></i>OPERATION DONE</span>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <span class="text-warning small fw-bold" style="letter-spacing: 1px;"><i class="bi bi-check2-all"></i> CATEGORY <?= $_GET["error"]?></span>
        <?php endif; ?>
    </div>
   

    <div class="add-section-minimal">
        <form action="../actions/add_category_action.php" method="POST">
            <label class="admin-label">Register New Classification</label>
            <div class="minimal-input-group">
                <input type="text" name="cat_name" class="admin-input-alt" placeholder="e.g. Victorian Poetry" required>
                <button type="submit" class="btn-create">Record</button>
            </div>
        </form>
    </div>

    <div class="category-grid">
        <?php
        $stmt = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        while($row = $stmt->fetch()):
        ?>
        <div class="category-item-card">
            <div class="cat-info">
                <span class="cat-id">#ID-<?php echo $row['id']; ?></span>
                <h3><?php echo $row['name']; ?></h3>
            </div>
            <div class="cat-actions">
                <a href="../actions/delete_category.php?id=<?php echo $row['id']; ?>" class="cat-action-btn delete">Remove</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>