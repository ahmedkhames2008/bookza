<?php
include("../includes/db.php");
include("../includes/send_email.php");

session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 1){
    die("Unauthorized Access");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = strtoupper(trim($_POST['code']));
    $type = $_POST['discount_type'];
    $value = $_POST['discount_value'];
    $min_val = $_POST['min_order_value'];
    $limit = $_POST['usage_limit'];
    $expiry = $_POST['expiry_date'];

    try {
        $sql = "INSERT INTO promo_codes (code, discount_type, discount_value, min_order_value, usage_limit, expiry_date) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([$code, $type, $value, $min_val, $limit, $expiry]);

        if ($result) {
            $userStmt = $conn->query("SELECT email FROM users WHERE is_admin = 0 ORDER BY RAND() LIMIT 5");
            $luckyUsers = $userStmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($luckyUsers as $user) {
                sendPromoCodeEmail($user['email'], $code, $value, $min_val, $type);
            }

            header("Location: ../admin/manage_promos.php?success=1");
            exit();
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}