<?php

session_start();
require 'db.php';

$error = $_GET['error'] ?? '';

if($_SERVER['REQUEST_METHOD']== 'POST'){
    $email = trim($_POST['email']?? '');
    $password = $_POST['password']?? '';

    $stmt = $pdo->prepare("SELECT id, fullanem, password_hash FROM users WHERE email = ?");
    $stmt ->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password_hash'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid email or password.";

    }
}

$message = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php if($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if(isset($_SERVER['user_id'])): ?>
        <p>Welcome, <?= htmlspecialchars($_SERVER['fullname']) ?>!</p>
    <?php else: ?>
        <h1>Login</h1>
        <?php if($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST" action="index.php">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.html">Register here</a></p>
    <?php endif; ?>
</body>
</html>