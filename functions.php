
<?php

// Function 1: Formats the course duration by adding the word "weeks".
function formatDuration($weeks) {

    return $weeks . " weeks";

}


// Function 2: Filters courses and returns only courses matching the given level.
function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        // Checks whether the course level matches the requested level.
        fn($course) => $course["category"]["Level"] === $level
    );

}


// Function 3: Creates a summary for each course using its title and duration.
function getCourseSummaries($courses) {

    return array_map(
        // Gets the course title and formats its duration.
        fn($course) => $course["title"] . " (" .
        formatDuration((int)$course["category"]["Length"]) . ")",
        $courses
    );

}


// Function 4: Calculates the total duration of all courses in weeks.
function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        // Adds the duration of each course to the running total.
        fn($total, $course) => $total +
        (int)$course["category"]["Length"],
        0 // Initial total value.
    );

}

?>

//Q5. What is fn()?

//It is PHP's arrow function syntax, used to write short anonymous functions.

