<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require_login();

$message = $_GET['message'] ?? '';
$user_id = (int)$_SESSION['user_id'];
$admin   = is_admin() ? 1 : 0;

$stmt = mysqli_prepare($conn,
    "SELECT l.id, l.log_date, l.note,
            h.name AS habit_name, c.name AS category_name, u.fullname AS owner_name
     FROM habit_logs l
     INNER JOIN habits h ON l.habit_id = h.id
     INNER JOIN users u ON h.user_id = u.id
     LEFT JOIN categories c ON h.category_id = c.id
     WHERE (h.user_id = ? OR ? = 1)
     ORDER BY l.log_date DESC, l.id DESC
     LIMIT 200");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $admin);
mysqli_stmt_execute($stmt);
$logs = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Log History</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__ . '/../nav.php'; ?>

<h1>Habit Log History</h1>

<?php if ($message): ?>
    <p class="flash"><?= e($message) ?></p>
<?php endif; ?>

<?php if (!$logs): ?>
    <p>No habit logs found. <a href="habits.php">Go to My Habits</a></p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>Date</th>
            <th>Habit</th>
            <th>Category</th>
            <?php if ($admin): ?><th>Owner</th><?php endif; ?>
            <th>Note</th>
            <th>Action</th>
        </tr>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= e($log['log_date']) ?></td>
                <td><?= e($log['habit_name']) ?></td>
                <td><?= e($log['category_name'] ?? 'Uncategorized') ?></td>
                <?php if ($admin): ?><td><?= e($log['owner_name']) ?></td><?php endif; ?>
                <td><?= e($log['note'] ?? '') ?></td>
                <td>
                    <form action="habit_log_delete.php" method="POST" style="display:inline;"
                          onsubmit="return confirm('Remove this log entry?');">
                        <input type="hidden" name="id" value="<?= (int)$log['id'] ?>">
                        <button type="submit">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>