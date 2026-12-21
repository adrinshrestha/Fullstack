<?php
    require __DIR__ . '/connect.php';

    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
    }

    $stmt = $pdo->prepare('SELECT CourseID, CourseName, UploadedImage FROM Course WHERE CourseID = :id');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
    if (! $record) {
    exit('Record not found.');
    }

    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (! empty($record['UploadedImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['UploadedImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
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
    <h1>Delete course</h1>

    <?php if ($error): ?>
      <p class="error"><?php echo htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
      <strong><?php echo htmlspecialchars($record['CourseName']) ?></strong>?</p>
    <form method="post">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>

  <footer>
    <p>&copy; 2026 Academia</p>
  </footer>

</body>
</html>
