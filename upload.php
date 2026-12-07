<?php
// Shared helpers for habit photo uploads. Lives in the site root; photos go in /uploads/.

const PHOTO_MAX_BYTES = 2 * 1024 * 1024;   // 2 MB

/**
 * Validates and stores an uploaded photo.
 * Returns the relative path to store in MySQL (e.g. "uploads/ab12....jpg"),
 * or null if no file was sent or something failed (reasons are added to $errors).
 */
function handle_photo_upload(array $file, array &$errors): ?string {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;   // nothing uploaded, that's fine (photo is optional)
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        $errors[] = "Photo is too large (max 2 MB).";
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Photo upload failed. Please try again.";
        return null;
    }
    if ($file['size'] > PHOTO_MAX_BYTES) {
        $errors[] = "Photo is too large (max 2 MB).";
        return null;
    }

    // Check the real file type from its contents, not the name or browser-supplied type.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $errors[] = "Photo must be a JPG, PNG or WebP image.";
        return null;
    }

    $dir = __DIR__ . '/uploads/';
    if (!is_dir($dir) || !is_writable($dir)) {
        $errors[] = "Upload folder is not available. Please contact the site owner.";
        return null;
    }

    // Random name = no collisions and no user-controlled characters.
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
        $errors[] = "Could not save the photo.";
        return null;
    }
    return 'uploads/' . $name;
}

/** Deletes a stored photo file. basename() stops any path trickery. */
function delete_photo(?string $path): void {
    if (!$path) {
        return;
    }
    $full = __DIR__ . '/uploads/' . basename($path);
    if (is_file($full)) {
        unlink($full);
    }
}