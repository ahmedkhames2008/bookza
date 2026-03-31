<?php 
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    header("Location: ../pages/access_denied.php");
    exit;
}

include("./includes/header.php");


$rev_stmt = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status = 'accepted'");
$revenue = $rev_stmt->fetch()['total'] ?? 0;

$books_stmt = $conn->query("SELECT COUNT(*) as total FROM books");
$total_books = $books_stmt->fetch()['total'];

$orders_stmt = $conn->query("SELECT COUNT(*) as total FROM orders");
$total_orders = $orders_stmt->fetch()['total'];

$users_stmt = $conn->query("SELECT COUNT(*) as total FROM users");
$total_users = $users_stmt->fetch()['total'];

$recent_orders = $conn->query("SELECT orders.*, users.name as user_name 
                               FROM orders 
                               JOIN users ON orders.user_id = users.id 
                               ORDER BY orders.id DESC LIMIT 5")->fetchAll();


?>

<style>
    :root { 
        --gold: #d4af37; 
        --dark-bg: #050505; 
        --card-bg: #0a0a0a;
        --status-green: #28a745;
        --status-yellow: #ffc107;
        --status-red: #dc3545;
    }
    
    .admin-layout { display: flex; min-height: 100vh; background: var(--dark-bg); color: #fff; }
    .main-viewport { flex: 1; padding: clamp(15px, 4vw, 40px); width: 100%; overflow-x: hidden; }
    
    .page-header { 
        border-bottom: 1px solid rgba(212, 175, 55, 0.1); 
        padding-bottom: 25px; 
        margin-bottom: 40px; 
        display: flex; 
        flex-direction: column; 
        gap: 15px; 
    }
    
    @media (min-width: 768px) { 
        .page-header { flex-direction: row; justify-content: space-between; align-items: center; } 
    }
    
    .page-header h1 { font-family: 'Cinzel', serif; font-size: clamp(1.4rem, 3vw, 1.8rem); letter-spacing: 4px; margin: 0; }
    
    .stat-box { 
        background: var(--card-bg); 
        border: 1px solid rgba(212, 175, 55, 0.2); 
        padding: 30px 20px; 
        text-align: center; 
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
        height: 100%; 
        position: relative;
    }
    
    .stat-box:hover { background: #111; border-color: var(--gold); transform: translateY(-5px); }
    .stat-box i { color: var(--gold); font-size: 1.8rem; margin-bottom: 15px; display: block; }
    .stat-box .title { color: #888; text-transform: uppercase; letter-spacing: 2px; font-size: 0.6rem; margin-bottom: 10px; display: block; }
    .stat-box .number { font-family: 'Cinzel', serif; font-size: 1.5rem; font-weight: 700; color: #fff; }
    
    .table-section { 
        background: var(--card-bg); 
        border: 1px solid rgba(255, 255, 255, 0.05); 
        padding: clamp(15px, 3vw, 30px); 
        margin-top: 30px; 
    }
    
    .table-section h2 { font-family: 'Cinzel', serif; font-size: 0.9rem; letter-spacing: 2px; color: var(--gold); }
    
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; min-width: 600px; }
    .custom-table th { 
        color: #555; text-transform: uppercase; font-size: 0.65rem; 
        padding: 15px; letter-spacing: 1px; border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }
    
    .custom-table tbody tr { background: rgba(255, 255, 255, 0.02); transition: 0.3s; }
    .custom-table tbody tr:hover { background: rgba(212, 175, 55, 0.05); }
    .custom-table td { padding: 18px 15px; font-size: 0.8rem; border: none; vertical-align: middle; }


    .status-pill { 
        padding: 6px 14px; 
        font-size: 0.55rem; 
        font-weight: 800; 
        text-transform: uppercase; 
        letter-spacing: 1px;
        display: inline-block;
        min-width: 90px;
        text-align: center;
    }

    .status-accepted { 
        background: rgba(40, 167, 69, 0.1); 
        color: var(--status-green); 
        border: 1px solid var(--status-green); 
    }

    .status-pending { 
        background: rgba(255, 193, 7, 0.1); 
        color: var(--status-yellow); 
        border: 1px solid var(--status-yellow); 
    }

    .status-canceled { 
        background: rgba(220, 53, 69, 0.1); 
        color: var(--status-red); 
        border: 1px solid var(--status-red); 
    }

    .view-all-btn {
        color: var(--gold); font-size: 0.65rem; text-decoration: none; 
        letter-spacing: 1px; border: 1px solid rgba(212, 175, 55, 0.3);
        padding: 8px 15px; transition: 0.3s;
    }
    .view-all-btn:hover { background: var(--gold); color: #000; }
</style>

<div class="admin-layout">
    <div class="main-viewport">
        <div class="page-header">
            <h1>OVERVIEW</h1>
            <div class="system-status">
                <span style="color: var(--gold); font-size: 0.7rem; letter-spacing: 2px;">
                    <i class="bi bi-shield-lock"></i> SECURED_ACCESS
                </span>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-6 col-lg-3">
                <div class="stat-box">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span class="title">Net Revenue</span>
                    <span class="number"><?= number_format($revenue, 0) ?> <small>EGP</small></span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-box">
                    <i class="bi bi-book"></i>
                    <span class="title">Inventory</span>
                    <span class="number"><?= $total_books ?></span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-box">
                    <i class="bi bi-cart-check"></i>
                    <span class="title">Total Orders</span>
                    <span class="number"><?= $total_orders ?></span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-box">
                    <i class="bi bi-people"></i>
                    <span class="title">Total Users</span>
                    <span class="number"><?= $total_users ?></span>
                </div>
            </div>
        </div>

        <div class="table-section">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0">RECENT ACTIVITY</h2>
                <a href="orders.php" class="view-all-btn">VIEW ALL</a>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Identity</th>
                            <th>Valuation</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_orders as $order): 
                            $st = strtolower($order['status']);
                            $pill_class = "status-$st";
                        ?>
                        <tr>
                            <td style="color: var(--gold); font-weight: bold;">#BZ-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td class="text-white-50"><?= strtoupper(htmlspecialchars($order['user_name'])); ?></td>
                            <td><?= number_format($order['total_price'], 0); ?> <small>EGP</small></td>
                            <td><span class="status-pill <?= $pill_class ?>"><?= $st ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($recent_orders)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-secondary">NO TELEMETRY FOUND</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>
