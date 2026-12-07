<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require __DIR__ . '/../upload.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: habits.php");
    exit;
}

$habit_id = (int)($_POST['id'] ?? 0);
$user_id  = (int)$_SESSION['user_id'];   // from the session, never from the form
$admin    = is_admin() ? 1 : 0;

// Grab the photo path first (ownership-checked) so the file can be removed too.
$stmt = mysqli_prepare($conn, "SELECT photo_path FROM habits WHERE id = ? AND (user_id = ? OR ? = 1)");
mysqli_stmt_bind_param($stmt, "iii", $habit_id, $user_id, $admin);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($conn, "DELETE FROM habits WHERE id = ? AND (user_id = ? OR ? = 1)");
mysqli_stmt_bind_param($stmt, "iii", $habit_id, $user_id, $admin);
mysqli_stmt_execute($stmt);
$deleted = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($deleted > 0 && $row) {
    delete_photo($row['photo_path']);
}

$msg = $deleted > 0 ? "Habit deleted." : "No habit deleted.";
header("Location: habits.php?message=" . urlencode($msg));
exit;