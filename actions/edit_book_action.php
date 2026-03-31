<?php
include("../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $published_year = $_POST['published_year'];
    $pages = $_POST['pages'];

    $image = $_FILES['cover'];
    
    if (!empty($image['name'])) {
        $image_name = time() . '_' . $image['name'];
        $target_path = "../assets/img/covers/" . $image_name;
        move_uploaded_file($image['tmp_name'], $target_path);

        $sql = "UPDATE books SET title=?, author=?, description=?, price=?, image=?, category_id=?, published_year=?, pages=? WHERE id=?";
        $params = [$title, $author, $description, $price, $image_name, $category_id, $published_year, $pages, $id];
    } else {
        $sql = "UPDATE books SET title=?, author=?, description=?, price=?, category_id=?, published_year=?, pages=? WHERE id=?";
        $params = [$title, $author, $description, $price, $category_id, $published_year, $pages, $id];
    }

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        header("Location: ../admin/books_gallary.php?success=updated");
        exit();
    } catch (PDOException $e) {
        header("Location: ../admin/edit_book.php?id=$id&error=db");
        exit();
    }
} else {
    header("Location: ../admin/manage_books.php");
    exit();
}