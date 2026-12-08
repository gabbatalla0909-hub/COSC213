<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require_login();

$message    = $_GET['message'] ?? '';
$today      = date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week', strtotime($today)));

// ---------- Read the search / filter / sort values from the URL (GET) ----------
$q          = trim($_GET['q'] ?? '');
$category   = $_GET['category'] ?? '';          // '' = all, 'none' = uncategorized, or a category id
$min_target = (int)($_GET['min_target'] ?? 0);  // 0 = no minimum
$sort       = $_GET['sort'] ?? 'newest';

// ORDER BY can't use placeholders, so only allow values from this whitelist.
$sort_options = [
    'newest'   => ['Newest first',        'h.created_at DESC'],
    'oldest'   => ['Oldest first',        'h.created_at ASC'],
    'name'     => ['Name (A-Z)',          'h.name ASC'],
    'target'   => ['Highest weekly target', 'h.target_per_week DESC'],
    'progress' => ['Most done this week', 'week_count DESC'],
];
if (!isset($sort_options[$sort])) {
    $sort = 'newest';
}

// Categories for the filter dropdown
$cat_result = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$categories = mysqli_fetch_all($cat_result, MYSQLI_ASSOC);

// ---------- Build the query ----------
$sql = "SELECT h.id, h.name, h.target_per_week, h.created_at, h.photo_path,
               c.name AS category_name, u.fullname AS owner_name,
               (SELECT COUNT(*) FROM habit_logs l
                 WHERE l.habit_id = h.id AND l.log_date >= ?) AS week_count,
               (SELECT COUNT(*) FROM habit_logs l
                 WHERE l.habit_id = h.id AND l.log_date = ?) AS done_today
        FROM habits h
        INNER JOIN users u ON h.user_id = u.id
        LEFT JOIN categories c ON h.category_id = c.id";

// The two placeholders in the SELECT come first, so their values go first.
$types  = "ss";
$params = [$week_start, $today];
$where  = [];

if (!is_admin()) {
    $where[]  = "h.user_id = ?";
    $types   .= "i";
    $params[] = (int)$_SESSION['user_id'];
}
if ($q !== '') {
    // Escape % and _ so they're searched literally instead of acting as wildcards.
    $where[]  = "h.name LIKE ?";
    $types   .= "s";
    $params[] = '%' . addcslashes($q, '%_\\') . '%';
}
if ($category === 'none') {
    $where[] = "h.category_id IS NULL";
} elseif ($category !== '' && (int)$category > 0) {
    $where[]  = "h.category_id = ?";
    $types   .= "i";
    $params[] = (int)$category;
}
if ($min_target >= 1 && $min_target <= 7) {
    $where[]  = "h.target_per_week >= ?";
    $types   .= "i";
    $params[] = $min_target;
}

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY " . $sort_options[$sort][1] . ", h.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$habits = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

$filters_active = ($q !== '' || $category !== '' || $min_target > 0);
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
<?php include __DIR__ . '/../nav.php'; ?>

<h1><?= is_admin() ? 'All Habits' : 'Habit Tracker' ?></h1>

<?php if ($message): ?>
    <p class="flash"><?= e($message) ?></p>
<?php endif; ?>

<p><a href="habit_add.php">Add New Habit</a></p>

<!-- Search / filter / sort form: uses GET so the settings show up in the URL -->
<form action="habits.php" method="GET" class="filters">
    <div>
        <label for="q">Search</label>
        <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="Habit name">
    </div>
    <div>
        <label for="category">Category</label>
        <select id="category" name="category">
            <option value="">All</option>
            <option value="none" <?= $category === 'none' ? 'selected' : '' ?>>Uncategorized</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= ((string)$c['id'] === (string)$category) ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="min_target">Min target/week</label>
        <input type="number" id="min_target" name="min_target" min="1" max="7"
               value="<?= $min_target > 0 ? e($min_target) : '' ?>">
    </div>
    <div>
        <label for="sort">Sort by</label>
        <select id="sort" name="sort">
            <?php foreach ($sort_options as $key => $opt): ?>
                <option value="<?= e($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= e($opt[0]) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div style="flex:0 0 auto; flex-direction:row; align-items:center; gap:.75rem;">
        <button type="submit">Apply</button>
        <?php if ($filters_active || $sort !== 'newest'): ?>
            <a href="habits.php">Reset</a>
        <?php endif; ?>
    </div>
</form>

<p><?= count($habits) ?> habit<?= count($habits) === 1 ? '' : 's' ?> shown</p>

<?php if (!$habits): ?>
    <p><?= $filters_active ? 'No habits match your filters.' : 'No habits found.' ?></p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>Photo</th>
            <th>Habit</th>
            <th>Category</th>
            <th>This week</th>
            <?php if (is_admin()): ?><th>Owner</th><?php endif; ?>
            <th>Today</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($habits as $h): ?>
            <tr>
                <td>
                    <?php if ($h['photo_path']): ?>
                        <img src="/<?= e($h['photo_path']) ?>" alt="<?= e($h['name']) ?>" width="60">
                    <?php endif; ?>
                </td>
                <td><?= e($h['name']) ?></td>
                <td><?= e($h['category_name'] ?? 'Uncategorized') ?></td>
                <td><?= (int)$h['week_count'] ?> / <?= (int)$h['target_per_week'] ?></td>
                <?php if (is_admin()): ?><td><?= e($h['owner_name']) ?></td><?php endif; ?>
                <td>
                    <?php if ($h['done_today'] > 0): ?>
                        Done &#10003;
                    <?php else: ?>
                        <form action="habit_log.php" method="POST" style="display:inline;">
                            <input type="hidden" name="habit_id" value="<?= (int)$h['id'] ?>">
                            <input type="text" name="note" placeholder="Note (optional)" maxlength="255">
                            <button type="submit">Mark done today</button>
                        </form>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="habit_edit.php?id=<?= (int)$h['id'] ?>">Edit</a>
                    <form action="habit_delete.php" method="POST" style="display:inline;"
                          onsubmit="return confirm('Delete this habit and all its logs?');">
                        <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>