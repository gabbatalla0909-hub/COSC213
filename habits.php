<?php

require 'auth.php';
require 'db.php';

require_login();

$message = $_GET['message'] ?? '';

$sql = "SELECT h.id, h.name, h.target_per_week, h.created_at, c.name AS category_name, u.fullname AS owner_name
        FROM habits h
        INNER JOIN user u ON h.user_id = u.id
        LEFT JOIN categories c ON h.category_id = c.id";

if (is_admin()) {
    $sql .= " ORDER BY h.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
} else {
    $sql .= " WHERE h.user_id = ? ORDER BY h.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$habits = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Habit Tracker</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <?php include 'nav.php'; ?>

    <h1><?= is_admin() ? 'All Habits' : 'Habit Tracker' ?></h1>

    <?php if ($message): ?>
        <p><?= e($message) ?></p>
    <?php endif; ?>

    <p><a href="habit_add.php">Add New Habit</a></p>

    <?php if (!$habits): ?>
        <p>No habits found.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Habit</th>
                <th>Category</th>
                <th>Target / week</th>
                <?php if (is_admin()): ?>
                    <th>Owner</th><?php endif; ?>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($habits as $h): ?>
                <tr>
                    <td><?= e($h['name']) ?></td>
                    <td><?= e($h['category_name'] ?? 'Uncategorized') ?></td>
                    <td><?= e($h['target_per_week']) ?></td>
                    <?php if (is_admin()): ?>
                        <td><?= e($h['owner_name']) ?></td><?php endif; ?>
                    <td><?= e(substr($h['created_at'], 0, 10)) ?></td>
                    <td>
                        <a href="habit_edit.php?id=<?= (int) $h['id'] ?>">Edit</a>
                        <form action="habit_delete.php" method="POST" style="display:inline;"
                            onsubmit="return confirm('Delete this habit and all its logs?');">
                            <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>

</html>