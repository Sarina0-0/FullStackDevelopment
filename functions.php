
<?php

// Function 1: Format the course duration.
function formatDuration($weeks) {

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}


// Function 2: Get courses by their level.
function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );

}


// Function 3: Create course summaries.
function getCourseSummaries($courses) {

    return array_map(
        fn($course) => $course["title"] . " (" .
            formatDuration($course["category"]["Length"]) . ")",
        $courses
    );

}


// Function 4: Calculate the total study weeks.
function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        fn($total, $course) =>
            $total + (int) $course["category"]["Length"],
        0
    );

}

?>
