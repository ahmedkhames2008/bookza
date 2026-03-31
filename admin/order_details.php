<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id']) || (int)$_SESSION['is_admin'] !== 1) {
    header("Location: ../pages/access_denied.php");
    exit;
}

$order_id = $_GET['id'] ?? null;

if (!$order_id) {
    header("Location: orders.php");
    exit;
}

$query_order = "SELECT orders.*, users.name as user_name, users.email as user_email 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                WHERE orders.id = ?";
$stmt_order = $conn->prepare($query_order);
$stmt_order->execute([$order_id]);
$order = $stmt_order->fetch();

if (!$order) {
    die("Order not found in the archives.");
}

if (isset($_POST['update_status'])) {
    $new_status = $_POST['order_status'];
    
    $conn->beginTransaction();

    try {
        $update_stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $update_stmt->execute([$new_status, $order_id]);

        if ($new_status === 'accepted') {
            $items_query = $conn->prepare("
                SELECT oi.price, oi.quantity, b.seller_id 
                FROM order_items oi 
                JOIN books b ON oi.book_id = b.id 
                WHERE oi.order_id = ?
            ");
            $items_query->execute([$order_id]);
            $order_items = $items_query->fetchAll();

            foreach ($order_items as $item) {
                if (!empty($item['seller_id'])) {
                    $profit = $item['price'] * $item['quantity'];
                    
                    $wallet_stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
                    $wallet_stmt->execute([$profit, $item['seller_id']]);
                }
            }
        }

        $conn->commit(); 

        if (!empty($order['user_email'])) {
            try {
                require_once("../includes/send_email.php"); 
                sendOrderStatusUpdate($order['user_email'], $order_id, $new_status);
            } catch (Exception $e) {
            }
        }

        header("Location: ../admin/order_details.php?id=".$order_id ."&success=1");
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        die("Critical Error during status update: " . $e->getMessage());
    }
}

if (isset($_POST['delete_order'])) {
    $conn->beginTransaction();
    $conn->prepare("DELETE FROM order_items WHERE order_id = ?")->execute([$order_id]);
    $conn->prepare("DELETE FROM orders WHERE id = ?")->execute([$order_id]);
    $conn->commit();
    header("Location: orders.php?deleted=1");
    exit;
}

$query_items = "SELECT order_items.*, books.title, books.image 
                FROM order_items 
                JOIN books ON order_items.book_id = books.id 
                WHERE order_items.order_id = ?";
$stmt_items = $conn->prepare($query_items);
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();

$current_status = strtolower($order['status'] ?? 'pending');
include("./includes/header.php");
?>

<style>
    :root { 
        --gold: #d4af37; 
        --status-green: #28a745;
        --status-yellow: #ffc107;
        --status-red: #dc3545;
    }
    .details-viewport { background: #050505; min-height: 100vh; padding: 60px 0; color: #fff; }
    .details-card { background: #0a0a0a; border: 1px solid rgba(212, 175, 55, 0.1); padding: clamp(20px, 5vw, 50px); }
    .header-flex { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(212, 175, 55, 0.1); padding-bottom: 30px; margin-bottom: 40px; }
    .order-title { font-family: 'Cinzel', serif; color: #fff; letter-spacing: 3px; margin: 0; font-size: 1.5rem; }
    .status-panel { background: #000; padding: 25px; border: 1px solid #1a1a1a; margin-bottom: 40px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; }
    .status-select { background: #0a0a0a; color: #fff; border: 1px solid rgba(212, 175, 55, 0.3); padding: 10px 15px; font-family: 'Cinzel', serif; font-size: 0.8rem; min-width: 200px; outline: none; }
    .btn-update { background: var(--gold); color: #000; border: none; padding: 11px 30px; font-family: 'Cinzel', serif; font-weight: bold; cursor: pointer; transition: 0.3s; letter-spacing: 1px; }
    .status-badge { padding: 8px 25px; font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; border: 1px solid; font-weight: bold; }
    .status-pending { color: var(--status-yellow); border-color: var(--status-yellow); background: rgba(255, 193, 7, 0.05); }
    .status-accepted { color: var(--status-green); border-color: var(--status-green); background: rgba(40, 167, 69, 0.05); }
    .status-canceled { color: var(--status-red); border-color: var(--status-red); background: rgba(220, 53, 69, 0.05); }
    .info-section { margin-bottom: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
    .info-block h5 { font-family: 'Cinzel', serif; font-size: 0.75rem; color: var(--gold); letter-spacing: 2px; margin-bottom: 15px; opacity: 0.8; }
    .info-block p { font-size: 0.9rem; margin-bottom: 5px; color: #ccc; }
    .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .items-table th { font-family: 'Cinzel', serif; color: #555; text-align: left; padding: 15px; border-bottom: 1px solid rgba(212, 175, 55, 0.1); font-size: 0.65rem; }
    .items-table td { padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,0.02); vertical-align: middle; }
    .book-thumb { width: 50px; height: 70px; object-fit: cover; border: 1px solid rgba(212, 175, 55, 0.1); margin-right: 15px; }
    .grand-total-text { font-family: 'Cinzel', serif; font-size: 1.4rem; color: var(--gold); }
    .btn-delete { background: transparent; color: var(--status-red); border: 1px solid var(--status-red); padding: 10px 25px; font-family: 'Cinzel', serif; font-size: 0.7rem; cursor: pointer; transition: 0.3s; }
</style>

<div class="details-viewport">
    <div class="container">
        <a href="orders.php" class="text-decoration-none d-inline-block mb-4" style="color: var(--gold); font-size: 0.8rem;">
            <i class="bi bi-arrow-left"></i> RETURN TO LOGS
        </a>
        
        <div class="details-card">
            <div class="header-flex">
                <div>
                    <h2 class="order-title">MANIFEST #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></h2>
                    <p style="font-size: 0.7rem; color: #555; margin-top: 5px;">TIMESTAMP: <?= date('d M Y | H:i', strtotime($order['created_at'])); ?></p>
                </div>
                <div>
                    <span class="status-badge status-<?= $current_status ?>">
                        <?= strtoupper($current_status) ?>
                    </span>
                </div>
            </div>

            <form method="POST" action="">
                <div class="status-panel">
                    <div class="d-flex align-items-center gap-3">
                        <span style="font-family: 'Cinzel', serif; font-size: 0.65rem; color: #555;">TRANSITION STATE:</span>
                        <select name="order_status" class="status-select">
                            <option value="pending" <?= ($current_status == 'pending') ? 'selected' : '' ?>>PENDING</option>
                            <option value="accepted" <?= ($current_status == 'accepted') ? 'selected' : '' ?>>ACCEPTED</option>
                            <option value="canceled" <?= ($current_status == 'canceled') ? 'selected' : '' ?>>CANCELED</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn-update">UPDATE MANIFEST</button>
                </div>
            </form>

            <div class="info-section">
                <div class="info-block">
                    <h5>COLLECTOR IDENTITY</h5>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['user_name']); ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['user_email']); ?></p>
                </div>
                <div class="info-block">
                    <h5>SHIPPING LOGISTICS</h5>
                    <p><strong>Recipient:</strong> <?= htmlspecialchars($order['recipient_name'] ?? $order['user_name']); ?></p>
                    <p><strong>Contact:</strong> <?= htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
                    <p><strong>Vault Address:</strong> <?= htmlspecialchars($order['address'] ?? 'N/A'); ?></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>MANUSCRIPT</th>
                            <th>VALUATION</th>
                            <th>QTY</th>
                            <th class="text-end">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="../assets/img/covers/<?= $item['image']; ?>" oncontextmenu="return false" draggable="false"  class="book-thumb">
                                    <span><?= strtoupper(htmlspecialchars($item['title'])); ?></span>
                                </div>
                            </td>
                            <td><?= number_format($item['price'], 0); ?> EGP</td>
                            <td><?= $item['quantity']; ?></td>
                            <td class="text-end"><?= number_format($item['price'] * $item['quantity'], 0); ?> EGP</td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="background: rgba(212, 175, 55, 0.02);">
                            <td colspan="3" class="text-end py-4" style="font-family: 'Cinzel', serif; font-size: 0.8rem; color: #555;">TOTAL OFFERING:</td>
                            <td class="text-end py-4">
                                <span class="grand-total-text"><?= number_format($order['total_price'], 0); ?></span> 
                                <small style="color: var(--gold);">EGP</small>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-5 pt-4 border-top border-secondary text-end">
                <form method="POST" action="" onsubmit="return confirm('WARNING: THIS ACTION WILL PERMANENTLY ERASE THIS LOG. PROCEED?');">
                    <button type="submit" name="delete_order" class="btn-delete">PURGE FROM ARCHIVE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>