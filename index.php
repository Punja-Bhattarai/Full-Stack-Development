<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

// Your existing PHP code starts here

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 10;
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Course m';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseName,
               m.Level, m.Duration, m.CourseImage'
       . $fromSql . $whereSql
       . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Punja's Student Learning Platform</title>

    <link rel="stylesheet" href="index.css">

</head>

<body>


<h2>Search Courses</h2>

<form method="post" enctype="multipart/form-data">
    <input type="search" name="q"
           placeholder="Search"
           value="<?= htmlspecialchars($search) ?>">

    <select name="filter">
        <option value="">All Levels</option>

        <option value="Beginner"
            <?= $filter === 'Beginner' ? 'selected' : '' ?>>
            Beginner
        </option>

        <option value="Intermediate"
            <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
            Intermediate
        </option>

        <option value="Advanced"
            <?= $filter === 'Advanced' ? 'selected' : '' ?>>
            Advanced
        </option>
    </select>
    <label for="file">
    Image (JPG, PNG or WEBP, maximum 2 MB)
</label>

<input
    type="file"
    id="file"
    name="file"
    accept="image/jpeg,image/png,image/webp"
>

    <button type="submit">Search</button>

    <a href="index.php">Reset</a>

</form>

<header>

    <nav class="navbar">

        <a href="#home" class="logo">
            Punja's Student Learning Hub
        </a>

        <ul class="nav-links">
<a href="add.php">Add Course</a>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#notes">Notes</a></li>
            <li><a href="#contact">Contact</a></li>
            <a href="logout.php">Logout</a>

        </ul>

    </nav>

</header>


<section id="home">

    <h1>Welcome to Punja's Student Learning Hub</h1>

    <p>
        Learn, Explore and Improve Your Knowledge.

        Find notes, tutorials and study materials
        in one place.
    </p>

</section>


<section id="about">

    <h2>About Us</h2>

    <p>
        Punja's Student Learning Hub is an online learning platform
        that provides students with notes, past year questions,
        tutorials and other study materials.

        Our goal is to make learning easier and more accessible
        for every student.
    </p>

</section>



<section id="resources">

    <h2>Learning Resources</h2>

    <p>Explore different subjects and improve your skills.</p>

    <div class="resourcecontainer">

        <?php foreach ($courses as $course): ?>

            <article class="resourcecard">

                <h3>
                    <?= htmlspecialchars($course['CourseName']) ?>
                </h3>

                <p>
                    Level: <?= htmlspecialchars($course['Level']) ?>
                </p>

                <p>
                    Duration: <?= (int) $course['Duration'] ?> weeks
                </p>

            </article>

        <?php endforeach; ?>

    </div>

</section>



<section id="beginner">

    <h2>Beginner Courses</h2>

    <div class="course-grid">

        <?php
        $beginnerFound = false;

        foreach ($courses as $course):

            if ($course['Level'] === 'Beginner'):

                $beginnerFound = true;
        ?>

            <article class="course-card">

                <h3>
                    <?= htmlspecialchars($course['CourseName']) ?>
                </h3>

                <p>
                    Duration: <?= (int) $course['Duration'] ?> weeks
                </p>

            </article>

        <?php
            endif;

        endforeach;
        ?>

        <?php if (!$beginnerFound): ?>
            <p>No beginner courses found.</p>
        <?php endif; ?>

    </div>

</section>

<section class="course-grid">

    <?php if (!$courses): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <?php foreach ($courses as $course): ?>

        <article class="course-card">

            <?php if (!empty($course['CourseImage'])): ?>

                <?php if (!empty($course['CourseImage'])): ?>

    <?php
    $imageName = basename($course['CourseImage']);

    if (is_file(__DIR__ . '/uploads/' . $imageName)) {
        $imageSrc = 'uploads/' . rawurlencode($imageName);
    } else {
        $imageSrc = 'images/' . rawurlencode($imageName);
    }
    ?>

    <img
        src="<?= htmlspecialchars($imageSrc) ?>"
        alt="<?= htmlspecialchars($course['CourseName']) ?>"
        width="200"
    >

<?php endif; ?>

            <?php endif; ?>

            <h3>
                <?= htmlspecialchars($course['CourseName']) ?>
            </h3>

            <p>
                Level: <?= htmlspecialchars($course['Level']) ?>
            </p>

            <p>
                Duration: <?= (int) $course['Duration'] ?> weeks
            </p>

        <div class="course-actions">

    <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">
        Edit Course
    </a>  
    <p>

    <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">
        Delete Course
    </a>

</div>
        </article>

    <?php endforeach; ?>

</section>

<section id="course-summary">

    <h2>Course at a Glance</h2>

    <ul>

        <?php foreach ($courseSummaries as $summary): ?>

            <li><?= $summary ?></li>

        <?php endforeach; ?>

    </ul>

</section>

<section id="total-duration">

    <h2>Total Course Duration</h2>

    <p>Total weeks: <?= $totalWeeks ?></p>

</section>


<section id="notes">

    <h2>Study Notes</h2>

    <article>

        <h3>Web Development Notes</h3>

        <p>Learn the basics of HTML, CSS and website development.</p>

        <a href="https://www.w3schools.com/html">
            Read Notes
        </a>

    </article>

    <article>

        <h3>Programming Notes</h3>

        <p>Understand programming concepts and improve your coding skills.</p>

        <a href="https://www.w3schools.com/java/">
            Read Notes
        </a>

    </article>

</section>


<section id="image">

    <h2>Our Learning Environment</h2>

    <figure>

        <img
            src="https://media.istockphoto.com/id/1714565407/vector/field-trip-abstract-concept-vector-illustration.jpg?s=1024x1024&w=is&k=20&c=u9Ri0_KirEl4m7ZXQVnpX8FblLEEejf7UalbO75ycoU="
            alt="Students studying together">

        <figcaption>
            Students working together and sharing knowledge.
        </figcaption>

    </figure>

</section>


<section id="media">

    <h2>Learning Videos</h2>

    <p>Watch this video to explore multimedia learning.</p>

    <video width="500" controls>

        <source
            src="https://www.youtube.com/watch?v=IBSqz-szALI"
            type="video/media">

    </video>

</section>


<section id="media2">

    <h2>Audio Learning</h2>

    <p>Listen to this sample audio.</p>

    <audio controls>

        <source
            src="https://www.w3schools.com/html/horse.mp3"
            type="audio/mpeg">

    </audio>

</section>


<section id="contact">

    <h2>Contact Us</h2>

    <p>Have questions? Feel free to contact us.</p>

    <p>
        Email:

        <a href="mailto:bhattaraipunja@gmail.com">
            bhattaraipunja@gmail.com
        </a>
    </p>

</section>


<footer>

    <p>Copyright &copy; 2026 Punja's Student Learning Hub</p>

    <p>Made for students, by Punja.</p>

</footer>

</body>
</html>
