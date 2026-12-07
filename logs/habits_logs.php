<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require_login();

$message = $_GET['message'] ?? '';
$user_id = (int) $_SESSION['user_id'];
$admin = is_admin() ? 1 : 0;

$stmt = mysqli_prepare(
    $conn,
    "SELECT l.id, l.log_date, l.note, h.name, AS habit_name, u.fullname AS owner_name
     FROM habit_logs l
     INNER JOIN habits h ON l.habit_id = h.id
     INNER JOIN users u ON h.user_id = u.id
     WHERE (h.user_id = ? OR ? = 1)
     ORDER BY l.log_date DESC, l.id DESC
     LIMIT 200"
);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $admin);
mysqli_stmt_execute($stmt);
$logs = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Logs History</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>  
<?php __DIR__.'/../nav.php'?>

<h1>Habit Logs History</h1>

<?php if ($message): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<?php if(!$logs):?>
    <p>No habit logs found.<a href="/habits/habits.php">My Habits</a></p>
<?php endif; ?>


</body>

</html>