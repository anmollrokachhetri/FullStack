<?php
$levels = ['Beginner', 'Intermediate', 'Advanced'];

function readCourseForm($levels, $categories) {
    $data = [
        'name'        => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'level'       => $_POST['level'] ?? '',
        'weeks'       => trim($_POST['weeks'] ?? ''),
        'category'    => trim($_POST['category'] ?? ''),
    ];
    $errors = [];

    if ($data['name'] === '' || mb_strlen($data['name']) > 100) {
        $errors[] = 'Course name is required (max 100 characters).';
    }
    if ($data['description'] === '' || mb_strlen($data['description']) > 500) {
        $errors[] = 'Description is required (max 500 characters).';
    }
    if (!in_array($data['level'], $levels, true)) {
        $errors[] = 'Choose a level.';
    }

    $range = ['options' => ['min_range' => 1, 'max_range' => 52]];
    if (filter_var($data['weeks'], FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Length must be a whole number from 1 to 52.';
    }

    $categoryId = filter_var($data['category'], FILTER_VALIDATE_INT);
    $categoryIds = array_map('intval', array_column($categories, 'CategoryID'));
    if ($categoryId === false || $categoryId < 1 || !in_array($categoryId, $categoryIds, true)) {
        $errors[] = 'Choose a category.';
    }

    return [$data, $errors];
}

function uploadImage(&$errors) {
    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $file = $_FILES['file'] ?? null;
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    if ($file['size'] > $maxSize) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $name;
}

function deleteImage($name) {
    if (!empty($name)) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
