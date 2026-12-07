<?php

require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';

require_login();

$message = $_GET['message'] ?? '';
$today = date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week', strtotime($today)));

$sql = "SELECT h.id, h.name, h.target_per_week, h.created_at,
               c.name AS category_name, u.fullname AS owner_name,
               (SELECT COUNT(*) FROM habit_logs l
                 WHERE l.habit_id = h.id AND l.log_date >= ?) AS week_count,
               (SELECT COUNT(*) FROM habit_logs l
                 WHERE l.habit_id = h.id AND l.log_date = ?) AS done_today
        FROM habits h
        INNER JOIN users u ON h.user_id = u.id
        LEFT JOIN categories c ON h.category_id = c.id";

if (is_admin()) {
    $sql .= " ORDER BY h.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $week_start, $today);
} else {
    $sql .= " WHERE h.user_id = ? ORDER BY h.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $week_start, $today, $_SESSION['user_id']);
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
    <?php __DIR__ . '/../nav.php'?>;

    <h1><?= is_admin() ? 'All Habits' : 'Habit Tracker' ?></h1>

    <?php if ($message): ?>
        <p><?= e($message) ?></p>
    <?php endif; ?>

    <p><a href="habit_add.php">Add New Habit</a></p>

    <?php if (!$habits): ?>
        <p>No habits found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Habit</th>
                <th>Category</th>
                <th>This week</th>
                <?php if (is_admin()): ?>
                    <th>Owner</th><?php endif; ?>
                <th>Today</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($habits as $h): ?>
                <tr>
                    <td><?= e($h['name']) ?></td>
                    <td><?= e($h['category_name'] ?? 'Uncategorized') ?></td>
                    <td><?= (int) $h['week_count'] ?> / <?= (int) $h['target_per_week'] ?></td>
                    <?php if (is_admin()): ?>
                        <td><?= e($h['owner_name']) ?></td><?php endif; ?>
                    <td>
                        <?php if ($h['done_today'] > 0): ?>
                            Done &#10003;
                        <?php else: ?>
                            <form action="habit_log.php" method="POST" style="display:inline;">
                                <input type="hidden" name="habit_id" value="<?= (int) $h['id'] ?>">
                                <input type="text" name="note" placeholder="Note (optional)" maxlength="255">
                                <button type="submit">Mark done today</button>
                            </form>
                        <?php endif; ?>
                    </td>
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