<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/db.php';

$error = '';

// ---------- Login handling ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, fullname, password_hash, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role']     = $user['role'];
        header("Location: /index.php");
        exit;
    }
    $error = "Invalid email or password.";
}

$message = $_GET['message'] ?? '';

// ---------- Dashboard data (only when logged in) ----------
$summary = $top_habits = $by_category = [];

if (is_logged_in()) {
    $user_id    = (int)$_SESSION['user_id'];
    $week_start = date('Y-m-d', strtotime('monday this week'));

    // 1) Overall totals: aggregate functions over the whole result (COUNT, SUM)
    $stmt = mysqli_prepare($conn,
        "SELECT COUNT(DISTINCT h.id) AS total_habits,
                COUNT(l.id) AS total_checkins,
                COALESCE(SUM(l.log_date >= ?), 0) AS week_checkins
         FROM habits h
         LEFT JOIN habit_logs l ON l.habit_id = h.id
         WHERE h.user_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $week_start, $user_id);
    mysqli_stmt_execute($stmt);
    $summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    // 2) Top habits this week: COUNT() with GROUP BY habit (leaderboard)
    $stmt = mysqli_prepare($conn,
        "SELECT h.name, h.target_per_week, COUNT(l.id) AS done
         FROM habits h
         LEFT JOIN habit_logs l ON l.habit_id = h.id AND l.log_date >= ?
         WHERE h.user_id = ?
         GROUP BY h.id, h.name, h.target_per_week
         ORDER BY done DESC, h.name ASC
         LIMIT 5");
    mysqli_stmt_bind_param($stmt, "si", $week_start, $user_id);
    mysqli_stmt_execute($stmt);
    $top_habits = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    // 3) Per-category summary: COUNT(), MAX() with GROUP BY category
    $stmt = mysqli_prepare($conn,
        "SELECT COALESCE(c.name, 'Uncategorized') AS category,
                COUNT(DISTINCT h.id) AS habit_count,
                COUNT(l.id) AS total_checkins,
                MAX(l.log_date) AS last_done
         FROM habits h
         LEFT JOIN categories c ON h.category_id = c.id
         LEFT JOIN habit_logs l ON l.habit_id = h.id
         WHERE h.user_id = ?
         GROUP BY c.id, c.name
         ORDER BY total_checkins DESC, category ASC");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $by_category = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Habit Tracker</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<?php if ($message): ?>
    <p class="flash"><?= e($message) ?></p>
<?php endif; ?>

<?php if (is_logged_in()): ?>
    <h1>Welcome, <?= e($_SESSION['fullname']) ?>!</h1>

    <?php if ((int)$summary['total_habits'] === 0): ?>
        <p>You haven't added any habits yet. <a href="/habits/habit_add.php">Add your first habit</a> to see your dashboard.</p>
    <?php else: ?>
        <h2>Your Summary</h2>
        <ul>
            <li>Habits tracked: <strong><?= (int)$summary['total_habits'] ?></strong></li>
            <li>Total check-ins: <strong><?= (int)$summary['total_checkins'] ?></strong></li>
            <li>Check-ins this week: <strong><?= (int)$summary['week_checkins'] ?></strong></li>
        </ul>

        <h2>This Week's Leaderboard</h2>
        <table border="1" cellpadding="6">
            <tr><th>Habit</th><th>Done this week</th><th>Progress</th></tr>
            <?php foreach ($top_habits as $t): ?>
                <tr>
                    <td><?= e($t['name']) ?></td>
                    <td><?= (int)$t['done'] ?> / <?= (int)$t['target_per_week'] ?></td>
                    <td><progress value="<?= min((int)$t['done'], (int)$t['target_per_week']) ?>"
                                  max="<?= (int)$t['target_per_week'] ?>"></progress></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h2>By Category</h2>
        <table border="1" cellpadding="6">
            <tr><th>Category</th><th>Habits</th><th>Total check-ins</th><th>Last done</th></tr>
            <?php foreach ($by_category as $c): ?>
                <tr>
                    <td><?= e($c['category']) ?></td>
                    <td><?= (int)$c['habit_count'] ?></td>
                    <td><?= (int)$c['total_checkins'] ?></td>
                    <td><?= e($c['last_done'] ?? 'Never') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p><a href="/habits/habits.php">Go to your habits</a></p>
<?php else: ?>
    <h1>Log in</h1>
    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>
    <form action="/index.php" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <br>
        <button type="submit">Log in</button>
    </form>
    <p>No account? <a href="/register.php">Register</a></p>
<?php endif; ?>
</body>
</html>