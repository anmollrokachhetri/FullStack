<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$categoryId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($categoryId !== false && $categoryId > 0) {
    $where[] = 'c.CategoryID = :category';
    $params['category'] = $categoryId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c LEFT JOIN Category cat ON c.CategoryID = cat.CategoryID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseName, c.Description, c.Level, c.LengthWeeks, c.Image, cat.CategoryName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$categories = $pdo->query('SELECT CategoryID, CategoryName FROM Category ORDER BY CategoryName')->fetchAll();

$summaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="brand">
      <img src="images/logo.svg" alt="StudyHub logo">
      <h1>StudyHub</h1>
    </div>
    <nav>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="add.php">Add course</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section id="courses">
        <h2>Courses</h2>
        <p>Pick a subject to get started. Each course has a short summary of what you will learn.</p>

        <form method="get" action="index.php">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="course">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['CategoryID'] ?>"
                <?= ($categoryId !== false && (int) $cat['CategoryID'] === $categoryId) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['CategoryName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="cards">
          <?php foreach ($courses as $course): ?>
            <article class="card">
              <?php if (!empty($course["Image"])): ?>
                <img src="uploads/<?= rawurlencode($course["Image"]) ?>" alt="<?= htmlspecialchars($course["CourseName"]) ?>">
              <?php endif; ?>
              <h3><?= htmlspecialchars($course["CourseName"]) ?></h3>
              <p><?= htmlspecialchars($course["Description"] ?? '') ?></p>
              <p><?= htmlspecialchars($course["Level"]) ?> | <?= htmlspecialchars($course["CategoryName"] ?? '') ?></p>
              <a href="edit.php?id=<?= (int) $course["CourseID"] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $course["CourseID"] ?>">Delete</a>
            </article>
          <?php endforeach; ?>
        </div>

        <nav class="pagination" aria-label="Pagination">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($categoryId !== false && $categoryId > 0) {
                  $linkParams['course'] = $categoryId;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
          }
          ?>
        </nav>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($summaries as $line): ?>
            <li><?= htmlspecialchars($line) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="resources">
        <h2>Resources</h2>
        <p>These are the sites I use the most when I get stuck.</p>
        <ul>
          <li><a href="https://developer.mozilla.org/">MDN Web Docs</a></li>
          <li><a href="https://www.php.net/">php.net</a></li>
          <li><a href="https://www.w3schools.com/">W3Schools</a></li>
          <li><a href="https://flexboxfroggy.com/">Flexbox Froggy</a></li>
          <li><a href="https://cssgridgarden.com/">CSS Grid Garden</a></li>
        </ul>
      </section>

      <section id="media">
        <h2>Media</h2>
        <figure>
          <img src="images/library.svg" alt="Books on a shelf">
          <figcaption>A good study space starts with the right books.</figcaption>
        </figure>
        <div class="media-row">
          <video controls>
            <source src="media/intro.mp4" type="video/mp4">
          </video>
          <audio controls>
            <source src="media/focus-music.mp3" type="audio/mpeg">
          </audio>
        </div>
      </section>

    </div>

    <aside id="announcements">
      <h2>Announcements</h2>
      <ul>
        <li>Week 2: Full Stack Workshop</li>
        <li>Week 7: Practical exam</li>
        <li>Week 13: Final site and viva</li>
      </ul>
    </aside>
  </main>

  <footer id="contact">
    <div class="footer-grid">
      <div>
        <h3>StudyHub</h3>
        <p>A student learning platform for 5CS045.</p>
      </div>
      <div>
        <h3>Quick links</h3>
        <p><a href="#courses">Courses</a></p>
        <p><a href="#resources">Resources</a></p>
      </div>
      <div>
        <h3>Contact</h3>
        <p>Herald College Kathmandu</p>
        <p>studyhub@example.com</p>
      </div>
    </div>
  </footer>

</body>
</html>
