<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/course_helpers.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseName, Image FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        deleteImage($record['Image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may have resources linked to it.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <section>
      <p style="color: #b00020;"><?= htmlspecialchars($error) ?></p>
      <p>Are you sure you want to delete <strong><?= htmlspecialchars($record['CourseName']) ?></strong>?</p>
      <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>
</body>
</html>