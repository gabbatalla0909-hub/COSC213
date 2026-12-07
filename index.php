<?php

session_start();
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, fullname, password_hash, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role']     = $user['role'];
        header("Location: index.php");
        exit;
    }
    $error = "Invalid email or password.";
}

$message = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Habit Tracker</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php __DIR__ . '/../nav.php'?>;

<?php if ($message): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<?php if (is_logged_in()): ?>
    <h1>Welcome, <?= e($_SESSION['fullname']) ?>!</h1>
    <p>Your habits will show up here.</p>
<?php else: ?>
    <h1>Log in</h1>
    <?php if ($error): ?>
        <p style="color:red;"><?= e($error) ?></p>
    <?php endif; ?>
    <form action="index.php" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <br>
        <button type="submit">Log in</button>
    </form>
    <p>No account? <a href="register.php">Register</a></p>
<?php endif; ?>
</body>
</html>