<?php include("../includes/db.php"); 
    session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}

?>
<?php include("includes/header.php"); ?>


<style>
    :root { 
        --gold: #d4af37; 
        --dark-bg: #050505; 
        --card-bg: #0a0a0a; 
    }

    .admin-viewport { 
        padding: clamp(20px, 5vw, 60px); 
        background: var(--dark-bg); 
        min-height: 100vh; 
    }

    .form-container-luxury { 
        background: var(--card-bg); 
        border: 1px solid rgba(212, 175, 55, 0.1); 
        padding: clamp(20px, 5vw, 50px); 
        max-width: 900px; 
        margin: 0 auto; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }

    .page-title {
        font-family: 'Cinzel', serif;
        color: #fff;
        letter-spacing: 5px;
        font-size: clamp(1.5rem, 4vw, 2.2rem);
        margin-bottom: 10px;
    }

    .page-subtitle {
        color: var(--gold);
        font-size: 0.7rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 50px;
        opacity: 0.8;
    }

    .section-title { 
        font-family: 'Cinzel', serif; 
        color: rgba(255,255,255,0.4); 
        font-size: 0.75rem; 
        letter-spacing: 3px; 
        text-transform: uppercase; 
        margin: 40px 0 25px; 
        display: flex; 
        align-items: center; 
    }

    .section-title::after { 
        content: ""; flex: 1; height: 1px; 
        background: linear-gradient(90deg, rgba(212,175,55,0.2), transparent); 
        margin-left: 20px; 
    }

    .admin-label { 
        display: block; 
        color: var(--gold); 
        font-family: 'Jost', sans-serif; 
        font-size: 0.65rem; 
        letter-spacing: 1.5px; 
        text-transform: uppercase; 
        margin-bottom: 8px; 
        font-weight: 600;
    }

    .admin-input-alt { 
        background: #000 !important; 
        border: 1px solid #1a1a1a !important; 
        color: #fff !important; 
        padding: 14px 18px !important; 
        font-size: 0.9rem; 
        width: 100%; 
        border-radius: 0; 
        transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
        margin-bottom: 25px; 
    }

    .admin-input-alt:focus { 
        border-color: var(--gold) !important; 
        outline: none; 
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.05);
        background: #050505 !important;
    }

    select.admin-input-alt {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23d4af37' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C2.185 5.355 2.398 5 2.851 5h10.298c.452 0 .666.355.401.658l-4.796 5.482a.503.503 0 0 1-.708 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
    }

    .media-stock-wrapper { 
        background: #050505; 
        border: 1px solid rgba(212, 175, 55, 0.05); 
        padding: 20px; 
    }

    .file-drop-area { 
        position: relative; 
        border: 1px dashed rgba(212, 175, 55, 0.2); 
        padding: 40px 20px; 
        text-align: center; 
        transition: 0.3s; 
        cursor: pointer; 
        background: #080808; 
    }

    .file-drop-area:hover {
        border-color: var(--gold);
        background: rgba(212, 175, 55, 0.02);
    }

    .btn-archive { 
        background: var(--gold); 
        color: #000; 
        font-family: 'Cinzel', serif; 
        font-weight: 700; 
        border-radius: 0; 
        letter-spacing: 3px; 
        padding: 20px; 
        width: 100%; 
        border: none; 
        text-transform: uppercase; 
        transition: 0.4s; 
        margin-top: 40px; 
        font-size: 0.9rem;
    }

    .btn-archive:hover {
        background: #fff;
        letter-spacing: 5px;
        transform: translateY(-3px);
    }

    /* تحسين شكل الـ Scrollbar للمتصفحات */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: #000; }
    ::-webkit-scrollbar-thumb { background: var(--gold); }
</style>

<div class="admin-viewport">
    <div class="text-center">
        <h1 class="page-title">ADD MANUSCRIPT</h1>
        <p class="page-subtitle">Register a new artifact into the Eternal Vault</p>
    </div>

    <div class="form-container-luxury">
        <form action="../actions/add_book_action.php" method="POST" enctype="multipart/form-data">
            
            <div class="section-title" style="margin-top: 0;">Core Details</div>
            <div class="row">
                <div class="col-md-6">
                    <label class="admin-label">Manuscript Title</label>
                    <input type="text" name="title" class="admin-input-alt" placeholder="e.g. The Emerald Tablet" required>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">Author / Scribe</label>
                    <input type="text" name="author" class="admin-input-alt" placeholder="e.g. Hermes Trismegistus" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <label class="admin-label">Category</label>
                    <select name="category_id" class="admin-input-alt" required>
                        <option value="" disabled selected>Select Lore</option>
                        <?php
                        $cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                        while($cat = $cats->fetch()) { 
                            echo "<option value='{$cat['id']}'>".strtoupper($cat['name'])."</option>"; 
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Valuation (EGP)</label>
                    <input type="number" step="1" name="price" class="admin-input-alt" placeholder="0.00" required>
                </div>
                <div class="col-md-4">
                    <label class="admin-label">Total Leaves (Pages)</label>
                    <input type="number" name="pages" class="admin-input-alt" placeholder="0" required>
                </div>
            </div>

            <div class="section-title">Timeline & Lore</div>
            <div class="row">
                <div class="col-md-6">
                    <label class="admin-label">Chronology (Published Date)</label>
                    <input type="date" name="published_year" class="admin-input-alt" required>
                </div>
                <div class="col-md-6">
                    <label class="admin-label">Short Summary</label>
                    <textarea name="description" class="admin-input-alt" rows="1" placeholder="Briefly describe the artifact..."></textarea>
                </div>
            </div>

            <div class="section-title">Visual Archive</div>
            <div class="media-stock-wrapper">
                <div class="file-drop-area" id="drop-area">
                    <i class="bi bi-camera" style="font-size: 1.5rem; color: var(--gold); opacity: 0.6;"></i>
                    <span class="d-block text-white-50 mt-2" style="font-size: 0.7rem; letter-spacing: 2px;">UPLOAD COVER ILLUMINATION</span>
                    <input type="file" name="cover" id="file-input" style="position: absolute; left: 0; top: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer;" accept="image/*" required>
                    <div id="file-name" class="mt-2" style="color: var(--gold); font-size: 0.8rem; font-family: 'Cinzel', serif;"></div>
                </div>
            </div>

            <button type="submit" class="btn-archive">Commit to Archive</button>
        </form>
    </div>
</div>

<script>
    const fileInput = document.getElementById('file-input');
    const fileNameDisplay = document.getElementById('file-name');
    
    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileNameDisplay.textContent = "FILE READY: " + this.files[0].name.toUpperCase();
        }
    });
</script>

<?php include("includes/footer.php"); ?>