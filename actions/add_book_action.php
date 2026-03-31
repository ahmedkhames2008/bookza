<?php
include("../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $published_year = $_POST['published_year'];
    $pages = $_POST['pages'];

    $image = $_FILES['cover'];
    $image_name = time() . '_' . $image['name'];
    $target_dir = "../assets/img/covers/";
    $target_path = $target_dir . $image_name;

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (!empty($image['tmp_name']) && move_uploaded_file($image['tmp_name'], $target_path)) {
        try {
            $sql = "INSERT INTO books (title, author, description, price, image, category_id, published_year, pages) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $title,
                $author,
                $description,
                $price,
                $image_name,
                $category_id,
                $published_year,
                $pages
            ]);

            header("Location: ../admin/books_gallary.php?success=1");
            exit();

        } catch (PDOException $e) {
            header("Location: ../admin/add_book.php?error=db");
            exit();
        }
    } else {
        header("Location: ../admin/add_book.php?error=upload");
        exit();
    }
} else {
    header("Location: ../admin/add_book.php");
    exit();
}