<?php
session_start();

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    if (isset($_SESSION['cart'][$book_id])) {
        unset($_SESSION['cart'][$book_id]);
    }

    header("Location: ../pages/cart.php?success=removed");
    exit();
} else {
    header("Location: ../pages/cart.php");
    exit();
}