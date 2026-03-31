<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../includes/db.php");

if(!isset($_SESSION['user_id']) || (int)$_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}

$query = "SELECT orders.*, users.name as user_name, users.email as user_email 
          FROM orders 
          JOIN users ON orders.user_id = users.id 
          ORDER BY orders.id DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$all_orders = $stmt->fetchAll();

include("./includes/header.php");
?>

<style>
    :root {
        --gold: #d4af37;
        --dark-bg: #050505;
        --card-bg: #0a0a0a;
        --border: rgba(212, 175, 55, 0.15);
        --success-bg: rgba(212, 175, 55, 0.1);
        --danger-bg: rgba(220, 53, 69, 0.1);
    }

    .admin-viewport {
        background: var(--dark-bg);
        min-height: 100vh;
        padding: 60px 0;
        color: #fff;
    }

    .status-alert {
        padding: 20px;
        margin-bottom: 30px;
        font-family: 'Cinzel', serif;
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-align: center;
        text-transform: uppercase;
        border: 1px solid;
        animation: fadeIn 0.5s ease-in-out;
    }
    .alert-success { background: var(--success-bg); color: var(--gold); border-color: var(--gold); }
    .alert-deleted { background: var(--danger-bg); color: #dc3545; border-color: #dc3545; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .archive-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        padding: 40px;
    }

    .admin-title {
        font-family: 'Cinzel', serif;
        color: var(--gold);
        letter-spacing: 5px;
        text-align: center;
        margin-bottom: 40px;
        text-transform: uppercase;
    }

    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .custom-table th {
        color: #444;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 2px;
        padding: 15px;
        border-bottom: 1px solid var(--border);
    }

    .custom-table td {
        background: #0d0d0d;
        padding: 20px 15px;
        vertical-align: middle;
        border-top: 1px solid rgba(255,255,255,0.02);
    }

    .order-ref { color: var(--gold); font-weight: bold; font-family: 'Cinzel', serif; }
    
    .status-pill {
        padding: 5px 12px;
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 1px solid;
        font-weight: bold;
    }
    .st-pending { color: #ffc107; border-color: rgba(255,193,7,0.3); }
    .st-accepted { color: #28a745; border-color: rgba(40,167,69,0.3); }
    .st-canceled { color: #dc3545; border-color: rgba(220,53,69,0.3); }

    .btn-analyze {
        border: 1px solid #333;
        color: #888;
        padding: 8px 18px;
        text-decoration: none;
        font-size: 0.65rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        transition: 0.3s;
    }
    .btn-analyze:hover {
        border-color: var(--gold);
        color: var(--gold);
        background: rgba(212, 175, 55, 0.05);
    }
</style>

<div class="admin-viewport">
    <div class="container">
        
        <?php if (isset($_GET['success'])): ?>
            <div class="status-alert alert-success">
                <i class="bi bi-shield-check"></i> Manifest State Updated Successfully
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="status-alert alert-deleted">
                <i class="bi bi-exclamation-octagon"></i> Record Purged From Master Archive
            </div>
        <?php endif; ?>

        <div class="archive-card">
            <h2 class="admin-title">Master Archive: Orders</h2>

            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Collector</th>
                            <th>Timestamp</th>
                            <th>Valuation</th>
                            <th>Status</th>
                            <th class="text-end">Operation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($all_orders as $order): 
                            $status = strtolower($order['status'] ?? 'pending');
                        ?>
                        <tr>
                            <td>
                                <span class="order-ref">#BZ-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></span>
                            </td>
                            <td>
                                <div style="line-height: 1.2;">
                                    <span style="font-size: 0.9rem;"><?= htmlspecialchars($order['user_name']); ?></span><br>
                                    <small style="color: #444; font-size: 0.7rem;"><?= htmlspecialchars($order['user_email']); ?></small>
                                </div>
                            </td>
                            <td>
                                <span style="font-size: 0.8rem; color: #666;">
                                    <?= date('d M Y', strtotime($order['created_at'])); ?>
                                </span>
                            </td>
                            <td>
                                <span style="font-family: 'Cinzel'; font-weight: bold;">
                                    <?= number_format($order['total_price'], 0); ?> 
                                    <small style="color: var(--gold); font-size: 0.6rem;">EGP</small>
                                </span>
                            </td>
                            <td>
                                <span class="status-pill st-<?= $status ?>">
                                    <?= $status ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="order_details.php?id=<?= $order['id']; ?>" class="btn-analyze">
                                    Analyze
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($all_orders)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted" style="letter-spacing: 2px;">
                                ARCHIVE_EMPTY: NO TELEMETRY DATA
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>