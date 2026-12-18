<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/course_helpers.php';

$categories = $pdo->query('SELECT CategoryID, CategoryName FROM Category')->fetchAll();
$heading = 'Add course';
$data = ['name' => '', 'description' => '', 'level' => 'Beginner', 'weeks' => '', 'category' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = readCourseForm($levels, $categories);
    $image = $errors ? null : uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseName, Description, Level, LengthWeeks, CategoryID, Image)
                 VALUES (:name, :description, :level, :weeks, :category, :image)'
            );
            $stmt->execute($data + ['image' => $image]);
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