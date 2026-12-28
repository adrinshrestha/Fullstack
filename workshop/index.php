<?php
    require 'session_config.php';
    require_once 'functions.php';
    require __DIR__ . '/connect.php';

    $search  = trim($_GET['q'] ?? '');
    $filter  = trim($_GET['filter'] ?? '');
    $page    = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 3;

    $where  = [];
    $params = [];

    if ($search !== '') {
    $where[]          = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
    }
    if ($filter !== '') {
    $where[]          = 'c.LevelID = :filter';
    $params['filter'] = $filter;
    }

    $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
    $fromSql  = ' FROM Course c INNER JOIN CourseLevel l ON c.LevelID = l.LevelID';

    $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
    $count->execute($params);
    $totalRecords = (int) $count->fetchColumn();
    $totalPages   = max(1, (int) ceil($totalRecords / $perPage));
    $page         = min($page, $totalPages);
    $offset       = ($page - 1) * $perPage;

    $sql = 'SELECT c.CourseID, c.CourseCode, c.CourseName, c.Description, c.Image, c.UploadedImage,
               c.Alt, c.Weeks, c.Featured, c.SyllabusLink, l.LevelName'
    . $fromSql . $whereSql
    . ' ORDER BY c.CourseID LIMIT :limit OFFSET :offset';
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll();

    // all levels (for the filter) and all courses (for the Week 2 summary sections)
    $stmt = $pdo->prepare('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID');
    $stmt->execute();
    $levels = $stmt->fetchAll();

    $stmt = $pdo->prepare(
    'SELECT c.CourseID, c.CourseCode, c.CourseName, c.Description, c.Image, c.UploadedImage,
            c.Alt, c.Weeks, c.Featured, c.SyllabusLink, l.LevelName
     FROM Course c
     INNER JOIN CourseLevel l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
    );
    $stmt->execute();
    $allCourses = $stmt->fetchAll();

    $beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
    $courseSummaries = getCourseSummaries($allCourses);
    $totalWeeks      = getTotalWeeks($allCourses);
?>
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
      <a href="add.php">Add course</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']) ?>)</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </header>

  <div class="container">

    <main>
      <h1>Learn at your own pace</h1>
      <p>Module notes, study guides, tutorials and academic updates, organised in one place.</p>

      <section id="modules">
        <h2>Modules</h2>

        <form method="get" action="index.php#modules" class="search">
          <input type="search" name="q" placeholder="Search"
                 value="<?php echo htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?php echo (int) $l['LevelID'] ?>"<?php echo (string) $l['LevelID'] === $filter ? ' selected' : '' ?>>
                <?php echo htmlspecialchars($l['LevelName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#modules">Reset</a>
        </form>

        <div class="cards">

          <?php if (! $courses): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($courses as $course): ?>
            <article class="card<?php echo $course['Featured'] ? ' featured' : '' ?>">
              <?php $src = ! empty($course['UploadedImage']) ? 'uploads/' . rawurlencode($course['UploadedImage']) : $course['Image']; ?>
              <?php if (! empty($src)): ?>
                <img src="<?php echo htmlspecialchars($src) ?>" alt="<?php echo htmlspecialchars($course['Alt']) ?>">
              <?php endif; ?>
              <h3><?php echo htmlspecialchars($course['CourseCode'] . ': ' . $course['CourseName']) ?></h3>
              <p><?php echo htmlspecialchars($course['Description']) ?></p>
              <p>
                <?php echo htmlspecialchars(formatDuration((int) $course['Weeks'])) ?>
                | <?php echo htmlspecialchars($course['LevelName']) ?>
              </p>
              <a class="button" href="<?php echo htmlspecialchars($course['SyllabusLink']) ?>">View syllabus</a>
              <a href="edit.php?id=<?php echo (int) $course['CourseID'] ?>">Edit</a>
              <a href="delete.php?id=<?php echo (int) $course['CourseID'] ?>">Delete</a>
            </article>
          <?php endforeach; ?>

        </div>

        <p class="pages">
          <?php
              for ($i = 1; $i <= $totalPages; $i++) {
                  $linkParams = ['page' => $i];
                  if ($search !== '') {
                      $linkParams['q'] = $search;
                  }
                  if ($filter !== '') {
                      $linkParams['filter'] = $filter;
                  }
                  $url = 'index.php?' . http_build_query($linkParams) . '#modules';
                  echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
              }
          ?>
        </p>
      </section>
      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <?php $src = ! empty($course['UploadedImage']) ? 'uploads/' . rawurlencode($course['UploadedImage']) : $course['Image']; ?>
              <?php if (! empty($src)): ?>
                <img src="<?php echo htmlspecialchars($src) ?>" alt="<?php echo htmlspecialchars($course['Alt']) ?>">
              <?php endif; ?>
              <h3><?php echo htmlspecialchars($course['CourseCode'] . ': ' . $course['CourseName']) ?></h3>
              <p><?php echo htmlspecialchars($course['Description']) ?></p>
              <p>
                <?php echo htmlspecialchars(formatDuration((int) $course['Weeks'])) ?>
                | <?php echo htmlspecialchars($course['LevelName']) ?>
              </p>
              <a class="button" href="<?php echo htmlspecialchars($course['SyllabusLink']) ?>">View syllabus</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
      <section id="course-overview">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?php echo htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?php echo htmlspecialchars(formatDuration($totalWeeks)) ?></p>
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