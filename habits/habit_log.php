<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: habits.php");
    exit;
}

$habit_id = (int)($_POST['habit_id'] ?? 0);
$note     = substr(trim($_POST['note'] ?? ''), 0, 255);
$user_id  = (int)$_SESSION['user_id'];
$admin    = is_admin() ? 1 : 0;
$today    = date('Y-m-d');

$stmt = mysqli_prepare($conn, "SELECT id FROM habits WHERE id = ? AND (user_id = ? OR ? = 1)");
mysqli_stmt_bind_param($stmt, "iii", $habit_id, $user_id, $admin);
mysqli_stmt_execute($stmt);
$owned = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$owned) {
    http_response_code(403);
    exit("Habit not found or access denied. <a href='habits.php'>Back to Habits</a>");
}

try {
    $stmt = mysqli_prepare($conn, "INSERT INTO habit_logs (habit_id, log_date, note) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iss", $habit_id, $today, $note);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $msg = "Habit logged successfully.";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        $msg = "Habit already logged for today.";
    } else {
        throw $e;
    }
}

header("Location: habits.php?message=" . urlencode($msg));
exit;