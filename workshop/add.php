<?php
    require __DIR__ . '/connect.php';

    $stmt = $pdo->prepare('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID');
    $stmt->execute();
    $levels = $stmt->fetchAll();

    $errors = [];
    $code   = $name   = $description   = $alt   = $level   = $weeks   = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code        = trim($_POST['code'] ?? '');
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt         = trim($_POST['alt'] ?? '');
    $level       = trim($_POST['level'] ?? '');
    $weeks       = trim($_POST['weeks'] ?? '');

    if ($code === '' || mb_strlen($code) > 10) {
        $errors[] = 'Course code is required (10 characters at most).';
    }
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Course name is required (100 characters at most).';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($alt === '' || mb_strlen($alt) > 150) {
        $errors[] = 'Alt text is required (150 characters at most).';
    }
    if (filter_var($level, FILTER_VALIDATE_INT) === false
        || ! in_array((int) $level, array_column($levels, 'LevelID'))) {
        $errors[] = 'Please choose a valid level.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors[] = 'Length must be a whole number of weeks (1 or more).';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime      = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            if (! isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime     = null;
            }
        }
    }

    if (! $errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (! move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[]  = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (! $errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseCode, CourseName, Description, Alt, LevelID, Weeks, UploadedImage)
                 VALUES (:code, :name, :description, :alt, :level, :weeks, :image)'
            );
            $stmt->execute([
                'code'  => $code, 'name' => $name, 'description'  => $description,
                'alt'   => $alt, 'level' => (int) $level, 'weeks' => (int) $weeks,
                'image' => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. The course code may already exist.';
        }
    }
    }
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
      <a href="index.php#modules">Modules</a>
      <a href="add.php">Add course</a>
    </nav>
  </header>

  <main class="narrow">
    <h1>Add course</h1>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="code">Course code</label>
      <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($code) ?>">

      <label for="name">Course name</label>
      <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name) ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description) ?></textarea>

      <label for="alt">Image description (alt text)</label>
      <input type="text" id="alt" name="alt" value="<?php echo htmlspecialchars($alt) ?>">

      <label for="level">Level</label>
      <select id="level" name="level">
        <option value="">Choose a level</option>
        <?php foreach ($levels as $l): ?>
          <option value="<?php echo (int) $l['LevelID'] ?>"<?php echo (string) $l['LevelID'] === (string) $level ? ' selected' : '' ?>>
            <?php echo htmlspecialchars($l['LevelName']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="weeks">Length (weeks)</label>
      <input type="number" id="weeks" name="weeks" min="1" value="<?php echo htmlspecialchars($weeks) ?>">

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file"
             accept="image/jpeg,image/png,image/webp">

      <button type="submit">Add</button>
    </form>
  </main>

  <footer>
    <p>&copy; 2026 Academia</p>
  </footer>

</body>
</html>
