<?php

require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get the selected course
$stmt = $pdo->prepare(
    'SELECT * FROM Course WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

// Existing course details
$courseName = $record['CourseName'];
$level = $record['Level'];
$duration = $record['Duration'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['CourseName'] ?? '');
    $level = trim($_POST['Level'] ?? '');
    $duration = trim($_POST['Duration'] ?? '');

    // Validate fields
    if ($courseName === '' || $level === '' || $duration === '') {
        $errors[] = 'All fields are required.';
    }

    if (!ctype_digit($duration) || (int)$duration < 1) {
        $errors[] = 'Duration must be a positive number.';
    }

    // Image upload settings
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = $record['CourseImage'];
    $newImagePath = null;

    $file = $_FILES['file'] ?? null;

    // Check whether a new image was selected
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'Image upload failed.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'Image must be maximum 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

            } else {

                $imageName = bin2hex(random_bytes(16))
                    . '.' . $allowed[$mime];

                $uploadFolder = __DIR__ . '/uploads/';

                if (!is_dir($uploadFolder)) {
                    mkdir($uploadFolder, 0755, true);
                }

                $newImagePath = $uploadFolder . $imageName;

                if (move_uploaded_file(
                    $file['tmp_name'],
                    $newImagePath
                )) {

                    $imageFile = $imageName;

                } else {

                    $errors[] = 'Could not save the uploaded image.';
                    $newImagePath = null;
                }
            }
        }
    }

    // Update the database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseName = :name,
                     Level = :level,
                     Duration = :duration,
                     CourseImage = :image
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $courseName,
                'level' => $level,
                'duration' => (int)$duration,
                'image' => $imageFile,
                'id' => $id
            ]);

            // Delete old uploaded image after successful update
            if ($newImagePath !== null &&
                !empty($record['CourseImage'])) {

                $oldImage = basename($record['CourseImage']);

                $oldPath = __DIR__ . '/uploads/' . $oldImage;

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove new image if database update fails
            if ($newImagePath !== null &&
                is_file($newImagePath)) {

                unlink($newImagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'Course could not be updated.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Course</title>
</head>

<body>

    <h1>Edit Course</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="CourseName">Course Name:</label>

        <input
            type="text"
            id="CourseName"
            name="CourseName"
            value="<?= htmlspecialchars($courseName) ?>"
            required
        >

        <br><br>

        <label for="Level">Level:</label>

        <select id="Level" name="Level" required>

            <option value="Beginner"
                <?= $level === 'Beginner' ? 'selected' : '' ?>>
                Beginner
            </option>

            <option value="Intermediate"
                <?= $level === 'Intermediate' ? 'selected' : '' ?>>
                Intermediate
            </option>

            <option value="Advanced"
                <?= $level === 'Advanced' ? 'selected' : '' ?>>
                Advanced
            </option>

        </select>

        <br><br>

        <label for="Duration">Duration (Weeks):</label>

        <input
            type="number"
            id="Duration"
            name="Duration"
            min="1"
            value="<?= htmlspecialchars((string)$duration) ?>"
            required
        >

        <br><br>

        <label for="file">
            Replace course image (optional)
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <br><br>

        <button type="submit">Save Changes</button>

    </form>

    <br>

    <a href="index.php">Back to Courses</a>

</body>
</html>
```