<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: habit_logs.php");
    exit;
}

$log_id  = (int)($_POST['id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];
$admin   = is_admin() ? 1 : 0;

$stmt = mysqli_prepare($conn,
    "DELETE l FROM habit_logs l
     INNER JOIN habits h ON l.habit_id = h.id
     WHERE l.id = ? AND (h.user_id = ? OR ? = 1)");
mysqli_stmt_bind_param($stmt, "iii", $log_id, $user_id, $admin);
mysqli_stmt_execute($stmt);
$deleted = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

$msg = $deleted > 0 ? "Log entry removed." : "Nothing removed: that entry isn't yours or doesn't exist.";
header("Location: habit_logs.php?message=" . urlencode($msg));
exit;