<?php

require_once __DIR__ . '/curl.controller.php';
require_once __DIR__ . '/colegiados.controller.php';

class CoursesController
{
    public static function getCategories(): array
    {
        $res = CurlController::request('categories?orderBy=name_category&orderMode=ASC', 'GET');
        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results)) {
            return array_values(array_filter($res->results, static function ($cat) {
                return !isset($cat->status_category) || (int) $cat->status_category === 1;
            }));
        }
        return [];
    }

    public static function getCourses(array $filters = []): array
    {
        $endpoint = 'relations?rel=courses,categories&type=course,category&orderBy=id_course&orderMode=DESC';
        $res = CurlController::request($endpoint, 'GET');

        if (!isset($res->status) || (int) $res->status !== 200 || !is_array($res->results)) {
            return [];
        }

        $courses = array_values(array_filter($res->results, static function ($c) {
            return !isset($c->status_course) || (int) $c->status_course === 1;
        }));

        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $catFilter = strtolower(trim((string) $filters['category']));
            $courses = array_values(array_filter($courses, static function ($c) use ($catFilter) {
                return strtolower((string) ($c->url_category ?? '')) === $catFilter
                    || (string) ($c->id_category_course ?? '') === $catFilter;
            }));
        }

        if (!empty($filters['search'])) {
            $q = mb_strtolower(trim((string) $filters['search']), 'UTF-8');
            $courses = array_values(array_filter($courses, static function ($c) use ($q) {
                $haystack = mb_strtolower(
                    ($c->title_course ?? '') . ' ' .
                    ($c->subtitle_course ?? '') . ' ' .
                    ($c->description_course ?? '') . ' ' .
                    ($c->instructor_course ?? '') . ' ' .
                    ($c->name_category ?? ''),
                    'UTF-8'
                );
                return mb_strpos($haystack, $q) !== false;
            }));
        }

        if (!empty($filters['price']) && $filters['price'] !== 'all') {
            $courses = array_values(array_filter($courses, static function ($c) use ($filters) {
                $effectivePrice = self::effectivePrice($c);
                if ($filters['price'] === 'free') {
                    return $effectivePrice <= 0;
                }
                if ($filters['price'] === 'paid') {
                    return $effectivePrice > 0;
                }
                return true;
            }));
        }

        if (!empty($filters['level']) && $filters['level'] !== 'all') {
            $lvl = mb_strtolower(trim((string) $filters['level']), 'UTF-8');
            $courses = array_values(array_filter($courses, static function ($c) use ($lvl) {
                return mb_strtolower((string) ($c->level_course ?? ''), 'UTF-8') === $lvl;
            }));
        }

        if (!empty($filters['rating']) && $filters['rating'] !== 'all') {
            $minRating = (float) $filters['rating'];
            $courses = array_values(array_filter($courses, static function ($c) use ($minRating) {
                return (float) ($c->rating_course ?? 0) >= $minRating;
            }));
        }

        return $courses;
    }

    public static function getCourseBySlugOrId(?string $slugOrId): ?object
    {
        if ($slugOrId === null || $slugOrId === '') {
            $all = self::getCourses();
            return $all[0] ?? null;
        }

        $linkTo = ctype_digit($slugOrId) ? 'id_course' : 'url_course';
        $endpoint = 'relations?rel=courses,categories&type=course,category&linkTo=' . urlencode($linkTo) . '&equalTo=' . urlencode($slugOrId);
        $res = CurlController::request($endpoint, 'GET');

        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results) && !empty($res->results)) {
            return $res->results[0];
        }

        return null;
    }

    public static function getLessonsByCourse(int $courseId): array
    {
        $endpoint = 'lessons?linkTo=id_course_lesson&equalTo=' . $courseId . '&orderBy=order_lesson&orderMode=ASC';
        $res = CurlController::request($endpoint, 'GET');

        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results)) {
            return $res->results;
        }

        return [];
    }

    public static function getAttachmentsByCourse(int $courseId): array
    {
        $endpoint = 'attachments?linkTo=id_course_attachment&equalTo=' . $courseId . '&orderBy=id_attachment&orderMode=ASC';
        $res = CurlController::request($endpoint, 'GET');

        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results)) {
            return array_values(array_filter($res->results, static function ($att) {
                return !isset($att->status_attachment) || (int) $att->status_attachment === 1;
            }));
        }

        return [];
    }

    public static function getReviewsByCourse(int $courseId): array
    {
        $endpoint = 'relations?rel=reviews,users&type=review,user&linkTo=id_course_review&equalTo=' . $courseId . '&orderBy=id_review&orderMode=DESC';
        $res = CurlController::request($endpoint, 'GET');

        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results)) {
            return array_values(array_filter($res->results, static function ($rev) {
                return !isset($rev->status_review) || (int) $rev->status_review === 1;
            }));
        }

        return [];
    }

    public static function validateCoupon(string $code): ?object
    {
        $code = strtoupper(trim($code));
        if ($code === '') {
            return null;
        }
        $res = CurlController::request('coupons?linkTo=code_coupon&equalTo=' . urlencode($code), 'GET');
        if (!isset($res->status) || (int) $res->status !== 200 || empty($res->results[0])) {
            return null;
        }
        $cp = $res->results[0];
        if (isset($cp->status_coupon) && (int) $cp->status_coupon !== 1) {
            return null;
        }
        $today = date('Y-m-d');
        if (!empty($cp->valid_from_coupon) && $today < $cp->valid_from_coupon) {
            return null;
        }
        if (!empty($cp->valid_until_coupon) && $today > $cp->valid_until_coupon) {
            return null;
        }
        return $cp;
    }

    public static function getUserEnrollments(int $userId): array
    {
        $endpoint = 'relations?rel=enrollments,courses&type=enrollment,course&linkTo=id_user_enrollment&equalTo=' . $userId . '&orderBy=id_enrollment&orderMode=DESC';
        $res = CurlController::request($endpoint, 'GET');

        if (isset($res->status) && (int) $res->status === 200 && is_array($res->results)) {
            return $res->results;
        }

        return [];
    }

    public static function enrollCart(array $cartCourses, float $discountFactor = 1.0, array $paymentInfo = []): array
    {
        if (empty($_SESSION['academy_user'])) {
            return ['ok' => false, 'message' => 'Debes iniciar sesión para confirmar tu pago y matrícula.'];
        }

        $user = $_SESSION['academy_user'];
        $token = $user->token_user ?? '';
        $userId = (int) ($user->id_user ?? 0);

        if ($token === '' || $userId <= 0) {
            return ['ok' => false, 'message' => 'Tu sesión ha expirado. Por favor vuelve a iniciar sesión.'];
        }

        $benefit = ColegiadosController::getCurrentUserBenefit();
        $coursesToEnroll = [];
        $already = 0;
        $regularSubtotal = 0.0;
        $afterCipSubtotal = 0.0;
        $totalPaid = 0.0;

        foreach ($cartCourses as $course) {
            $courseId = (int) $course->id_course;
            $check = CurlController::request(
                'enrollments?linkTo=id_user_enrollment,id_course_enrollment&equalTo=' . $userId . ',' . $courseId,
                'GET'
            );

            if (isset($check->status) && (int) $check->status === 200 && !empty($check->results)) {
                $already++;
                continue;
            }

            $base = self::basePrice($course);
            $afterCip = self::effectivePrice($course, $benefit);
            $pricePaid = round($afterCip * $discountFactor, 2);

            $regularSubtotal += $base;
            $afterCipSubtotal += $afterCip;
            $totalPaid += $pricePaid;

            $coursesToEnroll[] = [
                'course' => $course,
                'price_paid' => $pricePaid,
            ];
        }

        if (empty($coursesToEnroll)) {
            $_SESSION['academy_cart'] = [];
            if ($already > 0) {
                return ['ok' => true, 'message' => 'Ya estabas matriculado en los cursos seleccionados. Puedes verlos en Mis Cursos.'];
            }
            return ['ok' => false, 'message' => 'No hay cursos pendientes por matricular.'];
        }

        $methodCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($paymentInfo['method'] ?? 'CARD')));
        if ($methodCode === '') {
            $methodCode = 'CARD';
        }
        $orderRef = 'CIP-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $payTxId = 'SIM-' . $methodCode . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

        // 1. Registrar la Orden de Pago en `orders`
        $orderId = null;
        $orderPost = CurlController::request(
            'orders?token=' . urlencode($token) . '&table=users&suffix=user',
            'POST',
            [
                'reference_order' => $orderRef,
                'id_user_order' => $userId,
                'total_order' => number_format($totalPaid, 2, '.', ''),
                'id_pay_order' => $payTxId,
                'status_order' => 'PAID',
                'date_order' => date('Y-m-d H:i:s'),
                'date_created_order' => date('Y-m-d'),
            ]
        );

        if (isset($orderPost->status) && (int) $orderPost->status === 303) {
            unset($_SESSION['academy_user']);
            return ['ok' => false, 'message' => 'Tu token de sesión expiró. Por favor inicia sesión nuevamente.'];
        }
        if (isset($orderPost->status) && (int) $orderPost->status === 200 && isset($orderPost->results->lastId)) {
            $orderId = (int) $orderPost->results->lastId;
        }

        // 2. Registrar cada Venta (`sales`) y Matrícula (`enrollments`)
        $enrolled = 0;
        $enrolledTitles = [];

        foreach ($coursesToEnroll as $entry) {
            $course = $entry['course'];
            $courseId = (int) $course->id_course;
            $pricePaid = (float) $entry['price_paid'];

            $salePayload = [
                'id_user_sale' => $userId,
                'id_course_sale' => $courseId,
                'price_sale' => number_format($pricePaid, 2, '.', ''),
                'status_sale' => 'PAID',
                'date_created_sale' => date('Y-m-d'),
            ];
            if ($orderId !== null && $orderId > 0) {
                $salePayload['id_order_sale'] = $orderId;
            }
            if (!empty($course->id_instructor_course)) {
                $salePayload['id_instructor_sale'] = (int) $course->id_instructor_course;
            }
            CurlController::request(
                'sales?token=' . urlencode($token) . '&table=users&suffix=user',
                'POST',
                $salePayload
            );

            $post = CurlController::request(
                'enrollments?token=' . urlencode($token) . '&table=users&suffix=user',
                'POST',
                [
                    'id_user_enrollment' => $userId,
                    'id_course_enrollment' => $courseId,
                    'price_paid_enrollment' => number_format($pricePaid, 2, '.', ''),
                    'progress_enrollment' => 0,
                    'status_enrollment' => 'Activo',
                    'date_created_enrollment' => date('Y-m-d'),
                ]
            );

            if (isset($post->status) && (int) $post->status === 200) {
                $enrolled++;
                $enrolledTitles[] = $course->title_course;
            } elseif (isset($post->status) && (int) $post->status === 303) {
                unset($_SESSION['academy_user']);
                return ['ok' => false, 'message' => 'Tu token de sesión expiró. Por favor inicia sesión nuevamente.'];
            }
        }

        $_SESSION['academy_cart'] = [];

        if ($enrolled > 0) {
            $cipDiscountAmt = max(0, round($regularSubtotal - $afterCipSubtotal, 2));
            $couponDiscountAmt = max(0, round($afterCipSubtotal - $totalPaid, 2));
            $_SESSION['last_payment_receipt'] = [
                'reference' => $orderRef,
                'tx_id' => $payTxId,
                'method_label' => $paymentInfo['label'] ?? 'Pago simulado',
                'method_detail' => $paymentInfo['detail'] ?? '',
                'date' => date('d/m/Y H:i'),
                'courses' => $enrolledTitles,
                'regular_subtotal' => round($regularSubtotal, 2),
                'cip_applied' => !empty($benefit['is_habilitado']) && $cipDiscountAmt > 0,
                'cip_code' => $benefit['colegiado']->cip_code_colegiado ?? '',
                'cip_pct' => (int) ($benefit['discount_pct'] ?? 0),
                'cip_discount' => $cipDiscountAmt,
                'coupon_code' => (string) ($paymentInfo['coupon_code'] ?? ''),
                'coupon_discount' => $couponDiscountAmt,
                'total_paid' => round($totalPaid, 2),
            ];

            return [
                'ok' => true,
                'message' => "¡Pago procesado y matrícula confirmada! Operación {$payTxId} · Te inscribiste en {$enrolled} curso(s).",
            ];
        }

        return ['ok' => false, 'message' => 'No se pudo completar el pago y matrícula. Inténtalo nuevamente.'];
    }

    public static function basePrice(object $course): float
    {
        if (isset($course->discount_price_course) && $course->discount_price_course !== null && $course->discount_price_course !== '') {
            return (float) $course->discount_price_course;
        }
        return (float) ($course->price_course ?? 0);
    }

    public static function effectivePrice(object $course, ?array $colegiadoBenefit = null): float
    {
        $base = self::basePrice($course);
        if ($base <= 0) {
            return 0.0;
        }

        $benefit = $colegiadoBenefit ?? ColegiadosController::getCurrentUserBenefit();
        if (!empty($benefit['is_habilitado']) && !empty($benefit['discount_pct'])) {
            $pct = (float) $benefit['discount_pct'];
            return round($base * (1 - ($pct / 100)), 2);
        }

        return $base;
    }
}
