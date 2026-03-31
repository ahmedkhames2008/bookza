<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id']) || !isset($_GET['book_id'])){
    header("Location: /pages/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['book_id'];

$check = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?");
$check->execute([$user_id, $book_id]);

if($check->fetch()){
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$user_id, $book_id]);
    header("Location: /pages/collection.php");
} else {
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, book_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $book_id]);
    header("Location: /pages/collection.php");
}