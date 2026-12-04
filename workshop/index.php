<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Academia</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <header>
    <h2 class="logo">Academia</h2>
    <nav>
      <a href="#modules">Modules</a>
      <a href="#guides">Study guides</a>
      <a href="#tutorials">Tutorials</a>
      <a href="#announcements">Announcements</a>
      <a href="#support">Support</a>
    </nav>
  </header>

  <div class="container">

    <main>
      <h1>Learn at your own pace</h1>
      <p>Module notes, study guides, tutorials and academic updates, organised in one place.</p>
      <?php
          require_once 'functions.php';

          $featuredCourses = [
              [
                  'title'       => 'CS101: Introduction to Programming',
                  'description' => 'Variables, control flow, functions and debugging, with a small project every two weeks.',
                  'image'       => 'images/cs101.jpg',
                  'alt'         => 'Python code in a text editor',
                  'category'    => [
                      'Level'  => 'Beginner',
                      'Length' => 12,
                  ],
                  'link'        => '#modules',
                  'featured'    => true,
              ],
              [
                  'title'       => 'MATH201: Calculus II',
                  'description' => 'Integration techniques, sequences and series, with weekly problem sets.',
                  'image'       => 'images/math201.jpg',
                  'alt'         => 'Graph of x squared with the area under the curve shaded',
                  'category'    => [
                      'Level'  => 'Intermediate',
                      'Length' => 10,
                  ],
                  'link'        => '#modules',
                  'featured'    => false,
              ],
              [
                  'title'       => 'BIO110: Cell Biology',
                  'description' => 'Cell structure, metabolism and genetics, with lab report templates.',
                  'image'       => 'images/bio110.jpg',
                  'alt'         => 'Diagram of a cell with a nucleus',
                  'category'    => [
                      'Level'  => 'Beginner',
                      'Length' => 8,
                  ],
                  'link'        => '#modules',
                  'featured'    => false,
              ],
              [
                  'title'       => 'ENG150: Academic Writing',
                  'description' => 'Plan, draft and cite a research essay with feedback checkpoints.',
                  'image'       => 'images/eng150.jpg',
                  'alt'         => 'Essay plan on paper with a pencil',
                  'category'    => [
                      'Level'  => 'Beginner',
                      'Length' => 6,
                  ],
                  'link'        => '#modules',
                  'featured'    => false,
              ],
          ];

          $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
          $courseSummaries = getCourseSummaries($featuredCourses);
          $totalWeeks      = getTotalWeeks($featuredCourses);
      ?>

      <section id="modules">
        <h2>Modules</h2>
        <div class="cards">

          <?php foreach ($featuredCourses as $course): ?>
            <article class="card<?php echo $course['featured'] ? ' featured' : '' ?>">
              <img
                src="<?php echo $course['image'] ?>"
                alt="<?php echo $course['alt'] ?>"
              >
              <h3><?php echo $course['title'] ?></h3>
              <p><?php echo $course['description'] ?></p>
              <p>
                <?php echo formatDuration((int) $course['category']['Length']) ?>
                | <?php echo $course['category']['Level'] ?>
              </p>
              <a class="button" href="<?php echo $course['link'] ?>">View syllabus</a>
            </article>
          <?php endforeach; ?>

        </div>
      </section>
      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img
                src="<?php echo $course['image'] ?>"
                alt="<?php echo $course['alt'] ?>"
              >
              <h3><?php echo $course['title'] ?></h3>
              <p><?php echo $course['description'] ?></p>
              <p>
                <?php echo formatDuration((int) $course['category']['Length']) ?>
                | <?php echo $course['category']['Level'] ?>
              </p>
              <a class="button" href="<?php echo $course['link'] ?>">View syllabus</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
      <section id="course-overview">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?php echo $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?php echo formatDuration($totalWeeks) ?></p>
      </section>

      <section id="guides">
        <h2>Study guides</h2>
        <div class="guides">
          <article class="card">
            <h3>How to prepare for exams</h3>
            <ol>
              <li>Collect lecture notes and past papers.</li>
              <li>Split the syllabus into daily topics.</li>
              <li>Study in 40-minute blocks with short breaks.</li>
              <li>Test yourself without notes.</li>
              <li>Review mistakes the day before.</li>
            </ol>
          </article>
          <article class="card">
            <h3>Downloads</h3>
            <ul>
              <li><a href="#guides">Python cheat sheet (PDF)</a></li>
              <li><a href="#guides">Integration formulas (PDF)</a></li>
              <li><a href="#guides">Lab report template (DOCX)</a></li>
              <li><a href="#guides">Citation quick guide (PDF)</a></li>
            </ul>
          </article>
        </div>
      </section>

      <section id="tutorials">
        <h2>Tutorials</h2>
          <figure>
            <img src="images/study-plan.jpg" alt="Three 40-minute study blocks separated by 10-minute breaks">
            <figcaption>Figure 1. A study session: three 40-minute blocks with short breaks.</figcaption>
          </figure>
        <h3>Video tutorial</h3>
        <video controls>
          <source src="media/tutorial.mp4" type="video/mp4">
          Your browser does not support the video element.
        </video>

        <h3>Lecture recap audio</h3>
        <audio controls>
          <source src="media/recap.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
      </section>
    </main>

    <aside id="announcements">
      <h2>Announcements</h2>
      <ul>
        <li><b>Library hours extended</b><br>Open until midnight during exam weeks.</li>
        <li><b>New lab schedule</b><br>BIO110 labs move to Room B204.</li>
        <li><b>Tutor sign-ups open</b><br>Book a free 30-minute slot.</li>
      </ul>

      <h2>Deadlines</h2>
      <ul>
        <li><b>Dec 2:</b> CS101 Project 3</li>
        <li><b>Dec 5:</b> ENG150 essay draft</li>
        <li><b>Dec 9:</b> MATH201 problem set 11</li>
      </ul>

      <h2>Quick links</h2>
      <ul>
        <li><a href="#modules">Course catalogue</a></li>
        <li><a href="#guides">Past papers</a></li>
        <li><a href="#support">Contact advisors</a></li>
      </ul>
    </aside>

  </div>

  <footer id="support">
    <h2>Academia</h2>
    <p>A simple learning resource hub for students.</p>
    <p>Student Help Desk, Room 101<br>
    Mon to Fri, 9:00 to 5:00<br>
    <a href="mailto:support@academia.example">support@academia.example</a></p>
    <p>&copy; 2026 Academia</p>
  </footer>

</body>
</html>