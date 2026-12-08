<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require __DIR__ . '/../upload.php';
require_login();

$cat_result = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$categories = mysqli_fetch_all($cat_result, MYSQLI_ASSOC);
$valid_cat_ids = array_map('intval', array_column($categories, 'id'));

$errors = [];
$name = $description = '';
$category_id = 0;
$target = 7;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $target      = (int)($_POST['target_per_week'] ?? 7);

    if ($name === '' || strlen($name) > 100) {
        $errors[] = "Habit name is required (max 100 characters).";
    }
    if ($category_id && !in_array($category_id, $valid_cat_ids, true)) {
        $errors[] = "Invalid category selected.";
    }
    if ($target < 1 || $target > 7) {
        $errors[] = "Target per week must be between 1 and 7.";
    }

    // Only handle the upload once the rest of the form is valid.
    $photo_path = null;
    if (!$errors) {
        $photo_path = handle_photo_upload($_FILES['photo'] ?? [], $errors);
    }

    if (!$errors) {
        $cat = $category_id > 0 ? $category_id : null;
        $stmt = mysqli_prepare($conn,
            "INSERT INTO habits (user_id, category_id, name, description, target_per_week, photo_path)
             VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iissis", $_SESSION['user_id'], $cat, $name, $description, $target, $photo_path);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: habits.php?message=" . urlencode("Habit added successfully."));
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Habit</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__ . '/../nav.php'; ?>

<h1>Add New Habit</h1>

<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>

<form action="habit_add.php" method="POST" enctype="multipart/form-data">
    <label for="name">Habit name</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>
    <br>
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id">
        <option value="">-- None --</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((int)$c['id'] === $category_id) ? 'selected' : '' ?>>
                <?= e($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>
    <label for="target_per_week">Target days per week</label>
    <input type="number" id="target_per_week" name="target_per_week" min="1" max="7" value="<?= e($target) ?>" required>
    <br>
    <label for="photo">Photo (optional, JPG/PNG/WebP, max 2 MB)</label>
    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
    <br>
    <label for="description">Description (optional)</label>
    <br>
    <textarea id="description" name="description" rows="3" cols="40"><?= e($description) ?></textarea>
    <br>
    <button type="submit">Save habit</button>
    <a href="habits.php">Cancel</a>
</form>
</body>
</html>