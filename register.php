<?php
require 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    header("Location: register.html");
    exit;
}

$fullname = trim ($_POST['fullname']?? '');
$email = trim($_POST['email']?? '');
$phone = trim($_POST['phone']?? '');
$password = $_POST['password']?? '';

if ($fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || strlen($password) < 8) {
    exit( "Please fill in all fields correctly. <>a href='register.html'>Go back</a>");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
if($stmt->fetch()){
    exit("Email already registered. <a href='register.html'>Go back</a>");
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)");
$stmt->execute([$fullname, $email, $phone, $hash]);

header("Location:index.php?message=" .urlencode ("Registration Succesful. Please Log in"));
exit;