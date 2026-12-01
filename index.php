<?php
  require_once 'functions.php';
  require_once 'functions.php'; // loading it twice is safe: require_once only loads it once

  // Task 2: one array, each course is its own array with the same keys
  $featuredCourses = [
    [
      "title" => "Full Stack Web Development",
      "description" => "Build responsive websites with HTML, CSS and JavaScript, then add a server and a database.",
      "image" => "images/web-dev.svg",
      "alt" => "Browser window containing a code symbol, representing web development",
      "category" => ["Topic" => "Web", "Level" => "Beginner", "Length" => "12 weeks"]
    ],
    [
      "title" => "Databases and SQL",
      "description" => "Design tables, write queries and learn how to keep data consistent and fast to search.",
      "image" => "images/databases.svg",
      "alt" => "Stack of database cylinders representing data storage",
      "category" => ["Topic" => "Data", "Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
      "title" => "Algorithms and Data Structures",
      "description" => "Understand lists, trees and graphs, and learn to compare solutions by how fast they run.",
      "image" => "images/algorithms.svg",
      "alt" => "Tree diagram of connected circles representing algorithms and data structures",
      "category" => ["Topic" => "Computer Science", "Level" => "Intermediate", "Length" => "10 weeks"]
    ],
    [
      "title" => "HTML and CSS Basics",
      "description" => "Learn page structure, styling, Flexbox, Grid and responsive layouts from scratch.",
      "image" => "images/hero.svg",
      "alt" => "Illustration of a laptop showing a lesson page on a desk",
      "category" => ["Topic" => "Web", "Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "Study Skills for University",
      "description" => "Plan your time, take better notes and prepare for exams without last-minute stress.",
      "image" => "images/student.svg",
      "alt" => "Illustration of a student wearing a graduation cap",
      "category" => ["Topic" => "Skills", "Level" => "Beginner", "Length" => "1 week"]
    ]
  ];

  // Tasks 3 and 4: results come from the reusable functions
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyDesk – Student Learning Resource Platform</title>
  <meta name="description" content="StudyDesk gives students courses, study materials, tutorials and announcements in one place.">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <a class="skip-link" href="#main">Skip to main content</a>

  <!-- HEADER -->
  <header class="site-header">
    <div class="brand">
      <img src="images/library.svg" alt="StudyDesk logo: a row of colourful books" class="brand-logo" width="56" height="38">
      <div>
        <h1>StudyDesk</h1>
        <p class="tagline">Courses, notes and tutorials for every student</p>
      </div>
    </div>

    <!-- NAVIGATION (Flexbox) -->
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#beginner">Beginner</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- PAGE LAYOUT (Grid: main + sidebar) -->
  <div class="page-layout">

    <main id="main">

      <!-- HERO -->
      <section id="home" class="hero">
        <div class="hero-text">
          <h2>Learn at your own pace, all in one place</h2>
          <p>StudyDesk collects lecture notes, tutorials, practice exercises and recordings so you can find what you need before your next class.</p>
          <a class="button" href="#courses">Browse courses</a>
        </div>
        <figure class="hero-figure">
          <img src="images/hero.svg" alt="Illustration of a laptop showing a lesson page on a desk">
          <figcaption>Every course page follows the same layout, so you always know where to look.</figcaption>
        </figure>
      </section>

      <!-- COURSES (Grid cards, printed with foreach) -->
      <section id="courses" class="content-section">
        <h2>Popular courses</h2>
        <p>Pick a course to see its modules, readings and exercises.</p>

        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <span class="badge"><?= $course["category"]["Topic"] ?></span>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <ul>
                  <li>Length: <?= formatDuration((int) $course["category"]["Length"]) ?></li>
                  <li>Level: <?= $course["category"]["Level"] ?></li>
                </ul>
                <a href="#materials">View modules</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- BEGINNER COURSES (array_filter via getCoursesByLevel) -->
      <section id="beginner" class="content-section">
        <h2>Beginner courses</h2>
        <p>New to this? Start with one of these.</p>

        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <span class="badge"><?= $course["category"]["Topic"] ?></span>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <ul>
                  <li>Length: <?= formatDuration((int) $course["category"]["Length"]) ?></li>
                  <li>Level: <?= $course["category"]["Level"] ?></li>
                </ul>
                <a href="#materials">View modules</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- COURSE AT A GLANCE (array_map via getCourseSummaries) + TOTAL (array_reduce via getTotalWeeks) -->
      <section id="glance" class="content-section">
        <h2>Course at a glance</h2>
        <article class="material">
          <ul class="glance-list">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="total"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
        </article>
      </section>

      <!-- STUDY MATERIALS -->
      <section id="materials" class="content-section">
        <h2>Study materials</h2>
        <p>Download notes and guides, or follow the learning path below if you are new to web development.</p>

        <article class="material">
          <h3>Learning path: Intro to HTML and CSS</h3>
          <ol>
            <li>Learn the structure of an HTML page: headings, paragraphs, lists and links.</li>
            <li>Add images, audio and video with meaningful alt text and captions.</li>
            <li>Style the page with colours, fonts, spacing and borders.</li>
            <li>Arrange content with Flexbox and CSS Grid.</li>
            <li>Make the layout responsive with media queries.</li>
          </ol>
        </article>

        <article class="material">
          <h3>Downloadable resources</h3>
          <ul class="resource-list">
            <li><a href="https://developer.mozilla.org/en-US/docs/Learn/HTML" target="_blank" rel="noopener">MDN: Learn HTML</a> – a complete beginner guide.</li>
            <li><a href="https://developer.mozilla.org/en-US/docs/Learn/CSS" target="_blank" rel="noopener">MDN: Learn CSS</a> – styling and layout tutorials.</li>
            <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">A Guide to Flexbox</a> – quick visual reference.</li>
            <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">A Guide to CSS Grid</a> – quick visual reference.</li>
          </ul>
        </article>

        <article class="material">
          <h3>Quick comparison: Flexbox and Grid</h3>
          <div class="table-wrap">
            <table>
              <thead>
                <tr><th scope="col">Feature</th><th scope="col">Flexbox</th><th scope="col">CSS Grid</th></tr>
              </thead>
              <tbody>
                <tr><th scope="row">Direction</th><td>One dimension (row or column)</td><td>Two dimensions (rows and columns)</td></tr>
                <tr><th scope="row">Best for</th><td>Navigation bars, groups of buttons</td><td>Page layouts, card galleries</td></tr>
                <tr><th scope="row">Key properties</th><td>flex-direction, justify-content, align-items</td><td>grid-template-columns, gap, grid-column</td></tr>
              </tbody>
            </table>
          </div>
        </article>
      </section>

      <!-- MEDIA -->
      <section id="media" class="content-section">
        <h2>Watch and listen</h2>
        <p>Short lessons and background audio to support your study sessions.</p>

        <div class="media-row">
          <figure class="media-item">
            <video controls preload="metadata" width="640" height="360">
              <source src="media/intro-lesson.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <figcaption><strong>Video:</strong> Introduction to HTML and CSS (sample clip – replace with your own lesson recording).</figcaption>
          </figure>

          <figure class="media-item">
            <img src="images/student.svg" alt="Illustration of a student wearing a graduation cap">
            <audio controls preload="none">
              <source src="media/study-focus.wav" type="audio/wav">
              Your browser does not support the audio element.
            </audio>
            <figcaption><strong>Audio:</strong> Study Focus – a short chime loop for quiet study sessions.</figcaption>
          </figure>
        </div>
      </section>

    </main>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="announcements" aria-label="Announcements and quick links">
      <section class="side-block">
        <h2>Announcements</h2>
        <article>
          <h3>Week 1 workshop due</h3>
          <p>Deploy your site to the student server and push it to the <code>week1</code> branch.</p>
        </article>
        <article>
          <h3>Library hours extended</h3>
          <p>The study area now stays open until 9 pm on weekdays.</p>
        </article>
        <article>
          <h3>Peer study groups</h3>
          <p>Sign up in the student office to join a weekly group.</p>
        </article>
      </section>

      <section class="side-block">
        <h2>Quick links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#materials">Reading list</a></li>
          <li><a href="#media">Lesson video</a></li>
          <li><a href="#contact">Ask for help</a></li>
        </ul>
      </section>

      <section class="side-block">
        <h2>Study tip</h2>
        <p>Study in short blocks of 25 minutes, then take a 5-minute break. You will remember more with less effort.</p>
      </section>
    </aside>
  </div>

  <!-- FOOTER (Grid) -->
  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section class="footer-about">
        <h2>StudyDesk</h2>
        <p>A student learning resource platform built for the 5CS045 Full Stack Web Development module.</p>
      </section>
      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Study Materials</a></li>
          <li><a href="#media">Watch &amp; Listen</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <ul>
          <li><a href="mailto:help@studydesk.example">help@studydesk.example</a></li>
          <li>Herald College Kathmandu</li>
          <li>Sunday – Friday, 9 am – 5 pm</li>
        </ul>
      </section>
    </div>
    <p class="copyright">&copy; 2026 StudyDesk. Built with HTML and CSS only.</p>
  </footer>

</body>
</html>
