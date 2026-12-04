<?php
require_once 'data.php';
require_once 'functions.php';

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusNotes - Student Learning Resources</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <a href="#intro" class="site-title">CampusNotes</a>

    <nav aria-label="Main navigation">
      <ul>
        <li><a href="#intro">Home</a></li>
        <li><a href="#modules">Modules</a></li>
        <li><a href="#beginner-courses">Beginner</a></li>
        <li><a href="#guides">Study Guides</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#notices">Notices</a></li>
      </ul>
    </nav>
  </header>

  <main>

    <section id="intro">
      <h1>Student Learning Resource Platform</h1>
      <p>
        Welcome to CampusNotes. This website puts together class notes, basic coding references,
        and short study media for undergraduate students learning web development and programming.
      </p>

      <figure>
        <img
          src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=900&q=80"
          alt="Open textbooks and notebooks arranged on a wooden study desk"
        >
        <figcaption>Organized notes and regular practice make exam revision much easier.</figcaption>
      </figure>
    </section>

    <section id="modules" class="modules-grid">
      <h2>Course Modules</h2>

      <?php foreach ($featuredCourses as $course): ?>
        <article<?= $course["featured"] ? ' class="featured"' : '' ?>>
          <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
          <p class="course-meta">
            <span><?= $course["category"]["Level"] ?></span>
            <span><?= $course["category"]["Length"] ?></span>
          </p>
          <h3><?= $course["title"] ?></h3>
          <p><?= $course["description"] ?></p>
          <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?></a>
        </article>
      <?php endforeach; ?>
    </section>

    <section id="beginner-courses" class="modules-grid">
      <h2>Beginner Courses</h2>

      <?php foreach ($beginnerCourses as $course): ?>
        <article>
          <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
          <p class="course-meta">
            <span><?= $course["category"]["Level"] ?></span>
            <span><?= $course["category"]["Length"] ?></span>
          </p>
          <h3><?= $course["title"] ?></h3>
          <p><?= $course["description"] ?></p>
          <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?></a>
        </article>
      <?php endforeach; ?>
    </section>

    <section id="overview">
      <h2>Courses at a Glance</h2>

      <ul class="bullet-list overview-list">
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>

      <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>

    <section id="guides">
      <h2>Quick Study Guides</h2>

      <ul class="guides-list">
        <li>
          <article>
            <h3>Common Semantic Tags</h3>
            <p>Use meaningful tags instead of too many divs:</p>
            <ul class="bullet-list">
              <li><code>&lt;header&gt;</code> and <code>&lt;nav&gt;</code> for the top bar</li>
              <li><code>&lt;main&gt;</code>, <code>&lt;section&gt;</code>, and <code>&lt;article&gt;</code> for content</li>
              <li><code>&lt;aside&gt;</code> for sidebars and <code>&lt;footer&gt;</code> for the bottom</li>
            </ul>
          </article>
        </li>

        <li>
          <article>
            <h3>Flexbox vs. CSS Grid</h3>
            <p>Simple rule for picking a layout tool:</p>
            <ol class="number-list">
              <li>Use Flexbox for one-direction rows or columns like menus.</li>
              <li>Use CSS Grid for two-dimensional page or card layouts.</li>
              <li>Use media queries to stack columns on smaller screens.</li>
            </ol>
          </article>
        </li>
      </ul>
    </section>

    <section id="media" class="media-grid">
      <h2>Multimedia Resources</h2>

      <article>
        <h3>Sample Video Lesson</h3>
        <p>Short HTML5 video player using built-in browser controls.</p>
        <figure>
          <video controls poster="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80">
            <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
            Your browser does not support HTML5 video.
          </video>
          <figcaption>Video: Sample lecture playback demonstration.</figcaption>
        </figure>
      </article>

      <article>
        <h3>Audio Revision Clip</h3>
        <p>Short HTML5 audio player for quick topic summaries.</p>
        <figure>
          <audio controls>
            <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
            Your browser does not support HTML5 audio.
          </audio>
          <figcaption>Audio: Sample revision clip with playback controls.</figcaption>
        </figure>
      </article>
    </section>

  </main>

  <aside id="notices">
    <section>
      <h2>Announcements</h2>
      <ul class="notice-list">
        <li><strong>Week 2 Workshop:</strong> PHP arrays and reusable functions due Friday.</li>
        <li><strong>Java Tutorial:</strong> Constructor and Scanner practice uploaded.</li>
        <li><strong>Lab Hours:</strong> Computer lab is open 10:00 AM to 4:00 PM.</li>
      </ul>
    </section>

    <section>
      <h2>Useful Links</h2>
      <ul class="link-list">
        <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
        <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
        <li><a href="https://css-tricks.com/" target="_blank" rel="noopener">CSS-Tricks</a></li>
        <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
      </ul>
    </section>

    <section>
      <h2>Study Tips</h2>
      <ol class="number-list">
        <li>Write code by hand instead of copy-pasting.</li>
        <li>Test your page on phone and tablet sizes.</li>
        <li>Keep file names lowercase and simple.</li>
      </ol>
    </section>
  </aside>

  <footer>
    <section>
      <h3>CampusNotes</h3>
      <p>A student learning resource platform updated with PHP arrays and functions for the Week 2 workshop.</p>
    </section>

    <section>
      <h3>Sections</h3>
      <ul>
        <li><a href="#intro">Home</a></li>
        <li><a href="#modules">Modules</a></li>
        <li><a href="#beginner-courses">Beginner</a></li>
        <li><a href="#guides">Study Guides</a></li>
        <li><a href="#media">Media</a></li>
      </ul>
    </section>

    <section>
      <h3>Contact</h3>
      <p>Email: info@campusnotes.edu</p>
      <p>Department of Computer Science</p>
    </section>

    <p class="copyright">&copy; 2026 CampusNotes. Week 2 Workshop Project.</p>
  </footer>

</body>
</html>