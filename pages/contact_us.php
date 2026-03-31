<?php
session_start();
include("../includes/db.php");
if(!isset($_SESSION["user_id"])){
    header("Location: ../pages/login.php");
    exit;
}
include("../includes/header.php");

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = htmlspecialchars($_POST['name'] ?? '');
    $email   = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $sql = "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$name, $email, $message]);
            $success = true;
        } catch (PDOException $e) { 
            $error = "System Error: Connection failed."; 
        }
    } else { 
        $error = "All fields are required."; 
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

<style>
    :root {
        --gold: #bf953f;
        --dark-bg: #050505;
        --border: #1a1a1a;
    }

    .page-main-container {
        background-color: #000;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
        padding-top: 40px;
    }

    .top-alert-area {
        width: 100%;
        max-width: 1300px;
        margin: 0 auto 20px auto;
        padding: 0 20px;
    }

    .msg-box {
        padding: 20px;
        border-left: 5px solid var(--gold);
        background: #0d0d0d;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 1px;
    }
    .msg-success { color: var(--gold); border-color: var(--gold); }
    .msg-error { color: #ff4444; border-color: #ff4444; }

    .contact-layout {
        width: 95%;
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        background: var(--dark-bg);
        border: 1px solid var(--border);
        position: relative;
    }

    .sharp-edge {
        position: absolute;
        width: 50px; height: 50px;
        border: 2px solid var(--gold);
        z-index: 10;
    }
    .edge-tl { top: -2px; left: -2px; border-right: 0; border-bottom: 0; }
    .edge-br { bottom: -2px; right: -2px; border-left: 0; border-top: 0; }

    .info-pane {
        padding: 80px 50px;
        border-right: 1px solid var(--border);
        background: #080808;
    }
    .info-pane h1 {
        font-size: 4.5rem;
        font-weight: 900;
        color: #fff;
        line-height: 0.9;
        margin-bottom: 50px;
        text-transform: uppercase;
    }
    .contact-detail { margin-bottom: 35px; }
    .contact-detail label { display: block; color: var(--gold); font-size: 10px; font-weight: 700; letter-spacing: 3px; margin-bottom: 5px; }
    .contact-detail p { color: #999; font-size: 1.2rem; margin: 0; }

    .form-pane { padding: 80px 60px; }

    .input-row { margin-bottom: 35px; }
    .input-row label { display: block; color: #444; font-size: 11px; font-weight: 700; margin-bottom: 10px; letter-spacing: 2px; }
    
    .input-style {
        width: 100%;
        background: #000;
        border: 1px solid var(--border);
        padding: 18px;
        color: #fff;
        font-size: 1rem;
        border-radius: 0;
        transition: 0.3s;
    }
    .input-style:focus { outline: none; border-color: var(--gold); }

    .submit-btn {
        width: 100%;
        background: var(--gold);
        color: #000;
        border: none;
        padding: 22px;
        font-weight: 900;
        font-size: 13px;
        letter-spacing: 5px;
        cursor: pointer;
        text-transform: uppercase;
        transition: 0.3s;
    }
    .submit-btn:hover { background: #fff; }

    @media (max-width: 1000px) {
        .contact-layout { grid-template-columns: 1fr; }
        .info-pane { border-right: 0; border-bottom: 1px solid var(--border); padding: 40px; }
        .info-pane h1 { font-size: 3rem; }
        .form-pane { padding: 40px 20px; }
    }
</style>

<div class="page-main-container">

    <div class="top-alert-area">
        <?php if($success): ?>
            <div class="msg-box msg-success">SUCCESS: MESSAGE ARCHIVED, We will respond to you</div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="msg-box msg-error">ERROR: <?php echo $error; ?></div>
        <?php endif; ?>
    </div>

    <div class="contact-layout">
        <div class="sharp-edge edge-tl"></div>
        <div class="sharp-edge edge-br"></div>

        <div class="info-pane">
            <h1>BOOK<br>ZA</h1>
            
            <div class="contact-detail">
                <label>DIGITAL MAIL</label>
                <p>bookzza.store@gmail.com</p>
            </div>

            <div class="contact-detail">
                <label>PHONE LINE</label>
                <p>+20 10 22 106 495 </p>
            </div>

            <div class="contact-detail">
                <label>LOCATION</label>
                <p>Online Store, Egypt</p>
            </div>
        </div>

        <div class="form-pane">
            <form action="" method="POST">
                <div class="input-row">
                    <label>IDENTIFICATION</label>
                    <input type="text" name="name" class="input-style" placeholder="FULL NAME" required>
                </div>

                <div class="input-row">
                    <label>CONTACT EMAIL</label>
                    <input type="email" name="email" class="input-style" placeholder="EMAIL ADDRESS" required>
                </div>

                <div class="input-row">
                    <label>YOUR DISPATCH</label>
                    <textarea name="message" class="input-style" rows="6" placeholder="MESSAGE..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">EXECUTE SEND</button>
            </form>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>