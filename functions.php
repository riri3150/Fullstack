<?php

// Formats a number as "6 weeks" or "1 week".
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (e.g. "Beginner").
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds the "Title (Length)" list as an array of text lines.
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
    $courses
  );
}

// Adds up all the course lengths and returns the total number of weeks.
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
