<?php
include("../includes/db.php");
include("../includes/send_email.php");

if(isset($_POST['name'], $_POST['email'], $_POST['password'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        header("Location: ../pages/register.php?error=Email already exists");
        exit();
    }

    $code = rand(100000,999999);

    $sql = "INSERT INTO users (name,email,password,verification_code) VALUES (?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name,$email,$password,$code]);

    sendVerificationEmail($email,$code);

    header("Location: ../pages/verify.php?email=".$email);
    exit();
} else {
    header("Location: ../pages/register.php?error=Please fill all fields");
    exit();
}