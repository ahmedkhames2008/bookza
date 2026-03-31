<?php
session_start();
include("../includes/db.php");

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    try {
        $conn->beginTransaction();

        $stmt1 = $conn->prepare("DELETE FROM wishlist WHERE book_id = ?");
        $stmt1->execute([$book_id]);

       
        $stmt2 = $conn->prepare("DELETE FROM order_items WHERE book_id = ?");
        $stmt2->execute([$book_id]);

        

        $stmt4 = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt4->execute([$book_id]);

        $conn->commit();
        
        header("Location: ../admin/books_gallary.php?success=Artifact obliterated from all records");
        exit();

    } catch (Exception $e) {
        if ($conn->inTransaction()) { $conn->rollBack(); }
        header("Location: ../pages/admin_books.php?error=" . urlencode("Critical Error: " . $e->getMessage()));
        exit();
    }
} else {
    header("Location: ../pages/admin_books.php");
    exit();
}