<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/course_helpers.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$categories = $pdo->query('SELECT CategoryID, CategoryName FROM Category')->fetchAll();
$heading = 'Edit course';
$data = [
    'name'        => $record['CourseName'],
    'description' => $record['Description'] ?? '',
    'level'       => $record['Level'],
    'weeks'       => (string) $record['LengthWeeks'],
    'category'    => $record['CategoryID'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = readCourseForm($levels, $categories);
    $image = $errors ? null : uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course SET CourseName = :name, Description = :description,
                 Level = :level, LengthWeeks = :weeks, CategoryID = :category,
                 Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );
            $stmt->execute($data + ['image' => $image, 'id' => $id]);
            if ($image !== null) {
                deleteImage($record['Image']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            deleteImage($image);
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved.';
        }
    }
}

require __DIR__ . '/form.php';