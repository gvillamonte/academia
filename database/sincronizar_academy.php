<?php

/**
 * Sincronizador idempotente: academy.sql -> dbacademiacip
 *
 * Lee los datos de C:\laragon\www\academy\academy.sql usando una BD temporal,
 * normaliza textos/URLs (urldecode, iconos FA, JSON outcomes/reviews, slugs únicos),
 * preserva 100% de los datos propios de Academia CIP (colegiados -20%, perfiles, cursos CIP)
 * e inserta/actualiza los registros faltantes en dbacademiacip.
 */

$host = '127.0.0.1';
$port = '3306';
$user = 'root';
$pass = '';
$targetDb = 'dbacademiacip';
$tmpDb = '_tmp_academy_sync';
$sourceSql = dirname(__DIR__) . '/academy.sql';

if (!is_file($sourceSql)) {
    fwrite(STDERR, "ERROR: No se encontró $sourceSql\n");
    exit(1);
}

$pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function cleanText(?string $val): string
{
    if ($val === null) {
        return '';
    }
    $decoded = urldecode($val);
    return trim($decoded);
}

function cleanPlain(?string $val): string
{
    $text = cleanText($val);
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    return trim((string) $text);
}

function cleanIcon(?string $val): string
{
    $decoded = cleanText($val);
    if (preg_match('/class=["\']([^"\']+)["\']/i', $decoded, $m)) {
        return trim($m[1]);
    }
    return $decoded !== '' ? $decoded : 'fas fa-graduation-cap';
}

function cleanUrl(?string $val): string
{
    $decoded = cleanText($val);
    $decoded = str_replace(' ', '%20', $decoded);
    return $decoded;
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $map = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n', 'ü' => 'u'];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string) $text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

echo "==> 1. Cargando academy.sql en base temporal {$tmpDb}...\n";
$pdo->exec("DROP DATABASE IF EXISTS `{$tmpDb}`");
$pdo->exec("CREATE DATABASE `{$tmpDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$tmpDb}`");
$rawSql = file_get_contents($sourceSql);
$rawSql = preg_replace('/^\s*(CREATE DATABASE|USE)\b.*?;\s*$/mi', '', $rawSql);
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
$pdo->exec($rawSql);
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

echo "==> 2. Asegurando tablas adicionales (orders, sales, questions) en {$targetDb}...\n";
$pdo->exec("USE `{$targetDb}`");

$pdo->exec("
CREATE TABLE IF NOT EXISTS `orders` (
  `id_order` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_order` VARCHAR(80) NOT NULL,
  `id_user_order` INT UNSIGNED NOT NULL,
  `total_order` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `id_pay_order` VARCHAR(120) DEFAULT NULL,
  `status_order` VARCHAR(30) NOT NULL DEFAULT 'PENDING',
  `date_order` DATETIME DEFAULT NULL,
  `date_created_order` DATE DEFAULT NULL,
  `date_updated_order` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_order`),
  UNIQUE KEY `uk_orders_reference` (`reference_order`),
  KEY `idx_orders_user` (`id_user_order`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`id_user_order`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS `sales` (
  `id_sale` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_order_sale` INT UNSIGNED DEFAULT NULL,
  `id_user_sale` INT UNSIGNED NOT NULL,
  `id_course_sale` INT UNSIGNED NOT NULL,
  `id_instructor_sale` INT UNSIGNED DEFAULT NULL,
  `price_sale` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status_sale` VARCHAR(30) NOT NULL DEFAULT 'PAID',
  `date_created_sale` DATE DEFAULT NULL,
  `date_updated_sale` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_sale`),
  KEY `idx_sales_order` (`id_order_sale`),
  KEY `idx_sales_user` (`id_user_sale`),
  KEY `idx_sales_course` (`id_course_sale`),
  KEY `idx_sales_instructor` (`id_instructor_sale`),
  CONSTRAINT `fk_sales_order` FOREIGN KEY (`id_order_sale`) REFERENCES `orders` (`id_order`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_user` FOREIGN KEY (`id_user_sale`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_course` FOREIGN KEY (`id_course_sale`) REFERENCES `courses` (`id_course`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_instructor` FOREIGN KEY (`id_instructor_sale`) REFERENCES `instructors` (`id_instructor`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS `questions` (
  `id_question` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_course_question` INT UNSIGNED NOT NULL,
  `id_lesson_question` INT UNSIGNED DEFAULT NULL,
  `id_user_question` INT UNSIGNED NOT NULL,
  `id_instructor_question` INT UNSIGNED DEFAULT NULL,
  `title_question` VARCHAR(220) NOT NULL,
  `content_question` TEXT NOT NULL,
  `answer_question` TEXT DEFAULT NULL,
  `status_question` TINYINT(1) NOT NULL DEFAULT 1,
  `date_created_question` DATE DEFAULT NULL,
  `date_updated_question` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_question`),
  KEY `idx_questions_course` (`id_course_question`),
  KEY `idx_questions_lesson` (`id_lesson_question`),
  KEY `idx_questions_user` (`id_user_question`),
  CONSTRAINT `fk_questions_course` FOREIGN KEY (`id_course_question`) REFERENCES `courses` (`id_course`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_questions_lesson` FOREIGN KEY (`id_lesson_question`) REFERENCES `lessons` (`id_lesson`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_questions_user` FOREIGN KEY (`id_user_question`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

$stats = [];

/*-----------------------------------------------------------
  3. SINCRONIZAR CATEGORÍAS
-----------------------------------------------------------*/
$catMap = [];
$catInserted = 0;
$srcCats = $pdo->query("SELECT * FROM `{$tmpDb}`.`categories` ORDER BY id_category ASC")->fetchAll();
$findCat = $pdo->prepare("SELECT id_category FROM `{$targetDb}`.`categories` WHERE url_category = ?");
$insCat = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`categories`
    (name_category, url_category, icon_category, description_category, status_category, date_created_category)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($srcCats as $c) {
    $name = cleanText($c['title_category']);
    $url = slugify(cleanText($c['url_category']) ?: $name);
    $icon = cleanIcon($c['icon_category']);
    $findCat->execute([$url]);
    $existingId = $findCat->fetchColumn();
    if ($existingId) {
        $catMap[(int) $c['id_category']] = (int) $existingId;
    } else {
        $insCat->execute([
            $name,
            $url,
            $icon,
            "Categoría sincronizada desde academy.sql: {$name}.",
            (int) ($c['status_category'] ?? 1),
            $c['date_created_category'] ?: date('Y-m-d'),
        ]);
        $catMap[(int) $c['id_category']] = (int) $pdo->lastInsertId();
        $catInserted++;
    }
}
$stats['categories_synced'] = $catInserted;

/*-----------------------------------------------------------
  4. SINCRONIZAR SUBCATEGORÍAS
-----------------------------------------------------------*/
$subMap = [];
$subInserted = 0;
$srcSubs = $pdo->query("SELECT * FROM `{$tmpDb}`.`subcategories` ORDER BY id_subcategory ASC")->fetchAll();
$findSub = $pdo->prepare("SELECT id_subcategory FROM `{$targetDb}`.`subcategories` WHERE url_subcategory = ?");
$insSub = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`subcategories`
    (id_category_subcategory, name_subcategory, url_subcategory, description_subcategory, status_subcategory, date_created_subcategory)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($srcSubs as $s) {
    $name = cleanText($s['title_subcategory']);
    $baseUrl = slugify(cleanText($s['url_subcategory']) ?: $name);
    $catId = $catMap[(int) $s['id_category_subcategory']] ?? 1;
    $findSub->execute([$baseUrl]);
    $existingId = $findSub->fetchColumn();
    if ($existingId) {
        $subMap[(int) $s['id_subcategory']] = (int) $existingId;
    } else {
        $insSub->execute([
            $catId,
            $name,
            $baseUrl,
            "Subcategoría de {$name}.",
            (int) ($s['status_subcategory'] ?? 1),
            $s['date_created_subcategory'] ?: date('Y-m-d'),
        ]);
        $subMap[(int) $s['id_subcategory']] = (int) $pdo->lastInsertId();
        $subInserted++;
    }
}
$stats['subcategories_synced'] = $subInserted;

/*-----------------------------------------------------------
  5. SINCRONIZAR INSTRUCTORES
-----------------------------------------------------------*/
$instMap = [];
$instNameMap = [];
$instInserted = 0;
$srcInsts = $pdo->query("SELECT * FROM `{$tmpDb}`.`instructors` ORDER BY id_instructor ASC")->fetchAll();
$findInst = $pdo->prepare("SELECT id_instructor, name_instructor, lastname_instructor FROM `{$targetDb}`.`instructors` WHERE email_instructor = ?");
$insInst = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`instructors`
    (name_instructor, lastname_instructor, email_instructor, cip_code_instructor, specialty_instructor, phone_instructor, bio_instructor, photo_instructor, status_instructor, date_created_instructor)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($srcInsts as $i) {
    $fullName = cleanText($i['name_instructor']);
    $parts = preg_split('/\s+/', $fullName, 2);
    $first = $parts[0] ?? $fullName;
    $last = $parts[1] ?? '';
    $email = cleanText($i['email_instructor']);
    $photo = cleanUrl($i['picture_instructor']) ?: '/views/assets/img/instructor1.jpg';
    $bio = cleanPlain($i['description_instructor']);

    $findInst->execute([$email]);
    $existing = $findInst->fetch();
    if ($existing) {
        $instMap[(int) $i['id_instructor']] = (int) $existing['id_instructor'];
        $instNameMap[(int) $i['id_instructor']] = trim($existing['name_instructor'] . ' ' . $existing['lastname_instructor']);
    } else {
        $insInst->execute([
            $first,
            $last,
            $email,
            null,
            'Desarrollo Web y Diseño Digital',
            null,
            $bio,
            $photo,
            (int) ($i['status_instructor'] ?? 1),
            $i['date_created_instructor'] ?: date('Y-m-d'),
        ]);
        $instMap[(int) $i['id_instructor']] = (int) $pdo->lastInsertId();
        $instNameMap[(int) $i['id_instructor']] = $fullName;
        $instInserted++;
    }
}
$stats['instructors_synced'] = $instInserted;

/*-----------------------------------------------------------
  6. SINCRONIZAR USUARIOS (admins + students de academy.sql)
-----------------------------------------------------------*/
$studentUserMap = [];
$usersInserted = 0;
$findUser = $pdo->prepare("SELECT id_user FROM `{$targetDb}`.`users` WHERE email_user = ?");
$insUser = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`users`
    (rol_user, name_user, lastname_user, email_user, password_user, specialty_user, bio_user, status_user, date_created_user)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

// Admins de academy.sql
$srcAdmins = $pdo->query("SELECT * FROM `{$tmpDb}`.`admins` ORDER BY id_admin ASC")->fetchAll();
foreach ($srcAdmins as $a) {
    $email = cleanText($a['email_admin']);
    if ($email === '') {
        continue;
    }
    $findUser->execute([$email]);
    if (!$findUser->fetchColumn()) {
        $pwd = $a['password_admin'] ?: crypt('Admin123*', '$2a$07$azybxcags23425sdg23sdfhsd$');
        $insUser->execute([
            'admin',
            'Superadmin',
            'Academy',
            $email,
            $pwd,
            'Administración General E-Learning',
            'Cuenta administrativa sincronizada desde academy.sql.',
            (int) ($a['status_admin'] ?? 1),
            $a['date_created_admin'] ?: date('Y-m-d'),
        ]);
        $usersInserted++;
    }
}

// Estudiantes de academy.sql
$srcStudents = $pdo->query("SELECT * FROM `{$tmpDb}`.`students` ORDER BY id_student ASC")->fetchAll();
foreach ($srcStudents as $st) {
    $email = cleanText($st['email_student']);
    $fullName = cleanText($st['name_student']);
    $parts = preg_split('/\s+/', $fullName, 2);
    $first = $parts[0] ?? $fullName;
    $last = $parts[1] ?? '';
    $findUser->execute([$email]);
    $existingId = $findUser->fetchColumn();
    if ($existingId) {
        $studentUserMap[(int) $st['id_student']] = (int) $existingId;
    } else {
        $pwd = !empty($st['password_student'])
            ? $st['password_student']
            : crypt('Estudiante123*', '$2a$07$azybxcags23425sdg23sdfhsd$');
        $insUser->execute([
            'student',
            $first,
            $last,
            $email,
            $pwd,
            'Estudiante E-Learning',
            'Estudiante sincronizado desde academy.sql.',
            (int) ($st['status_student'] ?? 1),
            $st['date_created_student'] ?: date('Y-m-d'),
        ]);
        $studentUserMap[(int) $st['id_student']] = (int) $pdo->lastInsertId();
        $usersInserted++;
    }
}
$stats['users_synced'] = $usersInserted;

/*-----------------------------------------------------------
  7. SINCRONIZAR CUPONES
-----------------------------------------------------------*/
$couponsInserted = 0;
$srcCoupons = $pdo->query("SELECT * FROM `{$tmpDb}`.`coupons` ORDER BY id_coupon ASC")->fetchAll();
$findCoupon = $pdo->prepare("SELECT id_coupon FROM `{$targetDb}`.`coupons` WHERE code_coupon = ?");
$insCoupon = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`coupons`
    (code_coupon, description_coupon, discount_percent_coupon, valid_from_coupon, valid_until_coupon, max_uses_coupon, uses_count_coupon, status_coupon, date_created_coupon)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
foreach ($srcCoupons as $cp) {
    $code = strtoupper(cleanText($cp['title_coupon']));
    if ($code === '') {
        continue;
    }
    $findCoupon->execute([$code]);
    if (!$findCoupon->fetchColumn()) {
        $rawDisc = (float) ($cp['discount_coupon'] ?? 10);
        // En academy.sql discount_coupon=9.99 sobre precio 19.99 (~50%) o monto; guardamos porcentaje entero razonable
        $pct = ($rawDisc > 0 && $rawDisc <= 100) ? max(1, (int) round($rawDisc)) : 10;
        $insCoupon->execute([
            $code,
            'Cupón promocional sincronizado desde academy.sql',
            $pct,
            $cp['from_coupon'] ?: date('Y-m-d'),
            $cp['until_coupon'] ?: date('Y-m-d', strtotime('+6 months')),
            500,
            0,
            (int) ($cp['status_coupon'] ?? 1),
            $cp['date_created_coupon'] ?: date('Y-m-d'),
        ]);
        $couponsInserted++;
    }
}
$stats['coupons_synced'] = $couponsInserted;

/*-----------------------------------------------------------
  8. SINCRONIZAR CURSOS (19 cursos, asegurando slugs únicos)
-----------------------------------------------------------*/
$courseMap = [];
$coursesInserted = 0;
$seenSrcUrls = [];
$srcCourses = $pdo->query("SELECT * FROM `{$tmpDb}`.`courses` ORDER BY id_course ASC")->fetchAll();
$findCourse = $pdo->prepare("SELECT id_course FROM `{$targetDb}`.`courses` WHERE url_course = ?");
$insCourse = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`courses`
    (id_category_course, id_subcategory_course, id_instructor_course, title_course, url_course, subtitle_course, description_course, instructor_course, level_course, language_course, price_course, discount_price_course, image_course, duration_course, lessons_count_course, rating_course, students_count_course, what_learn_course, requirements_course, status_course, date_created_course)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($srcCourses as $co) {
    $srcId = (int) $co['id_course'];
    $title = cleanText($co['title_course']);
    $baseSlug = slugify(cleanText($co['url_course']) ?: $title);
    if (isset($seenSrcUrls[$baseSlug])) {
        $seenSrcUrls[$baseSlug]++;
        $url = $baseSlug . '-' . $seenSrcUrls[$baseSlug];
    } else {
        $seenSrcUrls[$baseSlug] = 1;
        $url = $baseSlug;
    }

    $findCourse->execute([$url]);
    $existingId = $findCourse->fetchColumn();
    if ($existingId) {
        $courseMap[$srcId] = (int) $existingId;
        continue;
    }

    $catId = $catMap[(int) $co['id_category_course']] ?? 1;
    $subId = $subMap[(int) $co['id_subcategory_course']] ?? null;
    $instId = $instMap[(int) $co['id_instructor_course']] ?? null;
    $instName = $instNameMap[(int) $co['id_instructor_course']] ?? 'Juan Benitez';

    // outcomes_course JSON -> pipe separated
    $whatLearn = '';
    $outcomesRaw = cleanText($co['outcomes_course']);
    $outcomesJson = json_decode($outcomesRaw, true);
    if (is_array($outcomesJson)) {
        $whatLearn = implode('|', array_filter(array_map('trim', array_values($outcomesJson))));
    } elseif ($outcomesRaw !== '') {
        $whatLearn = $outcomesRaw;
    }

    // requirements_course CSV -> pipe separated
    $reqRaw = cleanText($co['requirements_course']);
    $reqParts = array_filter(array_map('trim', explode(',', $reqRaw)));
    $requirements = implode('|', $reqParts);

    $price = (float) ($co['price_course'] ?? 0);
    $img = cleanUrl($co['img_course']) ?: '/views/assets/img/course_thumbnail_default_12.jpg';
    $rating = (float) ($co['score_course'] ?? 5.0);
    if ($rating <= 0 || $rating > 5) {
        $rating = 5.0;
    }

    $insCourse->execute([
        $catId,
        $subId,
        $instId,
        $title,
        $url,
        cleanText($co['subtitle_course']),
        cleanPlain($co['description_course']),
        $instName,
        'Intermedio',
        'Español / Inglés',
        number_format($price, 2, '.', ''),
        null,
        $img,
        '10:00:00',
        0,
        number_format($rating, 1, '.', ''),
        0,
        $whatLearn,
        $requirements,
        (int) ($co['status_course'] ?? 1),
        $co['date_created_course'] ?: date('Y-m-d'),
    ]);
    $courseMap[$srcId] = (int) $pdo->lastInsertId();
    $coursesInserted++;
}
$stats['courses_synced'] = $coursesInserted;

/*-----------------------------------------------------------
  9. SINCRONIZAR SECCIONES
-----------------------------------------------------------*/
$secMap = [];
$secTitleMap = [];
$sectionsInserted = 0;
$srcSecs = $pdo->query("SELECT * FROM `{$tmpDb}`.`sections` ORDER BY id_section ASC")->fetchAll();
$findSec = $pdo->prepare("SELECT id_section, title_section FROM `{$targetDb}`.`sections` WHERE id_course_section = ? AND title_section = ?");
$insSec = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`sections`
    (id_course_section, title_section, description_section, order_section, status_section, date_created_section)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($srcSecs as $sec) {
    $courseId = $courseMap[(int) $sec['id_course_section']] ?? null;
    if (!$courseId) {
        continue;
    }
    $title = cleanText($sec['title_section']);
    $findSec->execute([$courseId, $title]);
    $existing = $findSec->fetch();
    if ($existing) {
        $secMap[(int) $sec['id_section']] = (int) $existing['id_section'];
        $secTitleMap[(int) $sec['id_section']] = $existing['title_section'];
    } else {
        $insSec->execute([
            $courseId,
            $title,
            '',
            max(1, (int) ($sec['order_section'] ?? 0) + 1),
            (int) ($sec['status_section'] ?? 1),
            $sec['date_created_section'] ?: date('Y-m-d'),
        ]);
        $secMap[(int) $sec['id_section']] = (int) $pdo->lastInsertId();
        $secTitleMap[(int) $sec['id_section']] = $title;
        $sectionsInserted++;
    }
}
$stats['sections_synced'] = $sectionsInserted;

/*-----------------------------------------------------------
  10. SINCRONIZAR LECCIONES (lections -> lessons)
-----------------------------------------------------------*/
$lesMap = [];
$lessonsInserted = 0;
$srcLecs = $pdo->query("SELECT * FROM `{$tmpDb}`.`lections` ORDER BY id_lection ASC")->fetchAll();
$findLes = $pdo->prepare("SELECT id_lesson FROM `{$targetDb}`.`lessons` WHERE id_course_lesson = ? AND IFNULL(id_section_lesson, 0) = IFNULL(?, 0) AND title_lesson = ? AND order_lesson = ?");
$insLes = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`lessons`
    (id_course_lesson, id_section_lesson, section_lesson, title_lesson, type_lesson, duration_lesson, video_url_lesson, content_lesson, is_free_lesson, order_lesson, date_created_lesson)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($srcLecs as $lec) {
    $courseId = $courseMap[(int) $lec['id_course_lection']] ?? null;
    if (!$courseId) {
        continue;
    }
    $title = cleanText($lec['title_lection']);
    $secId = $secMap[(int) $lec['id_section_lection']] ?? null;
    $secTitle = $secTitleMap[(int) $lec['id_section_lection']] ?? 'Módulo 1';
    $ord = max(1, (int) ($lec['order_lection'] ?? 0) + 1);
    $findLes->execute([$courseId, $secId, $title, $ord]);
    $existingId = $findLes->fetchColumn();
    if ($existingId) {
        $lesMap[(int) $lec['id_lection']] = (int) $existingId;
        continue;
    }

    $videoUrl = cleanUrl($lec['video_lection']);
    $htmlContent = cleanPlain($lec['html_lection']);
    $type = ($videoUrl !== '') ? 'video' : 'lectura';
    $isFree = ((int) ($lec['paid_lection'] ?? 1) === 0) ? 1 : 0;

    $insLes->execute([
        $courseId,
        $secId,
        $secTitle,
        $title,
        $type,
        cleanText($lec['duration_lection']) ?: '00:20:00',
        $videoUrl,
        $htmlContent,
        $isFree,
        $ord,
        $lec['date_created_lection'] ?: date('Y-m-d'),
    ]);
    $lesMap[(int) $lec['id_lection']] = (int) $pdo->lastInsertId();
    $lessonsInserted++;
}
$stats['lessons_synced'] = $lessonsInserted;

// Actualizar contador lessons_count_course en todos los cursos
$pdo->exec("
    UPDATE `{$targetDb}`.`courses` c
    SET c.lessons_count_course = (
        SELECT COUNT(*) FROM `{$targetDb}`.`lessons` l WHERE l.id_course_lesson = c.id_course
    )
");

/*-----------------------------------------------------------
  11. SINCRONIZAR ADJUNTOS (attachments)
-----------------------------------------------------------*/
$attInserted = 0;
$srcAtts = $pdo->query("SELECT * FROM `{$tmpDb}`.`attachments` ORDER BY id_attachment ASC")->fetchAll();
$findAtt = $pdo->prepare("SELECT id_attachment FROM `{$targetDb}`.`attachments` WHERE id_course_attachment = ? AND title_attachment = ?");
$insAtt = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`attachments`
    (id_course_attachment, id_lesson_attachment, title_attachment, type_attachment, file_url_attachment, file_size_attachment, status_attachment, date_created_attachment)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($srcAtts as $att) {
    $courseId = $courseMap[(int) $att['id_course_attachment']] ?? null;
    if (!$courseId) {
        continue;
    }
    $title = cleanText($att['title_attachment']);
    $findAtt->execute([$courseId, $title]);
    if ($findAtt->fetchColumn()) {
        continue;
    }

    $lessonId = $lesMap[(int) $att['id_lection_attachment']] ?? null;
    $fileUrl = cleanUrl($att['file_attachment']);
    $linkUrl = cleanUrl($att['link_attachment']);
    $finalUrl = $fileUrl !== '' ? $fileUrl : $linkUrl;
    $type = $fileUrl !== '' ? 'PDF' : 'Enlace';

    $insAtt->execute([
        $courseId,
        $lessonId,
        $title,
        $type,
        $finalUrl,
        $fileUrl !== '' ? 'Archivo' : 'Enlace externo',
        (int) ($att['status_attachment'] ?? 1),
        $att['date_created_attachment'] ?: date('Y-m-d'),
    ]);
    $attInserted++;
}
$stats['attachments_synced'] = $attInserted;

/*-----------------------------------------------------------
  12. SINCRONIZAR ÓRDENES, VENTAS Y MATRÍCULAS (orders + sales -> enrollments)
-----------------------------------------------------------*/
$orderMap = [];
$ordersInserted = 0;
$srcOrders = $pdo->query("SELECT * FROM `{$tmpDb}`.`orders` ORDER BY id_order ASC")->fetchAll();
$findOrder = $pdo->prepare("SELECT id_order FROM `{$targetDb}`.`orders` WHERE reference_order = ?");
$insOrder = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`orders`
    (reference_order, id_user_order, total_order, id_pay_order, status_order, date_order, date_created_order)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

foreach ($srcOrders as $ord) {
    $ref = cleanText($ord['reference_order']);
    $userId = $studentUserMap[(int) $ord['id_student_order']] ?? null;
    if (!$userId || $ref === '') {
        continue;
    }
    $findOrder->execute([$ref]);
    $existingId = $findOrder->fetchColumn();
    if ($existingId) {
        $orderMap[(int) $ord['id_order']] = (int) $existingId;
        continue;
    }
    $insOrder->execute([
        $ref,
        $userId,
        number_format((float) ($ord['total_order'] ?? 0), 2, '.', ''),
        cleanText($ord['id_pay_order']),
        cleanText($ord['status_order']) ?: 'PENDING',
        $ord['date_order'] ?: date('Y-m-d H:i:s'),
        $ord['date_created_order'] ?: date('Y-m-d'),
    ]);
    $orderMap[(int) $ord['id_order']] = (int) $pdo->lastInsertId();
    $ordersInserted++;
}
$stats['orders_synced'] = $ordersInserted;

$salesInserted = 0;
$enrInserted = 0;
$srcSales = $pdo->query("SELECT * FROM `{$tmpDb}`.`sales` ORDER BY id_sale ASC")->fetchAll();
$findSale = $pdo->prepare("SELECT id_sale FROM `{$targetDb}`.`sales` WHERE id_order_sale = ? AND id_course_sale = ?");
$insSale = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`sales`
    (id_order_sale, id_user_sale, id_course_sale, id_instructor_sale, price_sale, status_sale, date_created_sale)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$findEnr = $pdo->prepare("SELECT id_enrollment FROM `{$targetDb}`.`enrollments` WHERE id_user_enrollment = ? AND id_course_enrollment = ?");
$insEnr = $pdo->prepare("
    INSERT INTO `{$targetDb}`.`enrollments`
    (id_user_enrollment, id_course_enrollment, price_paid_enrollment, progress_enrollment, status_enrollment, date_created_enrollment)
    VALUES (?, ?, ?, ?, ?, ?)
");

foreach ($srcSales as $sl) {
    $orderId = $orderMap[(int) $sl['id_order_sale']] ?? null;
    $userId = $studentUserMap[(int) $sl['id_student_sale']] ?? null;
    $courseId = $courseMap[(int) $sl['id_course_sale']] ?? null;
    $instId = $instMap[(int) $sl['id_instructor_sale']] ?? null;
    if (!$userId || !$courseId) {
        continue;
    }

    if ($orderId) {
        $findSale->execute([$orderId, $courseId]);
        if (!$findSale->fetchColumn()) {
            $insSale->execute([
                $orderId,
                $userId,
                $courseId,
                $instId,
                number_format((float) ($sl['price_sale'] ?? 0), 2, '.', ''),
                cleanText($sl['status_sale']) ?: 'PAID',
                $sl['date_created_sale'] ?: date('Y-m-d'),
            ]);
            $salesInserted++;
        }
    }

    if (strtoupper(cleanText($sl['status_sale'])) === 'PAID') {
        $findEnr->execute([$userId, $courseId]);
        if (!$findEnr->fetchColumn()) {
            $insEnr->execute([
                $userId,
                $courseId,
                number_format((float) ($sl['price_sale'] ?? 0), 2, '.', ''),
                0,
                'Activo',
                $sl['date_created_sale'] ?: date('Y-m-d'),
            ]);
            $enrInserted++;
        }
    }
}
$stats['sales_synced'] = $salesInserted;
$stats['enrollments_synced'] = $enrInserted;

// Eliminar BD temporal
$pdo->exec("DROP DATABASE IF EXISTS `{$tmpDb}`");

echo "\n=== RESUMEN DE SINCRONIZACIÓN (academy.sql -> dbacademiacip) ===\n";
foreach ($stats as $k => $v) {
    echo sprintf("  %-24s : +%d\n", $k, $v);
}

echo "\n=== TOTALES ACTUALES EN dbacademiacip ===\n";
$allTables = $pdo->query("SHOW TABLES FROM `{$targetDb}`")->fetchAll(PDO::FETCH_COLUMN);
foreach ($allTables as $tbl) {
    $cnt = (int) $pdo->query("SELECT COUNT(*) FROM `{$targetDb}`.`{$tbl}`")->fetchColumn();
    echo sprintf("  %-18s : %d registros\n", $tbl, $cnt);
}
