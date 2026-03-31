<?php
include("../includes/db.php");
session_start();

if (!isset($_SESSION['user_id']) || (int)$_SESSION['is_admin'] !== 1) {
    header("Location: ../pages/access_denied.php");
    exit;
}

if (isset($_GET['id'])) {
    $cat_id = $_GET['id'];

    try {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $result = $stmt->execute([$cat_id]);

        if ($result) {
            header("Location: ../admin/categories.php?success=1");
            exit;
        } else {
            header("Location: categories.php?error=1");
            exit;
        }
    } catch (PDOException $e) {
      
        header("Location: categories.php?error=linked_data");
        exit;
    }
} else {
    header("Location: categories.php");
    exit;
}