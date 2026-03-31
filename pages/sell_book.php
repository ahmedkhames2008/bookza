<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_manuscript'])) {
    $title = strtoupper(trim($_POST['title']));
    $price = $_POST['price'];
    $description = $_POST['description'];
    $seller_id = $_SESSION['user_id'];
    
    $image = $_FILES['book_image'];
    $imageName = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $image['name']);
    $targetPath = "../assets/img/covers/" . $imageName;

    if (!is_dir("../assets/img/covers/")) {
        mkdir("../assets/img/covers/", 0777, true);
    }

    if (move_uploaded_file($image['tmp_name'], $targetPath)) {
        $stmt = $conn->prepare("INSERT INTO books (title, price, image, description, seller_id) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $price, $imageName, $description, $seller_id])) {
            $success = true;
        } else { 
            $error = "The archive rejected the entry. Database error."; 
        }
    } else { 
        $error = "The visual seal could not be placed. Check folder permissions."; 
    }
}

include("../includes/header.php");
?>

<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root { 
        --gold: #c5a059; 
        --gold-glow: rgba(197, 160, 89, 0.4);
        --bg-black: #050505; 
        --input-bg: rgba(255, 255, 255, 0.03);
    }

    body { 
        background-color: var(--bg-black); 
        color: #fff; 
        font-family: 'Cormorant Garamond', serif;
        margin: 0;
    }

    .master-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 80px 0;
        background: radial-gradient(circle at 0% 0%, #151515 0%, #050505 100%);
    }

    .royal-split { 
        display: flex; 
        flex-wrap: wrap; 
        gap: 80px; 
        align-items: center; 
    }
    
    .content-side { flex: 1; min-width: 320px; }
    .form-side { flex: 1; min-width: 380px; }

    .eyebrow { 
        color: var(--gold); 
        font-family: 'Cinzel', serif; 
        letter-spacing: 5px; 
        font-size: 0.75rem; 
        display: block; 
        margin-bottom: 20px; 
    }
    
    .main-title { 
        font-family: 'Cinzel', serif; 
        font-size: clamp(2.5rem, 5vw, 4rem); 
        line-height: 1.1; 
        margin-bottom: 25px; 
        background: linear-gradient(to right, #fff, #888);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .description-text { 
        font-size: 1.3rem; 
        color: #888; 
        line-height: 1.7; 
        font-style: italic; 
        max-width: 500px;
    }

    .upload-vault {
        background: #0a0a0a;
        padding: 50px;
        border: 1px solid rgba(197, 160, 89, 0.1);
        box-shadow: 0 40px 100px rgba(0,0,0,0.6);
        position: relative;
    }

    .form-group { position: relative; margin-bottom: 30px; width: 100%; }
    
    .field-label {
        font-family: 'Cinzel', serif;
        color: var(--gold);
        font-size: 0.7rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: block;
    }

    .classic-input {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid rgba(255,255,255,0.05);
        border-bottom: 1px solid rgba(197, 160, 89, 0.3);
        color: #fff;
        padding: 12px 15px;
        font-size: 1.1rem;
        outline: none;
        transition: all 0.4s ease;
        border-radius: 0;
    }

    .classic-input:focus {
        background: rgba(197, 160, 89, 0.05);
        border-bottom-color: var(--gold);
        box-shadow: 0 4px 20px var(--gold-glow);
    }

    .file-seal-zone {
        border: 1px dashed rgba(197, 160, 89, 0.2);
        padding: 30px;
        text-align: center;
        transition: 0.3s;
        cursor: pointer;
        display: block;
        background: rgba(255,255,255,0.01);
        width: 100%;
    }

    .file-seal-zone:hover {
        border-color: var(--gold);
        background: rgba(197, 160, 89, 0.03);
    }

    .file-seal-zone i { font-size: 1.8rem; color: var(--gold); margin-bottom: 8px; display: block; }
    .file-seal-zone span { font-family: 'Cinzel', serif; font-size: 0.65rem; color: #555; letter-spacing: 2px; }

    /* Submit Button */
    .submit-ritual {
        background: var(--gold);
        color: #000;
        border: none;
        width: 100%;
        padding: 20px;
        font-family: 'Cinzel', serif;
        font-weight: 700;
        letter-spacing: 5px;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.5s;
        margin-top: 10px;
    }

    .submit-ritual:hover {
        background: #fff;
        box-shadow: 0 10px 40px rgba(197, 160, 89, 0.3);
    }

    @media (max-width: 991px) {
        .royal-split { text-align: center; justify-content: center; }
        .description-text { margin: 0 auto 40px auto; }
        .upload-vault { padding: 40px 25px; }
    }
</style>

<div class="master-wrapper">
    <div class="container">
        <div class="royal-split">
            
            <div class="content-side">
                <span class="eyebrow">The Scribe's Portal</span>
                <h1 class="main-title">Contribute to the Archive.</h1>
                <p class="description-text">
                    "Offer your rare manuscripts to the world and let your knowledge be rewarded in gold."
                </p>
            </div>

            <div class="form-side">
                <div class="upload-vault">
                    
                    <?php if($success): ?>
                        <div class="mb-4 text-center" style="color: #2ecc71; font-family: 'Cinzel', serif; border: 1px solid #2ecc71; padding: 15px; font-size: 0.8rem;">
                            THE MANUSCRIPT HAS BEEN SEALED SUCCESSFULLY.
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        
                        <div class="form-group">
                            <label class="field-label">Manuscript Title</label>
                            <input type="text" name="title" class="classic-input" placeholder="e.g. THE ANCIENT TALES" required>
                        </div>

                        <div class="form-group">
                            <label class="field-label">Valuation (EGP)</label>
                            <input type="number" name="price" class="classic-input" placeholder="0.00" required>
                        </div>

                        <div class="form-group">
                            <label class="field-label">Visual Seal (Cover)</label>
                            <input type="file" name="book_image" id="file" hidden required onchange="updateFileName(this)">
                            <label for="file" class="file-seal-zone" id="file-label">
                                <i class="bi bi-cloud-upload"></i>
                                <span id="file-text">SELECT MANUSCRIPT COVER</span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="field-label">The Essence (Description)</label>
                            <textarea name="description" class="classic-input" rows="5" placeholder="Describe the soul of this work..." required></textarea>
                        </div>

                        <button type="submit" name="upload_manuscript" class="submit-ritual">
                            Initiate Archival
                        </button>
                    </form>
                </div>

                <div class="mt-5 text-center">
                    <a href="profile.php" style="color: #444; text-decoration: none; font-size: 0.7rem; letter-spacing: 3px; font-family: 'Cinzel', serif; transition: 0.3s;" onmouseover="this.style.color='var(--gold)'" onmouseout="this.style.color='#444'">
                        ← RETURN TO YOUR PRIVATE VAULT
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        const label = document.getElementById('file-text');
        const zone = document.getElementById('file-label');
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            label.innerText = fileName.length > 20 ? fileName.substring(0, 20) + "..." : fileName;
            zone.style.borderColor = "var(--gold)";
            label.style.color = "#fff";
        }
    }
</script>

<?php include("../includes/footer.php"); ?>