
<?php

require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "HTML",
        "description" => "Learn how to create webpages using HTML.",
        "image" => "images/html.png",
        "alt" => "HTML code displayed on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "CSS",
        "description" => "Learn how to design and style websites.",
        "image" => "images/css.png",
        "alt" => "CSS styling code on a screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Java",
        "description" => "Learn programming and object-oriented concepts.",
        "image" => "images/java.png",
        "alt" => "Java programming code",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]

];


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);


require_once 'functions.php';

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

<header>

    <nav class="navbar">

        <a href="#home" class="logo">
            Punja's Student Learning Hub
        </a>

        <ul class="nav-links">

            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#notes">Notes</a></li>
            <li><a href="#contact">Contact</a></li>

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

        <?php foreach ($featuredCourses as $course): ?>

            <article class="resourcecard">

                <img src="<?= $course["image"] ?>"
                     alt="<?= $course["alt"] ?>">

                <h3><?= $course["title"] ?></h3>

                <p><?= $course["description"] ?></p>

                <span><?= $course["category"]["Level"] ?></span>

                <p><?= formatDuration((int)$course["category"]["Length"]) ?></p>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<section id="beginner">

    <h2>Beginner Courses</h2>

    <div class="resourcecontainer">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="resourcecard">

                <img src="<?= $course["image"] ?>"
                     alt="<?= $course["alt"] ?>">

                <h3><?= $course["title"] ?></h3>

                <p><?= $course["description"] ?></p>

                <span><?= $course["category"]["Level"] ?></span>

                <p><?= formatDuration((int)$course["category"]["Length"]) ?></p>

            </article>

        <?php endforeach; ?>

    </div>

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
