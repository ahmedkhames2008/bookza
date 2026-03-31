<?php
include("../includes/db.php");

$email = $_POST['email'];
$code = $_POST['code'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND verification_code=?");
$stmt->execute([$email, $code]);

if($stmt->rowCount() > 0){
    $update = $conn->prepare("UPDATE users SET is_verified=1 WHERE email=?");
    $update->execute([$email]);
    header("Location: ../pages/login.php");
}else{
    header("Location: ../pages/verify.php?error=Verification Code Incorrect&email=$email");
    
}