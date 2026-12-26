<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $level = trim($_POST['Level'] ?? '');
    $duration = trim($_POST['DurationWeeks'] ?? '');

    if ($courseName === '' || $description === '' || $level === '' || $duration === '') {
        $errors[] = 'All fields are required.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (CourseName, Description, Level, DurationWeeks, MainImage)
                VALUES (:name, :description, :level, :duration, :image)'
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description,
                'level' => $level,
                'duration' => $duration,
                'image' => $imageFile,
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }

    $message = implode(' ', $errors);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course - EduHub</title>
</head>
<body>

<h1>Add New Course</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="post" enctype="multipart/form-data">

    <label>Course Name:</label>
    <input type="text" name="CourseName" required>

    <br><br>

    <label>Description:</label>
    <textarea name="Description" required></textarea>

    <br><br>

    <label>Level:</label>
    <select name="Level" required>
        <option value="">Select Level</option>
        <option value="Beginner">Beginner</option>
        <option value="Intermediate">Intermediate</option>
        <option value="Advanced">Advanced</option>
    </select>

    <br><br>

    <label>Duration (Weeks):</label>
    <input type="number" name="DurationWeeks" min="1" required>

    <br><br>
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>

<input type="file" id="file" name="file"
       accept="image/jpeg,image/png,image/webp">

    <button type="submit">Add Course</button>

<?php if ($error): ?>

    <p><?= htmlspecialchars($error) ?></p>

<?php endif; ?>



<a href="index.php">Back to Courses</a>

</body>
</html>