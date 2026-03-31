<?php

function getBooks($conn){

    $stmt = $conn->prepare("SELECT * FROM books");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

?>