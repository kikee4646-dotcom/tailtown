<?php
function upload_image(string $field, string $folder): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The photo could not be uploaded. Please try again.');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('The photo must be 2 MB or smaller.');
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime])) {
        throw new RuntimeException('The photo must be a JPG, PNG or WebP image.');
    }
    $name = bin2hex(random_bytes(8)) . '.' . $types[$mime];
    $target = PUBLIC_PATH . '/uploads/' . $folder . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('The photo could not be saved.');
    }
    return 'uploads/' . $folder . '/' . $name;
}
function delete_upload(?string $path): void
{
    if ($path && str_starts_with($path, 'uploads/')) {
        $file = PUBLIC_PATH . '/' . $path;
        if (is_file($file)) {
            unlink($file);
        }
    }
}
