<?php
include("../includes/db.php");
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}

if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: messages.php?deleted=1");
    exit;
}

$query = "SELECT * FROM messages ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$messages = $stmt->fetchAll();
include("./includes/header.php");
?>

<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    :root {
        --gold: #c5a059;
        --dark-card: #0a0a0a;
        --bg-black: #050505;
        --border-gold: rgba(197, 160, 89, 0.2);
    }

    body { background-color: var(--bg-black); color: #fff; font-family: 'Jost', sans-serif; }

    .admin-viewport { padding: 120px 0 60px; }

    .page-header {
        border-bottom: 1px solid var(--border-gold);
        padding-bottom: 30px;
        margin-bottom: 50px;
    }

    .cinzel-title { 
        font-family: 'Cinzel', serif; 
        color: var(--gold); 
        letter-spacing: 4px; 
        text-transform: uppercase;
        font-size: 1.8rem;
    }

    /* Message Card Design */
    .message-item {
        background: var(--dark-card);
        border: 1px solid var(--border-gold);
        padding: 30px;
        margin-bottom: 25px;
        position: relative;
        transition: all 0.3s ease;
    }

    .message-item:hover {
        border-color: var(--gold);
        box-shadow: 0 5px 20px rgba(0,0,0,0.4);
        transform: scale(1.01);
    }

    /* Card Layout Grid */
    .msg-grid {
        display: grid;
        grid-template-columns: 250px 1fr 180px;
        gap: 20px;
        align-items: center;
    }

    .sender-box { border-right: 1px solid rgba(255,255,255,0.05); padding-right: 20px; }
    .sender-name { color: var(--gold); font-family: 'Cinzel', serif; display: block; font-weight: bold; font-size: 1.1rem; }
    .sender-email { font-size: 0.8rem; color: #666; word-break: break-all; }

    .content-box { padding: 0 10px; }
    .msg-body { color: #ccc; font-size: 0.95rem; line-height: 1.6; font-style: italic; }

    .meta-box { text-align: right; }
    .date-text { font-size: 0.75rem; color: #555; display: block; margin-bottom: 15px; }

    /* Action Button */
    .purge-btn {
        background: transparent;
        color: #e74c3c;
        border: 1px solid #e74c3c;
        padding: 8px 15px;
        font-size: 0.7rem;
        font-family: 'Cinzel', serif;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
    }

    .purge-btn:hover {
        background: #e74c3c;
        color: #fff;
    }

    /* Responsiveness */
    @media (max-width: 991px) {
        .msg-grid {
            grid-template-columns: 1fr; /* يتحول لعمود واحد في التابلت والموبايل */
            text-align: center;
            gap: 15px;
        }
        .sender-box { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.05); padding-right: 0; padding-bottom: 15px; }
        .meta-box { text-align: center; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px; }
        .purge-btn { max-width: 200px; margin: 10px auto 0; }
    }

    .empty-state {
        text-align: center;
        padding: 100px 20px;
        border: 1px dashed var(--border-gold);
        color: #444;
    }
</style>

<div class="admin-viewport">
    <div class="container">
        
        <div class="page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <h2 class="cinzel-title m-0">Inquiry Archives</h2>
                <p class="text-secondary small m-0 mt-2">Whispers from the seekers of knowledge.</p>
            </div>
            <div class="text-secondary small">
                Records Found: <span style="color: var(--gold);"><?= count($messages) ?></span>
            </div>
        </div>

        <?php if (count($messages) > 0): ?>
            <div class="messages-container">
                <?php foreach ($messages as $msg): ?>
                    <div class="message-item">
                        <div class="msg-grid">
                            <div class="sender-box">
                                <span class="sender-name"><?= htmlspecialchars($msg['name']) ?></span>
                                <span class="sender-email"><?= htmlspecialchars($msg['email']) ?></span>
                            </div>

                            <div class="content-box">
                                <div class="msg-body">
                                    "<?= nl2br(htmlspecialchars($msg['message'])) ?>"
                                </div>
                            </div>

                            <div class="meta-box">
                                <span class="date-text">
                                    <?= date('M d, Y', strtotime($msg['created_at'])) ?> at <?= date('H:i', strtotime($msg['created_at'])) ?>
                                </span>
                                <form method="POST" onsubmit="return confirm('Purge this record forever?');">
                                    <input type="hidden" name="delete_id" value="<?= $msg['id'] ?>">
                                    <button type="submit" class="purge-btn">Purge Manifest</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3 class="cinzel-title" style="color: #222;">Archive is Empty</h3>
                <p>No messages have been intercepted yet.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include("./includes/footer.php"); ?>