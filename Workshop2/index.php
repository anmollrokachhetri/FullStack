<?php
require_once 'functions.php';

$courses = [
  [
    "title" => "Programming Basics",
    "description" => "Variables, loops and functions in Java, PHP and JavaScript.",
    "image" => "images/programming.svg",
    "alt" => "A code editor window",
    "link" => "https://www.w3schools.com/",
    "category" => ["Level" => "Beginner", "Length" => 6]
  ],
  [
    "title" => "Computational Maths",
    "description" => "Functions, graphs, vectors and matrices with simple examples.",
    "image" => "images/maths.svg",
    "alt" => "A graph of x squared",
    "link" => "https://www.khanacademy.org/math",
    "category" => ["Level" => "Intermediate", "Length" => 8]
  ],
  [
    "title" => "Game Development",
    "description" => "Game loops, sprites and 3D scenes before you open an engine.",
    "image" => "images/gamedev.svg",
    "alt" => "A red game controller",
    "link" => "https://docs.unity3d.com/",
    "category" => ["Level" => "Intermediate", "Length" => 10]
  ],
  [
    "title" => "Databases and SQL",
    "description" => "Tables, keys and queries with SELECT, INSERT and JOIN.",
    "image" => "images/database.svg",
    "alt" => "A blue database icon",
    "link" => "https://www.w3schools.com/sql/",
    "category" => ["Level" => "Beginner", "Length" => 5]
  ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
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
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section id="courses">
        <h2>Courses</h2>
        <p>Pick a subject to get started. Each course has a short summary of what you will learn.</p>
        <div class="cards">
          <?php foreach ($courses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p><?= $course["category"]["Level"] ?></p>
              <a href="<?= $course["link"] ?>">Open course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to this? Start with these.</p>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="<?= $course["link"] ?>">Open course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($summaries as $line): ?>
            <li><?= $line ?></li>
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