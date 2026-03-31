<?php
session_start();

if (isset($_SESSION['applied_promo_id'])) {
    unset($_SESSION['applied_promo_id']);
}

if (isset($_SESSION['promo_discount'])) {
    unset($_SESSION['promo_discount']);
}

if (isset($_SESSION['promo_code_text'])) {
    unset($_SESSION['promo_code_text']);
}

header("Location: ../pages/check_out.php?promo_removed=1");
exit();