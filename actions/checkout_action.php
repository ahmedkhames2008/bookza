<?php
session_start();
include("../includes/db.php");
include("../includes/send_email.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_SESSION['cart'])) {
    try {
        $conn->beginTransaction();

        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            throw new Exception("Please login first.");
        }

        $recipient_name = $_POST['recipient_name'];
        $phone          = $_POST['phone'];
        $city           = $_POST['city']; 
        $address        = $_POST['address'];
        $payment_method = $_POST['payment_method'] ?? 'cod'; 

        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $discount_amount = $_SESSION['promo_discount'] ?? 0;
        $applied_promo_id = $_SESSION['applied_promo_id'] ?? null;

        $grand_total = $subtotal - $discount_amount;
        if ($grand_total < 0) $grand_total = 0;

        $user_stmt = $conn->prepare("SELECT email, wallet_balance FROM users WHERE id = ?");
        $user_stmt->execute([$user_id]);
        $user_data = $user_stmt->fetch();
        
        if (!$user_data) {
            throw new Exception("User record not found.");
        }

        $actual_email = $user_data['email'];
        $current_wallet_balance = $user_data['wallet_balance'];

        if ($payment_method === 'wallet') {
            if ($current_wallet_balance < $grand_total) {
                throw new Exception("Insufficient wallet balance.");
            }
            
            $new_balance = $current_wallet_balance - $grand_total;
            $update_wallet = $conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
            $update_wallet->execute([$new_balance, $user_id]);
        }

        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, recipient_name, phone, city, address, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $payment_status = ($payment_method === 'wallet') ? 'Paid' : 'Pending';
        
        $stmt->execute([$user_id, $grand_total, $recipient_name, $phone, $city, $address, $payment_status]);
        $order_id = $conn->lastInsertId();

        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $book_id => $item) {
            $stmt_item->execute([$order_id, $book_id, $item['quantity'], $item['price']]);
        }

        if ($applied_promo_id) {
            $update_promo = $conn->prepare("UPDATE promo_codes SET used_count = used_count + 1 WHERE id = ?");
            $update_promo->execute([$applied_promo_id]);
        }

        sendOrderEmail($actual_email, $order_id, $_SESSION['cart'], $grand_total);

        $conn->commit();
        
        unset($_SESSION['cart']);
        unset($_SESSION['applied_promo_id']);
        unset($_SESSION['promo_discount']);
        unset($_SESSION['promo_code_text']);
        
        header("Location: ../pages/order_success.php?id=". $order_id);
        exit();

    } catch (Exception $e) {
        if ($conn->inTransaction()) { $conn->rollBack(); }
        header("Location: ../pages/check_out.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}