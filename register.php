<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/db.php';

$errors = [];
$fullname = $email = $phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullname === '') {
        $errors[] = "Name is required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "That email is already registered.";
        }
        mysqli_stmt_close($stmt);
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, email, phone, password_hash) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $phone, $hash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: /index.php?message=" . urlencode("Registration successful. Please log in."));
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<h1>Register</h1>

<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>

<form action="/register.php" method="POST">
    <label for="fullname">Your name</label>
    <input type="text" id="fullname" name="fullname" value="<?= e($fullname) ?>" required>
    <br>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
    <br>
    <label for="phone">Phone (optional)</label>
    <input type="text" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="250-555-0123">
    <br>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>
    <br>
    <button type="submit">Create account</button>
</form>
</body>
</html>