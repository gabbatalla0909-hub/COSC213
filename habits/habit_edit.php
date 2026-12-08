<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../db.php';
require __DIR__ . '/../upload.php';
require_login();

$habit_id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$user_id  = (int)$_SESSION['user_id'];
$admin    = is_admin() ? 1 : 0;

$stmt = mysqli_prepare($conn,
    "SELECT id, category_id, name, description, target_per_week, photo_path
     FROM habits
     WHERE id = ? AND (user_id = ? OR ? = 1)");
mysqli_stmt_bind_param($stmt, "iii", $habit_id, $user_id, $admin);
mysqli_stmt_execute($stmt);
$habit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$habit) {
    header("Location: habits.php?message=" . urlencode("Habit not found or access denied."));
    exit;
}

$cat_result = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$categories = mysqli_fetch_all($cat_result, MYSQLI_ASSOC);
$valid_cat_ids = array_map('intval', array_column($categories, 'id'));

$errors = [];
$name        = $habit['name'];
$description = $habit['description'] ?? '';
$category_id = (int)($habit['category_id'] ?? 0);
$target      = $habit['target_per_week'];
$old_photo   = $habit['photo_path'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $target      = (int)($_POST['target_per_week'] ?? 7);
    $remove      = isset($_POST['remove_photo']);

    if ($name === '' || strlen($name) > 100) {
        $errors[] = "Habit name is required (max 100 characters).";
    }
    if ($target < 1 || $target > 7) {
        $errors[] = "Target per week must be between 1 and 7.";
    }
    if ($category_id && !in_array($category_id, $valid_cat_ids, true)) {
        $errors[] = "Invalid category selected.";
    }

    // Decide what the photo_path should be after this save.
    $new_photo  = null;
    $photo_path = $old_photo;
    if (!$errors) {
        $new_photo = handle_photo_upload($_FILES['photo'] ?? [], $errors);
        if ($new_photo !== null) {
            $photo_path = $new_photo;        // replaced with a new photo
        } elseif ($remove) {
            $photo_path = null;              // removed, no replacement
        }
    }

    if (!$errors) {
        $cat = $category_id > 0 ? $category_id : null;
        $stmt = mysqli_prepare($conn,
            "UPDATE habits SET category_id = ?, name = ?, description = ?, target_per_week = ?, photo_path = ?
             WHERE id = ? AND (user_id = ? OR ? = 1)");
        mysqli_stmt_bind_param($stmt, "issisiii", $cat, $name, $description, $target, $photo_path, $habit_id, $user_id, $admin);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Only delete the old file once the database has the new value.
        if ($photo_path !== $old_photo) {
            delete_photo($old_photo);
        }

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
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__ . '/../nav.php'; ?>

<h1>Edit Habit</h1>

<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>

<form action="habit_edit.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= (int)$habit_id ?>">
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
    <?php if ($old_photo): ?>
        <p>Current photo:<br><img src="/<?= e($old_photo) ?>" alt="Habit photo" width="120"></p>
        <label><input type="checkbox" name="remove_photo" value="1"> Remove current photo</label>
        <br>
    <?php endif; ?>
    <label for="photo"><?= $old_photo ? 'Replace photo' : 'Photo' ?> (optional, JPG/PNG/WebP, max 2 MB)</label>
    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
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