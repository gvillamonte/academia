<?php

$slugOrId = $routeParam ?? ($_GET['id'] ?? null);
$course = CoursesController::getCourseBySlugOrId($slugOrId);

if (!$course) {
    http_response_code(404);
    include __DIR__ . '/../404/404.php';
    return;
}

$lessons = CoursesController::getLessonsByCourse((int) $course->id_course);
$attachments = CoursesController::getAttachmentsByCourse((int) $course->id_course);
$reviews = CoursesController::getReviewsByCourse((int) $course->id_course);
$groupedLessons = [];
foreach ($lessons as $lesson) {
    $sec = $lesson->section_lesson ?: 'Contenido del curso';
    $groupedLessons[$sec][] = $lesson;
}

$isEnrolled = false;
$userEnrollment = null;
if (!empty($currentUser) && !empty($currentUser->id_user)) {
    $userEnrollments = CoursesController::getUserEnrollments((int) $currentUser->id_user);
    foreach ($userEnrollments as $enr) {
        if ((int) ($enr->id_course_enrollment ?? $enr->id_course ?? 0) === (int) $course->id_course) {
            $isEnrolled = true;
            $userEnrollment = $enr;
            break;
        }
    }
}

$basePrice = CoursesController::basePrice($course);
$effPrice = CoursesController::effectivePrice($course, $colegiadoBenefit);
$origPrice = max((float) ($course->price_course ?? 0), $basePrice);
$hasCipDiscount = !empty($colegiadoBenefit['is_habilitado']) && $basePrice > 0 && $effPrice < $basePrice;
$whatLearn = array_filter(array_map('trim', explode('|', (string) ($course->what_learn_course ?? ''))));
$requirements = array_filter(array_map('trim', explode('|', (string) ($course->requirements_course ?? ''))));

include __DIR__ . '/modules/header/header.php';
include __DIR__ . '/modules/body/body.php';
