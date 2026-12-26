<?php

require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';
// Get course ID from URL or form
$id = filter_var(
    $_GET['id'] ?? $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

// Check whether ID is valid
if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course details from database
$stmt = $pdo->prepare(
    'SELECT CourseName, CourseImage
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether course exists
if (!$course) {
    exit('Course not found.');
}

// Delete course when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Delete course from database
        $stmt = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        // Delete uploaded image from uploads folder
        if (!empty($course['CourseImage'])) {

            $imageName = basename($course['CourseImage']);

            $path = __DIR__ . '/uploads/' . $imageName;

            if (is_file($path)) {
                unlink($path);
            }
        }

        // Return to homepage
        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        exit('The course could not be deleted.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Delete Course</title>

    <link rel="stylesheet" href="index.css">

</head>

<body>

    <h1>Delete Course</h1>

    <p>
        Are you sure you want to delete
        <strong>
            <?= htmlspecialchars($course['CourseName']) ?>
        </strong>?
    </p>

    <form method="post">

        <input
            type="hidden"
            name="id"
            value="<?= (int) $id ?>"
        >

        <button type="submit">
            Yes, Delete
        </button>

        <a href="index.php">
            Cancel
        </a>

    </form>

</body>

</html>
