<?php
include("../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cat_name = isset($_POST['cat_name']) ? trim($_POST['cat_name']) : '';

    if (empty($cat_name)) {
        header("Location: ../admin/categories.php?error=empty");
        exit();
    }

    try {
        $check = $conn->prepare("SELECT name FROM categories WHERE name = ?");
        $check->execute([$cat_name]);

        if ($check->rowCount() > 0) {
            header("Location: ../admin/categories.php?error=exists");
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        if ($stmt->execute([$cat_name])) {
            header("Location: ../admin/categories.php?success=1");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: ../admin/categories.php?error=db");
        exit();
    }
} else {
    header("Location: ../admin/categories.php");
    exit();
}