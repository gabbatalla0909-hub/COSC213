<?PHP

require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require_login();

$habit_id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$user_id = (int) ($_SESSION['user_id']);
$admin = is_admin() ? 1 : 0;

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, category_id, name, description, target_per_week
     FROM habits
     WHERE id = ? AND (user_id = ? OR ? = 1)"
);
mysqli_stmt_bind_param($stmt, "iii", $habit_id, $user_id, $admin);
mysqli_stmt_execute($stmt);
$habit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$habit) {
    header("Location: habits.php?message=" . urlencode("Habit not found or access denied."));
    exit;
}

$cat_result = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$categorires = mysqli_fetch_all($cat_result, MYSQLI_ASSOC);
$valid_cat_ids = array_column($categories, 'id');

$errors = [];
$name = $habit['name'];
$description = $habit['description'];
$category_id = $habit['category_id'];
$target = $habit['target_per_week'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $target = (int) ($_POST['target_per_week'] ?? 7);

    if ($name === '' || strlen($name) > 100) {
        $errors[] = "Habit name is required(MAX 100 characters).";
    }
    if ($target < 1 || $target > 7) {
        $errors[] = "Target per week must be between 1 and 7.";
    }
    if ($category_id && !in_array($category_id, $valid_cat_ids, true)) {
        $errors[] = "Invalid category selected.";
    }

    if (!$errors) {
        $cat = ($category_id === '') ? null : (int) $category_id;
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE habits SET category_id = ?, name = ?, description = ?, target_per_week = ?
             WHERE id = ? AND (user_id = ? OR ? = 1)"
        );
        mysqli_stmt_bind_param($stmt, "issiiii", $cat, $name, $description, $target, $habit_id, $user_id, $admin);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: habits.php?message=" . urlencode("Habit updated."));
        exit;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Habit</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <?php __DIR__ . '/../nav.php'?>;

    <h1>Edit Habit</h1>

    <?php foreach ($errors as $err): ?>
        <p style="color:red;"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form action="habit_edit.php" method="POST">
        <input type="hidden" name="id" value="<?= (int) $habit_id ?>">
        <label for="name">Habit name</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>
        <br>
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">-- None --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= ((string) $c['id'] === (string) $category_id) ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br>
        <label for="target_per_week">Target days per week</label>
        <input type="number" id="target_per_week" name="target_per_week" min="1" max="7" value="<?= e($target) ?>"
            required>
        <br>
        <label for="description">Description (optional)</label>
        <br>
        <textarea id="description" name="description" rows="3" cols="40"><?= e($description) ?></textarea>
        <br>
        <button type="submit">Update habit</button>
        <a href="habits.php">Cancel</a>
    </form>
</body>

</html>