<?php
session_start();
// تفعيل الأخطاء للمساعدة في التطوير (اختياري)
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../includes/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['promo_code'])) {
    $code = strtoupper(trim($_POST['promo_code']));
    
    // 1. حساب إجمالي السلة الحالي
    $subtotal = 0;
    if (!empty($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $item) {
            $price = isset($item['price']) ? (float)$item['price'] : 0;
            $qty = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $subtotal += ($price * $qty);
        }
    }

    try {
        // 2. البحث عن الكود (تأكد أن العمود status قيمته 1 في القاعدة)
        $stmt = $conn->prepare("SELECT * FROM promo_codes WHERE code = ? AND status = 1 LIMIT 1");
        $stmt->execute([$code]);
        $promo = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($promo) {
            $today = date('Y-m-d');
            
            // التحقق من الصلاحية
            if ($promo['expiry_date'] !== null && $promo['expiry_date'] < $today) {
                header("Location: ../pages/check_out.php?promo_error=Expired Code");
                exit();
            } 
            // التحقق من عدد مرات الاستخدام
            elseif (isset($promo['used_count']) && $promo['used_count'] >= $promo['usage_limit']) {
                header("Location: ../pages/check_out.php?promo_error=Limit Reached");
                exit();
            } 
            // التحقق من الحد الأدنى للطلب
            elseif ($subtotal < $promo['min_order_value']) {
                header("Location: ../pages/check_out.php?promo_error=Minimum order must be " . $promo['min_order_value'] . " EGP");
                exit();
            } 
            else {
                // 3. حساب قيمة الخصم
                $discount_val = (float)$promo['discount_value'];
                if ($promo['discount_type'] == 'percent') {
                    $discount = ($subtotal * $discount_val / 100);
                } else {
                    $discount = $discount_val;
                }

                // 4. تخزين البيانات في الجلسة (Session)
                $_SESSION['applied_promo_id'] = $promo['id'];
                $_SESSION['promo_discount']   = $discount;
                $_SESSION['promo_code_text']  = $code;

                header("Location: ../pages/check_out.php?promo_success=1");
                exit();
            }
        } else {
            header("Location: ../pages/check_out.php?promo_error=Invalid or Inactive Code");
            exit();
        }
    } catch (Exception $e) {
        header("Location: ../pages/check_out.php?promo_error=System Error");
        exit();
    }
} else {
    header("Location: ../pages/check_out.php");
    exit();
}